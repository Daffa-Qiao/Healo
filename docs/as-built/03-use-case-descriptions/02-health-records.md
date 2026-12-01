# Dashboard dan Catatan Kesehatan Pribadi

## UC-DASH-01 — Melihat Dashboard Kesehatan

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-DASH-01 |
| Nama Use Case | Melihat Dashboard Kesehatan |
| Deskripsi dan Tujuan | Melihat ringkasan indikator kesehatan dan tindakan berikutnya berdasarkan data aktual milik pengguna. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada; seluruh agregasi dilakukan komponen internal. |
| Pemangku Kepentingan dan Kepentingannya | User membutuhkan ringkasan aktual; privacy membutuhkan owner scoping dan empty state yang jujur. |
| Pemicu | User membuka `/dashboard`. |
| Prasyarat | Session login dan email terverifikasi; role user. |
| Pascakondisi | Dashboard tampil; tidak ada record kesehatan baru yang dibuat hanya karena halaman dibuka. |
| Aturan Bisnis | Admin dialihkan ke `/admin`; perbandingan mingguan memakai periode user saat ini/sebelumnya; missing data tidak boleh direka. |
| Kebutuhan Data | Profil, BMI, jurnal, meal/summary, goal, plan, notifikasi, dan aggregate owner-scoped yang tersedia. |
| Pertimbangan Otorisasi dan Privasi | Query berdasarkan authenticated User; data user lain tidak boleh muncul. |
| Backlog Terkait | RB-DASH-001 |
| Persyaratan Terkait | Middleware `auth`, `verified`, reverse-proxy scheme handling, dan dashboard service. |
| Kasus Uji Terkait | `DashboardHealthTest.php`; `RoleAuthorizationTest.php` |
| Bukti Implementasi | `DashboardController`; `DashboardHealthService`; `dashboard.blade.php` |
| Asumsi dan Pertanyaan Terbuka | Makna klinis kartu/score tetap informasi wellness, bukan diagnosis. |

### Skenario Sukses Utama

1. User meminta dashboard.
2. HEALO memverifikasi session, email, dan role.
3. HEALO mengambil data kesehatan milik user dari setiap modul terkait.
4. HEALO menghitung snapshot dan perbandingan mingguan.
5. HEALO menampilkan kartu, tren, preview plan, dan quick actions.

### Alur Alternatif

- A1 — Data sumber belum lengkap; HEALO menampilkan empty state/ajakan mengisi data.
- A2 — Data plan hari ini ada; HEALO menampilkan plan tanpa membuat plan baru.

### Alur Pengecualian

- E1 — Admin membuka dashboard user; HEALO mengalihkan ke dashboard admin.
- E2 — User belum login/terverifikasi; middleware mengalihkan ke auth/verification.

## UC-HPR-01 — Mengelola Profil Kesehatan

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-HPR-01 |
| Nama Use Case | Mengelola Profil Kesehatan |
| Deskripsi dan Tujuan | Menyimpan profil kesehatan dan persetujuan pemrosesan data sebagai dasar kalkulasi serta personalisasi. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin data akurat; privacy membutuhkan consent, enkripsi, dan kepemilikan ketat. |
| Pemicu | User membuka profil atau mengirim perubahan. |
| Prasyarat | Web: login dan email verified; API: token Sanctum valid. |
| Pascakondisi | Satu HealthProfile milik user dibuat atau diperbarui. |
| Aturan Bisnis | Consent wajib; tanggal lahir/pengukuran harus masuk rentang; satu profil per user; client tidak menentukan owner. |
| Kebutuhan Data | Tanggal lahir, gender, tinggi, berat, activity level, health goal, conditions, allergies, consent timestamp/flag. |
| Pertimbangan Otorisasi dan Privasi | Conditions/allergies encrypted at rest; policy/owner query; admin tanpa bypass. |
| Backlog Terkait | RB-HPR-001 |
| Persyaratan Terkait | `HealthProfileRequest`, service upsert, policy, encrypted casts. |
| Kasus Uji Terkait | `HealthProfileTest.php`; `PhaseTwoApiTest.php`; `PhaseTwoAuthorizationTest.php` |
| Bukti Implementasi | health profile web/API controllers; `HealthProfileService`; `HealthProfile`; migration/policy/resource |
| Asumsi dan Pertanyaan Terbuka | Consent legal text/version tidak dimodelkan sebagai entitas terpisah pada implementasi ini. |

