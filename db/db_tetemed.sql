-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 03:54 PM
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
-- Database: `db_tetemed`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `answer_text` varchar(255) NOT NULL,
  `mapped_medicine_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id`, `question_id`, `answer_text`, `mapped_medicine_id`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 'Answer 1', 2, 'active', '2026-01-27 04:24:35', '2026-01-27 05:16:29', NULL),
(2, 1, 'Test Answer 2', 1, 'active', '2026-01-27 05:16:57', '2026-01-27 05:16:57', NULL),
(3, 1, 'Test answer for Q2', 1, 'active', '2026-01-28 09:01:11', '2026-01-28 09:01:11', NULL),
(4, 3, 'Need for testing purpose', 1, 'active', '2026-02-06 07:54:45', '2026-02-06 07:54:45', NULL),
(5, 3, 'Not needed now', 1, 'active', '2026-02-06 07:55:29', '2026-02-06 07:55:54', NULL);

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
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `degree` varchar(255) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `user_id`, `degree`, `specialization`, `profile_photo`, `created_at`, `updated_at`) VALUES
(1, 5, NULL, NULL, NULL, '2026-01-21 02:15:53', '2026-01-21 02:15:53');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_medicine_partner`
--

CREATE TABLE `doctor_medicine_partner` (
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `medicine_partner_id` bigint(20) UNSIGNED NOT NULL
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
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `medicine_partner_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `dosage` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `product_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `medicine_partner_id`, `category_id`, `name`, `dosage`, `price`, `status`, `product_image`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 7, 2, 'Nicardia XL 30P', '10ml', 20.00, 'active', 'semi.png', '2026-01-21 07:02:59', '2026-01-21 09:12:41', NULL),
(2, 4, 3, 'Remo MV 500', '500ml', 200.00, 'active', 'tirtz1.png', '2026-01-21 07:07:31', '2026-01-21 09:12:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `medicines_bkp21jan2026`
--

CREATE TABLE `medicines_bkp21jan2026` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `medicine_partner_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `dosage` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medicine_categories`
--

CREATE TABLE `medicine_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicine_categories`
--

INSERT INTO `medicine_categories` (`id`, `user_id`, `name`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 4, 'Sugar', 'active', '2026-01-21 03:01:39', '2026-01-21 03:32:04', NULL),
(2, 7, 'Blood Pressure', 'active', '2026-01-21 03:01:59', '2026-01-21 03:03:27', NULL),
(3, 4, 'Fever', 'active', '2026-01-21 03:35:54', '2026-01-21 03:45:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `medicine_partners`
--

CREATE TABLE `medicine_partners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `provider_name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicine_partners`
--

