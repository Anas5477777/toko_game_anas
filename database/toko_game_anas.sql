-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 30, 2026 at 12:57 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_game_anas`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'anas', '$2y$10$ECk4i0eSvrdpsH4aebc7EOiWo.NHTYI6238PrTH.1cwcA.jXg6NpS');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `harga` int NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `detail` varchar(100) NOT NULL,
  `terlaris` tinyint(1) NOT NULL,
  `deskripsi` text NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `pengembang` varchar(100) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `kondisi` varchar(20) NOT NULL DEFAULT 'Baru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `harga`, `gambar`, `detail`, `terlaris`, `deskripsi`, `stok`, `pengembang`, `genre`, `kondisi`) VALUES
(1, 'Metal Gear Solid 5: The Phantom Pain', 'PS4', 250000, 'PS4/Metal_Gear_Solid5_TPP/mgs5tpp_front_cover.jpg', 'metalgearsolid5tpp', 0, 'Game stealth aksi dunia terbuka, Snake terbangun dari koma panjangnya untuk membalas dendam.', 5, 'Kojima Productions', 'Stealth Action-adventure', 'Baru'),
(2, 'Death Stranding', 'PS4', 260000, 'PS4/Death_Stranding/DS_front_cover.jpg', 'deathstranding', 0, 'Sam, seorang kurir, mengantar paket untuk menyambungkan kembali Amerika yang terpecah.', 5, 'Kojima Productions', 'Action-adventure', 'Baru'),
(3, 'Red Dead Redemption 2', 'PS4', 320000, 'PS4/Red_Dead_Redemtion_2/RDR2_front_cover.jpg', 'reddeadredemption2', 1, 'Kisah Arthur Morgan, anggota geng Van der Linde, di akhir era koboi Amerika.', 0, 'Rockstar Games', 'Action-adventure', 'Baru'),
(4, 'Ghost Of Tsushima', 'PS4', 360000, 'PS4/Ghost_Of_Tsushima/GOT_front_cover.jpg', 'ghostoftsushima', 0, 'Jin Sakai, seorang samurai, melindungi Pulau Tsushima dari serbuan pasukan Mongol.', 10, 'Sucker Punch', 'Action-adventure', 'Baru'),
(5, 'Grand Theft Auto 5', 'PS4', 270000, 'PS4/GTA_5/GTAV_Front_Cover.jpg', 'grandtheftauto5', 0, 'Tiga penjahat dengan latar berbeda menjalankan perampokan besar di Los Santos.', 3, 'Rockstar Games', 'Action-adventure', 'Baru'),
(6, 'The Legend Of Zelda: Breath Of The Wild', 'Nintendo Switch', 540000, 'NS1/Zelda_BOTW/ZeldaBOTW_front_cover.jpg', 'zeldabreathofthewild', 1, 'Link terbangun dari tidur panjang dan menjelajahi Hyrule untuk mengalahkan Ganon.', 1, 'Nintendo', 'Open-world, action-adventure', 'Baru');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
