<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Duplication_model extends CI_Model {
    protected $table = 'duplication_log';
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function getPending() {
        $this->db->select('duplication_log.*, r1.title as report_1_title, r2.title as report_2_title, r1.description as report_1_desc, r2.description as report_2_desc');
        $this->db->join('reports r1', 'r1.id = duplication_log.report_1_id');
        $this->db->join('reports r2', 'r2.id = duplication_log.report_2_id');
        $this->db->where('duplication_log.decision', 'pending');
        $this->db->order_by('duplication_log.similarity_score', 'DESC');
        return $this->db->get($this->table)->result_array();
    }
    
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    public function getByReport($reportId) {
        $this->db->where('report_1_id', $reportId);
        $this->db->or_where('report_2_id', $reportId);
        return $this->db->get($this->table)->result_array();
    }
}