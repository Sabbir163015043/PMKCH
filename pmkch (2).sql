-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2026 at 09:01 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pmkch`
--

-- --------------------------------------------------------

--
-- Table structure for table `aboutpmkhs`
--

CREATE TABLE `aboutpmkhs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(500) NOT NULL,
  `slug` varchar(500) NOT NULL,
  `mission` varchar(1000) NOT NULL,
  `vision` varchar(1000) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_2` varchar(255) DEFAULT NULL,
  `details` text NOT NULL,
  `t_department` varchar(500) NOT NULL,
  `t_doctors` varchar(500) NOT NULL,
  `t_nurse` varchar(500) NOT NULL,
  `t_patient` varchar(500) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_two` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `long_description` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ads`
--

CREATE TABLE `ads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(300) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ads`
--

INSERT INTO `ads` (`id`, `title`, `slug`, `status`, `image`, `created_at`, `updated_at`) VALUES
(2, 'desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum', 'desktop-publishing-software-like-aldus-pagemaker-including-versions-of-lorem-ipsum', 0, 'backend/img/notices/1kRgDHAuaASq5ADHZysj.jpg', '2026-03-04 22:12:51', '2026-03-11 23:17:08');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(300) NOT NULL,
  `organization` varchar(200) NOT NULL,
  `date` varchar(100) NOT NULL,
  `experience` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(14) NOT NULL,
  `address` varchar(100) NOT NULL,
  `resume` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `attendance_date` date NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'Present',
  `late_status` tinyint(1) NOT NULL DEFAULT 0,
  `late_minutes` int(11) NOT NULL DEFAULT 0,
  `work_duration` varchar(191) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `checkin_image` varchar(1000) DEFAULT NULL,
  `checkout_image` varchar(1000) DEFAULT NULL,
  `checkin_latitude` varchar(1000) DEFAULT NULL,
  `checkin_longitude` varchar(1000) DEFAULT NULL,
  `checkout_latitude` varchar(1000) DEFAULT NULL,
  `checkout_longitude` varchar(1000) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `user_id`, `attendance_date`, `check_in`, `check_out`, `status`, `late_status`, `late_minutes`, `work_duration`, `remarks`, `checkin_image`, `checkout_image`, `checkin_latitude`, `checkin_longitude`, `checkout_latitude`, `checkout_longitude`, `created_at`, `updated_at`) VALUES
(19, 1, '2026-05-14', '15:52:47', '15:53:45', 'Late', 1, 412, '0 Hours 0 Minutes', NULL, '1778752367_checkin.png', '1778752425_checkout.jpeg', '23.912207108516757', '90.3149835834801', '23.912220438747863', '90.31498449697327', '2026-05-14 09:52:47', '2026-05-14 09:53:45'),
(21, 1, '2026-06-04', '16:49:40', NULL, 'Late', 1, 469, NULL, NULL, '1780570180_checkin.png', NULL, '23.912177855164863', '90.31495711963406', NULL, NULL, '2026-06-04 10:49:40', '2026-06-04 10:49:40');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `short_description` varchar(1000) DEFAULT NULL,
  `details` text NOT NULL,
  `post_date` varchar(200) NOT NULL,
  `post_time` varchar(200) NOT NULL,
  `image` varchar(191) NOT NULL,
  `meta_keyword` varchar(1000) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `careers`
--

CREATE TABLE `careers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_name` text NOT NULL,
  `slug` text NOT NULL,
  `location` text NOT NULL,
  `qualification` text NOT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_cat` int(11) DEFAULT NULL,
  `cat_name` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_cat`, `cat_name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(4, NULL, 'New', 'new', 1, '2026-05-05 09:03:25', '2026-05-05 09:03:25');

-- --------------------------------------------------------

--
-- Table structure for table `clientimages`
--

CREATE TABLE `clientimages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `image` varchar(191) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `email` varchar(200) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `nid_no` varchar(200) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_deposits`
--

CREATE TABLE `client_deposits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` int(11) NOT NULL,
  `deposit_no` varchar(50) NOT NULL,
  `deposit_amount` double(14,2) NOT NULL DEFAULT 0.00,
  `deposit_date` date NOT NULL,
  `remark` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_expenses`
--

CREATE TABLE `client_expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` int(11) NOT NULL,
  `deposit_id` int(11) NOT NULL,
  `expense_amount` double(14,2) NOT NULL DEFAULT 0.00,
  `expense_date` date NOT NULL,
  `identity_key` varchar(50) DEFAULT NULL,
  `remark` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_expense_for_items`
--

CREATE TABLE `client_expense_for_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` int(11) NOT NULL,
  `item` varchar(100) DEFAULT NULL,
  `size` varchar(100) DEFAULT NULL,
  `color` varchar(100) DEFAULT NULL,
  `quantity` double(14,2) NOT NULL DEFAULT 0.00,
  `price` double(14,2) NOT NULL DEFAULT 0.00,
  `expense_date` date NOT NULL,
  `identity_key` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_reviews`
--

CREATE TABLE `client_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `address` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(191) NOT NULL,
  `post_date` varchar(200) NOT NULL,
  `post_time` varchar(200) NOT NULL,
  `meta_keyword` varchar(1000) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `daily_works`
--

CREATE TABLE `daily_works` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `designations`
--

CREATE TABLE `designations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(300) NOT NULL,
  `grade` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `designations`
--

INSERT INTO `designations` (`id`, `name`, `grade`, `status`, `created_at`, `updated_at`) VALUES
(3, 'SCO', '11', 1, '2026-05-21 09:15:24', '2026-05-21 09:15:24'),
(4, 'CO', '12', 1, '2026-05-21 09:15:31', '2026-05-21 09:16:45'),
(5, 'BM', '10', 1, '2026-05-21 09:15:40', '2026-05-21 09:15:40');

-- --------------------------------------------------------

--
-- Table structure for table `directors`
--

CREATE TABLE `directors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(500) NOT NULL,
  `slug` varchar(500) NOT NULL,
  `designation` varchar(1000) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `details` text NOT NULL,
  `link` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `div_id` int(11) NOT NULL,
  `dis_name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `divisions`
--

CREATE TABLE `divisions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `div_name` varchar(100) NOT NULL,
  `detail` text NOT NULL,
  `post_date` varchar(200) NOT NULL,
  `post_time` varchar(200) NOT NULL,
  `image` varchar(191) NOT NULL,
  `meta_keyword` varchar(1000) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` text DEFAULT NULL,
  `degree` text DEFAULT NULL,
  `details` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctor_profiles`
--

CREATE TABLE `doctor_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `title` varchar(600) NOT NULL,
  `slug` varchar(600) NOT NULL,
  `speciality` varchar(500) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `degree` text NOT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dristubutors`
--

CREATE TABLE `dristubutors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(300) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `details` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dristubutors`
--

INSERT INTO `dristubutors` (`id`, `name`, `slug`, `image`, `phone`, `email`, `details`, `status`, `created_at`, `updated_at`) VALUES
(3, 'no', 'no', 'backend/img/dristubutors/6UHSU6yjCodil1ViTIUI.png', '01706735774', 'sabbirhossain.tct94@gmail.com', 'cbg', 1, '2026-05-05 09:03:40', '2026-05-05 09:03:40');

