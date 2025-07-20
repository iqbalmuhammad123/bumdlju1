<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profilep extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_profile'); // ✅ WAJIB
    }

    public function index()
    {
        $data['profile'] = $this->Model_profile->get_profile();
        // kirim $data ke view utama
        $this->load->view('partial/header');
        $this->load->view('partial/nav');
        $this->load->view('dashboard/profilep', $data);
        $this->load->view('partial/footer');
    }
}