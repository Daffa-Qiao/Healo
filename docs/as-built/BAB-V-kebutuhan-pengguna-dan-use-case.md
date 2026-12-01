# BAB V — Kebutuhan Pengguna dan Use Case

## 5.1 Tujuan dan Ruang Lingkup

Bab ini menjelaskan kebutuhan pengguna dan use case aplikasi **HEALO** berdasarkan implementasi aktual per 26 Oktober 2026. Sumber verifikasi meliputi route Web/API, controller, Form Request, policy, service, model, migration, konfigurasi, dan pengujian otomatis.

Dokumen ini menggantikan rancangan use case generik yang menggunakan alur sama untuk semua fitur. Setiap use case di bawah memiliki tujuan, prasyarat, hasil, aturan, serta alur yang berbeda sesuai perilaku aplikasi. Fitur yang hanya tercantum dalam roadmap dipisahkan sebagai **PLANNED** dan tidak diklaim sebagai kemampuan yang sudah tersedia.

Istilah yang digunakan:

- **User**: pengguna HEALO yang mengelola akun dan data kesehatan miliknya sendiri.
- **Admin**: pengguna dengan role admin yang dapat membuka dashboard operasional agregat.
- **CONFIRMED**: tersedia pada implementasi dan dapat ditelusuri ke kode dan/atau pengujian.
- **PLANNED**: direncanakan, tetapi route, antarmuka, atau workflow lengkap belum tersedia.
- **Owner-scoped**: data privat hanya dapat diakses melalui konteks pemilik yang sedang terautentikasi.

## 5.2 Aktor dan Batas Sistem

| Aktor | Tanggung jawab | Batas akses |
|---|---|---|
| User | Mengelola akun, profil kesehatan, BMI, jurnal, nutrisi, catatan makan, fitur AI kesehatan, goal, health plan, dan notifikasi miliknya. | Tidak dapat membaca atau mengubah data milik user lain. |
| Admin | Login dan melihat statistik operasional agregat pada dashboard admin. | Role admin tidak memberi bypass otomatis ke data kesehatan privat. |

AI provider, mail transport, scheduler, queue worker, Reverb, database, dan storage merupakan komponen pendukung internal, bukan aktor bisnis. Proses terjadwal tetap dimodelkan dari tujuan User sebagai penerima manfaat, bukan sebagai tujuan milik scheduler.

## 5.3 Kebutuhan Pengguna

### 5.3.1 Akses, autentikasi, preferensi, dan akun

| ID Kebutuhan | Kebutuhan Pengguna | Kriteria Penerimaan Ringkas | Use Case |
|---|---|---|---|
| KP-AKN-01 | Pengunjung dapat memahami fungsi HEALO sebelum membuat akun. | Landing page dapat dibuka tanpa autentikasi. | UC-PUB-01 |
| KP-AKN-02 | User dapat mendaftarkan akun dengan identitas yang valid. | Nama, email unik, password, dan konfirmasi tervalidasi; akun dibuat dengan role user. | UC-AUTH-01 |
| KP-AKN-03 | User dan Admin dapat masuk serta keluar dengan aman. | Kredensial diverifikasi, percobaan dibatasi, dan session/token dapat dibuat maupun dicabut. | UC-AUTH-02, UC-AUTH-03 |
| KP-AKN-04 | User dan Admin dapat memverifikasi alamat email. | Tautan bertanda tangan valid memperbarui status verifikasi; kirim ulang dibatasi. | UC-AUTH-04 |
| KP-AKN-05 | User dan Admin dapat memulihkan atau mengubah password. | Token reset, password saat ini, password baru, dan konfirmasi diverifikasi sesuai alur. | UC-AUTH-05, UC-AUTH-06 |
| KP-AKN-06 | User dan Admin dapat memakai bahasa antarmuka yang dipilih. | Hanya locale `id` dan `en` yang diterima dan preferensi digunakan pada request berikutnya. | UC-PREF-01 |
| KP-AKN-07 | User dan Admin dapat melihat dan memperbarui profil akun sendiri. | Nama, email, dan locale tervalidasi; perubahan email mereset status verifikasi. | UC-ACC-01 |
| KP-AKN-08 | User dan Admin dapat menghapus akun sendiri secara terkontrol. | Password dikonfirmasi, akun di-soft-delete, dan session diinvalidasi. | UC-ACC-02 |

