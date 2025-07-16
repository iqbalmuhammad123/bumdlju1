<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_usaha extends CI_Model {

    private $table = 'usaha'; // Nama tabel di database

    // Tambah data usaha
    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    // Ambil semua data usaha
    public function get_all() {
        return $this->db->get($this->table)->result(); // Mengembalikan array objek
    }

    // Ambil data usaha berdasarkan ID
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row(); // Mengembalikan satu objek
    }

    // Update data usaha berdasarkan ID
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // Hapus data usaha berdasarkan ID
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    // (Opsional) Ambil data dari tabel slider
    public function get_sliders() {
        return $this->db->get('slider')->result();
    }
}