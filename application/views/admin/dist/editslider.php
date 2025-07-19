<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Admin | Edit Slider</title>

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

    <!-- Hamburger Button -->
    <nav class="navbar navbar-light d-md-none" style="background:#007bff; padding:10px;">
        <button class="navbar-toggler ms-auto text-white" type="button" data-bs-toggle="collapse"
            data-bs-target="#mobileSidebar">
            <span class="navbar-toggler-icon"></span>
        </button>
    </nav>


    <!-- Sidebar (Collapsible) -->
    <div class="collapse d-md-block" id="mobileSidebar">
        <nav class="sidebar d-flex flex-column align-items-center p-3">
            <div class="nav-profile-image text-center mb-3">
                <img src="../assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png" alt="Logo">
            </div>
            <h6 class="text-center fw-bold">BUMD PT Lampung Jasa Utama</h6>

            <ul class="nav flex-column w-100 mt-4">
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#dashboardMenu">
                        <i class="bi bi-speedometer2"></i>
                        <span class="menu-title"> Dashboard</span>
                    </a>
                    <div class="collapse" id="dashboardMenu">
                        <ul class="nav flex-column ps-4">
                            <li><a class="nav-link" href="<?= base_url('admin/index') ?>">Beranda</a></li>
                            <li><a class="nav-link" href="<?= base_url('admin/statistik') ?>">Statistik</a></li>
                            <li><a class="nav-link" href="<?= base_url('admin/laporan') ?>">Laporan</a></li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item mt-2">
                    <a class="nav-link" data-bs-toggle="collapse" href="#formsMenu">
                        <i class="bi bi-pencil-square"></i>
                        <span class="menu-title"> Tambah Data</span>
                    </a>
                    <div class="collapse" id="formsMenu">
                        <ul class="nav flex-column ps-4">
                            <li><a class="nav-link" href="<?= base_url('admin/tambah_usaha') ?>">Tambah Usaha</a></li>
                            <li><a class="nav-link" href="<?= base_url('admin/tambah_berita') ?>">Tambah Berita</a></li>
                            <li><a class="nav-link" href="<?= base_url('admin/tambah_slider') ?>">Tambah Slider</a></li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item mt-2">
                    <a class="nav-link" href="docs/documentation.html" target="_blank">
                        <i class="bi bi-file-earmark-text"></i>
                        <span class="menu-title"> Documentation</span>
                    </a>
                </li>

                <li class="nav-item mt-4">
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
                    <li class="breadcrumb-item active" aria-current="page">Edit Slider</li>
                </ol>
            </nav>

            <h3 class="fw-bold mb-4">Edit Slider</h3>

            <div class="card p-4">
                <form action="<?= base_url('admin/update_slider') ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $slider->id ?>">
                    <input type="hidden" name="gambar_lama" value="<?= $slider->gambar ?>">

                    <div class="mb-3">
                        <label class="form-label">Gambar Lama</label><br>
                        <?php if (!empty($slider->gambar)) : ?>
                        <img src="<?= base_url('assets/img/' . $slider->gambar); ?>" class="img-thumbnail mb-2"
                            style="max-width: 250px;">
                        <?php else : ?>
                        <p class="text-muted">Tidak ada gambar</p>
                        <?php endif; ?>
                        <input class="form-control mt-2" type="file" name="gambar">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?= base_url('admin/slider') ?>" class="btn btn-light ms-2">Batal</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>