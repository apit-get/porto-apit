# Rental Console

Aplikasi web sederhana untuk administrasi penyewaan game console.

## Isi project
- PHP: autentikasi, data console, pelanggan, petugas, transaksi rental, dan laporan.
- MySQL: struktur database disiapkan pada `database/schema.sql`.
- Front-end: HTML, CSS, JavaScript, LESS, dan aset gambar.

## Menjalankan secara lokal
Aplikasi ini membutuhkan web server yang mendukung PHP dan MySQL/MariaDB (contoh: XAMPP).

1. Salin folder `rental-console` ke direktori web server (misalnya `htdocs`).
2. Buat database bernama `rentalconsole`.
3. Import `database/schema.sql` melalui phpMyAdmin atau MySQL CLI.
4. Sesuaikan kredensial database pada `coding/koneksi.php` dan konfigurasi koneksi lain yang masih legacy.
5. Akses `http://localhost/rental-console/`.

> Catatan: project ini merupakan aplikasi PHP server-side. GitHub Pages hanya menyajikan file statis dan tidak menjalankan PHP/MySQL. Untuk deployment publik, gunakan hosting yang mendukung PHP + MySQL.

## Status dan batasan
Kode sumber diunggah sebagai arsip project agar dapat ditinjau dan dikembangkan. Ini belum merupakan deployment produksi. Sebelum dipublikasikan, lakukan audit keamanan dan modernisasi kode PHP lama, terutama autentikasi, query SQL, validasi input, penanganan error, dan pengelolaan konfigurasi.

## Data
Dump asli tidak disertakan karena berisi data personal contoh (nama, alamat, nomor telepon) serta akun demo dengan kredensial lemah. `database/schema.sql` hanya memuat struktur tabel tanpa data personal.

## Dependency legacy
Library mPDF lama tidak disertakan dalam upload ini. Fitur laporan PDF yang memanggil `coding/mpdf/mpdf.php` memerlukan instalasi dependency yang kompatibel atau migrasi ke versi mPDF modern.
