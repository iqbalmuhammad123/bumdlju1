<div class="container my-5">
    <div class="hero-title-wrapper mb-3" data-aos="fade-down">
        <h4 class="hero-title">Detail Usaha</h4>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="100">
                <img src="<?= base_url('uploads/' . $usaha->gambar); ?>" alt="Usaha Image" class="card-img-top"
                    style="height: 400px; object-fit: cover;">
            </div>

            <div class="swiper mySwiper shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="swiper-wrapper">
                    <?php foreach ($dokumentasi as $dok) : ?>
                    <div class="swiper-slide">
                        <div class="card shadow-sm">
                            <img src="<?= base_url('uploads/' . $dok->filename) ?>" class="card-img-top"
                                alt="Dokumentasi" style="height: 120px; object-fit: cover;">
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-next mySwiper-next"></div>
                <div class="swiper-button-prev mySwiper-prev"></div>

            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="col-md-6">
            <div class="card shadow-sm p-4" data-aos="fade-up" data-aos-delay="300">
                <h4 class="fw-bold text-dark"><?= htmlspecialchars($usaha->judul) ?></h4>
                <h6 class="mt-3 fw-bold">Deskripsi:</h6>
                <p><?= nl2br(htmlspecialchars($usaha->deskripsi)) ?></p>
                <?php
                $no_wa = $usaha->admin;
                if (substr($no_wa, 0, 1) === '0') {
                    $no_wa = '62' . substr($no_wa, 1);
                }
                ?>
                <a href="https://wa.me/<?= htmlspecialchars($no_wa) ?>?text=Halo, saya ingin order untuk pemasangan WIFI <?= urlencode($usaha->judul) ?>"
                    target="_blank" class="btn btn-success mt-3 w-100">
                    <i class="bi bi-whatsapp"></i> Order via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Swiper Init -->
<script>
var swiper = new Swiper(".mySwiper", {
    slidesPerView: 3,
    spaceBetween: 10,
    slidesPerGroup: 1, // 🔷 geser 1 per klik
    loop: true,
    loopFillGroupWithBlank: true,
    navigation: {
        nextEl: ".mySwiper-next",
        prevEl: ".mySwiper-prev",
    },
    breakpoints: {
        0: { // mobile
            slidesPerView: 1,
            slidesPerGroup: 1
        },
        576: { // tablet
            slidesPerView: 2,
            slidesPerGroup: 1
        },
        768: { // desktop
            slidesPerView: 3,
            slidesPerGroup: 1
        }
    }
});
</script>

<!-- ✅ AOS & Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init({
    once: true,
    duration: 800
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>