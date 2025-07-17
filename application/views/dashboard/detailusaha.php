<div class="container my-5 pt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Detail Usaha</h2>
    </div>

    <div class="row g-4">
        <!-- Kolom Gambar Utama -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <img src="<?= base_url('assets/img/' . $usaha->gambar); ?>" alt="Usaha Image" class="card-img-top"
                    style="height: 400px; object-fit: cover;">
            </div>
        </div>

        <!-- Kolom Deskripsi -->
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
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

    <?php if (!empty($dokumentasi)) : ?>
    <div class="mt-5">
        <h4 class="fw-bold">Dokumentasi</h4>
        <div class="row g-3">
            <?php foreach ($dokumentasi as $dok) : ?>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm">
                    <img src="<?= base_url('assets/img/' . $dok->filename) ?>" class="card-img-top" alt="Dokumentasi"
                        style="height: 150px; object-fit: cover;">
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php else : ?>
    <p>Tidak ada dokumentasi untuk usaha ini.</p>
    <?php endif; ?>


</div>