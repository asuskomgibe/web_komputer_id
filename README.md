# WEB KOMPUTER — MASTER COMPUTER ID

Aplikasi kasir dan manajemen toko komputer berbasis CodeIgniter 4 dan MySQL.

## Fitur yang tersedia

- Login Admin dan Kasir dengan password hash.
- Pembuatan Admin pertama melalui halaman `/setup` (ID awal `S11`).
- Dashboard berbeda sesuai role.
- Manajemen pengguna: tambah, edit, reset password, aktif/nonaktif.
- Manajemen kategori: tambah, edit, aktif/nonaktif.
- Manajemen produk: kode barang enam digit manual/acak, harga jual, stok, kategori opsional, merek dan spesifikasi opsional, serta foto opsional.
- Batas stok menipis tetap 5 unit.
- POS dengan katalog di kiri dan keranjang di kanan.
- Pembayaran Tunai dengan hitung kembalian dan Transfer melalui popup konfirmasi.
- Pembuatan nomor nota acak dengan format `YYMM-XXXXX` dan perlindungan primary key agar tidak duplikat.
- Stok dikurangi saat transaksi berhasil dan dikembalikan saat Admin membatalkan transaksi.
- Riwayat transaksi dibatasi sesuai role.
- Cetak ulang nota mengikuti struktur nota referensi; kolom Diskon tetap dicetak kosong dan metode pembayaran tidak dicetak.
- Tinggi nota dinamis, dengan tinggi standar awal yang ditujukan untuk sekitar 11 baris barang.
- Laporan penjualan hanya untuk Admin.
- Pengaturan identitas toko dan halaman keamanan akun.

## Persyaratan

- PHP 8.2 atau lebih baru.
- Ekstensi PHP yang dibutuhkan CodeIgniter dan aplikasi: `intl`, `mbstring`, `mysqli`, `json`, `openssl`, `fileinfo`, `curl`, `dom`, dan `libxml`.
- MySQL 8.0.16+ atau MariaDB versi yang mendukung constraint `CHECK`.
- Composer (dependensi `vendor/` sudah disertakan pada arsip ini).

## Instalasi lokal di Windows

1. Ekstrak ZIP ke folder kerja, misalnya `D:\web_komputer_id`.
2. Buka MySQL Workbench dan jalankan file `db_web_komputer_id.sql` yang berada di folder utama proyek.
3. Periksa file `.env`. Database harus menggunakan nama `db_web_komputer_id`; sesuaikan host, username, password, dan port dengan MySQL lokal. Nilai `.env` bawaan dari arsip sumber dipertahankan.
4. Pastikan ekstensi PHP `intl`, `mbstring`, dan `mysqli` aktif pada konfigurasi PHP yang dipakai oleh Command Prompt.
5. Buka Command Prompt pada folder proyek, lalu jalankan:

   ```bash
   php spark serve --host 127.0.0.1 --port 8080
   ```

6. Buka `http://127.0.0.1:8080/setup` untuk membuat Admin pertama. ID pengguna Admin pertama otomatis `S11`; tentukan nama, username, dan password sendiri.
7. Setelah Admin dibuat, masuk melalui `http://127.0.0.1:8080/login`.

## Alur pemakaian awal

1. Masuk sebagai Admin.
2. Periksa nama toko dan informasi identitas pada menu **Pengaturan Toko**.
3. Tambahkan atau sesuaikan kategori.
4. Tambahkan produk dan stok.
5. Tambahkan akun Kasir melalui menu **Pengguna**.
6. Buka menu **Kasir / POS** untuk transaksi.

## Catatan keamanan dan perilaku data

- Tidak ada username/password bawaan. Admin pertama harus dibuat sendiri melalui `/setup`.
- Admin/Kasir yang memiliki transaksi tidak dihapus permanen; gunakan status nonaktif.
- Produk yang sudah pernah tercatat dalam detail transaksi akan dinonaktifkan saat perintah hapus digunakan agar foreign key dan nota lama tetap aman.
- Transaksi batal tetap disimpan dan tidak dihitung ke omzet. Pembatalan hanya untuk Admin.
- Transaksi checkout dan perubahan stok dikerjakan dalam satu transaksi database agar keduanya berhasil atau gagal bersama.
- Foto produk dan foto pengaturan toko tersimpan di `public/uploads/`.
- Jangan mengunggah file `.env` ke repositori publik atau membagikannya secara terbuka. `.env` memuat konfigurasi koneksi database.
- Pada server produksi, arahkan document root web server ke folder `public/`, gunakan HTTPS, dan setel `CI_ENVIRONMENT = production`.

## File yang dipertahankan dan perubahan inti

Arsip awal adalah CodeIgniter 4 App Starter. Struktur folder utama, dependensi Composer, `vendor/`, `BaseController.php`, serta sebagian besar konfigurasi bawaan dipertahankan. Penyesuaian inti dilakukan hanya untuk route, filter autentikasi/role dan CSRF, helper URL/form/aplikasi, zona waktu `Asia/Jayapura`, serta masa sesi tanpa batas idle otomatis. Modul aplikasi ditambahkan di folder `app/Controllers`, `app/Filters`, `app/Views`, dan aset `public/assets/`.
