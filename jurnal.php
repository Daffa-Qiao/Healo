<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$errors = [];
$editId = $_GET['edit'] ?? '';
$editItem = null;

$allJurnals = readData('jurnal_kesehatan');
foreach ($allJurnals as $j) {
    if ($j['id'] === $editId && $j['pengguna_id'] === $user['id'] && empty($j['deleted_at'])) {
        $editItem = $j;
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';

    if ($action === 'save') {
        $id = trim($_POST['id'] ?? '');
        $tanggal = trim($_POST['tanggal'] ?? date('Y-m-d'));
        $suasana = trim($_POST['suasana_hati'] ?? 'Tenang');
        $judul = trim($_POST['judul'] ?? '');
        $td = trim($_POST['tekanan_darah'] ?? '120/80');
        $tidur = (float)($_POST['jam_tidur'] ?? 0);
        $air = (float)($_POST['air_liter'] ?? 0);
        $olahraga = (int)($_POST['olahraga_menit'] ?? 0);
        $catatan = trim($_POST['catatan'] ?? '');
        $entriJenis = trim($_POST['entri_jenis'] ?? '');
        $entriKet = trim($_POST['entri_keterangan'] ?? '');

        if ($judul === '' || $catatan === '') {
            $errors[] = 'Judul jurnal dan catatan harian wajib diisi.';
        } else {
            if ($id !== '') {
                foreach ($allJurnals as $idx => $item) {
                    if ($item['id'] === $id && $item['pengguna_id'] === $user['id']) {
                        $tambahan = $item['entri_tambahan'] ?? [];
                        if ($entriKet !== '') {
                            $tambahan[] = ['jenis' => $entriJenis ?: 'Catatan', 'keterangan' => $entriKet];
                        }
                        $allJurnals[$idx] = array_merge($item, [
                            'tanggal' => $tanggal,
                            'suasana_hati' => $suasana,
                            'judul' => $judul,
                            'tekanan_darah' => $td,
                            'jam_tidur' => $tidur,
                            'air_liter' => $air,
                            'olahraga_menit' => $olahraga,
                            'catatan' => $catatan,
                            'entri_tambahan' => $tambahan,
                        ]);
                        writeData('jurnal_kesehatan', $allJurnals);
                        logAudit($user['id'], 'UPDATE_JURNAL', 'JurnalKesehatan', $id);
                        setFlash('success', 'Entri jurnal kesehatan berhasil diperbarui.');
                        header('Location: jurnal.php');
                        exit;
                    }
                }
            } else {
                $newId = generateId('jrn');
                $tambahan = [];
                if ($entriKet !== '') {
                    $tambahan[] = ['jenis' => $entriJenis ?: 'Catatan', 'keterangan' => $entriKet];
                }
                $allJurnals[] = [
                    'id' => $newId,
                    'pengguna_id' => $user['id'],
                    'tanggal' => $tanggal,
                    'suasana_hati' => $suasana,
                    'judul' => $judul,
                    'tekanan_darah' => $td,
                    'jam_tidur' => $tidur,
                    'air_liter' => $air,
                    'olahraga_menit' => $olahraga,
                    'catatan' => $catatan,
                    'entri_tambahan' => $tambahan,
                    'deleted_at' => null,
                ];
                writeData('jurnal_kesehatan', $allJurnals);
                logAudit($user['id'], 'CREATE_JURNAL', 'JurnalKesehatan', $newId);
                setFlash('success', 'Jurnal kesehatan baru berhasil disimpan.');
                header('Location: jurnal.php');
                exit;
            }
        }
    }

    if ($action === 'delete') {
        $delId = $_POST['id'] ?? '';
        foreach ($allJurnals as $idx => $item) {
            if ($item['id'] === $delId && $item['pengguna_id'] === $user['id']) {
                $allJurnals[$idx]['deleted_at'] = date('Y-m-d H:i:s');
                break;
            }
        }
        writeData('jurnal_kesehatan', $allJurnals);
        logAudit($user['id'], 'SOFT_DELETE_JURNAL', 'JurnalKesehatan', $delId);
        setFlash('success', 'Jurnal kesehatan dipindahkan ke arsip terhapus.');
        header('Location: jurnal.php');
        exit;
    }
}

$myJurnals = array_values(array_filter($allJurnals, fn($j) => $j['pengguna_id'] === $user['id'] && empty($j['deleted_at'])));
usort($myJurnals, fn($a, $b) => strcmp($b['tanggal'], $a['tanggal']));

renderUserHeader($user, 'jurnal', 'Jurnal Kesehatan');
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $err): ?><div>&bull; <?= e($err) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h2 class="card-title"><?= $editItem ? 'Edit Entri Jurnal' : 'Bagaimana harimu?' ?></h2>
      <?php if ($editItem): ?>
        <a href="jurnal.php" class="btn btn-ghost btn-sm">Batal Edit</a>
      <?php endif; ?>
    </div>
    <form method="post" action="jurnal.php">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= e($editItem['id'] ?? '') ?>">

      <div class="grid-2">
        <div class="form-group">
          <label>Tanggal</label>
          <input type="date" name="tanggal" value="<?= e($editItem['tanggal'] ?? date('Y-m-d')) ?>" required>
        </div>
        <div class="form-group">
          <label>Suasana hati</label>
          <select name="suasana_hati">
            <?php foreach (['Tenang', 'Baik', 'Berenergi', 'Lelah', 'Stres'] as $mood): ?>
              <option value="<?= $mood ?>" <?= ($editItem['suasana_hati'] ?? '') === $mood ? 'selected' : '' ?>><?= $mood ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Judul jurnal</label>
        <input type="text" name="judul" value="<?= e($editItem['judul'] ?? '') ?>" placeholder="Misal: Evaluasi Energi Pagi & Hidrasi" required>
      </div>

      <div class="grid-2">
        <div class="form-group">
          <label>Tekanan darah (mmHg)</label>
          <input type="text" name="tekanan_darah" value="<?= e($editItem['tekanan_darah'] ?? '118/78') ?>">
        </div>
        <div class="form-group">
          <label>Tidur (jam)</label>
          <input type="number" step="0.5" name="jam_tidur" value="<?= e($editItem['jam_tidur'] ?? '7.5') ?>">
        </div>
      </div>

      <div class="grid-2">
        <div class="form-group">
          <label>Air minum (liter)</label>
          <input type="number" step="0.1" name="air_liter" value="<?= e($editItem['air_liter'] ?? '1.8') ?>">
        </div>
        <div class="form-group">
          <label>Olahraga (menit)</label>
          <input type="number" name="olahraga_menit" value="<?= e($editItem['olahraga_menit'] ?? '30') ?>">
        </div>
      </div>

      <div class="form-group">
        <label>Catatan harian <span class="badge">Terenkripsi</span></label>
        <textarea name="catatan" rows="3" placeholder="Tuliskan kondisi tubuh, energi, atau aktivitasmu..." required><?= e($editItem['catatan'] ?? '') ?></textarea>
      </div>

      <div class="privacy-card" style="margin-bottom:14px;">
        <div class="privacy-title">+ Entri Pendukung (Gejala / Catatan / Obat &amp; Suplemen)</div>
        <div class="grid-2" style="margin-top:8px;">
          <select name="entri_jenis">
            <option value="Catatan">Catatan</option>
            <option value="Gejala">Gejala</option>
            <option value="Obat/Suplemen">Obat/Suplemen</option>
          </select>
          <input type="text" name="entri_keterangan" placeholder="Opsional: keterangan entri tambahan">
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-block"><?= $editItem ? 'Perbarui Jurnal Kesehatan' : 'Simpan Jurnal Kesehatan' ?></button>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <h2 class="card-title">Cerita Sebelumnya</h2>
      <span class="badge">HANYA TERLIHAT OLEHMU</span>
    </div>
    <?php if (empty($myJurnals)): ?>
      <p class="muted">Belum ada cerita jurnal yang tersimpan.</p>
    <?php else: ?>
      <?php foreach ($myJurnals as $j): ?>
        <div class="list-row" style="align-items:flex-start;">
          <div style="flex:1;">
            <div class="eyebrow"><?= e($j['tanggal']) ?> &middot; <?= e($j['suasana_hati']) ?></div>
            <strong><?= e($j['judul']) ?></strong>
            <div class="muted small" style="margin:4px 0;">
              <?= e($j['tekanan_darah']) ?> mmHg &middot; Tidur <?= $j['jam_tidur'] ?> jam &middot; Air <?= $j['air_liter'] ?> L &middot; Olahraga <?= $j['olahraga_menit'] ?> menit
            </div>
            <p class="small" style="margin:4px 0;"><?= e($j['catatan']) ?></p>
            <?php if (!empty($j['entri_tambahan'])): ?>
              <div style="margin-top:6px;">
                <?php foreach ($j['entri_tambahan'] as $et): ?>
                  <span class="badge badge-neutral" style="margin-right:4px;"><?= e($et['jenis']) ?>: <?= e($et['keterangan']) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
          <div style="display:flex; gap:6px;">
            <a href="jurnal.php?edit=<?= e($j['id']) ?>" class="btn btn-outline btn-sm">Edit entri</a>
            <form method="post" action="jurnal.php" onsubmit="return confirm('Hapus jurnal ini?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= e($j['id']) ?>">
              <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php renderUserFooter('jurnal'); ?>
