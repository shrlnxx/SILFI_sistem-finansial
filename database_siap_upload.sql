-- MariaDB dump 10.19  Distrib 10.4.27-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: silfi
-- ------------------------------------------------------
-- Server version	10.4.27-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `bidang_transactions`
--

DROP TABLE IF EXISTS `bidang_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bidang_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `bidang_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `ref_type` varchar(255) DEFAULT NULL,
  `ref_id` bigint(20) unsigned DEFAULT NULL,
  `tahun_ajaran_id` bigint(20) unsigned DEFAULT NULL,
  `nota` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bidang_transactions_bidang_id_foreign` (`bidang_id`),
  KEY `bidang_transactions_user_id_foreign` (`user_id`),
  KEY `bidang_transactions_tahun_ajaran_id_foreign` (`tahun_ajaran_id`),
  CONSTRAINT `bidang_transactions_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidangs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bidang_transactions_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajarans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bidang_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bidang_transactions`
--

LOCK TABLES `bidang_transactions` WRITE;
/*!40000 ALTER TABLE `bidang_transactions` DISABLE KEYS */;
INSERT INTO `bidang_transactions` VALUES (1,2,NULL,'TOPUP',300000.00,'2026-05-03','Pembayaran Daftar Ulang Mukim - Moch Mawahibus Shomad','Payment',1,1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(2,2,NULL,'KELUAR',75000.00,'2026-05-03','Distribusi keluar ke Haflah - Auto-distribusi DAFTAR_ULANG - Payment #1','Distribution',1,1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(3,19,NULL,'TOPUP',75000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #1','Distribution',1,1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(4,2,NULL,'KELUAR',75000.00,'2026-05-03','Distribusi keluar ke Organisasi - Auto-distribusi DAFTAR_ULANG - Payment #1','Distribution',2,1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(5,16,NULL,'TOPUP',75000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #1','Distribution',2,1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(6,2,NULL,'KELUAR',115000.00,'2026-05-03','Distribusi keluar ke Operasional Pondok - Auto-distribusi DAFTAR_ULANG - Payment #1','Distribution',3,1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(7,17,NULL,'TOPUP',115000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #1','Distribution',3,1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(8,2,NULL,'KELUAR',35000.00,'2026-05-03','Distribusi keluar ke Penjualan Kalender - Auto-distribusi DAFTAR_ULANG - Payment #1','Distribution',4,1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(9,6,NULL,'TOPUP',35000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #1','Distribution',4,1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(10,1,NULL,'TOPUP',300000.00,'2026-05-03','Pembayaran Syahriah - Moch Mawahibus Shomad','Payment',2,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(11,7,NULL,'TOPUP',30000.00,'2026-05-03','Pembayaran Ujian Semester 1 - Moch Mawahibus Shomad','Payment',2,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(12,3,NULL,'TOPUP',1600000.00,'2026-05-03','Pembayaran PSB Mukim - Moch Mawahibus Shomad','Payment',2,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(13,1,NULL,'KELUAR',10000.00,'2026-05-03','Distribusi keluar ke Madin - Auto-distribusi SYAHRIAH - Payment #2','Distribution',5,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(14,18,NULL,'TOPUP',10000.00,'2026-05-03','Distribusi masuk dari Syahriah - Auto-distribusi SYAHRIAH - Payment #2','Distribution',5,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(15,3,NULL,'KELUAR',800000.00,'2026-05-03','Distribusi keluar ke Uang Gedung - Auto-distribusi PSB - Payment #2','Distribution',6,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(16,22,NULL,'TOPUP',800000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #2','Distribution',6,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(17,3,NULL,'KELUAR',170000.00,'2026-05-03','Distribusi keluar ke Penjualan Seragam - Auto-distribusi PSB - Payment #2','Distribution',7,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(18,5,NULL,'TOPUP',170000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #2','Distribution',7,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(19,3,NULL,'KELUAR',125000.00,'2026-05-03','Distribusi keluar ke Syahriah - Auto-distribusi PSB - Payment #2','Distribution',8,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(20,1,NULL,'TOPUP',125000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #2','Distribution',8,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(21,3,NULL,'KELUAR',300000.00,'2026-05-03','Distribusi keluar ke Daftar Ulang - Auto-distribusi PSB - Payment #2','Distribution',9,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(22,2,NULL,'TOPUP',300000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #2','Distribution',9,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(23,3,NULL,'KELUAR',120000.00,'2026-05-03','Distribusi keluar ke Kartu Makan - Auto-distribusi PSB - Payment #2','Distribution',10,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(24,23,NULL,'TOPUP',120000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #2','Distribution',10,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(25,3,NULL,'KELUAR',85000.00,'2026-05-03','Distribusi keluar ke Administrasi - Auto-distribusi PSB - Payment #2','Distribution',11,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(26,8,NULL,'TOPUP',85000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #2','Distribution',11,1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(27,1,NULL,'KELUAR',100000.00,'2026-05-03','Distribusi keluar ke Perlengkapan - termin 1','Distribution',12,1,NULL,'2026-05-03 08:56:45','2026-05-03 08:56:45'),(28,9,NULL,'TOPUP',100000.00,'2026-05-03','Distribusi masuk dari Syahriah - termin 1','Distribution',12,1,NULL,'2026-05-03 08:56:45','2026-05-03 08:56:45'),(29,9,NULL,'KELUAR',50000.00,'2026-05-03','I','Expense',1,1,NULL,'2026-05-03 08:58:47','2026-05-03 08:58:47'),(30,3,NULL,'TOPUP',1600000.00,'2026-05-03','Pembayaran PSB Mukim - Rijal','Payment',3,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(31,3,NULL,'KELUAR',800000.00,'2026-05-03','Distribusi keluar ke Uang Gedung - Auto-distribusi PSB - Payment #3','Distribution',13,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(32,22,NULL,'TOPUP',800000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #3','Distribution',13,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(33,3,NULL,'KELUAR',170000.00,'2026-05-03','Distribusi keluar ke Penjualan Seragam - Auto-distribusi PSB - Payment #3','Distribution',14,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(34,5,NULL,'TOPUP',170000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #3','Distribution',14,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(35,3,NULL,'KELUAR',125000.00,'2026-05-03','Distribusi keluar ke Syahriah - Auto-distribusi PSB - Payment #3','Distribution',15,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(36,1,NULL,'TOPUP',125000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #3','Distribution',15,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(37,3,NULL,'KELUAR',300000.00,'2026-05-03','Distribusi keluar ke Daftar Ulang - Auto-distribusi PSB - Payment #3','Distribution',16,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(38,2,NULL,'TOPUP',300000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #3','Distribution',16,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(39,3,NULL,'KELUAR',120000.00,'2026-05-03','Distribusi keluar ke Kartu Makan - Auto-distribusi PSB - Payment #3','Distribution',17,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(40,23,NULL,'TOPUP',120000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #3','Distribution',17,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(41,3,NULL,'KELUAR',85000.00,'2026-05-03','Distribusi keluar ke Administrasi - Auto-distribusi PSB - Payment #3','Distribution',18,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(42,8,NULL,'TOPUP',85000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #3','Distribution',18,2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(43,7,NULL,'TOPUP',30000.00,'2026-05-03','Pembayaran Ujian Semester 1 - Rijal','Payment',4,2,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(44,2,NULL,'TOPUP',300000.00,'2026-05-03','Pembayaran Daftar Ulang Mukim - Rijal','Payment',4,2,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(45,2,NULL,'KELUAR',75000.00,'2026-05-03','Distribusi keluar ke Haflah - Auto-distribusi DAFTAR_ULANG - Payment #4','Distribution',19,2,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(46,19,NULL,'TOPUP',75000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #4','Distribution',19,2,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(47,2,NULL,'KELUAR',75000.00,'2026-05-03','Distribusi keluar ke Organisasi - Auto-distribusi DAFTAR_ULANG - Payment #4','Distribution',20,2,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(48,16,NULL,'TOPUP',75000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #4','Distribution',20,2,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(49,2,NULL,'KELUAR',115000.00,'2026-05-03','Distribusi keluar ke Operasional Pondok - Auto-distribusi DAFTAR_ULANG - Payment #4','Distribution',21,2,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(50,17,NULL,'TOPUP',115000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #4','Distribution',21,2,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(51,2,NULL,'KELUAR',35000.00,'2026-05-03','Distribusi keluar ke Penjualan Kalender - Auto-distribusi DAFTAR_ULANG - Payment #4','Distribution',22,2,NULL,'2026-05-03 09:11:34','2026-05-03 09:11:34'),(52,6,NULL,'TOPUP',35000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #4','Distribution',22,2,NULL,'2026-05-03 09:11:34','2026-05-03 09:11:34'),(53,2,NULL,'TOPUP',300000.00,'2025-05-03','Pembayaran Daftar Ulang Mukim - mahfudz','Payment',5,2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(54,2,NULL,'KELUAR',75000.00,'2026-05-03','Distribusi keluar ke Haflah - Auto-distribusi DAFTAR_ULANG - Payment #5','Distribution',23,2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(55,19,NULL,'TOPUP',75000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #5','Distribution',23,2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(56,2,NULL,'KELUAR',75000.00,'2026-05-03','Distribusi keluar ke Organisasi - Auto-distribusi DAFTAR_ULANG - Payment #5','Distribution',24,2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(57,16,NULL,'TOPUP',75000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #5','Distribution',24,2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(58,2,NULL,'KELUAR',115000.00,'2026-05-03','Distribusi keluar ke Operasional Pondok - Auto-distribusi DAFTAR_ULANG - Payment #5','Distribution',25,2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(59,17,NULL,'TOPUP',115000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #5','Distribution',25,2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(60,2,NULL,'KELUAR',35000.00,'2026-05-03','Distribusi keluar ke Penjualan Kalender - Auto-distribusi DAFTAR_ULANG - Payment #5','Distribution',26,2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(61,6,NULL,'TOPUP',35000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #5','Distribution',26,2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(62,3,NULL,'TOPUP',1600000.00,'2026-05-03','Pembayaran PSB Mukim - mahfudz','Payment',6,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(63,3,NULL,'KELUAR',800000.00,'2026-05-03','Distribusi keluar ke Uang Gedung - Auto-distribusi PSB - Payment #6','Distribution',27,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(64,22,NULL,'TOPUP',800000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #6','Distribution',27,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(65,3,NULL,'KELUAR',170000.00,'2026-05-03','Distribusi keluar ke Penjualan Seragam - Auto-distribusi PSB - Payment #6','Distribution',28,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(66,5,NULL,'TOPUP',170000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #6','Distribution',28,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(67,3,NULL,'KELUAR',125000.00,'2026-05-03','Distribusi keluar ke Syahriah - Auto-distribusi PSB - Payment #6','Distribution',29,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(68,1,NULL,'TOPUP',125000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #6','Distribution',29,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(69,3,NULL,'KELUAR',300000.00,'2026-05-03','Distribusi keluar ke Daftar Ulang - Auto-distribusi PSB - Payment #6','Distribution',30,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(70,2,NULL,'TOPUP',300000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #6','Distribution',30,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(71,3,NULL,'KELUAR',120000.00,'2026-05-03','Distribusi keluar ke Kartu Makan - Auto-distribusi PSB - Payment #6','Distribution',31,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(72,23,NULL,'TOPUP',120000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #6','Distribution',31,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(73,3,NULL,'KELUAR',85000.00,'2026-05-03','Distribusi keluar ke Administrasi - Auto-distribusi PSB - Payment #6','Distribution',32,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(74,8,NULL,'TOPUP',85000.00,'2026-05-03','Distribusi masuk dari PSB - Auto-distribusi PSB - Payment #6','Distribution',32,3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(75,7,NULL,'TOPUP',30000.00,'2026-05-03','Pembayaran Ujian Semester 1 - mahfudz','Payment',7,3,NULL,'2026-05-03 09:16:34','2026-05-03 09:16:34'),(76,7,NULL,'TOPUP',30000.00,'2026-05-03','Pembayaran Ujian Semester 1 - mahfudz','Payment',8,3,NULL,'2026-05-03 09:16:58','2026-05-03 09:16:58'),(77,2,NULL,'TOPUP',300000.00,'2026-05-03','Pembayaran Daftar Ulang Mukim - Moch Mawahibus Shomad','Payment',9,3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(78,2,NULL,'KELUAR',75000.00,'2026-05-03','Distribusi keluar ke Haflah - Auto-distribusi DAFTAR_ULANG - Payment #9','Distribution',33,3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(79,19,NULL,'TOPUP',75000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #9','Distribution',33,3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(80,2,NULL,'KELUAR',75000.00,'2026-05-03','Distribusi keluar ke Organisasi - Auto-distribusi DAFTAR_ULANG - Payment #9','Distribution',34,3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(81,16,NULL,'TOPUP',75000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #9','Distribution',34,3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(82,2,NULL,'KELUAR',115000.00,'2026-05-03','Distribusi keluar ke Operasional Pondok - Auto-distribusi DAFTAR_ULANG - Payment #9','Distribution',35,3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(83,17,NULL,'TOPUP',115000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #9','Distribution',35,3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(84,2,NULL,'KELUAR',35000.00,'2026-05-03','Distribusi keluar ke Penjualan Kalender - Auto-distribusi DAFTAR_ULANG - Payment #9','Distribution',36,3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(85,6,NULL,'TOPUP',35000.00,'2026-05-03','Distribusi masuk dari Daftar Ulang - Auto-distribusi DAFTAR_ULANG - Payment #9','Distribution',36,3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24');
/*!40000 ALTER TABLE `bidang_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bidangs`
--

DROP TABLE IF EXISTS `bidangs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bidangs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_bidang` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `in_coa_id` varchar(255) DEFAULT NULL,
  `out_coa_id` varchar(255) DEFAULT NULL,
  `dana_coa_id` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `saldo` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bidangs_in_coa_id_foreign` (`in_coa_id`),
  KEY `bidangs_out_coa_id_foreign` (`out_coa_id`),
  KEY `bidangs_dana_coa_id_foreign` (`dana_coa_id`),
  CONSTRAINT `bidangs_dana_coa_id_foreign` FOREIGN KEY (`dana_coa_id`) REFERENCES `coas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bidangs_in_coa_id_foreign` FOREIGN KEY (`in_coa_id`) REFERENCES `coas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bidangs_out_coa_id_foreign` FOREIGN KEY (`out_coa_id`) REFERENCES `coas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bidangs`
