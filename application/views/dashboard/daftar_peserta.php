<!-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Event</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>

<body>
    <div class="container">
        <h2>Daftar Peserta Event</h2>
        <form action="<?php echo base_url('event/daftar_peserta_submit'); ?>" method="post">
            <input type="hidden" name="event_id" value="<?php echo $event->id; ?>">

            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="no_hp">No HP:</label>
            <input type="text" id="no_hp" name="no_hp" required>

            <button type="submit">Daftar</button>
        </form>
    </div>
</body>

</html> -->
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Plus Admin</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../../assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="../../assets/vendors/jquery-bar-rating/css-stars.css">
    <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="../../assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="../../assets/images/favicon.png" />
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

        <?php if ($this->session->flashdata('success')): ?>
        <script>
        Swal.fire({
            title: "Sukses!",
            text: "<?php echo $this->session->flashdata('success'); ?>",
            icon: "success",
            confirmButtonText: "OK"
        });
        </script>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
        <script>
        Swal.fire({
            title: "Gagal!",
            text: "<?php echo $this->session->flashdata('error'); ?>",
            icon: "error",
            confirmButtonText: "Coba Lagi"
        });
        </script>
        <?php endif; ?>

        <!-- partial -->
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title"> Form Pendaftaran </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Forms</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Daftar Event</li>
                        </ol>
                    </nav>
                </div>
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Daftar Event</h4>
                                <form action="<?php echo base_url('event/daftar_peserta_submit'); ?>" method="POST"
                                    enctype="multipart/form-data">

                                    <!-- Form pendaftaran -->
                                    <input type="hidden" name="id" value="<?php echo $event->id; ?>">

                                    <div class="form-group row">
                                        <label for="judul" class="col-sm-3 col-form-label">Event</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="judul" id="judul"
                                                value="<?php echo $event->judul; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="tanggal" class="col-sm-3 col-form-label">Tanggal</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="tanggal" id="tanggal"
                                                value="<?php echo $event->tanggal; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="tempat" class="col-sm-3 col-form-label">Tempat</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="tempat" id="tempat"
                                                value="<?php echo $event->tempat; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="nama" class="col-sm-3 col-form-label">Nama</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="nama" id="nama"
                                                placeholder="Nama Anda">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="instansi" class="col-sm-3 col-form-label">Instansi</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="instansi" id="instansi"
                                                placeholder="Instansi Anda">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="email" class="col-sm-3 col-form-label">Email</label>
                                        <div class="col-sm-9">
                                            <input type="email" class="form-control" name="email" id="email"
                                                placeholder="Email Anda">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="no_hp" class="col-sm-3 col-form-label">No HP</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="no_hp" id="no_hp"
                                                placeholder="Nomor HP Anda">
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Daftar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>
    </div> <!-- menghilangkan alert session -->
    <script>
    // <?php if ($this->session->flashdata('success')): ?>
    // setTimeout(function() {
    //     var flashMessage = document.getElementById('flash-message');
    //     if (flashMessage) {
    //         flashMessage.style.display = 'none';
    //         /
    //     }
    // }, 5000);
    // <?php endif; ?>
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
    <script src="..assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="..assets/vendors/select2/select2.min.js"></script>
    <script src="..assets/vendors/typeahead.js/typeahead.bundle.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="..assets/js/off-canvas.js"></script>
    <script src="..assets/js/misc.js"></script>
    <script src="..assets/js/settings.js"></script>
    <script src="..assets/js/todolist.js"></script>
    <script src="..assets/js/hoverable-collapse.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="..assets/js/file-upload.js"></script>
    <script src="..assets/js/typeahead.js"></script>
    <script src="..assets/js/select2.js"></script>
    <!-- End custom js for this page -->
</body>

</html>