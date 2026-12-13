<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/layout.php';

$user = requireRole('User');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $step = $_POST['step'] ?? '';

    // Tahap 1: Unggah foto atau pakai foto demo -> buat draft AnalisisMakanan
    if ($step === 'analyze') {
        $useDemo = isset($_POST['use_demo']);
        $fileName = 'foto-makan-siang.webp';
        $detected = [
            'nama' => 'Nasi Ayam Sayur',
            'porsi' => 1.0,
            'satuan' => 'Porsi',
            'kalori' => 540,
            'protein' => 32,
            'karbo' => 64,
            'lemak' => 14,
            'confidence' => 92,
        ];

        if (!$useDemo) {
            if (empty($_FILES['foto_makanan']['name'])) {
                $errors[] = 'Pilih file foto makanan (JPG, PNG, WEBP maksimal 5 MB) atau gunakan Contoh Foto Demo.';
            } else {
                $file = $_FILES['foto_makanan'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $errors[] = 'Format file harus JPG, PNG, atau WEBP.';
                } elseif ($file['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'Ukuran foto maksimal 5 MB.';
                } else {
                    $fileName = basename($file['name']);
                    $base = strtolower(pathinfo($fileName, PATHINFO_FILENAME));
                    if (str_contains($base, 'oat') || str_contains($base, 'pisang')) {
                        $detected = ['nama' => 'Oatmeal Pisang & Telur', 'porsi' => 1.0, 'satuan' => 'Mangkuk', 'kalori' => 380, 'protein' => 18, 'karbo' => 52, 'lemak' => 10, 'confidence' => 90];
                    } elseif (str_contains($base, 'salmon')) {
                        $detected = ['nama' => 'Salmon Panggang & Brokoli', 'porsi' => 1.0, 'satuan' => 'Porsi', 'kalori' => 480, 'protein' => 36, 'karbo' => 28, 'lemak' => 22, 'confidence' => 94];
                    } else {
                        $detected = ['nama' => ucwords(str_replace(['-', '_'], ' ', $base)), 'porsi' => 1.0, 'satuan' => 'Porsi', 'kalori' => 450, 'protein' => 25, 'karbo' => 48, 'lemak' => 15, 'confidence' => 88];
                    }
                }
            }
        }

        if (empty($errors)) {
            $draftId = generateId('ana');
            $_SESSION['food_analysis_draft'] = array_merge($detected, [
                'id' => $draftId,
                'file_name' => $fileName,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            logAudit($user['id'], 'CREATE_DRAFT_ANALISIS_FOTO', 'AnalisisMakanan', $draftId, ['file' => $fileName]);
            header('Location: analisis-foto.php');
            exit;
        }
    }

    // Tahap 2A: Konfirmasi Draft -> Pre-fill ke UC-07 Catat Makanan (atau simpan langsung)
    if ($step === 'confirm' && !empty($_SESSION['food_analysis_draft'])) {
        $draft = $_SESSION['food_analysis_draft'];
        $nama = trim($_POST['nama'] ?? $draft['nama']);
        $porsi = max(0.1, (float)($_POST['porsi'] ?? $draft['porsi']));
        $satuan = trim($_POST['satuan'] ?? $draft['satuan']);
        $kalori = max(1, (float)($_POST['kalori'] ?? $draft['kalori']));
        $protein = max(0, (float)($_POST['protein'] ?? $draft['protein']));
        $karbo = max(0, (float)($_POST['karbo'] ?? $draft['karbo']));
        $lemak = max(0, (float)($_POST['lemak'] ?? $draft['lemak']));
        $waktuMakan = trim($_POST['waktu_makan'] ?? 'Makan Siang');

        $_SESSION['meal_prefill'] = [
            'sumber' => 'AI Dikonfirmasi',
            'waktu_makan' => $waktuMakan,
            'nama' => $nama,
            'porsi' => $porsi,
            'satuan' => $satuan,
            'kalori' => $kalori,
            'protein' => $protein,
            'karbo' => $karbo,
            'lemak' => $lemak,
        ];
        logAudit($user['id'], 'CONFIRM_ANALISIS_FOTO', 'AnalisisMakanan', $draft['id']);
        unset($_SESSION['food_analysis_draft']);
        setFlash('success', 'Draft AI dikonfirmasi dan foto privat telah dihapus. Silakan simpan catatan makanan.');
        header('Location: catat-makanan.php');
        exit;
    }

    // Tahap 2B: Batalkan Draft -> Hapus FoodAnalysis
    if ($step === 'cancel' && !empty($_SESSION['food_analysis_draft'])) {
        $draft = $_SESSION['food_analysis_draft'];
        logAudit($user['id'], 'CANCEL_ANALISIS_FOTO', 'AnalisisMakanan', $draft['id']);
        unset($_SESSION['food_analysis_draft']);
        setFlash('info', 'Draft analisis dibatalkan dan foto privat telah dihapus.');
        header('Location: analisis-foto.php');
        exit;
    }
}

$draft = $_SESSION['food_analysis_draft'] ?? null;
renderUserHeader($user, 'foto', $draft ? 'Tinjau Hasil Analisis' : 'Isi Kalori dari Foto');
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $err): ?><div>&bull; <?= e($err) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if (!$draft): ?>
  <!-- Layar 1: Unggah Foto Makanan -->
  <div class="grid-2">
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">Unggah Foto Makanan</h2>
        <span class="badge">STORAGE PRIVAT TANPA URL PUBLIK</span>
      </div>
      <p class="muted">Ambil foto. Kenali asupanmu. Format JPG, PNG, atau WEBP maksimal 5 MB.</p>

      <form method="post" action="analisis-foto.php" enctype="multipart/form-data">
        <input type="hidden" name="step" value="analyze">
        <div class="form-group">
          <label>Pilih Foto dari Perangkat</label>
          <input type="file" name="foto_makanan" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <button type="submit" class="btn btn-primary">Analisis Foto Makanan</button>
          <button type="submit" name="use_demo" value="1" class="btn btn-outline">Gunakan Contoh Foto Demo</button>
        </div>
      </form>
      <p class="muted small" style="margin-top:14px; margin-bottom:0;">
        Foto dihapus otomatis setelah konfirmasi atau pembatalan. Hasil AI adalah estimasi, bukan pengukuran pasti.
      </p>
    </div>

    <div class="card">
      <h2 class="card-title" style="margin-bottom:14px;">Alur Analisis Privat</h2>
      <div class="list-row">
        <div>
          <div class="eyebrow">01. UNGGAH PRIVAT</div>
          <strong>Foto hanya dipakai untuk analisis ini</strong>
          <div class="muted small">Tidak disimpan di galeri publik maupun dibagikan ke pihak luar.</div>
        </div>
      </div>
      <div class="list-row">
        <div>
          <div class="eyebrow">02. DRAFT ESTIMASI AI</div>
          <strong>Nama, porsi, kalori, dan tingkat keyakinan</strong>
          <div class="muted small">Sistem membuat draft sementara sebelum masuk ke catatan makan.</div>
        </div>
      </div>
      <div class="list-row">
        <div>
          <div class="eyebrow">03. TINJAU &amp; KONFIRMASI</div>
          <strong>Koreksi hasil sebelum menjadi catatan makan</strong>
          <div class="muted small">Kamu memegang kendali penuh untuk mengubah nilai gizi atau membatalkan draft.</div>
        </div>
      </div>
    </div>
  </div>

<?php else: ?>
  <!-- Layar 2: Tinjau Hasil Analisis (Draft Review) -->
  <div class="alert alert-warning" style="background:var(--warning-bg); color:var(--warning); border-color:#f0d58c;">
    <strong>DRAFT REVIEW BELUM JADI MEAL</strong> &middot; Tinjau dan koreksi estimasi sebelum menyimpan. Foto privat dihapus setelah konfirmasi atau pembatalan.
  </div>

  <div class="grid-2">
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">Sumber Analisis Privat</h2>
        <span class="badge">KEYAKINAN AI <?= (int)$draft['confidence'] ?>%</span>
      </div>
      <div class="privacy-card">
        <div class="privacy-title"><?= e($draft['file_name']) ?></div>
        <p>Foto privat &middot; Tidak memiliki URL publik</p>
      </div>
      <div style="margin-top:16px;">
        <div class="eyebrow">ESTIMASI AWAL</div>
        <div class="stat-value"><?= number_format($draft['kalori'], 0, ',', '.') ?> kkal</div>
        <div class="muted small">Sumber: estimasi AI. Porsi sebenarnya dapat berbeda.</div>
      </div>
    </div>

    <div class="card">
      <h2 class="card-title" style="margin-bottom:14px;">Periksa &amp; Koreksi Detail Makanan</h2>
      <form method="post" action="analisis-foto.php">
        <div class="form-group">
          <label>Nama makanan</label>
          <input type="text" name="nama" value="<?= e($draft['nama']) ?>" required>
        </div>
        <div class="grid-3">
          <div class="form-group">
            <label>Waktu makan</label>
            <select name="waktu_makan">
              <option value="Sarapan">Sarapan</option>
              <option value="Makan Siang" selected>Makan Siang</option>
              <option value="Makan Malam">Makan Malam</option>
              <option value="Camilan">Camilan</option>
            </select>
          </div>
          <div class="form-group">
            <label>Porsi</label>
            <input type="number" step="0.1" name="porsi" value="<?= e($draft['porsi']) ?>" required>
          </div>
          <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" value="<?= e($draft['satuan']) ?>" required>
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label>Kalori (kkal)</label>
            <input type="number" name="kalori" value="<?= e($draft['kalori']) ?>" required>
          </div>
          <div class="form-group">
            <label>Protein (g)</label>
            <input type="number" step="0.1" name="protein" value="<?= e($draft['protein']) ?>">
          </div>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label>Karbohidrat (g)</label>
            <input type="number" step="0.1" name="karbo" value="<?= e($draft['karbo']) ?>">
          </div>
          <div class="form-group">
            <label>Lemak (g)</label>
            <input type="number" step="0.1" name="lemak" value="<?= e($draft['lemak']) ?>">
          </div>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
          <button type="submit" name="step" value="confirm" class="btn btn-primary">Konfirmasi &amp; Lanjut ke Catat Makanan</button>
          <button type="submit" name="step" value="cancel" class="btn btn-danger">Batalkan Draft</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php renderUserFooter('foto'); ?>