INSERT INTO `medicine_partners` (`id`, `user_id`, `provider_name`, `logo`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, NULL, '2026-01-20 13:38:21', '2026-01-20 13:38:21'),
(2, 7, NULL, NULL, '2026-01-21 02:20:05', '2026-01-21 02:20:05'),
(3, 8, NULL, NULL, '2026-01-22 02:28:02', '2026-01-22 02:28:02');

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
(4, '2026_01_14_083358_update_users_table', 2),
(5, '2026_01_14_101151_create_doctors_table', 3),
(6, '2026_01_14_110532_create_medicine_partners_table', 4),
(7, '2026_01_14_122927_create_patients_table', 5),
(8, '2026_01_14_130825_create_doctor_medicine_partner_table', 6),
(9, '2026_01_14_143616_create_medicine_categories_table', 7),
(10, '2026_01_15_065842_create_medicines_table', 8),
(11, '2026_01_15_083159_create_orders_table', 9),
(12, '2026_01_15_085426_create_order_items_table', 10),
(13, '2026_01_22_000000_create_questionnaires_table', 11),
(14, '2026_01_23_000000_create_questions_table', 11),
(15, '2026_01_23_000001_add_soft_deletes_to_questionnaires_table', 12),
(16, '2026_01_23_000002_add_soft_deletes_to_questions_table', 13),
(17, '2026_01_23_000000_create_answers_table', 14),
(18, '2026_01_26_144643_add_status_to_questions_table', 15),
(19, '2026_01_26_145229_add_status_to_questions_table', 16),
(20, '2026_01_26_000000_add_is_correct_and_status_to_answers_table', 17),
(21, '2026_02_04_112042_create_patient_question_answers_table', 18),
(22, '2026_02_04_125213_add_patient_id_to_patient_question_answers_table', 19),
(23, '2026_02_05_105637_add_personal_details_to_patient_question_answers_table', 20),
(24, '2026_02_06_081618_change_orders_patient_id_fk_to_users', 21),
(25, '2026_02_05_120158_add_image_to_medicines_table', 22),
(26, '2026_02_06_105008_change_orders_doctor_id_fk_to_users', 23),
(27, '2026_02_06_111420_add_doctor_approval_to_orders_table', 24);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `doctor_approval` enum('pending','approved') NOT NULL DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','success','failed') NOT NULL DEFAULT 'pending',
  `order_status` enum('pending','approved','shipped','delivered') NOT NULL DEFAULT 'pending',
  `vrio_order_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `patient_id`, `doctor_id`, `doctor_approval`, `total_amount`, `payment_status`, `order_status`, `vrio_order_id`, `created_at`, `updated_at`) VALUES
(1, 6, 2, 'approved', 10.00, 'success', 'approved', '18307', '2026-02-06 04:54:14', '2026-02-06 07:25:44'),
(2, 6, 2, 'approved', 10.00, 'success', 'approved', '18312', '2026-02-06 05:09:15', '2026-02-09 01:55:43'),
(3, 6, 2, 'pending', 10.00, 'success', 'approved', '18350', '2026-02-06 07:48:43', '2026-02-06 07:48:43'),
(4, 6, 2, 'pending', 10.00, 'success', 'approved', '18436', '2026-02-09 02:04:51', '2026-02-09 02:04:51'),
(5, 6, 2, 'pending', 10.00, 'success', 'approved', '28195', '2026-05-26 07:31:11', '2026-05-26 07:31:11'),
(6, 6, 2, 'approved', 10.00, 'success', 'approved', '28200', '2026-05-26 08:03:59', '2026-05-26 08:09:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `medicine_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `medicine_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 10.00, '2026-02-06 04:54:14', '2026-02-06 04:54:14'),
(2, 2, 2, 1, 10.00, '2026-02-06 05:09:15', '2026-02-06 05:09:15'),
(3, 3, 2, 1, 10.00, '2026-02-06 07:48:43', '2026-02-06 07:48:43'),
(4, 4, 2, 1, 10.00, '2026-02-09 02:04:51', '2026-02-09 02:04:51'),
(5, 5, 1, 1, 10.00, '2026-05-26 07:31:11', '2026-05-26 07:31:11'),
(6, 6, 2, 1, 10.00, '2026-05-26 08:03:59', '2026-05-26 08:03:59');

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
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `zip` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `user_id`, `address`, `city`, `state`, `country`, `zip`, `created_at`, `updated_at`) VALUES
(1, 6, NULL, NULL, NULL, NULL, NULL, '2026-01-21 02:17:21', '2026-01-21 02:17:21');

-- --------------------------------------------------------

--
-- Table structure for table `patient_question_answers`
--

CREATE TABLE `patient_question_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `gender` enum('male','female') DEFAULT NULL,
  `age` tinyint(3) UNSIGNED DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL,
  `questionarie_id` bigint(20) UNSIGNED DEFAULT NULL,
  `questionarie` varchar(255) DEFAULT NULL,
  `question_id` bigint(20) UNSIGNED DEFAULT NULL,
  `question` text DEFAULT NULL,
  `answers_id` bigint(20) UNSIGNED DEFAULT NULL,
  `answers` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_question_answers`
--

INSERT INTO `patient_question_answers` (`id`, `patient_id`, `gender`, `age`, `weight`, `height`, `questionarie_id`, `questionarie`, `question_id`, `question`, `answers_id`, `answers`, `created_at`, `updated_at`) VALUES
(1, 6, 'male', 80, 75.00, 180.00, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-05 05:49:14', '2026-02-05 05:49:14'),
(2, 6, NULL, NULL, NULL, NULL, 1, 'Test1', NULL, NULL, NULL, NULL, '2026-02-05 05:50:24', '2026-02-05 05:50:24'),
(3, 6, 'male', 68, 76.00, 180.00, 1, 'Test1', 2, 'Test question 1', 1, 'Answer 1', '2026-02-05 05:58:47', '2026-02-05 06:52:10'),
(4, 6, 'male', 30, 70.00, 180.00, 1, 'Test1', 3, 'Test Question 2', NULL, NULL, '2026-02-05 07:02:40', '2026-02-05 07:02:49'),
(5, 6, 'male', 35, 70.00, 80.00, 2, 'Test2', 1, 'Test question 2', 3, 'Test answer for Q2', '2026-02-05 07:04:17', '2026-02-05 07:04:32'),
(6, 6, 'male', 30, 70.00, 180.00, 1, 'Test1', 2, 'Test question 1', 1, 'Answer 1', '2026-02-06 05:04:16', '2026-02-06 05:04:40'),
(7, 6, 'male', 32, 67.00, 200.00, 1, 'Test1', 2, 'Test question 1', 1, 'Answer 1', '2026-02-06 07:46:12', '2026-02-06 07:46:32'),
(8, 6, 'male', 20, 65.00, 165.00, 1, 'Test1', 3, 'Test Question 2', 5, 'Not needed now', '2026-02-06 07:50:52', '2026-02-06 07:56:05'),
(9, 6, 'male', 30, 70.00, 180.00, 1, 'Test1', 3, 'Test Question 2', 4, 'Need for testing purpose', '2026-02-09 02:03:12', '2026-02-09 02:03:23'),
(10, 6, 'male', 29, 70.00, 170.00, 1, 'Test1', 2, 'Test question 1', 1, 'Answer 1', '2026-05-26 07:26:17', '2026-05-26 07:26:28'),
(11, 6, 'male', 35, 70.00, 140.00, 1, 'Test1', 3, 'Test Question 2', 4, 'Need for testing purpose', '2026-05-26 08:02:17', '2026-05-26 08:02:29');

-- --------------------------------------------------------

--
-- Table structure for table `questionnaires`
--

CREATE TABLE `questionnaires` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questionnaires`
--