### 5.3.2 Dashboard dan catatan kesehatan pribadi

| ID Kebutuhan | Kebutuhan Pengguna | Kriteria Penerimaan Ringkas | Use Case |
|---|---|---|---|
| KP-KES-01 | User dapat melihat ringkasan kesehatan dari data aktual miliknya. | Dashboard menampilkan indikator yang tersedia dan empty state bila data belum ada. | UC-DASH-01 |
| KP-KES-02 | User dapat mengelola profil kesehatan dengan persetujuan pemrosesan data. | Input kesehatan tervalidasi, data sensitif terenkripsi, dan hanya pemilik yang dapat mengakses. | UC-HPR-01 |
| KP-KES-03 | User dapat menghitung, menyimpan, melihat, dan menghapus riwayat BMI. | BMI dihitung server-side dari tinggi/berat, riwayat owner-scoped, dan penghapusan diautorisasi. | UC-BMI-01, UC-BMI-02 |
| KP-KES-04 | User dapat membuat, mencari, melihat, memperbarui, dan menghapus jurnal kesehatan. | Tanggal dan nilai tervalidasi; jurnal hanya tersedia bagi pemilik. | UC-JRN-01 |
| KP-KES-05 | User dapat mengelola detail entri dalam jurnal. | Tipe dan isi entri tervalidasi; konten sensitif disimpan terenkripsi. | UC-JRN-02 |
| KP-KES-06 | User dapat melihat tren jurnal tanpa klaim diagnosis. | Ringkasan dan tren dihitung dari jurnal aktual; data kosong tidak direkayasa. | UC-JRN-03 |

### 5.3.3 Nutrisi, makanan, dan menu sehat

| ID Kebutuhan | Kebutuhan Pengguna | Kriteria Penerimaan Ringkas | Use Case |
|---|---|---|---|
| KP-NUT-01 | User dapat mengatur profil nutrisi dan target kalori. | Target manual dibatasi atau dihitung dari profil kesehatan dalam rentang aman. | UC-NUT-01 |
| KP-NUT-02 | User dapat melihat ringkasan kalori dan makronutrien. | Total harian/mingguan dihitung dari meal dan item milik user. | UC-NUT-02 |
| KP-NUT-03 | User dapat mengelola catatan makan dan item makanan. | Tanggal, jenis makan, porsi, satuan, kalori, dan makro tervalidasi; agregat disinkronkan. | UC-MEAL-01, UC-MEAL-02 |
| KP-NUT-04 | User dapat memperoleh estimasi nutrisi dari foto makanan. | File privat tervalidasi dan dibatasi; hasil AI selalu menjadi draft untuk ditinjau. | UC-FOOD-01 |
| KP-NUT-05 | User dapat mengoreksi dan mengonfirmasi hasil analisis sebelum menjadi catatan makan. | Meal hanya dibuat setelah konfirmasi eksplisit atas nilai berlabel dan tervalidasi. | UC-FOOD-02 |
| KP-NUT-06 | User dapat melihat atau membatalkan draft analisis miliknya. | Foto tidak memiliki URL publik, akses diperiksa, dan retensi file dibatasi. | UC-FOOD-03 |
| KP-NUT-07 | User dapat mencari dan memfilter menu sehat. | Hanya menu aktif yang cocok dengan filter valid yang ditampilkan. | UC-MENU-01 |
| KP-NUT-08 | User dapat melihat rekomendasi menu personal. | Rekomendasi rule-based menggunakan target, diet, jenis makan, dan alergi yang tersedia tanpa jaminan klinis. | UC-MENU-02 |

### 5.3.4 Healbot dan pemeriksaan gejala

