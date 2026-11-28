-- phpMyAdmin SQL Dump
-- version 3.5.2.2
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2015 at 02:33 PM
-- Server version: 5.5.27
-- PHP Version: 5.4.7

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `dbbebek`
create database dbbebek;
use dbbebek;
--

-- --------------------------------------------------------

--
-- Table structure for table `analisa_hasil`
--

CREATE TABLE IF NOT EXISTS `analisa_hasil` (
  `id` int(4) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `nama` varchar(60) NOT NULL,
  `kelamin` enum('P','W') NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `pekerjaan` varchar(60) NOT NULL,
  `kd_penyakit` char(4) NOT NULL,
  `noip` varchar(60) NOT NULL,
  `tanggal` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=17 ;

-- --------------------------------------------------------

--
-- Table structure for table `gejala`
--

CREATE TABLE IF NOT EXISTS `gejala` (
  `kd_gejala` char(4) NOT NULL DEFAULT '',
  `nm_gejala` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`kd_gejala`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`kd_gejala`, `nm_gejala`) VALUES
('G001', 'Nafsu makan berkurang '),
('G002', 'Nafas sesak/ megap-megap'),
('G003', 'Nafas ngorok'),
('G004', 'Nafas cepat'),
('G005', 'Bersin-bersin'),
('G006', 'Batuk'),
('G007', 'Badan kurus'),
('G008', 'Bulu kusam dan berkerut'),
('G009', 'Diare'),
('G010', 'Produksi telur menurun'),
('G011', 'Kualitas telur jelek'),
('G012', 'Kelihatan ngantuk dan bulu berdiri'),
('G013', 'Kedinginan'),
('G014', 'Tampak lesu'),
('G015', 'Mencret kehijau-hijauan'),
('G016', 'Mencret keputih-putihan'),
('G017', 'Mencret bercampur darah'),
('G018', 'Banyak minum'),
('G019', 'Muka pucat'),
('G020', 'Nampak membiru'),
('G021', 'Sempoyongan'),
('G022', 'Jengger membengkak merah'),
('G023', 'Jengger pucat'),
('G024', 'Kaki bengkak'),
('G025', 'Kaki meradang/ lumpuh'),
('G026', 'Kaki pincang'),
('G027', 'Kelopak mata kemerahan'),
('G028', 'Keluar cairan berbusa dari mata'),
('G029', 'Keluar cairan dari mata dan hidung'),
('G030', 'Keluar nanah dari mata dan bau'),
('G031', 'Kepala bengkak'),
('G032', 'Kepala terputar'),
('G033', 'Mata berair'),
('G034', 'Pembengkakan dari sinus dan mata'),
('G035', 'Perut membesar'),
('G036', 'Sayap menggantung'),
('G037', 'Terdapat kotoran putih menempel disekitar anus'),
('G038', 'Terdapat lendir bercampur darah pada rongga mulut'),
('G039', 'Tidur paruhnya diletakan dilantai'),
('G040', 'Duduk dengan sikap membungkuk'),
('G041', 'Mati secara mendadak '),
('G042', 'as');

-- --------------------------------------------------------

--
-- Table structure for table `pakar`
--

CREATE TABLE IF NOT EXISTS `pakar` (
  `userID` varchar(50) NOT NULL DEFAULT '',
  `passID` varchar(50) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pakar`
--

INSERT INTO `pakar` (`userID`, `passID`) VALUES
('admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `penyakit`
--

CREATE TABLE IF NOT EXISTS `penyakit` (
  `kd_penyakit` char(4) NOT NULL,
  `nm_penyakit` varchar(60) NOT NULL,
  `nm_latin` varchar(60) NOT NULL,
  `definisi` text NOT NULL,
  `solusi` text NOT NULL,
  PRIMARY KEY (`kd_penyakit`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `penyakit`
--

INSERT INTO `penyakit` (`kd_penyakit`, `nm_penyakit`, `nm_latin`, `definisi`, `solusi`) VALUES
('P001', 'Berak Kapur', 'Pullorum Disease ', 'Pullorum Disease disebut juga Bacillary White Diarrhea dan yang lebih popular disebut penyakit berak kapur atau berak putih.', 'Berikan Master Coliprim dosis: 1 gr/1 ltr air selama 3-4 hari (1/2 hari) berturut-turut. setelah itu berikan Master Vit-Stress selama 3-4 hari untuk membantu proses penyembuhan'),
('P002', 'Kolera', 'Cholera', 'Penyakit Cholera merupakan penyakit bebek yang dapat menyerang secara pelan-pelan dan juga dapat menyerang secara mendadak.', 'Berikan Master Kolericid dosis: 1 gr/1 ltr air selama 3-4 hari berturut-turut. berikan Master Vit-Stress dosis: 1 gr/3 ltr air untuk membantu proses penyembuhan'),
('P003', 'Flu Burung', 'Avian Influenza', 'Penyakit Avian Influenza, disebut juga penyakit Fowl Plaque. Pertama kali terjadi di Italia sekitar tahun 1800. Selanjutnya menyebar luas sampai tahun 1930, setelah itu menjadi sporadis dan terlokalisasi terutama di timur tengah.', 'Tidak ada obat.\r\nDianjurkan untuk disingkirkan dan dimusnakan dengan cara dibakar dan bangkainya dikubur.'),
('P004', 'Tetelo', 'Newcastle Disease', 'Penyakit Newcastle Disease disebut juga Pseudovogel pest Rhaniket, Pheumoencephalitis, Tortor Furrens, dan di Indonesia popular dengan sebutan tetelo. Penyakit ini pertama kali ditemukan oleh Doyle pada tahun 1927, didaerah Newcastle on Tyne, Inggris.', 'Tidak ada obat. \r\nBerikan vitamin untuk membantu kondisi tubuh.'),
('P005', 'Tipus', 'Typhoid', 'Penyakit Typhoid dikenal sebagai penyakit tipus bebek, tergolong penyakit menular.', 'Berikan Neo Terramycin dosis: 2 sendok teh/3,8 ltr air selama 3-4 hari berturut-turut.'),
('P006', 'Berak Darah', 'Coccidosis', 'Coccidosis merupakan penyakit menular yang ganas, dikalangan para peternak bebek disebut juga penyakit berak darah. Penyakit ini ditemukan pada tahun 1674.', 'Berikan Master Coliprim dosis: 1gr/1 ltr air selama 3-4 hari (1/2 hari) berturut-turut. setelah pengobatan berikan Vitamin Master Vit-Stress dosis: 1gr/3 ltr selama 3-4 hari berturut-turut.'),
('P007', 'Gumboro', 'Gumboro Disease', 'Penyakit Gumboro, disebut juga Infectious Bursal Disease. Pertama kali ditemukan dan dilaporkan pada tahun 1975 oleh Dr. Csgrove di daerah Gumboro, Deleware, Amerika Serikat.', 'Tidak ada obat.\r\nAir gula 30-50 gr/ltr air dan ditambah Master Vit-Stress dosis: 1 gr/2 ltr air untuk meningkatkan kondisi tubuh.'),
('P008', 'Salesma Bebek', 'Infectious Coryza', 'Penyakit Infectious Coryza disebut juga Infectious Cold, Snot, Rhinitis, Roup atau yang populer disebut salesma bebek.', 'Berikan Master Cyprosyn-Plus dosis: 1 gr/1 ltr air selama 3-4 hari berturut-turut. selama pengobatan berikan vitamin Master Vit-Stress dosis: 1 gr/3 ltr air untuk membantu proses pengobatan.'),
('P009', 'Batuk Menahun ', 'Infectious Bronchitis', 'Penyakit Infectious Bronchitis pertama kali ditemukan pada tahun 1930 dan penyakit ini mulai menjadi wabah sejak tahun 1940. Pada tahun 1950 penyakit Infectious Bronchitis sudah dapat dikendalikan dengan efektif.', 'Tidak ada obat.\r\nBerikan vitamin Master Vit-Stress dosis: 1 gr/1 ltr air untuk memperbaiki kondisi tubuh'),
('P010', 'Busung Bebek', 'Lymphoid Leukosis', 'Penyakit Lymphoid Leukosis termasuk kelompok Leukosis Komplex Disease. Penyakit ini banyak menyerang bebek di Indonesia.', 'Tidak ada obat.\r\nSegera disingkirkan atau dimusnakan.'),
('P011', 'Batuk Darah', 'Infectious Laryngotracheitis', 'Penyakit Infectious Laryngotracheitis disebut juga Infectious Tracheitis. Jenis penyakit ini ditemukan pada tahun 1925, dan secara resmi diakui oleh Committee on Poultry Disease of the American Veterinary Medical Association, pada tahun 1931.', 'Tidak ada obat.\r\nBerikan vitamin Master Vit-Stress dosis: 1 gr/1 ltr air untuk membantu memperbaiki kondisi tubuh.'),
('P012', 'Mareks', 'Mareks Disease', 'Penyakit Mareks Disease pada awalnya dimasukan dalam kelompok Leukosis Complex Disease. Namun setelah ditemukan penyebabnya dan penanggulangannya, penyakit ini dipisahkan dari kelompok Leukosis Complex Disease.', 'Tidak ada obat.\r\nDianjurkan untuk disingkirkan dan dimusnakan dengan cara dibakar dan bangkainya dikubur.'),
('P013', 'Produksi Telur', 'Egg Drop Syndrome 76/EDS 76', 'Penyakit Egg Drop Syndrome, merupakan penyakit bebek yang pada tahu 1976, dilaporkan van Eck di Nederland. Dikalangan pakar kesehatan ternak, penyakit itu disebut Egg Drop Syndrome 76.', 'Tidak ada obat. \r\nBerikan vitamin untuk membantu kondisi tubuh.'),
('P014', 'Produksi Awal', 'Pullet Disease', 'Penyakit Pullet Disease disebut juga Blue Comb, Avian Monocytosis, dan Summer Disease. Penyakit ini umum menyerang bebek yang sedang mengawali produksi telurnya yang pertama.', 'Berikan TM-10 dosis: 9 gr/100 kg makanan dan TM-Poultry Formula dengan Antigerm-77 dosis: 2 st/3,8 ltr air.');

-- --------------------------------------------------------

--
-- Table structure for table `relasi`
--

CREATE TABLE IF NOT EXISTS `relasi` (
  `kd_penyakit` char(4) NOT NULL,
  `kd_gejala` char(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `relasi`
--

INSERT INTO `relasi` (`kd_penyakit`, `kd_gejala`) VALUES
('P001', 'G001'),
('P001', 'G002'),
('P001', 'G004'),
('P001', 'G007'),
('P001', 'G008'),
('P001', 'G009'),
('P001', 'G010'),
('P001', 'G013'),
('P001', 'G016'),
('P001', 'G024'),
('P001', 'G037'),
('P002', 'G001'),
('P002', 'G002'),
('P002', 'G003'),
('P002', 'G006'),
('P002', 'G008'),
('P002', 'G009'),
('P002', 'G010'),
('P002', 'G012'),
('P002', 'G014'),
('P002', 'G015'),
('P002', 'G018'),
('P002', 'G022'),
('P002', 'G025'),
('P002', 'G029'),
('P003', 'G001'),
('P003', 'G002'),
('P003', 'G003'),
('P003', 'G005'),
('P003', 'G006'),
('P003', 'G009'),
('P003', 'G010'),
('P003', 'G020'),
('P003', 'G028'),
('P003', 'G031'),
('P003', 'G041'),
('P004', 'G001'),
('P004', 'G002'),
('P004', 'G003'),
('P004', 'G005'),
('P004', 'G006'),
('P004', 'G010'),
('P004', 'G014'),
('P004', 'G015'),
('P004', 'G021'),
('P004', 'G032'),
('P005', 'G001'),
('P005', 'G007'),
('P005', 'G008'),
('P005', 'G009'),
('P005', 'G012'),
('P005', 'G014'),
('P005', 'G015'),
('P005', 'G023'),
('P006', 'G001'),
('P006', 'G007'),
('P006', 'G008'),
('P006', 'G010'),
('P006', 'G017'),
('P006', 'G019'),
('P007', 'G001'),
('P007', 'G008'),
('P007', 'G014'),
('P007', 'G016'),
('P007', 'G039'),
('P007', 'G040'),
('P008', 'G001'),
('P008', 'G005'),
('P008', 'G009'),
('P008', 'G010'),
('P008', 'G027'),
('P008', 'G030'),
('P008', 'G034'),
('P009', 'G001'),
('P009', 'G003'),
('P009', 'G005'),
('P009', 'G006'),
('P009', 'G009'),
('P009', 'G010'),
('P009', 'G012'),
('P009', 'G013'),
('P009', 'G014'),
('P009', 'G020'),
('P010', 'G001'),
('P010', 'G002'),
('P010', 'G007'),
('P010', 'G008'),
('P010', 'G023'),
('P010', 'G035'),
('P011', 'G002'),
('P011', 'G003'),
('P011', 'G005'),
('P011', 'G006'),
('P011', 'G033'),
('P011', 'G038'),
('P012', 'G001'),
('P012', 'G004'),
('P012', 'G007'),
('P012', 'G019'),
('P012', 'G021'),
('P012', 'G026'),
('P012', 'G036'),
('P013', 'G004'),
('P013', 'G010'),
('P013', 'G011'),
('P013', 'G015'),
('P014', 'G009'),
('P014', 'G010'),
('P014', 'G016'),
('P014', 'G022');

-- --------------------------------------------------------

--
-- Table structure for table `tmp_analisa`
--

CREATE TABLE IF NOT EXISTS `tmp_analisa` (
  `noip` varchar(60) NOT NULL DEFAULT '',
  `kd_penyakit` char(4) NOT NULL DEFAULT '',
  `kd_gejala` char(4) NOT NULL DEFAULT '',
  `status` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tmp_analisa`
--

INSERT INTO `tmp_analisa` (`noip`, `kd_penyakit`, `kd_gejala`, `status`) VALUES
('::1', 'P009', 'G001', 'N'),
('::1', 'P009', 'G003', 'N'),
('::1', 'P009', 'G005', 'N'),
('::1', 'P009', 'G006', 'N'),
('::1', 'P009', 'G009', 'N'),
('::1', 'P009', 'G010', 'N'),
('::1', 'P009', 'G012', 'N'),
('::1', 'P009', 'G013', 'N'),
('::1', 'P009', 'G014', 'N'),
('::1', 'P009', 'G020', 'N');

-- --------------------------------------------------------

--
-- Table structure for table `tmp_gejala`
--

CREATE TABLE IF NOT EXISTS `tmp_gejala` (
  `kd_gejala` char(4) NOT NULL,
  `noip` varchar(60) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tmp_gejala`
--

INSERT INTO `tmp_gejala` (`kd_gejala`, `noip`) VALUES
('G003', '::1'),
('G001', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `tmp_pasien`
--

CREATE TABLE IF NOT EXISTS `tmp_pasien` (
  `id` int(4) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `nama` varchar(60) NOT NULL,
  `kelamin` enum('P','W') NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `pekerjaan` varchar(60) NOT NULL,
  `noip` varchar(60) NOT NULL,
  `tanggal` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=18 ;

--
-- Dumping data for table `tmp_pasien`
--

INSERT INTO `tmp_pasien` (`id`, `nama`, `kelamin`, `alamat`, `pekerjaan`, `noip`, `tanggal`) VALUES
(0017, 'da', 'P', 'bandung', 'petani', '::1', '2015-10-13 19:21:23');

-- --------------------------------------------------------

--
-- Table structure for table `tmp_penyakit`
--

CREATE TABLE IF NOT EXISTS `tmp_penyakit` (
  `kd_penyakit` char(4) NOT NULL,
  `noip` varchar(60) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tmp_penyakit`
--

INSERT INTO `tmp_penyakit` (`kd_penyakit`, `noip`) VALUES
('P009', '::1');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
