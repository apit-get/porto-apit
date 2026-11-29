-- phpMyAdmin SQL Dump
-- version 4.3.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2015 at 08:04 AM
-- Server version: 5.6.24
-- PHP Version: 5.5.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

create database rentalconsole;
use rentalconsole;
--
-- Database: `rentalconsole`
--

-- --------------------------------------------------------

--
-- Table structure for table `console`
--

CREATE TABLE IF NOT EXISTS `console` (
  `no_console` int(5) NOT NULL,
  `nama_console` varchar(50) NOT NULL,
  `merk_console` varchar(50) DEFAULT NULL,
  `ket_console` varchar(100) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2007 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `console`
--

INSERT INTO `console` (`no_console`, `nama_console`, `merk_console`, `ket_console`) VALUES
(2001, 'Zumba', 'Sony Playstation 3', 'dengan kabel '),
(2002, 'Warewolf', 'Sony Playstaton 3', 'dengan wireless'),
(2003, 'Lion', 'Sony Playstation 3', 'dengan kabel'),
(2005, 'Chiko', 'Sony PSP', ' dengan 3 cd game'),
(2006, 'Portex', 'Microsoft Xbox One', 'Bluetooth joystick ');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `no_pelanggan` int(6) NOT NULL,
  `nama_pelanggan` varchar(60) NOT NULL,
  `kontak_pelanggan` varchar(30) NOT NULL,
  `alamat_pelanggan` varchar(120) NOT NULL,
  `ket_pelanggan` varchar(130) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3004 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`no_pelanggan`, `nama_pelanggan`, `kontak_pelanggan`, `alamat_pelanggan`, `ket_pelanggan`) VALUES
(3001, 'Acep Firdaus', '087708612347', 'Jl Tangkil Desa Sukadana Kec Sadananya Ciamis 46262', ''),
(3002, 'Jajang Sumantri', '083880900700', 'Dsn Rancapetir Ds Karanggedang Kec Ciamis Ciamis', NULL),
(3003, 'Aziz Maulana', '088900700600', 'Jl Lingkar Selatan Ds Pawindan Ciamis', 'masih memiliki hutang');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE IF NOT EXISTS `petugas` (
  `id_petugas` int(6) NOT NULL,
  `nama_petugas` varchar(100) NOT NULL,
  `user_petugas` varchar(40) NOT NULL,
  `pass_petugas` varchar(40) NOT NULL,
  `kontak_petugas` varchar(30) NOT NULL,
  `alamat_petugas` varchar(120) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=1004 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id_petugas`, `nama_petugas`, `user_petugas`, `pass_petugas`, `kontak_petugas`, `alamat_petugas`) VALUES
(1001, 'Ceng Afit Afrizal', 'admin', 'admin', '085221806740', 'Jl Nagrak Desa Sukasenang Kec Sindangkasih Ciamis 46268'),
(1003, 'Hadrian Hartanto', 'hadrian', 'hadri', '089800700600', 'Jalan Kujang Cikoneng Ciamis 46261');

-- --------------------------------------------------------

--
-- Table structure for table `rental`
--

CREATE TABLE IF NOT EXISTS `rental` (
  `no_rental` int(5) NOT NULL,
  `tgl_pinjam` varchar(80) NOT NULL,
  `tgl_kembali` varchar(80) NOT NULL,
  `no_console` int(5) NOT NULL,
  `no_pelanggan` int(6) NOT NULL,
  `ket_rental` varchar(120) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rental`
--

INSERT INTO `rental` (`no_rental`, `tgl_pinjam`, `tgl_kembali`, `no_console`, `no_pelanggan`, `ket_rental`) VALUES
(1, '2015-06-15', '2015-06-16', 2003, 3002, 'pukul 2:52 PM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `console`
--
ALTER TABLE `console`
  ADD PRIMARY KEY (`no_console`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`no_pelanggan`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- Indexes for table `rental`
--
ALTER TABLE `rental`
  ADD PRIMARY KEY (`no_rental`), ADD KEY `no_console` (`no_console`), ADD KEY `no_pelanggan` (`no_pelanggan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `console`
--
ALTER TABLE `console`
  MODIFY `no_console` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2007;
--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `no_pelanggan` int(6) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3004;
--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id_petugas` int(6) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=1004;
--
-- AUTO_INCREMENT for table `rental`
--
ALTER TABLE `rental`
  MODIFY `no_rental` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `rental`
--
ALTER TABLE `rental`
ADD CONSTRAINT `rental_ibfk_1` FOREIGN KEY (`no_console`) REFERENCES `console` (`no_console`),
ADD CONSTRAINT `rental_ibfk_2` FOREIGN KEY (`no_pelanggan`) REFERENCES `pelanggan` (`no_pelanggan`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