-- --------------------------------------------------------

--
-- Table structure for table `employeds`
--

CREATE TABLE `employeds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(300) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `nid` varchar(200) NOT NULL,
  `gender` varchar(200) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `joining_date` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `status` varchar(200) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employeds`
--

INSERT INTO `employeds` (`id`, `employee_id`, `name`, `email`, `phone`, `nid`, `gender`, `dob`, `joining_date`, `address`, `status`, `image`, `created_at`, `updated_at`) VALUES
(4, '9685958', 'Shawon Khan', 'sabbirhossain.tct946@gmail.com', '01706735763', '8693834499', 'Female', '2008-05-02', '2026-05-23', 'Dhaka,Bangladesh', '1', NULL, '2026-05-21 08:39:21', '2026-05-22 07:03:24'),
(5, '0236', 'Shawon Khan', 'sabbirhossain.tct99@gmail.com', '01706735778', '8693834469', 'Male', '2008-05-01', '2026-05-01', 'Dhaka,Bangladesh', '1', NULL, '2026-05-21 11:04:03', '2026-05-21 11:04:03'),
(6, '00056', 'Rubayed Hasan', 'rubayed@gmail.com', '01569856988', '9568459532', 'Male', '2008-05-01', '2026-05-01', 'Momota Polli Resort , Zirabo,Ashulia,Dhaka', '1', NULL, '2026-05-21 11:16:10', '2026-05-21 11:16:10');

-- --------------------------------------------------------

--
-- Table structure for table `employe_histories`
--

CREATE TABLE `employe_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(300) NOT NULL,
  `designation_id` varchar(300) NOT NULL,
  `branch_id` varchar(200) DEFAULT NULL,
  `zone_id` varchar(200) NOT NULL,
  `start_date` varchar(200) NOT NULL,
  `end_date` varchar(200) DEFAULT NULL,
  `is_current` varchar(200) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employe_histories`
--

