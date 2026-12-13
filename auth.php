<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

if (($_GET['action'] ?? '') === 'confirm_logout') {
    $u = currentUser();
    if (!$u) {
        header('Location: auth.php?tab=login');
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirm_action'] ?? '') === 'do_logout') {
        logAudit($u['id'], 'LOGOUT', 'Pengguna', $u['id']);
        session_destroy();
        header('Location: auth.php?tab=login');
        exit;
    }
    renderUserHeader($u, 'logout', 'Konfirmasi Log Out', 'PENGATURAN AKUN & SESI');
    ?>
    <div class="card" style="max-width:520px;">
      <div class="eyebrow">KELUAR DARI AKUN</div>
      <h2 class="card-title" style="margin-bottom:8px;">Yakin ingin keluar dari sesi HEALO?</h2>
      <p class="muted">
        Sesi akun <strong><?= e($u['nama']) ?></strong> (<code><?= e($u['email']) ?></code>) akan diakhiri. Seluruh data kesehatan dan nutrisi pribadimu tetap tersimpan aman.
      </p>
      <div style="display:flex; gap:10px; margin-top:18px; flex-wrap:wrap;">
        <form method="post" action="auth.php?action=confirm_logout" style="margin:0;">
          <input type="hidden" name="confirm_action" value="do_logout">
          <button type="submit" class="btn btn-primary">Ya, Log Out Sekarang</button>
        </form>
        <a href="dashboard.php" class="btn btn-outline">Batal, Kembali</a>
      </div>
    </div>
    <?php
    renderUserFooter('logout');
    exit;
}

if (($_GET['action'] ?? '') === 'logout') {
    $u = currentUser();
    if ($u) {
        logAudit($u['id'], 'LOGOUT', 'Pengguna', $u['id']);
    }
    session_destroy();
    header('Location: auth.php?tab=login');
    exit;
}

