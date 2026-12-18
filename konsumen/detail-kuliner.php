<?php
error_reporting(0);
session_start();
require_once '../config.php';

if (!isset($_SESSION['konsumen'])) {
    header('location: ../index.php');
    exit;
}

$db = new Database();
$pdo = $db->getConnection();

function e($nilai)
{
    return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
}

$id_kuliner = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_kuliner <= 0) {
    header('location: index.php');
    exit;
}

$sqlKuliner = "SELECT kuliner.*,
                      kategori.nama_kategori,
                      umkm.nama_umkm,
                      umkm.foto_umkm,
                      umkm.kecamatan,
                      umkm.kabupaten,
                      umkm.alamat,
                      umkm.nomor_telepon
               FROM kuliner
               INNER JOIN kategori
                    ON kuliner.id_kategori = kategori.id_kategori
               INNER JOIN umkm
                    ON kuliner.id_umkm = umkm.id_umkm
               WHERE kuliner.id_kuliner = :id_kuliner
               AND kuliner.status = 'publikasi'";

$stmtKuliner = $pdo->prepare($sqlKuliner);
$stmtKuliner->execute([
    ':id_kuliner' => $id_kuliner
]);

$kuliner = $stmtKuliner->fetch(PDO::FETCH_ASSOC);

if (!$kuliner) {
    header('location: index.php');
    exit;
}

$folderFotoKuliner = '../data_image/fp_kuliner/';

if (!empty($kuliner['foto_kuliner'])) {
    $namaFile = basename($kuliner['foto_kuliner']);
    $lokasiFile = __DIR__ . '/../data_image/fp_kuliner/' . $namaFile;

    if (is_file($lokasiFile)) {
        $fotoKuliner = $folderFotoKuliner . rawurlencode($namaFile);
    } else {
        $fotoKuliner = '../assets/img/coming-soon.jpg';
    }
} else {
    $fotoKuliner = '../assets/img/coming-soon.jpg';
}

$folderFotoUmkm = '../data_image/fp_umkm/';

if (!empty($kuliner['foto_umkm'])) {
    $namaFotoUmkm = basename($kuliner['foto_umkm']);
    $lokasiFotoUmkm = __DIR__ . '/../data_image/fp_umkm/' . $namaFotoUmkm;

    if (is_file($lokasiFotoUmkm)) {
        $fotoUmkm = $folderFotoUmkm . rawurlencode($namaFotoUmkm);
    } else {
        $fotoUmkm = '../assets/img/coming-soon.jpg';
    }
} else {
    $fotoUmkm = '../assets/img/coming-soon.jpg';
}

$pesanKomentar = '';
$jenisPesan = '';

if (isset($_POST['kirim_komentar'])) {
    $rating = (int) ($_POST['rating'] ?? 0);
    $isi_komentar = trim($_POST['isi_komentar'] ?? '');
    $id_user = (int) ($_SESSION['id_user'] ?? 0);

    if ($id_user <= 0) {
        $pesanKomentar = 'Sesi login tidak ditemukan. Silakan login kembali.';
        $jenisPesan = 'danger';
    } elseif ($rating < 1 || $rating > 5 || $isi_komentar === '') {
        $pesanKomentar = 'Silakan pilih rating dan isi komentar.';
        $jenisPesan = 'warning';
    } else {
        $cek = $pdo->prepare(
            "SELECT id_komentar FROM komentar
             WHERE id_kuliner = :id_kuliner
             AND id_user = :id_user"
        );

        $cek->execute([
            ':id_kuliner' => $id_kuliner,
            ':id_user' => $id_user
        ]);

        if ($cek->fetch()) {
            $sqlSimpan = "UPDATE komentar
                          SET rating = :rating,
                              isi_komentar = :isi_komentar
                          WHERE id_kuliner = :id_kuliner
                          AND id_user = :id_user";
        } else {
            $sqlSimpan = "INSERT INTO komentar
                          (id_kuliner, id_user, rating, isi_komentar)
                          VALUES
                          (:id_kuliner, :id_user, :rating, :isi_komentar)";
        }

        $stmtSimpan = $pdo->prepare($sqlSimpan);

        $berhasil = $stmtSimpan->execute([
            ':rating' => $rating,
            ':isi_komentar' => $isi_komentar,
            ':id_kuliner' => $id_kuliner,
            ':id_user' => $id_user
        ]);

        if ($berhasil) {
            header('location: detail-kuliner.php?id=' . $id_kuliner . '#komentar');
            exit;
        } else {
            $pesanKomentar = 'Rating dan komentar gagal dikirim. Silakan coba lagi.';
            $jenisPesan = 'danger';
        }
    }
}

