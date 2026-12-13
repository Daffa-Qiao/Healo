<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $users = readData('pengguna');

    if ($action === 'update_profile') {
        $nama = trim($_POST['nama'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $bahasa = ($_POST['bahasa'] ?? 'id') === 'en' ? 'en' : 'id';

        if (mb_strlen($nama) < 3) $errors[] = 'Nama pengguna minimal 3 karakter.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

        foreach ($users as $u) {
            if ($u['id'] !== $user['id'] && strtolower($u['email']) === $email && empty($u['deleted_at'])) {
                $errors[] = 'Email sudah digunakan oleh akun lain.';
                break;
            }
        }

        if (empty($errors)) {
            foreach ($users as $i => $u) {
                if ($u['id'] === $user['id']) {
                    $users[$i]['nama'] = $nama;
                    $users[$i]['email'] = $email;
                    $users[$i]['bahasa'] = $bahasa;
                    break;
                }
            }
            writeData('pengguna', $users);
            logAudit($user['id'], 'UPDATE_AKUN', 'Pengguna', $user['id']);
            setFlash('success', 'Perubahan identitas & bahasa akun berhasil disimpan.');
            header('Location: akun.php');
            exit;
        }
    }

    if ($action === 'update_password') {
        $current = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';

        if (!password_verify($current, $user['password_hash'])) {
            $errors[] = 'Kata sandi saat ini tidak sesuai.';
        } elseif (strlen($newPass) < 6) {
            $errors[] = 'Kata sandi baru minimal 6 karakter.';
        } else {
            foreach ($users as $i => $u) {
                if ($u['id'] === $user['id']) {
                    $users[$i]['password_hash'] = password_hash($newPass, PASSWORD_DEFAULT);
                    break;
                }
            }
            writeData('pengguna', $users);
            logAudit($user['id'], 'UPDATE_PASSWORD', 'Pengguna', $user['id']);
            setFlash('success', 'Kata sandi akun berhasil diperbarui.');
            header('Location: akun.php');
            exit;
        }
    }

    if ($action === 'delete_account') {
        $confirmPass = $_POST['confirm_delete_password'] ?? '';
        if (!password_verify($confirmPass, $user['password_hash'])) {
            $errors[] = 'Konfirmasi kata sandi salah. Akun tidak dihapus.';
        } else {
            foreach ($users as $i => $u) {
                if ($u['id'] === $user['id']) {
                    $users[$i]['deleted_at'] = date('Y-m-d H:i:s');
                    break;
                }
            }
            writeData('pengguna', $users);
            logAudit($user['id'], 'SOFT_DELETE_AKUN', 'Pengguna', $user['id']);
            session_destroy();
            header('Location: index.php');
            exit;
        }
    }
}

$user = currentUser();
renderUserHeader($user, 'akun', 'Pengaturan Akun');
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $err): ?><div>&bull; <?= e($err) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="grid-2">
  <div class="card" id="identitas">
    <div class="card-header">
      <h2 class="card-title">Identitas &amp; Bahasa</h2>
      <span class="badge">EMAIL TERVERIFIKASI</span>
    </div>
    <form method="post" action="akun.php">
      <input type="hidden" name="action" value="update_profile">
      <div class="form-group">
        <label>Nama pengguna</label>
        <input type="text" name="nama" value="<?= e($user['nama']) ?>" required>
      </div>
      <div class="form-group">
        <label>Email akun</label>
        <input type="email" name="email" value="<?= e($user['email']) ?>" required>
      </div>
      <div class="form-group">
        <label>Bahasa antarmuka</label>
        <select name="bahasa">
          <option value="id" <?= $user['bahasa'] === 'id' ? 'selected' : '' ?>>Bahasa Indonesia (ID)</option>
          <option value="en" <?= $user['bahasa'] === 'en' ? 'selected' : '' ?>>English (EN)</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Simpan Perubahan Akun</button>
    </form>
  </div>

  <div>
    <div class="card" id="keamanan">
      <h2 class="card-title" style="margin-bottom:14px;">Keamanan Akun</h2>
      <form method="post" action="akun.php">
        <input type="hidden" name="action" value="update_password">
        <div class="form-group">
          <label>Kata sandi saat ini</label>
          <input type="password" name="current_password" required>
        </div>
        <div class="form-group">
          <label>Kata sandi baru</label>
          <input type="password" name="new_password" placeholder="Minimal 6 karakter" required>
        </div>
        <button type="submit" class="btn btn-outline">Perbarui Kata Sandi</button>
      </form>
    </div>

    <div class="card" id="hapus-akun" style="border-color:#f3c6c2;">
      <h2 class="card-title" style="color:var(--danger); margin-bottom:6px;">Hapus Akun Permanen</h2>
      <p class="muted small">Seluruh akses akun akan dinonaktifkan. Tindakan ini memerlukan konfirmasi kata sandi.</p>
      <form method="post" action="akun.php" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
        <input type="hidden" name="action" value="delete_account">
        <div class="form-group">
          <label>Konfirmasi kata sandi</label>
          <input type="password" name="confirm_delete_password" placeholder="Masukkan kata sandi" required>
        </div>
        <button type="submit" class="btn btn-danger">Hapus Akun Saya</button>
      </form>
    </div>
  </div>
</div>

<?php renderUserFooter('akun'); ?>
