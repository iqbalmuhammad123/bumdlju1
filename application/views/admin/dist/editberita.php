<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Admin | Edit Data Berita</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logolju.ico'); ?>">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Style -->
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

    .breadcrumb {
        background: transparent;
        padding: 0;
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

    <!-- ===== HAMBURGER NAV (Mobile) ===== -->
    <nav class="navbar navbar-light d-md-none" style="background:#007bff; padding:10px;">
        <button class="navbar-toggler ms-auto text-white" type="button" data-bs-toggle="collapse"
            data-bs-target="#mobileSidebar">
            <span class="navbar-toggler-icon"></span>
        </button>
    </nav>

    <!-- ===== SIDEBAR ===== -->
    <div class="collapse d-md-block sidebar" id="mobileSidebar">
        <nav class="d-flex flex-column align-items-center p-3">
            <!-- Logo Perusahaan -->
            <div class="nav-profile-image text-center mb-3">
                <img src="<?= base_url('assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png') ?>" alt="Logo">
            </div>
            <h6 class="text-center fw-bold text-white">BUMD PT Lampung Jasa Utama</h6>

            <!-- Navigasi Sidebar -->
            <ul class="nav flex-column w-100 mt-4">
                <li class="nav-item mt-2">
                    <a class="nav-link text-white" href="<?= base_url('admin/index') ?>">
                        <i class="bi bi-house"></i>
                        <span class="menu-title">Beranda</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" data-bs-toggle="collapse" href="#formsMenu">
                        <i class="bi bi-pencil-square"></i>
                        <span class="menu-title">Tambah Data</span>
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
                                    Profile</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link text-white" href="<?= base_url('admin/tambah_kontakk') ?>">
                        <i class="bi bi-file-earmark-text"></i>
                        <span class="menu-title">Kritik dan Saran</span>
                    </a>
                </li>
                <li class="nav-item mt-4 w-100 px-3">
                    <a class="btn btn-light w-100" href="<?= base_url('login/logout') ?>">Logout</a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- ===== MAIN PANEL ===== -->
    <div class="main-panel">
        <div class="container">
            <!-- Breadcrumb Navigasi -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/index') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Data Berita</li>
                </ol>
            </nav>

            <h3 class="fw-bold mb-4">Edit Data Berita</h3>

            <!-- ===== Form Edit ===== -->
            <div class="card p-4">
                <form action="<?= base_url('admin/update_berita') ?>" method="POST" enctype="multipart/form-data">
                    <!-- Hidden untuk ID dan gambar lama -->
                    <input type="hidden" name="id" value="<?= $berita->id ?>">
                    <input type="hidden" name="gambar_lama" value="<?= $berita->gambar ?>">

                    <!-- Gambar Lama -->
                    <div class="mb-3">
                        <label class="form-label">Gambar Lama</label><br>
                        <?php if (!empty($berita->gambar)) : ?>
                        <img src="<?= base_url('uploads/' . $berita->gambar); ?>" class="img-thumbnail mb-2"
                            style="max-width: 250px;">
                        <?php else : ?>
                        <p class="text-muted">Tidak ada gambar</p>
                        <?php endif; ?>
                        <input class="form-control mt-2" type="file" name="gambar">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>

                    <!-- Dokumentasi -->
                    <div class="mb-3">
                        <label class="form-label">Dokumentasi Berita</label>
                        <div class="row">
                            <?php if (!empty($berita->dokumentasi)) : ?>
                            <?php foreach ($berita->dokumentasi as $dok) : ?>
                            <?php if (is_object($dok)) : ?>
                            <div class="col-md-3 mb-3 text-center">
                                <img src="<?= base_url('uploads/dokumentasi/' . $dok->nama_file); ?>"
                                    class="img-fluid rounded mb-2"
                                    style="height: 120px; object-fit: cover; border: 1px solid #ccc; padding: 2px;">
                                <br>
                                <a href="<?= base_url('admin/delete_dokumentasi_berita/' . $dok->id); ?>"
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

                    <!-- Judul Berita -->
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Berita</label>
                        <input type="text" class="form-control <?= form_error('judul') ? 'is-invalid' : ''; ?>"
                            name="judul" id="judul" value="<?= set_value('judul', $berita->judul) ?>"
                            placeholder="Judul Berita">
                        <div class="invalid-feedback"><?= form_error('judul'); ?></div>
                    </div>

                    <!-- Isi Berita -->
                    <div class="mb-3">
                        <label for="isi" class="form-label">Isi Berita</label>
                        <textarea name="isi" id="isi" class="form-control <?= form_error('isi') ? 'is-invalid' : ''; ?>"
                            rows="5" placeholder="Isi lengkap berita"><?= set_value('isi', $berita->isi) ?></textarea>
                        <div class="invalid-feedback"><?= form_error('isi'); ?></div>
                    </div>

                    <!-- Tanggal Berita -->
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Berita</label>
                        <input type="date" class="form-control <?= form_error('tanggal') ? 'is-invalid' : ''; ?>"
                            name="tanggal" id="tanggal" value="<?= set_value('tanggal', $berita->tanggal) ?>">
                        <div class="invalid-feedback"><?= form_error('tanggal'); ?></div>
                    </div>

                    <!-- Tipe Berita -->
                    <div class="mb-3">
                        <label for="tipe_berita" class="form-label">Tipe Berita</label>
                        <select class="form-control <?= form_error('tipe_berita') ? 'is-invalid' : ''; ?>"
                            name="tipe_berita" id="tipe_berita">
                            <option value="">-- Pilih Tipe Berita --</option>
                            <option value="Utama"
                                <?= set_value('tipe_berita', $berita->tipe_berita) == 'utama' ? 'selected' : ''; ?>>
                                Utama</option>
                            <option value="Lainnya"
                                <?= set_value('tipe_berita', $berita->tipe_berita) == 'lainnya' ? 'selected' : ''; ?>>
                                Lainnya</option>
                        </select>
                        <div class="invalid-feedback"><?= form_error('tipe_berita'); ?></div>
                    </div>




                    <!-- Tombol Simpan dan Batal -->
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?= base_url('admin/tambah_berita') ?>" class="btn btn-light ms-2">Batal</a>
                </form>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/23h5viswu5un3ynmrns19rpt3k3ri2738xyvuby43iwafhbs/tinymce/6/tinymce.min.js"
        referrerpolicy="origin">
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        tinymce.init({
            selector: 'textarea#isi',
            menubar: false,
            plugins: 'lists link code',
            toolbar: 'undo redo | bold italic | bullist numlist | code',
            height: 300
        });
    });
    </script>
</body>

</html>