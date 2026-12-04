-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 07:12 AM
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
-- Database: `inventaris`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `aksi` varchar(50) NOT NULL,
  `detail` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `aksi`, `detail`, `created_at`) VALUES
(1, 3, 'login', NULL, '2026-12-04 03:54:15'),
(2, 3, 'ajukan pinjam barang 1', NULL, '2026-12-04 03:55:29'),
(3, 3, 'logout', NULL, '2026-12-04 03:55:40'),
(4, 1, 'login', NULL, '2026-12-04 03:55:53'),
(5, 1, 'setujui pinjaman 1', NULL, '2026-12-04 03:56:08'),
(6, 1, 'logout', NULL, '2026-12-04 03:56:17'),
(7, 3, 'login', NULL, '2026-12-04 03:56:27'),
(8, 3, 'logout', NULL, '2026-12-04 03:58:03'),
(9, 1, 'login', NULL, '2026-12-04 03:58:10'),
(10, 1, 'pengembalian pinjaman 1', NULL, '2026-12-04 03:58:21'),
(11, 1, 'edit barang 3', NULL, '2026-12-04 03:58:47'),
(12, 3, 'login', NULL, '2026-12-04 04:03:35'),
(13, 3, 'logout', NULL, '2026-12-04 04:03:44'),
(14, 1, 'login', NULL, '2026-12-04 04:03:49'),
(15, 1, 'perbaikan barang', 'KOM-003 - PC Desktop HP diubah dari rusak menjadi tersedia', '2026-12-04 04:04:04'),
(16, 1, 'logout', NULL, '2026-12-04 04:04:54'),
(17, 2, 'login', NULL, '2026-12-04 04:04:59'),
(18, 2, 'logout', NULL, '2026-12-04 04:05:04'),
(19, 1, 'login', NULL, '2026-12-04 04:05:09'),
(20, 1, 'logout', NULL, '2026-12-04 04:05:16'),
(21, 1, 'login', NULL, '2026-12-04 04:19:22'),
(22, 1, 'logout', NULL, '2026-12-04 04:19:24'),
(23, 3, 'login', NULL, '2026-12-04 04:19:30'),
(24, 3, 'logout', NULL, '2026-12-04 04:19:32'),
(25, 2, 'login', NULL, '2026-12-04 04:19:38'),
(26, 2, 'logout', NULL, '2026-12-04 04:19:40'),
(27, 1, 'login', NULL, '2026-12-04 05:30:57'),
(28, 1, 'logout', NULL, '2026-12-04 05:31:00'),
(29, 3, 'login', NULL, '2026-12-04 05:38:43'),
(30, 3, 'ajukan pinjam barang 1', NULL, '2026-12-04 05:39:11'),
(31, 3, 'logout', NULL, '2026-12-04 05:39:22'),
(32, 1, 'login', NULL, '2026-12-04 05:39:27'),
(33, 1, 'setujui pinjaman 2', NULL, '2026-12-04 05:39:51'),
(34, 1, 'logout', NULL, '2026-12-04 05:39:54'),
(35, 3, 'login', NULL, '2026-12-04 05:40:03'),
(36, 3, 'logout', NULL, '2026-12-04 05:40:09'),
(37, 1, 'login', NULL, '2026-12-04 05:40:21'),
(38, 1, 'pengembalian pinjaman 2', NULL, '2026-12-04 05:40:31'),
(39, 1, 'tambah barang Komputer Acer', NULL, '2026-12-04 05:41:22'),
(40, 1, 'hapus barang 21', NULL, '2026-12-04 05:42:23'),
(41, 1, 'login', NULL, '2026-12-04 05:43:51'),
(42, 1, 'login', NULL, '2026-12-04 05:46:40'),
(43, 1, 'edit barang 1', NULL, '2026-12-04 05:47:46');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `status` enum('tersedia','dipinjam','rusak') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `kode`, `nama`, `kategori`, `status`, `created_at`) VALUES
(1, 'KOM-001', 'Laptop Lenovo', 'Komputer', 'rusak', '2026-12-04 03:17:48'),
(2, 'KOM-002', 'Laptop Lenovo', 'Komputer', 'tersedia', '2026-12-04 03:17:48'),
(4, 'PRO-001', 'Proyektor Epson', 'Elektronik', 'tersedia', '2026-12-04 03:17:48'),
(5, 'PRO-002', 'Proyektor BenQ', 'Elektronik', 'tersedia', '2026-12-04 03:17:48'),
(6, 'MEJ-001', 'Meja Rapat', 'Furnitur', 'tersedia', '2026-12-04 03:17:48'),
(7, 'MEJ-002', 'Meja Kerja Staf', 'Furnitur', 'tersedia', '2026-12-04 03:17:48'),
(8, 'PRN-001', 'Printer Canon', 'Elektronik', 'tersedia', '2026-12-04 03:17:48'),
(9, 'KAM-001', 'Kamera Canon', 'Elektronik', 'tersedia', '2026-12-04 03:17:48'),
(10, 'KUR-001', 'Kursi Gaming', 'Furnitur', 'tersedia', '2026-12-04 03:17:48'),
(11, 'KOM-003', 'PC Desktop HP', 'Komputer', 'tersedia', '2026-12-04 04:00:16');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(10) UNSIGNED NOT NULL,
  `item_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `tgl_request` datetime NOT NULL DEFAULT current_timestamp(),
  `tgl_kembali_rencana` date NOT NULL,
  `status` enum('menunggu','disetujui','ditolak','dikembalikan') NOT NULL DEFAULT 'menunggu',
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `tgl_disetujui` datetime DEFAULT NULL,
  `tgl_dikembalikan` datetime DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `item_id`, `user_id`, `tgl_request`, `tgl_kembali_rencana`, `status`, `approved_by`, `tgl_disetujui`, `tgl_dikembalikan`, `catatan`) VALUES
(1, 1, 3, '2026-12-04 10:55:29', '2026-12-12', 'dikembalikan', 1, '2026-12-04 10:56:08', '2026-12-04 10:58:21', NULL),
(2, 1, 3, '2026-12-04 12:39:11', '2026-12-12', 'dikembalikan', 1, '2026-12-04 12:39:51', '2026-12-04 12:40:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('staff','petugas','admin') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `nama`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$12$sGN/Jjr5MLyR6AegMCfgKOWqQvw9c9T/hbHlZyiMonrHKnP3sw3TW', 'Administrator', 'admin', '2026-12-04 03:52:00'),
(2, 'petugas', '$2y$12$TMGGJfhNHENFk/he.3EmcefyR7L3Nkyza0lPRG0AOMW/wUvMn.teC', 'Petugas Inventaris', 'petugas', '2026-12-04 03:52:01'),
(3, 'staf', '$2y$12$UNluGLBomf8mnZFky57pduSUsDYTeAFZ.VDwxotcdLVH3LnvPzfGi', 'Staf', 'staff', '2026-12-04 03:52:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_logs_created` (`created_at`),
  ADD KEY `fk_logs_user` (`user_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`),
  ADD KEY `idx_items_nama` (`nama`),
  ADD KEY `idx_items_status` (`status`),
  ADD KEY `idx_items_kategori` (`kategori`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_loans_approver` (`approved_by`),
  ADD KEY `idx_loans_status` (`status`),
  ADD KEY `idx_loans_item` (`item_id`),
  ADD KEY `idx_loans_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loans_approver` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_loans_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `fk_loans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
