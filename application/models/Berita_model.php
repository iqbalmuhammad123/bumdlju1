<?php
class Berita_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->order_by('tanggal', 'DESC')->get('berita')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('berita', ['id' => $id])->row();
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

   public function get_dokumentasi_by_berita($berita_id) {
    return $this->db->get_where('dokumentasi_berita', ['berita_id' => $berita_id])->result();
}

public function delete_dokumentasi_berita($id)
{
    return $this->db->delete('dokumentasi_berita', ['id' => $id]);
}

public function get_dokumentasi_by_id($id)
{
    return $this->db->get_where('dokumentasi_berita', ['id' => $id])->row();
}

public function insert_dokumentasi($data)
{
    return $this->db->insert('dokumentasi_berita', $data);
}




}