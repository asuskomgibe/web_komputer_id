# Catatan implementasi

Dokumen ini mencatat bagian proyek yang dibangun berdasarkan kesepakatan dalam percakapan.

- Identitas proyek: MASTER COMPUTER ID.
- Nomor nota: `YYMM-XXXXX`; empat digit pertama menunjukkan tahun dan bulan WIT, lima digit terakhir acak dan dijaga unik oleh primary key.
- Cetakan nota menampilkan nomor nota, tanggal, tabel barang, kolom Diskon kosong, total, footer, area tanda tangan, logo, serta waktu cetak. Metode pembayaran tidak dicetak.
- Kapasitas desain panjang standar ditujukan untuk sekitar 11 baris barang. Lebih dari 11 baris akan memperpanjang tinggi nota.
- Metode pembayaran: tunai dan transfer. Tunai menghitung kembalian. Transfer memakai popup konfirmasi tanpa detail rekening.
- Produk hanya menyimpan harga jual; harga modal dan riwayat pergerakan stok tidak digunakan.
- Batas stok menipis: 5 unit untuk semua produk.
- Produk boleh tanpa kategori; daftar POS hanya menampilkan produk aktif yang stoknya tersedia.
- Pengguna: Admin dan Kasir. Admin pertama dibuat sebagai ID `S11` dari halaman setup.
- Pembatalan transaksi berhasil hanya oleh Admin; stok dikembalikan dan transaksi ditandai dibatalkan.
- Laporan hanya dapat diakses Admin dan mengecualikan transaksi dibatalkan.

Gambar `nota-referensi.webp` disertakan sebagai referensi visual yang diberikan pemilik proyek.