INSERT INTO `employe_histories` (`id`, `employee_id`, `designation_id`, `branch_id`, `zone_id`, `start_date`, `end_date`, `is_current`, `photo`, `remarks`, `created_at`, `updated_at`) VALUES
(6, '6', '4', '13', '10', '2026-05-20', '2026-05-22 12:40:39', '0', NULL, NULL, '2026-05-21 11:22:09', '2026-05-22 06:40:39'),
(7, '5', '5', '3', '2', '2026-05-16', NULL, '1', NULL, NULL, '2026-05-22 06:16:21', '2026-05-22 06:31:02'),
(8, '6', '5', '5', '4', '2026-05-24', NULL, '1', NULL, NULL, '2026-05-22 06:40:39', '2026-05-22 06:40:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feadbacks`
--

CREATE TABLE `feadbacks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(14) NOT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `image_cats`
--

CREATE TABLE `image_cats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cat_name` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `image_galleries`
--

CREATE TABLE `image_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `information`
--

CREATE TABLE `information` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(500) NOT NULL,
  `slug` varchar(500) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_apllications`
--

CREATE TABLE `leave_apllications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(300) NOT NULL,
  `title` text NOT NULL,
  `days` varchar(200) NOT NULL,
  `details` text NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `status` varchar(500) NOT NULL DEFAULT 'Pending',
  `start` date DEFAULT NULL,
  `end` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_apllications`
--

INSERT INTO `leave_apllications` (`id`, `user_id`, `title`, `days`, `details`, `file`, `status`, `start`, `end`, `created_at`, `updated_at`) VALUES
(1, '1', 'test', '9', '<p>test</p>', 'backend/Issue/Issue_file/FdHxrEQ570XMmUgEMGuV.pdf', 'Approved', NULL, NULL, '2026-04-27 09:35:47', '2026-04-27 10:35:02'),
(4, '2', 'd', '9', '<p>dgfdg</p>', 'backend/leaves/leaves_file/uyVYRGt0kA4FeTEnvBSD.docx', 'Pending', '2026-04-30', '2026-05-02', '2026-04-27 10:08:09', '2026-04-27 10:09:11'),
(5, '18', 'dsgsgd', '9', '<p>gfzsfgds</p>', 'backend/leaves/leaves_file/ar8Ppp5HihXYYiUzTWfS.pdf', 'Pending', '2026-05-17', '2026-05-16', '2026-05-14 03:15:56', '2026-05-14 03:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `management`
--

CREATE TABLE `management` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(500) NOT NULL,
  `slug` varchar(500) NOT NULL,
  `designation` varchar(500) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `details` text NOT NULL,
  `icon` text DEFAULT NULL,
  `link` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2020_11_22_070036_create_roles_table', 1),
(5, '2020_11_22_072053_create_websites_table', 1),
(6, '2020_12_01_083521_create_sliders_table', 1),
(7, '2020_12_26_135129_create_categories_table', 1),
(8, '2020_12_26_143324_create_posts_table', 1),
(9, '2021_04_03_064136_create_divisions_table', 1),
(10, '2021_04_03_064208_create_districts_table', 1),
(11, '2021_04_03_072504_create_image_galleries_table', 1),
(12, '2021_04_03_082710_create_video_galleries_table', 1),
(13, '2021_09_08_183707_create_abouts_table', 1),
(14, '2021_09_09_112446_create_doctors_table', 1),
(15, '2021_09_11_054410_create_service_categories_table', 1),
(16, '2021_09_11_082223_create_service_post_categories_table', 1),
(17, '2021_09_21_054012_create_blogs_table', 1),
(18, '2021_09_21_082827_create_client_reviews_table', 1),
(19, '2021_09_21_083210_create_clientimages_table', 1),
(20, '2021_09_23_121459_create_feadbacks_table', 1),
(21, '2021_09_23_164731_create_missions_table', 1),
(22, '2021_09_25_093742_create_services_table', 1),
(23, '2021_10_05_101904_create_service_infos_table', 1),
(24, '2021_10_05_102058_create_product_infos_table', 1),
(25, '2021_10_31_042253_create_clients_table', 1),
(26, '2021_10_31_052107_create_client_deposits_table', 1),
(27, '2021_10_31_060400_create_client_expenses_table', 1),
(28, '2021_11_03_041155_create_employees_table', 1),
(29, '2021_11_03_045043_create_employee_salary_payments_table', 1),
(30, '2021_11_03_112741_create_expense_categories_table', 1),
(31, '2021_11_03_122343_create_expenses_table', 1),
(32, '2021_12_23_045717_create_client_expense_for_items_table', 1),
(33, '2022_06_19_110802_create_partners_table', 1),
(34, '2022_06_19_113616_create_management_table', 1),
(35, '2022_06_19_113655_create_videos_galleries_table', 1),
(36, '2022_06_19_113713_create_profiles_table', 1),
(37, '2022_06_19_113724_create_careers_table', 1),
(38, '2025_08_11_070118_create_doctor_profiles_table', 1),
(39, '2025_08_11_091309_create_directors_table', 1),
(40, '2025_08_15_110043_create_information_table', 1),
(41, '2025_08_15_110200_create_aboutpmkhs_table', 1),
(42, '2025_08_15_122729_create_image_cats_table', 1),
(43, '2025_08_17_060540_create_ads_table', 1),
(44, '2025_08_18_082519_create_applications_table', 1),
(45, '2026_02_25_032846_create_products_table', 1),
(46, '2026_02_25_040724_create_dristubutors_table', 1),
(47, '2026_03_01_044608_create_order_manages_table', 1),
(48, '2026_03_05_074306_create_patient_profiles_table', 2),
(49, '2026_03_05_074336_create_prescriptions_table', 2),
(50, '2026_04_02_042558_create_stock_histories_table', 3),
(51, '2026_04_05_041318_create_support__centers_table', 4),
(52, '2026_04_16_094502_create_product_sells_table', 5),
(53, '2026_04_16_094523_create_works_table', 5),
(54, '2026_04_19_091328_create_daily_works_table', 6),
(55, '2026_04_27_141730_create_leave_apllications_table', 6),
(56, '2026_04_28_093923_create_attendances_table', 7),
(57, '2026_05_13_092647_create_zone__branches_table', 8),
(58, '2026_05_21_091809_create_employeds_table', 9),
(59, '2026_05_21_093709_create_employe_histories_table', 10),
(60, '2026_05_21_094525_create_designations_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `missions`
--

CREATE TABLE `missions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_two` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_manages`
--

CREATE TABLE `order_manages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(300) NOT NULL,
  `product_id` varchar(300) NOT NULL,
  `qty` varchar(191) DEFAULT NULL,
  `unit_price` varchar(191) DEFAULT NULL,
  `total_price` varchar(191) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_manages`
--

INSERT INTO `order_manages` (`id`, `user_id`, `product_id`, `qty`, `unit_price`, `total_price`, `note`, `status`, `created_at`, `updated_at`) VALUES
(24, '1', '6', '10', '67', '670', NULL, 1, '2026-04-01 08:39:28', '2026-05-06 08:39:28'),
(25, '11', '6', '10', '67', '670', NULL, 1, '2026-05-06 08:40:00', '2026-05-06 08:40:00'),
(26, '1', '6', '1', '67', '67', NULL, 1, '2026-05-06 08:58:00', '2026-05-06 08:58:00'),
(27, '1', '6', '1', '67', '67', NULL, 2, '2026-05-13 09:42:48', '2026-05-13 09:43:01');

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patient_profiles`
--

CREATE TABLE `patient_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(300) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `nid` varchar(300) DEFAULT NULL,
  `phone` varchar(300) NOT NULL,
  `card_number` varchar(300) DEFAULT NULL,
  `age` varchar(255) NOT NULL,
  `sex` varchar(255) NOT NULL,
  `marital_status` varchar(500) DEFAULT NULL,
  `status_member` varchar(500) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_profiles`
--

INSERT INTO `patient_profiles` (`id`, `name`, `slug`, `image`, `nid`, `phone`, `card_number`, `age`, `sex`, `marital_status`, `status_member`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Abdul Matin', 'abdul-matin', 'backend/img/members/IRlMJTx9ibDLaTF0VhNM.avif', '8693834411', '01706735774', 'pmk 6589574', '30', 'Male', 'Unmarried', NULL, 0, '2026-03-07 22:18:44', '2026-03-07 23:29:34'),
(2, 'Rikta Begum', 'rikta-begum', 'backend/img/members/Lz8yignvK6fXMlbts9do.jpg', '8954843822', '01616958632', 'PMK 9685412', '36', 'Female', 'Unmarried', NULL, 1, '2026-03-07 22:38:37', '2026-03-07 23:29:15'),
(4, 'Rahat Ali Khan', 'rahat-ali-khan', 'backend/img/members/3z3V7qrWF80SmdOKZv0H.webp', '589654741232', '0156985698', '8596856', '36', 'Male', 'Divorced', NULL, 1, '2026-03-08 23:16:51', '2026-03-11 22:50:06'),
(5, 'Sabbir hossain', 'sabbir-hossain', 'backend/img/members/kEHu4MeuzMp702xQG0yl.png', '12345678901234567', '01706735774', NULL, '95', 'Female', 'Divorced', 'MFI Member', 1, '2026-04-19 07:07:16', '2026-05-14 09:33:29'),
(7, 'Shawon Khan', 'shawon-khan', NULL, NULL, '01706735774', NULL, '34', 'Male', 'Unmarried', 'NOT MFI Member', 1, '2026-05-14 09:16:18', '2026-05-14 09:16:18');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `short_description` varchar(1000) DEFAULT NULL,
  `details` text NOT NULL,
  `post_date` varchar(200) NOT NULL,
  `post_time` varchar(200) NOT NULL,
  `image` varchar(191) NOT NULL,
  `meta_keyword` varchar(1000) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `test` text DEFAULT NULL,
  `blood_group` varchar(500) DEFAULT NULL,
  `mfi` varchar(5000) DEFAULT NULL,
  `community` varchar(5000) DEFAULT NULL,
  `height` varchar(200) DEFAULT NULL,
  `weight` varchar(500) DEFAULT NULL,
  `member_id` varchar(300) NOT NULL,
  `product_id` varchar(300) NOT NULL,
  `time` varchar(255) NOT NULL,
  `days` varchar(255) NOT NULL,
  `comments` varchar(255) NOT NULL,
  `cc` text DEFAULT NULL,
  `bp` varchar(500) DEFAULT NULL,
  `pulse` varchar(200) DEFAULT NULL,
  `fm` varchar(200) DEFAULT NULL,
  `advice` text DEFAULT NULL,
  `next_weak` text DEFAULT NULL,
  `type` varchar(500) NOT NULL DEFAULT 'Field Treatment',
  `user_id` int(255) DEFAULT NULL,
  `dm` text DEFAULT NULL,
  `htn` text DEFAULT NULL,
  `kd` text DEFAULT NULL,
  `cvd` text DEFAULT NULL,
  `nc` text DEFAULT NULL,
  `imd` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `test`, `blood_group`, `mfi`, `community`, `height`, `weight`, `member_id`, `product_id`, `time`, `days`, `comments`, `cc`, `bp`, `pulse`, `fm`, `advice`, `next_weak`, `type`, `user_id`, `dm`, `htn`, `kd`, `cvd`, `nc`, `imd`, `created_at`, `updated_at`) VALUES
(3, NULL, NULL, NULL, NULL, NULL, NULL, '4', '3|1', '1+0+1|1+0+1', '15|10', 'খাবারে আগে|খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 01:31:54', '2026-03-09 23:27:56'),
(4, NULL, NULL, NULL, NULL, NULL, NULL, '2', '3|2', '1+0+1|1+0+1', '15|99', 'খাবারে আগে|খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 03:34:50', '2026-03-09 23:31:02'),
(5, NULL, NULL, NULL, NULL, NULL, NULL, '2', '2|1', '1+0+1|1+0+1', '15|15', 'খাবারে আগে|খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-09 23:39:47', '2026-03-09 23:39:47'),
(6, NULL, NULL, NULL, NULL, NULL, NULL, '4', '3', '1+0+1', '15', 'খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-10 01:09:00', '2026-03-10 01:09:00'),
(7, NULL, NULL, NULL, NULL, NULL, NULL, '4', '3|1|2', '1+0+1|1+0+1|0+1+0', '15|10|5', 'খাবারে আগে|খাবারে আগে|খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 11, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-10 21:20:51', '2026-03-10 21:21:19'),
(8, NULL, NULL, NULL, NULL, NULL, NULL, '2', '1|2', '0+0+1|1+0+1', '14|15', 'খাবারে আগে|খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-11 02:10:52', '2026-03-11 02:13:10'),
(9, NULL, NULL, NULL, NULL, NULL, NULL, '4', '4', '1+0+1', '15', 'খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 11, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-11 23:14:50', '2026-03-11 23:14:50'),
(10, NULL, NULL, NULL, NULL, NULL, NULL, '4', '5|5', '1+0+1|1+0+1', '15|15', 'খাবারে আগে|খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 7, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-06 06:55:38', '2026-04-06 06:55:38'),
(11, NULL, NULL, NULL, NULL, NULL, NULL, '2', '5', '1+0+1', '15', 'খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-19 05:47:14', '2026-04-19 05:47:14'),
(12, NULL, 'B+', 'NO', 'Dhaka Bank', '5.6', '84', '4', '4|5', '1+0+1|1+0+1', '15|15', 'খাবারে আগে|খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-19 06:20:39', '2026-04-19 06:20:39'),
(13, NULL, 'B+', NULL, NULL, NULL, NULL, '4', '5', '1+0+1', '15', 'খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-19 07:02:20', '2026-04-19 07:02:20'),
(14, NULL, 'B+', 'NO', 'PMKCH', '5.6', '84', '4', '4|5|3|2|1', '1+0+1|1+0+1|1+0+1|1+0+1|0+0+1', '15|15|15|15|15', 'খাবারে আগে|খাবারে আগে|খাবারে আগে|খাবারে আগে|খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-19 07:15:49', '2026-04-19 07:15:49'),
(15, '<ul><li>BI TEX</li><li>NOT EX</li></ul>', 'B+', 'NO', NULL, '5.6', NULL, '5', '4|5|5|4|1|3|3', '1+0+1|0+0+1|1+0+1|1+0+1|0+0+1|1+0+1|1+0+1', '15|15|14|15|15|15|15', 'খাবারে আগে|খাবারে আগে|খাবারে আগে|খাবারে আগে|খাবারে আগে|খাবারে আগে|খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-19 07:28:52', '2026-04-19 07:28:52'),
(16, '<ol><li>Local</li><li>Djim</li></ol>', 'B+', 'NO', 'Dhaka Bank', '5.6', '84', '5', '6', '1+0+1', '15', 'খাবারে আগে', NULL, NULL, NULL, NULL, NULL, NULL, 'Field Treatment', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-07 03:44:17', '2026-05-07 03:47:58'),
(17, NULL, 'B+', NULL, NULL, '5.6', '65', '2', '6', '1+0+1', '15', 'Before Eat', '<p><span style=\"font-family: sans-serif; font-size: 13.12px; font-weight: 700; white-space: nowrap;\">Test C<br></span><span style=\"font-family: sans-serif; font-size: 13.12px; font-weight: 700; white-space: nowrap;\">Test C</span><span style=\"font-family: sans-serif; font-size: 13.12px; font-weight: 700; white-space: nowrap;\"></span></p>', '36 mph', '30', '30', '<p><span style=\"font-family: sans-serif; font-size: 13.12px; font-weight: 700; white-space: nowrap;\">Test Advice<br></span><span style=\"font-family: sans-serif; font-size: 13.12px; font-weight: 700; white-space: nowrap;\">Test Advice</span><br style=\"font-family: sans-serif; font-size: 13.12px; font-weight: 700; white-space: nowrap;\"></p>', '15 Days', 'Tele Medicine', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-07 05:12:02', '2026-05-07 05:12:02'),
(18, NULL, 'B+', NULL, NULL, '5.6', '84', '4', '6|6|6', '1+0+1|0+0+1|1+0+1', '15|14|10', 'খাবারে আগে|খাবারে পরে|খাবারে পরে', '<p>sdfsfdf</p>', '36 mph', '60', '30', '<p>sdfss</p>', '15 Days', 'Tele Medicine', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-07 05:13:48', '2026-05-07 05:13:48'),
(21, '<p>dfgdgfdg</p>', 'B+', NULL, NULL, '5.6', '84', '5', '6|6', '1+1+1|0+0+1', '30|14', 'Before Eat|খাবারে পরে', '<p>dfgdgfgd</p>', '36', '60', '30', '<p>dfgfdgdf</p>', NULL, 'Tele Medicine', 1, 'Yes', 'No', 'mkol', 'hgj', 'hg', 'jhj', '2026-05-15 06:09:46', '2026-05-15 06:20:38'),
(22, '<p>sdfsf</p>', 'Blood Group', NULL, NULL, NULL, NULL, '4', '6|6', '1', '', 'খাবারে পরে', '<p>ffrerg</p>', NULL, NULL, NULL, '<p>rgergerg</p>', '7 Days', 'Tele Medicine', 1, 'No', 'No', NULL, NULL, NULL, NULL, '2026-05-15 06:35:00', '2026-05-15 10:01:35'),
(23, '<p><span style=\"color: rgb(33, 37, 41); font-weight: 700;\">Investigation Advice</span><gwmw style=\"display:none;\"></gwmw></p>', 'B+', NULL, NULL, '5.6', '65', '4', '6|6|6', '1|1+0+1|1+1+0', '14|14|20 days', 'Before Eat|After Eat|Normal', '<p><span style=\"color: rgb(33, 37, 41); font-weight: 700;\">C/C — Chief Complaints</span><gwmw style=\"display:none;\"></gwmw></p>', '36 mph', '60', '30', '<p><span style=\"color: rgb(33, 37, 41); font-weight: 700;\">Advice / Follow-up Instructions</span><gwmw style=\"display:none;\"></gwmw></p>', 'Other', 'Tele Medicine', 1, 'Yes', 'Yes', 'mkol', 'hgj', 'hg', 'jhj', '2026-05-17 03:25:31', '2026-05-17 03:25:31'),
(24, '<p><span style=\"color: rgb(33, 37, 41); font-weight: 700;\">Investigation Advice</span></p>', NULL, NULL, NULL, '5.6', '84', '7', '6|6', '1+0+1|1-1-1', '14|20 Days', 'After Eat|খাবারে আগে', '<p>C/C — Chief Complaints</p>', NULL, NULL, NULL, '<p>Advice / Follow-up Instructions<gwmw style=\"display:none;\"></gwmw></p>', 'Other', 'Tele Medicine', 1, 'Yes', 'Yes', 'mkol', 'hgj', 'hg', 'jhj', '2026-05-17 03:28:57', '2026-05-17 03:28:57'),
(25, '<p>dsdf</p>', 'B+', NULL, NULL, '5.6', '84', '2', '6', '1+1+1', '7', 'Before Eat', '<p>dsfsf<gwmw style=\"display:none;\"></gwmw></p>', '36 mph', '60', '30', '<p>dsfsdfds</p>', 'Other', 'Tele Medicine', 1, 'Yes', NULL, 'mkol', 'hgj', 'hg', 'jhj', '2026-05-17 03:35:33', '2026-05-17 03:35:33'),
(26, '<p>sdfs</p>', 'B+', NULL, NULL, '5.6', '84', '5', '6', '', '', '', '<p>asfa<gwmw style=\"display:none;\"></gwmw></p>', '36 mph', '60', '30', '<p>asfas<gwmw style=\"display:none;\"></gwmw><gwmw style=\"display:none;\"></gwmw></p>', '30 Days', 'Tele Medicine', 1, 'Yes', 'Yes', 'mkol', 'cvd', 'iDd', 'nc', '2026-05-17 04:13:50', '2026-05-17 04:18:56'),
(27, '<p>cfghf</p>', 'B+', NULL, NULL, '5.6', '84', '4', '6|6|6', '', '', 'খাবারে পরে', '<p>dfhd</p>', '36 mph', '60', '30', '<p>dfhd<gwmw style=\"display:none;\"></gwmw></p>', '30 Days', 'Tele Medicine', 1, 'Yes', 'Yes', 'mkol', 'hgj', 'hg', 'jhj', '2026-05-17 04:22:34', '2026-05-17 04:24:42'),
(28, '<ul><li>CVS</li><li>CVD</li><li>Svb</li><li>dds</li><li>ytb</li></ul>', 'B+', NULL, NULL, '5.6', '84', '7', '6|6', '1+1+1|1+0+1', '14 Days|60 Days', 'খাবারে আগে|After Eat', 'I\'ve had a sharp pain in my chest for the last 3 hours.\"', '36 mph', '60', '30', '<p>cvbc<gwmw style=\"display:none;\"></gwmw></p>', '45 days', 'Field Treatment', 1, 'No', 'Yes', 'mkol', 'hgj', 'hg', 'jhj', '2026-05-17 04:32:08', '2026-05-17 05:19:53');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cat_id` int(11) NOT NULL,
  `dis_id` int(11) NOT NULL,
  `name` varchar(300) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `c_name` varchar(300) NOT NULL,
  `qty` varchar(300) NOT NULL,
  `p_price` varchar(300) NOT NULL,
  `s_price` varchar(300) NOT NULL,
  `validation` varchar(300) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `cat_id`, `dis_id`, `name`, `slug`, `c_name`, `qty`, `p_price`, `s_price`, `validation`, `image`, `status`, `created_at`, `updated_at`) VALUES
