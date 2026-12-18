<?php
session_start();

if (!isset($_SESSION['owner'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';

$db = new Database();
$pdo = $db->getConnection();
$id_user = (int) ($_SESSION['id_user'] ?? 0);

function e($nilai)
{
    return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
}

$stmtUmkm = $pdo->prepare("SELECT id_umkm, nama_umkm FROM umkm WHERE id_user = :id_user LIMIT 1");
$stmtUmkm->execute([':id_user' => $id_user]);
$umkm = $stmtUmkm->fetch(PDO::FETCH_ASSOC);

$id_umkm = $umkm ? (int) $umkm['id_umkm'] : 0;
$namaUmkm = $umkm['nama_umkm'] ?? 'Profil UMKM belum dibuat';

$pesan = '';
$jenisPesan = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_balasan'])) {
    $id_komentar = (int) ($_POST['id_komentar'] ?? 0);
    $isi_balasan = trim($_POST['isi_balasan'] ?? '');

    $cekKomentar = $pdo->prepare("SELECT komentar.id_komentar
        FROM komentar
        INNER JOIN kuliner ON komentar.id_kuliner = kuliner.id_kuliner
        WHERE komentar.id_komentar = :id_komentar
          AND kuliner.id_umkm = :id_umkm
        LIMIT 1");
    $cekKomentar->execute([
        ':id_komentar' => $id_komentar,
        ':id_umkm' => $id_umkm
    ]);

    if (!$cekKomentar->fetch()) {
        $pesan = 'Komentar tidak ditemukan atau bukan milik UMKM Anda.';
        $jenisPesan = 'danger';
    } elseif ($isi_balasan === '') {
        $pesan = 'Balasan tidak boleh kosong.';
        $jenisPesan = 'warning';
    } else {
        $cekBalasan = $pdo->prepare("SELECT id_balasan FROM balasan_komentar
            WHERE id_komentar = :id_komentar AND id_user = :id_user LIMIT 1");
        $cekBalasan->execute([
            ':id_komentar' => $id_komentar,
            ':id_user' => $id_user
        ]);
        $balasanLama = $cekBalasan->fetch(PDO::FETCH_ASSOC);

        if ($balasanLama) {
            $stmtBalasan = $pdo->prepare("UPDATE balasan_komentar
                SET isi_balasan = :isi_balasan
                WHERE id_balasan = :id_balasan AND id_user = :id_user");
            $berhasil = $stmtBalasan->execute([
                ':isi_balasan' => $isi_balasan,
                ':id_balasan' => $balasanLama['id_balasan'],
                ':id_user' => $id_user
            ]);
        } else {
            $stmtBalasan = $pdo->prepare("INSERT INTO balasan_komentar (id_komentar, id_user, isi_balasan)
                VALUES (:id_komentar, :id_user, :isi_balasan)");
            $berhasil = $stmtBalasan->execute([
                ':id_komentar' => $id_komentar,
                ':id_user' => $id_user,
                ':isi_balasan' => $isi_balasan
            ]);
        }

        if ($berhasil) {
            header('location: komentar.php?status=balasan');
            exit;
        }

        $pesan = 'Balasan gagal disimpan. Silakan coba lagi.';
        $jenisPesan = 'danger';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_komentar'])) {
    $id_komentar = (int) ($_POST['id_komentar'] ?? 0);

    $cekKomentar = $pdo->prepare("SELECT komentar.id_komentar
        FROM komentar
        INNER JOIN kuliner ON komentar.id_kuliner = kuliner.id_kuliner
        WHERE komentar.id_komentar = :id_komentar
          AND kuliner.id_umkm = :id_umkm
        LIMIT 1");
    $cekKomentar->execute([
        ':id_komentar' => $id_komentar,
        ':id_umkm' => $id_umkm
    ]);

    if (!$cekKomentar->fetch()) {
        $pesan = 'Komentar tidak ditemukan atau bukan milik UMKM Anda.';
        $jenisPesan = 'danger';
    } else {
        try {
            $pdo->beginTransaction();

            $hapusBalasan = $pdo->prepare("DELETE FROM balasan_komentar WHERE id_komentar = :id_komentar");
            $hapusBalasan->execute([':id_komentar' => $id_komentar]);

            $hapusKomentar = $pdo->prepare("DELETE komentar FROM komentar
                INNER JOIN kuliner ON komentar.id_kuliner = kuliner.id_kuliner
                WHERE komentar.id_komentar = :id_komentar
                  AND kuliner.id_umkm = :id_umkm");
            $hapusKomentar->execute([
                ':id_komentar' => $id_komentar,
                ':id_umkm' => $id_umkm
            ]);

            $pdo->commit();
            header('location: komentar.php?status=dihapus');
            exit;
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $pesan = 'Komentar gagal dihapus. Periksa relasi tabel database.';
            $jenisPesan = 'danger';
        }
    }
}

if (($_GET['status'] ?? '') === 'balasan') {
    $pesan = 'Balasan berhasil disimpan.';
}
if (($_GET['status'] ?? '') === 'dihapus') {
    $pesan = 'Komentar berhasil dihapus.';
}

$dataKomentar = [];

if ($id_umkm > 0) {
    $sqlKomentar = "SELECT
                        komentar.id_komentar,
                        komentar.isi_komentar,
                        komentar.rating,
                        users.nama AS nama_konsumen,
                        kuliner.nama_kuliner,
                        balasan.isi_balasan,
                        balasan.id_balasan
                    FROM komentar
                    INNER JOIN kuliner ON komentar.id_kuliner = kuliner.id_kuliner
                    INNER JOIN users ON komentar.id_user = users.id_user
                    LEFT JOIN balasan_komentar AS balasan
                        ON komentar.id_komentar = balasan.id_komentar
                        AND balasan.id_user = :id_user
                    WHERE kuliner.id_umkm = :id_umkm
                    ORDER BY komentar.id_komentar DESC";
    $stmtKomentar = $pdo->prepare($sqlKomentar);
    $stmtKomentar->execute([
        ':id_user' => $id_user,
        ':id_umkm' => $id_umkm
    ]);
    $dataKomentar = $stmtKomentar->fetchAll(PDO::FETCH_ASSOC);
}

$jumlahKomentar = count($dataKomentar);
$jumlahBelumDibalas = 0;
$totalRating = 0;
$jumlahRating = 0;

foreach ($dataKomentar as $item) {
    if (empty($item['isi_balasan'])) {
        $jumlahBelumDibalas++;
    }

    if ($item['rating'] !== null && $item['rating'] !== '') {
        $totalRating += (int) $item['rating'];
        $jumlahRating++;
    }
}

$rataRating = $jumlahRating > 0 ? $totalRating / $jumlahRating : 0;
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#512D1B">
    <title>KULINERIA | Komentar dan Ulasan</title>

    <script>
        (() => {
            'use strict';
            const root = document.documentElement;

            if (root.getAttribute('data-lte-color-mode') === 'off') {
                return;
            }

            const STORAGE_KEY = 'lte-theme';
            let stored = null;

            try {
                stored = localStorage.getItem(STORAGE_KEY);
            } catch (error) {
            }

            const authored = root.getAttribute('data-bs-theme');
            let resolved = 'light';

            if (stored === 'dark' || stored === 'light') {
                resolved = stored;
            } else if (authored === 'dark' || authored === 'light') {
                resolved = authored;
            } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
                resolved = 'dark';
            }

            root.setAttribute('data-bs-theme', resolved);
            root.style.colorScheme = resolved;

            if (resolved !== authored) {
                root.setAttribute('data-lte-theme-resolved', '');
            }
        })();
    </script>

    <link rel="preload" href="../assets/css/adminlte.css" as="style">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <style>
        :root {
            --selat-brown: #512D1B;
            --selat-caramel: #B77A43;
            --selat-ivory: #F8F2E8;
            --selat-beige: #F3E3CF;
        }

        body {
            background-color: var(--selat-ivory);
        }

        .app-header {
            background-color: #ffffff !important;
        }

        .app-sidebar,
        .sidebar-brand {
            background-color: var(--selat-brown) !important;
        }

        .sidebar-brand .brand-link {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
        }

        .sidebar-menu .nav-link {
            color: var(--selat-ivory);
            border-radius: 6px;
            margin: 3px 8px;
        }

        .sidebar-menu .nav-link.active,
        .sidebar-menu .nav-link:hover {
            background-color: var(--selat-caramel);
            color: #ffffff;
        }

        .app-main {
            background-color: var(--selat-ivory);
        }

        .dashboard-title {
            color: var(--selat-brown);
            font-weight: 700;
        }

        .dashboard-card,
        .stat-card,
        .review-card,
        .empty-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        }

        .dashboard-card .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #eee5dc;
        }

        .stat-card {
            height: 100%;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background-color: var(--selat-beige);
            color: var(--selat-caramel);
            font-size: 21px;
        }

        .stat-number {
            color: var(--selat-brown);
            font-size: 27px;
            font-weight: 700;
            margin-top: 12px;
        }

        .stat-caption {
            color: #81766e;
            font-size: 13px;
        }

        .review-card {
            margin-bottom: 18px;
        }

        .avatar {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: var(--selat-beige);
            color: var(--selat-brown);
            font-weight: 700;
        }

        .consumer-name,
        .food-name,
        .reply-label {
            color: var(--selat-brown);
            font-weight: 700;
        }

        .stars {
            color: #d69a32;
            letter-spacing: 2px;
            font-size: 16px;
        }

        .review-text {
            line-height: 1.7;
            white-space: pre-line;
            margin: 12px 0 0;
        }

        .reply-box {
            background-color: #fbf8f4;
            border: 1px solid #eee4d9;
            border-radius: 10px;
            padding: 15px;
            margin-top: 16px;
        }

        .form-control {
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: var(--selat-caramel);
            box-shadow: 0 0 0 .2rem rgba(183, 122, 67, .15);
        }

        .btn-kulineria {
            background-color: var(--selat-brown);
            color: #ffffff;
            border: 0;
        }

        .btn-kulineria:hover {
            background-color: var(--selat-caramel);
            color: #ffffff;
        }

        .btn-delete {
            border: 1px solid #efd5d1;
            color: #b64b40;
            background-color: #ffffff;
        }

        .btn-delete:hover {
            background-color: #fff3f1;
            color: #a63e34;
        }

        .review-status {
            font-size: 12px;
            font-weight: 600;
            border-radius: 30px;
            padding: 6px 10px;
        }

        .status-done {
            color: #39734f;
            background-color: #eaf5ed;
        }

        .status-wait {
            color: #95662d;
            background-color: #fff4df;
        }

        .empty-card {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            color: var(--selat-caramel);
            font-size: 44px;
        }

        html[data-bs-theme="dark"] body,
        html[data-bs-theme="dark"] .app-main {
            background-color: #1f2328 !important;
        }

        html[data-bs-theme="dark"] .app-header {
            background-color: #292e35 !important;
        }

        html[data-bs-theme="dark"] .dashboard-title,
        html[data-bs-theme="dark"] .consumer-name,
        html[data-bs-theme="dark"] .food-name,
        html[data-bs-theme="dark"] .reply-label {
            color: #f3d5b5;
        }

        html[data-bs-theme="dark"] .dashboard-card,
        html[data-bs-theme="dark"] .stat-card,
        html[data-bs-theme="dark"] .review-card,
        html[data-bs-theme="dark"] .empty-card {
            background-color: #292e35;
            color: #f1f1f1;
        }

        html[data-bs-theme="dark"] .dashboard-card .card-header {
            background-color: #292e35 !important;
            border-bottom-color: #454b54;
        }

        html[data-bs-theme="dark"] .text-secondary,
        html[data-bs-theme="dark"] .text-muted,
        html[data-bs-theme="dark"] .stat-caption {
            color: #b8bec7 !important;
        }

        html[data-bs-theme="dark"] .stat-number {
            color: #f3d5b5;
        }

        html[data-bs-theme="dark"] .stat-icon,
        html[data-bs-theme="dark"] .avatar {
            background-color: #454b54;
            color: #f3d5b5;
        }

        html[data-bs-theme="dark"] .reply-box {
            background-color: #343a40;
            border-color: #454b54;
        }

        html[data-bs-theme="dark"] .form-control {
            background-color: #343a40;
            border-color: #555d66;
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .form-control::placeholder {
            color: #adb5bd;
        }

        html[data-bs-theme="dark"] .btn-delete {
            background-color: #343a40;
            border-color: #754d4a;
            color: #ffaaa1;
        }

        html[data-bs-theme="dark"] .btn-delete:hover {
            background-color: #493331;
            color: #ffffff;
        }

        @media (max-width: 767.98px) {
            .app-content-header {
                padding-bottom: 0;
            }

            .stat-number {
                font-size: 24px;
            }
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <span class="nav-link fw-semibold">Komentar dan Ulasan</span>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i>
                            <span class="d-none d-md-inline">Pemilik UMKM</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a href="../logout.php" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="index.php" class="brand-link">
                    <span class="brand-text">KULINERIA</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-3">
                    <ul class="nav sidebar-menu flex-column"
                        data-lte-toggle="treeview"
                        role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="index.php" class="nav-link">
                                <i class="nav-icon bi bi-grid"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="profil-umkm.php" class="nav-link">
                                <i class="nav-icon bi bi-shop"></i>
                                <p>Profil UMKM</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="kelola-kuliner.php" class="nav-link">
                                <i class="nav-icon bi bi-egg-fried"></i>
                                <p>Kelola Kuliner</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="komentar.php" class="nav-link active">
                                <i class="nav-icon bi bi-chat-left-text"></i>
                                <p>Komentar dan Ulasan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="../logout.php" class="nav-link">
                                <i class="nav-icon bi bi-box-arrow-right"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <h1 class="fs-3 dashboard-title">Komentar dan Ulasan</h1>
                    <p class="text-secondary mb-0">
                        Kelola tanggapan konsumen untuk <?= e($namaUmkm) ?>.
                    </p>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <?php if ($pesan !== '') : ?>
                        <div class="alert alert-<?= e($jenisPesan) ?> alert-dismissible fade show" role="alert">
                            <?= e($pesan) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    <?php endif; ?>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card stat-card">
                                <div class="card-body">
                                    <div class="stat-icon"><i class="bi bi-chat-square-text"></i></div>
                                    <div class="stat-number"><?= $jumlahKomentar ?></div>
                                    <div class="stat-caption">Total komentar</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card stat-card">
                                <div class="card-body">
                                    <div class="stat-icon"><i class="bi bi-reply"></i></div>
                                    <div class="stat-number"><?= $jumlahBelumDibalas ?></div>
                                    <div class="stat-caption">Belum dibalas</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card stat-card">
                                <div class="card-body">
                                    <div class="stat-icon"><i class="bi bi-star-fill"></i></div>
                                    <div class="stat-number">
                                        <?= number_format($rataRating, 1) ?>
                                        <small class="fs-6 text-secondary">/ 5</small>
                                    </div>
                                    <div class="stat-caption">Rata-rata rating kuliner</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="fs-5 dashboard-title mb-1">Ulasan Konsumen</h2>
                            <div class="text-secondary small">Komentar yang masuk untuk seluruh kuliner UMKM Anda.</div>
                        </div>
                    </div>

                    <?php if ($id_umkm <= 0) : ?>
                        <div class="card empty-card">
                            <div class="card-body">
                                <i class="bi bi-shop-window empty-icon d-block mb-3"></i>
                                <h5 class="dashboard-title">Profil UMKM belum tersedia</h5>
                                <p class="text-secondary mb-0">Lengkapi profil UMKM terlebih dahulu agar komentar kuliner dapat ditampilkan.</p>
                            </div>
                        </div>
                    <?php elseif ($jumlahKomentar > 0) : ?>
                        <?php foreach ($dataKomentar as $item) : ?>
                            <div class="card review-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                <?= e(strtoupper(substr($item['nama_konsumen'] ?? 'K', 0, 1))) ?>
                                            </div>
                                            <div>
                                                <div class="consumer-name"><?= e($item['nama_konsumen']) ?></div>
                                                <div class="text-secondary small">Konsumen</div>
                                            </div>
                                        </div>

                                        <?php if (!empty($item['isi_balasan'])) : ?>
                                            <span class="review-status status-done">
                                                <i class="bi bi-check-circle me-1"></i>Sudah dibalas
                                            </span>
                                        <?php else : ?>
                                            <span class="review-status status-wait">
                                                <i class="bi bi-clock me-1"></i>Menunggu balasan
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="mt-3">
                                        <div class="food-name">
                                            <i class="bi bi-egg-fried me-2"></i><?= e($item['nama_kuliner']) ?>
                                        </div>

                                        <?php if ($item['rating'] !== null && $item['rating'] !== '') : ?>
                                            <div class="stars mt-1">
                                                <?php for ($i = 1; $i <= 5; $i++) { echo $i <= (int) $item['rating'] ? '★' : '☆'; } ?>
                                                <span class="text-secondary small ms-1"><?= (int) $item['rating'] ?>/5</span>
                                            </div>
                                        <?php else : ?>
                                            <div class="text-secondary small mt-1">Belum memberikan rating</div>
                                        <?php endif; ?>

                                        <p class="review-text"><?= e($item['isi_komentar']) ?></p>
                                    </div>

                                    <?php if (!empty($item['isi_balasan'])) : ?>
                                        <div class="reply-box">
                                            <div class="reply-label">
                                                <i class="bi bi-reply-fill me-2"></i>Balasan Anda
                                            </div>
                                            <p class="mb-0 mt-2 small" style="white-space:pre-line;"><?= e($item['isi_balasan']) ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <div class="reply-box">
                                        <form method="post" action="komentar.php">
                                            <input type="hidden" name="id_komentar" value="<?= (int) $item['id_komentar'] ?>">
                                            <label class="reply-label mb-2" for="balasan-<?= (int) $item['id_komentar'] ?>">
                                                <?= !empty($item['isi_balasan']) ? 'Ubah balasan' : 'Tulis balasan untuk konsumen' ?>
                                            </label>
                                            <textarea
                                                name="isi_balasan"
                                                id="balasan-<?= (int) $item['id_komentar'] ?>"
                                                class="form-control"
                                                rows="2"
                                                maxlength="2000"
                                                placeholder="Sampaikan tanggapan dengan sopan..."
                                                required><?= e($item['isi_balasan'] ?? '') ?></textarea>
                                            <div class="d-flex justify-content-end mt-2">
                                                <button type="submit" name="kirim_balasan" class="btn btn-kulineria">
                                                    <i class="bi bi-send me-2"></i>
                                                    <?= !empty($item['isi_balasan']) ? 'Perbarui Balasan' : 'Kirim Balasan' ?>
                                                </button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="d-flex justify-content-end mt-3">
                                        <form method="post" action="komentar.php" onsubmit="return confirm('Yakin ingin menghapus komentar ini beserta balasannya?');">
                                            <input type="hidden" name="id_komentar" value="<?= (int) $item['id_komentar'] ?>">
                                            <button type="submit" name="hapus_komentar" class="btn btn-delete">
                                                <i class="bi bi-trash3 me-1"></i>Hapus Komentar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="card empty-card">
                            <div class="card-body">
                                <i class="bi bi-chat-square-heart empty-icon d-block mb-3"></i>
                                <h5 class="dashboard-title">Belum ada komentar</h5>
                                <p class="text-secondary mb-0">Komentar dan rating dari konsumen akan muncul di halaman ini.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <strong>Copyright &copy; 2026 KULINERIA.</strong>
            Semua Hak Dilindungi.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="../assets/js/adminlte.js"></script>

    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';

        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true
        };

        document.addEventListener('DOMContentLoaded', function () {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            const isMobile = window.innerWidth <= 992;

            if (
                sidebarWrapper &&
                globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
                !isMobile
            ) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll
                    }
                });
            }
        });
    </script>
</body>
</html>
