<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct(); // WAJIB!

        // Cek apakah user sudah login
        $user = $this->session->userdata('userData');
        if (!$user || $user['role'] !== 'admin') {
            redirect('login');
        }

		$this->load->model('Model_usaha');
		$this->load->model('Berita_model');
		$this->load->model('Slider_model');
        $this->load->model('Model_profile'); 
        $this->load->model('Kontak_model'); 
		$this->load->library('form_validation');
        $this->load->library('user_agent');
        $this->load->library('upload');
        $this->load->helper('text');
	}

	// === DASHBOARD ===
	public function index() {
		$data['data_usaha'] = $this->Model_usaha->get_all();
		$data['data_slider'] = $this->Slider_model->get_all();
		$this->load->view('admin/dist/index', $data);
	}

	// === USAHA ===
	public function tambah_usaha() {
    $data['data_usaha'] = $this->Model_usaha->get_all();

    // ambil dokumentasi semua usaha
    $dok_raw = $this->db->get('usaha_dokumentasi')->result();

    // susun dokumentasi per usaha_id
    $dokumentasi = [];
    foreach ($dok_raw as $d) {
        $dokumentasi[$d->usaha_id][] = $d;
    }

    $data['dokumentasi'] = $dokumentasi;

    $this->load->view('admin/dist/tambahusaha', $data);
}


public function act_tambah_usaha()
{
    // Validasi input
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
    $this->form_validation->set_rules('admin', 'Admin', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->tambah_usaha();
        return;
    }

    // Pastikan folder upload ada & bisa ditulis
    $upload_path = FCPATH . 'uploads/';
    if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);
    if (!is_writable($upload_path)) {
        $this->session->set_flashdata('error', 'Folder upload tidak bisa ditulis.');
        redirect('admin/tambah_usaha');
        return;
    }

    // Upload gambar utama
    $gambar_utama = null;
    if (!empty($_FILES['gambar']['name'])) {
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar_utama = uniqid('usaha_', true) . '.' . $ext;

        if (!move_uploaded_file($tmp_name, $upload_path . $gambar_utama)) {
            $this->session->set_flashdata('error', 'Gagal upload gambar utama.');
            redirect('admin/tambah_usaha');
            return;
        }
    }

    // Simpan data usaha
    $data_usaha = [
        'gambar'    => $gambar_utama,
        'judul'     => $this->input->post('judul'),
        'deskripsi' => $this->input->post('deskripsi'),
        'admin'     => $this->input->post('admin')
    ];
    $this->db->insert('usaha', $data_usaha);
    $usaha_id = $this->db->insert_id();

    // Upload dokumentasi multiple
    if (!empty($_FILES['dokumentasi']['name'][0])) {
        $files = $_FILES['dokumentasi'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== 0) continue;

            $tmp_name = $files['tmp_name'][$i];
            $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
            $new_name = uniqid('dokumentasi_', true) . '.' . $ext;

            if (move_uploaded_file($tmp_name, $upload_path . $new_name)) {
                $this->db->insert('usaha_dokumentasi', [
                    'usaha_id' => $usaha_id,
                    'filename' => $new_name
                ]);
            }
        }
    }

    $this->session->set_flashdata('success', 'Usaha & dokumentasi berhasil ditambahkan.');
    redirect('admin/tambah_usaha');
}




public function edit_usaha($id)
{
    $data['usaha'] = $this->Model_usaha->get_by_id($id);

    if (!$data['usaha']) {
        show_404();
    }

    // Ambil dokumentasi usaha
    $this->db->where('usaha_id', $id);
    $data['dokumentasi'] = $this->db->get_where('usaha_dokumentasi', ['usaha_id' => $id])->result();

    $this->load->view('admin/dist/editusaha', $data);
}


