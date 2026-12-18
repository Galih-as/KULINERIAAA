
<?php
require_once 'config.php';

$db = new Database();
$pdo = $db->getConnection();

$pesan = "";

if (isset($_POST['register'])) {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    if (!in_array($role, ['konsumen', 'owner'])) {

        $pesan = "Jenis akun tidak valid!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Format email tidak valid!";

    } else {

        $cekNama = $pdo->prepare("SELECT id_user FROM users WHERE nama = :nama");
        $cekNama->execute([':nama' => $nama]);

        $cekEmail = $pdo->prepare("SELECT id_user FROM users WHERE email = :email");
        $cekEmail->execute([':email' => $email]);

        if ($cekNama->fetch()) {

            $pesan = "Username sudah digunakan!";

        } elseif ($cekEmail->fetch()) {

            $pesan = "Email sudah terdaftar!";

        } else {

            $sql = "INSERT INTO users (nama, email, password, role)
                    VALUES (:nama, :email, :password, :role)";

            $stmt = $pdo->prepare($sql);

            $simpan = $stmt->execute([
                ':nama' => $nama,
                ':email' => $email,
                ':password' => $password,
                ':role' => $role
            ]);

            if ($simpan) {
                echo "<script>
                        alert('Registrasi berhasil! Silakan login.');
                        window.location.href = 'index.php';
                      </script>";
                exit;
            } else {
                $pesan = "Registrasi gagal!";
            }
        }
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
  <title>KULINERIA | Daftar Akun</title>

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

    body.register-page {
      min-height: 100vh;
      margin: 0;
      padding: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--kulineria-ivory);
      font-family: 'Source Sans 3', sans-serif;
    }

    .register-layout {
      width: min(100%, 1000px);
      min-height: 610px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      overflow: hidden;
      background: #fff;
      border-radius: 22px;
      box-shadow: 0 18px 55px rgba(81, 45, 27, .13);
    }

    .register-intro {
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 48px 44px;
      overflow: hidden;
      color: #fff;
      background: var(--kulineria-brown);
    }

    .register-intro::before,
    .register-intro::after {
      position: absolute;
      content: '';
      border: 1px solid rgba(248, 242, 232, .16);
      border-radius: 50%;
      pointer-events: none;
    }

    .register-intro::before {
      width: 360px;
      height: 360px;
      right: -145px;
      bottom: -110px;
    }

    .register-intro::after {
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

    .register-form-side {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 45px 52px;
    }

    .register-form-wrap { width: 100%; max-width: 360px; }

    .form-heading { margin-bottom: 25px; }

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

    .input-group { margin-bottom: 18px; }

    .input-group .form-control,
    .form-select {
      min-height: 48px;
      border-color: #e7ddd3;
      font-size: 15px;
      box-shadow: none;
    }

    .input-group .form-control:focus,
    .form-select:focus {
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

    .btn-register {
      width: 100%;
      min-height: 49px;
      margin-top: 8px;
      border: 0;
      border-radius: 8px;
      color: #fff;
      background: var(--kulineria-brown);
      font-size: 16px;
      font-weight: 600;
      transition: background .2s ease, transform .2s ease;
    }

    .btn-register:hover {
      color: #fff;
      background: var(--kulineria-caramel);
      transform: translateY(-1px);
    }

    .login-link {
      margin: 22px 0 0;
      color: #82766e;
      text-align: center;
      font-size: 14px;
    }

    .login-link a {
      color: var(--kulineria-brown);
      font-weight: 700;
      text-decoration: none;
    }

    .login-link a:hover { color: var(--kulineria-caramel); }

    .alert {
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 14px;
    }

    @media (max-width: 768px) {
      body.register-page { padding: 16px; }
      .register-layout {
        max-width: 500px;
        min-height: auto;
        grid-template-columns: 1fr;
      }
      .register-intro { min-height: 230px; padding: 28px; }
      .intro-content { margin: 28px 0 15px; }
      .intro-icon { width: 56px; height: 56px; margin-bottom: 15px; font-size: 27px; }
      .intro-content h1 { font-size: 29px; }
      .intro-content p { font-size: 15px; }
      .intro-footer { display: none; }
      .register-form-side { padding: 34px 28px; }
    }
  </style>
</head>

<body class="register-page">
  <main class="register-layout">

    <section class="register-intro">
      <h1 class="brand-name">KULINERIA</h1>

      <div class="intro-content">
        <div class="intro-icon">
          <i class="bi bi-person-plus"></i>
        </div>
        <h1>Telusuri Ragam Kuliner Nusantara</h1>
        <p>
          Bergabunglah dengan KULINERIA untuk menemukan kuliner lokal
          dan mengenal UMKM dari berbagai daerah.
        </p>
      </div>

      <p class="intro-footer">
        Informasi kuliner dan UMKM dalam satu ruang.
      </p>
    </section>

    <section class="register-form-side">
      <div class="register-form-wrap">

        <div class="form-heading">
          <h2>Buat Akun</h2>
          <p>Lengkapi data berikut untuk bergabung dengan KULINERIA.</p>
        </div>

        <?php if ($pesan != "") : ?>
          <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($pesan) ?>
          </div>
        <?php endif; ?>

        <form action="" method="post">

          <label class="form-label" for="registerName">Username</label>
          <div class="input-group">
            <input
              id="registerName"
              type="text"
              name="nama"
              class="form-control"
              placeholder="Masukkan username"
              value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
              required
            />
            <div class="input-group-text">
              <span class="bi bi-person"></span>
            </div>
          </div>

          <label class="form-label" for="registerEmail">Email</label>
          <div class="input-group">
            <input
              id="registerEmail"
              type="email"
              name="email"
              class="form-control"
              placeholder="Masukkan email"
              value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
              required
            />
            <div class="input-group-text">
              <span class="bi bi-envelope"></span>
            </div>
          </div>

          <label class="form-label" for="registerPassword">Password</label>
          <div class="input-group">
            <input
              id="registerPassword"
              type="password"
              name="password"
              class="form-control"
              placeholder="Buat password"
              required
            />
            <div class="input-group-text">
              <span class="bi bi-lock-fill"></span>
            </div>
          </div>

          <label class="form-label" for="registerRole">Jenis Akun</label>
          <select id="registerRole" name="role" class="form-select mb-3" required>
            <option value="">Pilih Jenis Akun</option>
            <option value="konsumen"
              <?= (($_POST['role'] ?? '') == 'konsumen') ? 'selected' : '' ?>>
              Konsumen
            </option>
            <option value="owner"
              <?= (($_POST['role'] ?? '') == 'owner') ? 'selected' : '' ?>>
              Pemilik UMKM
            </option>
          </select>

          <div class="form-check mb-2">
            <input
              class="form-check-input"
              type="checkbox"
              value="1"
              id="agreeTerms"
              required
            />
            <label class="form-check-label" for="agreeTerms">
              Saya menyetujui ketentuan penggunaan KULINERIA.
            </label>
          </div>

          <button type="submit" name="register" class="btn btn-register">
            Daftar Sekarang
            <i class="bi bi-arrow-right ms-1"></i>
          </button>

        </form>

        <p class="login-link">
          Sudah memiliki akun?
          <a href="login.php">Masuk di sini</a>
        </p>

      </div>
    </section>

  </main>
</body>
</html>
