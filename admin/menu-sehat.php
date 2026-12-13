<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/includes/layout.php';

$admin = requireRole('Admin', '../');
$errors = [];
$menus = readData('menu_sehat');
$editId = $_GET['edit'] ?? '';
$editMenu = null;

foreach ($menus as $m) {
    if ($m['id'] === $editId) {
        $editMenu = $m;
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = trim($_POST['id'] ?? '');
        $nama = trim($_POST['nama_menu'] ?? '');
        $slug = strtolower(trim($_POST['segmen_url'] ?? ''));
        if ($slug === '' && $nama !== '') {
            $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($nama)), '-');
        }
        $waktu = trim($_POST['waktu_makan'] ?? 'Makan Siang');
        $pref = trim($_POST['preferensi'] ?? 'Gizi Seimbang');
        $kal = (int)($_POST['kalori'] ?? 0);
        $pro = (float)($_POST['protein'] ?? 0);
        $kar = (float)($_POST['karbo'] ?? 0);
        $lem = (float)($_POST['lemak'] ?? 0);
        $desk = trim($_POST['deskripsi'] ?? '');
        $bahanRaw = trim($_POST['bahan'] ?? '');
        $langkahRaw = trim($_POST['langkah'] ?? '');
        $aktif = isset($_POST['status_aktif']);

        if ($nama === '' || $slug === '' || $kal <= 0) {
            $errors[] = 'Nama menu, segmen URL, dan kalori (> 0) wajib diisi.';
        }

        foreach ($menus as $m) {
            if ($m['segmen_url'] === $slug && $m['id'] !== $id) {
                $errors[] = "Segmen URL '{$slug}' sudah dipakai menu lain.";
                break;
            }
        }

        if (empty($errors)) {
            $bahanArr = array_values(array_filter(array_map('trim', explode("\n", $bahanRaw))));
            $langkahArr = array_values(array_filter(array_map('trim', explode("\n", $langkahRaw))));

            $record = [
                'id' => $id !== '' ? $id : generateId('mn'),
                'segmen_url' => $slug,
                'nama_menu' => $nama,
                'waktu_makan' => $waktu,
                'preferensi' => $pref,
                'bebas_kacang' => true,
                'kalori' => $kal,
                'protein' => $pro,
                'karbo' => $kar,
                'lemak' => $lem,
                'deskripsi' => $desk,
                'bahan' => !empty($bahanArr) ? $bahanArr : ['Bahan segar pilihan'],
                'langkah' => !empty($langkahArr) ? $langkahArr : ['Siapkan dan sajikan hangat'],
                'sumber_referensi' => 'Kurasi Gizi HEALO',
                'status_aktif' => $aktif,
            ];

            $updated = false;
            foreach ($menus as $i => $m) {
                if ($m['id'] === $record['id']) {
                    $menus[$i] = $record;
                    $updated = true;
                    break;
                }
            }
            if (!$updated) $menus[] = $record;

            writeData('menu_sehat', $menus);
            logAudit($admin['id'], $updated ? 'UPDATE_MENU_SEHAT' : 'CREATE_MENU_SEHAT', 'MenuSehat', $record['id'], ['slug' => $slug]);
            setFlash('success', $updated ? 'Menu sehat berhasil diperbarui.' : 'Menu sehat baru berhasil ditambahkan.');
            header('Location: menu-sehat.php');
            exit;
        }
    }

    if ($action === 'toggle') {
        $tid = $_POST['id'] ?? '';
        foreach ($menus as $i => $m) {
            if ($m['id'] === $tid) {
                $menus[$i]['status_aktif'] = empty($m['status_aktif']);
                break;
            }
        }
        writeData('menu_sehat', $menus);
        logAudit($admin['id'], 'TOGGLE_MENU_SEHAT', 'MenuSehat', $tid);
        setFlash('success', 'Status publikasi menu sehat diperbarui.');
        header('Location: menu-sehat.php');
        exit;
    }

    if ($action === 'delete') {
        $did = $_POST['id'] ?? '';
        $menus = array_values(array_filter($menus, fn($m) => $m['id'] !== $did));
        writeData('menu_sehat', $menus);
        logAudit($admin['id'], 'DELETE_MENU_SEHAT', 'MenuSehat', $did);
        setFlash('success', 'Menu sehat berhasil dihapus dari katalog.');
        header('Location: menu-sehat.php');
        exit;
    }
}

$totalUsers = count(array_filter(readData('pengguna'), fn($u) => $u['peran'] === 'User' && empty($u['deleted_at'])));
$activeMenusCount = count(array_filter($menus, fn($m) => !empty($m['status_aktif'])));
$totalAudits = count(readData('log_audit'));

renderAdminHeader($admin, 'menu', 'Kelola Menu Sehat');
?>

<p class="muted" style="margin-top:0;">Batas akses admin: hanya katalog dan metrik agregat. Data profil, jurnal, foto, serta nutrisi pribadi tidak dapat diakses.</p>

