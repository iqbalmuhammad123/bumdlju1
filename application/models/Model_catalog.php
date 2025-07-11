<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_catalog extends CI_Model {

    private $table = 'catalog'; // Nama tabel di database

    public function __construct() {
        parent::__construct();
        $this->load->database(); // Load database
    }

    // Fungsi untuk menambahkan data
    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }
    
    public function get_all_catalog() {
        return $this->db->get($this->table)->result();
    }
    

    public function get_catalog_by_id($id) {
        return $this->db->where('id', $id)->get('catalog')->row(); // Ambil satu data katalog berdasarkan ID
    }
    
    // Fungsi untuk mendapatkan semua data catalog
    public function get_all() {
        return $this->db->get('catalog')->result();
    }

    // Fungsi untuk mendapatkan data berdasarkan ID
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    // Fungsi untuk mengupdate data catalog
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // Fungsi untuk menghapus data catalog
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}