(6, 4, 3, 'Heritage Interior', 'heritage-interior', 'SKF', '38', '56', '67', '2026-05-15', 'backend/img/Product/q6D8ivqZkRs61XvnZa1i.jpg', 1, NULL, '2026-05-13 09:42:48');

-- --------------------------------------------------------

--
-- Table structure for table `product_infos`
--

CREATE TABLE `product_infos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_sells`
--

CREATE TABLE `product_sells` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(300) NOT NULL,
  `product_id` varchar(300) NOT NULL,
  `qty` varchar(191) DEFAULT NULL,
  `price` varchar(191) DEFAULT NULL,
  `percentage` varchar(1000) DEFAULT NULL,
  `discount` varchar(1000) DEFAULT NULL,
  `t_price` varchar(191) DEFAULT NULL,
  `total_price` varchar(191) DEFAULT NULL,
  `total_discount` varchar(1000) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_sells`
--

INSERT INTO `product_sells` (`id`, `user_id`, `product_id`, `qty`, `price`, `percentage`, `discount`, `t_price`, `total_price`, `total_discount`, `note`, `created_at`, `updated_at`) VALUES
(2, '11', '3|4|1', '16|10|16', '43|32|3', NULL, NULL, '688|320|48', '1056', NULL, '<p>Test</p>', '2026-04-16 05:56:22', '2026-04-16 09:11:56'),
(5, '1', '4|3', '10|5', '50|43', NULL, NULL, '500|215', '715', NULL, 'Test', '2026-04-16 08:12:35', '2026-04-16 08:39:26'),
(7, '11', '4', '10', '50', NULL, NULL, '500', '500', NULL, '<p>dfdf</p>', '2026-04-16 08:44:51', '2026-04-16 08:44:58'),
(8, '1', '4|3|2', '10|10|10', '43|22|50', NULL, NULL, '430|220|500', '1150', NULL, NULL, '2026-04-16 08:57:24', '2026-04-16 09:09:31'),
(9, '7', '4|3', '10|10', '50|43', NULL, NULL, '500|430', '930', NULL, '<p><br><gwmw style=\"display:none;\"></gwmw></p>', '2026-04-19 03:07:40', '2026-04-19 03:07:40'),
(10, '1', '6|6|6|6|6', '10|16|20|30|26', '43|43|43|43|45', '12|20|30|5|10', '51.6|137.6|258|64.5|117', '378.4|550.4|602|1225.5|1053', '3809.3', '628.7', '<p>noted</p>', '2026-05-05 10:22:23', '2026-05-05 11:41:34'),
(11, '1', '6|6', '10|16', '50|50', '78|7', '39|3.5', '110|744', '854', NULL, NULL, '2026-05-05 11:42:25', '2026-05-05 11:42:25'),
(12, '1', '6|6', '10|16', '50|50', '78|7', '39|3.5', '110|744', '854', NULL, NULL, '2026-05-05 11:46:27', '2026-05-05 11:46:27'),
(13, '1', '6|6', '10|10', '50|50', '50|50', '25|25', '250|250', '500', NULL, NULL, '2026-05-05 11:53:27', '2026-05-05 11:53:27'),
(14, '1', '6|6', '10|16', '50|43', '45|54', '225|371.52', '275|316.48', '591.48', '596.52', 'dfgdgdfg', '2026-05-05 11:56:13', '2026-05-05 12:13:47'),
(15, '1', '6|6|6', '10|10|10', '50|50|50', '5|10|5', '25|50|25', '475|450|475', '1400', '100', NULL, '2026-05-06 07:20:13', '2026-05-06 08:23:56'),
(16, '1', '6|6', '50|10', '50|50', '10|5', '250|25', '2250|475', '2725', '275', NULL, '2026-05-06 08:25:04', '2026-05-06 08:32:54'),
(17, '1', '6', '10', '43', '5', '21.5', '408.5', '408.5', '21.5', NULL, '2026-05-14 08:37:43', '2026-05-14 08:44:46');

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` text NOT NULL,
  `menu_name` varchar(500) NOT NULL,
  `slug` varchar(500) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'super-admin', NULL, NULL),
