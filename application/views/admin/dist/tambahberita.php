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
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="../assets/images/favicon.png" />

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
        color: rgb(0, 0, 0) !important;
    }
    </style>
</head>

<body>
    <!-- notif data berhasil ditambah -->
    <?php if ($this->session->flashdata('success')): ?>
    <script type="text/javascript">
    alert("<?php echo $this->session->flashdata('success'); ?>");
    window.location.href = "<?php echo base_url('admin/tambah_berita'); ?>";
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
                <li class="nav-item pt-3">
                    <a class="nav-link d-block" href="index.html">
                        <img class="sidebar-brand-logo" src="../assets/images/logo.svg" alt="">
                        <img class="sidebar-brand-logomini" src="../assets/images/logo-mini.svg" alt="">
                        <div class="small fw-light pt-1">Responsive Dashboard </div>
                    </a>
                    <form class="d-flex align-items-center" action="#">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <i class="input-group-text border-0 mdi mdi-magnify"></i>
                            </div>
                            <input type="text" class="form-control border-0" placeholder="Search">
                        </div>
                    </form>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin/index') ?>">
                        <i class="mdi mdi-compass-outline menu-icon"></i>
                        <span class="menu-title">Dashboard</span>
                    </a>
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
                    </div>
                </li>

                <li class="nav-item pt-3">
                    <a class="nav-link" href="docs/documentation.html" target="_blank">
                        <i class="mdi mdi-file-document-box menu-icon"></i>
                        <span class="menu-title">Documentation</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- partial -->
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title"> Form Tambah Data Berita </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Forms</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tambah data Berita</li>
                        </ol>
                    </nav>
                </div>
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Tambah data Berita</h4>
                                <form class="forms-sample" action="<?php echo base_url("admin/act_tambah_berita") ?>"
                                    method="POST" enctype="multipart/form-data">
                                    <div class="form-group row">
                                        <label for="gambar" class="col-sm-3 col-form-label">Gambar</label>
                                        <div class="col-sm-9">
                                            <input type="file" name="gambar" id="gambar" class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="judul" class="col-sm-3 col-form-label">Nama Berita</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?php echo form_error('judul') ? 'is-invalid' : ''; ?>"
                                                name="judul" id="judul" value="<?php echo set_value('judul'); ?>"
                                                placeholder="Nama berita">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('judul'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="isi" class="col-sm-3 col-form-label">Deskripsi Berita</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?php echo form_error('isi') ? 'is-invalid' : ''; ?>"
                                                name="isi" id="isi" value="<?php echo set_value('isi'); ?>"
                                                placeholder="Deskripsi Berita">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('isi'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="tanggal" class="col-sm-3 col-form-label">Tanggal Berita</label>
                                        <div class="col-sm-9">
                                            <input type="date"
                                                class="form-control <?php echo form_error('tanggal') ? 'is-invalid' : ''; ?>"
                                                name="tanggal" id="tanggal" value="<?php echo set_value('tanggal'); ?>"
                                                placeholder="Tanggal Berita">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('tanggal'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="tipe_berita" class="col-sm-3 col-form-label">Tipe Berita</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?php echo form_error('tipe_berita') ? 'is-invalid' : ''; ?>"
                                                name="tipe_berita" id="tipe_berita"
                                                value="<?php echo set_value('tipe_berita'); ?>"
                                                placeholder="Tipe Berita">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('tipe_berita'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Tambah Berita</button>
                                    <button class="btn btn-light">Cancel</button>
                                </form>
                            </div>
                            <h4 class="card-title ms-2">Table Berita</h4>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>gambar</th>
                                            <th>Judul</th>
                                            <th>Deskripsi</th>
                                            <th>Tanggal</th>
                                            <th>Tipe Berita</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $nomor = 1;
                                        if (!empty($data_berita)) {
                                            foreach ($data_berita as $berita) {
                                        ?>
                                        <tr>
                                            <td><?php echo $nomor++; ?></td>
                                            <td><img style="width: 50px; height: 50px;"
                                                    src="<?php echo base_url('assets/img/' . $berita->gambar); ?>">
                                            </td>
                                            <td><?php echo htmlspecialchars($berita->judul); ?></td>
                                            <td style="white-space: normal; max-width: 300px; word-wrap: break-word;">
                                                <?php echo nl2br(htmlspecialchars($berita->isi)); ?>
                                            </td>
                                            <td style="white-space: normal; max-width: 300px; word-wrap: break-word;">
                                                <?php echo nl2br(htmlspecialchars($berita->tanggal)); ?>
                                            </td>
                                            <td style="white-space: normal; max-width: 300px; word-wrap: break-word;">
                                                <?php echo nl2br(htmlspecialchars($berita->tipe_berita)); ?>
                                            </td>


                                            <td>
                                                <a
                                                    href="<?php echo base_url() ?>admin/edit_berita/<?php echo $berita->id ?>">Edit</a>
                                                |
                                                <a href="<?php echo base_url('admin/hapus_berita/' . $berita->id); ?>"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                                            </td>
                                        </tr>
                                        <?php
                                            }
                                        } else {
                                            ?>
                                        <tr>
                                            <td colspan="12" class="text-center">Tidak ada data katalog</td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">

                        </div>
                    </div>
                </div>
            </div>

            <!-- menghilangkan alert session -->
            <script>
            <?php if ($this->session->flashdata('success')): ?>
            setTimeout(function() {
                var flashMessage = document.getElementById('flash-message');
                if (flashMessage) {
                    flashMessage.style.display = 'none';

                }
            }, 5000);
            <?php endif; ?>
            </script>
            <!-- content-wrapper ends -->
            <!-- partial:partials/_footer.html -->
            <!-- partial -->
        </div>
        <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="../assets/vendors/select2/select2.min.js"></script>
    <script src="../assets/vendors/typeahead.js/typeahead.bundle.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="../assets/js/off-canvas.js"></script>
    <script src="../assets/js/misc.js"></script>
    <script src="../assets/js/settings.js"></script>
    <script src="../assets/js/todolist.js"></script>
    <script src="../assets/js/hoverable-collapse.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="../assets/js/file-upload.js"></script>
    <script src="../assets/js/typeahead.js"></script>
    <script src="../assets/js/select2.js"></script>
    <!-- End custom js for this page -->
</body>

</html>