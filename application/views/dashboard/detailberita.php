<div class="container my-5">
    <div class="hero-title-wrapper mb-4 text-center" data-aos="fade-down">
        <h4 class="hero-title fw-semibold text-dark">Detail Berita</h4>
    </div>

    <?php if (!empty($berita)): ?>
    <div class="row g-4 align-items-start">
        <!-- Gambar -->
        <div class="col-md-6" data-aos="fade-right" data-aos-delay="100">
            <div class="card shadow-sm border-0 h-100">
                <img src="<?= base_url('uploads/' . htmlspecialchars($berita->gambar)) ?>" alt="Gambar Berita"
                    class="card-img-top rounded" style="max-height: 400px; object-fit: cover;">
            </div>

            <?php if (!empty($dokumentasi)): ?>
            <div class="mt-3" data-aos="fade-up" data-aos-delay="150">
                <h6 class="text-muted mb-2">Dokumentasi Berita:</h6>

                <div class="swiper swiper-dokumentasi">
                    <div class="swiper-wrapper">
                        <?php foreach ($dokumentasi as $foto): ?>
                        <div class="swiper-slide">
                            <div class="border rounded shadow-sm overflow-hidden">
                                <img src="<?= base_url('uploads/dokumentasi/' . htmlspecialchars($foto->nama_file)) ?>"
                                    alt="Dokumentasi" class="img-fluid"
                                    style="object-fit: cover; height: 100px; width: 100%;">
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination mt-2"></div>
                </div>
            </div>
            <?php endif; ?>


        </div>

        <!-- Deskripsi -->
        <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
            <div class="card shadow-sm border-0 p-4 h-100">
                <h4 class="fw-bold text-dark"><?= htmlspecialchars($berita->judul) ?></h4>
                <p class="text-muted mb-2"><small>📅 <?= htmlspecialchars($berita->tanggal) ?></small></p>
                <?php
                $paragraf = explode("\n", $berita->isi);
                foreach ($paragraf as $p) {
                    if (trim($p) !== '') {
                        echo '<p style="text-align: justify;">' . htmlspecialchars($p) . '</p>';
                    }
                }
                ?>


                <!-- Tombol Share -->
                <div class="mt-4 d-flex gap-2 flex-wrap">
                    <a href="https://wa.me/?text=<?= urlencode($berita->judul . ' - ' . current_url()) ?>"
                        target="_blank" class="btn btn-sm btn-success">
                        <i class="bi bi-whatsapp"></i> Share WhatsApp
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>"
                        target="_blank" class="btn btn-sm btn-primary">
                        <i class="bi bi-facebook"></i> Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?= urlencode($berita->judul) ?>&url=<?= urlencode(current_url()) ?>"
                        target="_blank" class="btn btn-sm btn-info text-white">
                        <i class="bi bi-twitter-x"></i> X
                    </a>
                    <a href="<?= base_url('dashboard#berita') ?>" class="btn btn-sm btn-secondary ms-auto">
                        ←
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-warning text-center mt-4">
        Berita tidak ditemukan.
    </div>
    <?php endif; ?>
</div>


<!-- CDN dan Script -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var swiper = new Swiper('.swiper-dokumentasi', {
        slidesPerView: 3,
        spaceBetween: 10,
        slidesPerGroup: 1,
        loop: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            576: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            }
        }
    });

    AOS.init({
        once: true,
        duration: 800
    });
});
</script>