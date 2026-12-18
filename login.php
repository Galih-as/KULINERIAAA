
<?php
session_start();
error_reporting(0);

if (isset($_POST['clogin'])) {

    $email = trim($_POST['email']);
    $tpass = md5($_POST['tpass']);

    require_once 'config.php';
    $db = new Database();
    $pdo = $db->getConnection();

    $sql = "SELECT * FROM users
            WHERE email = :email AND password = :password
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':email' => $email,
        ':password' => $tpass
    ]);

    $d = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($d) {
        $role = $d['role'];

        $_SESSION[$role] = true;
        $_SESSION['id_user'] = $d['id_user'];

        if ($role == "konsumen") {
            header("location: konsumen/index.php");
            exit;
        } else {
            header("location: ./$role");
            exit;
        }

    } else {
        echo "<script>alert('Email atau Password salah!');</script>";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="color-scheme" content="light" />
  <meta name="theme-color" content="#512D1B" />
  <title>KULINERIA | Masuk</title>

  <link rel="preload" href="./assets/css/adminlte.css" as="style" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="./assets/css/adminlte.css" />

  <style>
    :root {
      --kulineria-brown: #512D1B;
      --kulineria-caramel: #B77A43;
      --kulineria-ivory: #F8F2E8;
      --kulineria-beige: #F3E3CF;
    }

    * { box-sizing: border-box; }

    body.login-page {
      min-height: 100vh;
      margin: 0;
      padding: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--kulineria-ivory);
      font-family: 'Source Sans 3', sans-serif;
    }

    .login-layout {
      width: min(100%, 1000px);
      min-height: 570px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      overflow: hidden;
      background: #fff;
      border-radius: 22px;
      box-shadow: 0 18px 55px rgba(81, 45, 27, .13);
    }

    .login-intro {
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 48px 44px;
      overflow: hidden;
      color: #fff;
      background: var(--kulineria-brown);
    }

    .login-intro::before,
    .login-intro::after {
      position: absolute;
      content: '';
      border: 1px solid rgba(248, 242, 232, .16);
      border-radius: 50%;
      pointer-events: none;
    }

    .login-intro::before {
      width: 360px;
      height: 360px;
      right: -145px;
      bottom: -110px;
    }

    .login-intro::after {
      width: 250px;
      height: 250px;
      right: -90px;
      bottom: -55px;
    }

    .brand-name {
      position: relative;
      z-index: 1;
      margin: 0;
      color: #fff;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 23px;
      font-weight: 800;
      letter-spacing: 1px;
      text-decoration: none;
    }

    .intro-content {
      position: relative;
      z-index: 1;
      max-width: 390px;
      margin: 45px 0;
    }

    .intro-icon {
      width: 76px;
      height: 76px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 25px;
      border: 1px solid rgba(255,255,255,.28);
      border-radius: 20px;
      color: #F4D7B5;
      background: rgba(255,255,255,.08);
      font-size: 36px;
    }

    .intro-content h1 {
      margin: 0 0 15px;
      color: #fff;
      font-size: clamp(30px, 4vw, 42px);
      font-weight: 700;
      line-height: 1.15;
    }

    .intro-content p {
      margin: 0;
      color: rgba(255,255,255,.78);
      font-size: 17px;
      line-height: 1.7;
    }

    .intro-footer {
      position: relative;
      z-index: 1;
      margin: 0;
      color: rgba(255,255,255,.65);
      font-size: 13px;
    }

    .login-form-side {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 55px 52px;
    }

    .login-form-wrap { width: 100%; max-width: 360px; }

    .form-heading { margin-bottom: 32px; }

    .form-heading h2 {
      margin: 0 0 7px;
      color: var(--kulineria-brown);
      font-size: 30px;
      font-weight: 700;
    }

    .form-heading p {
      margin: 0;
      color: #82766e;
      font-size: 15px;
    }

    .form-label {
      margin-bottom: 8px;
      color: #49372d;
      font-weight: 600;
    }

    .input-group { margin-bottom: 21px; }

    .input-group .form-control {
      min-height: 48px;
      border-color: #e7ddd3;
      font-size: 15px;
      box-shadow: none;
    }

    .input-group .form-control:focus {
      border-color: var(--kulineria-caramel);
      box-shadow: 0 0 0 .2rem rgba(183,122,67,.13);
    }

    .input-group-text {
      min-width: 48px;
      justify-content: center;
      border-color: #e7ddd3;
      color: var(--kulineria-caramel);
      background: #fbf8f4;
    }

    .btn-login {
      width: 100%;
      min-height: 49px;
      margin-top: 7px;
      border: 0;
      border-radius: 8px;
      color: #fff;
      background: var(--kulineria-brown);
      font-size: 16px;
      font-weight: 600;
      transition: background .2s ease, transform .2s ease;
    }

    .btn-login:hover {
      color: #fff;
      background: var(--kulineria-caramel);
      transform: translateY(-1px);
    }

    .register-link {
      margin: 24px 0 0;
      color: #81766e;
      text-align: center;
      font-size: 14px;
    }

    .register-link a {
      color: var(--kulineria-caramel);
      font-weight: 700;
      text-decoration: none;
    }

    .register-link a:hover { text-decoration: underline; }

    @media (max-width: 760px) {
      body.login-page { padding: 16px; }
      .login-layout { max-width: 480px; min-height: auto; grid-template-columns: 1fr; }
      .login-intro { min-height: 245px; padding: 28px 30px; }
      .intro-content { margin: 28px 0 12px; }
      .intro-icon { display: none; }
      .intro-content h1 { font-size: 29px; }
      .intro-content p { font-size: 15px; }
      .intro-footer { display: none; }
      .login-form-side { padding: 38px 30px 42px; }
    }
  </style>
