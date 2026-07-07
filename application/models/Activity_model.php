<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_model extends CI_Model {
    protected $table = 'user_activity';
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function getByUser($userId, $limit = 50, $offset = 0) {
        $this->db->where('user_id', $userId);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get($this->table)->result_array();
    }
    
    public function getRecent($limit = 20) {
        $this->db->select('user_activity.*, users.name as user_name');
        $this->db->join('users', 'users.id = user_activity.user_id');
        $this->db->order_by('user_activity.created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result_array();
    }
}