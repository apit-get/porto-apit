# Rental Console V2 — instalasi dan penggunaan

## Prasyarat
- PHP 8.1+ dengan PDO MySQL, Fileinfo, dan session.
- MySQL 8+ atau MariaDB yang mendukung InnoDB dan JSON.

## Langkah
1. Buat database dan import `database/schema.sql`.
2. Untuk tarif contoh development, import `database/seed_dummy.sql` setelah schema. Semua tipe console mendapat tarif Rp5.000 per jam dan Rp60.000 per blok 24 jam; denda contoh Rp5.000/jam dan deposit contoh Rp100.000.
3. Salin `config.example.php` menjadi `config.php`; isi environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Atur `PRIVATE_UPLOAD_DIR` ke folder privat di luar document root, misalnya `C:/rental-private/identity`.
5. Buat akun admin melalui terminal dari folder `v2`: `php bin/create-admin.php "Administrator" admin "Password-Kuat-Minimal-12"`. Ganti contoh password sebelum dipakai.
6. Arahkan document root web server ke folder `v2`; jangan publikasikan folder privat.
7. Template invoice dan struk terpisah dan dapat diedit di `templates/print-document.php`; rute cetak aplikasi memakai template tersebut.

## Catatan
- Seed hanya menambahkan tarif untuk tipe yang belum memiliki tarif aktif. Periksa tarif terlebih dahulu bila database sudah dipakai.
- Jangan commit foto identitas, kredensial, atau dump data penyewa.
- Cetak memakai dialog browser. Layout mendukung A4; ukuran thermal 58/80 mm perlu diuji.
