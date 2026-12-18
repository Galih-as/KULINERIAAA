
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

$total_user = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$total_umkm = (int) $pdo->query("SELECT COUNT(*) FROM umkm")->fetchColumn();

$total_umkm_menunggu = (int) $pdo->query(
    "SELECT COUNT(*) FROM umkm WHERE status = 'menunggu'"
)->fetchColumn();

$total_kuliner = (int) $pdo->query("SELECT COUNT(*) FROM kuliner")->fetchColumn();

$stmt = $pdo->query(
    "SELECT id_user, nama, role FROM users ORDER BY id_user DESC LIMIT 5"
);
$user_terbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query(
    "SELECT umkm.id_umkm, umkm.nama_umkm, umkm.kabupaten, umkm.status,
            users.nama AS nama_pemilik
     FROM umkm
     INNER JOIN users ON umkm.id_user = users.id_user
     ORDER BY umkm.id_umkm DESC
     LIMIT 5"
);
$umkm_terbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query(
    "SELECT kuliner.id_kuliner, kuliner.nama_kuliner, kuliner.status,
            umkm.nama_umkm
     FROM kuliner
     INNER JOIN umkm ON kuliner.id_umkm = umkm.id_umkm
     ORDER BY kuliner.id_kuliner DESC
     LIMIT 5"
);
$kuliner_terbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#512D1B" />
  <title>KULINERIA | Dashboard Admin</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="../assets/css/adminlte.css"/>

  <style>
    :root {
      --selat-brown: #512D1B;
      --selat-caramel: #B77A43;
      --selat-ivory: #F8F2E8;
    }

    body, .app-main {
      background-color: var(--selat-ivory);
    }

    .app-header {
      background-color: #fff !important;
    }

    .app-sidebar, .sidebar-brand {
      background-color: var(--selat-brown) !important;
    }

    .sidebar-brand .brand-link {
      color: #fff;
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
      color: #fff;
    }

    .dashboard-title {
      color: var(--selat-brown);
      font-weight: 700;
    }

    .dashboard-card {
      border: 0;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,.06);
    }

    .dashboard-icon {
      font-size: 30px;
      color: var(--selat-caramel);
    }

    .table td, .table th {
      vertical-align: middle;
    }

    .status-badge {
      text-transform: capitalize;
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
          <span class="nav-link fw-semibold">Dashboard Admin</span>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-5"></i>
            <span class="d-none d-md-inline">Administrator</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a href="../logout.php" class="dropdown-item text-danger">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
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
        <ul class="nav sidebar-menu flex-column" role="menu">
          <li class="nav-item">
            <a href="index.php" class="nav-link active">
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
        <h1 class="fs-3 dashboard-title">Dashboard</h1>
        <p class="text-secondary mb-0">
          Selamat datang di halaman pengelolaan KULINERIA.
        </p>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">

        <div class="row">
          <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <p class="text-secondary mb-1">Total User</p>
                    <h3 class="dashboard-title"><?= $total_user ?></h3>
                  </div>
                  <i class="bi bi-people dashboard-icon"></i>
                </div>
                <small class="text-secondary">Seluruh akun yang terdaftar.</small>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <p class="text-secondary mb-1">Total UMKM</p>
                    <h3 class="dashboard-title"><?= $total_umkm ?></h3>
                  </div>
                  <i class="bi bi-shop dashboard-icon"></i>
                </div>
                <small class="text-secondary">Seluruh UMKM yang terdaftar.</small>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <p class="text-secondary mb-1">UMKM Menunggu</p>
                    <h3 class="dashboard-title"><?= $total_umkm_menunggu ?></h3>
                  </div>
                  <i class="bi bi-hourglass-split dashboard-icon"></i>
                </div>
                <small class="text-secondary">Menunggu persetujuan admin.</small>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <p class="text-secondary mb-1">Total Kuliner</p>
                    <h3 class="dashboard-title"><?= $total_kuliner ?></h3>
                  </div>
                  <i class="bi bi-egg-fried dashboard-icon"></i>
                </div>
                <small class="text-secondary">Seluruh kuliner yang terdaftar.</small>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-2">
          <div class="col-lg-6">
            <div class="card dashboard-card">
              <div class="card-header bg-white">
                <h3 class="card-title dashboard-title">
                  <i class="bi bi-people me-2"></i>User Terdaftar
                </h3>
              </div>
              <div class="card-body table-responsive">
                <table class="table table-hover mb-0">
                  <thead>
                    <tr><th>ID</th><th>Nama</th><th>Role</th></tr>
                  </thead>
                  <tbody>
                    <?php if ($user_terbaru): ?>
                      <?php foreach ($user_terbaru as $user): ?>
                        <tr>
                          <td><?= (int) $user['id_user'] ?></td>
                          <td><?= htmlspecialchars($user['nama']) ?></td>
                          <td>
                            <span class="badge text-bg-secondary">
                              <?= htmlspecialchars($user['role']) ?>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr><td colspan="3" class="text-center text-secondary">Belum ada user.</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
              <div class="card-footer bg-white">
                <a href="data-user.php" class="text-decoration-none" style="color:#512D1B;">
                  Lihat Semua User <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card dashboard-card">
              <div class="card-header bg-white">
                <h3 class="card-title dashboard-title">
                  <i class="bi bi-shop me-2"></i>UMKM Terdaftar
                </h3>
              </div>
              <div class="card-body table-responsive">
                <table class="table table-hover mb-0">
                  <thead>
                    <tr><th>Nama UMKM</th><th>Pemilik</th><th>Status</th></tr>
                  </thead>
                  <tbody>
                    <?php if ($umkm_terbaru): ?>
                      <?php foreach ($umkm_terbaru as $item): ?>
                        <tr>
                          <td><?= htmlspecialchars($item['nama_umkm']) ?></td>
                          <td><?= htmlspecialchars($item['nama_pemilik']) ?></td>
                          <td>
                            <span class="badge <?= $item['status'] === 'disetujui' ? 'text-bg-success' : 'text-bg-warning' ?> status-badge">
                              <?= htmlspecialchars($item['status']) ?>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr><td colspan="3" class="text-center text-secondary">Belum ada UMKM.</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
              <div class="card-footer bg-white">
                <a href="data-umkm.php" class="text-decoration-none" style="color:#512D1B;">
                  Lihat Semua UMKM <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-2">
          <div class="col-12">
            <div class="card dashboard-card">
              <div class="card-header bg-white">
                <h3 class="card-title dashboard-title">
                  <i class="bi bi-egg-fried me-2"></i>Kuliner Terbaru
                </h3>
              </div>
              <div class="card-body table-responsive">
                <table class="table table-hover mb-0">
                  <thead>
                    <tr><th>ID</th><th>Nama Kuliner</th><th>UMKM</th><th>Status</th></tr>
                  </thead>
                  <tbody>
                    <?php if ($kuliner_terbaru): ?>
                      <?php foreach ($kuliner_terbaru as $item): ?>
                        <tr>
                          <td><?= (int) $item['id_kuliner'] ?></td>
                          <td><?= htmlspecialchars($item['nama_kuliner']) ?></td>
                          <td><?= htmlspecialchars($item['nama_umkm']) ?></td>
                          <td>
                            <span class="badge <?= $item['status'] === 'publikasi' ? 'text-bg-success' : 'text-bg-warning' ?>">
                              <?= htmlspecialchars($item['status']) ?>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr><td colspan="4" class="text-center text-secondary">Belum ada data kuliner.</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>

  <footer class="app-footer">
    <strong>Copyright &copy; 2026 KULINERIA.</strong>
    Semua Hak Dilindungi.
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="../assets/js/adminlte.js"></script>
</body>
</html>
