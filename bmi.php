<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$profile = getUserProfile($user['id']);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';

    if ($action === 'create') {
        $tinggi = (float)($_POST['tinggi_cm'] ?? 0);
        $berat = (float)($_POST['berat_kg'] ?? 0);
        $waktu = trim($_POST['waktu_ukur'] ?? date('Y-m-d H:i'));

        if ($tinggi < 80 || $tinggi > 250 || $berat < 20 || $berat > 350) {
            $errors[] = 'Masukkan tinggi badan (80-250 cm) dan berat badan (20-350 kg) yang valid.';
        } else {
            $tinggiM = $tinggi / 100;
            $nilaiBmi = round($berat / ($tinggiM * $tinggiM), 1);
            $kategori = classifyBmi($nilaiBmi);

            $all = readData('catatan_bmi');
            $id = generateId('bmi');
            $all[] = [
                'id' => $id,
                'pengguna_id' => $user['id'],
                'tinggi_cm' => $tinggi,
                'berat_kg' => $berat,
                'nilai_bmi' => $nilaiBmi,
                'kategori' => $kategori,
                'waktu_ukur' => $waktu,
            ];
            writeData('catatan_bmi', $all);
            logAudit($user['id'], 'CREATE_BMI', 'CatatanBMI', $id, ['bmi' => $nilaiBmi]);
            setFlash('success', "BMI berhasil dihitung & disimpan: {$nilaiBmi} kg/m² ({$kategori}).");
            header('Location: bmi.php');
            exit;
        }
    }

    if ($action === 'delete') {
        $delId = $_POST['id'] ?? '';
        $all = readData('catatan_bmi');
        $filtered = array_values(array_filter($all, fn($b) => !($b['id'] === $delId && $b['pengguna_id'] === $user['id'])));
        writeData('catatan_bmi', $filtered);
        logAudit($user['id'], 'DELETE_BMI', 'CatatanBMI', $delId);
        setFlash('success', 'Riwayat pengukuran BMI berhasil dihapus.');
        header('Location: bmi.php');
        exit;
    }
}

$riwayat = array_values(array_filter(readData('catatan_bmi'), fn($b) => $b['pengguna_id'] === $user['id']));
usort($riwayat, fn($a, $b) => strcmp($b['waktu_ukur'], $a['waktu_ukur']));
$latest = $riwayat[0] ?? null;

renderUserHeader($user, 'bmi', 'Kalkulator & Riwayat BMI');
?>

<p class="muted" style="margin-top:0;">BMI adalah indikator umum untuk pemantauan mandiri, bukan diagnosis medis.</p>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $err): ?><div>&bull; <?= e($err) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="grid-2">
  <div class="card">
    <h2 class="card-title" style="margin-bottom:14px;">Pengukuran Baru</h2>
    <form method="post" action="bmi.php">
      <input type="hidden" name="action" value="create">
      <div class="grid-2">
        <div class="form-group">
          <label>Tinggi badan (cm)</label>
          <input type="number" step="0.1" name="tinggi_cm" value="<?= e($latest['tinggi_cm'] ?? ($profile['tinggi_cm'] ?? '174')) ?>" required>
        </div>
        <div class="form-group">
          <label>Berat badan (kg)</label>
          <input type="number" step="0.1" name="berat_kg" value="<?= e($latest['berat_kg'] ?? ($profile['berat_kg'] ?? '68')) ?>" required>
        </div>
      </div>
      <div class="form-group">
        <label>Waktu pengukuran</label>
        <input type="text" name="waktu_ukur" value="<?= date('Y-m-d H:i') ?>" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Hitung &amp; Simpan BMI</button>
    </form>
  </div>

  <div class="card">
    <h2 class="card-title" style="margin-bottom:10px;">Hasil Kalkulasi Terakhir</h2>
    <?php if ($latest): ?>
      <div style="display:flex; align-items:center; gap:14px; margin:12px 0;">
        <div class="stat-value" style="font-size:38px;"><?= number_format($latest['nilai_bmi'], 1, ',', '.') ?></div>
        <div>
          <span class="badge"><?= strtoupper(e($latest['kategori'])) ?></span>
          <div class="muted small" style="margin-top:4px;">kg/m&sup2; &middot; Berdasarkan <?= $latest['tinggi_cm'] ?> cm &amp; <?= $latest['berat_kg'] ?> kg</div>
        </div>
      </div>
    <?php else: ?>
      <p class="muted">Belum ada hasil pengukuran BMI.</p>
    <?php endif; ?>

    <div class="privacy-card">
      <div class="privacy-title">Rentang referensi BMI dewasa</div>
      <p>&lt;18,5 Kurus &middot; 18,5–24,9 Normal &middot; 25–29,9 Berlebih &middot; &ge;30 Obesitas</p>
    </div>
  </div>
</div>

<div class="card">
  <h2 class="card-title" style="margin-bottom:14px;">Riwayat Pengukuran</h2>
  <?php if (empty($riwayat)): ?>
    <p class="muted">Belum ada riwayat pengukuran BMI.</p>
  <?php else: ?>
    <?php foreach ($riwayat as $r): ?>
      <div class="list-row">
        <div>
          <strong><?= e($r['waktu_ukur']) ?> &middot; <?= $r['berat_kg'] ?> kg &middot; BMI <?= number_format($r['nilai_bmi'], 1, ',', '.') ?></strong>
          <div class="muted small"><?= $r['tinggi_cm'] ?> cm &middot; <span class="badge"><?= e($r['kategori']) ?></span></div>
        </div>
        <form method="post" action="bmi.php" onsubmit="return confirm('Hapus riwayat BMI ini?');">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= e($r['id']) ?>">
          <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
        </form>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php renderUserFooter('bmi'); ?>
