-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 07, 2026 at 01:46 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bluebirdd_depok`
--

-- --------------------------------------------------------

--
-- Table structure for table `applicants`
--

CREATE TABLE `applicants` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_hp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `umur` tinyint UNSIGNED NOT NULL,
  `domisili` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu',
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jadwal_interview` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applicants`
--

INSERT INTO `applicants` (`id`, `user_id`, `nama`, `nomor_hp`, `umur`, `domisili`, `email`, `alamat`, `catatan`, `status`, `nip`, `jadwal_interview`, `created_at`, `updated_at`) VALUES
(2, NULL, 'Zahfal Fahreza', '085692298220', 25, 'Depok', 'pklbluebirdwandek@gmail.com', 'depok cimpaeun', NULL, 'Diproses', NULL, '2026-12-06 01:47:00', '2026-12-06 13:34:56', '2026-12-06 15:46:10'),
(4, 4, 'Raka Aditama', '081234567890', 28, 'Jakarta', 'raka123@gmail.com', 'hauajahjahga, hawudbnzgs', NULL, 'Diterima', 'BB-DPK-0004', '2026-12-07 19:22:00', '2026-12-07 04:52:38', '2026-12-07 12:22:13'),
(5, 8, 'ayya aliyya', '085692298220', 25, 'Depok', 'ayyaaliyya0117@gmail.com', 'cIMPAEUN TAPOS DEPOK', NULL, 'Diterima', 'BB-DPK-0005', '2026-12-07 14:31:00', '2026-12-07 07:29:42', '2026-12-07 07:32:03'),
(6, 9, 'rasya heru', '089501010202', 25, 'Bandung', 'rasya@gmail.com', 'jl suka jaya 1009', NULL, 'Diterima', 'BB-DPK-0006', '2026-12-07 19:20:00', '2026-12-07 10:51:25', '2026-12-07 12:20:21');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-0ade7c2cf97f75d009975f4d720d1fa6c19f4897', 'i:1;', 1796641340),
('laravel-cache-0ade7c2cf97f75d009975f4d720d1fa6c19f4897:timer', 'i:1796641340;', 1796641340),
('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a', 'i:5;', 1796620942),
('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a:timer', 'i:1796620942;', 1796620942),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1796647467),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1796647466;', 1796647466),
('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda', 'i:1;', 1796627851),
('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda:timer', 'i:1796627851;', 1796627851),
('laravel-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4', 'i:1;', 1796624566),
('laravel-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4:timer', 'i:1796624566;', 1796624566),
('laravel-cache-c1dfd96eea8cc2b62785275bca38ac261256e278', 'i:1;', 1796627419),
('laravel-cache-c1dfd96eea8cc2b62785275bca38ac261256e278:timer', 'i:1796627419;', 1796627419),
('laravel-cache-fe5dbbcea5ce7e2988b8c69bcfdfde8904aabc1f', 'i:2;', 1796629371),
('laravel-cache-fe5dbbcea5ce7e2988b8c69bcfdfde8904aabc1f:timer', 'i:1796629371;', 1796629371);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `driver_nips`
--

CREATE TABLE `driver_nips` (
  `id` bigint UNSIGNED NOT NULL,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `driver_nips`
--

INSERT INTO `driver_nips` (`id`, `nip`, `nama`, `applicant_id`, `created_at`, `updated_at`) VALUES
(1, 'BB-DPK-0000', 'Pengemudi Bluebird Depok', NULL, '2026-12-07 07:52:57', '2026-12-07 07:52:57'),
(2, 'BB-DPK-0005', 'ayya aliyya', 5, '2026-12-07 07:59:04', '2026-12-07 07:59:04'),
(3, 'BB-DPK-0006', 'rasya heru', 6, '2026-12-07 12:20:21', '2026-12-07 12:20:21'),
(4, 'BB-DPK-0004', 'Raka Aditama', 4, '2026-12-07 12:22:13', '2026-12-07 12:22:13');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `pertanyaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `user_id`, `pertanyaan`, `jawaban`, `urutan`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Apa saja syarat mendaftar sebagai pengemudi?', 'Pria atau wanita, usia minimal 23 tahun, memiliki KTP dan SIM A aktif, serta HP Android minimal RAM 4GB (Android 11+).', 1, 1, '2026-12-06 13:12:13', '2026-12-06 13:12:13'),
(2, NULL, 'Bagaimana proses pendaftarannya?', 'Daftar online, interview dengan tim HR, test drive di area pool, lalu training resmi dari perusahaan.', 2, 1, '2026-12-06 13:12:13', '2026-12-06 13:12:13'),
(3, NULL, 'Apakah tersedia mess untuk pengemudi?', 'Ya, tersedia mess lengkap dengan loker penyimpanan barang pribadi.', 3, 1, '2026-12-06 13:12:13', '2026-12-06 13:12:13'),
(4, NULL, 'Bagaimana sistem penghasilannya?', 'Penghasilan harian ditambah bonus bulanan sesuai kebijakan perusahaan.', 4, 1, '2026-12-06 13:12:13', '2026-12-06 13:12:13'),
(5, NULL, 'Apakah mendapatkan seragam', 'Dapat ya kak', 0, 0, '2026-12-07 06:47:11', '2026-12-07 06:48:08'),
(6, 6, 'Apakah mendapatkan seragam?', 'Untuk seragam dapat, namun berbayar', 0, 0, '2026-12-07 07:04:16', '2026-12-07 07:07:28'),
(7, 8, 'Apakah ada kompensasi jika terjadi kecelakaan?', 'Ada kak', 0, 0, '2026-12-07 07:19:58', '2026-12-07 07:20:53'),
(8, NULL, 'Jika sim tidak aktif, apa bisa dibantu oleh perusahaan?', 'Bisa kak, bisa langsung saja datang ke pool siliwangi', 0, 0, '2026-12-07 08:00:27', '2026-12-07 08:01:16');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_06_103116_add_role_to_users_table', 1),
(5, '2026_12_06_103125_create_applicants_table', 1),
(6, '2026_12_06_103138_create_testimonials_table', 1),
(7, '2026_12_06_103148_create_faqs_table', 1),
(8, '2026_12_06_111733_create_job_vacancies_table', 2),
(9, '2026_12_07_133000_add_foto_profil_to_users_table', 3),
(10, '2026_12_07_135000_add_user_id_to_faqs_table', 4),
(11, '2026_12_07_142500_add_nip_to_applicants_and_users_table', 5),
(12, '2026_12_07_145500_create_driver_nips_table', 6),
(13, '2026_12_07_175500_add_user_id_to_applicants_table', 7),
(14, '2026_12_07_210000_drop_job_vacancies_table', 8),
(15, '2026_12_07_211000_drop_queue_tables', 9);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pengemudi Bluebird',
  `isi_testimoni` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `nama`, `jabatan`, `isi_testimoni`, `foto`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Ahmad Jamal', 'Pengemudi Bluebird', 'Enak, messnya bersih', NULL, 1, '2026-12-07 06:21:46', '2026-12-07 06:21:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `nip`, `foto_profil`) VALUES
