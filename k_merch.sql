-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Bulan Mei 2026 pada 12.22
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
-- Database: `k_merch`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer`
--

CREATE TABLE `customer` (
  `id_customer` varchar(50) NOT NULL,
  `name_customer` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customer`
--

INSERT INTO `customer` (`id_customer`, `name_customer`, `no_hp`, `address`) VALUES
('KP1', 'AL', '08123456789', 'Medan'),
('KP2', 'Axel1', '08123456789', 'Johor');

-- --------------------------------------------------------

--
-- Struktur dari tabel `list`
--

CREATE TABLE `list` (
  `id_gg` varchar(100) NOT NULL,
  `girl_group` varchar(100) DEFAULT NULL,
  `agency` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `list`
--

INSERT INTO `list` (`id_gg`, `girl_group`, `agency`) VALUES
('BLINK01', 'Blackpink', 'YG Entertainment'),
('MONTIEZ03', 'BABYMONSTER', 'YG Entertainment'),
('MY02', 'aespa', 'SM Town Entertainment'),
('S2U', 'Hearts2Hearts', 'SM Town Entertainment');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product`
--

CREATE TABLE `product` (
  `kode_product` varchar(100) NOT NULL,
  `nama_product` varchar(100) DEFAULT NULL,
  `jenis_product` varchar(50) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `id_gg` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `product`
--

INSERT INTO `product` (`kode_product`, `nama_product`, `jenis_product`, `harga`, `stok`, `id_gg`, `gambar`) VALUES
('A1', 'Savage', NULL, 400000, 4, 'MY02', 'A1.jpg'),
('A2', 'Drama', NULL, 650000, 4, 'MY02', 'A2.jpg'),
('A3', 'Armageddon', NULL, 700000, 4, 'MY02', 'A3.jpg'),
('A4', 'LEMONADE', NULL, 700000, 4, 'MY02', 'A4.jpg'),
('B1', 'BLACKPINK In Your Area', NULL, 600000, 4, 'BLINK01', 'B1.jpg'),
('B2', 'Kill This Love', NULL, 750000, 4, 'BLINK01', 'B2.jpg'),
('B3', 'The Album', NULL, 9000000, 4, 'BLINK01', 'B3.jpg'),
('B4', 'BORN PINK', NULL, 900000, 4, 'BLINK01', 'B4.jpg'),
('B5', 'BABYMONS7ER', NULL, 700000, 7, 'MONTIEZ03', 'B5.jpg'),
('B6', 'DRIP', NULL, 750000, 7, 'MONTIEZ03', 'B6.jpg'),
('H1', 'The Chase', NULL, 400000, 8, 'S2U', 'H1.jpg'),
('H2', 'STYLE', NULL, 500000, 8, 'S2U', 'H2.jpg'),
('H3', 'Pretty Please', NULL, 450000, 8, 'S2U', 'H3.jpg'),
('H4', 'FOCUS', NULL, 600000, 8, 'S2U', 'H4.jpg'),
('H5', 'RUDE!', NULL, 800000, 8, 'S2U', 'H5.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `no_transaksi` int(11) NOT NULL,
  `tanggal_transaksi` date DEFAULT NULL,
  `product_sold` varchar(100) DEFAULT NULL,
  `id_customer` varchar(50) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total_bayar` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'alrasya', 'al123', 'customer', '2026-05-15 15:03:19'),
(2, 'AL', 'Alkay050206', 'admin', '2026-05-15 15:03:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id_customer`);

--
-- Indeks untuk tabel `list`
--
ALTER TABLE `list`
  ADD PRIMARY KEY (`id_gg`);

--
-- Indeks untuk tabel `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`kode_product`),
  ADD KEY `id_gg` (`id_gg`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`no_transaksi`),
  ADD KEY `product_sold` (`product_sold`),
  ADD KEY `id_customer` (`id_customer`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `no_transaksi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`id_gg`) REFERENCES `list` (`id_gg`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`product_sold`) REFERENCES `product` (`kode_product`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id_customer`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
