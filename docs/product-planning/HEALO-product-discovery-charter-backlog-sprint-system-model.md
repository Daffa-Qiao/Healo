# Analisis Produk, Project Charter, Product Backlog, Sprint Planning, dan Model Sistem HEALO

## Identitas dan batas dokumen

Dokumen ini menyajikan jawaban terpadu untuk tahap Product Discovery, Project Charter, penyusunan kebutuhan produk, Product Backlog, perencanaan satu sprint, serta model analisis dan desain sistem. Semua bagian merepresentasikan produk yang sama dan menggunakan ruang lingkup HEALO saat ini:

1. **Personal Health Records**, yang mencakup profil kesehatan, catatan BMI, serta jurnal kesehatan.
2. **Nutrition & Food**, yang mencakup profil nutrisi, pencatatan makanan, ringkasan nutrisi, analisis foto makanan yang wajib ditinjau pengguna, dan katalog menu sehat.

Autentikasi, pengaturan akun, pilihan bahasa, audit, dan dashboard administratif merupakan kapabilitas pendukung. Pengelolaan master data menu sehat termasuk proses bisnis Admin. Diagnosis medis, konsultasi dokter, pemeriksaan gejala, asisten kesehatan generatif, health plan, health goals terpisah, dan notifikasi tidak termasuk dalam ruang lingkup produk.

---

# A. Product Discovery dan Project Charter

## 1. Konteks permasalahan

### 1.1 Latar Belakang

**1. Alasan**

Menjaga kesehatan tidak hanya dilakukan ketika seseorang sedang sakit. Kondisi kesehatan perlu diperhatikan dan dicatat secara rutin, misalnya berat badan, keluhan yang dirasakan, hingga pola makan sehari-hari. Namun, tantangan utama yang dihadapi pengguna adalah tidak adanya tempat yang praktis untuk menyimpan informasi kesehatan pribadi secara terstruktur. Pencatatan yang dilakukan secara terpisah, misalnya di catatan ponsel atau buku harian, membuat riwayat kondisi kesehatan sulit ditelusuri kembali.

Selain itu, pengguna sering kali kesulitan mengetahui apakah berat badan sudah sesuai dengan tinggi badan, memilih makanan yang lebih sehat, serta memperoleh informasi awal ketika mengalami gejala tertentu. Informasi tersebut tersebar di berbagai sumber dan tidak terhubung dengan data kesehatan pengguna sendiri.

**2. Kebutuhan**

1. Pengguna memerlukan tempat penyimpanan informasi kesehatan pribadi, seperti tinggi badan, berat badan, kondisi kesehatan tertentu, alergi, dan tujuan kesehatan, agar tidak perlu memasukkan data dasar berulang kali.
2. Pengguna memerlukan media untuk menghitung dan memantau Body Mass Index (BMI) agar dapat mengetahui perubahan berat badan dari waktu ke waktu.
3. Pengguna memerlukan media pencatatan kondisi kesehatan harian, termasuk keluhan, mood, dan aktivitas kesehatan, agar riwayat kesehatan dapat ditinjau kembali.
4. Pengguna memerlukan informasi dan rekomendasi makanan sehat yang bersumber dari pedoman yang relevan.
5. Pengelola aplikasi (admin) memerlukan sistem yang terstruktur untuk mengelola data pengguna, data makanan, dan konten kesehatan.

**3. Ide**

Ide yang diusulkan adalah pengembangan aplikasi Healo (Heal + Hello), yaitu aplikasi kesehatan pribadi yang berfungsi sebagai teman kesehatan digital. Aplikasi ini ditujukan untuk mempermudah pengguna menyimpan informasi kesehatan, menghitung BMI, membuat jurnal kesehatan, serta mendapatkan rekomendasi makanan sehat, dan pada tahap pengembangan berikutnya dilengkapi bantuan berbasis AI.

### 1.2 Rumusan Masalah

Berdasarkan latar belakang tersebut, rumusan masalah dalam laporan ini adalah sebagai berikut:

1. Bagaimana merancang pengelolaan Health Profile yang terpusat agar pengguna dapat menyimpan informasi kesehatan pribadi tanpa harus memasukkan data berulang?
2. Bagaimana menyediakan perhitungan BMI beserta kategori dan riwayatnya agar pengguna dapat memantau perubahan berat badan dari waktu ke waktu?
3. Bagaimana menyediakan pencatatan kondisi kesehatan harian melalui Health Journal agar pengguna memiliki riwayat kesehatan yang terdokumentasi dengan baik?

### 1.3 Tujuan Produk

Pengembangan aplikasi Healo bertujuan untuk membantu pengguna dalam:

1. menyimpan dan mengelola informasi kesehatan pribadi,
2. menghitung dan memantau BMI, serta
3. mencatat kondisi kesehatan sehari-hari melalui jurnal kesehatan,

sehingga pengguna dapat mengenal, memahami, dan memantau kondisi kesehatannya dengan lebih mudah dan praktis.

## 2. Problem statement

> Individu yang ingin memantau kesehatan umum dan pola makan secara mandiri membutuhkan satu tempat yang privat dan mudah digunakan untuk menyimpan profil kesehatan, BMI, jurnal harian, serta catatan makanan, karena data mereka saat ini tersebar, sulit dirangkum, dan pencatatan nutrisi manual membutuhkan terlalu banyak usaha. Masalah ini penting diselesaikan agar pengguna dapat membangun kebiasaan pencatatan yang konsisten, melihat perubahan berdasarkan data miliknya sendiri, dan mengambil keputusan kebiasaan sehari-hari dengan informasi yang lebih teratur tanpa menganggap aplikasi sebagai alat diagnosis medis.

## 3. Project Charter

### 3.1 Nama proyek, deskripsi produk, dan tujuan

| Elemen | Isi |
|---|---|
| Nama proyek | **HEALO â€” Personal Health Records and Nutrition Tracker** |
| Deskripsi singkat | Aplikasi web privat untuk mencatat profil kesehatan, BMI, jurnal kesehatan, makanan, dan nutrisi; menampilkan ringkasan; membantu input makanan melalui analisis foto yang harus dikonfirmasi pengguna; serta menyediakan katalog menu sehat. |
| Sasaran pengguna | Individu dewasa yang ingin memantau kesehatan umum dan pola makan secara mandiri. |
| Tujuan utama | Menyediakan satu sumber catatan kesehatan pribadi dan nutrisi yang terstruktur, aman, mudah diperbarui, dan dapat ditinjau dari waktu ke waktu. |

Tujuan proyek yang lebih spesifik adalah:

1. Memungkinkan pengguna menyimpan profil kesehatan, riwayat BMI, dan jurnal kesehatan secara terstruktur.
2. Memungkinkan pengguna mengatur target nutrisi, mencatat makanan dan zat gizi, serta melihat ringkasan harian dan mingguan.
3. Mengurangi friksi pencatatan makanan melalui analisis foto dengan tahap pemeriksaan dan koreksi sebelum data menjadi catatan permanen.
4. Menjaga kerahasiaan data melalui autentikasi, owner-based authorization, enkripsi atribut sensitif, dan audit aktivitas yang aman.
5. Membatasi produk pada pencatatan dan pemantauan umum agar tim dapat menghasilkan pengalaman yang fokus, dapat diuji, dan tidak memberi kesan diagnosis medis.

### 3.2 Stakeholder utama

Stakeholder HEALO hanya terdiri dari dua peran berikut. Status login membedakan akses User, tetapi tidak membentuk stakeholder atau peran ketiga.

| Stakeholder | Peran dalam sistem | Kepentingan |
|---|---|---|
| **User** | Mengakses landing page, mendaftar, login, mengelola akun, serta membuat dan melihat data kesehatan/nutrisi miliknya setelah terautentikasi. | Alur sederhana, data akurat, histori mudah dipahami, dan privasi terjaga. |
| **Admin** | Mengelola data master menu sehat agar katalog yang tersedia bagi User akurat dan mutakhir; juga dapat melihat metrik operasional non-sensitif. | Katalog menu terjaga kualitasnya tanpa membuka data kesehatan privat User. |

### 3.3 Ruang lingkup proyek

#### In-scope

| Area | Cakupan |
|---|---|
| Akses pengguna | Registrasi, login, logout, verifikasi email, pengaturan profil akun, dan pilihan bahasa. |
| Personal Health Records | Profil kesehatan, persetujuan penyimpanan data, histori BMI, kategori BMI, jurnal kesehatan, metrik harian, dan entri jurnal terenkripsi. |
| Nutrition & Food | Profil nutrisi, target kalori, preferensi diet, meal dan meal item, makronutrisi, ringkasan harian/mingguan, serta menu sehat. |
| Analisis foto makanan | Unggah privat, estimasi terstruktur, status confidence, koreksi pengguna, konfirmasi ke catatan makanan, pembatalan, dan penghapusan foto kedaluwarsa. |
| Administrasi katalog | Admin menambah, memperbarui, mengaktifkan/menonaktifkan, dan menghapus data master menu sehat. |
| Privasi dan keamanan | Owner scoping, authorization policy, validasi, enkripsi data sensitif, throttling endpoint analisis, dan audit aktivitas yang tidak menyimpan IP mentah. |
| Kanal akses | Antarmuka web responsif dan REST API versi 1 untuk fungsi utama. |

#### Out-of-scope

