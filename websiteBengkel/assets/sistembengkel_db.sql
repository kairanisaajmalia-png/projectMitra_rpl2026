-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 29, 2026 at 03:10 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistembengkel_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int NOT NULL,
  `id_kategori` int NOT NULL,
  `id_merek` int NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `harga` int DEFAULT '0',
  `stok` int DEFAULT '0',
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `id_kategori`, `id_merek`, `nama_produk`, `harga`, `stok`, `gambar`) VALUES
(1, 1, 1, 'MOTUL 300V ROAD RACING 5W40', 475000, 9, NULL),
(2, 1, 1, 'MOTUL 300V OFF ROAD RACING 15W60', 390000, 5, NULL),
(3, 1, 1, 'MOTUL 300V ROAD RACING 10W30', 375000, 9, NULL),
(7, 1, 2, 'Yamalube Sport Motor Oil', 78000, 5, NULL),
(8, 1, 2, 'Yamalube Super Matic Oil', 94000, 4, NULL),
(9, 1, 2, 'Yamalube Power Matic Motor Oil', 67000, 3, NULL),
(10, 1, 2, 'Yamalube Matic Motor Oil', 62000, 5, NULL),
(11, 1, 3, 'Shell Advance AX7 10W-40 0.8L', 73793, 2, NULL),
(12, 1, 3, 'Shell Advance AX5 15W-40 0.8L', 60473, 1, NULL),
(15, 1, 4, 'Castrol POWER1 Matic 10W-40 0.8L', 95500, 7, NULL),
(16, 1, 4, 'Castrol POWER1 Matic 10W-30 0.8L', 57900, 4, NULL),
(17, 1, 4, 'Castrol POWER1 Cruise 4T 15W-50 1L', 109779, 3, NULL),
(18, 2, 5, 'Michelin City Extra 70/90-14', 307000, 7, NULL),
(20, 2, 5, 'Michelin City Grip 2 90/90-12', 507000, 3, NULL),
(23, 2, 6, 'IRC Exato NR88 100/80-14 Tubeless', 259920, 5, NULL),
(24, 2, 6, 'IRC Enviro NR91 70/90-17 Tubeless', 186200, 6, NULL),
(26, 2, 7, 'FDR Facio 80/90-14 TL', 276000, 10, NULL),
(27, 2, 7, 'FDR Flemmo 90/90-14 TL', 311000, 8, NULL),
(28, 2, 7, 'FDR Genzi Pro 80/80-14 TL', 256000, 0, NULL),
(29, 2, 7, 'FDR City Go 100/90-12 TL', 300000, 2, NULL),
(30, 2, 8, 'Pirelli Angel City 70/90-17', 295000, 0, NULL),
(31, 2, 8, 'Pirelli Diablo Rosso Sport 90/80-14', 433415, 0, NULL),
(32, 2, 8, 'Pirelli Angel Scooter 120/70-14', 633165, 0, NULL),
(34, 3, 9, 'Yuasa YTZ5-S', 259000, 0, NULL),
(35, 3, 9, 'Yuasa YTZ6-V', 328000, 0, NULL),
(36, 3, 9, 'Yuasa YB5L-B-(BA)', 269900, 0, NULL),
(37, 3, 9, 'Yuasa 12N10-3B', 350000, 0, NULL),
(38, 3, 10, 'GS Astra MF GTZ-4V', 254000, 1, NULL),
(39, 3, 10, 'GS Astra MF GTZ-5S', 261000, 2, NULL),
(40, 3, 10, 'GS Astra MF GTZ-6V', 314000, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `id_barang` int NOT NULL,
  `harga` int NOT NULL,
  `jumlah` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_barang`, `harga`, `jumlah`) VALUES
(1, 1, 2, 390000, 1),
(2, 2, 16, 57900, 1),
(3, 2, 15, 95500, 1),
(4, 2, 17, 109779, 1),
(5, 3, 12, 60473, 2),
(6, 3, 11, 73793, 1),
(7, 4, 10, 62000, 1),
(8, 4, 9, 67000, 1),
(9, 4, 7, 78000, 1),
(10, 4, 8, 94000, 1),
(11, 5, 12, 60473, 1),
(12, 5, 2, 390000, 1),
(13, 5, 9, 67000, 1),
(14, 6, 3, 375000, 1),
(15, 6, 2, 390000, 1),
(16, 6, 1, 475000, 1);

-- --------------------------------------------------------

--
-- Table structure for table `informasi_bengkel`
--

CREATE TABLE `informasi_bengkel` (
  `id_info` int NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `jam_operasional` varchar(100) NOT NULL,
  `layanan` text NOT NULL,
  `kontak` varchar(20) NOT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `peta` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `informasi_bengkel`
--

INSERT INTO `informasi_bengkel` (`id_info`, `alamat`, `jam_operasional`, `layanan`, `kontak`, `dibuat_pada`, `peta`, `foto`) VALUES
(1, 'Sei Bangek, Balai Gadang, Zio Motor, Kec.Koto Tangah, Kota Padang, Sumatera Barat', 'Senin-Minggu 06.00-17.15', 'Servis, Tambal Ban, Ganti Oli, Tubeless Dalam & Luar, Ganti Kampas Rem', '081365284052', NULL, '-0.8296144932889932, 100.35281087748116', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Oli dan Pelumas'),
(2, 'Ban'),
(3, 'Aki');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_user` int NOT NULL,
  `id_barang` int NOT NULL,
  `jumlah` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `keranjang`
--

INSERT INTO `keranjang` (`id_user`, `id_barang`, `jumlah`) VALUES
(6, 1, 1),
(6, 2, 1),
(6, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `merek`
--

CREATE TABLE `merek` (
  `id_merek` int NOT NULL,
  `id_kategori` int NOT NULL,
  `nama_merek` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `merek`
--

INSERT INTO `merek` (`id_merek`, `id_kategori`, `nama_merek`) VALUES
(1, 1, 'Motul'),
(2, 1, 'Yamalube'),
(3, 1, 'Shell'),
(4, 1, 'Castrol'),
(5, 2, 'Michelin'),
(6, 2, 'IRC'),
(7, 2, 'FDR'),
(8, 2, 'Pirelli'),
(9, 3, 'Yuasa'),
(10, 3, 'GS Astra');

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `id_metode` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nomor` varchar(30) NOT NULL,
  `atas_nama` varchar(100) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `metode_pembayaran`
--

INSERT INTO `metode_pembayaran` (`id_metode`, `nama`, `nomor`, `atas_nama`, `aktif`) VALUES
(1, 'SeaBank', '901061202200', 'Reza Luna', 1),
(2, 'GoPay', '081365284052', 'Reza Luna', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `layanan` varchar(50) NOT NULL,
  `metode` varchar(50) NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `catatan` varchar(255) NOT NULL DEFAULT '',
  `total` bigint NOT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `nama`, `no_hp`, `layanan`, `metode`, `bukti_pembayaran`, `catatan`, `total`, `dibuat_pada`) VALUES
(1, 'Andi Pratama', '083180700312', '', 'Bayar di bengkel', NULL, '', 390000, '2026-12-21 13:41:17'),
(2, 'Ayunda', '088279244401', 'Full Service', 'Bayar di bengkel', NULL, '', 263179, '2026-12-21 14:17:05'),
(3, 'Agung', '088279244405', 'Self Service', 'Transfer bank', NULL, '', 194739, '2026-12-21 14:18:47'),
(4, 'kairanisa ajmalia', '082345568664', 'Full Service', 'Bayar di bengkel', NULL, '', 301000, '2026-12-21 14:44:31'),
(5, 'Sari', '081234568765', 'Self Service', 'Bayar di bengkel', NULL, '', 517473, '2026-12-21 14:58:40'),
(6, 'aiueo', '088279244401', 'Self Service', 'Bayar di bengkel', NULL, 'blablabla', 1240000, '2026-12-23 06:44:49');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('admin','owner','pelanggan') NOT NULL DEFAULT 'pelanggan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama`, `role`) VALUES
(3, 'admin', '$2y$10$Au8ob50fILT3qOzwYT8uxuThzw2Z37KOETx4K.HtDir4EjRFOzYIG', 'Admin New', 'admin'),
(4, 'owner', 'OWNERZIOMOTOR\r\n', 'Owner ZIO MOTOR', 'owner'),
(6, 'P02_Ayunda', '$2y$10$Eyfcx1yRj95wc7qRy8BVJu3HOaG32LftPQ7REY7ktLsaHc9X20r2y', 'Ayunda', 'pelanggan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `id_merek` (`id_merek`),
  ADD KEY `fk_barang_kategori` (`id_kategori`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `informasi_bengkel`
--
ALTER TABLE `informasi_bengkel`
  ADD PRIMARY KEY (`id_info`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_user`,`id_barang`);

--
-- Indexes for table `merek`
--
ALTER TABLE `merek`
  ADD PRIMARY KEY (`id_merek`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`id_metode`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `informasi_bengkel`
--
ALTER TABLE `informasi_bengkel`
  MODIFY `id_info` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `merek`
--
ALTER TABLE `merek`
  MODIFY `id_merek` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  MODIFY `id_metode` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`id_merek`) REFERENCES `merek` (`id_merek`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;

--
-- Constraints for table `merek`
--
ALTER TABLE `merek`
  ADD CONSTRAINT `merek_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
