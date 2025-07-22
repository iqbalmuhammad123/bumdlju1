<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct() {
		parent::__construct();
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
    // ✅ Validasi input wajib isi
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
    $this->form_validation->set_rules('admin', 'Admin', 'required'); // Tambahkan rules validasi admin

    if ($this->form_validation->run() == FALSE) {
        // Kalau validasi gagal, balik ke halaman form tambah
        $this->tambah_usaha(); // Pastikan ini memanggil view form
        return;
    }

    // ✅ Konfigurasi upload gambar utama
    $config['upload_path']   = './assets/img/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size']      = 2048;

    $this->load->library('upload', $config);

    // ✅ Upload gambar utama
    if (!$this->upload->do_upload('gambar')) {
        $this->session->set_flashdata('error', $this->upload->display_errors());
        redirect('admin/tambah_usaha');
        return;
    }

    $data_upload = $this->upload->data();
    $gambar_utama = $data_upload['file_name'];

    // ✅ Simpan data usaha ke tabel usaha
    $data_usaha = [
        'gambar'    => $gambar_utama,
        'judul'     => $this->input->post('judul'),
        'deskripsi' => $this->input->post('deskripsi'),
        'admin'     => $this->input->post('admin') // Pastikan di-insert
    ];
    $this->db->insert('usaha', $data_usaha);
    $usaha_id = $this->db->insert_id();

    // ✅ Upload dokumentasi multiple ke tabel usaha_dokumentasi
    if (!empty($_FILES['dokumentasi']['name'][0])) {
        $files = $_FILES['dokumentasi'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== 0) continue;

            $_FILES['file']['name']     = $files['name'][$i];
            $_FILES['file']['type']     = $files['type'][$i];
            $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
            $_FILES['file']['error']    = $files['error'][$i];
            $_FILES['file']['size']     = $files['size'][$i];

            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {
                $fileData = $this->upload->data();

                $this->db->insert('usaha_dokumentasi', [
                    'usaha_id' => $usaha_id,
                    'filename' => $fileData['file_name']
                ]);
            }
        }
    }

    // ✅ Beri notifikasi sukses & redirect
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
    $data['dokumentasi'] = $this->db->get('usaha_dokumentasi')->result();

    $this->load->view('admin/dist/editusaha', $data);
}

