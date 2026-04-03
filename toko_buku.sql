-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 24, 2025 at 01:22 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_buku`
--

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_buku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_buku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerbit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pengarang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_terbit` date NOT NULL,
  `cover_buku` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `jenis_id` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`id`, `kode_buku`, `judul_buku`, `penerbit`, `pengarang`, `tahun_terbit`, `cover_buku`, `kategori_id`, `created_at`, `updated_at`, `jenis_id`, `deleted_at`) VALUES
(23, 'NV001', 'Laskar Pelangi', 'Bentang Pustaka', 'Andrea Hirata', '2005-08-25', 'novel1.webp', 37, NULL, '2025-10-23 16:26:51', NULL, NULL),
(24, 'NV002', 'Bumi Manusia 1', 'Hasta Mitra', 'Pramoedya Ananta Toer', '1980-01-01', 'novel2.jpeg', 37, NULL, '2025-10-23 05:40:10', NULL, NULL),
(25, 'NV003', 'Harry Potter and the Philosopher\'s Stone', 'Bloomsbury', 'J.K. Rowling', '1997-06-26', 'novel3.webp', 37, NULL, NULL, NULL, NULL),
(26, 'CP001', 'Cinta di Dalam Gelas', 'Bentang Pustaka', 'Andrea Hirata', '2006-03-15', 'cerpen1.webp', 38, NULL, NULL, NULL, NULL),
(27, 'CP002', 'Malam Terakhir', 'Kepustakaan Populer Gramedia', 'Leila S. Chudori', '2012-09-10', 'cerpen2.webp', 38, NULL, NULL, NULL, NULL),
(28, 'CP003', 'The Things They Carried', 'Houghton Mifflin', 'Tim O\'Brien', '1990-03-28', 'cerpen3.webp', 38, NULL, NULL, NULL, NULL),
(29, 'DG001', 'Dongeng-Dongeng Grimm', 'Penerbit Erlangga', 'Brothers Grimm', '1812-12-20', 'dongeng.webp', 39, NULL, NULL, NULL, NULL),
(30, 'DG002', 'Kumpulan Dongeng Hans Christian Andersen', 'Gramedia Pustaka Utama', 'Hans Christian Andersen', '1837-04-02', 'dongeng2.webp', 39, NULL, NULL, NULL, NULL),
(31, 'DG003', 'Seribu Satu Malam', 'Penerbit Narasi', 'Anonim', '1706-01-01', 'DONGENG3.webp', 39, NULL, NULL, NULL, NULL),
(32, 'FB001', 'Fabel Aesop', 'Penerbit Buku Kompas', 'Aesop', '2005-01-01', 'fabel1.webp', 40, NULL, NULL, NULL, NULL),
(33, 'FB002', 'The Jungle Book', 'Macmillan Publishers', 'Rudyard Kipling', '1894-01-01', 'fabel2.webp', 40, NULL, NULL, NULL, NULL),
(34, 'FB003', 'Animal Farm', 'Secker and Warburg', 'George Orwell', '1945-08-17', 'fabel3.webp', 40, NULL, NULL, NULL, NULL),
(35, 'MT001', 'Sebuah Seni untuk Bersikap Bodo Amat', 'Gramedia Widiasarana Indonesia', 'Mark Manson', '2016-09-13', 'bukumotivasi1.jpg', 42, NULL, NULL, NULL, NULL),
(36, 'MT002', 'Atomic Habits', 'Avery Publishing', 'James Clear', '2018-10-16', 'bukumotivasi2.jpg', 42, NULL, NULL, NULL, NULL),
(37, 'MT003', 'The 7 Habits of Highly Effective People', 'Free Press', 'Stephen R. Covey', '1989-08-15', 'bukumotivasi3.jpg', 42, NULL, NULL, NULL, NULL),
(38, 'EN001', 'Ensiklopedia Nasional Indonesia', 'Cipta Adi Pustaka', 'Tim Penyusun ENI', '1990-01-01', 'ensiklopedi1.jpeg', 44, NULL, NULL, NULL, NULL),
(39, 'EN002', 'Ensiklopedia Sains Modern', 'DK Publishing', 'Tim DK Publishing', '2018-03-15', 'ensiklopedi2.jpg', 44, NULL, NULL, NULL, NULL),
(40, 'EN003', 'Ensiklopedia Sejarah Dunia', 'W. W. Norton & Company', 'Susan Wise Bauer', '2004-09-17', 'ensiklopedia2.jpg', 44, NULL, NULL, NULL, NULL),
(41, 'MP001', 'Ilmu Pengetahuan Alam Kelas VII', 'Kemendikbud', 'Tim Penyusun', '2023-07-01', 'matapelajaran1.jpg', 43, NULL, NULL, NULL, NULL),
(42, 'MP002', 'Mandiri Mengasah Kemampuan Diri Matematika ', 'Erlangga', 'Kurniawan', '2023-06-15', 'matapelajaran2.webp', 43, NULL, NULL, NULL, NULL),
(43, 'MP003', 'Kimia Dasar: Konsep-Konsep Inti', 'Erlangga', 'Raymond Chang', '2022-05-20', 'matapelajaran3.jpg', 43, NULL, NULL, NULL, NULL),
(47, 'BIO001', 'Steve Jobs: The Geek Mastermind', 'Elex Media', 'Ibrahim Nubika', '2023-03-15', 'biografi3.jpg', 41, NULL, NULL, NULL, NULL),
(48, 'BIO002', 'Anne Frank: The Diary of a Young Girl', 'Doubleday', 'Anne Frank', '1952-06-25', 'biografi1.jpg', 41, NULL, NULL, NULL, NULL),
(49, 'BIO003', 'Bung Karno: Penyambung Lidah Rakyat Indonesia', 'Gunung Agung', 'Cindy Adams', '1966-08-17', 'biografi2.jpg', 41, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail`
--

CREATE TABLE `detail` (
  `id` bigint UNSIGNED NOT NULL,
  `book_id` bigint UNSIGNED NOT NULL,
  `stok` int NOT NULL,
  `harga` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail`
--

INSERT INTO `detail` (`id`, `book_id`, `stok`, `harga`, `created_at`, `updated_at`) VALUES
(13, 24, 998, 200000, '2025-10-23 03:51:23', '2025-10-23 16:06:43'),
(65, 25, 98, 75000, '2025-10-23 06:23:23', '2025-10-23 16:07:51'),
(66, 26, 93, 82000, '2025-10-23 06:23:23', '2025-10-23 16:06:43'),
(67, 27, 121, 65000, '2025-10-23 06:23:23', '2025-10-23 15:52:28'),
(68, 28, 90, 95000, '2025-10-23 06:23:23', '2025-10-23 15:02:34'),
(69, 29, 110, 58000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(70, 30, 75, 105000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(71, 31, 95, 72000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(72, 32, 130, 45000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(73, 33, 80, 88000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(74, 34, 105, 69000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(75, 35, 70, 112000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(76, 36, 125, 53000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(77, 37, 88, 78000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(78, 38, 115, 62000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(79, 39, 65, 98000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(80, 40, 135, 48000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(81, 41, 78, 85000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(82, 42, 98, 71000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(83, 43, 140, 42000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(84, 47, 128, 55000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(85, 48, 92, 80000, '2025-10-23 06:23:23', '2025-10-23 06:23:23'),
(86, 49, 118, 60000, '2025-10-23 06:23:23', '2025-10-23 06:23:23');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jenis`
--

CREATE TABLE `jenis` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `jenis`, `created_at`, `updated_at`) VALUES
(37, 'FIKSI', 'Novel', NULL, NULL),
(38, 'FIKSI', 'Cerpen', NULL, NULL),
(39, 'FIKSI', 'Dongeng', NULL, NULL),
(40, 'FIKSI', 'Fabel', NULL, NULL),
(41, 'NON-FIKSI', 'Biografi', NULL, NULL),
(42, 'NON-FIKSI', 'Buku Motivasi', NULL, NULL),
(43, 'NON-FIKSI', 'Buku Pelajaran', NULL, NULL),
(44, 'NON-FIKSI', 'Ensiklopedia', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id` bigint UNSIGNED NOT NULL,
  `kasir_id` bigint UNSIGNED NOT NULL,
  `book_id` bigint UNSIGNED NOT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(4, '2025_09_02_015733_create_kategori_table_disable', 1),
(5, '2025_09_02_015740_create_book_table', 1),
(6, '2025_09_02_015747_create_details_table', 1),
(7, '2025_10_01_145023_create_transactions_table', 2),
(10, '2025_10_09_132230_create_transaksis_table', 4),
(14, '2025_10_06_142018_create_keranjang_table', 5),
(15, '2025_10_09_132230_create_transaksi_table', 5),
(16, '2025_10_09_132255_create_transaksi_details_table', 6),
(17, '2025_10_14_081114_rename_total_bayar_to_total_harga_in_transaksis_table', 6),
(18, '2025_10_14_082139_add_total_harga_to_transaksi_table', 7),
(19, '2025_10_14_082913_add_tanggal_kembalian_to_transaksi_table', 8),
(20, '2025_10_21_094319_update_kategori_structure', 9),
(21, '2025_10_21_095553_create_jenis_table', 10),
(22, '2025_10_21_121839_add_deleted_at_to_books_table', 10);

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
-- Table structure for table `retur`
--

CREATE TABLE `retur` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_retur` varchar(50) NOT NULL,
  `transaksi_id` bigint UNSIGNED NOT NULL,
  `admin_id` bigint UNSIGNED NOT NULL,
  `alasan_retur` enum('BARANG_CACAT','SALAH_KIRIM','PEMBATALAN','LAINNYA') NOT NULL,
  `total_refund` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('PENDING','SELESAI') DEFAULT 'SELESAI',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `retur`
--

INSERT INTO `retur` (`id`, `kode_retur`, `transaksi_id`, `admin_id`, `alasan_retur`, `total_refund`, `status`, `created_at`, `updated_at`) VALUES
(9, 'RETUR-20251023-316', 24, 1, 'LAINNYA', 75000.00, 'SELESAI', '2025-10-23 16:07:51', '2025-10-23 16:07:51');

-- --------------------------------------------------------

--
-- Table structure for table `retur_detail`
--

CREATE TABLE `retur_detail` (
  `id` bigint UNSIGNED NOT NULL,
  `retur_id` bigint UNSIGNED NOT NULL,
  `transaksi_detail_id` bigint UNSIGNED NOT NULL,
  `buku_id` bigint UNSIGNED NOT NULL,
  `jumlah_retur` int NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `subtotal_refund` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `retur_detail`
--

INSERT INTO `retur_detail` (`id`, `retur_id`, `transaksi_detail_id`, `buku_id`, `jumlah_retur`, `harga_satuan`, `subtotal_refund`, `created_at`) VALUES
(8, 9, 26, 25, 1, 75000.00, 75000.00, '2025-10-23 16:07:51');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('fpUVQPq925mZiaOv6YEuYUJhhuLSx2Z3F8DgY1HG', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZEpLM2g4S0tINDY4ZGg5MVZZTjZ2Ynl3d095bXRzMHFiMlprZjBhSCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly90b2tvX2J1a3UudGVzdC9hZG1pbi9yaXdheWF0Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1761236825);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` bigint UNSIGNED NOT NULL,
  `kasir_id` bigint UNSIGNED NOT NULL,
  `tanggal_transaksi` datetime DEFAULT NULL,
  `total_bayar` int NOT NULL DEFAULT '0',
  `status` enum('SELESAI','DIBATALKAN','DIRETUR') COLLATE utf8mb4_unicode_ci DEFAULT 'SELESAI',
  `uang_diterima` int NOT NULL DEFAULT '0',
  `kembalian` int NOT NULL DEFAULT '0',
  `metode_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Cash',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `kasir_id`, `tanggal_transaksi`, `total_bayar`, `status`, `uang_diterima`, `kembalian`, `metode_pembayaran`, `created_at`, `updated_at`) VALUES
(23, 2, NULL, 275000, 'SELESAI', 300000, 25000, 'Cash', '2025-10-23 16:06:01', '2025-10-23 16:06:01'),
(24, 2, NULL, 439000, 'DIRETUR', 550000, 111000, 'Cash', '2025-10-23 16:06:43', '2025-10-23 16:07:51');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_detail`
--

CREATE TABLE `transaksi_detail` (
  `id` bigint UNSIGNED NOT NULL,
  `transaksi_id` bigint UNSIGNED NOT NULL,
  `book_id` bigint UNSIGNED NOT NULL,
  `qty` int NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi_detail`
--

INSERT INTO `transaksi_detail` (`id`, `transaksi_id`, `book_id`, `qty`, `harga_satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
(17, 19, 23, 1, 150000.00, 150000.00, '2025-10-23 03:53:01', '2025-10-23 03:53:01'),
(18, 19, 24, 0, 200000.00, 0.00, '2025-10-23 03:53:01', '2025-10-23 16:02:08'),
(19, 19, 27, 0, 300000.00, 0.00, '2025-10-23 03:53:01', '2025-10-23 15:52:28'),
(20, 20, 23, 1, 150000.00, 150000.00, '2025-10-23 08:12:20', '2025-10-23 08:12:20'),
(21, 20, 24, 0, 200000.00, 0.00, '2025-10-23 08:12:20', '2025-10-23 15:42:19'),
(22, 22, 28, 0, 95000.00, 0.00, '2025-10-23 12:49:28', '2025-10-23 15:02:34'),
(23, 23, 24, 1, 200000.00, 200000.00, '2025-10-23 16:06:01', '2025-10-23 16:06:01'),
(24, 23, 25, 1, 75000.00, 75000.00, '2025-10-23 16:06:01', '2025-10-23 16:06:01'),
(25, 24, 24, 1, 200000.00, 200000.00, '2025-10-23 16:06:43', '2025-10-23 16:06:43'),
(26, 24, 25, 1, 75000.00, 75000.00, '2025-10-23 16:06:43', '2025-10-23 16:07:51'),
(27, 24, 26, 2, 82000.00, 164000.00, '2025-10-23 16:06:43', '2025-10-23 16:06:43');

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
  `role` enum('admin','kasir','owner') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'kaikai', 'admin@gmail.com', NULL, '$2y$12$JAd35qxyGEq/xnyn5yW3q.uxtSAlr4AvSvqRVMzyVQt88prHrvFFe', 'admin', NULL, '2025-09-09 08:30:02', '2025-09-09 08:30:02'),
(2, 'yaraa', 'kasir@gmail.com', NULL, '$2y$12$kXgNexCl8qwoX5Du0mATjuOUKxzZKg9BOrgzW.B3z.6/L7fSz23tK', 'kasir', NULL, '2025-09-09 08:30:02', '2025-10-23 06:05:34'),
(3, 'pak dzikri', 'owner@gmail.com', NULL, '$2y$12$k6CA99UrNynUDAtZ1Xv.ge/cuzrPQuTJRzg2E5nq3EsHBXXv0vxxm', 'owner', NULL, '2025-09-09 08:30:02', '2025-09-09 08:30:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_kategori_id_foreign` (`kategori_id`),
  ADD KEY `book_jenis_id_foreign` (`jenis_id`);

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
-- Indexes for table `detail`
--
ALTER TABLE `detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `details_buku_id_foreign` (`book_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jenis`
--
ALTER TABLE `jenis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jenis_kategori_id_foreign` (`kategori_id`);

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
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `keranjang_kasir_id_buku_id_unique` (`kasir_id`,`book_id`),
  ADD KEY `keranjang_buku_id_foreign` (`book_id`);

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
-- Indexes for table `retur`
--
ALTER TABLE `retur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_retur` (`kode_retur`),
  ADD KEY `idx_kode_retur` (`kode_retur`),
  ADD KEY `idx_transaksi_id` (`transaksi_id`),
  ADD KEY `idx_admin_id` (`admin_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `retur_detail`
--
ALTER TABLE `retur_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_retur_id` (`retur_id`),
  ADD KEY `idx_buku_id` (`buku_id`),
  ADD KEY `idx_transaksi_detail_id` (`transaksi_detail_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kasir_id` (`kasir_id`);

--
-- Indexes for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_detail_transaksi_id_foreign` (`transaksi_id`),
  ADD KEY `transaksi_detail_book_id_foreign` (`book_id`);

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
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `detail`
--
ALTER TABLE `detail`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jenis`
--
ALTER TABLE `jenis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `retur`
--
ALTER TABLE `retur`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `retur_detail`
--
ALTER TABLE `retur_detail`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `book`
--
ALTER TABLE `book`
  ADD CONSTRAINT `book_jenis_id_foreign` FOREIGN KEY (`jenis_id`) REFERENCES `jenis` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `book_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detail`
--
ALTER TABLE `detail`
  ADD CONSTRAINT `details_buku_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `book` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jenis`
--
ALTER TABLE `jenis`
  ADD CONSTRAINT `jenis_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_buku_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `book` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `keranjang_kasir_id_foreign` FOREIGN KEY (`kasir_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `retur`
--
ALTER TABLE `retur`
  ADD CONSTRAINT `retur_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `retur_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `retur_detail`
--
ALTER TABLE `retur_detail`
  ADD CONSTRAINT `retur_detail_ibfk_1` FOREIGN KEY (`retur_id`) REFERENCES `retur` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `retur_detail_ibfk_2` FOREIGN KEY (`transaksi_detail_id`) REFERENCES `transaksi_detail` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `retur_detail_ibfk_3` FOREIGN KEY (`buku_id`) REFERENCES `book` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`kasir_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD CONSTRAINT `transaksi_detail_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `book` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
