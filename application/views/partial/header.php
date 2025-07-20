<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logolju.ico'); ?>">


    <!-- Bootstrap CSS -->
    <link href=" https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- CSS Bootstrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS Select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet" />

    <!-- JS jQuery dan Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">


    <!-- jQuery dan Popper.js -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>

    <!-- JavaScript Bootstrap -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <title>BUMD PT Lampung Jasa Utama (Perseroda)</title>
    <style>
    .hero-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 2.8rem;
        color: #222;
        text-transform: uppercase;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.1);
        margin: 70px auto 0 auto;
        letter-spacing: 1px;
        position: relative;
        display: inline-block;
        padding-bottom: 10px;
    }

    .hero-title::after {
        content: '';
        width: 60px;
        height: 4px;
        background-color: orange;
        display: block;
        margin: 10px auto 0;
        border-radius: 2px;
    }

    .hero-title-wrapper {
        text-align: center;
    }

    .full-page-shadow {
        width: 90%;
        min-height: 100vh;
        /* Agar mencapai seluruh tinggi layar */
        margin: auto;
        box-shadow: 0px 10px 30px rgba(187, 187, 187, 0.49);
        background-color: white;
        display: flex;
        flex-direction: column;
    }


    .navbar-nav .nav-link {
        color: black !important;
        position: relative;
    }

    .navbar-nav .nav-link:hover {
        color: orange !important;
        border-bottom: 2px solid orange;
        /* Warna sedikit lebih terang saat hover */
    }

    /* transparan + blur */
    .custom-navbar {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 10px;
    }

    .dashboard {
        margin-top: 100px;

    }

    /* dropdown hover */
    .nav-item.dropdown:hover .dropdown-menu {
        display: block;
    }

    button.custom-prev .carousel-control-prev-icon {
        background-color: orange;
        background-size: 100%, 100%;
        border-radius: 50%;
        padding: 10px;
    }

    /* ubah warna tombol next */
    button.custom-next .carousel-control-next-icon {
        background-color: orange;
        background-size: 100%, 100%;
        border-radius: 50%;
        padding: 10px;
    }

    /* .container {
            max-width: 800px;
        } */
    .my-image {
        transition: filter 0.3s ease;
    }

    .my-image:hover {
        filter: grayscale(100%);
    }

    .card-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background-color: rgba(0, 0, 0, 0.6);
        color: #fff;
        padding: 10px;
    }

    .card-hover:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .announcement-title {
        font-weight: bold;
        font-size: 1.2rem;
    }

    .announcement-date {
        font-weight: bold;
        color: #6c757d;
    }

    .red-background {
        background-color: #b71c1c;
        color: #fff;
    }

    .card-link {
        color: #000;
        text-decoration: none;
        font-weight: bold;
    }

    .section-tentang-kami {
        background-color: orange;
        background-image: url('<?= base_url("assets/img/b1.jpg") ?>');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        padding: 30px 0;
        margin-top: 50px;
        border-radius: 100px 0 100px 0;
        position: relative;
    }

    /* untuk memberi overlay oranye di atas gambar */
    .section-tentang-kami::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(255, 165, 0, 0.8);
        /* oranye transparan */
        border-radius: 100px 0 100px 0;
        z-index: 0;
    }

    .section-tentang-kami>.container {
        position: relative;
        z-index: 1;
    }

    .section-visi-misi {
        background-color: white;
        padding: 30px 0;
        margin-top: 50px;
        border-radius: 0 100px 0 100px;
        position: relative;
    }

    .partner-img {
        transition: transform 0.3s ease-in-out;
        cursor: pointer;
    }

    .partner-img:hover {
        transform: scale(1.1);
    }

    .partners h3 {
        margin-bottom: 30px;
        font-weight: bold;
    }

    .dropdown-menu {
        margin-top: 10px;
        /* atur sesuai selera, misal 10-15px */
    }

    /* Ukuran tombol Swiper */
    .swiper-button-next,
    .swiper-button-prev {
        width: 30px;
        height: 30px;
        background-color: rgba(0, 0, 0, 0.5);
        /* background semi transparan */
        border-radius: 50%;
        /* bulat */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Ganti ikon panah default jadi putih & lebih kecil */
    .swiper-button-next::after,
    .swiper-button-prev::after {
        font-size: 16px;
        /* perkecil icon */
        color: #fff;
        /* warna putih */
    }

    /* Hover efek biar interaktif */
    .swiper-button-next:hover,
    .swiper-button-prev:hover {
        background-color: rgba(0, 0, 0, 0.8);
    }
    </style>
</head>

<body>