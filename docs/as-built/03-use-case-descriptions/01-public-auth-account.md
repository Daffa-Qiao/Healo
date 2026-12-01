# Publik, Autentikasi, dan Akun

## UC-PUB-01 — Melihat Landing Page

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-PUB-01 |
| Nama Use Case | Melihat Landing Page |
| Deskripsi dan Tujuan | Memahami fungsi utama HEALO serta menemukan tautan pendaftaran, login, atau dashboard yang sesuai. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | Pengunjung membutuhkan informasi ringkas; pemilik produk membutuhkan entry point yang tidak membuka data privat. |
| Pemicu | User membuka `/`. |
| Prasyarat | Tidak ada. |
| Pascakondisi | Halaman publik tampil; tidak ada data domain berubah. |
| Aturan Bisnis | Konten publik tidak boleh menampilkan record kesehatan atau secret. |
| Kebutuhan Data | Copy landing page, locale aktif, dan status autentikasi untuk navigasi. |
| Pertimbangan Otorisasi dan Privasi | Route publik; komponen navigasi hanya menampilkan tindakan sesuai status login. |
| Backlog Terkait | RB-PUB-001 |
| Persyaratan Terkait | Public route dan Blade view harus tersedia; tidak ada requirement ID formal. |
| Kasus Uji Terkait | `HomepageTest.php` |
| Bukti Implementasi | `routes/web.php`; `resources/views/welcome.blade.php` |
| Asumsi dan Pertanyaan Terbuka | Tidak ada gap implementasi; copy marketing tetap dapat berubah tanpa mengubah goal. |

### Skenario Sukses Utama

1. User meminta halaman root.
2. HEALO menentukan locale dan status autentikasi.
3. HEALO merender informasi produk serta tautan tindakan yang sesuai.
4. User memilih registrasi, login, atau dashboard bila sudah terautentikasi.

### Alur Alternatif

- A1 — User yang sudah login menggunakan tautan dashboard; HEALO meneruskan ke dashboard yang sesuai role.

### Alur Pengecualian

- E1 — View gagal dirender; framework mengembalikan error server tanpa membuka konfigurasi sensitif pada production.

## UC-AUTH-01 — Registrasi Akun

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-AUTH-01 |
| Nama Use Case | Registrasi Akun |
| Deskripsi dan Tujuan | Mendaftarkan akun pengguna baru dengan identitas dan kredensial yang valid agar dapat mengakses HEALO. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User |
| Aktor Pendukung / Sistem Eksternal | Mail/notification transport untuk verifikasi email, bila dikonfigurasi. |
| Pemangku Kepentingan dan Kepentingannya | User ingin akun aman; security menginginkan email unik dan password kuat. |
| Pemicu | User mengirim form atau request registrasi API. |
| Prasyarat | User belum login; email belum digunakan oleh record aktif. |
| Pascakondisi | User ber-role `user` dibuat; event Registered dipicu; session web atau token API tersedia. |
| Aturan Bisnis | Role default adalah user; password harus dikonfirmasi dan memenuhi aturan Laravel; API membutuhkan `device_name`; endpoint auth dibatasi 10 request/menit. |
| Kebutuhan Data | Nama, email lowercase/valid/unik, password, konfirmasi password; locale/device name pada API. |
| Pertimbangan Otorisasi dan Privasi | Password di-hash dan tidak diserialisasi; token API hanya dikembalikan saat dibuat. |
| Backlog Terkait | RB-AUTH-001 |
| Persyaratan Terkait | Validation rules pada controller/request dan default role pada `User`. |
| Kasus Uji Terkait | `Auth/RegistrationTest.php`; `ApiAuthenticationTest.php` |
| Bukti Implementasi | `RegisteredUserController`; `Api/V1/AuthController`; `RegisterRequest`; `User` |
| Asumsi dan Pertanyaan Terbuka | Keberhasilan pengiriman email tergantung mail transport runtime. |

### Skenario Sukses Utama

1. User mengisi data registrasi.
2. HEALO memvalidasi nama, email, password, dan data channel.
3. HEALO membuat User dengan password ter-hash dan role user.
4. HEALO memicu event Registered.
5. Web membuat session dan mengarah ke dashboard; API membuat Sanctum token dan mengembalikan UserResource.

### Alur Alternatif

- A1 — Locale API tidak diberikan; HEALO memakai `id`.
- A2 — User mendaftar melalui web; `device_name` tidak diperlukan.

### Alur Pengecualian

