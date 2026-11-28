# Audit teknis — Sistem Pakar Diagnosa Penyakit Bebek

Tanggal pemeriksaan: 2026-11-29  
Basis pemeriksaan: source dan dump SQL yang tersimpan di repository, bukan hasil menjalankan aplikasi.

## Ringkasan temuan

| Area | Temuan | Dampak |
|---|---|---|
| Kompatibilitas | Source legacy memakai API `mysql_*` | Tidak kompatibel dengan PHP 7+ |
| SQL injection | Banyak query menyisipkan nilai `$_REQUEST`, input form, atau alamat IP langsung | Input dapat mengubah query SQL |
| XSS | Data pasien dan teks database dicetak tanpa escaping HTML | Konten tersimpan dapat dieksekusi sebagai HTML/JavaScript |
| Autentikasi | Dump berisi akun `admin/admin` pada tabel `pakar` | Kredensial demo tidak aman untuk dipakai |
| Koneksi | File koneksi legacy memakai user `root` tanpa password | Tidak layak untuk deployment |
| Isolasi sesi | Tabel sementara mengikat sesi ke `REMOTE_ADDR` | Pengguna berbagi IP dapat berbenturan; IP bukan identitas sesi |
| Integritas data | Tabel `relasi` tidak memiliki primary key/foreign key | Relasi duplikat atau orphan tidak dicegah oleh database |
| Kualitas data | Basis pengetahuan berisi 42 gejala, 14 penyakit, dan 110 relasi unik; seluruh relasi mengarah ke kode yang tersedia | Konsistensi referensial lolos pemeriksaan statis |
| Kualitas data | Gejala `G042` berisi teks `as` dan tidak dipakai oleh relasi mana pun | Kemungkinan placeholder/entri tidak lengkap; perlu konfirmasi pemilik data |
| Validasi hasil | Isi penyakit/solusi berasal dari dump historis | Belum divalidasi dokter hewan; tidak boleh dianggap diagnosis/panduan pengobatan |

## Skema yang dipakai aplikasi modern

Aplikasi modern hanya membutuhkan tiga tabel pengetahuan:

- `gejala(kd_gejala, nm_gejala)`
- `penyakit(kd_penyakit, nm_penyakit, nm_latin, definisi, solusi)`
- `relasi(kd_penyakit, kd_gejala)`

File `modern/schema.sql` disiapkan sebagai salinan sanitasi untuk tiga tabel tersebut. Dump legacy lengkap tidak disalin ke jalur modern. Tabel akun pakar, data pasien, IP, dan tabel sementara tidak disertakan.

Skema modern menggunakan InnoDB, utf8mb4, primary key komposit pada relasi, index gejala, dan foreign key untuk menjaga integritas referensial. Pemeriksaan statis terhadap data hasil ekstraksi menemukan 42 gejala, 14 penyakit, 110 relasi unik, dan 0 relasi orphan. Satu gejala (`G042`) tidak terhubung ke penyakit mana pun.

## Perubahan pada demo modern

- Validasi pilihan gejala berdasarkan kode yang benar-benar tersedia di tabel gejala.
- Menghapus kode gejala duplikat dari input.
- Prepared statement PDO dengan native prepares.
- CSRF token pada form POST.
- Cookie sesi memakai HttpOnly dan SameSite=Lax; atribut Secure aktif otomatis saat HTTPS terdeteksi.
- Header browser: X-Content-Type-Options, X-Frame-Options, Referrer-Policy, dan Content-Security-Policy.
- Escaping output HTML.
- Perhitungan overlap memakai `COUNT(DISTINCT ...)`.
- Penanganan kondisi tidak ada hasil yang cocok.
- Pesan error koneksi tidak membocorkan detail database ke browser; detail teknis diarahkan ke error log.
- Penegasan bahwa catatan solusi berasal dari database historis dan belum tervalidasi dokter hewan.

## Batas validasi

Audit ini adalah static review terhadap source yang dibaca dari GitHub. Belum ada bukti eksekusi PHP lint, import MySQL, uji koneksi PDO, uji browser, atau pengujian keamanan dinamis. Jangan menyebut aplikasi production-ready sebelum rangkaian uji tersebut berhasil.

## Catatan preservasi

Folder `legacy/SistemPakarBebek/` dan arsip ZIP asli tidak diubah oleh audit ini. Perbaikan dilakukan hanya di folder `modern/` dan dokumentasi.
