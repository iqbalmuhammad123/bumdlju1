<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    // cek login user
    public function cek_login($username, $password)
    {
        // pastikan kolom username & password di tabel users sesuai
        $this->db->where('username', $username);
        $this->db->where('password', md5($password)); // kalau pakai md5
        $query = $this->db->get('users'); // nama tabel: users
        return $query->row(); // kembalikan 1 baris
    }

    // fungsi untuk ambil user berdasarkan username
     public function getUserByUsername($username) {
        return $this->db->get_where('users', ['username' => $username])->row_array();
    }

    // contoh ambil semua user
    public function get_all()
    {
        return $this->db->get('users')->result();
    }
}