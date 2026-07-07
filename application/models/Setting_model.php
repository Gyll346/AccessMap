<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model {
    protected $table = 'settings';
    
    public function get($key) {
        $row = $this->db->get_where($this->table, ['setting_key' => $key])->row_array();
        return $row ? $row['setting_value'] : null;
    }
    
    public function set($key, $value, $group = 'general') {
        $existing = $this->db->get_where($this->table, ['setting_key' => $key])->row_array();
        if ($existing) {
            return $this->db->where('setting_key', $key)->update($this->table, ['setting_value' => $value]);
        } else {
            return $this->db->insert($this->table, ['setting_key' => $key, 'setting_value' => $value, 'setting_group' => $group]);
        }
    }
    
    public function getByGroup($group) {
        return $this->db->where('setting_group', $group)->get($this->table)->result_array();
    }
    
    public function getAll() {
        return $this->db->get($this->table)->result_array();
    }
}