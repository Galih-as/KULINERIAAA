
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

    <title>Informasi | KULINERIA</title>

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

        /* NAVBAR SAMA DENGAN INDEX.PHP */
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

        /* KONTEN */
        .container-informasi {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header span {
            color: #B77A43;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .header h1 {
            font-size: 32px;
            margin: 12px 0;
            color: #512D1B;
        }

        .header p {
            color: #765C4B;
            line-height: 1.7;
        }

        .info-card {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-card .card {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(81,45,27,.07);
        }

        .card h3 {
            margin-top: 0;
            color: #512D1B;
            font-size: 20px;
            font-weight: bold;
        }

        .card p,
        .card li {
            color: #765C4B;
            line-height: 1.8;
        }

        .cara-penggunaan {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            margin-top: 25px;
        }

        .cara-penggunaan h2 {
            color: #512D1B;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .cara-penggunaan li {
            margin-bottom: 12px;
            line-height: 1.7;
            color: #765C4B;
        }

        .catatan {
            background-color: #F3E3CF;
            padding: 18px;
            border-radius: 8px;
            margin-top: 25px;
            line-height: 1.7;
            color: #765C4B;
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
        }

        @media (max-width: 650px) {
            .info-card {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 26px;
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
            <a class="nav-link" href="index.php">
                <strong>Beranda</strong>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="jelajahi-daerah.php">
                <strong>Jelajahi Daerah</strong>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="tentang.php">
                <strong>Tentang</strong>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="informasi.php">
                <strong>Informasi</strong>
            </a>
        </li>

    </ul>

</nav>

<!-- KONTEN INFORMASI -->
<div class="container-informasi">

    <div class="header">

        <span>INFORMASI</span>

        <h1>Selamat Datang di KULINERIA</h1>

        <p>
            Temukan berbagai informasi kuliner dan UMKM daerah
            dalam satu platform.
        </p>

    </div>

    <div class="info-card">

        <div class="card">
            <h3>Mengenal KULINERIA</h3>

            <p>
                KULINERIA merupakan platform informasi dan promosi
                digital yang bertujuan memperkenalkan berbagai produk
                kuliner dari Usaha Mikro, Kecil, dan Menengah (UMKM)
                di berbagai daerah Indonesia.
            </p>
        </div>

        <div class="card">
            <h3>Jelajahi Kuliner</h3>

            <p>
                Pengguna dapat menemukan berbagai produk kuliner
                berdasarkan kategori, melihat foto, deskripsi,
                harga, serta informasi produk.
            </p>
        </div>

        <div class="card">
            <h3>Kenali UMKM Daerah</h3>

            <p>
                Pengguna dapat melihat profil UMKM, informasi usaha,
                alamat, lokasi, serta kontak pemilik usaha.
            </p>
        </div>

        <div class="card">
            <h3>Berikan Ulasan</h3>

            <p>
                Pengguna dapat memberikan komentar dan penilaian
                terhadap produk kuliner sebagai bentuk berbagi
                pengalaman dan informasi.
            </p>
        </div>

    </div>

    <div class="cara-penggunaan">

        <h2>Bagaimana Cara Menggunakan KULINERIA?</h2>

        <ol>
            <li>Buka halaman Beranda KULINERIA.</li>
            <li>Pilih kategori atau gunakan fitur pencarian kuliner.</li>
            <li>Pilih produk untuk melihat informasi lebih lengkap.</li>
            <li>Buka profil UMKM untuk mengetahui informasi pemilik usaha.</li>
            <li>Hubungi atau kunjungi UMKM secara langsung jika tertarik.</li>
            <li>Berikan komentar atau penilaian terhadap kuliner.</li>
        </ol>

        <div class="catatan">
            <strong>Catatan:</strong>
            KULINERIA merupakan media informasi dan promosi,
            bukan platform transaksi jual beli. Pembelian,
            pembayaran, dan pengambilan produk dilakukan secara
            langsung antara konsumen dan pemilik UMKM.
        </div>

    </div>

</div>

<!-- FOOTER -->
<footer>
    KULINERIA - Kenali Kuliner, Dukung UMKM Lokal.
</footer>

</body>
</html>