public function update_data()
{
    $id = $this->input->post('id');

    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
    $this->form_validation->set_rules('admin', 'Admin', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->edit_usaha($id);
        return;
    }

    $upload_path = FCPATH . 'uploads/';
    if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);
    if (!is_writable($upload_path)) {
        $this->session->set_flashdata('error', 'Folder tidak bisa ditulis.');
        redirect('admin/edit_usaha/' . $id);
        return;
    }

    $gambar_lama = $this->input->post('gambar_lama');
    $gambar_baru = $gambar_lama;

    // Upload gambar utama
    if (!empty($_FILES['gambar']['name'])) {
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar_baru = uniqid('usaha_', true) . '.' . $ext;

        if (move_uploaded_file($tmp_name, $upload_path . $gambar_baru)) {
            if ($gambar_lama && file_exists($upload_path . $gambar_lama)) {
                unlink($upload_path . $gambar_lama);
            }
        } else {
            $this->session->set_flashdata('error', 'Gagal upload gambar utama.');
            redirect('admin/edit_usaha/' . $id);
            return;
        }
    }

    // Simpan data usaha ke DB
    $this->Model_usaha->update_usaha($id, [
        'judul' => $this->input->post('judul'),
        'deskripsi' => $this->input->post('deskripsi'),
        'admin' => $this->input->post('admin'),
        'gambar' => $gambar_baru
    ]);

    // Upload dokumentasi baru
    if (!empty($_FILES['dokumentasi']['name'][0])) {
        $count = count($_FILES['dokumentasi']['name']);

        for ($i = 0; $i < $count; $i++) {
            $nama_asli = $_FILES['dokumentasi']['name'][$i];
            $tmp_file = $_FILES['dokumentasi']['tmp_name'][$i];
            $ext = pathinfo($nama_asli, PATHINFO_EXTENSION);
            $nama_baru = uniqid('doc_', true) . '.' . $ext;

            if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                if (move_uploaded_file($tmp_file, $upload_path . $nama_baru)) {
                    $this->Model_usaha->insert_dokumentasi([
                        'usaha_id' => $id,
                        'filename' => $nama_baru
                    ]);
                }
            }
        }
    }

    $this->session->set_flashdata('success', 'Data usaha berhasil diupdate.');
    redirect('admin/tambah_usaha');
}



