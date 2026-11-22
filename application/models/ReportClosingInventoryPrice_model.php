
<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class ReportClosingInventoryPrice_model extends CI_Model
{
    private $table = 'abc_cl_inventory_price';

    /**
     * Material dropdown.
     */
    public function get_material_list()
    {
        return $this->db
            ->select('MATERIAL, MATERIAL_NAME')
            ->from('abc_cd_material')
            ->order_by('MATERIAL', 'ASC')
            ->get()
            ->result();
    }

    /**
     * Apply report filters.
     */
    private function apply_filters($filter = [])
    {
        if (!empty($filter['period_from'])) {
            $this->db->where(
                'ip.YMD >=',
                $filter['period_from']
            );
        }

        if (!empty($filter['period_to'])) {
            $this->db->where(
                'ip.YMD <=',
                $filter['period_to']
            );
        }

        if (!empty($filter['material'])) {
            $this->db->where(
                'ip.MATERIAL',
                $filter['material']
            );
        }

        if (!empty($filter['search'])) {
            $search = trim($filter['search']);

            $this->db->group_start();

            $this->db->like(
                'ip.MATERIAL',
                $search
            );

            $this->db->or_like(
                'material.MATERIAL_NAME',
                $search
            );

            $this->db->or_like(
                'ip.YMD',
                str_replace('-', '', $search)
            );

            $this->db->group_end();
        }
    }

    /**
     * Base query.
     */
    private function build_report_query($filter = [])
    {
        $this->db
            ->from($this->table . ' ip')
            ->join(
                'abc_cd_material material',
                'material.MATERIAL = ip.MATERIAL',
                'left'
            );

        $this->apply_filters($filter);
    }

    /**
     * Get report rows.
     *
     * $limit = null means retrieve all rows (Excel export).
     */
    public function get_report(
        $limit = null,
        $start = null,
        $filter = []
    ) {
        $this->db->select("
            ip.YMD,
            ip.MATERIAL,
            material.MATERIAL_NAME,

            ip.BG_QTY,
            ip.BG_BW,
            ip.BG_AMOUNT,

            ip.IN_QTY,
            ip.IN_BW,
            ip.IN_AMOUNT,

            ip.OUT_QTY,
            ip.OUT_BW,
            ip.OUT_AMOUNT,

            ip.END_QTY,
            ip.END_BW,
            ip.END_AMOUNT,

            ip.AVG_BW,
            ip.AVG_COST
        ", false);

        $this->build_report_query($filter);

        $this->db->order_by('ip.YMD', 'DESC');
        $this->db->order_by('ip.MATERIAL', 'ASC');

        if ($limit !== null) {
            $this->db->limit(
                (int)$limit,
                (int)$start
            );
        }

        return $this->db
            ->get()
            ->result_array();
    }

    /**
     * Count report records.
     */
    public function count_report($filter = [])
    {
        $this->db->select('COUNT(*) AS TOTAL', false);

        $this->build_report_query($filter);

        $result = $this->db
            ->get()
            ->row();

        return $result ? (int)$result->TOTAL : 0;
    }
}
