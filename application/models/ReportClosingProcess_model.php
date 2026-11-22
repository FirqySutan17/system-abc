
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ReportClosingProcess_model extends CI_Model
{
    public function execute_procedure($procedure, $ym)
    {
        // Whitelist prevents arbitrary procedure execution.
        $allowed = [
            'abc_sp_cl_inv_price',
            'abc_sp_cl_cost',
            'abc_sp_cl_sales_pl',
            'abc_sp_cl_pl'
        ];

        if (!in_array($procedure, $allowed, TRUE)) {
            return [
                'status' => false,
                'message' => 'Invalid stored procedure.'
            ];
        }

        $oldDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        $this->db->trans_begin();

        $sql = "CALL {$procedure}(?)";
        $query = $this->db->query($sql, [$ym]);

        if ($query === FALSE) {
            $error = $this->db->error();

            $this->db->trans_rollback();
            $this->db->db_debug = $oldDebug;

            $this->clear_procedure_results();

            return [
                'status' => false,
                'message' => !empty($error['message'])
                    ? $error['message']
                    : 'Stored procedure execution failed.'
            ];
        }

        // Release the first result set.
        if (is_object($query) && method_exists($query, 'free_result')) {
            $query->free_result();
        }

        // Clear any remaining result sets from CALL.
        $this->clear_procedure_results();

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->db->db_debug = $oldDebug;

            return [
                'status' => false,
                'message' => 'Database transaction failed.'
            ];
        }

        $this->db->trans_commit();
        $this->db->db_debug = $oldDebug;

        return [
            'status' => true,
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
}
