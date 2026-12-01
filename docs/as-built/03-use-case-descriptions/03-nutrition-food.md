# Nutrisi, Catatan Makan, Analisis Makanan, dan Menu Sehat

## UC-NUT-01 — Mengelola Profil dan Target Nutrisi

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-NUT-01 |
| Nama Use Case | Mengelola Profil dan Target Nutrisi |
| Deskripsi dan Tujuan | Menyimpan preferensi nutrisi serta menetapkan target kalori dalam batas aman secara otomatis atau manual. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin target relevan; safety membutuhkan floor/ceiling dan data kesehatan cukup. |
| Pemicu | User membuka profil nutrisi atau mengirim perubahan/recalculate. |
| Prasyarat | User terautentikasi; kalkulasi otomatis membutuhkan HealthProfile yang cukup. |
| Pascakondisi | Satu NutritionProfile milik user dibuat/diperbarui dengan target dan sumbernya. |
| Aturan Bisnis | Target dibatasi 1.200–4.500 kkal; kalkulasi memakai Mifflin-St Jeor, activity, dan goal adjustment; target manual tidak memerlukan input ulang profil kesehatan. |
| Kebutuhan Data | Activity level, goal, diet preference, food preferences, daily calorie target, target source. |
| Pertimbangan Otorisasi dan Privasi | Owner dari auth context; food preferences terenkripsi; admin tidak bypass. |
| Backlog Terkait | RB-NUT-001 |
| Persyaratan Terkait | `NutritionProfileRequest`, `CalorieTargetService`, profile service/policy. |
| Kasus Uji Terkait | `NutritionProfileTest.php`; `CalorieTargetServiceTest.php`; `PhaseThreeApiTest.php`; `PhaseThreeAuthorizationTest.php` |
| Bukti Implementasi | nutrition profile web/API controllers; services/model/migration/resource |
| Asumsi dan Pertanyaan Terbuka | Formula target adalah estimasi wellness dan bukan prescription diet klinis. |

### Skenario Sukses Utama

1. User membuka profil nutrisi.
2. HEALO memuat profil nutrisi dan data kesehatan milik user.
3. User memilih kalkulasi otomatis atau memasukkan target manual serta preferensi.
4. HEALO menormalisasi dan memvalidasi input.
5. Untuk otomatis, CalorieTargetService menghitung target dalam batas aman.
6. HEALO meng-upsert NutritionProfile dan mengembalikan hasil.

### Alur Alternatif

- A1 — User memilih target manual yang valid; kalkulasi kesehatan tidak dijalankan.
- A2 — Profil nutrisi belum ada; HEALO membuat satu record.

### Alur Pengecualian

- E1 — HealthProfile tidak cukup untuk recalculate; HEALO menolak dengan pesan validasi.
- E2 — Target/preferensi di luar aturan; tidak disimpan.

## UC-NUT-02 — Melihat Ringkasan Nutrisi

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-NUT-02 |
| Nama Use Case | Melihat Ringkasan Nutrisi |
| Deskripsi dan Tujuan | Membandingkan asupan harian dan mingguan dengan target kalori serta makronutrien pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin angka berlabel dan berdasarkan meal aktual; sistem harus menghindari total dari client. |
| Pemicu | User membuka dashboard nutrisi atau endpoint today/summary. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | NutritionDailySummary tersinkron dan ringkasan ditampilkan. |
| Aturan Bisnis | Total berasal dari MealItem owner-scoped; hari tanpa data tetap dinyatakan kosong/zero sesuai service; periode weekly ditentukan server. |
| Kebutuhan Data | Meal/MealItem, calories, protein_g, carbohydrates_g, fat_g, daily target, meal type/date. |
| Pertimbangan Otorisasi dan Privasi | Query dan summary hanya milik user; resource asing tidak diterima. |
| Backlog Terkait | RB-NUT-002 |
| Persyaratan Terkait | `NutritionSummaryService`, dashboard/API summary controllers. |
| Kasus Uji Terkait | `NutritionDashboardAndMenuTest.php`; `PhaseThreeApiTest.php` |
| Bukti Implementasi | `NutritionDashboardController`; `NutritionSummaryController`; summary service/model/resource |
| Asumsi dan Pertanyaan Terbuka | Ringkasan adalah estimasi berdasarkan input/AI estimate user, bukan hasil laboratorium. |

### Skenario Sukses Utama

1. User membuka ringkasan.
2. HEALO mengambil NutritionProfile, meal, dan item milik user.
3. Service menghitung/menyinkronkan total kalori dan makro harian.
4. Service membentuk tren dan statistik mingguan.
5. HEALO menampilkan target, consumed/remaining, distribusi meal type, dan tren dengan label satuan.

