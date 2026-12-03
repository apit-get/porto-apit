# Lab Operasional DBA

Lab pemula buat latihan cek database, kapasitas penyimpanan, backup, performa dasar, dan kondisi server. Contohnya memakai data simulasi dan query pemantauan read-only. Ini bahan belajar, bukan alat otomatisasi produksi.

**Author: Ceng Afit Afrizal**

## Yang dipelajari
- SQL Server: status database, ukuran file, backup, dan aktivitas query.
- Oracle: status instance, tablespace, dan laporan RMAN.
- Linux: uptime, CPU, memori, dan kapasitas disk.

## Isi folder
- `sqlserver/`: query untuk kesehatan database, kapasitas, backup, dan aktivitas.
- `oracle/`: pemeriksaan instance dan tablespace.
- `linux/`: script cek kondisi server.
- `docs/`: arsitektur, checklist bukti, dan panduan troubleshooting.

## Yang perlu disiapkan
- SQL Server Developer/Express dengan SSMS atau Azure Data Studio.
- Oracle lab 19c atau yang kompatibel, plus SQL Developer atau SQL*Plus.
- Linux VM atau WSL.
- Akun lab dengan hak baca seperlunya.

## Mulai latihan
1. Baca `docs/architecture.md`.
2. Jalankan script SQL Server sesuai urutan nomornya.
3. Jalankan pemeriksaan Oracle dengan akun yang punya hak baca yang dibutuhkan.
4. Jalankan `linux/health_check.sh` di Linux atau WSL.
5. Catat hasil yang benar-benar didapat di `docs/evidence-checklist.md`.
6. Coba skenario di `docs/troubleshooting.md`.

## Catatan aman
- Script pemantauan hanya membaca data, tidak mengubah konfigurasi.
- Beberapa laporan butuh izin tambahan. Minta hak minimum yang diperlukan; jangan minta akses produksi yang berlebihan.
- Riwayat backup belum membuktikan backup bisa dipulihkan. Uji restore hanya di lab terpisah.
- Jangan jalankan perintah restore, recovery, resize, kill-session, atau delete di sistem produksi.
- Samarkan hostname, IP, kredensial, nama database, dan data bisnis sebelum mempublikasikan bukti.

## Target latihan
- [ ] Memahami status dan ukuran database SQL Server.
- [ ] Memeriksa riwayat backup SQL Server.
- [ ] Melihat aktivitas query.
- [ ] Membuat laporan Oracle sesuai hak akses.
- [ ] Membuat laporan CPU, memori, disk, dan uptime Linux.
- [ ] Mencatat minimal tiga latihan troubleshooting.
- [ ] Menambahkan bukti yang asli dan sudah disamarkan ke portfolio.

## Ringkasan portfolio
Lab ini dipakai untuk latihan pemeriksaan kesehatan database, kapasitas, backup, performa dasar, dan troubleshooting menggunakan SQL Server, Oracle, serta Linux.

Jangan mengklaim project ini dipakai di produksi atau punya dampak bisnis tertentu kalau belum benar-benar dilakukan dan diukur.

**Author: Ceng Afit Afrizal**
