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

        <div class="container full-page-shadow">
            <!-- carousel -->
            <!-- carousel -->

            <!-- usaha -->
            <section id="card" style="margin: 100px;">
                <div class="subt">
                    <h3 class="fw-bold mt-3 ms-2 mb-3">Jenis Usaha...</h3>
                </div>
                <div class="mb-1">
                    <div class="row">

                        <!-- Card 1 -->
                        <?php 
                        foreach ($data_usaha as $usaha) { 
                        ?>
                        <div class="col-md-4 mb-4">
                            <div class="card" style="max-width: 500px;">
                                <img style="max-width: 500px; height: 250px;"
                                    src="<?php echo base_url('assets/img/' . $usaha->gambar); ?>" class=" card-img-top "
                                    alt="...">
                                <div class="card-body">
                                    </h6>
                                    <h4 class="card-title"><span
                                            style="color: black;"><?php echo ($usaha->judul); ?></span>
                                    </h4>
                                    <p class="mt-3 mb-1"><?php echo ($usaha->deskripsi); ?></p>
                                    <a href="<?php echo base_url('usaha/detail/' . $usaha->id); ?>"
                                        class="btn btn-primary" style="font-size: 12px;">Lihat detail
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php } ?>

                    </div>
                </div>
            </section>
        </div>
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