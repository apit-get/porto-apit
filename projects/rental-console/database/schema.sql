-- Schema only for Rental Console; sample personal records intentionally omitted.
CREATE DATABASE IF NOT EXISTS rentalconsole CHARACTER SET latin1;
USE rentalconsole;

CREATE TABLE IF NOT EXISTS console (
  no_console int(5) NOT NULL AUTO_INCREMENT,
  nama_console varchar(50) NOT NULL,
  merk_console varchar(50) DEFAULT NULL,
  ket_console varchar(100) DEFAULT NULL,
  PRIMARY KEY (no_console)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS pelanggan (
  no_pelanggan int(6) NOT NULL AUTO_INCREMENT,
  nama_pelanggan varchar(60) NOT NULL,
  kontak_pelanggan varchar(30) NOT NULL,
  alamat_pelanggan varchar(120) NOT NULL,
  ket_pelanggan varchar(130) DEFAULT NULL,
  PRIMARY KEY (no_pelanggan)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS petugas (
  id_petugas int(6) NOT NULL AUTO_INCREMENT,
  nama_petugas varchar(100) NOT NULL,
  user_petugas varchar(40) NOT NULL,
  pass_petugas varchar(255) NOT NULL,
  kontak_petugas varchar(30) NOT NULL,
  alamat_petugas varchar(120) NOT NULL,
  PRIMARY KEY (id_petugas)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS rental (
  no_rental int(5) NOT NULL AUTO_INCREMENT,
  tgl_pinjam varchar(80) NOT NULL,
  tgl_kembali varchar(80) NOT NULL,
  no_console int(5) NOT NULL,
  no_pelanggan int(6) NOT NULL,
  ket_rental varchar(120) DEFAULT NULL,
  PRIMARY KEY (no_rental),
  KEY no_console (no_console),
  KEY no_pelanggan (no_pelanggan),
  CONSTRAINT rental_ibfk_1 FOREIGN KEY (no_console) REFERENCES console (no_console),
  CONSTRAINT rental_ibfk_2 FOREIGN KEY (no_pelanggan) REFERENCES pelanggan (no_pelanggan)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
