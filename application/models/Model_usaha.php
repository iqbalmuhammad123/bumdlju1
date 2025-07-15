<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_usaha extends CI_Model {

    private $table = 'usaha'; // Nama tabel di database

    // Fungsi untuk menambahkan data
    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    // Fungsi untuk mendapatkan semua data
    public function get_all() {
        return $this->db->get($this->table)->result(); // Mengembalikan array objek
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('usaha', $data); // Gunakan tabel usaha
    }
    
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }
    

    public function get_sliders() {
        return $this->db->get('slider')->result(); // Sesuaikan dengan tabel database Anda
    }

    public function get_all_usahas() {
        return $this->db->get('usaha')->result(); // Ambil semua usaha
    }

    public function get_usaha_by_id($id) {
        return $this->db->get_where('usaha', ['id' => $id])->row(); // Ambil usaha berdasarkan ID
    }

    public function ubah($data, $id)
	{
		$query = $this->db->set($data);
		$query = $this->db->where(['id' => $id]);
		$query = $this->db->update($this->_table);
		return $query;
	}


    // Fungsi untuk menghapus data
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}