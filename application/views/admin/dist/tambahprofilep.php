<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=dice-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logolju.ico'); ?>">
    <title>Tambah Profile | BUMD PT Lampung Jasa Utama</title>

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
    <!-- notif data berhasil ditambah -->
    <?php if ($this->session->flashdata('success')): ?>
    <script type="text/javascript">
    alert("<?php echo $this->session->flashdata('success'); ?>");
    window.location.href = "<?php echo base_url('admin/tambah_profile'); ?>";
    </script>
    <?php endif; ?>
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
                        <a class="nav-link text-white" href="<?= base_url('admin/index') ?>" target="_blank">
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
                        <a class="nav-link text-white" href="<?= base_url('admin/tambah_kontakk') ?>" target="_blank">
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

        <!-- partial -->
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title"> Form Tambah Profil Perusahaan </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Forms</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tambah Profil Perusahaan</li>
                        </ol>
                    </nav>
                </div>
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Tambah Profil Perusahaan</h4>
                                <?php $profile_count = count($profile); ?>

                                <form class="forms-sample" action="<?php echo base_url("admin/act_tambah_profile") ?>"
                                    method="POST" enctype="multipart/form-data" id="formTambahProfile">

                                    <!-- Tentang Kami -->
                                    <div class="form-group row">
                                        <label for="tentang_kami" class="col-sm-3 col-form-label">Tentang Kami</label>
                                        <div class="col-sm-9">
                                            <textarea
                                                class="form-control <?php echo form_error('tentang_kami') ? 'is-invalid' : ''; ?>"
                                                name="tentang_kami" id="tentang_kami" rows="4"
                                                placeholder="Tentang Kami"
                                                <?php echo ($profile_count >= 1) ? 'disabled' : ''; ?>><?php echo set_value('tentang_kami'); ?></textarea>
                                            <div class="invalid-feedback">
                                                <?php echo form_error('tentang_kami'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dasar Pendirian -->
                                    <div class="form-group row">
                                        <label for="dasar_pendirian" class="col-sm-3 col-form-label">Dasar
                                            Pendirian</label>
                                        <div class="col-sm-9">
                                            <textarea
                                                class="form-control <?php echo form_error('dasar_pendirian') ? 'is-invalid' : ''; ?>"
                                                name="dasar_pendirian" id="dasar_pendirian" rows="4"
                                                placeholder="Dasar Pendirian"
                                                <?php echo ($profile_count >= 1) ? 'disabled' : ''; ?>><?php echo set_value('dasar_pendirian'); ?></textarea>
                                            <div class="invalid-feedback">
                                                <?php echo form_error('dasar_pendirian'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Sejarah -->
                                    <div class="form-group row">
                                        <label for="sejarah" class="col-sm-3 col-form-label">Sejarah</label>
                                        <div class="col-sm-9">
                                            <textarea
                                                class="form-control <?php echo form_error('sejarah') ? 'is-invalid' : ''; ?>"
                                                name="sejarah" id="sejarah" rows="4" placeholder="Sejarah"
                                                <?php echo ($profile_count >= 1) ? 'disabled' : ''; ?>><?php echo set_value('sejarah'); ?></textarea>
                                            <div class="invalid-feedback">
                                                <?php echo form_error('sejarah'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Visi -->
                                    <div class="form-group row">
                                        <label for="visi" class="col-sm-3 col-form-label">Visi</label>
                                        <div class="col-sm-9">
                                            <textarea
                                                class="form-control <?php echo form_error('visi') ? 'is-invalid' : ''; ?>"
                                                name="visi" id="visi" rows="2" placeholder="Visi"
                                                <?php echo ($profile_count >= 1) ? 'disabled' : ''; ?>><?php echo set_value('visi'); ?></textarea>
                                            <div class="invalid-feedback">
                                                <?php echo form_error('visi'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Misi -->
                                    <div class="form-group row">
                                        <label for="misi" class="col-sm-3 col-form-label">Misi</label>
                                        <div class="col-sm-9">
                                            <textarea
                                                class="form-control <?php echo form_error('misi') ? 'is-invalid' : ''; ?>"
                                                name="misi" id="misi" rows="4" placeholder="Misi"
                                                <?php echo ($profile_count >= 1) ? 'disabled' : ''; ?>><?php echo set_value('misi'); ?></textarea>
                                            <div class="invalid-feedback">
                                                <?php echo form_error('misi'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tujuan -->
                                    <div class="form-group row">
                                        <label for="tujuan" class="col-sm-3 col-form-label">Tujuan</label>
                                        <div class="col-sm-9">
                                            <textarea
                                                class="form-control <?php echo form_error('tujuan') ? 'is-invalid' : ''; ?>"
                                                name="tujuan" id="tujuan" rows="3" placeholder="Tujuan"
                                                <?php echo ($profile_count >= 1) ? 'disabled' : ''; ?>><?php echo set_value('tujuan'); ?></textarea>
                                            <div class="invalid-feedback">
                                                <?php echo form_error('tujuan'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Komisaris -->
                                    <div class="form-group row">
                                        <label for="komisaris" class="col-sm-3 col-form-label">Nama Komisaris</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="komisaris" id="komisaris"
                                                class="form-control <?php echo form_error('komisaris') ? 'is-invalid' : ''; ?>"
                                                value="<?php echo set_value('komisaris'); ?>"
                                                placeholder="Nama Komisaris"
                                                <?php echo ($profile_count >= 1) ? 'disabled' : ''; ?>>
                                            <div class="invalid-feedback">
                                                <?php echo form_error('komisaris'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Direksi -->
                                    <div class="form-group row">
                                        <label for="direksi" class="col-sm-3 col-form-label">Nama Direksi</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="direksi" id="direksi"
                                                class="form-control <?php echo form_error('direksi') ? 'is-invalid' : ''; ?>"
                                                value="<?php echo set_value('direksi'); ?>" placeholder="Nama Direksi"
                                                <?php echo ($profile_count >= 1) ? 'disabled' : ''; ?>>
                                            <div class="invalid-feedback">
                                                <?php echo form_error('direksi'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tombol -->
                                    <button type="submit" class="btn btn-primary"
                                        <?php echo ($profile_count >= 1) ? 'disabled' : ''; ?>>
                                        Tambah Profil
                                    </button>
                                    <button class="btn btn-light" type="button"
                                        onclick="window.history.back()">Cancel</button>

                                    <?php if ($profile_count >= 1): ?>
                                    <div class="alert alert-warning mt-3">
                                        Data profil sudah ada. Tidak bisa menambah lebih dari satu.
                                    </div>
                                    <?php endif; ?>
                                </form>

                            </div>
                            <h4 class="card-title ms-2">Table Profile</h4>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tentang Kami</th>
                                            <th>Dasar Pendirian</th>
                                            <th>Sejarah</th>
                                            <th>Visi</th>
                                            <th>Misi</th>
                                            <th>Tujuan</th>
                                            <th>Komisaris</th>
                                            <th>Direksi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; foreach ($profile as $p): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= word_limiter($p->tentang_kami, 10) ?></td>
                                            <td><?= word_limiter($p->dasar_pendirian, 10) ?></td>
                                            <td><?= word_limiter($p->sejarah, 10) ?></td>
                                            <td><?= word_limiter($p->visi, 10) ?></td>
                                            <td><?= word_limiter($p->misi, 10) ?></td>
                                            <td><?= word_limiter($p->tujuan, 10) ?></td>
                                            <td><?= $p->komisaris ?></td>
                                            <td><?= $p->direksi ?></td>
                                            <td>
                                                <!-- Contoh tombol hapus/edit -->
                                                <a href="<?= base_url('admin/edit_profile/' . $p->id) ?>"
                                                    class="btn btn-sm btn-warning">Edit</a>
                                                <a href="<?= base_url('admin/hapus_profile/' . $p->id) ?>"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin hapus?')">Hapus</a>
                                            </td>
                                        </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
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