### Skenario Sukses Utama

1. User membuka form/endpoint profil.
2. HEALO memuat profil milik user atau state kosong.
3. User mengirim data kesehatan dan consent.
4. HEALO menormalisasi serta memvalidasi nilai.
5. HEALO melakukan create/update profil milik user dan mengenkripsi field sensitif.
6. HEALO mengembalikan view/redirect atau resource profil.

### Alur Alternatif

- A1 — Profil belum ada; service membuat satu record baru.
- A2 — Profil sudah ada; service memperbarui record yang sama.

### Alur Pengecualian

- E1 — Consent tidak diberikan atau nilai tidak mungkin; HEALO menolak tanpa menyimpan.
- E2 — Request mencoba record user lain; owner scoping/policy menolak.

## UC-BMI-01 — Menghitung dan Mencatat BMI

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-BMI-01 |
| Nama Use Case | Menghitung dan Mencatat BMI |
| Deskripsi dan Tujuan | Menghitung BMI di sisi server dari tinggi dan berat, lalu menyimpan hasil pengukuran milik pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin hasil konsisten; aplikasi harus menolak nilai mustahil dan hasil buatan client. |
| Pemicu | User mengirim tinggi, berat, dan tanggal ukur. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | BmiRecord owner-scoped tersimpan dengan BMI/kategori hasil kalkulasi server. |
| Aturan Bisnis | Berat/tinggi harus positif dan dalam rentang request; measured_at tidak boleh masa depan; BMI dibulatkan dan diklasifikasi service. |
| Kebutuhan Data | Weight kg, height cm, measured_at; hasil BMI/category dihitung. |
| Pertimbangan Otorisasi dan Privasi | Owner berasal dari auth context; record privat; update profil hanya bila profil/consent mengizinkan. |
| Backlog Terkait | RB-BMI-001 |
| Persyaratan Terkait | `BmiStoreRequest`, `BmiCalculator`, `BmiRecordService`. |
| Kasus Uji Terkait | `BmiCalculatorTest.php`; `BmiFeatureTest.php`; `PhaseTwoApiTest.php` |
| Bukti Implementasi | BMI web/API controllers; calculator/service/model/resource |
| Asumsi dan Pertanyaan Terbuka | Kategori BMI mengikuti rule aplikasi dan bukan penilaian klinis individual. |

### Skenario Sukses Utama

1. User memasukkan pengukuran.
2. HEALO memvalidasi berat, tinggi, dan waktu.
3. BmiCalculator menghitung dan membulatkan BMI serta kategori.
4. BmiRecordService menyimpan record pada User.
5. Bila profil yang dapat diperbarui tersedia, service menyelaraskan pengukuran sesuai rule.
6. HEALO menampilkan record/riwayat terbaru.

### Alur Alternatif

- A1 — HealthProfile tidak ada atau consent tidak memungkinkan; BMI tetap dicatat tanpa membuat profil otomatis.

### Alur Pengecualian

- E1 — Nilai non-positif/tidak masuk rentang atau tanggal masa depan; validation error.
- E2 — Client mengirim hasil BMI sendiri; nilai tersebut diabaikan/tidak menjadi source of truth.

