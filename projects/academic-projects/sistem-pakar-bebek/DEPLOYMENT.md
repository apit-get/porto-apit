# Deployment Guide — Sistem Pakar Diagnosa Penyakit Bebek

Dokumen ini menyiapkan deployment aplikasi modern ke shared hosting yang mendukung PHP dan MySQL/MariaDB. Aplikasi legacy tidak digunakan untuk deployment.

## 1. Persyaratan hosting

- PHP 8.1 atau lebih baru.
- Ekstensi PHP PDO dan pdo_mysql aktif.
- MySQL 8+ atau MariaDB yang kompatibel dengan schema InnoDB.
- HTTPS aktif dengan sertifikat TLS.
- Akses file manager/FTP dan phpMyAdmin atau akses impor SQL.
- Document root dapat diarahkan ke folder aplikasi modern, atau file modern dapat ditempatkan di dalam document root.

GitHub Pages hanya melayani situs statis; tidak menjalankan PHP atau MySQL. Karena itu, gunakan hosting PHP/MySQL.

## 2. Siapkan database

1. Buat database baru, misalnya `dbbebek_modern`.
2. Buat user database khusus aplikasi.
3. Berikan hak minimum `SELECT` pada database tersebut.
4. Import file `modern/schema.sql` melalui phpMyAdmin atau MySQL client.
5. Pastikan tabel `gejala`, `penyakit`, dan `relasi` tersedia.

**Kredensial:** `admin/admin` di `config.example.php` hanya untuk demo lokal/CI. Jangan gunakan password tersebut pada hosting publik. Buat password acak yang kuat dan unik untuk database hosting. Jangan gunakan akun MySQL root.

## 3. Upload aplikasi

Upload hanya isi folder `modern/` ke direktori aplikasi di hosting. Jangan upload folder `legacy/`, arsip ZIP original, atau file CI test.

File yang diperlukan:
- `index.php`
- `style.css`
- `config.example.php` (referensi saja, bukan konfigurasi aktif)
- `schema.sql` (simpan di luar document root atau hapus setelah import)

Jangan upload `ui-smoke-test.mjs` ke document root.

## 4. Buat konfigurasi produksi

Buat file `config.php` di folder aplikasi. File ini tidak boleh di-commit ke Git.

Contoh:

```php
<?php
declare(strict_types=1);

return [
    'dsn' => 'mysql:host=localhost;dbname=DB_NAME;charset=utf8mb4',
    'username' => 'DB_USER',
    'password' => 'GANTI_DENGAN_PASSWORD_KUAT',
];
```

Ganti host, nama database, username, dan password sesuai detail dari penyedia hosting. Pastikan `config.php` tidak dapat diunduh melalui web. Idealnya simpan di luar document root dan ubah lokasi pemanggilan konfigurasi di `index.php` jika struktur hosting memungkinkan.

## 5. HTTPS dan sesi

- Aktifkan HTTPS sebelum menerima penggunaan publik.
- Aplikasi mengaktifkan atribut cookie `Secure` ketika PHP mendeteksi HTTPS.
- Pastikan reverse proxy/hosting meneruskan status HTTPS dengan benar.
- Jangan menonaktifkan HttpOnly, SameSite, CSRF, atau security headers.

## 6. Verifikasi pasca-deployment

- Halaman utama merespons HTTP 200.
- Daftar gejala tampil lengkap.
- Pilih satu gejala dan kirim form.
- Uji input kosong dan token CSRF tidak valid.
- Periksa log PHP jika koneksi database gagal.
- Pastikan `config.php` tidak dapat diakses publik.
- Pastikan direktori listing dinonaktifkan.
- Pastikan tidak ada file arsip, dump, atau kredensial yang dapat diunduh.

## 7. Batasan dan catatan keamanan

- Jangan deploy source legacy.
- Jangan gunakan `admin/admin` pada hosting publik.
- Berikan user database hak minimum yang diperlukan.
- Data penyakit dan solusi berasal dari basis pengetahuan historis dan belum divalidasi dokter hewan. Aplikasi ini demo akademik, bukan alat diagnosis atau panduan pengobatan.
- CI yang lolos membuktikan skenario otomatis yang tercantum berhasil; bukan jaminan bebas kerentanan atau pengganti pengujian pada hosting tujuan.
