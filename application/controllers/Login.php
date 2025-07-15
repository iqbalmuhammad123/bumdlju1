<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
    }

    public function index() {
        $this->load->view('dashboard/login');
    }

    public function login() {
        if ($this->input->post('username') && $this->input->post('password')) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->User_model->getUserByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                $userData = [
                    'userId' => $user['id'],
                    'username' => $user['username'],
                    'nama' => $user['nama'] ?? '',
                    'role' => $user['role']
                ];
                $this->session->set_userdata('userData', $userData);

                if ($user['role'] === 'admin') {
                    redirect('admin/index');
                } else {
                    redirect('profile');
                }
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('login');
            }
        } else {
            $this->session->set_flashdata('error', 'Isi username dan password!');
            redirect('login');
        }
    }

    public function logout() {
        $this->session->unset_userdata('userData');
        redirect('login');
    }
}