### Alur Alternatif

- A1 — Profil belum ada; HEALO menampilkan ajakan mengatur target.
- A2 — Meal belum ada; HEALO menampilkan empty state tanpa angka fiktif.

### Alur Pengecualian

- E1 — Token/session invalid; middleware menolak.

## UC-MEAL-01 — Mengelola Catatan Makan

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-MEAL-01 |
| Nama Use Case | Mengelola Catatan Makan |
| Deskripsi dan Tujuan | Membuat, melihat, memperbarui, dan menghapus catatan makan pada tanggal serta jenis makan tertentu. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin pencatatan fleksibel; summary membutuhkan meal konsisten. |
| Pemicu | User membuka daftar/form/detail atau mengirim create/update/delete. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | Meal owner-scoped berubah dan daily summary dihitung ulang. |
| Aturan Bisnis | Meal date tidak boleh masa depan; meal type harus enum; notes opsional dan terenkripsi. |
| Kebutuhan Data | Meal date, meal type, notes, relasi items, total calories/macro. |
| Pertimbangan Otorisasi dan Privasi | Owner query/policy; admin tanpa bypass; client user ID diabaikan/tidak diterima. |
| Backlog Terkait | RB-MEAL-001 |
| Persyaratan Terkait | `MealRequest`, `MealService`, meal policy/resource. |
| Kasus Uji Terkait | `MealFeatureTest.php`; `PhaseThreeApiTest.php`; `PhaseThreeAuthorizationTest.php` |
| Bukti Implementasi | meal web/API controllers; service/model/migration/policy/resource |
| Asumsi dan Pertanyaan Terbuka | Delete behavior mengikuti implementasi model/service; tidak ada sharing meal. |

### Skenario Sukses Utama

1. User memilih create/update meal.
2. User memasukkan tanggal, meal type, dan notes.
3. HEALO memvalidasi dan menyimpan meal pada user.
4. HEALO menyinkronkan total serta daily summary.
5. HEALO menampilkan detail/resource meal.

### Alur Alternatif

- A1 — User melihat index/detail tanpa mutasi.
- A2 — User menghapus meal; policy diperiksa dan summary hari terkait disinkronkan.

### Alur Pengecualian

- E1 — Tanggal/type invalid; validation error.
- E2 — Meal bukan milik user; not found/forbidden.

## UC-MEAL-02 — Mengelola Item Makanan

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-MEAL-02 |
| Nama Use Case | Mengelola Item Makanan |
| Deskripsi dan Tujuan | Menambah, mengoreksi, atau menghapus item makanan beserta nilai nutrisinya pada suatu catatan makan. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User membutuhkan arti setiap angka; kalkulasi membutuhkan satuan dan range valid. |
| Pemicu | User mengirim create/update/delete MealItem. |
| Prasyarat | Meal/MealItem induk dimiliki user. |
| Pascakondisi | Item dan agregat Meal/NutritionDailySummary konsisten. |
| Aturan Bisnis | Nilai negatif/absurd ditolak; calories/protein/carbohydrates/fat tidak boleh menjadi angka tanpa label; source mencatat manual/AI estimate. |
| Kebutuhan Data | Food name, serving size, serving unit, calories, protein_g, carbohydrates_g, fat_g, source, confidence opsional. |
| Pertimbangan Otorisasi dan Privasi | Kepemilikan diturunkan melalui Meal; policy melarang akses silang user. |
| Backlog Terkait | RB-MEAL-002 |
| Persyaratan Terkait | `MealItemRequest`, item service, totals/summary synchronization. |
| Kasus Uji Terkait | `MealFeatureTest.php`; `PhaseThreeApiTest.php`; `PhaseThreeAuthorizationTest.php` |
| Bukti Implementasi | item web/API controllers; service/model/migration/policy/resource |
| Asumsi dan Pertanyaan Terbuka | Nilai manual/AI adalah input/estimasi user dan tidak diverifikasi terhadap database nutrisi eksternal. |

### Skenario Sukses Utama

1. User membuka meal miliknya.
2. User mengisi nama makanan, porsi/satuan, kalori, protein, karbohidrat, dan lemak.
3. HEALO memvalidasi tiap field dan range.
4. Service menyimpan item.
5. Service menghitung ulang total meal dan summary harian.
6. HEALO menampilkan nilai dengan label dan satuan.

### Alur Alternatif