## UC-BMI-02 — Mengelola Riwayat BMI

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-BMI-02 |
| Nama Use Case | Mengelola Riwayat BMI |
| Deskripsi dan Tujuan | Melihat detail dan riwayat BMI serta menghapus catatan pengukuran milik sendiri. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin histori terkontrol; privacy menuntut isolasi antar-user. |
| Pemicu | User membuka daftar/detail atau memilih delete. |
| Prasyarat | User terautentikasi; record untuk detail/delete ada pada scope user. |
| Pascakondisi | Riwayat ditampilkan atau record terpilih dihapus. |
| Aturan Bisnis | API menyediakan index/show/destroy; web menampilkan riwayat dan destroy; record asing tidak dapat ditemukan melalui owner query. |
| Kebutuhan Data | BmiRecord: weight, height, BMI, category, measured_at. |
| Pertimbangan Otorisasi dan Privasi | Policy dan owner scoping; admin tidak memiliki bypass. |
| Backlog Terkait | RB-BMI-002 |
| Persyaratan Terkait | `BmiRecordPolicy` dan resource owner-scoped. |
| Kasus Uji Terkait | `BmiFeatureTest.php`; `PhaseTwoAuthorizationTest.php` |
| Bukti Implementasi | BMI controllers; `BmiRecordPolicy`; `BmiRecordResource` |
| Asumsi dan Pertanyaan Terbuka | Update record BMI tidak tersedia; koreksi dilakukan dengan hapus/catat ulang. |

### Skenario Sukses Utama

1. User meminta riwayat/detail.
2. HEALO mengambil hanya BmiRecord milik user.
3. HEALO menampilkan record terurut/terpilih.
4. Bila user memilih delete, HEALO memeriksa policy dan menghapus record.
5. HEALO mengembalikan daftar/resource yang mutakhir.

### Alur Alternatif

- A1 — Riwayat kosong; HEALO menampilkan empty state.

### Alur Pengecualian

- E1 — ID record milik user lain/tidak ada; HEALO mengembalikan not found/forbidden sesuai channel.

## UC-JRN-01 — Mengelola Jurnal Kesehatan

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-JRN-01 |
| Nama Use Case | Mengelola Jurnal Kesehatan |
| Deskripsi dan Tujuan | Membuat, mencari, melihat, memperbarui, dan menghapus jurnal kesehatan harian milik pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin catatan privat; insights membutuhkan data aktual tervalidasi. |
| Pemicu | User membuka daftar/detail/form atau mengirim create/update/delete. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | Jurnal owner-scoped dibuat, diperbarui, ditampilkan, atau dihapus. |
| Aturan Bisnis | Tanggal dan metrik divalidasi; web mendukung filter search/mood/month; mutasi penting diaudit. |
| Kebutuhan Data | Title, journal_date, mood, weight, blood pressure, sleep, water, exercise, serta entries terkait. |
| Pertimbangan Otorisasi dan Privasi | Owner query/policy; field sensitif memakai encrypted cast sesuai model; admin tanpa bypass. |
| Backlog Terkait | RB-JRN-001 |
| Persyaratan Terkait | `HealthJournalRequest`, journal service/policy, audit metadata aman. |
| Kasus Uji Terkait | `HealthJournalTest.php`; `PhaseTwoApiTest.php`; `PhaseTwoAuthorizationTest.php` |
| Bukti Implementasi | `HealthJournalController` web/API; services/models/migrations/policy/resource |
| Asumsi dan Pertanyaan Terbuka | Skor wellness yang diturunkan dari jurnal bukan diagnosis klinis. |

### Skenario Sukses Utama

1. User memilih membuat atau mengubah jurnal.
2. HEALO menampilkan data milik user/form.
3. User mengirim tanggal, mood, metrik, dan judul.
4. HEALO memvalidasi lalu service menyimpan pada user.
5. HEALO mencatat audit mutasi tanpa konten kesehatan.
6. HEALO menampilkan jurnal beserta entries atau resource.

### Alur Alternatif

- A1 — User hanya mencari/filter; HEALO memaginasi jurnal tanpa mutasi.
- A2 — User memilih delete; policy diperiksa, audit dibuat, lalu record dihapus.

### Alur Pengecualian

- E1 — Input/tanggal invalid; HEALO mengembalikan validation errors.
- E2 — Jurnal bukan milik user; query/policy menolak.

