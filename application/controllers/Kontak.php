<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontak extends CI_Controller {

	public function index()
	{
		// load database setting
		$data_setting = $this->db->get("setting")->row();

		// siapkan data default kalau NULL
		if ($data_setting) {
			$nama_universitas = $data_setting->nama_universitas;
			$logo             = $data_setting->logo;
			$no_hp            = $data_setting->no_hp;
			$alamat           = $data_setting->alamat;
			$map              = $data_setting->map;
		} else {
			$nama_universitas = '';
			$logo             = '';
			$no_hp            = '';
			$alamat           = '';
			$map              = '';
		}

		// load database slider (jika memang dibutuhkan)
		$data_slider = $this->db->get("slider")->result();

		// kirim ke view
		$data = [
			"nama_universitas" => $nama_universitas, 
			"logo"             => $logo, 
			"no_hp"            => $no_hp, 
			"alamat"           => $alamat,
			"map"              => $map,
			"slider"           => $data_slider,
		];

		$this->load->view('partial/header', $data);
		$this->load->view('partial/nav', $data);
		$this->load->view('dashboard/kontak', $data);
		$this->load->view('partial/footer', $data);
	}
}