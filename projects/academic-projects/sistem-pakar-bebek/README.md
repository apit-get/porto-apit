# Sistem Pakar Diagnosa Penyakit Bebek

**Academic project · Legacy preservation + PHP modernization**

Project akademik untuk pencocokan gejala penyakit bebek berdasarkan basis pengetahuan (relasi penyakit–gejala). Repository memisahkan source historis dari implementasi modern agar perubahan tidak menghapus jejak source asli.

## Struktur

```text
sistem-pakar-bebek/
├── README.md
├── legacy/
│   ├── SistemPakarBebek-original.zip
│   ├── SistemPakarBebek/       # 23 entri hasil ekstraksi
│   └── IMPORT-NOTE.md
└── modern/
    ├── index.php
    ├── style.css
    ├── config.example.php
    ├── schema.sql              # skema dan data pengetahuan yang disanitasi
    └── .gitignore
```

## Jalur project

### 1. Legacy — arsip asli

ZIP asli dipertahankan apa adanya dan diekstrak untuk inspeksi. Source lama menggunakan API PHP `mysql_*` yang sudah dihapus dari PHP modern. Audit menemukan query SQL yang menyisipkan input langsung, output tanpa escaping, kredensial demo `admin/admin`, serta konfigurasi koneksi `root` tanpa password. Jangan jalankan source legacy di server publik.

### 2. Modern — PHP 8+ dan PDO

Implementasi terpisah memakai PDO, native prepared statements, validasi kode gejala, deduplikasi input, CSRF token, escaping output, dan tampilan responsif. Hasil diurutkan berdasarkan jumlah gejala yang cocok.

**Interpretasi skor:** persentase overlap dihitung sebagai jumlah gejala terpilih yang cocok dibagi total relasi gejala untuk penyakit tersebut. Ini skor pencocokan aturan sederhana, bukan probabilitas, validasi ilmiah, atau diagnosis veteriner.

## Menjalankan demo modern secara lokal

Prasyarat: PHP 8.1+, ekstensi PDO MySQL, dan MySQL/MariaDB.

1. Buat database lokal bernama `dbbebek_modern`.
2. Import `modern/schema.sql` ke database tersebut. File ini hanya memuat tabel pengetahuan `gejala`, `penyakit`, dan `relasi`; tidak memuat akun pakar, data pasien, alamat IP, atau tabel sesi dari dump lama.
3. Salin `modern/config.example.php` menjadi `modern/config.php`.
4. Konfigurasi contoh menggunakan username `admin` dan password `admin`. Buat akun MySQL tersebut khusus untuk database demo `dbbebek_modern` dan berikan hak minimum yang dibutuhkan aplikasi (saat ini hanya SELECT). Jangan jadikan akun ini sebagai MySQL root.
5. Dari folder project jalankan:

   ```bash
   php -S 127.0.0.1:8000 -t modern
   ```

6. Buka `http://127.0.0.1:8000`.

File `config.php` tidak boleh di-commit. Kredensial `admin/admin` hanya untuk lingkungan lokal/demo; jangan gunakan pada server publik atau produksi. Untuk deployment, gunakan kredensial kuat melalui secret/environment variable dan batasi hak akses database.

## Audit dan batasan

Lihat [AUDIT-TEKNIS.md](AUDIT-TEKNIS.md) untuk temuan static review. Audit belum mencakup eksekusi PHP lint, import database aktual, uji koneksi PDO, pengujian browser, atau penetration test.

Data penyakit dan solusi berasal dari dump historis dan belum divalidasi dokter hewan. Jangan gunakan aplikasi untuk menentukan pengobatan atau menggantikan pemeriksaan dokter hewan.

## Provenance

Arsip asli berada di `legacy/SistemPakarBebek-original.zip`; hasil ekstraksi ada di `legacy/SistemPakarBebek/`. Keduanya tidak diubah oleh modernisasi. Lihat `legacy/IMPORT-NOTE.md`.