## UC-JRN-02 — Mengelola Entri Jurnal

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-JRN-02 |
| Nama Use Case | Mengelola Entri Jurnal |
| Deskripsi dan Tujuan | Menambah, memperbarui, atau menghapus entri keluhan, gejala, dan catatan di dalam jurnal milik pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin detail terstruktur dan privat; sistem membutuhkan urutan/type yang valid. |
| Pemicu | User mengirim create/update/delete entry. |
| Prasyarat | User terautentikasi; jurnal/entry induk dimiliki user. |
| Pascakondisi | HealthJournalEntry berubah sesuai aksi. |
| Aturan Bisnis | Type harus enum yang didukung; content wajib/terbatas; owner diturunkan melalui journal; konten terenkripsi. |
| Kebutuhan Data | Journal ID, entry type, content, urutan/metadata yang diizinkan. |
| Pertimbangan Otorisasi dan Privasi | Policy menelusuri kepemilikan journal; raw content tidak masuk audit. |
| Backlog Terkait | RB-JRN-002 |
| Persyaratan Terkait | `HealthJournalEntryRequest`, entry service/policy, encrypted content cast. |
| Kasus Uji Terkait | `HealthJournalTest.php`; `PhaseTwoApiTest.php`; `PhaseTwoAuthorizationTest.php` |
| Bukti Implementasi | entry controllers/services/model/migration/policy/resource |
| Asumsi dan Pertanyaan Terbuka | Tidak ada sharing/collaboration entry. |

### Skenario Sukses Utama

1. User membuka jurnal miliknya.
2. User memilih tipe dan memasukkan content entry.
3. HEALO memvalidasi journal owner, tipe, dan content.
4. Service menyimpan entry terenkripsi.
5. HEALO menampilkan jurnal/resource dengan entries terbaru.

### Alur Alternatif

- A1 — User mengubah entry; HEALO mengupdate record yang sama.
- A2 — User menghapus entry; HEALO memeriksa policy lalu menghapusnya.

### Alur Pengecualian

- E1 — Tipe/content invalid; request ditolak.
- E2 — Journal/entry user lain; not found/forbidden.

## UC-JRN-03 — Melihat Dashboard dan Tren Jurnal

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-JRN-03 |
| Nama Use Case | Melihat Dashboard dan Tren Jurnal |
| Deskripsi dan Tujuan | Meninjau riwayat, metrik, skor wellness, sorotan, dan tren dari jurnal serta BMI milik pengguna. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Chart.js sebagai library UI, bukan sistem eksternal bisnis. |
| Pemangku Kepentingan dan Kepentingannya | User ingin tren mudah dipahami; sistem harus menunjukkan insufficient data dengan jujur. |
| Pemicu | User membuka `/health-journals` atau menerapkan filter. |
| Prasyarat | Login dan email verified. |
| Pascakondisi | Dashboard jurnal dan daftar terfilter tampil; tidak ada data domain berubah. |
| Aturan Bisnis | Periode dashboard 7–30 hari; score hanya dihitung dari highlight yang memiliki data; filter q/mood/month divalidasi. |
| Kebutuhan Data | Jurnal, metrik harian, mood, BMI record, profil tinggi/usia untuk rule tertentu. |
| Pertimbangan Otorisasi dan Privasi | Seluruh query owner-scoped; grafik tidak memuat user lain. |
| Backlog Terkait | RB-JRN-003 |
| Persyaratan Terkait | `HealthJournalDashboardService` dan validation pada index controller. |
| Kasus Uji Terkait | `HealthJournalTest.php` |
| Bukti Implementasi | `HealthJournalController::index`; dashboard service; journal dashboard partials |
| Asumsi dan Pertanyaan Terbuka | Threshold score adalah rule aplikasi dan perlu disclaimer UX yang konsisten. |

### Skenario Sukses Utama

1. User membuka dashboard jurnal.
2. HEALO memvalidasi filter.
3. HEALO mengambil jurnal, metrik, dan BMI milik user dalam periode.
4. Service menghitung latest values, averages, score, highlights, action items, dan chart series.
5. HEALO menampilkan overview, tren, history, dan daftar jurnal terpaginasikan.

### Alur Alternatif

- A1 — Filter diterapkan; hanya jurnal yang cocok tampil, sementara aggregate tetap memakai rule service yang ditentukan.
- A2 — Data tidak cukup; HEALO menampilkan score/summary not-ready dan tindakan pencatatan.

### Alur Pengecualian

- E1 — Filter format invalid; validation error.