| Area | Alasan pembatasan |
|---|---|
| Diagnosis, resep, dan keputusan klinis | Membutuhkan validasi klinis, regulasi, dan tanggung jawab medis yang berada di luar tujuan pencatatan umum. |
| Symptom checker dan triase medis | Berisiko disalahartikan sebagai diagnosis dan menambah kompleksitas keselamatan medis. |
| Asisten kesehatan berbasis percakapan | Tidak langsung mendukung tujuan inti pencatatan; kualitas dan keselamatan respons memerlukan proyek tersendiri. |
| Health insight generatif, health goals terpisah, dan health plan | Dikeluarkan agar produk fokus pada data dasar yang reliabel sebelum memberi rekomendasi atau rencana. |
| Notifikasi dan reminder | Menambah kebutuhan delivery, preferensi, quiet hours, dan infrastruktur real-time yang tidak wajib bagi alur inti. |
| Integrasi wearable dan rekam medis fasilitas kesehatan | Membutuhkan kontrak data, interoperabilitas, dan keamanan lintas organisasi. |
| Konsultasi tenaga kesehatan dan pembayaran | Membutuhkan marketplace, jadwal, pembayaran, serta kepatuhan tambahan. |
| Jejaring sosial atau berbagi data publik | Bertentangan dengan prinsip privacy-first pada versi awal. |

Pembatasan tersebut menjaga agar tim memprioritaskan dua masalah utama: pencatatan kesehatan pribadi dan pencatatan nutrisi. Fitur baru hanya layak dipertimbangkan setelah kualitas, kegunaan, serta keamanan kedua alur inti terbukti.

### 3.4 Risiko dan kendala awal

| ID | Risiko/kendala | Dampak potensial | Pendekatan awal |
|---|---|---|---|
| R-01 | Kebocoran atau akses lintas pengguna terhadap data kesehatan. | Hilangnya kepercayaan, pelanggaran privasi, dan dampak reputasi tinggi. | Terapkan owner-based policy pada web/API, enkripsi atribut sensitif, pengujian authorization lintas akun, audit aman, dan prinsip least privilege. |
| R-02 | Estimasi foto makanan tidak akurat. | Nilai kalori/makro salah dan pengguna mengambil kesimpulan yang keliru. | Simpan hasil sebagai draft, tampilkan confidence dan disclaimer, wajibkan review/koreksi, serta jangan membuat meal sebelum konfirmasi. |
| R-03 | Pengguna tidak konsisten mencatat data. | Ringkasan tidak lengkap dan nilai produk menurun. | Kurangi jumlah langkah, sediakan quick action, gunakan form yang jelas, pertahankan histori, dan evaluasi task completion pada uji kegunaan. |
| R-04 | Data profil tidak lengkap atau input tidak masuk akal. | Perhitungan BMI dan target kalori tidak dapat dipercaya. | Gunakan validasi batas aman, pesan kesalahan spesifik, consent eksplisit, serta hentikan kalkulasi bila prasyarat tidak lengkap. |
| R-05 | Ketergantungan pada penyedia analisis eksternal. | Timeout, biaya, gangguan layanan, atau perubahan format respons. | Gunakan interface provider, timeout, rate limit, local fallback, parser terstruktur, dan penghapusan gambar saat proses gagal. |
| R-06 | Kapasitas tim dan waktu sprint terbatas. | Terlalu banyak PBI dimulai tetapi tidak selesai. | Gunakan prioritas berbasis nilai dan risiko, estimasi story point, batasi WIP, serta pilih vertical slice yang dapat diuji end-to-end. |

### 3.5 Kriteria keberhasilan proyek

| ID | Kriteria | Cara evaluasi/target |
|---|---|---|
| SC-01 | Alur inti dapat diselesaikan pengguna. | Sekurang-kurangnya 85% peserta uji dapat memperbarui profil kesehatan, mencatat BMI, membuat jurnal, dan mencatat makanan tanpa bantuan fasilitator. |
| SC-02 | Data privat tidak dapat diakses akun lain. | 100% pengujian authorization web dan API lulus; tidak ada temuan cross-user access berkategori tinggi/kritis. |
| SC-03 | Data sensitif terlindungi saat disimpan. | Field jurnal, kondisi kesehatan, alergi, preferensi makanan, hasil analisis, dan catatan makanan yang ditetapkan sensitif terbukti tidak tersimpan sebagai plaintext. |
| SC-04 | Ringkasan nutrisi konsisten dengan catatan. | Total kalori dan jumlah meal pada ringkasan sama dengan agregasi catatan sumber dalam seluruh skenario uji. |
| SC-05 | Analisis foto tidak langsung menjadi data final. | 100% hasil analisis dibuat sebagai draft dan baru menghasilkan meal setelah pengguna mengonfirmasi. |
| SC-06 | Kualitas teknis memenuhi standar rilis. | Seluruh automated test lulus, tidak ada broken route/view, dan build frontend produksi berhasil. |
| SC-07 | Pengalaman penggunaan dapat diterima. | Nilai System Usability Scale (SUS) minimal 75 pada uji pilot. |
| SC-08 | Scope produk tetap terkendali. | Semua item rilis dapat ditelusuri ke Product Goal; tidak ada fitur diagnosis atau rekomendasi klinis dalam rilis. |

---

# B. Kebutuhan Produk

## 1. Kebutuhan fungsional

| ID | Kebutuhan fungsional | Nilai bagi pengguna |
|---|---|---|
| FR-01 | Sistem menyediakan registrasi, login, logout, dan verifikasi akun. | Data pribadi terikat pada identitas pengguna yang terautentikasi. |
| FR-02 | Pengguna dapat membuat dan memperbarui profil kesehatan dengan consent. | Data dasar tersedia untuk pemantauan dan perhitungan terkait. |
| FR-03 | Pengguna dapat menghitung, menyimpan, melihat histori, dan menghapus catatan BMI. | Pengguna dapat memantau perubahan indikator tinggi/berat dari waktu ke waktu. |
| FR-04 | Pengguna dapat membuat, membaca, memperbarui, dan menghapus jurnal kesehatan beserta entri dan metrik harian. | Kondisi harian dapat didokumentasikan secara runtut dan privat. |
| FR-05 | Pengguna dapat mengatur profil nutrisi, tujuan, aktivitas, preferensi diet, dan target kalori. | Ringkasan nutrisi mempunyai konteks personal yang transparan. |
| FR-06 | Pengguna dapat mengelola meal dan item makanan lengkap dengan porsi, kalori, protein, karbohidrat, dan lemak. | Konsumsi makanan tercatat secara terstruktur. |
| FR-07 | Sistem menghitung ulang total meal serta ringkasan nutrisi harian dan mingguan. | Pengguna memperoleh gambaran konsumsi tanpa perhitungan manual. |
| FR-08 | Pengguna dapat mengunggah foto makanan secara privat untuk memperoleh draft estimasi. | Friksi input makanan berkurang. |
| FR-09 | Pengguna dapat meninjau, mengoreksi, mengonfirmasi, atau membatalkan draft analisis makanan. | Pengguna tetap mengendalikan akurasi data final. |
| FR-10 | Pengguna dapat mencari dan memfilter katalog menu sehat berdasarkan kalori dan preferensi diet. | Pengguna memperoleh referensi makanan yang sesuai konteks dasarnya. |
| FR-11 | Sistem membatasi setiap resource privat berdasarkan pemiliknya pada web dan API. | Kerahasiaan data antar pengguna terjaga. |
| FR-12 | Pengunjung dapat memilih Bahasa Indonesia atau Inggris dari halaman publik tanpa login; jika sudah login, pilihan locale juga disimpan pada akun. | Bahasa antarmuka dapat dipilih sejak pertama kali website dibuka. |
| FR-13 | Admin dapat melihat metrik administratif tanpa mengakses isi data kesehatan privat. | Operasional aplikasi dapat dipantau dengan batas privasi yang jelas. |
| FR-14 | Admin dapat mengelola data master menu sehat, termasuk informasi nutrisi dan status aktif katalog. | Katalog yang ditelusuri User tetap akurat dan mutakhir. |

## 2. User stories dan acceptance criteria

### US-01 â€” Akses akun

> **As a** User yang belum login, **I want** membuat akun dan masuk secara aman, **so that** catatan kesehatan dan nutrisi saya hanya terhubung ke identitas saya.

Acceptance criteria:

1. Given User yang belum login mengisi nama, email unik, password, dan konfirmasi password yang valid, when formulir dikirim, then akun dibuat dan proses verifikasi email dimulai.
2. Given kredensial valid, when pengguna login, then sesi terautentikasi dibuat dan pengguna diarahkan ke dashboard.
3. Given kredensial salah, when pengguna login, then akses ditolak tanpa mengungkap apakah email tertentu terdaftar.
4. Given pengguna telah login, when logout dipilih, then sesi berakhir dan halaman privat tidak dapat diakses tanpa login ulang.

### US-02 â€” Profil kesehatan

> **As a** pengguna terdaftar, **I want** menyimpan profil kesehatan dasar dan persetujuan saya, **so that** data kesehatan saya terdokumentasi dan dapat digunakan untuk fungsi yang relevan.

Acceptance criteria:

1. Pengguna dapat mengisi tinggi, berat, tanggal lahir, gender, tingkat aktivitas, tujuan kesehatan, kondisi kesehatan, dan alergi.
2. Sistem menolak nilai di luar batas valid atau tanggal lahir yang tidak masuk akal dengan pesan pada field terkait.
3. Sistem hanya menyimpan profil pertama setelah pengguna memberi consent eksplisit.
4. Kondisi kesehatan dan alergi tidak tersimpan sebagai plaintext di database.
5. Pengguna hanya dapat melihat dan memperbarui profil miliknya sendiri.

