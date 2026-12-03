# Rental Console

Aplikasi web untuk mengelola penyewaan game console. Versi lama berbasis PHP dan MySQL disimpan di folder `legacy/`.

**Author: Ceng Afit Afrizal**

## Isi folder
- `legacy/coding/`: halaman dan proses untuk staf, console, pelanggan, rental, dan laporan.
- `legacy/css/`, `legacy/js/`, `legacy/less/`: file tampilan.
- `legacy/gambar/`: gambar dan ikon.
- `database/schema.sql`: struktur database tanpa data pribadi.
- `database/migrations/`: perubahan untuk database yang sudah ada.
- `SECURITY-NOTES.md`: catatan keamanan dan hal yang masih perlu dibenahi.

## Menjalankan versi lama secara lokal
Butuh PHP 7.4+ dan MySQL/MariaDB, misalnya dari XAMPP.

1. Taruh folder project di web root.
2. Buat database `rentalconsole`, lalu import `database/schema.sql`.
3. Atur koneksi database lewat environment variable: `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
4. Buka http://localhost/rental-console/legacy/.

Kalau memakai database lama, backup dulu sebelum menjalankan migration `database/migrations/2026-11-30-password-hash-column.sql`. Login yang baru memakai `password_verify()`; password MD5 atau plain text harus di-reset dan disimpan ulang dengan `password_hash()`.

## Status
Versi PHP lama ini belum siap untuk produksi. Pemeriksaan session dan hak akses, query, input, output, CSRF, pembatasan percobaan login, cookie session, serta dependency PDF masih perlu ditinjau.

Aplikasi butuh hosting yang mendukung PHP dan MySQL/MariaDB. GitHub Pages hanya untuk website statis.

## Data dan keamanan
Dump database lama tidak disertakan karena berisi data pribadi dan password demo yang lemah. Data yang pernah masuk riwayat Git mungkin masih ada di clone, fork, atau cache. Baca `SECURITY-NOTES.md` untuk detailnya.

Versi Laravel 10 + Bootstrap ada di [folder v2-laravel](v2-laravel/README.md).

**Author: Ceng Afit Afrizal**
