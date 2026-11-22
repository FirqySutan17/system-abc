
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ReportStockOpname_model extends CI_Model
{
    private $stock_table = 'abc_mst_company_stock';
    private $card_table  = 'abc_trx_company_stock_card';

    /**
     * Base query untuk laporan.
     */
    private function base_query($filters)
    {
        $date_from = $filters['date_from'];

        // Date To dibuat exclusive agar seluruh jam pada Date To masuk.
        $date_to_exclusive = date(
            'Y-m-d',
            strtotime($filters['date_to'] . ' +1 day')
        );

        $begin_card_sql = "
            SELECT C1.CARD_NO
            FROM {$this->card_table} C1
            WHERE
                C1.PLANT COLLATE utf8mb4_unicode_ci =
                S.PLANT COLLATE utf8mb4_unicode_ci

                AND C1.MATERIAL COLLATE utf8mb4_unicode_ci =
                S.MATERIAL COLLATE utf8mb4_unicode_ci

                AND C1.TRANSACTION_DATE < " .
                $this->db->escape($date_from) . "

            ORDER BY
                C1.TRANSACTION_DATE DESC,
                C1.CARD_NO DESC

            LIMIT 1
        ";

        $this->db->from($this->stock_table . ' S');

        // Join material master.
        $this->db->join(
            'abc_cd_material M',
            'M.material COLLATE utf8mb4_unicode_ci =
             S.MATERIAL COLLATE utf8mb4_unicode_ci',
            'left',
            false
        );

        // Begin balance: transaksi terakhir sebelum Date From.
        $this->db->join(
            $this->card_table . ' B',
            'B.CARD_NO = (' . $begin_card_sql . ')',
            'left',
            false
        );

        // Movement: In dan Out selama periode.
        $movement_sql = "
            (
                SELECT
                    T.PLANT,
                    T.MATERIAL,

                    SUM(T.QTY_IN) AS IN_QTY,
                    SUM(T.QTY_OUT) AS OUT_QTY,

                    SUM(T.BW_IN) AS IN_BW,
                    SUM(T.BW_OUT) AS OUT_BW,

                    COUNT(*) AS TRANSACTION_COUNT

                FROM {$this->card_table} T

                WHERE
                    T.TRANSACTION_DATE >= " .
                    $this->db->escape($date_from) . "

                    AND T.TRANSACTION_DATE < " .
                    $this->db->escape($date_to_exclusive) . "

                GROUP BY
                    T.PLANT,
                    T.MATERIAL
            ) T
        ";

        $this->db->join(
            $movement_sql,
            "T.PLANT COLLATE utf8mb4_unicode_ci =
             S.PLANT COLLATE utf8mb4_unicode_ci

             AND T.MATERIAL COLLATE utf8mb4_unicode_ci =
             S.MATERIAL COLLATE utf8mb4_unicode_ci",
            'left',
            false
        );

        // Master stock aktif.
        $this->db->group_start();
            $this->db->where('S.DELETED IS NULL', null, false);
            $this->db->or_where('S.DELETED <>', '1');
        $this->db->group_end();

        // Filter Plant.
        if (!empty($filters['plant'])) {
            $this->db->where('S.PLANT', $filters['plant']);
        }

        // Filter Material.
        if (!empty($filters['material'])) {
            $this->db->where('S.MATERIAL', $filters['material']);
        }

        // Search.
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $this->db->group_start();
                $this->db->like('S.PLANT', $search);
                $this->db->or_like('S.MATERIAL', $search);
                $this->db->or_like('M.material_name', $search);
            $this->db->group_end();
        }
    }

    /**
     * Select fields laporan.
     */
    private function select_report_fields()
    {
        $this->db->select("
            S.STOCK_ID AS stock_id,
            S.PLANT AS plant,
            S.MATERIAL AS material,
            M.material_name AS material_name,

            B.TRANSACTION_DATE AS begin_last_transaction,

            COALESCE(B.BALANCE_QTY, 0) AS begin_qty,
            COALESCE(T.IN_QTY, 0) AS in_qty,
            COALESCE(T.OUT_QTY, 0) AS out_qty,

            (
                COALESCE(B.BALANCE_QTY, 0)
                + COALESCE(T.IN_QTY, 0)
                - COALESCE(T.OUT_QTY, 0)
            ) AS end_qty,

            COALESCE(B.BALANCE_BW, 0) AS begin_bw,
            COALESCE(T.IN_BW, 0) AS in_bw,
            COALESCE(T.OUT_BW, 0) AS out_bw,

            (
                COALESCE(B.BALANCE_BW, 0)
                + COALESCE(T.IN_BW, 0)
                - COALESCE(T.OUT_BW, 0)
            ) AS end_bw,

            CASE
                WHEN (
                    COALESCE(B.BALANCE_QTY, 0)
                    + COALESCE(T.IN_QTY, 0)
                    - COALESCE(T.OUT_QTY, 0)
                ) <> 0

                THEN (
                    COALESCE(B.BALANCE_BW, 0)
                    + COALESCE(T.IN_BW, 0)
                    - COALESCE(T.OUT_BW, 0)
                ) / (
                    COALESCE(B.BALANCE_QTY, 0)
                    + COALESCE(T.IN_QTY, 0)
                    - COALESCE(T.OUT_QTY, 0)
                )

                ELSE 0
            END AS end_avg_bw,

            COALESCE(T.TRANSACTION_COUNT, 0)
                AS transaction_count

        ", false);
    }

    /**
     * Get report data.
     */
    public function get_report($filters, $limit = null, $offset = 0)
    {
        $this->base_query($filters);
        $this->select_report_fields();

        $this->db->order_by('S.PLANT', 'ASC');
        $this->db->order_by('S.MATERIAL', 'ASC');

        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get()->result_array();
    }

    /**
     * Count report.
     */
    public function count_report($filters)
    {
        $this->base_query($filters);

        $this->db->select(
            'COUNT(DISTINCT S.STOCK_ID) AS total',
            false
        );

        $row = $this->db->get()->row_array();

        return (int) ($row['total'] ?? 0);
    }

    /**
     * Summary report.
     */
    public function get_summary($filters)
    {
        $this->base_query($filters);

        $this->db->select("
            COUNT(DISTINCT S.STOCK_ID) AS total_materials,

            SUM(COALESCE(B.BALANCE_QTY, 0)) AS begin_qty,
            SUM(COALESCE(T.IN_QTY, 0)) AS in_qty,
            SUM(COALESCE(T.OUT_QTY, 0)) AS out_qty,

            SUM(
                COALESCE(B.BALANCE_QTY, 0)
                + COALESCE(T.IN_QTY, 0)
                - COALESCE(T.OUT_QTY, 0)
            ) AS end_qty,

            SUM(COALESCE(B.BALANCE_BW, 0)) AS begin_bw,
            SUM(COALESCE(T.IN_BW, 0)) AS in_bw,
            SUM(COALESCE(T.OUT_BW, 0)) AS out_bw,

            SUM(
                COALESCE(B.BALANCE_BW, 0)
                + COALESCE(T.IN_BW, 0)
                - COALESCE(T.OUT_BW, 0)
            ) AS end_bw

        ", false);

        $row = $this->db->get()->row_array();

        $fields = [
            'total_materials',
            'begin_qty',
            'in_qty',
            'out_qty',
            'end_qty',
            'begin_bw',
            'in_bw',
            'out_bw',
            'end_bw'
        ];

        foreach ($fields as $field) {
            if (!isset($row[$field]) || $row[$field] === null) {
                $row[$field] = 0;
            }
        }

        return $row;
    }

    /**
     * Plant dropdown.
     */
    public function get_plant_list()
    {
        return $this->db
            ->distinct()
            ->select('PLANT AS plant')
            ->from($this->stock_table)
            ->group_start()
                ->where('DELETED IS NULL', null, false)
                ->or_where('DELETED <>', '1')
            ->group_end()
            ->order_by('PLANT', 'ASC')
            ->get()
            ->result_array();
    }

    /**
     * Material dropdown.
     */
    public function get_material_list()
    {
        return $this->db
            ->distinct()
            ->select("
                S.MATERIAL AS material,
                M.material_name AS material_name
            ")
            ->from($this->stock_table . ' S')
            ->join(
                'abc_cd_material M',
                'M.material COLLATE utf8mb4_unicode_ci =
                 S.MATERIAL COLLATE utf8mb4_unicode_ci',
                'left',
                false
            )
            ->group_start()
                ->where('S.DELETED IS NULL', null, false)
                ->or_where('S.DELETED <>', '1')
            ->group_end()
            ->order_by('S.MATERIAL', 'ASC')
            ->get()
            ->result_array();
    }
}
