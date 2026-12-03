# Rental Console — Laravel 10 + Bootstrap

Versi Laravel dipisahkan dari aplikasi PHP native yang ada di `../v2/`. Keduanya memakai database Rental Console yang sama, tetapi source dan alur deploy tetap terpisah.

## Kebutuhan

- PHP 8.1+ dengan ekstensi PDO MySQL, OpenSSL, Mbstring, Fileinfo, Ctype, XML, Tokenizer, dan cURL.
- Composer 2.
- XAMPP untuk Apache/MariaDB; Bootstrap 5.3.3 dimuat dari CDN.
- Schema `../v2/database/schema.sql` yang sudah diimpor.

## Menyiapkan di XAMPP

1. Nyalakan MySQL/MariaDB dari XAMPP. Buka terminal XAMPP, pindah ke folder ini, lalu jalankan `composer install`.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
3. Di phpMyAdmin, import `../v2/database/schema.sql`. Untuk tarif contoh, import juga `../v2/database/seed_dummy.sql`.
4. Isi seed demo dengan `php artisan db:seed` (atau `php artisan db:seed --class="Database\\Seeders\\RentalDemoSeeder"`). Seeder membuat masing-masing 200 akun, penyewa, unit, rental, item rental, dan audit log, serta 200 pembayaran. Login admin demo ditampilkan sekali di terminal saat akun dibuat. Semua data fiktif dan placeholder foto tidak memiliki file gambar.\n5. Atur `PRIVATE_UPLOAD_DIR` ke folder di luar direktori publik web, misalnya `C:/rental-private/identity`, lalu buat foldernya.
6. Buat kunci aplikasi: `php artisan key:generate`.
7. Buat akun admin: `php artisan rental:create-admin "Administrator" admin`. Masukkan password minimal 12 karakter saat diminta.
8. Jalankan lokal: `php artisan serve --host=127.0.0.1 --port=8000`, kemudian buka `http://127.0.0.1:8000`. Apache tidak diperlukan untuk perintah ini; MySQL dari XAMPP tetap harus aktif.

Jangan arahkan DocumentRoot Apache ke folder proyek. Untuk menjalankan lewat Apache, atur VirtualHost agar DocumentRoot menunjuk langsung ke subfolder `public/` dan izinkan `.htaccess`.

## Menu

Dashboard dengan ringkasan dan grafik, Inventaris, Status Sewa, Penyewa, Transaksi, Tarif (admin), dan Pengguna (admin). Halaman detail transaksi menyediakan pembayaran, pengembalian, invoice, dan bukti pembayaran.

## Struktur agar mudah diedit

- `routes/web.php`: URL, middleware, dan nama route.\n- `database/seeders/RentalDemoSeeder.php`: data simulasi terhubung; tidak menghapus data lain.
- `app/Http/Controllers/`: logika setiap menu/transaksi.
- `app/Models/`: model akun dan role.
- `resources/views/layouts/app.blade.php`: navigasi dan kerangka Bootstrap.
- `resources/views/`: halaman Blade; template cetak di `print/document.blade.php`.
- `config/`: konfigurasi Laravel; `.env` menyimpan pengaturan lokal dan tidak boleh di-commit.
- `bootstrap/app.php` dan `app/Http/Kernel.php`: bootstrap serta middleware Laravel.

## Data dan keamanan

- Akun lama bisa dipakai jika `password_hash` berisi hash bcrypt kompatibel. Akun baru memakai Laravel Hash.
- Foto identitas disimpan di disk lokal privat; gunakan placeholder atau data fiktif untuk development, jangan foto KTP nyata.
- Formulir memakai CSRF, upload foto dibatasi JPG/PNG 2 MB, pembuatan rental mengunci unit dalam transaksi, dan pembayaran dibatasi saldo tersisa.
- Terapkan HTTPS, backup, dan uji akses/hak pengguna sebelum dipakai untuk data sungguhan.
