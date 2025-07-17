<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Model_usaha');
		$this->load->model('Berita_model');
		$this->load->model('Slider_model');
		$this->load->library('form_validation');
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
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->tambah_usaha();
        return;
    }

    $config['upload_path']   = './assets/img/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size']      = 2048;

    $this->load->library('upload', $config);

    // Upload gambar utama
    if (!$this->upload->do_upload('gambar')) {
        $this->session->set_flashdata('error', $this->upload->display_errors());
        redirect('admin/tambah_usaha');
        return;
    }

    $data_upload = $this->upload->data();
    $gambar_utama = $data_upload['file_name'];

    // Simpan data usaha
    $data_usaha = [
        'gambar'    => $gambar_utama,
        'judul'     => $this->input->post('judul'),
        'deskripsi' => $this->input->post('deskripsi')
    ];
    $this->db->insert('usaha', $data_usaha);
    $usaha_id = $this->db->insert_id();

    // Upload dokumentasi (multi) —> ke tabel usaha_dokumentasi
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

    $this->session->set_flashdata('success', 'Usaha & dokumentasi berhasil ditambahkan.');
    redirect('admin/tambah_usaha');
}


public function edit_usaha($id) {
    $data['usaha'] = $this->Model_usaha->get_by_id($id); // Pastikan data diambil dengan benar
    
    if (!$data['usaha']) {
        show_404(); // Jika data tidak ada, tampilkan 404
    }

    // Ambil dokumentasi terkait usaha
    $data['dokumentasi'] = $this->db->get_where('usaha_dokumentasi', ['usaha_id' => $id])->result();
    
    $this->load->view('admin/dist/editusaha', $data); // Pastikan view-nya benar
}


public function update_data() {
    $id = $this->input->post('id');
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

    if ($this->form_validation->run() == FALSE) {
        redirect('admin/edit_usaha/' . $id);
    } else {
        // Handle gambar utama
        $config['upload_path'] = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $this->load->library('upload', $config);

        // Handle gambar utama (gambar usaha)
        $gambar_baru = $this->input->post('gambar_lama');
        if (!empty($_FILES['gambar']['name']) && $this->upload->do_upload('gambar')) {
            $upload_data = $this->upload->data();
            $gambar_baru = $upload_data['file_name'];
            if ($gambar_baru != $this->input->post('gambar_lama') && file_exists('./assets/img/'.$this->input->post('gambar_lama'))) {
                unlink('./assets/img/'.$this->input->post('gambar_lama'));
            }
        }

        // Update usaha
        $data = [
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'gambar' => $gambar_baru,
        ];
        $this->Model_usaha->update($id, $data);

        // Handle dokumentasi
        if (!empty($_FILES['dokumentasi']['name'][0])) {
            $files = $_FILES['dokumentasi'];
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] === 0) {
                    $_FILES['file']['name'] = $files['name'][$i];
                    $_FILES['file']['type'] = $files['type'][$i];
                    $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
                    $_FILES['file']['error'] = $files['error'][$i];
                    $_FILES['file']['size'] = $files['size'][$i];

                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('file')) {
                        $fileData = $this->upload->data();
                        // Insert new dokumentasi
                        $this->db->insert('usaha_dokumentasi', [
                            'usaha_id' => $id,
                            'filename' => $fileData['file_name']
                        ]);
                    }
                }
            }
        }

        // Handle removal of old dokumentasi
        if (!empty($this->input->post('remove_dokumentasi'))) {
            foreach ($this->input->post('remove_dokumentasi') as $dok_id) {
                // Get the file name to delete it
                $dokumentasi = $this->db->get_where('usaha_dokumentasi', ['id' => $dok_id])->row();
                if ($dokumentasi) {
                    $file_path = './assets/img/' . $dokumentasi->filename;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                    // Delete the document entry from the database
                    $this->db->delete('usaha_dokumentasi', ['id' => $dok_id]);
                }
            }
        }

        // Redirect back with success message
        $this->session->set_flashdata('success', 'Usaha berhasil diupdate.');
        redirect('admin/tambah_usaha');
    }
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
}