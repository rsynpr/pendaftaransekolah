-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Jun 2025 pada 06.25
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pendaftaran`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurusan`
--

CREATE TABLE `jurusan` (
  `idjurusan` int(11) NOT NULL,
  `namajurusan` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurusan`
--

INSERT INTO `jurusan` (`idjurusan`, `namajurusan`, `keterangan`) VALUES
(1, 'RPL (Rekayasa Perangkat Lunak)', 'Fokus pada pengembangan perangkat lunak, pemrograman, dan rekayasa sistem.'),
(2, 'TKJ (Teknik Komputer dan Jaringan)', 'Mempelajari jaringan komputer, perangkat keras, dan sistem operasi.\r\n'),
(5, 'Multimedia', 'Belajar desain grafis, animasi, video editing, dan media digital.'),
(6, 'Akuntansi', 'Pembelajaran pencatatan keuangan, laporan, dan perpajakan.'),
(7, 'Administrasi Perkantoran', 'Tentang manajemen perkantoran dan pengelolaan dokumen.'),
(8, 'Pemasaran', 'Strategi bisnis, penjualan, dan promosi produk.'),
(9, 'Tata Boga', 'Seni memasak, menyajikan makanan dan minuman secara profesional.'),
(10, 'TKR (Teknik Kendaraan Ringan)', 'Perawatan dan perbaikan kendaraan bermotor ringan.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_pendaftaran`
--

CREATE TABLE `log_pendaftaran` (
  `idlog` int(11) NOT NULL,
  `idpendaftaran` int(11) DEFAULT NULL,
  `status` enum('diproses','diterima','ditolak') NOT NULL,
  `waktu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `log_pendaftaran`
--

INSERT INTO `log_pendaftaran` (`idlog`, `idpendaftaran`, `status`, `waktu`) VALUES
(1, 1, 'diterima', '2025-06-26 13:59:17'),
(3, 2, 'diterima', '2025-06-27 01:36:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `idpendaftaran` int(11) NOT NULL,
  `idsiswa` int(11) DEFAULT NULL,
  `idjurusan` int(11) DEFAULT NULL,
  `tanggaldaftar` date DEFAULT curdate(),
  `status` enum('diproses','diterima','ditolak') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pendaftaran`
--

INSERT INTO `pendaftaran` (`idpendaftaran`, `idsiswa`, `idjurusan`, `tanggaldaftar`, `status`) VALUES
(1, 1, 1, '2025-06-26', 'diterima'),
(2, 2, 5, '2025-06-27', 'diterima');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanadmin`
--

CREATE TABLE `pesanadmin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanadmin`
--

INSERT INTO `pesanadmin` (`id`, `username`, `isi`, `tanggal`) VALUES
(8, 'rsynpr', 'oi oi oi', '2025-06-27 10:21:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `idsiswa` int(11) NOT NULL,
  `nisn` char(15) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `namalengkap` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `jeniskelamin` enum('L','P') NOT NULL,
  `tanggallahir` date DEFAULT NULL,
  `nohp` varchar(15) DEFAULT NULL,
  `asalsekolah` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`idsiswa`, `nisn`, `username`, `namalengkap`, `alamat`, `jeniskelamin`, `tanggallahir`, `nohp`, `asalsekolah`) VALUES
(1, '1234567890', 'siswa1', 'Arya', 'Kalimanah', 'L', '2005-04-10', '081234567890', 'SMP Negeri 2'),
(2, '0987766251527', 'rsynpr', 'Rasya Nizar Pradipa', 'Purbalingga', 'L', '2000-03-30', '08212121', 'SMP 3'),
(6, '', '', '', '', '', '0000-00-00', '', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('siswa','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`username`, `password`, `role`) VALUES
('', '$2y$10$BphKjV.d9hs9y1CBz36gi.inIn47w/3cR7BRZWqPPqty4Fn.UfTlm', 'siswa'),
('admin', '$2y$10$KZlIXYU8vQ8.PQ1I80cKUOiTnfdfw3mFjUdKUq2utnCMm.jk0O6Vu', 'admin'),
('rsynpr', '$2y$10$S0RIbIVvOhMI0EpKTq1XyOnXjKjIPgJTSFu/TtWt9S4suAb3JvRlC', 'siswa'),
('siswa1', '$2y$10$lI6ZZ4fbTqv/04MWwqOBWulub7rXjxP6rl8Pizp01eg8D5FOYcvki', 'siswa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`idjurusan`);

--
-- Indeks untuk tabel `log_pendaftaran`
--
ALTER TABLE `log_pendaftaran`
  ADD PRIMARY KEY (`idlog`),
  ADD KEY `idpendaftaran` (`idpendaftaran`);

--
-- Indeks untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`idpendaftaran`),
  ADD KEY `idsiswa` (`idsiswa`),
  ADD KEY `idjurusan` (`idjurusan`);

--
-- Indeks untuk tabel `pesanadmin`
--
ALTER TABLE `pesanadmin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`idsiswa`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `idjurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `log_pendaftaran`
--
ALTER TABLE `log_pendaftaran`
  MODIFY `idlog` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `idpendaftaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pesanadmin`
--
ALTER TABLE `pesanadmin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `idsiswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `log_pendaftaran`
--
ALTER TABLE `log_pendaftaran`
  ADD CONSTRAINT `log_pendaftaran_ibfk_1` FOREIGN KEY (`idpendaftaran`) REFERENCES `pendaftaran` (`idpendaftaran`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`idsiswa`) REFERENCES `siswa` (`idsiswa`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pendaftaran_ibfk_2` FOREIGN KEY (`idjurusan`) REFERENCES `jurusan` (`idjurusan`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pesanadmin`
--
ALTER TABLE `pesanadmin`
  ADD CONSTRAINT `pesanadmin_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users` (`username`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users` (`username`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
