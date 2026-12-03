# Rental Console — Laravel 10 + Bootstrap

Aplikasi rental console untuk simulasi operasional lokal. Versi PHP native sebelumnya masih ada di `../v2/`.

**Author: Ceng Afit Afrizal**

## Kebutuhan
- PHP 8.1+ dengan ekstensi PDO MySQL, OpenSSL, Mbstring, Fileinfo, Ctype, XML, Tokenizer, cURL, dan ZIP.
- Composer 2.
- MySQL/MariaDB dari XAMPP.
- Bootstrap 5.3.3 dan Chart.js dimuat dari CDN.
- Schema dari `../v2/database/schema.sql`.

## Setup singkat
1. Nyalakan MySQL/MariaDB di XAMPP. Dari folder ini jalankan `composer install`.
2. Salin `.env.example` menjadi `.env`. Atur koneksi database di `.env`.
3. Buat database dan import `../v2/database/schema.sql`; untuk tarif contoh import juga `../v2/database/seed_dummy.sql`.
4. Jalankan `php artisan key:generate`, lalu `php artisan db:seed` untuk mengisi data simulasi fiktif.
5. Atur `PRIVATE_UPLOAD_DIR` ke folder privat di luar web root, misalnya `C:/rental-private/identity`.
6. Jalankan `php artisan serve --host=127.0.0.1 --port=8000`, lalu buka http://127.0.0.1:8000.

Data demo berisi 200 akun, penyewa, unit, rental, item, audit log, dan pembayaran. Kredensial admin tampil di terminal saat akun pertama kali dibuat. Jika memakai Composer versi baru yang memblokir Laravel 10 karena advisori, opsi bypass hanya untuk simulasi development lokal; jangan pakai dependency itu untuk hosting publik atau data sungguhan.

## Menu dan CRUD
- Dashboard menampilkan line chart jumlah rental, bar chart nilai rental, doughnut chart status rental, dan grafik kondisi console. Pilih periode 7/14/30 hari, 3/6 bulan, atau 1 tahun; grafik mengikuti ukuran Bootstrap.
- Inventaris: tambah/ubah/nonaktifkan unit. Unit dengan rental aktif tidak dapat diubah; data unit lama dinonaktifkan, tidak dihapus.
- Status Sewa: ringkasan ketersediaan unit yang dikelola dari Inventaris.
- Penyewa: tambah/ubah/hapus jika belum punya transaksi. Foto identitas opsional dan file yang diunggah disimpan privat.
- Transaksi: buat, lihat, ubah atau batalkan transaksi yang belum dibayar, catat pembayaran, proses pengembalian, cetak invoice dan bukti pembayaran. Pembayaran menjadi catatan permanen dan tidak dapat diedit/hapus agar saldo serta struk tetap konsisten.
- Tarif: tambah/revisi tarif, ubah versi aktif, hapus tarif arsip yang belum pernah dipakai. Tarif yang dirujuk transaksi dipertahankan.
- Pengguna: admin dapat membuat/mengubah/menonaktifkan akun dan reset password. Setiap pengguna bisa mengganti password sendiri melalui menu **Ganti password**. Link **Lupa password?** memperbarui `users.password_hash` lewat Laravel setelah kode `RENTAL_PASSWORD_RESET_KEY` yang privat di `.env` cocok. Isi kode acak yang kuat di `.env`; jangan gunakan pada hosting publik tanpa mekanisme verifikasi pengguna.
- Semua tabel daftar utama menyediakan sortir asc/desc per field dan pilihan 25, 50, 100, atau 200 baris per halaman. Dashboard dan Status Sewa adalah halaman ringkasan/baca; master roles dan console types tetap sesuai schema.

## Struktur untuk diedit
- `routes/web.php`: endpoint aplikasi.
- `app/Http/Controllers/`: validasi dan alur CRUD.
- `app/Support/Audit.php`: catatan perubahan.
- `app/Support/TableListing.php`: validasi sortir kolom dan ukuran halaman.
- `database/seeders/RentalDemoSeeder.php`: data simulasi development.
- `resources/views/`: halaman Bootstrap; chart ada di dashboard dan dokumen cetak di `print/document.blade.php`.
- `.env`: pengaturan lokal; jangan commit.

## Keamanan
Gunakan hanya data fiktif untuk simulasi. Foto identitas disimpan privat dan jangan gunakan foto KTP nyata. Sebelum memakai data sungguhan atau hosting publik, gunakan framework/dependency yang masih didukung, HTTPS, backup, dan tinjau hak akses.

**Author: Ceng Afit Afrizal**
