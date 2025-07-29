<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Admin | Edit Data Usaha</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logolju.ico'); ?>">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f0f4f8;
    }

    .sidebar {
        width: 240px;
        position: fixed;
        height: 100vh;
        background: #007bff;
        color: #fff;
        overflow-y: auto;
        box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
    }

    .sidebar .nav-link {
        color: #f0f0f0;
        padding: 12px 20px;
        display: block;
        transition: background 0.2s, color 0.2s;
    }

    .sidebar .nav-link:hover {
        background: #ffffff20;
        color: #fff;
        text-decoration: none;
    }

    .sidebar .nav-profile-image img {
        max-width: 70%;
        background: #fff;
        border-radius: 50%;
        padding: 10px;
    }

    .sidebar .menu-title {
        margin-left: 10px;
    }

    .main-panel {
        margin-left: 240px;
        padding: 40px;
    }

    .card {
        border: none;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    }

    .btn-primary {
        background: #007bff;
        border: none;
    }

    .btn-primary:hover {
        background: #0069d9;
    }

    .btn-light {
        border: 1px solid #ddd;
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
    }

    .breadcrumb a {
        text-decoration: none;
        color: #007bff;
    }

    .breadcrumb-item+.breadcrumb-item::before {
        content: ">";
    }

    @media (max-width: 768px) {
        .sidebar {
            position: relative;
            width: 100%;
            height: auto;
        }

        .main-panel {
            margin-left: 0;
            padding: 20px;
        }
    }
    </style>
</head>

