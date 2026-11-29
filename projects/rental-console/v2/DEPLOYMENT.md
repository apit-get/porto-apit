# Instalasi lokal / server

## Prasyarat
- PHP 8.1+ dengan PDO MySQL, Fileinfo, dan session.
- MySQL 8+ atau MariaDB yang mendukung InnoDB dan JSON.
- HTTPS untuk server yang dapat diakses jaringan publik.

## Langkah
1. Buat database dan import `database/schema.sql`.
2. Salin `config.example.php` menjadi `config.php`; isi kredensial database melalui environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. Atur `PRIVATE_UPLOAD_DIR` ke folder privat di luar document root. Contoh Windows: `C:/rental-private/identity`. Buat folder tersebut dan beri izin tulis hanya kepada akun service PHP.
4. Buat akun admin melalui terminal dari folder `v2`: `php bin/create-admin.php "Administrator" admin "Password-Kuat-Minimal-12"`. Jangan memakai password contoh ini di produksi.
5. Konfigurasikan web server agar document root aplikasi mengarah ke folder `v2` atau arahkan URL ke `v2/index.php`. Jangan publikasikan folder privat.
6. Pastikan HTTPS aktif, backup database dan folder identitas terenkripsi, dan batasi akses server.
7. Buka aplikasi, login, tambahkan tarif, inventaris, penyewa, lalu buat rental uji.

## Catatan operasional
- Foto identitas dibatasi JPG/PNG dan 2 MB; nama file diacak dan hanya admin yang dapat melihat melalui aplikasi.
- Jangan masukkan foto KTP, kredensial, atau dump data penyewa ke Git.
- Prototipe ini belum memiliki fitur hapus/retensi identitas, refund deposit, diskon, pembayaran parsial yang tervalidasi terhadap saldo, atau multi-unit dalam satu transaksi. Implementasikan dan uji sebelum dipakai secara komersial.
- Cetak menggunakan dialog browser. Layout mendukung A4; thermal printer perlu uji ukuran kertas 58/80 mm.
- Lakukan pengujian hak akses, CSRF, upload file, bentrok jadwal, keterlambatan, pembayaran, dan backup/restore sebelum go-live.
