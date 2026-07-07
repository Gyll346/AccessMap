<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library(['form_validation', 'jwt']);
        $this->load->helper(['form', 'url', 'api_helper']);
        $this->load->model('user_model');
    }
    
    public function login() {
        // If already logged in, redirect to dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');
            
            if ($this->form_validation->run()) {
                $email = $this->input->post('email');
                $password = $this->input->post('password');
                
                $user = $this->user_model->getByEmail($email);
                
                if ($user && password_verify($password, $user['password'])) {
                    if (!$user['is_active']) {
                        $this->session->set_flashdata('error', 'Akun Anda telah dinonaktifkan.');
                        redirect('auth/login');
                    }
                    
                    // Set session
                    $session_data = array(
                        'user_id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'role' => $user['role'],
                        'logged_in' => TRUE
                    );
                    $this->session->set_userdata($session_data);
                    
                    // Update last login
                    $this->user_model->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
                    
                    redirect('dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Email atau password salah.');
                }
            }
        }
        
        $data['title'] = 'Login - AccessMap';
        $data['page'] = 'login';
        $this->load->view('pages/auth', $data);
    }
    
    public function register() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->form_validation->set_rules('name', 'Nama', 'required|min_length[3]|max_length[100]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');
            
            if ($this->form_validation->run()) {
                $data = array(
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                    'role' => 'user',
                    'disability_type' => $this->input->post('disability_type'),
                    'is_verified' => true,
                    'is_active' => true
                );
                
                $userId = $this->user_model->create($data);
                
                if ($userId) {
                    $session_data = array(
                        'user_id' => $userId,
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'role' => 'user',
                        'logged_in' => TRUE
                    );
                    $this->session->set_userdata($session_data);
                    
                    $this->session->set_flashdata('success', 'Registrasi berhasil!');
                    redirect('dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mendaftarkan pengguna.');
                }
            }
        }
        
        $data['title'] = 'Daftar - AccessMap';
        $data['page'] = 'register';
        $this->load->view('pages/auth', $data);
    }
    
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}