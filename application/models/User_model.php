<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    protected $table = 'users';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function get($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }
    
    public function getByEmail($email) {
        return $this->db->get_where($this->table, ['email' => $email])->row_array();
    }
    
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    public function getAll($limit = null, $offset = 0, $role = null, $search = null) {
        if ($role) $this->db->where('role', $role);
        if ($search) {
            $this->db->group_start();
            $this->db->like('name', $search);
            $this->db->or_like('email', $search);
            $this->db->group_end();
        }
        if ($limit) $this->db->limit($limit, $offset);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result_array();
    }
    
    public function countAll($role = null, $search = null) {
        if ($role) $this->db->where('role', $role);
        if ($search) {
            $this->db->group_start();
            $this->db->like('name', $search);
            $this->db->or_like('email', $search);
            $this->db->group_end();
        }
        return $this->db->count_all_results($this->table);
    }
    
    public function getStats() {
        $stats = array();
        $stats['total'] = $this->db->count_all($this->table);
        $stats['active'] = $this->db->where('is_active', true)->count_all_results($this->table);
        $stats['verified'] = $this->db->where('is_verified', true)->count_all_results($this->table);
        $stats['admins'] = $this->db->where('role', 'admin')->or_where('role', 'superadmin')->count_all_results($this->table);
        $stats['users'] = $this->db->where('role', 'user')->count_all_results($this->table);
        $stats['managers'] = $this->db->where('role', 'manager')->count_all_results($this->table);
        return $stats;
    }
}