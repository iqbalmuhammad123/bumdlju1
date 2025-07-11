<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model'); // Load model User_model
    }

    public function index() {
        $this->load->view('dashboard/register'); // Menampilkan halaman register
    }

    public function auth() {
        $config['upload_path']   = './assets/img/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size']      = 2048; // Maksimal 2MB

        $this->load->library('upload', $config);

        // Upload Foto
        if (!$this->upload->do_upload('foto')) {
            $foto = 'default.png'; // Jika tidak ada gambar, gunakan default
        } else {
            $foto = $this->upload->data('file_name');
        }

        $data = [
            'nama'     => $this->input->post('nama'),
            'email'    => $this->input->post('email'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'no_hp'    => $this->input->post('no_hp'),
            'instansi' => $this->input->post('instansi'),
            'role'     => $this->input->post('role'),
            'foto'     => $foto
        ];

        // Simpan data ke database
        $this->User_model->insertUser($data);

        // Redirect ke halaman login
        redirect('login');
    }
}