| ID Kebutuhan | Kebutuhan Pengguna | Kriteria Penerimaan Ringkas | Use Case |
|---|---|---|---|
| KP-AI-01 | User dapat membuat, membuka, dan menghapus percakapan Healbot. | Percakapan owner-scoped dan judul disimpan terenkripsi. | UC-AST-01 |
| KP-AI-02 | User dapat bertanya dan menerima informasi kesehatan umum yang aman. | Pesan divalidasi dan dibatasi; respons melewati pemeriksaan keselamatan dan fallback. | UC-AST-02 |
| KP-AI-03 | User dapat memeriksa gejala secara terstruktur. | Red flag darurat diperiksa sebelum provider; hasil memuat urgensi dan batasan non-diagnostik. | UC-SYM-01 |
| KP-AI-04 | User dapat melihat dan menghapus riwayat pemeriksaan yang dipilih untuk disimpan. | Hasil sementara tidak masuk riwayat; hasil tersimpan hanya dapat diakses pemilik. | UC-SYM-02 |
| KP-AI-05 | User dapat menyalin pemeriksaan tersimpan ke jurnal setelah mengonfirmasi. | Konfirmasi wajib dan pemanggilan ulang tidak membuat duplikat. | UC-SYM-03 |

### 5.3.5 Insight, goal, dan health plan

| ID Kebutuhan | Kebutuhan Pengguna | Kriteria Penerimaan Ringkas | Use Case |
|---|---|---|---|
| KP-PRG-01 | User dapat melihat ringkasan health insights. | Ringkasan dihitung dari data aktual dan ditampilkan sebagai informasi wellness. | UC-INS-01 |
| KP-PRG-02 | User dapat melihat tren dan ringkasan mingguan. | Periode valid menghasilkan seri BMI, berat, nutrisi, jurnal, dan mood tanpa data fiktif. | UC-INS-02 |
| KP-PRG-03 | User dapat memperoleh insight AI personal dengan data minimum. | Provider hanya menerima konteks agregat yang perlu; output divalidasi dan memiliki fallback. | UC-INS-03 |
| KP-PRG-04 | User dapat mengelola health goal dan memantau progresnya. | CRUD owner-scoped; progres dihitung server-side dari catatan aktual. | UC-GOAL-01, UC-GOAL-02 |
| KP-PRG-05 | User dapat membuat dan melihat health plan harian. | Maksimum satu plan per user/tanggal dan proses generate bersifat idempoten. | UC-PLAN-01 |
| KP-PRG-06 | User dapat menyelesaikan atau membuka kembali task yang memang manual. | Task turunan meal/jurnal tidak dapat dipalsukan selesai melalui input client. | UC-PLAN-02 |
| KP-PRG-07 | User dapat melihat personalisasi wellness yang aman. | AI hanya memperhalus saran/motivasi; task inti tetap berasal dari aturan deterministik. | UC-PLAN-03 |

### 5.3.6 Notifikasi dan administrasi

| ID Kebutuhan | Kebutuhan Pengguna | Kriteria Penerimaan Ringkas | Use Case |
|---|---|---|---|
| KP-NOT-01 | User dapat melihat notifikasi dan menandainya telah dibaca. | Daftar, unread count, read, dan read-all hanya berlaku untuk notifikasi milik user. | UC-NOT-01 |
| KP-NOT-02 | User dapat mengatur kategori, waktu reminder, dan quiet hours. | Satu preferensi per user; format waktu dan pasangan quiet hours tervalidasi. | UC-NOT-02 |
| KP-NOT-03 | User dapat menerima reminder berdasarkan data aktual. | Reminder dideduplikasi, menghormati preferensi/quiet hours, dan tetap tersimpan ketika realtime gagal. | UC-NOT-03 |
| KP-ADM-01 | Admin dapat melihat statistik operasional agregat. | Route dilindungi role admin dan tidak menampilkan isi data kesehatan privat. | UC-ADM-01 |

## 5.4 Katalog Use Case Terimplementasi

