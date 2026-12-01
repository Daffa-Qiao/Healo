# Insight, Goal, dan Health Plan

## UC-INS-01 — Melihat Ringkasan Health Insights

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-INS-01 |
| Nama Use Case | Melihat Ringkasan Health Insights |
| Deskripsi dan Tujuan | Melihat ringkasan lintas BMI, nutrisi, jurnal, penggunaan AI, dan goal untuk periode terpilih. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada untuk overview/rule insights. |
| Pemangku Kepentingan dan Kepentingannya | User ingin gambaran aktual; privacy membutuhkan aggregate owner-scoped. |
| Pemicu | User membuka insights dengan periode 7, 30, atau 90 hari. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | Overview dan rule-based insights tampil; source records tidak berubah. |
| Aturan Bisnis | Periode lain dinormalisasi ke 7; averages hanya dari hari tercatat; empty data tidak direka; rule bersifat non-diagnostik. |
| Kebutuhan Data | BMI, meals/items, journal/entries, nutrition target, AI counts, active/paused goals. |
| Pertimbangan Otorisasi dan Privasi | Semua query melalui relasi User; foreign user identifier diabaikan. |
| Backlog Terkait | RB-INS-001 |
| Persyaratan Terkait | `HealthInsightsRequest`, `HealthInsightsService::overview/ruleInsights`. |
| Kasus Uji Terkait | `HealthInsightsServiceTest.php`; `PhaseFiveApiTest.php`; `PhaseFiveAuthorizationTest.php` |
| Bukti Implementasi | insights web/API controllers; service/context/resources |
| Asumsi dan Pertanyaan Terbuka | Rule threshold adalah aturan wellness aplikasi, bukan rekomendasi klinis. |

### Skenario Sukses Utama

1. User memilih periode.
2. HEALO memvalidasi/menormalisasi periode.
3. Service mengambil data owner-scoped pada rentang tersebut.
4. Service menghitung BMI change, averages nutrisi, journal activity, AI usage, dan goal progress.
5. Rule engine menghasilkan insight cautious.
6. HEALO menampilkan/mengembalikan overview terstruktur.

### Alur Alternatif

- A1 — Data sebagian tersedia; HEALO hanya menghitung indikator yang punya sumber.
- A2 — Tidak ada data; HEALO memberikan getting-started/empty guidance.

### Alur Pengecualian

- E1 — Auth invalid; request ditolak.

## UC-INS-02 — Melihat Tren dan Ringkasan Mingguan

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-INS-02 |
| Nama Use Case | Melihat Tren dan Ringkasan Mingguan |
| Deskripsi dan Tujuan | Meninjau tren kesehatan berdasarkan periode serta ringkasan terstruktur selama tujuh hari. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Chart.js hanya untuk rendering UI. |
| Pemangku Kepentingan dan Kepentingannya | User ingin perubahan terlihat jelas; sistem harus mempertahankan tanggal/data kosong secara jujur. |
| Pemicu | User membuka halaman insights atau endpoint trends/weekly. |
| Prasyarat | User terautentikasi; periode valid/ternormalisasi. |
| Pascakondisi | Tren/ringkasan tampil tanpa mutasi domain. |
| Aturan Bisnis | Labels dibentuk per hari; mood dikonversi ke score 1–5 hanya untuk grafik; weekly selalu hari ini dan enam hari sebelumnya. |
| Kebutuhan Data | BMI/weight dates, meal macro totals, journal frequency/mood, goals dan overview mingguan. |
| Pertimbangan Otorisasi dan Privasi | Seri hanya dari record User; tidak ada identifier asing dari client sebagai scope. |
| Backlog Terkait | RB-INS-002 |
| Persyaratan Terkait | `HealthInsightsService::trends/weekly`. |
| Kasus Uji Terkait | `HealthInsightsServiceTest.php`; `PhaseFiveApiTest.php`; `DashboardHealthTest.php` |
| Bukti Implementasi | insights service/controllers/resource/view |
| Asumsi dan Pertanyaan Terbuka | Missing data tampil null/zero sesuai seri dan tidak diinterpolasi. |

### Skenario Sukses Utama

1. User meminta tren/ringkasan.
2. HEALO mengambil record owner-scoped untuk periode.
3. Service membuat label tanggal serta seri BMI, weight, calories, macro, journal frequency, dan mood.
4. Service membentuk weekly structure dari overview tujuh hari.
5. HEALO menampilkan grafik atau JSON.

### Alur Alternatif

- A1 — Hari tertentu tanpa data; seri mempertahankan hari dengan nilai kosong/zero sesuai metrik.

### Alur Pengecualian

