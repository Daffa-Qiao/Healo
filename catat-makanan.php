<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$errors = [];
$selectedDate = $_GET['tanggal'] ?? date('Y-m-d');

// Pre-fill dari UC-09 (Analisis Foto AI) atau UC-11 (Menu Sehat)
$prefill = $_SESSION['meal_prefill'] ?? null;
if (isset($_GET['clear_prefill'])) {
    unset($_SESSION['meal_prefill']);
    $prefill = null;
}

$allMeals = readData('catatan_makan');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';

    if ($action === 'create') {
        $tanggal = trim($_POST['tanggal'] ?? date('Y-m-d'));
        $waktuMakan = trim($_POST['waktu_makan'] ?? 'Sarapan');
        $jam = trim($_POST['jam'] ?? date('H:i'));
        $sumber = trim($_POST['sumber'] ?? 'Manual');

        $names = $_POST['item_nama'] ?? [];
        $porsis = $_POST['item_porsi'] ?? [];
        $satuans = $_POST['item_satuan'] ?? [];
        $kaloris = $_POST['item_kalori'] ?? [];
        $proteins = $_POST['item_protein'] ?? [];
        $karbos = $_POST['item_karbo'] ?? [];
        $lemaks = $_POST['item_lemak'] ?? [];

        $items = [];
        $totKal = 0; $totPro = 0; $totKar = 0; $totLem = 0;

        for ($i = 0; $i < count($names); $i++) {
            $nm = trim($names[$i] ?? '');
            $kal = (float)($kaloris[$i] ?? 0);
            if ($nm === '') continue;
            if ($kal <= 0) {
                $errors[] = "Kalori untuk item '{$nm}' harus lebih dari 0.";
                continue;
            }
            $por = max(0.1, (float)($porsis[$i] ?? 1));
            $sat = trim($satuans[$i] ?? 'Porsi') ?: 'Porsi';
            $pro = max(0, (float)($proteins[$i] ?? 0));
            $kar = max(0, (float)($karbos[$i] ?? 0));
            $lem = max(0, (float)($lemaks[$i] ?? 0));

            $items[] = [
                'nama' => $nm,
                'porsi' => $por,
                'satuan' => $sat,
                'kalori' => $kal,
                'protein' => $pro,
                'karbo' => $kar,
                'lemak' => $lem,
            ];
            $totKal += $kal;
            $totPro += $pro;
            $totKar += $kar;
            $totLem += $lem;
        }

        if (empty($items) && empty($errors)) {
            $errors[] = 'Minimal 1 item makanan valid harus diisi.';
        }

        if (empty($errors)) {
            $newId = generateId('meal');
            $allMeals[] = [
                'id' => $newId,
                'pengguna_id' => $user['id'],
                'tanggal' => $tanggal,
                'waktu_makan' => $waktuMakan,
                'jam' => $jam,
                'sumber' => $sumber,
                'items' => $items,
                'total_kalori' => round($totKal),
                'total_protein' => round($totPro, 1),
                'total_karbo' => round($totKar, 1),
                'total_lemak' => round($totLem, 1),
            ];
            writeData('catatan_makan', $allMeals);
            unset($_SESSION['meal_prefill']);
            logAudit($user['id'], 'CREATE_CATATAN_MAKAN', 'CatatanMakan', $newId, ['kalori' => round($totKal)]);
            setFlash('success', "Catatan makanan ({$waktuMakan}) berhasil disimpan.");
            header('Location: catat-makanan.php?tanggal=' . urlencode($tanggal));
            exit;
        }
    }

    if ($action === 'delete') {
        $delId = $_POST['id'] ?? '';
        $filtered = array_values(array_filter($allMeals, fn($m) => !($m['id'] === $delId && $m['pengguna_id'] === $user['id'])));
        writeData('catatan_makan', $filtered);
        logAudit($user['id'], 'DELETE_CATATAN_MAKAN', 'CatatanMakan', $delId);
        setFlash('success', 'Catatan makanan berhasil dihapus.');
        header('Location: catat-makanan.php?tanggal=' . urlencode($selectedDate));
        exit;
    }
}

$dailyMeals = array_values(array_filter($allMeals, fn($m) => $m['pengguna_id'] === $user['id'] && $m['tanggal'] === $selectedDate));
$totalDayKal = array_sum(array_column($dailyMeals, 'total_kalori'));

renderUserHeader($user, 'makanan', 'Catat Makanan');
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $err): ?><div>&bull; <?= e($err) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($prefill): ?>
  <div class="alert alert-info" style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
    <span>Data makanan telah diisi otomatis dari <strong><?= e($prefill['sumber']) ?></strong>. Silakan periksa lalu simpan.</span>
    <a href="catat-makanan.php?clear_prefill=1" class="btn btn-ghost btn-sm">Reset Form</a>
  </div>
