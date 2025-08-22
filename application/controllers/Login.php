<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(['session', 'form_validation']);
    }

    public function index() {
        // Kalau sudah login, arahkan ke dashboard sesuai role
        if ($this->session->userdata('userData')) {
            $user = $this->session->userdata('userData');
            if ($user['role'] === 'admin') {
                redirect('admin/index');
            } else {
                redirect('profile');
            }
            return;
        }

        $this->load->view('dashboard/login');
    }

    public function login() {
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Isi username dan password!');
            redirect('login');
            return;
        }

        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        $user = $this->User_model->getUserByUsername($username);

        if ($user) {
            // Cek password (support hash & plain text fallback)
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                $userData = [
                    'userId'   => $user['id'],
                    'username' => $user['username'],
                    'nama' => isset($user['nama']) ? $user['nama'] : '',
                    'role'     => $user['role']
                ];
                $this->session->set_userdata('userData', $userData);

                if ($user['role'] === 'admin') {
                    redirect('admin/index');
                } else {
                    redirect('profile');
                }
                return;
            }
        }

        $this->session->set_flashdata('error', 'Username atau password salah!');
        redirect('login');
    }

    public function logout() {
        $this->session->unset_userdata('userData');
        $this->session->sess_destroy();
        redirect('login');
    }
}