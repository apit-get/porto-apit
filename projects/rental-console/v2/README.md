# Rental Console V2

Aplikasi rental berbasis PHP 8.1+ dan MySQL/MariaDB untuk operasional rental console. Aplikasi memerlukan server PHP; GitHub Pages hanya melayani situs statis.

## Peta file untuk pengeditan

- `index.php`: entry point dan daftar route handler yang dimuat.
- `bootstrap.php`: konfigurasi, koneksi PDO, session, helper umum, dan navigasi. Tambahkan tautan menu di fungsi `layout()`.
- `routes/auth.php`: login/logout. File ini dimuat sebelum pemeriksaan login.
- `routes/dashboard.php`: kartu ringkasan dan grafik dashboard.
- `routes/units.php`: inventaris unit.
- `routes/unit-status.php`: ketersediaan unit dan filter status.
- `routes/customers.php`: registrasi dan daftar penyewa.
- `routes/identity-photo.php`: akses foto identitas khusus admin.
- `routes/rates.php`: pengaturan tarif.
- `routes/new-rental.php`: pembuatan rental, penguncian unit, dan pemilihan tarif.
- `routes/rentals.php`: daftar transaksi.
- `routes/rental.php`: detail, pembayaran, dan pengembalian rental.
- `routes/print.php`: pengambilan data untuk dokumen cetak.
- `routes/staff.php`: pengelolaan akun staf/admin.
- `templates/print-document.php`: tampilan invoice dan bukti pembayaran; aman diedit untuk mengubah label atau tata letak.
- `assets/style.css`: gaya tampilan, grafik, status unit, layout responsif, dan cetak.
- `database/schema.sql`: struktur tabel dan master roles/console types.
- `database/seed_dummy.sql`: tarif contoh development.
- `bin/create-admin.php`: membuat admin melalui CLI dengan hash password PHP.
- `config.example.php`: contoh konfigurasi aplikasi; salin ke `config.php` untuk instalasi lokal.
- `.htaccess`: aturan perlindungan file untuk Apache.

Setiap route handler menerima variabel bersama dari `index.php` dan `bootstrap.php`, termasuk `$pdo`, `$r`, `$config`, serta helper `e()`, `money()`, dan `page()`. Saat menambah route, buat file di `routes/`, lalu daftarkan nama filenya pada daftar route di `index.php`. Tambahkan tautan navigasi melalui `bootstrap.php`.

## Instalasi singkat

1. Import `database/schema.sql` ke MySQL/MariaDB.
2. Untuk tarif contoh development, import `database/seed_dummy.sql` setelah schema.
3. Salin `config.example.php` ke `config.php`, lalu atur koneksi database dan direktori identitas privat.
4. Buat admin dengan `php bin/create-admin.php "Nama Admin" admin "Password-kuat-anda"`.
5. Jalankan lewat server PHP dengan PDO MySQL dan Fileinfo.

Lihat [DEPLOYMENT.md](DEPLOYMENT.md) untuk langkah lengkap. Tarif seed contoh adalah Rp5.000/jam dan Rp60.000 per blok 24 jam. Seed tidak membuat data transaksi demo.

## Catatan bisnis dan operasional

- Durasi harian dihitung per blok 24 jam. Pengembalian yang melewati durasi sewa dibulatkan ke atas ke unit jam/hari yang dipakai.
- Status pada menu **Status Sewa** mengikuti catatan rental dan ketersediaan inventaris.
- Foto identitas harus disimpan di luar document root; jangan commit foto atau data pribadi nyata.
- Prototipe belum mencakup refund deposit, pembatalan/refund, diskon, multi-item per rental, retensi identitas, dan pengujian integrasi database. Lakukan pengujian keamanan dan operasional sebelum penggunaan transaksi nyata.



## Versi Laravel 10 + Bootstrap

Versi backend Laravel dan tampilan Bootstrap tersedia di folder sibling `v2-laravel/`. Ikuti petunjuk instalasi pada [README Laravel](../v2-laravel/README.md). Versi PHP native ini tetap disimpan sebagai cadangan.
