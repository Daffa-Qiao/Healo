# Healbot dan Pemeriksaan Gejala

## UC-AST-01 — Mengelola Percakapan Healbot

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-AST-01 |
| Nama Use Case | Mengelola Percakapan Healbot |
| Deskripsi dan Tujuan | Membuat, melihat daftar, membuka, dan menghapus percakapan Healbot milik pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada provider AI yang diperlukan untuk lifecycle conversation. |
| Pemangku Kepentingan dan Kepentingannya | User ingin riwayat privat; privacy menuntut enkripsi dan penghapusan relasi yang benar. |
| Pemicu | User membuka Healbot atau memilih create/show/delete conversation. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | Conversation dibuat, ditampilkan, atau dihapus beserta messages terkait. |
| Aturan Bisnis | Title opsional menggunakan default; title terenkripsi; list/detail hanya milik user. |
| Kebutuhan Data | Conversation ID, user ID, title, last_message_at, messages/assessments terkait. |
| Pertimbangan Otorisasi dan Privasi | Owner query dan `HealthConversationPolicy`; admin tanpa bypass; title/message encrypted. |
| Backlog Terkait | RB-AST-001 |
| Persyaratan Terkait | Conversation request, service, policy, resource. |
| Kasus Uji Terkait | `HealthAssistantFeatureTest.php`; `PhaseFourApiTest.php`; `PhaseFourAuthorizationTest.php`; `PhaseFourPrivacyTest.php` |
| Bukti Implementasi | conversation web/API controllers; `HealthAssistantService`; models/migrations/policies/resources |
| Asumsi dan Pertanyaan Terbuka | Tidak ada sharing conversation atau recovery setelah delete. |

### Skenario Sukses Utama

1. User membuka Healbot.
2. HEALO menampilkan daftar conversation milik user.
3. User membuat conversation dengan title opsional.
4. HEALO memvalidasi dan menyimpan conversation terenkripsi.
5. HEALO membuka conversation dan message history.

### Alur Alternatif

- A1 — Title kosong; HEALO menggunakan nama conversation default.
- A2 — User memilih delete; policy diperiksa lalu conversation dan messages terkait dihapus.

### Alur Pengecualian

- E1 — Title invalid; request ditolak.
- E2 — Conversation user lain/tidak ada; not found/forbidden.

## UC-AST-02 — Berkonsultasi dengan Healbot

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-AST-02 |
| Nama Use Case | Berkonsultasi dengan Healbot |
| Deskripsi dan Tujuan | Mengirim pertanyaan dan menerima informasi kesehatan yang telah melewati pemeriksaan keselamatan. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | HealthAIProvider aktif: Groq atau LocalDemo; provider bukan aktor use case. |
| Pemangku Kepentingan dan Kepentingannya | User ingin jawaban berguna; safety ingin emergency/diagnosis/dosis/injection ditangani deterministik. |
| Pemicu | User mengirim pesan pada conversation. |
| Prasyarat | Conversation milik user; pesan valid; limit health-ai (default 10/menit) tersedia. |
| Pascakondisi | Pesan User dan respons Assistant yang aman tersimpan terenkripsi; last_message_at diperbarui. |
| Aturan Bisnis | Rule lokal berjalan sebelum provider; history dibatasi config (default 12); provider context diminimalkan; output unsafe/failure diganti. |
| Kebutuhan Data | Message content, recent history, minimized context, provider/model/confidence/safety metadata. |
| Pertimbangan Otorisasi dan Privasi | Conversation owner-only; content/metadata encrypted; identity/API key tidak dikirim ke frontend/context; audit tidak menyimpan content. |
| Backlog Terkait | RB-AST-002; RB-AST-003 |
| Persyaratan Terkait | `HealthMessageRequest`, context service, parser, `MedicalSafetyService`, provider contract, throttle. |
| Kasus Uji Terkait | `HealthAssistantFeatureTest.php`; `PhaseFourApiTest.php`; `PhaseFourAuthorizationTest.php`; `PhaseFourPrivacyTest.php`; `GroqHealthAIProviderTest.php` |
| Bukti Implementasi | message controllers; `HealthAssistantService`; context/parser/safety/provider services; configs |
| Asumsi dan Pertanyaan Terbuka | Live provider quality/latency memerlukan validasi environment; Healbot bukan pengganti tenaga medis. |

### Skenario Sukses Utama

