<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {
    protected $table = 'categories';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function getAll() {
        return $this->db->where('is_active', true)->order_by('name', 'ASC')->get($this->table)->result_array();
    }
    
    public function get($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }
    
    public function getByDisability($disabilityType) {
        $this->db->where('is_active', true);
        $this->db->group_start();
        $this->db->where('for_disability', $disabilityType);
        $this->db->or_where('for_disability', 'all');
        $this->db->group_end();
        return $this->db->order_by('name', 'ASC')->get($this->table)->result_array();
    }
}