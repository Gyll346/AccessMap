<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library(['response', 'form_validation']);
        $this->load->model([
            'user_model',
            'report_model',
            'history_model',
            'duplication_model',
        ]);
    }
    
    public function dashboard() {
        requireAdminOrManager();
        
        $reportStats = $this->report_model->getStats();
        $userStats = $this->user_model->getStats();
        $categoryDist = $this->report_model->getCategoryDistribution();
        $weeklyTrend = $this->report_model->getWeeklyTrend();
        $pendingDuplicates = count($this->duplication_model->getPending());
        
        $this->response->success([
            'report_stats' => $reportStats,
            'user_stats' => $userStats,
            'category_distribution' => $categoryDist,
            'weekly_trend' => $weeklyTrend,
            'pending_duplicates' => $pendingDuplicates
        ]);
    }
    
    public function reports() {
        requireAdminOrManager();
        
        $filters = [];
        if ($s = $this->input->get('status')) $filters['status'] = $s;
        if ($c = $this->input->get('category_id')) $filters['category_id'] = $c;
        if ($u = $this->input->get('user_id')) $filters['user_id'] = $u;
        if ($sr = $this->input->get('search')) $filters['search'] = $sr;
        if ($this->input->get('ai_flagged')) $filters['is_ai_flagged'] = true;
        
        $page = max(1, $this->input->get('page') ?: 1);
        $limit = min(100, $this->input->get('limit') ?: 50);
        $offset = ($page - 1) * $limit;
        
        $reports = $this->report_model->getAll($limit, $offset, $filters);
        $total = $this->report_model->countAll($filters);
        
        $this->response->success([
            'data' => $reports,
            'pagination' => [
                'current_page' => $page, 'per_page' => $limit,
                'total' => $total, 'total_pages' => ceil($total / $limit)
            ]
        ]);
    }
    
    public function update_status($id) {
        requireAdmin();
        
        $report = $this->report_model->get($id);
        if (!$report) $this->response->notFound('Laporan tidak ditemukan');
        
        $newStatus = $this->input->post('status');
        $oldStatus = $report['status'];
        
        $this->report_model->update($id, ['status' => $newStatus]);
        
        $this->history_model->create([
            'report_id' => $id,
            'user_id' => $this->session->userdata('user_id'),
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $this->input->post('notes'),
            'ip_address' => $this->input->ip_address()
        ]);
        
        $this->response->success(null, 'Status laporan berhasil diperbarui');
    }
    
    public function users() {
        requireAdminOrManager();
        
        $page = max(1, $this->input->get('page') ?: 1);
        $limit = min(100, $this->input->get('limit') ?: 50);
        $offset = ($page - 1) * $limit;
        
        $users = $this->user_model->getAll(
            $limit, $offset,
            $this->input->get('role'),
            $this->input->get('search')
        );
        $total = $this->user_model->countAll(
            $this->input->get('role'),
            $this->input->get('search')
        );
        
        $this->response->success([
            'data' => $users,
            'pagination' => [
                'current_page' => $page, 'per_page' => $limit,
                'total' => $total, 'total_pages' => ceil($total / $limit)
            ]
        ]);
    }
    
    public function update_user($id) {
        requireAdminOrManager();
        
        $user = $this->user_model->get($id);
        if (!$user) $this->response->notFound('Pengguna tidak ditemukan');
        
        $data = [];
        if ($this->input->post('role')) $data['role'] = $this->input->post('role');
        if ($this->input->post('is_active') !== null) $data['is_active'] = $this->input->post('is_active');
        if ($this->input->post('is_verified') !== null) $data['is_verified'] = $this->input->post('is_verified');
        
        if (!empty($data)) {
            $this->user_model->update($id, $data);
        }
        
        $this->response->success(null, 'Pengguna berhasil diperbarui');
    }
    
    public function verify_duplicate() {
        requireAdmin();
        
        $logId = $this->input->post('log_id');
        $decision = $this->input->post('decision');
        
        $log = $this->db->get_where('duplication_log', ['id' => $logId])->row_array();
        if (!$log) $this->response->notFound('Log duplikasi tidak ditemukan');
        
        $this->duplication_model->update($logId, [
            'decision' => $decision,
            'admin_id' => $this->session->userdata('user_id'),
            'notes' => $this->input->post('notes'),
            'decided_at' => date('Y-m-d H:i:s')
        ]);
        
        if ($decision === 'merge' || $decision === 'mark_duplicate') {
            $this->report_model->update($log['report_1_id'], ['status' => 'duplicate', 'merged_with' => $log['report_2_id']]);
        } elseif ($decision === 'reject') {
            $this->report_model->update($log['report_1_id'], ['is_ai_flagged' => false, 'status' => 'active']);
        }
        
        $this->response->success(null, 'Keputusan duplikasi berhasil disimpan');
    }
    
    public function export() {
        // Use session-based auth instead of JWT
        $CI =& get_instance();
        $CI->load->library('session');
        $role = $CI->session->userdata('role');
        if (!in_array($role, ['admin', 'superadmin'])) {
            $CI->response->unauthorized('Akses hanya untuk administrator');
        }
        
        $filters = [];
        if ($s = $this->input->get('status')) $filters['status'] = $s;
        if ($df = $this->input->get('date_from')) $filters['date_from'] = $df;
        if ($dt = $this->input->get('date_to')) $filters['date_to'] = $dt;
        
        $reports = $this->report_model->getAll(null, 0, $filters);
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="accessmap-reports-' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Judul', 'Kategori', 'Deskripsi', 'Latitude', 'Longitude', 'Alamat', 'Status', 'Prioritas', 'Dibuat Oleh', 'Tanggal']);
        
        foreach ($reports as $r) {
            fputcsv($output, [
                $r['id'], $r['title'], $r['category_name'], $r['description'],
                $r['latitude'], $r['longitude'], $r['address'], $r['status'],
                $r['priority'], $r['user_name'], $r['created_at']
            ]);
        }
        fclose($output);
        exit;
    }
}