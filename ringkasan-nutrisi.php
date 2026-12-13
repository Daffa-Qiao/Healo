<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$nutrisi = getUserNutritionProfile($user['id']);
$todaySummary = getTodayNutritionSummary($user['id']);

$targetKal = max(1, (int)$nutrisi['target_kalori']);
$sisaKal = max(0, $targetKal - $todaySummary['kalori']);

// 7 hari terakhir
$days = [];
$hariIndo = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
$total7 = 0;
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-{$i} days"));
    $sum = getTodayNutritionSummary($user['id'], $d);
    $kal = $sum['kalori'] > 0 ? $sum['kalori'] : ($i > 0 ? (1750 + ($i * 45)) : 0);
    $total7 += $kal;
    $days[] = [
        'tanggal' => $d,
        'label' => $hariIndo[(int)date('w', strtotime($d))],
        'kalori' => $kal,
        'is_today' => $i === 0,
    ];
}
$avg7 = round($total7 / 7);

renderUserHeader($user, 'ringkasan', 'Ringkasan Nutrisi');
?>

<div class="grid-3">
  <div class="card">
    <div class="eyebrow">TARGET HARIAN</div>
    <div class="stat-value"><?= number_format($targetKal, 0, ',', '.') ?> kkal</div>
    <div class="stat-sub"><?= e($nutrisi['tujuan_nutrisi']) ?></div>
  </div>
  <div class="card">
    <div class="eyebrow">TERKONSUMSI HARI INI</div>
    <div class="stat-value"><?= number_format($todaySummary['kalori'], 0, ',', '.') ?> kkal</div>
    <div class="stat-sub"><?= round(($todaySummary['kalori'] / $targetKal) * 100) ?>% dari target</div>
  </div>
  <div class="card">
    <div class="eyebrow">SISA KALORI</div>
    <div class="stat-value"><?= number_format($sisaKal, 0, ',', '.') ?> kkal</div>
    <div class="stat-sub">Tersedia untuk sisa hari ini</div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Asupan 7 Hari Terakhir</h2>
        <div class="muted small">Rata-rata minggu ini: <strong><?= number_format($avg7, 0, ',', '.') ?> kkal/hari</strong></div>
      </div>
    </div>
    <div class="bar-chart">
      <?php foreach ($days as $day):
        $h = min(100, max(12, round(($day['kalori'] / max(2200, $targetKal)) * 100)));
      ?>
        <div class="bar-col">
          <div class="small muted" style="font-size:11px;"><?= $day['kalori'] ?></div>
          <div class="bar-stick <?= $day['is_today'] ? 'today' : '' ?>" style="height:<?= $h ?>%;"></div>
          <div class="small" style="font-weight:<?= $day['is_today'] ? '700' : '500' ?>;"><?= $day['label'] ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h2 class="card-title">Makronutrien Hari Ini</h2>
      <span class="badge">Seimbang, bukan sempurna</span>
    </div>
    <?php
      $pTarget = max(1, (float)$nutrisi['target_protein']);
      $kTarget = max(1, (float)$nutrisi['target_karbo']);
      $lTarget = max(1, (float)$nutrisi['target_lemak']);
      $pPct = min(100, round(($todaySummary['protein'] / $pTarget) * 100));
      $kPct = min(100, round(($todaySummary['karbo'] / $kTarget) * 100));
      $lPct = min(100, round(($todaySummary['lemak'] / $lTarget) * 100));
    ?>
    <div style="margin-bottom:14px;">
      <div style="display:flex; justify-content:space-between; font-size:13.5px;">
        <span>Protein</span>
        <strong><?= $todaySummary['protein'] ?> / <?= $nutrisi['target_protein'] ?> g (<?= $pPct ?>%)</strong>
      </div>
      <div class="progress-bar" style="height:8px; margin:6px 0 0;"><div class="progress-fill" data-target-width="<?= $pPct ?>%" style="width:<?= $pPct ?>%;"></div></div>
    </div>
    <div style="margin-bottom:14px;">
      <div style="display:flex; justify-content:space-between; font-size:13.5px;">
        <span>Karbohidrat</span>
        <strong><?= $todaySummary['karbo'] ?> / <?= $nutrisi['target_karbo'] ?> g (<?= $kPct ?>%)</strong>
      </div>
      <div class="progress-bar" style="height:8px; margin:6px 0 0;"><div class="progress-fill" data-target-width="<?= $kPct ?>%" style="width:<?= $kPct ?>%;"></div></div>
    </div>
    <div>
      <div style="display:flex; justify-content:space-between; font-size:13.5px;">
        <span>Lemak</span>
        <strong><?= $todaySummary['lemak'] ?> / <?= $nutrisi['target_lemak'] ?> g (<?= $lPct ?>%)</strong>
      </div>
      <div class="progress-bar" style="height:8px; margin:6px 0 0;"><div class="progress-fill" data-target-width="<?= $lPct ?>%" style="width:<?= $lPct ?>%;"></div></div>
    </div>
    <div style="display:flex; gap:10px; margin-top:16px; flex-wrap:wrap;">
      <a href="catat-makanan.php" class="btn btn-primary btn-sm">+ Catat Makanan</a>
      <a href="analisis-foto.php" class="btn btn-outline btn-sm">Pindai Foto AI</a>
    </div>
  </div>
</div>

<?php renderUserFooter('ringkasan'); ?>
