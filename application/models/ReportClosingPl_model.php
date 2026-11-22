<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ReportClosingPl_model extends CI_Model
{
    private $table = 'abc_cl_pl';

    private function base_query()
    {
        $this->db->from($this->table . ' P');
        $this->db->join('cd_account A', 'A.ACCOUNT = P.account_cd', 'left');
        $this->db->join('abc_cd_material I', 'I.material = P.item', 'left');
    }

    private function apply_filters($filters)
    {
        if (!empty($filters['period_from'])) {
            $this->db->where('P.ymd >=', $filters['period_from']);
        }
        if (!empty($filters['period_to'])) {
            $this->db->where('P.ymd <=', $filters['period_to']);
        }
        if (!empty($filters['account'])) {
            $this->db->where('P.account_cd', $filters['account']);
        }
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $this->db->group_start();
            $this->db->like('P.account_cd', $search);
            $this->db->or_like('A.ACCOUNT_NAME', $search);
            $this->db->or_like('P.item', $search);
            $this->db->or_like('I.material_name', $search);
            $this->db->or_like('P.ymd', $search);
            $this->db->or_like('P.plant', $search);
            $this->db->group_end();
        }
    }

    public function get_report($filters, $limit = null, $offset = null)
    {
        $this->db->select('P.plant, P.ymd, P.account_cd, A.ACCOUNT_NAME AS account_name, P.item, I.material_name AS item_name, SUM(P.amount) AS amount', false);
        $this->base_query();
        $this->apply_filters($filters);
        $this->db->group_by(['P.plant', 'P.ymd', 'P.account_cd', 'A.ACCOUNT_NAME', 'P.item', 'I.material_name']);
        $this->db->order_by('P.ymd', 'ASC');
        $this->db->order_by('P.account_cd', 'ASC');
        $this->db->order_by('P.item', 'ASC');
        if ($limit !== null) $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }

    public function count_report($filters)
    {
        $this->db->select('P.plant, P.ymd, P.account_cd, A.ACCOUNT_NAME, P.item, I.material_name', false);
        $this->base_query();
        $this->apply_filters($filters);
        $this->db->group_by(['P.plant', 'P.ymd', 'P.account_cd', 'A.ACCOUNT_NAME', 'P.item', 'I.material_name']);
        return $this->db->get()->num_rows();
    }

    public function get_grand_total($filters)
    {
        $this->db->select('COALESCE(SUM(P.amount), 0) AS grand_total', false);
        $this->base_query();
        $this->apply_filters($filters);
        $row = $this->db->get()->row();
        return $row ? $row->grand_total : 0;
    }

    public function get_account_list()
    {
        $this->db->distinct();
        $this->db->select('P.account_cd, A.ACCOUNT_NAME AS account_name', false);
        $this->db->from($this->table . ' P');
        $this->db->join('cd_account A', 'A.ACCOUNT = P.account_cd', 'left');
        $this->db->order_by('P.account_cd', 'ASC');
        return $this->db->get()->result();
    }
}
