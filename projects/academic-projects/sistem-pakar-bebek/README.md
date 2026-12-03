# Sistem Pakar Penyakit Bebek

Project ini dibuat sebagai tugas akhir saat kuliah semester akhir. Versi awalnya memakai MySQL dan fiturnya masih dasar, fokus ke CRUD (tambah, lihat, ubah, dan hapus data) untuk data penyakit, gejala, dan relasinya. Versi lama disimpan terpisah; folder `modern/` berisi versi PHP yang sudah dirapikan dan dikembangkan lagi.

**Author: Ceng Afit Afrizal**

## Isi folder
- `legacy/`: arsip source lama untuk dokumentasi.
- `modern/`: aplikasi PHP modern.
- `modern/schema.sql`: tabel dan data pengetahuan yang sudah dibersihkan.
- `AUDIT-TEKNIS.md`: catatan hasil pemeriksaan teknis.

## Versi yang tersedia
### Legacy
Source lama memakai fungsi PHP `mysql_*` yang sudah tidak tersedia di PHP modern. Ada juga query yang kurang aman dan akun demo dengan password lemah. Jangan jalankan versi ini di server publik.

### Modern
Versi baru memakai PHP 8+, PDO, prepared statement, validasi input, CSRF token, dan escaping output. Hasilnya diurutkan berdasarkan jumlah gejala yang cocok.

Skor yang ditampilkan adalah hasil pencocokan aturan sederhana. Ini bukan probabilitas, diagnosis resmi, atau pengganti pemeriksaan dokter hewan.

## Cara menjalankan demo
Yang dibutuhkan: PHP 8.1+, ekstensi PDO MySQL, dan MySQL/MariaDB.

1. Buat database lokal bernama `dbbebek_modern`.
2. Import `modern/schema.sql`. File ini hanya berisi tabel pengetahuan, tanpa akun pakar, data pasien, alamat IP, atau tabel sesi dari dump lama.
3. Salin `modern/config.example.php` menjadi `modern/config.php`.
4. Siapkan akun MySQL lokal khusus untuk database demo dengan hak akses minimum. Contoh konfigurasi memakai `admin/admin`; jangan gunakan akun itu sebagai root atau di server publik.
5. Dari folder project, jalankan:
   ```bash
   php -S 127.0.0.1:8000 -t modern
   ```
6. Buka http://127.0.0.1:8000.

Jangan commit `config.php`. Untuk hosting, pakai password kuat dan simpan pengaturan sensitif di environment variable.

## Batasan
Data penyakit dan solusi berasal dari dump lama dan belum divalidasi dokter hewan. Jangan pakai aplikasi ini untuk menentukan obat atau menggantikan pemeriksaan profesional.

Audit saat ini belum mencakup uji PHP, import database, koneksi PDO, pengujian browser, atau penetration test. Arsip legacy tetap disimpan; lihat `legacy/IMPORT-NOTE.md`.

**Author: Ceng Afit Afrizal**