### US-03 â€” Pencatatan BMI

> **As a** pengguna terdaftar, **I want** mencatat BMI dari tinggi dan berat saya, **so that** hasil pengukuran tersimpan dengan benar.

Acceptance criteria:

1. Given tinggi dan berat valid, when pengguna menyimpan pengukuran, then sistem menghitung BMI, membulatkan hasil, menentukan kategori, dan menyimpan waktu pengukuran.
2. Sistem menolak tinggi/berat nol, negatif, tidak realistis, atau tanggal pengukuran masa depan.
3. Catatan BMI selalu terikat pada pengguna yang sedang login.
4. Sistem menampilkan nilai dan kategori BMI setelah catatan berhasil disimpan.
5. Tampilan menjelaskan bahwa BMI adalah indikator umum dan bukan diagnosis medis.

### US-04 â€” Jurnal kesehatan

> **As a** pengguna terdaftar, **I want** mencatat kondisi dan metrik kesehatan harian, **so that** saya mempunyai riwayat pribadi yang dapat ditinjau kembali.

Acceptance criteria:

1. Pengguna dapat membuat jurnal bertanggal dengan judul, mood, berat, tekanan darah, tidur, air, olahraga, serta entri teks yang relevan.
2. Sistem menolak jurnal tanpa konten bermakna dan nilai metrik di luar batas valid.
3. Pengguna dapat melihat, mengubah, dan menghapus jurnal serta entri miliknya.
4. Isi entri jurnal tersimpan terenkripsi dan tidak dapat dibaca sebagai plaintext di database.
5. Akses terhadap jurnal atau entri milik pengguna lain menghasilkan penolakan yang sesuai.

### US-05 â€” Profil dan target nutrisi

> **As a** pengguna terdaftar, **I want** mengatur tujuan, aktivitas, preferensi diet, dan target kalori, **so that** ringkasan nutrisi sesuai dengan konteks saya.

Acceptance criteria:

1. Pengguna dapat memilih tujuan nutrisi, tingkat aktivitas, preferensi diet, dan preferensi makanan.
2. Jika profil kesehatan lengkap, sistem dapat menghitung target kalori menggunakan data profil dan menampilkan sumber target tersebut.
3. Jika profil kesehatan belum lengkap, sistem menjelaskan data apa yang harus dilengkapi dan tidak menghasilkan target otomatis yang menyesatkan.
4. Pengguna dapat memasukkan target manual hanya dalam batas aman yang ditentukan sistem.
5. Preferensi makanan tersimpan terenkripsi dan hanya dapat diakses pemiliknya.

### US-06 â€” Catatan makanan

> **As a** pengguna terdaftar, **I want** mencatat waktu makan dan item yang saya konsumsi, **so that** saya mempunyai histori konsumsi yang terstruktur.

Acceptance criteria:

1. Pengguna dapat membuat meal dengan tanggal, tipe makan, catatan opsional, dan satu atau lebih item makanan.
2. Setiap item dapat memuat nama makanan, porsi, satuan, kalori, protein, karbohidrat, dan lemak.
3. Sistem menolak angka negatif, porsi nol, dan nilai yang melebihi batas validasi.
4. Total kalori meal dihitung ulang ketika item dibuat, diubah, atau dihapus.
5. Pengguna dapat mengubah atau menghapus meal dan item miliknya, tetapi tidak dapat mengakses data pengguna lain.

### US-07 â€” Ringkasan nutrisi

> **As a** pengguna terdaftar, **I want** melihat total konsumsi harian dan tren mingguan, **so that** saya dapat membandingkan catatan makanan dengan target saya.

Acceptance criteria:

1. Dashboard menampilkan target kalori, kalori terkonsumsi, sisa atau kelebihan, dan jumlah meal pada hari terpilih.
2. Nilai ringkasan sama dengan agregasi meal milik pengguna pada tanggal yang sama.
3. Ringkasan mingguan menampilkan data per hari dan rata-rata berdasarkan catatan yang tersedia.
4. Perubahan meal memicu pembaruan ringkasan terkait.
5. Bila target belum diatur atau data belum cukup, sistem menampilkan empty state yang jelas tanpa membuat nilai palsu.

### US-08 â€” Mengisi kalori makanan dari foto

> **As a** pengguna terdaftar, **I want** mengisi kalori makanan dengan bantuan foto, **so that** pencatatan nutrisi membutuhkan lebih sedikit input manual.

Acceptance criteria:

1. Pengisian kalori melalui foto selalu menjalankan use case **Mengunggah Foto Makanan**.
2. Sistem hanya menerima tipe dan ukuran gambar yang diizinkan serta membatasi frekuensi permintaan analisis.
3. Foto disimpan pada storage privat; hasil analisis menjadi draft berisi makanan, porsi, kalori, makronutrisi, provider, dan confidence.
4. Draft tidak membuat Meal atau MealItem sebelum use case konfirmasi dijalankan.
5. Jika provider gagal, sistem menampilkan pesan aman, tidak membuat meal, dan menghapus gambar lokal yang tidak lagi dibutuhkan.

### US-09 â€” Mengonfirmasi kalori makanan

> **As a** pengguna terdaftar, **I want** memeriksa dan mengonfirmasi kalori hasil analisis, **so that** catatan makanan final tetap berada di bawah kendali saya.

Acceptance criteria:

1. Setelah meninjau draft hasil analisis, pengguna dapat memilih untuk mengonfirmasi melalui UC-10 atau membatalkan. UC-10 hanya dijalankan jika pengguna memilih konfirmasi.
2. Pengguna dapat mengubah nama makanan, porsi, satuan, kalori, protein, karbohidrat, dan lemak pada draft.
3. Sistem menandai confidence rendah secara jelas dan selalu menampilkan bahwa nilai merupakan estimasi.
4. Ketika draft valid dikonfirmasi, sistem membuat satu meal beserta itemnya dalam satu transaksi dan menandai sumber item sebagai estimasi AI.
5. Draft yang sudah dikonfirmasi atau dibatalkan tidak dapat dikonfirmasi kembali.
6. Setelah konfirmasi atau pembatalan, foto privat dihapus sesuai kebijakan retensi.

### US-10 â€” Menu sehat

> **As a** pengguna terdaftar, **I want** mencari contoh menu berdasarkan kalori dan preferensi diet, **so that** saya memperoleh referensi makanan yang lebih relevan.

Acceptance criteria:

1. Pengguna dapat mencari nama menu dan memfilter rentang kalori, tipe makan, serta preferensi diet.
2. Hanya menu aktif yang ditampilkan.
3. Setiap menu menampilkan komposisi kalori/makro, bahan, cara persiapan, sumber, dan atribusi jika tersedia.
4. Sistem menampilkan bahwa menu merupakan contoh umum, bukan rekomendasi medis personal.
5. Ketika tidak ada hasil, sistem menampilkan empty state dan mempertahankan filter yang dipilih.

### US-11 â€” Privasi dan kepemilikan data

> **As a** pengguna terdaftar, **I want** hanya saya yang dapat mengakses catatan kesehatan dan nutrisi saya, **so that** saya dapat menggunakan HEALO tanpa kehilangan kendali atas data pribadi.

Acceptance criteria:

1. Seluruh route web privat mewajibkan autentikasi dan, bila ditentukan, verifikasi email.
2. Seluruh endpoint API privat mewajibkan token autentikasi.
3. Permintaan terhadap resource milik pengguna lain menghasilkan 403 atau 404 sesuai kebijakan tanpa membocorkan isi resource.
4. Peran Admin tidak memberikan bypass untuk membaca health profile, jurnal, meal, atau hasil analisis User.
5. Audit autentikasi tidak menyimpan alamat IP mentah dan tidak memasukkan isi data kesehatan sensitif ke metadata.

### US-12 â€” Akun dan bahasa

> **As a** pengguna, **I want** memperbarui informasi akun dan memilih bahasa antarmuka, **so that** aplikasi sesuai dengan identitas dan preferensi penggunaan saya.

Acceptance criteria:

1. Pengguna dapat memperbarui nama dan email dengan validasi keunikan email.
2. Perubahan email mengikuti aturan verifikasi ulang yang ditetapkan.
3. Pengguna dapat mengganti password setelah memberikan password saat ini yang benar.
4. Pengguna dapat memilih Bahasa Indonesia atau Inggris dari halaman publik tanpa login; bagi pengguna yang login, pilihan juga diperbarui pada akun.
5. Pengguna dapat menghapus akun setelah konfirmasi password yang benar.

### US-13 â€” Data master menu sehat

> **As a** Admin, **I want** mengelola katalog menu sehat, **so that** User memperoleh informasi menu dan nutrisi yang akurat serta mutakhir.

Acceptance criteria:

1. Admin yang terautentikasi dan berwenang dapat menambah serta memperbarui nama, slug, tipe makan, preferensi diet, kalori, makronutrisi, bahan, persiapan, sumber, atribusi, dan status aktif menu.
2. Slug harus unik; kategori dan nilai nutrisi harus lolos validasi.
3. Admin dapat mengaktifkan atau menonaktifkan menu; menu nonaktif tidak tampil dalam katalog User.
4. Penghapusan menu mengikuti aturan referensi dan retensi; bila penghapusan tidak aman, Admin dapat menonaktifkannya.
5. User hanya dapat menelusuri menu aktif; proses Admin tidak memberi akses ke data kesehatan privat User.

