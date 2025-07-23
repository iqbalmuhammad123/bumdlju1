<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Slider_model extends CI_Model {
    public function get_all() {
        return $this->db->get('slider')->result();
    }

    public function get($id) {
        return $this->db->where('id', $id)->get('slider')->row();
    }

    public function insert($data) {
        return $this->db->insert('slider', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('slider', ['id' => $id])->row();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('slider', $data);
    }

    public function delete($id) {
        $slider = $this->get($id);
        if ($slider) {
            @unlink(FCPATH . 'assets/img/' . $slider->gambar); // hapus file
            $this->db->where('id', $id)->delete('slider');
        }
    }
}