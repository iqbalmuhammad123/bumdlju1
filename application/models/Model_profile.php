<?php
class Model_profile extends CI_Model
{
    // Simpan data baru
    public function insert_profile($data)
    {
        return $this->db->insert('profile', $data);
    }

    // Ambil hanya SATU data profile (untuk ditampilkan di halaman profile)
    public function get_profile()
    {
        return $this->db->get('profile')->row(); // ✅ PAKAI row()
    }

    // Ambil semua profile (untuk admin kelola list)
    public function get_all_profile()
    {
        return $this->db->get('profile')->result(); // ✅ Kalau di admin mau list banyak data
    }

    // Ambil profile berdasarkan ID
    public function get_profile_by_id($id)
    {
        return $this->db->get_where('profile', ['id' => $id])->row(); // ✅ row() karena 1 id
    }

    // Hapus profile by ID
    public function delete_profile($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('profile');
    }

    // Update profile by ID
    public function update_profile($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('profile', $data);
    }
}