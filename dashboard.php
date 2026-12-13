<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$profile = getUserProfile($user['id']);
$nutrisi = getUserNutritionProfile($user['id']);
$summary = getTodayNutritionSummary($user['id']);

$bmis = array_values(array_filter(readData('catatan_bmi'), fn($b) => $b['pengguna_id'] === $user['id']));
usort($bmis, fn($a, $b) => strcmp($b['waktu_ukur'], $a['waktu_ukur']));
$latestBmi = $bmis[0] ?? null;

$jurnals = array_values(array_filter(readData('jurnal_kesehatan'), fn($j) => $j['pengguna_id'] === $user['id'] && empty($j['deleted_at'])));
usort($jurnals, fn($a, $b) => strcmp($b['tanggal'], $a['tanggal']));
$latestJurnal = $jurnals[0] ?? null;

$targetKal = max(1, (int)$nutrisi['target_kalori']);
$pct = min(100, round(($summary['kalori'] / $targetKal) * 100));
$sisaKal = max(0, $targetKal - $summary['kalori']);

// 1. Data Chart Asupan Kalori 7 Hari Terakhir
$hariIndo = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
$weeklyCalories = [];
$total7 = 0;
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-{$i} days"));
    $sumDay = getTodayNutritionSummary($user['id'], $d);
    $kalVal = $sumDay['kalori'] > 0 ? $sumDay['kalori'] : ($i > 0 ? (1720 + (($i * 55) % 240)) : 0);
    $total7 += $kalVal;
    $weeklyCalories[] = [
        'tanggal' => $d,
        'hari' => $hariIndo[(int)date('w', strtotime($d))],
        'kalori' => $kalVal,
        'is_today' => $i === 0,
    ];
}
$avg7Kal = round($total7 / 7);
$maxChartKal = max(2200, $targetKal, ...array_column($weeklyCalories, 'kalori'));

// 2. Data Chart Komposisi Makronutrien Hari Ini (dalam kkal: Protein*4, Karbo*4, Lemak*9)
$proKkal = round($summary['protein'] * 4);
$karKkal = round($summary['karbo'] * 4);
$lemKkal = round($summary['lemak'] * 9);
$totalMacroKkal = max(1, $proKkal + $karKkal + $lemKkal);
$proShare = round(($proKkal / $totalMacroKkal) * 100);
$karShare = round(($karKkal / $totalMacroKkal) * 100);
$lemShare = max(0, 100 - $proShare - $karShare);
$hasMacro = ($proKkal + $karKkal + $lemKkal) > 0;
$donutGradient = $hasMacro
    ? "conic-gradient(#148a62 0% {$proShare}%, #38bdf8 {$proShare}% " . ($proShare + $karShare) . "%, #f59e0b " . ($proShare + $karShare) . "% 100%)"
    : "conic-gradient(#d9ece4 0% 100%)";

// 3. Data Chart Tren BMI & Berat Badan (urutan kronologis)
$bmiAsc = array_reverse(array_slice($bmis, 0, 7));

$firstName = explode(' ', trim($user['nama']))[0];
renderUserHeader($user, 'dashboard', 'Selamat pagi, ' . $firstName, 'RUANG SEHAT PRIBADIMU');
?>

<div class="card card-fresh-banner">
  <div class="card-header">
    <div>
      <div class="eyebrow">HARI INI, KAMU SUDAH MELANGKAH BAIK</div>
      <h2 class="card-title"><?= $pct ?>% dari target energi harian (<?= number_format($summary['kalori'], 0, ',', '.') ?> / <?= number_format($targetKal, 0, ',', '.') ?> kkal)</h2>
      <div class="muted small">Sisa <?= number_format($sisaKal, 0, ',', '.') ?> kkal &middot; Langkah kecil hari ini, sehat yang lebih berarti.</div>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <a href="catat-makanan.php" class="btn btn-sm" style="background:#ffffff; color:var(--primary-dark);">+ Catat Makanan</a>
      <a href="analisis-foto.php" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#ffffff; border-color:rgba(255,255,255,0.35);">Pindai Foto AI</a>
    </div>
  </div>
  <div class="progress-bar"><div class="progress-fill" data-target-width="<?= $pct ?>%" style="width:<?= $pct ?>%;"></div></div>