| ID | Nama Use Case | Aktor Utama | Kanal | Status |
|---|---|---|---|---|
| UC-PUB-01 | Melihat Landing Page | User | Web | **CONFIRMED** |
| UC-AUTH-01 | Registrasi Akun | User | Web, API | **CONFIRMED** |
| UC-AUTH-02 | Login | User, Admin | Web, API | **CONFIRMED** |
| UC-AUTH-03 | Logout | User, Admin | Web, API | **CONFIRMED** |
| UC-AUTH-04 | Verifikasi Email | User, Admin | Web | **CONFIRMED** |
| UC-AUTH-05 | Reset Password | User, Admin | Web | **CONFIRMED** |
| UC-AUTH-06 | Konfirmasi dan Ubah Password | User, Admin | Web | **CONFIRMED** |
| UC-PREF-01 | Mengubah Bahasa Aplikasi | User, Admin | Web | **CONFIRMED** |
| UC-ACC-01 | Melihat dan Memperbarui Profil Akun | User, Admin | Web, API | **CONFIRMED** |
| UC-ACC-02 | Menghapus Akun Sendiri | User, Admin | Web | **CONFIRMED** |
| UC-DASH-01 | Melihat Dashboard Kesehatan | User | Web | **CONFIRMED** |
| UC-HPR-01 | Mengelola Profil Kesehatan | User | Web, API | **CONFIRMED** |
| UC-BMI-01 | Menghitung dan Mencatat BMI | User | Web, API | **CONFIRMED** |
| UC-BMI-02 | Mengelola Riwayat BMI | User | Web, API | **CONFIRMED** |
| UC-JRN-01 | Mengelola Jurnal Kesehatan | User | Web, API | **CONFIRMED** |
| UC-JRN-02 | Mengelola Entri Jurnal | User | Web, API | **CONFIRMED** |
| UC-JRN-03 | Melihat Dashboard dan Tren Jurnal | User | Web | **CONFIRMED** |
| UC-NUT-01 | Mengelola Profil dan Target Nutrisi | User | Web, API | **CONFIRMED** |
| UC-NUT-02 | Melihat Ringkasan Nutrisi | User | Web, API | **CONFIRMED** |
| UC-MEAL-01 | Mengelola Catatan Makan | User | Web, API | **CONFIRMED** |
| UC-MEAL-02 | Mengelola Item Makanan | User | Web, API | **CONFIRMED** |
| UC-FOOD-01 | Memindai Foto Makanan | User | Web, API | **CONFIRMED** |
| UC-FOOD-02 | Meninjau dan Mengonfirmasi Hasil Analisis Makanan | User | Web, API | **CONFIRMED** |
| UC-FOOD-03 | Mengelola Draft Analisis Makanan | User | Web, API | **CONFIRMED** |
| UC-MENU-01 | Mencari dan Memfilter Menu Sehat | User | Web, API | **CONFIRMED** |
| UC-MENU-02 | Melihat Rekomendasi Menu Personal | User | Web | **CONFIRMED** |
| UC-AST-01 | Mengelola Percakapan Healbot | User | Web, API | **CONFIRMED** |
| UC-AST-02 | Berkonsultasi dengan Healbot | User | Web, API | **CONFIRMED** |
| UC-SYM-01 | Memeriksa Gejala | User | Web, API | **CONFIRMED** |
| UC-SYM-02 | Mengelola Riwayat Pemeriksaan Gejala | User | Web, API | **CONFIRMED** |
| UC-SYM-03 | Menyimpan Pemeriksaan ke Jurnal | User | Web, API | **CONFIRMED** |
| UC-INS-01 | Melihat Ringkasan Health Insights | User | Web, API | **CONFIRMED** |
| UC-INS-02 | Melihat Tren dan Ringkasan Mingguan | User | Web, API | **CONFIRMED** |
| UC-INS-03 | Mendapatkan Personalized AI Insight | User | Web, API | **CONFIRMED** |
| UC-GOAL-01 | Mengelola Health Goal | User | Web, API | **CONFIRMED** |
| UC-GOAL-02 | Memantau Progress Health Goal | User | Web, API | **CONFIRMED** |
| UC-PLAN-01 | Membuat dan Melihat Health Plan Harian | User | Web, API | **CONFIRMED** |
| UC-PLAN-02 | Mengelola Penyelesaian Task Harian | User | Web, API | **CONFIRMED** |
| UC-PLAN-03 | Melihat Personalisasi Daily Wellness | User | Web | **CONFIRMED** |
| UC-NOT-01 | Mengelola Pusat Notifikasi | User | Web, API | **CONFIRMED** |
| UC-NOT-02 | Mengelola Preferensi Notifikasi | User | Web, API | **CONFIRMED** |
| UC-NOT-03 | Menerima Reminder dan Notifikasi | User | Background, Realtime | **CONFIRMED** |
| UC-ADM-01 | Melihat Dashboard Admin | Admin | Web | **CONFIRMED** |