- E1 — Email duplikat, format invalid, atau password tidak memenuhi aturan; HEALO menolak tanpa membuat akun.
- E2 — Rate limit API terlampaui; request ditolak sementara.

## UC-AUTH-02 — Login

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-AUTH-02 |
| Nama Use Case | Login |
| Deskripsi dan Tujuan | Membuat sesi Web atau token API yang aman setelah kredensial pengguna diverifikasi. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User, Admin |
| Aktor Pendukung / Sistem Eksternal | Sanctum untuk token API. |
| Pemangku Kepentingan dan Kepentingannya | Aktor ingin akses; security ingin kredensial dan rate limit diverifikasi. |
| Pemicu | Aktor mengirim email/password. |
| Prasyarat | Akun ada dan tidak terhapus; aktor belum memiliki session yang digunakan untuk alur login web. |
| Pascakondisi | Web memiliki session baru atau API memiliki token baru; login dicatat pada audit. |
| Aturan Bisnis | Email dinormalisasi lowercase; kredensial harus cocok; API auth dibatasi 10 request/menit; dashboard ditentukan oleh role. |
| Kebutuhan Data | Email, password; `device_name` untuk API. |
| Pertimbangan Otorisasi dan Privasi | Password tidak pernah dicatat; audit menyimpan IP hash, bukan raw IP. |
| Backlog Terkait | RB-AUTH-002 |
| Persyaratan Terkait | Session regeneration, Sanctum abilities berdasarkan role, dan role routing. |
| Kasus Uji Terkait | `Auth/AuthenticationTest.php`; `ApiAuthenticationTest.php`; `AuditLogTest.php`; `RoleAuthorizationTest.php` |
| Bukti Implementasi | `AuthenticatedSessionController`; `Api/V1/AuthController`; login requests; `AuditLogService` |
| Asumsi dan Pertanyaan Terbuka | Account lockout permanen tidak ditemukan; throttling menjadi kontrol percobaan berulang. |

### Skenario Sukses Utama

1. Aktor mengirim kredensial.
2. HEALO memvalidasi format dan memeriksa kredensial.
3. HEALO meregenerasi session web atau membuat token API.
4. HEALO mencatat audit login tanpa menyimpan password/raw IP.
5. User diarahkan ke dashboard user; Admin diarahkan ke dashboard admin, atau API menerima token dan profil.

### Alur Alternatif

- A1 — Aktor menggunakan API; HEALO tidak membuat session browser.
- A2 — Admin membuka `/dashboard`; HEALO mengalihkan ke `/admin`.

### Alur Pengecualian

- E1 — Kredensial salah; HEALO menolak dan tidak membuat session/token.
- E2 — Rate limit terlampaui; percobaan ditunda.

## UC-AUTH-03 — Logout

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-AUTH-03 |
| Nama Use Case | Logout |
| Deskripsi dan Tujuan | Mengakhiri sesi Web atau mencabut token API aktif agar tidak dapat digunakan kembali. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User, Admin |
| Aktor Pendukung / Sistem Eksternal | Sanctum untuk token API. |
| Pemangku Kepentingan dan Kepentingannya | Aktor ingin mencegah penggunaan akses lanjutan; security menginginkan invalidasi yang benar. |
| Pemicu | Aktor memilih logout atau memanggil endpoint logout API. |
| Prasyarat | Aktor terautentikasi pada channel terkait. |
| Pascakondisi | Session web invalid atau current access token dihapus; audit logout tercatat. |
| Aturan Bisnis | API hanya mencabut token yang sedang digunakan; web meregenerasi CSRF token. |
| Kebutuhan Data | Session atau bearer token aktif. |
| Pertimbangan Otorisasi dan Privasi | Endpoint wajib auth; respons tidak mengembalikan token. |
| Backlog Terkait | RB-AUTH-003 |
| Persyaratan Terkait | Auth middleware dan mekanisme logout masing-masing channel. |
| Kasus Uji Terkait | `Auth/AuthenticationTest.php`; `ApiAuthenticationTest.php` |
| Bukti Implementasi | session/API auth controllers; `routes/auth.php`; `routes/api.php` |
| Asumsi dan Pertanyaan Terbuka | Logout API tidak mencabut seluruh token perangkat lain. |

### Skenario Sukses Utama

1. Aktor meminta logout.
2. HEALO mencatat audit logout.
3. Web mengeluarkan user, menginvalidasi session, dan meregenerasi token; API menghapus current access token.
4. HEALO mengembalikan redirect atau pesan sukses.

### Alur Alternatif

