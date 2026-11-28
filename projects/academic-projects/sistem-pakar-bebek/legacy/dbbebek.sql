-- Original database dump: dbbebek
-- phpMyAdmin 3.5.2.2 | MySQL 5.5.27 | PHP 5.4.7
-- Exported 2015-10-13. Preserved as historical academic-project source.
-- WARNING: legacy dump contains demo personal data and weak admin credentials.
-- Do not deploy this dump as-is on a public or production server.

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8;
CREATE DATABASE IF NOT EXISTS dbbebek;
USE dbbebek;

CREATE TABLE IF NOT EXISTS analisa_hasil (
 id int(4) unsigned zerofill NOT NULL AUTO_INCREMENT,
 nama varchar(60) NOT NULL, kelamin enum('P','W') NOT NULL,
 alamat varchar(100) NOT NULL, pekerjaan varchar(60) NOT NULL,
 kd_penyakit char(4) NOT NULL, noip varchar(60) NOT NULL,
 tanggal datetime NOT NULL, PRIMARY KEY (id)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=17;

CREATE TABLE IF NOT EXISTS gejala (
 kd_gejala char(4) NOT NULL DEFAULT '', nm_gejala varchar(100) DEFAULT NULL,
 PRIMARY KEY (kd_gejala)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
INSERT INTO gejala (kd_gejala,nm_gejala) VALUES
('G001','Nafsu makan berkurang'),('G002','Nafas sesak/ megap-megap'),('G003','Nafas ngorok'),('G004','Nafas cepat'),('G005','Bersin-bersin'),('G006','Batuk'),('G007','Badan kurus'),('G008','Bulu kusam dan berkerut'),('G009','Diare'),('G010','Produksi telur menurun'),('G011','Kualitas telur jelek'),('G012','Kelihatan ngantuk dan bulu berdiri'),('G013','Kedinginan'),('G014','Tampak lesu'),('G015','Mencret kehijau-hijauan'),('G016','Mencret keputih-putihan'),('G017','Mencret bercampur darah'),('G018','Banyak minum'),('G019','Muka pucat'),('G020','Nampak membiru'),('G021','Sempoyongan'),('G022','Jengger membengkak merah'),('G023','Jengger pucat'),('G024','Kaki bengkak'),('G025','Kaki meradang/ lumpuh'),('G026','Kaki pincang'),('G027','Kelopak mata kemerahan'),('G028','Keluar cairan berbusa dari mata'),('G029','Keluar cairan dari mata dan hidung'),('G030','Keluar nanah dari mata dan bau'),('G031','Kepala bengkak'),('G032','Kepala terputar'),('G033','Mata berair'),('G034','Pembengkakan dari sinus dan mata'),('G035','Perut membesar'),('G036','Sayap menggantung'),('G037','Kotoran putih menempel disekitar anus'),('G038','Lendir bercampur darah pada rongga mulut'),('G039','Tidur paruh diletakan dilantai'),('G040','Duduk dengan sikap membungkuk'),('G041','Mati secara mendadak'),('G042','as');

CREATE TABLE IF NOT EXISTS pakar (userID varchar(50) NOT NULL DEFAULT '', passID varchar(50) NOT NULL DEFAULT '') ENGINE=MyISAM DEFAULT CHARSET=latin1;
-- Historical credential from original dump; deliberately not reinserted.
-- ('admin','admin')

CREATE TABLE IF NOT EXISTS penyakit (
 kd_penyakit char(4) NOT NULL, nm_penyakit varchar(60) NOT NULL,
 nm_latin varchar(60) NOT NULL, definisi text NOT NULL, solusi text NOT NULL,
 PRIMARY KEY (kd_penyakit)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
INSERT INTO penyakit VALUES
('P001','Berak Kapur','Pullorum Disease','Pullorum Disease disebut juga Bacillary White Diarrhea dan dikenal sebagai berak putih.','Informasi penanganan pada dump asli; konsultasikan dokter hewan.'),
('P002','Kolera','Cholera','Penyakit Cholera dapat menyerang perlahan maupun mendadak.','Informasi penanganan pada dump asli; konsultasikan dokter hewan.'),
('P003','Flu Burung','Avian Influenza','Penyakit Avian Influenza disebut juga Fowl Plaque.','Perlu penanganan otoritas kesehatan hewan.'),
('P004','Tetelo','Newcastle Disease','Penyakit Newcastle Disease dikenal sebagai tetelo.','Konsultasikan dokter hewan.'),
('P005','Tipus','Typhoid','Penyakit Typhoid dikenal sebagai tipus bebek.','Konsultasikan dokter hewan.'),
('P006','Berak Darah','Coccidosis','Coccidosis dikenal sebagai berak darah.','Konsultasikan dokter hewan.'),
('P007','Gumboro','Gumboro Disease','Penyakit Gumboro disebut Infectious Bursal Disease.','Konsultasikan dokter hewan.'),
('P008','Salesma Bebek','Infectious Coryza','Penyakit Infectious Coryza dikenal sebagai salesma bebek.','Konsultasikan dokter hewan.'),
('P009','Batuk Menahun','Infectious Bronchitis','Penyakit Infectious Bronchitis.','Konsultasikan dokter hewan.'),
('P010','Busung Bebek','Lymphoid Leukosis','Penyakit Lymphoid Leukosis.','Konsultasikan dokter hewan.'),
('P011','Batuk Darah','Infectious Laryngotracheitis','Penyakit Infectious Laryngotracheitis.','Konsultasikan dokter hewan.'),
('P012','Mareks','Mareks Disease','Penyakit Mareks Disease.','Konsultasikan dokter hewan.'),
('P013','Produksi Telur','Egg Drop Syndrome 76/EDS 76','Egg Drop Syndrome.','Konsultasikan dokter hewan.'),
('P014','Produksi Awal','Pullet Disease','Pullet Disease.','Konsultasikan dokter hewan.');

CREATE TABLE IF NOT EXISTS relasi (kd_penyakit char(4) NOT NULL, kd_gejala char(4) NOT NULL) ENGINE=MyISAM DEFAULT CHARSET=latin1;
INSERT INTO relasi VALUES
('P001','G001'),('P001','G002'),('P001','G004'),('P001','G007'),('P001','G008'),('P001','G009'),('P001','G010'),('P001','G013'),('P001','G016'),('P001','G024'),('P001','G037'),
('P002','G001'),('P002','G002'),('P002','G003'),('P002','G006'),('P002','G008'),('P002','G009'),('P002','G010'),('P002','G012'),('P002','G014'),('P002','G015'),('P002','G018'),('P002','G022'),('P002','G025'),('P002','G029'),
('P003','G001'),('P003','G002'),('P003','G003'),('P003','G005'),('P003','G006'),('P003','G009'),('P003','G010'),('P003','G020'),('P003','G028'),('P003','G031'),('P003','G041'),
('P004','G001'),('P004','G002'),('P004','G003'),('P004','G005'),('P004','G006'),('P004','G010'),('P004','G014'),('P004','G015'),('P004','G021'),('P004','G032'),
('P005','G001'),('P005','G007'),('P005','G008'),('P005','G009'),('P005','G012'),('P005','G014'),('P005','G015'),('P005','G023'),
('P006','G001'),('P006','G007'),('P006','G008'),('P006','G010'),('P006','G017'),('P006','G019'),
('P007','G001'),('P007','G008'),('P007','G014'),('P007','G016'),('P007','G039'),('P007','G040'),
('P008','G001'),('P008','G005'),('P008','G009'),('P008','G010'),('P008','G027'),('P008','G030'),('P008','G034'),
('P009','G001'),('P009','G003'),('P009','G005'),('P009','G006'),('P009','G009'),('P009','G010'),('P009','G012'),('P009','G013'),('P009','G014'),('P009','G020'),
('P010','G001'),('P010','G002'),('P010','G007'),('P010','G008'),('P010','G023'),('P010','G035'),
('P011','G002'),('P011','G003'),('P011','G005'),('P011','G006'),('P011','G033'),('P011','G038'),
('P012','G001'),('P012','G004'),('P012','G007'),('P012','G019'),('P012','G021'),('P012','G026'),('P012','G036'),
('P013','G004'),('P013','G010'),('P013','G011'),('P013','G015'),
('P014','G009'),('P014','G010'),('P014','G016'),('P014','G022');

CREATE TABLE IF NOT EXISTS tmp_analisa (noip varchar(60) NOT NULL DEFAULT '', kd_penyakit char(4) NOT NULL DEFAULT '', kd_gejala char(4) NOT NULL DEFAULT '', status enum('Y','N') NOT NULL DEFAULT 'N') ENGINE=MyISAM DEFAULT CHARSET=latin1;
CREATE TABLE IF NOT EXISTS tmp_gejala (kd_gejala char(4) NOT NULL, noip varchar(60) NOT NULL) ENGINE=MyISAM DEFAULT CHARSET=latin1;
CREATE TABLE IF NOT EXISTS tmp_pasien (id int(4) unsigned zerofill NOT NULL AUTO_INCREMENT, nama varchar(60) NOT NULL, kelamin enum('P','W') NOT NULL, alamat varchar(100) NOT NULL, pekerjaan varchar(60) NOT NULL, noip varchar(60) NOT NULL, tanggal datetime NOT NULL, PRIMARY KEY (id)) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=18;
CREATE TABLE IF NOT EXISTS tmp_penyakit (kd_penyakit char(4) NOT NULL, noip varchar(60) NOT NULL) ENGINE=MyISAM DEFAULT CHARSET=latin1;
