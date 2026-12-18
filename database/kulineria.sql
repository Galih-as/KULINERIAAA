-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 08:31 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kulineria`
--

-- --------------------------------------------------------

--
-- Table structure for table `balasan_komentar`
--

CREATE TABLE `balasan_komentar` (
  `id_balasan` int(11) NOT NULL,
  `id_komentar` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `isi_balasan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `foto_kategori` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `foto_kategori`) VALUES
(1, 'Makanan Berat', NULL),
(2, 'Makanan Ringan', NULL),
(3, 'Minuman', NULL),
(4, 'Kue dan Roti', NULL),
(5, 'Makanan Tradisional', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `id_komentar` int(11) NOT NULL,
  `id_kuliner` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `isi_komentar` text NOT NULL,
  `rating` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kuliner`
--

CREATE TABLE `kuliner` (
  `id_kuliner` int(11) NOT NULL,
  `id_umkm` int(11) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `nama_kuliner` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `foto_kuliner` varchar(255) DEFAULT NULL,
  `status` enum('draft','publikasi') DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kuliner`
--

INSERT INTO `kuliner` (`id_kuliner`, `id_umkm`, `id_kategori`, `nama_kuliner`, `deskripsi`, `harga`, `foto_kuliner`, `status`) VALUES
(58, 4, 1, 'Nasi Goreng Jawa', 'Nasi goreng dengan racikan bumbu tradisional, telur, dan sayuran.', 15000.00, 'kuliner_6b24c570d800a.jpg', 'publikasi'),
(59, 4, 1, 'Pecel Sayur', 'Aneka sayuran rebus yang disajikan bersama sambal kacang khas Jawa.', 12000.00, 'kuliner_6b24c55dc796b.jpg', 'publikasi'),
(64, 5, 2, 'Mendoan Sambal Kecap', 'Tempe mendoan hangat yang disajikan bersama sambal kecap pedas manis.', 10000.00, 'kuliner_6b24b64061ef2.jpg', 'publikasi'),
(65, 5, 2, 'Tahu Isi', 'Tahu goreng dengan isian sayuran segar dan bumbu sederhana.', 2000.00, 'kuliner_6b24b68c11742.jpg', 'publikasi'),
(66, 5, 2, 'Bakwan Sayur', 'Gorengan berbahan sayuran segar dengan tekstur luar yang renyah.', 1500.00, 'kuliner_6b24b6c467029.jpg', 'publikasi'),
(67, 5, 2, 'Pisang Goreng Coklat', 'Pisang goreng renyah dengan tambahan saus cokelat manis.', 10000.00, 'kuliner_6b24b7430d926.jpg', 'publikasi'),
(68, 7, 5, 'Getuk Goreng', 'Olahan singkong yang digoreng hingga bagian luar renyah dan bagian dalam lembut.', 1000.00, 'kuliner_6b24b79e57fd7.jpg', 'publikasi'),
(69, 7, 5, 'Getuk Lindri', 'Olahan singkong lembut dengan bentuk memanjang dan taburan kelapa parut.', 1000.00, 'kuliner_6b24b7d5425cd.jpg', 'publikasi'),
(70, 6, 1, 'Nasi Liwet', 'Nasi gurih yang disajikan dengan ayam suwir, telur, dan berbagai lauk pelengkap.', 15000.00, 'kuliner_6b24b83301245.jpg', 'publikasi'),
(71, 6, 1, 'Nasi Bakar isi Ayam', 'Nasi putih dengan ayam bakar berbumbu rempah dan sambal.', 10000.00, 'kuliner_6b24b8709649d.jpg', 'publikasi');

-- --------------------------------------------------------

--
-- Table structure for table `kuliner_kategori`
--

CREATE TABLE `kuliner_kategori` (
  `id_kuliner` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kuliner_kategori`
--

INSERT INTO `kuliner_kategori` (`id_kuliner`, `id_kategori`) VALUES
(58, 1),
(59, 1),
(64, 2),
(65, 2),
(66, 2),
(67, 2),
(68, 5),
(69, 5),
(70, 1),
(71, 1);

-- --------------------------------------------------------

--
-- Table structure for table `umkm`
--

CREATE TABLE `umkm` (
  `id_umkm` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_umkm` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `kabupaten` varchar(100) DEFAULT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `nomor_telepon` varchar(20) DEFAULT NULL,
  `email_umkm` varchar(100) DEFAULT NULL,
  `foto_umkm` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `umkm`
--

INSERT INTO `umkm` (`id_umkm`, `id_user`, `nama_umkm`, `deskripsi`, `alamat`, `kecamatan`, `kabupaten`, `provinsi`, `nomor_telepon`, `email_umkm`, `foto_umkm`, `status`) VALUES
(3, 6, 'Soto Kriyik Bu Karsini', 'Soto Kriyik Bu Karsini merupakan usaha kuliner yang menyajikan soto khas Purbalingga dengan kuah gurih, suwiran ayam, dan taburan kriyik renyah. Mengutamakan cita rasa tradisional dengan bahan-bahan pilihan.', 'Jl. Jenderal Sudirman No. 12', 'Purbalingga', 'Purbalingga', 'Jawa Tengah', '081234560101', 'sotokriyik@example.com', 'umkm_6b24b22779d43.png', 'disetujui'),
(4, 7, 'Gecot Mbah Sum', 'Gecot Mbah Sum menghadirkan kuliner tradisional khas Purbalingga berupa olahan tahu dengan siraman sambal bercita rasa gurih, manis, dan pedas. Menyediakan berbagai camilan tradisional yang cocok dinikmati bersama keluarga.', 'Jl. Raya Padamara No. 25', 'Padamara', 'Purbalingga', 'Jawa Tengah', '081234560102', 'gecot@example.com', 'umkm_6b24b204216c5.png', 'disetujui'),
(5, 8, 'Mendoan Pak Jono', 'Mendoan Pak Jono merupakan usaha kuliner rumahan yang menyediakan aneka gorengan tradisional. Menggunakan bahan pilihan dan racikan bumbu sederhana untuk menghadirkan camilan yang lezat dan terjangkau.', 'Jl. Mayjen Sungkono No. 8', 'Bojongsari', 'Purbalingga', 'Jawa Tengah', '081234560103', 'mendoan@example.com', 'umkm_6b24b24541908.png', 'disetujui'),
(6, 9, 'Nasi Liwet Mbak Rina', 'Nasi Liwet Mbak Rina menyediakan aneka hidangan rumahan dengan menu utama nasi liwet gurih dan berbagai pilihan lauk. Menghadirkan makanan dengan cita rasa rumahan yang cocok untuk santapan sehari-hari.', 'Jl. Pemuda No. 14', 'Purbalingga', 'Purbalingga', 'Jawa Tengah', '081234560104', 'nasiliwet@example.com', 'umkm_6b24b26962c68.png', 'disetujui'),
(7, 10, 'Getuk Goreng Mak Siti', 'Getuk Goreng Mak Siti merupakan usaha camilan tradisional berbahan dasar singkong. Menghadirkan berbagai olahan makanan tradisional dengan rasa manis dan tekstur khas yang cocok dijadikan teman bersantai.', 'Jl. Pramuka No. 10', 'Purbalingga', 'Purbalingga', 'Jawa Tengah', '081234560105', 'getuk@example.com', 'umkm_6b24b28c7db19.png', 'disetujui'),
(8, 2, 'Es Bahari', 'Menyediakan berbagai jenis minuman yang menyegarkan dan meredakan dahaga.', 'Jl. Pemuda No.01', 'Serang', 'Serang', 'Banten', '082345768988', 'esbahari@gmail.com', 'umkm_6b24dfb318233.png', 'disetujui');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','owner','konsumen') NOT NULL DEFAULT 'konsumen'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Galih', 'galih@gmail.com', 'df8a276bf136019af30d4e92c98b3e58', 'konsumen'),
(2, 'Galih A', 'galih1@gmail.com', 'df8a276bf136019af30d4e92c98b3e58', 'owner'),
(3, 'Galih Asidik', 'galih2@gmail.com', '202cb962ac59075b964b07152d234b70', 'owner'),
(4, 'Rudi Santoso', 'rudi@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'konsumen'),
(6, 'owner_soto', 'sotokriyik@gmail.com', '81c27c5d0c5efa8f2328fc0c98f6a769', 'owner'),
(7, 'owner_gecot', 'gecot@gmail.com', 'edee39c1cf8a48adb1be537c7d95f5c3', 'owner'),
(8, 'owner_mendoan', 'mendoan@gmail.com', '343e14960eac8cbb7238c207230d598c', 'owner'),
(9, 'owner_nasiliwet', 'liwet@gmail.com', '228dd4032091fe6fed97bbb05486ddf0', 'owner'),
(10, 'owner_getuk', 'getuk@gmail.com', 'd7a2df625fe3243c153b567cfdc7f6a7', 'owner'),
(11, 'admin', 'adminkulineria@gmail.com', 'e00cf25ad42683b3df678c61f42c6bda', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `balasan_komentar`
--
ALTER TABLE `balasan_komentar`
  ADD PRIMARY KEY (`id_balasan`),
  ADD KEY `fk_balasan_komentar` (`id_komentar`),
  ADD KEY `fk_balasan_user` (`id_user`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id_komentar`),
  ADD KEY `fk_komentar_kuliner` (`id_kuliner`),
  ADD KEY `fk_komentar_user` (`id_user`);

--
-- Indexes for table `kuliner`
--
ALTER TABLE `kuliner`
  ADD PRIMARY KEY (`id_kuliner`),
  ADD KEY `fk_kuliner_umkm` (`id_umkm`),
  ADD KEY `fk_kuliner_kategori` (`id_kategori`);

--
-- Indexes for table `kuliner_kategori`
--
ALTER TABLE `kuliner_kategori`
  ADD PRIMARY KEY (`id_kuliner`,`id_kategori`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `umkm`
--
ALTER TABLE `umkm`
  ADD PRIMARY KEY (`id_umkm`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`nama`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `balasan_komentar`
--
ALTER TABLE `balasan_komentar`
  MODIFY `id_balasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id_komentar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kuliner`
--
ALTER TABLE `kuliner`
  MODIFY `id_kuliner` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `umkm`
--
ALTER TABLE `umkm`
  MODIFY `id_umkm` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `balasan_komentar`
--
ALTER TABLE `balasan_komentar`
  ADD CONSTRAINT `fk_balasan_komentar` FOREIGN KEY (`id_komentar`) REFERENCES `komentar` (`id_komentar`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_balasan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `komentar`
--
ALTER TABLE `komentar`
  ADD CONSTRAINT `fk_komentar_kuliner` FOREIGN KEY (`id_kuliner`) REFERENCES `kuliner` (`id_kuliner`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_komentar_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kuliner`
--
ALTER TABLE `kuliner`
  ADD CONSTRAINT `fk_kuliner_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kuliner_umkm` FOREIGN KEY (`id_umkm`) REFERENCES `umkm` (`id_umkm`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kuliner_kategori`
--
ALTER TABLE `kuliner_kategori`
  ADD CONSTRAINT `kuliner_kategori_ibfk_1` FOREIGN KEY (`id_kuliner`) REFERENCES `kuliner` (`id_kuliner`) ON DELETE CASCADE,
  ADD CONSTRAINT `kuliner_kategori_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE;

--
-- Constraints for table `umkm`
--
ALTER TABLE `umkm`
  ADD CONSTRAINT `fk_umkm_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