## 3. Product Backlog

### 3.1 Dasar prioritas

Prioritas backlog menggunakan tiga tingkat: **High** untuk kebutuhan inti, keamanan, atau prasyarat utama; **Medium** untuk penyempurnaan alur produk; dan **Low** untuk fitur pendukung yang dapat dikerjakan setelah alur inti stabil. Urutan backlog juga mempertimbangkan nilai pengguna, risiko, dan dependensi:

1. Item keamanan dan data inti dengan prioritas **High** didahulukan untuk membentuk vertical slice yang aman.
2. Item yang menurunkan risiko privasi dan integritas data didahulukan walaupun tidak selalu terlihat langsung oleh pengguna.
3. Personal Health Records dibangun sebelum kalkulasi target nutrisi karena beberapa data profil menjadi input perhitungan.
4. Pencatatan meal manual didahulukan sebelum analisis foto karena hasil analisis pada akhirnya harus dikonversi menjadi meal dan item.
5. Fitur convenience dan katalog dikerjakan setelah alur pencatatan inti stabil.

### 3.2 Backlog terurut

| Urutan | ID | Product Backlog Item | Prioritas | Estimasi | Dependensi |
|---:|---|---|---|---:|---|
| 1 | PB-01 | US-01 â€” Registrasi, verifikasi, login, dan logout | High | 5 SP | â€” |
| 2 | PB-02 | US-11 â€” Owner-based authorization, enkripsi, dan audit aman | High | 5 SP | PB-01 |
| 3 | PB-03 | US-02 â€” Membuat dan memperbarui profil kesehatan dengan consent | High | 8 SP | PB-01, PB-02 |
| 4 | PB-04 | US-03 â€” Kalkulasi dan histori BMI | High | 5 SP | PB-01, PB-02 |
| 5 | PB-05 | US-04 â€” CRUD jurnal dan entri kesehatan terenkripsi | High | 8 SP | PB-01, PB-02 |
| 6 | PB-06 | US-05 â€” Profil nutrisi dan target kalori | High | 8 SP | PB-03 |
| 7 | PB-07 | US-06 â€” CRUD meal dan meal item | High | 8 SP | PB-01, PB-02 |
| 8 | PB-08 | US-07 â€” Ringkasan nutrisi harian dan mingguan | High | 5 SP | PB-06, PB-07 |
| 9 | PB-09 | Dashboard gabungan dua modul | Medium | 5 SP | PB-03â€“PB-08 |
| 10 | PB-10 | US-08 â€” Upload privat dan draft analisis foto makanan | Medium | 8 SP | PB-07, PB-02 |
| 11 | PB-11 | US-09 â€” Review, koreksi, konfirmasi, dan pembatalan draft | Medium | 5 SP | PB-10, PB-07 |
| 12 | PB-12 | US-10 â€” Pencarian dan filter menu sehat | Low | 5 SP | PB-06 |
| 13 | PB-13 | US-12 â€” Pengaturan akun dan bahasa | Medium | 5 SP | PB-01 |
| 14 | PB-14 | REST API v1 untuk fungsi utama | Medium | 8 SP | PB-02â€“PB-12 |
| 15 | PB-15 | Dashboard administratif berbatas privasi | Low | 3 SP | PB-01, PB-02 |
| 16 | PB-16 | Hardening, accessibility, localization, dan production build | High | 5 SP | Seluruh PBI rilis |
| 17 | PB-17 | US-13 â€” CRUD dan aktivasi data master menu sehat | Medium | 5 SP | PB-12, PB-02 |

## 4. Product Goal

> **Product Goal:** HEALO memungkinkan pengguna membangun catatan kesehatan pribadi dan nutrisi yang privat, terstruktur, serta mudah ditinjau dengan menyelesaikan alur profil kesehatan, BMI, jurnal, meal, dan ringkasan nutrisi secara end-to-end, sementara setiap data tetap berada di bawah kepemilikan pengguna dan hasil analisis makanan tidak menjadi data final tanpa konfirmasi.

Hubungan Product Goal dengan tujuan proyek dan backlog adalah sebagai berikut:

- PB-01 dan PB-02 menyediakan identitas serta batas kepemilikan data.
- PB-03 sampai PB-05 membentuk kemampuan Personal Health Records.
- PB-06 sampai PB-08 membentuk dasar Nutrition & Food.
- PB-09 membantu pengguna melihat kedua area dalam satu titik masuk.
- PB-10 dan PB-11 mengurangi friksi input tanpa mengorbankan kontrol pengguna.
- PB-12 sampai PB-16 melengkapi kegunaan, akses kanal, operasional, dan kualitas rilis; PB-17 menyediakan pengelolaan katalog bagi Admin.

---

# C. Perencanaan Satu Sprint

## 1. Asumsi sprint dan Sprint Goal

Perencanaan menggunakan asumsi sprint dua minggu, tim beranggotakan dua software engineer, satu UI/UX engineer, dan satu QA engineer. Setelah mengurangi waktu rapat, review, dan risiko pekerjaan tak terduga, kapasitas yang disepakati adalah sekitar **31 story point**.

> **Sprint Goal:** Pada akhir sprint, pengguna terverifikasi dapat membuat profil kesehatan, mencatat BMI, dan menulis jurnal kesehatan secara privat melalui satu alur Personal Health Records yang dapat diuji end-to-end.

Nilai yang dihasilkan adalah fondasi catatan kesehatan pribadi yang langsung dapat digunakan. Sprint ini juga mengurangi risiko terbesar lebih awal: autentikasi, kepemilikan resource, validasi, dan enkripsi data sensitif.

## 2. Product Backlog Items yang dipilih

| PBI | SP | Alasan pemilihan |
|---|---:|---|
| PB-01 â€” Akses akun | 5 | Prasyarat seluruh data owner-scoped dan alur privat. |
| PB-02 â€” Privasi, authorization, enkripsi, audit | 5 | Risiko tertinggi dan harus dibangun bersama domain, bukan ditambahkan belakangan. |
| PB-03 â€” Profil kesehatan | 8 | Menyediakan data dasar dan consent; menjadi dependensi target nutrisi pada sprint berikutnya. |
| PB-04 â€” BMI | 5 | Vertical slice relatif kecil yang memberi nilai historis langsung dan menggunakan data profil. |
| PB-05 â€” Jurnal kesehatan | 8 | Melengkapi Sprint Goal dengan pencatatan kondisi harian yang merupakan kebutuhan inti. |
| **Total** | **31** | Sesuai kapasitas dan mempunyai satu hasil terpadu yang dapat didemonstrasikan. |

Item Nutrition & Food belum dipilih karena bergantung pada fondasi identitas, privacy policy, dan sebagian data profil. Memasukkannya sekaligus akan melebihi kapasitas serta meningkatkan risiko banyak pekerjaan setengah selesai.

## 3. Sprint Backlog

| Task ID | Sumber | Rincian task | Penanggung jawab utama | Estimasi |
|---|---|---|---|---:|
| T-01 | PB-01 | Membuat skema User, role, locale, soft delete, dan factory data uji. | Backend | 4 jam |
| T-02 | PB-01 | Implementasi registrasi, login, logout, verifikasi email, dan throttling login. | Backend | 8 jam |
| T-03 | PB-01 | Membuat halaman autentikasi responsif dan pesan validasi. | UI/UX | 6 jam |
| T-04 | PB-01 | Menulis feature test seluruh alur autentikasi. | QA + Backend | 5 jam |
| T-05 | PB-02 | Menetapkan matriks resource-owner dan authorization policy. | Backend | 5 jam |
| T-06 | PB-02 | Menerapkan middleware auth/verified serta scoping query web/API. | Backend | 6 jam |
| T-07 | PB-02 | Menerapkan enkripsi field sensitif dan audit login tanpa IP mentah. | Backend | 6 jam |
| T-08 | PB-02 | Menulis negative test untuk akses lintas pengguna dan pemeriksaan plaintext. | QA | 7 jam |
| T-09 | PB-03 | Membuat migration, model, enum, relasi, dan factory HealthProfile. | Backend | 5 jam |
| T-10 | PB-03 | Membuat validasi profil, consent, serta service create/update. | Backend | 7 jam |
| T-11 | PB-03 | Membuat halaman profil kesehatan dan state data belum lengkap. | UI/UX | 8 jam |
| T-12 | PB-03 | Membuat endpoint API serta test profile owner-scoped. | Backend + QA | 6 jam |
| T-13 | PB-04 | Mengimplementasikan BmiCalculator dan klasifikasi kategori. | Backend | 4 jam |
| T-14 | PB-04 | Membuat penyimpanan, histori, hapus BMI, dan policy. | Backend | 6 jam |
| T-15 | PB-04 | Membuat UI kalkulator, histori, disclaimer, dan empty state. | UI/UX | 6 jam |
| T-16 | PB-04 | Menulis unit test kalkulator dan feature/API test BMI. | QA + Backend | 6 jam |
| T-17 | PB-05 | Membuat model HealthJournal dan HealthJournalEntry beserta soft delete dan enkripsi. | Backend | 6 jam |
| T-18 | PB-05 | Membuat service CRUD jurnal/entri dan validasi metrik harian. | Backend | 8 jam |
| T-19 | PB-05 | Membuat daftar, form, detail, edit, dan dashboard jurnal responsif. | UI/UX | 10 jam |
| T-20 | PB-05 | Menulis CRUD, authorization, encryption-at-rest, dan API test jurnal. | QA + Backend | 8 jam |
| T-21 | Semua PBI | Code review, perbaikan lint, pengecekan route/view, dan regression test. | Seluruh tim | 8 jam |
| T-22 | Semua PBI | Uji acceptance bersama Admin sebagai wakil stakeholder dan demonstrasi Sprint Goal. | QA + Admin | 4 jam |

