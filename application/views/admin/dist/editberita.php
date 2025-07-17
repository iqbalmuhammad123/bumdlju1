<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=dice-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logolju.ico'); ?>">
    <title>Admin | BUMD PT Lampung Jasa Utama (Perseroda)</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../assets/vendors/font-awesome/css/font-awesome.min.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="../assets/vendors/jquery-bar-rating/css-stars.css">
    <link rel="stylesheet" href="../assets/vendors/font-awesome/css/font-awesome.min.css">
    <!-- End plugin css for this page -->
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- CSS Bootstrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS Select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet" />

    <!-- JS jQuery dan Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- jQuery dan Popper.js -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>

    <!-- JavaScript Bootstrap -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="../assets/images/favicon.png" />

    <style>
    .sidebar {
        height: 100vh;
        top: 0;
        left: 0;
        background-color: orange;
        overflow-y: auto;
    }

    .sidebar .nav-link {
        color: #ffffff !important;
    }

    .sidebar .nav-link:hover {
        color: black !important;
    }

    .sidebar .menu-title {
        color: #ffffff !important;
    }

    .sidebar .menu-icon {
        color: #ffffff !important;
    }
    </style>


</head>

<body>
    <!-- notif data berhasil ditambah -->
    <?php if ($this->session->flashdata('success')): ?>
    <script type="text/javascript">
    alert("<?php echo $this->session->flashdata('success'); ?>");
    window.location.href = "<?php echo base_url('admin/tambah_usaha'); ?>";
    </script>
    <?php endif; ?>
    <div class="container-scroller">
        <div class="row p-0 m-0 proBanner" id="proBanner">
            <div class="col-md-12 p-0 m-0">
            </div>
        </div>
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <ul class="nav">
                <li class="nav-item nav-profile border-bottom">
                    <a href="#" class="nav-link flex-column">
                        <div class="nav-profile-image">
                            <img src="../assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png" alt="profile"
                                style="background-color: #fff;">
                            <!--change to offline or busy as needed-->
                        </div>
                        <div style="text-align: right; padding: 20px;">
                            <div style="font-size: 14px; font-weight: bold; margin-top: 10px; margin-left: -30px;">BUMD
                                PT
                                Lampung Jasa
                                Utama</div>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#dashboardMenu" aria-expanded="false"
                        aria-controls="dashboardMenu">
                        <i class="mdi mdi-view-dashboard menu-icon"></i>
                        <span class="menu-title">Dashboard</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse" id="dashboardMenu">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= base_url('admin/index') ?>">
                                    <i class="mdi mdi-home-outline"></i> Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= base_url('admin/statistik') ?>">
                                    <i class="mdi mdi-chart-bar"></i> Statistik
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= base_url('admin/laporan') ?>">
                                    <i class="mdi mdi-file-document"></i> Laporan
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#forms" aria-expanded="false"
                        aria-controls="forms">
                        <i class="mdi mdi-format-list-bulleted menu-icon"></i>
                        <span class="menu-title">Tambah Data</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse" id="forms">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item"> <a class="nav-link"
                                    href="<?php echo base_url('admin/tambah_usaha') ?>">Tambah
                                    Usaha</a>
                            </li>
                        </ul>
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item"> <a class="nav-link"
                                    href=" <?php echo base_url('admin/tambah_berita') ?>">Tambah
                                    Berita</a></li>
                        </ul>
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item"> <a class="nav-link"
                                    href=" <?php echo base_url('admin/tambah_slider') ?>">Tambah
                                    Slider</a></li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item pt-3">
                    <a class="nav-link" href="docs/documentation.html" target="_blank">
                        <i class="mdi mdi-file-document-box menu-icon"></i>
                        <span class="menu-title">Documentation</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-danger" href="<?php echo base_url('login/logout') ?>">Logout</a>
                </li>
            </ul>
        </nav>

        <!-- Main Panel -->
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title"> Form Edit Data berita </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Forms</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit data berita</li>
                        </ol>
                    </nav>
                </div>

                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Edit Data berita</h4>
                                <form class="forms-sample" action="<?= base_url('admin/update_berita') ?>" method="POST"
                                    enctype="multipart/form-data">

                                    <!-- kirim id berita & nama gambar lama -->
                                    <input type="hidden" name="id" value="<?= $berita->id ?>">
                                    <input type="hidden" name="gambar_lama" value="<?= $berita->gambar ?>">

                                    <!-- Gambar lama -->
                                    <div class="form-group row">
                                        <label for="gambar" class="col-sm-3 col-form-label">Gambar Lama</label>
                                        <div class="col-sm-9">
                                            <?php if (!empty($berita->gambar)): ?>
                                            <img src="<?= base_url('assets/img/' . $berita->gambar); ?>" width="150"
                                                alt="Gambar berita" class="img-thumbnail mb-2">
                                            <?php else: ?>
                                            <p class="text-muted">Tidak ada gambar</p>
                                            <?php endif; ?>

                                            <input type="file" name="gambar" id="gambar" class="form-control mt-2">
                                            <small class="form-text text-muted">
                                                Kosongkan jika tidak ingin mengganti gambar.
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Judul -->
                                    <div class="form-group row">
                                        <label for="judul" class="col-sm-3 col-form-label">Judul Berita</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?= form_error('judul') ? 'is-invalid' : ''; ?>"
                                                name="judul" id="judul"
                                                value="<?= set_value('judul', $berita->judul) ?>"
                                                placeholder="Judul Berita">
                                            <div class="invalid-feedback">
                                                <?= form_error('judul'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Isi -->
                                    <div class="form-group row">
                                        <label for="isi" class="col-sm-3 col-form-label">Isi Berita</label>
                                        <div class="col-sm-9">
                                            <textarea name="isi" id="isi"
                                                class="form-control <?= form_error('isi') ? 'is-invalid' : ''; ?>"
                                                rows="5"
                                                placeholder="Isi berita"><?= set_value('isi', $berita->isi) ?></textarea>
                                            <div class="invalid-feedback">
                                                <?= form_error('isi'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tipe Berita -->
                                    <div class="form-group row">
                                        <label for="tipe_berita" class="col-sm-3 col-form-label">Tipe Berita</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?= form_error('tipe_berita') ? 'is-invalid' : ''; ?>"
                                                name="tipe_berita" id="tipe_berita"
                                                value="<?= set_value('tipe_berita', $berita->tipe_berita) ?>"
                                                placeholder="Tipe berita">
                                            <div class="invalid-feedback">
                                                <?= form_error('tipe_berita'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tombol -->
                                    <div class="form-group row">
                                        <div class="col-sm-9 offset-sm-3">
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            <a href="<?= base_url('admin/tambah_berita') ?>"
                                                class="btn btn-light">Batal</a>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- main-panel ends -->
    </div>
    <!-- container-scroller -->
    <?php if ($this->session->flashdata('error')): ?>
    <script>
    alert("<?= $this->session->flashdata('error'); ?>");
    </script>
    <?php endif; ?>

    <!-- plugins:js -->
    <script src="<?= base_url('assets/vendors/js/vendor.bundle.base.js'); ?>"></script>
    <script src="<?= base_url('assets/js/off-canvas.js'); ?>"></script>
    <script src="<?= base_url('assets/js/misc.js'); ?>"></script>
    <script src="<?= base_url('assets/js/settings.js'); ?>"></script>
    <script src="<?= base_url('assets/js/todolist.js'); ?>"></script>
    <script src="<?= base_url('assets/js/hoverable-collapse.js'); ?>"></script>
    <script src="<?= base_url('assets/js/file-upload.js'); ?>"></script>
</body>

</html>