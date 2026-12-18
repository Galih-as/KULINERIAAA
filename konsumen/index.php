
<?php
error_reporting(0);
session_start();

require_once '../config.php';
$db = new Database();
$pdo = $db->getConnection();

function e($nilai) {
    return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
}

$cari = trim($_GET['cari'] ?? '');
$idKategori = trim($_GET['kategori'] ?? '');
$lihatSemua = isset($_GET['semua']);
$lihatSemuaUmkm = isset($_GET['semua_umkm']);

$stmtKategori = $pdo->query("
    SELECT *
    FROM kategori
    ORDER BY id_kategori ASC
    LIMIT 5
");
$kategori = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);

$sqlKuliner = "
    SELECT
        kuliner.*,
        umkm.nama_umkm,

        GROUP_CONCAT(
            DISTINCT kategori.nama_kategori
            ORDER BY kategori.nama_kategori
            SEPARATOR '|||'
        ) AS daftar_kategori,

        AVG(komentar.rating) AS rata_rating

    FROM kuliner

    LEFT JOIN umkm
        ON kuliner.id_umkm = umkm.id_umkm

    LEFT JOIN kuliner_kategori
        ON kuliner.id_kuliner = kuliner_kategori.id_kuliner

    LEFT JOIN kategori
        ON kuliner_kategori.id_kategori = kategori.id_kategori

    LEFT JOIN komentar
        ON kuliner.id_kuliner = komentar.id_kuliner

    WHERE kuliner.status = 'publikasi'
";

if ($idKategori != '') {
    $sqlKuliner .= "
        AND EXISTS (
            SELECT 1
            FROM kuliner_kategori AS kk_filter
            WHERE kk_filter.id_kuliner = kuliner.id_kuliner
            AND kk_filter.id_kategori = :kategori
        )
    ";
}

if ($cari != '') {
    $sqlKuliner .= "
        AND (
            kuliner.nama_kuliner LIKE :cari
            OR kuliner.deskripsi LIKE :cari
            OR umkm.nama_umkm LIKE :cari
        )
    ";
}

$sqlKuliner .= "
    GROUP BY kuliner.id_kuliner
";

if ($cari == '' && $idKategori == '') {
    $sqlKuliner .= " ORDER BY rata_rating DESC";

    if (!$lihatSemua) {
        $sqlKuliner .= " LIMIT 2";
    }
} else {
    $sqlKuliner .= " ORDER BY kuliner.id_kuliner DESC";
}

$stmtKuliner = $pdo->prepare($sqlKuliner);

if ($idKategori != '') {
    $stmtKuliner->bindValue(':kategori', $idKategori);
}

if ($cari != '') {
    $stmtKuliner->bindValue(':cari', '%' . $cari . '%');
}

$stmtKuliner->execute();
$daftarKuliner = $stmtKuliner->fetchAll(PDO::FETCH_ASSOC);

$sqlUmkm = "
    SELECT *
    FROM umkm
    ORDER BY id_umkm DESC
";

if (!$lihatSemuaUmkm) {
    $sqlUmkm .= " LIMIT 3";
}

$stmtUmkm = $pdo->query($sqlUmkm);
$daftarUmkm = $stmtUmkm->fetchAll(PDO::FETCH_ASSOC);