Setiap task mempunyai sumber PBI yang jelas. Task teknis tidak berdiri sendiri; misalnya T-13 sampai T-16 bersama-sama menghasilkan perilaku yang dijanjikan PB-04, sedangkan T-05 sampai T-08 memastikan seluruh PBI domain memenuhi US-11.

## 4. Pemenuhan acceptance criteria dan kualitas

Tim memastikan hasil memenuhi acceptance criteria melalui langkah berikut:

1. Acceptance criteria diubah menjadi skenario Given-When-Then sebelum implementasi dimulai.
2. Developer membuat unit atau feature test untuk happy path, validasi, dan authorization path.
3. Pull request ditinjau minimal satu anggota tim lain dengan fokus pada scope, keamanan data, dan keterbacaan.
4. QA menguji web dan API menggunakan dua akun berbeda untuk memastikan owner scoping.
5. Admin menjalankan acceptance test pada staging sebagai wakil stakeholder operasional dan menerima atau mengembalikan PBI berdasarkan bukti.
6. Sprint review mendemonstrasikan vertical slice, bukan hanya komponen teknis terpisah.

### Definition of Done

Sebuah PBI dinyatakan Done apabila seluruh kriteria berikut terpenuhi:

1. Seluruh acceptance criteria PBI telah diuji dan diterima Admin sebagai wakil stakeholder.
2. Kode telah melalui review dan tidak mempunyai komentar blocking.
3. Unit, feature, API, serta authorization test yang relevan tersedia dan seluruh suite lulus.
4. Validasi server-side, error state, dan empty state telah diterapkan.
5. Resource privat telah menerapkan autentikasi, owner scoping, dan policy tanpa admin bypass.
6. Data sensitif yang ditetapkan telah terbukti terenkripsi saat disimpan.
7. Tampilan responsif, dapat digunakan dengan keyboard untuk fungsi utama, dan mempunyai label yang dapat dipahami.
8. Bahasa Indonesia dan Inggris tersedia untuk teks yang termasuk dalam PBI.
9. Route, migration, seeder/factory, dan dokumentasi teknis terkait konsisten.
10. Tidak ada error pada lint/formatting, kompilasi Blade, dan production asset build.

---

# D. Model Analisis dan Desain Sistem

## 1. Aktor dan hubungan dengan fungsi

HEALO memiliki dua aktor sistem, yaitu User dan Admin. User yang belum login tetap merupakan User dalam status belum terautentikasi; pendaftaran dan login tidak menciptakan aktor atau stakeholder tambahan. Layanan analisis makanan dipanggil oleh sistem melalui interface provider dan merupakan integrasi teknis, bukan aktor/stakeholder.

| Aktor | Jenis | Hubungan dengan sistem |
|---|---|---|
| **User** | Aktor utama | Melihat landing page, mendaftar, login, lalu mengelola Personal Health Records, Nutrition & Food, dan pengaturan akun miliknya. |
| **Admin** | Aktor bisnis | Melakukan autentikasi, mengelola data master menu sehat, dan melihat metrik operasional non-sensitif. |

Use case memodelkan proses yang memberi hasil bagi aktor. Pilihan bahasa merupakan preferensi antarmuka dan tidak dimodelkan sebagai use case. Melihat dashboard metrik juga merupakan fungsi pendukung; proses bisnis Admin yang dimodelkan adalah pengelolaan data master menu sehat.

## 2. Use Case Diagram

Source diagram PlantUML tersedia pada [healo-use-case.puml](diagrams/healo-use-case.puml).

![Use Case Diagram HEALO](diagrams/rendered/healo-use-case-diagram.png)

Ellipse **Mengunggah Foto Makanan** adalah bagian wajib dari UC-09, bukan use case mandiri. Setelah meninjau draft, User dapat memilih konfirmasi melalui UC-10 atau membatalkan; pembatalan menghapus draft dan foto tanpa membuat `Meal` maupun `MealItem`.

## 3. Use Case Description

Dokumen ini memiliki **13 use case utama bernomor (UC-01â€“UC-13)**. Setiap use case memiliki tujuan, prasyarat, pemicu, alur utama, alur alternatif, dan kondisi akhir. Label diagram menggunakan nama use case tanpa awalan nomor. UC-09 menyertakan (`include`) proses wajib **Mengunggah Foto Makanan**. Konfirmasi hasil (UC-10) memperluas UC-09 secara opsional (`extend`) setelah draft ditinjau. User juga dapat membatalkan; pembatalan tidak membuat `Meal`/`MealItem` dan menghapus draft serta foto. Upload merupakan bagian UC-09 dan tidak diberi nomor mandiri. UC-13 memodelkan pengelolaan data master menu sehat oleh Admin. Preferensi bahasa dan tampilan dashboard metrik tidak dimodelkan sebagai use case bisnis.

### UC-01 â€” Mendaftar akun

| Elemen | Deskripsi |
|---|---|
| Tujuan | Membuat identitas pengguna agar catatan privat dapat dipisahkan berdasarkan pemilik. |
| Aktor | User (belum login). |
| Precondition | User belum login dan mempunyai email yang dapat digunakan. |
| Trigger | User memilih tombol **Daftar**. |
| Postcondition sukses | Akun tersimpan, proses verifikasi email tersedia, dan aktivitas registrasi tercatat secara aman. |
| Postcondition gagal | Tidak ada akun baru yang dibuat. |

Main success scenario:

1. Sistem menampilkan formulir nama, email, password, dan konfirmasi password.
2. User mengisi data dan mengirim formulir.
3. Sistem memvalidasi kelengkapan, format email, keunikan email, dan kekuatan/konfirmasi password.
4. Sistem menyimpan password dalam bentuk hash dan membuat akun berperan user.
5. Sistem mengirim atau menyiapkan proses verifikasi email.
6. Sistem membuat sesi sesuai kebijakan dan mengarahkan pengguna ke halaman verifikasi atau dashboard.

Alternative/exception flow:

- A1. Email telah terdaftar: sistem menolak permintaan dan menampilkan pesan validasi tanpa membuat akun ganda.
- A2. Password dan konfirmasi tidak sama: sistem menandai field terkait.
- A3. Batas request terlampaui: sistem menunda permintaan dan menampilkan respons rate limit.
- A4. Pengiriman email gagal: akun tetap mengikuti status verifikasi yang konsisten dan kegagalan dicatat tanpa mengekspos detail internal.

### UC-02 â€” Melakukan login

| Elemen | Deskripsi |
|---|---|
| Tujuan | Mengautentikasi pengguna sebelum mengakses fungsi privat. |
| Aktor | User atau Admin. |
| Precondition | Akun aktif telah tersedia. |
| Trigger | User atau Admin mengirim email dan password melalui halaman login. |
| Postcondition sukses | Sesi terautentikasi aktif dan pengguna diarahkan berdasarkan perannya. |
| Postcondition gagal | Sesi tidak dibuat dan resource privat tetap tidak dapat diakses. |

Main success scenario:

1. Sistem menampilkan formulir login.
2. User atau Admin memasukkan email dan password.
3. Sistem memvalidasi format input dan memeriksa kredensial.
4. Sistem meregenerasi sesi untuk mencegah session fixation.
5. Sistem mencatat peristiwa login tanpa IP mentah.
6. User diarahkan ke dashboard pengguna; admin diarahkan ke dashboard admin.

Alternative/exception flow:

- A1. Kredensial salah: sistem menolak login dengan pesan umum.
- A2. Terlalu banyak percobaan: sistem menerapkan throttle.
- A3. Email belum terverifikasi: pengguna dapat login sesuai kebijakan tetapi akses fitur ber-middleware verified diarahkan ke verifikasi.
- A4. Akun telah dihapus: autentikasi ditolak.

### UC-03 â€” Mengelola profil kesehatan

| Elemen | Deskripsi |
|---|---|
| Tujuan | Menyimpan data kesehatan dasar secara privat untuk mendukung pemantauan dan kalkulasi terkait. |
| Aktor | User. |
| Precondition | Pengguna telah login dan email terverifikasi. |
| Trigger | Pengguna membuka menu **Profil Kesehatan**. |
| Postcondition sukses | Profil kesehatan milik pengguna dibuat atau diperbarui dengan data valid. |
| Postcondition gagal | Data lama tetap utuh dan input invalid ditampilkan kepada pengguna. |

Main success scenario:

1. Sistem mengambil profil milik pengguna aktif.
2. Sistem menampilkan nilai yang tersedia dan field yang dapat diperbarui.
3. Pengguna mengisi tinggi, berat, tanggal lahir, gender, aktivitas, tujuan, kondisi kesehatan, dan alergi.
4. Untuk profil baru, pengguna memberikan consent eksplisit.
5. Sistem memvalidasi batas nilai dan enum.
6. Sistem mengenkripsi field sensitif lalu menyimpan profil.
7. Sistem menampilkan status berhasil.

Alternative/exception flow:

