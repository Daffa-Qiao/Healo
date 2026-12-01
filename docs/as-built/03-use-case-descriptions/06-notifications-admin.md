# Notifikasi dan Administrasi

## UC-NOT-01 — Mengelola Pusat Notifikasi

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-NOT-01 |
| Nama Use Case | Mengelola Pusat Notifikasi |
| Deskripsi dan Tujuan | Melihat notifikasi milik pengguna, mengetahui jumlah belum dibaca, dan memperbarui status baca. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada untuk durable notification center. |
| Pemangku Kepentingan dan Kepentingannya | User ingin pesan terorganisasi; privacy menuntut owner scoping. |
| Pemicu | User membuka center/count atau memilih read/read-all. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | Daftar/count tampil atau read_at pada notification milik user diperbarui. |
| Aturan Bisnis | Daftar terpaginasikan; filter unread/type mengikuti controller; read-all hanya menyentuh user saat ini; durable record tidak dihapus. |
| Kebutuhan Data | Notification type/title/body/data/action URL/available_at/delivered_at/read_at/reference key/date. |
| Pertimbangan Otorisasi dan Privasi | Owner query dan `UserNotificationPolicy`; payload API/realtime diminimalkan; admin tanpa bypass. |
| Backlog Terkait | RB-NOT-001 |
| Persyaratan Terkait | notification controller/service/policy/resource dan auth middleware. |
| Kasus Uji Terkait | `NotificationFeatureTest.php`; `NotificationServiceTest.php`; `PhaseSevenApiTest.php` |
| Bukti Implementasi | notification web/API controllers; service/model/migration/policy/resource/views |
| Asumsi dan Pertanyaan Terbuka | Arsip/delete notification oleh User tidak ditemukan. |

### Skenario Sukses Utama

1. User membuka notification center.
2. HEALO mengambil notification owner-scoped dan unread count.
3. HEALO menampilkan list terpaginasikan.
4. User memilih notification.
5. HEALO memeriksa ownership dan mengisi read_at.
6. HEALO memperbarui badge/count.

### Alur Alternatif

- A1 — User memilih read-all; service menandai seluruh unread milik user.
- A2 — Tidak ada notification; empty state tampil.
- A3 — Legacy route `/features/notifications` digunakan; HEALO mengalihkan ke center yang sama.

### Alur Pengecualian

- E1 — Notification user lain; policy menolak.
- E2 — Session/token invalid; middleware menolak.

## UC-NOT-02 — Mengelola Preferensi Notifikasi

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-NOT-02 |
| Nama Use Case | Mengelola Preferensi Notifikasi |
| Deskripsi dan Tujuan | Mengatur kategori aktif, waktu reminder, dan quiet hours sesuai preferensi pengguna. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Scheduler/queue membaca preferensi setelah disimpan. |
| Pemangku Kepentingan dan Kepentingannya | User ingin kontrol gangguan; sistem membutuhkan konfigurasi waktu valid. |
| Pemicu | User membuka atau menyimpan notification settings. |
| Prasyarat | User terautentikasi; web email verified. |
| Pascakondisi | Satu NotificationPreference milik user tersedia dan berisi nilai terbaru. |
| Aturan Bisnis | Master enable dan kategori per type; reminder/quiet time format valid; quiet hours menunda active delivery; preference dibuat bila belum ada. |
| Kebutuhan Data | Boolean global/kategori, quiet_hours_start/end, reminder_time. |
| Pertimbangan Otorisasi dan Privasi | Preference hanya milik user; API tidak menerima owner ID. |
| Backlog Terkait | RB-NOT-002 |
| Persyaratan Terkait | preference request/controller/service/model/resource. |
| Kasus Uji Terkait | `NotificationFeatureTest.php`; `NotificationServiceTest.php`; `PhaseSevenApiTest.php` |
| Bukti Implementasi | preference web/API controllers; service/model/migration/request/resource/views |
| Asumsi dan Pertanyaan Terbuka | Zona waktu tunggal mengikuti `Asia/Bangkok`; per-user timezone tidak ditemukan. |

### Skenario Sukses Utama

1. User membuka notification settings.
2. HEALO mengambil/membuat preference milik user.
3. User memilih master/category switches serta waktu.
4. HEALO memvalidasi format dan kombinasi waktu.
5. Service menyimpan preference.
6. HEALO mengembalikan settings terbaru.

### Alur Alternatif

- A1 — User menonaktifkan kategori; NotificationService melewati pembuatan/delivery tipe itu.
- A2 — Quiet hours mencakup tengah malam; service menghitung available_at sesuai rule waktu.

### Alur Pengecualian

- E1 — Format waktu invalid atau pasangan quiet hours tidak lengkap; request ditolak.

