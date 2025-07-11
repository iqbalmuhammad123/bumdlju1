<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peserta_model extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function insert_peserta($data) {
        return $this->db->insert('data_peserta', $data);
    }

    public function get_peserta_by_event($event_id) {
        return $this->db->get_where('data_peserta', ['event_id' => $event_id])->result();
    }
}