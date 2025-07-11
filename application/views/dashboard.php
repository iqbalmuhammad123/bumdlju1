<div class="container dashboard">
    <!-- carousel slider -->
    <div id="carouselExampleControls" class="carousel slide shadow-lg" data-bs-ride="carousel"
        style="border-radius: 10px; overflow: hidden; max-height: 800px;" data-aos="fade-up">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?= base_url("assets/img/slide1.jpg") ?>" alt="Slide 1" class="d-block w-100"
                    style="height: 500px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url("assets/img/slide2.jpg") ?>" alt="Slide 2" class="d-block w-100"
                    style="height: 500px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url("assets/img/slide3.jpg") ?>" alt="Slide 3" class="d-block w-100"
                    style="height: 500px; object-fit: cover;">
            </div>
        </div>

        <!-- Tombol disembunyikan -->
        <button class="carousel-control-prev d-none" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next d-none" type="button" data-bs-target="#carouselExampleControls"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- end carousel slider -->
</div>

<!-- Hero Title -->
<div class="hero-title-wrapper" data-aos="fade-down">
    <h1 class="hero-title">
        BUMD PT Lampung Jasa Utama (Perseroda)
    </h1>
</div>

<!-- Tentang Kami -->
<div style="background-color: orange; padding: 30px 0; margin-top: 50px;">
    <div class="container my-5 px-4 px-md-5" data-aos="fade-right">
        <div class="row align-items-center">
            <div class="col-md-6 text-white" data-aos="fade-right" data-aos-delay="100">
                <h1><strong>Tentang Kami</strong></h1>
                <p style="font-size: 20px;">
                    PT. Lampung Jasa Utama (Perseroda) merupakan BUMD yang berada di bawah naungan Pemerintah Provinsi
                    Lampung.
                </p>
            </div>
            <div class="col-md-6 text-center" data-aos="fade-left" data-aos-delay="200">
                <img src="<?= base_url('assets/img/b1.jpg') ?>" alt="Tentang Kami" class="img-fluid rounded shadow"
                    style="max-width: 90%; width: 500px; height: 400px;">
            </div>
        </div>
    </div>
</div>

<!-- Visi & Misi -->
<div class="container my-5 px-4 px-md-5" data-aos="fade-up">
    <div class="row align-items-center flex-md-row-reverse">
        <div class="col-md-6" data-aos="fade-left" data-aos-delay="100">
            <h1><strong>Visi & Misi</strong></h1>
            <p style="font-size: 20px;">
                Visi kami adalah Menjadi BUMD TERBAIK Untuk Membangun Perekonomian Daerah Provinsi Lampung.
                <br><br>
                Misi kami:
                <br>
                <li>Menyelenggarakan tata kelola perusahaan yang baik.</li>
                <li>Mengembangkan SDM yang kompeten dengan nilai profesionalisme yang tinggi.</li>
                <li>Memperluas jaringan bisnis dan kemitraan strategis antar BUMD, dengan BUMN,
                    <div style="margin-left:23px;">BUMDES dan Swasta.</div>
                </li>
                <li>Transformasi bisnis berbasis teknologi informasi.</li>
                <li>Memaksimalkan nilai perusahaan bagi pemegang saham dan pemangku
                    <div style="margin-left:23px;">kepentingan.</div>
                </li>
            </p>
        </div>
        <div class="col-md-6 text-center" data-aos="fade-right" data-aos-delay="200">
            <img src="<?= base_url('assets/img/b2.jpg') ?>" alt="Visi & Misi" class="img-fluid rounded shadow"
                style="max-width: 90%; width: 500px; height: 400px;">
        </div>
    </div>
</div>

<!-- Mitra Kami -->
<section class="partners my-5 py-4" style="margin-top: 30px;" data-aos="zoom-in">
    <h3 class="text-center" data-aos="fade-down">Mitra Kami</h3>
    <div class="container text-center">
        <div class="row justify-content-center align-items-center">
            <div class="col-6 col-sm-3 col-md-2 my-3" data-aos="fade-up" data-aos-delay="100">
                <img src="assets/img/mk1.png" alt="Partner 1" class="img-fluid">
            </div>
            <div class="col-6 col-sm-3 col-md-2 my-3" data-aos="fade-up" data-aos-delay="200">
                <img src="assets/img/mk2.png" alt="Partner 2" class="img-fluid">
            </div>
            <div class="col-6 col-sm-3 col-md-2 my-3" data-aos="fade-up" data-aos-delay="300">
                <img src="assets/img/mk3.png" alt="Partner 3" class="img-fluid">
            </div>
            <div class="col-6 col-sm-3 col-md-2 my-3" data-aos="fade-up" data-aos-delay="400">
                <img src="assets/img/mk4.png" alt="Partner 4" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
<script>
AOS.init({
    once: true,
    duration: 800
});
</script>