public function delete_dokumentasi($id)
{
    $dok = $this->Model_usaha->get_dokumentasi_by_id($id);

    if ($dok) {
        if (file_exists('./assets/img/' . $dok->filename)) {
            unlink('./assets/img/' . $dok->filename);
        }

        $this->Model_usaha->delete_dokumentasi($id);
    }

    $this->session->set_flashdata('success', 'Dokumentasi berhasil dihapus.');
    redirect($this->agent->referrer());
}



	public function hapus_usaha($id)
{
    $usaha = $this->Model_usaha->get_by_id($id);
    if (!$usaha) {
        $this->session->set_flashdata('error', 'Usaha tidak ditemukan.');
        redirect('admin/tambah_usaha');
        return;
    }

    $upload_path = FCPATH . 'uploads/';

    // hapus gambar utama
    if ($usaha->gambar && file_exists($upload_path . $usaha->gambar)) {
        unlink($upload_path . $usaha->gambar);
    }

    // hapus semua dokumentasi
    $doks = $this->Model_usaha->get_dokumentasi_by_usaha_id($id);
    foreach ($doks as $dok) {
        if ($dok->filename && file_exists($upload_path . $dok->filename)) {
            unlink($upload_path . $dok->filename);
        }
        $this->Model_usaha->delete_dokumentasi($dok->id);
    }

    // hapus record usaha
    $this->Model_usaha->delete($id);

    $this->session->set_flashdata('success', 'Usaha & dokumentasi berhasil dihapus.');
    redirect('admin/tambah_usaha');
}

	public function tambah_berita() {
    // Ambil semua berita
    $berita = $this->Berita_model->get_all();

    // Untuk setiap berita, ambil dokumentasinya
    foreach ($berita as $b) {
        $b->dokumentasi = $this->Berita_model->get_dokumentasi_by_berita($b->id);
    }

    // Kirim ke view
    $data['data_berita'] = $berita;

    // Tampilkan view form tambah + daftar berita
    $this->load->view('admin/dist/tambahberita', $data);
}



	public function act_tambah_berita()
{
    // Validasi input
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('isi', 'Isi', 'required');
    $this->form_validation->set_rules('tipe_berita', 'Tipe Berita', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->tambah_berita();
        return;
    }

    // Pastikan folder upload ada
    $upload_path = FCPATH . 'uploads/';
    $dokumentasi_path = FCPATH . 'uploads/dokumentasi/';
    if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);
    if (!is_dir($dokumentasi_path)) mkdir($dokumentasi_path, 0777, true);

    // Upload gambar utama
    $gambar_utama = null;
    if (!empty($_FILES['gambar']['name'])) {
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar_utama = uniqid('berita_', true) . '.' . $ext;

        if (!move_uploaded_file($tmp_name, $upload_path . $gambar_utama)) {
            $this->session->set_flashdata('error', '❌ Gagal upload gambar utama.');
            redirect('admin/tambah_berita');
            return;
        }
    }

    // Simpan data utama berita
    $data_berita = [
        'judul'        => $this->input->post('judul'),
        'isi'          => $this->input->post('isi'),
        'tanggal' => $this->input->post('tanggal'),
        'tipe_berita'  => $this->input->post('tipe_berita'),
        'gambar'       => $gambar_utama
    ];

    $this->Berita_model->insert($data_berita);
    $id_berita = $this->db->insert_id(); // pastikan ini ID dari berita yang baru ditambahkan

    // Upload dokumentasi multiple
    if (!empty($_FILES['dokumentasi']['name'][0])) {
        $count = count($_FILES['dokumentasi']['name']);
        for ($i = 0; $i < $count; $i++) {
            if (!empty($_FILES['dokumentasi']['name'][$i])) {
                $tmp_name = $_FILES['dokumentasi']['tmp_name'][$i];
                $ext = pathinfo($_FILES['dokumentasi']['name'][$i], PATHINFO_EXTENSION);
                $nama_file = uniqid('dok_', true) . '.' . $ext;

                if (move_uploaded_file($tmp_name, $dokumentasi_path . $nama_file)) {
                    $this->db->insert('dokumentasi_berita', [
                        'berita_id'   => $id_berita, // kolom sudah benar
                        'nama_file'   => $nama_file
                    ]);
                }
            }
        }
    }

    $this->session->set_flashdata('success', '✅ Berita dan dokumentasi berhasil ditambahkan.');
    redirect('admin/tambah_berita');
}





	public function edit_berita($id) {
    $data['berita'] = $this->Berita_model->get_by_id($id);
    if (!$data['berita']) show_404();

    // Ambil dokumentasi berita dari model
    $data['berita']->dokumentasi = $this->Berita_model->get_dokumentasi_by_berita($id);

    $this->load->view('admin/dist/editberita', $data);
}


	public function update_berita()
{
    $id = $this->input->post('id');
    if (!$id) {
        log_message('error', '❌ ID tidak ditemukan di update_berita()');
        $this->session->set_flashdata('error', 'Terjadi kesalahan: ID tidak ditemukan.');
        redirect('admin/tambah_berita');
        return;
    }

    // Validasi form
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('isi', 'Isi', 'required');
    $this->form_validation->set_rules('tipe_berita', 'Tipe Berita', 'required');
    $this->form_validation->set_rules('tanggal', 'Tanggal Berita', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->edit_berita($id);
        return;
    }

    // Lokasi upload
    $upload_path = FCPATH . 'uploads/';
    if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);
    if (!is_writable($upload_path)) {
        $this->session->set_flashdata('error', '❌ Folder upload tidak bisa ditulis.');
        redirect('admin/edit_berita/' . $id);
        return;
    }

    $gambar_lama = $this->input->post('gambar_lama');
    $gambar_baru = $gambar_lama;

    // Upload gambar utama jika ada
    if (!empty($_FILES['gambar']['name'])) {
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar_baru = uniqid('berita_', true) . '.' . $ext;

        if (move_uploaded_file($tmp_name, $upload_path . $gambar_baru)) {
            if ($gambar_lama && file_exists($upload_path . $gambar_lama)) {
                unlink($upload_path . $gambar_lama);
            }
        } else {
            $this->session->set_flashdata('error', '❌ Gagal upload gambar baru.');
            redirect('admin/edit_berita/' . $id);
            return;
        }
    }

    // Simpan data utama ke DB
    $data = [
        'judul'          => $this->input->post('judul'),
        'isi'            => $this->input->post('isi'),
        'tipe_berita'    => $this->input->post('tipe_berita'),
        'tanggal' => $this->input->post('tanggal'),
        'gambar'         => $gambar_baru,
    ];

    $this->Berita_model->update($id, $data);

    // Upload dokumentasi tambahan
    if (!empty($_FILES['dokumentasi']['name'][0])) {
        $dokumentasi_path = $upload_path . 'dokumentasi/';
        if (!is_dir($dokumentasi_path)) mkdir($dokumentasi_path, 0777, true);

        $dokumentasi_files = $_FILES['dokumentasi'];
        $jumlah_file = count($dokumentasi_files['name']);

        for ($i = 0; $i < $jumlah_file; $i++) {
            if (!empty($dokumentasi_files['name'][$i])) {
                $tmp_name = $dokumentasi_files['tmp_name'][$i];
                $ext = pathinfo($dokumentasi_files['name'][$i], PATHINFO_EXTENSION);
                $nama_file = uniqid('dokumentasi_', true) . '.' . $ext;

                if (move_uploaded_file($tmp_name, $dokumentasi_path . $nama_file)) {
                    $this->Berita_model->insert_dokumentasi([
                        'berita_id' => $id,
                        'nama_file' => $nama_file
                    ]);
                }
            }
        }
    }

    $this->session->set_flashdata('success', '✅ Berita berhasil diupdate.');
    redirect('admin/tambah_berita');
}



