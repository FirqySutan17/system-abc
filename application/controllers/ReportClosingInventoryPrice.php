
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require_once FCPATH . 'vendor/autoload.php';

class ReportClosingInventoryPrice extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        // /*
        //  * Sesuaikan permission key jika nama permission
        //  * pada aplikasi berbeda.
        //  */
        // if (!$this->has_permission('report_closing_inventory_price')) {
        //     show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        // }

        $this->load->model('ReportClosingInventoryPrice_model');
        $this->load->helper(['url', 'form']);
    }

    /**
     * Main page.
     */
    public function index()
    {
        $data['materials'] =
            $this->ReportClosingInventoryPrice_model
                ->get_material_list();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');

        $this->load->view(
            'admin/report_closing_inventory_price/index',
            $data
        );

        $this->load->view('templates/footer');
    }

    /**
     * AJAX: Load report data.
     */
    public function load_data()
    {
        $page = max(1, (int)$this->input->get('page'));
        $limit = (int)$this->input->get('limit');

        if ($limit <= 0) {
            $limit = 20;
        }

        $limit = min($limit, 100);

        $filter = $this->get_filters();

        $total =
            $this->ReportClosingInventoryPrice_model
                ->count_report($filter);

        $pages = max(1, (int)ceil($total / $limit));

        if ($page > $pages) {
            $page = $pages;
        }

        $start = ($page - 1) * $limit;

        $rows =
            $this->ReportClosingInventoryPrice_model
                ->get_report(
                    $limit,
                    $start,
                    $filter
                );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'     => true,
                'rows'       => $rows,
                'page'       => $page,
                'pages'      => $pages,
                'total'      => $total,
                'pagination' => $this->build_pagination(
                    $page,
                    $pages
                )
            ]));
    }

    /**
     * Read filters from GET.
     */
    private function get_filters()
    {
        return [
            'period_from' => $this->normalize_period(
                $this->input->get('period_from', true)
            ),

            'period_to' => $this->normalize_period(
                $this->input->get('period_to', true)
            ),

            'material' => trim(
                (string)$this->input->get('material', true)
            ),

            'search' => trim(
                (string)$this->input->get('search', true)
            )
        ];
    }

    /**
     * Convert YYYY-MM to YYYYMM.
     */
    private function normalize_period($period)
    {
        $period = trim((string)$period);

        if (preg_match('/^\d{4}-\d{2}$/', $period)) {
            $year = (int)substr($period, 0, 4);
            $month = (int)substr($period, 5, 2);

            if ($month >= 1 && $month <= 12) {
                return str_replace('-', '', $period);
            }
        }

        if (preg_match('/^\d{6}$/', $period)) {
            $year = (int)substr($period, 0, 4);
            $month = (int)substr($period, 4, 2);

            if ($month >= 1 && $month <= 12) {
                return $period;
            }
        }

        return null;
    }

    /**
     * Bootstrap pagination.
     */
    private function build_pagination($page, $pages)
    {
        if ($pages <= 1) {
            return '';
        }

        $html = '<nav><ul class="pagination pagination-sm mb-0">';

        $previous = max(1, $page - 1);
        $next = min($pages, $page + 1);

        $html .= '
            <li class="page-item ' .
            ($page <= 1 ? 'disabled' : '') . '">
                <a href="#" class="page-link"
                   data-closing-page="' . $previous . '">
                    Previous
                </a>
            </li>
        ';

        $start = max(1, $page - 2);
        $end = min($pages, $page + 2);

        if ($start > 1) {
            $html .= '
                <li class="page-item">
                    <a href="#" class="page-link"
                       data-closing-page="1">1</a>
                </li>
            ';

            if ($start > 2) {
                $html .= '
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                ';
            }
        }

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $page) ? 'active' : '';

            $html .= '
                <li class="page-item ' . $active . '">
                    <a href="#" class="page-link"
                       data-closing-page="' . $i . '">' .
                       $i . '
                    </a>
                </li>
            ';
        }

        if ($end < $pages) {
            if ($end < $pages - 1) {
                $html .= '
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                ';
            }

            $html .= '
                <li class="page-item">
                    <a href="#" class="page-link"
                       data-closing-page="' . $pages . '">' .
                       $pages . '
                    </a>
                </li>
            ';
        }

        $html .= '
            <li class="page-item ' .
            ($page >= $pages ? 'disabled' : '') . '">
                <a href="#" class="page-link"
                   data-closing-page="' . $next . '">
                    Next
                </a>
            </li>
        ';

        $html .= '</ul></nav>';

        return $html;
    }

    /**
     * Export Excel.
     */
    public function export_excel()
    {
        $filter = $this->get_filters();

        // Retrieve ALL records based on active filters.
        $rows =
            $this->ReportClosingInventoryPrice_model
                ->get_report(null, null, $filter);

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Inventory Price');

        $headers = [
            'Period',
            'Material',
            'Material Name',

            'Beginning Qty',
            'Beginning BW',
            'Beginning Amount',

            'Incoming Qty',
            'Incoming BW',
            'Incoming Amount',

            'Outgoing Qty',
            'Outgoing BW',
            'Outgoing Amount',

            'Ending Qty',
            'Ending BW',
            'Ending Amount',

            'Average BW',
            'Average Cost'
        ];

        $lastColumn = 'Q';

        $sheet->mergeCells('A1:Q1');
        $sheet->setCellValue(
            'A1',
            'INVENTORY PRICE CLOSING REPORT'
        );

        $periodFrom = $filter['period_from']
            ? substr($filter['period_from'], 0, 4) . '-' .
              substr($filter['period_from'], 4, 2)
            : 'All';

        $periodTo = $filter['period_to']
            ? substr($filter['period_to'], 0, 4) . '-' .
              substr($filter['period_to'], 4, 2)
            : 'All';

        $sheet->mergeCells('A2:Q2');
        $sheet->setCellValue(
            'A2',
            'Period: ' . $periodFrom . ' - ' . $periodTo
        );

        $sheet->fromArray($headers, null, 'A4');

        $rowNumber = 5;

        foreach ($rows as $row) {
            $sheet->fromArray([
                $this->format_period($row['YMD']),
                $row['MATERIAL'],
                $row['MATERIAL_NAME'],

                (float)$row['BG_QTY'],
                (float)$row['BG_BW'],
                (float)$row['BG_AMOUNT'],

                (float)$row['IN_QTY'],
                (float)$row['IN_BW'],
                (float)$row['IN_AMOUNT'],

                (float)$row['OUT_QTY'],
                (float)$row['OUT_BW'],
                (float)$row['OUT_AMOUNT'],

                (float)$row['END_QTY'],
                (float)$row['END_BW'],
                (float)$row['END_AMOUNT'],

                (float)$row['AVG_BW'],
                (float)$row['AVG_COST']
            ], null, 'A' . $rowNumber);

            $rowNumber++;
        }

        // Title style.
        $sheet->getStyle('A1:Q1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '1D4ED8']
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center'
            ]
        ]);

        // Header style.
        $sheet->getStyle('A4:Q4')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '334155']
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center'
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => 'thin',
                    'color' => ['rgb' => 'D1D5DB']
                ]
            ]
        ]);

        // Number format.
        if ($rowNumber > 5) {
            $sheet->getStyle('D5:Q' . ($rowNumber - 1))
                ->getNumberFormat()
                ->setFormatCode('#,##0.00;[Red]-#,##0.00');

            $sheet->getStyle('A5:Q' . ($rowNumber - 1))
                ->getAlignment()
                ->setVertical('center');
        }

        foreach (range('A', 'Q') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->freezePane('D5');

        $sheet->setAutoFilter(
            'A4:Q' . max(4, $rowNumber - 1)
        );

        $sheet->getPageSetup()
            ->setOrientation(
                \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
            );

        $sheet->getPageSetup()
            ->setFitToWidth(1);

        $filename =
            'Inventory_Price_Closing_' .
            date('Ymd_His') .
            '.xlsx';

        // Pastikan tidak ada output sebelumnya yang merusak file Excel.
        if (ob_get_length()) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        header(
            'Content-Disposition: attachment; filename="' .
            $filename .
            '"'
        );

        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $writer = new Xlsx($spreadsheet);

        $writer->save('php://output');

        $spreadsheet->disconnectWorksheets();

        exit;
    }

    private function format_period($period)
    {
        $period = (string)$period;

        if (preg_match('/^\d{6}$/', $period)) {
            return substr($period, 0, 4) . '-' .
                   substr($period, 4, 2);
        }

        return $period;
    }
}
