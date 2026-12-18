<?php
error_reporting(0);
session_start();

if(!isset($_SESSION['konsumen'])){
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();
$pdo = $db->getConnection();

function e($nilai){
    return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
}

$idKategori = filter_input(INPUT_GET, 'id_kategori', FILTER_VALIDATE_INT);

if(!$idKategori){
    header("location: index.php");
    exit;
}

$stmtKategori = $pdo->prepare("SELECT * FROM kategori WHERE id_kategori = :id LIMIT 1");
$stmtKategori->execute(['id' => $idKategori]);
$kategori = $stmtKategori->fetch(PDO::FETCH_ASSOC);

if(!$kategori){
    header("location: index.php");
    exit;
}

$sql = "SELECT k.*, g.nama_kategori, u.nama_umkm, u.kecamatan, u.kabupaten, u.provinsi
        FROM kuliner k
        INNER JOIN kategori g ON k.id_kategori = g.id_kategori
        INNER JOIN umkm u ON k.id_umkm = u.id_umkm
        WHERE k.id_kategori = :id_kategori
          AND k.status = 'publikasi'
        ORDER BY k.id_kuliner DESC";
$stmtKuliner = $pdo->prepare($sql);
$stmtKuliner->execute(['id_kategori' => $idKategori]);
$daftarKuliner = $stmtKuliner->fetchAll(PDO::FETCH_ASSOC);

$folderFotoKuliner = '../data_image/fp_kuliner/';
$folderFotoKategori = '../data_image/fp_kategori/';

$fotoKategori = $folderFotoKategori . ($kategori['foto_kategori'] ?? '');
$adaFotoKategori = !empty($kategori['foto_kategori']) &&
    file_exists(__DIR__ . '/../data_image/fp_kategori/' . $kategori['foto_kategori']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KULINERIA | <?= e($kategori['nama_kategori']) ?></title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #F8F2E8;
            color: #512D1B;
            font-family: Arial, sans-serif;
        }
        nav {
            background: #512D1B;
            padding: 10px 18px;
        }
        nav img {
            height: 40px;
            width: auto;
        }
        .navbar-nav {
            display: flex;
            flex-direction: row;
            gap: 30px;
            margin-left: auto;
        }
        .nav-link { color: #F8F2E8 !important; }
        .nav-link:hover { color: #B77A43 !important; }
        .page-heading {
            padding: 42px 0 30px;
            background: #F3E3CF;
            text-align: center;
        }
        .page-heading img {
            width: 100%;
            max-width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 14px;
            margin-bottom: 15px;
        }
        .page-heading h1 {
            font-size: 32px;
            font-weight: 700;
            margin: 5px 0 8px;
        }
        .page-heading p { margin: 0; color: #705442; }
        .btn-kembali {
            display: inline-block;
            margin-top: 18px;
            padding: 9px 18px;
            background: #512D1B;
            color: #fff;
            border-radius: 7px;
            text-decoration: none;
        }
        .btn-kembali:hover { background: #B77A43; color: #fff; }
        .daftar-kuliner { padding: 35px 0 50px; flex: 1; }
        .judul-section {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 22px;
        }
        .produk-card {
            height: 100%;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(81,45,27,.10);
            transition: .25s ease;
            margin-bottom: 25px;
        }
        .produk-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 18px rgba(81,45,27,.16);
        }
        .produk-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            display: block;
        }
        .produk-info { padding: 17px; }
        .produk-info h5 {
            font-size: 19px;
            font-weight: bold;
            margin: 10px 0;
        }
        .produk-info p {
            color: #6d625b;
            font-size: 14px;
            line-height: 1.5;
        }
        .tag-kategori {
            display: inline-block;
            background: #F3E3CF;
            color: #512D1B;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 12px;
        }
        .harga {
            color: #512D1B !important;
            font-weight: bold;
            font-size: 16px !important;
        }
        .lokasi { font-size: 13px !important; }
        .btn-detail {
            display: inline-block;
            background: #512D1B;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }
        .btn-detail:hover { background: #B77A43; color: white; }
        .kosong {
            background: white;
            border-radius: 12px;
            padding: 35px 20px;
            text-align: center;
            color: #705442;
        }
        .footer {
            background: #512D1B;
            color: #F8F2E8;
            padding: 30px 0;
            margin-top: auto;
        }
        .footer img { height: 40px; width: auto; }
        .footer a { color: #F8F2E8; text-decoration: none; }
        .footer a:hover { color: #B77A43; }
        @media (max-width: 576px) {
            .navbar-nav { gap: 8px; }
            .nav-link { font-size: 13px; }
            .page-heading h1 { font-size: 25px; }
            .produk-card img { height: 190px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-sm">
    <a class="navbar-brand" href="index.php">
        <img src="../assets/img/logo.png" alt="Logo KULINERIA">
    </a>
    <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.php"><strong>Beranda</strong></a></li>
        <li class="nav-item"><a class="nav-link" href="tentang.php"><strong>Tentang</strong></a></li>
        <li class="nav-item"><a class="nav-link" href="informasi.php"><strong>Informasi</strong></a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php"><strong>Profile</strong></a></li>
    </ul>
</nav>

<section class="page-heading">
    <div class="container">
        <?php if($adaFotoKategori): ?>
            <img src="<?= e($fotoKategori) ?>" alt="<?= e($kategori['nama_kategori']) ?>">
        <?php endif; ?>
        <h1><?= e($kategori['nama_kategori']) ?></h1>
        <p>Jelajahi berbagai pilihan kuliner dalam kategori <?= e($kategori['nama_kategori']) ?>.</p>
        <a href="index.php" class="btn-kembali">← Kembali ke Beranda</a>
    </div>
</section>

<main class="daftar-kuliner">
    <div class="container">
        <h2 class="judul-section">Kuliner <?= e($kategori['nama_kategori']) ?></h2>

        <div class="row">
            <?php if(!empty($daftarKuliner)): ?>
                <?php foreach($daftarKuliner as $item): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="produk-card">
                            <?php
                            $fotoKuliner = $folderFotoKuliner . ($item['foto_kuliner'] ?? '');
                            $adaFotoKuliner = !empty($item['foto_kuliner']) &&
                                file_exists(__DIR__ . '/../data_image/fp_kuliner/' . $item['foto_kuliner']);
                            ?>
                            <?php if($adaFotoKuliner): ?>
                                <img src="<?= e($fotoKuliner) ?>" alt="<?= e($item['nama_kuliner']) ?>">
                            <?php else: ?>
                                <img src="../assets/img/bakso.jpg" alt="<?= e($item['nama_kuliner']) ?>">
                            <?php endif; ?>

                            <div class="produk-info">
                                <span class="tag-kategori"><?= e($item['nama_kategori']) ?></span>
                                <h5><?= e($item['nama_kuliner']) ?></h5>
                                <p><?= nl2br(e($item['deskripsi'] ?? 'Belum ada deskripsi.')) ?></p>

                                <?php if($item['harga'] !== null && $item['harga'] !== ''): ?>
                                    <p class="harga">Rp <?= number_format((float)$item['harga'], 0, ',', '.') ?></p>
                                <?php endif; ?>

                                <p class="lokasi">
                                    <strong>UMKM:</strong> <?= e($item['nama_umkm']) ?><br>
                                    <?= e($item['kecamatan']) ?>, <?= e($item['kabupaten']) ?>
                                </p>
                                <a href="detail-kuliner.php?id=<?= e($item['id_kuliner']) ?>" class="btn-detail">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="kosong">
                        <h5>Belum ada kuliner di kategori ini.</h5>
                        <p>Silakan kunjungi kembali nanti. Penjual mungkin belum mengunggah kuliner untuk kategori ini.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <img src="../assets/img/logo.png" alt="Logo KULINERIA">
                <p class="mt-2">Dengan Rasa Menyatukan Nusantara</p>
            </div>
            <div class="col-md-3">
                <p><a href="index.php">Beranda</a></p>
                <p><a href="informasi.php">Informasi</a></p>
                <p><a href="tentang.php">Tentang</a></p>
            </div>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.min.js"></script>
</body>
</html>
