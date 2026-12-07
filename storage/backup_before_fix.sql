-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: bluebirdd_depok
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `applicants`
--

DROP TABLE IF EXISTS `applicants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applicants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_hp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `umur` tinyint unsigned NOT NULL,
  `domisili` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu',
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jadwal_interview` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applicants_nip_unique` (`nip`),
  KEY `applicants_user_id_foreign` (`user_id`),
  CONSTRAINT `applicants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applicants`
--

LOCK TABLES `applicants` WRITE;
/*!40000 ALTER TABLE `applicants` DISABLE KEYS */;
INSERT INTO `applicants` VALUES (1,NULL,'Contoh Pendaftar','081234567890',28,'Depok',NULL,NULL,NULL,'Menunggu',NULL,NULL,'2026-12-06 13:12:13','2026-12-06 13:12:13'),(2,NULL,'Zahfal Fahreza','085692298220',25,'Depok','pklbluebirdwandek@gmail.com','depok cimpaeun',NULL,'Diproses',NULL,'2026-12-06 01:47:00','2026-12-06 13:34:56','2026-12-06 15:46:10'),(3,NULL,'Raka Aditama','081234567890',23,'Jakarta','raka123@gmail.com','hgatyjbauyfbaga','hyya','Menunggu',NULL,NULL,'2026-12-07 04:47:39','2026-12-07 04:47:39'),(4,NULL,'Raka Aditama','081234567890',28,'Jakarta','raka123@gmail.com','hauajahjahga, hawudbnzgs',NULL,'Diterima','BB-DPK-0004','2026-12-07 19:22:00','2026-12-07 04:52:38','2026-12-07 12:22:13'),(5,NULL,'ayya aliyya','085692298220',25,'Depok','ayyaaliyya0117@gmail.com','cIMPAEUN TAPOS DEPOK',NULL,'Diterima','BB-DPK-0005','2026-12-07 14:31:00','2026-12-07 07:29:42','2026-12-07 07:32:03'),(6,NULL,'rasya heru','089501010202',25,'Bandung','rasya@gmail.com','jl suka jaya 1009',NULL,'Diterima','BB-DPK-0006','2026-12-07 19:20:00','2026-12-07 10:51:25','2026-12-07 12:20:21');
/*!40000 ALTER TABLE `applicants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-0ade7c2cf97f75d009975f4d720d1fa6c19f4897','i:1;',1796641340),('laravel-cache-0ade7c2cf97f75d009975f4d720d1fa6c19f4897:timer','i:1796641340;',1796641340),('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a','i:5;',1796620942),('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a:timer','i:1796620942;',1796620942),('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba','i:1;',1796647467),('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1796647466;',1796647466),('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda','i:1;',1796627851),('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda:timer','i:1796627851;',1796627851),('laravel-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4','i:1;',1796624566),('laravel-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4:timer','i:1796624566;',1796624566),('laravel-cache-c1dfd96eea8cc2b62785275bca38ac261256e278','i:1;',1796627419),('laravel-cache-c1dfd96eea8cc2b62785275bca38ac261256e278:timer','i:1796627419;',1796627419),('laravel-cache-fe5dbbcea5ce7e2988b8c69bcfdfde8904aabc1f','i:2;',1796629371),('laravel-cache-fe5dbbcea5ce7e2988b8c69bcfdfde8904aabc1f:timer','i:1796629371;',1796629371);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
-- Table structure for table `driver_nips`
--

DROP TABLE IF EXISTS `driver_nips`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `driver_nips` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `driver_nips_nip_unique` (`nip`),
  KEY `driver_nips_applicant_id_foreign` (`applicant_id`),
  CONSTRAINT `driver_nips_applicant_id_foreign` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `driver_nips`
--

