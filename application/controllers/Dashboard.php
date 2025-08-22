<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Berita_model');
		$this->load->model('Slider_model'); 

	}

	public function index()
	{
		$data_settings = $this->db->get("setting")->result();

		$settings = [];
		foreach ($data_settings as $row) {
			$settings[$row->key] = $row->value;
		}

		$data['nama_perusahaan'] = isset($settings['nama_perusahaan']) ? $settings['nama_perusahaan'] : '';
		$data['logo']            = isset($settings['logo']) ? $settings['logo'] : '';
		$data['no_hp']           = isset($settings['no_hp']) ? $settings['no_hp'] : '';
		$data['alamat']          = isset($settings['alamat']) ? $settings['alamat'] : '';
		$data['map']             = isset($settings['map']) ? $settings['map'] : '';


		$data['berita_utama']   = $this->Berita_model->get_by_tipe('utama');
		$data['berita_lainnya'] = $this->Berita_model->get_by_tipe('lainnya');
		$data['data_berita']    = $this->Berita_model->get_all();

		$data['data_slider']    = $this->Slider_model->get_all(); // tambahkan ini

		$this->load->view('partial/header');
		$this->load->view('partial/nav');
		$this->load->view('dashboard/index', $data);
		$this->load->view('partial/footer');
	}
}