- E1 — Request period tidak didukung; service memakai periode default, bukan menjalankan rentang bebas.

## UC-INS-03 — Mendapatkan Personalized AI Insight

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-INS-03 |
| Nama Use Case | Mendapatkan Personalized AI Insight |
| Deskripsi dan Tujuan | Mendapatkan insight personal dari data agregat minimum dengan validasi keselamatan dan fallback aman. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | HealthAIProvider Groq/LocalDemo. |
| Pemangku Kepentingan dan Kepentingannya | User ingin insight relevan; privacy ingin tanpa identity/raw journal; safety ingin output non-diagnostik. |
| Pemicu | Halaman/endpoint insights meminta personalized result. |
| Prasyarat | User terautentikasi; health-ai rate limit tersedia. |
| Pascakondisi | Hasil AI tervalidasi atau fallback lokal dikembalikan dan dapat di-cache 15 menit. |
| Aturan Bisnis | Context hanya aggregate; cache key per user/period/locale/provider/model/context; diagnosis/dosis/secret output ditolak. |
| Kebutuhan Data | Minimized overview context, provider payload, summary, insights, recommendations, disclaimer, provider/model/fallback flag. |
| Pertimbangan Otorisasi dan Privasi | Tidak mengirim nama/email/user ID/raw journal/API key; cache dipisah per user. |
| Backlog Terkait | RB-INS-003 |
| Persyaratan Terkait | context service, parser, provider contract, medical safety, throttle/cache. |
| Kasus Uji Terkait | `HealthInsightsServiceTest.php`; `HealthInsightsSafetyTest.php`; `PhaseFiveAIPrivacyTest.php`; `PhaseFiveApiTest.php`; `GroqHealthAIProviderTest.php` |
| Bukti Implementasi | `HealthInsightsService::personalized`; context/parser/safety/provider classes; configs |
| Asumsi dan Pertanyaan Terbuka | Live Groq belum divalidasi end-to-end di production. |

### Skenario Sukses Utama

1. HEALO menghitung overview User.
2. Context service mengubah overview menjadi aggregate minimal.
3. HEALO mencari cache per user/context.
4. Bila cache miss, provider menghasilkan payload terstruktur.
5. Parser dan MedicalSafetyService memvalidasi output.
6. HEALO menyimpan cache dan menampilkan summary/recommendations/disclaimer.

### Alur Alternatif

- A1 — Cache hit; HEALO mengembalikan hasil tervalidasi tanpa provider call baru.
- A2 — Provider lokal aktif; deterministic result dipakai.

### Alur Pengecualian

- E1 — Timeout/error/schema invalid/unsafe output; HEALO mencatat warning aman dan memakai rule-based fallback.
- E2 — Rate limit; request ditolak sementara.

## UC-GOAL-01 — Mengelola Health Goal

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-GOAL-01 |
| Nama Use Case | Mengelola Health Goal |
| Deskripsi dan Tujuan | Membuat, melihat, memperbarui, dan menghapus goal kesehatan pribadi milik pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin target jelas; sistem membutuhkan type/range/date valid dan owner tetap. |
| Pemicu | User membuka goals atau mengirim create/update/delete. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | HealthGoal owner-scoped dibuat, diubah, ditampilkan, atau dihapus. |
| Aturan Bisnis | Type/status enum; target/current/range dan tanggal divalidasi; client user ID diabaikan; owner/type tertentu tidak bebas diubah. |
| Kebutuhan Data | Goal type, target value/unit, start/target date, status, metadata. |
| Pertimbangan Otorisasi dan Privasi | Policy/owner query; metadata encrypted; admin tanpa bypass. |
| Backlog Terkait | RB-GOAL-001 |
| Persyaratan Terkait | goal create/update requests, service, policy/resource. |
| Kasus Uji Terkait | `HealthGoalFeatureTest.php`; `PhaseFiveApiTest.php`; `PhaseFiveAuthorizationTest.php` |
| Bukti Implementasi | goal web/API controllers; service/model/migration/policy/resource |
| Asumsi dan Pertanyaan Terbuka | Tidak ada social/shared goals. |

### Skenario Sukses Utama

1. User membuka daftar/form goal.
2. User memilih type, target, unit, tanggal, dan status.
3. HEALO memvalidasi rule per type.
4. HEALO menyimpan goal pada authenticated User.
5. HEALO menampilkan goal beserta progress terhitung.

### Alur Alternatif

- A1 — User mengubah goal yang dimiliki; HEALO menyimpan field yang diizinkan.
- A2 — User menghapus goal; policy diperiksa lalu record dihapus.

### Alur Pengecualian

