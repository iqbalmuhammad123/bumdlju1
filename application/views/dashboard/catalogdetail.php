<!-- end car catalog -->
<div class="container full-page-shadow p-5" style="margin-top: 100px; margin-bottom: 500px">
    <?php if (!empty($catalog)) { ?>
    <h2>Detail <?php echo $catalog->judul ?></h2>
    <img class="hover-scale mt-3" src="<?php echo base_url("assets/img/").$catalog->gambar; ?>" class="card-img-top">
    <?php } else { ?>
    <p class="text-center">Data tidak ditemukan.</p>
    <?php } ?>
</div>

<style>
.hover-scale {
    width: 400px;
    height: auto;
    border-radius: 10px;
    transition: transform 0.3s ease-in-out;
}

.hover-scale:hover {
    transform: scale(1.1);
}
</style>