<div class="container dashboard">
    <!-- carousel slider -->
    <div id="carouselExampleControls" class="carousel slide shadow-lg" data-bs-ride="carousel"
        style="border-radius: 10px; overflow: hidden; max-height: 800px;" data-aos="fade-up">

        <div class="carousel-inner">
            <?php if (!empty($data_slider)): ?>
            <?php foreach ($data_slider as $i => $slider): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <img src="<?= base_url('assets/img/'.$slider->gambar) ?>" alt="Slide <?= $i+1 ?>" class="d-block w-100"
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

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="prev">
            <span style="background-color: orange; border-radius: 50%;" class="carousel-control-prev-icon"
                aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="next">
            <span style="background-color: orange; border-radius: 50%;" class="carousel-control-next-icon"
                aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

</div>

<!-- Hero Title -->
<div class="hero-title-wrapper text-center mt-4" data-aos="fade-down">
    <h1 class="hero-title">BUMD PT Lampung Jasa Utama (Perseroda)</h1>
</div>

<!-- Tentang Kami -->
<div class="container my-5 px-4 px-md-5 shadow-lg section-tentang-kami" data-aos="fade-right">
    <div class="row align-items-center">
        <div class="col-md-6 text-light" data-aos="fade-right" data-aos-delay="100">
            <h1><strong>Tentang Kami</strong></h1>
            <p style="font-size: 20px;">
                PT. Lampung Jasa Utama (Perseroda) merupakan BUMD yang berada di bawah naungan Pemerintah Provinsi
                Lampung.
            </p>
        </div>
        <div class="col-md-6 text-center" data-aos="fade-left" data-aos-delay="200">
            <img src="assets/img/kampus2.jpg" alt="Tentang Kami" class="img-fluid rounded shadow"
                style="max-width: 90%; width: 500px; height: 400px;">
        </div>
    </div>
</div>

<div class="container my-5 px-4 px-md-5 shadow-lg rounded" data-aos="fade-up">
    <div class="hero-title-wrapper">
        <h4 class="hero-title" data-aos="fade-down">Berita Terkini</h4>
    </div>
    <div class="row p-5">
        <!-- Berita Utama -->
        <div class="col-md-8 mb-4 mb-md-0" data-aos="fade-right">
            <div class="card border-0 shadow-sm h-100">
                <?php if (!empty($berita_utama)): ?>
                <?php foreach ($berita_utama as $berita): ?>
                <div class="position-relative" data-aos="fade-right" data-aos-delay="100">
                    <img src="assets/img/<?= $berita->gambar ?>" class="card-img-top rounded-top" alt="Berita Utama"
                        style="height: 400px; object-fit: cover;">
                    <div class="position-absolute top-0 start-0 bg-danger text-white px-3 py-1 rounded-end"
                        style="margin-top: 10px; font-size: 14px;" data-aos="fade-down" data-aos-delay="200">
                        Berita Utama
                    </div>
                </div>
                <div class="card-body" data-aos="fade-up" data-aos-delay="300">
                    <h4 class="card-title fw-bold"><?= $berita->judul ?></h4>
                    <p class="card-text text-muted mb-1"><small><?= $berita->tanggal ?></small></p>
                    <p class="card-text"><?= $berita->isi ?></p>
                    <a href="#" class="btn btn-sm btn-outline-primary">Baca Selengkapnya</a>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <p>Tidak ada berita utama.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Berita Lainnya -->
        <div class="col-md-4" data-aos="fade-left">
            <h5 class="mb-3 fw-bold" data-aos="fade-down">Berita Lainnya</h5>
            <div class="list-group">
                <?php if (!empty($berita_lainnya)): ?>
                <?php foreach ($berita_lainnya as $berita): ?>
                <a href="#"
                    class="list-group-item list-group-item-action border-0 shadow-sm mb-2 rounded hover-shadow d-flex"
                    data-aos="fade-left">
                    <img src="assets/img/<?= $berita->gambar ?>" alt="Thumb" class="rounded me-3"
                        style="width: 60px; height: 60px; object-fit: cover;">
                    <div>
                        <strong><?= $berita->judul ?></strong><br>
                        <small class="text-muted"><?= $berita->tanggal ?></small>
                    </div>
                </a>
                <?php endforeach; ?>
                <?php else: ?>
                <p>Tidak ada berita lainnya.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>



<!-- Mitra Kami -->
<div class="container my-5 px-4 px-md-5 shadow-lg py-5" style="border-radius: 0 100px 0 100px;" data-aos="zoom-in">
    <div class="hero-title-wrapper">
        <h4 class="hero-title" data-aos="fade-down">Mitra Kami</h4>
    </div>

    <div class="row justify-content-center align-items-center">
        <div class="col-6 col-sm-4 col-md-3 my-3" data-aos="fade-up" data-aos-delay="100">
            <img src="assets/img/mk1.png" alt="Partner 1" class="img-fluid partner-img">
        </div>
        <div class="col-6 col-sm-4 col-md-3 my-3" data-aos="fade-up" data-aos-delay="200">
            <img src="assets/img/mk2.png" alt="Partner 2" class="img-fluid partner-img">
        </div>
        <div class="col-6 col-sm-4 col-md-3 my-3" data-aos="fade-up" data-aos-delay="300">
            <img src="assets/img/mk3.png" alt="Partner 3" class="img-fluid partner-img">
        </div>
        <div class="col-6 col-sm-4 col-md-3 my-3" data-aos="fade-up" data-aos-delay="400">
            <img src="assets/img/mk4.png" alt="Partner 4" class="img-fluid partner-img">
        </div>
        <div class="col-6 col-sm-4 col-md-3 my-3" data-aos="fade-up" data-aos-delay="500">
            <img src="assets/img/mk5.jpg" alt="Partner 5" class="img-fluid partner-img">
        </div>
        <div class="col-6 col-sm-4 col-md-3 my-3" data-aos="fade-up" data-aos-delay="600">
            <img src="assets/img/mk6.png" alt="Partner 6" class="img-fluid partner-img">
        </div>
    </div>
</div>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    once: true,
    duration: 800
});
</script>