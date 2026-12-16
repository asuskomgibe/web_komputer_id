# Penyegaran UI MASTER COMPUTER ID

Paket ini mendapatkan pembaruan tampilan pada berkas view dan aset frontend tanpa mengubah controller, model, route, skema SQL, atau konfigurasi inti.

## Perubahan utama

- Gaya visual lebih konsisten: warna navy/biru dengan aksen merah, kartu lebih lega, tabel lebih mudah dibaca, dan fokus input yang terlihat jelas.
- Tombol Tambah dan Edit produk/pengguna membuka formulir dalam modal.
- Tambah dan Edit kategori menggunakan popup.
- Status, hapus, kosongkan keranjang, batalkan transaksi, ubah password, simpan pengaturan, dan logout memakai popup konfirmasi.
- Detail transaksi dapat dibuka dalam modal; cetak nota tetap membuka halaman cetak tersendiri.
- Popup pembayaran tunai/transfer tetap dipertahankan dan diselaraskan dengan gaya baru.
- Animasi masuk halaman, hover, transisi tombol, dan loading indicator ringan.
- Tombol tema terang/gelap pada topbar; pilihan tema disimpan di browser yang sedang digunakan.
- Penyesuaian untuk layar tablet/ponsel dan preferensi reduced motion.

## Berkas yang diperbarui

- `app/Views/layout/app.php`
- `app/Views/categories/index.php`
- `app/Views/dashboard/index.php`
- `app/Views/pos/index.php`
- `app/Views/products/index.php` dan `app/Views/products/form.php`
- `app/Views/users/index.php` dan `app/Views/users/form.php`
- `app/Views/transactions/index.php` dan `app/Views/transactions/show.php`
- `app/Views/settings/security.php` dan `app/Views/settings/store.php`
- `public/assets/css/app.css`
- `public/assets/js/app.js`

Controller, model, route, database SQL, `.env`, `vendor`, dan file kerangka inti CodeIgniter tidak diubah dalam penyegaran UI ini.


## Penyelarasan status dan identitas visual

- Status Aktif, Normal, dan Berhasil menggunakan biru merek MASTER COMPUTER ID, bukan hijau generik.
- Status Nonaktif dan Belum Ada Kategori menggunakan warna netral agar tidak tampak seperti kondisi bahaya.
- Status Menipis menggunakan amber sebagai peringatan; Habis dan Dibatalkan menggunakan merah.
- Indikator Sistem Aktif pada topbar memakai titik biru merek.
- Notifikasi sukses, kotak kembalian, tombol Aktifkan, dan indikator keamanan diselaraskan dengan palet navy/biru/merah.
- Tabel, kartu, filter, modal, fokus input, dan empty state mendapat penyempurnaan visual ringan agar lebih seragam.

Penyelarasan ini hanya mengubah tampilan dan pemetaan kelas badge di helper/view. Aturan transaksi, stok, peran pengguna, dan skema database tidak diubah.
