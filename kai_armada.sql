-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 03:30 PM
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
-- Database: `kai_armada`
--

-- --------------------------------------------------------

--
-- Table structure for table `gerbong`
--

CREATE TABLE `gerbong` (
  `id_gerbong` varchar(25) NOT NULL,
  `depo_gerbong` varchar(25) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `muatan` int(11) NOT NULL,
  `th_dinas` year(4) NOT NULL,
  `perawatan` date NOT NULL,
  `status` varchar(30) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gerbong`
--

INSERT INTO `gerbong` (`id_gerbong`, `depo_gerbong`, `jenis`, `muatan`, `th_dinas`, `perawatan`, `status`, `keterangan`, `gambar`) VALUES
('GB 0 25 02', 'KPT (Kertapati)', 'Gerbong Terbuka', 20, '2025', '2026-12-15', 'Aktif', 'GERBONG BARANG ANJAS KELAS', NULL),
('GD 0 92 58', 'SDT (Sidotopo)', 'Gerbong Datar', 20, '1992', '2026-12-27', 'Perawatan Pasca Kecelakaan', 'Gerbong Datar dengan permasalahan di bagian blok rem', '6b2fae60c7dda.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kereta`
--

CREATE TABLE `kereta` (
  `id_kereta` varchar(25) NOT NULL,
  `depo_kereta` varchar(25) NOT NULL,
  `penggerak` varchar(20) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `th_dinas` year(4) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `perawatan` date NOT NULL,
  `status` varchar(30) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kereta`
--

INSERT INTO `kereta` (`id_kereta`, `depo_kereta`, `penggerak`, `jenis`, `th_dinas`, `kapasitas`, `perawatan`, `status`, `keterangan`, `gambar`) VALUES
('K1 0 16 01', 'SLO (Solo Balapan)', 'Tidak Berpenggerak', 'Eksekutif Mild Steel', '2016', 50, '2026-12-31', 'Aktif', '', NULL),
('K1 0 26 01', 'CPN (Cipinang)', 'Tidak Berpenggerak', 'Eksekutif Stainless Steel New Generation', '2026', 50, '2026-07-23', 'Aktif', 'K1 NG PERTAMA PADA TAHUN 2O26', '6b2e1cd13a36b.jpg'),
('K3 0 25 22', 'BD (Bandung)', 'Tidak Berpenggerak', 'Ekonomi Stainless Steel New Generation', '2025', 72, '2026-12-31', 'Aktif', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lokomotif`
--

CREATE TABLE `lokomotif` (
  `id_loko` varchar(20) NOT NULL,
  `depo_loko` varchar(25) NOT NULL,
  `penggerak` varchar(20) NOT NULL,
  `th_dinas` year(4) NOT NULL,
  `perawatan` date NOT NULL,
  `status` varchar(30) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokomotif`
--

INSERT INTO `lokomotif` (`id_loko`, `depo_loko`, `penggerak`, `th_dinas`, `perawatan`, `status`, `gambar`, `keterangan`) VALUES
('CC 205 25 12', 'THN (Tarahan)', 'Diesel Electric', '2025', '2026-12-22', 'Aktif', '6b2f79a8b736e.jpg', 'CC 205 ANGKATAN 2027');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gerbong`
--
ALTER TABLE `gerbong`
  ADD PRIMARY KEY (`id_gerbong`);

--
-- Indexes for table `kereta`
--
ALTER TABLE `kereta`
  ADD PRIMARY KEY (`id_kereta`);

--
-- Indexes for table `lokomotif`
--
ALTER TABLE `lokomotif`
  ADD PRIMARY KEY (`id_loko`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