$tab = ($_GET['tab'] ?? 'login') === 'register' ? 'register' : 'login';
$errors = [];
$old = ['nama' => '', 'email' => '', 'bahasa' => 'id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? 'login';

    // UC-01: Mendaftar Akun
    if ($mode === 'register') {
        $tab = 'register';
        $nama = trim($_POST['nama'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';
        $bahasa = ($_POST['bahasa'] ?? 'id') === 'en' ? 'en' : 'id';
        $agree = isset($_POST['agree_terms']);

        $old = ['nama' => $nama, 'email' => $email, 'bahasa' => $bahasa];

        if (mb_strlen($nama) < 3) {
            $errors[] = 'Nama lengkap minimal 3 karakter.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Kata sandi minimal 6 karakter.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Konfirmasi kata sandi tidak cocok.';
        }
        if (!$agree) {
            $errors[] = 'Kamu harus menyetujui Ketentuan Layanan dan Kebijakan Privasi.';
        }

        $users = readData('pengguna');
        foreach ($users as $u) {
            if (strtolower($u['email']) === $email && empty($u['deleted_at'])) {
                $errors[] = 'Email sudah terdaftar. Silakan gunakan email lain atau masuk.';
                break;
            }
        }

        if (empty($errors)) {
            $newId = generateId('usr');
            $users[] = [
                'id' => $newId,
                'nama' => $nama,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'peran' => 'User',
                'bahasa' => $bahasa,
                'email_verified_at' => date('Y-m-d H:i:s'),
                'deleted_at' => null,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            writeData('pengguna', $users);
            logAudit($newId, 'REGISTER', 'Pengguna', $newId, ['email' => $email]);
            setFlash('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun barumu.');
            header('Location: auth.php?tab=login');
            exit;
        }
    }

    // UC-02: Melakukan Login (User & Admin)
    if ($mode === 'login') {
        $tab = 'login';
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $old['email'] = $email;

        if ($email === '' || $password === '') {
            $errors[] = 'Email dan kata sandi wajib diisi.';
        } else {
            $users = readData('pengguna');
            $found = null;
            foreach ($users as $u) {
                if (strtolower($u['email']) === $email && empty($u['deleted_at'])) {
                    $found = $u;
                    break;
                }
            }

            if (!$found || !password_verify($password, $found['password_hash'])) {
                $errors[] = 'Email atau kata sandi tidak sesuai.';
                logAudit(null, 'LOGIN_FAILED', 'Pengguna', null, ['email' => $email]);
            } else {
                $_SESSION['user_id'] = $found['id'];
                $_SESSION['user_role'] = $found['peran'];
                logAudit($found['id'], 'LOGIN_SUCCESS', 'Pengguna', $found['id'], ['peran' => $found['peran']]);

                if ($found['peran'] === 'Admin') {
                    header('Location: admin/menu-sehat.php');
                } else {
                    header('Location: dashboard.php');
                }
                exit;
            }
        }
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $tab === 'register' ? 'Daftar Akun' : 'Masuk' ?> — HEALO</title>
  <link rel="stylesheet" href="assets/style.css?v=5">
</head>
<body>
  <div class="auth-split">
    <div class="auth-brand-panel anim-slide-down">
      <div>
        <a href="index.php" class="brand-logo" style="color:#fff;">
          <span class="brand-mark" style="background:#fff; color:var(--primary);">H</span>
          <span class="brand-text">healo</span>
        </a>
        <div class="eyebrow" style="margin-top:28px;">HEALO PRIVASI SEJAK AWAL</div>
        <h1 style="font-size:34px; line-height:1.2; margin:10px 0 14px;">Kesehatanmu pribadi.<br>Begitu juga catatanmu.</h1>
        <p style="color:#d8ede8; max-width:420px;">
          Profil, jurnal, dan nutrisi dalam satu ruang yang aman. Tidak ada linimasa publik. Tidak ada perbandingan.
        </p>
        <div style="margin-top:24px; display:grid; gap:10px; font-size:14px; color:#e6f4f1;">
          <div><strong>01</strong> &middot; Data terisolasi per akun</div>
          <div><strong>02</strong> &middot; Informasi sensitif terenkripsi</div>
          <div><strong>03</strong> &middot; Kendali penuh di tanganmu</div>
        </div>
      </div>
      <div style="font-size:13px; color:#b7dfd6;">healo &middot; Data milikmu. Kendali di tanganmu.</div>
    </div>

    <div class="auth-form-panel">
      <div class="auth-box anim-rise" style="--delay: 0.14s;">
        <div style="margin-bottom:16px;">
          <a href="index.php" class="small">&larr; Kembali ke beranda</a>
        </div>

        <div class="card">
          <div style="display:flex; gap:8px; margin-bottom:18px;">
            <a href="auth.php?tab=login" class="btn <?= $tab === 'login' ? 'btn-primary' : 'btn-outline' ?> btn-sm" style="flex:1;">Masuk</a>
            <a href="auth.php?tab=register" class="btn <?= $tab === 'register' ? 'btn-primary' : 'btn-outline' ?> btn-sm" style="flex:1;">Daftar Akun</a>
          </div>

          <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
          <?php endif; ?>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
              <?php foreach ($errors as $err): ?>
                <div>&bull; <?= e($err) ?></div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <?php if ($tab === 'register'): ?>
            <h2 class="card-title" style="margin-bottom:4px;">Daftar akun baru</h2>
            <p class="muted small" style="margin-top:0; margin-bottom:16px;">Mulai kebiasaan sehat dengan ruang milikmu.</p>

            <form method="post" action="auth.php?tab=register">
              <input type="hidden" name="mode" value="register">
              <div class="form-group">
                <label>Nama lengkap</label>
                <input type="text" name="nama" value="<?= e($old['nama']) ?>" placeholder="Nama lengkap kamu" required>
              </div>
              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= e($old['email']) ?>" placeholder="nama@email.com" required>
              </div>
              <div class="grid-2">
                <div class="form-group">
                  <label>Kata sandi</label>
                  <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="form-group">
                  <label>Konfirmasi kata sandi</label>
                  <input type="password" name="password_confirm" placeholder="Ulangi kata sandi" required>
                </div>
              </div>
              <div class="form-group">
                <label>Preferensi Bahasa</label>
                <select name="bahasa">
                  <option value="id" <?= $old['bahasa'] === 'id' ? 'selected' : '' ?>>Bahasa Indonesia (ID)</option>
                  <option value="en" <?= $old['bahasa'] === 'en' ? 'selected' : '' ?>>English (EN)</option>
                </select>
              </div>
              <label class="checkbox-row">
                <input type="checkbox" name="agree_terms" required>
                <span>Saya menyetujui Ketentuan Layanan dan Kebijakan Privasi.</span>
              </label>
              <button type="submit" class="btn btn-primary btn-block">Buat akun &amp; lanjutkan</button>
            </form>
          <?php else: ?>
            <h2 class="card-title" style="margin-bottom:4px;">Masuk ke akunmu</h2>
            <p class="muted small" style="margin-top:0; margin-bottom:16px;">Selamat datang kembali. Lanjutkan perjalanan sehatmu.</p>

            <form method="post" action="auth.php?tab=login">
              <input type="hidden" name="mode" value="login">
              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= e($old['email']) ?>" placeholder="nama@email.com" required>
              </div>
              <div class="form-group">
                <label>Kata sandi</label>
                <input type="password" name="password" placeholder="Masukkan kata sandi" required>
              </div>
              <button type="submit" class="btn btn-primary btn-block">Masuk</button>
            </form>

            <div class="alert alert-info" style="margin-top:16px; margin-bottom:0; font-size:12.5px;">
              <strong>Akun Demo Siap Pakai:</strong><br>
              User: <code>user@healo.id</code> / <code>user123</code><br>
              Admin: <code>admin@healo.id</code> / <code>admin123</code>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