public function delete_dokumentasi_berita($id)
{
    $this->load->model('Berita_model');

    $dok = $this->Berita_model->get_dokumentasi_by_id($id);
    if ($dok) {
        $file_path = FCPATH . 'uploads/dokumentasi/' . $dok->nama_file;

        // Hapus file dari folder jika ada
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        // Hapus dari database
        $this->Berita_model->delete_dokumentasi_berita($id);

        // Redirect ke halaman edit berita sesuai ID berita
       redirect('admin/edit_berita/' . $dok->berita_id);
    } else {
        $this->session->set_flashdata('error', '❌ Dokumentasi tidak ditemukan.');
        redirect('admin/tambah_berita');
    }
}



	public function hapus_berita($id) {
		$this->Berita_model->delete($id);
		$this->session->set_flashdata('success', 'Berita berhasil dihapus.');
		redirect('admin/tambah_berita');
	}

	// === SLIDER ===
	public function slider() {
		$data['data_slider'] = $this->Slider_model->get_all();
		$this->load->view('admin/dist/tambahslider', $data);
	}

	public function tambah_slider()
{
    $upload_path = FCPATH . 'uploads/';
    $upload_path = str_replace('\\', '/', $upload_path);

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    if (!is_writable($upload_path)) {
        show_error("❌ Folder upload tidak bisa ditulis: {$upload_path}");
    }

    if ($this->input->method() === 'post') {
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
            $tmp_name = $_FILES['gambar']['tmp_name'];
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $new_name = uniqid('slider_', true) . '.' . $ext;

            if (move_uploaded_file($tmp_name, $upload_path . $new_name)) {
                // Simpan ke DB
                $this->Slider_model->insert([
                    'gambar' => $new_name
                ]);

                $this->session->set_flashdata('success', '✅ Slider berhasil ditambahkan.');
                redirect('admin/slider');
            } else {
                $this->session->set_flashdata('error', '❌ Gagal memindahkan file ke folder tujuan.');
                redirect('admin/tambah_slider');
            }
        } else {
            $this->session->set_flashdata('error', '❌ Tidak ada file yang diunggah atau ada error saat upload.');
            redirect('admin/tambah_slider');
        }
    }

    $data['data_slider'] = $this->Slider_model->get_all();
    $this->load->view('admin/dist/tambahslider', $data);
}


    public function edit_slider($id) {
    $data['slider'] = $this->Slider_model->get_by_id($id);
    if (!$data['slider']) {
        show_404();
    }

    $this->load->view('admin/dist/editslider', $data);
    }

    public function update_slider() {
    $id = $this->input->post('id');

    $slider = $this->Slider_model->get_by_id($id);
    if (!$slider) show_404();

    $upload_path = FCPATH . 'uploads/';
    $upload_path = str_replace('\\', '/', $upload_path);

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    if (!is_writable($upload_path)) {
        $this->session->set_flashdata('error', "❌ Folder upload tidak bisa ditulis: {$upload_path}");
        redirect('admin/edit_slider/' . $id);
        return;
    }

    $gambar_baru = $slider->gambar;

    // kalau ada file baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $new_name = uniqid('slider_', true) . '.' . $ext;

        if (move_uploaded_file($tmp_name, $upload_path . $new_name)) {
            // hapus file lama kalau ada
            if ($slider->gambar && file_exists($upload_path . $slider->gambar)) {
                unlink($upload_path . $slider->gambar);
            }
            $gambar_baru = $new_name;
        } else {
            $this->session->set_flashdata('error', '❌ Gagal memindahkan file baru ke folder tujuan.');
            redirect('admin/edit_slider/' . $id);
            return;
        }
    }

    // update ke database
    $this->Slider_model->update($id, ['gambar' => $gambar_baru]);
    $this->session->set_flashdata('success', '✅ Slider berhasil diupdate.');
    redirect('admin/slider');
}


	public function hapus_slider($id) {
    $slider = $this->Slider_model->get_by_id($id);
    if (!$slider) show_404();

    // hapus file di server
    if ($slider->gambar && file_exists(FCPATH . 'assets/img/' . $slider->gambar)) {
        unlink(FCPATH . 'assets/img/' . $slider->gambar);
    }

    $this->Slider_model->delete($id);
    $this->session->set_flashdata('success', 'Slider berhasil dihapus.');
    redirect('admin/slider');
}


    public function tambah_profile()
{
    $this->load->helper('text'); // ✅
    $data['profile'] = $this->Model_profile->get_all_profile();
    $this->load->view('admin/dist/tambahprofilep', $data);
}


