<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Session_model extends CI_Model {
    protected $table = 'user_sessions';
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function getActive($userId) {
        return $this->db->where('user_id', $userId)->where('is_active', true)->where('expired_at >', date('Y-m-d H:i:s'))->get($this->table)->row_array();
    }
    
    public function deactivate($token) {
        return $this->db->where('token', $token)->update($this->table, ['is_active' => false]);
    }
    
    public function deactivateAll($userId) {
        return $this->db->where('user_id', $userId)->update($this->table, ['is_active' => false]);
    }
}