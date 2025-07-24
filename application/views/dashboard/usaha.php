 <div class="container dashboard pt-3">
     <!-- Judul & deskripsi -->
     <div class="text-center mb-5" data-aos="fade-down" data-aos-duration="800">
         <h4 class="fw-bold hero-title" style="margin-top: -1px;">Usaha Kami</h4>
         <p class="text-muted">
             Berbagai usaha menarik untuk UMKM, komunitas, dan masyarakat yang kami selenggarakan untuk mendukung
             pertumbuhan bersama.
         </p>
     </div>

     <div class="row row-cols-1 row-cols-md-4 g-4">
         <?php foreach ($data_usaha as $usaha) { ?>
         <div class="col d-flex" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
             <div class="card shadow-lg w-100 card-hover" style="border-radius: 10px;">
                 <img src="<?= base_url('uploads/' . $usaha->gambar); ?>" alt="<?= htmlspecialchars($usaha->judul); ?>"
                     class="card-img-top" style="height: 200px;">
                 <div class="card-body">
                     <h4 class="card-title"><?= htmlspecialchars($usaha->judul); ?></h4>
                     <p class="small text-muted"><?= htmlspecialchars(word_limiter($usaha->deskripsi, 15, '...')); ?>
                     </p>
                     <a href="<?= base_url('usaha/detail/' . $usaha->id); ?>" class="btn btn-sm btn-primary">Lihat
                         Detail</a>
                 </div>
             </div>
         </div>
         <?php } ?>
     </div>
 </div>

 <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


 <script>
AOS.init();
 </script>