- E1 — Range/date/type invalid; request ditolak.
- E2 — Goal milik user lain; not found/forbidden.

## UC-GOAL-02 — Memantau Progress Health Goal

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-GOAL-02 |
| Nama Use Case | Memantau Progress Health Goal |
| Deskripsi dan Tujuan | Melihat progres goal yang dihitung server dari catatan kesehatan aktual. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin progress yang tidak dapat dipalsukan client; sistem membutuhkan formula konsisten. |
| Pemicu | User membuka goal/dashboard/insights. |
| Prasyarat | Goal dimiliki user; source data mungkin tersedia atau belum. |
| Pascakondisi | Progress structure/percentage ditampilkan; source records tidak berubah. |
| Aturan Bisnis | Weight goal memakai BMI/weight source; frequency goal dapat diturunkan dari record; percentage di-clamp; completed dapat diturunkan sesuai rule. |
| Kebutuhan Data | Goal definition, latest/relevant BMI, meal/journal activity, periode dan target. |
| Pertimbangan Otorisasi dan Privasi | Goal dan source owner-scoped; progress input client tidak dipercaya. |
| Backlog Terkait | RB-GOAL-002 |
| Persyaratan Terkait | `HealthGoalService::progress`. |
| Kasus Uji Terkait | `HealthGoalServiceTest.php`; `PhaseFiveApiTest.php` |
| Bukti Implementasi | goal service; dashboard/insights/goal controllers/views/resources |
| Asumsi dan Pertanyaan Terbuka | Formula per goal type mengikuti implementation saat ini dan perlu dijelaskan sebagai rule aplikasi. |

### Skenario Sukses Utama

1. User membuka tampilan yang memuat progress.
2. HEALO mengambil goal dan source records milik user.
3. Service menghitung current value, percentage, dan completion state.
4. Service membatasi percentage pada range aman.
5. HEALO menampilkan progress.

### Alur Alternatif

- A1 — Source data belum ada; progress menampilkan state awal/zero sesuai service.

### Alur Pengecualian

- E1 — Goal/source bukan milik user; request ditolak oleh scope/policy.

## UC-PLAN-01 — Membuat dan Melihat Health Plan Harian

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-PLAN-01 |
| Nama Use Case | Membuat dan Melihat Health Plan Harian |
| Deskripsi dan Tujuan | Membuat dan melihat satu rencana wellness harian yang diturunkan dari data aktual pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada untuk task generation inti. |
| Pemangku Kepentingan dan Kepentingannya | User ingin aktivitas praktis; sistem membutuhkan generation idempotent dan progress server-side. |
| Pemicu | User membuka plan/today atau menekan generate. |
| Prasyarat | User terautentikasi; generate menerima tanggal sesuai request rules (API today only). |
| Pascakondisi | Satu HealthPlan per user/date dengan task tersinkron dan progress konsisten, atau empty state bila hanya view tanpa generate. |
| Aturan Bisnis | Prevent daily duplicates; task identity type/source reference; client tidak boleh mengirim owner/progress/status terhitung. |
| Kebutuhan Data | Plan date/status/progress/generated_at; profil, nutrition, meal, journal, BMI, goal; task definitions. |
| Pertimbangan Otorisasi dan Privasi | Plan/task owner-scoped; admin tanpa bypass; context personalization terpisah/minimal. |
| Backlog Terkait | RB-PLAN-001 |
| Persyaratan Terkait | generate request, plan service/generator/progress service, policy/resource. |
| Kasus Uji Terkait | `HealthPlanFeatureTest.php`; `HealthPlanServiceTest.php`; `PhaseSixApiTest.php`; `PhaseSixAuthorizationTest.php` |
| Bukti Implementasi | plan web/API controllers; services/models/migrations/policies/resources |
| Asumsi dan Pertanyaan Terbuka | Plan adalah wellness plan, bukan treatment plan klinis. |

### Skenario Sukses Utama

1. User meminta generate plan hari ini.
2. HEALO memvalidasi tanggal dan auth context.
3. Service mencari plan user/date atau membuatnya.
4. Generator membaca data aktual dan menghasilkan task definitions.
5. Service membuat/memperbarui task secara idempotent.
6. Progress service menyinkronkan data-derived tasks dan menghitung progress.
7. HEALO menampilkan plan, metrics, dan context pendukung.

### Alur Alternatif

- A1 — User hanya membuka halaman dan plan belum ada; web menampilkan empty state tanpa auto-generate.
- A2 — Plan sudah ada; generate menyinkronkan, bukan membuat duplikat.

### Alur Pengecualian

