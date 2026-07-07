<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Embedding_model extends CI_Model {
    protected $table = 'ai_embedding';
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function getByReport($reportId) {
        return $this->db->get_where($this->table, ['report_id' => $reportId])->row_array();
    }
    
    public function getAll() {
        return $this->db->get($this->table)->result_array();
    }
    
    public function update($reportId, $data) {
        return $this->db->where('report_id', $reportId)->update($this->table, $data);
    }
    
    public function deleteByReport($reportId) {
        return $this->db->where('report_id', $reportId)->delete($this->table);
    }
}