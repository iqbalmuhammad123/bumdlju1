<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Kontak | BUMD PT Lampung Jasa Utama</title>
    <link rel="icon" href="<?= base_url('assets/img/logolju.ico') ?>">

    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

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
    <div class="container-scroller">
        <div class="row p-0 m-0 proBanner" id="proBanner">
            <div class="col-md-12 p-0 m-0">
            </div>
        </div>
        <!-- partial:partials/_sidebar.html -->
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
                    <img src="../assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png" alt="Logo"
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

        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title">Tabel Kritik dan Saran</h3>
                </div>

                <div class="mt-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Pesan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
              $no = 1;
              if (!empty($data_kontak)) {
                foreach ($data_kontak as $kontak) { ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= htmlspecialchars($kontak->name) ?></td>
                                            <td><?= htmlspecialchars($kontak->email) ?></td>
                                            <td style="white-space:normal; max-width:300px;">
                                                <?= nl2br(htmlspecialchars($kontak->message)) ?></td>
                                            <td>
                                                <a href="<?= base_url('admin/hapus_kontak/' . $kontak->id) ?>"
                                                onclick="return confirm('Yakin hapus kontak ini?')"
                                                class="btn btn-danger btn-sm">
                                                Hapus
                                                </a>
                                            </td>
                                        </tr>
                                        <?php }
                                            } else { ?>
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada data kontak</td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
        <script src="../assets/js/off-canvas.js"></script>
        <script src="../assets/js/misc.js"></script>
        <script src="../assets/js/settings.js"></script>
        <script src="../assets/js/todolist.js"></script>

</body>

</html>