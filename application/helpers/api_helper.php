<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('getAuthorizationToken')) {
    function getAuthorizationToken() {
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            $parts = explode(' ', $headers['Authorization']);
            if (count($parts) === 2 && $parts[0] === 'Bearer') {
                return $parts[1];
            }
        }
        $CI =& get_instance();
        if ($token = $CI->input->get('token')) {
            return $token;
        }
        if ($token = $CI->input->post('token')) {
            return $token;
        }
        return null;
    }
}

if (!function_exists('verifyJWT')) {
    function verifyJWT() {
        $CI =& get_instance();
        $token = getAuthorizationToken();
        
        if (!$token) {
            return null;
        }
        
        $CI->load->library('jwt');
        $payload = $CI->jwt->decode($token);
        
        if (!$payload) {
            return null;
        }
        
        return $payload;
    }
}

if (!function_exists('requireAuth')) {
    function requireAuth() {
        $payload = verifyJWT();
        if (!$payload) {
            $CI =& get_instance();
            $CI->load->library('response');
            $CI->response->unauthorized('Token tidak valid atau sudah expired');
        }
        return $payload;
    }
}

if (!function_exists('requireAdmin')) {
    function requireAdmin() {
        $payload = requireAuth();
        if (!in_array($payload['role'], array('admin', 'superadmin'))) {
            $CI =& get_instance();
            $CI->load->library('response');
            $CI->response->forbidden('Akses hanya untuk administrator');
        }
        return $payload;
    }
}

if (!function_exists('requireAdminOrManager')) {
    function requireAdminOrManager() {
        $payload = requireAuth();
        if (!in_array($payload['role'], array('admin', 'superadmin', 'manager'))) {
            $CI =& get_instance();
            $CI->load->library('response');
            $CI->response->forbidden('Akses hanya untuk administrator atau manager');
        }
        return $payload;
    }
}

if (!function_exists('logActivity')) {
    function logActivity($userId, $type, $description = null, $metadata = null) {
        $CI =& get_instance();
        $CI->load->model('activity_model');
        
        $data = array(
            'user_id' => $userId,
            'activity_type' => $type,
            'description' => $description,
            'ip_address' => $CI->input->ip_address(),
            'metadata' => $metadata ? json_encode($metadata) : null
        );
        
        $CI->activity_model->create($data);
    }
}

if (!function_exists('sendNotification')) {
    function sendNotification($userId, $type, $title, $message, $link = null) {
        $CI =& get_instance();
        $CI->load->model('notification_model');
        
        $data = array(
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link
        );
        
        $CI->notification_model->create($data);
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date) {
        if (!$date) return '-';
        return date('d M Y H:i', strtotime($date));
    }
}

if (!function_exists('timeAgo')) {
    function timeAgo($timestamp) {
        $time = strtotime($timestamp);
        $diff = time() - $time;
        
        if ($diff < 60) return 'baru saja';
        if ($diff < 3600) return floor($diff / 60) . ' menit lalu';
        if ($diff < 86400) return floor($diff / 3600) . ' jam lalu';
        if ($diff < 2592000) return floor($diff / 86400) . ' hari lalu';
        return date('d M Y', $time);
    }
}

if (!function_exists('getStatusBadge')) {
    function getStatusBadge($status) {
        $badges = array(
            'pending' => 'badge-warning',
            'active' => 'badge-success',
            'investigating' => 'badge-info',
            'duplicate' => 'badge-secondary',
            'rejected' => 'badge-danger',
            'resolved' => 'badge-primary',
            'archived' => 'badge-dark'
        );
        $class = isset($badges[$status]) ? $badges[$status] : 'badge-secondary';
        return '<span class="badge ' . $class . '">' . ucfirst($status) . '</span>';
    }
}

if (!function_exists('getPriorityBadge')) {
    function getPriorityBadge($priority) {
        $badges = array(
            'low' => 'badge-success',
            'medium' => 'badge-warning',
            'high' => 'badge-danger',
            'critical' => 'badge-dark'
        );
        $class = isset($badges[$priority]) ? $badges[$priority] : 'badge-secondary';
        return '<span class="badge ' . $class . '">' . ucfirst($priority) . '</span>';
    }
}