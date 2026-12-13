# HEALO — Aplikasi Web PHP Native

Implementasi penuh proyek **HEALO (Personal Health & Nutrition Records System)** berbasis **PHP Native** sesuai Use Case Diagram (`UC-01` s.d. `UC-12`), Activity Diagram, dan desain antarmuka Figma/PDF.

## Struktur Folder
- `index.php` — Landing page & pengalihan sesi otomatis
- `auth.php` — Daftar Akun (`UC-01`) & Login (`UC-02`)
- `dashboard.php` — Ringkasan ruang sehat user
- `profil-kesehatan.php` — Profil kesehatan terenkripsi (`UC-03`)
- `bmi.php` — Kalkulator & riwayat BMI (`UC-04`)
- `jurnal.php` — Jurnal kesehatan harian (`UC-05`)
- `target-nutrisi.php` — Pengaturan target kalori & TDEE otomatis (`UC-06`)
- `catat-makanan.php` — Catatan makanan multi-item (`UC-07`)
- `analisis-foto.php` — Unggah & draft review foto makanan AI (`UC-09 <<extend>> UC-07`)
- `ringkasan-nutrisi.php` — Ringkasan harian & grafik 7 hari (`UC-08`)
- `menu-sehat.php` — Penelusuran katalog menu sehat (`UC-11`)
- `akun.php` — Pengaturan identitas, bahasa, sandi, & hapus akun (`UC-10`)
- `admin/menu-sehat.php` — Master data katalog menu sehat (`UC-12`)
- `admin/audit-log.php` — Metrik & log audit aman
- `config/app.php` — Session, validasi, JSON persistence (`data/*.json`), & seeder otomatis
- `includes/layout.php` — Sidebar desktop & bottom navigation responsif
- `assets/style.css` — Styling responsif selaras desain HEALO

## Cara Menjalankan di VS Code
1. Ekstrak folder `healo-php` dan buka di **VS Code**.
2. Jalankan terminal di dalam folder `healo-php`:
   ```bash
   php -S localhost:8000
   ```
   (Atau letakkan di `htdocs` XAMPP / `www` Laragon lalu buka lewat browser).
3. Buka `http://localhost:8000` di browser.

## Akun Demo Otomatis
- **User:** `user@healo.id` / `user123`
- **Admin:** `admin@healo.id` / `admin123`
