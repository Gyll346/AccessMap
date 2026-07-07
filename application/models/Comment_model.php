<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Comment_model extends CI_Model {
    protected $table = 'comments';
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function getByReport($reportId) {
        $this->db->select('comments.*, users.name as user_name, users.avatar');
        $this->db->join('users', 'users.id = comments.user_id');
        $this->db->where('comments.report_id', $reportId);
        $this->db->order_by('comments.created_at', 'ASC');
        return $this->db->get($this->table)->result_array();
    }
    
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    public function countByReport($reportId) {
        return $this->db->where('report_id', $reportId)->count_all_results($this->table);
    }
}