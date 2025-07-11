<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Model_catalog'); // Load model
    }

    public function index() {
        $data['data_catalog'] = $this->Model_catalog->get_all(); // Ambil semua data katalog

        $this->load->view('partial/header', $data);
        $this->load->view('partial/nav', $data);
        $this->load->view('dashboard/catalog', $data); // View list katalog
        $this->load->view('partial/footer', $data);
    }

    public function detail($id) {
        $userData = $this->session->userdata('userData');
        $data['user'] = $userData ? $userData : null;

        // Ambil data katalog berdasarkan ID
        $data['catalog'] = $this->Model_catalog->get_catalog_by_id($id);

        // Jika tidak ditemukan, redirect ke halaman katalog
        if (!$data['catalog']) {
            redirect('catalog');
        }

        // Load tampilan detail katalog
        $this->load->view('partial/header', $data);
        $this->load->view('partial/nav', $data);
        $this->load->view('dashboard/catalogdetail', $data);
        $this->load->view('partial/footer', $data);
    }
}