$sqlKomentar = "SELECT
                    komentar.*,
                    konsumen.nama AS nama_konsumen,
                    balasan_komentar.isi_balasan,
                    owner.nama AS nama_owner
                FROM komentar
                INNER JOIN users AS konsumen
                    ON komentar.id_user = konsumen.id_user
                LEFT JOIN balasan_komentar
                    ON komentar.id_komentar = balasan_komentar.id_komentar
                LEFT JOIN users AS owner
                    ON balasan_komentar.id_user = owner.id_user
                WHERE komentar.id_kuliner = :id_kuliner
                ORDER BY komentar.id_komentar DESC";

$stmtKomentar = $pdo->prepare($sqlKomentar);
$stmtKomentar->execute([
    ':id_kuliner' => $id_kuliner
]);

$dataKomentar = $stmtKomentar->fetchAll(PDO::FETCH_ASSOC);

$sqlRating = "SELECT AVG(rating) AS rata_rating,
                     COUNT(rating) AS jumlah_rating
              FROM komentar
              WHERE id_kuliner = :id_kuliner";

$stmtRating = $pdo->prepare($sqlRating);
$stmtRating->execute([
    ':id_kuliner' => $id_kuliner
]);

$dataRating = $stmtRating->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($kuliner['nama_kuliner']) ?> | KULINERIA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --cokelat: #512D1B;
            --karamel: #B77A43;
            --ivory: #F8F2E8;
            --krem: #F3E3CF;
            --teks: #49372d;
        }

        body {
            background: #fcfaf7;
            color: var(--teks);
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: var(--ivory);
            box-shadow: 0 2px 14px rgba(81,45,27,.07);
        }

        .navbar-brand {
            color: var(--cokelat);
            font-weight: 800;
            letter-spacing: .5px;
        }

        .navbar-brand:hover {
            color: var(--karamel);
        }

        .btn-kembali {
            color: var(--cokelat);
            border: 1px solid #dfcbb8;
            border-radius: 30px;
            padding: 8px 17px;
            text-decoration: none;
        }

        .btn-kembali:hover {
            background: var(--krem);
            color: var(--cokelat);
        }

        .halaman {
            padding: 42px 0 65px;
        }

        .foto-utama {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border-radius: 20px;
            background: var(--krem);
        }

        .label-kecil {
            color: var(--karamel);
            font-size: .82rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .judul-kuliner {
            color: var(--cokelat);
            font-weight: 800;
            margin: 10px 0 12px;
        }

        .harga {
            color: var(--karamel);
            font-size: 1.45rem;
            font-weight: 800;
        }

        .panel {
            background: #fff;
            border: 1px solid #eee5dc;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(81,45,27,.045);
        }

        .umkm-foto {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 14px;
            background: var(--krem);
        }

        .judul-bagian {
            color: var(--cokelat);
            font-weight: 800;
        }

        .komentar-item {
            border-bottom: 1px solid #eee7df;
            padding: 17px 0;
        }

        .komentar-item:last-child {
            border-bottom: 0;
        }

        .avatar {
            width: 39px;
            height: 39px;
            flex: 0 0 39px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--krem);
            color: var(--cokelat);
            font-weight: 800;
        }

        .form-control {
            border: 1px solid #e5d9cd;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .form-control:focus {
            border-color: var(--karamel);
            box-shadow: 0 0 0 .2rem rgba(183,122,67,.13);
        }

        .btn-kirim {
            background: var(--cokelat);
            color: #fff;
            border: 0;
            border-radius: 30px;
            padding: 10px 23px;
            font-weight: 700;
        }

        .btn-kirim:hover {
            background: var(--karamel);
            color: #fff;
        }

        .balasan-owner {
            background: #F8F2E8;
            border-left: 4px solid #B77A43;
            border-radius: 10px;
            padding: 15px;
            margin-top: 15px;
        }

        footer {
            background: var(--ivory);
            color: #806d60;
            padding: 22px 0;
            text-align: center;
        }

        @media (max-width: 767px) {
            .foto-utama {
                height: 280px;
            }

            .halaman {
                padding-top: 25px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container py-2">
        <a class="navbar-brand fs-4" href="index.php">KULINERIA</a>

        <a href="index.php" class="btn-kembali">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</nav>

<main class="halaman">
    <div class="container">

        <div class="row g-4 align-items-start">

            <div class="col-lg-7">
                <img
                    src="<?= e($fotoKuliner) ?>"
                    alt="<?= e($kuliner['nama_kuliner']) ?>"
                    class="foto-utama"
                    onerror="this.onerror=null; this.src='../assets/img/coming-soon.jpg';"
                >
            </div>

            <div class="col-lg-5">

                <div class="pt-lg-2">

                    <span class="label-kecil">
                        <?= e($kuliner['nama_kategori'] ?? 'Kuliner Lokal') ?>
                    </span>

                    <h1 class="judul-kuliner">
                        <?= e($kuliner['nama_kuliner']) ?>
                    </h1>

                    <div class="harga mb-3">

                        <?php if ($kuliner['harga'] !== null && $kuliner['harga'] !== '') : ?>

                            Rp<?= number_format((float)$kuliner['harga'], 0, ',', '.') ?>

                        <?php else : ?>

                            Harga dapat ditanyakan kepada pemilik UMKM

                        <?php endif; ?>

                    </div>

                    <div class="mb-3">

                        <span style="color:#B77A43; font-size:1.2rem;">

                            <?php
                            $ratingRata = (float) ($dataRating['rata_rating'] ?? 0);

                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= round($ratingRata) ? '★' : '☆';
                            }
                            ?>

                        </span>

                        <strong><?= number_format($ratingRata, 1) ?>/5</strong>

                        <small class="text-secondary">
                            (<?= (int) ($dataRating['jumlah_rating'] ?? 0) ?> rating)
                        </small>

                    </div>

                    <p class="text-secondary" style="line-height:1.8; white-space:pre-line;">
                        <?= e($kuliner['deskripsi']) ?>
                    </p>

                </div>

                <div class="panel mt-4">

                    <div class="d-flex align-items-center gap-3">

                        <img
                            src="<?= e($fotoUmkm) ?>"
                            alt="<?= e($kuliner['nama_umkm']) ?>"
                            class="umkm-foto"
                            onerror="this.onerror=null; this.src='../assets/img/coming-soon.jpg';"
                        >

                        <div>

                            <small class="text-secondary">Dibuat oleh UMKM</small>

                            <h5 class="mb-1" style="color:var(--cokelat); font-weight:800;">
                                <?= e($kuliner['nama_umkm'] ?? 'Informasi UMKM') ?>
                            </h5>

                            <small class="text-secondary">
                                <?= e($kuliner['kecamatan']) ?>
                                <?= !empty($kuliner['kabupaten']) ? ', ' . e($kuliner['kabupaten']) : '' ?>
                            </small>

                        </div>

                    </div>

                    <?php if (!empty($kuliner['alamat'])) : ?>

                        <p class="small text-secondary mt-3 mb-2">
                            <i class="bi bi-geo-alt me-2"></i>
                            <?= e($kuliner['alamat']) ?>, <?= e($kuliner['kabupaten']) ?>
                        </p>

                    <?php endif; ?>

                    <?php if (!empty($kuliner['nomor_telepon'])) : ?>

                        <a
                            class="btn btn-kirim mt-2"
                            target="_blank"
                            rel="noopener"
                            href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', $kuliner['nomor_telepon'])) ?>"
                        >
                            <i class="bi bi-whatsapp me-2"></i>
                            Hubungi Penjual
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <div class="panel mt-5" id="komentar">

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">

                <div>
                    <span class="label-kecil">Pendapat Konsumen</span>
                    <h3 class="judul-bagian mb-0">Rating dan Komentar</h3>
                </div>

                <span class="badge rounded-pill text-bg-light px-3 py-2">
                    <?= count($dataKomentar) ?> komentar
                </span>

            </div>

            <?php if ($pesanKomentar !== '') : ?>

                <div class="alert alert-<?= e($jenisPesan) ?>">
                    <?= e($pesanKomentar) ?>
                </div>

            <?php endif; ?>

            <form method="post" action="detail-kuliner.php?id=<?= $id_kuliner ?>#komentar" class="mb-4">

                <label class="form-label fw-semibold">Berikan Rating</label>

                <select name="rating" class="form-control mb-3" required>

                    <option value="">Pilih Rating</option>

                    <option value="5" <?= (($_POST['rating'] ?? '') == '5') ? 'selected' : '' ?>>
                        ★★★★★ - Sangat Baik
                    </option>

                    <option value="4" <?= (($_POST['rating'] ?? '') == '4') ? 'selected' : '' ?>>
                        ★★★★ - Baik
                    </option>

                    <option value="3" <?= (($_POST['rating'] ?? '') == '3') ? 'selected' : '' ?>>
                        ★★★ - Cukup
                    </option>

                    <option value="2" <?= (($_POST['rating'] ?? '') == '2') ? 'selected' : '' ?>>
                        ★★ - Kurang
                    </option>

                    <option value="1" <?= (($_POST['rating'] ?? '') == '1') ? 'selected' : '' ?>>
                        ★ - Sangat Kurang
                    </option>

                </select>

                <label for="isi_komentar" class="form-label fw-semibold">
                    Bagikan pendapatmu tentang kuliner ini
                </label>

                <textarea
                    name="isi_komentar"
                    id="isi_komentar"
                    class="form-control"
                    rows="3"
                    maxlength="2000"
                    placeholder="Tulis komentar atau pertanyaan..."
                    required
                ><?= e($_POST['isi_komentar'] ?? '') ?></textarea>

                <div class="d-flex justify-content-end mt-3">

                    <button type="submit" name="kirim_komentar" class="btn-kirim">
                        <i class="bi bi-send me-2"></i>
                        Kirim Rating dan Komentar
                    </button>

                </div>

            </form>

            <hr style="border-color:#eee5dc;">

            <?php if (count($dataKomentar) > 0) : ?>

                <?php foreach ($dataKomentar as $komentar) : ?>

                    <div class="komentar-item d-flex gap-3">

                        <div class="avatar">
                            <?= e(strtoupper(substr($komentar['nama_konsumen'] ?? 'K', 0, 1))) ?>
                        </div>

                        <div class="flex-grow-1">

                            <div class="d-flex justify-content-between flex-wrap gap-2">

                                <strong style="color:var(--cokelat);">
                                    <?= e($komentar['nama_konsumen']) ?>
                                </strong>

                                <small class="text-secondary">Konsumen</small>

                            </div>

                            <div style="color:#B77A43;">

                                <?php
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= (int) ($komentar['rating'] ?? 0) ? '★' : '☆';
                                }
                                ?>

                            </div>

                            <p class="mb-0 mt-2" style="white-space:pre-line;">
                                <?= e($komentar['isi_komentar']) ?>
                            </p>

                            <?php if (!empty($komentar['isi_balasan'])) : ?>

                                <div class="balasan-owner">

                                    <div class="d-flex align-items-center gap-2 mb-2">

                                        <i class="bi bi-shop" style="color:#B77A43;"></i>

                                        <strong style="color:var(--cokelat);">
                                            <?= e($komentar['nama_owner'] ?? 'Pemilik UMKM') ?>
                                        </strong>

                                        <span class="badge" style="background:#B77A43; color:white;">
                                            Penjual
                                        </span>

                                    </div>

                                    <p class="mb-0 text-secondary" style="white-space:pre-line;">
                                        <?= e($komentar['isi_balasan']) ?>
                                    </p>

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else : ?>

                <div class="text-center py-4">

                    <i class="bi bi-chat-square-text" style="font-size:2rem; color:var(--karamel);"></i>

                    <p class="fw-semibold mt-2 mb-1" style="color:var(--cokelat);">
                        Belum ada komentar
                    </p>

                    <p class="text-secondary small mb-0">
                        Jadilah yang pertama memberikan rating dan komentar untuk kuliner ini.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>
</main>

<footer>
    <div class="container small">
        © <?= date('Y') ?> KULINERIA — Kenali Kuliner, Dukung UMKM Lokal.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
