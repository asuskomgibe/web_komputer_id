# Penyempurnaan UI — MASTER COMPUTER ID

Pembaruan ini berfokus pada konsistensi tampilan tanpa mengubah alur bisnis atau skema database.

## Perubahan

- Dropdown native diganti dengan komponen dropdown custom bergaya navy/biru, termasuk menu pilihan, status terpilih, fokus keyboard, dan dukungan tema gelap.
- Elemen `<select>` asli tetap dipertahankan di dalam form agar nama field dan nilai yang dikirim ke CodeIgniter tidak berubah.
- Dropdown yang dimuat secara dinamis di modal tambah/edit juga ditingkatkan.
- Pemetaan badge status menambahkan status `normal` ke warna biru merek dan menegaskan warna semantik untuk status berhasil, dibatalkan, menipis, dan habis.
- Empty state tabel dipadatkan dan dirapikan.
- Panel kosong laporan metode pembayaran mendapat empty state yang lebih informatif tanpa menampilkan data contoh.

## Warna status

- Aktif, Normal, Berhasil: biru merek.
- Admin: navy/biru tua.
- Nonaktif, Kasir, Belum Ada Kategori: netral/abu-abu.
- Menipis: amber.
- Habis, Dibatalkan, Gagal, Ditolak: merah.

## Berkas yang diperbarui

- `public/assets/css/app.css`
- `public/assets/js/app.js`
- `app/Helpers/app_helper.php`
- `app/Views/reports/index.php`

Tidak ada perubahan pada `.env`, `vendor`, SQL database, controller, model, routing, atau alur transaksi.
