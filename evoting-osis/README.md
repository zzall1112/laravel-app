# E-Voting OSIS

Aplikasi PHP native dengan PDO dan MySQL/MariaDB.

## Persyaratan server

- PHP 8.1 atau lebih baru. Aplikasi menggunakan fitur bahasa PHP 8.
- Ekstensi PHP `PDO`, `pdo_mysql`, dan `session` aktif.
- Server MySQL/MariaDB aktif dan dapat diakses dari PHP pada perangkat yang sama.
- Koneksi internet saat membuka halaman karena Tailwind CSS dimuat dari CDN.
- Ekstensi PHP `zip` diperlukan bila menggunakan fitur impor/ekspor Excel.

Jika versi PHP atau ekstensi `pdo_mysql` tidak sesuai, aplikasi menampilkan petunjuk konfigurasi sebelum menjalankan halaman.

## Menjalankan di AWebServer (Android)

1. Salin **seluruh folder proyek** ke penyimpanan yang dapat diakses AWebServer. Jangan hanya menyalin folder `public`.
2. Pilih salah satu pengaturan Document Root berikut:
   - **Folder `public`** di dalam proyek. Ini pengaturan yang disarankan dan paling aman.
   - Folder proyek (yang berisi `index.php`, `app`, `config`, dan `public`) juga didukung jika AWebServer menggunakan Apache dan mengizinkan aturan `.htaccess`. Aturan root memblokir akses web langsung ke folder kode dan konfigurasi.
3. Aktifkan PHP 8.1+, `pdo_mysql`, dan session di konfigurasi PHP AWebServer. Mulai ulang server setelah mengubah konfigurasi.
4. Pastikan AWebServer menyediakan MySQL/MariaDB. Jika database server berasal dari aplikasi terpisah, jalankan juga aplikasinya. Web server dan database harus berjalan pada perangkat Android yang sama.
5. Buat database `evoting_osis`, lalu impor `database/evoting_osis.sql` melalui phpMyAdmin atau alat database yang tersedia.
6. Periksa kredensial di `config/database.php`. Nilai awal mengikuti Laragon (`127.0.0.1:3306`, user `root`, password kosong), dan biasanya perlu disesuaikan pada Android.
7. Jalankan AWebServer dan buka alamat lokal beserta port yang ditampilkan aplikasi, misalnya `http://127.0.0.1:8080/`.

Jika fitur unggah foto kandidat digunakan, pastikan AWebServer memiliki izin tulis ke `public/assets/img/kandidat`.

Semua rute aplikasi memakai `index.php?route=...`, jadi routing tidak bergantung pada rewrite URL. URL aset disesuaikan otomatis baik Document Root diarahkan ke root proyek maupun ke `public`. Jika server mengabaikan `.htaccess`, gunakan `public` sebagai Document Root agar file kode dan konfigurasi tidak dapat diakses lewat web.

### Pengaturan database melalui environment

Sebagai alternatif mengubah file konfigurasi, PHP dapat menerima variabel berikut:

| Variabel | Default |
| --- | --- |
| `EVOTING_DB_HOST` | `127.0.0.1` |
| `EVOTING_DB_PORT` | `3306` |
| `EVOTING_DB_NAME` | `evoting_osis` |
| `EVOTING_DB_USER` | `root` |
| `EVOTING_DB_PASSWORD` | kosong |

Jika koneksi database gagal, periksa bahwa layanan MySQL/MariaDB aktif, port benar, database sudah diimpor, dan kredensial cocok. Detail teknis disimpan di error log PHP; jangan tampilkan error mentah ke pengguna.

## Membuka dari perangkat lain

Jika AWebServer mendukung akses LAN, gunakan alamat IP lokal Android dan port server dari perangkat lain pada jaringan Wi-Fi yang sama. Izinkan akses jaringan pada AWebServer. Hindari membuka aplikasi voting ke internet publik tanpa peninjauan keamanan dan konfigurasi HTTPS.
