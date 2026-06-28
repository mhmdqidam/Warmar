-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Jun 2026 pada 13.52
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
-- Database: `order_makan10`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bundling`
--

CREATE TABLE `bundling` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `icon` varchar(20) DEFAULT '?',
  `item_makanan` varchar(100) NOT NULL,
  `item_minuman` varchar(100) NOT NULL,
  `harga_normal` int(11) NOT NULL,
  `harga_bundling` int(11) NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bundling`
--

INSERT INTO `bundling` (`id`, `nama`, `icon`, `item_makanan`, `item_minuman`, `harga_normal`, `harga_bundling`, `status`) VALUES
(4, 'Paket A', '🎁', 'Nasi Goreng', 'Es Teh', 20000, 18000, 'aktif'),
(5, 'Paket B', '🎁', 'Mie Goreng', 'Es Teh', 17000, 15000, 'aktif'),
(6, 'Paket C', '🎁', 'Ayam Geprek', 'Es Teh', 23000, 20000, 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `jenis` enum('makanan','minuman') NOT NULL,
  `nama` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','habis') NOT NULL DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `jenis`, `nama`, `harga`, `foto`, `status`) VALUES
(1, 'makanan', 'Nasi Goreng', 15000, 'foto_menu/menu_1782272103_152.jpg', 'tersedia'),
(2, 'makanan', 'Mie Goreng', 12000, 'foto_menu/menu_1782272116_706.jpg', 'tersedia'),
(3, 'makanan', 'Ayam Geprek', 18000, 'foto_menu/menu_1782272131_718.jpg', 'tersedia'),
(4, 'minuman', 'Es Teh', 5000, 'foto_menu/menu_1782272202_309.png', 'tersedia'),
(5, 'minuman', 'Es Jeruk', 7000, 'foto_menu/menu_1782272292_478.jpg', 'tersedia'),
(6, 'minuman', 'Kopi', 8000, 'foto_menu/menu_1782272340_878.jpg', 'tersedia'),
(7, 'makanan', 'Pisang coklat', 10000, 'foto_menu/menu_1782272143_612.jpg', 'tersedia'),
(9, 'minuman', 'Air Mineral', 4000, 'foto_menu/menu_1782272380_487.webp', 'tersedia'),
(11, 'makanan', 'Pancong Coklat Keju', 10000, 'foto_menu/menu_1782271857_902.jpeg', 'tersedia'),
(12, 'minuman', 'Jus Mangga', 10000, 'foto_menu/menu_1782387761_878.jpeg', 'tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `metode` varchar(20) NOT NULL,
  `status_bayar` varchar(20) NOT NULL DEFAULT 'Belum Bayar',
  `waktu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `total`, `metode`, `status_bayar`, `waktu`) VALUES
(1, 66000, 'QRIS', 'Sudah Bayar', '2026-06-22 18:11:27'),
(2, 40000, 'QRIS', 'Sudah Bayar', '2026-06-22 18:14:30'),
(3, 26000, 'QRIS', 'Sudah Bayar', '2026-06-22 18:22:38'),
(4, 14000, 'Bayar di meja', '-', '2026-06-22 20:50:37'),
(5, 32000, 'Bayar di meja', '-', '2026-06-23 09:46:36'),
(6, 17000, 'Bayar di meja', '-', '2026-06-23 10:23:45'),
(7, 38000, 'QRIS', 'Sudah Bayar', '2026-06-24 10:45:13'),
(8, 15000, 'Bayar di meja', '-', '2026-06-25 18:43:34'),
(9, 15000, 'QRIS', 'Sudah Bayar', '2026-06-28 13:23:13'),
(10, 4000, 'QRIS', 'Menunggu Konfirmasi', '2026-06-28 13:25:15'),
(11, 10000, 'QRIS', 'Menunggu Konfirmasi', '2026-06-28 13:39:16'),
(12, 18000, 'Bayar di meja', 'Menunggu Konfirmasi', '2026-06-28 18:37:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan_detail`
--

CREATE TABLE `pesanan_detail` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `jenis` enum('makanan','minuman') NOT NULL,
  `nama_item` varchar(100) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan_detail`
--

INSERT INTO `pesanan_detail` (`id`, `pesanan_id`, `jenis`, `nama_item`, `harga_satuan`, `jumlah`, `subtotal`) VALUES
(1, 1, 'makanan', 'Mie Goreng', 12000, 2, 24000),
(2, 1, 'makanan', 'Ayam Geprek', 18000, 1, 18000),
(3, 1, 'minuman', 'Kopi', 8000, 3, 24000),
(4, 2, 'makanan', 'Pisang coklat', 10000, 3, 30000),
(5, 2, 'minuman', 'Es Teh', 5000, 2, 10000),
(6, 3, 'makanan', 'Ayam Geprek', 18000, 1, 18000),
(7, 3, 'minuman', 'Kopi', 8000, 1, 8000),
(8, 4, 'makanan', 'Pisang coklat', 10000, 1, 10000),
(9, 4, 'minuman', 'Air Mineral', 4000, 1, 4000),
(10, 5, 'makanan', 'Pisang coklat', 10000, 1, 10000),
(11, 5, 'minuman', 'Es Jeruk', 7000, 1, 7000),
(12, 5, 'makanan', 'Nasi Goreng', 15000, 1, 15000),
(13, 6, '', 'Paket Hemat A', 17000, 1, 17000),
(14, 7, '', 'Paket C', 20000, 1, 20000),
(15, 7, '', 'Paket A', 18000, 1, 18000),
(16, 8, 'makanan', 'Nasi Goreng', 15000, 1, 15000),
(17, 9, 'makanan', 'Nasi Goreng', 15000, 1, 15000),
(18, 10, 'minuman', 'Air Mineral', 4000, 1, 4000),
(19, 11, 'makanan', 'Pisang coklat', 10000, 1, 10000),
(20, 12, '', 'Paket A', 18000, 1, 18000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `promo`
--

CREATE TABLE `promo` (
  `id` int(11) NOT NULL,
  `label` varchar(30) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `warna` enum('pink','cyan','yellow') NOT NULL DEFAULT 'pink',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `promo`
--

INSERT INTO `promo` (`id`, `label`, `judul`, `deskripsi`, `warna`, `status`) VALUES
(1, '🔥 HOT', 'Nasi Goreng Spesial', 'Diskon 10% setiap hari Jumat!', 'pink', 'aktif'),
(2, '⚡ NEW', 'Pancong Coklat Keju', 'Menu baru! Coba sekarang.', 'cyan', 'aktif'),
(3, '🎉 PROMO', 'Chill ', 'Beli 2 minuman gratis snack.', 'yellow', 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bundling`
--
ALTER TABLE `bundling`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_id` (`pesanan_id`);

--
-- Indeks untuk tabel `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bundling`
--
ALTER TABLE `bundling`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `promo`
--
ALTER TABLE `promo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD CONSTRAINT `pesanan_detail_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
