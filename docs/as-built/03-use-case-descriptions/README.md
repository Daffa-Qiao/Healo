# Fase 3 — Spesifikasi Use Case

Dokumen fase ini berisi spesifikasi untuk seluruh **43 use case CONFIRMED** pada katalog Fase 2. Versi ringkas kebutuhan pengguna dan aturan lintas use case tersedia pada [BAB V — Kebutuhan Pengguna dan Use Case](../BAB-V-kebutuhan-pengguna-dan-use-case.md).

Setiap use case ditulis berdasarkan perilaku aktualnya. Dokumen tidak menggunakan prasyarat, pascakondisi, atau alur generik yang disalin ke semua fitur. Registrasi, login, operasi baca, operasi mutasi, proses AI, proses background, dan administrasi masing-masing memiliki pemicu, hasil, serta penanganan kegagalan yang spesifik.

## Daftar dokumen

1. [Publik, autentikasi, dan akun](01-public-auth-account.md) — 10 use case
2. [Dashboard dan catatan kesehatan pribadi](02-health-records.md) — 7 use case
3. [Nutrisi, catatan makan, analisis makanan, dan menu sehat](03-nutrition-food.md) — 9 use case
4. [Healbot dan pemeriksaan gejala](04-health-ai.md) — 5 use case
5. [Insight, goal, dan health plan](05-insights-goals-plan.md) — 8 use case
6. [Notifikasi dan administrasi](06-notifications-admin.md) — 4 use case
7. [Validasi dan rencana Fase 4](validation-and-next-step.md)

## Konvensi

- Cakupan adalah aplikasi HEALO standalone.
- Tingkat seluruh use case adalah **tujuan pengguna**, kecuali subalur teknis yang tetap dijelaskan di dalam use case induk.
- Aktor use case hanya **User** dan **Admin**.
- AI Provider, mail transport, scheduler, queue, Reverb, storage, dan database adalah komponen/sistem pendukung, bukan aktor use case.
- Untuk area privat web, prasyarat umum adalah session terautentikasi dan email terverifikasi. API privat menggunakan Sanctum; route API tidak menambahkan middleware `verified`.
- Data privat selalu dibatasi ke pemilik melalui query dan/atau policy. Role Admin tidak memberi bypass implisit.
- `Persyaratan Terkait` menunjuk aturan implementasi yang dapat dibuktikan. Repository tidak memuat requirement ID formal terpisah.
- Alur web mengembalikan view/redirect dan kesalahan validasi; alur API mengembalikan `JSON Resource`/kode status. Tujuan bisnisnya tetap sama.

## Struktur spesifikasi

- **Deskripsi dan tujuan** menjelaskan hasil bernilai yang ingin dicapai aktor.
- **Prasyarat** hanya memuat keadaan yang harus benar sebelum use case dimulai; autentikasi tidak dicantumkan pada registrasi atau login.
- **Pascakondisi** menyatakan keadaan sistem setelah sukses atau hasil aman yang tetap dijamin ketika proses gagal.
- **Skenario sukses utama** berisi urutan interaksi aktor–sistem pada jalur normal.
- **Alur alternatif** adalah variasi sah yang masih dapat mencapai tujuan atau hasil yang dapat diterima.
- **Alur pengecualian** menjelaskan validasi gagal, akses ditolak, data tidak ditemukan, provider gagal, atau gangguan lain tanpa klaim sukses palsu.
- Istilah teknis yang merupakan nama class, method, route, field, atau status implementasi ditulis menggunakan `code formatting` bila diperlukan.

## Batas medis

Fitur AI memberikan informasi dan estimasi wellness. Implementasi menolak diagnosis pasti, resep, dosis obat, prompt injection, serta output tidak aman. Red flag emergency/self-harm diprioritaskan melalui rule lokal dan kegagalan provider menggunakan fallback aman.

