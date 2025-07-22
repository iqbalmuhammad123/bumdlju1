<div class="container dashboard">
    <div class="text-center mb-5" data-aos="fade-down" data-aos-duration="800">
        <h4 class="fw-bold hero-title" style="margin-top: -1px;">Profile Perusahaan</h4>
    </div>

    <!-- Tentang Kami -->
    <section id="tentang-kami" data-aos="fade-up" class="shadow">
        <h4>Tentang Kami</h4>
        <p><?= nl2br(htmlspecialchars($profile->tentang_kami ?? 'Belum ada data.')) ?></p>
    </section>

    <!-- Dasar Pendirian -->
    <section id="dasar-pendirian" data-aos="fade-up" class="shadow">
        <h4>Dasar Pendirian</h4>
        <p><?= nl2br(htmlspecialchars($profile->dasar_pendirian ?? 'Belum ada data.')) ?></p>
    </section>

    <!-- Sejarah -->
    <section id="sejarah" data-aos="fade-up" class="shadow">
        <h4>Sejarah</h4>
        <p><?= nl2br(htmlspecialchars($profile->sejarah ?? 'Belum ada data.')) ?></p>
    </section>

    <!-- Visi & Misi -->
    <section id="visi-misi" data-aos="fade-up" class="shadow">
        <div class="accordion" id="accordionVisiMisi">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingVisi">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseVisi" aria-expanded="true" aria-controls="collapseVisi">
                        Visi
                    </button>
                </h2>
                <div id="collapseVisi" class="accordion-collapse collapse show" aria-labelledby="headingVisi"
                    data-bs-parent="#accordionVisiMisi">
                    <div class="accordion-body">
                        <em><?= nl2br(htmlspecialchars($profile->visi ?? 'Belum ada data.')) ?></em>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingMisi">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseMisi" aria-expanded="false" aria-controls="collapseMisi">
                        Misi
                    </button>
                </h2>
                <div id="collapseMisi" class="accordion-collapse collapse" aria-labelledby="headingMisi"
                    data-bs-parent="#accordionVisiMisi">
                    <div class="accordion-body">
                        <?= nl2br(htmlspecialchars($profile->misi ?? 'Belum ada data.')) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tujuan -->
    <section id="tujuan" data-aos="fade-up" class="shadow">
        <div class="accordion" id="accordionTujuan">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTujuan">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTujuan" aria-expanded="true" aria-controls="collapseTujuan">
                        Tujuan
                    </button>
                </h2>
                <div id="collapseTujuan" class="accordion-collapse collapse show" aria-labelledby="headingTujuan"
                    data-bs-parent="#accordionTujuan">
                    <div class="accordion-body">
                        <p><?= nl2br(htmlspecialchars($profile->tujuan ?? 'Belum ada data.')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dewan Komisaris & Direksi -->
    <section id="dewan" data-aos="fade-up" class="shadow">
        <div class="row">
            <h2 class="mb-3">Dewan Komisaris & Direksi</h2>
            <!-- Komisaris -->
            <div class="col-md-6">
                <div class="section-title">Dewan Komisaris</div>
                <div class="card">
                    <div class="card-body mb-5">
                        <?= nl2br(htmlspecialchars($profile->komisaris ?? 'Belum ada data.')) ?>
                    </div>
                </div>
            </div>
            <!-- Direksi -->
            <div class="col-md-6">
                <div class="section-title">Dewan Direksi</div>
                <div class="card">
                    <div class="card-body mb-5">
                        <?= nl2br(htmlspecialchars($profile->direksi ?? 'Belum ada data.')) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Select2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>

<!-- Swiper -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 1000,
    once: true
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const links = document.querySelectorAll('a[href*="#"]');
    links.forEach(link => {
        link.addEventListener("click", function(e) {
            const href = this.getAttribute("href");
            const [urlPath, hash] = href.split("#");
            const currentPath = window.location.pathname.replace(/^\/+|\/+$/g, "");
            if (hash) {
                const target = document.getElementById(hash);
                if (target) {
                    e.preventDefault();
                    const targetRect = target.getBoundingClientRect();
                    const targetY =
                        window.scrollY +
                        targetRect.top -
                        (window.innerHeight / 2) +
                        (target.offsetHeight / 2);
                    window.scrollTo({
                        top: targetY,
                        behavior: "smooth"
                    });
                }
            }
        });
    });
});
</script>