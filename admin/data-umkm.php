<?php
error_reporting(0);
session_start();

if (!isset($_SESSION['admin'])) {
    header("location: ../");
    exit;
}

require_once '../config.php';
$db = new Database();
$pdo = $db->getConnection();

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->query(
    "SELECT umkm.id_umkm, umkm.nama_umkm, umkm.alamat, umkm.kecamatan,
            umkm.kabupaten, umkm.provinsi, umkm.nomor_telepon,
            umkm.email_umkm, umkm.status, users.nama AS nama_pemilik
     FROM umkm
     INNER JOIN users ON umkm.id_user = users.id_user
     ORDER BY umkm.id_umkm DESC"
);
$umkms = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#512D1B">
  <title>KULINERIA | Data UMKM</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../assets/css/adminlte.css">
  <style>
    :root {
      --selat-brown: #512D1B;
      --selat-caramel: #B77A43;
      --selat-ivory: #F8F2E8;
    }
    body, .app-main {
      background: var(--selat-ivory);
    }

    .app-header {
      background: #fff !important;
    }

    .app-sidebar, .sidebar-brand {
      background: var(--selat-brown) !important;
    }

    .sidebar-brand .brand-link {
      color:#fff;
      font-size:22px;
      font-weight:700;
    }

    .sidebar-menu .nav-link {
      color:var(--selat-ivory);
      border-radius:6px;
      margin:3px 8px;
    }

    .sidebar-menu .nav-link.active,
    .sidebar-menu .nav-link:hover {
      background:var(--selat-caramel);
      color:#fff;
    }

    .page-title {
      color:var(--selat-brown);
      font-weight:700;
    }

    .content-card {
      border:0;
      border-radius:10px;
      box-shadow:0 2px 8px rgba(0,0,0,.06);
    }

    .table td, .table th {
      vertical-align:middle;
    }

    .btn-kulineria {
      background:var(--selat-brown);
      color:#fff
    }

    .btn-kulineria:hover {
      background:var(--selat-caramel);
      color:#fff;
    }

    .table-photo {
      width:55px;
      height:45px;
      object-fit:cover;
      border-radius:6px;
    }
  </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
        </li>
        <li class="nav-item d-none d-md-block"><span class="nav-link fw-semibold">ADMIN KULINERIA</span></li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <span class="nav-link"><i class="bi bi-person-circle me-1"></i>Administrator</span>
        </li>
      </ul>
    </div>
  </nav>

  <aside class="app-sidebar shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="index.php" class="brand-link"><span class="brand-text">KULINERIA</span></a>
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-3">
        <ul class="nav sidebar-menu flex-column" role="menu">
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <i class="nav-icon bi bi-grid"></i><p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="data-user.php" class="nav-link">
              <i class="nav-icon bi bi-people"></i><p>Data User</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="data-konsumen.php" class="nav-link">
              <i class="nav-icon bi bi-person"></i><p>Data Konsumen</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="data-umkm.php" class="nav-link active">
              <i class="nav-icon bi bi-shop"></i><p>Data UMKM</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="verifikasi-umkm.php" class="nav-link">
              <i class="nav-icon bi bi-patch-check"></i><p>Verifikasi UMKM</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../logout.php" class="nav-link">
              <i class="nav-icon bi bi-box-arrow-right"></i><p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <h1 class="fs-3 page-title">Data UMKM</h1>
        <p class="text-secondary mb-0">Menampilkan seluruh UMKM beserta informasi pemilik dan lokasinya.</p>
      </div>
    </div>
    <div class="app-content">
      <div class="container-fluid">
        
<div class="card content-card">
  <div class="card-header bg-white">
    <h3 class="card-title page-title"><i class="bi bi-shop me-2"></i>Seluruh UMKM</h3>
    <span class="badge text-bg-secondary float-end"><?= count($umkms) ?> UMKM</span>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-hover">
      <thead>
        <tr><th>No.</th><th>Nama UMKM</th><th>Pemilik</th><th>Lokasi</th><th>Telepon</th><th>Status</th></tr>
      </thead>
      <tbody>
      <?php if ($umkms): $no=1; foreach ($umkms as $item): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= e($item['nama_umkm']) ?></td>
          <td><?= e($item['nama_pemilik']) ?></td>
          <td><?= e(implode(', ', array_filter([$item['kecamatan'], $item['kabupaten'], $item['provinsi']]))) ?></td>
          <td><?= e($item['nomor_telepon']) ?></td>
          <td><span class="badge <?= ($item['status'] ?? '') === 'disetujui' ? 'text-bg-success' : (($item['status'] ?? '') === 'ditolak' ? 'text-bg-danger' : 'text-bg-warning') ?>"><?= e($item['status'] ?? 'belum diatur') ?></span></td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="6" class="text-center text-secondary">Belum ada data UMKM.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

      </div>
    </div>
  </main>
  <footer class="app-footer">
    <strong>Copyright &copy; 2026 KULINERIA.</strong> Semua Hak Dilindungi.
  </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="../assets/js/adminlte.js"></script>
</body>
</html>
