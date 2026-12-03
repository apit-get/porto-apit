# Rental Console — Laravel 10 + Bootstrap

Versi Laravel ada di folder ini. Aplikasi PHP native versi sebelumnya tetap tersedia di `../v2/`; source dan cara menjalankannya terpisah.

**Author: Ceng Afit Afrizal**

## Yang dibutuhkan
- PHP 8.1+ dengan PDO MySQL, OpenSSL, Mbstring, Fileinfo, Ctype, XML, Tokenizer, dan cURL.
- Composer 2.
- XAMPP untuk Apache/MariaDB.
- Bootstrap 5.3.3 dimuat dari CDN.
- Schema database dari `../v2/database/schema.sql`.

## Setup di XAMPP
1. Nyalakan MySQL/MariaDB di XAMPP. Buka terminal, masuk ke folder ini, lalu jalankan `composer install`.
2. Salin `.env.example` menjadi `.env`. Sesuaikan `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
3. Di phpMyAdmin, import `../v2/database/schema.sql`. Untuk tarif contoh, import juga `../v2/database/seed_dummy.sql`.
4. Jalankan `php artisan db:seed` untuk membuat data demo. Seeder menyiapkan 200 akun, penyewa, unit, rental, item rental, dan audit log, plus 200 pembayaran. Akun admin demo dan password acak yang kuat ditampilkan di terminal saat akun dibuat.
5. Atur `PRIVATE_UPLOAD_DIR` ke folder di luar web publik, misalnya `C:/rental-private/identity`, lalu buat foldernya.
6. Buat kunci aplikasi dengan `php artisan key:generate`.
7. Jalankan `php artisan serve --host=127.0.0.1 --port=8000`, lalu buka http://127.0.0.1:8000.

Apache tidak perlu dinyalakan untuk perintah `artisan serve`, tapi MySQL/MariaDB dari XAMPP harus aktif. Jangan arahkan DocumentRoot Apache ke folder utama project. Kalau ingin memakai Apache, arahkan VirtualHost ke folder `public/` dan izinkan `.htaccess`.

## Menu aplikasi
Dashboard dengan ringkasan dan grafik, Inventaris, Status Sewa, Penyewa, Transaksi, Tarif (admin), dan Pengguna (admin). Di detail transaksi, staf bisa melihat pembayaran, proses pengembalian, invoice, dan bukti pembayaran.

## File penting
- `routes/web.php`: URL dan akses menu.
- `database/seeders/RentalDemoSeeder.php`: data simulasi untuk development.
- `app/Http/Controllers/`: proses tiap menu.
- `app/Models/`: model data.
- `resources/views/layouts/app.blade.php`: layout dan navigasi Bootstrap.
- `resources/views/`: tampilan halaman; dokumen cetak ada di `print/document.blade.php`.
- `config/`: pengaturan Laravel.
- `.env`: pengaturan lokal; jangan commit file ini.

## Catatan keamanan
- Akun lama bisa dipakai kalau `password_hash`-nya cocok. Akun baru memakai Laravel Hash.
- Foto identitas disimpan di folder privat. Pakai placeholder atau data fiktif untuk development, bukan foto KTP sungguhan.
- Form memakai CSRF. Upload foto dibatasi JPG/PNG maksimal 2 MB. Pembuatan rental mengunci unit dalam transaksi, dan pembayaran dibatasi saldo tersisa.
- Sebelum menyimpan data sungguhan, siapkan HTTPS dan backup, lalu cek ulang hak akses pengguna.

**Author: Ceng Afit Afrizal**