- A1. Consent profil baru tidak diberikan: sistem tidak menyimpan profil.
- A2. Nilai tidak realistis atau tanggal tidak valid: sistem menolak field tersebut.
- A3. Pengguna mencoba mengirim `user_id` lain: sistem mengabaikan parameter dan selalu menggunakan user terautentikasi.
- A4. Penyimpanan gagal: transaksi dibatalkan dan sistem menampilkan pesan aman.

### UC-04 â€” Mencatat BMI

| Elemen | Deskripsi |
|---|---|
| Tujuan | Menghitung dan menyimpan satu catatan BMI milik pengguna. |
| Aktor | User. |
| Precondition | Pengguna telah login dan terverifikasi. |
| Trigger | Pengguna membuka form pencatatan BMI. |
| Postcondition sukses | Catatan BMI beserta kategori dan waktu pengukuran tersimpan. |
| Postcondition gagal | Catatan BMI tidak dibuat. |

Main success scenario:

1. Sistem menampilkan form tinggi, berat, dan waktu pengukuran.
2. Pengguna memasukkan satu pengukuran yang valid.
3. Sistem menghitung `berat / (tinggi dalam meter)^2`.
4. Sistem membulatkan hasil dan menentukan kategori BMI.
5. Sistem menyimpan catatan dengan relasi ke pengguna aktif.
6. Sistem menampilkan nilai, kategori, dan disclaimer non-diagnosis.

Alternative/exception flow:

- A1. Tinggi/berat nol, negatif, atau di luar batas: sistem menolak input.
- A2. Waktu pengukuran berada di masa depan: sistem menolak input.
- A3. Profil kesehatan belum ada: sistem tetap mengizinkan pengguna mengisi tinggi dan berat pada form UC-04.
- A4. Pengguna mencoba mengirim `user_id` lain: sistem mengabaikan parameter dan memakai user terautentikasi.

### UC-05 â€” Mengelola jurnal kesehatan

| Elemen | Deskripsi |
|---|---|
| Tujuan | Mencatat kondisi, perasaan, dan metrik kesehatan harian dalam histori privat. |
| Aktor | User. |
| Precondition | Pengguna telah login dan terverifikasi. |
| Trigger | Pengguna memilih tambah jurnal atau membuka jurnal yang sudah ada. |
| Postcondition sukses | Jurnal dan entri terkait dibuat, diperbarui, atau dihapus sesuai tindakan. |
| Postcondition gagal | Tidak ada perubahan parsial pada jurnal atau entri. |

Main success scenario:

1. Sistem menampilkan daftar jurnal milik pengguna.
2. Pengguna memilih membuat jurnal baru.
3. Pengguna mengisi tanggal, judul, mood, metrik harian, dan konten jurnal.
4. Sistem memvalidasi tanggal, metrik, serta keberadaan konten bermakna.
5. Sistem membuat jurnal dan entri terkait, mengenkripsi isi entri, dan mempertahankan urutan entri.
6. Sistem menampilkan halaman detail dan data dashboard jurnal.
7. Pengguna dapat membuka kembali jurnal untuk mengubah atau menghapusnya.

Alternative/exception flow:

- A1. Seluruh konten kosong: sistem menolak penyimpanan.
- A2. Tekanan darah, tidur, air, berat, atau olahraga di luar batas: sistem menampilkan error field.
- A3. Entri gagal disimpan: transaksi mencegah jurnal berada dalam keadaan setengah jadi.
- A4. Jurnal dihapus: soft delete diterapkan sesuai desain.
- A5. Resource bukan milik pengguna: akses ditolak tanpa menampilkan isi.

### UC-06 â€” Mengatur profil nutrisi

| Elemen | Deskripsi |
|---|---|
| Tujuan | Menetapkan konteks nutrisi dan target kalori pengguna. |
| Aktor | User. |
| Precondition | Pengguna telah login; profil kesehatan diperlukan untuk kalkulasi otomatis. |
| Trigger | Pengguna membuka **Profil Nutrisi**. |
| Postcondition sukses | Profil nutrisi dan target valid tersimpan untuk pengguna. |
| Postcondition gagal | Profil lama tidak berubah. |

Main success scenario:

1. Sistem mengambil profil nutrisi dan profil kesehatan pengguna.
2. Sistem menampilkan tujuan nutrisi, aktivitas, preferensi diet, preferensi makanan, dan opsi target.
3. Pengguna memilih kalkulasi otomatis atau memasukkan target manual.
4. Untuk kalkulasi otomatis, sistem memastikan data kesehatan yang diperlukan lengkap.
5. Sistem menghitung kebutuhan menggunakan rumus yang ditetapkan, faktor aktivitas, dan penyesuaian tujuan dalam batas aman.
6. Sistem mengenkripsi preferensi makanan dan menyimpan sumber target.
7. Sistem menampilkan target dan disclaimer estimasi umum.

Alternative/exception flow:

- A1. Profil kesehatan tidak lengkap: kalkulasi otomatis dihentikan dan field yang dibutuhkan ditampilkan.
- A2. Target manual di luar batas: sistem menolak input.
- A3. Enum tujuan/aktivitas/preferensi tidak dikenal: validasi gagal.
- A4. Pengguna mengganti sumber target: sistem memperbarui target dan timestamp kalkulasi secara konsisten.

### UC-07 â€” Mengelola catatan makanan

| Elemen | Deskripsi |
|---|---|
| Tujuan | Menyimpan meal dan rincian item makanan untuk membentuk histori konsumsi. |
| Aktor | User. |
| Precondition | Pengguna telah login dan terverifikasi. |
| Trigger | Pengguna memilih tambah, edit, lihat, atau hapus meal/item. |
| Postcondition sukses | Meal, item, total kalori, dan ringkasan terkait berada dalam keadaan konsisten. |
| Postcondition gagal | Tidak ada perubahan parsial dan total lama tetap valid. |

Main success scenario:

1. Sistem menampilkan histori meal milik pengguna dengan filter tanggal/tipe.
2. Pengguna membuat meal dengan tanggal, tipe, dan catatan opsional.
3. Pengguna menambahkan item berisi nama, porsi, satuan, kalori, dan makronutrisi.
4. Sistem memvalidasi nilai setiap item.
5. Sistem menyimpan item dengan sumber inputnya.
6. Sistem menghitung ulang `total_calories` meal dari seluruh item.
7. Sistem memperbarui ringkasan nutrisi tanggal terkait.
8. Pengguna dapat mengubah atau menghapus meal/item miliknya.

Alternative/exception flow:

- A1. Nilai porsi atau nutrisi negatif/tidak realistis: item ditolak.
- A2. Meal dibuat tanpa item: meal dapat berada dalam empty state dan mengarahkan pengguna menambah item sesuai aturan produk.
- A3. Item diubah/dihapus: sistem menghitung ulang total dan summary.
- A4. Resource dimiliki akun lain: policy menolak tindakan.
- A5. Operasi database gagal: transaksi di-rollback.

### UC-08 â€” Melihat ringkasan nutrisi

| Elemen | Deskripsi |
|---|---|
| Tujuan | Menyajikan agregasi konsumsi harian dan mingguan berdasarkan meal pengguna. |
| Aktor | User. |
| Precondition | Pengguna telah login; meal dan profil nutrisi dapat tersedia atau belum tersedia. |
| Trigger | Pengguna membuka dashboard nutrisi atau endpoint summary. |
| Postcondition sukses | Ringkasan terkini ditampilkan tanpa mengubah catatan sumber. |
| Postcondition gagal | Sistem menampilkan error/empty state tanpa membuat data ringkasan palsu. |

Main success scenario:

1. Sistem menentukan pengguna dan tanggal/periode yang diminta.
2. Sistem mengambil target kalori dari profil nutrisi.
3. Sistem mengambil meal pengguna pada periode tersebut.
4. Sistem menjumlahkan kalori dan menghitung jumlah meal, sisa/kelebihan, rata-rata, tertinggi, dan terendah sesuai kebutuhan tampilan.
5. Sistem menyimpan atau memperbarui `NutritionDailySummary` untuk tanggal terkait.
6. Sistem menampilkan ringkasan, grafik mingguan, dan daftar meal hari ini.

Alternative/exception flow:

- A1. Target belum diatur: sistem menampilkan konsumsi aktual dan ajakan melengkapi profil, tanpa persentase target yang menyesatkan.
- A2. Belum ada meal: nilai konsumsi ditampilkan nol dengan empty state.
- A3. Data hanya tersedia satu hari: grafik/tren yang memerlukan beberapa hari diganti penjelasan data belum cukup.
- A4. Parameter periode tidak valid: request ditolak dengan validation error.

### UC-09 â€” Mengisi kalori makanan

| Elemen | Deskripsi |
|---|---|
| Tujuan | Mengisi kalori makanan dengan hasil analisis foto dan menyimpan catatan setelah dikonfirmasi. |
| Aktor | User. |
| Precondition | User login/terverifikasi dan profil nutrisi dapat diakses. |
| Trigger | Pengguna memilih **Isi kalori dari foto** saat membuat catatan makanan. |
| Postcondition sukses | Draft analisis tersedia untuk ditinjau. Meal dan MealItem hanya tersimpan jika User memilih konfirmasi melalui UC-10. |
| Postcondition gagal | Tidak ada Meal/MealItem baru; foto dan draft ditangani sesuai kebijakan retensi. |

Main success scenario:

