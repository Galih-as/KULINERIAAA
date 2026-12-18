<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['konsumen'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();
$pdo = $db->getConnection();

function e($data) {
    return htmlspecialchars((string)($data ?? ''), ENT_QUOTES, 'UTF-8');
}

$id_umkm = $_GET['id'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM umkm WHERE id_umkm = ?");
$stmt->execute([$id_umkm]);
$umkm = $stmt->fetch(PDO::FETCH_ASSOC);

$daftarKuliner = [];

if ($umkm) {
    $stmtKuliner = $pdo->prepare("SELECT * FROM kuliner WHERE id_umkm = ? AND status = 'publikasi' ORDER BY id_kuliner DESC");
    $stmtKuliner->execute([$id_umkm]);
    $daftarKuliner = $stmtKuliner->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil UMKM | KULINERIA</title>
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

        .navbar-kulineria {
            background-color: #512D1B;
            min-height: 65px;
            padding: 15px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-kulineria a {
            color: #F8F2E8;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar-kulineria .brand {
            font-size: 23px;
        }

        .container-profil {
            width: 82%;
            max-width: 1250px;
            margin: 35px auto 60px;
        }

        .profil-card {
            display: flex;
            align-items: flex-start;
            gap: 30px;
            padding: 25px;
            margin-bottom: 40px;
            background-color: #fff;
            border-radius: 12px;
        }

        .foto-umkm {
            width: 300px;
            height: 230px;
            object-fit: cover;
            border-radius: 9px;
            flex-shrink: 0;
        }

        .info-umkm {
            flex: 1;
        }

        .info-umkm h1 {
            margin: 0 0 15px;
            font-size: 30px;
            font-weight: bold;
            color: #512D1B;
        }

        .info-umkm p {
            margin: 0 0 12px;
            font-size: 16px;
            line-height: 1.7;
        }

        .judul-kuliner {
            margin: 0 0 25px;
            font-size: 28px;
            font-weight: bold;
            color: #512D1B;
        }

        .daftar-kuliner {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
        }

        .kuliner-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 420px;
            padding: 20px;
            background-color: #fff;
            border-radius: 12px;
        }

        .kuliner-card img {
            display: block;
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .kuliner-card h5 {
            margin: 0 0 10px;
            font-size: 21px;
            line-height: 1.35;
            font-weight: bold;
            color: #512D1B;
        }

        .kuliner-card p {
            margin: 0 0 14px;
            font-size: 16px;
            line-height: 1.6;
            color: #512D1B;
        }

        .kuliner-card .harga {
            margin-top: auto;
            margin-bottom: 15px;
        }

        .btn-detail {
            display: inline-block;
            align-self: flex-start;
            padding: 10px 18px;
            border-radius: 7px;
            background-color: #512D1B;
            color: #fff;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn-detail:hover {
            background-color: #B77A43;
            color: #fff;
        }

        .pesan-kosong {
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
        }

        @media (max-width: 900px) {
            .container-profil {
                width: 90%;
            }

            .daftar-kuliner {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .navbar-kulineria {
                padding: 15px 5%;
            }

            .container-profil {
                width: 92%;
                margin-top: 22px;
            }

            .profil-card {
                flex-direction: column;
                padding: 18px;
            }

            .foto-umkm {
                width: 100%;
                height: 210px;
            }

            .info-umkm h1 {
                font-size: 25px;
            }

            .judul-kuliner {
                font-size: 24px;
            }

            .daftar-kuliner {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .kuliner-card {
                min-height: 0;
            }
        }
    </style>
</head>
<body>

<nav class="navbar-kulineria">
    <a href="index.php" class="brand">KULINERIA</a>
    <a href="index.php#umkm">Kembali</a>
</nav>

<div class="container-profil">
    <?php if ($umkm): ?>

        <div class="profil-card">
            <img class="foto-umkm" src="../data_image/fp_umkm/<?= e($umkm['foto_umkm']) ?>" alt="Foto <?= e($umkm['nama_umkm']) ?>">

            <div class="info-umkm">
                <h1><?= e($umkm['nama_umkm']) ?></h1>
                <p><?= nl2br(e($umkm['deskripsi'])) ?></p>
                <p><strong>Alamat:</strong><br>
                    <?= e($umkm['alamat']) ?>,
                    <?= e($umkm['kecamatan']) ?>,
                    <?= e($umkm['kabupaten']) ?>,
                    <?= e($umkm['provinsi']) ?>
                </p>
                <p><strong>Nomor Telepon:</strong><br><?= e($umkm['nomor_telepon']) ?></p>
                <p><strong>Email:</strong><br><?= e($umkm['email_umkm']) ?></p>
            </div>
        </div>

        <h2 class="judul-kuliner">Kuliner dari <?= e($umkm['nama_umkm']) ?></h2>

        <?php if (!empty($daftarKuliner)): ?>
            <div class="daftar-kuliner">
                <?php foreach ($daftarKuliner as $item): ?>
                    <div class="kuliner-card">
                        <img src="../data_image/fp_kuliner/<?= e($item['foto_kuliner']) ?>" alt="<?= e($item['nama_kuliner']) ?>">
                        <h5><?= e($item['nama_kuliner']) ?></h5>
                        <p><?= e($item['deskripsi']) ?></p>
                        <p class="harga">Rp <?= number_format((float)$item['harga'], 0, ',', '.') ?></p>
                        <a href="detail-kuliner.php?id=<?= e($item['id_kuliner']) ?>" class="btn-detail">Lihat Detail</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="pesan-kosong">UMKM ini belum memiliki kuliner yang dipublikasikan.</div>
        <?php endif; ?>

    <?php else: ?>
        <div class="pesan-kosong">
            <h2>Profil UMKM tidak ditemukan.</h2>
            <a href="index.php">Kembali ke Beranda</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
