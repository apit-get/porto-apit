# Rental Console V2

Aplikasi rental console berbasis PHP 8.1+ dan MySQL/MariaDB. Perlu server PHP; GitHub Pages tidak menjalankan PHP.

**Author: Ceng Afit Afrizal**

## Peta file
- `index.php`: halaman awal dan daftar route.
- `bootstrap.php`: koneksi database, session, helper, dan navigasi.
- `routes/`: proses login, dashboard, unit, penyewa, tarif, rental, pembayaran, cetak, dan staf.
- `templates/print-document.php`: tampilan invoice dan bukti pembayaran.
- `assets/style.css`: tampilan aplikasi dan cetak.
- `database/schema.sql`: tabel dan data master roles/console types.
- `database/seed_dummy.sql`: tarif contoh untuk development.
- `bin/create-admin.php`: membuat admin dengan hash password.
- `config.example.php`: contoh pengaturan aplikasi.
- `.htaccess`: aturan perlindungan file Apache.

Route baru dibuat di folder `routes/`, lalu didaftarkan di `index.php`. Untuk menambah menu, atur navigasi di `bootstrap.php`. Tiap route memakai koneksi dan helper dari `bootstrap.php`.

## Instalasi singkat
1. Import `database/schema.sql` ke MySQL/MariaDB.
2. Import `database/seed_dummy.sql` untuk tarif contoh development.
3. Salin `config.example.php` menjadi `config.php`, lalu atur database dan folder privat untuk foto identitas.
4. Buat akun admin: `php bin/create-admin.php "Nama Admin" admin "Password-kuat-anda"`.
5. Jalankan dengan server PHP yang punya PDO MySQL dan Fileinfo.

Lihat `DEPLOYMENT.md` untuk panduan lengkap. Tarif contoh: Rp5.000 per jam dan Rp60.000 per blok 24 jam. Seed ini hanya menyiapkan tarif, bukan transaksi demo.

## Aturan dan catatan
- Tarif harian dihitung per blok 24 jam.
- Durasi yang melewati batas sewa dibulatkan ke atas sesuai satuan tarif.
- Menu **Status Sewa** menunjukkan ketersediaan berdasarkan catatan rental.
- Simpan foto identitas di luar folder publik. Jangan commit foto atau data pribadi sungguhan.
- Prototipe ini belum menangani refund deposit, diskon, multi-item per rental, masa simpan data identitas, atau uji integrasi database. Tinjau keamanan dan operasional sebelum dipakai untuk transaksi nyata.

## Versi Laravel
Versi Laravel 10 + Bootstrap ada di [v2-laravel](../v2-laravel/README.md).

**Author: Ceng Afit Afrizal**