1. Pengguna memulai pengisian kalori dari foto; UC-09 selalu menyertakan proses **Mengunggah Foto Makanan**.
2. Setelah foto valid dan tersimpan privat, sistem membuat `FoodAnalysis` berstatus processing beserta waktu kedaluwarsa.
3. Sistem mengirim foto ke `FoodAnalysisProviderInterface` dengan data minimum.
4. Sistem menerima nama makanan, porsi, kalori, makronutrisi, confidence, dan identitas provider.
5. Sistem memvalidasi dan mengenkripsi hasil, lalu menampilkan draft kalori.
6. Pengguna meninjau draft lalu memilih konfirmasi melalui UC-10 atau membatalkan pengisian.
7. Jika pengguna memilih konfirmasi, UC-10 memungkinkan pengguna mengoreksi dan menyimpan hasil; setelah berhasil, sistem memperbarui ringkasan nutrisi dan menampilkan catatan Meal. Jika pengguna membatalkan, sistem menghapus draft dan foto tanpa membuat Meal maupun MealItem.

**Use case include â€” Mengunggah Foto Makanan:** sistem memvalidasi tipe, ukuran, dan integritas foto; menyimpannya di storage privat; lalu meneruskan foto ke layanan analisis. Foto tidak mempunyai URL publik.

#### Deskripsi use case include â€” Mengunggah Foto Makanan

| Elemen | Deskripsi |
|---|---|
| Tujuan | Menerima foto makanan secara privat sebagai masukan untuk analisis pada UC-09. |
| Aktor | User, melalui UC-09. |
| Precondition | UC-09 sedang berjalan dan pengguna telah memilih foto makanan. |
| Trigger | UC-09 memanggil use case include ini. |
| Postcondition sukses | Foto tervalidasi, tersimpan pada storage privat, dan referensinya tersedia bagi proses analisis UC-09. |
| Postcondition gagal | Foto tidak diteruskan ke provider dan tidak menghasilkan draft analisis. |

Main success scenario:

1. Pengguna memilih atau mengambil foto makanan.
2. Sistem memeriksa format, ukuran, dan integritas file.
3. Sistem menyimpan foto pada storage privat yang terkait dengan pengguna aktif.
4. Sistem mengembalikan referensi foto privat kepada UC-09 untuk diproses.

Alternative/exception flow:

- A1. File tidak didukung, terlalu besar, atau rusak: sistem menolak upload dan menampilkan pesan validasi.
- A2. Penyimpanan gagal: sistem tidak memulai analisis dan menampilkan pesan aman.
- A3. Batas upload tercapai: sistem menolak permintaan sementara.

Alur alternatif untuk keseluruhan UC-09:

- A1. Rate limit tercapai: request ditolak sementara sebelum analisis dimulai.
- A2. Provider timeout atau mengembalikan format invalid: status gagal dicatat, foto privat dibersihkan sesuai kebijakan, dan pesan aman ditampilkan.
- A3. Provider eksternal tidak dikonfigurasi: implementasi demo lokal digunakan sesuai konfigurasi.
- A4. Pengguna membatalkan pengisian setelah meninjau draft: sistem tidak membuat Meal/MealItem dan menghapus foto serta draft. UC-10 hanya dijalankan jika User memilih konfirmasi.
- A5. Draft melewati masa retensi: scheduled cleanup menghapus file privat.

### UC-10 â€” Mengonfirmasi hasil

| Elemen | Deskripsi |
|---|---|
| Tujuan | Mengonfirmasi draft kalori dari UC-09 dan menyimpan meal serta item makanan final. |
| Aktor | User. |
| Precondition | UC-09 menghasilkan draft milik pengguna dengan status review. |
| Trigger | Setelah meninjau draft UC-09, pengguna memilih **Konfirmasi dan simpan**. Pilihan ini opsional; jika User membatalkan, UC-10 tidak dijalankan. |
| Postcondition sukses | Meal dan item dibuat atomik, analisis berstatus confirmed, dan foto dihapus. |
| Postcondition gagal | Meal tidak dibuat sebagian dan draft tetap dapat diperbaiki jika statusnya masih review. |

Main success scenario:

1. Sistem memeriksa ownership dan memastikan draft berstatus review.
2. Sistem menyajikan nama makanan, porsi, kalori, confidence, dan makronutrisi untuk diperiksa pengguna.
3. Pengguna mengoreksi data bila perlu dan memilih **Konfirmasi dan simpan**.
4. Sistem memvalidasi seluruh nilai final yang dikirim.
5. Dalam satu transaksi, sistem membuat Meal dan seluruh MealItem dengan sumber AI estimate.
6. Sistem menghitung total meal, memperbarui ringkasan nutrisi, dan mengubah status analisis menjadi confirmed.
7. Sistem menghapus foto privat dan mengarahkan pengguna ke detail meal.

Alternative/exception flow:

- A1. Draft bukan milik pengguna: akses ditolak.
- A2. Draft sudah confirmed/failed atau telah dibatalkan: konfirmasi ditolak.
- A3. Nilai hasil koreksi tidak valid: sistem menampilkan error tanpa membuat meal.
- A4. Pembuatan salah satu item gagal: seluruh transaksi di-rollback.
- A5. Penghapusan file gagal: sistem mencatat kegagalan cleanup tanpa mengekspos path privat.

### UC-11 — Mengelola akun

| Elemen | Deskripsi |
|---|---|
| Tujuan | Mengelola identitas dan keamanan akun pengguna. |
| Aktor | User yang telah login. |
| Precondition | Pengguna telah login. |
| Trigger | Pengguna membuka **Pengaturan Akun**. |
| Postcondition sukses | Perubahan tersimpan, atau akun dihapus dan sesi pengguna diakhiri sesuai permintaan. |
| Postcondition gagal | Data sebelumnya tetap utuh dan tidak ada perubahan parsial. |

Main success scenario:

1. Sistem menampilkan nama, email, dan tindakan pengaturan akun yang tersedia.
2. Pengguna memperbarui nama/email, mengubah password, atau meminta penghapusan akun.
3. Sistem memvalidasi perubahan dan meminta password saat ini untuk perubahan sensitif.
4. Sistem menyimpan perubahan akun, memverifikasi ulang email bila perlu, dan mengakhiri sesi bila akun dihapus.

Alternative/exception flow:

- A1. Email sudah digunakan atau format perubahan tidak valid: sistem menampilkan kesalahan validasi dan mempertahankan data sebelumnya.
- A2. Password saat ini salah: tindakan sensitif ditolak.
- A3. Pengguna membatalkan penghapusan: akun dan sesi tetap aktif.
- A4. Penghapusan akun gagal: sistem membatalkan perubahan parsial dan memberi pesan aman.

### UC-12 â€” Menelusuri menu sehat

| Elemen | Deskripsi |
|---|---|
| Tujuan | Menyediakan contoh menu yang dapat dicari dan difilter. |
| Aktor | User. |
| Precondition | Pengguna login/terverifikasi dan data katalog aktif tersedia. |
| Trigger | Pengguna membuka menu **Menu Sehat** atau mengubah filter. |
| Postcondition sukses | Daftar menu aktif yang sesuai filter ditampilkan. |
| Postcondition gagal | Empty state ditampilkan tanpa mengubah profil atau catatan meal. |

Main success scenario:

1. Sistem menampilkan filter pencarian, tipe makan, preferensi diet, dan rentang kalori.
2. Pengguna memasukkan satu atau lebih filter.
3. Sistem memvalidasi rentang filter dan mencari `HealthyMenu` aktif.
4. Sistem menampilkan nama, nutrisi, bahan, persiapan, sumber, dan disclaimer setiap menu.
5. Jika profil nutrisi tersedia, sistem dapat menandai menu yang sesuai preferensi tanpa menyatakan rekomendasi medis.

Alternative/exception flow:

- A1. Kalori minimum lebih besar dari maksimum: validasi meminta pengguna memperbaiki rentang.
- A2. Tidak ada hasil: empty state ditampilkan dan filter tetap dipertahankan.
- A3. Profil nutrisi belum ada: katalog tetap dapat ditelusuri tanpa label personalisasi.

### UC-13 â€” Mengelola master data menu sehat

| Elemen | Deskripsi |
|---|---|
| Tujuan | Menjaga data katalog menu sehat agar informasi yang ditampilkan kepada User akurat dan mutakhir. |
| Aktor | Admin. |
| Precondition | Admin telah login dan memiliki otorisasi pengelolaan katalog. |
| Trigger | Admin memilih menu **Master Data Menu Sehat** dari area administrasi. |
| Postcondition sukses | Data menu tersimpan atau status aktifnya diperbarui; katalog User menampilkan versi aktif terbaru. |
| Postcondition gagal | Data sebelumnya tetap utuh dan perubahan tidak tersimpan sebagian. |

Main success scenario:

1. Sistem menampilkan daftar master menu beserta nama, slug, tipe makan, preferensi diet, nilai nutrisi, sumber, dan status aktif.
2. Admin memilih untuk menambah menu baru atau memilih menu untuk diperbarui, dinonaktifkan, diaktifkan kembali, atau dihapus.
3. Untuk menu baru, Admin mengisi nama, slug, tipe makan, preferensi diet, kalori, makronutrisi, bahan, cara persiapan, sumber, atribusi, dan status.
4. Sistem memvalidasi field wajib, keunikan slug, format kategori, nilai nutrisi non-negatif, serta kelengkapan sumber.
5. Sistem menyimpan perubahan. Penonaktifan mempertahankan rekam master tetapi mengeluarkannya dari katalog yang dapat ditelusuri User.
6. Sistem menampilkan konfirmasi dan daftar terbaru kepada Admin.

Alternative/exception flow:

