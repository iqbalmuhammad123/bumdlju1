<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usaha extends CI_Controller {

	public function index()
	{
		$data['data_usaha'] = $this->Model_usaha->get_all(); // Ambil semua data usaha
		$this->load->view('partial/header', $data);
		$this->load->view('partial/nav', $data);
        $this->load->view('dashboard/usaha', $data);
		$this->load->view('partial/footer', $data);





        // load database catalog
		$data_usaha = $this->db->get("usaha")->result();

    //     // load database catalog
	// 	$data_usahadetail = $this->db->get("usahadetail")->result();

	

	$data = [
		'gambar'   => $this->input->post('gambar'),
		'dokumentasi'   => $this->input->post('dokumentasi'),
		'judul'   => $this->input->post('judul'),
		'deskripsi'   => $this->input->post('deskripsi'),

	];

		
		
	}

	public function detail($id) {
    // Ambil data usaha berdasarkan id
    $data['usaha'] = $this->db->get_where('usaha', ['id' => $id])->row();

    // Ambil data dokumentasi untuk usaha ini
    $dokumentasi = $this->db->get_where('usaha_dokumentasi', ['usaha_id' => $id])->result();

    // Menambahkan data dokumentasi ke dalam array $data
    $data['dokumentasi'] = $dokumentasi;

    // Tampilkan view
    $this->load->view('partial/header', $data);
    $this->load->view('partial/nav', $data);
    $this->load->view('dashboard/detailusaha', $data);
    $this->load->view('partial/footer', $data);
}




			
	}