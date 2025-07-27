<footer class="text-light mt-5 border-top" style="background-color: #3C486B;">
    <div class="container py-4">
        <!-- Logo + Navigasi (HP sejajar), Kontak di bawah -->
        <div class="row text-center text-md-start small g-4">
            <!-- Logo -->
            <div class="col-6 col-md-4 d-flex justify-content-center justify-content-md-start align-items-start">
                <img src="<?= base_url('assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png') ?>" alt="Logo"
                    style="height: 80px; width: 80px; background-color: white; border-radius: 15px;">
            </div>

            <!-- Navigasi -->
            <div class="col-6 col-md-4 text-start text-md-center">
                <h6 class="fw-bold">Navigasi</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="<?= base_url('dashboard'); ?>" class="text-light text-decoration-none">Beranda</a></li>
                    <li><a href="<?= base_url('profilep'); ?>" class="text-light text-decoration-none">Profile</a></li>
                    <li><a href="<?= base_url('usaha'); ?>" class="text-light text-decoration-none">Usaha</a></li>
                    <li><a href="<?= base_url('kontak'); ?>" class="text-light text-decoration-none">Kontak Kami</a>
                    </li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-12 col-md-4 text-md-end">
                <h6 class="fw-bold">Kontak Kami</h6>
                <p class="mb-1">Email: lampungjasautama@lju.com</p>
                <p class="mb-1">Phone: +62 812-3456-7890</p>
                <p class="mb-0">Pusat Informasi: 082156784532</p>
            </div>
        </div>

        <hr class="border-light my-3">

        <!-- Copyright & Sosial Media -->
        <div class="d-flex justify-content-between align-items-center mt-3 small flex-column flex-md-row">
            <div class="text-light mb-2 mb-md-0 text-center text-md-start" style="font-size: 12px;">
                &copy; <?= date('Y'); ?> BUMD PT Lampung Jasa Utama. All rights reserved.
            </div>
            <div class="text-center text-md-end">
                <a href="https://www.facebook.com/ptlampungjasautama" class="text-light mx-2"><i
                        class="fab fa-facebook fa-lg"></i></a>
                <a href="https://www.instagram.com/ljuperseroda?igsh=MTd4ZGY1eThnODBuMQ==" class="text-light mx-2"><i
                        class="fab fa-instagram fa-lg"></i></a>
            </div>
        </div>
    </div>
</footer>