</head>
<body class="login-page">
  <main class="login-layout">
    <section class="login-intro">
      <p class="brand-name">KULINERIA</p>

      <div class="intro-content">
        <div class="intro-icon"><i class="bi bi-shop-window"></i></div>
        <h1>Telusuri Ragam Kuliner Nusantara</h1>
        <p>Bergabunglah dengan KULINERIA untuk menemukan kuliner lokal dan mengenal UMKM dari berbagai daerah.</p>
      </div>

      <p class="intro-footer">Informasi kuliner dan UMKM dalam satu ruang.</p>
    </section>

    <section class="login-form-side">
      <div class="login-form-wrap">
        <div class="form-heading">
          <h2>Selamat Datang!</h2>
          <p>Masuk ke akun KULINERIA untuk melanjutkan.</p>
        </div>

        <form action="" method="post">
          <label class="form-label" for="loginEmail">Email</label>
          <div class="input-group">
            <input id="loginEmail" type="email" class="form-control" placeholder="Masukkan email" name="email" autocomplete="email" required />
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          </div>

          <label class="form-label" for="loginPassword">Password</label>
          <div class="input-group">
            <input id="loginPassword" type="password" class="form-control" placeholder="Masukkan password" name="tpass" autocomplete="current-password" required />
            <button class="input-group-text" type="button" id="togglePassword" aria-label="Tampilkan password">
              <i class="bi bi-eye" id="passwordIcon"></i>
            </button>
          </div>

          <button type="submit" class="btn btn-login" name="clogin" value="Masuk">
            Masuk <i class="bi bi-arrow-right ms-1"></i>
          </button>
        </form>

        <p class="register-link">Belum memiliki akun? <a href="register.php">Daftar sekarang</a></p>
      </div>
    </section>
  </main>

  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('loginPassword');
    const passwordIcon = document.getElementById('passwordIcon');

    togglePassword.addEventListener('click', function () {
      const tampil = passwordInput.type === 'password';
      passwordInput.type = tampil ? 'text' : 'password';
      passwordIcon.classList.toggle('bi-eye', !tampil);
      passwordIcon.classList.toggle('bi-eye-slash', tampil);
      togglePassword.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
    });
  </script>
</body>
</html>
