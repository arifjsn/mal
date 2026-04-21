-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 20, 2026 at 02:05 PM
-- Server version: 10.6.24-MariaDB-cll-lve
-- PHP Version: 8.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jasanetc_mal`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'ASUS', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(2, 'Lenovo', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(3, 'HP', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(4, 'Dell', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(5, 'Acer', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(6, 'MSI', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(7, 'Apple', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(8, 'Toshiba', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(9, 'Fujitsu', '2026-03-11 12:51:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `email`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(6, 'PT Diastika Biotekindo, Tbk.', 'sales.admin@diastika.co.id', '(021) 4891718', 'Gedung Etana, Jalan Rawa Gelam V Blok L Kav. 11-13, Lantai 3, Jatinegara, Kec. Cakung, Kota Adm, Daerah Khusus Ibukota Jakarta 13220', '2026-03-10 22:33:25', '2026-03-11 12:35:04'),
(8, 'RS Royal Progress', '', '', 'Jl. Danau Sunter Utara, RT.6/RW.12, Sunter Agung, Kec. Tj. Priok, Jkt Utara, Daerah Khusus Ibukota Jakarta 14350', '2026-03-13 12:56:08', NULL),
(9, 'PT. UBC Medical Indonesia', '', '', 'Jalan Rawa Gelam V Blok L 11-13 RW.9, RW. Terate, Kelurahan Cakung, Kecamatan Jati, Negara, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13930', '2026-03-13 12:57:18', NULL),
(10, 'PT. Data Center Indonesia Sukses Makmur', '', '', '', '2026-03-13 12:58:53', NULL),
(11, 'OTTO Digital', '', '', '', '2026-03-13 19:53:04', NULL),
(12, 'PT. Activis', 'info@activis.com', '', '', '2026-03-13 13:01:50', NULL);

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
-- Table structure for table `laptops`
--

CREATE TABLE `laptops` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `input_date` date NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `model_id` int(11) DEFAULT NULL,
  `serial_number` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `pin` varchar(255) DEFAULT NULL,
  `email_verification` varchar(255) DEFAULT NULL,
  `windows_license` varchar(255) NOT NULL,
  `windows_license_type` enum('Home','Pro','Education','Enterprise') NOT NULL,
  `office_license` varchar(255) NOT NULL,
  `office_type_id` int(11) DEFAULT NULL,
  `technician_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `share_enabled` tinyint(1) DEFAULT 0,
  `share_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `laptops`
--

INSERT INTO `laptops` (`id`, `input_date`, `client_id`, `brand_id`, `model_id`, `serial_number`, `email`, `password`, `pin`, `email_verification`, `windows_license`, `windows_license_type`, `office_license`, `office_type_id`, `technician_id`, `notes`, `share_enabled`, `share_token`, `created_at`, `updated_at`) VALUES
(1, '2026-03-10', 6, 2, 41, 'PF5SX1W4', 'lenovo-pf5sx1w4@outllook.com', 'lenovo@pf5sx1w4', '2026', 'arifjasanet@gmail.com', 'NXQV9-QWKP6-BW7MF-4JBBX-FRG6T', 'Pro', 'dstk2@wd99.onmicrosoft.com | F$133500896770ap', 8, 1, '', 1, 'AQAcKwoePEM=', '2026-03-11 05:20:45', '2026-03-11 13:54:51'),
(2, '2025-12-03', 10, 2, 42, 'PF5VYWQK', '', '', '', '', 'R47HN-VKY2W-GDDC2-6M4XQ-B98XG', 'Pro', 'bawaan', 9, 1, '', 1, 'AQAcKwoePEA=', '2026-03-13 15:13:32', '2026-03-13 15:53:14'),
(3, '2026-02-11', 9, 2, 41, 'PF5SSW84', 'lenovo-PF5SSW84@outlook.com', 'lenovo@pf5ssw84', '2026', 'arifjasanet@gmail.com', '2F4BN-37DXQ-6KQK9-3KWTY-6VJXG', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePEE=', '2026-03-13 11:47:36', NULL),
(4, '2026-02-11', 9, 2, 41, 'PF5SMJFG', 'lenovo-PF5SMJFG@outlook.com', 'lenovo@pf5smjfg', '2026', 'arifjasanet@gmail.com', 'T9NWC-DGH3M-CJJHB-3JFC-DDBP6', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePEY=', '2026-03-13 11:47:36', NULL),
(5, '2026-02-11', 9, 2, 42, 'PF62PV95', 'lenovo-PF62PV95@outlook.com', 'lenovo@pf62pv95', '2026', 'arifjasanet@gmail.com', 'VVCKF-NGH4G-JGTM7-4CWCR-F6YP6', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePEc=', '2026-03-13 11:47:36', NULL),
(6, '2026-02-11', 9, 2, 42, 'PF62N9E9', 'lenovo-PF62N9E9@outlook.com', 'lenovo@pf62n9e9', '2026', 'arifjasanet@gmail.com', 'WJ7NC-G3QWM-V8BXX-7JVDQ-WQKTT', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePEQ=', '2026-03-13 11:47:36', NULL),
(7, '2026-02-11', 9, 2, 42, 'PF62NBG3', 'lenovo-PF62NBG3@outlook.com', 'lenovo@pf62nbg3', '2026', 'arifjasanet@gmail.com', 'WPD4K-6NQHD-X9C6P-J6RXM-G3BP6', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePEU=', '2026-03-13 11:47:36', NULL),
(8, '2026-02-11', 9, 2, 42, 'PF62PX6S', 'lenovo-PF62PX6S@outlook.com', 'lenovo@pf62px6s', '2026', 'arifjasanet@gmail.com', '46VNQ-HR27Q-BF3MF-87MYP-MP2KM', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePEo=', '2026-03-13 11:47:36', NULL),
(9, '2026-02-11', 9, 2, 42, 'PF62CL67', 'lenovo-PF62CL67@outlook.com', 'lenovo@pf62cl67', '2026', 'arifjasanet@gmail.com', 'X6N3M-8XKRD-Q4GCR-63P9K-P3726', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePEs=', '2026-03-13 11:47:36', NULL),
(10, '2026-02-11', 9, 2, 42, 'PF62GPG7', 'lenovo-PF62GPG7@outlook.com', 'lenovo@pf62gpg7', '2026', 'arifjasanet@gmail.com', 'WR3M6-7N46M-4K6GW-GGHVK-RM49G', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePENJ', '2026-03-13 11:47:36', NULL),
(11, '2026-02-11', 9, 2, 42, 'PF62PS9V', 'lenovo-PF62PS9V@outlook.com', 'lenovo@pf62ps9v', '2026', 'arifjasanet@gmail.com', 'YFB89-NWVTJ-2KHMT-XTCDT-9KXTT', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePENI', '2026-03-13 11:47:36', NULL),
(12, '2026-02-11', 9, 2, 42, 'PF61NPG9', 'lenovo-PF61NPG9@outlook.com', 'lenovo@pf61npg9', '2026', 'arifjasanet@gmail.com', 'YWFRD-F8NXM-86FP4-GCW7R-BY49G', 'Pro', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePENL', '2026-03-13 11:47:36', '2026-03-14 09:56:18'),
(13, '2026-03-10', 6, 2, 41, 'PF5SX1W4', 'lenovo-pf5sx1w4@outllook.com', 'lenovo@pf5sx1w4', '2026', 'arifjasanet@gmail.com', 'NXQV9-QWKP6-BW7MF-4JBBX-FRG6T', 'Home', 'default', 4, 1, 'dstk2@wd99.onmicrosoft.com | F$133500896770ap', 1, 'AQAcKwoePENK', '2026-03-13 12:55:39', NULL),
(14, '2026-03-11', 6, 2, 42, 'PF5ZVPRF', 'lenovo-pf5zvprf@outlook.com', 'lenovo@pf5zvprf', '2026', 'arifjasanet@gmail.com', 'CFRNV-7Y9JC-HYP33-H4Y28-DGPKG', 'Home', 'default', 4, 1, 'dstk2@wd99.onmicrosoft.com | F$133500896770ap', 1, 'AQAcKwoePENN', '2026-03-13 12:55:39', NULL),
(15, '2026-03-11', 6, 2, 41, 'PF5S3Z9G', 'lenovo-pf5s3z9g@outlook.com', 'lenovo@pf5s3z9g', '2026', 'arifjasanet@gmail.com', 'N886H-H4B8K-B9WGT-33X3M-7MH26', 'Home', 'default', 4, 1, 'dstk2@wd99.onmicrosoft.com | F$133500896770ap', 1, 'AQAcKwoePENM', '2026-03-13 12:55:39', NULL),
(16, '2026-03-11', 6, 2, 42, 'PF614GQW', 'lenovo-pf614gqw@outlook.com', 'lenovo@pf614gqw', '2026', 'arifjasanet@gmail.com', 'GT6XD-VNC3K-YDKJP-3C6KB-43KTT', 'Home', 'default', 4, 1, 'dstk2@wd99.onmicrosoft.com | F$133500896770ap', 1, 'AQAcKwoePENP', '2026-03-13 12:55:39', NULL),
(17, '2026-03-11', 6, 2, 42, 'PF5ZTL14', 'lenovo-pf5ztl14@outlook.com', 'lenovo@pf5ztl14', '2026', 'arifjasanet@gmail.com', 'Y3N7X-CRKDJ-2FWW4-C6QVM-TXXTT', 'Home', 'default', 4, 1, 'dstk2@wd99.onmicrosoft.com | F$133500896770ap', 1, 'AQAcKwoePENO', '2026-03-13 12:55:39', NULL),
(18, '2026-03-12', 11, 1, 43, 'T4N0CX05U332170', 'ASUS-T4N0CX05U332170@outlook.com', 'asus@vivobooks14', '2026', 'arifjasanet@gmail.com', 'KBK4P-6NXBB-G3XMD-39HDC-XTPKG', 'Home', 'default', 4, 1, 'bawaan home 2024', 1, 'AQAcKwoePENB', '2026-03-13 12:55:39', NULL),
(19, '2025-07-15', 12, 2, 44, 'PF55346B', '', '', '', '', '9YMNQ-Y64TQ-397CP-4XDKM-6VJXG', 'Pro', 'default', 4, 1, '', 1, 'AQAcKwoePENA', '2026-03-13 13:01:50', '2026-03-13 20:03:29'),
(20, '2025-07-15', 12, 2, 44, 'PF553CTP', '', '', '', '', 'BB77T-6GNBX-23WBC-6VPFY-DPFC6', 'Pro', 'default', 4, 1, '', 1, 'AQAcKwoePEBJ', '2026-03-13 13:01:50', '2026-03-13 20:03:37'),
(21, '2025-07-15', 12, 2, 44, 'PF553A9J', '', '', '', '', '8BWNH-46T8J-3XFGB-97MM3-Y4G6T', 'Pro', 'default', 4, 1, '', 1, 'AQAcKwoePEBI', '2026-03-13 13:01:50', '2026-03-14 09:56:24'),
(22, '2025-07-17', 6, 2, 45, 'PF5B3X4E', 'PF5B3X4E@outlook.com', 'diastika123', 'chek', 'sales1@jasanet.co.id', 'NTK2H-K7HFB-M8DFB-YDB2G-CGYP6', 'Pro', 'F9VXB-FN8CH-GFKM9-GX6R3-G86WK', 10, 1, 'F9VXB-FN8CH-GFKM9-GX6R3-G86WK', 1, 'AQAcKwoePEBL', '2026-03-13 13:01:50', '2026-03-14 10:00:58'),
(23, '2025-07-17', 6, 2, 44, 'PF53V261', 'diastika123', 'chek', '', 'sales1@jasanet.co.id', 'KG92B-7JNWJ-X74KQ-CTCJC-JB49G', 'Home', 'default', 4, 1, '9N88G-M3HM4-KQCRP-X23GP-7CHRX', 1, 'AQAcKwoePEBK', '2026-03-13 13:01:50', NULL),
(24, '2025-09-10', 6, 2, 46, 'YX0CZ039', 'yx0cz039@outlook.com', 'diastika123', '2025', 'sales1@jasanet.co.id', '8WNMH-MVF8H-GB47G-BMXJ9-DYH26', 'Home', 'default', 4, 1, 'CN72J-GWR3T-MKJYM-7BBWF-HQ2W3', 1, 'AQAcKwoePEBN', '2026-03-13 13:01:50', NULL),
(25, '2025-09-27', 9, 2, NULL, 'PF59YZ90', '', '', '', '', '6BXH9-NYHG4-QDR2H-X6HY9-CDKTP', 'Home', 'default', 4, 1, '2NVFF-XRGHC-C9X6T-YJ2QC-JB883', 1, 'AQAcKwoePEBM', '2026-03-13 13:01:50', NULL),
(26, '2025-09-27', 9, 2, NULL, 'PF59VWQ3', '', '', '', '', '6NB66-DQ3QH-8VMJT-29Q9H-YY49G', 'Home', 'default', 4, 1, '3VNQJ-2WKWR-YY2DX-WPKR6-GMX6D', 1, 'AQAcKwoePEBP', '2026-03-13 13:01:50', NULL),
(27, '2025-09-27', 9, 2, 47, 'PF5MB86A', '', '', '', '', 'HWCRH-N3H22-4VBPQ-432MX-4JRTG', 'Home', 'default', 4, 1, '3XNFJ-FRT4Q-KDC2M-YX7RW-D9RPQ', 1, 'AQAcKwoePEBO', '2026-03-13 13:01:50', NULL),
(28, '2025-09-27', 9, 2, 47, 'PF5MB8TW', '', '', '', '', 'DWXY3-HBNDD-TQ9VX-9YYGB-8FG6T', 'Home', 'default', 4, 1, '4MJCN-6RX8J-WHK9R-QF2FK-BKRPQ', 1, 'AQAcKwoePEBB', '2026-03-13 13:01:50', NULL),
(29, '2025-09-27', 9, 2, 47, 'PFMBG0NM', '', '', '', '', 'JV2G-8PNRB-HBT4C-7M33X-66PKG', 'Home', 'default', 4, 1, '6QKMC-7NXTH-VJQYV-3CMQ9-PBCW3', 1, 'AQAcKwoePEBA', '2026-03-13 13:01:50', NULL),
(30, '2025-09-29', 9, 2, 48, 'PF5B6DJ1', '', '', '', '', 'RBTMG-YPNVJ-BB82G-V8RFJ-W44C6', 'Home', 'default', 4, 1, '6VFPK-KNP4J-CGPDP-KWXFJ-RYCW3', 1, 'AQAcKwoePEFJ', '2026-03-13 13:01:50', NULL),
(31, '2025-01-10', 9, 2, 48, 'PF5AL4ES', '', '', '', '', 'YC47N-9W73D-F4FQR-K8HQT-Y98XG', 'Home', 'default', 4, 1, '76N74-YT2KM-9XJB7-GVBCX-3RW83', 1, 'AQAcKwoePEFI', '2026-03-13 13:01:50', NULL),
(32, '2026-04-09', 8, 2, 10, 'PF5229M7', 'lenovo-pf5229m7@outlook.com', 'lenovo@pf5229m7', '2026', 'arifjasanet@gmail.com', 'JVG2P-KPN6P-MTG42-JF48H-G6PKM', 'Pro', 'FNVVG-FRXMJ-6M8FM-KY9QF-3DD4X', 11, 1, '', 1, 'AQAcKwoePEFL', '2026-04-09 10:37:08', '2026-04-10 04:25:16'),
(33, '2026-04-09', 8, 2, 10, 'PF5X1RLZ', 'lenovo-pf5x1rlz@outlook.com', ' lenovo@pf5x1rlz', '2026', 'arifjasanet@gmail.com', 'HBJCN-WFYRG-WKV67-93BT6-8TYQB', 'Pro', 'B33DB-NRHWH-YWXXF-CVQ36-WXFY9', 11, 1, '', 1, 'AQAcKwoePEFK', '2026-04-10 04:26:51', '2026-04-10 04:27:05'),
(34, '2026-04-20', 6, 2, 42, 'PF606L32', 'lenovo-pf606l32@outlook.com', 'lenovo@pf606l32', '2026', 'arifjasanet@gmail.com', 'V2CNY-62M7G-HK272-9DYPR-VMH26', 'Pro', '37YYF-BNC4X-XP66C-Q49TK-XK3TD', 10, 1, '', 1, 'AQAcKwoePEFN', '2026-04-20 06:24:34', NULL);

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_01_01_000001_create_clients_table', 1),
(6, '2024_01_01_000002_create_brands_table', 1),
(7, '2024_01_01_000003_create_office_types_table', 1),
(8, '2024_01_01_000004_create_technicians_table', 1),
(9, '2024_01_01_000005_create_models_table', 1),
(10, '2024_01_01_000006_create_laptops_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `models`
--

CREATE TABLE `models` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `models`
--

INSERT INTO `models` (`id`, `brand_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'VivoBook 14', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(2, 1, 'VivoBook 15', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(3, 1, 'ZenBook 14', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(4, 1, 'ROG Strix', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(5, 1, 'TUF Gaming', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(6, 2, 'IdeaPad 3', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(7, 2, 'IdeaPad 5', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(8, 2, 'ThinkPad E14', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(9, 2, 'ThinkPad X1', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(10, 2, 'Legion 5', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(11, 3, 'Pavilion 14', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(12, 3, 'Pavilion 15', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(13, 3, 'Envy 13', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(14, 3, 'Spectre x360', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(15, 3, 'Omen 15', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(16, 4, 'Inspiron 14', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(17, 4, 'Inspiron 15', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(18, 4, 'XPS 13', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(19, 4, 'XPS 15', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(20, 4, 'G15 Gaming', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(21, 5, 'Aspire 3', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(22, 5, 'Aspire 5', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(23, 5, 'Swift 3', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(24, 5, 'Predator Helios', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(25, 5, 'Nitro 5', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(26, 6, 'Modern 14', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(27, 6, 'Modern 15', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(28, 6, 'Prestige 14', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(29, 6, 'GF63 Thin', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(30, 6, 'Katana GF66', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(31, 7, 'MacBook Air M1', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(32, 7, 'MacBook Air M2', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(33, 7, 'MacBook Pro 13', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(34, 7, 'MacBook Pro 14', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(35, 7, 'MacBook Pro 16', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(36, 8, 'Satellite Pro', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(37, 8, 'Tecra A50', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(38, 8, 'Portege X30', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(39, 8, 'Dynabook Satellite', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(40, 8, 'Dynabook Tecra', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(41, 2, 'IdeaPad Slim 3 14IRH10', '2026-03-11 05:19:09', NULL),
(42, 2, 'Lenovo V14 G5 IRL', '2026-03-11 13:36:24', NULL),
(43, 1, 'Asus Vivobook S14', '2026-03-13 12:55:39', NULL),
(44, 2, 'IdeaPad Slim 3 14IAH8', '2026-03-13 13:01:50', NULL),
(45, 2, 'IdeaPad Slim 3 14IAU7', '2026-03-13 13:01:50', NULL),
(46, 2, 'IdeaPad Slim 5 14IRH10', '2026-03-13 13:01:50', NULL),
(47, 2, 'IdeaPad Slim 3 14IRU8', '2026-03-13 13:01:50', NULL),
(48, 2, 'IdeaPad Slim 3 14IRU10', '2026-03-13 13:01:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `office_types`
--

CREATE TABLE `office_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `office_types`
--

INSERT INTO `office_types` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Office 2019', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(2, 'Office 2021', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(3, 'Office 365', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(4, 'Office Home & Student', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(5, 'Office Home & Business', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(6, 'Office Professional', '2026-03-10 00:56:04', '2026-03-10 00:56:04'),
(8, 'Office 365 Enterprise', '2026-03-11 11:10:15', NULL),
(9, 'Office Home 2024', '2026-03-13 15:52:59', NULL),
(10, '2024 LTSC Pro Plus', '2026-03-14 03:00:12', NULL),
(11, '2021 Pro Plus', '2026-03-14 03:00:12', NULL),
(12, '2019 Pro Plus', '2026-03-14 03:00:12', NULL),
(13, '2016 Pro Plus', '2026-03-14 03:00:12', NULL),
(14, '2013 Pro Plus', '2026-03-14 03:00:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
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
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `technicians`
--

CREATE TABLE `technicians` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `technicians`
--

INSERT INTO `technicians` (`id`, `name`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'Arif Febrianto', 'arif@jasanet.co.id', '083128734012', '2026-03-10 00:56:04', '2026-03-24 09:24:33'),
(2, 'Muhammad Iqbal Ramadan', 'iqbal@jasanet.co.id', '+62 896-7906-3278', '2026-03-10 00:56:04', '2026-03-11 12:48:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `client_id` int(11) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `role`, `client_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'sales@jasanet.co.id', NULL, '$2y$10$jBLyC8Ka3ZqL0EUYPEzEROOngMP4eKzsge78WbSqg3xwUUPUZ8Zoi', 'admin', NULL, NULL, '2026-03-10 00:56:04', '2026-03-25 03:14:16'),
(4, 'Dzul Khair Aropian', 'dzul', 'dzul@diastika.co.id', NULL, '$2y$12$0QshBK0wuprAixkWeITU0uUE63UCHCNS.4AZErCaqKQvBJwmOYTD2', 'user', 6, NULL, '2026-03-10 22:33:05', '2026-03-26 02:27:38'),
(5, 'dism', 'dism', 'dism@jasanet.co.id', NULL, '$2y$10$t/EuHjk1pCkC/6N6FkolLe9qR05aPP9iU2m7DrYTBdL/0HD4/axOC', 'user', 10, NULL, '2026-03-13 15:02:11', '2026-03-13 15:34:12'),
(6, 'ubc', 'ubc', 'ubc@jasanet.co.id', NULL, '$2y$12$znrgMhNRKcxGDl.7dJkzN.f76dGLUHKT.CQYSBCMnHk1yeSdCirT2', 'user', 9, NULL, '2026-03-13 18:40:17', '2026-03-26 14:06:01'),
(7, 'Arif Febrianto', 'arif', 'arif@jasanet.co.id', NULL, '$2y$10$v8OaGqvBehJZpEXxlp9Y/OfSUmWWUVE.oxVL7UzohALAa7BF8yyU2', 'admin', NULL, NULL, '2026-03-25 03:15:05', NULL),
(8, 'Muhammad Iqbal Ramadan', 'iqbal', 'iqbal@jasanet.co.id', NULL, '$2y$10$qOyhrL0yvBOYUgR9ZnWZFOCOpNCzkzX48Le6.l9rqjC9GM7fbQeb2', 'admin', NULL, NULL, '2026-03-25 03:15:27', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `laptops`
--
ALTER TABLE `laptops`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laptops_client_id_foreign` (`client_id`),
  ADD KEY `laptops_brand_id_foreign` (`brand_id`),
  ADD KEY `laptops_model_id_foreign` (`model_id`),
  ADD KEY `laptops_office_type_id_foreign` (`office_type_id`),
  ADD KEY `laptops_technician_id_foreign` (`technician_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `models`
--
ALTER TABLE `models`
  ADD PRIMARY KEY (`id`),
  ADD KEY `models_brand_id_foreign` (`brand_id`);

--
-- Indexes for table `office_types`
--
ALTER TABLE `office_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `technicians`
--
ALTER TABLE `technicians`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_users_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `laptops`
--
ALTER TABLE `laptops`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `models`
--
ALTER TABLE `models`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `office_types`
--
ALTER TABLE `office_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `technicians`
--
ALTER TABLE `technicians`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `models`
--
ALTER TABLE `models`
  ADD CONSTRAINT `models_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