INSERT INTO `questionnaires` (`id`, `title`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Test1', 'active', '2026-01-26 04:39:30', '2026-01-26 06:31:54', NULL),
(2, 'Test2', 'active', '2026-01-26 04:40:35', '2026-01-26 06:31:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `questionnaire_id` bigint(20) NOT NULL,
  `question_text` text NOT NULL,
  `step_order` int(11) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `questionnaire_id`, `question_text`, `step_order`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 'Test question 2', 2, 'active', '2026-01-26 09:29:22', '2026-01-26 09:38:35', NULL),
(2, 1, 'Test question 1', 1, 'active', '2026-01-26 09:41:32', '2026-01-26 09:43:39', NULL),
(3, 1, 'Test Question 2', 2, 'active', '2026-01-26 09:56:47', '2026-01-26 09:56:47', NULL);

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
('R2MLHQ8r9X5GVhr3qEccZ0wzMJu62nFrzgGLfdH6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiY2JFdzhjSVVRd2xwd0pWMG5yWjc0YWlCVFN4Ykk5ckdCZHVVN1JsdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6NzUzNi9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1779802156),
('Z3WPK19cf3IuKg0aeoTzTThhFmCrD7AbVjnVqTCK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWDkxYnZyVnY0NEcwdjlROTBRYW1jSUkxZWdQWkJqNFM2WG90S1R2RSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6NzUzNi9kb2N0b3IvZG9jdG9yQXBwcm92YWwiO3M6NToicm91dGUiO3M6MjE6ImRvY3Rvci5kb2N0b3JBcHByb3ZhbCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTM6ImxvZ2luX2RvY3Rvcl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1779802773);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` enum('admin','doctor','medicine_partner','patient') NOT NULL COMMENT '''admin'',''doctor'',''medicine_partner'',''patient''',
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `first_name`, `last_name`, `name`, `email`, `phone`, `email_verified_at`, `password`, `status`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'admin', '', '', 'Test5 Codeclouds8', 'prasun.kundu44r@codeclouds.in', '', NULL, '$2y$12$4caW876JbLetRGFhmOVgieQJCbmDBRpLvNjMB1tkZhbo3Td8DkIpq', 'active', NULL, '2026-01-14 01:30:16', '2026-01-16 02:36:41', NULL),
(2, 'doctor', 'Test5', 'Codeclouds10', ' Test5 Codeclouds10', 'test24@codeclouds.in', '0777776666', NULL, '$2y$12$EGSvyqqmTPEw/c3E3Qu1lOtmFNgDleOHf6TLouV80sHqexFudbB4.', 'active', NULL, '2026-01-15 08:14:54', '2026-01-16 01:03:51', NULL),
(3, 'patient', 'Test5', 'CodecloudsP', 'Test5 CodecloudsP', 'test25S@codeclouds.in', '0777776666', NULL, '$2y$12$Kh13SAjGLKyXI/3N1KJqseuk2dqjvunbMa7gVXDxiJEutjU7eTWjC', 'active', NULL, '2026-01-15 09:22:49', '2026-01-16 04:36:45', NULL),
(4, 'medicine_partner', 'Test', 'MedicalPartner', 'Test MedicalPartner', 'mediaclPartner@codeclouds.in', '0777776666', NULL, '$2y$12$Sk2UY5nVjBifBHoX3YJiZed/j4wIESM.aOJQD5fHgnf5W/4uOFcm2', 'active', NULL, '2026-01-20 03:01:48', '2026-01-20 03:02:40', NULL),
(5, 'doctor', 'Test5', 'Codeclouds8', 'Test5 Codeclouds8', 'testrr5@codeclouds.in', '9147382953', NULL, '$2y$12$Vi6TX7bPuGFNbfZqpozZHOmKy0zMmfhwZ8mupX3oBmd2ckNEvdM/K', 'active', NULL, '2026-01-21 02:15:53', '2026-01-21 02:15:53', NULL),
(6, 'patient', 'Test5', 'Codeclouds8', 'Test5 Codeclouds8', 'test456@codeclouds.in', '0777776666', NULL, '$2y$12$kgpHts9kk/4L.rVvtfy0/umIGNdy3kH7HghSQizbyz5i4eFdK94.W', 'active', NULL, '2026-01-21 02:17:21', '2026-01-21 02:17:21', NULL),
(7, 'medicine_partner', 'Test6', 'Codeclouds11', 'Test6 Codeclouds11', 'test66@codeclouds.in', '0777776666', NULL, '$2y$12$RaqQm2tUTQ8RaTzqparPouyFcdaVCipgiynRk7AraLu6JH0zIRCwm', 'active', NULL, '2026-01-21 02:20:05', '2026-01-21 02:20:05', NULL),
(8, 'medicine_partner', 'Test5', 'Codeclouds15', 'Test5 Codeclouds15', 'test56r@codeclouds.in', '0777776666', NULL, '$2y$12$sHo2cGdi31R.LPlDHNV5euOvkBsSeSdWU/DWMBZOURtTHDvkIuiNC', 'active', NULL, '2026-01-22 02:28:02', '2026-01-22 02:28:02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users_bkp14jan2026`
--

CREATE TABLE `users_bkp14jan2026` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users_bkp14jan2026`
--

INSERT INTO `users_bkp14jan2026` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test5 Codeclouds8', 'prasun.kundu44r@codeclouds.in', NULL, '$2y$12$2h1UcF.Yn14G5Lo0N8O5CODl3GofgphGSTiePt7fJBfBBJePXxZmm', NULL, '2026-01-14 01:30:16', '2026-01-14 01:30:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `answers_question_id_foreign` (`question_id`),
  ADD KEY `answers_mapped_medicine_id_foreign` (`mapped_medicine_id`);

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
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctors_user_id_foreign` (`user_id`);

--
-- Indexes for table `doctor_medicine_partner`
--
ALTER TABLE `doctor_medicine_partner`
  ADD PRIMARY KEY (`doctor_id`,`medicine_partner_id`),
  ADD KEY `doctor_medicine_partner_medicine_partner_id_foreign` (`medicine_partner_id`);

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
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicines_category_id_foreign` (`category_id`),
  ADD KEY `medicines_medicine_partner_id_foreign` (`medicine_partner_id`);

--
-- Indexes for table `medicines_bkp21jan2026`
--
ALTER TABLE `medicines_bkp21jan2026`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicines_medicine_partner_id_foreign` (`medicine_partner_id`),
  ADD KEY `medicines_category_id_foreign` (`category_id`);

--
-- Indexes for table `medicine_categories`
--
ALTER TABLE `medicine_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicine_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `medicine_partners`
--
ALTER TABLE `medicine_partners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicine_partners_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_patient_id_foreign` (`patient_id`),
  ADD KEY `orders_doctor_id_foreign` (`doctor_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_medicine_id_foreign` (`medicine_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patients_user_id_foreign` (`user_id`);

--
-- Indexes for table `patient_question_answers`
--
ALTER TABLE `patient_question_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_question_answers_patient_id_foreign` (`patient_id`);

--
-- Indexes for table `questionnaires`
--
ALTER TABLE `questionnaires`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `users_bkp14jan2026`
--
ALTER TABLE `users_bkp14jan2026`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `medicines_bkp21jan2026`
--
ALTER TABLE `medicines_bkp21jan2026`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medicine_categories`
--
ALTER TABLE `medicine_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `medicine_partners`
--
ALTER TABLE `medicine_partners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patient_question_answers`
--
ALTER TABLE `patient_question_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `questionnaires`
--
ALTER TABLE `questionnaires`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users_bkp14jan2026`
--
ALTER TABLE `users_bkp14jan2026`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_mapped_medicine_id_foreign` FOREIGN KEY (`mapped_medicine_id`) REFERENCES `medicines` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctor_medicine_partner`
--
ALTER TABLE `doctor_medicine_partner`
  ADD CONSTRAINT `doctor_medicine_partner_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctor_medicine_partner_medicine_partner_id_foreign` FOREIGN KEY (`medicine_partner_id`) REFERENCES `medicine_partners` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medicines`
--
ALTER TABLE `medicines`
  ADD CONSTRAINT `medicines_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `medicine_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medicines_medicine_partner_id_foreign` FOREIGN KEY (`medicine_partner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medicine_categories`
--
ALTER TABLE `medicine_categories`
  ADD CONSTRAINT `medicine_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medicine_partners`
--
ALTER TABLE `medicine_partners`
  ADD CONSTRAINT `medicine_partners_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patient_question_answers`
--
ALTER TABLE `patient_question_answers`
  ADD CONSTRAINT `patient_question_answers_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
