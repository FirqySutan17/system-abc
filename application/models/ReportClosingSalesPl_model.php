
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ReportClosingSalesPl_model extends CI_Model
{
    private $table = 'abc_cl_sales_pl';

    public function get_material_list()
    {
        return $this->db
            ->select('MATERIAL, MATERIAL_NAME')
            ->from('abc_cd_material')
            ->order_by('MATERIAL', 'ASC')
            ->get()
            ->result();
    }

    private function apply_filters($filters)
    {
        if (!empty($filters['period_from'])) {
            $this->db->where('sp.YMD >=', $filters['period_from']);
        }

        if (!empty($filters['period_to'])) {
            $this->db->where('sp.YMD <=', $filters['period_to']);
        }

        if (!empty($filters['item'])) {
            $this->db->where('sp.ITEM', $filters['item']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $this->db->group_start()
                ->like('sp.PLANT', $search)
                ->or_like('sp.YMD', $search)
                ->or_like('sp.ITEM', $search)
                ->or_like('material.MATERIAL_NAME', $search)
            ->group_end();
        }
    }

    private function build_report_query($filters)
    {
        $this->db
            ->from($this->table . ' sp')
            ->join(
                'abc_cd_material material',
                'material.MATERIAL = sp.ITEM',
                'left'
            );

        $this->apply_filters($filters);
    }

    public function get_report($filters = [], $limit = null, $offset = null)
    {
        $this->db->select("
            sp.PLANT,
            sp.YMD,
            sp.ITEM,
            COALESCE(material.MATERIAL_NAME, sp.ITEM) AS ITEM_NAME,

            sp.BG_QTY,
            sp.BG_BW,
            sp.BG_AMOUNT,

            sp.PR_QTY,
            sp.PR_BW,
            sp.PR_AMOUNT,

            sp.SL_COST_QTY,
            sp.SL_COST_BW,
            sp.SL_COST_AMOUNT,

            sp.END_QTY,
            sp.END_BW,
            sp.END_AMOUNT,

            sp.SL_NET_AMOUNT,
            sp.CULLING_AMOUNT,
            sp.SL_PROFIT
        ", false);

        $this->build_report_query($filters);

        $this->db->order_by('sp.YMD', 'ASC');
        $this->db->order_by('sp.PLANT', 'ASC');
        $this->db->order_by('sp.ITEM', 'ASC');

        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }

        return $this->db->get()->result();
    }

    public function count_report($filters = [])
    {
        $this->db->from($this->table . ' sp')
            ->join(
                'abc_cd_material material',
                'material.MATERIAL = sp.ITEM',
                'left'
            );

        $this->apply_filters($filters);

        return $this->db->count_all_results();
    }
}
