<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$profile = getUserProfile($user['id']);
$allMenus = array_values(array_filter(readData('menu_sehat'), fn($m) => !empty($m['status_aktif'])));

// Aksi log langsung menu sehat ke UC-07 Catat Makanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'use_menu') {
    $menuId = $_POST['menu_id'] ?? '';
    foreach ($allMenus as $m) {
        if ($m['id'] === $menuId) {
            $_SESSION['meal_prefill'] = [
                'sumber' => 'Katalog Menu Sehat',
                'waktu_makan' => $m['waktu_makan'],
                'nama' => $m['nama_menu'],
                'porsi' => 1.0,
                'satuan' => 'Porsi',
                'kalori' => $m['kalori'],
                'protein' => $m['protein'],
                'karbo' => $m['karbo'],
                'lemak' => $m['lemak'],
            ];
            logAudit($user['id'], 'SELECT_MENU_SEHAT', 'MenuSehat', $m['id']);
            header('Location: catat-makanan.php');
            exit;
        }
    }
}

$q = trim($_GET['q'] ?? '');
$waktuFilter = trim($_GET['waktu'] ?? '');
$detailSlug = trim($_GET['detail'] ?? '');
$detailMenu = null;

$filtered = array_values(array_filter($allMenus, function ($m) use ($q, $waktuFilter) {
    if ($waktuFilter !== '' && $m['waktu_makan'] !== $waktuFilter) {
        return false;
    }
    if ($q !== '') {
        $hay = strtolower($m['nama_menu'] . ' ' . $m['deskripsi'] . ' ' . $m['preferensi']);
        if (!str_contains($hay, strtolower($q))) {
            return false;
        }
    }
    return true;
}));

if ($detailSlug !== '') {
    foreach ($allMenus as $m) {
        if ($m['segmen_url'] === $detailSlug) {
            $detailMenu = $m;
            break;
        }
    }
}

renderUserHeader($user, 'menu', 'Menu Sehat');
?>

<div class="card">
  <div class="card-header">
    <div>
      <h2 class="card-title">Temukan Menu</h2>
      <div class="muted small">Kurasi referensi gizi sesuai preferensimu.</div>
    </div>
    <?php if (!empty($profile['alergi'])): ?>
      <span class="badge">PREFERENSI: <?= strtoupper(e($profile['alergi'])) ?></span>
    <?php endif; ?>
  </div>

  <form method="get" action="menu-sehat.php" style="display:flex; gap:10px; flex-wrap:wrap;">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama menu sehat..." style="flex:2; min-width:200px;">
    <select name="waktu" style="flex:1; min-width:160px;">
      <option value="">Semua waktu makan</option>
      <?php foreach (['Sarapan', 'Makan Siang', 'Makan Malam', 'Camilan'] as $w): ?>
        <option value="<?= $w ?>" <?= $waktuFilter === $w ? 'selected' : '' ?>><?= $w ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Cari Menu</button>
    <?php if ($q !== '' || $waktuFilter !== ''): ?>
      <a href="menu-sehat.php" class="btn btn-ghost">Reset</a>
    <?php endif; ?>
  </form>
  <div class="filter-pills">
    <?php foreach (['' => 'Semua Menu', 'Sarapan' => 'Sarapan', 'Makan Siang' => 'Makan Siang', 'Makan Malam' => 'Makan Malam', 'Camilan' => 'Camilan'] as $val => $lbl):
      $href = 'menu-sehat.php' . ($val !== '' ? '?waktu=' . urlencode($val) . ($q !== '' ? '&q=' . urlencode($q) : '') : ($q !== '' ? '?q=' . urlencode($q) : ''));
    ?>
      <a href="<?= e($href) ?>" class="filter-pill <?= $waktuFilter === $val ? 'active' : '' ?>"><?= e($lbl) ?></a>
    <?php endforeach; ?>
  </div>
</div>