- A1 — Aktor memiliki token API lain; token tersebut tetap berlaku.

### Alur Pengecualian

- E1 — Session/token tidak valid; middleware menolak request sebagai unauthenticated.

## UC-AUTH-04 — Verifikasi Email

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-AUTH-04 |
| Nama Use Case | Verifikasi Email |
| Deskripsi dan Tujuan | Memverifikasi kepemilikan alamat email sebelum pengguna mengakses area Web yang mensyaratkan email terverifikasi. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User, Admin |
| Aktor Pendukung / Sistem Eksternal | Mail/notification transport. |
| Pemangku Kepentingan dan Kepentingannya | Aktor ingin akses penuh; security ingin signed link terikat ke akun. |
| Pemicu | Aktor membuka signed URL atau meminta kirim ulang. |
| Prasyarat | Aktor login; URL cocok dengan ID/hash akun untuk proses verifikasi. |
| Pascakondisi | `email_verified_at` terisi atau notifikasi verifikasi dikirim ulang. |
| Aturan Bisnis | URL harus signed; verify/resend dibatasi 6 request/menit. |
| Kebutuhan Data | User ID, hash email, signature, timestamp; alamat email akun. |
| Pertimbangan Otorisasi dan Privasi | Link hanya memverifikasi akun yang sedang login dan tidak membuka email pihak lain. |
| Backlog Terkait | RB-AUTH-004 |
| Persyaratan Terkait | Laravel MustVerifyEmail, signed middleware, dan throttle. |
| Kasus Uji Terkait | `Auth/EmailVerificationTest.php` |
| Bukti Implementasi | `VerifyEmailController`; verification prompt/notification controllers; auth routes |
| Asumsi dan Pertanyaan Terbuka | Delivery email aktual memerlukan konfigurasi mail environment. |

### Skenario Sukses Utama

1. Aktor menerima dan membuka signed URL.
2. HEALO memvalidasi signature, ID, dan hash email.
3. HEALO menandai email terverifikasi dan memicu event verified.
4. HEALO mengarahkan aktor ke area aplikasi.

### Alur Alternatif

- A1 — Aktor belum menerima email; aktor meminta kirim ulang dan HEALO mengirim notification baru.
- A2 — Email sudah terverifikasi; HEALO langsung mengarahkan tanpa mengubah data.

### Alur Pengecualian

- E1 — Signature/hash invalid; HEALO menolak verifikasi.
- E2 — Throttle terlampaui; pengiriman/verifikasi ditunda.

## UC-AUTH-05 — Reset Password

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-AUTH-05 |
| Nama Use Case | Reset Password |
| Deskripsi dan Tujuan | Memulihkan akses akun melalui token reset yang sah dan password baru yang memenuhi aturan keamanan. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User, Admin |
| Aktor Pendukung / Sistem Eksternal | Password broker dan mail transport. |
| Pemangku Kepentingan dan Kepentingannya | Aktor membutuhkan recovery; security ingin respons aman dan token sekali pakai. |
| Pemicu | Aktor meminta link reset lalu mengirim password baru. |
| Prasyarat | Email berformat valid; token reset valid saat digunakan. |
| Pascakondisi | Password ter-hash diperbarui dan token reset tidak dapat digunakan ulang. |
| Aturan Bisnis | Password baru harus memenuhi defaults dan confirmation; broker mengelola token/expiry. |
| Kebutuhan Data | Email, token reset, password baru, confirmation. |
| Pertimbangan Otorisasi dan Privasi | Respons permintaan tidak boleh membeberkan detail akun; password/token tidak dicatat pada audit. |
| Backlog Terkait | RB-AUTH-005 |
| Persyaratan Terkait | Password broker Laravel dan validation rules. |
| Kasus Uji Terkait | `Auth/PasswordResetTest.php` |
| Bukti Implementasi | `PasswordResetLinkController`; `NewPasswordController`; reset views/routes |
| Asumsi dan Pertanyaan Terbuka | Keberhasilan email bergantung pada mail transport. |

### Skenario Sukses Utama

1. Aktor mengirim email pada forgot-password.
2. HEALO meminta password broker membuat dan mengirim link.
3. Aktor membuka link dan mengirim token serta password baru.
4. HEALO memvalidasi token dan password.
5. HEALO memperbarui password hash dan menyelesaikan token reset.

### Alur Alternatif

- A1 — Aktor meminta ulang link; broker membuat alur reset baru sesuai throttling/expiry bawaan.

### Alur Pengecualian

