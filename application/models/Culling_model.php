<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Culling_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }

    public function get_sales_for_culling($search = '')
    {
        $this->db->select("s.SALES, s.NOTA, s.CUSTOMER,
            COALESCE(c.FULL_NAME, s.CUSTOMER_NAME) AS CUSTOMER_NAME,
            s.PLANT, s.SALES_DATE, SUM(d.JUMLAH) AS TOTAL_QTY,
            SUM(d.BERAT) AS TOTAL_BW, AVG(d.HARGA) AS HARGA,
            MAX(d.CALC_BASIS) AS CALC_BASIS,
            COUNT(DISTINCT d.CALC_BASIS) AS BASIS_COUNT,
            MAX(d.MATERIAL) AS MATERIAL,
            COUNT(DISTINCT d.MATERIAL) AS MATERIAL_COUNT", false)
            ->from('abc_mst_sales s')
            ->join('abc_mst_sales_detail d', 'd.SALES = s.SALES AND d.PLANT = s.PLANT AND d.DELETED IS NULL', 'inner', false)
            ->join('abc_cd_customer c', 'c.CUST = s.CUSTOMER', 'left')
            ->group_start()->where('s.DELETED IS NULL', null, false)->or_where('s.DELETED', '')->or_where('s.DELETED', 'N')->group_end();
        if ($search !== '') {
            $this->db->group_start()
                ->like('s.SALES', $search)
                ->or_like('s.NOTA', $search)
                ->or_like('s.CUSTOMER', $search)
                ->or_like('s.CUSTOMER_NAME', $search)
                ->or_like('c.FULL_NAME', $search)
                ->group_end();
        }
        return $this->db->group_by(['s.SALES','s.PLANT','s.NOTA','s.CUSTOMER','c.FULL_NAME','s.CUSTOMER_NAME','s.SALES_DATE'])
            ->order_by('s.SALES_DATE', 'DESC')->order_by('s.SALES', 'DESC')->limit(20)->get()->result_array();
    }

    public function get_sales_context($sales, $plant, $forUpdate = false)
    {
        $sql = "SELECT s.SALES, s.PLANT, s.REMAIN, s.STATUS,
                    MAX(d.MATERIAL) AS MATERIAL,
                    COUNT(DISTINCT d.MATERIAL) AS MATERIAL_COUNT,
                    MAX(d.CALC_BASIS) AS CALC_BASIS,
                    COUNT(DISTINCT d.CALC_BASIS) AS BASIS_COUNT,
                    AVG(d.HARGA) AS HARGA,
                    SUM(d.JUMLAH) AS TOTAL_QTY,
                    SUM(d.BERAT) AS TOTAL_BW
                FROM abc_mst_sales s
                INNER JOIN abc_mst_sales_detail d
                    ON d.SALES = s.SALES AND d.PLANT = s.PLANT
                    AND d.DELETED IS NULL
                WHERE s.SALES = ? AND s.PLANT = ?
                    AND (s.DELETED IS NULL OR s.DELETED = '' OR s.DELETED = 'N')
                GROUP BY s.SALES, s.PLANT, s.REMAIN, s.STATUS";
        // Aggregate Sales detail dibaca tanpa locking clause; lock header/stock dilakukan
        // pada method khusus saat efek transaksi diterapkan.
        return $this->db->query($sql, [$sales, $plant])->row_array();
    }

    public function get_sales_header_for_update($sales, $plant)
    {
        return $this->db->query(
            "SELECT SALES, PLANT, REMAIN, STATUS FROM abc_mst_sales
             WHERE SALES = ? AND PLANT = ? AND (DELETED IS NULL OR DELETED = '' OR DELETED = 'N')
             FOR UPDATE", [$sales, $plant]
        )->row_array();
    }

    public function update_sales_remain($sales, $plant, $remain, $user)
    {
        return $this->db->where(['SALES' => $sales, 'PLANT' => $plant])->update('abc_mst_sales', [
            'REMAIN' => $remain, 'UPDATED_AT' => date('Y-m-d H:i:s'), 'UPDATED_BY' => $user
        ]);
    }

    public function get_company_stock_for_update($plant, $material)
    {
        return $this->db->query(
            "SELECT PLANT, MATERIAL, QTY, BW, AVG_BW FROM abc_mst_company_stock
             WHERE PLANT = ? AND MATERIAL = ? FOR UPDATE", [$plant, $material]
        )->row_array();
    }

    public function update_company_stock($plant, $material, $qty, $bw, $user)
    {
        $avg = $qty > 0 ? round($bw / $qty, 2) : 0;
        return $this->db->where(['PLANT' => $plant, 'MATERIAL' => $material])->update('abc_mst_company_stock', [
            'QTY' => $qty, 'BW' => $bw, 'AVG_BW' => $avg,
            'UPDATED_AT' => date('Y-m-d H:i:s'), 'UPDATED_BY' => $user
        ]);
    }

    private function stock_card_columns()
    {
        $result = $this->db->query('SHOW COLUMNS FROM abc_trx_company_stock_card');
        $columns = [];
        foreach ($result->result_array() as $row) $columns[] = $row['Field'];
        return $columns;
    }

    private function generate_stock_card_no()
    {
        $prefix = 'CSC' . date('Ymd');
        $row = $this->db->select('CARD_NO')->from('abc_trx_company_stock_card')
            ->like('CARD_NO', $prefix, 'after')->order_by('CARD_NO', 'DESC')->limit(1)->get()->row();
        $seq = $row ? ((int)substr($row->CARD_NO, -4) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function insert_stock_card($plant, $material, $qtyIn, $bwIn, $qtyOut, $bwOut, $referenceNo, $date, $remark, $user)
    {
        $stock = $this->get_company_stock_for_update($plant, $material);
        if (!$stock) throw new Exception('Company Stock tidak ditemukan saat membuat Stock Card.');
        $columns = $this->stock_card_columns();
        $balanceQty = (float)$stock['QTY'];
        $balanceBw = (float)$stock['BW'];
        $avg = $balanceQty > 0 ? round($balanceBw / $balanceQty, 2) : 0;
        $values = [
            'CARD_NO' => $this->generate_stock_card_no(), 'PLANT' => $plant, 'MATERIAL' => $material,
            'TRANSACTION_DATE' => $date, 'REFERENCE_NO' => $referenceNo, 'REFERENCE_TYPE' => 'CULLING',
            'QTY_IN' => $qtyIn, 'BW_IN' => $bwIn, 'QTY_OUT' => $qtyOut, 'BW_OUT' => $bwOut,
            'BALANCE_QTY' => $balanceQty, 'BALANCE_BW' => $balanceBw,
            'BALANCE_AVG_BW' => $avg, 'AVG_BW' => $avg,
            'REMARK' => $remark, 'CREATED_AT' => date('Y-m-d H:i:s'), 'CREATED_BY' => $user
        ];
        $payload = array_intersect_key($values, array_flip($columns));
        if (empty($payload)) throw new Exception('Kolom Stock Card tidak sesuai.');
        return $this->db->insert('abc_trx_company_stock_card', $payload);
    }


    public function resolve_class_out($value)
    {
        return $this->db->select('CODE, CODE_NAME')
            ->from('abc_cd_code')
            ->where('HEAD_CODE', 'CLASS OUT')
            ->where('USE_YN', 'Y')
            ->group_start()
                ->where('CODE', $value)
                ->or_where('UPPER(CODE_NAME)', strtoupper($value), false)
            ->group_end()
            ->limit(1)
            ->get()->row_array();
    }

    public function get_class_out_name($code)
    {
        $row = $this->db->select('CODE_NAME')->from('abc_cd_code')
            ->where('HEAD_CODE', 'CLASS OUT')->where('CODE', $code)->limit(1)->get()->row_array();
        return strtoupper($row['CODE_NAME'] ?? $code);
    }

    public function get_plant_select2()
    {
        return $this->db->select('CODE AS id, CODE_NAME AS text')->from('abc_cd_code')
            ->where('HEAD_CODE', 'PLANT')->where('CODE <>', '*')->where('USE_YN', 'Y')
            ->order_by('CODE_NAME', 'ASC')->get()->result_array();
    }

    public function get_class_out_select2($term = '')
    {
        $this->db->select('CODE AS id, CODE_NAME AS text')->from('abc_cd_code')
            ->where('HEAD_CODE', 'CLASS OUT')->where('CODE <>', '*')->where('USE_YN', 'Y')
            // Dropdown Culling hanya menyediakan dua kategori yang digunakan.
            ->where("UPPER(CODE_NAME) IN ('DIGANTI', 'MATI')", null, false);
        if ($term !== '') $this->db->group_start()->like('CODE', $term)->or_like('CODE_NAME', $term)->group_end();
        return $this->db->order_by('CODE_NAME', 'ASC')->get()->result_array();
    }

    public function get_data($limit, $start, $filters = [])
    {
        $allowed = [
            'CREATED_AT' => 'c.CREATED_AT',
            'ymd'        => 'c.ymd',
            'plant'      => 'c.plant',
            'SALES'      => 'c.SALES',
            'class_out'  => 'c.class_out'
        ];

        $order = $allowed[$filters['order'] ?? ''] ?? 'c.CREATED_AT';
        $dir = strtoupper($filters['dir'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

        $this->db->select("
            c.*,
            p.CODE_NAME AS PLANT_NAME,
            co.CODE_NAME AS CLASS_OUT_NAME,
            s.NOTA AS NOTA
        ", false)
        ->from('abc_mst_culling c')
        ->join(
            'abc_cd_code p',
            "p.CODE = c.plant AND p.HEAD_CODE = 'PLANT'",
            'left',
            false
        )
        ->join(
            'abc_cd_code co',
            "co.CODE = c.class_out AND co.HEAD_CODE = 'CLASS OUT'",
            'left',
            false
        )
        ->join(
            'abc_mst_sales s',
            's.SALES = c.SALES AND s.PLANT = c.plant',
            'left',
            false
        );

        $this->apply_filters($filters);

        return $this->db
            ->order_by($order, $dir)
            ->limit((int)$limit, (int)$start)
            ->get()
            ->result_array();
    }

    public function count_data($filters = [])
    {
        $this->db->from('abc_mst_culling c')
            ->join('abc_cd_code p', "p.CODE = c.plant AND p.HEAD_CODE = 'PLANT'", 'left', false)
            ->join('abc_cd_code co', "co.CODE = c.class_out AND co.HEAD_CODE = 'CLASS OUT'", 'left', false);
        $this->apply_filters($filters);
        return (int)$this->db->count_all_results();
    }

    private function apply_filters($filters)
    {
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $this->db->group_start()->like('c.remark', $search)->or_like('c.SALES', $search)
                ->or_like('p.CODE_NAME', $search)->or_like('co.CODE_NAME', $search)->group_end();
        }
        if (!empty($filters['plant'])) $this->db->where('c.plant', $filters['plant']);
        if (!empty($filters['date_from'])) $this->db->where('c.ymd >=', $filters['date_from']);
        if (!empty($filters['date_to'])) $this->db->where('c.ymd <=', $filters['date_to']);
    }

    public function get_culling_header($idno)
    {
        return $this->db->where('idno', $idno)->get('abc_mst_culling')->row_array();
    }

    public function get_culling_header_for_update($idno)
    {
        return $this->db->query('SELECT * FROM abc_mst_culling WHERE idno = ? FOR UPDATE', [$idno])->row_array();
    }
}
