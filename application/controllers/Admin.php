<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {


	public function index() {
        $data['data_usaha'] = $this->Model_usaha->get_all(); 

       $this->Berita_model->get_by_tipe('utama');
       $this->Berita_model->get_by_tipe('lainnya');

        $this->load->view('admin/dist/index', $data);
    }
    

	public function __construct() {
        parent::__construct();
        $this->load->model('Model_usaha'); // Memuat model untuk usaha
        $this->load->library('form_validation'); // Memuat model untuk katalog
        $this->load->model('Berita_model');
    }

    // Fungsi untuk menampilkan halaman tambah usaha
    public function tambah_usaha() {
        $data['data_usaha'] = $this->Model_usaha->get_all(); // Ambil semua data usaha
        $this->load->view('admin/dist/tambahusaha', $data);
    }


    public function act_tambah_usaha() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

    // Debug: cek POST dan FILE
    log_message('debug', 'POST: ' . print_r($this->input->post(), true));
    log_message('debug', 'FILES: ' . print_r($_FILES, true));

    if ($this->form_validation->run() == FALSE) {
        log_message('error', 'Validasi gagal: ' . validation_errors());
        $this->tambah_usaha();
    } else {
        $config['upload_path']   = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048;
        $config['file_name']     = time() . '_' . $_FILES['gambar']['name'];

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('gambar')) {
            $error = $this->upload->display_errors();
            log_message('error', 'Upload gagal: ' . $error);
            $this->session->set_flashdata('error', 'Upload gagal: ' . $error);
            redirect('admin/tambah_usaha');
        } else {
            $data_upload = $this->upload->data();
            $gambar = $data_upload['file_name'];

            $data = [
                'gambar'    => $gambar,
                'judul'     => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
            ];

            $result = $this->Model_usaha->insert($data);
            log_message('debug', 'Data yang akan disimpan: ' . print_r($data, true));
            log_message('debug', 'Hasil insert: ' . ($result ? 'SUKSES' : 'GAGAL'));

            if ($result) {
                $this->session->set_flashdata('success', 'Usaha berhasil ditambahkan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan ke database.');
            }

            redirect('admin/tambah_usaha');
        }
    }
}

public function edit_usaha($id) {
    $this->load->model('Model_usaha');

    $usaha = $this->Model_usaha->get_by_id($id);

    if (!$usaha) {
        show_404();
    }

    $data['usaha'] = $usaha;

    $this->load->view('admin/dist/editusaha', $data);
}

    
public function update_data() {
    $id = $this->input->post('id');

    if (!$id) {
        show_error('ID tidak ditemukan.', 404);
    }

    $this->load->library('form_validation');
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

    if ($this->form_validation->run() == FALSE) {
        redirect('admin/edit_usaha/' . $id);
        return;
    }

    $config['upload_path']   = './assets/img/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size']      = 2048;

    $this->load->library('upload', $config);

    $gambar_lama = $this->input->post('gambar_lama');
    $gambar_baru = $gambar_lama;

    if (!empty($_FILES['gambar']['name'])) {
        if ($this->upload->do_upload('gambar')) {
            $upload_data = $this->upload->data();
            $gambar_baru = $upload_data['file_name'];

            if ($gambar_lama && file_exists('./assets/img/' . $gambar_lama)) {
                unlink('./assets/img/' . $gambar_lama);
            }
        } else {
            $error = $this->upload->display_errors();
            $this->session->set_flashdata('error', 'Upload gagal: ' . $error);
            redirect('admin/edit_usaha/' . $id);
            return;
        }
    }

    $data = [
        'judul'     => $this->input->post('judul'),
        'deskripsi' => $this->input->post('deskripsi'),
        'gambar'    => $gambar_baru,
    ];

    if ($this->Model_usaha->update($id, $data)) {
        $this->session->set_flashdata('success', 'Data berhasil diubah.');
        redirect('admin/tambah_usaha');  // ✅ redirect ke tambah_usaha jika sukses
    } else {
        $this->session->set_flashdata('error', 'Gagal mengubah data.');
        redirect('admin/edit_usaha/' . $id); // tetap di halaman edit jika gagal
    }
}



     // Fungsi untuk menghapus usaha
    public function hapus_usaha($id) {
        // Hapus data usaha berdasarkan ID
        $this->Model_usaha->delete($id);

        // Flash message success
        $this->session->set_flashdata('success', 'Usaha berhasil dihapus.');
        redirect('admin/tambah_usaha');
    }

