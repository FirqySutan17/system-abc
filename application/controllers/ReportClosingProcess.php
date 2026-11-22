
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ReportClosingProcess extends MY_Controller
{
    private $processes = [
        'inventory_closing' => [
            'label' => 'Inventory Closing',
            'procedure' => 'abc_sp_cl_inv_price'
        ],
        'cost_closing' => [
            'label' => 'Cost Closing',
            'procedure' => 'abc_sp_cl_cost'
        ],
        'sales_pl_closing' => [
            'label' => 'Sales P/L Closing',
            'procedure' => 'abc_sp_cl_sales_pl'
        ],
        'pl_closing' => [
            'label' => 'P/L Closing',
            'procedure' => 'abc_sp_cl_pl'
        ]
    ];

    public function __construct()
    {
        parent::__construct();

        if (!has_permission('closing_process')) {
            show_404();
        }

        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url']);
    }

    public function index()
    {
        $data = [
            'plant' => '0001'
        ];

        $this->load->view('templates/header', [
            'title' => 'Closing Process'
        ]);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/report_closing_process/index', $data);
        $this->load->view('templates/footer');
    }

    public function run_process()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $month = trim((string) $this->input->post('month', TRUE));
        $selected = $this->input->post('process');

        // Validate month format: YYYY-MM
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            return $this->json_response([
                'status' => false,
                'message' => 'Invalid closing month format.',
                'logs' => []
            ]);
        }

        $ym = str_replace('-', '', $month);

        if ($ym < '202610') {
            return $this->json_response([
                'status' => false,
                'message' => 'Closing period starts from October 2026.',
                'logs' => []
            ]);
        }

        if (!is_array($selected) || empty($selected)) {
            return $this->json_response([
                'status' => false,
                'message' => 'Please select at least one closing process.',
                'logs' => []
            ]);
        }

        $selected = array_values(array_unique($selected));
        $execution = [];

        // Preserve the defined execution order.
        foreach ($this->processes as $key => $config) {
            if (in_array($key, $selected, TRUE)) {
                $execution[$key] = $config;
            }
        }

        if (empty($execution) || count($execution) !== count($selected)) {
            return $this->json_response([
                'status' => false,
                'message' => 'Invalid closing process selection.',
                'logs' => []
            ]);
        }

        $logs = [];
        $success = true;

        foreach ($execution as $key => $config) {

            $startedAt = date('Y-m-d H:i:s');

            $logs[] = [
                'process' => $config['label'],
                'message' => '[' . $ym . '] Starting ' . $config['label'] . '...',
                'status' => 'process',
                'started_at' => $startedAt
            ];

            $result = $this->execute_closing_procedure(
                $config['procedure'],
                $ym
            );

            if ($result['status']) {

                $logs[] = [
                    'process' => $config['label'],
                    'message' => '[' . $ym . '] ' . $config['label'] . ' completed successfully.',
                    'status' => 'success',
                    'finished_at' => date('Y-m-d H:i:s')
                ];

            } else {

                $logs[] = [
                    'process' => $config['label'],
                    'message' => '[' . $ym . '] ' . $config['label'] . ' failed: ' . $result['message'],
                    'status' => 'error',
                    'finished_at' => date('Y-m-d H:i:s')
                ];

                $success = false;
                break;
            }
        }

        return $this->json_response([
            'status' => $success,
            'message' => $success
                ? 'All selected closing processes completed successfully.'
                : 'Closing process stopped because an error occurred.',
            'month' => $ym,
            'logs' => $logs
        ]);
    }

    private function execute_closing_procedure($procedure, $ym)
    {
        $allowed = [
            'abc_sp_cl_inv_price',
            'abc_sp_cl_cost',
            'abc_sp_cl_sales_pl',
            'abc_sp_cl_pl'
        ];

        if (!in_array($procedure, $allowed, TRUE)) {
            return [
                'status'  => false,
                'message' => 'Invalid stored procedure: ' . $procedure
            ];
        }

        $oldDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        // Cost Closing requires 2 parameters
        if ($procedure === 'abc_sp_cl_cost') {
            $query = $this->db->query(
                "CALL {$procedure}(?, ?)",
                ['0001', $ym]
            );
        } else {
            $query = $this->db->query(
                "CALL {$procedure}(?)",
                [$ym]
            );
        }

        $error = $this->db->error();

        if ($query !== FALSE && is_object($query)) {
            $query->free_result();
        }

        $this->clear_procedure_results();

        $this->db->db_debug = $oldDebug;

        if ($query === FALSE || !empty($error['code'])) {
            log_message(
                'error',
                'Closing Process Error [' . $procedure . '] Period: ' .
                $ym . ' | DB Error: ' . json_encode($error)
            );

            return [
                'status'  => false,
                'message' => '[' . $procedure . '] ' .
                    (!empty($error['message'])
                        ? $error['message']
                        : 'Stored procedure execution failed.')
            ];
        }

        return [
            'status'  => true,
            'message' => 'Process completed successfully.'
        ];
    }

    private function clear_procedure_results()
    {
        $connection = $this->db->conn_id;

        if (!$connection instanceof mysqli) {
            return;
        }

        while (mysqli_more_results($connection)) {
            mysqli_next_result($connection);

            $result = mysqli_store_result($connection);

            if ($result instanceof mysqli_result) {
                mysqli_free_result($result);
            }
        }
    }

    private function json_response($data)
    {
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