(2, 'Admin', 'admin', NULL, NULL),
(3, 'Supervisor', 'supervisor', NULL, NULL),
(4, 'Sekmo', 'sekmo', '2026-05-23 04:17:28', '2026-05-23 04:17:28'),
(5, 'HR', 'hr', '2026-05-23 04:17:39', '2026-05-23 04:17:39'),
(6, 'Store', 'store', '2026-05-23 04:18:05', '2026-05-23 04:18:05');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `short_description` varchar(1000) DEFAULT NULL,
  `details` text NOT NULL,
  `post_date` varchar(200) NOT NULL,
  `post_time` varchar(200) NOT NULL,
  `image` varchar(191) NOT NULL,
  `meta_keyword` varchar(1000) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_cat` int(11) DEFAULT NULL,
  `cat_name` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_infos`
--

CREATE TABLE `service_infos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_post_categories`
--

CREATE TABLE `service_post_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `image` varchar(191) NOT NULL,
  `details` text NOT NULL,
  `post_date` varchar(200) NOT NULL,
  `post_time` varchar(200) NOT NULL,
  `meta_keyword` varchar(1000) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `text` varchar(191) DEFAULT NULL,
  `link` varchar(191) DEFAULT NULL,
  `paragraph` text DEFAULT NULL,
  `image` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_histories`
