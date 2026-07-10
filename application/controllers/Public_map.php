<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Public_map extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('category_model');
    }
    
    public function index() {
        $data['title'] = 'Peta Aksesibilitas - AccessMap';
        $data['categories'] = $this->category_model->getAll();
        $this->load->view('public_map', $data);
    }
}