- E1 — Token invalid/kedaluwarsa atau confirmation tidak cocok; password tidak berubah.
- E2 — Mail transport gagal; request tidak menghasilkan delivery yang dapat dipastikan oleh repository.

## UC-AUTH-06 — Konfirmasi dan Ubah Password

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-AUTH-06 |
| Nama Use Case | Konfirmasi dan Ubah Password |
| Deskripsi dan Tujuan | Mengonfirmasi identitas pengguna sebelum tindakan sensitif serta mengganti password secara aman. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User, Admin |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | Aktor ingin mengubah kredensial; security membutuhkan current password dan session auth. |
| Pemicu | Aktor membuka konfirmasi atau mengirim form perubahan password. |
| Prasyarat | Aktor login. |
| Pascakondisi | Status konfirmasi tersimpan pada session atau password baru berlaku. |
| Aturan Bisnis | Current password harus benar; password baru memenuhi defaults dan confirmation. |
| Kebutuhan Data | Current password, password baru, confirmation. |
| Pertimbangan Otorisasi dan Privasi | Password tidak ditampilkan/disimpan sebagai plaintext dan tidak masuk log. |
| Backlog Terkait | RB-AUTH-006 |
| Persyaratan Terkait | `current_password` validation dan password hashing cast. |
| Kasus Uji Terkait | `Auth/PasswordConfirmationTest.php`; `Auth/PasswordUpdateTest.php` |
| Bukti Implementasi | `ConfirmablePasswordController`; `PasswordController`; auth routes/views |
| Asumsi dan Pertanyaan Terbuka | Rotasi/revokasi seluruh token setelah perubahan password tidak ditemukan. |

### Skenario Sukses Utama

1. Aktor mengirim current password untuk konfirmasi/perubahan.
2. HEALO membandingkan dengan password hash akun.
3. Untuk konfirmasi, HEALO menandai session telah dikonfirmasi.
4. Untuk perubahan, HEALO memvalidasi password baru dan menyimpan hash baru.
5. HEALO mengembalikan status berhasil.

### Alur Alternatif

- A1 — Aktor hanya mengonfirmasi password tanpa menggantinya.

### Alur Pengecualian

- E1 — Current password salah atau password baru lemah/tidak cocok; tidak ada perubahan.

## UC-PREF-01 — Mengubah Bahasa Aplikasi

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-PREF-01 |
| Nama Use Case | Mengubah Bahasa Aplikasi |
| Deskripsi dan Tujuan | Menggunakan antarmuka HEALO dalam Bahasa Indonesia atau Inggris sesuai preferensi pengguna. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User, Admin |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | Aktor membutuhkan bahasa pilihan; produk membutuhkan locale yang konsisten. |
| Pemicu | Aktor memilih locale. |
| Prasyarat | Session browser tersedia; login tidak wajib. |
| Pascakondisi | Locale disimpan pada session dan, bila login, pada User. |
| Aturan Bisnis | Hanya `id` dan `en` diterima. |
| Kebutuhan Data | Nilai locale. |
| Pertimbangan Otorisasi dan Privasi | Guest hanya mengubah session sendiri; user login hanya memperbarui preferensinya. |
| Backlog Terkait | RB-PREF-001 |
| Persyaratan Terkait | Validation `Rule::in` dan middleware `SetLocale`. |
| Kasus Uji Terkait | `LocalizationTest.php` |
| Bukti Implementasi | `LocaleController`; `SetLocale`; `lang/id`; `lang/en` |
| Asumsi dan Pertanyaan Terbuka | Kelengkapan seluruh copy bilingual masih memerlukan audit manual. |

### Skenario Sukses Utama

1. Aktor memilih bahasa.
2. HEALO memvalidasi nilai locale.
3. HEALO menyimpan locale pada session.
4. Bila aktor login, HEALO memperbarui locale akun.
5. HEALO kembali ke halaman sebelumnya dengan terjemahan terpilih.

### Alur Alternatif

- A1 — Guest memilih bahasa; hanya session yang berubah.

### Alur Pengecualian

- E1 — Locale tidak didukung; validation error dikembalikan.

