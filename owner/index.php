<?php
error_reporting(0);
session_start();

if(!isset($_SESSION['owner'])){
  header("location: ../");
  exit;
}

require_once '../config.php';
$db=new Database();
$pdo=$db->getConnection();
$id_user=$_SESSION['id_user'];

$umkm=$db->get("umkm", ['id_user'=>$id_user]);
$id_umkm=$umkm['id_umkm'] ?? 0;

$stmt=$pdo->prepare("SELECT COUNT(*) FROM kuliner WHERE id_umkm=? AND status='publikasi'");
$stmt->execute([$id_umkm]);
$total_publikasi=$stmt->fetchColumn();

$stmt=$pdo->prepare("SELECT COUNT(*) FROM komentar INNER JOIN kuliner ON komentar.id_kuliner=kuliner.id_kuliner WHERE kuliner.id_umkm=?");
$stmt->execute([$id_umkm]);
$total_komentar=$stmt->fetchColumn();

$stmt=$pdo->prepare("SELECT COUNT(*) FROM komentar INNER JOIN kuliner ON komentar.id_kuliner=kuliner.id_kuliner WHERE kuliner.id_umkm=? AND NOT EXISTS (SELECT 1 FROM balasan_komentar WHERE balasan_komentar.id_komentar=komentar.id_komentar)");
$stmt->execute([$id_umkm]);
$total_belum_dibalas=$stmt->fetchColumn();

