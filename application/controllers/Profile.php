<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

public function __construct() {
parent::__construct();
$this->load->model('User_model'); // Load model User_model
$this->load->library('session'); // Load session library
}

public function index() {
// Ambil data user dari sesi
$userData = $this->session->userdata('userData');

// Jika data user ada, tampilkan profil
if ($userData) {
// Pastikan variabel `$login` selalu ada dan memiliki struktur yang benar
$data['login'] = [
'id' => isset($userData['id']) ? $userData['id'] : '',
'nama' => isset($userData['nama']) ? $userData['nama'] : 'Guest',
'email' => isset($userData['email']) ? $userData['email'] : '-',
'no_hp' => isset($userData['no_hp']) ? $userData['no_hp'] : '-',
'instansi' => isset($userData['instansi']) ? $userData['instansi'] : '-',
'role' => isset($userData['role']) ? $userData['role'] : 'User',
'foto' => !empty($userData['foto']) ? $userData['foto'] : 'default.png'
];

$this->load->view('partial/header', $data);
$this->load->view('partial/nav', $data);
$this->load->view('dashboard/profile', $data); // Tampilkan halaman profil
$this->load->view('partial/footer', $data);
} else {
// Jika data user tidak ada, arahkan ke halaman login
redirect('login');
}
}

public function edit() {
// Fungsi untuk mengedit profil jika diperlukan
}
}