-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Des 2025 pada 07.44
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
-- Database: `keu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `akun`
--

CREATE TABLE `akun` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jenis` varchar(20) NOT NULL DEFAULT 'Pengeluaran'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `akun`
--

INSERT INTO `akun` (`id`, `nama`, `jenis`) VALUES
(1, 'Listrik', 'Pengeluaran'),
(2, 'Air Bersih', 'Pengeluaran'),
(3, 'Sampah', 'Pengeluaran'),
(4, 'Wifi', 'Pengeluaran'),
(5, 'Paket Data', 'Pengeluaran'),
(6, 'Bensin Motor', 'Pengeluaran'),
(7, 'Bensin Mobil', 'Pengeluaran'),
(8, 'Makan', 'Pengeluaran'),
(9, 'Jajan Keluarga', 'Pengeluaran'),
(10, 'Sekolah Papa', 'Pengeluaran'),
(11, 'Sekolah Aksa', 'Pengeluaran'),
(12, 'Sekolah Arga', 'Pengeluaran'),
(13, 'Pampers', 'Pengeluaran'),
(14, 'Bubur Arga', 'Pengeluaran'),
(15, 'Angsuran KPR', 'Pengeluaran'),
(16, 'Angsuran Paylater', 'Pengeluaran'),
(17, 'Bayar Kartu Kredit', 'Pengeluaran'),
(18, 'Perbaikan Mobil', 'Pengeluaran'),
(22, 'Perbaikan Motor', 'Pengeluaran'),
(25, 'Jajan Aksa', 'Pengeluaran'),
(26, 'Mainan Aksa', 'Pengeluaran'),
(27, 'Jajan Mama', 'Pengeluaran'),
(28, 'Jajan Arga', 'Pengeluaran'),
(29, 'Jamuan Tamu', 'Pengeluaran'),
(30, 'Sangu Ponakan', 'Pengeluaran'),
(31, 'Sangu Orang Tua', 'Pengeluaran'),
(32, 'Renovasi Rumah', 'Pengeluaran'),
(33, 'Perawatan Papa', 'Pengeluaran'),
(34, 'Perawatan Mama', 'Pengeluaran'),
(35, 'Perawatan Aksa', 'Pengeluaran'),
(36, 'Perawatan Arga', 'Pengeluaran'),
(37, 'Air Minum', 'Pengeluaran'),
(38, 'Pengobatan Papa', 'Pengeluaran'),
(39, 'Pengobatan Mama', 'Pengeluaran'),
(40, 'Pengobatan Aksa', 'Pengeluaran'),
(41, 'Pengobatan Arga', 'Pengeluaran'),
(42, 'Rekreasi', 'Pengeluaran'),
(43, 'Biaya Surat Menyurat', 'Pengeluaran'),
(44, 'Gaji', 'Pemasukan'),
(45, 'Pendapatan Jasa IT', 'Pemasukan'),
(46, 'Piutang belum dilunasi', 'Pengeluaran'),
(47, 'Pelunasan piutang', 'Pemasukan'),
(48, 'Buwuh', 'Pengeluaran'),
(49, 'Rokok / Vapor', 'Pengeluaran'),
(50, 'E-Wallet Mama', 'Pengeluaran'),
(51, 'Gas LPG', 'Pengeluaran'),
(52, 'Iuran Warga', 'Pengeluaran'),
(53, 'Ojek Online', 'Pengeluaran'),
(54, 'Susu Formula', 'Pengeluaran'),
(55, 'Obat / Suplemen', 'Pengeluaran'),
(56, 'Bootstrap Bisnis', 'Pengeluaran'),
(57, 'Bayar Arisan', 'Pengeluaran'),
(58, 'Dapat Arisan', 'Pemasukan'),
(59, 'Pajak Motor', 'Pengeluaran'),
(60, 'Pajak Mobil', 'Pengeluaran'),
(61, 'Pajak PBB', 'Pengeluaran'),
(62, 'Penginapan', 'Pengeluaran'),
(63, 'Syukuran', 'Pengeluaran');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `akun_id` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `jumlah` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `tanggal`, `akun_id`, `keterangan`, `jumlah`) VALUES
(6, '2025-12-02', 4, 'Biaya pasang', 50000.00),
(7, '2025-12-02', 46, 'Beli bensin KLX', 50000.00),
(8, '2025-12-02', 8, 'Belanja ke Sari', 40000.00),
(9, '2025-12-02', 49, 'Gajah baru', 19000.00),
(10, '2025-12-01', 32, 'Pelunasan borongan rumah belakang Irawan', 3002500.00),
(11, '2025-12-02', 2, 'PDAM rumah tarupala', 40800.00),
(12, '2025-12-02', 18, 'Beli seal power steering bawah', 213500.00),
(13, '2025-12-02', 1, 'Listrik rumah tarupala', 180290.00),
(14, '2025-12-02', 8, 'Biaya transfer ke sari belum tercatat', 2500.00),
(17, '2025-11-30', 18, 'Beli ban', 185655.00),
(18, '2025-11-30', 18, 'Beli seal pompa power steering atas', 135885.00),
(19, '2025-12-02', 8, 'Nasi kapau telur es jeruk', 17000.00);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_transaksi_akun` (`akun_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `akun`
--
ALTER TABLE `akun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_akun` FOREIGN KEY (`akun_id`) REFERENCES `akun` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
