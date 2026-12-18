
<?php
session_start();

if(!isset($_SESSION['owner'])){
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();
$pdo = $db->getConnection();
$id_user = $_SESSION['id_user'];

$stmtUmkm = $pdo->prepare("SELECT * FROM umkm WHERE id_user = :id_user LIMIT 1");
$stmtUmkm->execute(['id_user' => $id_user]);
$umkm = $stmtUmkm->fetch(PDO::FETCH_ASSOC);

$pesan = '';
$jenis_pesan = 'success';
$folderFoto = __DIR__ . '/../data_image/fp_kuliner/';
$urlFoto = '../data_image/fp_kuliner/';

if(!$umkm){
    $pesan = 'Lengkapi Profil UMKM terlebih dahulu sebelum mengunggah kuliner.';
    $jenis_pesan = 'warning';
}

// Mengambil daftar kategori
$stmtKategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$kategori = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);

// Data untuk edit
$edit = null;
$kategoriTerpilih = [];

if(isset($_GET['edit']) && $umkm){
    $stmtEdit = $pdo->prepare("
        SELECT *
        FROM kuliner
        WHERE id_kuliner = :id_kuliner
        AND id_umkm = :id_umkm
        LIMIT 1
    ");

    $stmtEdit->execute([
        'id_kuliner' => $_GET['edit'],
        'id_umkm' => $umkm['id_umkm']
    ]);

    $edit = $stmtEdit->fetch(PDO::FETCH_ASSOC);

    if($edit){
        $stmtKategoriEdit = $pdo->prepare("
            SELECT id_kategori
            FROM kuliner_kategori
            WHERE id_kuliner = :id_kuliner
        ");

        $stmtKategoriEdit->execute([
            'id_kuliner' => $edit['id_kuliner']
        ]);

        $kategoriTerpilih = $stmtKategoriEdit->fetchAll(PDO::FETCH_COLUMN);

        // Mengambil kategori lama jika belum memiliki relasi baru
        if(empty($kategoriTerpilih) && !empty($edit['id_kategori'])){
            $kategoriTerpilih[] = $edit['id_kategori'];
        }
    }
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && $umkm){
    if(isset($_POST['hapus'])){

        $id_kuliner = $_POST['id_kuliner'] ?? '';

        $stmtHapus = $pdo->prepare("
            SELECT foto_kuliner
            FROM kuliner
            WHERE id_kuliner = :id
            AND id_umkm = :id_umkm
            LIMIT 1
        ");

        $stmtHapus->execute([
            'id' => $id_kuliner,
            'id_umkm' => $umkm['id_umkm']
        ]);

        $dataHapus = $stmtHapus->fetch(PDO::FETCH_ASSOC);

        if($dataHapus){

            $stmtDelete = $pdo->prepare("
                DELETE FROM kuliner
                WHERE id_kuliner = :id
                AND id_umkm = :id_umkm
            ");

            $berhasil = $stmtDelete->execute([
                'id' => $id_kuliner,
                'id_umkm' => $umkm['id_umkm']
            ]);

            if($berhasil){

                if(!empty($dataHapus['foto_kuliner']) &&
                    file_exists($folderFoto . $dataHapus['foto_kuliner'])){
                    unlink($folderFoto . $dataHapus['foto_kuliner']);
                }

                $pesan = 'Unggahan kuliner berhasil dihapus.';

            }else{
                $pesan = 'Data kuliner gagal dihapus.';
                $jenis_pesan = 'danger';
            }

        }else{
            $pesan = 'Data kuliner tidak ditemukan.';
            $jenis_pesan = 'danger';
        }
    }

    if(isset($_POST['simpan_kuliner'])){

        $id_kuliner = $_POST['id_kuliner'] ?? '';
        $nama_kuliner = trim($_POST['nama_kuliner'] ?? '');
        $id_kategori = $_POST['id_kategori'] ?? [];
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $hargaInput = trim($_POST['harga'] ?? '');
        $status = $_POST['status'] ?? 'draft';

        if(!is_array($id_kategori)){
            $id_kategori = [];
        }

        $id_kategori = array_values(array_unique(array_filter(
            array_map('intval', $id_kategori),
            function($id){
                return $id > 0;
            }
        )));

        if($nama_kuliner === '' || empty($id_kategori)){
            $pesan = 'Nama kuliner dan minimal satu kategori wajib dipilih.';
            $jenis_pesan = 'danger';

        }elseif(!in_array($status, ['draft', 'publikasi'], true)){
            $pesan = 'Status unggahan tidak valid.';
            $jenis_pesan = 'danger';

        }elseif($hargaInput !== '' &&
            (!is_numeric($hargaInput) || (float)$hargaInput < 0)){
            $pesan = 'Harga harus berupa angka dan tidak boleh kurang dari nol.';
            $jenis_pesan = 'danger';

        }else{

            // Memeriksa apakah semua kategori tersedia
            $placeholder = implode(',', array_fill(0, count($id_kategori), '?'));

            $cekKategori = $pdo->prepare("
                SELECT id_kategori
                FROM kategori
                WHERE id_kategori IN ($placeholder)
            ");

            $cekKategori->execute($id_kategori);
            $kategoriValid = $cekKategori->fetchAll(PDO::FETCH_COLUMN);

            if(count($kategoriValid) !== count($id_kategori)){
                $pesan = 'Salah satu kategori yang dipilih tidak ditemukan.';
                $jenis_pesan = 'danger';

            }else{

                $fotoLama = '';

                if($id_kuliner !== ''){

                    $stmtLama = $pdo->prepare("
                        SELECT foto_kuliner
                        FROM kuliner
                        WHERE id_kuliner = :id
                        AND id_umkm = :id_umkm
                        LIMIT 1
                    ");

                    $stmtLama->execute([
                        'id' => $id_kuliner,
                        'id_umkm' => $umkm['id_umkm']
                    ]);

                    $dataLama = $stmtLama->fetch(PDO::FETCH_ASSOC);

                    if(!$dataLama){
                        $pesan = 'Data kuliner yang akan diubah tidak ditemukan.';
                        $jenis_pesan = 'danger';
                    }else{
                        $fotoLama = $dataLama['foto_kuliner'] ?? '';
                    }
                }

                if($jenis_pesan !== 'danger'){

                    $fotoKuliner = $fotoLama;
                    $fotoBaru = '';

                    if(isset($_FILES['foto_kuliner']) &&
                        $_FILES['foto_kuliner']['error'] !== UPLOAD_ERR_NO_FILE){

                        if($_FILES['foto_kuliner']['error'] !== UPLOAD_ERR_OK){
                            $pesan = 'Foto gagal diunggah. Periksa ukuran file atau konfigurasi upload.';
                            $jenis_pesan = 'danger';

                        }else{

                            $mime = mime_content_type($_FILES['foto_kuliner']['tmp_name']);

                            $daftarTipe = [
                                'image/jpeg' => 'jpg',
                                'image/png' => 'png',
                                'image/webp' => 'webp'
                            ];

                            if(!isset($daftarTipe[$mime])){
                                $pesan = 'Format foto harus JPG, PNG, atau WebP.';
                                $jenis_pesan = 'danger';

                            }else{

                                if(!is_dir($folderFoto)){
                                    mkdir($folderFoto, 0775, true);
                                }

                                $fotoBaru = uniqid('kuliner_') . '.' . $daftarTipe[$mime];

                                if(move_uploaded_file(
                                    $_FILES['foto_kuliner']['tmp_name'],
                                    $folderFoto . $fotoBaru
                                )){
                                    $fotoKuliner = $fotoBaru;
                                }else{
                                    $fotoBaru = '';
                                    $pesan = 'Foto tidak berhasil dipindahkan ke folder penyimpanan.';
                                    $jenis_pesan = 'danger';
                                }
                            }
                        }
                    }

                    if($jenis_pesan !== 'danger'){

                        $harga = ($hargaInput === '') ? null : $hargaInput;

                        try{

                            $pdo->beginTransaction();

                            if($id_kuliner === ''){

                                // Menambahkan kuliner baru
                                $sql = "
                                    INSERT INTO kuliner
                                    (
                                        id_umkm,
                                        id_kategori,
                                        nama_kuliner,
                                        deskripsi,
                                        harga,
                                        foto_kuliner,
                                        status
                                    )
                                    VALUES
                                    (
                                        :id_umkm,
                                        NULL,
                                        :nama_kuliner,
                                        :deskripsi,
                                        :harga,
                                        :foto_kuliner,
                                        :status
                                    )
                                ";

                                $stmtSimpan = $pdo->prepare($sql);

                                $stmtSimpan->execute([
                                    'id_umkm' => $umkm['id_umkm'],
                                    'nama_kuliner' => $nama_kuliner,
                                    'deskripsi' => $deskripsi,
                                    'harga' => $harga,
                                    'foto_kuliner' => $fotoKuliner ?: null,
                                    'status' => $status
                                ]);

                                $id_kuliner = $pdo->lastInsertId();

                            }else{

                                // Memperbarui kuliner
                                $sql = "
                                    UPDATE kuliner SET
                                        id_kategori = NULL,
                                        nama_kuliner = :nama_kuliner,
                                        deskripsi = :deskripsi,
                                        harga = :harga,
                                        foto_kuliner = :foto_kuliner,
                                        status = :status
                                    WHERE id_kuliner = :id_kuliner
                                    AND id_umkm = :id_umkm
                                ";

                                $stmtSimpan = $pdo->prepare($sql);

                                $stmtSimpan->execute([
                                    'nama_kuliner' => $nama_kuliner,
                                    'deskripsi' => $deskripsi,
                                    'harga' => $harga,
                                    'foto_kuliner' => $fotoKuliner ?: null,
                                    'status' => $status,
                                    'id_kuliner' => $id_kuliner,
                                    'id_umkm' => $umkm['id_umkm']
                                ]);
                            }

                            // Menghapus kategori sebelumnya
                            $stmtHapusKategori = $pdo->prepare("
                                DELETE FROM kuliner_kategori
                                WHERE id_kuliner = :id_kuliner
                            ");

                            $stmtHapusKategori->execute([
                                'id_kuliner' => $id_kuliner
                            ]);

                            $stmtTambahKategori = $pdo->prepare("
                                INSERT INTO kuliner_kategori
                                (id_kuliner, id_kategori)
                                VALUES
                                (:id_kuliner, :id_kategori)
                            ");

                            foreach($id_kategori as $kategoriId){

                                $stmtTambahKategori->execute([
                                    'id_kuliner' => $id_kuliner,
                                    'id_kategori' => $kategoriId
                                ]);
                            }

                            $pdo->commit();

                            if($fotoBaru !== '' &&
                                $fotoLama !== '' &&
                                file_exists($folderFoto . $fotoLama)){
                                unlink($folderFoto . $fotoLama);
                            }

                            $pesan = ($_POST['id_kuliner'] ?? '') === ''
                                ? 'Kuliner berhasil ditambahkan.'
                                : 'Kuliner berhasil diperbarui.';

                            echo "<script>alert(" . json_encode($pesan) . "); window.location.href='kelola-kuliner.php';</script>";
                            exit;

                        }catch(PDOException $e){

                            if($pdo->inTransaction()){
                                $pdo->rollBack();
                            }

                            // Membersihkan foto baru jika penyimpanan gagal
                            if($fotoBaru !== '' &&
                                file_exists($folderFoto . $fotoBaru)){
                                unlink($folderFoto . $fotoBaru);
                            }

                            $pesan = 'Data kuliner gagal disimpan. Periksa struktur database dan relasi kategori.';
                            $jenis_pesan = 'danger';
                        }
                    }
                }
            }
        }
    }
}

$daftarKuliner = [];

if($umkm){

    $stmtDaftar = $pdo->prepare("
        SELECT
            k.*,
            GROUP_CONCAT(
                DISTINCT g.nama_kategori
                ORDER BY g.nama_kategori
                SEPARATOR ', '
            ) AS nama_kategori
        FROM kuliner k
        LEFT JOIN kuliner_kategori kk
            ON k.id_kuliner = kk.id_kuliner
        LEFT JOIN kategori g
            ON kk.id_kategori = g.id_kategori
        WHERE k.id_umkm = :id_umkm
        GROUP BY k.id_kuliner
        ORDER BY k.id_kuliner DESC
    ");

    $stmtDaftar->execute([
        'id_umkm' => $umkm['id_umkm']
    ]);

    $daftarKuliner = $stmtDaftar->fetchAll(PDO::FETCH_ASSOC);
}

function e($nilai){
    return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Kulineria | Kelola Kuliner</title>

    <!-- Theme Init -->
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
            } catch {}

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

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#512D1B"/>

    <meta name="title" content="KULINERIA | Kelola Kuliner" />
    <meta name="author" content="KULINERIA" />
    <meta name="description" content="Kelola informasi kuliner UMKM KULINERIA." />
    <meta name="supported-color-schemes" content="light dark" />

    <link rel="preload" href="../assets/css/adminlte.css" as="style" />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
        crossorigin="anonymous"
        media="print"
        onload="this.media = 'all'"/>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
        crossorigin="anonymous"/>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous"/>

    <link rel="stylesheet" href="../assets/css/adminlte.css" />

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

        .app-sidebar {
            background-color: var(--selat-brown) !important;
        }

        .sidebar-brand {
            background-color: var(--selat-brown);
        }

        .sidebar-brand .brand-link {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
        }

        .sidebar-menu .nav-link {
            color: #F8F2E8;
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

        .dashboard-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .dashboard-icon {
            font-size: 28px;
            color: var(--selat-caramel);
        }

        .dashboard-title {
            color: var(--selat-brown);
            font-weight: 700;
        }

        .profile-summary {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid var(--selat-beige);
        }

        .profile-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-color: var(--selat-beige);
            color: var(--selat-brown);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 42px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--selat-caramel);
            box-shadow: 0 0 0 .2rem rgba(183,122,67,.15);
        }

        /* Tampilan checkbox kategori */
        .kategori-container {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            background-color: #ffffff;
        }

        .kategori-item {
            padding: 9px 10px;
            border-radius: 6px;
            transition: background-color .2s ease;
        }

        .kategori-item:hover {
            background-color: var(--selat-beige);
        }

        .kategori-item .form-check-input {
            cursor: pointer;
            border-color: var(--selat-caramel);
        }

        .kategori-item .form-check-input:checked {
            background-color: var(--selat-brown);
            border-color: var(--selat-brown);
        }

        .kategori-item .form-check-label {
            cursor: pointer;
            color: var(--selat-brown);
            width: 100%;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- HEADER -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>

                <li class="nav-item d-none d-md-block">
                    <span class="nav-link fw-semibold">
                        Kelola Kuliner
                    </span>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle"
                       data-bs-toggle="dropdown">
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

    <!-- SIDEBAR -->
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
                        <a href="kelola-kuliner.php" class="nav-link active">
                            <i class="nav-icon bi bi-egg-fried"></i>
                            <p>Kelola Kuliner</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="komentar.php" class="nav-link">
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

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h1 class="fs-3 dashboard-title">Kelola Kuliner</h1>
                <p class="text-secondary mb-0">
                    Tambahkan dan kelola informasi makanan atau minuman dari UMKM kamu.
                </p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if($pesan !== ''): ?>
                    <div class="alert alert-<?= e($jenis_pesan) ?> alert-dismissible fade show" role="alert">
                        <?= e($pesan) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if(!$umkm): ?>

                    <div class="card dashboard-card">
                        <div class="card-body">
                            <i class="bi bi-shop fs-2" style="color:#B77A43;"></i>

                            <h5 class="dashboard-title mt-2">
                                Profil UMKM belum tersedia
                            </h5>

                            <p class="text-secondary">
                                Silakan lengkapi identitas UMKM sebelum menambahkan unggahan kuliner.
                            </p>

                            <a href="profil-umkm.php" class="btn text-white" style="background-color:#512D1B;">
                                Lengkapi Profil UMKM
                            </a>
                        </div>
                    </div>

                <?php else: ?>

                    <!-- FORM TAMBAH / EDIT -->
                    <div class="card dashboard-card mb-4">

                        <div class="card-header bg-white">
                            <h3 class="card-title dashboard-title">
                                <i class="bi bi-<?= $edit ? 'pencil-square' : 'plus-circle' ?> me-2"></i>
                                <?= $edit ? 'Ubah Informasi Kuliner' : 'Tambah Kuliner Baru' ?>
                            </h3>
                        </div>

                        <div class="card-body">

                            <form method="POST" action="" enctype="multipart/form-data">

                                <input
                                    type="hidden"
                                    name="id_kuliner"
                                    value="<?= e($edit['id_kuliner'] ?? '') ?>"
                                >

                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">
                                            Nama Kuliner <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            name="nama_kuliner"
                                            maxlength="150"
                                            placeholder="Contoh: Mendoan Banyumas"
                                            required
                                            value="<?= e($edit['nama_kuliner'] ?? '') ?>"
                                        >
                                    </div>

                                    <!-- PILIH KATEGORI DENGAN CHECKBOX -->
                                    <div class="col-md-6 mb-3">

                                        <label class="form-label">
                                            Kategori Kuliner <span class="text-danger">*</span>
                                        </label>

                                        <div class="kategori-container">

                                            <?php if(!empty($kategori)): ?>

                                                <div class="row">

                                                    <?php foreach($kategori as $kat): ?>

                                                        <div class="col-md-6 mb-2">

                                                            <div class="form-check kategori-item">

                                                                <input
                                                                    class="form-check-input"
                                                                    type="checkbox"
                                                                    name="id_kategori[]"
                                                                    id="kategori_<?= e($kat['id_kategori']) ?>"
                                                                    value="<?= e($kat['id_kategori']) ?>"
                                                                    <?= in_array(
                                                                        (string)$kat['id_kategori'],
                                                                        array_map('strval', $kategoriTerpilih),
                                                                        true
                                                                    ) ? 'checked' : '' ?>
                                                                >

                                                                <label
                                                                    class="form-check-label"
                                                                    for="kategori_<?= e($kat['id_kategori']) ?>"
                                                                >
                                                                    <?= e($kat['nama_kategori']) ?>
                                                                </label>

                                                            </div>

                                                        </div>

                                                    <?php endforeach; ?>

                                                </div>

                                            <?php else: ?>

                                                <small class="text-danger">
                                                    Belum ada kategori. Tambahkan kategori terlebih dahulu melalui pengelola kategori.
                                                </small>

                                            <?php endif; ?>

                                        </div>

                                        <small class="text-muted">
                                            Centang kategori yang sesuai. Kamu bisa memilih lebih dari satu kategori.
                                        </small>

                                    </div>

                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Deskripsi Kuliner</label>

                                    <textarea
                                        class="form-control"
                                        name="deskripsi"
                                        rows="4"
                                        placeholder="Ceritakan bahan, rasa, keunikan, atau asal kuliner ini."
                                    ><?= e($edit['deskripsi'] ?? '') ?></textarea>
                                </div>

                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Harga (Rp)</label>

                                        <input
                                            type="number"
                                            class="form-control"
                                            name="harga"
                                            min="0"
                                            step="0.01"
                                            placeholder="Contoh: 10000"
                                            value="<?= e($edit['harga'] ?? '') ?>"
                                        >

                                        <small class="text-muted">
                                            Boleh dikosongkan jika harga tidak ingin ditampilkan.
                                        </small>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status Unggahan</label>

                                        <select class="form-select" name="status">

                                            <option value="draft"
                                                <?= (($edit['status'] ?? 'draft') === 'draft') ? 'selected' : '' ?>>
                                                Draft (belum ditampilkan)
                                            </option>

                                            <option value="publikasi"
                                                <?= (($edit['status'] ?? '') === 'publikasi') ? 'selected' : '' ?>>
                                                Publikasi (ditampilkan)
                                            </option>

                                        </select>
                                    </div>

                                </div>

                                <div class="mb-4">

                                    <label class="form-label">Foto Kuliner</label>

                                    <?php if(!empty($edit['foto_kuliner']) &&
                                        file_exists($folderFoto . $edit['foto_kuliner'])): ?>

                                        <div class="mb-2">

                                            <img
                                                src="<?= $urlFoto . rawurlencode($edit['foto_kuliner']) ?>"
                                                alt="Foto kuliner saat ini"
                                                style="width:150px;height:110px;object-fit:cover;border-radius:10px;"
                                            >

                                            <p class="small text-muted mt-1 mb-0">
                                                Foto saat ini. Pilih foto baru jika ingin menggantinya.
                                            </p>

                                        </div>

                                    <?php endif; ?>

                                    <input
                                        type="file"
                                        class="form-control"
                                        name="foto_kuliner"
                                        accept="image/jpeg,image/png,image/webp"
                                    >

                                    <small class="text-muted">
                                        Format yang diterima: JPG, PNG, atau WebP.
                                    </small>

                                </div>

                                <div class="d-flex justify-content-end gap-2">

                                    <?php if($edit): ?>
                                        <a href="kelola-kuliner.php" class="btn btn-secondary">
                                            Batal
                                        </a>
                                    <?php endif; ?>

                                    <button
                                        type="submit"
                                        name="simpan_kuliner"
                                        class="btn text-white"
                                        style="background-color:#512D1B;"
                                        <?= empty($kategori) ? 'disabled' : '' ?>
                                    >
                                        <i class="bi bi-save me-1"></i>
                                        <?= $edit ? 'Simpan Perubahan' : 'Unggah Kuliner' ?>
                                    </button>

                                </div>

                            </form>
                        </div>
                    </div>

                    <!-- DAFTAR KULINER -->
                    <div class="card dashboard-card">

                        <div class="card-header bg-white">
                            <h3 class="card-title dashboard-title">
                                <i class="bi bi-card-list me-2"></i>
                                Daftar Kuliner Saya
                            </h3>
                        </div>

                        <div class="card-body">

                            <?php if(empty($daftarKuliner)): ?>

                                <div class="text-center py-5">
                                    <i class="bi bi-egg-fried fs-1 text-secondary"></i>

                                    <h5 class="dashboard-title mt-3">
                                        Belum ada unggahan kuliner
                                    </h5>

                                    <p class="text-secondary mb-0">
                                        Kuliner yang kamu tambahkan akan muncul di bagian ini.
                                    </p>
                                </div>

                            <?php else: ?>

                                <div class="table-responsive">

                                    <table class="table table-hover align-middle">

                                        <thead>
                                            <tr>
                                                <th style="width:60px;">No.</th>
                                                <th>Foto</th>
                                                <th>Nama Kuliner</th>
                                                <th>Kategori</th>
                                                <th>Harga</th>
                                                <th>Status</th>
                                                <th style="min-width:145px;">Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php $no = 1; foreach($daftarKuliner as $item): ?>

                                                <tr>

                                                    <td><?= $no++ ?></td>

                                                    <td>

                                                        <?php if(!empty($item['foto_kuliner']) &&
                                                            file_exists($folderFoto . $item['foto_kuliner'])): ?>

                                                            <img
                                                                src="<?= $urlFoto . rawurlencode($item['foto_kuliner']) ?>"
                                                                alt="<?= e($item['nama_kuliner']) ?>"
                                                                style="width:75px;height:60px;object-fit:cover;border-radius:8px;"
                                                            >

                                                        <?php else: ?>

                                                            <div
                                                                class="d-flex align-items-center justify-content-center bg-body-secondary"
                                                                style="width:75px;height:60px;border-radius:8px;"
                                                            >
                                                                <i class="bi bi-image text-secondary fs-4"></i>
                                                            </div>

                                                        <?php endif; ?>

                                                    </td>

                                                    <td>
                                                        <strong><?= e($item['nama_kuliner']) ?></strong>

                                                        <?php if(!empty($item['deskripsi'])): ?>
                                                            <div class="small text-muted">
                                                                <?= e(mb_strimwidth($item['deskripsi'], 0, 65, '...')) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </td>

                                                    <td>
                                                        <?= e($item['nama_kategori'] ?? '-') ?>
                                                    </td>

                                                    <td>
                                                        <?= ($item['harga'] !== null && $item['harga'] !== '')
                                                            ? 'Rp ' . number_format((float)$item['harga'], 0, ',', '.')
                                                            : '-' ?>
                                                    </td>

                                                    <td>

                                                        <?php if($item['status'] === 'publikasi'): ?>

                                                            <span class="badge text-bg-success">
                                                                Publikasi
                                                            </span>

                                                        <?php else: ?>

                                                            <span class="badge text-bg-secondary">
                                                                Draft
                                                            </span>

                                                        <?php endif; ?>

                                                    </td>

                                                    <td>

                                                        <a
                                                            href="kelola-kuliner.php?edit=<?= e($item['id_kuliner']) ?>"
                                                            class="btn btn-sm btn-warning"
                                                            title="Ubah"
                                                        >
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>

                                                        <form
                                                            method="POST"
                                                            action=""
                                                            class="d-inline"
                                                            onsubmit="return confirm('Yakin ingin menghapus kuliner ini?')"
                                                        >

                                                            <input
                                                                type="hidden"
                                                                name="id_kuliner"
                                                                value="<?= e($item['id_kuliner']) ?>"
                                                            >

                                                            <button
                                                                type="submit"
                                                                name="hapus"
                                                                class="btn btn-sm btn-danger"
                                                                title="Hapus"
                                                            >
                                                                <i class="bi bi-trash"></i>
                                                            </button>

                                                        </form>

                                                    </td>

                                                </tr>

                                            <?php endforeach; ?>

                                        </tbody>
                                    </table>
                                </div>

                            <?php endif; ?>

                        </div>
                    </div>

                <?php endif; ?>

            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="app-footer">
        <strong>
            Copyright &copy; 2026 KULINERIA.
        </strong>
        Semua Hak Dilindungi.
    </footer>

</div>

<!-- SCRIPTS -->
<script
    src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
    crossorigin="anonymous"
></script>

<script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"
></script>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    crossorigin="anonymous"
></script>

<script src="../assets/js/adminlte.js"></script>

<script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';

    const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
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
                    clickScroll: Default.scrollbarClickScroll,
                },
            });
        }
    });
</script>

</body>
</html>
