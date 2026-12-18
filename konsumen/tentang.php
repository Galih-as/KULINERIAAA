
<?php
error_reporting(0);
session_start();

if (!isset($_SESSION['konsumen'])) {
    header("location: ../");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tentang | KULINERIA</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: #F8F2E8;
            font-family: Arial, sans-serif;
            color: #512D1B;
        }

        nav {
            background-color: #512D1B;
        }

        .navbar {
            min-height: 68px;
            padding: 10px 5%;
            box-shadow: 0 3px 12px rgba(0,0,0,.12);
        }

        .navbar-brand {
            font-size: 23px;
            font-weight: 800;
            color: #F8F2E8 !important;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .navbar-brand:hover,
        .navbar-brand:active {
            color: #B77A43 !important;
        }

        .navbar-nav {
            display: flex;
            flex-direction: row;
            gap: 30px;
            margin-left: auto;
        }

        .navbar-nav .nav-link {
            color: #F8F2E8 !important;
            padding: 10px 14px !important;
            border-radius: 20px;
            transition: .25s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link:active {
            color: #B77A43 !important;
        }

        .container-tentang {
            max-width: 1100px;
            margin: 55px auto;
        }

        .judul {
            text-align: center;
            margin-bottom: 40px;
        }

        .judul span {
            color: #B77A43;
            font-weight: bold;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .judul h1 {
            color: #512D1B;
            font-size: 34px;
            font-weight: bold;
            margin-top: 12px;
        }

        .judul p {
            color: #765C4B;
            margin-top: 12px;
            line-height: 1.7;
        }

        .tentang-content {
            background-color: white;
            padding: 35px;
            border-radius: 12px;
            margin-bottom: 40px;
        }

        .tentang-content h2 {
            color: #512D1B;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .tentang-content p {
            color: #765C4B;
            line-height: 1.9;
            text-align: justify;
            margin-bottom: 15px;
        }

        .tujuan-item {
            background-color: #F3E3CF;
            padding: 20px;
            border-radius: 9px;
            height: 100%;
        }

        .tujuan-item h5 {
            color: #512D1B;
            font-weight: bold;
            font-size: 17px;
        }

        .tujuan-item p {
            font-size: 14px;
            margin: 0;
        }

        .developer {
            background-color: #512D1B;
            color: #F8F2E8;
            border-radius: 15px;
            padding: 30px;
            display: flex;
            align-items: stretch;
            gap: 35px;
        }

        .developer-foto {
            width: 240px;
            aspect-ratio: 9 / 16;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 12px;
        }

        .developer-foto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .developer-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .developer-label {
            color: #D9A16D;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .developer-info h2 {
            font-size: 30px;
            font-weight: bold;
            margin: 12px 0 5px;
        }

        .developer-info h4 {
            color: #D9A16D;
            font-size: 17px;
            margin-bottom: 20px;
        }

        .developer-info p {
            color: #F8F2E8;
            line-height: 1.8;
            margin-bottom: 12px;
        }

        .developer-slogan {
            background-color: #B77A43;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            margin-top: 15px;
            display: inline-block;
            width: fit-content;
            font-weight: bold;
        }

        footer {
            background-color: #512D1B;
            color: #F8F2E8;
            text-align: center;
            padding: 22px;
            margin-top: 60px;
        }

        @media (max-width: 767px) {
            .navbar {
                padding: 9px 12px;
            }

            .navbar-nav {
                gap: 5px;
            }

            .navbar-nav .nav-link {
                padding: 8px 7px !important;
                font-size: 13px;
            }

            .container-tentang {
                margin: 35px auto;
                padding: 0 18px;
            }

            .judul h1 {
                font-size: 27px;
            }

            .developer {
                flex-direction: column;
                align-items: center;
                gap: 25px;
                padding: 25px;
            }

            .developer-foto {
                width: 200px;
            }

            .developer-info {
                text-align: center;
                align-items: center;
            }

            .developer-info h2 {
                font-size: 25px;
            }

            .tentang-content {
                padding: 23px;
            }
        }

        @media (max-width: 480px) {
            .navbar-nav .nav-link {
                font-size: 11px;
                padding: 7px 5px !important;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-sm">
    <a href="index.php" class="navbar-brand">
        KULINERIA
    </a>

    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" href="index.php"><strong>Beranda</strong></a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="jelajahi-daerah.php"><strong>Jelajahi Daerah</strong></a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="tentang.php"><strong>Tentang</strong></a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="informasi.php"><strong>Informasi</strong></a>
        </li>
    </ul>
</nav>

<!-- KONTEN TENTANG -->
<div class="container container-tentang">

    <div class="judul">
        <span>TENTANG KAMI</span>

        <h1>Mengenal Lebih Dekat KULINERIA</h1>

        <p>
            Kenali lebih jauh tujuan dan pengembangan platform
            informasi kuliner dan UMKM daerah.
        </p>
    </div>

    <div class="tentang-content">

        <h2>Tentang KULINERIA</h2>

        <p>
            KULINERIA merupakan platform informasi dan promosi
            digital yang dikembangkan untuk membantu memperkenalkan
            berbagai produk kuliner dari Usaha Mikro, Kecil, dan
            Menengah (UMKM) di berbagai daerah Indonesia.
        </p>

        <p>
            Setiap daerah memiliki kekayaan kuliner dan potensi
            usaha yang menarik untuk dikenal masyarakat luas.
            Namun, keterbatasan informasi dan promosi sering kali
            membuat produk UMKM belum dikenal secara optimal.
        </p>

        <p>
            Melalui KULINERIA, masyarakat dapat mengenal berbagai
            produk kuliner, mengetahui informasi usaha, serta
            menemukan lokasi dan kontak pemilik UMKM.
        </p>

        <h2 class="mt-4">Tujuan KULINERIA</h2>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="tujuan-item">
                    <h5>01. Pengenalan Kuliner</h5>
                    <p>
                        Memperkenalkan berbagai produk kuliner
                        khas daerah kepada masyarakat.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="tujuan-item">
                    <h5>02. Promosi UMKM</h5>
                    <p>
                        Membantu UMKM memperluas jangkauan
                        informasi dan promosi usaha.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="tujuan-item">
                    <h5>03. Akses Informasi</h5>
                    <p>
                        Memudahkan masyarakat menemukan
                        informasi kuliner dari berbagai daerah.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="tujuan-item">
                    <h5>04. Komunikasi</h5>
                    <p>
                        Menjadi sarana komunikasi antara
                        konsumen dan pemilik UMKM.
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- DEVELOPER -->
    <div class="developer">

        <div class="developer-foto">
            <img src="../assets/img/developer.jpg" alt="Foto Developer">
        </div>

        <div class="developer-info">

            <span class="developer-label">
                PENGEMBANG WEBSITE
            </span>

            <h2>Galih Asidik</h2>

            <h4>Developer KULINERIA</h4>

            <p>
                Mahasiswa Program Studi Informatika
                UIN Prof. K.H. Saifuddin Zuhri Purwokerto.
            </p>

            <p>
                KULINERIA dikembangkan sebagai platform informasi
                dan promosi digital untuk memperkenalkan produk
                kuliner serta mendukung UMKM daerah.
            </p>

            <div class="developer-slogan">
                Kenali Kuliner, Dukung UMKM Lokal.
            </div>

        </div>
    </div>

</div>

<!-- FOOTER -->
<footer>
    <p class="mb-0">
        &copy; 2026 KULINERIA. Kenali Kuliner, Dukung UMKM Lokal.
    </p>
</footer>

</body>
</html>