Total: **43 use case terimplementasi**.

## 5.5 Spesifikasi Rinci Use Case

Setiap spesifikasi rinci memuat identitas, tujuan, ruang lingkup, aktor, stakeholder, pemicu, prasyarat, pascakondisi, aturan bisnis, kebutuhan data, otorisasi/privasi, keterlacakan backlog dan pengujian, skenario sukses utama, alur alternatif, serta alur kegagalan.

Spesifikasi dikelompokkan agar mudah ditinjau:

1. [Public, autentikasi, preferensi, dan akun](03-use-case-descriptions/01-public-auth-account.md) — 10 use case.
2. [Dashboard dan catatan kesehatan pribadi](03-use-case-descriptions/02-health-records.md) — 7 use case.
3. [Nutrisi, meal, analisis makanan, dan menu sehat](03-use-case-descriptions/03-nutrition-food.md) — 9 use case.
4. [Healbot dan pemeriksaan gejala](03-use-case-descriptions/04-health-ai.md) — 5 use case.
5. [Insights, goal, dan health plan](03-use-case-descriptions/05-insights-goals-plan.md) — 8 use case.
6. [Notifikasi dan administrasi](03-use-case-descriptions/06-notifications-admin.md) — 4 use case.

Diagram terkait tersedia pada [Use Case Diagrams](04-use-case-diagrams/README.md), sedangkan alur lintas komponen tersedia pada [Activity Diagrams](06-activity-diagrams/README.md).

## 5.6 Aturan Bisnis Lintas Use Case

1. Seluruh data privat harus diambil melalui user ID dari konteks autentikasi, bukan dari user ID yang dikirim client.
2. Query owner-scoped dan/atau policy harus memverifikasi kepemilikan record di sisi server.
3. Manipulasi ID, route, filter, payload, atau cache tidak boleh membuka data user lain.
4. Role Admin tidak memberi bypass implisit terhadap profil kesehatan, BMI, jurnal, meal, percakapan, asesmen, insight, goal, plan, atau notifikasi User.
5. Input divalidasi dan dinormalisasi di server. Nilai hasil perhitungan seperti BMI, total nutrisi, progres goal, dan progres plan tidak dipercaya dari client.
6. Konten kesehatan sensitif disimpan terenkripsi; audit log hanya memuat metadata aman dan tidak memuat isi kesehatan, token, credential, atau respons provider mentah.
7. Hasil AI makanan harus ditampilkan sebagai draft bernilai jelas—nama makanan, porsi, satuan, kalori, protein, karbohidrat, dan lemak—lalu dikoreksi dan dikonfirmasi sebelum Meal dibuat.
8. Healbot, symptom checker, BMI, rekomendasi menu, health insights, dan health plan bersifat informasional/non-diagnostik. Sistem tidak boleh mengklaim diagnosis, resep, atau dosis obat.
9. Red flag emergency atau self-harm diprioritaskan melalui pemeriksaan lokal sebelum respons AI biasa.
10. Kegagalan provider AI atau realtime tidak boleh menghasilkan klaim sukses palsu. Sistem menggunakan fallback aman dan mempertahankan fungsi inti yang deterministik.
11. Operasi mutasi yang sensitif diaudit menggunakan metadata minimum yang telah direduksi.
12. API dan Web dapat memiliki mekanisme session/token serta format respons berbeda, tetapi tujuan bisnis dan aturan otorisasinya tetap sama.

## 5.7 Kebutuhan Nonfungsional

