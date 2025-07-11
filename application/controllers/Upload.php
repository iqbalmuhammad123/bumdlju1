<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Upload extends CI_Controller {
    public function index() {

        // load database setting
		$data_setting = $this->db->get("setting")->row();
		$nama_universitas = $data_setting->nama_universitas;
		$logo = $data_setting->logo;
		$no_hp = $data_setting->no_hp;
		$alamat = $data_setting->alamat;
		$map = $data_setting->map;
        
        $this->load->view('partial/header', );
		$this->load->view('partial/nav', );
		$this->load->view('admin/upload', );
		$this->load->view('partial/footer', );

        // dikirirm ke view
		$data = [
			"nama_universitas" => $nama_universitas, 
			"logo" => $logo, 

           
		];
    }

    public function process() {
        // Konfigurasi upload
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;

        $this->load->library('upload', $config);

        // Proses upload
        if ($this->upload->do_upload('image')) {
            $fileData = $this->upload->data(); // Data file yang diupload
            $data = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'date' => $this->input->post('date'),
                'image' => $fileData['file_name'],
            ];

            // Simpan data ke database (opsional)
            $this->load->model('Event_model');
            if ($this->Event_model->insert_event($data)) {
                echo "Event berhasil disimpan!";
            } else {
                echo "Gagal menyimpan data ke database.";
            }
        } else {
            // Tampilkan error jika upload gagal
            echo $this->upload->display_errors();
        }
    }
}