<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class RateLimit {
    protected $CI;
    private $limit_per_hour;
    
    public function __construct() {
        $this->CI =& get_instance();
        $this->limit_per_hour = getenv('RATE_LIMIT_PER_HOUR') ?: 10;
    }
    
    public function check($userId = null) {
        if ($userId === null) {
            $userId = $this->CI->session->userdata('user_id') ?: 0;
        }
        
        $this->CI->db->where('user_id', $userId);
        $this->CI->db->where('activity_type', 'create_report');
        $this->CI->db->where('created_at >=', date('Y-m-d H:i:s', strtotime('-1 hour')));
        $count = $this->CI->db->count_all_results('user_activity');
        
        if ($count >= $this->limit_per_hour) {
            return false;
        }
        
        return true;
    }
    
    public function getRemaining($userId = null) {
        if ($userId === null) {
            $userId = $this->CI->session->userdata('user_id') ?: 0;
        }
        
        $this->CI->db->where('user_id', $userId);
        $this->CI->db->where('activity_type', 'create_report');
        $this->CI->db->where('created_at >=', date('Y-m-d H:i:s', strtotime('-1 hour')));
        $count = $this->CI->db->count_all_results('user_activity');
        
        return max(0, $this->limit_per_hour - $count);
    }
}