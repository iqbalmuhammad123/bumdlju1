<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logolju.ico'); ?>">
    <title>Admin | BUMD PT Lampung Jasa Utama (Perseroda)</title>

    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/vendors/jquery-bar-rating/css-stars.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" />

    <style>
    .sidebar {
        background-color: orange;
        min-height: 100vh;
        /* supaya penuh */
    }

    .sidebar .nav-link,
    .sidebar .sub-menu .nav-link,
    .sidebar .menu-title,
    .sidebar .menu-icon {
        color: white !important;
    }

    .sidebar .nav-link:hover,
    .sidebar .sub-menu .nav-link:hover {
        color: black !important;
    }

    /* pastikan teks terbaca */
    .main-panel {
        color: #212529;
    }

    .card-body,
    .form-group label,
    .card-title,
    .page-title,
    .breadcrumb .breadcrumb-item a,
    .breadcrumb .breadcrumb-item.active {
        color: #212529;
    }

    /* hilangkan border tabel */
    .table th,
    .table td {
        border: none !important;
    }
    </style>
</head>

<body>

    <?php if ($this->session->flashdata('success')): ?>
    <script>
    alert("<?php echo $this->session->flashdata('success'); ?>");
    window.location.href = "<?php echo base_url('admin/tambah_slider'); ?>";
    </script>
    <?php endif; ?>

    <div class="container-scroller">
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <ul class="nav">
                <li class="nav-item nav-profile border-bottom">
                    <a href="#" class="nav-link flex-column">
                        <div class="nav-profile-image">
                            <img src="../assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png" alt="profile"
                                style="background-color: #fff;">
                        </div>
                        <div style="text-align:right; padding:20px;">
                            <div style="font-size:14px;font-weight:bold;margin-top:10px;margin-left:-30px;">BUMD PT
                                Lampung Jasa Utama</div>
                        </div>
                    </a>
                </li>
                <li class="nav-item pt-3">
                    <a class="nav-link d-block" href="index.html">
                        <img class="sidebar-brand-logo" src="../assets/images/logo.svg" alt="">
                        <img class="sidebar-brand-logomini" src="../assets/images/logo-mini.svg" alt="">
                        <div class="small fw-light pt-1">Responsive Dashboard</div>
                    </a>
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
                            <li class="nav-item"><a class="nav-link"
                                    href="<?php echo base_url('admin/tambah_usaha') ?>">Tambah Usaha</a></li>
                            <li class="nav-item"><a class="nav-link"
                                    href="<?php echo base_url('admin/tambah_berita') ?>">Tambah Berita</a></li>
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

        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title">Form Tambah Slider</h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Forms</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tambah Slider</li>
                        </ol>
                    </nav>
                </div>

                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Tambah Slider</h4>

                                <form class="forms-sample" action="<?= base_url("admin/tambah_slider") ?>" method="POST"
                                    enctype="multipart/form-data">
                                    <div class="form-group row">
                                        <label for="gambar" class="col-sm-3 col-form-label">Gambar Slider</label>
                                        <div class="col-sm-9">
                                            <input type="file" name="gambar" id="gambar" class="form-control">
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Tambah Slider</button>
                                    <a href="<?= base_url("admin/index") ?>" class="btn btn-light">Cancel</a>
                                </form>
                            </div>

                            <h4 class="card-title ms-2">Table Slider</h4>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Gambar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $nomor=1; if (!empty($data_slider)) { foreach ($data_slider as $slider) { ?>
                                        <tr>
                                            <td><?= $nomor++; ?></td>
                                            <td><img style="width:100px;height:auto;"
                                                    src="<?= base_url('assets/img/'.$slider->gambar); ?>"></td>
                                            <td>
                                                <a href="<?= base_url('admin/edit_slider/'.$slider->id) ?>">Edit</a> |
                                                <a href="<?= base_url('admin/hapus_slider/'.$slider->id) ?>"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus slider ini?');">Hapus</a>
                                            </td>
                                        </tr>
                                        <?php }} else { ?>
                                        <tr>
                                            <td colspan="3" class="text-center">Tidak ada slider</td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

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

            </div> <!-- content-wrapper -->
        </div> <!-- main-panel -->
    </div> <!-- container-scroller -->

    <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="../assets/vendors/select2/select2.min.js"></script>
    <script src="../assets/vendors/typeahead.js/typeahead.bundle.min.js"></script>
    <script src="../assets/js/off-canvas.js"></script>
    <script src="../assets/js/misc.js"></script>
    <script src="../assets/js/settings.js"></script>
    <script src="../assets/js/todolist.js"></script>
    <script src="../assets/js/hoverable-collapse.js"></script>
    <script src="../assets/js/file-upload.js"></script>
    <script src="../assets/js/typeahead.js"></script>
    <script src="../assets/js/select2.js"></script>

</body>

</html>