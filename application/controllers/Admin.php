<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {


	public function index() {
        $data['data_usaha'] = $this->Model_usaha->get_all_usahas(); // Ambil data dari model
        $this->load->view('admin/dist/index', $data);
    }
    

	public function __construct() {
        parent::__construct();
        $this->load->model('Model_usaha'); // Memuat model untuk usaha
        $this->load->library('form_validation'); // Memuat model untuk katalog
    }

    // Fungsi untuk menampilkan halaman tambah usaha
    public function tambah_usaha() {
        $data['data_usaha'] = $this->Model_usaha->get_all(); // Ambil semua data usaha
        $this->load->view('admin/dist/tambahusaha', $data);
    }


    // Fungsi untuk menambahkan data usaha
    public function act_tambah_usaha() {
        // Load library form validation
        $this->load->library('form_validation');
    
        // Aturan validasi input
        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->tambah_usaha();
        } else {
            // **Konfigurasi Upload Gambar**
            $config['upload_path']   = './assets/img/'; // Folder penyimpanan baru
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048; // Maksimum 2MB
            $config['file_name']     = time() . '_' . $_FILES['gambar']['name']; // Rename file agar unik
            
            $this->load->library('upload', $config);
    
            if (!$this->upload->do_upload('gambar')) {
                // Jika upload gagal, tampilkan error
                $error = $this->upload->display_errors();
                $this->session->set_flashdata('error', 'Upload gagal: ' . $error);
                redirect('admin/tambah_usaha');
            } else {
                // Jika upload berhasil, ambil nama file
                $data_upload = $this->upload->data();
                $gambar = $data_upload['file_name']; // Simpan nama file saja
    
                // Simpan data ke database
                $data = [
                    'gambar'   => $gambar, // Simpan nama file, bukan path lengkap
                    'judul'    => $this->input->post('judul'),
                    'deskripsi'=> $this->input->post('deskripsi'),
                ];
    
                // Insert ke database
                $this->Model_usaha->insert($data);
    
                // Flash message sukses
                $this->session->set_flashdata('success', 'Usaha berhasil ditambahkan.');
                redirect('admin/tambah_usaha');
            }
        }
    }
    
    
    
    
 public function edit_usaha($id = null) {
    if ($id === null) {
        show_error('ID tidak ditemukan.', 404);
    }

    $data['usaha'] = $this->Model_usaha->get_by_id($id);

    if (!$data['usaha']) {
        show_error('Data usaha tidak ditemukan.', 404);
    }

    $this->load->view('admin/dist/editusaha', $data);
}


// Fungsi untuk menyimpan perubahan data
public function update_data()
{
    $id = $this->input->post('id');

    if (!$id) {
        show_error('ID tidak ditemukan.', 404);
    }

    // Validasi
    $this->load->library('form_validation');
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->edit_usaha($id);
        return;
    }

    // Konfigurasi upload
    $config['upload_path']   = './uploads/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048;

    $this->load->library('upload', $config);

    $gambar_lama = $this->input->post('gambar_lama');

    if (!empty($_FILES['gambar']['name'])) {
        if ($this->upload->do_upload('gambar')) {
            $upload_data = $this->upload->data();
            $gambar = $upload_data['file_name'];

            // hapus gambar lama kalau perlu
            if ($gambar_lama && file_exists('./uploads/' . $gambar_lama)) {
                unlink('./uploads/' . $gambar_lama);
            }
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('admin/edit_usaha/' . $id);
            return;
        }
    } else {
        // kalau tidak upload gambar baru, pakai gambar lama
        $gambar = $gambar_lama;
    }

    // Data yang akan diupdate
    $data = [
        'gambar'    => $gambar,
        'judul'     => $this->input->post('judul'),
        'deskripsi' => $this->input->post('deskripsi'),
    ];

    if ($this->Model_usaha->update($id, $data)) {
        $this->session->set_flashdata('success', 'Data berhasil diubah.');
        redirect('admin/tambah_usaha');
    } else {
        $this->session->set_flashdata('error', 'Gagal mengubah data.');
        redirect('admin/edit_usaha/' . $id);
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
}