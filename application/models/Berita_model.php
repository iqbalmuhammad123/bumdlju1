<?php
class Berita_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->order_by('tanggal', 'DESC')->get('berita')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->where('id', $id)->get('berita')->row();
    }

    public function get_by_tipe($tipe)
    {
        return $this->db
            ->where('tipe_berita', $tipe)
            ->order_by('tanggal', 'DESC')
            ->get('berita')
            ->result();
    }

    public function insert($data)
    {
        $insert = $this->db->insert('berita', $data);

        if ($insert) {
            return true;
        } else {
            // kalau gagal, cetak error database
            log_message('error', 'Gagal insert berita: ' . print_r($this->db->error(), true));
            return false;
        }
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('berita', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('berita');
    }
}