| ID | Kategori | Kebutuhan | Indikator Pemenuhan |
|---|---|---|---|
| KNF-01 | Keamanan | Sistem harus menerapkan autentikasi, otorisasi, validasi server-side, rate limit, dan proteksi CSRF sesuai kanal. | Middleware, Form Request, policy, Sanctum, signed route, dan throttle tersedia pada alur terkait. |
| KNF-02 | Privasi | Data kesehatan harus owner-scoped, terenkripsi bila sensitif, dan tidak dibuka oleh role Admin. | Query/policy pemilik, encrypted cast, private storage, dan pengujian cross-user. |
| KNF-03 | Integritas | Kalkulasi dan progres harus berasal dari data server, bukan nilai turunan yang dikirim client. | Service menghitung BMI, total nutrisi, goal progress, plan progress, dan reminder dari source record. |
| KNF-04 | Keselamatan medis | Informasi wellness tidak boleh dipresentasikan sebagai diagnosis atau pengganti tenaga profesional. | Medical safety checks, emergency detection, disclaimer, dan fallback aman. |
| KNF-05 | Keandalan | Fitur inti harus tetap berfungsi ketika AI provider atau realtime tidak tersedia. | Adapter fallback, task deterministik, notifikasi durable, dan retry queue. |
| KNF-06 | Kinerja | Operasi mahal atau rawan penyalahgunaan harus dibatasi dan daftar besar dipaginasi. | Throttle per fitur, pagination, caching terisolasi per user, dan proses background. |
| KNF-07 | Keterlacakan | Aksi penting harus dapat diaudit tanpa menyalin konten kesehatan. | Audit log append-only dengan action, actor, subject, metadata whitelist, dan hash IP. |
| KNF-08 | Usability | Antarmuka harus memberi label/satuan, feedback validasi, empty state, dan status kegagalan yang jujur. | View dan API membedakan success, validation error, unauthorized, not found, dan provider failure. |
| KNF-09 | Lokalisasi | Antarmuka mendukung Bahasa Indonesia dan Inggris. | Locale `id/en` dan preferensi per user/session. |
| KNF-10 | Retensi | File privat sementara tidak boleh disimpan tanpa batas. | Foto analisis memiliki expiry dan cleanup terjadwal; akses menggunakan route privat/no-store. |

## 5.8 Fitur yang Belum Menjadi Use Case As-Built

Fitur berikut tidak dimasukkan ke katalog 43 use case karena belum memiliki implementasi lengkap:

| Fitur | Status | Alasan |
|---|---|---|
| Mengelola lifecycle akun pengguna oleh Admin | **PLANNED** | Route/controller/view/test administrasi pengguna belum ditemukan. |
| Mengelola konten edukasi, makanan, dan menu oleh Admin | **PLANNED** | Data katalog tersedia, tetapi CRUD Admin belum tersedia. |
| Melihat telemetri AI dan memantau error layanan | **PLANNED** | Surface monitoring operasional belum tersedia. |
| Meninjau audit log melalui UI Admin | **PLANNED** | Audit disimpan, tetapi halaman/endpoint review belum tersedia. |
| Mengelola konfigurasi Healbot/sistem melalui UI | **PLANNED** | Konfigurasi masih berbasis environment/config, bukan use case Admin. |
| Mengekspor laporan atau data kesehatan | **PLANNED** | Dependensi pelaporan bukan bukti adanya workflow ekspor. |
| Menghapus seluruh data kesehatan secara terpisah dari akun | **NOT FOUND** | Workflow khusus penghapusan massal belum ditemukan; penghapusan akun mengikuti aturan relasi/retensi. |
| Mengirim feedback jawaban Healbot | **NOT FOUND** | Model, route, dan antarmuka feedback belum ditemukan. |

Pemisahan ini mencegah dokumen menyatakan fitur tersedia hanya karena pernah disebut dalam roadmap atau rancangan awal.

## 5.9 Keterlacakan dan Validasi

Alur keterlacakan dokumentasi adalah:

```text
Kebutuhan Pengguna
        ↓
Reconstructed Product Backlog
        ↓
Katalog Use Case
        ↓
Use Case Description ──→ Use Case Diagram
        ↓
Activity Diagram ──────→ Class Diagram
        ↓
Route / Controller / Service / Model / Policy / Test
```

Rujukan utama:

- [Product Backlog ke Use Case Mapping](02-backlog-mapping/product-backlog-to-use-case-mapping.md)
- [Katalog 43 Use Case](02-backlog-mapping/use-case-catalog.md)
- [Validasi 43 Use Case Description](03-use-case-descriptions/validation-and-next-step.md)
- [Matriks Workflow ke Use Case](06-activity-diagrams/workflow-use-case-matrix.md)
- [Gap dan langkah verifikasi berikutnya](00-audit/verification-gaps-and-next-step.md)

Dengan struktur ini, setiap kebutuhan dapat ditelusuri ke use case, alur, komponen implementasi, dan bukti pengujian tanpa memasukkan fitur yang belum tersedia.
