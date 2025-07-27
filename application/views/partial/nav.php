<nav class="navbar navbar-expand-lg fixed-top navbar-light custom-navbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="<?= base_url('assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png') ?>" alt="Logo" width="50"
                height="50" class="me-2">
            <span><strong>PT Lampung Jasa Utama (Perseroda)</strong></span>
        </a>

        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav" style="font-size: 20px;">
            <ul class="navbar-nav gap-3">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard'); ?>">Beranda</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center" href="<?= base_url('profilep') ?>" id="navbarDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Profile
                        <i class="bi bi-chevron-down transition-arrow ms-1 small-icon"></i>
                    </a>


                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="<?= base_url('profilep#tentang-kami') ?>">Tentang Kami</a>
                        </li>
                        <li><a class="dropdown-item" href="<?= base_url('profilep#dasar-pendirian') ?>">Dasar
                                Pendirian</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('profilep#sejarah') ?>">Sejarah</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('profilep#visi-misi') ?>">Visi & Misi</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('profilep#tujuan') ?>">Tujuan</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('profilep#dewan') ?>">Komisaris & Direksi</a>
                        </li>
                    </ul>
                </li>


                <li class="nav-item"><a class="nav-link" href="<?= base_url('usaha'); ?>">Usaha</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('kontak'); ?>">Kontak Kami</a></li>
            </ul>
        </div>
    </div>
</nav>