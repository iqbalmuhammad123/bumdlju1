<style>
/* Hilangkan efek scale hover */
.card-hover {
    transition: none;
}

.card-hover:hover {
    transform: none;
}

/* Styling gambar card */
.card img {
    border-radius: 10px;
    border: none;
    object-fit: cover;
}
</style>

<div class="container dashboard">
    <!-- Judul & deskripsi -->
    <div class="text-center mb-5">
        <h4 class="fw-bold hero-title" style="margin-top: -1px;">Usaha Kami</h4>
        <p class="text-muted">
            Berbagai usaha menarik untuk UMKM, komunitas, dan masyarakat yang kami selenggarakan untuk mendukung
            pertumbuhan bersama.
        </p>
    </div>

    <div class="row row-cols-1 row-cols-md-4 g-4">
        <?php foreach ($data_usaha as $usaha) { ?>
        <div class="col d-flex">
            <div class="card  shadow-lg w-100 card-hover" style="border-radius: 10px;">
                <img src="<?= base_url('assets/img/' . $usaha->gambar); ?>"
                    alt="<?= htmlspecialchars($usaha->judul); ?>" class="card-img-top" style="height: 200px;">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($usaha->judul); ?></h5>
                    <p class="small text-muted"><?= htmlspecialchars($usaha->deskripsi); ?></p>
                    <a href="<?= base_url('usaha/detail/' . $usaha->id); ?>" class="btn btn-sm btn-primary">Lihat
                        Detail</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>