# Deployment Guide — Sistem Pakar Diagnosa Penyakit Bebek

Target deployment: **InfinityFree free hosting + free subdomain**. Aplikasi legacy tidak digunakan untuk deployment.

## 1. Kenapa InfinityFree

Halaman resmi InfinityFree saat diperiksa menyebutkan dukungan PHP 8.4, MySQL 8.0 / MariaDB 11.4, free subdomain, free SSL, dan 5 GB disk space. Ini sesuai kebutuhan aplikasi PHP + PDO MySQL. Fitur dan kebijakan free plan dapat berubah; verifikasi kembali saat membuat akun.

Referensi:
- https://www.infinityfree.com/
- https://forum.infinityfree.com/t/how-to-add-mysql-to-website-and-where-to-put-php-file/70677/2

## 2. Buat akun dan subdomain

1. Buka https://www.infinityfree.com/ lalu pilih pendaftaran free hosting.
2. Buat akun menggunakan email milik sendiri.
3. Buat hosting account dan pilih free subdomain yang tersedia.
4. Aktifkan SSL/HTTPS dari control panel bila tersedia.
5. Simpan alamat website yang diberikan. Jangan kirim password akun ke siapa pun.

## 3. Buat database MySQL

Di hosting control panel:
1. Buka menu **MySQL Databases**.
2. Buat database baru.
3. Catat database hostname, database name, dan database username persis seperti yang ditampilkan panel.
4. Buat/gunakan password database yang kuat dan unik. Jangan gunakan `admin/admin` pada hosting publik.
5. Buka phpMyAdmin dari control panel dan import `modern/schema.sql`.

**Penting:** pada InfinityFree, hostname MySQL bukan `localhost`. Gunakan hostname SQL yang ditampilkan panel. Database hosting juga tidak ditujukan untuk koneksi dari laptop atau aplikasi desktop secara langsung; akses database dilakukan melalui PHP yang berjalan di server atau phpMyAdmin.

## 4. Siapkan konfigurasi produksi

Buat `config.php` di direktori aplikasi modern. Isi menggunakan data yang ditampilkan panel hosting:

```php
<?php
declare(strict_types=1);

return [
    'dsn' => 'mysql:host=SQL_HOST_DARI_PANEL;dbname=DB_NAME_DARI_PANEL;charset=utf8mb4',
    'username' => 'DB_USER_DARI_PANEL',
    'password' => 'PASSWORD_DATABASE',
];
```

Jangan commit `config.php` ke GitHub. Jangan gunakan username/password demo `admin/admin` di hosting publik.

## 5. Upload file aplikasi

Upload isi folder `modern/` ke folder `htdocs` melalui File Manager atau FTP. File yang diperlukan:
- `index.php`
- `style.css`
- `.htaccess`
- `config.php` (dibuat langsung di hosting, jangan diambil dari GitHub)

Jangan upload `schema.sql`, `config.example.php`, `ui-smoke-test.mjs`, file audit, atau folder `legacy/` ke document root. Import schema melalui phpMyAdmin, lalu simpan backup SQL di tempat privat.

InfinityFree menyebutkan folder website berada di `htdocs` dan file dapat diunggah lewat File Manager atau FTP. Batas ukuran file yang disebutkan di dokumentasi dukungan adalah 10 MB per file; file project ini seharusnya jauh di bawah batas tersebut.

## 6. HTTPS dan verifikasi

1. Tunggu subdomain dan SSL aktif.
2. Buka alamat dengan `https://`.
3. Pastikan halaman utama menampilkan daftar gejala.
4. Pilih satu gejala dan jalankan analisis.
5. Uji input kosong dan pastikan pesan validasi tampil.
6. Pastikan `https://DOMAIN/config.php` dan `https://DOMAIN/schema.sql` tidak dapat diakses (harus ditolak).
7. Pastikan tidak ada directory listing.
8. Jika muncul HTTP 500, periksa error log/control panel hosting. Jangan menampilkan detail error database ke pengunjung.

## 7. Batasan free hosting

- Ini shared hosting gratis; resource, performa, kebijakan akun, dan uptime tidak setara layanan produksi berbayar.
- Jangan gunakan untuk data pasien, data sensitif, atau layanan operasional penting.
- Jangan menganggap klaim bandwidth/uptime sebagai jaminan tanpa batas.
- Kredensial hosting dan database harus disimpan privat.
- Basis pengetahuan penyakit/solusi masih historis dan belum divalidasi dokter hewan. Ini demo akademik, bukan alat diagnosis atau panduan pengobatan.

## 8. Checklist sebelum publik

- [ ] Akun InfinityFree dibuat.
- [ ] Free subdomain dipilih.
- [ ] SSL/HTTPS aktif.
- [ ] Database dibuat dan schema di-import.
- [ ] `config.php` dibuat dengan host DB yang benar.
- [ ] File modern di-upload ke `htdocs`.
- [ ] Tes halaman dan analisis berhasil.
- [ ] File konfigurasi dan SQL tidak dapat diakses publik.
