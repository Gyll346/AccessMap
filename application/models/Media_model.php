<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Media_model extends CI_Model {
    protected $table = 'media';
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function getByReport($reportId) {
        return $this->db->where('report_id', $reportId)->order_by('is_primary', 'DESC')->get($this->table)->result_array();
    }
    
    public function delete($id) {
        $media = $this->db->get_where($this->table, ['id' => $id])->row_array();
        if ($media) {
            $filePath = FCPATH . $media['file_path'];
            if (file_exists($filePath)) unlink($filePath);
            return $this->db->where('id', $id)->delete($this->table);
        }
        return false;
    }
    
    public function deleteByReport($reportId) {
        $medias = $this->db->where('report_id', $reportId)->get($this->table)->result_array();
        foreach ($medias as $media) {
            $filePath = FCPATH . $media['file_path'];
            if (file_exists($filePath)) unlink($filePath);
        }
        return $this->db->where('report_id', $reportId)->delete($this->table);
    }
}