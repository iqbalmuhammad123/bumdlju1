<div class="container dashboard">
    <div id="carouselExample" class="carousel slide shadow-lg" data-bs-ride="carousel" data-bs-interval="5000"
        style="border-radius: 10px; overflow: hidden; max-height: 800px;" data-aos="fade-up">

        <!-- TITIK INDIKATOR -->
        <?php if (!empty($data_slider)): ?>
        <div class="carousel-indicators">
            <?php foreach ($data_slider as $i => $slider): ?>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="<?= $i ?>"
                class="<?= $i === 0 ? 'active' : '' ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>"
                aria-label="Slide <?= $i + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- ISI SLIDE -->
        <div class="carousel-inner">
            <?php if (!empty($data_slider)): ?>
            <?php foreach ($data_slider as $i => $slider): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <img src="<?= base_url('uploads/'.$slider->gambar) ?>" alt="Slide <?= $i+1 ?>" class="d-block w-100"
                    style="height: 500px; object-fit: cover;">
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="carousel-item active">
                <img src="<?= base_url('assets/img/default.jpg') ?>" alt="Default Slide" class="d-block w-100"
                    style="height: 500px; object-fit: cover;">
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="hero-title-wrapper text-center mt-4" data-aos="fade-down">
    <h1 class="hero-title">BUMD PT Lampung Jasa Utama (Perseroda)</h1>
</div>

<div class="container my-5 px-4 px-md-5 shadow-lg section-tentang-kami" data-aos="fade-right">
    <div class="row align-items-center">
        <div class="col-12 col-md-6 text-light" data-aos="fade-right" data-aos-delay="100">
            <h1><strong>Tentang BUMD</strong></h1>
            <p style="font-size: 1.2rem;">
            BUMD seperti PT Lampung Jasa Utama berperan penting dalam mendukung pembangunan daerah, baik dari sisi ekonomi maupun pelayanan publik. Dengan pengelolaan yang profesional dan transparan, BUMD menjadi instrumen strategis pemerintah daerah dalam memperkuat kemandirian fiskal dan kesejahteraan masyarakat.
            </p>
        </div>
        <div class="col-12 col-md-6 text-center" data-aos="fade-left" data-aos-delay="200">
            <img src="uploads/tentangkami.png" alt="Tentang Kami" class="img-fluid rounded shadow"
                style="max-width: 400%; width: 400px; height: 250px;">
        </div>
    </div>
</div>

<div id="berita" class="container px-4 px-md-5 shadow-lg rounded" data-aos="fade-up">
    <div class="hero-title-wrapper text-center mb-4">
        <h4 class="hero-title" data-aos="fade-down">Berita Terkini</h4>
    </div>

    <div class="row g-4">
        <!-- Berita Utama -->
        <div class="col-md-8" data-aos="fade-right">
            <div class="card border-0 shadow-sm h-100">
                <?php if (!empty($berita_utama)): ?>
                <?php foreach ($berita_utama as $berita): ?>
                <div class="position-relative" data-aos="fade-right" data-aos-delay="100">
                    <img src="<?= base_url('uploads/' . $berita->gambar) ?>"
                        class="card-img-top rounded-top berita-utama-img" alt="<?= $berita->judul ?>">
                    <div class="position-absolute top-0 start-0 bg-danger text-white px-3 py-1 rounded-end"
                        style="margin-top: 10px; font-size: 14px;" data-aos="fade-down" data-aos-delay="200">
                        Berita Utama
                    </div>
                </div>

                <div class="card-body" data-aos="fade-up" data-aos-delay="300">
                    <h4 class="card-title fw-bold"><?= $berita->judul ?></h4>
                    <p class="card-text text-muted mb-1">
                        <small>📅 <?= date('d-m-Y', strtotime($berita->tanggal)) ?></small>
                    </p>

                    <?= word_limiter(strip_tags($berita->isi, '<p><br><strong><em><ul><ol><li>'), 15) ?>


                    <a href="<?= base_url('berita/detail/' . $berita->id) ?>" class="btn btn-sm btn-outline-primary">
                        Baca Selengkapnya
                    </a>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <p class="p-3">Tidak ada berita utama.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Berita Lainnya -->
        <div class="col-md-4" data-aos="fade-left">
            <h5 class="mb-3 fw-bold text-primary" data-aos="fade-down">Berita Lainnya</h5>

            <div class="list-group">
                <?php if (!empty($berita_lainnya)): ?>
                <?php foreach ($berita_lainnya as $berita): ?>
                <a href="<?= base_url('berita/detail/' . $berita->id) ?>"
                    class="list-group-item list-group-item-action border-0 shadow-sm mb-2 rounded d-flex"
                    data-aos="fade-left">
                    <img src="<?= base_url('uploads/' . $berita->gambar) ?>" alt="<?= $berita->judul ?>"
                        class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                    <div>
                        <strong><?= word_limiter($berita->judul, 7) ?></strong><br>
                        <small>📅 <?= date('d-m-Y', strtotime($berita->tanggal)) ?></small>
                    </div>
                </a>
                <?php endforeach; ?>
                <?php else: ?>
                <p class="p-3">Tidak ada berita lainnya.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="container my-5 px-4 px-md-5 shadow-lg" style="border-radius: 0 100px 0 100px;" data-aos="zoom-in">
    <div class="hero-title-wrapper">
        <h4 class="hero-title" data-aos="fade-down">Mitra Kami</h4>
    </div>

    <div class="row justify-content-center align-items-center p-3">
        <div class="col-4 my-3" data-aos="fade-up" data-aos-delay="100">
            <div class="p-3">
                <img src="uploads/mk1.png" alt="Partner 1" class="img-fluid partner-img">
            </div>
        </div>
        <div class="col-4 my-3" data-aos="fade-up" data-aos-delay="200">
            <div class="p-3">
                <img src="uploads/mk2.png" alt="Partner 2" class="img-fluid partner-img">
            </div>
        </div>
        <div class="col-4 my-3" data-aos="fade-up" data-aos-delay="300">
            <div class="p-3">
                <img src="uploads/mk3.png" alt="Partner 3" class="img-fluid partner-img">
            </div>
        </div>
        <div class="col-4 my-3" data-aos="fade-up" data-aos-delay="400">
            <div class="p-3">
                <img src="uploads/mk4.png" alt="Partner 4" class="img-fluid partner-img">
            </div>
        </div>
        <div class="col-4 my-3" data-aos="fade-up" data-aos-delay="500">
            <div class="p-3">
                <img src="uploads/mk5.png" alt="Partner 5" class="img-fluid partner-img">
            </div>
        </div>
        <div class="col-4 my-3" data-aos="fade-up" data-aos-delay="600">
            <div class="p-3">
                <img src="uploads/mk6.jpg" alt="Partner 6" class="img-fluid partner-img">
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