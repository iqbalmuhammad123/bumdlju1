<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profilep extends CI_Controller {

    public function index()
    {
        $data['judul'] = 'Pimpinan Perusahaan';

        $data['bupati'] = [
            'nama' => 'H. Muhammad Ridwan, S.H., M.Si',
            'jabatan' => 'Bupati Kabupaten Sejahtera',
            'foto' => base_url('assets/img/b2.jpg'),
            'ttl' => 'Bandung, 12 Mei 1970',
            'pendidikan' => 'Magister Administrasi Publik – Universitas Padjadjaran',
            'motto' => 'Melayani dengan hati, membangun dengan aksi',
            'profil' => 'Beliau adalah pemimpin berpengalaman dengan latar belakang hukum dan pemerintahan.'
        ];

        $data['wakil'] = [
            'nama' => 'Drs. Ahmad Yani',
            'jabatan' => 'Wakil Bupati Kabupaten Sejahtera',
            'foto' => base_url('assets/img/b1.jpg'),
            'ttl' => 'Cimahi, 20 Januari 1972',
            'pendidikan' => 'Sarjana Ilmu Sosial – Universitas Indonesia',
            'motto' => 'Bersama rakyat, membangun masa depan',
            'profil' => 'Memiliki pengalaman di bidang sosial kemasyarakatan dan organisasi kepemudaan.'
        ];

        $data['visi'] = 'Mewujudkan Kabupaten Sejahtera yang Mandiri, Adil, dan Berdaya Saing';
        $data['misi'] = [
            'Meningkatkan pelayanan publik yang transparan',
            'Membangun infrastruktur secara merata',
            'Meningkatkan kualitas pendidikan dan kesehatan',
            'Mengembangkan potensi ekonomi lokal',
            'Menjaga kelestarian lingkungan dan budaya lokal'
        ];

        // kirim $data ke view utama
        $this->load->view('partial/header');
        $this->load->view('partial/nav');
        $this->load->view('dashboard/profilep', $data);
        $this->load->view('partial/footer');
    }
}