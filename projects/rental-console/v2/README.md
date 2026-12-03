# Rental Console V2 — rancangan implementasi

V2 disiapkan sebagai pengembangan baru di samping aplikasi legacy. Database MySQL/MariaDB, backend PHP, dan UI web responsif. **Ini bukan aplikasi yang bisa di-host di GitHub Pages** karena membutuhkan PHP, database, session, dan penyimpanan privat untuk foto identitas.

## Modul dan tabel

- **Akun & otorisasi:** `roles`, `users` — admin dan staff/operator, password memakai `password_hash()`, role-based access control.
- **Penyewa:** `customers` — profil, kontak, jenis/nomor identitas, status verifikasi, metadata foto KTP.
- **Katalog:** `console_types` — PS4, PS5, Xbox Series X/S, Nintendo Switch, ROG Ally, Legion Go, PSP.
- **Inventaris:** `console_units` — satu baris per perangkat fisik, kode aset, serial, kondisi, dan status.
- **Harga:** `rate_cards` — tarif per jam, per hari, tarif keterlambatan, deposit, serta masa berlaku harga.
- **Transaksi:** `rentals`, `rental_items` — penyewa, unit, durasi, tarif yang dikunci saat transaksi, subtotal, diskon, deposit, denda, total, dan status.
- **Pembayaran:** `payments` — pembayaran bertahap, metode, referensi, petugas penerima.
- **Jejak aktivitas:** `audit_logs` — perubahan penting dan akses data.

## Aturan bisnis yang wajib diterapkan

1. Satu unit fisik tidak boleh memiliki dua rental yang periodenya tumpang tindih. Validasi dilakukan dalam transaksi database dengan penguncian unit (`SELECT ... FOR UPDATE`), bukan hanya pengecekan di UI.
2. Harga transaksi disalin ke `rental_items.unit_rate` sehingga perubahan harga berikutnya tidak mengubah invoice lama.
3. Jam dihitung dari durasi aktual dan aturan pembulatan yang ditetapkan pemilik. Hari dihitung per blok 24 jam atau kalender—pilih satu kebijakan sebelum go-live.
4. Pengembalian menghitung denda berdasarkan tarif keterlambatan, menyimpan waktu aktual, dan memperbarui status unit.
5. Deposit dicatat terpisah dari pendapatan sewa; saat pengembalian, deposit dapat dikembalikan atau dipotong sesuai kerusakan/denda dan dicatat transparan.
6. Invoice dan struk mengambil snapshot data transaksi; cetak tidak boleh mengubah nilai transaksi.

## Keamanan foto KTP

- Jangan pernah commit foto KTP ke GitHub atau menyimpan di folder `public/`.
- Simpan di direktori privat di luar document root, misalnya `storage/private/identity/`; web server tidak boleh melayani folder ini secara langsung.
- Upload hanya JPEG/PNG, batas ukuran yang ditentukan (mis. 2 MB), validasi MIME dengan Fileinfo, buat nama file acak, dan abaikan nama file asli.
- Unduh/tampilkan melalui endpoint terautentikasi dengan pemeriksaan role dan audit log. Terapkan retensi/penghapusan sesuai kebutuhan hukum dan kebijakan bisnis.
- Jangan mencetak nomor identitas atau foto KTP pada invoice/struk. Minta persetujuan penyewa dan batasi akses petugas.
- Wajib HTTPS, CSRF token, prepared statements, output escaping, session cookie HttpOnly/Secure/SameSite, rate limit login, backup terenkripsi, serta prosedur insiden data.

## Instalasi database

1. Buat database dan import `database/schema.sql` melalui phpMyAdmin atau MySQL CLI.
2. Buat akun admin dengan `password_hash()` dari PHP CLI (contoh komentar di akhir SQL).
3. Atur koneksi database melalui environment variables, bukan kredensial di source code.
4. Tempatkan folder penyimpanan identitas di luar document root dan batasi izin filesystem.
5. Jalankan pada PHP 8.1+ dengan ekstensi PDO MySQL dan Fileinfo.

## Status

Schema V2 dan rancangan modul sudah ditambahkan. UI/backend operasional, pengujian integrasi, kebijakan pembulatan jam/hari, dan konfigurasi tarif belum selesai. Jangan gunakan untuk transaksi nyata sampai seluruh kontrol keamanan dan alur end-to-end diuji.


## Implementasi aplikasi (MVP)

Backend PHP dan UI responsif tersedia di folder ini:
- `index.php`: login, dashboard, inventaris, penyewa, tarif, transaksi, pembayaran, pengembalian, invoice/struk, dan akses foto identitas khusus admin.
- `bootstrap.php`: PDO, session, CSRF, escaping output, dan security headers.
- `assets/style.css`: UI desktop/mobile dan print stylesheet.
- `bin/create-admin.php`: pembuatan akun admin dari CLI.
- `DEPLOYMENT.md`: langkah instalasi dan konfigurasi.
- `.htaccess`: proteksi direktori konfigurasi dan source untuk Apache.

MVP ini belum setara sistem produksi penuh. Belum ada pemrosesan deposit kembali/potongan deposit, pembatalan/refund, diskon, multi-item dalam satu transaksi, retensi/penghapusan identitas, ekspor laporan, maupun test integrasi database. Pembayaran dibatasi agar tidak melebihi saldo. Uji alur dan keamanan sebelum digunakan untuk transaksi riil.
