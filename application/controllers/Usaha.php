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
		'judul'   => $this->input->post('judul'),
		'deskripsi'   => $this->input->post('deskripsi'),

	];

		
		
	}

	public function detail($id) {
		// Memeriksa apakah data user ada di sesi
		$userData = $this->session->userdata('userData');
		
		// Jika data user ada, tambahkan ke $data
		if ($userData) {
			$data['user'] = $userData;
		} else {
			$data['user'] = null;  // Jika tidak ada data user, set null
		}
	
		// Ambil data usaha berdasarkan ID
		$data['usaha'] = $this->Model_usaha->get_usaha_by_id($id);
	
		// Jika usaha tidak ditemukan, redirect ke halaman utama
		if (!$data['usaha']) {
			redirect('usaha');
		}
	
		// Load views dengan data yang telah disiapkan
		$this->load->view('partial/header', $data);
		$this->load->view('dashboard/detailusaha', $data);
		$this->load->view('partial/footer', $data);
	}
			
	}