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
            'embedding_model',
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
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->form_validation->set_rules('title', 'Judul', 'required|max_length[200]');
            $this->form_validation->set_rules('category_id', 'Kategori', 'required|numeric');
            $this->form_validation->set_rules('description', 'Deskripsi', 'required');
            $this->form_validation->set_rules('lat', 'Latitude', 'required|numeric');
            $this->form_validation->set_rules('lng', 'Longitude', 'required|numeric');
            
            if ($this->form_validation->run()) {
                $insert = array(
                    'user_id' => $this->session->userdata('user_id'),
                    'category_id' => $this->input->post('category_id'),
                    'title' => $this->input->post('title'),
                    'description' => $this->input->post('description'),
                    'latitude' => $this->input->post('lat'),
                    'longitude' => $this->input->post('lng'),
                    'address' => $this->input->post('address'),
                    'priority' => 'medium',
                    'severity' => $this->input->post('severity') ?: 'moderate',
                    'status' => 'pending'
                );
                
                $reportId = $this->report_model->create($insert);
                
                // Handle file upload
                if (!empty($_FILES['photo']['name'])) {
                    $config['upload_path'] = './uploads/reports/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['max_size'] = 5120;
                    $config['encrypt_name'] = TRUE;
                    
                    $this->load->library('upload', $config);
                    
                    if ($this->upload->do_upload('photo')) {
                        $uploadData = $this->upload->data();
                        $this->media_model->create(array(
                            'report_id' => $reportId,
                            'file_path' => 'uploads/reports/' . $uploadData['file_name'],
                            'file_name' => $uploadData['orig_name'],
                            'file_type' => $uploadData['file_type'],
                            'file_size' => $uploadData['file_size'],
                            'is_primary' => true
                        ));
                    }
                }
                
                $this->load->library('llm7');
                $existingEmbeddings = $this->embedding_model->getAll();
                $aiResult = $this->llm7->checkDuplicate($insert['description'], $existingEmbeddings);
                
                if ($aiResult['success'] && $aiResult['is_duplicate']) {
                    $this->report_model->update($reportId, [
                        'is_ai_flagged' => true,
                        'similarity_score' => $aiResult['similarity_score']
                    ]);
                    $this->duplication_model->create([
                        'report_1_id' => $reportId,
                        'report_2_id' => $aiResult['most_similar_id'],
                        'similarity_score' => $aiResult['similarity_score'],
                        'ai_confidence' => $aiResult['similarity_score']
                    ]);
                    $this->embedding_model->create([
                        'report_id' => $reportId,
                        'embedding_vector' => json_encode($aiResult['embedding']),
                        'token_usage' => $aiResult['token_usage']
                    ]);
                    $this->session->set_flashdata('success', 'Laporan berhasil dikirim dan terdeteksi berpotensi duplikat. Menunggu verifikasi admin.');
                } else {
                    $this->report_model->update($reportId, ['status' => 'active']);
                    if ($aiResult['success']) {
                        $this->embedding_model->create([
                            'report_id' => $reportId,
                            'embedding_vector' => json_encode($aiResult['embedding']),
                            'token_usage' => $aiResult['token_usage']
                        ]);
                    }
                    $this->session->set_flashdata('success', 'Laporan berhasil dikirim!');
                }
                
                logActivity($this->session->userdata('user_id'), 'create_report', 'Membuat laporan: ' . $insert['title']);
                redirect('dashboard/history');
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
        }
        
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
        if ($role !== 'admin' && $role !== 'superadmin' && $role !== 'manager') redirect('dashboard');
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
        
        // Handle POST - generate recommendation or mark reviewed
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reportId = $this->input->post('report_id');
            
            if ($this->input->post('generate_recommendation')) {
                $report = $this->report_model->get($reportId);
                if ($report) {
                    $this->load->library('llm7');
                    $aiResult = $this->llm7->generateRecommendation($report);
                    
                    if ($aiResult['success']) {
                        // Store recommendation in report's admin_notes
                        $this->report_model->update($reportId, [
                            'admin_notes' => $aiResult['recommendation']
                        ]);
                        $this->session->set_flashdata('success', 'Rekomendasi AI berhasil dibuat!');
                    } else {
                        $this->session->set_flashdata('error', 'Gagal menghasilkan rekomendasi AI.');
                    }
                }
            }
            
            if ($this->input->post('mark_reviewed')) {
                $this->report_model->update($reportId, ['admin_notes' => 'reviewed']);
                $this->session->set_flashdata('success', 'Laporan ditandai sudah ditinjau.');
            }
            
            redirect('admin/duplicate-verification');
        }
        
        // Get ALL reports that need recommendations (not yet reviewed)
        $allReports = $this->report_model->getAll(null, 0, []);
        $pending = array();
        foreach ($allReports as $r) {
            if ($r['admin_notes'] !== 'reviewed') {
                $r['recommendation'] = ($r['admin_notes'] && $r['admin_notes'] !== 'reviewed') ? $r['admin_notes'] : null;
                $pending[] = $r;
            }
        }
        
        $data['title'] = 'Rekomendasi Perbaikan AI - AccessMap';
        $data['page'] = 'duplicate_verification';
        $data['use_chart'] = false;
        $data['use_map'] = false;
        $data['role'] = $role;
        $data['pending'] = $pending;
        $this->load->view('dashboard_layout', $data);
    }
    
    public function manage_reports() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin') redirect('dashboard');
        
        // Handle POST - update status
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reportId = $this->input->post('report_id');
            $newStatus = $this->input->post('status');
            if ($reportId && $newStatus) {
                $report = $this->report_model->get($reportId);
                if ($report) {
                    $this->report_model->update($reportId, ['status' => $newStatus]);
                    $this->history_model->create([
                        'report_id' => $reportId,
                        'user_id' => $this->session->userdata('user_id'),
                        'old_status' => $report['status'],
                        'new_status' => $newStatus,
                        'ip_address' => $this->input->ip_address()
                    ]);
                    $this->session->set_flashdata('success', 'Status laporan berhasil diubah');
                }
            }
            redirect('admin/manage-reports');
        }
        
        // Build filters from GET parameters
        $filters = [];
        if ($search = $this->input->get('search')) {
            $filters['search'] = $search;
        }
        if ($reporter = $this->input->get('reporter')) {
            $filters['reporter'] = $reporter;
        }
        if ($category_id = $this->input->get('category_id')) {
            $filters['category_id'] = $category_id;
        }
        if ($status = $this->input->get('status')) {
            $filters['status'] = $status;
        }
        
        $data['title'] = 'Kelola Laporan - AccessMap';
        $data['page'] = 'manage_reports';
        $data['use_chart'] = false;
        $data['use_map'] = false;
        $data['role'] = $role;
        $data['categories'] = $this->category_model->getAll();
        $data['reports'] = $this->report_model->getAll(100, 0, $filters);
        $this->load->view('dashboard_layout', $data);
    }
    
    public function manage_users() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin' && $role !== 'manager') redirect('dashboard');
        
        // Handle POST actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $this->input->post('action');
            $userId = $this->input->post('user_id');
            
            if ($action === 'add') {
                $this->form_validation->set_rules('name', 'Nama', 'required|max_length[100]');
                $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
                $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
                $this->form_validation->set_rules('role', 'Role', 'required|in_list[user,manager,admin]');
                
                if ($this->form_validation->run()) {
                    $insertData = [
                        'name' => $this->input->post('name'),
                        'email' => $this->input->post('email'),
                        'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                        'role' => $this->input->post('role'),
                        'disability_type' => $this->input->post('disability_type') ?: null,
                        'is_verified' => $this->input->post('is_verified') ? 1 : 0,
                        'is_active' => $this->input->post('is_active') ? 1 : 0
                    ];
                    $newUserId = $this->user_model->create($insertData);
                    
                    // Also create user profile
                    $this->db->insert('user_profiles', ['user_id' => $newUserId]);
                    
                    $this->session->set_flashdata('success', 'Pengguna baru berhasil ditambahkan');
                } else {
                    $this->session->set_flashdata('error', strip_tags(validation_errors()));
                }
            } elseif ($action === 'edit') {
                $this->form_validation->set_rules('name', 'Nama', 'required|max_length[100]');
                $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
                $this->form_validation->set_rules('role', 'Role', 'required|in_list[user,manager,admin]');
                
                if ($this->form_validation->run()) {
                    // Check if email unique except current user
                    $existing = $this->user_model->getByEmail($this->input->post('email'));
                    if ($existing && $existing['id'] != $userId) {
                        $this->session->set_flashdata('error', 'Email sudah digunakan oleh pengguna lain');
                    } else {
                        $updateData = [
                            'name' => $this->input->post('name'),
                            'email' => $this->input->post('email'),
                            'role' => $this->input->post('role'),
                            'disability_type' => $this->input->post('disability_type') ?: null,
                            'is_verified' => $this->input->post('is_verified') ? 1 : 0,
                            'is_active' => $this->input->post('is_active') ? 1 : 0
                        ];
                        
                        $password = $this->input->post('password');
                        if (!empty($password)) {
                            if (strlen($password) >= 6) {
                                $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
                            } else {
                                $this->session->set_flashdata('error', 'Password minimal 6 karakter');
                                redirect('admin/manage-users');
                            }
                        }
                        
                        $this->user_model->update($userId, $updateData);
                        $this->session->set_flashdata('success', 'Detail pengguna berhasil diperbarui');
                    }
                } else {
                    $this->session->set_flashdata('error', strip_tags(validation_errors()));
                }
            } elseif ($this->input->post('role')) {
                $this->user_model->update($userId, ['role' => $this->input->post('role')]);
                $this->session->set_flashdata('success', 'Role pengguna berhasil diubah');
            } elseif ($this->input->post('toggle_active')) {
                $user = $this->user_model->get($userId);
                $this->user_model->update($userId, ['is_active' => !$user['is_active']]);
                $this->session->set_flashdata('success', 'Status pengguna berhasil diubah');
            }
            redirect('admin/manage-users');
        }
        
        $search = $this->input->get('search');
        $data['title'] = 'Kelola Pengguna - AccessMap';
        $data['page'] = 'manage_users';
        $data['use_chart'] = false;
        $data['use_map'] = false;
        $data['role'] = $role;
        $data['users'] = $this->user_model->getAll(null, 0, null, $search);
        $this->load->view('dashboard_layout', $data);
    }
    
    public function statistics() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin' && $role !== 'manager') redirect('dashboard');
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
        if ($role !== 'admin' && $role !== 'superadmin' && $role !== 'manager') redirect('dashboard');
        $data['title'] = 'Export Data - AccessMap';
        $data['page'] = 'export_data';
        $data['use_chart'] = false;
        $data['use_map'] = false;
        $data['role'] = $role;
        $this->load->view('dashboard_layout', $data);
    }
    
    public function export_csv() {
        $role = $this->session->userdata('role');
        if ($role !== 'admin' && $role !== 'superadmin' && $role !== 'manager') redirect('dashboard');
        
        $filters = [];
        if ($s = $this->input->get('status')) $filters['status'] = $s;
        if ($df = $this->input->get('date_from')) $filters['date_from'] = $df;
        if ($dt = $this->input->get('date_to')) $filters['date_to'] = $dt;
        
        $reports = $this->report_model->getAll(null, 0, $filters);
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="accessmap-reports-' . date('Y-m-d') . '.csv"');
        // UTF-8 BOM for Excel compatibility
        echo "\xEF\xBB\xBF";
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Judul', 'Kategori', 'Deskripsi', 'Latitude', 'Longitude', 'Alamat', 'Status', 'Prioritas', 'Keparahan', 'Dibuat Oleh', 'Tanggal']);
        
        foreach ($reports as $r) {
            fputcsv($output, [
                $r['id'], $r['title'], $r['category_name'], $r['description'],
                $r['latitude'], $r['longitude'], $r['address'], $r['status'],
                $r['priority'], $r['severity'], $r['user_name'], $r['created_at']
            ]);
        }
        fclose($output);
        exit;
    }
    
    public function public_map() {
        $data['title'] = 'Peta Aksesibilitas - AccessMap';
        $data['page'] = 'public_map';
        $data['use_map'] = true;
        $data['use_chart'] = false;
        $data['categories'] = $this->category_model->getAll();
        $this->load->view('pages/public_map', $data);
    }
}