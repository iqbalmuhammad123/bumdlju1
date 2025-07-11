<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model'); // Pastikan User_model sudah benar
        $this->load->library('session');
    }

    // Halaman login (form login)
    public function index() {
        // Menampilkan halaman login
        $this->load->view('dashboard/login');
    }

    // Proses login
    public function login() {
        if ($this->input->post('email') && $this->input->post('password')) {
            $email = $this->input->post('email');
            $password = $this->input->post('password');

            // Cek email dan password di database
            $user = $this->User_model->getUserByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                // Menyimpan data user di sesi
                $userData = [
                    'userId' => $user['id'],
                    'email' => $user['email'],
                    'nama' => $user['nama'],
                    'role' => $user['role'] // Menyimpan role
                ];
                $this->session->set_userdata('userData', $userData);

                // Redirect ke halaman sesuai role (user atau admin)
                if ($user['role'] === 'admin') {
                    redirect('admin/index');  // Redirect ke halaman dashboard admin
                } else {
                    redirect('profile');  // Redirect ke halaman profil user
                }
            } else {
                // Jika login gagal, tampilkan pesan error
                $this->session->set_flashdata('error', 'Email atau password salah!');
                redirect('login');
            }
        }
    }

    // Logout user
    public function logout() {
        // Hapus data sesi user
        $this->session->unset_userdata('userData');
        redirect('login');  // Redirect ke halaman login setelah logout
    }
}