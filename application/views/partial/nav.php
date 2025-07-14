<nav class="navbar navbar-expand-lg fixed-top navbar-light custom-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png" alt="Logo" width="60" height="60"
                class="me-2">
            <span><strong>PT Lampung Jasa Utama (Perseroda)</strong></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('dashboard'); ?>">Beranda</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="<?php echo base_url('profilep') ?>"> Profile </a>

                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="<?= base_url('profilep#tentang-kami') ?>">Tentang
                                Kami</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?= base_url('profilep#dasar-pendirian') ?>">Dasar
                                Pendirian</a>

                        </li>
                        <li>
                            <a class="dropdown-item" href="<?= base_url('profilep#sejarah') ?>">Sejarah</a>

                        </li>
                        <li>
                            <a class="dropdown-item" href="<?= base_url('profilep#visi-misi') ?>">Visi & Misi</a>

                        </li>
                        <li>
                            <a class="dropdown-item" href="<?= base_url('profilep#tujuan') ?>">Tujuan</a>

                        </li>
                        <li>
                            <a class="dropdown-item" href="<?= base_url('profilep#dewan') ?>">Komisaris &
                                Direksi</a>

                        </li>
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