<div class="container dashboard">
    <!-- carousel slider -->
    <div id="carouselExampleControls" class="carousel slide shadow-lg" data-bs-ride="carousel"
        style="border-radius: 10px; overflow: hidden; max-height: 800px;" data-aos="fade-up">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/img/1.png" alt="Slide 1" class="d-block w-100"
                    style="height: 500px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="assets/img/2.png" alt="Slide 2" class="d-block w-100"
                    style="height: 500px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="assets/img/3.png" alt="Slide 3" class="d-block w-100"
                    style="height: 500px; object-fit: cover;">
            </div>
        </div>

        <!-- Tombol prev -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="prev">
            <span style="background-color: orange; border-radius: 50%;" class="carousel-control-prev-icon"
                aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>

        <!-- Tombol next -->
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


<!-- Mitra Kami -->
<div class="partners my-5 py-4" style="margin-top: 30px;" data-aos="zoom-in">
    <h3 class="text-center" data-aos="fade-down">Mitra Kami</h3>
    <div class="container text-center">
        <div class="row justify-content-center align-items-center">
            <div class="col-6 col-sm-3 col-md-2 my-3" data-aos="fade-up" data-aos-delay="100">
                <img src="assets/img/mk1.png" alt=" Partner 1" class="img-fluid partner-img">
            </div>
            <div class="col-6 col-sm-3 col-md-2 my-3" data-aos="fade-up" data-aos-delay="200">
                <img src="assets/img/mk2.png" alt="Partner 2" class="img-fluid partner-img">
            </div>
            <div class="col-6 col-sm-3 col-md-2 my-3" data-aos="fade-up" data-aos-delay="300">
                <img src="assets/img/mk3.png" alt="Partner 3" class="img-fluid partner-img">
            </div>
            <div class="col-6 col-sm-3 col-md-2 my-3" data-aos="fade-up" data-aos-delay="400">
                <img src="assets/img/mk4.png" alt="Partner 4" class="img-fluid partner-img">
            </div>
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