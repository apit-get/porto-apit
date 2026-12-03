# Kebijakan harga, invoice, dan struk

## Tarif

Setiap tipe console mempunyai:
- hourly_rate: tarif per jam.
- daily_rate: tarif per 24 jam (atau hari kalender jika kebijakan bisnis memilih itu).
- late_hourly_rate: tarif keterlambatan per jam.
- deposit_amount: uang jaminan yang ditahan sementara.

## Rumus dasar (rekomendasi awal)

- Sewa per jam: jumlah jam yang ditagihkan = pembulatan ke atas durasi aktual / 1 jam.
- Sewa per hari: jumlah hari yang ditagihkan = pembulatan ke atas durasi aktual / 24 jam.
- Subtotal = jumlah unit × kuantitas waktu × tarif unit.
- Saat pengembalian, hitung durasi aktual sejak mulai. Kuantitas aktual = pembulatan ke atas (durasi aktual / 1 jam atau 24 jam sesuai mode). Biaya tambahan durasi = nilai aktual setelah pembulatan dikurangi subtotal awal, minimum nol. Dengan demikian sewa harian 25 jam dihitung 2 hari, bukan 1 hari ditambah 1 jam.
- Total tagihan = subtotal - diskon + denda.
- Sisa pembayaran = total tagihan - pembayaran yang sudah diterima.
- Deposit bukan otomatis pendapatan; catat pengembalian/potongan deposit secara terpisah.

Pemilik usaha harus menyetujui apakah toleransi keterlambatan (mis. 10–15 menit), pembulatan, dan definisi "per hari" menggunakan blok 24 jam atau pergantian tanggal. Tarif tidak diisi angka asumsi; admin mengatur nilai rupiah dari menu harga.

## Invoice

Diterbitkan ketika rental dibuat. Memuat nomor invoice, tanggal, data usaha, penyewa, kode aset dan nama console, waktu mulai dan jatuh tempo, mode tarif, durasi, tarif, subtotal, diskon, deposit, total, serta syarat singkat.

## Struk

Diterbitkan ketika pembayaran diterima. Memuat nomor transaksi, waktu pembayaran, jumlah dibayar, metode pembayaran, total tagihan, dan sisa tagihan. Format CSS print mendukung A4 dan thermal 58/80 mm.

## Pengembalian

Cetak bukti pengembalian dengan waktu kembali aktual, keterlambatan, denda, kondisi unit, deposit dikembalikan/dipotong, dan saldo akhir.
