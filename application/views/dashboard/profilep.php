<div class="container dashboard">
    <div class="text-center mb-5" data-aos="fade-down" data-aos-duration="800">
        <h4 class="fw-bold hero-title" style="margin-top: -1px;">Profile Perusahaan</h4>
    </div>

    <?php
    $tentangKami = isset($profile->tentang_kami) ? $profile->tentang_kami : 'Belum ada data.';
    $dasarPendirian = isset($profile->dasar_pendirian) ? $profile->dasar_pendirian : 'Belum ada data.';
    $sejarah = isset($profile->sejarah) ? $profile->sejarah : 'Belum ada data.';

    ?>

    <!-- Tentang Kami -->
    <section id="tentang-kami" data-aos="fade-up" class="shadow mb-3">
        <div class="accordion" id="accordionTentangKami">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTentangKami">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTentangKami" aria-expanded="true" aria-controls="collapseTentangKami">
                        Tentang Kami
                    </button>
                </h2>
                <div id="collapseTentangKami" class="accordion-collapse collapse" aria-labelledby="headingTentangKami">
                    <div class="accordion-body">
                        <p><?= nl2br(htmlspecialchars($tentangKami)) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dasar Pendirian -->
    <section id="dasar-pendirian" data-aos="fade-up" class="shadow mb-3">
        <div class="accordion" id="accordionDasar">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingDasar">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseDasar" aria-expanded="false" aria-controls="collapseDasar">
                        Dasar Pendirian
                    </button>
                </h2>
                <div id="collapseDasar" class="accordion-collapse collapse" aria-labelledby="headingDasar">
                    <div class="accordion-body">
                        <p><?= nl2br(htmlspecialchars($dasarPendirian)) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sejarah -->
    <section id="sejarah" data-aos="fade-up" class="shadow mb-3">
        <div class="accordion" id="accordionSejarah">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingSejarah">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseSejarah" aria-expanded="false" aria-controls="collapseSejarah">
                        Sejarah
                    </button>
                </h2>
                <div id="collapseSejarah" class="accordion-collapse collapse" aria-labelledby="headingSejarah">
                    <div class="accordion-body">
                        <p><?= nl2br(htmlspecialchars($sejarah)) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section id="visi-misi" data-aos="fade-up" class="shadow mb-3">
        <div class="accordion" id="accordionVisiMisi">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingVisi">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseVisi" aria-expanded="true" aria-controls="collapseVisi">
                        Visi
                    </button>
                </h2>
                <div id="collapseVisi" class="accordion-collapse collapse" aria-labelledby="headingVisi">
                    <div class="accordion-body">
                        <em><?= nl2br(htmlspecialchars(isset($profile->visi) ? $profile->visi : 'Belum ada data.')) ?></em>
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
                <div id="collapseMisi" class="accordion-collapse collapse" aria-labelledby="headingMisi">
                    <div class="accordion-body">
                        <?= nl2br(htmlspecialchars(isset($profile->misi) ? $profile->misi : 'Belum ada data.')) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tujuan -->
    <section id="tujuan" data-aos="fade-up" class="shadow mb-3">
        <div class="accordion" id="accordionTujuan">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTujuan">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTujuan" aria-expanded="true" aria-controls="collapseTujuan">
                        Tujuan
                    </button>
                </h2>
                <div id="collapseTujuan" class="accordion-collapse collapse" aria-labelledby="headingTujuan">
                    <div class="accordion-body">
                        <p><?= nl2br(htmlspecialchars(isset($profile->tujuan) ? $profile->tujuan : 'Belum ada data.')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dewan Komisaris & Direksi -->
    <section id="dewan" data-aos="fade-up" class="shadow">
        <div class="row">
            <h2 class="mb-3">Dewan Komisaris & Direksi</h2>
            <div class="col-md-6">
                <div class="section-title">Dewan Komisaris</div>
                <div class="card">
                    <div class="card-body mb-5">
                     <?= nl2br(htmlspecialchars(isset($profile->komisaris) ? $profile->komisaris : 'Belum ada data.')) ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="section-title">Dewan Direksi</div>
                <div class="card">
                    <div class="card-body mb-5">
                        <?= nl2br(htmlspecialchars(isset($profile->direksi) ? $profile->direksi : 'Belum ada data.')) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({
    duration: 1000,
    once: true
});

document.addEventListener("DOMContentLoaded", function() {
    const links = document.querySelectorAll('a[href*="#"]');
    links.forEach(link => {
        link.addEventListener("click", function(e) {
            const href = this.getAttribute("href");
            const [urlPath, hash] = href.split("#");
            if (hash) {
                const target = document.getElementById(hash);
                if (target) {
                    e.preventDefault();
                    const targetRect = target.getBoundingClientRect();
                    const targetY = window.scrollY + targetRect.top - (window.innerHeight / 2) +
                        (target.offsetHeight / 2);
                    window.scrollTo({
                        top: targetY,
                        behavior: "smooth"
                    });
                }
            }
        });
    });

    const hash = window.location.hash;
    const collapseId = {
        '#tentang-kami': '#collapseTentangKami',
        '#dasar-pendirian': '#collapseDasar',
        '#sejarah': '#collapseSejarah',
        '#visi-misi': '#collapseVisi',
        '#tujuan': '#collapseTujuan',
        '#dewan': null
    };

    const targetCollapse = collapseId[hash];
    if (targetCollapse) {
        const collapseElement = document.querySelector(targetCollapse);
        if (collapseElement) {
            const bsCollapse = new bootstrap.Collapse(collapseElement, {
                toggle: true
            });
            const section = document.querySelector(hash);
            if (section) {
                setTimeout(() => {
                    section.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 400);
            }
        }
    }
});
</script>