--

CREATE TABLE `stock_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `old_qty` int(11) NOT NULL,
  `new_qty` int(11) NOT NULL,
  `change` int(11) NOT NULL,
  `reason` varchar(191) DEFAULT NULL,
  `old_p_price` varchar(500) DEFAULT NULL,
  `new_p_price` varchar(500) DEFAULT NULL,
  `old_s_price` varchar(500) DEFAULT NULL,
  `new_s_price` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_histories`
--

INSERT INTO `stock_histories` (`id`, `product_id`, `old_qty`, `new_qty`, `change`, `reason`, `old_p_price`, `new_p_price`, `old_s_price`, `new_s_price`, `created_at`, `updated_at`) VALUES
(18, 6, 0, 50, 50, 'Qty Changed', '56', '56', '67', '67', '2026-05-06 08:39:52', '2026-05-06 08:39:52');

-- --------------------------------------------------------

--
-- Table structure for table `support__centers`
--

CREATE TABLE `support__centers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_cre` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `details` text NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `person` varchar(100) DEFAULT NULL,
  `mobile_number` varchar(100) DEFAULT NULL,
  `privacy` varchar(500) DEFAULT NULL,
  `priority` varchar(500) DEFAULT NULL,
  `action` varchar(150) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support__centers`
--

INSERT INTO `support__centers` (`id`, `user_cre`, `user_id`, `details`, `file`, `url`, `person`, `mobile_number`, `privacy`, `priority`, `action`, `created_at`, `updated_at`) VALUES
(2, 7, 7, '<p>dfggf</p>', 'backend/Issue/Issue_file/c0YXP5TfZCxjNw69GbYa.pdf', NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Solved', '2026-04-05 07:13:36', '2026-04-06 05:05:32'),
(3, 1, 13, '<p>sefr</p>', 'backend/Issue/Issue_file/QWBkC4kvOcclp72ZeqXd.pdf', NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Inprogress', '2026-04-05 08:20:40', '2026-04-05 08:20:40'),
(4, 1, 13, '<p>dsrg</p>', 'backend/Issue/Issue_file/VX3H6lwwqGykMSQUdnZm.pdf', NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Inprogress', '2026-04-05 08:26:13', '2026-04-05 08:26:13'),
(5, 7, 7, '<p>dfggdfg</p>', 'backend/Issue/Issue_file/upzkPruvnlWUrUeTCA62.pdf', NULL, 'Secmo', '01706735774', 'Internal', 'Low', 'Cancelled', '2026-04-05 08:29:13', '2026-04-06 05:01:40'),
(7, 7, 7, '<p>sde<gwmw style=\"display:none;\"></gwmw></p>', NULL, NULL, 'Dhaka metro', '016156859685', 'Internal', 'Normal', 'Closed', '2026-04-06 03:33:26', '2026-04-06 05:01:34'),
(8, 11, 13, '<p>This IS Testing</p>', 'backend/Issue/Issue_file/Bp0p5pbac1OR4XaG4Dyw.docx', NULL, 'Sabbir Khan', '01706899586', 'Internal', 'Normal', 'Inprogress', '2026-04-06 03:36:27', '2026-04-06 04:30:13'),
(10, 11, 7, '<p>dgd</p>', 'backend/Issue/Issue_file/9ZGa4itekJIgCHsh8ABs.pdf', NULL, 'Secmo', '01706899586', 'Internal', 'Normal', 'Inprogress', '2026-04-06 05:07:08', '2026-04-06 05:11:59'),
(11, 7, 7, '<p>erwrewrt</p>', 'backend/Issue/Issue_file/6ASrA0ghgHZi3IFN5xBS.pdf', NULL, 'PMKH', '01913658545', 'Internal', 'Normal', 'Inprogress', '2026-04-06 06:13:48', '2026-04-06 06:13:48'),
(12, 7, 7, '<p>awda<gwmw style=\"display:none;\"></gwmw></p>', 'backend/Issue/Issue_file/hsxzZmZc0Tew0nSlYoaY.docx', NULL, 'New', '01913658545', 'Internal', 'Urgent', 'Inprogress', '2026-04-06 06:18:04', '2026-04-06 06:18:04'),
(13, 1, 7, '<p>ccfgcgg</p>', 'backend/Issue/Issue_file/XNG32uaiymrddtsweu59.docx', NULL, 'Sabbir', '01706735774', 'Internal', 'Low', 'Inprogress', '2026-04-16 09:32:10', '2026-04-16 09:32:10'),
(14, 1, 7, '<p>dgfgdfg</p>', NULL, NULL, 'Sabbir', '01706735774', 'Internal', 'Low', 'Pending', '2026-04-16 09:36:36', '2026-04-16 09:36:36'),
(15, 1, 16, '<p>aWDAADSASD</p>', 'backend/Issue/Issue_file/3mNjTL32OSsrCROJfBVn.docx', NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Pending', '2026-04-27 05:09:08', '2026-04-27 05:09:08'),
(16, 1, 16, '<p>ASDAD<gwmw style=\"display:none;\"></gwmw></p>', 'backend/Issue/Issue_file/db0JdnOeP8TuuCJOCoZ6.pdf', NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Inprogress', '2026-04-27 05:09:38', '2026-04-27 05:27:27'),
(17, 16, 16, '<p>ADaS</p>', NULL, NULL, 'PMKH', NULL, 'Internal', 'Normal', 'Solved', '2026-04-27 05:11:47', '2026-04-27 05:27:15'),
(18, 1, 16, '<p>dgdfg</p>', NULL, NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Inprogress', '2026-04-27 10:21:45', '2026-04-27 10:30:43'),
(19, 1, 16, '<p>fdgdg</p>', NULL, NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Pending', '2026-04-27 10:27:34', '2026-04-27 10:27:34'),
(20, 1, 16, '<p>dsfsfs</p>', 'backend/Issue/Issue_file/kLtmAiU6O1daPoO7Ah01.pdf', NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Pending', '2026-04-27 10:30:57', '2026-04-27 10:30:57'),
(21, 1, 16, '<p>xcvxcvxc</p>', NULL, NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Inprogress', '2026-04-27 10:31:37', '2026-04-27 10:32:17'),
(22, 7, 11, '<p>sdfsfds</p>', NULL, NULL, 'Test', NULL, 'Internal', 'Normal', 'Pending', '2026-05-13 10:57:12', '2026-05-13 10:57:52'),
(23, 1, 11, '<p>dfgdfgdfg</p>', NULL, NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Pending', '2026-05-13 11:13:17', '2026-05-13 11:13:17'),
(24, 1, 11, '<p>ghgjghj</p>', NULL, NULL, 'Sabbir', '01706735774', 'Internal', 'Normal', 'Solved', '2026-05-14 04:07:44', '2026-05-14 04:15:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `zone_id` int(255) DEFAULT NULL,
  `branch_id` int(255) DEFAULT NULL,
  `b_code` text DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `birthday` varchar(100) DEFAULT NULL,
  `gender` varchar(100) DEFAULT NULL,
  `present_address` varchar(2000) DEFAULT NULL,
  `permanent_address` varchar(2000) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(100) NOT NULL,
  `image` varchar(191) DEFAULT NULL,
  `designation` varchar(500) DEFAULT NULL,
  `specility` varchar(500) DEFAULT NULL,
  `employe_id` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `username`, `zone_id`, `branch_id`, `b_code`, `phone`, `email`, `birthday`, `gender`, `present_address`, `permanent_address`, `email_verified_at`, `password`, `image`, `designation`, `specility`, `employe_id`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'Sabbir hossain', 'Sabbir', 2, 9, NULL, '01706735774', 'sabbir.proit@gmail.com', NULL, NULL, 'Mohammadpur', 'test', NULL, '$2y$10$20yA9tnm2aH2jR78MSeyUeELa/f/T1mwhb6s4ArJhj2ak2KEPdBdm', 'backend/img/user/CjsIKe27vHL7KpMFWKvo.jpg', 'Doctor 022', 'Specility 002', NULL, 0, NULL, NULL, NULL),
(7, 3, 'Supervisor', 'Supervisor', 10, 13, NULL, '+8801303632699', 'sabbir.proi34@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$EIeyZe160VTUoOrvUesxGeppOUzivOwgBbHCv3C2F.gZ12AqWifXu', 'backend/img/user/IujoeMTB2YJ4EwhafuXH.jpeg', 'Lecture . PMKNC', 'Cardiology', NULL, 0, NULL, '2026-04-27 06:31:58', '2026-04-27 06:31:58'),
(11, 2, 'PMKH', 'PMKH', 10, 12, NULL, '+8801706735774', 'sabbirhossain.tct94@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$kWVO55LlCloPJfk/tBZua.v1o0eFPXsQmDLO/zo26MEK1ewywTWfO', 'backend/img/user/ESIkCEGTbkihwBLpnasp.png', 'MIS & ICT Officer', 'Specility 002', NULL, 0, NULL, '2026-04-27 05:03:58', '2026-04-27 05:03:58'),
(18, 4, 'Sekmo', 'Sekmo', 10, 11, NULL, '+8801303632690', 'ayesh@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$YExnaQ9QE7fTE32AoWFrT.U7mb6314eBYOmyheOl/BQyHNtXDUhiO', 'backend/img/user/T3KmVuDpAn0OuWFBpWMx.png', 'Lecture . PMKNC', 'Cardiology', NULL, 0, NULL, '2026-05-13 06:05:08', '2026-05-13 06:05:08'),
(19, 5, 'Human Resources', 'Human', 2, 9, NULL, '+8801725019696', 'hr@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$7gGHAfPWz3B7CqI1kA62n.qUqunhrjjCO7xtGXpls8JiJGVtgmkpq', 'backend/img/user/uRiTwrF4h0M97QLFZfQD.jpg', 'Lecture . PMKNC', 'Cardiology', NULL, 0, NULL, '2026-05-23 04:35:36', '2026-05-23 04:35:36'),
(20, 6, 'Store Kipper', 'Store', 2, 9, NULL, '65984452', 'store@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$xv/1hYDgVvAQXKjeoJcXbOOZsaXVPcu6UCwzvNvYnCtaJbd8FUh3O', 'backend/img/user/zAjhGKtaGD9t5f56ZPlk.jpg', 'Lecture . PMKNC', 'Cardiology', '2565885', 0, NULL, '2026-05-23 04:36:32', '2026-05-23 04:36:32'),
(21, 2, 'Hossain', 'hossain', 2, 7, NULL, '+8801706735766', 'sabbirhossain.tct996@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$snWcGhlT5j.6zjewQ7sz.eyU4rsfeKipwSbMOWdM/nb7kqP3tJc3u', 'backend/img/user/ILQSE3ub3inOlOcZhjuF.jpg', 'Lecture . PMKNC', 'Cardiology', '263598', 0, NULL, '2026-06-03 03:33:24', '2026-06-03 03:33:24');

-- --------------------------------------------------------

--
-- Table structure for table `videos_galleries`
--

CREATE TABLE `videos_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `video_galleries`
--

