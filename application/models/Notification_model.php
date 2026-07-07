<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_model extends CI_Model {
    protected $table = 'notifications';
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function getByUser($userId, $limit = 20, $offset = 0) {
        $this->db->where('user_id', $userId);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get($this->table)->result_array();
    }
    
    public function getUnreadCount($userId) {
        return $this->db->where('user_id', $userId)->where('is_read', false)->count_all_results($this->table);
    }
    
    public function markRead($id, $userId) {
        return $this->db->where('id', $id)->where('user_id', $userId)->update($this->table, ['is_read' => true, 'read_at' => date('Y-m-d H:i:s')]);
    }
    
    public function markAllRead($userId) {
        return $this->db->where('user_id', $userId)->where('is_read', false)->update($this->table, ['is_read' => true, 'read_at' => date('Y-m-d H:i:s')]);
    }
}