<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_usaha extends CI_Model {

    private $table = 'usaha'; // Tabel utama

    // Tambah data usaha
    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    // Ambil semua data usaha
    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    // Ambil data usaha berdasarkan ID
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    // Update data usaha berdasarkan ID
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // ✅ Alias agar bisa dipanggil sebagai update_usaha()
    public function update_usaha($id, $data) {
        return $this->update($id, $data);
    }

    // Hapus data usaha berdasarkan ID
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    // Ambil slider (opsional)
    public function get_sliders() {
        return $this->db->get('slider')->result();
    }

    // Dokumentasi Usaha

    public function get_dokumentasi_by_usaha($usaha_id) {
        return $this->db->get_where('usaha_dokumentasi', ['usaha_id' => $usaha_id])->result();
    }

    public function get_dokumentasi_by_id($id) {
        return $this->db->get_where('usaha_dokumentasi', ['id' => $id])->row();
    }

    public function insert_dokumentasi($data) {
        return $this->db->insert('usaha_dokumentasi', $data);
    }

    public function delete_dokumentasi($id) {
        return $this->db->delete('usaha_dokumentasi', ['id' => $id]);
    }

    public function get_dokumentasi_by_usaha_id($usaha_id)
{
    return $this->db
        ->where('usaha_id', $usaha_id)
        ->get('usaha_dokumentasi')
        ->result();
}


}