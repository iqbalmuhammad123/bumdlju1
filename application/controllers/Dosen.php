<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends CI_Controller {

	
	public function index()
	{

        // load database dosen
        $data_dosen = $this->db->get("dosen")->result();


        // kirirm ke view
        $data = [
            "data_dosen" => $data_dosen,
        ];

		$this->load->view('admin/header');
		$this->load->view('dosen/index',$data);
		$this->load->view('admin/footer');
	}

    //     $this->load->helper(array('form', 'url'));

    //     $this->load->library('form_validation');

    //     $this->form_validation->set_rules('username', 'Username', 'required');
    //     $this->form_validation->set_rules('password', 'Password', 'required',
    //             array('required' => 'You must provide a %s.')
    //             );
    //     $this->form_validation->set_rules('passconf', 'Password Confirmation', 'required');
    //     $this->form_validation->set_rules('email', 'Email', 'required');

    //     if ($this->form_validation->run() == FALSE)
    //     {
    //         $this->load->view('myform');
    //     }
    //     else
    //     {
    //         $this->load->view('formsuccess');
    // }


    public function tambah() {

        $this->load->view('admin/header');
		$this->load->view('dosen/tambah');
		$this->load->view('admin/footer');


    }

    public function act_tambah() {
        $data = [
            "nidn" => $this->input->post("nidn"),
            "nama" => $this->input->post("nama"),
            "alamat" => $this->input->post("alamat"),
            "prodi" => $this->input->post("prodi"),
        ];

        // input ke database
        $input = $this->db->insert("dosen",$data);
        if ($input) {
            redirect('dosen');
            
        } else {
            echo "<script>alert('Data gagal di input')</script>";
        }
    }

    public function hapus_data($id) {

        $this->db->where('id', $id);
        $delete = $this->db->delete('dosen');

        if ($delete) {
            echo "<script>alert('Data berhasil Dihapus')</script>";
            redirect('dosen','refresh');
            
        } else {
            echo "<script>alert('Data gagal Dihapus')</script>";
        }
    }

    public function edit_data($id)
    {
        $data ['dosen']= $this->M_dosen->ambil_id_dosen($id);
        $this->load->view('admin/header');
		$this->load->view('dosen/edit_data');
		$this->load->view('admin/footer');  
    }

    public function act_edit_data($id) 
    {
        $this->M_dosen->act_edit_data($id);
        redirect('Dosen');
    }

}
