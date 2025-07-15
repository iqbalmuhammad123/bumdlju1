<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function index()
	{
		// Ambil semua setting
		$data_settings = $this->db->get("setting")->result();

		// Bentuk array key => value
		$settings = [];
		foreach ($data_settings as $row) {
			$settings[$row->key] = $row->value;
		}

		// Isi variabel data untuk dikirim ke view
		$data = [
			'nama_perusahaan' => $settings['nama_perusahaan'] ?? '',
			'logo'            => $settings['logo'] ?? '',
			'no_hp'           => $settings['no_hp'] ?? '',
			'alamat'          => $settings['alamat'] ?? '',
			'map'             => $settings['map'] ?? '',
		];

		$this->load->view('partial/header');
		$this->load->view('partial/nav');
		$this->load->view('dashboard', $data);
		$this->load->view('partial/footer');
	}

}