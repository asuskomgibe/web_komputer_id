-- =============================================================
-- DATABASE : db_web_komputer_id
-- PROJECT  : WEB KOMPUTER - MASTER COMPUTER ID
-- DBMS     : MySQL / MariaDB (InnoDB, utf8mb4)
-- TIMEZONE : Asia/Jayapura (WIT, UTC+09:00)
--
-- Catatan rancangan:
-- 1. Format no_nota: YYMM-XXXXX (10 karakter), unik.
--    Empat digit pertama mengikuti tahun dan bulan transaksi.
--    Lima digit terakhir dibuat acak oleh aplikasi dan harus unik.
-- 2. kode_barang terdiri dari enam digit dan dapat dibuat manual
--    atau otomatis oleh aplikasi.
-- 3. Kolom diskon sengaja tidak dibuat karena diskon tidak digunakan.
--    Kolom DISKON tetap dicetak kosong pada nota.
-- 4. Harga/nama barang pada detail_transaksi adalah snapshot agar
--    nota lama tidak berubah ketika data produk diperbarui.
-- 5. Pengurangan stok saat transaksi berhasil dan pengembalian stok
--    saat transaksi dibatalkan harus dilakukan aplikasi dalam satu
--    database transaction (BEGIN/COMMIT/ROLLBACK).
-- 6. Hanya Admin yang boleh membatalkan transaksi. Aturan role ini
--    wajib divalidasi pada aplikasi.
-- 7. Produk/pengguna yang memiliki transaksi tidak boleh dihapus
--    permanen; gunakan status_aktif = 0.
-- =============================================================

CREATE DATABASE IF NOT EXISTS db_web_komputer_id
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_web_komputer_id;

-- Tetapkan zona waktu sesi saat menjalankan skrip.
SET time_zone = '+09:00';

