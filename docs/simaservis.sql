/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: simaservis
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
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
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_12_05_020839_create_pelanggan_table',1),
(5,'2026_12_05_020902_create_suku_cadang_table',1),
(6,'2026_12_05_020916_create_tiket_servis_table',1),
(7,'2026_12_05_020931_create_riwayat_status_table',1),
(8,'2026_12_05_020948_create_pemakaian_part_table',1),
(9,'2026_12_05_021002_create_pembayaran_table',1),
(10,'2026_12_14_233201_create_personal_access_tokens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `pelanggan`
--

DROP TABLE IF EXISTS `pelanggan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pelanggan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggan`
--

LOCK TABLES `pelanggan` WRITE;
/*!40000 ALTER TABLE `pelanggan` DISABLE KEYS */;
INSERT INTO `pelanggan` VALUES
(1,'Hendra Rajasa','089167842557','slamet.laksmiwati@example.com','Psr. Dipenogoro No. 652, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(2,'Baktiadi Kuncara Dongoran M.M.','080665545962','wibisono.capa@example.net','Jr. Astana Anyar No. 748, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(3,'Rendy Simbolon S.Gz','081476990193',NULL,'Jln. Kartini No. 400, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(4,'Karma Kurniawan','081468029550','wkusmawati@example.com','Ki. Haji No. 611, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(5,'Umay Cager Wibowo S.I.Kom','088576492638',NULL,'Jln. Bagas Pati No. 814, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(6,'Julia Yulianti','082846598025','pratiwi.zulfa@example.com','Psr. Abang No. 752, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(7,'Radit Wasita','086312923721','amustofa@example.net','Psr. Veteran No. 5, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(8,'Emil Mandala S.Gz','080100742598',NULL,'Kpg. Zamrud No. 117, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(9,'Hafshah Safina Novitasari M.M.','089583469457',NULL,'Gg. Kali No. 556, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(10,'Queen Permata S.Sos','087285504405','heru82@example.org','Dk. Raden No. 416, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(11,'Vinsen Suwarno','082903120381','yusada@example.net','Ki. Baung No. 93, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(12,'Sabar Gadang Adriansyah S.Gz','085733312219','qjanuar@example.net','Jln. Soekarno Hatta No. 933, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(13,'Shania Yuniar S.Farm','084131620029','rizki47@example.com','Ds. Jakarta No. 219, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(14,'Queen Rahimah S.H.','089038693450',NULL,'Gg. Supomo No. 554, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(15,'Rina Hastuti','084339667079',NULL,'Ki. Yohanes No. 554, Medan','2026-12-15 08:18:18','2026-12-15 08:18:18');
/*!40000 ALTER TABLE `pelanggan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemakaian_part`
--

DROP TABLE IF EXISTS `pemakaian_part`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemakaian_part` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tiket_id` bigint(20) unsigned NOT NULL,
  `part_id` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `harga_satuan` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pemakaian_part_tiket_id_foreign` (`tiket_id`),
  KEY `pemakaian_part_part_id_foreign` (`part_id`),
  CONSTRAINT `pemakaian_part_part_id_foreign` FOREIGN KEY (`part_id`) REFERENCES `suku_cadang` (`id`),
  CONSTRAINT `pemakaian_part_tiket_id_foreign` FOREIGN KEY (`tiket_id`) REFERENCES `tiket_servis` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemakaian_part`
--

LOCK TABLES `pemakaian_part` WRITE;
/*!40000 ALTER TABLE `pemakaian_part` DISABLE KEYS */;
INSERT INTO `pemakaian_part` VALUES
(1,1,9,1,400000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(2,1,12,1,190000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(3,2,4,1,330000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(4,2,14,1,175000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(5,3,1,1,350000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(6,3,3,1,150000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(7,4,12,1,190000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(8,4,7,1,520000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(9,5,16,1,300000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(10,5,11,1,170000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(11,6,8,1,850000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(12,7,6,1,750000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(13,7,19,1,900000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(14,8,12,1,190000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(15,9,5,1,450000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(16,9,12,1,190000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(17,10,3,1,150000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(18,11,11,1,170000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(19,12,6,1,750000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(20,12,14,1,175000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(21,13,5,1,450000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(22,13,4,1,330000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(23,14,17,1,85000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(24,14,3,1,150000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(25,15,6,1,750000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(26,16,19,1,900000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(27,16,1,1,350000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(28,17,16,1,300000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(29,17,1,1,350000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(30,18,13,1,150000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(31,19,11,1,170000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(32,19,10,1,180000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(33,20,2,1,650000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(34,21,19,1,900000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(35,22,15,1,120000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(36,22,12,1,190000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(37,23,16,1,300000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(38,23,2,1,650000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(39,24,15,1,120000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(40,24,13,1,150000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(41,29,5,1,450000,'2026-12-15 08:18:18','2026-12-15 08:18:18');
/*!40000 ALTER TABLE `pemakaian_part` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tiket_id` bigint(20) unsigned NOT NULL,
  `total` bigint(20) unsigned NOT NULL,
  `metode` varchar(30) NOT NULL,
  `tgl_bayar` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembayaran_tiket_id_unique` (`tiket_id`),
  CONSTRAINT `pembayaran_tiket_id_foreign` FOREIGN KEY (`tiket_id`) REFERENCES `tiket_servis` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES
(1,1,790000,'Tunai','2026-10-17 16:54:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(2,3,575000,'Transfer','2026-10-18 16:12:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(3,4,910000,'Transfer','2026-10-18 16:27:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(4,5,520000,'Transfer','2026-10-18 18:21:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(5,7,1725000,'QRIS','2026-10-21 17:56:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(6,8,340000,'Tunai','2026-10-25 14:07:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(7,9,890000,'QRIS','2026-10-28 19:58:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(8,10,300000,'Transfer','2026-10-30 20:35:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(9,13,880000,'Tunai','2026-11-07 15:59:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(10,14,285000,'Tunai','2026-11-10 16:24:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(11,15,800000,'QRIS','2026-11-11 17:47:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(12,17,725000,'Transfer','2026-11-16 21:28:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(13,18,250000,'Tunai','2026-11-17 22:09:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(14,19,400000,'QRIS','2026-11-18 14:41:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(15,20,725000,'QRIS','2026-11-25 21:18:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(16,21,1000000,'Transfer','2026-11-25 21:35:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(17,23,1150000,'Transfer','2026-11-30 19:02:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(18,24,470000,'Tunai','2026-12-01 17:10:00','2026-12-15 08:18:18','2026-12-15 08:18:18');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_status`
--

DROP TABLE IF EXISTS `riwayat_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_status` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tiket_id` bigint(20) unsigned NOT NULL,
  `status` varchar(40) NOT NULL,
  `catatan` text DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `riwayat_status_tiket_id_foreign` (`tiket_id`),
  KEY `riwayat_status_user_id_foreign` (`user_id`),
  CONSTRAINT `riwayat_status_tiket_id_foreign` FOREIGN KEY (`tiket_id`) REFERENCES `tiket_servis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `riwayat_status_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=151 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_status`
--

LOCK TABLES `riwayat_status` WRITE;
/*!40000 ALTER TABLE `riwayat_status` DISABLE KEYS */;
INSERT INTO `riwayat_status` VALUES
(1,1,'Diterima','Status diubah menjadi Diterima',1,'2026-10-16 10:54:00'),
(2,1,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-10-16 15:54:00'),
(3,1,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',2,'2026-10-16 20:54:00'),
(4,1,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',2,'2026-10-17 01:54:00'),
(5,1,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',2,'2026-10-17 06:54:00'),
(6,1,'Diambil','Status diubah menjadi Diambil',1,'2026-10-17 11:54:00'),
(7,2,'Diterima','Status diubah menjadi Diterima',1,'2026-10-16 16:17:00'),
(8,2,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-10-16 21:17:00'),
(9,2,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-10-17 02:17:00'),
(10,2,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-10-17 07:17:00'),
(11,2,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-10-17 12:17:00'),
(12,3,'Diterima','Status diubah menjadi Diterima',1,'2026-10-17 10:12:00'),
(13,3,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-10-17 15:12:00'),
(14,3,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',2,'2026-10-17 20:12:00'),
(15,3,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',2,'2026-10-18 01:12:00'),
(16,3,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',2,'2026-10-18 06:12:00'),
(17,3,'Diambil','Status diubah menjadi Diambil',1,'2026-10-18 11:12:00'),
(18,4,'Diterima','Status diubah menjadi Diterima',1,'2026-10-17 10:27:00'),
(19,4,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-10-17 15:27:00'),
(20,4,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-10-17 20:27:00'),
(21,4,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-10-18 01:27:00'),
(22,4,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-10-18 06:27:00'),
(23,4,'Diambil','Status diubah menjadi Diambil',1,'2026-10-18 11:27:00'),
(24,5,'Diterima','Status diubah menjadi Diterima',1,'2026-10-17 12:21:00'),
(25,5,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-10-17 17:21:00'),
(26,5,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-10-17 22:21:00'),
(27,5,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-10-18 03:21:00'),
(28,5,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-10-18 08:21:00'),
(29,5,'Diambil','Status diubah menjadi Diambil',1,'2026-10-18 13:21:00'),
(30,6,'Diterima','Status diubah menjadi Diterima',1,'2026-10-19 11:57:00'),
(31,6,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-10-19 16:57:00'),
(32,6,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',2,'2026-10-19 21:57:00'),
(33,6,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',2,'2026-10-20 02:57:00'),
(34,7,'Diterima','Status diubah menjadi Diterima',1,'2026-10-20 11:56:00'),
(35,7,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-10-20 16:56:00'),
(36,7,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-10-20 21:56:00'),
(37,7,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-10-21 02:56:00'),
(38,7,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-10-21 07:56:00'),
(39,7,'Diambil','Status diubah menjadi Diambil',1,'2026-10-21 12:56:00'),
(40,8,'Diterima','Status diubah menjadi Diterima',1,'2026-10-24 08:07:00'),
(41,8,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-10-24 13:07:00'),
(42,8,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-10-24 18:07:00'),
(43,8,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-10-24 23:07:00'),
(44,8,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-10-25 04:07:00'),
(45,8,'Diambil','Status diubah menjadi Diambil',1,'2026-10-25 09:07:00'),
(46,9,'Diterima','Status diubah menjadi Diterima',1,'2026-10-27 13:58:00'),
(47,9,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-10-27 18:58:00'),
(48,9,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-10-27 23:58:00'),
(49,9,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-10-28 04:58:00'),
(50,9,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-10-28 09:58:00'),
(51,9,'Diambil','Status diubah menjadi Diambil',1,'2026-10-28 14:58:00'),
(52,10,'Diterima','Status diubah menjadi Diterima',1,'2026-10-29 14:35:00'),
(53,10,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-10-29 19:35:00'),
(54,10,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',2,'2026-10-30 00:35:00'),
(55,10,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',2,'2026-10-30 05:35:00'),
(56,10,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',2,'2026-10-30 10:35:00'),
(57,10,'Diambil','Status diubah menjadi Diambil',1,'2026-10-30 15:35:00'),
(58,11,'Diterima','Status diubah menjadi Diterima',1,'2026-11-03 09:21:00'),
(59,11,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-03 14:21:00'),
(60,11,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-03 19:21:00'),
(61,11,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-11-04 00:21:00'),
(62,11,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-11-04 05:21:00'),
(63,12,'Diterima','Status diubah menjadi Diterima',1,'2026-11-03 11:49:00'),
(64,12,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-03 16:49:00'),
(65,12,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-03 21:49:00'),
(66,12,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-11-04 02:49:00'),
(67,12,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-11-04 07:49:00'),
(68,13,'Diterima','Status diubah menjadi Diterima',1,'2026-11-06 09:59:00'),
(69,13,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-06 14:59:00'),
(70,13,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-06 19:59:00'),
(71,13,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-11-07 00:59:00'),
(72,13,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-11-07 05:59:00'),
(73,13,'Diambil','Status diubah menjadi Diambil',1,'2026-11-07 10:59:00'),
(74,14,'Diterima','Status diubah menjadi Diterima',1,'2026-11-09 10:24:00'),
(75,14,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-11-09 15:24:00'),
(76,14,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',2,'2026-11-09 20:24:00'),
(77,14,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',2,'2026-11-10 01:24:00'),
(78,14,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',2,'2026-11-10 06:24:00'),
(79,14,'Diambil','Status diubah menjadi Diambil',1,'2026-11-10 11:24:00'),
(80,15,'Diterima','Status diubah menjadi Diterima',1,'2026-11-10 11:47:00'),
(81,15,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-10 16:47:00'),
(82,15,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-10 21:47:00'),
(83,15,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-11-11 02:47:00'),
(84,15,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-11-11 07:47:00'),
(85,15,'Diambil','Status diubah menjadi Diambil',1,'2026-11-11 12:47:00'),
(86,16,'Diterima','Status diubah menjadi Diterima',1,'2026-11-11 13:01:00'),
(87,16,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-11 18:01:00'),
(88,16,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-11 23:01:00'),
(89,16,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-11-12 04:01:00'),
(90,17,'Diterima','Status diubah menjadi Diterima',1,'2026-11-15 15:28:00'),
(91,17,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-11-15 20:28:00'),
(92,17,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',2,'2026-11-16 01:28:00'),
(93,17,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',2,'2026-11-16 06:28:00'),
(94,17,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',2,'2026-11-16 11:28:00'),
(95,17,'Diambil','Status diubah menjadi Diambil',1,'2026-11-16 16:28:00'),
(96,18,'Diterima','Status diubah menjadi Diterima',1,'2026-11-16 16:09:00'),
(97,18,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-16 21:09:00'),
(98,18,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-17 02:09:00'),
(99,18,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-11-17 07:09:00'),
(100,18,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-11-17 12:09:00'),
(101,18,'Diambil','Status diubah menjadi Diambil',1,'2026-11-17 17:09:00'),
(102,19,'Diterima','Status diubah menjadi Diterima',1,'2026-11-17 08:41:00'),
(103,19,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-11-17 13:41:00'),
(104,19,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',2,'2026-11-17 18:41:00'),
(105,19,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',2,'2026-11-17 23:41:00'),
(106,19,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',2,'2026-11-18 04:41:00'),
(107,19,'Diambil','Status diubah menjadi Diambil',1,'2026-11-18 09:41:00'),
(108,20,'Diterima','Status diubah menjadi Diterima',1,'2026-11-24 15:18:00'),
(109,20,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-11-24 20:18:00'),
(110,20,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',2,'2026-11-25 01:18:00'),
(111,20,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',2,'2026-11-25 06:18:00'),
(112,20,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',2,'2026-11-25 11:18:00'),
(113,20,'Diambil','Status diubah menjadi Diambil',1,'2026-11-25 16:18:00'),
(114,21,'Diterima','Status diubah menjadi Diterima',1,'2026-11-24 15:35:00'),
(115,21,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-24 20:35:00'),
(116,21,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-25 01:35:00'),
(117,21,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-11-25 06:35:00'),
(118,21,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-11-25 11:35:00'),
(119,21,'Diambil','Status diubah menjadi Diambil',1,'2026-11-25 16:35:00'),
(120,22,'Diterima','Status diubah menjadi Diterima',1,'2026-11-27 10:33:00'),
(121,22,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-27 15:33:00'),
(122,22,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-27 20:33:00'),
(123,22,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-11-28 01:33:00'),
(124,22,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-11-28 06:33:00'),
(125,23,'Diterima','Status diubah menjadi Diterima',1,'2026-11-29 13:02:00'),
(126,23,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-29 18:02:00'),
(127,23,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-29 23:02:00'),
(128,23,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-11-30 04:02:00'),
(129,23,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-11-30 09:02:00'),
(130,23,'Diambil','Status diubah menjadi Diambil',1,'2026-11-30 14:02:00'),
(131,24,'Diterima','Status diubah menjadi Diterima',1,'2026-11-30 11:10:00'),
(132,24,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-11-30 16:10:00'),
(133,24,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-11-30 21:10:00'),
(134,24,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-12-01 02:10:00'),
(135,24,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-12-01 07:10:00'),
(136,24,'Diambil','Status diubah menjadi Diambil',1,'2026-12-01 12:10:00'),
(137,25,'Diterima','Status diubah menjadi Diterima',1,'2026-12-01 11:45:00'),
(138,25,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-12-01 16:45:00'),
(139,26,'Diterima','Status diubah menjadi Diterima',1,'2026-12-01 12:59:00'),
(140,27,'Diterima','Status diubah menjadi Diterima',1,'2026-12-02 15:39:00'),
(141,28,'Diterima','Status diubah menjadi Diterima',1,'2026-12-04 15:56:00'),
(142,28,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-12-04 20:56:00'),
(143,28,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-12-05 01:56:00'),
(144,29,'Diterima','Status diubah menjadi Diterima',1,'2026-12-08 15:48:00'),
(145,29,'Diagnosa','Status diubah menjadi Diagnosa',3,'2026-12-08 20:48:00'),
(146,29,'Menunggu persetujuan biaya','Status diubah menjadi Menunggu persetujuan biaya',3,'2026-12-09 01:48:00'),
(147,29,'Dalam perbaikan','Status diubah menjadi Dalam perbaikan',3,'2026-12-09 06:48:00'),
(148,29,'Selesai - siap diambil','Status diubah menjadi Selesai - siap diambil',3,'2026-12-09 11:48:00'),
(149,30,'Diterima','Status diubah menjadi Diterima',1,'2026-12-15 08:18:18'),
(150,30,'Diagnosa','Status diubah menjadi Diagnosa',2,'2026-12-15 08:18:18');
/*!40000 ALTER TABLE `riwayat_status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `suku_cadang`
--

DROP TABLE IF EXISTS `suku_cadang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `suku_cadang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `stok` int(10) unsigned NOT NULL DEFAULT 0,
  `stok_minimum` int(10) unsigned NOT NULL DEFAULT 5,
  `harga` bigint(20) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `suku_cadang_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suku_cadang`
--

LOCK TABLES `suku_cadang` WRITE;
/*!40000 ALTER TABLE `suku_cadang` DISABLE KEYS */;
INSERT INTO `suku_cadang` VALUES
(1,'RAM-001','RAM DDR4 8GB Laptop','RAM',12,5,350000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(2,'RAM-002','RAM DDR4 16GB Laptop','RAM',6,5,650000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(3,'RAM-003','RAM DDR3 4GB Laptop','RAM',0,5,150000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(4,'RAM-004','RAM DDR4 8GB PC','RAM',10,5,330000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(5,'SSD-001','SSD SATA 256GB','Penyimpanan',7,4,450000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(6,'SSD-002','SSD SATA 512GB','Penyimpanan',4,4,750000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(7,'SSD-003','SSD NVMe 256GB','Penyimpanan',1,4,520000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(8,'SSD-004','SSD NVMe 512GB','Penyimpanan',5,4,850000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(9,'HDD-001','Hardisk 500GB 2.5 inch','Penyimpanan',8,3,400000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(10,'KBD-001','Keyboard Laptop Asus','Keyboard',11,4,180000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(11,'KBD-002','Keyboard Laptop Acer','Keyboard',1,4,170000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(12,'KBD-003','Keyboard Laptop Lenovo','Keyboard',5,4,190000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(13,'ADP-001','Adaptor Laptop 65W Universal','Adaptor',18,6,150000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(14,'ADP-002','Adaptor Laptop Asus 19V','Adaptor',0,5,175000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(15,'ADP-003','Adaptor Printer 24V','Adaptor',6,3,120000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(16,'BAT-001','Baterai Laptop Universal','Baterai',6,4,300000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(17,'FAN-001','Kipas Prosesor Laptop','Pendingin',13,5,85000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(18,'PST-001','Thermal Paste','Pendingin',25,10,35000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(19,'LCD-001','Layar LCD Laptop 14 inch','Layar',2,3,900000,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(20,'TNT-001','Tinta Printer Set 4 Warna','Printer',18,6,95000,'2026-12-15 08:18:18','2026-12-15 08:18:18');
/*!40000 ALTER TABLE `suku_cadang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tiket_servis`
--

DROP TABLE IF EXISTS `tiket_servis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tiket_servis` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `no_tiket` varchar(30) NOT NULL,
  `pelanggan_id` bigint(20) unsigned NOT NULL,
  `teknisi_id` bigint(20) unsigned DEFAULT NULL,
  `jenis_perangkat` varchar(50) NOT NULL,
  `merek` varchar(50) NOT NULL,
  `no_seri` varchar(100) DEFAULT NULL,
  `keluhan` text NOT NULL,
  `kelengkapan` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` varchar(40) NOT NULL DEFAULT 'Diterima',
  `biaya_jasa` bigint(20) unsigned NOT NULL DEFAULT 0,
  `tgl_masuk` timestamp NOT NULL DEFAULT current_timestamp(),
  `tgl_selesai` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tiket_servis_no_tiket_unique` (`no_tiket`),
  KEY `tiket_servis_pelanggan_id_foreign` (`pelanggan_id`),
  KEY `tiket_servis_teknisi_id_foreign` (`teknisi_id`),
  KEY `tiket_servis_status_index` (`status`),
  KEY `tiket_servis_tgl_masuk_index` (`tgl_masuk`),
  CONSTRAINT `tiket_servis_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`),
  CONSTRAINT `tiket_servis_teknisi_id_foreign` FOREIGN KEY (`teknisi_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tiket_servis`
--

LOCK TABLES `tiket_servis` WRITE;
/*!40000 ALTER TABLE `tiket_servis` DISABLE KEYS */;
INSERT INTO `tiket_servis` VALUES
(1,'TFX-20261016-001',7,2,'Laptop','Asus','SN-SEBH-793343','Layar blank atau bergaris','Charger',NULL,'Diambil',200000,'2026-10-16 10:54:00','2026-10-18 17:54:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(2,'TFX-20261016-002',7,3,'Laptop','Lenovo','SN-DVNR-150045','Sangat lambat dan sering hang','Charger, tas',NULL,'Selesai - siap diambil',50000,'2026-10-16 16:17:00','2026-10-18 20:17:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(3,'TFX-20261017-001',12,2,'Router','D-Link','SN-EEMH-550155','Baterai cepat habis','Kabel power, kabel USB',NULL,'Diambil',75000,'2026-10-17 10:12:00','2026-10-18 08:12:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(4,'TFX-20261017-002',11,3,'Router','Mikrotik','SN-MLLZ-325123','Tidak terhubung ke jaringan','Kabel power',NULL,'Diambil',200000,'2026-10-17 10:27:00','2026-10-18 10:27:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(5,'TFX-20261017-003',13,3,'Laptop','Lenovo','SN-NIHJ-367956','Layar blank atau bergaris','Unit saja',NULL,'Diambil',50000,'2026-10-17 12:21:00','2026-10-17 21:21:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(6,'TFX-20261019-001',7,2,'PC','Dell','SN-ETOM-106202','Baterai cepat habis','Charger',NULL,'Dalam perbaikan',250000,'2026-10-19 11:57:00',NULL,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(7,'TFX-20261020-001',5,3,'Router','D-Link','SN-VGKA-532367','Overheat dan kipas berisik','Kabel power',NULL,'Diambil',75000,'2026-10-20 11:56:00','2026-10-22 13:56:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(8,'TFX-20261024-001',3,3,'Router','D-Link','SN-QIGX-038911','Tidak bisa mencetak','Charger, tas',NULL,'Diambil',150000,'2026-10-24 08:07:00','2026-10-26 05:07:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(9,'TFX-20261027-001',6,3,'Router','TP-Link','SN-MNNZ-178185','Tidak bisa menyala','Kabel power',NULL,'Diambil',250000,'2026-10-27 13:58:00','2026-10-28 14:58:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(10,'TFX-20261029-001',4,2,'PC','HP','SN-IWRI-306507','Tidak bisa mencetak','Unit saja',NULL,'Diambil',150000,'2026-10-29 14:35:00','2026-10-30 18:35:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(11,'TFX-20261103-001',9,3,'Router','D-Link','SN-KMTX-609437','Overheat dan kipas berisik','Charger, tas',NULL,'Selesai - siap diambil',250000,'2026-11-03 09:21:00','2026-11-03 19:21:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(12,'TFX-20261103-002',5,3,'Router','TP-Link','SN-FCWY-934220','Baterai cepat habis','Charger, tas',NULL,'Selesai - siap diambil',50000,'2026-11-03 11:49:00','2026-11-06 00:49:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(13,'TFX-20261106-001',14,3,'PC','HP','SN-IVYZ-084142','Tidak bisa menyala','Unit saja',NULL,'Diambil',100000,'2026-11-06 09:59:00','2026-11-09 03:59:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(14,'TFX-20261109-001',2,2,'Printer','Canon','SN-CDPD-180080','Tidak terhubung ke jaringan','Kabel power',NULL,'Diambil',50000,'2026-11-09 10:24:00','2026-11-10 16:24:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(15,'TFX-20261110-001',6,3,'PC','Dell','SN-CBBR-745129','Overheat dan kipas berisik','Charger',NULL,'Diambil',50000,'2026-11-10 11:47:00','2026-11-11 01:47:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(16,'TFX-20261111-001',10,3,'PC','HP','SN-IJFR-015801','Tidak bisa mencetak','Kabel power, kabel USB',NULL,'Dalam perbaikan',50000,'2026-11-11 13:01:00',NULL,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(17,'TFX-20261115-001',8,2,'Laptop','Dell','SN-ELHF-143046','Baterai cepat habis','Charger, tas',NULL,'Diambil',75000,'2026-11-15 15:28:00','2026-11-16 03:28:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(18,'TFX-20261116-001',9,3,'Router','Mikrotik','SN-PSDC-446972','Baterai cepat habis','Kabel power',NULL,'Diambil',100000,'2026-11-16 16:09:00','2026-11-17 17:09:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(19,'TFX-20261117-001',1,2,'Router','TP-Link','SN-DHIV-983711','Tidak terhubung ke jaringan','Charger, tas',NULL,'Diambil',50000,'2026-11-17 08:41:00','2026-11-18 14:41:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(20,'TFX-20261124-001',13,2,'Printer','Epson','SN-ELBO-212566','Baterai cepat habis','Charger',NULL,'Diambil',75000,'2026-11-24 15:18:00','2026-11-26 10:18:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(21,'TFX-20261124-002',13,3,'Laptop','Lenovo','SN-KPNS-418740','Layar blank atau bergaris','Charger',NULL,'Diambil',100000,'2026-11-24 15:35:00','2026-11-26 11:35:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(22,'TFX-20261127-001',9,3,'Laptop','HP','SN-FNRY-503135','Tidak bisa mencetak','Kabel power',NULL,'Selesai - siap diambil',150000,'2026-11-27 10:33:00','2026-11-28 14:33:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(23,'TFX-20261129-001',1,3,'Router','D-Link','SN-VJXR-321910','Tidak terhubung ke jaringan','Unit saja',NULL,'Diambil',200000,'2026-11-29 13:02:00','2026-11-29 20:02:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(24,'TFX-20261130-001',3,3,'Laptop','Asus','SN-AAHQ-234577','Baterai cepat habis','Kabel power',NULL,'Diambil',200000,'2026-11-30 11:10:00','2026-12-02 03:10:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(25,'TFX-20261201-001',6,2,'Laptop','Dell','SN-SFPA-249773','Sangat lambat dan sering hang','Charger',NULL,'Diagnosa',0,'2026-12-01 11:45:00',NULL,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(26,'TFX-20261201-002',2,NULL,'Laptop','Acer','SN-PWYL-622457','Tidak bisa menyala','Kabel power',NULL,'Diterima',0,'2026-12-01 12:59:00',NULL,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(27,'TFX-20261202-001',14,NULL,'PC','Rakitan','SN-SUDS-062024','Keyboard tidak berfungsi','Charger, tas',NULL,'Diterima',0,'2026-12-02 15:39:00',NULL,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(28,'TFX-20261204-001',11,3,'Laptop','Lenovo','SN-VVQC-812182','Layar blank atau bergaris','Unit saja',NULL,'Menunggu persetujuan biaya',250000,'2026-12-04 15:56:00',NULL,'2026-12-15 08:18:18','2026-12-15 08:18:18'),
(29,'TFX-20261208-001',15,3,'Printer','Epson','SN-NIGI-590040','Tidak bisa mencetak','Kabel power',NULL,'Selesai - siap diambil',200000,'2026-12-08 15:48:00','2026-12-10 04:48:00','2026-12-15 08:18:18','2026-12-15 08:18:18'),
(30,'TFX-20261215-001',11,2,'Printer','HP','SN-ECME-590394','Baterai cepat habis','Charger',NULL,'Diagnosa',0,'2026-12-15 16:35:00',NULL,'2026-12-15 08:18:18','2026-12-15 08:18:18');
/*!40000 ALTER TABLE `tiket_servis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teknisi','pemilik') NOT NULL DEFAULT 'teknisi',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Admin TeknoFix','admin','admin@teknofix.test',NULL,'$2y$12$XrG8e1455ivkWDb2HrqrGO05M55NXEoM6UXrkEuh8FIwQgX5bkxf2','admin',1,NULL,'2026-12-15 08:18:17','2026-12-15 08:18:17'),
(2,'Budi Teknisi','teknisi1','teknisi1@teknofix.test',NULL,'$2y$12$QS3929AVdJKMCRtLhQQ5MOUeHazn9VPDz/KUSrEnLR0n8AETSbuR6','teknisi',1,NULL,'2026-12-15 08:18:17','2026-12-15 08:18:17'),
(3,'Rina Teknisi','teknisi2','teknisi2@teknofix.test',NULL,'$2y$12$tYIvp1aAqbjF31udHhzAVutjG9yfUAeEVcvA0cVIgCC/RfAtrq3we','teknisi',1,NULL,'2026-12-15 08:18:17','2026-12-15 08:18:17'),
(4,'Pak Pemilik','pemilik','pemilik@teknofix.test',NULL,'$2y$12$ixQY0hUUc/AfJB9hsVHhCe4ZAX4KsbjETlq5UpFFYVDpWTJ/Z8T3S','pemilik',1,NULL,'2026-12-15 08:18:18','2026-12-15 08:18:18');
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

-- Dump completed on 2026-12-15  1:18:18