// TAMPILKAN FORM & DAFTAR BERITA
public function tambah_berita()
{
    $data['data_berita'] = $this->Berita_model->get_all();
    $this->load->view('admin/dist/tambahberita', $data);
}

// PROSES TAMBAH BERITA
public function act_tambah_berita()
{
    // Validasi form
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('isi', 'Isi', 'required');
    $this->form_validation->set_rules('tipe_berita', 'Tipe Berita', 'required');

    if ($this->form_validation->run() == FALSE) {
        // Jika validasi gagal, kembali ke form
        $this->tambah_berita();
        return;
    }

    // Konfigurasi upload
    $config['upload_path']   = './assets/img/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size']      = 2048;
    $config['file_name']     = time() . '_' . $_FILES['gambar']['name'];

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('gambar')) {
        // Upload gagal
        $error = $this->upload->display_errors();
        $this->session->set_flashdata('error', 'Upload gagal: ' . $error);
        redirect('admin/tambah_berita');
        return;
    }

    // Upload sukses
    $data_upload = $this->upload->data();
    $gambar = $data_upload['file_name'];

    // Data untuk disimpan
    $data = [
        'judul'       => $this->input->post('judul'),
        'isi'         => $this->input->post('isi'),
        'tanggal'     => date('Y-m-d'),
        'tipe_berita' => $this->input->post('tipe_berita'),
        'gambar'      => $gambar,
    ];

    // Simpan ke database
    $this->Berita_model->insert($data);

    $this->session->set_flashdata('success', 'Berita berhasil ditambahkan.');
    redirect('admin/tambah_berita');
}

// edit berita
public function edit_berita($id = null)
{
    if ($id === null) {
        show_error('ID tidak ditemukan.', 404);
    }

    $data['berita'] = $this->Berita_model->get_by_id($id);

    if (!$data['berita']) {
        show_error('Data berita tidak ditemukan.', 404);
    }

    $this->load->view('admin/dist/editberita', $data);
}

// update berita
public function update_berita()
{
    $id = $this->input->post('id');
    if (!$id) {
        show_error('ID tidak ditemukan.', 404);
    }

    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('isi', 'Isi', 'required');
    $this->form_validation->set_rules('tipe_berita', 'Tipe Berita', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->edit_berita($id);
        return;
    }

    $config['upload_path']   = './assets/img/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size']      = 2048;

    $this->load->library('upload', $config);

    $gambar_lama = $this->input->post('gambar_lama');
    $gambar = $gambar_lama;

    if (!empty($_FILES['gambar']['name'])) {
        if ($this->upload->do_upload('gambar')) {
            $upload_data = $this->upload->data();
            $gambar = $upload_data['file_name'];

            if ($gambar_lama && file_exists('./assets/img/' . $gambar_lama)) {
                unlink('./assets/img/' . $gambar_lama);
            }
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('admin/edit_berita/' . $id);
            return;
        }
    }

    $data = [
        'judul'       => $this->input->post('judul'),
        'isi'         => $this->input->post('isi'),
        'tipe_berita' => $this->input->post('tipe_berita'),
        'gambar'      => $gambar,
    ];

    if ($this->Berita_model->update($id, $data)) {
        $this->session->set_flashdata('success', 'Berita berhasil diubah.');
        redirect('admin/tambah_berita');
    } else {
        $this->session->set_flashdata('error', 'Gagal mengubah berita.');
        redirect('admin/edit_berita/' . $id);
    }
}

// hapus berita
public function hapus_berita($id)
{
    $berita = $this->Berita_model->get_by_id($id);

    if (!$berita) {
        show_error('Data berita tidak ditemukan.', 404);
    }

    if ($berita->gambar && file_exists('./assets/img/' . $berita->gambar)) {
        unlink('./assets/img/' . $berita->gambar);
    }

    $this->Berita_model->delete($id);

    $this->session->set_flashdata('success', 'Berita berhasil dihapus.');
    redirect('admin/tambah_berita');
}



}