<div class="grid-3">
  <div class="card">
    <div class="eyebrow">PENGGUNA TERDAFTAR</div>
    <div class="stat-value"><?= $totalUsers ?></div>
    <div class="stat-sub">Data agregat</div>
  </div>
  <div class="card">
    <div class="eyebrow">MENU SEHAT AKTIF</div>
    <div class="stat-value"><?= $activeMenusCount ?> / <?= count($menus) ?></div>
    <div class="stat-sub">Data agregat</div>
  </div>
  <div class="card">
    <div class="eyebrow">AUDIT EVENT AMAN</div>
    <div class="stat-value"><?= $totalAudits ?></div>
    <div class="stat-sub">Tanpa IP mentah</div>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $err): ?><div>&bull; <?= e($err) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h2 class="card-title"><?= $editMenu ? 'Edit Menu Sehat' : '+ Tambah Menu Sehat Baru' ?></h2>
      <?php if ($editMenu): ?><a href="menu-sehat.php" class="btn btn-ghost btn-sm">Batal Edit</a><?php endif; ?>
    </div>
    <form method="post" action="menu-sehat.php">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= e($editMenu['id'] ?? '') ?>">

      <div class="form-group">
        <label>Nama menu sehat</label>
        <input type="text" name="nama_menu" value="<?= e($editMenu['nama_menu'] ?? '') ?>" placeholder="Contoh: Salmon Panggang & Brokoli" required>
      </div>
      <div class="grid-2">
        <div class="form-group">
          <label>Segmen URL (slug unik)</label>
          <input type="text" name="segmen_url" value="<?= e($editMenu['segmen_url'] ?? '') ?>" placeholder="salmon-panggang-brokoli">
        </div>
        <div class="form-group">
          <label>Waktu makan</label>
          <select name="waktu_makan">
            <?php foreach (['Sarapan', 'Makan Siang', 'Makan Malam', 'Camilan'] as $w): ?>
              <option value="<?= $w ?>" <?= ($editMenu['waktu_makan'] ?? '') === $w ? 'selected' : '' ?>><?= $w ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="grid-4">
        <div class="form-group">
          <label>Kalori</label>
          <input type="number" name="kalori" value="<?= e($editMenu['kalori'] ?? '450') ?>" required>
        </div>
        <div class="form-group">
          <label>Protein (g)</label>
          <input type="number" step="0.1" name="protein" value="<?= e($editMenu['protein'] ?? '30') ?>">
        </div>
        <div class="form-group">
          <label>Karbo (g)</label>
          <input type="number" step="0.1" name="karbo" value="<?= e($editMenu['karbo'] ?? '45') ?>">
        </div>
        <div class="form-group">
          <label>Lemak (g)</label>
          <input type="number" step="0.1" name="lemak" value="<?= e($editMenu['lemak'] ?? '12') ?>">
        </div>
      </div>

      <div class="form-group">
        <label>Deskripsi singkat</label>
        <textarea name="deskripsi" rows="2"><?= e($editMenu['deskripsi'] ?? '') ?></textarea>
      </div>
      <div class="grid-2">
        <div class="form-group">
          <label>Bahan-bahan (1 baris per bahan)</label>
          <textarea name="bahan" rows="3"><?= e(isset($editMenu['bahan']) ? implode("\n", $editMenu['bahan']) : '') ?></textarea>
        </div>
        <div class="form-group">
          <label>Langkah penyajian (1 baris per langkah)</label>
          <textarea name="langkah" rows="3"><?= e(isset($editMenu['langkah']) ? implode("\n", $editMenu['langkah']) : '') ?></textarea>
        </div>
      </div>

      <label class="checkbox-row">
        <input type="checkbox" name="status_aktif" <?= ($editMenu['status_aktif'] ?? true) ? 'checked' : '' ?>>
        <span>Aktifkan menu di katalog pengguna</span>
      </label>

      <button type="submit" class="btn btn-primary btn-block"><?= $editMenu ? 'Simpan Perubahan Menu' : 'Tambah Menu Sehat' ?></button>
    </form>
  </div>

  <div class="card">
    <h2 class="card-title" style="margin-bottom:14px;">Katalog Menu Sehat</h2>
    <?php foreach ($menus as $m): ?>
      <div class="list-row" style="align-items:flex-start;">
        <div style="flex:1;">
          <strong><?= e($m['nama_menu']) ?></strong>
          <?php if (!empty($m['status_aktif'])): ?>
            <span class="badge" style="margin-left:6px;">Aktif</span>
          <?php else: ?>
            <span class="badge badge-neutral" style="margin-left:6px;">Nonaktif</span>
          <?php endif; ?>
          <div class="muted small" style="margin-top:4px;">
            <code><?= e($m['segmen_url']) ?></code> &middot; <?= e($m['waktu_makan']) ?> &middot; <?= $m['kalori'] ?> kkal
          </div>
        </div>
        <div style="display:flex; gap:6px; flex-wrap:wrap;">
          <a href="menu-sehat.php?edit=<?= e($m['id']) ?>" class="btn btn-outline btn-sm">Edit Menu</a>
          <form method="post" action="menu-sehat.php">
            <input type="hidden" name="action" value="toggle">
            <input type="hidden" name="id" value="<?= e($m['id']) ?>">
            <button type="submit" class="btn btn-ghost btn-sm"><?= !empty($m['status_aktif']) ? 'Nonaktifkan' : 'Aktifkan Menu' ?></button>
          </form>
          <form method="post" action="menu-sehat.php" onsubmit="return confirm('Hapus menu ini?');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= e($m['id']) ?>">
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php renderAdminFooter('menu'); ?>
