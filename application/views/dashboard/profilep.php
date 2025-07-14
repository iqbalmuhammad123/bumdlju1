<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tentang Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
    section {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        background-color: #fff;
    }

    .section-title {
        background-color: orange;
        color: #fff;
        display: inline-block;
        padding: 6px 12px;
        border-radius: 0 20px 0 0;
        margin-bottom: 10px;
        font-size: 1.4rem;
    }

    .card {
        margin-top: 0;
    }

    .card-body {
        font-size: 1.3rem;
        /* lebih besar sedikit */
    }

    li {
        margin-bottom: 5px;
    }
    </style>
</head>

<body style="background-color: #ffbe46ff;">

    <div class="container dashboard">
        <h1 class="text-center text-light mb-5" data-aos="fade-down">Profile Perusahaan</h1>

        <!-- Tentang Kami -->
        <section id="tentang-kami" data-aos="fade-up">
            <h4>Tentang Kami</h4>
            <p>Kami adalah perusahaan yang bergerak di bidang layanan publik dan pembangunan daerah dengan komitmen
                penuh untuk melayani masyarakat.</p>
        </section>

        <!-- Dasar Pendirian -->
        <section id="dasar-pendirian" data-aos="fade-up">
            <h4>Dasar Pendirian</h4>
            <p>Perusahaan ini didirikan berdasarkan Akta Notaris No. 12 Tahun 2005 dengan persetujuan Kementerian Hukum
                dan HAM.</p>
        </section>

        <!-- Sejarah -->
        <section id="sejarah" data-aos="fade-up">
            <h4>Sejarah</h4>
            <p>Berawal dari inisiatif masyarakat pada tahun 2000, perusahaan berkembang menjadi salah satu pilar
                pembangunan daerah hingga kini.</p>
        </section>

        <!-- Visi & Misi -->
        <section id="visi-misi" data-aos="fade-up">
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
                            <em>Mewujudkan masyarakat yang sejahtera, adil, dan berdaya saing global.</em>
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
                            <ul>
                                <li>Meningkatkan pelayanan publik yang transparan dan profesional.</li>
                                <li>Mendorong pertumbuhan ekonomi lokal yang inklusif.</li>
                                <li>Meningkatkan kualitas pendidikan dan kesehatan masyarakat.</li>
                                <li>Melestarikan budaya dan lingkungan daerah.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tujuan -->
        <section id="tujuan" data-aos="fade-up">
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
                            <p>Menjadi motor penggerak pembangunan daerah yang berkelanjutan dengan meningkatkan
                                kesejahteraan masyarakat secara menyeluruh.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dewan Komisaris & Direksi -->
        <section id="dewan" data-aos="fade-up">
            <div class="row">
                <h2 class="mb-3">Dewan Komisaris & Direksi</h2>
                <!-- Komisaris -->
                <div class="col-md-6">
                    <div class="section-title">Dewan Komisaris</div>
                    <div class="card">
                        <div class="card-body mb-5">
                            <li><strong>Komisaris Utama:</strong> Ir. Siti Aminah</li>
                            <li><strong>Komisaris:</strong> Ir. Siti Aminah</li>
                            <li><strong>Komisaris:</strong> Ir. Siti Aminah</li>
                        </div>
                    </div>
                </div>
                <!-- Direksi -->
                <div class="col-md-6">
                    <div class="section-title">Dewan Direksi</div>
                    <div class="card">
                        <div class="card-body mb-5">
                            <li>
                                <strong>Direktur Utama:</strong> Ir. Siti Aminah
                            </li>
                            <li>
                                <strong>Direktur:</strong> Ir. Siti Aminah
                            </li>
                            <li>
                                <strong>Direktur:</strong> Ir. Siti Aminah
                            </li>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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

                // Pastikan hanya trigger jika hash ada & sudah di halaman yang tepat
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




</body>

</html>