--

LOCK TABLES `bidangs` WRITE;
/*!40000 ALTER TABLE `bidangs` DISABLE KEYS */;
INSERT INTO `bidangs` VALUES (1,'Syahriah','REVENUE','4101',NULL,NULL,NULL,565000.00,'2026-04-12 02:22:50','2026-05-03 09:16:11'),(2,'Daftar Ulang','MIX','4102',NULL,NULL,NULL,900000.00,'2026-04-12 02:22:50','2026-05-03 09:24:24'),(3,'PSB','MIX','4103',NULL,NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 09:16:11'),(4,'Bantuan','MIX','4104','5115',NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),(5,'Penjualan Seragam','MIX','4105','5111',NULL,NULL,510000.00,'2026-04-12 02:22:50','2026-05-03 09:16:11'),(6,'Penjualan Kalender','MIX','4106','5112',NULL,NULL,140000.00,'2026-04-12 02:22:50','2026-05-03 09:24:24'),(7,'Ujian & Buku','MIX','4107',NULL,NULL,NULL,120000.00,'2026-04-12 02:22:50','2026-05-03 09:16:58'),(8,'Administrasi','COST',NULL,'5101',NULL,NULL,255000.00,'2026-04-12 02:22:50','2026-05-03 09:16:11'),(9,'Perlengkapan','COST',NULL,'5102',NULL,NULL,50000.00,'2026-04-12 02:22:50','2026-05-03 08:58:47'),(10,'Pendidikan','COST',NULL,'5103',NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),(11,'Keamanan','COST',NULL,'5104',NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),(12,'Media','COST',NULL,'5105',NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),(13,'Humas','COST',NULL,'5106',NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),(14,'Kesehatan','COST',NULL,'5107',NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),(15,'Kebersihan','COST',NULL,'5108',NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),(16,'Organisasi','COST',NULL,'5109',NULL,NULL,300000.00,'2026-04-12 02:22:50','2026-05-03 09:24:24'),(17,'Operasional Pondok','COST',NULL,'5110',NULL,NULL,460000.00,'2026-04-12 02:22:50','2026-05-03 09:24:24'),(18,'Madin','COST',NULL,'5113',NULL,NULL,10000.00,'2026-04-12 02:22:50','2026-05-03 08:55:53'),(19,'Haflah','COST',NULL,'5114',NULL,NULL,300000.00,'2026-04-12 02:22:50','2026-05-03 09:24:24'),(20,'BPH','COST',NULL,'5116',NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),(21,'Lain-lain','COST',NULL,'5117',NULL,NULL,0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),(22,'Uang Gedung','COST',NULL,'5118',NULL,NULL,2400000.00,'2026-04-12 02:22:50','2026-05-03 09:16:11'),(23,'Kartu Makan','COST',NULL,'5119',NULL,NULL,360000.00,'2026-04-12 02:22:50','2026-05-03 09:16:11');
/*!40000 ALTER TABLE `bidangs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coas`
--

DROP TABLE IF EXISTS `coas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coas` (
  `id` varchar(255) NOT NULL,
  `coa_name` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `normal` enum('DEBIT','CREDIT') NOT NULL,
  `saldo` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coas`
--

LOCK TABLES `coas` WRITE;
/*!40000 ALTER TABLE `coas` DISABLE KEYS */;
INSERT INTO `coas` VALUES ('1101','Kas Utama','ASSET','CASH','DEBIT',6370000.00,'2026-04-12 02:22:50','2026-05-03 09:24:24'),('3101','Distribusi Syahriah','EKUITAS','DISTRIBUSI','DEBIT',0.00,'2026-04-13 09:55:24','2026-05-03 08:54:52'),('4101','Pendapatan Syahriah','INCOME','REVENUE','CREDIT',300000.00,'2026-04-12 02:22:50','2026-05-03 08:55:53'),('4102','Pendapatan Daftar Ulang','INCOME','REVENUE','CREDIT',1200000.00,'2026-04-12 02:22:50','2026-05-03 09:24:24'),('4103','Pendapatan PSB','INCOME','REVENUE','CREDIT',4800000.00,'2026-04-12 02:22:50','2026-05-03 09:16:11'),('4104','Pendapatan Bantuan','INCOME','REVENUE','CREDIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('4105','Pendapatan Penjualan Seragam','INCOME','REVENUE','CREDIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('4106','Pendapatan Penjualan Kalender','INCOME','REVENUE','CREDIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('4107','Pendapatan Administrasi','PENDAPATAN','REVENUE','CREDIT',120000.00,'2026-04-12 02:22:50','2026-05-03 09:16:58'),('4108','LAIN','PENDAPATAN','REVENUE','DEBIT',0.00,'2026-05-03 00:33:28','2026-05-03 08:54:52'),('5101','Beban Administrasi','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5102','Beban Perlengkapan','EXPENSE','COST','DEBIT',50000.00,'2026-04-12 02:22:50','2026-05-03 08:58:47'),('5103','Beban Pendidikan','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5104','Beban Keamanan','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5105','Beban Media','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5106','Beban Humas','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5107','Beban Kesehatan','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5108','Beban Kebersihan','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5109','Beban Organisasi','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5110','Beban Operasional Pondok','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5111','HPP Seragam','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5112','HPP Kalender','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5113','Beban Madin','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5114','Beban Haflah','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5115','Beban Bantuan','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5116','Beban BPH','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5117','Beban Lain-lain','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5118','Beban Uang Gedung','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52'),('5119','Beban Kartu Makan','EXPENSE','COST','DEBIT',0.00,'2026-04-12 02:22:50','2026-05-03 08:54:52');
/*!40000 ALTER TABLE `coas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `distribution_rules`
--

DROP TABLE IF EXISTS `distribution_rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `distribution_rules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rule_group` varchar(255) NOT NULL,
  `source_bidang_id` bigint(20) unsigned NOT NULL,
  `target_bidang_id` bigint(20) unsigned NOT NULL,
  `mode` varchar(255) NOT NULL,
  `value` decimal(20,10) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `distribution_rules_source_bidang_id_foreign` (`source_bidang_id`),
  KEY `distribution_rules_target_bidang_id_foreign` (`target_bidang_id`),
  CONSTRAINT `distribution_rules_source_bidang_id_foreign` FOREIGN KEY (`source_bidang_id`) REFERENCES `bidangs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `distribution_rules_target_bidang_id_foreign` FOREIGN KEY (`target_bidang_id`) REFERENCES `bidangs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `distribution_rules`
--

LOCK TABLES `distribution_rules` WRITE;
/*!40000 ALTER TABLE `distribution_rules` DISABLE KEYS */;
INSERT INTO `distribution_rules` VALUES (7,'PSB',3,22,'PERCENT',50.0000000000,0,'2026-04-15 09:45:50','2026-05-03 07:54:55'),(8,'PSB',3,5,'PERCENT',10.6250000000,0,'2026-04-15 09:46:46','2026-05-03 08:06:37'),(9,'PSB',3,1,'PERCENT',7.8125000000,0,'2026-04-15 09:47:16','2026-05-03 08:06:57'),(10,'PSB',3,2,'PERCENT',18.7500000000,0,'2026-04-15 09:48:50','2026-04-15 09:48:50'),(11,'PSB',3,23,'PERCENT',7.5000000000,0,'2026-04-15 09:49:15','2026-04-15 09:49:47'),(12,'PSB',3,8,'PERCENT',5.3125000000,0,'2026-04-15 10:23:59','2026-05-03 08:07:28'),(14,'DAFTAR_ULANG',2,19,'PERCENT',25.0000000000,0,'2026-05-03 08:16:50','2026-05-03 08:16:50'),(16,'DAFTAR_ULANG',2,16,'PERCENT',25.0000000000,0,'2026-05-03 08:17:36','2026-05-03 08:17:36'),(18,'DAFTAR_ULANG',2,17,'PERCENT',38.3333333333,0,'2026-05-03 08:18:22','2026-05-03 08:29:10'),(19,'DAFTAR_ULANG',2,6,'PERCENT',11.6666666667,0,'2026-05-03 08:29:53','2026-05-03 08:29:53'),(20,'SYAHRIAH',1,18,'FIX',10000.0000000000,0,'2026-05-03 08:34:44','2026-05-03 08:34:44');
/*!40000 ALTER TABLE `distribution_rules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `distributions`
--

DROP TABLE IF EXISTS `distributions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `distributions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `mode` varchar(255) NOT NULL,
  `source_bidang_id` bigint(20) unsigned DEFAULT NULL,
  `source_coa_id` varchar(255) DEFAULT NULL,
  `bidang_id` bigint(20) unsigned NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `ref_type` varchar(255) DEFAULT NULL,
  `ref_id` bigint(20) unsigned DEFAULT NULL,
  `tahun_ajaran_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `distributions_source_bidang_id_foreign` (`source_bidang_id`),
  KEY `distributions_bidang_id_foreign` (`bidang_id`),
  KEY `distributions_tahun_ajaran_id_foreign` (`tahun_ajaran_id`),
  KEY `distributions_user_id_foreign` (`user_id`),
  KEY `distributions_source_coa_id_foreign` (`source_coa_id`),
  CONSTRAINT `distributions_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidangs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `distributions_source_bidang_id_foreign` FOREIGN KEY (`source_bidang_id`) REFERENCES `bidangs` (`id`) ON DELETE SET NULL,
  CONSTRAINT `distributions_source_coa_id_foreign` FOREIGN KEY (`source_coa_id`) REFERENCES `coas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `distributions_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajarans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `distributions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `distributions`
--

LOCK TABLES `distributions` WRITE;
/*!40000 ALTER TABLE `distributions` DISABLE KEYS */;
INSERT INTO `distributions` VALUES (1,'2026-05-03','AUTO',2,NULL,19,75000.00,'Auto-distribusi DAFTAR_ULANG - Payment #1','Payment',1,1,1,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(2,'2026-05-03','AUTO',2,NULL,16,75000.00,'Auto-distribusi DAFTAR_ULANG - Payment #1','Payment',1,1,1,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(3,'2026-05-03','AUTO',2,NULL,17,115000.00,'Auto-distribusi DAFTAR_ULANG - Payment #1','Payment',1,1,1,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(4,'2026-05-03','AUTO',2,NULL,6,35000.00,'Auto-distribusi DAFTAR_ULANG - Payment #1','Payment',1,1,1,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(5,'2026-05-03','AUTO',1,NULL,18,10000.00,'Auto-distribusi SYAHRIAH - Payment #2','Payment',2,1,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(6,'2026-05-03','AUTO',3,NULL,22,800000.00,'Auto-distribusi PSB - Payment #2','Payment',2,1,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(7,'2026-05-03','AUTO',3,NULL,5,170000.00,'Auto-distribusi PSB - Payment #2','Payment',2,1,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(8,'2026-05-03','AUTO',3,NULL,1,125000.00,'Auto-distribusi PSB - Payment #2','Payment',2,1,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(9,'2026-05-03','AUTO',3,NULL,2,300000.00,'Auto-distribusi PSB - Payment #2','Payment',2,1,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(10,'2026-05-03','AUTO',3,NULL,23,120000.00,'Auto-distribusi PSB - Payment #2','Payment',2,1,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(11,'2026-05-03','AUTO',3,NULL,8,85000.00,'Auto-distribusi PSB - Payment #2','Payment',2,1,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(12,'2026-05-03','MANUAL',1,NULL,9,100000.00,'termin 1','Manual',9,1,1,'2026-05-03 08:56:45','2026-05-03 08:56:45'),(13,'2026-05-03','AUTO',3,NULL,22,800000.00,'Auto-distribusi PSB - Payment #3','Payment',3,2,1,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(14,'2026-05-03','AUTO',3,NULL,5,170000.00,'Auto-distribusi PSB - Payment #3','Payment',3,2,1,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(15,'2026-05-03','AUTO',3,NULL,1,125000.00,'Auto-distribusi PSB - Payment #3','Payment',3,2,1,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(16,'2026-05-03','AUTO',3,NULL,2,300000.00,'Auto-distribusi PSB - Payment #3','Payment',3,2,1,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(17,'2026-05-03','AUTO',3,NULL,23,120000.00,'Auto-distribusi PSB - Payment #3','Payment',3,2,1,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(18,'2026-05-03','AUTO',3,NULL,8,85000.00,'Auto-distribusi PSB - Payment #3','Payment',3,2,1,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(19,'2026-05-03','AUTO',2,NULL,19,75000.00,'Auto-distribusi DAFTAR_ULANG - Payment #4','Payment',4,2,1,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(20,'2026-05-03','AUTO',2,NULL,16,75000.00,'Auto-distribusi DAFTAR_ULANG - Payment #4','Payment',4,2,1,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(21,'2026-05-03','AUTO',2,NULL,17,115000.00,'Auto-distribusi DAFTAR_ULANG - Payment #4','Payment',4,2,1,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(22,'2026-05-03','AUTO',2,NULL,6,35000.00,'Auto-distribusi DAFTAR_ULANG - Payment #4','Payment',4,2,1,'2026-05-03 09:11:34','2026-05-03 09:11:34'),(23,'2026-05-03','AUTO',2,NULL,19,75000.00,'Auto-distribusi DAFTAR_ULANG - Payment #5','Payment',5,2,1,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(24,'2026-05-03','AUTO',2,NULL,16,75000.00,'Auto-distribusi DAFTAR_ULANG - Payment #5','Payment',5,2,1,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(25,'2026-05-03','AUTO',2,NULL,17,115000.00,'Auto-distribusi DAFTAR_ULANG - Payment #5','Payment',5,2,1,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(26,'2026-05-03','AUTO',2,NULL,6,35000.00,'Auto-distribusi DAFTAR_ULANG - Payment #5','Payment',5,2,1,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(27,'2026-05-03','AUTO',3,NULL,22,800000.00,'Auto-distribusi PSB - Payment #6','Payment',6,3,1,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(28,'2026-05-03','AUTO',3,NULL,5,170000.00,'Auto-distribusi PSB - Payment #6','Payment',6,3,1,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(29,'2026-05-03','AUTO',3,NULL,1,125000.00,'Auto-distribusi PSB - Payment #6','Payment',6,3,1,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(30,'2026-05-03','AUTO',3,NULL,2,300000.00,'Auto-distribusi PSB - Payment #6','Payment',6,3,1,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(31,'2026-05-03','AUTO',3,NULL,23,120000.00,'Auto-distribusi PSB - Payment #6','Payment',6,3,1,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(32,'2026-05-03','AUTO',3,NULL,8,85000.00,'Auto-distribusi PSB - Payment #6','Payment',6,3,1,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(33,'2026-05-03','AUTO',2,NULL,19,75000.00,'Auto-distribusi DAFTAR_ULANG - Payment #9','Payment',9,3,1,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(34,'2026-05-03','AUTO',2,NULL,16,75000.00,'Auto-distribusi DAFTAR_ULANG - Payment #9','Payment',9,3,1,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(35,'2026-05-03','AUTO',2,NULL,17,115000.00,'Auto-distribusi DAFTAR_ULANG - Payment #9','Payment',9,3,1,'2026-05-03 09:24:24','2026-05-03 09:24:24'),(36,'2026-05-03','AUTO',2,NULL,6,35000.00,'Auto-distribusi DAFTAR_ULANG - Payment #9','Payment',9,3,1,'2026-05-03 09:24:24','2026-05-03 09:24:24');
/*!40000 ALTER TABLE `distributions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `bidang_id` bigint(20) unsigned DEFAULT NULL,
  `coa_id` varchar(255) DEFAULT NULL,
  `kas_coa_id` varchar(255) DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `nota` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `tahun_ajaran_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_bidang_id_foreign` (`bidang_id`),
  KEY `expenses_user_id_foreign` (`user_id`),
  KEY `expenses_tahun_ajaran_id_foreign` (`tahun_ajaran_id`),
  KEY `expenses_coa_id_foreign` (`coa_id`),
  CONSTRAINT `expenses_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidangs` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expenses_coa_id_foreign` FOREIGN KEY (`coa_id`) REFERENCES `coas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expenses_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajarans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expenses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
INSERT INTO `expenses` VALUES (1,'2026-05-03','bidang',9,'5102',NULL,50000.00,'I',NULL,1,1,'2026-05-03 08:58:47','2026-05-03 08:58:47');
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `incomes`
--

DROP TABLE IF EXISTS `incomes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `incomes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `source` varchar(255) DEFAULT NULL,
  `ref_id` bigint(20) unsigned DEFAULT NULL,
  `ref_type` varchar(255) DEFAULT NULL,
  `coa_id` varchar(255) DEFAULT NULL,
  `kas_coa_id` varchar(255) DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tahun_ajaran_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `incomes_tahun_ajaran_id_foreign` (`tahun_ajaran_id`),
  KEY `incomes_user_id_foreign` (`user_id`),
  CONSTRAINT `incomes_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajarans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `incomes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `incomes`
--

LOCK TABLES `incomes` WRITE;
/*!40000 ALTER TABLE `incomes` DISABLE KEYS */;
INSERT INTO `incomes` VALUES (1,'payment',1,'Payment','4102','1101',300000.00,'Pembayaran Daftar Ulang Mukim - Moch Mawahibus Shomad',1,1,'2026-05-03','2026-05-03 08:55:08','2026-05-03 08:55:08'),(2,'payment',2,'Payment','4101','1101',300000.00,'Pembayaran Syahriah - Moch Mawahibus Shomad',1,1,'2026-05-03','2026-05-03 08:55:53','2026-05-03 08:55:53'),(3,'payment',2,'Payment','4107','1101',30000.00,'Pembayaran Ujian Semester 1 - Moch Mawahibus Shomad',1,1,'2026-05-03','2026-05-03 08:55:53','2026-05-03 08:55:53'),(4,'payment',2,'Payment','4103','1101',1600000.00,'Pembayaran PSB Mukim - Moch Mawahibus Shomad',1,1,'2026-05-03','2026-05-03 08:55:53','2026-05-03 08:55:53'),(5,'payment',3,'Payment','4103','1101',1600000.00,'Pembayaran PSB Mukim - Rijal',2,1,'2026-05-03','2026-05-03 09:11:02','2026-05-03 09:11:02'),(6,'payment',4,'Payment','4107','1101',30000.00,'Pembayaran Ujian Semester 1 - Rijal',2,1,'2026-05-03','2026-05-03 09:11:33','2026-05-03 09:11:33'),(7,'payment',4,'Payment','4102','1101',300000.00,'Pembayaran Daftar Ulang Mukim - Rijal',2,1,'2026-05-03','2026-05-03 09:11:33','2026-05-03 09:11:33'),(8,'payment',5,'Payment','4102','1101',300000.00,'Pembayaran Daftar Ulang Mukim - mahfudz',2,1,'2025-05-03','2026-05-03 09:14:54','2026-05-03 09:14:54'),(9,'payment',6,'Payment','4103','1101',1600000.00,'Pembayaran PSB Mukim - mahfudz',3,1,'2026-05-03','2026-05-03 09:16:11','2026-05-03 09:16:11'),(10,'payment',7,'Payment','4107','1101',30000.00,'Pembayaran Ujian Semester 1 - mahfudz',3,1,'2026-05-03','2026-05-03 09:16:34','2026-05-03 09:16:34'),(11,'payment',8,'Payment','4107','1101',30000.00,'Pembayaran Ujian Semester 1 - mahfudz',3,1,'2026-05-03','2026-05-03 09:16:58','2026-05-03 09:16:58'),(12,'payment',9,'Payment','4102','1101',300000.00,'Pembayaran Daftar Ulang Mukim - Moch Mawahibus Shomad',3,1,'2026-05-03','2026-05-03 09:24:24','2026-05-03 09:24:24');
/*!40000 ALTER TABLE `incomes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `journals`
--

DROP TABLE IF EXISTS `journals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `journals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `debit_coa_id` varchar(255) DEFAULT NULL,
  `credit_coa_id` varchar(255) DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `ref_type` varchar(255) DEFAULT NULL,
  `ref_id` bigint(20) unsigned DEFAULT NULL,
  `tahun_ajaran_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `journals_tahun_ajaran_id_foreign` (`tahun_ajaran_id`),
  KEY `journals_debit_coa_id_foreign` (`debit_coa_id`),
  KEY `journals_credit_coa_id_foreign` (`credit_coa_id`),
  CONSTRAINT `journals_credit_coa_id_foreign` FOREIGN KEY (`credit_coa_id`) REFERENCES `coas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `journals_debit_coa_id_foreign` FOREIGN KEY (`debit_coa_id`) REFERENCES `coas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `journals_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajarans` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `journals`
--

LOCK TABLES `journals` WRITE;
/*!40000 ALTER TABLE `journals` DISABLE KEYS */;
INSERT INTO `journals` VALUES (1,'2026-05-03','1101','4102',300000.00,'Pembayaran Daftar Ulang Mukim - Moch Mawahibus Shomad','Payment',1,1,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(2,'2026-05-03','1101','4101',300000.00,'Pembayaran Syahriah - Moch Mawahibus Shomad','Payment',2,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(3,'2026-05-03','1101','4107',30000.00,'Pembayaran Ujian Semester 1 - Moch Mawahibus Shomad','Payment',2,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(4,'2026-05-03','1101','4103',1600000.00,'Pembayaran PSB Mukim - Moch Mawahibus Shomad','Payment',2,1,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(5,'2026-05-03','5102','1101',50000.00,'Pengeluaran Bidang Perlengkapan - I','Expense',1,1,'2026-05-03 08:58:47','2026-05-03 08:58:47'),(6,'2026-05-03','1101','4103',1600000.00,'Pembayaran PSB Mukim - Rijal','Payment',3,2,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(7,'2026-05-03','1101','4107',30000.00,'Pembayaran Ujian Semester 1 - Rijal','Payment',4,2,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(8,'2026-05-03','1101','4102',300000.00,'Pembayaran Daftar Ulang Mukim - Rijal','Payment',4,2,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(9,'2026-05-03','1101','4102',300000.00,'Pembayaran Daftar Ulang Mukim - mahfudz','Payment',5,2,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(10,'2026-05-03','1101','4103',1600000.00,'Pembayaran PSB Mukim - mahfudz','Payment',6,3,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(11,'2026-05-03','1101','4107',30000.00,'Pembayaran Ujian Semester 1 - mahfudz','Payment',7,3,'2026-05-03 09:16:34','2026-05-03 09:16:34'),(12,'2026-05-03','1101','4107',30000.00,'Pembayaran Ujian Semester 1 - mahfudz','Payment',8,3,'2026-05-03 09:16:58','2026-05-03 09:16:58'),(13,'2026-05-03','1101','4102',300000.00,'Pembayaran Daftar Ulang Mukim - Moch Mawahibus Shomad','Payment',9,3,'2026-05-03 09:24:24','2026-05-03 09:24:24');
/*!40000 ALTER TABLE `journals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_04_11_141055_create_coas_table',1),(5,'2026_04_11_141055_create_tahun_ajarans_table',1),(6,'2026_04_11_141056_create_bidangs_table',1),(7,'2026_04_11_141057_create_santris_table',1),(8,'2026_04_11_141057_create_syahriah_categories_table',1),(9,'2026_04_11_141058_create_payment_types_table',1),(10,'2026_04_11_141059_create_payments_table',1),(11,'2026_04_11_141060_create_payment_items_table',1),(12,'2026_04_11_141100_create_products_table',1),(13,'2026_04_11_141100_create_sales_table',1),(14,'2026_04_11_141101_create_sale_items_table',1),(15,'2026_04_11_141103_create_expenses_table',1),(16,'2026_04_11_141103_create_incomes_table',1),(17,'2026_04_11_141105_create_distribution_rules_table',1),(18,'2026_04_11_141106_create_distributions_table',1),(19,'2026_04_11_141107_create_bidang_transactions_table',1),(20,'2026_04_11_141108_create_journals_table',1),(21,'2026_04_11_141109_create_rabs_table',1),(22,'2026_04_11_141345_add_role_and_bidang_to_users_table',1),(23,'2026_04_12_155924_add_source_coa_id_to_distributions_table',2),(24,'2026_04_12_161333_alter_rabs_table_match_controller',3),(25,'2026_05_03_144404_update_value_precision_in_distribution_rules_table',4),(26,'2026_05_03_163123_add_is_psb_lunas_to_santris_table',5);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_items`
--

DROP TABLE IF EXISTS `payment_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `payment_id` bigint(20) unsigned NOT NULL,
  `payment_type_id` bigint(20) unsigned NOT NULL,
  `nama_item` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `bulan_hijriyah` varchar(255) DEFAULT NULL,
  `tahun_hijriyah` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_items_payment_id_foreign` (`payment_id`),
  KEY `payment_items_payment_type_id_foreign` (`payment_type_id`),
  CONSTRAINT `payment_items_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payment_items_payment_type_id_foreign` FOREIGN KEY (`payment_type_id`) REFERENCES `payment_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_items`
--

LOCK TABLES `payment_items` WRITE;
/*!40000 ALTER TABLE `payment_items` DISABLE KEYS */;
INSERT INTO `payment_items` VALUES (1,1,2,'Daftar Ulang Mukim',300000.00,NULL,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(2,2,1,'Syahriah Syawal 1447',100000.00,'Syawal','1447','2026-05-03 08:55:53','2026-05-03 08:55:53'),(3,2,1,'Syahriah Dzulqaidah 1447',100000.00,'Dzulqaidah','1447','2026-05-03 08:55:53','2026-05-03 08:55:53'),(4,2,1,'Syahriah Dzulhijjah 1447',100000.00,'Dzulhijjah','1447','2026-05-03 08:55:53','2026-05-03 08:55:53'),(5,2,4,'Ujian Semester Genap 1447',15000.00,'Genap','1447','2026-05-03 08:55:53','2026-05-03 08:55:53'),(6,2,4,'Ujian Semester Ganjil 1447',15000.00,'Ganjil','1447','2026-05-03 08:55:53','2026-05-03 08:55:53'),(7,2,3,'PSB Mukim',1600000.00,NULL,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(8,3,3,'PSB Mukim',1600000.00,NULL,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(9,4,4,'Ujian Semester Ganjil 1446',15000.00,'Ganjil','1446','2026-05-03 09:11:33','2026-05-03 09:11:33'),(10,4,4,'Ujian Semester Genap 1446',15000.00,'Genap','1446','2026-05-03 09:11:33','2026-05-03 09:11:33'),(11,4,2,'Daftar Ulang Mukim',300000.00,NULL,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(12,5,2,'Daftar Ulang Mukim',300000.00,NULL,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(13,6,3,'PSB Mukim',1600000.00,NULL,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(14,7,4,'Ujian Semester Ganjil 1447',15000.00,'Ganjil','1447','2026-05-03 09:16:34','2026-05-03 09:16:34'),(15,7,4,'Ujian Semester Genap 1447',15000.00,'Genap','1447','2026-05-03 09:16:34','2026-05-03 09:16:34'),(16,8,4,'Ujian Semester Ganjil 1446',15000.00,'Ganjil','1446','2026-05-03 09:16:58','2026-05-03 09:16:58'),(17,8,4,'Ujian Semester Genap 1446',15000.00,'Genap','1446','2026-05-03 09:16:58','2026-05-03 09:16:58'),(18,9,2,'Daftar Ulang Mukim',300000.00,NULL,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24');
/*!40000 ALTER TABLE `payment_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_types`
--

DROP TABLE IF EXISTS `payment_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `group` varchar(255) DEFAULT NULL,
  `nominal_default` decimal(15,2) NOT NULL DEFAULT 0.00,
  `butuh_bulan` tinyint(1) NOT NULL DEFAULT 0,
  `bisa_cicil` tinyint(1) NOT NULL DEFAULT 0,
  `kategori` varchar(255) DEFAULT NULL,
  `rule_group` varchar(255) DEFAULT NULL,
  `kas_coa_id` varchar(255) DEFAULT NULL,
  `income_coa_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_types_kas_coa_id_foreign` (`kas_coa_id`),
  KEY `payment_types_income_coa_id_foreign` (`income_coa_id`),
  CONSTRAINT `payment_types_income_coa_id_foreign` FOREIGN KEY (`income_coa_id`) REFERENCES `coas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payment_types_kas_coa_id_foreign` FOREIGN KEY (`kas_coa_id`) REFERENCES `coas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_types`
--

LOCK TABLES `payment_types` WRITE;
/*!40000 ALTER TABLE `payment_types` DISABLE KEYS */;
INSERT INTO `payment_types` VALUES (1,'Syahriah',NULL,0.00,1,0,'SYAHRIAH','SYAHRIAH','1101','4101','2026-04-12 02:22:52','2026-04-12 02:22:52'),(2,'Daftar Ulang Mukim',NULL,300000.00,0,1,'DAFTAR_ULANG','DAFTAR_ULANG','1101','4102','2026-04-12 02:22:52','2026-05-03 07:28:49'),(3,'PSB Mukim','PSB',1600000.00,0,1,'PSB','PSB','1101','4103','2026-04-12 02:22:52','2026-05-03 07:28:49'),(4,'Ujian Semester 1',NULL,15000.00,0,0,'UJIAN',NULL,'1101','4107','2026-04-12 02:22:52','2026-05-03 07:28:49'),(5,'Ujian Semester 2',NULL,15000.00,0,0,'UJIAN',NULL,'1101','4107','2026-04-12 02:22:52','2026-05-03 07:28:49'),(6,'PSB Non Mukim','PSB',550000.00,0,0,'PSB',NULL,'1101','4103','2026-04-13 03:09:36','2026-05-03 07:28:49'),(7,'Daftar Ulang Non Mukim',NULL,150000.00,0,0,'DAFTAR_ULANG',NULL,'1101','4102','2026-04-15 08:39:19','2026-05-03 07:28:49');
/*!40000 ALTER TABLE `payment_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `santri_id` bigint(20) unsigned NOT NULL,
  `payment_type_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `tanggal` date NOT NULL,
  `bulan` varchar(255) DEFAULT NULL,
  `metode_bayar` varchar(255) NOT NULL DEFAULT 'CASH',
  `tahun_ajaran_id` bigint(20) unsigned DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_santri_id_foreign` (`santri_id`),
  KEY `payments_payment_type_id_foreign` (`payment_type_id`),
  KEY `payments_user_id_foreign` (`user_id`),
  KEY `payments_tahun_ajaran_id_foreign` (`tahun_ajaran_id`),
  CONSTRAINT `payments_payment_type_id_foreign` FOREIGN KEY (`payment_type_id`) REFERENCES `payment_types` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_santri_id_foreign` FOREIGN KEY (`santri_id`) REFERENCES `santris` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajarans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,7,2,1,300000.00,'2026-05-03',NULL,'CASH',1,NULL,'2026-05-03 08:55:08','2026-05-03 08:55:08'),(2,7,1,1,1930000.00,'2026-05-03',NULL,'CASH',1,NULL,'2026-05-03 08:55:53','2026-05-03 08:55:53'),(3,11,3,1,1600000.00,'2026-05-03',NULL,'CASH',2,NULL,'2026-05-03 09:11:02','2026-05-03 09:11:02'),(4,11,4,1,330000.00,'2026-05-03',NULL,'CASH',2,NULL,'2026-05-03 09:11:33','2026-05-03 09:11:33'),(5,12,2,1,300000.00,'2025-05-03',NULL,'CASH',2,NULL,'2026-05-03 09:14:54','2026-05-03 09:14:54'),(6,12,3,1,1600000.00,'2026-05-03',NULL,'CASH',3,NULL,'2026-05-03 09:16:11','2026-05-03 09:16:11'),(7,12,4,1,30000.00,'2026-05-03',NULL,'CASH',3,NULL,'2026-05-03 09:16:34','2026-05-03 09:16:34'),(8,12,4,1,30000.00,'2026-05-03',NULL,'CASH',3,NULL,'2026-05-03 09:16:58','2026-05-03 09:16:58'),(9,7,2,1,300000.00,'2026-05-03',NULL,'CASH',3,NULL,'2026-05-03 09:24:24','2026-05-03 09:24:24');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `satuan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'KOPYAH',15000.00,978,'PCS','2026-04-12 02:42:14','2026-05-03 08:37:21'),(2,'Sarung PPS',70000.00,998,'pcs','2026-04-13 05:26:16','2026-04-13 05:28:07'),(3,'Baju PPS',85000.00,996,'pcs','2026-04-13 08:21:55','2026-05-03 00:44:39'),(4,'KAlender',35000.00,997,'pcs','2026-04-14 20:56:42','2026-05-03 00:26:04'),(5,'BSKS',10000.00,98,'PCS','2026-04-15 09:14:41','2026-04-15 09:16:51');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rabs`
--

DROP TABLE IF EXISTS `rabs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rabs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `bidang_id` bigint(20) unsigned NOT NULL,
  `tahun_ajaran_id` bigint(20) unsigned NOT NULL,
  `total_rab` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('UNFUNDED','PARTIAL','FULL') NOT NULL DEFAULT 'UNFUNDED',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rabs_bidang_id_foreign` (`bidang_id`),
  KEY `rabs_tahun_ajaran_id_foreign` (`tahun_ajaran_id`),
  KEY `rabs_user_id_foreign` (`user_id`),
  CONSTRAINT `rabs_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidangs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rabs_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajarans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rabs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rabs`
--

LOCK TABLES `rabs` WRITE;
/*!40000 ALTER TABLE `rabs` DISABLE KEYS */;
/*!40000 ALTER TABLE `rabs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sale_items`
--

DROP TABLE IF EXISTS `sale_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sale_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_items_sale_id_foreign` (`sale_id`),
  KEY `sale_items_product_id_foreign` (`product_id`),
  CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_items`
--

LOCK TABLES `sale_items` WRITE;
/*!40000 ALTER TABLE `sale_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `sale_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `total` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `tahun_ajaran_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_user_id_foreign` (`user_id`),
  KEY `sales_tahun_ajaran_id_foreign` (`tahun_ajaran_id`),
  CONSTRAINT `sales_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajarans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `santris`
--

DROP TABLE IF EXISTS `santris`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `santris` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nis` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tipe_santri` varchar(255) DEFAULT NULL,
  `kategori_piutang` varchar(255) DEFAULT NULL,
  `angkatan` varchar(255) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `bulan_hijri_masuk` varchar(255) DEFAULT NULL,
  `tahun_hijri_masuk` varchar(255) DEFAULT NULL,
  `kamar` varchar(255) DEFAULT NULL,
  `status` enum('aktif','alumni','keluar') NOT NULL DEFAULT 'aktif',
  `is_psb_lunas` tinyint(1) NOT NULL DEFAULT 0,
  `telepon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `santris_nis_unique` (`nis`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `santris`
--

LOCK TABLES `santris` WRITE;
/*!40000 ALTER TABLE `santris` DISABLE KEYS */;
INSERT INTO `santris` VALUES (1,'S2025001','Ahmad Fulan','Mukim','Mukim','2025/2026','2025-07-15','Muharram','1447','A1','aktif',0,'08123456789','2026-04-12 02:22:52','2026-04-12 02:22:52'),(2,'S2025002','Budi Santoso','Non Mukim','Non Mukim','2025/2026','2025-07-15','Muharram','1447','A2','aktif',0,'08129876543','2026-04-12 02:22:52','2026-04-12 02:22:52'),(3,'S2025003','Cahya Gumilang','Mukim','Abdi 2','2025/2026','2025-07-15','Safar','1447','B1','aktif',0,'081312341234','2026-04-12 02:22:52','2026-04-12 02:22:52'),(4,'765432','SYAHRUL HIDAYAT','Mukim','Mukim','2024/2025','2025-04-12','Syawal','1445','2e','aktif',0,'46597852','2026-04-12 02:24:12','2026-04-12 02:36:23'),(5,'098765','MALIDA','Mukim','Mukim','2025/2026','2026-04-12','Syawal','1446','2E','keluar',0,NULL,'2026-04-12 02:26:19','2026-04-14 21:23:55'),(6,'65644','TOGOK','Non Mukim','Non Mukim','2025/2026','2026-04-13','Syawal','1447','5E','aktif',0,NULL,'2026-04-13 03:13:42','2026-04-13 03:13:42'),(7,'121212','Moch Mawahibus Shomad','Mukim','Abdi 3','2025/2026','2026-04-13','Syawal','1447','2E','aktif',0,NULL,'2026-04-13 05:16:15','2026-04-13 05:16:15'),(8,'87654356','Zahron','Mukim','abdi 4','1447/1448','2026-04-13','Syawal','1447','1C','aktif',0,NULL,'2026-04-13 08:41:44','2026-04-13 08:41:44'),(9,'2456468465468','Fahreza Firdaus','Non Mukim','Non Mukim','1447/1448','2026-04-15','Syawal','1447','R3','aktif',0,NULL,'2026-04-15 08:40:34','2026-04-15 08:40:34'),(10,'533623','MAWAHIB','Mukim','Bersaudara','2026/2027','2026-05-03','Syawal','1448','2E','aktif',0,'089512286522','2026-05-03 09:06:30','2026-05-03 09:06:30'),(11,'533333','Rijal','Mukim','Bersaudara','2026/2027','2025-05-03','Syawal','1446','2E','aktif',0,'089512286522','2026-05-03 09:09:43','2026-05-03 09:09:43'),(12,'255555','mahfudz','Mukim','Mukim','2024/2025','2026-05-03','Rabiul Akhir','1446','4E','aktif',0,NULL,'2026-05-03 09:14:26','2026-05-03 09:14:26'),(13,'9874','Ridwan','Mukim','Mukim','2025/2026','2026-05-03','Syawal','1447','2C','aktif',1,NULL,'2026-05-03 09:28:19','2026-05-03 09:35:34');
/*!40000 ALTER TABLE `santris` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `syahriah_categories`
--

DROP TABLE IF EXISTS `syahriah_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `syahriah_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `syahriah_categories`
--

LOCK TABLES `syahriah_categories` WRITE;
/*!40000 ALTER TABLE `syahriah_categories` DISABLE KEYS */;
INSERT INTO `syahriah_categories` VALUES (1,'Abdi 1',35000.00,'2026-04-12 02:22:52','2026-05-03 07:28:49'),(2,'Abdi 2',60000.00,'2026-04-12 02:22:52','2026-05-03 07:28:49'),(3,'Abdi 3',100000.00,'2026-04-12 02:22:52','2026-05-03 07:28:49'),(4,'Bersaudara',100000.00,'2026-04-12 02:22:52','2026-05-03 07:28:49'),(5,'Non Mukim',50000.00,'2026-04-12 02:22:52','2026-05-03 07:28:49'),(6,'Khusus 1',20000.00,'2026-04-12 02:22:52','2026-05-03 07:28:49'),(7,'Mukim',125000.00,'2026-04-12 02:22:52','2026-05-03 07:28:49'),(8,'abdi 4',125000.00,'2026-04-13 08:40:16','2026-05-03 07:28:49'),(9,'Khusus 2',50000.00,'2026-04-15 08:31:47','2026-05-03 07:28:49'),(10,'Khusus 3',60000.00,'2026-04-15 08:32:06','2026-05-03 07:28:49');
/*!40000 ALTER TABLE `syahriah_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tahun_ajarans`
--

DROP TABLE IF EXISTS `tahun_ajarans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tahun_ajarans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `mulai` date NOT NULL,
  `akhir` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tahun_ajarans_nama_unique` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tahun_ajarans`
--

LOCK TABLES `tahun_ajarans` WRITE;
/*!40000 ALTER TABLE `tahun_ajarans` DISABLE KEYS */;
INSERT INTO `tahun_ajarans` VALUES (1,'2025/2026','2025-07-01','2026-06-30',0,'2026-04-12 02:22:52','2026-05-03 09:10:36'),(2,'2024/2025','2024-07-01','2025-06-30',0,'2026-04-12 02:22:52','2026-05-03 09:15:44'),(3,'2026/2027','2026-04-13','2027-04-13',1,'2026-04-13 05:51:59','2026-05-03 09:26:38'),(4,'2027/2028','2027-06-01','2028-06-01',0,'2026-05-03 09:25:53','2026-05-03 09:26:38');
/*!40000 ALTER TABLE `tahun_ajarans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','bendahara','kasir','kepala_bidang') NOT NULL DEFAULT 'kasir',
  `bidang_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_bidang_id_foreign` (`bidang_id`),
  CONSTRAINT `users_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidangs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@silfi.com',NULL,'$2y$12$K5DjCiZ7Pv19ABJDt04b/eFpsIi5nX3VY1Jx6TlYrtfUK2AoWo1LK',NULL,'2026-04-12 02:22:50','2026-04-12 02:22:50','admin',NULL),(2,'Bendahara Pusat','bendahara@silfi.com',NULL,'$2y$12$oXGmvyjPDEUYvmRiR/Sx7u4IbrMYJr7r1PfgwvWcn8hSHPopVYcAO',NULL,'2026-04-12 02:22:51','2026-04-12 02:22:51','bendahara',NULL),(3,'Kasir Utama','kasir@silfi.com',NULL,'$2y$12$of14NsNcOhldh1ZIYJqCWe.zU2RaXOKgQlm0vapv2.B3p8cEWZaAO',NULL,'2026-04-12 02:22:51','2026-04-12 02:22:51','kasir',NULL),(4,'Kepala Pendidikan','pendidikan@silfi.com',NULL,'$2y$12$CGeEokLEhJL3LAr1cNZ0ee8XreHxKmqNTrmrPsOE1dtuiJPYKvgWe',NULL,'2026-04-12 02:22:52','2026-04-13 01:50:42','kepala_bidang',10),(5,'Perlengkapan','perlengkapan@silfi.com',NULL,'$2y$12$MKQ2Syz07GputTp.VuF1v.ClP6p3q8sJxCoPXKY5k.h63jG.XRvMC',NULL,'2026-04-13 08:44:31','2026-04-13 08:44:31','kepala_bidang',9);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-04  0:43:54
