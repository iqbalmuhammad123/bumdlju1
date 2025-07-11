<div class="container full-page-shadow">
    <!-- carousel -->
    <!-- carousel -->

    <!-- event -->
    <section id="card" style="margin: 100px;">
        <div class="subt">
            <h6 class="fw-bold mt-3 ms-2 mb-3">Catalog terbaru...</h6>
        </div>
        <div class="mb-1">
            <div class="row">

                <!-- Card 1 -->
                <?php 
                        foreach ($data_catalog as $catalog) { 
                        ?>
                <div class="col-md-4 mb-4">
                    <div class="card" style="max-width: 500px;">
                        <img style="max-width: 500px; height: 250px;"
                            src="<?php echo base_url('assets/img/' . $catalog->gambar); ?>" class=" card-img-top "
                            alt="...">
                        <div class="card-body">
                            <h6 class="fs-6"><span style="color: blue;"><?php echo ($catalog->jenis); ?></span></h6>
                            <h4 class="card-title"><span style="color: black;"><?php echo ($catalog->judul); ?></span>
                            </h4>
                            <i class="bi bi-calendar text-danger" style="font-size: 12px;">
                                <span class="text-dark"><?php echo ($catalog->tanggal); ?></span>
                            </i>
                            <i class="bi bi-geo-alt-fill ms-3 text-danger" style="font-size: 12px;">
                                <span class="text-dark"><?php echo ($catalog->tempat); ?></span>
                            </i>
                            <p class="mt-3 mb-1"><?php echo ($catalog->kategori); ?></p>
                            <a href="<?php echo base_url('catalog/detail/' . $catalog->id); ?>" class="btn btn-primary"
                                style="font-size: 12px;">Lihat detail
                            </a>
                        </div>
                    </div>
                </div>
                <?php } ?>

            </div>
        </div>
    </section>
</div>