<?php endif; ?>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h2 class="card-title">Detail Makanan</h2>
      <!-- Tombol Extend UC-09 -->
      <a href="analisis-foto.php" class="btn btn-outline btn-sm">Isi dari Foto AI</a>
    </div>

    <form method="post" action="catat-makanan.php?tanggal=<?= e($selectedDate) ?>">
      <input type="hidden" name="action" value="create">
      <input type="hidden" name="sumber" value="<?= e($prefill['sumber'] ?? 'Manual') ?>">

      <div class="grid-3">
        <div class="form-group">
          <label>Tanggal</label>
          <input type="date" name="tanggal" value="<?= e($selectedDate) ?>" required>
        </div>
        <div class="form-group">
          <label>Waktu makan</label>
          <select name="waktu_makan">
            <?php foreach (['Sarapan', 'Makan Siang', 'Makan Malam', 'Camilan'] as $wm): ?>
              <option value="<?= $wm ?>" <?= ($prefill['waktu_makan'] ?? '') === $wm ? 'selected' : '' ?>><?= $wm ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Jam</label>
          <input type="time" name="jam" value="<?= date('H:i') ?>">
        </div>
      </div>

      <div id="items-container">
        <div class="privacy-card item-row" style="margin-bottom:12px;">
          <div class="form-group">
            <label>Nama makanan</label>
            <input type="text" name="item_nama[]" value="<?= e($prefill['nama'] ?? '') ?>" placeholder="Contoh: Oatmeal Susu Rendah Lemak" required>
          </div>
          <div class="grid-3">
            <div class="form-group">
              <label>Porsi</label>
              <input type="number" step="0.1" name="item_porsi[]" value="<?= e($prefill['porsi'] ?? '1.0') ?>" required>
            </div>
            <div class="form-group">
              <label>Satuan</label>
              <input type="text" name="item_satuan[]" value="<?= e($prefill['satuan'] ?? 'Porsi') ?>" required>
            </div>
            <div class="form-group">
              <label>Kalori (kkal)</label>
              <input type="number" name="item_kalori[]" value="<?= e($prefill['kalori'] ?? '') ?>" placeholder="380" required>
            </div>
          </div>
          <div class="grid-3">
            <div class="form-group" style="margin-bottom:0;">
              <label>Protein (g)</label>
              <input type="number" step="0.1" name="item_protein[]" value="<?= e($prefill['protein'] ?? '0') ?>">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label>Karbohidrat (g)</label>
              <input type="number" step="0.1" name="item_karbo[]" value="<?= e($prefill['karbo'] ?? '0') ?>">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label>Lemak (g)</label>
              <input type="number" step="0.1" name="item_lemak[]" value="<?= e($prefill['lemak'] ?? '0') ?>">
            </div>
          </div>
        </div>
      </div>

      <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <button type="button" class="btn btn-outline btn-sm" onclick="addFoodItem()">+ Tambahkan Item Makanan</button>
        <button type="submit" class="btn btn-primary">Simpan Makanan</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Rincian Makanan Tanggal <?= e($selectedDate) ?></h2>
        <div class="muted small">Total: <strong><?= number_format($totalDayKal, 0, ',', '.') ?> kkal</strong></div>
      </div>
      <form method="get" action="catat-makanan.php" style="display:flex; gap:6px;">
        <input type="date" name="tanggal" value="<?= e($selectedDate) ?>" style="padding:6px 10px;">
        <button type="submit" class="btn btn-outline btn-sm">Lihat</button>
      </form>
    </div>

    <?php if (empty($dailyMeals)): ?>
      <p class="muted">Belum ada catatan makanan pada tanggal ini.</p>
    <?php else: ?>
      <?php foreach ($dailyMeals as $m): ?>
        <div class="list-row" style="align-items:flex-start;">
          <div style="flex:1;">
            <div class="eyebrow"><?= e($m['jam']) ?> &middot; <?= e($m['waktu_makan']) ?> &middot; <?= e($m['sumber']) ?></div>
            <?php foreach ($m['items'] as $it): ?>
              <div style="margin:4px 0;">
                <strong><?= e($it['nama']) ?></strong>
                <span class="muted small">(<?= $it['porsi'] ?> <?= e($it['satuan']) ?> &middot; <?= $it['kalori'] ?> kkal)</span><br>
                <span class="muted small">P <?= $it['protein'] ?> g &middot; K <?= $it['karbo'] ?> g &middot; L <?= $it['lemak'] ?> g</span>
              </div>
            <?php endforeach; ?>
            <div class="badge" style="margin-top:6px;">Total <?= number_format($m['total_kalori'], 0, ',', '.') ?> kkal</div>
          </div>
          <form method="post" action="catat-makanan.php?tanggal=<?= e($selectedDate) ?>" onsubmit="return confirm('Hapus catatan makanan ini?');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= e($m['id']) ?>">
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
          </form>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<script>
function addFoodItem() {
  const container = document.getElementById('items-container');
  const first = container.querySelector('.item-row');
  const clone = first.cloneNode(true);
  clone.querySelectorAll('input').forEach(inp => {
    if (inp.name === 'item_porsi[]') inp.value = '1.0';
    else if (inp.name === 'item_satuan[]') inp.value = 'Porsi';
    else if (['item_protein[]','item_karbo[]','item_lemak[]'].includes(inp.name)) inp.value = '0';
    else inp.value = '';
  });
  container.appendChild(clone);
}
</script>

<?php renderUserFooter('makanan'); ?>