## UC-NOT-03 — Menerima Reminder dan Notifikasi

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-NOT-03 |
| Nama Use Case | Menerima Reminder dan Notifikasi |
| Deskripsi dan Tujuan | Menerima reminder relevan yang tersimpan secara persisten, mengikuti preferensi, dan dikirim realtime bila tersedia. |
| Cakupan | HEALO Background dan Realtime, dengan hasil pada Web/API |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Scheduler, queue worker, Laravel Reverb/Echo; semuanya komponen pendukung. |
| Pemangku Kepentingan dan Kepentingannya | User ingin reminder tepat waktu tanpa duplikasi; operasi membutuhkan retry/idempotency. |
| Pemicu | Scheduler memeriksa reminder time atau notification menjadi eligible setelah quiet hours. |
| Prasyarat | User role user; preference mengizinkan tipe; scheduler/worker aktif untuk delivery otomatis. |
| Pascakondisi | Notification durable dibuat paling banyak sekali per deduplication key/date dan delivered/broadcast sesuai eligibility. |
| Aturan Bisnis | Pemeriksaan due tiap 15 menit; deferred delivery tiap menit; reference key mencegah duplikat; quiet hours menentukan available_at; private channel hanya owner. |
| Kebutuhan Data | User activity (journal/meal/plan/goal), preference, notification payload/reference/date/availability/delivery, channel user ID. |
| Pertimbangan Otorisasi dan Privasi | Broadcast hanya `users.{userId}.notifications`; payload minimal; record tetap owner-scoped; Reverb offline tidak menghilangkan durable record. |
| Backlog Terkait | RB-NOT-003; RB-NOT-004 |
| Persyaratan Terkait | reminder/notification services, job/commands/scheduler, event/private channel. |
| Kasus Uji Terkait | `ReminderEngineTest.php`; `NotificationServiceTest.php`; `PhaseSevenBroadcastAndSeederTest.php` |
| Bukti Implementasi | `ReminderService`; `SendWellnessReminderJob`; commands; `routes/console.php`; `NotificationCreated`; `routes/channels.php`; Echo client |
| Asumsi dan Pertanyaan Terbuka | Delivery production tergantung scheduler, queue worker, dan Reverb process; email/push mobile tidak ditemukan. |

### Skenario Sukses Utama

1. Scheduler menjalankan pemeriksaan reminder.
2. HEALO memilih User yang reminder time-nya berada pada window 15 menit.
3. Queue job memeriksa data aktual User: jurnal, meal, task plan, goal, weekly insight, dan wellness.
4. NotificationService memeriksa master/category preference dan deduplication.
5. HEALO membuat durable notification.
6. Bila di luar quiet hours, HEALO menandai delivery dan mem-broadcast event ke private owner channel.
7. Client User memperbarui badge/dropdown dan menampilkan toast; notification juga tersedia di center/API.

### Alur Alternatif

- A1 — Quiet hours aktif; notification disimpan dengan available_at dan tidak langsung broadcast.
- A2 — Deliver command kemudian menemukan notification due; delivery/broadcast dilakukan sekali.
- A3 — Reverb/client offline; notification tetap dapat dibaca dari center/API.
- A4 — Aktivitas sudah dicatat; reminder jurnal/meal terkait tidak dibuat.

### Alur Pengecualian

- E1 — Retry mencoba reference yang sama; idempotency mencegah duplikasi.
- E2 — Kategori/global notification disabled; pembuatan dilewati.
- E3 — Scheduler/worker tidak berjalan; delivery otomatis tertunda dan membutuhkan validasi operasional.

## UC-ADM-01 — Melihat Dashboard Admin

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-ADM-01 |
| Nama Use Case | Melihat Dashboard Admin |
| Deskripsi dan Tujuan | Melihat statistik operasional agregat tanpa mengakses isi data kesehatan privat pengguna. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | Admin |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | Admin ingin monitoring dasar; User/privacy ingin tidak ada health-data bypass. |
| Pemicu | Admin membuka `/admin`. |
| Prasyarat | Session login, email verified, role admin. |
| Pascakondisi | Dashboard menampilkan total user, user baru 30 hari, dan audit event 24 jam; tidak ada data berubah. |
| Aturan Bisnis | User biasa dilarang; hanya role user dihitung sebagai total/new users; audit count adalah aggregate. |
| Kebutuhan Data | Count User role user, created_at 30 hari, AuditLog created_at 24 jam. |
| Pertimbangan Otorisasi dan Privasi | Middleware `role:admin`; controller tidak mengambil isi health records; policies privat tetap tanpa admin bypass. |
| Backlog Terkait | RB-ADM-001 |
| Persyaratan Terkait | Admin route group dan `EnsureUserHasRole`. |
| Kasus Uji Terkait | `RoleAuthorizationTest.php`; `PhaseTwoAuthorizationTest.php`; `PhaseThreeAuthorizationTest.php`; `PhaseFourAuthorizationTest.php`; `PhaseFiveAuthorizationTest.php`; `PhaseSixAuthorizationTest.php` |
| Bukti Implementasi | `routes/web.php`; `Admin/DashboardController`; admin dashboard view; role middleware |
| Asumsi dan Pertanyaan Terbuka | User management, menu management, AI telemetry, audit review, dan settings admin tetap PLANNED. |

### Skenario Sukses Utama

1. Admin membuka `/admin`.
2. HEALO memverifikasi session, email, dan role admin.
3. Controller menghitung total User biasa.
4. Controller menghitung User baru dalam 30 hari.
5. Controller menghitung AuditLog dalam 24 jam.
6. HEALO menampilkan tiga statistik agregat.

### Alur Alternatif

- A1 — Admin membuka `/dashboard`; HEALO mengalihkan ke `/admin`.
- A2 — Tidak ada data; dashboard menampilkan count nol.

### Alur Pengecualian

- E1 — User biasa membuka `/admin`; middleware mengembalikan forbidden.
- E2 — Guest/unverified; middleware mengarahkan ke login/verification.

