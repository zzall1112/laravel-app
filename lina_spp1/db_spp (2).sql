-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 14, 2026 at 06:30 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_spp`
--

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int NOT NULL,
  `nama_kelas` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `kompetensi_keahlian` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `kompetensi_keahlian`) VALUES
(1, 'X RPL 1', 'Rekayasa Perangkat Lunak'),
(2, 'XI TKJ 1', 'Teknik Komputer dan Jaringan');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_petugas` int NOT NULL,
  `id_siswa` int NOT NULL,
  `tgl_bayar` date NOT NULL,
  `bulan_dibayar` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `tahun_dibayar` year NOT NULL,
  `id_spp` int NOT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL,
  `status` enum('lunas','belum lunas') COLLATE utf8mb4_general_ci DEFAULT 'belum lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_petugas`, `id_siswa`, `tgl_bayar`, `bulan_dibayar`, `tahun_dibayar`, `id_spp`, `jumlah_bayar`, `status`) VALUES
(25, 1, 4, '2025-10-13', 'Januari', 2024, 1, '0.00', 'belum lunas'),
(37, 2, 2, '2026-04-16', 'Januari', 2026, 2, '175000.00', 'lunas'),
(38, 2, 2, '2026-04-16', 'Februari', 2026, 2, '150000.00', 'belum lunas'),
(42, 1, 8, '2026-04-14', 'Januari', 2024, 1, '0.00', 'belum lunas'),
(43, 1, 6, '2026-04-14', 'Februari', 2024, 1, '150000.00', 'lunas'),
(46, 1, 6, '2026-04-14', 'April', 2024, 1, '150000.00', 'lunas'),
(47, 1, 6, '2026-04-14', 'September', 2024, 1, '150000.00', 'lunas'),
(48, 1, 6, '2026-04-14', 'Juni', 2024, 1, '150000.00', 'lunas'),
(49, 2, 6, '2026-04-14', 'Januari', 2026, 1, '150000.00', 'lunas'),
(50, 1, 6, '2026-04-14', 'Agustus', 2024, 1, '50000.00', 'belum lunas'),
(51, 2, 6, '2026-04-14', 'Desember', 2026, 1, '50000.00', 'belum lunas'),
(52, 2, 8, '2026-04-14', 'Desember', 2026, 1, '50000.00', 'belum lunas'),
(53, 2, 8, '2026-04-14', 'November', 2026, 1, '50000.00', 'belum lunas'),
(54, 2, 8, '2026-04-14', 'September', 2026, 1, '50000.00', 'belum lunas'),
(55, 2, 8, '2026-04-14', 'Oktober', 2026, 1, '50000.00', 'belum lunas'),
(56, 2, 6, '2026-04-14', 'Januari', 2026, 1, '50.00', 'belum lunas'),
(57, 2, 2, '2026-04-14', 'Agustus', 2026, 2, '50000.00', 'lunas'),
(58, 1, 9, '2026-04-14', 'Januari', 2024, 1, '150000.00', 'lunas'),
(59, 1, 9, '2026-04-14', 'Februari', 2024, 1, '150000.00', 'lunas'),
(60, 1, 9, '2026-04-14', 'Maret', 2024, 1, '50000.00', 'belum lunas'),
(61, 2, 9, '2026-04-15', 'Maret', 2026, 1, '100000.00', 'lunas'),
(62, 1, 9, '2026-04-14', 'April', 2024, 1, '150000.00', 'lunas');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id_petugas` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_petugas` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `level` enum('administrator','petugas') COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id_petugas`, `username`, `password`, `nama_petugas`, `level`) VALUES
(1, 'admin', 'admin123', 'Administrator', 'administrator'),
(2, 'petugas1', 'petugas123', 'Petugas Pembayaran', 'petugas'),
(3, 'away', '6666', 'asdaq', 'administrator');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int NOT NULL,
  `nisn` char(10) COLLATE utf8mb4_general_ci NOT NULL,
  `nis` char(8) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `id_kelas` int NOT NULL,
  `alamat` text COLLATE utf8mb4_general_ci,
  `no_telp` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_spp` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nisn`, `nis`, `nama`, `id_kelas`, `alamat`, `no_telp`, `id_spp`, `username`, `password`) VALUES
(2, '1234567891', '101002', 'Budi Santoso', 2, 'Bandung', '0822334455', 2, 'budi', '12345'),
(4, '1234', '123', 'asdasd', 1, 'adaw', '0822334455', 1, 'away', '6666'),
(6, '123', '321', 'lina', 1, 'karapyak', '083737', 1, 'lina', 'lina123'),
(7, '123', '123', 'piras', 1, 'shsggsg', '08837377', 1, 'piras', 'piras123'),
(8, '456', '6454', 'apw', 2, 'burujul', '0800', 1, 'apw', '111'),
(9, '1234', '1234', 'zaki', 1, 'karapyak', '082628262', 1, 'zaki', 'zaki123');

-- --------------------------------------------------------

--
-- Table structure for table `spp`
--

CREATE TABLE `spp` (
  `id_spp` int NOT NULL,
  `tahun` year NOT NULL,
  `nominal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `spp`
--

INSERT INTO `spp` (`id_spp`, `tahun`, `nominal`) VALUES
(1, 2024, '150000.00'),
(2, 2025, '175000.00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_pembayaran_petugas` (`id_petugas`),
  ADD KEY `fk_pembayaran_siswa` (`id_siswa`),
  ADD KEY `fk_pembayaran_spp` (`id_spp`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD KEY `fk_siswa_kelas` (`id_kelas`),
  ADD KEY `fk_siswa_spp` (`id_spp`);

--
-- Indexes for table `spp`
--
ALTER TABLE `spp`
  ADD PRIMARY KEY (`id_spp`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id_petugas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `spp`
--
ALTER TABLE `spp`
  MODIFY `id_spp` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_petugas` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_petugas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_spp` FOREIGN KEY (`id_spp`) REFERENCES `spp` (`id_spp`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_siswa_spp` FOREIGN KEY (`id_spp`) REFERENCES `spp` (`id_spp`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
