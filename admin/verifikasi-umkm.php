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

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_umkm = filter_input(INPUT_POST, 'id_umkm', FILTER_VALIDATE_INT);
    $aksi = $_POST['aksi'] ?? '';
    $status_baru = ($aksi === 'setujui') ? 'disetujui' : (($aksi === 'tolak') ? 'ditolak' : '');

    if ($id_umkm && $status_baru !== '') {
        $update = $pdo->prepare("UPDATE umkm SET status = ? WHERE id_umkm = ?");
        $update->execute([$status_baru, $id_umkm]);
        $pesan = "Status UMKM berhasil diperbarui.";
    }
}

$stmt = $pdo->query(
    "SELECT umkm.id_umkm, umkm.nama_umkm, umkm.deskripsi, umkm.alamat,
            umkm.kecamatan, umkm.kabupaten, umkm.provinsi,
            umkm.nomor_telepon, umkm.email_umkm, umkm.foto_umkm,
            users.nama AS nama_pemilik
     FROM umkm
     INNER JOIN users ON umkm.id_user = users.id_user
     WHERE umkm.status = 'menunggu'
     ORDER BY umkm.id_umkm DESC"
);
$umkm_menunggu = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#512D1B">
  <title>KULINERIA | Verifikasi UMKM</title>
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
      color:#fff; 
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
            <a href="data-umkm.php" class="nav-link">
              <i class="nav-icon bi bi-shop"></i><p>Data UMKM</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="verifikasi-umkm.php" class="nav-link active">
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
        <h1 class="fs-3 page-title">Verifikasi UMKM</h1>
        <p class="text-secondary mb-0">Periksa informasi UMKM sebelum menyetujui atau menolak pendaftarannya.</p>
      </div>
    </div>
    <div class="app-content">
      <div class="container-fluid">
        
<?php if ($pesan !== ''): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= e($pesan) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
<div class="card content-card">
  <div class="card-header bg-white">
    <h3 class="card-title page-title"><i class="bi bi-patch-check me-2"></i>Pengajuan UMKM</h3>
    <span class="badge text-bg-warning float-end"><?= count($umkm_menunggu) ?> menunggu</span>
  </div>
  <div class="card-body">
    <?php if ($umkm_menunggu): ?>
      <?php foreach ($umkm_menunggu as $item): ?>
        <div class="border rounded p-3 mb-3">
          <div class="d-flex justify-content-between flex-wrap gap-2">
            <h5 class="page-title mb-2"><?= e($item['nama_umkm']) ?></h5>
            <span class="badge text-bg-warning align-self-start">Menunggu</span>
          </div>
          <p class="mb-1"><strong>Pemilik:</strong> <?= e($item['nama_pemilik']) ?></p>
          <p class="mb-1"><strong>Alamat:</strong> <?= e($item['alamat']) ?></p>
          <p class="mb-1"><strong>Wilayah:</strong> <?= e(implode(', ', array_filter([$item['kecamatan'], $item['kabupaten'], $item['provinsi']]))) ?></p>
          <p class="mb-1"><strong>Telepon:</strong> <?= e($item['nomor_telepon']) ?></p>
          <p class="mb-1"><strong>Email:</strong> <?= e($item['email_umkm']) ?></p>
          <?php if (!empty($item['deskripsi'])): ?>
            <p class="mb-3"><strong>Deskripsi:</strong> <?= nl2br(e($item['deskripsi'])) ?></p>
          <?php endif; ?>
          <div class="d-flex gap-2 mt-3">
            <form method="post" onsubmit="return confirm('Setujui pendaftaran UMKM ini?')">
              <input type="hidden" name="id_umkm" value="<?= (int)$item['id_umkm'] ?>">
              <button class="btn btn-success btn-sm" name="aksi" value="setujui" type="submit">
                <i class="bi bi-check-circle me-1"></i>Setujui
              </button>
            </form>
            <form method="post" onsubmit="return confirm('Tolak pendaftaran UMKM ini?')">
              <input type="hidden" name="id_umkm" value="<?= (int)$item['id_umkm'] ?>">
              <button class="btn btn-outline-danger btn-sm" name="aksi" value="tolak" type="submit">
                <i class="bi bi-x-circle me-1"></i>Tolak
              </button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-secondary mb-0">Tidak ada pengajuan UMKM yang menunggu persetujuan.</p>
    <?php endif; ?>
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
