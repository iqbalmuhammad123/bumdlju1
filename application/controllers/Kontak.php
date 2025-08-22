<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontak extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        $this->load->model('Kontak_model');
        $this->load->library('form_validation');
    }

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

	// === KONTAK ===
public function tambah_kontak() {
    $data['data_kontak'] = $this->Kontak_model->get_all();
        $this->load->view('partial/header', $data);
		$this->load->view('partial/nav', $data);
		$this->load->view('dashboard/kontak', $data);
		$this->load->view('partial/footer', $data);
}

    public function act_tambah_kontak()
{
    $this->form_validation->set_rules('name', 'Nama', 'required');
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    $this->form_validation->set_rules('message', 'Pesan', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors('<li>', '</li>'));
        redirect('kontak/tambah_kontak');
    } else {
        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'message' => $this->input->post('message'),
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->Kontak_model->insert($data);
        $this->session->set_flashdata('success', 'Kritik dan Saran berhasil dikirim');
        redirect('kontak/tambah_kontak');
    }
}
    // Hapus kontak
    public function hapus_kontak($id)
    {
        $kontak = $this->Kontak_model->get_by_id($id);

        if (!$kontak) {
            show_404();
        }

        $this->Kontak_model->delete($id);
        $this->session->set_flashdata('success', 'Kontak berhasil dihapus');
        redirect('kontak/tambah_kontakk');
    }
}