## UC-ACC-01 — Melihat dan Memperbarui Profil Akun

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-ACC-01 |
| Nama Use Case | Melihat dan Memperbarui Profil Akun |
| Deskripsi dan Tujuan | Melihat identitas akun sendiri serta memperbarui nama atau email dengan validasi yang sesuai. |
| Cakupan | HEALO Web dan API v1 |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User, Admin |
| Aktor Pendukung / Sistem Eksternal | Sanctum untuk identitas API. |
| Pemangku Kepentingan dan Kepentingannya | Aktor ingin profil akurat; security ingin hanya akun sendiri yang terlihat/berubah. |
| Pemicu | Aktor membuka profil atau mengirim perubahan. |
| Prasyarat | Aktor terautentikasi. |
| Pascakondisi | Profil ditampilkan atau nama/email tersimpan; perubahan email mereset verifikasi. |
| Aturan Bisnis | Email harus valid dan unik; API saat ini menyediakan read-only own profile. |
| Kebutuhan Data | User ID dari auth context, nama, email, locale/role untuk resource yang diizinkan. |
| Pertimbangan Otorisasi dan Privasi | Tidak menerima `user_id` dari client; password/remember token tersembunyi dari serialisasi. |
| Backlog Terkait | RB-AUTH-007; RB-ACC-001 |
| Persyaratan Terkait | Auth middleware, `ProfileUpdateRequest`, dan `UserResource`. |
| Kasus Uji Terkait | `ProfileTest.php`; `ApiAuthenticationTest.php` |
| Bukti Implementasi | `ProfileController`; `ProfileUpdateRequest`; `GET api/v1/profile`; `UserResource` |
| Asumsi dan Pertanyaan Terbuka | Update profil melalui API tidak ditemukan. |

### Skenario Sukses Utama

1. Aktor membuka profil.
2. HEALO mengambil User dari session/token, bukan ID client.
3. HEALO menampilkan/menserialisasi data yang diizinkan.
4. Pada web, aktor mengubah nama/email.
5. HEALO memvalidasi, menyimpan, mereset verifikasi bila email berubah, dan mencatat audit update.

### Alur Alternatif

- A1 — API hanya membaca profil sendiri dan mengembalikan UserResource.
- A2 — Email tidak berubah; status verifikasi dipertahankan.

### Alur Pengecualian

- E1 — Email invalid/duplikat; perubahan ditolak.
- E2 — Token/session invalid; request ditolak sebagai unauthenticated.

## UC-ACC-02 — Menghapus Akun Sendiri

| Elemen | Spesifikasi |
|---|---|
| ID Use Case | UC-ACC-02 |
| Nama Use Case | Menghapus Akun Sendiri |
| Deskripsi dan Tujuan | Menonaktifkan akun sendiri melalui soft delete setelah password saat ini dikonfirmasi. |
| Cakupan | HEALO Web |
| Tingkat | Tujuan pengguna |
| Aktor Utama | User, Admin |
| Aktor Pendukung / Sistem Eksternal | Tidak ada. |
| Pemangku Kepentingan dan Kepentingannya | Aktor membutuhkan kontrol penghapusan; security ingin mencegah penghapusan tidak sah dan mempertahankan audit minimum. |
| Pemicu | Aktor mengirim form penghapusan akun. |
| Prasyarat | Aktor login dan mengetahui current password. |
| Pascakondisi | Audit dibuat, User di-soft-delete, session diinvalidasi, dan aktor kembali ke landing page. |
| Aturan Bisnis | Current password wajib benar; operasi menggunakan `SoftDeletes`; ini bukan workflow ekspor data. |
| Kebutuhan Data | Current password dan User dari session. |
| Pertimbangan Otorisasi dan Privasi | Hanya akun sendiri; password tidak disimpan; audit dibuat sebelum soft delete. |
| Backlog Terkait | RB-ACC-002 |
| Persyaratan Terkait | `current_password` validation, session invalidation, `User::SoftDeletes`. |
| Kasus Uji Terkait | `ProfileTest.php` |
| Bukti Implementasi | `ProfileController::destroy`; profile delete form; `User` model |
| Asumsi dan Pertanyaan Terbuka | Kebijakan purge permanen/cascade retention setelah soft delete belum didokumentasikan dan memerlukan keputusan produk. |

### Skenario Sukses Utama

1. Aktor membuka bagian penghapusan akun.
2. Aktor memasukkan current password dan mengonfirmasi.
3. HEALO memvalidasi password.
4. HEALO mencatat audit `account.deleted`.
5. HEALO logout, melakukan soft delete User, menginvalidasi session, dan meregenerasi CSRF token.
6. HEALO mengarahkan ke landing page.

### Alur Alternatif

- A1 — Aktor membatalkan sebelum submit; tidak ada data berubah.

### Alur Pengecualian

- E1 — Password salah/kosong; penghapusan ditolak dan akun tetap aktif.

