# Rental Console

Aplikasi web administrasi penyewaan game console berbasis PHP dan MySQL. Source aplikasi asli dipertahankan di folder `legacy/` agar struktur historisnya tidak tercampur dengan dokumentasi dan file pendukung.

## Struktur
- `legacy/coding/`: modul PHP untuk petugas, console, pelanggan, transaksi rental, dan laporan.
- `legacy/css/`, `legacy/js/`, `legacy/less/`: aset front-end.
- `legacy/gambar/`: gambar dan ikon.
- `database/schema.sql`: skema database bersih tanpa data personal.
- `database/migrations/`: perubahan skema untuk database yang sudah ada.
- `SECURITY-NOTES.md`: status hardening dan risiko yang masih tersisa.

## Menjalankan secara lokal
Gunakan PHP 7.4+ dengan MySQL/MariaDB (misalnya XAMPP). Letakkan folder project di web root, buat database `rentalconsole`, lalu import `database/schema.sql`.

Atur environment variable PHP/server:
- `DB_HOST`
- `DB_NAME` (default: `rentalconsole`)
- `DB_USER` (default: `rental_app`)
- `DB_PASS`

Akses halaman login di `http://localhost/rental-console/legacy/`.

Jika memakai database lama, backup terlebih dahulu lalu jalankan migration `database/migrations/2026-11-30-password-hash-column.sql`. Login yang diperbarui memakai `password_verify()`; password lama berbasis MD5/plain-text harus di-reset dan disimpan ulang menggunakan `password_hash()`.

## Status deployment
Project ini belum siap produksi. Login sudah diperketat pada endpoint, tetapi setiap halaman dan endpoint mutasi tetap harus memeriksa session dan otorisasi. Audit query SQL, validasi input, output escaping, CSRF, rate limiting, session cookie, dan dependency PDF masih diperlukan.

Aplikasi ini membutuhkan server PHP dan database MySQL/MariaDB. GitHub Pages tidak dapat menjalankan PHP atau menyediakan database backend. Untuk hosting publik, gunakan layanan yang mendukung PHP + MySQL.

## Data dan keamanan
Dump database asli sengaja tidak disertakan pada branch saat ini karena mengandung nama, alamat, nomor telepon, serta kredensial demo yang lemah. Perlu diingat bahwa file yang dihapus masih mungkin tersedia di riwayat Git lama, fork, clone, atau cache; lihat `SECURITY-NOTES.md`.
