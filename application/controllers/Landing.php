<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
    }
    
    public function index() {
        $data['title'] = 'AccessMap - Peta Menuju Aksesibilitas yang Setara';
        $this->load->view('landing', $data);
    }
}