CREATE TABLE `video_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `thumbnail_image` varchar(255) DEFAULT NULL,
  `video_id` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `websites`
--

CREATE TABLE `websites` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `meta_tag` text DEFAULT NULL,
  `email` varchar(191) NOT NULL,
  `email2` varchar(191) DEFAULT NULL,
  `address` text NOT NULL,
  `phone` varchar(191) NOT NULL,
  `phone2` varchar(191) DEFAULT NULL,
  `favicon` varchar(191) DEFAULT NULL,
  `logo` varchar(191) DEFAULT NULL,
  `logo2` varchar(191) DEFAULT NULL,
  `image` varchar(191) DEFAULT NULL,
  `twitter_api` text DEFAULT NULL,
  `google_map` text DEFAULT NULL,
  `icon` text DEFAULT NULL,
  `link` text DEFAULT NULL,
  `map` varchar(1000) DEFAULT NULL,
  `days` varchar(2500) DEFAULT NULL,
  `time` varchar(2500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `websites`
--

INSERT INTO `websites` (`id`, `title`, `description`, `meta_keyword`, `meta_tag`, `email`, `email2`, `address`, `phone`, `phone2`, `favicon`, `logo`, `logo2`, `image`, `twitter_api`, `google_map`, `icon`, `link`, `map`, `days`, `time`, `created_at`, `updated_at`) VALUES
(1, 'PMKH Community Health', NULL, NULL, NULL, 'sabbirhossain.tct94@gmail.com', NULL, 'Zirabo,Arshulia,Dhaka-1341', '01706735774', NULL, 'backend/img/website/urPaV9tB6N1TViItNqzP.png', 'backend/img/website/DbkAx32pw2gJdTZSqeVS.png', NULL, 'backend/img/website/uT8N7FXWaji5uL92E7X0.png', NULL, NULL, NULL, NULL, NULL, 'Sun - Thu', '08:00 AM - 08:30 PM', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `works`
--

CREATE TABLE `works` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(300) NOT NULL,
  `details` text NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `works`
--

INSERT INTO `works` (`id`, `user_id`, `details`, `file`, `created_at`, `updated_at`) VALUES
(2, '1', '<p>Tets</p>', 'backend/Issue/Work_file/mL3X3CDot9GFHHVbaXYV.docx', '2026-04-19 04:15:00', '2026-04-19 05:01:03'),
(3, '11', '<p>Lost My File</p>', 'backend/img/works/j8GBMWwrJRYQHuwgQxjh.pdf', '2026-04-19 04:15:00', '2026-04-19 05:10:10'),
(5, '11', '<p>Lost My File</p>', 'backend/img/works/j8GBMWwrJRYQHuwgQxjh.pdf', '2026-05-17 04:15:00', '2026-05-17 05:10:10');

-- --------------------------------------------------------

--
-- Table structure for table `zone__branches`
--

CREATE TABLE `zone__branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_zone` int(11) DEFAULT NULL,
  `branch_name` varchar(500) NOT NULL,
  `branch_code` varchar(255) DEFAULT NULL,
  `slug` varchar(500) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zone__branches`