$stmt=$pdo->prepare("SELECT id_kuliner,nama_kuliner,status,foto_kuliner FROM kuliner WHERE id_umkm=? ORDER BY id_kuliner DESC LIMIT 5");
$stmt->execute([$id_umkm]);
$kuliner_terbaru=$stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt=$pdo->prepare("SELECT komentar.id_komentar, komentar.isi_komentar, komentar.rating, users.nama, kuliner.nama_kuliner FROM komentar INNER JOIN kuliner ON komentar.id_kuliner=kuliner.id_kuliner INNER JOIN users ON komentar.id_user=users.id_user WHERE kuliner.id_umkm=? ORDER BY komentar.id_komentar DESC LIMIT 5");
$stmt->execute([$id_umkm]);
$komentar_terbaru=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="id">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Kulineria | Dashboard Owner</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;
        if (root.getAttribute('data-lte-color-mode') === 'off') return;
        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try { stored = localStorage.getItem(STORAGE_KEY); } catch {}
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') resolved = stored;
        else if (authored === 'dark' || authored === 'light') resolved = authored;
        else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) resolved = 'dark';
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) root.setAttribute('data-lte-theme-resolved', '');
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#512D1B"/>
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE 4 | Starter Page" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description" content="AdminLTE dashboard KULINERIA." />
    <meta name="keywords" content="KULINERIA, dashboard UMKM, AdminLTE, Bootstrap 5" />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="../assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo=" crossorigin="anonymous" media="print" onload="this.media = 'all'" />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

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

      .table td, .table th { 
        vertical-align: middle; 
      }

      .kuliner-thumb { 
        width: 48px; 
        height: 48px; 
        object-fit: cover; 
        border-radius: 7px; 
      }
    </style>
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
            <li class="nav-item d-none d-md-block">
              <span class="nav-link fw-semibold">Dashboard Penjual</span>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5"></i>
                <span class="d-none d-md-inline">Pemilik UMKM</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><hr class="dropdown-divider"></li>
                <li><a href="../logout.php" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>

      <aside class="app-sidebar shadow" data-bs-theme="dark">
        <!-- Logo KULINERIA -->
        <div class="sidebar-brand">
          <a href="index.php" class="brand-link"><span class="brand-text">KULINERIA</span></a>
        </div>
        <!-- Sidebar Menu -->
        <div class="sidebar-wrapper">
          <nav class="mt-3">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
              <li class="nav-item"><a href="index.php" class="nav-link active"><i class="nav-icon bi bi-grid"></i><p>Dashboard</p></a></li>
              <li class="nav-item"><a href="profil-umkm.php" class="nav-link"><i class="nav-icon bi bi-shop"></i><p>Profil UMKM</p></a></li>
              <li class="nav-item"><a href="kelola-kuliner.php" class="nav-link"><i class="nav-icon bi bi-egg-fried"></i><p>Kelola Kuliner</p></a></li>
              <li class="nav-item"><a href="komentar.php" class="nav-link"><i class="nav-icon bi bi-chat-left-text"></i><p>Komentar dan Ulasan</p></a></li>
              <li class="nav-item"><a href="../logout.php" class="nav-link"><i class="nav-icon bi bi-box-arrow-right"></i><p>Logout</p></a></li>
            </ul>
          </nav>
        </div>
      </aside>
      <!--end::Sidebar-->

      <!--begin::App Main-->
      <main class="app-main">
        <!-- Judul Halaman -->
        <div class="app-content-header">
          <div class="container-fluid">
            <h1 class="fs-3 dashboard-title">Dashboard</h1>
            <p class="text-secondary mb-0">Selamat datang di halaman pengelolaan UMKM KULINERIA.</p>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            <!-- Ringkasan Dashboard -->
            <div class="row">
              <div class="col-lg-4 col-md-6">
                <div class="card dashboard-card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <p class="text-secondary mb-1">Kuliner Dipublikasikan</p>
                        <h3 class="dashboard-title"><?= (int)$total_publikasi ?></h3>
                      </div>
                      <i class="bi bi-egg-fried dashboard-icon"></i>
                    </div>
                    <small class="text-secondary">Jumlah informasi kuliner yang ditampilkan.</small>
                  </div>
                </div>
              </div>

              <div class="col-lg-4 col-md-6">
                <div class="card dashboard-card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <p class="text-secondary mb-1">Total Komentar</p>
                        <h3 class="dashboard-title"><?= (int)$total_komentar ?></h3>
                      </div>
                      <i class="bi bi-chat-left-text dashboard-icon"></i>
                    </div>
                    <small class="text-secondary">Komentar dan ulasan dari konsumen.</small>
                  </div>
                </div>
              </div>

              <div class="col-lg-4 col-md-6">
                <div class="card dashboard-card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <p class="text-secondary mb-1">Belum Dibalas</p>
                        <h3 class="dashboard-title"><?= (int)$total_belum_dibalas ?></h3>
                      </div>
                      <i class="bi bi-chat-dots dashboard-icon"></i>
                    </div>
                    <small class="text-secondary">Komentar yang menunggu tanggapan.</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Informasi Dashboard -->
            <div class="row mt-2">
              <div class="col-lg-7">
                <div class="card dashboard-card">
                  <div class="card-header bg-white">
                    <h3 class="card-title dashboard-title"><i class="bi bi-shop me-2"></i>Kuliner Terbaru</h3>
                  </div>
                  <div class="card-body">
                    <?php if(!empty($kuliner_terbaru)): ?>
                      <div class="table-responsive">
                        <table class="table table-hover mb-0">
                          <thead>
                            <tr><th>Foto</th><th>Nama Kuliner</th><th>Status</th></tr>
                          </thead>
                          <tbody>
                            <?php foreach($kuliner_terbaru as $item): ?>
                              <tr>
                                <td>
                                  <?php if(!empty($item['foto_kuliner'])): ?>
                                    <img class="kuliner-thumb" src="../data_image/fp_kuliner/<?= htmlspecialchars($item['foto_kuliner']) ?>" alt="Foto kuliner">
                                  <?php else: ?>
                                    <i class="bi bi-image text-secondary fs-3"></i>
                                  <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($item['nama_kuliner']) ?></td>
                                <td>
                                  <?php if($item['status']==='publikasi'): ?>
                                    <span class="badge text-bg-success">Dipublikasi</span>
                                  <?php else: ?>
                                    <span class="badge text-bg-secondary">Draft</span>
                                  <?php endif; ?>
                                </td>
                              </tr>
                            <?php endforeach; ?>
                          </tbody>
                        </table>
                      </div>
                    <?php else: ?>
                      <p class="text-secondary mb-0">Belum ada data kuliner. Tambahkan informasi kuliner UMKM melalui menu Kelola Kuliner.</p>
                    <?php endif; ?>
                  </div>
                  <div class="card-footer bg-white">
                    <a href="kelola-kuliner.php" class="text-decoration-none" style="color: #512D1B;">Kelola Kuliner <i class="bi bi-arrow-right"></i></a>
                  </div>
                </div>
              </div>

              <div class="col-lg-5">
                <div class="card dashboard-card">
                  <div class="card-header bg-white">
                    <h3 class="card-title dashboard-title"><i class="bi bi-chat-left-text me-2"></i>Komentar Terbaru</h3>
                  </div>
                  <div class="card-body">
                    <?php if(!empty($komentar_terbaru)): ?>
                      <?php foreach($komentar_terbaru as $kom): ?>
                        <div class="mb-3">
                          <div class="d-flex justify-content-between align-items-start">
                            <strong><?= htmlspecialchars($kom['nama']) ?></strong>
                            <?php if($kom['rating'] !== null): ?>
                              <span class="text-warning"><i class="bi bi-star-fill"></i> <?= htmlspecialchars($kom['rating']) ?>/5</span>
                            <?php else: ?>
                              <span class="text-secondary small">Tanpa rating</span>
                            <?php endif; ?>
                          </div>
                          <small class="text-secondary">Pada: <?= htmlspecialchars($kom['nama_kuliner']) ?></small>
                          <p class="mb-0 mt-1"><?= htmlspecialchars($kom['isi_komentar']) ?></p>
                        </div>
                        <?php if($kom !== end($komentar_terbaru)): ?><hr><?php endif; ?>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <p class="text-secondary mb-0">Belum ada komentar dari konsumen.</p>
                    <?php endif; ?>
                  </div>
                  <div class="card-footer bg-white">
                    <a href="komentar.php" class="text-decoration-none" style="color: #512D1B;">Lihat Semua Komentar <i class="bi bi-arrow-right"></i></a>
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
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->

    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->
    <!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <!--end::Required Plugin(Bootstrap 5)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <script src="../assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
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
        if (sidebarWrapper && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && !isMobile) {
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
    <!--end::OverlayScrollbars Configure-->
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
