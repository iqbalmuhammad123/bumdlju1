<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event extends CI_Controller {

	public function index()
	{
		$data['data_event'] = $this->Model_event->get_all(); // Ambil semua data event
		$this->load->view('partial/header', $data);
		$this->load->view('partial/nav', $data);
        $this->load->view('dashboard/event', $data);
		$this->load->view('partial/footer', $data);





        // load database catalog
		$data_event = $this->db->get("event")->result();

    //     // load database catalog
	// 	$data_eventdetail = $this->db->get("eventdetail")->result();

	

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
	
		// Ambil data event berdasarkan ID
		$data['event'] = $this->Model_event->get_event_by_id($id);
	
		// Jika event tidak ditemukan, redirect ke halaman utama
		if (!$data['event']) {
			redirect('event');
		}
	
		// Load views dengan data yang telah disiapkan
		$this->load->view('partial/header', $data);
		$this->load->view('dashboard/detailevent', $data);
		$this->load->view('partial/footer', $data);
	}
			
	}