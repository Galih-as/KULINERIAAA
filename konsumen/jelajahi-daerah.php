<?php
error_reporting(0);
session_start();

if (!isset($_SESSION['konsumen'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();
$pdo = $db->getConnection();

function e($nilai) {
    return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
}

$stmtProvinsi = $pdo->query("SELECT DISTINCT provinsi FROM umkm WHERE provinsi IS NOT NULL AND provinsi <> '' ORDER BY provinsi ASC");
$daftarProvinsi = $stmtProvinsi->fetchAll(PDO::FETCH_COLUMN);

$provinsi = trim($_GET['provinsi'] ?? '');
$kabupaten = trim($_GET['kabupaten'] ?? '');
$kecamatan = trim($_GET['kecamatan'] ?? '');

if ($provinsi !== '' && !in_array($provinsi, $daftarProvinsi, true)) {
    $provinsi = '';
    $kabupaten = '';
    $kecamatan = '';
}

$daftarKabupaten = [];
if ($provinsi !== '') {
    $stmtKabupaten = $pdo->prepare("SELECT DISTINCT kabupaten FROM umkm WHERE provinsi = :provinsi AND kabupaten IS NOT NULL AND kabupaten <> '' ORDER BY kabupaten ASC");
    $stmtKabupaten->execute(['provinsi' => $provinsi]);
    $daftarKabupaten = $stmtKabupaten->fetchAll(PDO::FETCH_COLUMN);
}

if ($kabupaten !== '' && !in_array($kabupaten, $daftarKabupaten, true)) {
    $kabupaten = '';
    $kecamatan = '';
}

$daftarKecamatan = [];
if ($provinsi !== '' && $kabupaten !== '') {
    $stmtKecamatan = $pdo->prepare("SELECT DISTINCT kecamatan FROM umkm WHERE provinsi = :provinsi AND kabupaten = :kabupaten AND kecamatan IS NOT NULL AND kecamatan <> '' ORDER BY kecamatan ASC");
    $stmtKecamatan->execute([
        'provinsi' => $provinsi,
        'kabupaten' => $kabupaten
    ]);
    $daftarKecamatan = $stmtKecamatan->fetchAll(PDO::FETCH_COLUMN);
}

if ($kecamatan !== '' && !in_array($kecamatan, $daftarKecamatan, true)) {
    $kecamatan = '';
}

$sqlKuliner = "SELECT k.*, u.nama_umkm, u.kecamatan, u.kabupaten, u.provinsi, g.nama_kategori
               FROM kuliner k
               INNER JOIN umkm u ON k.id_umkm = u.id_umkm
               LEFT JOIN kategori g ON k.id_kategori = g.id_kategori
               WHERE k.status = 'publikasi'";

$params = [];

if ($provinsi !== '') {
    $sqlKuliner .= " AND u.provinsi = :provinsi";
    $params['provinsi'] = $provinsi;
}

if ($kabupaten !== '') {
    $sqlKuliner .= " AND u.kabupaten = :kabupaten";
    $params['kabupaten'] = $kabupaten;
}

if ($kecamatan !== '') {
    $sqlKuliner .= " AND u.kecamatan = :kecamatan";
    $params['kecamatan'] = $kecamatan;
}

$sqlKuliner .= " ORDER BY k.id_kuliner DESC";

$stmtKuliner = $pdo->prepare($sqlKuliner);
$stmtKuliner->execute($params);
$hasilKuliner = $stmtKuliner->fetchAll(PDO::FETCH_ASSOC);

$folderFotoKuliner = '../data_image/fp_kuliner/';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>KULINERIA | Jelajahi Daerah</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root {
            --cokelat: #512D1B;
            --karamel: #B77A43;
            --ivory: #F8F2E8;
            --krem: #F3E3CF;
        }

        body {
            margin: 0;
            background: #fff;
            color: #49372c;
            font-family: Arial, sans-serif;
        }

        nav {
            background-color: var(--cokelat);
        }

        .navbar {
            min-height: 68px;
            padding: 10px 5%;
            box-shadow: 0 3px 12px rgba(0,0,0,.12);
        }

        .navbar-brand {
            font-size: 23px;
            font-weight: 800;
            color: var(--ivory) !important;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .navbar-brand:hover,
        .navbar-brand:active {
            color: var(--karamel) !important;
        }

        .navbar-nav {
            display: flex;
            flex-direction: row;
            gap: 30px;
            margin-left: auto;
        }

        .navbar-nav .nav-link {
            color: var(--ivory) !important;
            padding: 10px 14px !important;
            border-radius: 20px;
            transition: .25s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link:active {
            color: var(--karamel) !important;
        }

        .hero-daerah {
            background: linear-gradient(120deg,rgba(81,45,27,.96),rgba(81,45,27,.78)),url('../assets/img/nasgor.jpg') center/cover;
            padding: 65px 20px;
            text-align: center;
            color: #fff;
        }

        .hero-daerah h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .hero-daerah p {
            max-width: 680px;
            margin: 0 auto;
            color: #f8eee3;
            line-height: 1.7;
        }

        .pilih-daerah {
            max-width: 1050px;
            margin: -35px auto 45px;
            padding: 28px;
            background: var(--ivory);
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(81,45,27,.13);
            position: relative;
        }

        .pilih-daerah h2 {
            font-size: 22px;
            color: var(--cokelat);
            font-weight: 800;
            margin: 0 0 7px;
        }

        .pilih-daerah .pengantar {
            color: #806f63;
            margin-bottom: 22px;
        }

        .form-label {
            font-weight: 700;
            color: var(--cokelat);
        }

        .form-select {
            width: 100%;
            height: 46px;
            border: 1px solid #d9c5b2;
            border-radius: 9px;
            background-color: #fff;
            padding: 8px;
        }

        .form-select:focus {
            border-color: var(--karamel);
            box-shadow: 0 0 0 .2rem rgba(183,122,67,.15);
        }

        .btn-daerah {
            background: var(--cokelat);
            color: #fff;
            border: 0;
            border-radius: 9px;
            padding: 11px 22px;
            font-weight: 700;
        }

        .btn-daerah:hover {
            background: var(--karamel);
            color: #fff;
        }

        .btn-reset {
            display: inline-block;
            color: var(--cokelat);
            font-weight: 600;
            text-decoration: none;
            margin-left: 12px;
        }

        .hasil-daerah {
            max-width: 1150px;
            margin: 0 auto 55px;
            padding: 0 18px;
        }

        .hasil-daerah h2 {
            color: var(--cokelat);
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .lokasi-terpilih {
            color: #806f63;
            margin-bottom: 25px;
        }

        .kartu-kuliner {
            height: 100%;
            background: #fff;
            border: 1px solid #eee3d9;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(81,45,27,.08);
            transition: .25s;
        }

        .kartu-kuliner:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(81,45,27,.14);
        }

        .kartu-kuliner img {
            width: 100%;
            height: 205px;
            object-fit: cover;
            display: block;
        }

        .isi-kartu {
            padding: 17px;
        }

        .kategori-kecil {
            display: inline-block;
            background: var(--krem);
            color: var(--cokelat);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .isi-kartu h3 {
            font-size: 19px;
            font-weight: 800;
            color: var(--cokelat);
            margin: 12px 0 7px;
        }

        .isi-kartu p {
            font-size: 14px;
            line-height: 1.55;
            color: #76665b;
            min-height: 42px;
        }

        .lokasi-kartu {
            font-size: 12px;
            color: #8b786b;
            margin-bottom: 15px;
        }

        .detail-kuliner {
            display: inline-block;
            background: var(--cokelat);
            color: #fff;
            text-decoration: none;
            border-radius: 7px;
            padding: 8px 13px;
            font-size: 13px;
            font-weight: 700;
        }

        .detail-kuliner:hover {
            background: var(--karamel);
            color: #fff;
        }

        .kosong {
            background: var(--ivory);
            border-radius: 12px;
            padding: 28px;
            text-align: center;
            color: #79695d;
        }

        .footer-daerah {
            background: var(--cokelat);
            color: var(--ivory);
            text-align: center;
            padding: 22px 12px;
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

            .pilih-daerah {
                margin: 20px 15px 35px;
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

<nav class="navbar navbar-expand-sm">
    <a class="navbar-brand" href="index.php">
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

<div class="hero-daerah">
    <h1>Jelajahi Kuliner Berdasarkan Daerah</h1>
    <p>
        Pilih wilayah yang ingin kamu kenali. Temukan informasi kuliner
        dari UMKM yang berada di provinsi, kabupaten, hingga kecamatan pilihanmu.
    </p>
</div>

<div class="pilih-daerah">
    <h2><i class="bi bi-geo-alt-fill me-2"></i>Pilih Lokasi</h2>
    <p class="pengantar">
        Telusuri kuliner mulai dari wilayah yang luas hingga daerah yang lebih spesifik.
    </p>

    <form method="get" action="jelajahi-daerah.php" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="provinsi" class="form-label">Provinsi</label>
            <select name="provinsi" id="provinsi" class="form-select" onchange="resetKabupaten(); this.form.submit();">
                <option value="">Semua Provinsi</option>
                <?php foreach ($daftarProvinsi as $namaProvinsi): ?>
                    <option value="<?= e($namaProvinsi) ?>" <?= $provinsi === $namaProvinsi ? 'selected' : '' ?>>
                        <?= e($namaProvinsi) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label for="kabupaten" class="form-label">Kabupaten/Kota</label>
            <select name="kabupaten" id="kabupaten" class="form-select" <?= $provinsi === '' ? 'disabled' : '' ?> onchange="resetKecamatan(); this.form.submit();">
                <option value="">Semua Kabupaten/Kota</option>
                <?php foreach ($daftarKabupaten as $namaKabupaten): ?>
                    <option value="<?= e($namaKabupaten) ?>" <?= $kabupaten === $namaKabupaten ? 'selected' : '' ?>>
                        <?= e($namaKabupaten) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label for="kecamatan" class="form-label">Kecamatan</label>
            <select name="kecamatan" id="kecamatan" class="form-select" <?= $kabupaten === '' ? 'disabled' : '' ?>>
                <option value="">Semua Kecamatan</option>
                <?php foreach ($daftarKecamatan as $namaKecamatan): ?>
                    <option value="<?= e($namaKecamatan) ?>" <?= $kecamatan === $namaKecamatan ? 'selected' : '' ?>>
                        <?= e($namaKecamatan) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-daerah">
                <i class="bi bi-search me-1"></i> Tampilkan Kuliner
            </button>
            <a href="jelajahi-daerah.php" class="btn-reset">Reset pilihan</a>
        </div>
    </form>
</div>

<div class="hasil-daerah">
    <h2>Hasil Jelajah Kuliner</h2>

    <p class="lokasi-terpilih">
        <?php if ($kecamatan !== ''): ?>
            Menampilkan kuliner dari <?= e($kecamatan) ?>, <?= e($kabupaten) ?>, <?= e($provinsi) ?>.
        <?php elseif ($kabupaten !== ''): ?>
            Menampilkan kuliner dari <?= e($kabupaten) ?>, <?= e($provinsi) ?>.
        <?php elseif ($provinsi !== ''): ?>
            Menampilkan kuliner dari Provinsi <?= e($provinsi) ?>.
        <?php else: ?>
            Menampilkan kuliner dari semua daerah yang terdaftar.
        <?php endif; ?>
    </p>

    <div class="row g-4">
        <?php if (!empty($hasilKuliner)): ?>
            <?php foreach ($hasilKuliner as $item): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="kartu-kuliner">
                        <?php
                        $foto = $folderFotoKuliner . ($item['foto_kuliner'] ?? '');
                        if (!empty($item['foto_kuliner']) && file_exists(__DIR__ . '/../data_image/fp_kuliner/' . $item['foto_kuliner'])):
                        ?>
                            <img src="<?= e($foto) ?>" alt="<?= e($item['nama_kuliner']) ?>">
                        <?php else: ?>
                            <img src="../assets/img/bakso.jpg" alt="<?= e($item['nama_kuliner']) ?>">
                        <?php endif; ?>

                        <div class="isi-kartu">
                            <span class="kategori-kecil"><?= e($item['nama_kategori'] ?? 'Kuliner') ?></span>
                            <h3><?= e($item['nama_kuliner']) ?></h3>
                            <p><?= e($item['deskripsi'] ?? '') ?></p>

                            <div class="lokasi-kartu">
                                <i class="bi bi-geo-alt"></i>
                                <?= e($item['kecamatan']) ?>,
                                <?= e($item['kabupaten']) ?>,
                                <?= e($item['provinsi']) ?>
                            </div>

                            <a href="detail-kuliner.php?id=<?= e($item['id_kuliner']) ?>" class="detail-kuliner">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="kosong">
                    <i class="bi bi-search fs-2"></i>
                    <h5 class="mt-2">Belum ada kuliner di daerah ini</h5>
                    <p class="mb-0">
                        Coba pilih wilayah lain atau periksa kembali data lokasi pada profil UMKM.
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="footer-daerah">
    Copyright &copy; 2026 KULINERIA. Semua Hak Dilindungi.
</footer>

<script>
    function resetKabupaten() {
        document.getElementById('kabupaten').value = '';
        document.getElementById('kecamatan').value = '';
    }

    function resetKecamatan() {
        document.getElementById('kecamatan').value = '';
    }
</script>

</body>
</html>
