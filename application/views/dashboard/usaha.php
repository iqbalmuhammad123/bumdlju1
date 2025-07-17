<style>
.card-hover {
    transition: transform 0.3s ease;
}

.card-hover:hover {
    transform: scale(1.05);
}

.card img {
    border-radius: 10px;
    border: none;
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

    <div class="row justify-content-center">
        <?php foreach ($data_usaha as $usaha) { ?>
        <div class="col-md-4 mb-4 d-flex">
            <div class="card shadow-sm w-100 card-hover" style="border-radius: 10px;">
                <img src="<?= base_url('assets/img/' . $usaha->gambar); ?>" alt="<?= $usaha->judul; ?>"
                    class="card-img-top" style="height: 250px;">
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