<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_event extends CI_Model {

    private $table = 'event'; // Nama tabel di database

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
        return $this->db->update('event', $data); // Gunakan tabel event
    }
    
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }
    

    public function get_sliders() {
        return $this->db->get('slider')->result(); // Sesuaikan dengan tabel database Anda
    }

    public function get_all_events() {
        return $this->db->get('event')->result(); // Ambil semua event
    }

    public function get_event_by_id($id) {
        return $this->db->get_where('event', ['id' => $id])->row(); // Ambil event berdasarkan ID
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