<body>
    <!-- ===== HAMBURGER (MOBILE) ===== -->
    <nav class="navbar navbar-light d-md-none" style="background:#007bff; padding:10px;">
        <button class="navbar-toggler ms-auto text-white" type="button" data-bs-toggle="collapse"
            data-bs-target="#mobileSidebar">
            <span class="navbar-toggler-icon"></span>
        </button>
    </nav>

    <!-- ===== SIDEBAR ===== -->
    <div class="collapse d-md-block sidebar" id="mobileSidebar">
        <nav class="d-flex flex-column align-items-center p-3"
            style="background:#007bff; height:100vh; overflow-y:auto;">
            <div class="nav-profile-image text-center mb-3">
                <img src="<?= base_url('assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png') ?>" alt="Logo"
                    style="max-width: 70%; background: #fff; border-radius: 50%; padding: 10px;">
            </div>
            <h6 class="text-center fw-bold text-white">BUMD PT Lampung Jasa Utama</h6>

            <ul class="nav flex-column w-100 mt-4">
                <li class="nav-item mt-2">
                    <a class="nav-link text-white" href="<?= base_url('admin/index') ?>">
                        <i class="bi bi-house"></i>
                        <span class="menu-title text-light"> Beranda</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" data-bs-toggle="collapse" href="#formsMenu">
                        <i class="bi bi-pencil-square"></i>
                        <span class="menu-title text-light"> Tambah Data</span>
                    </a>
                    <div class="collapse ps-3" id="formsMenu">
                        <ul class="nav flex-column">
                            <li><a class="nav-link text-white" href="<?= base_url('admin/tambah_usaha') ?>">Tambah
                                    Usaha</a></li>
                            <li><a class="nav-link text-white" href="<?= base_url('admin/tambah_berita') ?>">Tambah
                                    Berita</a></li>
                            <li><a class="nav-link text-white" href="<?= base_url('admin/tambah_slider') ?>">Tambah
                                    Slider</a></li>
                            <li><a class="nav-link text-white" href="<?= base_url('admin/tambah_profile') ?>">Tambah
                                    Profile
                                </a></li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item mt-2">
                    <a class="nav-link text-white" href="<?= base_url('admin/tambah_kontakk') ?>">
                        <i class="bi bi-file-earmark-text"></i>
                        <span class="menu-title text-light"> Kritik dan Saran</span>
                    </a>
                </li>

                <li class="nav-item mt-4 w-100 px-3">
                    <a class="btn btn-light w-100" href="<?= base_url('login/logout') ?>">Logout</a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Panel -->
    <div class="main-panel">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/index') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Data Usaha</li>
                </ol>
            </nav>

            <h3 class="fw-bold mb-4">Edit Data Usaha</h3>

            <div class="card p-4">
                <form action="<?= base_url('admin/update_data') ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $usaha->id ?>">
                    <input type="hidden" name="gambar_lama" value="<?= $usaha->gambar ?>">

                    <!-- Gambar Lama -->
                    <div class="mb-3">
                        <label class="form-label">Gambar Lama</label><br>
                        <?php if (!empty($usaha->gambar)) : ?>
                        <img src="<?= base_url('uploads/' . $usaha->gambar); ?>" alt="Gambar Usaha"
                            class="img-thumbnail mb-2" style="max-width: 250px;">
                        <?php else : ?>
                        <p class="text-muted">Tidak ada gambar</p>
                        <?php endif; ?>
                    </div>

                    <!-- Upload Gambar Baru -->
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Ganti Gambar</label>
                        <input class="form-control" type="file" name="gambar" id="gambar">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>

                    <!-- Nama Usaha -->
                    <div class="mb-3">
                        <label for="judul" class="form-label">Nama Usaha</label>
                        <input type="text" class="form-control <?= form_error('judul') ? 'is-invalid' : ''; ?>"
                            name="judul" id="judul" value="<?= set_value('judul', $usaha->judul) ?>"
                            placeholder="Nama Usaha">
                        <div class="invalid-feedback"><?= form_error('judul'); ?></div>
                    </div>

                    <!-- Deskripsi Usaha -->
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Usaha</label>
                        <textarea name="deskripsi" id="deskripsi"
                            class="form-control <?= form_error('deskripsi') ? 'is-invalid' : ''; ?>"
                            rows="5"><?= set_value('deskripsi', $usaha->deskripsi) ?></textarea>
                        <div class="invalid-feedback"><?= form_error('deskripsi'); ?></div>
                    </div>

                    <!-- Admin Usaha -->
                    <div class="mb-3">
                        <label for="admin" class="form-label">Admin Usaha</label>
                        <input type="text" class="form-control <?= form_error('admin') ? 'is-invalid' : ''; ?>"
                            name="admin" id="admin" value="<?= set_value('admin', $usaha->admin) ?>"
                            placeholder="Nama Admin Usaha">
                        <div class="invalid-feedback"><?= form_error('admin'); ?></div>
                    </div>

                    <!-- Dokumentasi -->
                    <div class="mb-3">
                        <label class="form-label">Dokumentasi Usaha</label>
                        <div class="row">
                            <?php if (!empty($dokumentasi)) : ?>
                            <?php foreach ($dokumentasi as $dok) : ?>
                            <?php if (is_object($dok)) : ?>
                            <div class="col-md-3 mb-3">
                                <img src="<?= base_url('uploads/' . $dok->filename); ?>" class="img-fluid rounded mb-2">
                                <a href="<?= base_url('admin/delete_dokumentasi/' . $dok->id); ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus dokumentasi ini?')">Hapus</a>
                            </div>
                            <?php endif; ?>
                            <?php endforeach; ?>
                            <?php else : ?>
                            <p class="text-muted">Belum ada dokumentasi.</p>
                            <?php endif; ?>
                        </div>

                        <label class="form-label mt-3">Tambah Dokumentasi Baru</label>
                        <input type="file" name="dokumentasi[]" multiple class="form-control">
                        <small class="text-muted">Bisa upload lebih dari satu file.</small>
                    </div>



                    <!-- Tombol -->
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?= base_url('admin/tambah_usaha') ?>" class="btn btn-light ms-2">Batal</a>
                </form>
            </div>


            <?php if (!$usaha): ?>
            <div class="alert alert-danger mt-4">Data usaha tidak ditemukan.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.tiny.cloud/1/23h5viswu5un3ynmrns19rpt3k3ri2738xyvuby43iwafhbs/tinymce/6/tinymce.min.js"
        referrerpolicy="origin">
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        tinymce.init({
            selector: 'textarea#isi, textarea#deskripsi', // tambahkan selector kedua
            menubar: false,
            plugins: 'lists link code',
            toolbar: 'undo redo | bold italic | bullist numlist | code',
            height: 300
        });
    });
    </script>
</body>

</html>