- A1 — Nilai makro opsional tidak diisi; service menggunakan nilai default sesuai request/service.
- A2 — User mengubah atau menghapus item; agregat dihitung ulang.

### Alur Pengecualian

- E1 — Nilai negatif, serving nol, atau nilai melebihi batas; request ditolak.
- E2 — Meal/item bukan milik user; akses ditolak.

## UC-FOOD-01 — Memindai Foto Makanan

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-FOOD-01 |
| Nama Use Case | Memindai Foto Makanan |
| Deskripsi dan Tujuan | Menghasilkan draft estimasi makanan dan nutrisi dari foto tanpa langsung membuat catatan makan. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | FoodAnalysisProvider aktif: Groq bila terkonfigurasi atau LocalDemo fallback. |
| Pemangku Kepentingan dan Kepentingannya | User ingin pencatatan cepat; privacy ingin storage privat; safety ingin hasil terstruktur dan review wajib. |
| Pemicu | User mengunggah foto. |
| Prasyarat | User terautentikasi; file memenuhi MIME/size; belum melewati limit 5 request/menit. |
| Pascakondisi | FoodAnalysis berstatus review dengan result/confidence, atau failed tanpa Meal; foto disimpan privat sementara hanya pada jalur berhasil. |
| Aturan Bisnis | Max upload mengikuti config (default 5 MB); hasil selalu draft; Meal tidak dibuat saat analyze; retention default 30 hari. |
| Kebutuhan Data | File image, private path, status, result items, confidence, provider/model, timestamps/expiry. |
| Pertimbangan Otorisasi dan Privasi | Direktori per user, disk local/private, path/result encrypted, error tidak membuka respons provider. |
| Backlog Terkait | RB-FOOD-001 |
| Persyaratan Terkait | `FoodAnalysisRequest`, provider contract, strict schema, throttle, private storage. |
| Kasus Uji Terkait | `FoodAnalysisFeatureTest.php`; `GroqFoodAnalysisProviderTest.php`; `PhaseThreeApiTest.php` |
| Bukti Implementasi | food analysis controllers/service; provider interface/adapters; config nutrition/services |
| Asumsi dan Pertanyaan Terbuka | Akurasi live provider tidak dijamin dan belum diuji dengan credential produksi. |

### Skenario Sukses Utama

1. User memilih dan mengunggah foto.
2. HEALO memvalidasi file dan rate limit.
3. HEALO menyimpan file privat dan membuat FoodAnalysis status processing.
4. HEALO mengirim gambar ke provider aktif melalui contract.
5. Provider mengembalikan payload terstruktur.
6. HEALO menyimpan result, confidence, provider, analyzed_at, dan status review.
7. HEALO membawa User ke tahap review; belum ada Meal dibuat.

### Alur Alternatif

- A1 — Groq tidak dikonfigurasi/API key kosong; binding memakai LocalDemo provider.
- A2 — Confidence di bawah threshold; HEALO menandai low-confidence agar review lebih jelas.

### Alur Pengecualian

- E1 — File invalid/terlalu besar atau throttle terlampaui; file tidak diproses.
- E2 — Provider/schema gagal; HEALO menghapus file, menandai failed, mencatat warning aman, dan tidak membuat Meal.

## UC-FOOD-02 — Meninjau dan Mengonfirmasi Hasil Analisis Makanan

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-FOOD-02 |
| Nama Use Case | Meninjau dan Mengonfirmasi Hasil Analisis Makanan |
| Deskripsi dan Tujuan | Memastikan pengguna meninjau dan mengoreksi hasil AI sebelum menyimpannya sebagai catatan makan. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada pemanggilan AI baru pada konfirmasi. |
| Pemangku Kepentingan dan Kepentingannya | User membutuhkan kontrol; data nutrition membutuhkan label/range yang eksplisit. |
| Pemicu | User membuka draft review lalu mengirim nilai final. |
| Prasyarat | FoodAnalysis milik user, status review, belum confirmed. |
| Pascakondisi | Satu Meal beserta item dibuat dalam satu transaksi database; analisis berstatus `confirmed`; foto privat dihapus. |
| Aturan Bisnis | 1–20 foods; tanggal tidak masa depan; setiap item wajib nama, serving size/unit, calories; makro optional namun tervalidasi; konfirmasi hanya sekali. |
| Kebutuhan Data | Meal date/type/notes dan per-item: food name, serving size/unit, calories, protein_g, carbohydrates_g, fat_g. |
| Pertimbangan Otorisasi dan Privasi | Policy/owner query; image response private/no-store; corrected values tetap owner-scoped. |
| Backlog Terkait | RB-FOOD-002 |
| Persyaratan Terkait | `FoodAnalysisConfirmationRequest`, DB transaction, MealService createWithItems. |
| Kasus Uji Terkait | `FoodAnalysisFeatureTest.php`; `PhaseThreeApiTest.php`; `PhaseThreeAuthorizationTest.php` |
| Bukti Implementasi | `FoodAnalysisController::show/confirm`; `FoodAnalysisService::confirm`; result view |
| Asumsi dan Pertanyaan Terbuka | User bertanggung jawab memeriksa estimasi; aplikasi tidak mempunyai database referensi eksternal untuk validasi kebenaran nutrisi. |