<?php if ($detailMenu): ?>
  <div class="card" style="border-color:var(--primary);">
    <div class="card-header">
      <div>
        <div class="eyebrow"><?= strtoupper(e($detailMenu['waktu_makan'])) ?> &middot; <?= e($detailMenu['preferensi']) ?></div>
        <h2 class="card-title"><?= e($detailMenu['nama_menu']) ?></h2>
      </div>
      <a href="menu-sehat.php" class="btn btn-ghost btn-sm">Tutup Detail</a>
    </div>
    <p><?= e($detailMenu['deskripsi']) ?></p>
    <div style="margin-bottom:14px;">
      <span class="badge"><?= $detailMenu['kalori'] ?> kkal</span>
      <span class="badge badge-neutral">P <?= $detailMenu['protein'] ?> g &middot; K <?= $detailMenu['karbo'] ?> g &middot; L <?= $detailMenu['lemak'] ?> g</span>
    </div>
    <div class="grid-2">
      <div>
        <strong>Bahan-bahan:</strong>
        <ul>
          <?php foreach ($detailMenu['bahan'] as $b): ?><li><?= e($b) ?></li><?php endforeach; ?>
        </ul>
      </div>
      <div>
        <strong>Langkah penyajian:</strong>
        <ol>
          <?php foreach ($detailMenu['langkah'] as $l): ?><li><?= e($l) ?></li><?php endforeach; ?>
        </ol>
      </div>
    </div>
    <form method="post" action="menu-sehat.php" style="margin-top:12px;">
      <input type="hidden" name="action" value="use_menu">
      <input type="hidden" name="menu_id" value="<?= e($detailMenu['id']) ?>">
      <button type="submit" class="btn btn-primary">Catat ke Makanan Hari Ini</button>
    </form>
  </div>
<?php endif; ?>

<?php if (empty($filtered)): ?>
  <!-- Percabangan Activity Diagram UC-11: Hasil Kosong -->
  <div class="card">
    <h3 class="card-title">Menu sehat tidak ditemukan</h3>
    <p class="muted">Tidak ada menu yang cocok dengan kata kunci atau filter yang dipilih. Coba ubah kata kunci pencarianmu.</p>
    <a href="menu-sehat.php" class="btn btn-outline btn-sm">Tampilkan Semua Menu</a>
  </div>
<?php else: ?>
  <div class="grid-3">
    <?php foreach ($filtered as $m): ?>
      <div class="card" style="display:flex; flex-direction:column; justify-content:space-between;">
        <div>
          <div class="eyebrow"><?= strtoupper(e($m['waktu_makan'])) ?></div>
          <h3 class="card-title" style="margin-bottom:6px;"><?= e($m['nama_menu']) ?></h3>
          <div style="margin-bottom:8px;">
            <strong><?= $m['kalori'] ?> kkal</strong>
            <span class="muted small">&middot; P <?= $m['protein'] ?>g &middot; K <?= $m['karbo'] ?>g &middot; L <?= $m['lemak'] ?>g</span>
          </div>
          <p class="muted small"><?= e($m['deskripsi']) ?></p>
          <?php if (!empty($m['bebas_kacang'])): ?>
            <div class="small" style="color:var(--primary); font-weight:600; margin-bottom:12px;">&check; Sesuai preferensi bebas kacang</div>
          <?php endif; ?>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
          <a href="menu-sehat.php?detail=<?= e($m['segmen_url']) ?>" class="btn btn-outline btn-sm" style="flex:1;">Lihat detail menu</a>
          <form method="post" action="menu-sehat.php">
            <input type="hidden" name="action" value="use_menu">
            <input type="hidden" name="menu_id" value="<?= e($m['id']) ?>">
            <button type="submit" class="btn btn-primary btn-sm">+ Catat</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<p class="muted small">Referensi gizi umum, bukan resep diet klinis personal. Tetap periksa bahan dan risiko kontaminasi alergen.</p>

<?php renderUserFooter('menu'); ?>
