<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BUMD PT Lampung Jasa Utama (Perseroda)</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('uploads/PT Lampung Jasa Utama (Perseroda) Logo.ico'); ?>">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">




    <!-- INLINE STYLE -->
    <style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #fff;
    }

    html,
    body {
        font-size: 100%;
    }


    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-weight: 700;
    }

    p {
        font-weight: 400;
    }


    .hero-title {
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
    }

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

    .tentang-img {
        width: 100%;
        height: auto;
        max-width: 100%;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .berita-utama-img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        display: block;
    }

    .nav-item.dropdown:hover .dropdown-menu {
        display: block;
    }

    button.custom-prev .carousel-control-prev-icon,
    button.custom-next .carousel-control-next-icon {
        background-color: orange;
        background-size: 100%, 100%;
        border-radius: 50%;
        padding: 10px;
    }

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

    .card-hover {
        transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
    }

    .card-hover:hover {
        background-color: #f5f5f5;
        /* highlight lembut */
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        /* bayangan ringan */
        transform: translateY(-4px);
        /* naik sedikit */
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

    .section-tentang-kami::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(255, 165, 0, 0.8);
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
        height: 150px;
        /* Atur tinggi sesuai kebutuhan */
        object-fit: contain;
        width: 100%;
        background-color: #fff;
        padding: 10px;
        border: 1px solid #ddd;
        transition: transform 0.3s ease-in-out;

    }

    .partner-img:hover {
        transform: scale(1.05);
    }

    .partners h3 {
        margin-bottom: 30px;
        font-weight: bold;
    }

    .dropdown-menu {
        margin-top: 10px;
    }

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
    }

    li {
        margin-bottom: 5px;
    }

    .dashboard .navbar {
        font-size: 1rem !important;
    }

    .text-collapse {
        max-height: 200px;
        overflow: hidden;
        position: relative;
    }

    .text-collapse::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 50px;
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0), white);
        pointer-events: none;
        transition: opacity 0.3s;
    }

    .text-expand::after {
        opacity: 0;
    }

    .text-expand {
        max-height: none;
    }

    .read-more-btn {
        cursor: pointer;
        color: #007bff;
        font-weight: bold;
        display: inline-block;
        margin-top: 10px;
    }

    /* Tombol panah kecil putih tanpa background */
    .swiper-button-prev,
    .swiper-button-next {
        width: auto;
        height: auto;
        color: #fff;
        font-size: 18px;
        /* Ukuran kecil */
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.6;
        transition: opacity 0.3s ease;
    }

    .swiper-button-prev:hover,
    .swiper-button-next:hover {
        opacity: 1;
    }

    .swiper-button-prev::after,
    .swiper-button-next::after {
        font-size: 18px;
        /* Ukuran ikon kecil */
        color: #fff;
        font-weight: bold;
    }

    /* Pagination bulat kecil */
    .swiper-pagination-bullet {
        width: 6px;
        height: 6px;
        background-color: #999;
        opacity: 0.5;
        margin: 0 4px !important;
        transition: opacity 0.3s ease;
    }

    .swiper-pagination-bullet-active {
        background-color: #fff;
        opacity: 1;
    }

    /* Dropdown hover */
    .nav-item.dropdown:hover .dropdown-menu {
        display: block;
        margin-top: 0;
    }

    .nav-item.dropdown>.nav-link {
        pointer-events: none;
    }

    .nav-item.dropdown:hover>.nav-link {
        pointer-events: auto;
    }

    .transition-arrow {
        transition: transform 0.3s ease;
    }

    .dropdown.show .transition-arrow {
        transform: rotate(180deg);
    }

    .dropdown-menu .dropdown-item:hover {
        color: orange !important;
    }

    .small-icon {
        font-size: 0.75rem;
        /* perkecil ikon */
    }

    .navbar-nav .nav-link {
        font-size: 20px;
    }

    .navbar-nav .dropdown-item {
        font-size: 18px;
    }

    #carouselExampleControls .carousel-item img {
        height: 500px;
        object-fit: cover;
    }

    @media (max-width: 768px) {
        #carouselExampleControls .carousel-item img {
            height: 300px;
        }

        .tentang-img {
            height: auto;
        }

        .berita-utama-img {
            height: 250px;
        }

        .partner-img {
            max-height: 80px;
        }

        .navbar-brand,
        .navbar-brand * {
            font-size: 12px !important;
            line-height: 20px !important;
        }

        .hero-title {
            font-size: 20px;
        }

        .navbar-nav .nav-link {
            font-size: 14px !important;
        }

        .navbar-nav .dropdown-item {
            font-size: 12px;
        }

        .carousel-inner img {
            height: 250px !important;
        }
    }

    @media (max-width: 576px) {
        #carouselExampleControls .carousel-item img {
            height: 250px;
        }

        .navbar-brand,
        .navbar-brand * {
            font-size: 12px !important;
            line-height: 20px !important;
        }

        .berita-utama-img {
            height: 200px;
        }

        .partner-img {
            max-height: 60px;
        }
    }
    </style>

</head>

<body>