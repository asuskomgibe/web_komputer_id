CREATE DATABASE  IF NOT EXISTS `db_web_komputer_id` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_web_komputer_id`;
-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_web_komputer_id
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `barang`
--

DROP TABLE IF EXISTS `barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barang` (
  `kode_barang` char(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kategori` int unsigned DEFAULT NULL,
  `nama_barang` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `merek` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spesifikasi` text COLLATE utf8mb4_unicode_ci,
  `harga_jual` bigint unsigned NOT NULL,
  `stok` int unsigned NOT NULL DEFAULT '0',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kode_barang`),
  KEY `idx_barang_kategori_status` (`id_kategori`,`status_aktif`),
  KEY `idx_barang_nama` (`nama_barang`),
  KEY `idx_barang_merek` (`merek`),
  KEY `idx_barang_status_stok` (`status_aktif`,`stok`),
  CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang`
--

LOCK TABLES `barang` WRITE;
/*!40000 ALTER TABLE `barang` DISABLE KEYS */;
INSERT INTO `barang` VALUES ('221468',3,'Printer Epson L121','EPSON','PRINT ONLY',1780000,9,NULL,1,'2026-12-13 12:22:01','2026-12-14 01:40:32'),('336030',4,'Headset USB','Generic','Headset dengan mikrofon',125000,10,NULL,1,'2026-12-14 01:04:06','2026-12-14 01:04:06'),('470359',4,'Keyboard USB Standard','Generic','Keyboard USB kabel',75000,15,NULL,1,'2026-12-14 01:02:40','2026-12-14 01:02:40'),('877144',1,'Notebook ASUS V3607VU','ASUS','C7-240H, 16, 512, RTX4050, W+C',16800000,8,NULL,1,'2026-12-12 20:23:48','2026-12-14 01:40:32'),('941506',7,'Flashdisk 32GB',NULL,'USB Flash Drive 32GB',65000,15,NULL,1,'2026-12-14 01:04:41','2026-12-14 01:04:41'),('947211',6,'Xiaomi Mi WiFi Range Extender AC1200','Xiaomi','WiFi Range Extender AC1200',360000,19,NULL,1,'2026-12-14 00:59:11','2026-12-14 01:40:32'),('948467',4,'Mouse USB Optical','Generic','Optical USB Wired',45000,20,NULL,1,'2026-12-14 01:03:36','2026-12-14 01:03:36');
/*!40000 ALTER TABLE `barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_transaksi`
--

DROP TABLE IF EXISTS `detail_transaksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_transaksi` (
  `id_detail` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_nota` char(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_barang` char(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_urut` smallint unsigned NOT NULL,
  `nama_barang_nota` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` int unsigned NOT NULL,
  `harga_unit` bigint unsigned NOT NULL,
  `subtotal` bigint unsigned NOT NULL,
  PRIMARY KEY (`id_detail`),
  UNIQUE KEY `uq_detail_nota_barang` (`no_nota`,`kode_barang`),
  UNIQUE KEY `uq_detail_nota_urutan` (`no_nota`,`nomor_urut`),
  KEY `idx_detail_kode_barang` (`kode_barang`),
  CONSTRAINT `fk_detail_barang` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`no_nota`) REFERENCES `transaksi` (`no_nota`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `chk_detail_qty_positif` CHECK ((`qty` > 0)),
  CONSTRAINT `chk_detail_subtotal` CHECK ((`subtotal` = (`qty` * `harga_unit`)))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_transaksi`
--

LOCK TABLES `detail_transaksi` WRITE;
/*!40000 ALTER TABLE `detail_transaksi` DISABLE KEYS */;
INSERT INTO `detail_transaksi` VALUES (1,'2612-21117','877144',1,'Notebook ASUS V3607VU',1,16800000,16800000),(2,'2612-14970','877144',1,'Notebook ASUS V3607VU',1,16800000,16800000),(3,'2612-14970','221468',2,'Printer Epson L121',1,1780000,1780000),(4,'2612-14970','947211',3,'Xiaomi Mi WiFi Range Extender AC1200',1,360000,360000);
/*!40000 ALTER TABLE `detail_transaksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id_kategori` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uq_kategori_nama` (`nama_kategori`),
  KEY `idx_kategori_status` (`status_aktif`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'Laptop / Notebook',1,'2026-12-12 13:49:22','2026-12-12 13:49:22'),(2,'Komputer / PC',1,'2026-12-12 13:49:22','2026-12-12 13:49:22'),(3,'Printer',1,'2026-12-12 13:49:22','2026-12-12 13:49:22'),(4,'Aksesoris',1,'2026-12-12 13:49:22','2026-12-12 13:49:22'),(5,'Komponen Komputer',1,'2026-12-12 13:49:22','2026-12-12 13:49:22'),(6,'Jaringan',1,'2026-12-12 13:49:22','2026-12-12 13:49:22'),(7,'Penyimpanan',1,'2026-12-12 13:49:22','2026-12-12 13:49:22'),(8,'Lain-lain',1,'2026-12-12 13:49:22','2026-12-12 13:49:22');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengaturan_toko`
--

DROP TABLE IF EXISTS `pengaturan_toko`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengaturan_toko` (
  `id_pengaturan` tinyint unsigned NOT NULL,
  `nama_toko` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `zona_waktu` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Asia/Jayapura',
  `pesan_layanan` text COLLATE utf8mb4_unicode_ci,
  `ucapan_terima_kasih` text COLLATE utf8mb4_unicode_ci,
  `ketentuan_retur` text COLLATE utf8mb4_unicode_ci,
  `tanda_tangan_toko` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengaturan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengaturan_toko`
--

LOCK TABLES `pengaturan_toko` WRITE;
/*!40000 ALTER TABLE `pengaturan_toko` DISABLE KEYS */;
INSERT INTO `pengaturan_toko` VALUES (1,'MASTER COMPUTER ID',NULL,'08XX-XXXX-XXXX','08XX-XXXX-XXXX','@mastercomputerid','info@mastercomputerid.example',NULL,'Asia/Jayapura',NULL,NULL,NULL,NULL,'2026-12-12 13:38:06','2026-12-12 13:38:06');
/*!40000 ALTER TABLE `pengaturan_toko` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id_pengguna` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pengguna` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','kasir') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `uq_pengguna_username` (`username`),
  KEY `idx_pengguna_role_status` (`role`,`status_aktif`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES ('K01','kasir1','GIbran','$2y$12$15zlPvLXZW6hN0jecK9cTOLf5aNqpRcRyVeMWa4XPpwn.B/zY3wbS','kasir',1,'2026-12-13 14:25:07','2026-12-13 14:42:13'),('S11','S11','Santoso','$2y$12$KBhSeTJsefLutVJVi2C7quaGnklUigWtdz1nvKOXrbor2LNVh.bBy','admin',1,'2026-12-12 13:49:22','2026-12-12 13:49:22');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaksi`
--

DROP TABLE IF EXISTS `transaksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaksi` (
  `no_nota` char(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_transaksi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_pengguna` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode_pembayaran` enum('tunai','transfer') COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_belanja` bigint unsigned NOT NULL,
  `uang_diterima` bigint unsigned DEFAULT NULL,
  `kembalian` bigint unsigned NOT NULL DEFAULT '0',
  `status_transaksi` enum('berhasil','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'berhasil',
  `dibatalkan_oleh` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibatalkan_pada` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`no_nota`),
  KEY `idx_transaksi_tanggal` (`tanggal_transaksi`),
  KEY `idx_transaksi_pengguna_tanggal` (`id_pengguna`,`tanggal_transaksi`),
  KEY `idx_transaksi_metode_status` (`metode_pembayaran`,`status_transaksi`),
  KEY `idx_transaksi_status` (`status_transaksi`),
  KEY `idx_transaksi_dibatalkan_oleh` (`dibatalkan_oleh`),
  CONSTRAINT `fk_transaksi_dibatalkan_oleh` FOREIGN KEY (`dibatalkan_oleh`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_transaksi_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `chk_transaksi_pembayaran` CHECK ((((`metode_pembayaran` = _utf8mb4'tunai') and (`uang_diterima` is not null) and (`uang_diterima` >= `total_belanja`) and (`kembalian` = (`uang_diterima` - `total_belanja`))) or ((`metode_pembayaran` = _utf8mb4'transfer') and (`uang_diterima` is null) and (`kembalian` = 0)))),
  CONSTRAINT `chk_transaksi_status_batal` CHECK ((((`status_transaksi` = _utf8mb4'berhasil') and (`dibatalkan_oleh` is null) and (`dibatalkan_pada` is null)) or ((`status_transaksi` = _utf8mb4'dibatalkan') and (`dibatalkan_oleh` is not null) and (`dibatalkan_pada` is not null)))),
  CONSTRAINT `chk_transaksi_total_positif` CHECK ((`total_belanja` > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaksi`
--

LOCK TABLES `transaksi` WRITE;
/*!40000 ALTER TABLE `transaksi` DISABLE KEYS */;
INSERT INTO `transaksi` VALUES ('2612-14970','2026-12-14 01:40:32','S11','tunai',18940000,20000000,1060000,'berhasil',NULL,NULL,'2026-12-14 01:40:32','2026-12-14 01:40:32'),('2612-21117','2026-12-13 13:34:35','S11','tunai',16800000,20000000,3200000,'berhasil',NULL,NULL,'2026-12-13 13:34:35','2026-12-13 13:34:35');
/*!40000 ALTER TABLE `transaksi` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-18 10:58:32
