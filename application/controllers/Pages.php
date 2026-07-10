<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pages extends CI_Controller {
    public function __construct() {
        parent::__construct();
    }
    
    public function about() {
        $data['title'] = 'Tentang Kami - AccessMap';
        $this->load->view('pages/about', $data);
    }
    
    public function contact() {
        $data['title'] = 'Kontak - AccessMap';
        $this->load->view('pages/contact', $data);
    }
}