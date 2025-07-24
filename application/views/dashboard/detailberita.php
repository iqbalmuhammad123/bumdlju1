<div class="container my-5">
    <div class="hero-title-wrapper mb-4 text-center" data-aos="fade-down">
        <h4 class="hero-title">Detail Berita</h4>
    </div>

    <?php if (!empty($berita)): ?>
    <div class="row g-4 align-items-center">
        <!-- Gambar -->
        <div class="col-md-6" data-aos="fade-right" data-aos-delay="100">
            <div class="card shadow-sm h-100">
                <img src="<?= base_url('uploads/' . htmlspecialchars($berita->gambar)) ?>" alt="Gambar Berita"
                    class="card-img-top rounded" style="max-height: 400px; object-fit: cover;">
            </div>
        </div>

        <!-- Deskripsi -->
        <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
            <div class="card shadow-sm p-4 h-100">
                <h4 class="fw-bold text-dark"><?= htmlspecialchars($berita->judul) ?></h4>
                <p class="text-muted mb-2"><small><?= htmlspecialchars($berita->tanggal) ?></small></p>
                <p><?= nl2br(htmlspecialchars($berita->isi)) ?></p>
            </div>
            <a href="<?= base_url('dashboard#berita') ?>" class="btn mt-4 btn-primary" title="Kembali">
                ←
            </a>
        </div>
    </div>

    <?php else: ?>
    <div class="alert alert-warning text-center mt-4">
        Berita tidak ditemukan.
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init({
    once: true,
    duration: 800
});
</script>