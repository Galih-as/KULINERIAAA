
<?php
session_start();

if (!isset($_SESSION['owner'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';

$db = new Database();
$id_user = $_SESSION['id_user'];

$umkm = $db->get("umkm", [
    'id_user' => $id_user
]);

$umkm = $umkm ?: [];

if (isset($_POST['simpan'])) {

    $nama_umkm = trim($_POST['nama_umkm'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $kecamatan = trim($_POST['kecamatan'] ?? '');
    $kabupaten = trim($_POST['kabupaten'] ?? '');
    $provinsi = trim($_POST['provinsi'] ?? '');
    $nomor_telepon = trim($_POST['nomor_telepon'] ?? '');
    $email_umkm = trim($_POST['email_umkm'] ?? '');

    $foto_umkm = $umkm['foto_umkm'] ?? '';
    $namafile = '';

    if (isset($_FILES['foto_umkm']) && $_FILES['foto_umkm']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['foto_umkm']['error'] !== UPLOAD_ERR_OK) {
            echo "<script>alert('Terjadi kesalahan saat mengunggah foto!');</script>";
            exit;
        }

        $tfile = $_FILES['foto_umkm'];
        $tipefile = mime_content_type($tfile['tmp_name']);

        $ekstensi = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($ekstensi[$tipefile])) {
            echo "<script>alert('Format foto harus JPG, PNG, atau WebP!');</script>";
            exit;
        }

        $namafile = uniqid('umkm_') . '.' . $ekstensi[$tipefile];

        $folder = __DIR__ . '/../data_image/fp_umkm/';

        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $tujuan = $folder . $namafile;

        if (!move_uploaded_file($tfile['tmp_name'], $tujuan)) {
            echo "<script>alert('Foto gagal diunggah!');</script>";
            exit;
        }

        $foto_umkm = $namafile;
    }

    $data_umkm = [
        'nama_umkm' => $nama_umkm,
        'deskripsi' => $deskripsi,
        'alamat' => $alamat,
        'kecamatan' => $kecamatan,
        'kabupaten' => $kabupaten,
        'provinsi' => $provinsi,
        'nomor_telepon' => $nomor_telepon,
        'email_umkm' => $email_umkm,
        'foto_umkm' => $foto_umkm
    ];

    if (empty($umkm)) {

        $data_umkm['id_user'] = $id_user;
        $data_umkm['status'] = 'menunggu';

        $hasil = $db->insert("umkm", $data_umkm);

    } else {

        if (($umkm['status'] ?? 'menunggu') === 'ditolak') {
            $data_umkm['status'] = 'menunggu';
        }

        $hasil = $db->save("umkm", $data_umkm, [
            'id_user' => $id_user
        ]);
    }

    if ($hasil) {

        if ($namafile !== '' && !empty($umkm['foto_umkm'])) {

            $folder = __DIR__ . '/../data_image/fp_umkm/';
            $foto_lama = $folder . $umkm['foto_umkm'];

            if (file_exists($foto_lama)) {
                unlink($foto_lama);
            }
        }

        echo "<script>
            alert('Profil UMKM berhasil disimpan!');
            window.location.assign('profil-umkm.php');
        </script>";
        exit;

    } else {

        echo "<script>alert('Data UMKM gagal disimpan ke database!');</script>";

        if ($namafile !== '') {
            $file_baru = __DIR__ . '/../data_image/fp_umkm/' . $namafile;

            if (file_exists($file_baru)) {
                unlink($file_baru);
            }
        }
    }

    $umkm = $db->get("umkm", [
        'id_user' => $id_user
    ]);

    $umkm = $umkm ?: [];
}

$status_umkm = $umkm['status'] ?? 'belum_terdaftar';

$status_label = [
    'menunggu' => 'Menunggu Persetujuan',
    'disetujui' => 'Disetujui Admin',
    'ditolak' => 'Ditolak Admin',
    'belum_terdaftar' => 'Belum Mengajukan Profil'
];

$status_class = [
    'menunggu' => 'warning',
    'disetujui' => 'success',
    'ditolak' => 'danger',
    'belum_terdaftar' => 'secondary'
];

$keterangan_status = [
    'menunggu' => 'Profil UMKM kamu sedang diperiksa oleh admin. Silakan menunggu proses verifikasi.',
    'disetujui' => 'Selamat! Profil UMKM kamu telah disetujui dan dapat ditampilkan kepada pengunjung.',
    'ditolak' => 'Profil UMKM kamu belum disetujui. Silakan perbaiki informasi usaha, lalu simpan kembali untuk mengajukan verifikasi ulang.',
    'belum_terdaftar' => 'Lengkapi informasi usaha dan simpan profil untuk mengajukan pendaftaran UMKM.'
];
?>

<!doctype html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Kulineria | Profil UMKM</title>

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
            } catch {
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

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#512D1B"/>
    <meta name="title" content="KULINERIA | Profil UMKM" />
    <meta name="author" content="KULINERIA" />
    <meta name="description" content="Kelola informasi profil UMKM KULINERIA." />
    <meta name="supported-color-schemes" content="light dark" />

    <link rel="preload" href="../assets/css/adminlte.css" as="style" />

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
        integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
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

        .form-control:focus {
            border-color: var(--selat-caramel);
            box-shadow: 0 0 0 .2rem rgba(183,122,67,.15);
        }

        html[data-bs-theme="dark"] body,
        html[data-bs-theme="dark"] .app-main {
            background-color: #1f2328 !important;
        }

        html[data-bs-theme="dark"] .app-header {
            background-color: #292e35 !important;
        }

        html[data-bs-theme="dark"] .dashboard-title {
            color: #f3d5b5;
        }

        html[data-bs-theme="dark"] .profile-summary,
        html[data-bs-theme="dark"] .dashboard-card {
            background-color: #292e35;
            color: #f1f1f1;
        }

        html[data-bs-theme="dark"] .dashboard-card .card-header {
            background-color: #292e35 !important;
            border-bottom-color: #454b54;
        }

        html[data-bs-theme="dark"] .text-secondary,
        html[data-bs-theme="dark"] .text-muted {
            color: #b8bec7 !important;
        }

        html[data-bs-theme="dark"] .form-control {
            background-color: #343a40;
            border-color: #555d66;
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .form-control::placeholder {
            color: #adb5bd;
        }

        html[data-bs-theme="dark"] .profile-placeholder {
            background-color: #454b54;
            color: #f3d5b5;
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
                        <span class="nav-link fw-semibold">
                            Profil UMKM
                        </span>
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
                            <a href="profil-umkm.php" class="nav-link active">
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

        <main class="app-main">

            <div class="app-content-header">
                <div class="container-fluid">
                    <h1 class="fs-3 dashboard-title">Profil UMKM</h1>
                    <p class="text-secondary mb-0">
                        Kelola informasi dan identitas usaha kamu.
                    </p>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    <div class="card profile-summary mb-4">
                        <div class="card-body">
                            <div class="row align-items-center">

                                <div class="col-md-2 text-center mb-3 mb-md-0">
                                    <?php if (!empty($umkm['foto_umkm']) && file_exists(__DIR__ . '/../data_image/fp_umkm/' . $umkm['foto_umkm'])): ?>
                                        <img
                                            src="../data_image/fp_umkm/<?= htmlspecialchars($umkm['foto_umkm']) ?>"
                                            alt="Logo UMKM"
                                            class="profile-photo">
                                    <?php else: ?>
                                        <div class="profile-placeholder">
                                            <i class="bi bi-shop"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-10">
                                    <h4 class="dashboard-title mb-2">
                                        <?= htmlspecialchars($umkm['nama_umkm'] ?? 'Nama UMKM belum diisi') ?>
                                    </h4>

                                    <p class="text-secondary mb-2">
                                        <i class="bi bi-geo-alt me-1"></i>
                                        <?= htmlspecialchars($umkm['kecamatan'] ?? '-') ?>,
                                        <?= htmlspecialchars($umkm['kabupaten'] ?? '-') ?>,
                                        <?= htmlspecialchars($umkm['provinsi'] ?? '-') ?>
                                    </p>

                                    <p class="mb-0">
                                        <?= htmlspecialchars($umkm['deskripsi'] ?? 'Deskripsi usaha belum diisi.') ?>
                                    </p>

                                    <div class="mt-3">
                                        <span class="badge text-bg-<?= $status_class[$status_umkm] ?? 'secondary' ?>">
                                            <?= htmlspecialchars($status_label[$status_umkm] ?? 'Status Tidak Diketahui') ?>
                                        </span>

                                        <p class="text-secondary small mt-2 mb-0">
                                            <?= htmlspecialchars($keterangan_status[$status_umkm] ?? '') ?>
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card dashboard-card">
                        <div class="card-header bg-white">
                            <h3 class="card-title dashboard-title">
                                <i class="bi bi-shop me-2"></i>
                                Informasi Usaha
                            </h3>
                        </div>

                        <div class="card-body">

                            <form method="POST" action="" enctype="multipart/form-data">

                                <h5 class="dashboard-title mb-3">
                                    Identitas UMKM
                                </h5>

                                <div class="mb-3">
                                    <label class="form-label">Nama UMKM</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="Masukkan nama UMKM"
                                        name="nama_umkm"
                                        value="<?= htmlspecialchars($umkm['nama_umkm'] ?? '') ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Deskripsi Usaha</label>
                                    <textarea
                                        class="form-control"
                                        rows="4"
                                        placeholder="Ceritakan tentang usaha kamu"
                                        name="deskripsi"><?= htmlspecialchars($umkm['deskripsi'] ?? '') ?></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Foto atau Logo UMKM</label>

                                    <?php if (!empty($umkm['foto_umkm']) && file_exists(__DIR__ . '/../data_image/fp_umkm/' . $umkm['foto_umkm'])): ?>
                                        <div class="mb-3">
                                            <img
                                                src="../data_image/fp_umkm/<?= htmlspecialchars($umkm['foto_umkm']) ?>"
                                                alt="Foto UMKM saat ini"
                                                style="width:150px; height:150px; object-fit:cover; border-radius:10px;">

                                            <p class="text-muted small mt-2">
                                                Foto saat ini. Pilih gambar baru jika ingin menggantinya.
                                            </p>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-muted small">
                                            Belum ada foto atau logo UMKM.
                                        </p>
                                    <?php endif; ?>

                                    <input
                                        type="file"
                                        class="form-control"
                                        accept="image/jpeg,image/png,image/webp"
                                        name="foto_umkm">
                                </div>

                                <hr>

                                <h5 class="dashboard-title mb-3">
                                    Alamat dan Kontak
                                </h5>

                                <div class="mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea
                                        class="form-control"
                                        rows="3"
                                        placeholder="Masukkan alamat lengkap"
                                        name="alamat"><?= htmlspecialchars($umkm['alamat'] ?? '') ?></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Kecamatan</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="Kecamatan"
                                            name="kecamatan"
                                            value="<?= htmlspecialchars($umkm['kecamatan'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Kabupaten/Kota</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="Kabupaten/Kota"
                                            name="kabupaten"
                                            value="<?= htmlspecialchars($umkm['kabupaten'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Provinsi</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="Provinsi"
                                            name="provinsi"
                                            value="<?= htmlspecialchars($umkm['provinsi'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nomor WhatsApp</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="08xxxxxxxxxx"
                                            name="nomor_telepon"
                                            value="<?= htmlspecialchars($umkm['nomor_telepon'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input
                                            type="email"
                                            class="form-control"
                                            placeholder="email@gmail.com"
                                            name="email_umkm"
                                            value="<?= htmlspecialchars($umkm['email_umkm'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="text-end mt-3">
                                    <button
                                        type="submit"
                                        name="simpan"
                                        class="btn text-white"
                                        style="background-color:#512D1B;">
                                        <i class="bi bi-save me-1"></i>
                                        Simpan Perubahan
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </main>

        <footer class="app-footer">
            <strong>
                Copyright &copy; 2026 KULINERIA.
            </strong>
            Semua Hak Dilindungi.
        </footer>

    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous">
    </script>

    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous">
    </script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        crossorigin="anonymous">
    </script>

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
