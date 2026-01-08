-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 08, 2026 at 04:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `meterangenz`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_01_145518_create_personal_access_tokens_table', 1),
(5, '2025_09_03_135013_create_role_table', 1),
(6, '2025_09_03_135346_add_id_role_to_users_table', 1),
(7, '2025_09_12_023553_create_tbl_kegiatan_table', 1),
(8, '2025_09_19_121653_create_tbl_pemasukan_table', 1),
(9, '2025_09_20_062848_add_dari_rt_and_status_to_users_table', 2),
(10, '2025_09_20_071604_add_tambah_kolom_to_users_table', 3),
(11, '2025_09_23_141449_add_id_user_to_tbl_kegiatan', 4),
(12, '2025_09_23_143427_add_id_bagian_to_tbl_pemasukan', 5),
(13, '2025_09_23_144918_create_tbl_pengeluaran_table', 6),
(14, '2025_09_24_041338_create_tbl_tagihan_table', 7),
(15, '2025_10_26_050059_add_status_to_tbl_kegiatan_table', 8),
(16, '2025_10_26_145847_create_tbl_setting_table', 9),
(17, '2025_10_27_141222_add_dari_rt_to_tbl_pemsukan_table', 10),
(18, '2025_10_28_035313_add_dari_rt_to_tbl_pengeluaran_table', 11),
(19, '2025_11_01_085057_add_dari_rt_to_tbl_tagihan_table', 12),
(20, '2026_01_04_150813_create_tbl_kas_table', 13),
(21, '2026_01_04_154338_create_tbl_bumdes_pemasukan_table', 14),
(22, '2026_01_04_154351_create_tbl_bumdes_pengeluaran_table', 14),
(23, '2026_01_04_155332_create_tbl_bumdes_pemasukan_table', 15),
(24, '2026_01_04_155339_create_tbl_bumdes_pengeluaran_table', 15);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'ADMIN', '2025-09-19 05:48:56', '2025-09-19 05:48:56'),
(2, 'PAK RT', '2025-09-19 05:48:56', '2025-09-19 05:48:56'),
(3, 'STAFF', '2025-09-19 05:48:56', '2025-09-19 05:48:56'),
(4, 'WARGA', '2025-09-19 05:48:56', '2025-09-19 05:48:56'),
(5, 'BUMDES', '2026-01-04 15:18:14', '2026-01-04 15:18:24');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('B7wCelxOcrReq6XGC7cfOUCcLqdW9ahC9IVwtFWU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUlgwT3lsSHFrYms0ckZLSU11OUUzQks1bEQzTkd1MVh5N3FpakVENyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9jZWstc2Vzc2lvbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1767835554),
('oULrdiM5LB1aMuWDZukra5lUIjtkUEbKAClNJemd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiMTJvM0RKS1U0dFpEQUdWQVlGcUdXSEViUUhsSGM2ZjJMTEhXc0NneCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NDoidXNlciI7YToxNDp7czoyOiJpZCI7aToxO3M6NDoibmFtZSI7czo5OiJUZXN0IFVzZXIiO3M6NToiZW1haWwiO3M6MTY6ImJ1bWRlbUBnbWFpbC5jb20iO3M6ODoidXNlcm5hbWUiO047czoxNzoiZW1haWxfdmVyaWZpZWRfYXQiO3M6Mjc6IjIwMjUtMDktMTlUMTI6NDg6NTYuMDAwMDAwWiI7czoxMDoiY3JlYXRlZF9hdCI7czoyNzoiMjAyNS0wOS0xOVQxMjo0ODo1Ni4wMDAwMDBaIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjI3OiIyMDI1LTA5LTE5VDEyOjQ4OjU2LjAwMDAwMFoiO3M6NzoiaWRfcm9sZSI7aTo1O3M6NzoiZGFyaV9ydCI7aTowO3M6Njoic3RhdHVzIjtzOjU6ImFrdGlmIjtzOjU6Im5vX2hwIjtOO3M6ODoibm9fcnVtYWgiO047czoyOiJydCI7aTowO3M6MjoicnciO2k6MDt9czo1OiJ0b2tlbiI7czozMTY6ImV5SjBlWEFpT2lKS1YxUWlMQ0poYkdjaU9pSklVekkxTmlKOS5leUpwYzNNaU9pSm9kSFJ3T2k4dmJHOWpZV3hvYjNOME9qZ3dNREF2WVhCcEwyeHZaMmx1SWl3aWFXRjBJam94TnpZM09ETTJNVGN4TENKbGVIQWlPakUzTmpjNE16azNOekVzSW01aVppSTZNVGMyTnpnek5qRTNNU3dpYW5ScElqb2lXRzQwWVcxR2VIaDVRelZMYjNsNVR5SXNJbk4xWWlJNklqRWlMQ0p3Y25ZaU9pSXlNMkprTldNNE9UUTVaall3TUdGa1lqTTVaVGN3TVdNME1EQTROekprWWpkaE5UazNObVkzSW4wLnpiNm5PcjRMdUNHemRsanNQR09LaTBmeFczSEx3MnZMZ1c3djJhajVPMlEiO3M6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO319', 1767836171),
('t3NytTljGtQL4VC8ApFfKLf9cRygccPF94xoU1p6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWEhoSlhKekMwZTU5bHJ4YVVJNW1VNmp1cWZoTFdyc09YOVhON3lDNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO319', 1767836956);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bumdes_pemasukan`
--

CREATE TABLE `tbl_bumdes_pemasukan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_kegiatan` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Approve','Draft','Proses') NOT NULL DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bumdes_pengeluaran`
--

CREATE TABLE `tbl_bumdes_pengeluaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_kegiatan` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Approve','Draft','Proses') NOT NULL DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kas`
--

CREATE TABLE `tbl_kas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_role` int(11) NOT NULL,
  `dari_rt` int(11) NOT NULL,
  `pemasukan` varchar(80) NOT NULL,
  `pengeluaran` varchar(80) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kegiatan`
--

CREATE TABLE `tbl_kegiatan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_role` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `status` enum('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_kegiatan`
--

INSERT INTO `tbl_kegiatan` (`id`, `id_role`, `nama`, `status`, `keterangan`, `created_at`, `updated_at`, `id_user`) VALUES
(1, 2, 'kegiatan 2', 'Aktif', NULL, '2025-09-19 05:55:07', '2025-09-19 05:55:07', 3),
(2, 2, 'kegiatan 1', 'Aktif', NULL, '2025-09-19 05:55:26', '2025-09-19 05:55:26', 4),
(4, 2, 'kegiatan 1', 'Aktif', NULL, '2025-10-25 22:44:53', '2025-10-26 06:43:50', 3),
(5, 2, 'kegiatan mobile 1', 'Aktif', NULL, '2025-10-25 23:34:58', '2025-10-25 23:34:58', 3),
(6, 2, 'kegiatan mobile 2', 'Aktif', NULL, '2025-10-25 23:40:29', '2025-10-25 23:40:29', 3),
(7, 2, 'saya', 'Aktif', NULL, '2025-10-26 00:03:37', '2025-10-26 00:03:37', 3),
(8, 2, 'kami', 'Aktif', NULL, '2025-10-26 00:14:10', '2025-10-26 00:14:10', 3),
(9, 2, 'cek12', 'Aktif', NULL, '2025-12-24 22:09:13', '2025-12-24 22:09:30', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pemasukan`
--

CREATE TABLE `tbl_pemasukan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `dari_rt` int(11) NOT NULL,
  `id_kegiatan` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` enum('Approve','Proses') NOT NULL DEFAULT 'Proses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_pemasukan`
--

INSERT INTO `tbl_pemasukan` (`id`, `id_user`, `dari_rt`, `id_kegiatan`, `nama`, `nominal`, `keterangan`, `tanggal`, `created_at`, `updated_at`, `status`) VALUES
(2, 4, 3, 2, 'Donasi B', 500000.00, 'Donasi acara B', '2025-09-20', '2025-10-27 21:57:15', '2025-10-27 22:14:24', 'Approve'),
(3, 4, 4, 2, 'Donasi B', 500000.00, 'Donasi acara B', '2025-09-20', '2025-10-27 21:57:15', '2025-10-27 21:57:15', 'Proses');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pengeluaran`
--

CREATE TABLE `tbl_pengeluaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `dari_rt` int(11) NOT NULL,
  `id_kegiatan` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` enum('Approve','Proses') NOT NULL DEFAULT 'Proses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_setting`
--

CREATE TABLE `tbl_setting` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `status` enum('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tagihan`
--

CREATE TABLE `tbl_tagihan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `id_role` bigint(20) UNSIGNED NOT NULL,
  `dari_rt` int(11) NOT NULL,
  `tagihan_air` decimal(15,2) NOT NULL,
  `tagihan_sampah` decimal(15,2) NOT NULL,
  `pembayaran` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Lunas','Belum Lunas') NOT NULL DEFAULT 'Belum Lunas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `harga_air` decimal(15,2) NOT NULL,
  `harga_sampah` decimal(15,2) NOT NULL,
  `total_meteran` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_role` int(11) NOT NULL,
  `dari_rt` int(11) NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `no_hp` varchar(255) NOT NULL,
  `no_rumah` varchar(255) NOT NULL,
  `rt` int(11) NOT NULL,
  `rw` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `id_role`, `dari_rt`, `status`, `no_hp`, `no_rumah`, `rt`, `rw`) VALUES
(1, 'Test User', 'bumdem@gmail.com', NULL, '2025-09-19 05:48:56', '$2y$12$r9LvfoXQKhx0WdG3.oEpMOQcFi7XX7dUHvBN5cv1MfOqH6g3tqv0K', '6WArdckuts', '2025-09-19 05:48:56', '2025-09-19 05:48:56', 5, 0, 'aktif', '', '', 0, 0),
(2, 'Demo', 'admin@gmail.com', NULL, NULL, '$2y$12$.6FQxOcZQZYcZVwaPorHyeGC5tqJA74DdVZwUIglCWbg5Ib4WhhC6', NULL, '2025-09-19 05:54:20', '2025-09-19 05:54:20', 1, 0, 'aktif', '', '', 0, 0),
(3, 'RT 06 dusun toman', 'rt06@gmail.com', 'rt 06', NULL, '$2y$12$r9LvfoXQKhx0WdG3.oEpMOQcFi7XX7dUHvBN5cv1MfOqH6g3tqv0K', NULL, '2025-09-20 00:37:00', '2025-09-20 01:17:56', 2, 0, 'aktif', '08123456789', '12A', 6, 1),
(4, 'RT 05', 'rt05@gmail.com', 'rt 05', NULL, '$2y$12$mWGdpFT3QXsV8ms8FQV.AeoOcHUtGgpEbwtTyEoFdfheyZgOu3lva', NULL, '2025-09-20 00:57:49', '2025-09-20 00:57:49', 3, 3, 'aktif', '08123456789', '12A', 5, 1),
(5, 'warga rt 06', 'user1@gmail.com', 'warga rt 06', NULL, '$2y$12$cVkDQE0BkXBKzkfgOwh0Du0HO3Qu6bdWEC7h4yAANNclBwWfsuTAW', NULL, '2025-10-30 04:36:07', '2025-10-30 04:36:07', 4, 3, 'aktif', '08123456789', '12A', 5, 1),
(6, 'warga rt 06 2', 'user2@gmail.com', 'warga rt 06 2', NULL, '$2y$12$UsU5pkgZf6ObrJr4FFZTCOJjrcxev7Unbzqor9iJ9hTVkxv9LKj2G', NULL, '2025-10-31 17:12:10', '2025-10-31 17:12:10', 4, 3, 'aktif', '08123456789', '14A', 6, 1),
(7, 'warga rt 06 3', 'user3@gmail.com', 'warga rt 06 3', NULL, '$2y$12$Sj5ylDVe9Lu.MGo2A2YDCO0Z8xBx..kwWYqAr6uQT8dmqpSKmMRhm', NULL, '2025-10-31 17:12:50', '2025-10-31 17:12:50', 4, 3, 'aktif', '08123456789', '15A', 6, 1),
(8, 'warga rt 06 4', 'user4@gmail.com', 'warga rt 06 4', NULL, '$2y$12$1gJiULoccTMetbfDaOUcMewsXlVctgIVTXJBG8JRyYDPs01OK2Yfe', NULL, '2025-10-31 17:13:07', '2025-10-31 17:13:07', 4, 3, 'aktif', '08123456789', '16A', 6, 1),
(9, 'warga rt 06 5', 'user5@gmail.com', 'warga rt 06 5', NULL, '$2y$12$m.3uVNx/o.cXHRgDaTHpKOH15YUae5LkjKp63iW6n.LSxpdqoJxfW', NULL, '2025-10-31 17:13:22', '2025-10-31 17:13:22', 4, 3, 'aktif', '08123456789', '17A', 6, 1),
(10, 'warga rt 06 6', 'user6@gmail.com', 'warga rt 06 6', NULL, '$2y$12$8yxhaFMFVnygdYZVzWULaurqdnzNCWDfov7ZrsUjaBsIRpG5AGCb2', NULL, '2025-10-31 17:13:42', '2025-10-31 17:13:42', 4, 3, 'aktif', '08123456789', '18A', 6, 1),
(11, 'warga rt 06 7', 'user7@gmail.com', 'warga rt 06 7', NULL, '$2y$12$VwrR2hTerpCR.3E4xMJwx.QzknmADbuC9ygAslTPE3L5YikvScF0a', NULL, '2025-10-31 17:13:55', '2025-10-31 17:13:55', 4, 3, 'aktif', '08123456789', '19A', 6, 1),
(12, 'warga rt 06 8', 'user8@gmail.com', 'warga rt 06 8', NULL, '$2y$12$12VqmphJHZyo6/1teud6Ie2MCszHf5DlbaVmVI9mO.L1IUgqvsfy.', NULL, '2025-10-31 17:14:12', '2025-10-31 17:14:12', 4, 3, 'aktif', '08123456789', '20A', 6, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tbl_bumdes_pemasukan`
--
ALTER TABLE `tbl_bumdes_pemasukan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_bumdes_pengeluaran`
--
ALTER TABLE `tbl_bumdes_pengeluaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_kas`
--
ALTER TABLE `tbl_kas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_kegiatan`
--
ALTER TABLE `tbl_kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pemasukan`
--
ALTER TABLE `tbl_pemasukan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tbl_pemasukan_id_user_foreign` (`id_user`),
  ADD KEY `tbl_pemasukan_id_kegiatan_foreign` (`id_kegiatan`);

--
-- Indexes for table `tbl_pengeluaran`
--
ALTER TABLE `tbl_pengeluaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tbl_pengeluaran_id_user_foreign` (`id_user`),
  ADD KEY `tbl_pengeluaran_id_kegiatan_foreign` (`id_kegiatan`);

--
-- Indexes for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_tagihan`
--
ALTER TABLE `tbl_tagihan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tbl_tagihan_id_user_foreign` (`id_user`),
  ADD KEY `tbl_tagihan_id_role_foreign` (`id_role`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_bumdes_pemasukan`
--
ALTER TABLE `tbl_bumdes_pemasukan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_bumdes_pengeluaran`
--
ALTER TABLE `tbl_bumdes_pengeluaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_kas`
--
ALTER TABLE `tbl_kas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_kegiatan`
--
ALTER TABLE `tbl_kegiatan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_pemasukan`
--
ALTER TABLE `tbl_pemasukan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_pengeluaran`
--
ALTER TABLE `tbl_pengeluaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_tagihan`
--
ALTER TABLE `tbl_tagihan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_pemasukan`
--
ALTER TABLE `tbl_pemasukan`
  ADD CONSTRAINT `tbl_pemasukan_id_kegiatan_foreign` FOREIGN KEY (`id_kegiatan`) REFERENCES `tbl_kegiatan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_pemasukan_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_pengeluaran`
--
ALTER TABLE `tbl_pengeluaran`
  ADD CONSTRAINT `tbl_pengeluaran_id_kegiatan_foreign` FOREIGN KEY (`id_kegiatan`) REFERENCES `tbl_kegiatan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_pengeluaran_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_tagihan`
--
ALTER TABLE `tbl_tagihan`
  ADD CONSTRAINT `tbl_tagihan_id_role_foreign` FOREIGN KEY (`id_role`) REFERENCES `role` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_tagihan_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
