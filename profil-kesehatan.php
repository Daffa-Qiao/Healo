<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$profile = getUserProfile($user['id']);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tinggi = (float)($_POST['tinggi_cm'] ?? 0);
    $berat = (float)($_POST['berat_kg'] ?? 0);
    $tglLahir = trim($_POST['tanggal_lahir'] ?? '');
    $gender = trim($_POST['gender'] ?? 'Laki-laki');
    $aktivitas = trim($_POST['tingkat_aktivitas'] ?? 'Aktif sedang (3-5x/minggu)');
    $tujuan = trim($_POST['tujuan_kesehatan'] ?? 'Menjaga berat ideal');
    $kondisi = trim($_POST['kondisi_kesehatan'] ?? '');
    $alergi = trim($_POST['alergi'] ?? '');
    $consent = isset($_POST['consent']);

    if ($tinggi < 80 || $tinggi > 250) {
        $errors[] = 'Tinggi badan harus berada di rentang 80 - 250 cm.';
    }
    if ($berat < 20 || $berat > 350) {
        $errors[] = 'Berat badan harus berada di rentang 20 - 350 kg.';
    }
    if ($tglLahir === '') {
        $errors[] = 'Tanggal lahir wajib diisi.';
    }
    if (!$consent) {
        $errors[] = 'Persetujuan penyimpanan data profil kesehatan wajib dicentang.';
    }

    if (empty($errors)) {
        $allProfiles = readData('profil_kesehatan');
        $updated = false;
        $record = [
            'id' => $profile['id'] ?? generateId('pk'),
            'pengguna_id' => $user['id'],
            'tinggi_cm' => $tinggi,
            'berat_kg' => $berat,
            'tanggal_lahir' => $tglLahir,
            'gender' => $gender,
            'tingkat_aktivitas' => $aktivitas,
            'tujuan_kesehatan' => $tujuan,
            'kondisi_kesehatan' => $kondisi,
            'alergi' => $alergi,
            'consented_at' => $profile['consented_at'] ?? date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        foreach ($allProfiles as $i => $p) {
            if ($p['pengguna_id'] === $user['id']) {
                $allProfiles[$i] = $record;
                $updated = true;
                break;
            }
        }
        if (!$updated) {
            $allProfiles[] = $record;
        }
        writeData('profil_kesehatan', $allProfiles);
        logAudit($user['id'], 'UPDATE_PROFIL_KESEHATAN', 'ProfilKesehatan', $record['id']);
        setFlash('success', 'Profil kesehatan terenkripsi berhasil disimpan.');
        header('Location: profil-kesehatan.php');
        exit;
    }
}

renderUserHeader($user, 'profil', 'Profil Kesehatan');
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $err): ?><div>&bull; <?= e($err) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<form method="post" action="profil-kesehatan.php">
  <div class="grid-2">
    <div class="card">
      <h2 class="card-title" style="margin-bottom:14px;">Data Dasar</h2>
      <div class="grid-2">
        <div class="form-group">
          <label>Tinggi badan (cm)</label>
          <input type="number" step="0.1" name="tinggi_cm" value="<?= e($profile['tinggi_cm'] ?? '170') ?>" required>
        </div>
        <div class="form-group">
          <label>Berat badan (kg)</label>
          <input type="number" step="0.1" name="berat_kg" value="<?= e($profile['berat_kg'] ?? '65') ?>" required>
        </div>
      </div>
      <div class="grid-2">
        <div class="form-group">
          <label>Tanggal lahir</label>
          <input type="date" name="tanggal_lahir" value="<?= e($profile['tanggal_lahir'] ?? '2002-01-01') ?>" required>
        </div>
        <div class="form-group">
          <label>Gender</label>
          <select name="gender">
            <?php foreach (['Laki-laki', 'Perempuan'] as $g): ?>
              <option value="<?= $g ?>" <?= ($profile['gender'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <div class="card">
      <h2 class="card-title" style="margin-bottom:14px;">Kebiasaan &amp; Kesehatan</h2>
      <div class="form-group">
        <label>Tingkat aktivitas</label>
        <select name="tingkat_aktivitas">
          <?php
          $opts = ['Jarang bergerak', 'Aktif ringan (1-2x/minggu)', 'Aktif sedang (3-5x/minggu)', 'Sangat aktif (6-7x/minggu)'];
          foreach ($opts as $o): ?>
            <option value="<?= $o ?>" <?= ($profile['tingkat_aktivitas'] ?? '') === $o ? 'selected' : '' ?>><?= $o ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Tujuan kesehatan</label>
        <select name="tujuan_kesehatan">
          <?php
          $goals = ['Menjaga berat ideal', 'Menurunkan berat badan', 'Menaikkan massa otot', 'Meningkatkan kebugaran harian'];
          foreach ($goals as $gl): ?>
            <option value="<?= $gl ?>" <?= ($profile['tujuan_kesehatan'] ?? '') === $gl ? 'selected' : '' ?>><?= $gl ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Kondisi kesehatan <span class="badge">Terenkripsi</span></label>
        <textarea name="kondisi_kesehatan" rows="2"><?= e($profile['kondisi_kesehatan'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Alergi <span class="badge">Terenkripsi</span></label>
        <textarea name="alergi" rows="2"><?= e($profile['alergi'] ?? '') ?></textarea>
      </div>
    </div>
  </div>

  <div class="card">
    <label class="checkbox-row" style="margin-top:0;">
      <input type="checkbox" name="consent" <?= !empty($profile['consented_at']) ? 'checked' : '' ?> required>
      <span>Saya menyetujui penyimpanan terenkripsi data profil kesehatan saya untuk pemantauan pribadi dan kalkulasi kebutuhan nutrisi.</span>
    </label>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <button type="submit" class="btn btn-primary">Simpan Profil Kesehatan</button>
      <a href="profil-kesehatan.php" class="btn btn-outline">Reset perubahan</a>
    </div>
  </div>
</form>

<?php renderUserFooter('profil'); ?>
