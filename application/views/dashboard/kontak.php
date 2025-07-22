<div class="container my-5">
    <div class="hero-title-wrapper" data-aos="fade-down">
        <h4 class="hero-title">Kontak Kami</h4>
    </div>

    <div class="row mt-5">
        <!-- Form Kontak -->
        <div class="col-md-7" data-aos="fade-right">
            <div class="card shadow p-4">
                <form action="#" method="post">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Pesan</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-warning text-white">Kirim Pesan</button>
                </form>
            </div>
        </div>

        <!-- Info Kontak -->
        <div class="col-md-5 mt-4 mt-md-0" data-aos="fade-left">
            <div class="card shadow p-4 bg-light">
                <h4 class="text-center text-uppercase fw-bold mb-4" style="color:orange" data-aos="fade-up">Informasi
                    Kontak</h4>
                <p data-aos="fade-up" data-aos-delay="100"><i class="bi bi-geo-alt-fill text-warning"></i>
                    <strong>Alamat:</strong><br><?= $alamat ?></p>
                <p data-aos="fade-up" data-aos-delay="200"><i class="bi bi-telephone-fill text-warning"></i>
                    <strong>Telepon:</strong><br><?= $no_hp ?></p>
                <p data-aos="fade-up" data-aos-delay="300"><i class="bi bi-envelope-fill text-warning"></i>
                    <strong>Email:</strong><br>info@contoh.com</p>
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