$folderFotoKuliner = '../data_image/fp_kuliner/';
$folderFotoUmkm = '../data_image/fp_umkm/';
$folderFotoKategori = '../data_image/fp_kategori/';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>KULINERIA | Beranda</title>

  <link rel="stylesheet" href="../assets/css/adminlte.css">

  <style>
    nav {
      background-color: #512D1B;
    }

    a {
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #F8F2E8;
    }

    .nav-link {
      color: #F8F2E8 !important;
    }

    .nav-link:hover {
      color: #B77A43 !important;
    }

    .nav-link:active {
      color: #B77A43 !important;
    }

    .navbar-brand {
      font-size:23px;
      font-weight:800;
      color:#fff;
      text-decoration:none;
      letter-spacing:1px;
    }

    .navbar-brand:visited {
      color: #F8F2E8 !important;
    }

    .navbar-brand:hover {
      color: #B77A43 !important;
    }

    .navbar-brand:active {
      color: #B77A43 !important;
    }

    nav img {
      height: 40px;
      width: auto;
      margin-left: 10px;
    }

    .navbar-nav {
      display: flex;
      flex-direction: row;
      gap: 30px;
      margin-left: auto;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(
        90deg,
        rgba(248,242,232,.97) 0%,
        rgba(248,242,232,.82) 37%,
        rgba(81,45,27,.08) 78%
      );
      z-index: 1;
    }

    .carousel-item img {
      width: 100%;
      height: 400px;
      object-fit: cover;
    }

    html, body {
      min-height: 100%;
      margin: 0;
    }

    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .carousel-control-prev,
    .carousel-control-next {
      width: 45px;
      height: 45px;
      background-color: rgba(81, 45, 27, 0.85);
      border-radius: 50%;
      top: 50%;
      transform: translateY(-50%);
      opacity: 1;
      margin: 0 25px;
      transition: all 0.3s ease;
    }

    .carousel-control-prev:hover,
    .carousel-control-next:hover {
      background-color: #B77A43;
      transform: translateY(-50%) scale(1.1);
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      width: 20px;
      height: 20px;
      background-size: 100% 100%;
    }

    .carousel-item img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      object-position: center;
    }

    .btn-cari {
      background-color: #512D1B;
      color: #F8F2E8;
      border: none;
      transition: 0.3s;
    }

    .btn-cari:hover {
      background-color: #B77A43;
      color: #FFFFFF;
    }

    .footer-selat {
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #F8F2E8;
    }

    ul {
      list-style: none;
    }

    .search {
      background-color: #F8F2E8;
      padding: 10px 0;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 5px;
      margin-bottom: 30px;
    }

    .kategori-kuliner h2 {
      font-size: 24px;
      font-weight: bold;
      color: #512D1B;
      margin-top: 5px;
    }

    .kategori-card {
      position: relative;
      border-radius: 12px;
      margin-bottom: 30px;
      margin-top: 10px;
    }

    .kategori-card h5 {
      position: absolute;
      bottom: 10px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #F8F2E8;
      color: #512D1B;
      padding: 7px 25px;
      border-radius: 20px;
      font-size: 14px;
    }

    .kategori-card img {
      width: 100%;
      height: 190px;
      object-fit: cover;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
      transition: 0.3s ease;
    }

    .carousel {
      margin-bottom: 30px;
    }

    .carousel-caption {
      position: absolute;
      z-index: 2;
      top: 50%;
      left: 12%;
      right: auto;
      bottom: auto;
      transform: translateY(-50%);
      width: 40%;
      text-align: left;
      color: #512D1B;
    }

    .carousel-caption h1 {
      font-size: 40px;
      font-weight: bold;
      color: #512D1B;
    }

    .carousel-caption p {
      font-size: 16px;
      color: #512D1B;
      margin-bottom: 20px;
    }

    .btn-jelajahi {
      background-color: #B77A43;
      color: #FFFFFF;
      border-radius: 20px;
      padding: 10px 22px;
      text-decoration: none;
    }

    .btn-jelajahi:hover {
      background-color: #512D1B;
      color: #FFFFFF;
    }

    .label-kuliner {
      display: inline-block;
      background-color: #B77A43;
      color: white;
      padding: 5px 15px;
      border-radius: 15px;
      font-size: 13px;
    }

    .kategori-badge {
      display: inline-block;
      margin: 2px 3px 5px 0;
      padding: 5px 10px;
      font-size: 11px;
      border-radius: 15px;
      background-color: #B77A43;
      color: #FFFFFF;
    }

    .kuliner-pilihan {
      background-color: #F3E3CF;
      padding: 30px 0;
      margin-top: 30px;
    }

    .kuliner-pilihan h2 {
      font-size: 24px;
      font-weight: bold;
      color: #512D1B;
      margin-top: 5px;
    }

    .btn-detail {
      background-color: #512D1B;
      color: white;
      padding: 8px 15px;
      text-decoration: none;
      border-radius: 5px;
    }

    .kuliner-card {
      background-color: #F8F2E8;
      border-radius: 15px;
      padding: 10px;
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 30px;
      box-shadow: 0 3px 10px rgba(81, 45, 27, 0.15);
    }

    .kuliner-card img {
      width: 100%;
      height: 190px;
      object-fit: cover;
      border-radius: 12px;
    }

    .footer {
      background-color: #512D1B;
      color: #F8F2E8;
      padding: 40px 0;
    }

    .footer h5 {
      color: #B77A43;
      margin-bottom: 15px;
    }

    .footer ul {
      list-style: none;
      padding: 0;
    }

    .footer ul li {
      margin-bottom: 10px;
    }

    .footer a {
      color: #F8F2E8;
      text-decoration: none;
    }

    .footer a:hover {
      color: #B77A43;
    }

    .footer img {
      height: 40px;
      width: auto;
    }

    .label-umkm {
      display: inline-block;
      background-color: #B77A43;
      color: white;
      padding: 5px 15px;
      border-radius: 15px;
      font-size: 13px;
      margin-top: 30px;
    }

    .umkm-unggulan h2 {
      font-size: 24px;
      font-weight: bold;
      color: #512D1B;
      margin-top: 5px;
    }

    .umkm-card {
      background-color: #F8F2E8;
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 25px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }

    .umkm-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 12px;
    }

    .umkm-card h5 {
      margin-top: 15px;
      font-size: 20px;
    }

    .umkm-lokasi {
      color: #777;
      font-size: 14px;
      margin-top: 5px;
    }

    .umkm-deskripsi {
      color: #666;
      font-size: 14px;
      line-height: 1;
    }

    .btn-pumkm {
      display: inline-block;
      background-color: #512D1B;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      margin-top: 10px;
    }

    .btn-pumkm:hover {
      background-color: #B77A43;
      color: white;
    }

    .navbar {
      min-height: 68px;
      padding: 10px 5%;
      box-shadow: 0 3px 12px rgba(0,0,0,.12);
    }

    .navbar-brand img {
      max-width: 155px;
      object-fit: contain;
    }

    .navbar-nav .nav-link {
      padding: 10px 14px !important;
      border-radius: 20px;
      transition: .25s ease;
    }

    .carousel {
      margin-bottom: 0;
      position: relative;
      overflow: hidden;
    }

    .carousel-item img {
      height: 470px;
      filter: brightness(.88);
    }

    .carousel-caption {
      left: 10%;
      width: 48%;
    }

    .carousel-caption h1 {
      font-size: clamp(30px, 4vw, 48px);
      line-height: 1.15;
      margin-bottom: 15px;
    }

    .carousel-caption p {
      max-width: 470px;
      line-height: 1.7;
    }

    .btn-jelajahi {
      display: inline-block;
      font-weight: 600;
      box-shadow: 0 5px 14px rgba(81,45,27,.18);
      transition: .25s ease;
    }

    .btn-jelajahi:hover {
      transform: translateY(-2px);
    }

    .search {
      margin: 0;
      padding: 22px 15px;
      background: #F8F2E8;
    }

    .search .form-control {
      max-width: 520px;
      height: 46px;
      border: 1px solid #ddc8b3;
      border-radius: 24px;
      padding-left: 18px;
      background: #fff;
    }

    .search .form-control:focus {
      border-color: #B77A43;
      box-shadow: 0 0 0 3px rgba(183,122,67,.15);
    }

    .btn-cari {
      height: 46px;
      padding: 0 24px;
      border-radius: 24px;
      font-weight: 600;
    }

    .kategori-kuliner {
      padding: 42px 0 24px;
      background: #fff;
    }

    .kategori-kuliner h2,
    .kuliner-pilihan h2,
    .umkm-unggulan h2 {
      font-size: 27px;
      margin: 10px 0 22px;
    }

    .kategori-card {
      overflow: hidden;
      margin: 10px 0 22px;
      border-radius: 16px;
      box-shadow: 0 5px 16px rgba(81,45,27,.12);
    }

    .kategori-card a {
      display: block;
      overflow: hidden;
    }

    .kategori-card img {
      display: block;
      height: 210px;
      border-radius: 16px;
      box-shadow: none;
      transition: transform .35s ease;
    }

    .kategori-card:hover img {
      transform: scale(1.06);
    }

    .kategori-card h5 {
      bottom: 14px;
      margin: 0;
      min-width: 145px;
      text-align: center;
      font-weight: 700;
      box-shadow: 0 3px 12px rgba(0,0,0,.12);
    }

    .kuliner-pilihan {
      padding: 48px 0 28px;
      margin-top: 0;
      background: #F3E3CF;
    }

    .kuliner-card {
      height: calc(100% - 25px);
      min-height: 215px;
      padding: 12px;
      align-items: stretch;
      gap: 17px;
      border: 1px solid rgba(81,45,27,.06);
      box-shadow: 0 5px 16px rgba(81,45,27,.10);
      transition: transform .25s ease, box-shadow .25s ease;
    }

    .kuliner-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 22px rgba(81,45,27,.16);
    }

    .kuliner-card img {
      width: 43%;
      min-width: 43%;
      height: 190px;
      border-radius: 11px;
    }

    .info-kuliner {
      flex: 1;
      min-width: 0;
      padding: 7px 5px 7px 0;
    }

    .info-kuliner .label-kuliner {
      padding: 4px 11px;
      font-size: 11px;
    }

    .badge-populer {
      display: inline-block;
      background-color: #B77A43;
      color: #fff;
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .3px;
      margin-bottom: 7px;
    }

    .info-kuliner h5 {
      color: #512D1B;
      font-size: 19px;
      font-weight: 700;
      margin: 10px 0 7px;
    }

    .info-kuliner p {
      color: #75665b;
      font-size: 13px;
      line-height: 1.5;
      margin-bottom: 8px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .info-kuliner small {
      display: block;
      color: #88786c;
      margin: 7px 0 13px;
    }

    .info-kuliner p strong {
      color: #512D1B;
      font-size: 15px;
    }

    .btn-detail {
      display: inline-block;
      font-size: 13px;
      font-weight: 600;
      padding: 8px 15px;
      transition: .2s ease;
    }

    .btn-detail:hover {
      color: #fff;
      background: #B77A43;
      text-decoration: none;
    }

    .umkm-unggulan {
      padding: 42px 0 30px;
      background: #fff;
    }

    .umkm-unggulan > .container > p {
      color: #75665b;
      margin-top: -12px;
      margin-bottom: 25px;
    }

    .umkm-card {
      height: calc(100% - 25px);
      padding: 14px;
      border: 1px solid rgba(81,45,27,.07);
      box-shadow: 0 5px 16px rgba(81,45,27,.09);
      transition: transform .25s ease, box-shadow .25s ease;
    }

    .umkm-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 22px rgba(81,45,27,.14);
    }

    .umkm-card img {
      height: 195px;
    }

    .umkm-card h5 {
      color: #512D1B;
      font-weight: 700;
      margin: 14px 0 6px;
    }

    .umkm-deskripsi {
      line-height: 1.5;
      min-height: 42px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .btn-pumkm {
      font-size: 14px;
      font-weight: 600;
      transition: .2s ease;
    }

    .btn-pumkm:hover {
      background: #B77A43;
      color: #fff;
      text-decoration: none;
    }

    .footer {
      margin-top: auto;
    }

    .footer-brand {
      font-size:23px;
      font-weight:800;
      color:#fff;
      text-decoration:none;
      letter-spacing:1px;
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

      .carousel-item img {
        height: 340px;
      }

      .carousel-caption {
        left: 9%;
        width: 72%;
      }

      .carousel-caption h1 {
        font-size: 30px;
      }

      .carousel-caption p {
        font-size: 13px;
      }

      .carousel-control-prev,
      .carousel-control-next {
        width: 34px;
        height: 34px;
        margin: 0 8px;
      }

      .kategori-card img {
        height: 180px;
      }

      .kuliner-card {
        min-height: 0;
      }

      .kuliner-card img {
        width: 40%;
        min-width: 40%;
        height: 175px;
      }
    }

    @media (max-width: 480px) {
      .navbar-brand img {
        max-width: 105px;
        height: auto;
      }

      .navbar-nav .nav-link {
        font-size: 11px;
        padding: 7px 5px !important;
      }

      .carousel-item img {
        height: 300px;
      }

      .carousel-caption {
        width: 76%;
      }

      .carousel-caption h1 {
        font-size: 25px;
      }

      .carousel-caption p {
        font-size: 12px;
        line-height: 1.5;
      }

      .kuliner-card {
        display: block;
      }

      .kuliner-card img {
        width: 100%;
        height: 190px;
      }

      .info-kuliner {
        padding: 12px 5px 5px;
      }
    }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-sm">
  <a class="navbar-brand" href="#">
    KULINERIA
  </a>

  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" href="#"><strong>Beranda</strong></a>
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

    <li class="nav-item">
      <?php if (isset($_SESSION['konsumen'])): ?>
        <a class="nav-link" href="../logout.php">
          <strong>Sign Out</strong>
        </a>
      <?php else: ?>
        <a class="nav-link" href="../login.php">
          <strong>Login</strong>
        </a>
      <?php endif; ?>
    </li>
  </ul>
</nav>

<div id="demo" class="carousel slide"
     data-ride="carousel"
     data-interval="5000"
     data-pause="hover">

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../assets/img/cr2.jpg">

      <div class="overlay">
        <div class="carousel-caption">
          <h1>
            Telusuri<br>
            Ragam Kuliner Nusantara
          </h1>

          <p>
            Temukan kekayaan kuliner daerah dan<br>
            kenali produk UMKM lokal dari berbagai penjuru Indonesia.
          </p>

          <a href="jelajahi-daerah.php" class="btn btn-jelajahi">
            Jelajahi Daerah
          </a>
        </div>
      </div>
    </div>

    <div class="carousel-item">
      <img src="../assets/img/crs02.jpg">
    </div>

    <div class="carousel-item">
      <img src="../assets/img/crs03.jpg">
    </div>
  </div>

  <a class="carousel-control-prev" href="#demo" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>

  <a class="carousel-control-next" href="#demo" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>
</div>

<table style="width: 100%;">
  <tr>
    <td colspan="2">
      <form method="get" action="index.php" class="search">
        <input type="text"
               name="cari"
               class="form-control"
               style="width: 250px;"
               placeholder="Cari Makanan"
               value="<?= e($cari) ?>">

        <input type="submit"
               name="tcari"
               value="Cari"
               class="btn btn-cari">
      </form>
    </td>
  </tr>
</table>

<div class="kategori-kuliner">
  <div class="container">
    <span class="label-kuliner">Kategori</span>
    <h2>Jelajahi Berdasarkan Kategori</h2>

    <div class="row">
      <div class="col-md-4">
        <div class="kategori-card">
          <a href="kategori.php?id_kategori=1">
            <img src="../assets/img/makananberat.jpg">
          </a>
          <h5>Makanan Berat</h5>
        </div>
      </div>

      <div class="col-md-4">
        <div class="kategori-card">
          <a href="kategori.php?id_kategori=2">
            <img src="../assets/img/camilan.jpg">
          </a>
          <h5>Makanan Ringan</h5>
        </div>
      </div>

      <div class="col-md-4">
        <div class="kategori-card">
          <a href="kategori.php?id_kategori=3">
            <img src="../assets/img/minuman.jpg">
          </a>
          <h5>Minuman</h5>
        </div>
      </div>

      <div class="col-md-4">
        <div class="kategori-card">
          <a href="kategori.php?id_kategori=4">
            <img src="../assets/img/kueroti.jpg">
          </a>
          <h5>Kue dan Roti</h5>
        </div>
      </div>

      <div class="col-md-4">
        <div class="kategori-card">
          <a href="kategori.php?id_kategori=5">
            <img src="../assets/img/mtradisi.jpg">
          </a>
          <h5>Makanan Tradisional</h5>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="kuliner-pilihan" id="kuliner">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
      <div>
        <span class="label-kuliner">Kuliner Pilihan</span>
        <h2>Kenali Kuliner Daerah</h2>
      </div>

      <?php if ($cari === '' && $idKategori === '' && !$lihatSemua): ?>
        <a href="index.php?semua=1#kuliner" class="btn-detail">Lihat Semua</a>
      <?php elseif ($lihatSemua): ?>
        <a href="index.php#kuliner" class="btn-detail">2 Kuliner Terpopuler</a>
      <?php endif; ?>
    </div>

    <?php if ($idKategori !== '' || $cari !== ''): ?>
      <p>
        Hasil penelusuran kuliner.
        <a href="index.php" style="color:#512D1B;text-decoration:underline;">
          Tampilkan semua
        </a>
      </p>
    <?php elseif ($lihatSemua): ?>
      <p>Dua kuliner terpopuler berada di urutan paling atas, diikuti seluruh kuliner lainnya.</p>
    <?php else: ?>
      <p>Menampilkan 2 kuliner dengan rata-rata rating tertinggi.</p>
    <?php endif; ?>

    <div class="row">
      <?php if (!empty($daftarKuliner)): ?>

        <?php foreach ($daftarKuliner as $indexKuliner => $item): ?>

          <div class="col-md-6">
            <div class="kuliner-card">

              <?php
                $fotoKuliner = $folderFotoKuliner . ($item['foto_kuliner'] ?? '');

                if (
                    !empty($item['foto_kuliner']) &&
                    file_exists(__DIR__ . '/../data_image/fp_kuliner/' . $item['foto_kuliner'])
                ):
              ?>
                <img src="<?= e($fotoKuliner) ?>" alt="<?= e($item['nama_kuliner']) ?>">
              <?php else: ?>
                <img src="../assets/img/bakso.jpg" alt="<?= e($item['nama_kuliner']) ?>">
              <?php endif; ?>

              <div class="info-kuliner">

                <?php if (
                    $cari === '' &&
                    $idKategori === '' &&
                    isset($item['rata_rating']) &&
                    (!$lihatSemua || $indexKuliner < 2)
                ): ?>
                  <span class="badge-populer">★ KULINER TERPOPULER</span><br>
                <?php endif; ?>

                <?php
                  if (!empty($item['daftar_kategori'])):
                    $daftarKategori = explode('|||', $item['daftar_kategori']);

                    foreach ($daftarKategori as $namaKategori):
                ?>
                      <span class="label-kuliner kategori-badge">
                        <?= e($namaKategori) ?>
                      </span>
                <?php
                    endforeach;
                  else:
                ?>
                    <span class="label-kuliner">Kuliner</span>
                <?php endif; ?>

                <h5><?= e($item['nama_kuliner']) ?></h5>

                <?php if (isset($item['rata_rating'])): ?>
                  <small style="color:#B77A43;font-weight:600;">
                    ★ <?= number_format((float)$item['rata_rating'], 1) ?>/5
                  </small>
                <?php endif; ?>

                <p><?= e($item['deskripsi'] ?? '') ?></p>

                <?php if ($item['harga'] !== null && $item['harga'] !== ''): ?>
                  <p>
                    <strong>
                      Rp <?= number_format((float)$item['harga'], 0, ',', '.') ?>
                    </strong>
                  </p>
                <?php endif; ?>

                <small>UMKM: <?= e($item['nama_umkm']) ?></small><br>

                <a href="detail-kuliner.php?id=<?= e($item['id_kuliner']) ?>"
                   class="btn-detail">
                  Lihat Detail
                </a>

              </div>
            </div>
          </div>

        <?php endforeach; ?>

      <?php else: ?>

        <div class="col-12">
          <p>Belum ada kuliner yang dipublikasikan atau tidak ada hasil yang sesuai.</p>
        </div>

      <?php endif; ?>
    </div>
  </div>
</div>

<div class="umkm-unggulan" id="umkm">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
      <div>
        <span class="label-umkm">UMKM Unggulan</span>
        <h2>Dukung Usaha Lokal Nusantara</h2>
        <p>Kenali pelaku usaha lokal dan temukan produk kuliner khas dari berbagai daerah.</p>
      </div>

      <?php if (!$lihatSemuaUmkm): ?>
        <a href="index.php?semua_umkm=1#umkm" class="btn-detail">Lihat Semua</a>
      <?php else: ?>
        <a href="index.php#umkm" class="btn-detail">Tampilkan Lebih Sedikit</a>
      <?php endif; ?>
    </div>

    <div class="row">
      <?php if (!empty($daftarUmkm)): ?>

        <?php foreach ($daftarUmkm as $usaha): ?>

          <div class="col-md-4">
            <div class="umkm-card">

              <?php
                $fotoUmkm = $folderFotoUmkm . ($usaha['foto_umkm'] ?? '');

                if (
                    !empty($usaha['foto_umkm']) &&
                    file_exists(__DIR__ . '/../data_image/fp_umkm/' . $usaha['foto_umkm'])
                ):
              ?>
                <img src="<?= e($fotoUmkm) ?>" alt="<?= e($usaha['nama_umkm']) ?>">
              <?php else: ?>
                <img src="../assets/img/bakso.jpg" alt="<?= e($usaha['nama_umkm']) ?>">
              <?php endif; ?>

              <h5><?= e($usaha['nama_umkm']) ?></h5>

              <p class="umkm-lokasi">
                <?= e($usaha['kecamatan']) ?>,
                <?= e($usaha['kabupaten']) ?>,
                <?= e($usaha['provinsi']) ?>
              </p>

              <p class="umkm-deskripsi">
                <?= e($usaha['deskripsi'] ?? '') ?>
              </p>

              <a href="detail-pumkm.php?id=<?= e($usaha['id_umkm']) ?>"
                 class="btn-pumkm">
                Lihat Profil
              </a>

            </div>
          </div>

        <?php endforeach; ?>

      <?php else: ?>

        <div class="col-12">
          <p>Belum ada profil UMKM yang tersedia.</p>
        </div>

      <?php endif; ?>
    </div>
  </div>
</div>

<div class="footer">
  <div class="container">
    <div class="row">

      <div class="col-md-4 footer-info">
        <span class="footer-brand">KULINERIA</span>
        <div class="footer-line"></div>
        <p>Dengan Rasa Menyatukan Semua</p>
      </div>

      <div class="col-md-3 offset-md-1 footer-menu">
        <h5>Menu Navigasi</h5>
        <div class="footer-line"></div>

        <ul>
          <li><a href="#">Beranda</a></li>
          <li><a href="jelajahi-daerah.php">Jelajahi Daerah</a></li>
          <li><a href="Informasi.php">Informasi</a></li>
          <li><a href="Tentang.php">Tentang</a></li>
        </ul>
      </div>

      <div class="col-md-3 offset-md-1 footer-contact">
        <h5>Hubungi Kami</h5>
        <div class="footer-line"></div>

        <ul>
          <li>
            <p>
              <strong>Contact Person:</strong><br>
              082260183848
            </p>
          </li>

          <li>
            <p>
              <strong>E-Mail:</strong><br>
              galihasidik286@gmail.com
            </p>
          </li>

          <li>
            <p>
              <strong>Alamat:</strong><br>
              Kampus 2 UIN Prof. K.H. Saifuddin Zuhri Purwokerto
            </p>
          </li>
        </ul>
      </div>

    </div>

    <div class="footer-bottom">
      <p>© 2026 KULINERIA. Semua Hak Dilindungi.</p>
      <span>Menjelajahi Cita Rasa Nusantara</span>
    </div>

  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.min.js"></script>

</body>
</html>
