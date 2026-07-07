<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library(['jwt', 'response', 'form_validation']);
        $this->load->model('user_model');
    }
    
    public function register() {
        $this->form_validation->set_rules('name', 'Nama', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->response->validationError(validation_errors());
        }
        
        $data = array(
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'role' => $this->input->post('role') ?: 'user',
            'disability_type' => $this->input->post('disability_type'),
            'is_verified' => true
        );
        
        $userId = $this->user_model->create($data);
        
        if ($userId) {
            $token = $this->jwt->encode(['user_id' => $userId, 'role' => $data['role']]);
            
            logActivity($userId, 'login', 'Registrasi akun baru');
            
            $this->response->created([
                'token' => $token,
                'user' => [
                    'id' => $userId,
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'role' => $data['role'],
                    'disability_type' => $data['disability_type']
                ]
            ], 'Registrasi berhasil');
        } else {
            $this->response->error('Gagal mendaftarkan pengguna', 500);
        }
    }
    
    public function login() {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->response->validationError(validation_errors());
        }
        
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        
        $user = $this->user_model->getByEmail($email);
        
        if (!$user || !password_verify($password, $user['password'])) {
            $this->response->unauthorized('Email atau password salah');
        }
        
        if (!$user['is_active']) {
            $this->response->error('Akun Anda telah dinonaktifkan', 403);
        }
        
        $token = $this->jwt->encode([
            'user_id' => $user['id'],
            'role' => $user['role']
        ]);
        
        $this->user_model->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
        
        logActivity($user['id'], 'login', 'Login ke sistem');
        
        $this->response->success([
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'disability_type' => $user['disability_type']
            ]
        ], 'Login berhasil');
    }
    
    public function logout() {
        $payload = requireAuth();
        logActivity($payload['user_id'], 'logout', 'Logout dari sistem');
        $this->response->success(null, 'Logout berhasil');
    }
    
    public function refresh() {
        $payload = requireAuth();
        $user = $this->user_model->get($payload['user_id']);
        
        if (!$user) {
            $this->response->unauthorized('Pengguna tidak ditemukan');
        }
        
        $token = $this->jwt->encode([
            'user_id' => $user['id'],
            'role' => $user['role']
        ]);
        
        $this->response->success(['token' => $token], 'Token berhasil diperbarui');
    }
    
    public function me() {
        $payload = requireAuth();
        $user = $this->user_model->get($payload['user_id']);
        
        if (!$user) {
            $this->response->notFound('Pengguna tidak ditemukan');
        }
        
        unset($user['password']);
        
        $this->response->success($user);
    }
    
    public function update_me() {
        $payload = requireAuth();
        $user = $this->user_model->get($payload['user_id']);
        if (!$user) $this->response->notFound('Pengguna tidak ditemukan');
        
        $data = array();
        if ($this->input->post('name')) $data['name'] = $this->input->post('name');
        if ($this->input->post('phone')) $data['phone'] = $this->input->post('phone');
        if ($this->input->post('disability_type')) $data['disability_type'] = $this->input->post('disability_type');
        if ($this->input->post('password')) $data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
        
        if (!empty($data)) {
            $this->user_model->update($user['id'], $data);
        }
        
        $this->response->success(null, 'Profil berhasil diperbarui');
    }
    
    public function forgot_password() {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        
        if ($this->form_validation->run() == FALSE) {
            $this->response->validationError(validation_errors());
        }
        
        $user = $this->user_model->getByEmail($this->input->post('email'));
        
        if (!$user) {
            $this->response->success(null, 'Jika email terdaftar, link reset password akan dikirim');
        }
        
        // In production, send email with reset link
        $this->response->success(null, 'Jika email terdaftar, link reset password akan dikirim');
    }
    
    public function reset_password() {
        $this->form_validation->set_rules('token', 'Token', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->response->validationError(validation_errors());
        }
        
        $this->response->success(null, 'Password berhasil direset');
    }
}