- E1 — API generate meminta tanggal selain today atau field terhitung; validation error.
- E2 — Plan user lain; scope/policy menolak.

## UC-PLAN-02 — Mengelola Penyelesaian Task Harian

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-PLAN-02 |
| Nama Use Case | Mengelola Penyelesaian Task Harian |
| Deskripsi dan Tujuan | Menandai task manual selesai atau dibuka kembali tanpa memalsukan task yang diturunkan dari data aktual. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin progress responsif; integrity membutuhkan server menentukan completion. |
| Pemicu | User menekan complete atau uncomplete. |
| Prasyarat | Task berada pada plan milik user; completion mode manual. |
| Pascakondisi | Status/timestamp task manual dan progress/status plan dihitung ulang. |
| Aturan Bisnis | Data-derived task tidak dapat diubah manual; request tidak menerima progress/owner; percentage dihitung server. |
| Kebutuhan Data | Task ID, completion mode/status/completed_at, plan tasks dan progress. |
| Pertimbangan Otorisasi dan Privasi | Policy menelusuri plan owner; admin tanpa bypass. |
| Backlog Terkait | RB-PLAN-002 |
| Persyaratan Terkait | complete/uncomplete requests, plan task controller/service/progress policy. |
| Kasus Uji Terkait | `HealthPlanServiceTest.php`; `HealthPlanFeatureTest.php`; `PhaseSixApiTest.php`; `PhaseSixAuthorizationTest.php` |
| Bukti Implementasi | task web/API controllers; plan/progress services; task model/policy/resource |
| Asumsi dan Pertanyaan Terbuka | Tidak ada bulk-complete endpoint. |

### Skenario Sukses Utama

1. User memilih task manual miliknya.
2. HEALO memvalidasi ownership dan melarang field terhitung.
3. Service memastikan completion mode manual.
4. Service mengubah status dan completed_at.
5. Progress service menghitung ulang plan.
6. HEALO mengembalikan plan/progress terbaru.

### Alur Alternatif

- A1 — User memilih uncomplete; status kembali pending dan completed_at null.
- A2 — Source data berubah; synchronize memperbarui data-derived task tanpa aksi manual.

### Alur Pengecualian

- E1 — Task data-derived dicoba complete; validation error.
- E2 — Task user lain; forbidden/not found.

## UC-PLAN-03 — Melihat Personalisasi Daily Wellness

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-PLAN-03 |
| Nama Use Case | Melihat Personalisasi Daily Wellness |
| Deskripsi dan Tujuan | Melihat ringkasan, saran, dan motivasi yang aman untuk health plan yang sudah tersedia. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | HealthAIProvider Groq/LocalDemo. |
| Pemangku Kepentingan dan Kepentingannya | User ingin motivasi kontekstual; privacy ingin aggregate minimal; safety menolak diagnosis/resep. |
| Pemicu | User membuka Health Plan yang sudah ada. |
| Prasyarat | Login, email verified, dan plan hari ini tersedia. |
| Pascakondisi | Personalisasi tervalidasi/fallback tampil; task inti tidak diubah provider. |
| Aturan Bisnis | Provider hanya memengaruhi wording/motivation; data identity/raw journal tidak dikirim; unsafe/invalid/failure fallback. |
| Kebutuhan Data | Aggregate plan/progress/nutrition/BMI/goals/journal presence; personalization result dan disclaimer. |
| Pertimbangan Otorisasi dan Privasi | Aggregate owner-only; tidak ada identity/API key/raw journal content pada provider context. |
| Backlog Terkait | RB-PLAN-003 |
| Persyaratan Terkait | `HealthPlanPersonalizationService`, provider contract, medical safety. |
| Kasus Uji Terkait | `PhaseSixAIPrivacyTest.php`; `GroqHealthAIProviderTest.php` |
| Bukti Implementasi | `HealthPlanController::index`; personalization/context/provider/safety services |
| Asumsi dan Pertanyaan Terbuka | Channel API belum menyediakan personalization result terpisah saat audit. |

### Skenario Sukses Utama

1. User membuka plan yang tersedia.
2. HEALO menghitung metrics dan aggregate context minimal.
3. Provider menghasilkan personalization payload.
4. HEALO memvalidasi schema dan medical safety.
5. HEALO menampilkan summary, suggestion, motivation, dan disclaimer.

### Alur Alternatif

- A1 — Provider lokal aktif; deterministic personalization dipakai.
- A2 — Plan belum ada; personalisasi tidak dipanggil dan empty state tampil.

### Alur Pengecualian

- E1 — Provider gagal/invalid/unsafe; HEALO memakai fallback lokal tanpa raw exception.

