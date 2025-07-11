<nav class="navbar navbar-expand-lg fixed-top navbar-light custom-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="../../assets/img//PT Lampung Jasa Utama (Perseroda) Logo.png" alt="Logo" width="60" height="60"
                class="me-2">
            <span>PT Lampung Jasa Utama</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="<?php echo base_url('dashboard'); ?>"
                        role="button">Beranda</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Pimpinan Perusahaan</a></li>
                        <li><a class="dropdown-item" href="#">Visi & Misi</a></li>
                        <li><a class="dropdown-item" href="#">Dasar Hukum</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('event'); ?>">Usaha</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Catalog</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Kontak Kami</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-search"></i></a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container dashboard mb-5">
    <div class="sub d-flex gap-2" style="margin-top: 70px;">
        <a href="beranda.html" style="color: black;"><i class="fa fa-arrow-left mt-2"></i></a>
        <h3 class="fw-bold mt-1">Detail Usaha</h3>
    </div>
    <div class="row justify-content-center">
        <!-- Kolom Gambar -->
        <div class="col-md-6 text-center">
            <img src="<?php echo base_url('assets/img/' . $event->gambar); ?>" alt="Event Image"
                style="width: 100%; max-width: 800px; height: 500px; border-radius: 5px; object-fit: cover;">
        </div>

        <!-- Kolom Deskripsi -->
        <div class="col-md-6">
            <div class="deskripsi shadow-custom" style="max-width: 600px;">
                <h3 class="fw-bold text-primary">
                    <span class="text-dark"><?php echo ($event->judul); ?></span>
                </h3>
                <h6 class="fw-bold mt-3">Deskripsi Usaha:</h6>
                <div class="d-flex align-items-center gap-3">
                </div>
                <p class="mt-2"><?php echo ($event->deskripsi); ?></p>
                <div class="button">
                    <a href="https://wa.me/6283169605731?text=Halo,%20saya%20ingin%20order%20untuk%20pemasangan%20WIFI%20<?php echo urlencode($event->judul); ?>"
                        target="_blank" class="btn btn-success">
                        Order
                    </a>


                </div>
            </div>
        </div>
    </div>
</div>