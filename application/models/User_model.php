<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function getUserByEmail($email) {
        return $this->db->where('email', $email)->get('login')->row_array();
    }

    // Fungsi untuk mengecek role user
    public function getRole($email) {
        $query = $this->db->where('email', $email)->get('login');
        $user = $query->row_array();
        return $user ? $user['role'] : null; // Mengembalikan role admin atau user
    }

    public function registerUser($data) {
        return $this->db->insert('login', $data);
    }

    public function insertUser($data) {
        return $this->db->insert('login', $data);
    }

}