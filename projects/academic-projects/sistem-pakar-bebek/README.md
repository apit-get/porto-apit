# Sistem Pakar Diagnosa Penyakit Bebek

**Academic project · Legacy preservation + PHP modernization**

Project akademik untuk pencocokan gejala penyakit bebek berdasarkan basis pengetahuan (relasi penyakit–gejala). Repository ini memisahkan arsip historis dari implementasi modern agar perubahan tidak menghapus jejak source asli.

## Struktur

```text
sistem-pakar-bebek/
├── README.md
├── legacy/
│   ├── SistemPakarBebek-original.zip
│   └── IMPORT-NOTE.md
└── modern/
    ├── index.php
    ├── style.css
    ├── config.example.php
    └── .gitignore
```

## Jalur project

### 1. Legacy — arsip asli

Arsip ZIP berisi 23 entri: halaman PHP, HTML, CSS, helper PHP, dump SQL, dan aset gambar. Arsip disimpan apa adanya untuk menjaga provenance. Source lama menggunakan API PHP `mysql_*` yang sudah dihapus dari PHP modern, sehingga aplikasi lama tidak akan berjalan tanpa migrasi.

### 2. Modern — demo PHP 8+ dan PDO

Implementasi terpisah dengan koneksi database PDO, konfigurasi lokal, daftar dan pemilihan gejala, pencocokan relasi penyakit–gejala, pengurutan hasil berdasarkan jumlah gejala yang cocok, serta tampilan responsif.

**Interpretasi skor:** persentase overlap dihitung sebagai jumlah relasi gejala penyakit yang cocok dibagi total relasi gejala penyakit tersebut. Ini hanya skor pencocokan aturan sederhana, bukan probabilitas, validasi ilmiah, atau diagnosis veteriner.

## Menjalankan demo modern

Prasyarat: PHP 8.1+, ekstensi PDO MySQL, dan MySQL/MariaDB.

1. Siapkan database lokal bernama `dbbebek` dengan tabel `gejala`, `penyakit`, dan `relasi` sesuai kolom yang dipakai query.
2. Jangan mengimpor dump historis ke server publik. Periksa dan sanitasi kredensial serta data uji terlebih dahulu.
3. Salin `modern/config.example.php` menjadi `modern/config.php`.
4. Isi DSN, username, dan password database lokal di `config.php`.
5. Dari folder project jalankan:

   ```bash
   php -S 127.0.0.1:8000 -t modern
   ```

6. Buka `http://127.0.0.1:8000`.

File `config.php` tidak boleh di-commit. Untuk penggunaan nyata, tambahkan CSRF protection, validasi input lebih ketat, logging, dan pengujian.

## Batasan dan validasi

- Demo membutuhkan database dengan skema yang sesuai query di `modern/index.php`.
- Koneksi dan query belum diuji terhadap instance MySQL aktual dalam sesi ini.
- Belum ada validasi aturan oleh dokter hewan.
- Jangan gunakan hasil demo untuk menentukan pengobatan atau menggantikan pemeriksaan dokter hewan.

## Provenance

Arsip asli yang diberikan pemilik project disimpan di `legacy/SistemPakarBebek-original.zip`. Modernisasi berada di folder `modern/` dan tidak mengubah arsip tersebut. Lihat `legacy/IMPORT-NOTE.md` untuk catatan kompatibilitas dan keamanan.
