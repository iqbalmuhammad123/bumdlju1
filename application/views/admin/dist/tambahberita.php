<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=dice-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logolju.ico'); ?>">
    <title>Tambah Berita | BUMD PT Lampung Jasa Utama</title>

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
    window.location.href = "<?php echo base_url('admin/tambah_berita'); ?>";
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
                                        <label for="dokumentasi[]" class="col-sm-3 col-form-label">Dokumentasi (bisa
                                            banyak)</label>
                                        <div class="col-sm-9">
                                            <input type="file" name="dokumentasi[]" id="dokumentasi"
                                                class="form-control" multiple>
                                            <small class="text-muted">Bisa upload lebih dari satu gambar</small>
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <label for="judul" class="col-sm-3 col-form-label">Judul Berita</label>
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
                                            <textarea
                                                class="form-control <?php echo form_error('isi') ? 'is-invalid' : ''; ?>"
                                                name="isi" id="isi" rows="3"
                                                placeholder="Deskripsi Berita"><?php echo set_value('isi'); ?></textarea>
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
                                            <select name="tipe_berita" id="tipe_berita"
                                                class="form-control <?php echo form_error('tipe_berita') ? 'is-invalid' : ''; ?>">
                                                <option value="">-- Pilih Tipe Berita --</option>
                                                <option value="Utama"
                                                    <?= set_value('tipe_berita') == 'utama' ? 'selected' : ''; ?>>Utama
                                                </option>
                                                <option value="Lainnya"
                                                    <?= set_value('tipe_berita') == 'lainnya' ? 'selected' : ''; ?>>
                                                    Lainnya</option>
                                            </select>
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
                                <table class="table table-striped align-middle">
                                    <thead>
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Gambar</th>
                                            <th>Dokumentasi</th>
                                            <th>Judul</th>
                                            <th>Deskripsi</th>
                                            <th style="min-width: 130px;">Tanggal</th>
                                            <th>Tipe Berita</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $nomor = 1; ?>
                                        <?php if (!empty($data_berita)) : ?>
                                        <?php foreach ($data_berita as $berita) : ?>
                                        <tr>
                                            <td class="text-center"><?= $nomor++; ?></td>

                                            <td class="text-center">
                                                <img src="<?= base_url('uploads/' . $berita->gambar); ?>"
                                                    style="width: 50px; height: 50px; object-fit: cover;" />
                                            </td>

                                            <td class="text-center">
                                                <?php foreach ($berita->dokumentasi as $dok) : ?>
                                                <img src="<?= base_url('uploads/dokumentasi/' . $dok->nama_file); ?>"
                                                    style="width: 50px; height: 50px; object-fit: cover; margin: 2px;" />
                                                <?php endforeach; ?>
                                            </td>

                                            <td>
                                                <span data-bs-toggle="tooltip" data-bs-placement="top"
                                                    title="<?= htmlspecialchars($berita->judul); ?>">
                                                    <?= htmlspecialchars(word_limiter($berita->judul, 5, '...')) ?>
                                                </span>
                                            </td>

                                            <td style="white-space: normal; max-width: 300px; word-wrap: break-word;">
                                                <?= word_limiter(strip_tags($berita->isi, '<p><br><strong><em><ul><ol><li><a>'), 20) ?>

                                            </td>

                                            <td class="text-center text-nowrap" style="min-width: 130px;">
                                                <?= date('d-m-Y', strtotime($berita->tanggal)); ?>
                                            </td>

                                            <td style="white-space: normal; max-width: 150px; word-wrap: break-word;">
                                                <?= nl2br(htmlspecialchars($berita->tipe_berita)); ?>
                                            </td>

                                            <td class="text-center">
                                                <a href="<?= base_url('admin/edit_berita/' . $berita->id); ?>"
                                                    class="btn btn-sm btn-warning mb-1">Edit</a>
                                                <a href="<?= base_url('admin/hapus_berita/' . $berita->id); ?>"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php else : ?>
                                        <tr>
                                            <td colspan="8" class="text-center">Tidak ada data katalog</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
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

            <script
                src="https://cdn.tiny.cloud/1/23h5viswu5un3ynmrns19rpt3k3ri2738xyvuby43iwafhbs/tinymce/6/tinymce.min.js"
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