(1, 'Administrator Bluebird', 'admin@bluebirddepok.com', NULL, '$2y$12$Aa6GYvJs6z1OrAC9WVRjUeFC24siZxWY.x3QOVfzo3Ww/amve1H5K', 'zU2LmGBs1Y4Im4EDGseHAmUppoh2RY6ylKF40DzNQzNn9kClUr4ZVR6xDz24', '2026-12-06 03:42:38', '2026-12-06 15:02:56', 'admin', NULL, NULL),
(2, 'Admin Bluebird Depok', 'admin@bluebird.test', NULL, '$2y$12$mt5kbbAnO/n51GcYUK1peeL/HneAL65z4LK07CUtJik28CJ0yY99S', NULL, '2026-12-06 13:12:13', '2026-12-07 07:52:57', 'admin', NULL, NULL),
(3, 'Ahmad Jamal', 'jamalahmad@gmail.com', NULL, '$2y$12$B2iMcE0HuGR0qV.vMhkFrusZ4UUObCExqn2nt9G.8EWeU8WEXxUrC', NULL, '2026-12-06 16:49:43', '2026-12-06 16:49:43', 'user', NULL, NULL),
(4, 'Raka Aditama', 'rakaaditama@gmail.com', NULL, '$2y$12$DIsIrm0EVv.2i9eIVKPd9u3QRlfSsZSQMp3/cd1lrhhQIYt/maPja', NULL, '2026-12-07 04:45:28', '2026-12-07 04:45:28', 'pengemudi', 'BB-DPK-0004', NULL),
(5, 'Pengemudi Bluebird Depok', 'pengemudi@bluebird.test', NULL, '$2y$12$uFo9rqg3WG73tjG3oRoele3qNcjA2kGMviXne2.JpKcFN7UU9FJB6', 'jkc2YogewcoDH8xhZDd8C5CDCTH1oyNUVHFURK9w2ugWhWSoqNQYX9ppYCHp', '2026-12-07 06:16:25', '2026-12-07 07:52:57', 'pengemudi', 'BB-DPK-0000', NULL),
(6, 'Kenya Dasorno', 'kenya@gmail.com', NULL, '$2y$12$GF6NWEUJykX.BrF2uOtuDOd1ePcVowM5aMQNk2BU13AAmlgBbwZci', NULL, '2026-12-07 06:45:54', '2026-12-07 06:45:54', 'user', NULL, NULL),
(7, 'Keysha Aura Putri', 'keyshaputriaura@gmail.com', NULL, '$2y$12$n5KPpTMHLrsrd3ne4Dvj2uKO/DeFKyhfSx6WujzliDVpyomt83jLu', NULL, '2026-12-07 07:12:14', '2026-12-07 07:12:14', 'user', NULL, NULL),
(8, 'ayya aliyya', 'ayyaaliyya0117@gmail.com', NULL, '$2y$12$cNmcyTinyxEKCAzDLOwRsu27YrWPw2eiNu5tzHZdMUMVW1Ceqn4p6', 'Sx8AlEf81zG6ofviUq36aWvAeNthHFJi20PmgxN3YH2ywXA2JnxkOJ5cBo8D', '2026-12-07 07:18:45', '2026-12-07 07:47:27', 'pengemudi', 'BB-DPK-0005', NULL),
(9, 'rasya heru', 'rasya@gmail.com', NULL, '$2y$12$ZPMqU3bKflYvptAEFcJhO.sVk2ES.CdFlgCxdeFTMxDZ1WcWktomm', NULL, '2026-12-07 10:50:22', '2026-12-07 10:50:22', 'pengemudi', 'BB-DPK-0006', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applicants`
--
ALTER TABLE `applicants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `applicants_nip_unique` (`nip`),
  ADD KEY `applicants_user_id_foreign` (`user_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `driver_nips`
--
ALTER TABLE `driver_nips`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `driver_nips_nip_unique` (`nip`),
  ADD KEY `driver_nips_applicant_id_foreign` (`applicant_id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faqs_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_nip_unique` (`nip`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applicants`
--
ALTER TABLE `applicants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `driver_nips`
--
ALTER TABLE `driver_nips`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applicants`
--
ALTER TABLE `applicants`
  ADD CONSTRAINT `applicants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `driver_nips`
--
ALTER TABLE `driver_nips`
  ADD CONSTRAINT `driver_nips_applicant_id_foreign` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `faqs`
--
ALTER TABLE `faqs`
  ADD CONSTRAINT `faqs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
