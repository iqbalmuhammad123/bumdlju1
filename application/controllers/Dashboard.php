<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function index()
	{

		// load database setting
		$data_setting = $this->db->get("setting")->row();
		$nama_universitas = $data_setting->nama_universitas;
		$logo = $data_setting->logo;
		$no_hp = $data_setting->no_hp;
		$alamat = $data_setting->alamat;
		$map = $data_setting->map;

		// load database slider
		$data_slider = $this->db->get("slider")->result();
		$data_menu = $this->db->get("menu")->result();

		// dikirirm ke view
		$data = [
			"nama_universitas" => $nama_universitas, 
			"logo" => $logo, 
			"no_hp" => $no_hp, 
			"alamat" => $alamat, 
			"map" => $map, 
			"slider" => $data_slider, 
			"menu" => $data_menu, 
		];

		$this->load->view('partial/header');
		$this->load->view('partial/nav');
		$this->load->view('dashboard', $data);
		$this->load->view('partial/footer');
	}


}