1. User mengirim pesan ke conversation miliknya.
2. HEALO memvalidasi ownership, content, dan rate limit.
3. MedicalSafetyService memeriksa emergency, self-harm, diagnosis, dosis, dan prompt injection.
4. Bila tidak ada safety response lokal, HEALO membentuk minimized context dan recent history.
5. Provider menghasilkan payload; parser mengubahnya menjadi respons terstruktur.
6. MedicalSafetyService memeriksa kembali output provider.
7. Dalam transaction, HEALO menyimpan pesan User dan jawaban Assistant terenkripsi.
8. HEALO menampilkan jawaban beserta metadata aman/disclaimer yang relevan.

### Alur Alternatif

- A1 — Input emergency/self-harm; HEALO langsung memakai emergency response lokal dan tidak membutuhkan provider.
- A2 — Permintaan diagnosis/dosis/injection; HEALO memberi boundary response lokal.
- A3 — Pesan pertama pada title default; title conversation diperbarui dari 70 karakter awal pesan.

### Alur Pengecualian

- E1 — Provider/parser gagal; HEALO mencatat warning tanpa raw response dan menyimpan fallback aman.
- E2 — Output provider membuat diagnosis pasti; safety service menggantinya.
- E3 — Rate limit atau validation gagal; pesan tidak diproses.

## UC-SYM-01 — Memeriksa Gejala

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-SYM-01 |
| Nama Use Case | Memeriksa Gejala |
| Deskripsi dan Tujuan | Mendapatkan hasil pemeriksaan gejala yang terstruktur, berhati-hati, dan aman tanpa klaim diagnosis. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | HealthAIProvider aktif bila tidak ada red flag lokal. |
| Pemangku Kepentingan dan Kepentingannya | User ingin arahan awal; safety ingin red flag dan referral diprioritaskan tanpa diagnosis. |
| Pemicu | User mengirim deskripsi gejala serta pilihan save/tidak. |
| Prasyarat | User terautentikasi; input memenuhi batas request; health-ai throttle tersedia. |
| Pascakondisi | Result ephemeral ditampilkan atau SymptomAssessment terenkripsi disimpan. |
| Aturan Bisnis | Emergency detection berjalan sebelum provider; schema/urgency wajib valid; referral gate aktif untuk urgency/confidence/specialty tertentu; save bersifat eksplisit. |
| Kebutuhan Data | Input; symptoms/severity; possible categories; differential; red flags; urgency; recommendation; specialty/referral; confidence; provider/model. |
| Pertimbangan Otorisasi dan Privasi | Context owner-scoped/minimized; sensitive assessment fields encrypted; admin tanpa bypass; provider error tidak dibuka. |
| Backlog Terkait | RB-SYM-001; RB-SYM-004 |
| Persyaratan Terkait | `SymptomAssessmentRequest`, prompt/parser, emergency/safety services, provider contract. |
| Kasus Uji Terkait | `SymptomCheckerFeatureTest.php`; `EmergencyDetectionServiceTest.php`; `PhaseFourApiTest.php`; `PhaseFourAuthorizationTest.php`; `PhaseFourPrivacyTest.php`; `GroqHealthAIProviderTest.php` |
| Bukti Implementasi | symptom web/API controllers; `SymptomAssessmentService`; prompt/context/parser/safety services; model/policy/resource |
| Asumsi dan Pertanyaan Terbuka | Phrase-based emergency rules tidak menggantikan layanan darurat atau evaluasi klinis. |

### Skenario Sukses Utama

1. User mengisi deskripsi gejala dan opsi save.
2. HEALO membersihkan/menvalidasi input dan rate limit.
3. EmergencyDetectionService mencari red flags.
4. Bila aman, HEALO mengirim minimized context dan input ke provider.
5. Parser memvalidasi schema; referral gate menegakkan kebutuhan referral.
6. HEALO menampilkan summary, symptoms, categories/differential, red flags, urgency, specialty/referral, recommendation, confidence, dan disclaimer.
7. Bila save dipilih, HEALO menyimpan assessment terenkripsi pada user.

### Alur Alternatif

- A1 — Save tidak dipilih; result hanya dikembalikan dan tidak masuk history.
- A2 — Red flag fisik/self-harm ditemukan; HEALO membuat emergency assessment lokal tanpa provider.
- A3 — Confidence rendah/urgency tinggi/specialty kritis; referral gate memastikan `referral_needed` benar.

### Alur Pengecualian

- E1 — Provider timeout/error atau schema invalid; HEALO memakai validated fallback dengan urgency `soon`.
- E2 — Input invalid/throttle terlampaui; assessment tidak dibuat.

