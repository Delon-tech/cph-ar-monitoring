-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23, 2026 at 06:53 PM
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
-- Database: `cph_ar_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_code` varchar(10) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `pic_name` varchar(100) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `area` varchar(50) DEFAULT NULL,
  `customer_type` varchar(20) DEFAULT NULL,
  `credit_limit` bigint(20) NOT NULL DEFAULT 0,
  `status` varchar(10) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `customer_code`, `name`, `pic_name`, `whatsapp`, `area`, `customer_type`, `credit_limit`, `status`, `created_at`, `updated_at`) VALUES
(1, 'C001', 'PT Makmur Jaya', 'Wawan Pratama', '089807354961', 'Makassar', 'Project', 75000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(2, 'C002', 'PT Sinar Abadi', 'Rudi Pratama', '082922140441', 'Kendari', 'Corporate', 50000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(3, 'C003', 'PT Borneo Mining', 'Sari Putra', '083695650756', 'Morowali', 'Distributor', 500000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(4, 'C004', 'PT Global Teknik', 'Sari Nugroho', '087935844140', 'Balikpapan', 'Corporate', 75000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(5, 'C005', 'PT Nusantara Logistik', 'Rina Utami', '081777779376', 'Surabaya', 'Project', 50000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(6, 'C006', 'PT Sulawesi Energi', 'Dian Pratama', '089886552803', 'Makassar', 'Retail B2B', 250000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(7, 'C007', 'PT Citra Niaga', 'Aldi Rahman', '081408737106', 'Manado', 'Distributor', 100000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(8, 'C008', 'PT Bumi Konstruksi', 'Putri Saputra', '084831519026', 'Samarinda', 'Retail B2B', 100000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(9, 'C009', 'PT Tirta Pangan', 'Wawan Halim', '086103561321', 'Makassar', 'Project', 75000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(10, 'C010', 'PT Samudra Prima', 'Joko Pratama', '084241575764', 'Bitung', 'Distributor', 150000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(11, 'C011', 'PT Karya Beton', 'Fajar Putra', '081350251661', 'Palu', 'Corporate', 100000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(12, 'C012', 'PT Delta Mandiri', 'Fajar Pratama', '082461531223', 'Kendari', 'Retail B2B', 150000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(13, 'C013', 'PT Anugerah Sejahtera', 'Rudi Utami', '081709707677', 'Gorontalo', 'Project', 500000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(14, 'C014', 'PT Timur Raya', 'Aldi Lestari', '087120379415', 'Balikpapan', 'Distributor', 75000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(15, 'C015', 'PT Mineral Sentosa', 'Andi Santoso', '084808408854', 'Morowali', 'Distributor', 500000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(16, 'C016', 'PT Sukses Abadi', 'Yuni Rahman', '083671557300', 'Makassar', 'Retail B2B', 150000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(17, 'C017', 'PT Prima Marine', 'Nina Utami', '089749245200', 'Surabaya', 'Corporate', 500000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(18, 'C018', 'PT Lintas Industri', 'Yuni Halim', '085884080233', 'Jakarta', 'Retail B2B', 75000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(19, 'C019', 'PT Halo Niaga', 'Budi Utami', '084382602734', 'Makassar', 'Corporate', 500000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(20, 'C020', 'PT Pilar Utama', 'Putri Putra', '083725507143', 'Makassar', 'Distributor', 100000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(21, 'C021', 'CV Berkah Teknik', 'Nina Putra', '085054899549', 'Palu', 'Project', 150000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(22, 'C022', 'CV Maju Bersama', 'Andi Halim', '082430763135', 'Kendari', 'Corporate', 75000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(23, 'C023', 'UD Sumber Rejeki', 'Andi Nugroho', '084614793184', 'Makassar', 'Distributor', 75000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(24, 'C024', 'PT Mitra Solusi', 'Nina Wijaya', '086743778586', 'Jakarta', 'Project', 150000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(25, 'C025', 'PT Bintang Timur', 'Andi Saputra', '082075067727', 'Sorong', 'Project', 50000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(26, 'C026', 'PT Artha Perkasa', 'Rizal Saputra', '081140884438', 'Makassar', 'Corporate', 75000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(27, 'C027', 'PT Mega Konstruksi', 'Aldi Santoso', '089097073217', 'Balikpapan', 'Corporate', 250000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(28, 'C028', 'PT Indo Mineral', 'Fajar Nugroho', '083140106617', 'Morowali', 'Retail B2B', 150000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(29, 'C029', 'PT Tunas Abadi', 'Andi Pratama', '088235276666', 'Makassar', 'Project', 150000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(30, 'C030', 'PT Lautan Sentral', 'Arif Santoso', '081532701550', 'Bitung', 'Retail B2B', 500000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(31, 'C031', 'PT Sigma Servis', 'Yuni Pratama', '082177970820', 'Surabaya', 'Distributor', 250000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(32, 'C032', 'PT Andalan Teknik', 'Rudi Rahman', '086193042422', 'Makassar', 'Retail B2B', 75000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(33, 'C033', 'PT Sumber Daya', 'Arif Putra', '081530514789', 'Kendari', 'Corporate', 50000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(34, 'C034', 'PT Kreasindo', 'Rudi Rahman', '087490780055', 'Makassar', 'Distributor', 150000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(35, 'C035', 'PT Mitra Borneo', 'Rudi Rahman', '087081815972', 'Samarinda', 'Retail B2B', 100000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(36, 'C036', 'PT Makmur Jaya', 'Budi Santoso', '089807354961', 'Makassar', 'Corporate', 100000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(37, 'C037', 'PT Makmurjaya', 'Budi S.', '089807354961', 'Makassar', 'Corporate', 100000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(38, 'C038', 'PT Sinar Abadi', 'Andi Pratama', '082922140441', 'Kendari', 'Distributor', 75000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(39, 'C039', 'PT Borneo Mining', 'Rudi Rahman', NULL, 'Morowali', 'Project', 500000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(40, 'C040', 'CV Maju Bersama', 'Maju Bersama', '08123456789', 'Kendari', 'Retail B2B', 50000000, 'Inactive', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(41, 'C041', 'PT Global Teknik', 'Rina Utami', '08135550001', 'Balikpapan', 'Corporate', 150000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(42, 'C042', 'PT Mitra Solusi', 'Arif Nugroho', '08135550002', 'Jakarta', 'Corporate', 250000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(43, 'C043', 'PT Lautan Sentral', 'Nina Putri', '08135550003', 'Bitung', 'Distributor', 100000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(44, 'C044', 'UD Sumber Rejeki', NULL, '08135550004', 'Makassar', 'Retail B2B', 50000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(45, 'C045', 'PT Andalan Teknik', 'Andalan Teknik', '08135550005', 'Makassar', 'Project', 150000000, 'Active', '2026-03-23 09:51:18', '2026-03-23 09:51:18');

-- --------------------------------------------------------

--
-- Table structure for table `import_exceptions`
--

CREATE TABLE `import_exceptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `source_sheet` varchar(30) NOT NULL,
  `source_row` int(11) DEFAULT NULL,
  `record_id` varchar(30) DEFAULT NULL,
  `raw_data` text DEFAULT NULL,
  `error_type` varchar(60) NOT NULL,
  `error_detail` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `import_exceptions`
--

INSERT INTO `import_exceptions` (`id`, `source_sheet`, `source_row`, `record_id`, `raw_data`, `error_type`, `error_detail`, `created_at`, `updated_at`) VALUES
(1, 'INVOICE', 8, 'INV0007', '{\"invoice_no\":\"INV0007\",\"customer_id\":\"C999\"}', 'CUSTOMER_NOT_FOUND', 'Customer C999 tidak ditemukan di master data.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(2, 'INVOICE', 20, 'INV0019', '{\"invoice_no\":\"INV0019\",\"due_date\":\"INVALID_DATE\"}', 'INVALID_DATE', 'Due date tidak valid: \'INVALID_DATE\' pada INV0019.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(3, 'INVOICE', 34, 'INV0033', '{\"invoice_no\":\"INV0033\",\"amount\":-15000000}', 'AMOUNT_NEGATIVE', 'Amount negatif (-15000000) pada invoice INV0033. Record dilewati.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(4, 'INVOICE', 49, 'INV0048', '{\"invoice_no\":\"INV0048\",\"invoice_date\":\"2026-03-03\",\"due_date\":\"2025-11-10\"}', 'DUE_BEFORE_INV', 'Due date (2025-11-10) sebelum invoice date (2026-03-03) pada INV0048.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(5, 'INVOICE', 51, 'INV0050', '{\"A\":\"INV0050\",\"B\":\"C028\",\"C\":\"2025-11-15\",\"D\":\"2025-12-15\",\"E\":\"50000000\",\"F\":\"Rental\",\"G\":\"Rian\",\"H\":\"Balikpapan\",\"I\":\"Partially Paid\"}', 'DUPLICATE_INV_NO', 'INV INV0050 muncul 2 kali. Record ini dilewati.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(6, 'INVOICE', 61, 'INV0008', '{\"A\":\"INV0008\",\"B\":\"C004\",\"C\":\"2026-02-19\",\"D\":\"2026-03-21\",\"E\":\"7500000\",\"F\":\"Rental\",\"G\":\"Ferry\",\"H\":\"Makassar\",\"I\":\"Partially Paid\"}', 'DUPLICATE_INV_NO', 'INV INV0008 muncul 2 kali. Record ini dilewati.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(7, 'INVOICE', 75, 'INV0074', '{\"invoice_no\":\"INV0074\"}', 'CUSTOMER_NULL', 'Customer ID kosong pada invoice INV0074.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(8, 'INVOICE', 92, 'INV0091', '{\"invoice_no\":\"INV0091\",\"status\":\"Closed\"}', 'STATUS_NONSTANDARD', 'Status \'Closed\' bukan standar. Diubah ke \'Open\'.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(9, 'INVOICE', 124, 'INV0050', '{\"A\":\"INV0050\",\"B\":\"C005\",\"C\":\"2025-10-24\",\"D\":\"2025-11-07\",\"E\":\"5000000\",\"F\":\"Rental\",\"G\":\"Ferry\",\"H\":\"Morowali\",\"I\":\"Open\"}', 'DUPLICATE_INV_NO', 'INV INV0050 muncul 3 kali. Record ini dilewati.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(10, 'INVOICE', 142, 'INV0141', '{\"invoice_no\":\"INV0141\",\"amount\":0}', 'AMOUNT_ZERO', 'Amount nol pada invoice INV0141.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(11, 'PAYMENT', 14, 'PAY0012', '{\"A\":\"PAY0012\",\"B\":\"INV0008\",\"C\":\"2026-03-25\",\"D\":\"20100000\",\"E\":\"Transfer\",\"F\":\"REF530816\",\"G\":\"Partial payment\"}', 'DUPLICATE_PAY_ID', 'Payment PAY0012 muncul 2 kali. Record ini dilewati.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(12, 'PAYMENT', 172, 'PAY9991', '{\"payment_code\":\"PAY9991\",\"invoice_no\":\"INV9999\"}', 'ORPHAN_PAYMENT', 'Invoice INV9999 tidak ditemukan untuk payment PAY9991.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(13, 'PAYMENT', 173, 'PAY9992', '{\"payment_code\":\"PAY9992\",\"amount_paid\":-2500000}', 'AMOUNT_NEGATIVE', 'Jumlah bayar negatif (-2500000) pada payment PAY9992.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(14, 'PAYMENT', 174, 'PAY9993', '{\"payment_code\":\"PAY9993\",\"payment_date\":\"INVALID_DATE\"}', 'INVALID_DATE', 'Tanggal payment tidak valid: \'INVALID_DATE\' pada PAY9993.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(15, 'PAYMENT', 175, 'PAY9994', '{\"payment_code\":\"PAY9994\"}', 'INV_NULL', 'Invoice No kosong pada payment PAY9994.', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(16, 'PAYMENT', 176, 'PAY9995', '{\"payment_code\":\"PAY9995\",\"amount_paid\":0}', 'AMOUNT_ZERO', 'Jumlah bayar nol pada payment PAY9995.', '2026-03-23 09:51:18', '2026-03-23 09:51:18');

-- --------------------------------------------------------

--
-- Table structure for table `import_logs`
--

CREATE TABLE `import_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `status` enum('Success','Failed','Cleared') NOT NULL,
  `records_processed` int(11) NOT NULL DEFAULT 0,
  `exceptions_found` int(11) NOT NULL DEFAULT 0,
  `duration_seconds` decimal(8,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `import_logs`
--

INSERT INTO `import_logs` (`id`, `filename`, `status`, `records_processed`, `exceptions_found`, `duration_seconds`, `created_at`, `updated_at`) VALUES
(1, 'SYSTEM_RESET_ALL_DATA', 'Cleared', 0, 0, 0.00, '2026-03-23 08:29:14', '2026-03-23 08:29:14'),
(2, 'CPH_Senior_Realistic_Dataset_150.xlsx', 'Success', 360, 16, 3.28, '2026-03-23 08:40:38', '2026-03-23 08:40:38'),
(3, 'SYSTEM_RESET_ALL_DATA', 'Cleared', 0, 0, 0.00, '2026-03-23 08:41:23', '2026-03-23 08:41:23'),
(4, 'CPH_Senior_Realistic_Dataset_150.xlsx', 'Success', 360, 16, 1.19, '2026-03-23 09:23:43', '2026-03-23 09:23:43'),
(5, 'SYSTEM_RESET_ALL_DATA', 'Cleared', 0, 0, 0.00, '2026-03-23 09:30:44', '2026-03-23 09:30:44'),
(6, 'CPH_Senior_Realistic_Dataset_150.xlsx', 'Success', 360, 16, 1.10, '2026-03-23 09:37:49', '2026-03-23 09:37:49'),
(7, 'SYSTEM_RESET_ALL_DATA', 'Cleared', 0, 0, 0.00, '2026-03-23 09:43:24', '2026-03-23 09:43:24'),
(8, 'CPH_Senior_Realistic_Dataset_150.xlsx', 'Success', 360, 16, 1.09, '2026-03-23 09:45:49', '2026-03-23 09:45:49'),
(9, 'SYSTEM_RESET_ALL_DATA', 'Cleared', 0, 0, 0.00, '2026-03-23 09:49:21', '2026-03-23 09:49:21'),
(10, 'CPH_Senior_Realistic_Dataset_150.xlsx', 'Success', 360, 16, 1.08, '2026-03-23 09:51:19', '2026-03-23 09:51:19');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_no` varchar(20) NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `amount` bigint(20) NOT NULL DEFAULT 0,
  `invoice_type` varchar(30) DEFAULT NULL,
  `salesperson` varchar(50) DEFAULT NULL,
  `branch` varchar(50) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Open',
  `outstanding` bigint(20) NOT NULL DEFAULT 0,
  `aging_category` varchar(20) DEFAULT NULL,
  `risk_level` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_no`, `customer_id`, `invoice_date`, `due_date`, `amount`, `invoice_type`, `salesperson`, `branch`, `status`, `outstanding`, `aging_category`, `risk_level`, `created_at`, `updated_at`) VALUES
(1, 'INV0001', 36, '2026-02-02', '2026-02-23', 10000000, 'Project Progress', 'Riko', 'Makassar', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(2, 'INV0002', 21, '2025-10-15', '2025-10-29', 50000000, 'Rental', 'Mira', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(3, 'INV0003', 12, '2025-10-18', '2025-11-01', 75000000, 'Service', 'Wahyu', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(4, 'INV0004', 39, '2026-03-02', '2026-03-16', 50000000, 'Product', 'Wahyu', 'Surabaya', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(5, 'INV0005', 17, '2025-11-22', '2025-12-22', 10000000, 'Project Progress', 'Wahyu', 'Kendari', 'Open', 10000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(6, 'INV0006', 30, '2025-12-20', '2026-01-03', 2500000, 'Rental', 'Ferry', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(7, 'INV0007', NULL, '2025-12-07', '2025-12-28', 15000000, 'Product', 'Riko', 'Morowali', 'Open', 15000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(8, 'INV0008', 11, '2026-01-21', '2026-02-20', 50000000, 'Product', 'Dewi', 'Makassar', 'Partially Paid', 12600000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(9, 'INV0009', 17, '2025-10-30', '2025-11-13', 30000000, 'Service', 'Dewi', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(10, 'INV0010', 22, '2025-11-22', '2025-12-22', 30000000, 'Rental', 'Dewi', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(11, 'INV0011', 43, '2026-01-17', '2026-02-16', 2500000, 'Product', 'Sinta', 'Kendari', 'Open', 2500000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(12, 'INV0012', 11, '2026-01-22', '2026-03-08', 30000000, 'Product', 'Ferry', 'Makassar', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(13, 'INV0013', 35, '2025-10-10', '2025-11-09', 50000000, 'Service', 'Wahyu', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(14, 'INV0014', 20, '2026-01-02', '2026-01-16', 15000000, 'Service', 'Riko', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(15, 'INV0015', 36, '2026-01-13', '2026-02-03', 10000000, 'Service', 'Mira', 'Balikpapan', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(16, 'INV0016', 12, '2025-12-25', '2026-02-08', 75000000, 'Service', 'Dewi', 'Kendari', 'Open', 75000000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(17, 'INV0017', 25, '2025-10-10', '2025-11-24', 10000000, 'Service', 'Rian', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(18, 'INV0018', 15, '2025-11-27', '2025-12-11', 75000000, 'Service', 'Wahyu', 'Morowali', 'Open', 75000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(19, 'INV0019', 5, '2025-12-11', NULL, 75000000, 'Rental', 'Sinta', 'Makassar', 'Open', 75000000, 'Unknown', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(20, 'INV0020', 17, '2025-11-15', '2025-12-15', 2500000, 'Product', 'Wahyu', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(21, 'INV0021', 28, '2026-03-05', '2026-03-19', 20000000, 'Service', 'Dewi', 'Makassar', 'Open', 20000000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(22, 'INV0022', 1, '2026-02-11', '2026-03-04', 15000000, 'Rental', 'Ferry', 'Morowali', 'Open', 15000000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(23, 'INV0023', 45, '2025-11-01', '2025-12-01', 30000000, 'Project Progress', 'Wahyu', 'Morowali', 'Open', 30000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(24, 'INV0024', 19, '2026-02-19', '2026-03-12', 10000000, 'Rental', 'Wahyu', 'Kendari', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(25, 'INV0025', 26, '2026-02-18', '2026-03-04', 12500000, 'Project Progress', 'Riko', 'Balikpapan', 'Open', 12500000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(26, 'INV0026', 30, '2026-01-22', '2026-03-08', 75000000, 'Service', 'Rian', 'Kendari', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(27, 'INV0027', 19, '2026-02-09', '2026-03-11', 5000000, 'Service', 'Dewi', 'Kendari', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(28, 'INV0028', 10, '2025-10-07', '2025-10-21', 10000000, 'Rental', 'Ferry', 'Balikpapan', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(29, 'INV0029', 43, '2026-02-25', '2026-03-18', 20000000, 'Rental', 'Wahyu', 'Kendari', 'Open', 20000000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(30, 'INV0030', 44, '2025-10-02', '2025-10-16', 20000000, 'Service', 'Mira', 'Surabaya', 'Open', 20000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(31, 'INV0031', 4, '2026-02-20', '2026-03-13', 5000000, 'Rental', 'Mira', 'Balikpapan', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(32, 'INV0032', 29, '2026-03-06', '2026-04-20', 30000000, 'Rental', 'Mira', 'Balikpapan', 'Paid', 0, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(33, 'INV0034', 5, '2025-12-13', '2026-01-03', 12500000, 'Project Progress', 'Sinta', 'Surabaya', 'Open', 12500000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(34, 'INV0035', 9, '2025-11-08', '2025-11-29', 20000000, 'Service', 'Riko', 'Makassar', 'Open', 20000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(35, 'INV0036', 27, '2025-12-24', '2026-02-07', 20000000, 'Product', 'Riko', 'Balikpapan', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(36, 'INV0037', 39, '2025-10-06', '2025-11-20', 25000000, 'Product', 'Sinta', 'Morowali', 'Open', 25000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(37, 'INV0038', 27, '2026-02-15', '2026-03-08', 25000000, 'Service', 'Dewi', 'Balikpapan', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(38, 'INV0039', 2, '2026-01-08', '2026-02-07', 75000000, 'Rental', 'Mira', 'Balikpapan', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(39, 'INV0040', 42, '2026-02-14', '2026-02-28', 20000000, 'Product', 'Ferry', 'Balikpapan', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(40, 'INV0041', 30, '2025-11-16', '2025-11-30', 12500000, 'Rental', 'Sinta', 'Kendari', 'Open', 12500000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(41, 'INV0042', 21, '2025-12-26', '2026-02-09', 12500000, 'Rental', 'Dewi', 'Makassar', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(42, 'INV0043', 2, '2026-02-16', '2026-03-02', 15000000, 'Service', 'Ferry', 'Makassar', 'Open', 15000000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(43, 'INV0044', 16, '2025-11-21', '2025-12-05', 50000000, 'Service', 'Riko', 'Kendari', 'Open', 50000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(44, 'INV0045', 45, '2025-10-30', '2025-11-20', 25000000, 'Project Progress', 'Sinta', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(45, 'INV0046', 11, '2025-12-19', '2026-01-02', 50000000, 'Product', 'Dewi', 'Surabaya', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(46, 'INV0047', 26, '2025-11-20', '2025-12-04', 50000000, 'Service', 'Ferry', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(47, 'INV0048', 38, '2026-03-03', '2025-11-10', 30000000, 'Rental', 'Sinta', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(48, 'INV0050', 1, '2026-01-16', '2026-03-02', 5000000, 'Rental', 'Sinta', 'Balikpapan', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(49, 'INV0051', 21, '2025-12-02', '2025-12-16', 12500000, 'Rental', 'Riko', 'Balikpapan', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(50, 'INV0052', 22, '2025-10-08', '2025-11-22', 15000000, 'Service', 'Rian', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(51, 'INV0053', 17, '2025-12-27', '2026-01-26', 50000000, 'Project Progress', 'Aldi', 'Surabaya', 'Open', 50000000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(52, 'INV0054', 6, '2025-12-01', '2026-01-15', 25000000, 'Service', 'Rian', 'Balikpapan', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(53, 'INV0055', 2, '2025-10-24', '2025-11-23', 10000000, 'Rental', 'Riko', 'Morowali', 'Open', 10000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(54, 'INV0056', 31, '2026-02-19', '2026-03-21', 20000000, 'Project Progress', 'Sinta', 'Balikpapan', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(55, 'INV0057', 20, '2025-12-04', '2025-12-25', 5000000, 'Service', 'Sinta', 'Makassar', 'Open', 5000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(56, 'INV0058', 13, '2025-11-25', '2026-01-09', 12500000, 'Project Progress', 'Ferry', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(57, 'INV0059', 15, '2026-01-01', '2026-01-22', 12500000, 'Product', 'Mira', 'Morowali', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(58, 'INV0061', 31, '2026-01-31', '2026-03-17', 15000000, 'Service', 'Aldi', 'Morowali', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(59, 'INV0062', 8, '2025-10-17', '2025-12-01', 25000000, 'Product', 'Aldi', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(60, 'INV0063', 38, '2025-12-17', '2025-12-31', 10000000, 'Product', 'Wahyu', 'Surabaya', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(61, 'INV0064', 34, '2026-01-06', '2026-02-20', 25000000, 'Project Progress', 'Wahyu', 'Morowali', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(62, 'INV0065', 42, '2025-10-26', '2025-11-16', 75000000, 'Service', 'Dewi', 'Makassar', 'Open', 75000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(63, 'INV0066', 16, '2025-11-14', '2025-11-28', 7500000, 'Product', 'Wahyu', 'Balikpapan', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(64, 'INV0067', 19, '2025-10-09', '2025-10-30', 12500000, 'Project Progress', 'Rian', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(65, 'INV0068', 17, '2026-03-10', '2026-03-31', 20000000, 'Product', 'Riko', 'Kendari', 'Paid', 0, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(66, 'INV0069', 10, '2025-10-19', '2025-11-02', 7500000, 'Project Progress', 'Dewi', 'Balikpapan', 'Open', 7500000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(67, 'INV0070', 30, '2025-12-17', '2026-01-31', 12500000, 'Rental', 'Rian', 'Makassar', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(68, 'INV0071', 28, '2025-12-22', '2026-01-21', 2500000, 'Product', 'Riko', 'Surabaya', 'Open', 2500000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(69, 'INV0072', 18, '2026-02-25', '2026-03-11', 7500000, 'Rental', 'Rian', 'Morowali', 'Open', 7500000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(70, 'INV0073', 39, '2026-01-20', '2026-03-06', 5000000, 'Rental', 'Sinta', 'Balikpapan', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(71, 'INV0074', NULL, '2025-10-27', '2025-11-17', 15000000, 'Rental', 'Rian', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(72, 'INV0075', 36, '2025-10-10', '2025-11-24', 5000000, 'Project Progress', 'Dewi', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(73, 'INV0076', 26, '2026-02-09', '2026-02-23', 75000000, 'Rental', 'Wahyu', 'Makassar', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(74, 'INV0077', 34, '2026-01-01', '2026-02-15', 75000000, 'Rental', 'Aldi', 'Kendari', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(75, 'INV0078', 36, '2025-11-03', '2025-12-03', 25000000, 'Rental', 'Ferry', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(76, 'INV0079', 11, '2025-12-19', '2026-01-02', 30000000, 'Rental', 'Ferry', 'Kendari', 'Open', 30000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(77, 'INV0080', 30, '2025-10-31', '2025-11-21', 25000000, 'Project Progress', 'Dewi', 'Balikpapan', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(78, 'INV0081', 31, '2025-12-02', '2026-01-16', 30000000, 'Service', 'Wahyu', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(79, 'INV0082', 5, '2025-12-10', '2026-01-24', 15000000, 'Project Progress', 'Aldi', 'Morowali', 'Open', 15000000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(80, 'INV0083', 39, '2026-02-26', '2026-04-12', 7500000, 'Rental', 'Rian', 'Morowali', 'Open', 7500000, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(81, 'INV0084', 36, '2026-02-17', '2026-04-03', 25000000, 'Project Progress', 'Riko', 'Kendari', 'Open', 25000000, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(82, 'INV0085', 15, '2026-01-14', '2026-01-28', 15000000, 'Rental', 'Wahyu', 'Balikpapan', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(83, 'INV0086', 32, '2025-10-10', '2025-10-31', 30000000, 'Project Progress', 'Ferry', 'Balikpapan', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(84, 'INV0087', 34, '2026-01-25', '2026-02-08', 7500000, 'Rental', 'Mira', 'Makassar', 'Open', 7500000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(85, 'INV0088', 17, '2025-12-26', '2026-02-09', 75000000, 'Product', 'Sinta', 'Surabaya', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(86, 'INV0089', 21, '2026-03-10', '2026-04-24', 30000000, 'Product', 'Ferry', 'Kendari', 'Paid', 0, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(87, 'INV0090', 15, '2025-10-24', '2025-12-08', 5000000, 'Product', 'Rian', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(88, 'INV0091', 2, '2025-10-12', '2025-11-11', 2500000, 'Project Progress', 'Sinta', 'Morowali', 'Open', 2500000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(89, 'INV0092', 10, '2025-12-02', '2026-01-16', 50000000, 'Service', 'Mira', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(90, 'INV0093', 42, '2026-01-06', '2026-01-27', 25000000, 'Service', 'Riko', 'Balikpapan', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(91, 'INV0094', 30, '2025-12-05', '2025-12-19', 25000000, 'Project Progress', 'Mira', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(92, 'INV0095', 23, '2026-02-28', '2026-03-30', 75000000, 'Rental', 'Dewi', 'Balikpapan', 'Paid', 0, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(93, 'INV0096', 13, '2026-01-07', '2026-02-21', 5000000, 'Service', 'Wahyu', 'Surabaya', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(94, 'INV0097', 38, '2025-12-15', '2026-01-14', 2500000, 'Rental', 'Dewi', 'Makassar', 'Open', 2500000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(95, 'INV0098', 41, '2026-02-05', '2026-03-07', 10000000, 'Project Progress', 'Riko', 'Kendari', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(96, 'INV0099', 45, '2025-11-05', '2025-11-19', 75000000, 'Product', 'Dewi', 'Balikpapan', 'Open', 75000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(97, 'INV0100', 39, '2026-01-02', '2026-01-23', 5000000, 'Project Progress', 'Sinta', 'Balikpapan', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(98, 'INV0101', 13, '2025-11-03', '2025-12-03', 30000000, 'Project Progress', 'Mira', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(99, 'INV0102', 19, '2025-12-26', '2026-01-09', 25000000, 'Product', 'Mira', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(100, 'INV0103', 36, '2026-01-02', '2026-01-16', 20000000, 'Product', 'Dewi', 'Surabaya', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(101, 'INV0104', 30, '2026-01-03', '2026-03-23', 50000000, 'Rental', 'Sinta', 'Makassar', 'Paid', 0, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(102, 'INV0105', 31, '2025-10-07', '2025-11-06', 50000000, 'Service', 'Ferry', 'Balikpapan', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(103, 'INV0106', 44, '2026-01-13', '2026-01-27', 7500000, 'Product', 'Aldi', 'Morowali', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(104, 'INV0107', 8, '2025-10-25', '2025-11-15', 30000000, 'Service', 'Wahyu', 'Balikpapan', 'Open', 30000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(105, 'INV0108', 45, '2026-02-16', '2026-04-02', 50000000, 'Service', 'Wahyu', 'Makassar', 'Open', 50000000, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(106, 'INV0109', 42, '2026-01-13', '2026-02-12', 2500000, 'Project Progress', 'Riko', 'Balikpapan', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(107, 'INV0110', 16, '2026-01-01', '2026-01-15', 75000000, 'Project Progress', 'Sinta', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(108, 'INV0111', 18, '2025-11-18', '2025-12-02', 25000000, 'Product', 'Riko', 'Surabaya', 'Open', 25000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(109, 'INV0112', 4, '2025-12-25', '2026-01-15', 7500000, 'Service', 'Ferry', 'Surabaya', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(110, 'INV0113', 39, '2025-11-25', '2025-12-16', 15000000, 'Service', 'Aldi', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(111, 'INV0114', 9, '2026-02-16', '2026-03-18', 7500000, 'Product', 'Aldi', 'Kendari', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(112, 'INV0115', 23, '2025-11-30', '2025-12-30', 2500000, 'Service', 'Dewi', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(113, 'INV0116', 27, '2026-02-12', '2026-02-26', 5000000, 'Rental', 'Rian', 'Morowali', 'Open', 5000000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(114, 'INV0117', 29, '2026-02-06', '2026-02-27', 50000000, 'Product', 'Dewi', 'Balikpapan', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(115, 'INV0118', 4, '2026-01-31', '2026-03-17', 20000000, 'Product', 'Rian', 'Balikpapan', 'Open', 20000000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(116, 'INV0119', 6, '2025-12-22', '2026-01-12', 5000000, 'Service', 'Dewi', 'Surabaya', 'Open', 5000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(117, 'INV0120', 25, '2026-03-02', '2026-04-01', 25000000, 'Rental', 'Ferry', 'Makassar', 'Paid', 0, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(118, 'INV0121', 28, '2026-01-24', '2026-02-14', 20000000, 'Project Progress', 'Rian', 'Balikpapan', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(119, 'INV0122', 7, '2025-12-20', '2026-02-03', 15000000, 'Project Progress', 'Sinta', 'Kendari', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(120, 'INV0124', 36, '2025-10-16', '2025-11-15', 75000000, 'Product', 'Wahyu', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(121, 'INV0125', 4, '2025-12-13', '2026-01-12', 15000000, 'Product', 'Riko', 'Kendari', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(122, 'INV0126', 15, '2025-10-28', '2025-11-27', 30000000, 'Project Progress', 'Ferry', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(123, 'INV0127', 28, '2026-02-21', '2026-03-07', 50000000, 'Project Progress', 'Aldi', 'Kendari', 'Paid', 0, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(124, 'INV0128', 20, '2025-12-26', '2026-01-25', 2500000, 'Service', 'Mira', 'Surabaya', 'Open', 2500000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(125, 'INV0129', 5, '2025-11-06', '2025-11-20', 5000000, 'Service', 'Wahyu', 'Balikpapan', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(126, 'INV0130', 22, '2025-11-10', '2025-12-10', 12500000, 'Project Progress', 'Ferry', 'Makassar', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(127, 'INV0131', 11, '2026-03-08', '2026-03-22', 75000000, 'Product', 'Dewi', 'Balikpapan', 'Open', 75000000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(128, 'INV0132', 32, '2026-03-05', '2026-04-19', 20000000, 'Project Progress', 'Riko', 'Surabaya', 'Paid', 0, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(129, 'INV0133', 23, '2026-01-19', '2026-02-02', 12500000, 'Rental', 'Dewi', 'Makassar', 'Open', 12500000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(130, 'INV0134', 26, '2026-03-03', '2026-03-17', 2500000, 'Service', 'Dewi', 'Kendari', 'Open', 2500000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(131, 'INV0135', 17, '2025-12-14', '2026-01-13', 5000000, 'Product', 'Rian', 'Balikpapan', 'Open', 5000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(132, 'INV0136', 9, '2026-01-06', '2026-01-27', 30000000, 'Project Progress', 'Ferry', 'Balikpapan', 'Open', 30000000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(133, 'INV0137', 28, '2025-10-05', '2025-11-19', 5000000, 'Project Progress', 'Wahyu', 'Surabaya', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(134, 'INV0138', 43, '2026-01-15', '2026-02-14', 5000000, 'Rental', 'Aldi', 'Morowali', 'Paid', 0, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(135, 'INV0139', 42, '2026-01-26', '2026-02-25', 5000000, 'Rental', 'Ferry', 'Kendari', 'Open', 5000000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(136, 'INV0140', 39, '2026-01-11', '2026-01-25', 20000000, 'Project Progress', 'Sinta', 'Kendari', 'Open', 20000000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(137, 'INV0141', 11, '2025-10-20', '2025-11-03', 0, 'Service', 'Sinta', 'Morowali', 'Paid', 0, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(138, 'INV0142', 16, '2025-10-27', '2025-11-17', 12500000, 'Service', 'Mira', 'Surabaya', 'Open', 12500000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(139, 'INV0143', 44, '2025-10-20', '2025-11-10', 75000000, 'Rental', 'Rian', 'Surabaya', 'Open', 75000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(140, 'INV0144', 38, '2026-03-09', '2026-04-08', 75000000, 'Project Progress', 'Mira', 'Balikpapan', 'Open', 75000000, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(141, 'INV0145', 31, '2026-01-22', '2026-02-21', 12500000, 'Product', 'Sinta', 'Surabaya', 'Open', 12500000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(142, 'INV0146', 20, '2026-01-27', '2026-03-13', 2500000, 'Product', 'Sinta', 'Morowali', 'Open', 2500000, '1-30 Days', 'Medium', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(143, 'INV0147', 44, '2025-10-24', '2025-12-08', 25000000, 'Product', 'Rian', 'Surabaya', 'Open', 25000000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(144, 'INV0148', 21, '2026-03-04', '2026-04-18', 30000000, 'Service', 'Aldi', 'Balikpapan', 'Open', 30000000, 'Current', 'Low', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(145, 'INV0149', 22, '2025-10-22', '2025-11-12', 2500000, 'Service', 'Rian', 'Balikpapan', 'Open', 2500000, '60+ Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19'),
(146, 'INV0150', 24, '2026-01-04', '2026-02-03', 20000000, 'Rental', 'Sinta', 'Surabaya', 'Open', 20000000, '31-60 Days', 'High', '2026-03-23 09:51:18', '2026-03-23 09:51:19');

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
(1, '2024_01_01_000001_create_customers_table', 1),
(2, '2024_01_01_000002_create_invoices_table', 1),
(3, '2024_01_01_000003_create_payments_table', 1),
(4, '2024_01_01_000004_create_import_exceptions_table', 1),
(5, '2026_03_23_162501_create_import_logs_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_code` varchar(20) NOT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `amount_paid` bigint(20) NOT NULL DEFAULT 0,
  `method` varchar(20) DEFAULT NULL,
  `reference_no` varchar(30) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `payment_code`, `invoice_id`, `payment_date`, `amount_paid`, `method`, `reference_no`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'PAY0001', 1, '2026-04-21', 2850000, 'Virtual Account', 'REF397949', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(2, 'PAY0002', 1, '2026-03-23', 2800000, 'Cash', 'REF449555', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(3, 'PAY0003', 1, '2026-03-11', 4350000, 'Cash', 'REF466813', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(4, 'PAY0004', 2, '2025-12-09', 50000000, 'Cash', 'REF723945', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(5, 'PAY0005', 3, '2025-12-12', 20800000, 'Giro', 'REF952686', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(6, 'PAY0006', 3, '2025-11-20', 54200000, 'Transfer', 'REF777406', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(7, 'PAY0007', 4, '2026-04-01', 14500000, 'Cash', 'REF458332', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(8, 'PAY0008', 4, '2026-05-20', 14550000, 'Cash', 'REF337547', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(9, 'PAY0009', 4, '2026-04-15', 20950000, 'Cash', 'REF180913', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(10, 'PAY0010', 6, '2026-03-04', 1000000, 'Transfer', 'REF794083', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(11, 'PAY0011', 6, '2026-02-18', 1000000, 'Cash', 'REF726258', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(12, 'PAY0012', 6, '2026-03-05', 500000, 'Cash', 'REF270128', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(13, 'PAY0014', 8, '2026-03-25', 12050000, 'Cash', 'REF565776', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(14, 'PAY0015', 8, '2026-05-06', 17850000, 'Giro', 'REF888939', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(15, 'PAY0016', 9, '2025-12-06', 7750000, 'Giro', 'REF947903', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(16, 'PAY0017', 9, '2026-01-15', 22250000, 'Cash', 'REF485709', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(17, 'PAY0018', 10, '2026-01-04', 13400000, 'Virtual Account', 'REF627335', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(18, 'PAY0019', 10, '2026-02-14', 9450000, 'Virtual Account', 'REF269930', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(19, 'PAY0020', 10, '2026-01-13', 7150000, 'Cash', 'REF362147', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(20, 'PAY0021', 12, '2026-03-15', 30000000, 'Transfer', 'REF845957', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(21, 'PAY0022', 13, '2025-11-06', 13550000, 'Giro', NULL, 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(22, 'PAY0023', 13, '2025-12-31', 36450000, 'Cash', 'REF971415', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(23, 'PAY0024', 14, '2026-02-04', 15000000, 'Virtual Account', 'REF466566', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(24, 'PAY0025', 15, '2026-03-25', 2150000, 'Giro', 'REF347231', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(25, 'PAY0026', 15, '2026-03-20', 7850000, 'Transfer', 'REF493124', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(26, 'PAY0027', 17, '2025-10-27', 10000000, 'Giro', 'REF929822', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(27, 'PAY0028', 20, '2025-12-09', 950000, 'Virtual Account', 'REF570392', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(28, 'PAY0029', 20, '2026-02-18', 1550000, 'Transfer', 'REF183074', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(29, 'PAY0030', 24, '2026-04-03', 3300000, 'Cash', 'REF415779', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(30, 'PAY0031', 24, '2026-03-23', 2300000, 'Transfer', 'REF350021', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(31, 'PAY0032', 24, '2026-05-10', 4400000, 'Virtual Account', 'REF165858', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(32, 'PAY0033', 26, '2026-04-12', 25050000, 'Cash', 'REF853448', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(33, 'PAY0034', 26, '2026-02-26', 26850000, 'Giro', 'REF550089', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(34, 'PAY0035', 26, '2026-02-18', 23100000, 'Giro', 'REF352249', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(35, 'PAY0036', 27, '2026-02-26', 1850000, 'Giro', 'REF170966', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(36, 'PAY0037', 27, '2026-05-04', 3150000, 'Transfer', 'REF509420', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(37, 'PAY0038', 28, '2025-11-30', 3600000, 'Giro', 'REF883618', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(38, 'PAY0039', 28, '2025-10-26', 6400000, 'Giro', 'REF926823', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(39, 'PAY0040', 31, '2026-04-10', 1950000, 'Cash', 'REF146489', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(40, 'PAY0041', 31, '2026-04-23', 3050000, 'Giro', 'REF953025', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(41, 'PAY0042', 32, '2026-04-05', 9500000, 'Cash', 'REF166165', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(42, 'PAY0043', 32, '2026-05-20', 11200000, 'Transfer', 'REF407696', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(43, 'PAY0044', 32, '2026-04-27', 9300000, 'Transfer', 'REF929538', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(44, 'PAY0045', 35, '2026-03-01', 6000000, 'Giro', 'REF138399', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(45, 'PAY0046', 35, '2026-02-03', 8100000, 'Giro', 'REF474314', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(46, 'PAY0047', 35, '2026-01-26', 5900000, 'Giro', 'REF386488', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(47, 'PAY0048', 37, '2026-04-12', 25000000, 'Virtual Account', 'REF505426', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(48, 'PAY0049', 38, '2026-02-05', 75000000, 'Virtual Account', 'REF825686', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(49, 'PAY0050', 39, '2026-04-26', 20000000, 'Giro', 'REF940064', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(50, 'PAY0051', 41, '2026-02-24', 12500000, 'Cash', 'REF671971', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(51, 'PAY0052', 44, '2025-12-11', 25000000, 'Giro', 'REF567576', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(52, 'PAY0053', 45, '2026-02-20', 12100000, 'Giro', 'REF568849', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(53, 'PAY0054', 45, '2026-01-10', 37900000, 'Giro', 'REF744718', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(54, 'PAY0055', 46, '2025-12-04', 18000000, 'Transfer', 'REF803787', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(55, 'PAY0056', 46, '2026-01-27', 32000000, 'Giro', 'REF638009', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(56, 'PAY0057', 47, '2026-04-09', 7200000, 'Virtual Account', 'REF136489', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(57, 'PAY0058', 47, '2026-02-17', 6250000, 'Transfer', 'REF347459', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(58, 'PAY0059', 47, '2026-03-29', 16550000, 'Giro', 'REF501451', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(59, 'PAY0060', 48, '2026-03-21', 1750000, 'Giro', 'REF490084', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(60, 'PAY0061', 48, '2026-03-30', 3250000, 'Transfer', 'REF701800', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(61, 'PAY0062', 49, '2026-01-16', 12500000, 'Giro', 'REF361736', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(62, 'PAY0063', 50, '2025-12-17', 5750000, 'Virtual Account', 'REF688956', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(63, 'PAY0064', 50, '2025-11-09', 9250000, 'Giro', 'REF912609', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(64, 'PAY0065', 52, '2026-01-11', 25000000, 'Virtual Account', 'REF309902', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(65, 'PAY0066', 54, '2026-04-23', 4850000, 'Transfer', 'REF949884', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(66, 'PAY0067', 54, '2026-04-17', 15150000, 'Giro', 'REF844007', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(67, 'PAY0068', 56, '2026-01-07', 12500000, 'Cash', 'REF846385', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(68, 'PAY0069', 57, '2026-03-14', 4500000, 'Cash', 'REF227257', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(69, 'PAY0070', 57, '2026-02-12', 5000000, 'Cash', 'REF348235', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(70, 'PAY0071', 57, '2026-04-01', 3000000, 'Transfer', 'REF478427', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(71, 'PAY0072', 8, '2026-05-07', 2400000, 'Cash', 'REF741674', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(72, 'PAY0073', 8, '2026-03-19', 5100000, 'Transfer', 'REF424314', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(73, 'PAY0074', 58, '2026-04-07', 15000000, 'Virtual Account', 'REF906527', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(74, 'PAY0075', 59, '2025-10-31', 25000000, 'Cash', 'REF432427', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(75, 'PAY0076', 60, '2026-02-28', 3150000, 'Giro', 'REF234568', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(76, 'PAY0077', 60, '2026-03-14', 6850000, 'Cash', 'REF905077', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(77, 'PAY0078', 61, '2026-01-20', 8150000, 'Transfer', 'REF643269', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(78, 'PAY0079', 61, '2026-02-11', 16850000, 'Giro', 'REF272655', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(79, 'PAY0080', 63, '2026-01-26', 2150000, 'Giro', 'REF987025', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(80, 'PAY0081', 63, '2025-12-11', 5350000, 'Giro', 'REF305837', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(81, 'PAY0082', 64, '2026-01-02', 3350000, 'Transfer', 'REF626986', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(82, 'PAY0083', 64, '2025-11-16', 4450000, 'Cash', 'REF279516', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(83, 'PAY0084', 64, '2026-01-21', 4700000, 'Giro', 'REF983456', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(84, 'PAY0085', 65, '2026-03-20', 8150000, 'Transfer', 'REF147670', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(85, 'PAY0086', 65, '2026-06-08', 11850000, 'Giro', 'REF782759', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(86, 'PAY0087', 67, '2026-03-03', 4500000, 'Giro', 'REF773088', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(87, 'PAY0088', 67, '2026-02-10', 4050000, 'Virtual Account', 'REF356773', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(88, 'PAY0089', 67, '2026-03-05', 3950000, 'Giro', 'REF575575', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(89, 'PAY0090', 70, '2026-03-27', 5000000, 'Virtual Account', 'REF313933', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(90, 'PAY0091', 71, '2025-11-19', 15000000, 'Giro', 'REF853258', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(91, 'PAY0092', 72, '2025-11-28', 5000000, 'Virtual Account', 'REF237118', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(92, 'PAY0093', 73, '2026-04-16', 25550000, 'Transfer', 'REF380464', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(93, 'PAY0094', 73, '2026-04-24', 21000000, 'Cash', 'REF247720', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(94, 'PAY0095', 73, '2026-03-20', 28450000, 'Transfer', 'REF404309', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(95, 'PAY0096', 74, '2026-01-28', 22850000, 'Giro', 'REF705748', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(96, 'PAY0097', 74, '2026-02-27', 33050000, 'Cash', 'REF900190', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(97, 'PAY0098', 74, '2026-02-17', 19100000, 'Virtual Account', 'REF639728', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(98, 'PAY0099', 75, '2025-12-17', 25000000, 'Virtual Account', 'REF124302', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(99, 'PAY0100', 77, '2026-01-02', 25000000, 'Cash', 'REF325595', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(100, 'PAY0101', 78, '2026-02-10', 6400000, 'Virtual Account', 'REF399628', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(101, 'PAY0102', 78, '2026-02-25', 23600000, 'Transfer', 'REF988324', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(102, 'PAY0103', 82, '2026-03-11', 15000000, 'Giro', 'REF147440', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(103, 'PAY0104', 83, '2025-11-08', 30000000, 'Giro', 'REF680096', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(104, 'PAY0105', 85, '2026-02-26', 75000000, 'Giro', 'REF965401', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(105, 'PAY0106', 86, '2026-03-29', 10600000, 'Virtual Account', 'REF491326', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(106, 'PAY0107', 86, '2026-05-09', 6950000, 'Giro', 'REF891638', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(107, 'PAY0108', 86, '2026-04-24', 12450000, 'Cash', 'REF731728', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(108, 'PAY0109', 87, '2026-01-01', 5000000, 'Transfer', 'REF147504', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(109, 'PAY0110', 89, '2025-12-28', 16500000, 'Cash', 'REF443897', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(110, 'PAY0111', 89, '2026-03-07', 33500000, 'Giro', 'REF270395', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(111, 'PAY0112', 90, '2026-02-18', 25000000, 'Giro', 'REF631958', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(112, 'PAY0113', 91, '2026-02-10', 8050000, 'Transfer', 'REF486251', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(113, 'PAY0114', 91, '2026-02-02', 8500000, 'Transfer', 'REF536774', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(114, 'PAY0115', 91, '2026-03-16', 8450000, 'Giro', 'REF935457', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(115, 'PAY0116', 92, '2026-04-09', 26800000, 'Cash', 'REF856442', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(116, 'PAY0117', 92, '2026-03-23', 26200000, 'Virtual Account', 'REF278794', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(117, 'PAY0118', 92, '2026-06-02', 22000000, 'Virtual Account', 'REF254954', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(118, 'PAY0119', 93, '2026-01-28', 1050000, 'Cash', 'REF119857', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(119, 'PAY0120', 93, '2026-03-21', 3950000, 'Giro', 'REF539122', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(120, 'PAY0121', 95, '2026-05-01', 3250000, 'Virtual Account', 'REF989587', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(121, 'PAY0122', 95, '2026-03-01', 6750000, 'Cash', 'REF643878', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(122, 'PAY0123', 97, '2026-03-09', 5000000, 'Virtual Account', 'REF428993', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(123, 'PAY0124', 98, '2025-12-23', 12850000, 'Giro', 'REF808699', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(124, 'PAY0125', 98, '2025-12-23', 17150000, 'Virtual Account', 'REF301603', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(125, 'PAY0126', 99, '2026-01-30', 8500000, 'Giro', 'REF908634', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(126, 'PAY0127', 99, '2026-02-17', 16500000, 'Cash', 'REF823769', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(127, 'PAY0128', 100, '2026-03-21', 6400000, 'Giro', 'REF401769', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(128, 'PAY0129', 100, '2026-02-03', 13600000, 'Virtual Account', 'REF513697', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(129, 'PAY0130', 101, '2026-02-15', 13650000, 'Transfer', 'REF463188', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(130, 'PAY0131', 101, '2026-03-17', 36350000, 'Giro', 'REF883641', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(131, 'PAY0132', 102, '2025-11-06', 50000000, 'Giro', 'REF689318', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(132, 'PAY0133', 103, '2026-04-05', 1700000, 'Cash', 'REF354235', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(133, 'PAY0134', 103, '2026-02-05', 5800000, 'Cash', 'REF768933', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(134, 'PAY0135', 106, '2026-03-19', 2500000, 'Transfer', 'REF814281', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(135, 'PAY0136', 107, '2026-01-28', 33100000, 'Virtual Account', 'REF784607', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(136, 'PAY0137', 107, '2026-03-19', 41900000, 'Virtual Account', 'REF782139', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(137, 'PAY0138', 109, '2026-01-08', 2050000, 'Transfer', 'REF783984', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(138, 'PAY0139', 109, '2026-03-25', 5450000, 'Cash', 'REF661147', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(139, 'PAY0140', 110, '2025-12-24', 6400000, 'Virtual Account', 'REF978292', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(140, 'PAY0141', 110, '2026-01-03', 8600000, 'Transfer', 'REF976822', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(141, 'PAY0142', 111, '2026-04-25', 7500000, 'Cash', 'REF885386', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(142, 'PAY0143', 112, '2025-12-08', 1050000, 'Giro', 'REF695551', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(143, 'PAY0144', 112, '2026-03-04', 1450000, 'Transfer', 'REF451317', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(144, 'PAY0145', 114, '2026-03-02', 16550000, 'Virtual Account', 'REF386090', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(145, 'PAY0146', 114, '2026-03-19', 21100000, 'Transfer', 'REF446747', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(146, 'PAY0147', 114, '2026-03-25', 12350000, 'Virtual Account', 'REF779776', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(147, 'PAY0148', 117, '2026-04-02', 8550000, 'Cash', 'REF740632', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(148, 'PAY0149', 117, '2026-05-09', 16450000, 'Virtual Account', 'REF640310', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(149, 'PAY0150', 118, '2026-03-21', 20000000, 'Transfer', 'REF293757', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(150, 'PAY0151', 119, '2026-01-27', 4200000, 'Transfer', 'REF373453', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(151, 'PAY0152', 119, '2026-02-24', 10800000, 'Cash', 'REF568436', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(152, 'PAY0153', 48, '2026-01-12', 1400000, 'Transfer', 'REF374258', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(153, 'PAY0154', 48, '2025-12-26', 3600000, 'Cash', 'REF165142', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(154, 'PAY0155', 120, '2025-12-13', 20750000, 'Giro', 'REF823821', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(155, 'PAY0156', 120, '2025-11-17', 54250000, 'Giro', 'REF485397', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(156, 'PAY0157', 121, '2026-02-19', 6600000, 'Cash', 'REF577079', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(157, 'PAY0158', 121, '2026-03-17', 8400000, 'Giro', 'REF536045', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(158, 'PAY0159', 122, '2025-12-01', 11700000, 'Cash', 'REF813390', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(159, 'PAY0160', 122, '2026-01-29', 18300000, 'Transfer', 'REF651033', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(160, 'PAY0161', 123, '2026-04-13', 50000000, 'Transfer', 'REF691573', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(161, 'PAY0162', 125, '2025-12-04', 1250000, 'Giro', 'REF995993', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(162, 'PAY0163', 125, '2026-01-28', 1650000, 'Virtual Account', 'REF221886', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(163, 'PAY0164', 125, '2025-12-29', 2100000, 'Virtual Account', 'REF195359', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(164, 'PAY0165', 126, '2026-01-14', 5050000, 'Cash', 'REF638179', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(165, 'PAY0166', 126, '2026-01-19', 7450000, 'Virtual Account', 'REF691303', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(166, 'PAY0167', 128, '2026-04-18', 20000000, 'Transfer', 'REF515182', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(167, 'PAY0168', 133, '2025-10-18', 5000000, 'Transfer', 'REF172371', NULL, '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(168, 'PAY0169', 134, '2026-03-15', 1050000, 'Cash', 'REF906325', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18'),
(169, 'PAY0170', 134, '2026-02-18', 3950000, 'Virtual Account', 'REF492650', 'Partial payment', '2026-03-23 09:51:18', '2026-03-23 09:51:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_customer_code_unique` (`customer_code`);

--
-- Indexes for table `import_exceptions`
--
ALTER TABLE `import_exceptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `import_logs`
--
ALTER TABLE `import_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_no_unique` (`invoice_no`),
  ADD KEY `invoices_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_payment_code_unique` (`payment_code`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `import_exceptions`
--
ALTER TABLE `import_exceptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `import_logs`
--
ALTER TABLE `import_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=170;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
