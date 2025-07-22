<footer class="text-light mt-5 border-top" style="background-color: #3C486B;">
    <div class="container py-3">

        <div class="row align-items-start">
            <!-- Logo di kiri -->
            <div class="col-md-3 mb-3 text-center text-md-start">
                <img src="<?= base_url('assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png') ?>" alt="Logo"
                    style="height: 120px; width: 120px; background-color: white; border-radius: 20px;">
            </div>

            <!-- Isi lainnya -->
            <div class="col-md-9">
                <div class="row text-center text-md-start">

                    <div class="col-6 col-md-4 mb-2">
                        <h6 class="fw-bold">Navigasi</h6>
                        <ul class="list-unstyled small">
                            <li><a href="<?= base_url('dashboard'); ?>"
                                    class="text-light text-decoration-none">Beranda</a></li>
                            <li><a href="<?= base_url('profilep'); ?>"
                                    class="text-light text-decoration-none">Profile</a></li>
                            <li><a href="<?= base_url('usaha'); ?>" class="text-light text-decoration-none">Usaha</a>
                            </li>
                            <li><a href="<?= base_url('kontak'); ?>" class="text-light text-decoration-none">Kontak
                                    Kami</a></li>
                        </ul>
                    </div>

                    <div class="col-12 col-md-4 mb-2">
                        <h6 class="fw-bold">Kontak Kami</h6>
                        <p class="small mb-1">Email: lampungjasautama@lju.com</p>
                        <p class="small mb-1">Phone: +62 812-3456-7890</p>
                        <p class="small">Pusat Informasi: 082156784532</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Garis pembatas -->
        <hr class="border-light my-2">

        <div class="d-flex justify-content-between align-items-center mt-2 flex-column flex-md-row">
            <!-- Copyright di kiri -->
            <div class="text-light small mb-2 mb-md-0">
                &copy; <?= date('Y'); ?> BUMD PT Lampung Jasa Utama. All rights reserved.
            </div>

            <!-- Sosial media di kanan -->
            <div>
                <a href="https://www.facebook.com/ptlampungjasautama" class="text-light mx-2"><i
                        class="fab fa-facebook fa-lg"></i></a>
                <a href="https://www.instagram.com/ljuperseroda?igsh=MTd4ZGY1eThnODBuMQ==" class="text-light mx-2"><i
                        class="fab fa-instagram fa-lg"></i></a>
            </div>
        </div>

    </div>
</footer>