-- =============================================================
-- 1. PENGGUNA
-- Menggabungkan Admin dan Kasir dalam satu tabel.
-- Contoh ID: S11, K001, K002.
-- =============================================================
CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna       VARCHAR(20)  NOT NULL,
    username          VARCHAR(50)  NOT NULL,
    nama_pengguna     VARCHAR(100) NOT NULL,
    password_hash     VARCHAR(255) NOT NULL,
    role              ENUM('admin', 'kasir') NOT NULL,
    status_aktif      TINYINT(1) NOT NULL DEFAULT 1,
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pengguna),
    UNIQUE KEY uq_pengguna_username (username),
    KEY idx_pengguna_role_status (role, status_aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 2. KATEGORI
-- Satu produk memiliki maksimal satu kategori.
-- id_kategori pada tabel barang boleh NULL.
-- =============================================================
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_kategori     VARCHAR(100) NOT NULL,
    status_aktif      TINYINT(1) NOT NULL DEFAULT 1,
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_kategori),
    UNIQUE KEY uq_kategori_nama (nama_kategori),
    KEY idx_kategori_status (status_aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 3. BARANG
-- Harga yang disimpan hanya harga_jual (tanpa harga modal).
-- Stok minimum 5 merupakan aturan aplikasi, bukan kolom per produk.
-- =============================================================
CREATE TABLE IF NOT EXISTS barang (
    kode_barang       CHAR(6) NOT NULL,
    id_kategori       INT UNSIGNED NULL,
    nama_barang       VARCHAR(200) NOT NULL,
    merek             VARCHAR(100) NULL,
    spesifikasi       TEXT NULL,
    harga_jual        BIGINT UNSIGNED NOT NULL,
    stok              INT UNSIGNED NOT NULL DEFAULT 0,
    foto              VARCHAR(255) NULL,
    status_aktif      TINYINT(1) NOT NULL DEFAULT 1,
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (kode_barang),
    KEY idx_barang_kategori_status (id_kategori, status_aktif),
    KEY idx_barang_nama (nama_barang),
    KEY idx_barang_merek (merek),
    KEY idx_barang_status_stok (status_aktif, stok),
    CONSTRAINT fk_barang_kategori
        FOREIGN KEY (id_kategori)
        REFERENCES kategori (id_kategori)
        ON UPDATE RESTRICT
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 4. TRANSAKSI
-- Transaksi dicatat setelah pembayaran dikonfirmasi berhasil.
-- Pembayaran hanya tunai atau transfer.
-- =============================================================
CREATE TABLE IF NOT EXISTS transaksi (
    no_nota             CHAR(10) NOT NULL,
    tanggal_transaksi   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_pengguna         VARCHAR(20) NOT NULL,
    metode_pembayaran   ENUM('tunai', 'transfer') NOT NULL,
    total_belanja       BIGINT UNSIGNED NOT NULL,
    uang_diterima       BIGINT UNSIGNED NULL,
    kembalian           BIGINT UNSIGNED NOT NULL DEFAULT 0,
    status_transaksi    ENUM('berhasil', 'dibatalkan') NOT NULL DEFAULT 'berhasil',
    dibatalkan_oleh     VARCHAR(20) NULL,
    dibatalkan_pada     DATETIME NULL,
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                                      ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (no_nota),
    KEY idx_transaksi_tanggal (tanggal_transaksi),
    KEY idx_transaksi_pengguna_tanggal (id_pengguna, tanggal_transaksi),
    KEY idx_transaksi_metode_status (metode_pembayaran, status_transaksi),
    KEY idx_transaksi_status (status_transaksi),
    KEY idx_transaksi_dibatalkan_oleh (dibatalkan_oleh),
    CONSTRAINT fk_transaksi_pengguna
        FOREIGN KEY (id_pengguna)
        REFERENCES pengguna (id_pengguna)
        ON UPDATE RESTRICT
        ON DELETE RESTRICT,
    CONSTRAINT fk_transaksi_dibatalkan_oleh
        FOREIGN KEY (dibatalkan_oleh)
        REFERENCES pengguna (id_pengguna)
        ON UPDATE RESTRICT
        ON DELETE RESTRICT,
    CONSTRAINT chk_transaksi_total_positif
        CHECK (total_belanja > 0),
    CONSTRAINT chk_transaksi_pembayaran
        CHECK (
            (metode_pembayaran = 'tunai'
                AND uang_diterima IS NOT NULL
                AND uang_diterima >= total_belanja
                AND kembalian = uang_diterima - total_belanja)
            OR
            (metode_pembayaran = 'transfer'
                AND uang_diterima IS NULL
                AND kembalian = 0)
        ),
    CONSTRAINT chk_transaksi_status_batal
        CHECK (
            (status_transaksi = 'berhasil'
                AND dibatalkan_oleh IS NULL
                AND dibatalkan_pada IS NULL)
            OR
            (status_transaksi = 'dibatalkan'
                AND dibatalkan_oleh IS NOT NULL
                AND dibatalkan_pada IS NOT NULL)
        )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 5. DETAIL_TRANSAKSI
-- Satu kode barang hanya muncul satu kali per nota.
-- Qty ditambah pada baris yang sama jika produk dipilih berulang.
-- =============================================================
CREATE TABLE IF NOT EXISTS detail_transaksi (
    id_detail           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    no_nota             CHAR(10) NOT NULL,
    kode_barang         CHAR(6) NOT NULL,
    nomor_urut          SMALLINT UNSIGNED NOT NULL,
    nama_barang_nota    VARCHAR(200) NOT NULL,
    qty                 INT UNSIGNED NOT NULL,
    harga_unit          BIGINT UNSIGNED NOT NULL,
    subtotal            BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (id_detail),
    UNIQUE KEY uq_detail_nota_barang (no_nota, kode_barang),
    UNIQUE KEY uq_detail_nota_urutan (no_nota, nomor_urut),
    KEY idx_detail_kode_barang (kode_barang),
    CONSTRAINT fk_detail_transaksi
        FOREIGN KEY (no_nota)
        REFERENCES transaksi (no_nota)
        ON UPDATE RESTRICT
        ON DELETE RESTRICT,
    CONSTRAINT fk_detail_barang
        FOREIGN KEY (kode_barang)
        REFERENCES barang (kode_barang)
        ON UPDATE RESTRICT
        ON DELETE RESTRICT,
    CONSTRAINT chk_detail_qty_positif
        CHECK (qty > 0),
    CONSTRAINT chk_detail_subtotal
        CHECK (subtotal = qty * harga_unit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 6. PENGATURAN_TOKO
-- Satu baris pengaturan awal untuk MASTER COMPUTER ID.
-- Isi kontak di bawah adalah placeholder sementara dan harus
-- diganti dengan informasi toko yang benar sebelum digunakan.
-- =============================================================
CREATE TABLE IF NOT EXISTS pengaturan_toko (
    id_pengaturan       TINYINT UNSIGNED NOT NULL,
    nama_toko           VARCHAR(150) NOT NULL,
    logo                VARCHAR(255) NULL,
    telepon             VARCHAR(30) NULL,
    whatsapp            VARCHAR(30) NULL,
    instagram           VARCHAR(100) NULL,
    email               VARCHAR(150) NULL,
    alamat              TEXT NULL,
    zona_waktu          VARCHAR(64) NOT NULL DEFAULT 'Asia/Jayapura',
    pesan_layanan       TEXT NULL,
    ucapan_terima_kasih TEXT NULL,
    ketentuan_retur     TEXT NULL,
    tanda_tangan_toko   VARCHAR(255) NULL,
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                                      ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pengaturan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pengaturan awal. INSERT IGNORE menjaga data yang sudah diubah
-- Admin agar tidak tertimpa ketika skrip dijalankan ulang.
INSERT IGNORE INTO pengaturan_toko (
    id_pengaturan,
    nama_toko,
    telepon,
    whatsapp,
    instagram,
    email,
    zona_waktu
) VALUES (
    1,
    'MASTER COMPUTER ID',
    '08XX-XXXX-XXXX',
    '08XX-XXXX-XXXX',
    '@mastercomputerid',
    'info@mastercomputerid.example',
    'Asia/Jayapura'
);

-- =============================================================
-- CATATAN PENERAPAN PADA APLIKASI CODEIGNITER 4
-- =============================================================
-- A. Generator no_nota:
--    Bentuk YYMM-XXXXX. Ambil tahun/bulan dari waktu WIT, buat
--    lima digit acak, lalu pastikan belum ada pada tabel transaksi.
--    PRIMARY KEY no_nota menjadi perlindungan duplikasi terakhir.
--
-- B. Saat pembayaran berhasil:
--    Dalam satu transaksi database: validasi stok, INSERT transaksi,
--    INSERT detail_transaksi, UPDATE stok barang, lalu COMMIT.
--    Jika salah satu langkah gagal, lakukan ROLLBACK.
--
-- C. Saat transaksi dibatalkan Admin:
--    Dalam satu transaksi database: pastikan status masih berhasil,
--    UPDATE status_transaksi menjadi dibatalkan, isi dibatalkan_oleh
--    dan dibatalkan_pada, kembalikan stok berdasarkan detail transaksi,
--    lalu COMMIT. Pastikan pembatalan tidak dapat diproses dua kali.
--
-- D. Laporan omzet dan transaksi berhasil harus memfilter:
--    status_transaksi = 'berhasil'. Transaksi batal tetap disimpan
--    dan dapat ditampilkan terpisah.
--
-- E. Daftar POS hanya menampilkan produk status_aktif = 1 dan stok > 0.
--    Produk nonaktif tidak ditampilkan kepada kasir.
--
-- F. Batas stok menipis ditetapkan pada aplikasi: stok BETWEEN 1 AND 5.
--    Stok habis: stok = 0. Produk nonaktif dikecualikan dari peringatan.
--
-- G. Pastikan konfigurasi timezone CodeIgniter/PHP juga menggunakan
--    Asia/Jayapura. SET time_zone di atas hanya mengatur sesi SQL ini.
--
-- H. Akun Admin awal (misalnya ID S11) belum dimasukkan karena password
--    harus dibuat sebagai password hash melalui proses setup aplikasi.
-- =============================================================