### Skenario Sukses Utama

1. HEALO memverifikasi owner dan menampilkan foto serta confidence.
2. HEALO menampilkan setiap nilai dengan label: nama makanan, porsi, satuan, kalori, protein, karbohidrat, dan lemak.
3. User memeriksa dan mengoreksi nilai.
4. User memilih tanggal dan meal type lalu mengonfirmasi.
5. HEALO membersihkan/menvalidasi seluruh field.
6. Dalam transaction, HEALO membuat Meal/MealItems bersumber AI estimate dan menyinkronkan summary.
7. HEALO menghapus foto, menandai analysis confirmed, mencatat audit, dan membuka Meal.

### Alur Alternatif

- A1 — Makro kosong; HEALO menggunakan default nol sesuai service setelah validasi nullable.
- A2 — Confidence rendah; flow tetap dapat dilanjutkan setelah review eksplisit.

### Alur Pengecualian

- E1 — Draft sudah confirmed/bukan status review; HEALO menolak duplikasi.
- E2 — Item/range invalid; HEALO kembali ke review dengan error berlabel.
- E3 — Record user lain; not found/forbidden.

## UC-FOOD-03 — Mengelola Draft Analisis Makanan

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-FOOD-03 |
| Nama Use Case | Mengelola Draft Analisis Makanan |
| Deskripsi dan Tujuan | Melihat foto serta draft privat, kemudian membatalkan draft yang tidak ingin disimpan. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Private filesystem; scheduler untuk retention sebagai komponen internal. |
| Pemangku Kepentingan dan Kepentingannya | User ingin kontrol draft; privacy ingin akses privat dan retensi terbatas. |
| Pemicu | User membuka draft/image atau memilih cancel/delete. |
| Prasyarat | Draft milik user; image tersedia untuk view. |
| Pascakondisi | Draft tetap tersedia, atau file dan record dibatalkan/dihapus; cleanup dapat menghapus file expired. |
| Aturan Bisnis | Recent review drafts dibatasi lima pada create page; private image memakai `Cache-Control: private, no-store`; cleanup berjalan harian 02:30. |
| Kebutuhan Data | Analysis ID/status/path/expiry dan file privat. |
| Pertimbangan Otorisasi dan Privasi | Policy dan owner query sebelum stream/delete; direct public URL tidak digunakan. |
| Backlog Terkait | RB-FOOD-003 |
| Persyaratan Terkait | Private image route, cancel service, retention scheduler. |
| Kasus Uji Terkait | `FoodAnalysisFeatureTest.php`; `PhaseThreeAuthorizationTest.php` |
| Bukti Implementasi | `FoodAnalysisController::create/image/destroy`; service cancel/cleanup; `routes/console.php` |
| Asumsi dan Pertanyaan Terbuka | Retention production bergantung scheduler aktif. |

### Skenario Sukses Utama

1. User membuka daftar draft atau detail draft.
2. HEALO mengambil hanya analysis milik user.
3. Bila foto diminta, HEALO memeriksa policy lalu men-stream file privat tanpa cache publik.
4. User memilih membatalkan draft.
5. HEALO mencatat audit, menghapus file, dan menghapus record analysis.
6. HEALO kembali ke halaman food analysis.

### Alur Alternatif

- A1 — User tidak membatalkan; draft tetap tersedia sampai confirm/cancel/expiry.
- A2 — Scheduler menemukan foto expired; file dihapus dan path/expiry dikosongkan tanpa goal aktor baru.

### Alur Pengecualian

- E1 — Image path kosong/file tidak ada; HEALO mengembalikan 404.
- E2 — Draft bukan milik user; akses ditolak.