public function update_data()
{
    $id = $this->input->post('id');
    $judul = $this->input->post('judul');
    $deskripsi = $this->input->post('deskripsi');
    $admin = $this->input->post('admin');
    $gambar_lama = $this->input->post('gambar_lama');

    // Upload gambar utama baru jika ada
    if (!empty($_FILES['gambar']['name'])) {
        $config['upload_path'] = './assets/img/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 2048;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar')) {
            $gambar_baru = $this->upload->data('file_name');
            if ($gambar_lama && file_exists('./assets/img/' . $gambar_lama)) {
                unlink('./assets/img/' . $gambar_lama);
            }
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('admin/edit_usaha/' . $id);
        }
    } else {
        $gambar_baru = $gambar_lama;
    }

    // Update data usaha
    $this->Model_usaha->update_usaha($id, [
        'judul' => $judul,
        'deskripsi' => $deskripsi,
        'admin' => $admin,
        'gambar' => $gambar_baru
    ]);

    // Upload dokumentasi baru jika ada
    if (!empty($_FILES['dokumentasi']['name'][0])) {
        $count = count($_FILES['dokumentasi']['name']);
        for ($i = 0; $i < $count; $i++) {
            $_FILES['file']['name'] = $_FILES['dokumentasi']['name'][$i];
            $_FILES['file']['type'] = $_FILES['dokumentasi']['type'][$i];
            $_FILES['file']['tmp_name'] = $_FILES['dokumentasi']['tmp_name'][$i];
            $_FILES['file']['error'] = $_FILES['dokumentasi']['error'][$i];
            $_FILES['file']['size'] = $_FILES['dokumentasi']['size'][$i];

            $config['upload_path'] = './assets/img/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {
                $fileData = $this->upload->data();
                $this->Model_usaha->insert_dokumentasi([
                    'usaha_id' => $id,
                    'filename' => $fileData['file_name']
                ]);
            }
        }
    }

    $this->session->set_flashdata('success', 'Data usaha berhasil diupdate.');
    redirect('admin/tambah_usaha/');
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



	public function hapus_usaha($id) {
		$this->Model_usaha->delete($id);
		$this->session->set_flashdata('success', 'Usaha berhasil dihapus.');
		redirect('admin/tambah_usaha');
	}

	// === BERITA ===
	public function tambah_berita() {
		$data['data_berita'] = $this->Berita_model->get_all();
		$this->load->view('admin/dist/tambahberita', $data);
	}

	public function act_tambah_berita() {
		$this->form_validation->set_rules('judul', 'Judul', 'required');
		$this->form_validation->set_rules('isi', 'Isi', 'required');
		$this->form_validation->set_rules('tipe_berita', 'Tipe Berita', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->tambah_berita();
		} else {
			$config['upload_path'] = './assets/img/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			$config['max_size'] = 2048;
			$config['file_name'] = time() . '_' . $_FILES['gambar']['name'];

			$this->load->library('upload', $config);

			if (!$this->upload->do_upload('gambar')) {
				$this->session->set_flashdata('error', $this->upload->display_errors());
				redirect('admin/tambah_berita');
			} else {
				$data_upload = $this->upload->data();
				$data = [
					'judul' => $this->input->post('judul'),
					'isi' => $this->input->post('isi'),
					'tanggal' => date('Y-m-d'),
					'tipe_berita' => $this->input->post('tipe_berita'),
					'gambar' => $data_upload['file_name'],
				];
				$this->Berita_model->insert($data);
				$this->session->set_flashdata('success', 'Berita berhasil ditambahkan.');
				redirect('admin/tambah_berita');
			}
		}
	}

	public function edit_berita($id) {
		$data['berita'] = $this->Berita_model->get_by_id($id);
		if (!$data['berita']) show_404();
		$this->load->view('admin/dist/editberita', $data);
	}

	public function update_berita() {
		$id = $this->input->post('id');
		$this->form_validation->set_rules('judul', 'Judul', 'required');
		$this->form_validation->set_rules('isi', 'Isi', 'required');
		$this->form_validation->set_rules('tipe_berita', 'Tipe Berita', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->edit_berita($id);
		} else {
			$config['upload_path'] = './assets/img/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			$config['max_size'] = 2048;

			$this->load->library('upload', $config);

			$gambar_baru = $this->input->post('gambar_lama');
			if (!empty($_FILES['gambar']['name']) && $this->upload->do_upload('gambar')) {
				$upload_data = $this->upload->data();
				$gambar_baru = $upload_data['file_name'];
				if ($gambar_baru != $this->input->post('gambar_lama') && file_exists('./assets/img/'.$this->input->post('gambar_lama'))) {
					unlink('./assets/img/'.$this->input->post('gambar_lama'));
				}
			}

			$data = [
				'judul' => $this->input->post('judul'),
				'isi' => $this->input->post('isi'),
				'tipe_berita' => $this->input->post('tipe_berita'),
				'gambar' => $gambar_baru,
			];

			$this->Berita_model->update($id, $data);
			$this->session->set_flashdata('success', 'Berita berhasil diupdate.');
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

	public function tambah_slider() {
		if ($_SERVER['REQUEST_METHOD'] == 'POST') {
			$config['upload_path'] = './assets/img/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size'] = 2048;

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('gambar')) {
				$data_upload = $this->upload->data();
				$this->Slider_model->insert(['gambar' => $data_upload['file_name']]);
				$this->session->set_flashdata('success', 'Slider berhasil ditambahkan.');
				redirect('admin/slider');
			} else {
				$this->session->set_flashdata('error', $this->upload->display_errors());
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

    $gambar_baru = $slider->gambar;
            
    if (!empty($_FILES['gambar']['name'])) {
        $config['upload_path'] = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 2048;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar')) {
            $data_upload = $this->upload->data();
            $gambar_baru = $data_upload['file_name'];
            if ($slider->gambar && file_exists('./assets/img/'.$slider->gambar)) {
                unlink('./assets/img/'.$slider->gambar);
            }
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('admin/edit_slider/'.$id);
            return;
        }
    }

    $this->Slider_model->update($id, ['gambar' => $gambar_baru]);
    $this->session->set_flashdata('success', 'Slider berhasil diupdate.');
    redirect('admin/slider');
}

	public function hapus_slider($id) {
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