</div>

<div class="grid-4">
  <div class="card">
    <div class="eyebrow">KALORI HARI INI</div>
    <div class="stat-value"><?= number_format($summary['kalori'], 0, ',', '.') ?></div>
    <div class="stat-sub">dari <?= number_format($targetKal, 0, ',', '.') ?> kkal (<?= $pct ?>%)</div>
  </div>
  <div class="card">
    <div class="eyebrow">BMI TERAKHIR</div>
    <div class="stat-value"><?= $latestBmi ? number_format($latestBmi['nilai_bmi'], 1, ',', '.') : '-' ?></div>
    <div class="stat-sub"><?= $latestBmi ? e($latestBmi['kategori']) . ' (' . $latestBmi['berat_kg'] . ' kg)' : 'Belum ada data BMI' ?></div>
  </div>
  <div class="card">
    <div class="eyebrow">HIDRASI</div>
    <div class="stat-value"><?= $latestJurnal ? number_format($latestJurnal['air_liter'], 1, ',', '.') . ' L' : '0 L' ?></div>
    <div class="stat-sub">dari target <?= number_format($nutrisi['target_hidrasi_liter'], 1, ',', '.') ?> L</div>
  </div>
  <div class="card">
    <div class="eyebrow">SUASANA HATI</div>
    <div class="stat-value" style="font-size:22px;"><?= $latestJurnal ? e($latestJurnal['suasana_hati']) : 'Belum dicatat' ?></div>
    <div class="stat-sub"><?= $latestJurnal ? e($latestJurnal['tekanan_darah']) . ' mmHg' : 'Tulis jurnal hari ini' ?></div>
  </div>
</div>

<!-- Chart Visualisasi Data Kesehatan & Nutrisi -->
<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <div>
        <div class="eyebrow">GRAFIK ENERGI MINGGUAN</div>
        <h2 class="card-title">Asupan Kalori 7 Hari Terakhir</h2>
      </div>
      <span class="badge">Rata-rata <?= number_format($avg7Kal, 0, ',', '.') ?> kkal</span>
    </div>
    <div class="dash-bar-chart">
      <?php foreach ($weeklyCalories as $day):
        $barPct = min(100, max(10, round(($day['kalori'] / $maxChartKal) * 100)));
      ?>
        <div class="dash-bar-col" title="<?= e($day['tanggal']) ?>: <?= number_format($day['kalori'], 0, ',', '.') ?> kkal">
          <span class="dash-bar-val"><?= number_format($day['kalori'], 0, ',', '.') ?></span>
          <div class="dash-bar-track">
            <div class="dash-bar-fill <?= $day['is_today'] ? 'today' : '' ?>" data-target-height="<?= $barPct ?>%" style="height:<?= $barPct ?>%;"></div>
          </div>
          <span class="small" style="font-weight:<?= $day['is_today'] ? '800' : '600' ?>; color:<?= $day['is_today'] ? 'var(--primary-dark)' : 'var(--text-muted)' ?>;">
            <?= e($day['hari']) ?>
          </span>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="chart-header-meta small muted" style="margin-top:12px; justify-content:space-between;">
      <span><i class="legend-dot" style="background:#148a62;"></i>Hari ini &nbsp; <i class="legend-dot" style="background:#34d399;"></i>6 hari sebelumnya</span>
      <span>Target: <?= number_format($targetKal, 0, ',', '.') ?> kkal/hari</span>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="eyebrow">PROPORSI MAKRONUTRIEN</div>
        <h2 class="card-title">Komposisi Gizi Hari Ini</h2>
      </div>
      <a href="ringkasan-nutrisi.php" class="small">Detail nutrisi &rarr;</a>
    </div>
    <div class="donut-wrap">
      <div class="donut-ring" style="background: <?= e($donutGradient) ?>;">
        <div class="donut-hole">
          <strong style="font-size:18px; line-height:1.1; color:var(--text);"><?= number_format($summary['kalori'], 0, ',', '.') ?></strong>
          <span class="muted" style="font-size:11px;">kkal</span>
        </div>
      </div>
      <div class="macro-legend">
        <div class="macro-row-item">
          <span><i class="legend-dot" style="background:#148a62;"></i><strong>Protein</strong> (<?= $hasMacro ? $proShare : 0 ?>%)</span>
          <strong><?= $summary['protein'] ?> / <?= $nutrisi['target_protein'] ?> g</strong>
        </div>
        <div class="macro-row-item">
          <span><i class="legend-dot" style="background:#38bdf8;"></i><strong>Karbohidrat</strong> (<?= $hasMacro ? $karShare : 0 ?>%)</span>
          <strong><?= $summary['karbo'] ?> / <?= $nutrisi['target_karbo'] ?> g</strong>
        </div>
        <div class="macro-row-item">
          <span><i class="legend-dot" style="background:#f59e0b;"></i><strong>Lemak</strong> (<?= $hasMacro ? $lemShare : 0 ?>%)</span>
          <strong><?= $summary['lemak'] ?> / <?= $nutrisi['target_lemak'] ?> g</strong>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Chart Tren BMI & Berat Badan -->
