<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logolju.ico'); ?>">
    <title>Admin | BUMD PT Lampung Jasa Utama (Perseroda)</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="<?= base_url('assets/vendors/mdi/css/materialdesignicons.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/ti-icons/css/themify-icons.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/css/vendor.bundle.base.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/font-awesome/css/font-awesome.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/jquery-bar-rating/css-stars.css'); ?>">

    <!-- layout styles -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">

    <style>
    .sidebar {
        background-color: orange;
    }

    .sidebar .nav-link,
    .sidebar .sub-menu .nav-link {
        color: white !important;
    }

    .sidebar .menu-title {
        color: white !important;
    }

    .sidebar .menu-icon {
        color: white !important;
    }

    .sidebar .nav-link:hover,
    .sidebar .sub-menu .nav-link:hover {
        color: black !important;
    }
    </style>
</head>

<body>
    <div class="container-scroller">
        <?php if ($this->session->flashdata('success')): ?>
        <script>
        alert("<?= $this->session->flashdata('success'); ?>");
        window.location.href = "<?= base_url('admin/tambahusaha') ?>";
        </script>
        <?php endif; ?>


        <!-- Sidebar -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <ul class="nav">
                <li class="nav-item nav-profile border-bottom">
                    <a href="#" class="nav-link flex-column">
                        <div class="nav-profile-image">
                            <img src="../assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png" alt="profile"
                                style="background-color: #fff;">
                        </div>
                        <div style="text-align: right; padding: 20px;">
                            <div style="font-size: 14px; font-weight: bold; margin-top: 10px; margin-left: -30px;">BUMD
                                PT
                                Lampung Jasa
                                Utama</div>
                        </div>
                    </a>
                </li>
                <li class="nav-item pt-3">
                    <a class="nav-link d-block" href="<?= base_url('admin') ?>">
                        <img class="sidebar-brand-logo" src="<?= base_url('assets/images/logo.svg') ?>" alt="">
                        <img class="sidebar-brand-logomini" src="<?= base_url('assets/images/logo-mini.svg') ?>" alt="">
                        <div class="small fw-light pt-1">Responsive Dashboard </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('admin/index') ?>">
                        <i class="mdi mdi-compass-outline menu-icon"></i>
                        <span class="menu-title">Dashboard</span>
                    </a>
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