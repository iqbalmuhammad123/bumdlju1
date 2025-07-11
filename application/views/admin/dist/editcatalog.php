<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logo30.ico'); ?>">
    <title>Admin | E-vent Mahasiswa</title>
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
</head>

<body>
    <div class="container-scroller">
        <div class="row p-0 m-0 proBanner" id="proBanner">
            <div class="col-md-12 p-0 m-0">
                <div class="card-body card-body-padding px-3 d-flex align-items-center justify-content-between">
                    <div class="ps-lg-3">
                        <div class="d-flex align-items-center justify-content-between">

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <ul class="nav">
                <li class="nav-item nav-profile border-bottom">
                    <a href="#" class="nav-link flex-column">
                        <div class="nav-profile-image">
                            <img src="../assets/images/faces/face1.jpg" alt="profile">
                            <!--change to offline or busy as needed-->
                        </div>
                        <div class="nav-profile-text d-flex ms-0 mb-3 flex-column">
                            <span class="fw-semibold mb-1 mt-2 text-center">Admin | E-Vent</span>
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
                    <a class="nav-link" href="<?php echo base_url('admin')?>">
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
                                    href="<?php echo base_url('admin/tambahdataevent')?>">Tambah Data
                                    Event</a>
                            </li>
                        </ul>
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item"> <a class="nav-link"
                                    href=" <?php echo base_url('admin/tambahdatacatalog')?>">Tambah
                                    Data
                                    Katalog</a></li>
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

        <!-- notif data berhasil ditambah -->
        <?php if ($this->session->flashdata('success')): ?>
        <script type="text/javascript">
        alert("<?php echo $this->session->flashdata('success'); ?>");
        window.location.href = "<?php echo base_url('admin/tambahdatacatalog'); ?>";
        </script>
        <?php endif; ?>
        <!-- partial -->
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title"> Form Tambah Data Katalog </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Forms</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tambah data katalog</li>
                        </ol>
                    </nav>
                </div>
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Tambah data katalog</h4>
                                <form class="forms-sample" action="<?php echo base_url("admin/act_edit_catalog") ?>"
                                    method="POST">
                                    <input type="hidden" name="id"
                                        value="<?= isset($catalog) ? $catalog['id'] : ''; ?>">

                                    <div class=" form-group row">
                                        <label for="gambar" class="col-sm-3 col-form-label">Gambar</label>
                                        <div class="col-sm-9"> <input type="file" name="gambar" id="gambar"
                                                value="<?= isset($catalog) ? $catalog['gambar'] : ''; ?>" id="gambar"
                                                placeholder="Pamflet Event" class="form-control"></div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="judul" class="col-sm-3 col-form-label">Nama
                                            event</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?php echo form_error('judul') ? 'is-invalid' : ''; ?>"
                                                name="judul" id="judul" value="<?php echo set_value('judul'); ?>"
                                                id="judul" placeholder="Nama event">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('judul'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="judul" class="col-sm-3 col-form-label">Deskripsi
                                            event</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?php echo form_error('deskripsi') ? 'is-invalid' : ''; ?>"
                                                name="deskripsi" id="deskripsi"
                                                value="<?php echo set_value('judul'); ?>" id="deskripsi"
                                                placeholder="Deskripsi event">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('deskripsi'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="jenis" class="col-sm-3 col-form-label">Jenis
                                            event</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?php echo form_error('jenis') ? 'is-invalid' : ''; ?>"
                                                name="jenis" id="jenis" value="<?php echo set_value('jenis'); ?>"
                                                id="jenis" placeholder="Genre event">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('jenis'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="tempat" class="col-sm-3 col-form-label">Tempat</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?php echo form_error('tempat') ? 'is-invalid' : ''; ?>"
                                                name="tempat" id="tempat" value="<?php echo set_value('tempat'); ?>"
                                                id="tempat" placeholder="Tempat">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('tempat'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="tanggal" class="col-sm-3 col-form-label">Tanggal</label>
                                        <div class="col-sm-9">
                                            <input type="date"
                                                class="form-control <?php echo form_error('tanggal') ? 'is-invalid' : ''; ?>"
                                                name="tanggal" id="tanggal" value="<?php echo set_value('tanggal'); ?>"
                                                id="tanggal" placeholder="Tanggal">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('tanggal'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="kategori" class="col-sm-3 col-form-label">Kategori</label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control <?php echo form_error('kategori') ? 'is-invalid' : ''; ?>"
                                                name="kategori" id="kategori value="
                                                <?php echo set_value('kategori'); ?> id="kategori"
                                                placeholder="Kategori">
                                            <div class="invalid-feedback">
                                                <?php echo form_error('kategori'); ?>
                                            </div>
                                        </div>
                                    </div>



                                    <button type="submit" class="btn btn-primary me-2">Submit</button>
                                    <button class="btn btn-light">Cancel</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- menghilangkan alert session -->
            <script>
            <?php if ($this->session->flashdata('success')): ?>
            setTimeout(function() {
                var flashMessage = document.getElementById('flash-message');
                if (flashMessage) {
                    flashMessage.style.display = 'none';
                    /
                }
            }, 5000);
            <?php endif; ?>
            </script>
            <!-- content-wrapper ends -->
            <!-- partial:partials/_footer.html -->
            <footer class="footer">
                <div class="d-sm-flex justify-content-center justify-content-sm-between">
                    <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023 <a
                            href="https://www.bootstrapdash.com/" target="_blank">BootstrapDash</a>. All rights
                        reserved.</span>
                    <span class="float-none float-sm-end d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with
                        <i class="mdi mdi-heart text-danger"></i></span>
                </div>
            </footer>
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