- A1. Slug sudah digunakan: sistem menolak penyimpanan dan meminta slug yang unik.
- A2. Nilai nutrisi atau kategori tidak valid: sistem menandai field terkait tanpa mengubah data tersimpan.
- A3. Admin tidak memiliki otorisasi: sistem menolak akses dan mencatat percobaan sesuai kebijakan audit.
- A4. Menu sedang dirujuk oleh proses atau kebijakan retensi melarang penghapusan: sistem meminta Admin menonaktifkan menu sebagai gantinya.
- A5. Penyimpanan gagal: perubahan dibatalkan seluruhnya dan sistem menampilkan pesan aman.

## 4. Class Diagram

PlantUML source untuk model data dan controller tersedia pada [healo-class-diagram.puml](diagrams/healo-class-diagram.puml). Diagram gabungan ini mengikuti kolom migration, method model/relasi, dan action controller yang tersedia.

![Class Diagram HEALO](diagrams/rendered/healo-class-diagram.png)

Diagram menggabungkan personal health records dan nutrition/food dalam satu tata letak. `User` dan `HealthyMenu` memuat atribut database serta method model; bagian bawah mencantumkan action controller yang tersedia. `HealthyMenu` dibuat lebih tinggi agar seluruh atribut dan method `casts()` terbaca. `HealthyMenuController` saat ini hanya menyediakan `index()`; proses CRUD Admin pada UC-13 memerlukan controller/action pengelolaan yang belum tersedia di implementasi.

### Penjelasan struktur dan multiplicity

1. Satu `User` dapat mempunyai paling banyak satu `HealthProfile` dan satu `NutritionProfile`, karena masing-masing merepresentasikan konfigurasi aktif pengguna.
2. Satu `User` dapat mempunyai banyak `BmiRecord`, `HealthJournal`, `Meal`, `NutritionDailySummary`, dan `FoodAnalysis` karena semua objek tersebut membentuk histori.
3. Satu `HealthJournal` memiliki nol atau banyak `HealthJournalEntry`; entry tidak bermakna tanpa journal induknya, sehingga digunakan relasi composition.
4. Satu `Meal` memiliki nol atau banyak `MealItem`; total meal diturunkan dari item yang dimilikinya.
5. `HealthyMenu` merupakan katalog sistem dan tidak dimiliki satu user. Kesesuaiannya dapat dihitung terhadap `NutritionProfile` tanpa membuat relasi kepemilikan.
6. `AuditLog` dapat berelasi dengan `User` sebagai actor, tetapi metadata dibatasi agar tidak menduplikasi isi data kesehatan sensitif.

### Tanggung jawab service penting

| Service | Tanggung jawab |
|---|---|
| `BmiCalculator` | Menghitung dan mengklasifikasikan BMI secara deterministik. |
| `HealthJournalService` | Mengorkestrasi CRUD journal/entry serta konsistensi data. |
| `CalorieTargetService` | Menghitung target kalori dari profil dan tujuan dalam batas yang ditetapkan. |
| `MealService` | Membuat meal/item dan menghitung ulang total. |
| `NutritionSummaryService` | Mengagregasi meal menjadi ringkasan harian/mingguan. |
| `FoodAnalysisService` | Menangani siklus hidup upload, analisis, konfirmasi, pembatalan, transaksi, dan cleanup. |
| `FoodAnalysisProviderInterface` | Memisahkan domain HEALO dari implementasi provider eksternal atau demo lokal. |

## 5. Traceability kebutuhan, use case, dan class

| User Story | Kebutuhan | Use Case | Class/service utama | PBI |
|---|---|---|---|---|
| US-01 Akses akun | FR-01 | UC-01, UC-02 | `User`, auth controller/middleware, `AuditLog` | PB-01 |
| US-02 Profil kesehatan | FR-02 | UC-03 | `User`, `HealthProfile`, HealthProfile service/policy | PB-03 |
| US-03 Pencatatan BMI | FR-03 | UC-04 | `BmiRecord`, `BmiCalculator`, BmiRecord service/policy | PB-04 |
| US-04 Jurnal kesehatan | FR-04 | UC-05 | `HealthJournal`, `HealthJournalEntry`, `HealthJournalService` | PB-05 |
| US-05 Profil nutrisi | FR-05 | UC-06 | `NutritionProfile`, `HealthProfile`, `CalorieTargetService` | PB-06 |
| US-06 Catatan makanan | FR-06 | UC-07 | `Meal`, `MealItem`, `MealService` | PB-07 |
| US-07 Ringkasan nutrisi | FR-07 | UC-08 | `NutritionDailySummary`, `Meal`, `NutritionSummaryService` | PB-08 |
| US-08 Isi kalori dari foto | FR-08 | UC-09, include unggah foto | `FoodAnalysis`, `FoodAnalysisService`, `FoodAnalysisProviderInterface` | PB-10 |
| US-09 Konfirmasi analisis | FR-09 | UC-10 | `FoodAnalysis`, `Meal`, `MealItem`, `FoodAnalysisService` | PB-11 |
| US-10 Menu sehat | FR-10 | UC-12 | `HealthyMenu`, `NutritionProfile`, `HealthyMenuService` | PB-12 |
| US-11 Privasi data | FR-11 | Seluruh UC privat, terutama UC-03â€“UC-12 | `User`, seluruh policy, encrypted casts, `AuditLog` | PB-02 |
| US-12 Akun dan preferensi antarmuka | FR-12 | UC-11 untuk akun; bahasa bukan use case bisnis | `User`, Profile controller, Locale controller | PB-13 |
| Dashboard administratif pendukung | FR-13 | — (fungsi pendukung, bukan use case bisnis) | `User`, `AuditLog`, Admin Dashboard controller | PB-15 |
| US-13 Master data menu sehat | FR-14 | UC-13 | `HealthyMenu`, controller administrasi katalog (perlu disediakan), `AuditLog` | PB-17 |

### Contoh keterkaitan konkret

#### Contoh 1 â€” BMI

US-03 meminta pengguna menghitung dan mencatat satu hasil BMI. Kebutuhan tersebut dimodelkan sebagai UC-04. Pada class diagram, `BmiCalculator` bertanggung jawab atas rumus dan kategori, sedangkan `BmiRecord` menyimpan hasil serta waktu pengukuran dan mempunyai relasi banyak-ke-satu dengan `User`.

#### Contoh 2 â€” Analisis foto makanan

UC-09 mengisi kalori makanan dan menyertakan upload foto wajib; setelah meninjau draft, User dapat memilih UC-10 untuk konfirmasi atau membatalkan. Jika dibatalkan, draft/foto dihapus tanpa membuat `Meal` atau `MealItem`. `FoodAnalysisService` menghasilkan draft review melalui `FoodAnalysisProviderInterface`; hanya UC-10 yang dipilih User yang memanggil `FoodAnalysisService.confirm()` untuk membuat `Meal` dan `MealItem` dalam satu transaksi.

#### Contoh 3 â€” Privasi jurnal

US-11 mensyaratkan data hanya dapat diakses pemilik. UC-05 selalu dimulai dari pengguna terautentikasi dan mempunyai exception flow untuk resource asing. Pada class diagram, `HealthJournal` dimiliki satu `User`, `HealthJournalEntry` merupakan composition dari journal, dan isi entry menggunakan encrypted text. Policy dan test authorization melengkapi struktur tersebut pada lapisan aplikasi.

#### Contoh 4 â€” Ringkasan nutrisi

US-07 meminta ringkasan yang sesuai data sumber. UC-08 mengambil `Meal` dan `MealItem` milik pengguna, kemudian `NutritionSummaryService` menyimpan hasil agregasi dalam `NutritionDailySummary`. Perubahan pada meal memicu kalkulasi ulang sehingga ringkasan tidak menjadi data yang terpisah dari sumbernya.

## 6. Pemeriksaan konsistensi model

Model dinilai konsisten dengan batas produk karena:

1. User story yang merepresentasikan proses bisnis mempunyai use case dan class/service pendukung; dashboard admin tetap dicatat sebagai fungsi pendukung.
2. Tidak ada use case diagnosis, symptom checker, asisten percakapan, health plan, health insights generatif, atau notifikasi.
3. Relasi class membatasi data historis berdasarkan `User` dan tidak memberi relasi akses privat kepada admin.
4. Analisis foto memakai integrasi teknis melalui interface provider; integrasi tersebut bukan aktor atau stakeholder HEALO.
5. Product Backlog mengurutkan fondasi autentikasi/privasi sebelum domain yang bergantung padanya.
6. Sprint Goal memilih subset backlog yang tetap menghasilkan vertical slice lengkap dan dapat diterima pengguna.

---

# E. Ringkasan jawaban

HEALO berangkat dari masalah data kesehatan dan pola makan yang tersebar serta sulit dirangkum. Solusi dibatasi pada dua modul inti: Personal Health Records serta Nutrition & Food. Sistem memiliki dua aktor, User dan Admin; integrasi teknis penyedia analisis bukan aktor. Product Goal diterjemahkan menjadi 13 user stories, 17 backlog items terurut, satu Sprint Goal dengan kapasitas 31 story point, dan 13 use case utama bernomor. Diagram menggunakan `include` untuk upload foto wajib sebagai bagian UC-09 dan `extend` untuk konfirmasi opsional setelah review; jalur batal tidak membuat Meal maupun MealItem. Pilihan bahasa dan dashboard metrik tetap menjadi fungsi pendukung, sementara pengelolaan master data menu sehat dimodelkan sebagai proses bisnis Admin.