--

INSERT INTO `zone__branches` (`id`, `parent_zone`, `branch_name`, `branch_code`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Head Office', NULL, 'head-office', 1, '2026-05-13 04:10:46', '2026-05-13 04:10:46'),
(2, NULL, 'PMK Hospital', NULL, 'pmk-hospital', 1, '2026-05-13 04:15:47', '2026-05-13 05:37:10'),
(3, 2, 'Zirabo 01', NULL, 'zirabo-01', 0, '2026-05-13 04:16:34', '2026-05-13 05:32:11'),
(4, NULL, 'Dhaka', NULL, 'dhaka', 1, '2026-05-13 04:26:07', '2026-05-13 04:26:07'),
(5, 4, 'Noyerhat 2', NULL, 'noyerhat-2', 1, '2026-05-13 04:26:24', '2026-05-13 04:26:52'),
(6, NULL, 'Test', NULL, 'test', 1, '2026-05-13 04:32:06', '2026-05-13 04:32:06'),
(7, 2, 'Gg', NULL, 'gg', 1, '2026-05-13 04:32:55', '2026-05-13 04:32:55'),
(9, 2, 'Zirabo 04', 'ME-100', 'zirabo-04', 1, '2026-05-13 04:34:41', '2026-05-13 08:58:01'),
(10, NULL, 'Comilla', NULL, 'comilla', 1, '2026-05-13 05:52:44', '2026-05-13 05:52:44'),
(11, 10, 'Noakhali', '285', 'noakhali', 1, '2026-05-13 05:53:53', '2026-05-13 05:59:29'),
(12, 10, 'Comilla Sodor', '365', 'comilla-sodor', 1, '2026-05-13 05:56:21', '2026-05-13 05:56:21'),
(13, 10, 'Noakhali Need', 'ME-125', 'noakhali-need', 1, '2026-05-13 06:00:41', '2026-05-13 06:00:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aboutpmkhs`
--
ALTER TABLE `aboutpmkhs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ads`
--
ALTER TABLE `ads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendances_user_id_foreign` (`user_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `careers`
--
ALTER TABLE `careers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clientimages`
--
ALTER TABLE `clientimages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_deposits`
--
ALTER TABLE `client_deposits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_expenses`
--
ALTER TABLE `client_expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_expense_for_items`
--
ALTER TABLE `client_expense_for_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_reviews`
--
ALTER TABLE `client_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_works`
--
ALTER TABLE `daily_works`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `designations`
--
ALTER TABLE `designations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `directors`
--
ALTER TABLE `directors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_profiles`
--
ALTER TABLE `doctor_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dristubutors`
--
ALTER TABLE `dristubutors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employeds`
--
ALTER TABLE `employeds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employe_histories`
--
ALTER TABLE `employe_histories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feadbacks`
--
ALTER TABLE `feadbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `image_cats`
--
ALTER TABLE `image_cats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `image_galleries`
--
ALTER TABLE `image_galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `information`
--
ALTER TABLE `information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_apllications`
--
ALTER TABLE `leave_apllications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `management`
--
ALTER TABLE `management`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `missions`
--
ALTER TABLE `missions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_manages`
--
ALTER TABLE `order_manages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `patient_profiles`
--
ALTER TABLE `patient_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_infos`
--
ALTER TABLE `product_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_sells`
--
ALTER TABLE `product_sells`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_infos`
--
ALTER TABLE `service_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_post_categories`
--
ALTER TABLE `service_post_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_histories`
--
ALTER TABLE `stock_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_histories_product_id_foreign` (`product_id`);

--
-- Indexes for table `support__centers`
--
ALTER TABLE `support__centers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- Indexes for table `videos_galleries`
--
ALTER TABLE `videos_galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_galleries`
--
ALTER TABLE `video_galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `websites`
--
ALTER TABLE `websites`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `works`
--
ALTER TABLE `works`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `zone__branches`
--
ALTER TABLE `zone__branches`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aboutpmkhs`
--
ALTER TABLE `aboutpmkhs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ads`
--
ALTER TABLE `ads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `careers`
--
ALTER TABLE `careers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `clientimages`
--
ALTER TABLE `clientimages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_deposits`
--
ALTER TABLE `client_deposits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_expenses`
--
ALTER TABLE `client_expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_expense_for_items`
--
ALTER TABLE `client_expense_for_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_reviews`
--
ALTER TABLE `client_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `daily_works`
--
ALTER TABLE `daily_works`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `designations`
--
ALTER TABLE `designations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `directors`
--
ALTER TABLE `directors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `divisions`
--
ALTER TABLE `divisions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctor_profiles`
--
ALTER TABLE `doctor_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dristubutors`
--
ALTER TABLE `dristubutors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employeds`
--
ALTER TABLE `employeds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `employe_histories`
--
ALTER TABLE `employe_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feadbacks`
--
ALTER TABLE `feadbacks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `image_cats`
--
ALTER TABLE `image_cats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `image_galleries`
--
ALTER TABLE `image_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `information`
--
ALTER TABLE `information`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_apllications`
--
ALTER TABLE `leave_apllications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `management`
--
ALTER TABLE `management`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `missions`
--
ALTER TABLE `missions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_manages`
--
ALTER TABLE `order_manages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patient_profiles`
--
ALTER TABLE `patient_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_infos`
--
ALTER TABLE `product_infos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_sells`
--
ALTER TABLE `product_sells`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_infos`
--
ALTER TABLE `service_infos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_post_categories`
--
ALTER TABLE `service_post_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_histories`
--
ALTER TABLE `stock_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `support__centers`
--
ALTER TABLE `support__centers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `videos_galleries`
--
ALTER TABLE `videos_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `video_galleries`
--
ALTER TABLE `video_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `websites`
--
ALTER TABLE `websites`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `works`
--
ALTER TABLE `works`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `zone__branches`
--
ALTER TABLE `zone__branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_histories`
--
ALTER TABLE `stock_histories`
  ADD CONSTRAINT `stock_histories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
