<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {
    protected $table = 'reports';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function get($id) {
        $this->db->select('reports.*, categories.name as category_name, categories.icon as category_icon, categories.color as category_color, categories.for_disability, users.name as user_name');
        $this->db->join('categories', 'categories.id = reports.category_id');
        $this->db->join('users', 'users.id = reports.user_id');
        return $this->db->get_where($this->table, ['reports.id' => $id])->row_array();
    }
    
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    public function getAll($limit = null, $offset = 0, $filters = array()) {
        $this->db->select('reports.*, categories.name as category_name, categories.icon as category_icon, categories.color as category_color, categories.for_disability, users.name as user_name');
        $this->db->join('categories', 'categories.id = reports.category_id');
        $this->db->join('users', 'users.id = reports.user_id');
        
        if (!empty($filters['status'])) $this->db->where('reports.status', $filters['status']);
        if (!empty($filters['category_id'])) $this->db->where('reports.category_id', $filters['category_id']);
        if (!empty($filters['priority'])) $this->db->where('reports.priority', $filters['priority']);
        if (!empty($filters['user_id'])) $this->db->where('reports.user_id', $filters['user_id']);
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('reports.title', $filters['search']);
            $this->db->or_like('reports.description', $filters['search']);
            $this->db->or_like('reports.address', $filters['search']);
            $this->db->group_end();
        }
        if (!empty($filters['reporter'])) {
            $this->db->like('users.name', $filters['reporter']);
        }
        if (!empty($filters['is_ai_flagged'])) $this->db->where('reports.is_ai_flagged', true);
        if (!empty($filters['date_from'])) $this->db->where('reports.created_at >=', $filters['date_from'] . ' 00:00:00');
        if (!empty($filters['date_to'])) $this->db->where('reports.created_at <=', $filters['date_to'] . ' 23:59:59');
        
        if ($limit) $this->db->limit($limit, $offset);
        $this->db->order_by('reports.created_at', 'DESC');
        return $this->db->get($this->table)->result_array();
    }
    
    public function countAll($filters = array()) {
        $this->db->join('categories', 'categories.id = reports.category_id');
        $this->db->join('users', 'users.id = reports.user_id');
        
        if (!empty($filters['status'])) $this->db->where('reports.status', $filters['status']);
        if (!empty($filters['category_id'])) $this->db->where('reports.category_id', $filters['category_id']);
        if (!empty($filters['user_id'])) $this->db->where('reports.user_id', $filters['user_id']);
        if (!empty($filters['is_ai_flagged'])) $this->db->where('reports.is_ai_flagged', true);
        
        return $this->db->count_all_results($this->table);
    }
    
    public function getNearby($lat, $lng, $radius = 5) {
        $sql = "SELECT reports.*, categories.name as category_name, categories.icon as category_icon, categories.color as category_color,
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance
                FROM reports 
                JOIN categories ON categories.id = reports.category_id
                WHERE reports.status IN ('active', 'investigating')
                HAVING distance <= ?
                ORDER BY distance";
        return $this->db->query($sql, array($lat, $lng, $lat, $radius))->result_array();
    }
    
    public function getStats() {
        $stats = array();
        $stats['total'] = $this->db->count_all($this->table);
        $stats['active'] = $this->db->where('status', 'active')->count_all_results($this->table);
        $stats['pending'] = $this->db->where('status', 'pending')->count_all_results($this->table);
        $stats['resolved'] = $this->db->where('status', 'resolved')->count_all_results($this->table);
        $stats['investigating'] = $this->db->where('status', 'investigating')->count_all_results($this->table);
        $stats['duplicate'] = $this->db->where('status', 'duplicate')->count_all_results($this->table);
        $stats['rejected'] = $this->db->where('status', 'rejected')->count_all_results($this->table);
        $stats['ai_flagged'] = $this->db->where('is_ai_flagged', true)->count_all_results($this->table);
        return $stats;
    }
    
    public function getCategoryDistribution() {
        $this->db->select('categories.name, categories.color, COUNT(reports.id) as total');
        $this->db->join('categories', 'categories.id = reports.category_id');
        $this->db->group_by('reports.category_id');
        $this->db->order_by('total', 'DESC');
        return $this->db->get($this->table)->result_array();
    }
    
    public function getWeeklyTrend() {
        $sql = "SELECT DATE(created_at) as date, COUNT(*) as total 
                FROM reports 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY DATE(created_at)
                ORDER BY date";
        return $this->db->query($sql)->result_array();
    }
    
    public function incrementView($id) {
        return $this->db->set('view_count', 'view_count+1', FALSE)->where('id', $id)->update($this->table);
    }
}