LOCK TABLES `driver_nips` WRITE;
/*!40000 ALTER TABLE `driver_nips` DISABLE KEYS */;
INSERT INTO `driver_nips` VALUES (1,'BB-DPK-0000','Pengemudi Bluebird Depok',NULL,'2026-12-07 07:52:57','2026-12-07 07:52:57'),(2,'BB-DPK-0005','ayya aliyya',5,'2026-12-07 07:59:04','2026-12-07 07:59:04'),(3,'BB-DPK-0006','rasya heru',6,'2026-12-07 12:20:21','2026-12-07 12:20:21'),(4,'BB-DPK-0004','Raka Aditama',4,'2026-12-07 12:22:13','2026-12-07 12:22:13');
/*!40000 ALTER TABLE `driver_nips` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `pertanyaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_user_id_foreign` (`user_id`),
  CONSTRAINT `faqs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,NULL,'Apa saja syarat mendaftar sebagai pengemudi?','Pria atau wanita, usia minimal 23 tahun, memiliki KTP dan SIM A aktif, serta HP Android minimal RAM 4GB (Android 11+).',1,1,'2026-12-06 13:12:13','2026-12-06 13:12:13'),(2,NULL,'Bagaimana proses pendaftarannya?','Daftar online, interview dengan tim HR, test drive di area pool, lalu training resmi dari perusahaan.',2,1,'2026-12-06 13:12:13','2026-12-06 13:12:13'),(3,NULL,'Apakah tersedia mess untuk pengemudi?','Ya, tersedia mess lengkap dengan loker penyimpanan barang pribadi.',3,1,'2026-12-06 13:12:13','2026-12-06 13:12:13'),(4,NULL,'Bagaimana sistem penghasilannya?','Penghasilan harian ditambah bonus bulanan sesuai kebijakan perusahaan.',4,1,'2026-12-06 13:12:13','2026-12-06 13:12:13'),(5,NULL,'Apakah mendapatkan seragam','Dapat ya kak',0,0,'2026-12-07 06:47:11','2026-12-07 06:48:08'),(6,6,'Apakah mendapatkan seragam?','Untuk seragam dapat, namun berbayar',0,0,'2026-12-07 07:04:16','2026-12-07 07:07:28'),(7,8,'Apakah ada kompensasi jika terjadi kecelakaan?','Ada kak',0,0,'2026-12-07 07:19:58','2026-12-07 07:20:53'),(8,NULL,'Jika sim tidak aktif, apa bisa dibantu oleh perusahaan?','Bisa kak, bisa langsung saja datang ke pool siliwangi',0,0,'2026-12-07 08:00:27','2026-12-07 08:01:16');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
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
-- Table structure for table `job_vacancies`
--

DROP TABLE IF EXISTS `job_vacancies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_vacancies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pool Siliwangi Depok',
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `persyaratan` text COLLATE utf8mb4_unicode_ci,
  `fasilitas` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_vacancies`
--

LOCK TABLES `job_vacancies` WRITE;
/*!40000 ALTER TABLE `job_vacancies` DISABLE KEYS */;
INSERT INTO `job_vacancies` VALUES (1,'Pengemudi Taksi Bluebird','Pool Siliwangi Depok','Bergabunglah sebagai pengemudi taksi Bluebird di Pool Siliwangi Depok.','Usia minimal 23 tahun\nKTP & SIM A aktif\nHP Android min. RAM 4GB (Android 11+)','Jaminan kesehatan\nBeasiswa anak\nMess dengan loker',1,'2026-12-06 13:12:13','2026-12-06 13:12:13'),(2,'HR GA','Pool Siliwangi Depok','Dibutuhjkan orang untuk menjadi hr ga','haa','yaha',1,'2026-12-06 15:47:09','2026-12-06 15:47:09');
/*!40000 ALTER TABLE `job_vacancies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_06_103116_add_role_to_users_table',1),(5,'2026_12_06_103125_create_applicants_table',1),(6,'2026_12_06_103138_create_testimonials_table',1),(7,'2026_12_06_103148_create_faqs_table',1),(8,'2026_12_06_111733_create_job_vacancies_table',2),(9,'2026_12_07_133000_add_foto_profil_to_users_table',3),(10,'2026_12_07_135000_add_user_id_to_faqs_table',4),(11,'2026_12_07_142500_add_nip_to_applicants_and_users_table',5),(12,'2026_12_07_145500_create_driver_nips_table',6),(13,'2026_12_07_175500_add_user_id_to_applicants_table',7);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pengemudi Bluebird',
  `isi_testimoni` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (2,'Ahmad Jamal','Pengemudi Bluebird','Enak, messnya bersih',NULL,1,'2026-12-07 06:21:46','2026-12-07 06:21:46');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_nip_unique` (`nip`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator Bluebird','admin@bluebirddepok.com',NULL,'$2y$12$Aa6GYvJs6z1OrAC9WVRjUeFC24siZxWY.x3QOVfzo3Ww/amve1H5K','zU2LmGBs1Y4Im4EDGseHAmUppoh2RY6ylKF40DzNQzNn9kClUr4ZVR6xDz24','2026-12-06 03:42:38','2026-12-06 15:02:56','admin',NULL,NULL),(2,'Admin Bluebird Depok','admin@bluebird.test',NULL,'$2y$12$mt5kbbAnO/n51GcYUK1peeL/HneAL65z4LK07CUtJik28CJ0yY99S',NULL,'2026-12-06 13:12:13','2026-12-07 07:52:57','admin',NULL,NULL),(3,'Ahmad Jamal','jamalahmad@gmail.com',NULL,'$2y$12$B2iMcE0HuGR0qV.vMhkFrusZ4UUObCExqn2nt9G.8EWeU8WEXxUrC',NULL,'2026-12-06 16:49:43','2026-12-06 16:49:43','user',NULL,NULL),(4,'Raka Asitama','rakaaditama@gmail.com',NULL,'$2y$12$DIsIrm0EVv.2i9eIVKPd9u3QRlfSsZSQMp3/cd1lrhhQIYt/maPja',NULL,'2026-12-07 04:45:28','2026-12-07 04:45:28','user',NULL,NULL),(5,'Pengemudi Bluebird Depok','pengemudi@bluebird.test',NULL,'$2y$12$uFo9rqg3WG73tjG3oRoele3qNcjA2kGMviXne2.JpKcFN7UU9FJB6','jkc2YogewcoDH8xhZDd8C5CDCTH1oyNUVHFURK9w2ugWhWSoqNQYX9ppYCHp','2026-12-07 06:16:25','2026-12-07 07:52:57','pengemudi','BB-DPK-0000',NULL),(6,'Kenya Dasorno','kenya@gmail.com',NULL,'$2y$12$GF6NWEUJykX.BrF2uOtuDOd1ePcVowM5aMQNk2BU13AAmlgBbwZci',NULL,'2026-12-07 06:45:54','2026-12-07 06:45:54','user',NULL,NULL),(7,'Keysha Aura Putri','keyshaputriaura@gmail.com',NULL,'$2y$12$n5KPpTMHLrsrd3ne4Dvj2uKO/DeFKyhfSx6WujzliDVpyomt83jLu',NULL,'2026-12-07 07:12:14','2026-12-07 07:12:14','pengemudi',NULL,NULL),(8,'ayya aliyya','ayyaaliyya0117@gmail.com',NULL,'$2y$12$cNmcyTinyxEKCAzDLOwRsu27YrWPw2eiNu5tzHZdMUMVW1Ceqn4p6','Sx8AlEf81zG6ofviUq36aWvAeNthHFJi20PmgxN3YH2ywXA2JnxkOJ5cBo8D','2026-12-07 07:18:45','2026-12-07 07:47:27','pengemudi','BB-DPK-0005',NULL),(9,'rasya heru','rasya@gmailcom',NULL,'$2y$12$ZPMqU3bKflYvptAEFcJhO.sVk2ES.CdFlgCxdeFTMxDZ1WcWktomm',NULL,'2026-12-07 10:50:22','2026-12-07 10:50:22','user',NULL,NULL);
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

-- Dump completed on 2026-12-07 20:32:45