public function act_tambah_profile()
{
    // Cek apakah sudah ada data profile
    $cek = $this->Model_profile->get_all_profile();

    if (count($cek) >= 1) {
        // Kalau sudah ada, set flashdata error & redirect
        $this->session->set_flashdata('error', 'Data profil sudah ada! Tidak bisa menambah lebih dari satu.');
        redirect('admin/tambah_profile');
        return; // Penting! Stop eksekusi
    }

    // Validasi input Wajib
    $this->form_validation->set_rules('tentang_kami', 'Tentang Kami', 'required|trim');
    $this->form_validation->set_rules('dasar_pendirian', 'Dasar Pendirian', 'required|trim');
    $this->form_validation->set_rules('sejarah', 'Sejarah', 'required|trim');
    $this->form_validation->set_rules('visi', 'Visi', 'required|trim');
    $this->form_validation->set_rules('misi', 'Misi', 'required|trim');
    $this->form_validation->set_rules('tujuan', 'Tujuan', 'required|trim');
    $this->form_validation->set_rules('komisaris', 'Nama Komisaris', 'required|trim');
    $this->form_validation->set_rules('direksi', 'Nama Direksi', 'required|trim');

    if ($this->form_validation->run() == FALSE) {
        // Jika validasi gagal, kembali ke form
        $this->tambah_profile();
    } else {
        // Input lolos validasi, siap simpan
        $data = [
            'tentang_kami' => $this->input->post('tentang_kami', true),
            'dasar_pendirian' => $this->input->post('dasar_pendirian', true),
            'sejarah' => $this->input->post('sejarah', true),
            'visi' => $this->input->post('visi', true),
            'misi' => $this->input->post('misi', true),
            'tujuan' => $this->input->post('tujuan', true),
            'komisaris' => $this->input->post('komisaris', true),
            'direksi' => $this->input->post('direksi', true)
        ];

        // Simpan ke DB
        $this->Model_profile->insert_profile($data);

        // Set flashdata sukses & redirect
        $this->session->set_flashdata('success', 'Profil berhasil ditambahkan!');
        redirect('admin/tambah_profile');
    }
}



public function edit_profile($id)
{
    $data['profile'] = $this->Model_profile->get_profile_by_id($id);

    if (!$data['profile']) {
        show_404();
    }

    $this->load->view('admin/dist/editprofilep', $data);
}

public function update_profile()
{
    $id = $this->input->post('id');

    $data = [
        'tentang_kami'     => $this->input->post('tentang_kami'),
        'dasar_pendirian'  => $this->input->post('dasar_pendirian'),
        'sejarah'          => $this->input->post('sejarah'),
        'visi'             => $this->input->post('visi'),
        'misi'             => $this->input->post('misi'),
        'tujuan'           => $this->input->post('tujuan'),
        'komisaris'        => $this->input->post('komisaris'),
        'direksi'          => $this->input->post('direksi')
    ];

    $this->Model_profile->update_profile($id, $data);

    $this->session->set_flashdata('success', 'Profil berhasil diupdate!');
    redirect('admin/tambah_profile');
}


public function hapus_profile($id)
{
    // Panggil model untuk hapus
    $this->Model_profile->delete_profile($id);

    // Set flashdata kalau mau
    $this->session->set_flashdata('success', 'Data profil berhasil dihapus!');

    // Redirect balik ke halaman profil
    redirect('admin/tambah_profile');
}

 // Tambah kontak
public function tambah_kontakk() {
    $data['data_kontak'] = $this->Kontak_model->get_all();
		$this->load->view('admin/dist/tambahkontak', $data);
}
 // === KONTAK ===
public function tambah_kontak() {
    $data['data_kontak'] = $this->Kontak_model->get_all();
   $this->load->view('partial/header', $data);
		$this->load->view('partial/nav', $data);
		$this->load->view('dashboard/kontak', $data);
		$this->load->view('partial/footer', $data);
}

    public function act_tambah_kontak()
    {
        $this->form_validation->set_rules('name', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('message', 'Pesan', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/tambah_kontak'); // ganti dengan view form kamu
        } else {
            $data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'message' => $this->input->post('message'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->Kontak_model->insert($data);
            $this->session->set_flashdata('success', 'Kontak berhasil ditambahkan');
            redirect('admin/tambah_kontak');
        }
    }


    // Hapus kontak
    public function hapus_kontak($id)
    {
        $kontak = $this->Kontak_model->get_by_id($id);

        if (!$kontak) {
            show_404();
        }

        $this->Kontak_model->delete($id);
        $this->session->set_flashdata('success', 'Kontak berhasil dihapus');
        redirect('admin/tambah_kontakk');
    }
}