## UC-SYM-02 — Mengelola Riwayat Pemeriksaan Gejala

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-SYM-02 |
| Nama Use Case | Mengelola Riwayat Pemeriksaan Gejala |
| Deskripsi dan Tujuan | Melihat daftar dan detail serta menghapus pemeriksaan gejala tersimpan milik pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin riwayat privat; privacy membutuhkan owner isolation. |
| Pemicu | User membuka history/detail atau memilih delete. |
| Prasyarat | User terautentikasi; assessment pernah disimpan untuk detail/delete. |
| Pascakondisi | History/detail tampil atau assessment terpilih dihapus. |
| Aturan Bisnis | Assessment ephemeral tidak muncul; history terpaginasikan sesuai controller; mutasi diaudit aman. |
| Kebutuhan Data | Seluruh result assessment, created_at, journal link/saved timestamp. |
| Pertimbangan Otorisasi dan Privasi | Owner query/policy; encrypted fields didekripsi hanya untuk owner; admin tanpa bypass. |
| Backlog Terkait | RB-SYM-002 |
| Persyaratan Terkait | `SymptomAssessmentPolicy` dan resource owner-scoped. |
| Kasus Uji Terkait | `SymptomCheckerFeatureTest.php`; `PhaseFourAuthorizationTest.php`; `PhaseFourPrivacyTest.php` |
| Bukti Implementasi | symptom history/show/destroy controllers; model/policy/resource |
| Asumsi dan Pertanyaan Terbuka | Tidak ada restore assessment setelah delete. |

### Skenario Sukses Utama

1. User membuka history.
2. HEALO mengambil assessment tersimpan milik user.
3. User memilih satu assessment.
4. HEALO memeriksa owner/policy dan menampilkan detail terdekripsi.
5. Bila user memilih delete, HEALO mencatat audit aman dan menghapus assessment.

### Alur Alternatif

- A1 — History kosong; HEALO menampilkan empty state.
- A2 — User hanya melihat tanpa menghapus; tidak ada mutasi.

### Alur Pengecualian

- E1 — Assessment milik user lain/tidak ada; not found/forbidden.

## UC-SYM-03 — Menyimpan Pemeriksaan ke Jurnal

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-SYM-03 |
| Nama Use Case | Menyimpan Pemeriksaan ke Jurnal |
| Deskripsi dan Tujuan | Menyalin pemeriksaan tersimpan ke jurnal kesehatan hanya setelah konfirmasi eksplisit pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | User ingin reuse data; privacy ingin mencegah pemindahan diam-diam/duplikasi. |
| Pemicu | User memilih save to journal dan mengirim confirmation. |
| Prasyarat | Assessment tersimpan, dimiliki user, dan belum/atau sudah memiliki journal link. |
| Pascakondisi | HealthJournal dibuat dan assessment ditautkan, atau journal yang sudah ada dikembalikan idempoten. |
| Aturan Bisnis | `confirm` wajib accepted; operasi transaction; tanggal journal hari ini; pemanggilan ulang tidak membuat duplikat. |
| Kebutuhan Data | Assessment input, symptoms, summary, recommendation, optional title; journal link dan saved timestamp. |
| Pertimbangan Otorisasi dan Privasi | Owner/policy; content tetap terenkripsi dalam journal/entry; audit tidak menyimpan isi. |
| Backlog Terkait | RB-SYM-003 |
| Persyaratan Terkait | `SaveAssessmentToJournalRequest`, `AssessmentJournalService`, journal service. |
| Kasus Uji Terkait | `SymptomCheckerFeatureTest.php`; `PhaseFourAuthorizationTest.php` |
| Bukti Implementasi | symptom controllers `saveToJournal`; assessment journal service; model relations |
| Asumsi dan Pertanyaan Terbuka | User dapat mengedit jurnal hasil konversi melalui workflow jurnal biasa. |

### Skenario Sukses Utama

1. User membuka assessment tersimpan.
2. User memilih save to journal dan memberi konfirmasi.
3. HEALO memvalidasi confirmation dan ownership.
4. Dalam transaction, service membuat HealthJournal dari complaint/symptoms/summary/recommendation.
5. HEALO mengisi health_journal_id dan saved_to_journal_at pada assessment.
6. HEALO mencatat audit aman dan membuka jurnal.

### Alur Alternatif

- A1 — Assessment sudah memiliki journal; service mengembalikan journal yang sama tanpa duplikasi.
- A2 — User memberi title; service memakai title tersebut setelah validation.

### Alur Pengecualian

- E1 — Confirmation tidak diberikan; request ditolak.
- E2 — Assessment bukan milik user; akses ditolak.

