<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalogdetail extends CI_Controller {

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

        // load database catalog
		$data_catalogdetail = $this->db->get("catalogdetail")->result();

	

		// dikirirm ke view
		$data = [
			"nama_universitas" => $nama_universitas, 
			"logo" => $logo, 
	
            "catalog" => $data_catalog,
            "catalogdetail" => $data_catalogdetail,
		];

		$this->load->view('partial/header', $data);
		$this->load->view('partial/nav', $data);
		$this->load->view('dashboard/catalogdetail', $data);
		$this->load->view('partial/footer', $data);
	}

}