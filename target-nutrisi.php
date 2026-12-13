<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$profile = getUserProfile($user['id']);
$nutrisi = getUserNutritionProfile($user['id']);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['submit_mode'] ?? 'manual';
    $tujuan = trim($_POST['tujuan_nutrisi'] ?? 'Pemeliharaan Berat Badan');
    $aktivitas = trim($_POST['tingkat_aktivitas'] ?? 'Aktif Sedang');
    $preferensi = trim($_POST['preferensi_diet'] ?? 'Gizi Seimbang');
    $pantangan = trim($_POST['pantangan'] ?? '');

    if ($mode === 'auto') {
        $berat = (float)($profile['berat_kg'] ?? 68);
        $tinggi = (float)($profile['tinggi_cm'] ?? 174);
        $gender = $profile['gender'] ?? 'Laki-laki';
        $umur = 24;
        if (!empty($profile['tanggal_lahir'])) {
            $umur = max(15, (int)date('Y') - (int)substr($profile['tanggal_lahir'], 0, 4));
        }
        $bmr = ($gender === 'Perempuan')
            ? (10 * $berat + 6.25 * $tinggi - 5 * $umur - 161)
            : (10 * $berat + 6.25 * $tinggi - 5 * $umur + 5);

        $mult = match ($aktivitas) {
            'Jarang Bergerak' => 1.2,
            'Aktif Ringan' => 1.375,
            'Sangat Aktif' => 1.725,
            default => 1.55,
        };
        $tdee = $bmr * $mult;
        if ($tujuan === 'Menurunkan Berat Badan') $tdee -= 350;
        if ($tujuan === 'Menaikkan Massa Otot') $tdee += 300;

        $targetKal = max(1200, (int)round($tdee / 10) * 10);
        $targetPro = (int)round(($targetKal * 0.15) / 4);
        $targetKar = (int)round(($targetKal * 0.55) / 4);
        $targetLem = (int)round(($targetKal * 0.30) / 9);
        $targetAir = round($berat * 0.03, 1);
        $sumber = 'KALKULASI OTOMATIS';
    } else {
        $targetKal = (int)($_POST['target_kalori'] ?? 2000);
        $targetPro = (int)($_POST['target_protein'] ?? 75);
        $targetKar = (int)($_POST['target_karbo'] ?? 250);
        $targetLem = (int)($_POST['target_lemak'] ?? 65);
        $targetAir = (float)($_POST['target_hidrasi_liter'] ?? 2.0);
        $sumber = 'MANUAL DISESUAIKAN';
    }

    if ($targetKal < 1000 || $targetKal > 6000) {
        $errors[] = 'Target energi harian harus antara 1.000 - 6.000 kkal.';
    } else {
        $all = readData('profil_nutrisi');
        $updated = false;
        $record = [
            'id' => $nutrisi['id'],
            'pengguna_id' => $user['id'],
            'tujuan_nutrisi' => $tujuan,
            'tingkat_aktivitas' => $aktivitas,
            'preferensi_diet' => $preferensi,
            'target_kalori' => $targetKal,
            'target_protein' => $targetPro,
            'target_karbo' => $targetKar,
            'target_lemak' => $targetLem,
            'target_hidrasi_liter' => $targetAir,
            'pantangan' => $pantangan,
            'sumber_kalkulasi' => $sumber,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        foreach ($all as $i => $item) {
            if ($item['pengguna_id'] === $user['id']) {
                $all[$i] = $record;
                $updated = true;
                break;
            }
        }
        if (!$updated) $all[] = $record;
        writeData('profil_nutrisi', $all);
        logAudit($user['id'], 'UPDATE_PROFIL_NUTRISI', 'ProfilNutrisi', $record['id'], ['kalori' => $targetKal]);
        setFlash('success', "Target nutrisi berhasil disimpan ({$targetKal} kkal/hari).");
        header('Location: target-nutrisi.php');
        exit;
    }
}

renderUserHeader($user, 'target', 'Target Nutrisi');
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $err): ?><div>&bull; <?= e($err) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<form method="post" action="target-nutrisi.php">
  <div class="grid-2">
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">Tujuan &amp; Kebiasaan</h2>
        <span class="badge"><?= e($nutrisi['sumber_kalkulasi']) ?></span>
      </div>
      <div class="form-group">
        <label>Tujuan nutrisi</label>
        <select name="tujuan_nutrisi">
          <?php foreach (['Pemeliharaan Berat Badan', 'Menurunkan Berat Badan', 'Menaikkan Massa Otot'] as $t): ?>
            <option value="<?= $t ?>" <?= $nutrisi['tujuan_nutrisi'] === $t ? 'selected' : '' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Tingkat aktivitas</label>
        <select name="tingkat_aktivitas">
          <?php foreach (['Jarang Bergerak', 'Aktif Ringan', 'Aktif Sedang', 'Sangat Aktif'] as $a): ?>
            <option value="<?= $a ?>" <?= $nutrisi['tingkat_aktivitas'] === $a ? 'selected' : '' ?>><?= $a ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Preferensi diet</label>
        <select name="preferensi_diet">
          <?php foreach (['Gizi Seimbang', 'Tinggi Protein', 'Rendah Karbohidrat', 'Vegetarian'] as $p): ?>
            <option value="<?= $p ?>" <?= $nutrisi['preferensi_diet'] === $p ? 'selected' : '' ?>><?= $p ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Preferensi &amp; pantangan <span class="badge">Terenkripsi</span></label>
        <textarea name="pantangan" rows="2"><?= e($nutrisi['pantangan']) ?></textarea>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h2 class="card-title">Target Harian</h2>
        <span class="badge badge-neutral">DAPAT DISESUAIKAN</span>
      </div>
      <div class="form-group">
        <label>Target energi (kkal)</label>
        <input type="number" name="target_kalori" value="<?= e($nutrisi['target_kalori']) ?>">
      </div>
      <div class="grid-3">
        <div class="form-group">
          <label>Protein (g)</label>
          <input type="number" name="target_protein" value="<?= e($nutrisi['target_protein']) ?>">
        </div>
        <div class="form-group">
          <label>Karbohidrat (g)</label>
          <input type="number" name="target_karbo" value="<?= e($nutrisi['target_karbo']) ?>">
        </div>
        <div class="form-group">
          <label>Lemak (g)</label>
          <input type="number" name="target_lemak" value="<?= e($nutrisi['target_lemak']) ?>">
        </div>
      </div>
      <div class="form-group">
        <label>Target hidrasi (liter)</label>
        <input type="number" step="0.1" name="target_hidrasi_liter" value="<?= e($nutrisi['target_hidrasi_liter']) ?>">
      </div>

      <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:16px;">
        <button type="submit" name="submit_mode" value="manual" class="btn btn-primary">Simpan Target Nutrisi</button>
        <button type="submit" name="submit_mode" value="auto" class="btn btn-outline">Hitung Otomatis dari Profil</button>
      </div>
    </div>
  </div>
</form>

<?php renderUserFooter('target'); ?>
