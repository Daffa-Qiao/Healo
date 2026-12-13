<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

define('DATA_DIR', dirname(__DIR__) . '/data');
if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0777, true);
}

function e($str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function generateId(string $prefix = 'id'): string {
    return $prefix . '_' . bin2hex(random_bytes(5));
}

function getStorePath(string $entity): string {
    return DATA_DIR . '/' . $entity . '.json';
}

function readData(string $entity): array {
    $path = getStorePath($entity);
    if (!file_exists($path)) {
        return [];
    }
    $raw = file_get_contents($path);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function writeData(string $entity, array $data): bool {
    $path = getStorePath($entity);
    return file_put_contents($path, json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) !== false;
}

function logAudit(?string $aktorId, string $aksi, string $jenisSubjek, ?string $idSubjek, array $metadata = []): void {
    $logs = readData('log_audit');
    $logs[] = [
        'id' => generateId('aud'),
        'aktor_id' => $aktorId ?? 'guest',
        'aksi' => $aksi,
        'jenis_subjek' => $jenisSubjek,
        'id_subjek' => $idSubjek ?? '-',
        'metadata_aman' => $metadata,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    writeData('log_audit', $logs);
}

function seedDatabase(): void {
    // Seed Pengguna
    $users = readData('pengguna');
    if (empty($users)) {
        $users = [
            [
                'id' => 'usr_daffa',
                'nama' => 'Daffa Reivan Fathur Rahman',
                'email' => 'user@healo.id',
                'password_hash' => password_hash('user123', PASSWORD_DEFAULT),
                'peran' => 'User',
                'bahasa' => 'id',
                'email_verified_at' => '2026-11-01 08:00:00',
                'deleted_at' => null,
                'created_at' => '2026-11-01 08:00:00',
            ],
            [
                'id' => 'usr_admin',
                'nama' => 'Admin Operasional HEALO',
                'email' => 'admin@healo.id',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'peran' => 'Admin',
                'bahasa' => 'id',
                'email_verified_at' => '2026-11-01 07:00:00',
                'deleted_at' => null,
                'created_at' => '2026-11-01 07:00:00',
            ],
        ];
        writeData('pengguna', $users);
    }

    // Seed ProfilKesehatan
    $profiles = readData('profil_kesehatan');
    if (empty($profiles)) {
        $profiles = [
            [
                'id' => 'pk_daffa',
                'pengguna_id' => 'usr_daffa',
                'tinggi_cm' => 174,
                'berat_kg' => 68.0,
                'tanggal_lahir' => '2002-05-14',
                'gender' => 'Laki-laki',
                'tingkat_aktivitas' => 'Aktif sedang (3-5x/minggu)',
                'faktor_aktivitas' => 1.55,
                'tujuan_kesehatan' => 'Menjaga berat ideal',
                'kondisi_kesehatan' => 'Tidak ada riwayat penyakit kronis.',
                'alergi' => 'Alergi kacang tanah ringan.',
                'consented_at' => '2026-11-01 08:05:00',
                'updated_at' => '2026-11-30 07:30:00',
            ]
        ];
        writeData('profil_kesehatan', $profiles);
    }

    // Seed CatatanBMI
    $bmis = readData('catatan_bmi');
    if (empty($bmis)) {
        $bmis = [
            [
                'id' => 'bmi_01',
                'pengguna_id' => 'usr_daffa',
                'tinggi_cm' => 174,
                'berat_kg' => 69.2,
                'nilai_bmi' => 22.9,
                'kategori' => 'Normal',
                'waktu_ukur' => '2026-11-01 07:30',
            ],
            [
                'id' => 'bmi_02',
                'pengguna_id' => 'usr_daffa',
                'tinggi_cm' => 174,
                'berat_kg' => 68.5,
                'nilai_bmi' => 22.6,
                'kategori' => 'Normal',
                'waktu_ukur' => '2026-11-15 07:30',
            ],
            [
                'id' => 'bmi_03',
                'pengguna_id' => 'usr_daffa',
                'tinggi_cm' => 174,
                'berat_kg' => 68.0,
                'nilai_bmi' => 22.4,
                'kategori' => 'Normal',
                'waktu_ukur' => '2026-11-30 07:30',
            ],
        ];
        writeData('catatan_bmi', $bmis);
    }

    // Seed JurnalKesehatan
    $jurnals = readData('jurnal_kesehatan');
    if (empty($jurnals)) {
        $jurnals = [
            [
                'id' => 'jrn_01',
                'pengguna_id' => 'usr_daffa',
                'tanggal' => '2026-11-29',
                'judul' => 'Pemulihan Akhir Pekan',
                'suasana_hati' => 'Baik',
                'tekanan_darah' => '116/76',
                'jam_tidur' => 8.0,
                'air_liter' => 2.0,
                'olahraga_menit' => 45,
                'catatan' => 'Jalan sore 45 menit, kondisi tubuh bugar dan hidrasi terpenuhi.',
                'entri_tambahan' => [
                    ['jenis' => 'Catatan', 'keterangan' => 'Tidak ada kelelahan otot setelah jalan sore.']
                ],
                'deleted_at' => null,
            ],
            [
                'id' => 'jrn_02',
                'pengguna_id' => 'usr_daffa',
                'tanggal' => date('Y-m-d'),
                'judul' => 'Evaluasi Energi Pagi & Hidrasi',
                'suasana_hati' => 'Tenang',
                'tekanan_darah' => '118/78',
                'jam_tidur' => 7.5,
                'air_liter' => 1.8,
                'olahraga_menit' => 30,
                'catatan' => 'Tidur cukup nyenyak, jalan santai 30 menit di pagi hari, dan asupan air terjaga dengan baik.',
                'entri_tambahan' => [
                    ['jenis' => 'Catatan', 'keterangan' => 'Tidak ada keluhan alergi hari ini.'],
                    ['jenis' => 'Suplemen', 'keterangan' => 'Vitamin D3 1000 IU setelah sarapan.']
                ],
                'deleted_at' => null,
            ],
        ];
        writeData('jurnal_kesehatan', $jurnals);
    }

    // Seed ProfilNutrisi
    $nutrisi = readData('profil_nutrisi');
    if (empty($nutrisi)) {
        $nutrisi = [
            [
                'id' => 'pn_daffa',
                'pengguna_id' => 'usr_daffa',
                'tujuan_nutrisi' => 'Pemeliharaan Berat Badan',
                'tingkat_aktivitas' => 'Aktif Sedang',
                'preferensi_diet' => 'Gizi Seimbang',
                'target_kalori' => 2000,
                'target_protein' => 75,
                'target_karbo' => 250,
                'target_lemak' => 65,
                'target_hidrasi_liter' => 2.0,
                'pantangan' => 'Hindari makanan mengandung kacang tanah; prioritaskan protein tanpa lemak.',
                'sumber_kalkulasi' => 'KALKULASI OTOMATIS',
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];
        writeData('profil_nutrisi', $nutrisi);
    }

    // Seed CatatanMakan
    $meals = readData('catatan_makan');
    if (empty($meals)) {
        $today = date('Y-m-d');
        $meals = [
            [
                'id' => 'meal_01',
                'pengguna_id' => 'usr_daffa',
                'tanggal' => $today,
                'waktu_makan' => 'Sarapan',
                'jam' => '07:30',
                'sumber' => 'Manual',
                'items' => [
                    ['nama' => 'Oatmeal Pisang & Telur', 'porsi' => 1.0, 'satuan' => 'Mangkuk', 'kalori' => 380, 'protein' => 18, 'karbo' => 52, 'lemak' => 10]
                ],
                'total_kalori' => 380,
                'total_protein' => 18,
                'total_karbo' => 52,
                'total_lemak' => 10,
            ],
            [
                'id' => 'meal_02',
                'pengguna_id' => 'usr_daffa',
                'tanggal' => $today,
                'waktu_makan' => 'Makan Siang',
                'jam' => '12:30',
                'sumber' => 'AI Dikonfirmasi',
                'items' => [
                    ['nama' => 'Nasi Ayam Sayur', 'porsi' => 1.0, 'satuan' => 'Porsi', 'kalori' => 540, 'protein' => 32, 'karbo' => 64, 'lemak' => 14]
                ],
                'total_kalori' => 540,
                'total_protein' => 32,
                'total_karbo' => 64,
                'total_lemak' => 14,
            ],
            [
                'id' => 'meal_03',
                'pengguna_id' => 'usr_daffa',
                'tanggal' => $today,
                'waktu_makan' => 'Makan Malam',
                'jam' => '18:30',
                'sumber' => 'Manual',
                'items' => [
                    ['nama' => 'Salmon Panggang & Kentang', 'porsi' => 1.0, 'satuan' => 'Porsi', 'kalori' => 500, 'protein' => 34, 'karbo' => 45, 'lemak' => 18]
                ],
                'total_kalori' => 500,
                'total_protein' => 34,
                'total_karbo' => 45,
                'total_lemak' => 18,
            ],
        ];
        writeData('catatan_makan', $meals);
    }

    // Seed MenuSehat (Standalone catalog)
    $menus = readData('menu_sehat');
    if (empty($menus)) {
        $menus = [
            [
                'id' => 'mn_01',
                'segmen_url' => 'salmon-panggang-brokoli',
                'nama_menu' => 'Salmon Panggang & Brokoli',
                'waktu_makan' => 'Makan Malam',
                'preferensi' => 'Gizi Seimbang',
                'bebas_kacang' => true,
                'kalori' => 480,
                'protein' => 36,
                'karbo' => 28,
                'lemak' => 22,
                'deskripsi' => 'Fillet salmon panggang herb dengan brokoli kukus dan kentang panggang.',
                'bahan' => ['150g fillet salmon segar', '100g brokoli kukus', '100g kentang panggang', '1 sdt minyak zaitun', 'Lada hitam & lemon'],
                'langkah' => ['Bumbui salmon dengan lemon dan lada hitam.', 'Panggang salmon dan kentang pada suhu 190°C selama 15 menit.', 'Sajikan bersama brokoli kukus hangat.'],
                'sumber_referensi' => 'Kurasi Gizi HEALO',
                'status_aktif' => true,
            ],
            [
                'id' => 'mn_02',
                'segmen_url' => 'dada-ayam-panggang-quinoa',
                'nama_menu' => 'Dada Ayam Panggang & Quinoa',
                'waktu_makan' => 'Makan Siang',
                'preferensi' => 'Tinggi Protein',
                'bebas_kacang' => true,
                'kalori' => 520,
                'protein' => 42,
                'karbo' => 52,
                'lemak' => 12,
                'deskripsi' => 'Dada ayam tanpa kulit dipanggang rempah dengan quinoa pulen dan tomat ceri.',
                'bahan' => ['160g dada ayam fillet', '80g quinoa matang', '6 buah tomat ceri', '1 sdt bawang putih bubuk', 'Daun selada segar'],
                'langkah' => ['Marinasi dada ayam dengan bawang putih dan sedikit garam.', 'Panggang di teflon anti lengket hingga matang merata.', 'Sajikan di atas quinoa hangat dan tomat ceri.'],
                'sumber_referensi' => 'Kurasi Gizi HEALO',
                'status_aktif' => true,
            ],
            [
                'id' => 'mn_03',
                'segmen_url' => 'overnight-oats-berry-chia',
                'nama_menu' => 'Overnight Oats Berry & Chia',
                'waktu_makan' => 'Sarapan',
                'preferensi' => 'Gizi Seimbang',
                'bebas_kacang' => true,
                'kalori' => 340,
                'protein' => 14,
                'karbo' => 54,
                'lemak' => 7,
                'deskripsi' => 'Rolled oats direndam susu rendah lemak dengan potongan stroberi dan biji chia.',
                'bahan' => ['50g rolled oats', '150ml susu rendah lemak', '1 sdm biji chia', '5 buah stroberi segar', '1 sdt madu murni'],
                'langkah' => ['Campur oats, susu, dan biji chia dalam wadah tertutup.', 'Simpan di kulkas semalaman minimal 6 jam.', 'Tambahkan irisan stroberi dan madu sebelum disajikan.'],
                'sumber_referensi' => 'Kurasi Gizi HEALO',
                'status_aktif' => true,
            ],
            [
                'id' => 'mn_04',
                'segmen_url' => 'ayam-teriyaki-nasi-merah',
                'nama_menu' => 'Nasi Merah Ayam Teriyaki',
                'waktu_makan' => 'Makan Siang',
                'preferensi' => 'Gizi Seimbang',
                'bebas_kacang' => true,
                'kalori' => 510,
                'protein' => 35,
                'karbo' => 60,
                'lemak' => 13,
                'deskripsi' => 'Tumis ayam saus teriyaki rendah gula dengan nasi merah dan buncis rebus.',
                'bahan' => ['140g daging ayam tanpa kulit', '120g nasi merah matang', '70g buncis rebus', '1 sdm saus teriyaki rendah sodium'],
                'langkah' => ['Tumis potongan ayam hingga berubah warna.', 'Masukkan saus teriyaki dan masak hingga meresap.', 'Sajikan dengan nasi merah dan buncis.'],
                'sumber_referensi' => 'Kurasi Gizi HEALO',
                'status_aktif' => false,
            ],
        ];
        writeData('menu_sehat', $menus);
    }
}

seedDatabase();

function currentUser(): ?array {
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $users = readData('pengguna');
    foreach ($users as $u) {
        if ($u['id'] === $_SESSION['user_id'] && empty($u['deleted_at'])) {
            return $u;
        }
    }
    unset($_SESSION['user_id'], $_SESSION['user_role']);
    return null;
}

function requireRole(string $role, string $redirectPrefix = ''): array {
    $user = currentUser();
    if (!$user) {
        header('Location: ' . $redirectPrefix . 'auth.php?tab=login');
        exit;
    }
    if ($user['peran'] !== $role) {
        if ($user['peran'] === 'Admin') {
            header('Location: ' . $redirectPrefix . 'admin/menu-sehat.php');
        } else {
            header('Location: ' . $redirectPrefix . 'dashboard.php');
        }
        exit;
    }
    return $user;
}

function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function classifyBmi(float $bmi): string {
    if ($bmi < 18.5) return 'Kurus';
    if ($bmi < 25.0) return 'Normal';
    if ($bmi < 30.0) return 'Berlebih';
    return 'Obesitas';
}

function getUserProfile(string $userId): ?array {
    foreach (readData('profil_kesehatan') as $p) {
        if ($p['pengguna_id'] === $userId) return $p;
    }
    return null;
}

function getUserNutritionProfile(string $userId): array {
    foreach (readData('profil_nutrisi') as $n) {
        if ($n['pengguna_id'] === $userId) return $n;
    }
    return [
        'id' => generateId('pn'),
        'pengguna_id' => $userId,
        'tujuan_nutrisi' => 'Pemeliharaan Berat Badan',
        'tingkat_aktivitas' => 'Aktif Sedang',
        'preferensi_diet' => 'Gizi Seimbang',
        'target_kalori' => 2000,
        'target_protein' => 75,
        'target_karbo' => 250,
        'target_lemak' => 65,
        'target_hidrasi_liter' => 2.0,
        'pantangan' => '',
        'sumber_kalkulasi' => 'MANUAL',
        'updated_at' => date('Y-m-d H:i:s'),
    ];
}

function getTodayNutritionSummary(string $userId, ?string $date = null): array {
    $date = $date ?? date('Y-m-d');
    $meals = array_values(array_filter(readData('catatan_makan'), fn($m) => $m['pengguna_id'] === $userId && $m['tanggal'] === $date));
    $kal = 0; $pro = 0; $kar = 0; $lem = 0;
    foreach ($meals as $m) {
        $kal += (float)($m['total_kalori'] ?? 0);
        $pro += (float)($m['total_protein'] ?? 0);
        $kar += (float)($m['total_karbo'] ?? 0);
        $lem += (float)($m['total_lemak'] ?? 0);
    }
    return [
        'tanggal' => $date,
        'meals' => $meals,
        'kalori' => round($kal),
        'protein' => round($pro, 1),
        'karbo' => round($kar, 1),
        'lemak' => round($lem, 1),
    ];
}
