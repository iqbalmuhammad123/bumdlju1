<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Berita_model');
		$this->load->helper('url');

    }

   public function detail($id)
{
    $data['berita'] = $this->Berita_model->get_by_id($id);

    if (!$data['berita']) {
        show_404();
    }

    // 🔽 Tambahkan ini
    $data['dokumentasi'] = $this->Berita_model->get_dokumentasi_by_berita($id);

    $this->load->view('partial/header', $data);
    $this->load->view('partial/nav', $data);
    $this->load->view('dashboard/detailberita', $data);
    $this->load->view('partial/footer', $data);
}


}