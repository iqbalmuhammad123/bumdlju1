<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Berita_model');
    }

   public function detail($id)
{
    echo "Controller jalan, id=$id<br>";

    $data['berita'] = $this->Berita_model->get_by_id($id);

    if (!$data['berita']) {
        echo "Data berita dengan ID $id tidak ditemukan.";
        exit;
    }

    echo "Data ditemukan: ";
    print_r($data['berita']);

        $this->load->view('partial/header', $data);
        $this->load->view('partial/nav', $data);
        $this->load->view('dashboard/detailberita', $data);
        $this->load->view('partial/footer', $data);
    }
}