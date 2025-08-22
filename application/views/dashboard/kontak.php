<div class="container my-5">
    <div class="hero-title-wrapper" data-aos="fade-down">
        <h4 class="hero-title">Kontak Kami</h4>
    </div>

    <div class="row mt-5">
        <!-- Form Kontak -->
        <div class="col-md-7" data-aos="fade-right">
            <div class="card shadow p-4">
                <form action="<?= base_url("kontak/act_tambah_kontak") ?>" method="POST">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama</label>
                        <div class="col-sm-9">
                            <input type="text" name="name"
                                class="form-control <?= form_error('name') ? 'is-invalid' : ''; ?>"
                                value="<?= set_value('name'); ?>" placeholder="Nama" required>
                            <div class="invalid-feedback"><?= form_error('name'); ?></div>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                            <input type="email" name="email"
                                class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>"
                                value="<?= set_value('email'); ?>" placeholder="Email" required>
                            <div class="invalid-feedback"><?= form_error('email'); ?></div>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Pesan</label>
                        <div class="col-sm-9">
                            <textarea name="message" rows="3"
                                class="form-control <?= form_error('message') ? 'is-invalid' : ''; ?>"
                                placeholder="Pesan" required><?= set_value('message'); ?></textarea>
                            <div class="invalid-feedback"><?= form_error('message'); ?></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Kirim</button>
                    <a href="<?= base_url('kontak') ?>" class="btn btn-light">Cancel</a>
                </form>
            </div>
        </div>

        <!-- Info Kontak -->
        <div class="col-md-5 mt-4 mt-md-0" data-aos="fade-left">
            <div class="card shadow p-4 bg-light">
                <h4 class="text-center text-uppercase fw-bold mb-4" style="color:orange" data-aos="fade-up">
                    Informasi Kontak
                </h4>

                <div class="mb-2 d-flex" data-aos="fade-up" data-aos-delay="100">
                    <div class="fw-bold d-flex align-items-start" style="min-width: 120px;">
                        <i class="bi bi-geo-alt-fill text-warning me-1"></i> Alamat
                    </div>
                    <div class="fw-bold mx-1">:</div>
                    <div>
                        Jl. Jend. Sudirman No.81, Tj. Raya, Kec. Kedamaian, Kota Bandar Lampung, Lampung 35213
                    </div>
                </div>

                <div class="mb-2 d-flex" data-aos="fade-up" data-aos-delay="200">
                    <div class="fw-bold d-flex align-items-start" style="min-width: 120px;">
                        <i class="bi bi-telephone-fill text-warning me-1"></i> Telepon
                    </div>
                    <div class="fw-bold mx-1">:</div>
                    <div>
                        (0721) 255120
                    </div>
                </div>

                <div class="mb-2 d-flex" data-aos="fade-up" data-aos-delay="300">
                    <div class="fw-bold d-flex align-items-start" style="min-width: 120px;">
                        <i class="bi bi-envelope-fill text-warning me-1"></i> Email
                    </div>
                    <div class="fw-bold mx-1">:</div>
                    <div>
                        lampungjasautama@gmail.com
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="row mt-5">
        <div class="col-12" data-aos="zoom-in">
            <div class="card shadow p-3">
                <h4 class="text-center text-uppercase fw-bold mb-3" style="color:orange">Lokasi Kami</h4>
                <div class="ratio ratio-16x9" data-aos="fade-up">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3971.962373569421!2d105.26831657509504!3d-5.422687954137545!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40dbb40c675995%3A0x4923dda0b69dae29!2sBUMD%20PT.%20Lampung%20Jasa%20Utama%20(Perseroda)!5e0!3m2!1sid!2sid!4v1752744165585!5m2!1sid!2sid"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Select2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>

<!-- Swiper -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 1000,
    once: true
});
</script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($this->session->flashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $this->session->flashdata('success'); ?>',
    showConfirmButton: false,
    timer: 2000
});
</script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    html: '<ul style="text-align:left"><?= $this->session->flashdata('error'); ?></ul>',
    showConfirmButton: false,
    timer: 3000
});
</script>
<?php endif; ?>