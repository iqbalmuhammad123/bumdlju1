<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends CI_Controller {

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

        // load database catalog
		$data_catalog = $this->db->get("catalog")->result();

        // load database about
		$data_about = $this->db->get("about")->result();

	

		// dikirirm ke view
		$data = [
			"nama_universitas" => $nama_universitas, 
			"logo" => $logo, 

           
		];

		$this->load->view('partial/header', $data);
		$this->load->view('partial/nav', $data);
		$this->load->view('dashboard/about', $data);
		$this->load->view('partial/footer', $data);
	}

}