## UC-MENU-01 — Mencari dan Memfilter Menu Sehat

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-MENU-01 |
| Nama Use Case | Mencari dan Memfilter Menu Sehat |
| Deskripsi dan Tujuan | Menemukan menu aktif berdasarkan kata kunci, jenis makan, preferensi diet, dan rentang kalori. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin katalog relevan; content owner ingin hanya menu aktif ditampilkan. |
| Pemicu | User membuka katalog atau mengirim filter. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | Hasil terfilter/terpaginasikan tampil; tidak ada data berubah. |
| Aturan Bisnis | Search max 100 karakter; meal/diet enum; kalori 0–5000 dan max ≥ min; vegetarian mencakup vegan menurut query service. |
| Kebutuhan Data | Query, meal type, diet preference, min/max calories; HealthyMenu aktif dan atribut nutrisi/bahan. |
| Pertimbangan Otorisasi dan Privasi | Katalog bukan record kesehatan privat, tetapi endpoint tetap authenticated; filter tidak menerima user ID. |
| Backlog Terkait | RB-MENU-001 |
| Persyaratan Terkait | Controller validation dan `HealthyMenuService::search`. |
| Kasus Uji Terkait | `NutritionDashboardAndMenuTest.php`; `PhaseThreeApiTest.php` |
| Bukti Implementasi | healthy menu web/API controllers; service/model/resource/seeder |
| Asumsi dan Pertanyaan Terbuka | Proses authoring menu tidak tersedia di UI admin. |

### Skenario Sukses Utama

1. User membuka katalog.
2. User memasukkan search/filter.
3. HEALO memvalidasi filter.
4. Service mengambil hanya menu aktif yang cocok dan mengurutkannya.
5. HEALO menampilkan halaman/resource paginated dengan informasi menu.

### Alur Alternatif

- A1 — Tanpa filter; semua menu aktif ditampilkan terurut.
- A2 — Tidak ada hasil; empty state ditampilkan.

### Alur Pengecualian

- E1 — Enum/rentang kalori invalid; validation error.

## UC-MENU-02 — Melihat Rekomendasi Menu Personal

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-MENU-02 |
| Nama Use Case | Melihat Rekomendasi Menu Personal |
| Deskripsi dan Tujuan | Melihat hingga tiga menu aktif yang paling mendekati target kalori dan preferensi pengguna. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada AI/external provider; rekomendasi rule-based lokal. |
| Pemangku Kepentingan dan Kepentingannya | User ingin relevansi; safety membutuhkan filter alergi dan tidak mengklaim suitability klinis. |
| Pemicu | User membuka nutrition dashboard atau healthy menu page. |
| Prasyarat | Login dan email verified; profil nutrisi/health profile meningkatkan personalisasi tetapi tidak wajib. |
| Pascakondisi | Rekomendasi ditampilkan; tidak ada data menu/user berubah. |
| Aturan Bisnis | Default target 2.000 bila profil tidak ada; desired share 30% meal atau 12% snack; range ±180 kalori; maksimal tiga; alergi dicocokkan case-insensitive terhadap teks ingredients. |
| Kebutuhan Data | Daily target, diet preference, meal type, allergies, menu calories/ingredients/active. |
| Pertimbangan Otorisasi dan Privasi | Alergi didekripsi hanya untuk perhitungan server-side dan tidak dikirim ke provider eksternal. |
| Backlog Terkait | RB-MENU-002 |
| Persyaratan Terkait | `HealthyMenuService::recommendations`. |
| Kasus Uji Terkait | Coverage render halaman pada `NutritionDashboardAndMenuTest.php`; assertion personalisasi khusus belum ada. |
| Bukti Implementasi | recommendation service; nutrition/menu controllers dan views |
| Asumsi dan Pertanyaan Terbuka | **NEEDS VALIDATION**: pencocokan alergi berbasis substring bukan evaluasi keamanan makanan klinis; perlu disclaimer/review product. |

### Skenario Sukses Utama

1. User membuka halaman yang memuat rekomendasi.
2. HEALO membaca target kalori/diet preference milik user atau default.
3. HEALO menentukan desired calories berdasarkan meal type.
4. Service memfilter menu aktif menurut diet dan rentang kalori.
5. Service menolak menu yang ingredients-nya mengandung teks alergi.
6. HEALO mengurutkan berdasarkan kedekatan kalori dan menampilkan hingga tiga menu.

### Alur Alternatif

- A1 — Profil tidak tersedia; HEALO memakai target default dan tanpa filter preferensi/allergies yang tidak ada.
- A2 — Tidak ada rekomendasi aman/cocok; list rekomendasi kosong.

### Alur Pengecualian

- E1 — Data ingredients tidak lengkap; sistem hanya dapat menerapkan pencocokan yang tersedia dan tidak boleh menjamin bebas alergen.