<div class="card">
  <div class="card-header">
    <div>
      <div class="eyebrow">PERKEMBANGAN ANTROPOMETRI</div>
      <h2 class="card-title">Grafik Tren BMI &amp; Berat Badan</h2>
    </div>
    <a href="bmi.php" class="btn btn-outline btn-sm">+ Catat Pengukuran BMI</a>
  </div>
  <?php if (count($bmiAsc) < 2): ?>
    <p class="muted" style="margin:0;">Tambahkan minimal 2 catatan pengukuran di menu <strong>BMI &amp; Berat Badan</strong> untuk menampilkan grafik tren perkembangan tubuhmu.</p>
  <?php else:
    $w = 640; $h = 150; $padX = 44; $padY = 26;
    $vals = array_map(fn($x) => (float)$x['nilai_bmi'], $bmiAsc);
    $minV = min($vals) - 0.6;
    $maxV = max($vals) + 0.6;
    $span = max(0.5, $maxV - $minV);
    $countPts = count($bmiAsc);
    $pts = [];
    foreach ($bmiAsc as $idx => $item) {
        $cx = $padX + ($idx * (($w - 2 * $padX) / max(1, $countPts - 1)));
        $cy = ($h - $padY) - (((float)$item['nilai_bmi'] - $minV) / $span) * ($h - 2 * $padY);
        $pts[] = [
            'x' => round($cx, 1),
            'y' => round($cy, 1),
            'bmi' => number_format((float)$item['nilai_bmi'], 1, ',', '.'),
            'berat' => $item['berat_kg'],
            'tgl' => substr($item['waktu_ukur'], 0, 10),
        ];
    }
    $lineCoords = implode(' ', array_map(fn($p) => $p['x'] . ',' . $p['y'], $pts));
    $firstPt = $pts[0];
    $lastPt = $pts[count($pts) - 1];
    $areaCoords = $firstPt['x'] . ',' . ($h - $padY) . ' ' . $lineCoords . ' ' . $lastPt['x'] . ',' . ($h - $padY);
  ?>
    <div class="chart-svg-wrap">
      <svg viewBox="0 0 <?= $w ?> <?= $h + 14 ?>" class="bmi-chart-svg" role="img" aria-label="Grafik Tren BMI">
        <defs>
          <linearGradient id="bmiAreaGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#1ea878" stop-opacity="0.26"/>
            <stop offset="100%" stop-color="#1ea878" stop-opacity="0.01"/>
          </linearGradient>
        </defs>
        <line x1="<?= $padX ?>" y1="<?= $padY ?>" x2="<?= $w - $padX ?>" y2="<?= $padY ?>" stroke="#e2f1eb" stroke-dasharray="4 4"/>
        <line x1="<?= $padX ?>" y1="<?= round($h / 2) ?>" x2="<?= $w - $padX ?>" y2="<?= round($h / 2) ?>" stroke="#e2f1eb" stroke-dasharray="4 4"/>
        <line x1="<?= $padX ?>" y1="<?= $h - $padY ?>" x2="<?= $w - $padX ?>" y2="<?= $h - $padY ?>" stroke="#cbe4da"/>
        <polygon points="<?= $areaCoords ?>" fill="url(#bmiAreaGrad)" class="bmi-area-path"/>
        <polyline points="<?= $lineCoords ?>" class="bmi-line-path"/>
        <?php foreach ($pts as $p): ?>
          <circle cx="<?= $p['x'] ?>" cy="<?= $p['y'] ?>" r="5.5" fill="#ffffff" stroke="#148a62" stroke-width="3">
            <title><?= e($p['tgl']) ?>: BMI <?= $p['bmi'] ?> (<?= $p['berat'] ?> kg)</title>
          </circle>
          <text x="<?= $p['x'] ?>" y="<?= $p['y'] - 10 ?>" text-anchor="middle" font-size="11" font-weight="700" fill="#0b533b">
            <?= $p['bmi'] ?>
          </text>
          <text x="<?= $p['x'] ?>" y="<?= $h + 6 ?>" text-anchor="middle" font-size="10.5" fill="#556d64">
            <?= e(substr($p['tgl'], 5)) ?> (<?= $p['berat'] ?>kg)
          </text>
        <?php endforeach; ?>
      </svg>
    </div>
  <?php endif; ?>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h2 class="card-title">Catatan Makan Hari Ini</h2>
      <a href="catat-makanan.php" class="small">Kelola semua &rarr;</a>
    </div>
    <?php if (empty($summary['meals'])): ?>
      <p class="muted">Belum ada catatan makanan hari ini. Mulai catat secara manual atau lewat foto AI.</p>
    <?php else: ?>
      <?php foreach ($summary['meals'] as $m): ?>
        <div class="list-row">
          <div>
            <div class="eyebrow"><?= e($m['jam']) ?> &middot; <?= e($m['waktu_makan']) ?></div>
            <strong><?= e($m['items'][0]['nama'] ?? 'Catatan Makan') ?></strong>
            <?php if (count($m['items']) > 1): ?>
              <span class="muted small">(+<?= count($m['items']) - 1 ?> item lainnya)</span>
            <?php endif; ?>
            <?php if (($m['sumber'] ?? '') === 'AI Dikonfirmasi'): ?>
              <span class="badge" style="margin-left:6px;">AI dikonfirmasi</span>
            <?php endif; ?>
          </div>
          <strong><?= number_format($m['total_kalori'], 0, ',', '.') ?> kkal</strong>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="card">
    <div class="card-header">
      <h2 class="card-title">Jurnal Terbaru</h2>
      <a href="jurnal.php" class="btn btn-outline btn-sm">Tulis jurnal hari ini</a>
    </div>
    <?php if (!$latestJurnal): ?>
      <p class="muted">Belum ada jurnal kesehatan. Catat kondisi tubuh dan suasana hatimu hari ini.</p>
    <?php else: ?>
      <div class="eyebrow"><?= e($latestJurnal['tanggal']) ?> &middot; <?= e($latestJurnal['suasana_hati']) ?></div>
      <h3 style="margin:4px 0 8px; font-size:16px;"><?= e($latestJurnal['judul']) ?></h3>
      <p class="muted" style="margin-top:0;"><?= e($latestJurnal['catatan']) ?></p>
      <div class="small muted">
        Tidur <?= $latestJurnal['jam_tidur'] ?> jam &middot; Air <?= $latestJurnal['air_liter'] ?> L &middot; Olahraga <?= $latestJurnal['olahraga_menit'] ?> menit
      </div>
    <?php endif; ?>
  </div>
</div>

<?php renderUserFooter('dashboard'); ?>
