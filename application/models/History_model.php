<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class History_model extends CI_Model {
    protected $table = 'report_history';
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function getByReport($reportId) {
        $this->db->select('report_history.*, users.name as user_name');
        $this->db->join('users', 'users.id = report_history.user_id');
        $this->db->where('report_history.report_id', $reportId);
        $this->db->order_by('report_history.created_at', 'DESC');
        return $this->db->get($this->table)->result_array();
    }
}