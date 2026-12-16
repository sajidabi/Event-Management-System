-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 16, 2026 at 08:05 AM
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
-- Database: `school-lms`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `package_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_name` varchar(150) NOT NULL,
  `event_type` varchar(100) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `event_location` varchar(255) NOT NULL,
  `guest_count` int(10) UNSIGNED DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','accepted','rejected','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `customer_id`, `vendor_id`, `service_id`, `package_id`, `event_name`, `event_type`, `event_date`, `event_time`, `event_location`, `guest_count`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 3, 2, NULL, 'sara wedding', 'Wedding', '2026-11-27', '09:00:00', 'hussainabad', NULL, NULL, 'rejected', '2026-11-27 23:39:11', '2026-12-13 19:08:13'),
(2, 5, 3, 2, NULL, 'muntaha wedding', 'Wedding', '2026-11-28', NULL, 'skardu', NULL, NULL, 'rejected', '2026-11-27 23:51:11', '2026-11-29 00:17:25'),
(3, 5, 3, 2, NULL, 'Tahira wedding', 'Walima', '2026-11-28', NULL, 'skardu', NULL, NULL, 'completed', '2026-11-28 19:06:52', '2026-11-30 01:51:13'),
(4, 5, 3, 2, 2, 'hamida wedding', 'Wedding', '2026-12-02', '09:00:00', 'skardu', NULL, NULL, 'completed', '2026-12-02 16:35:09', '2026-12-13 19:09:51'),
(5, 5, 3, 2, 2, 'Test Wedding', 'Wedding', '2026-12-21', '09:00:00', 'Skardu', 28, 'This is a test booking.', 'cancelled', '2026-12-15 13:53:29', '2026-12-15 14:23:10');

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Wedding', 'Complete wedding planning, venue decoration and event management services.', '2026-12-04 23:04:50', '2026-12-04 23:11:49'),
(2, 'Mehndi', 'Mehndi event planning and decoration services.', '2026-12-04 23:06:17', '2026-12-04 23:06:17'),
(3, 'Birthday', 'Birthday party planning and decoration services.', '2026-12-04 23:07:02', '2026-12-04 23:07:02'),
(4, 'Engagement', 'Engagement event planning and decoration services.', '2026-12-04 23:07:40', '2026-12-04 23:07:40');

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
(4, '2026_12_12_063825_create_categories_table', 2),
(5, '2026_12_12_064120_create_vendor_services_table', 2),
(6, '2026_12_12_064430_create_vendor_packages_table', 2),
(7, '2026_12_12_064609_create_vendor_profiles_table', 2),
(8, '2026_12_12_064816_create_vendor_galleries_table', 2),
(9, '2026_12_12_064946_create_vendor_availabilities_table', 2),
(10, '2026_12_12_065147_create_vendor_reviews_table', 2),
(11, '2026_12_12_065329_create_bookings_table', 2);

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
('jCN1Atn86r9CAnolRSb9HZcpqA0FPYrzWFw0n2Sj', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiandVdFlHYXR0b25WOGJ2Q3NkWGFzSmhrak00dEk3TTk3dW41MkRWNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797400321),
('LWrHQUdtc8TQvKoPbdduo6i1ifKmArHvruzyO9Jb', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibnJqanVhQUxWdnhRazVSN0RUZGFwTVhkV3MyUmY3R2xsV2o4ODFseiI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MztzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rhc2hib2FyZCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1797400384),
('Otwg1HJFxC0FmwOJLyrUEoTuc5PfWSFT8wrBrD7w', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQnJuTVhBOVp5ZEkwSUNNREZpcVNPMWhCZm5aM21obXlETjh6VFpHdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1797400351),
('SLjrB1V8xn3KGPfcpSDk1iXfKiV4NzhMMzZ2pynr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMkp5OGxCS05Lck1hNmV3MWdUaVlQaTZEWFJrcnN2MWRiVmtmaU9uSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797400323),
('uuvpSOV54n0hmIjkQOHLKtPQJUtVwv1I6R5ABZsx', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibDlDNEg5Z3d5TWhRVlBUSGNDMWlKZnl6cHI1YmlkRTBiRXN1ZU1ZWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jdXN0b21lci9teS1ib29raW5ncyI7czo1OiJyb3V0ZSI7czoyMzoiY3VzdG9tZXIuYm9va2luZ3MuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo1O3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJlNmE4NWE0N2QxZmZjYzdlMDkxODdlMjYwMmE3NGUxOWMyMGU2NDM4YTI0N2ZmOWNlMjFmOTkzMTRkMzc2YjlhIjt9', 1797401247);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `role` enum('admin','vendor','customer') NOT NULL DEFAULT 'customer',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `profile_image`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `status`) VALUES
(1, 'sara', 'sara@gmail.com', NULL, NULL, NULL, 'customer', NULL, '$2y$12$X/ZhUFs2s8Q7iRjQJJI2IOSX94bh2xCs9f3qd24MEjejg/EQ2TA82', NULL, '2026-11-11 15:11:05', '2026-12-12 23:57:28', 'active'),
(2, 'EventEase Admin', 'admin@eventease.com', NULL, NULL, NULL, 'admin', NULL, '$2y$12$rmSzNnQtMPVcBZCWUMxiE.XDBURhB5.o5L/SHTFderm/AAMmjjMyW', NULL, '2026-11-11 23:19:38', '2026-11-11 23:19:38', 'active'),
(3, 'Ali Vendor', 'vendor1@gmail.com', NULL, NULL, NULL, 'vendor', NULL, '$2y$12$tSjUc0YCyR0dHuT7KgBesuz5zoLz2JcgJvak0qGbT.S/5yRteNS1C', 'B13ZFXJWRk3iZdZprBe13OsYQ2vefVPORqKPn6iSRmklTZVQTui3wWrTLfGA', '2026-11-11 23:53:04', '2026-12-12 23:56:56', 'active'),
(4, 'muntaha', 'muntaha@gmail.com', NULL, NULL, NULL, 'customer', NULL, '$2y$12$iOOJ.uIAHrQdjqW8bqI7BeBbYGGzGs1J8/op/QufoS7UXm5fywLm.', NULL, '2026-11-15 16:10:49', '2026-11-15 16:10:49', 'active'),
(5, 'javeria', 'javeria@gmail.com', '03546437743', 'hussainabad', 'customer_profiles/kFhKBnRys529CQzNeK7Bb6eAHQNfOLQs1mD9Tws3.jpg', 'customer', NULL, '$2y$12$6jB45SayElLOp7JfMw21JuHKA5VX8jmrIQwtT3rRQ/bZXE8/6T0JS', NULL, '2026-11-26 16:35:56', '2026-12-15 13:46:22', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_availabilities`
--

CREATE TABLE `vendor_availabilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_availabilities`
--

INSERT INTO `vendor_availabilities` (`id`, `vendor_id`, `day_of_week`, `start_time`, `end_time`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 3, 'Monday', '09:00:00', '17:00:00', 1, '2026-11-26 21:41:54', '2026-12-13 19:01:14'),
(2, 3, 'Tuesday', '09:00:00', '17:00:00', 1, '2026-11-26 21:41:54', '2026-12-13 19:01:14'),
(3, 3, 'Wednesday', '09:00:00', '17:00:00', 1, '2026-11-26 21:41:54', '2026-12-13 19:01:14'),
(4, 3, 'Thursday', '09:00:00', '17:00:00', 1, '2026-11-26 21:41:54', '2026-12-13 19:01:14'),
(5, 3, 'Friday', '09:00:00', '17:00:00', 1, '2026-11-26 21:41:54', '2026-12-13 19:01:14'),
(6, 3, 'Saturday', NULL, NULL, 0, '2026-11-26 21:41:54', '2026-11-26 21:41:54'),
(7, 3, 'Sunday', NULL, NULL, 0, '2026-11-26 21:41:54', '2026-11-26 21:41:54');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_galleries`
--

CREATE TABLE `vendor_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_galleries`
--

INSERT INTO `vendor_galleries` (`id`, `vendor_id`, `image_path`, `caption`, `created_at`, `updated_at`) VALUES
(2, 3, 'vendor-gallery/nILm9oqmOBdiH49R7EDQtMK3ZK8b9M382yXbLiFE.jpg', 'hotel room', '2026-12-01 01:10:30', '2026-12-01 01:10:30');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_packages`
--

CREATE TABLE `vendor_packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `package_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_packages`
--

INSERT INTO `vendor_packages` (`id`, `vendor_id`, `service_id`, `package_name`, `description`, `price`, `status`, `created_at`, `updated_at`) VALUES
(2, 3, 2, 'Basic', 'gjhgfj', 3000.00, 'active', '2026-11-21 14:29:18', '2026-11-21 14:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_profiles`
--

CREATE TABLE `vendor_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `business_name` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_profiles`
--

INSERT INTO `vendor_profiles` (`id`, `user_id`, `business_name`, `phone`, `address`, `description`, `profile_image`, `created_at`, `updated_at`) VALUES
(1, 3, 'Sajida Event Planners', '03001234567', 'Skardu, Gilgit-Baltistan', 'We provide professional wedding and event decoration services.', 'vendor_profiles/TRwCiQOwsREyDDAHdDH3o2ZxzO2Wbw6BSzCzaLp0.png', '2026-11-12 12:53:30', '2026-12-13 18:29:59');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_reviews`
--

CREATE TABLE `vendor_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `vendor_reviews`
--

INSERT INTO `vendor_reviews` (`id`, `customer_id`, `vendor_id`, `service_id`, `rating`, `comment`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 3, 2, 5, 'The vendor provided excellent decoration services. I am very satisfied with the service.', 'rejected', '2026-11-30 01:54:29', '2026-12-13 17:53:11');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_services`
--

CREATE TABLE `vendor_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `service_name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `service_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_services`
--

INSERT INTO `vendor_services` (`id`, `vendor_id`, `service_name`, `category`, `description`, `price`, `service_image`, `status`, `created_at`, `updated_at`) VALUES
(2, 3, 'Wedding Decoration', 'Decoration', 'Beautiful wedding stage and hall decoration', 2999.88, 'vendor_services/xQ4z1rphe8C0kmGrD1un5DBPVaWDD1oRUe279n0V.png', 'active', '2026-11-15 15:18:57', '2026-12-15 23:54:27'),
(4, 3, 'Mehndi Decoration', 'Decoration', 'Mehndi stage decoration for your special day.', 15000.00, 'vendor_services/C7O05rGHCFUyL3diFEn36ApEcTZM5MbDIS6sUbLg.png', 'active', '2026-12-15 23:56:43', '2026-12-16 00:00:25'),
(5, 3, 'Birthday Decoration', 'Decoration', 'Beautiful birthday party decoration.', 12000.00, 'vendor_services/2MKgdOg5pyDYvE0JiTuw6epGIkDmEkwtOn0qWwzz.png', 'active', '2026-12-16 00:02:29', '2026-12-16 00:02:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bookings_customer` (`customer_id`),
  ADD KEY `fk_bookings_vendor` (`vendor_id`),
  ADD KEY `fk_bookings_service` (`service_id`),
  ADD KEY `fk_bookings_package` (`package_id`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vendor_availabilities`
--
ALTER TABLE `vendor_availabilities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_vendor_day` (`vendor_id`,`day_of_week`);

--
-- Indexes for table `vendor_galleries`
--
ALTER TABLE `vendor_galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_vendor_gallery_user` (`vendor_id`);

--
-- Indexes for table `vendor_packages`
--
ALTER TABLE `vendor_packages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_vendor_packages_user` (`vendor_id`),
  ADD KEY `fk_vendor_packages_service` (`service_id`);

--
-- Indexes for table `vendor_profiles`
--
ALTER TABLE `vendor_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `vendor_reviews`
--
ALTER TABLE `vendor_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_customer` (`customer_id`),
  ADD KEY `fk_review_vendor` (`vendor_id`),
  ADD KEY `fk_review_service` (`service_id`);

--
-- Indexes for table `vendor_services`
--
ALTER TABLE `vendor_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_vendor_services_user` (`vendor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `vendor_availabilities`
--
ALTER TABLE `vendor_availabilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vendor_galleries`
--
ALTER TABLE `vendor_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor_packages`
--
ALTER TABLE `vendor_packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor_profiles`
--
ALTER TABLE `vendor_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendor_reviews`
--
ALTER TABLE `vendor_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendor_services`
--
ALTER TABLE `vendor_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bookings_package` FOREIGN KEY (`package_id`) REFERENCES `vendor_packages` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_bookings_service` FOREIGN KEY (`service_id`) REFERENCES `vendor_services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bookings_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_availabilities`
--
ALTER TABLE `vendor_availabilities`
  ADD CONSTRAINT `fk_vendor_availability_user` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_galleries`
--
ALTER TABLE `vendor_galleries`
  ADD CONSTRAINT `fk_vendor_gallery_user` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_packages`
--
ALTER TABLE `vendor_packages`
  ADD CONSTRAINT `fk_vendor_packages_service` FOREIGN KEY (`service_id`) REFERENCES `vendor_services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_vendor_packages_user` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_profiles`
--
ALTER TABLE `vendor_profiles`
  ADD CONSTRAINT `fk_vendor_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_reviews`
--
ALTER TABLE `vendor_reviews`
  ADD CONSTRAINT `fk_review_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_service` FOREIGN KEY (`service_id`) REFERENCES `vendor_services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_services`
--
ALTER TABLE `vendor_services`
  ADD CONSTRAINT `fk_vendor_services_user` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
