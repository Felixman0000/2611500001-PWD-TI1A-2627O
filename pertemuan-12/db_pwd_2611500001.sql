-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 01 Des 2026 pada 09.43
-- Versi server: 8.4.3
-- Versi PHP: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_pwd_2611500001`
--
-- Membuat dan memilih database agar file dapat diimpor langsung.
CREATE DATABASE IF NOT EXISTS `db_pwd_2611500001`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_0900_ai_ci;
USE `db_pwd_2611500001`;


-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kontak_2611500001`
--

CREATE TABLE `tbl_kontak_2611500001` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) NOT NULL,
  `minat` varchar(50) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `pesan` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tbl_kontak_2611500001`
--

INSERT INTO `tbl_kontak_2611500001` (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) VALUES
(1, 'Ghanwen', 'Jancok@gmail.com', 2, '2026-11-27', 'pertanyaan', 'HTML', 'TI', 'pele'),
(2, 'Uji INSERT P10', 'uji.insert@example.com', 1, '2026-11-16', 'pertanyaan', 'HTML, CSS', 'TI', 'Pengujian perintah INSERT');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `tbl_kontak_2611500001`
--
ALTER TABLE `tbl_kontak_2611500001`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_kontak_2611500001`
--
ALTER TABLE `tbl_kontak_2611500001`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
