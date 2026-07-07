<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        // Check if user is logged in via session
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model([
            'user_model',
            'report_model',
            'category_model',
            'media_model',
            'comment_model',
            'history_model',
            'duplication_model',
        ]);
    }
    
    public function index() {
        $data['title'] = 'Dashboard - AccessMap';
        $data['page'] = 'dashboard';
        $data['use_chart'] = false;
        $data['use_map'] = false;
        $user = $this->user_model->get($this->session->userdata('user_id'));
        if (!$user) redirect('auth/logout');
        $data['report_stats'] = $this->report_model->getStats();
        $data['recent_reports'] = $this->report_model->getAll(5, 0, ['user_id' => $user['id']]);
        $data['role'] = $this->session->userdata('role');
        $this->load->view('dashboard_layout', $data);
    }
    
    public function map() {
        $data['title'] = 'Peta Aksesibilitas - AccessMap';
        $data['page'] = 'map';
        $data['use_map'] = true;
        $data['use_chart'] = false;
        $data['categories'] = $this->category_model->getAll();
        $data['role'] = $this->session->userdata('role');
        $this->load->view('dashboard_layout', $data);
    }
    
    public function report() {
        $data['title'] = 'Laporkan Hambatan - AccessMap';
        $data['page'] = 'report';
        $data['use_map'] = true;
        $data['use_chart'] = false;
        $data['categories'] = $this->category_model->getAll();
        $data['role'] = $this->session->userdata('role');
        $this->load->view('dashboard_layout', $data);
    }
    
    public function history() {
        $data['title'] = 'Riwayat Saya - AccessMap';
        $data['page'] = 'history';
        $data['use_map'] = false;
        $data['use_chart'] = false;
        $data['role'] = $this->session->userdata('role');
        $user = $this->user_model->get($this->session->userdata('user_id'));
        $data['reports'] = $this->report_model->getAll(50, 0, ['user_id' => $user['id']]);
        $this->load->view('dashboard_layout', $data);
    }
    
    public function settings() {
        $data['title'] = 'Pengaturan - AccessMap';
        $data['page'] = 'settings';
        $data['use_map'] = false;
        $data['use_chart'] = false;
        $data['role'] = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        $data['user'] = $this->user_model->get($user_id);
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->input->post('change_password')) {
                $new_pass = $this->input->post('new_password');
                $confirm = $this->input->post('confirm_password');
                if ($new_pass && $new_pass === $confirm && strlen($new_pass) >= 6) {
                    $this->user_model->update($user_id, ['password' => password_hash($new_pass, PASSWORD_BCRYPT)]);
                    $this->session->set_flashdata('success', 'Password berhasil diubah!');
                } else {
                    $this->session->set_flashdata('error', 'Password tidak cocok atau kurang dari 6 karakter.');
                }
            } else {
                $update = array();
                if ($this->input->post('name')) $update['name'] = $this->input->post('name');
                if ($this->input->post('phone')) $update['phone'] = $this->input->post('phone');
                $update['disability_type'] = $this->input->post('disability_type');
                $this->user_model->update($user_id, $update);
                $this->session->set_userdata('name', $update['name'] ?? $data['user']['name']);
                $this->session->set_flashdata('success', 'Pengaturan berhasil disimpan!');
            }
            redirect('dashboard/settings');
        }
        
        $this->load->view('dashboard_layout', $data);
    }
    
    public function report_detail($id) {
        $data['title'] = 'Detail Laporan - AccessMap';
        $data['page'] = 'report_detail';
        $data['use_map'] = true;
        $data['use_chart'] = false;
        $data['role'] = $this->session->userdata('role');
        $data['report'] = $this->report_model->get($id);
        if (!$data['report']) show_404();
        $data['report']['media'] = $this->media_model->getByReport($id);
        $data['report']['comments'] = $this->comment_model->getByReport($id);
        $data['report']['history'] = $this->history_model->getByReport($id);
        $this->load->view('dashboard_layout', $data);
    }
    
    // Admin pages
    public function admin_dashboard() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin') redirect('dashboard');
        $data['title'] = 'Admin Dashboard - AccessMap';
        $data['page'] = 'admin_dashboard';
        $data['use_chart'] = true;
        $data['use_map'] = false;
        $data['role'] = $role;
        $data['report_stats'] = $this->report_model->getStats();
        $data['user_stats'] = $this->user_model->getStats();
        $data['category_dist'] = $this->report_model->getCategoryDistribution();
        $data['weekly_trend'] = $this->report_model->getWeeklyTrend();
        $this->load->view('dashboard_layout', $data);
    }
    
    public function duplicate_verification() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin') redirect('dashboard');
        $data['title'] = 'Verifikasi Duplikasi - AccessMap';
        $data['page'] = 'duplicate_verification';
        $data['use_chart'] = false;
        $data['use_map'] = false;
        $data['role'] = $role;
        $data['pending'] = $this->duplication_model->getPending();
        $this->load->view('dashboard_layout', $data);
    }
    
    public function manage_reports() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin') redirect('dashboard');
        $data['title'] = 'Kelola Laporan - AccessMap';
        $data['page'] = 'manage_reports';
        $data['use_chart'] = false;
        $data['use_map'] = false;
        $data['role'] = $role;
        $data['reports'] = $this->report_model->getAll(100, 0, []);
        $this->load->view('dashboard_layout', $data);
    }
    
    public function manage_users() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin') redirect('dashboard');
        $data['title'] = 'Kelola Pengguna - AccessMap';
        $data['page'] = 'manage_users';
        $data['use_chart'] = false;
        $data['use_map'] = false;
        $data['role'] = $role;
        $data['users'] = $this->user_model->getAll();
        $this->load->view('dashboard_layout', $data);
    }
    
    public function statistics() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin') redirect('dashboard');
        $data['title'] = 'Statistik - AccessMap';
        $data['page'] = 'statistics';
        $data['use_chart'] = true;
        $data['use_map'] = false;
        $data['role'] = $role;
        $data['report_stats'] = $this->report_model->getStats();
        $data['category_dist'] = $this->report_model->getCategoryDistribution();
        $data['weekly_trend'] = $this->report_model->getWeeklyTrend();
        $this->load->view('dashboard_layout', $data);
    }
    
    public function export_data() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin') redirect('dashboard');
        $data['title'] = 'Export Data - AccessMap';
        $data['page'] = 'export_data';
        $data['use_chart'] = false;
        $data['use_map'] = false;
        $data['role'] = $role;
        $this->load->view('dashboard_layout', $data);
    }
}