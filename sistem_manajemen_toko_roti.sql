-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2025 at 05:31 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistem_manajemen_toko_roti`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan`
--

CREATE TABLE `bahan` (
  `bahan_id` int(11) NOT NULL,
  `nama_bahan` varchar(20) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `harga_bahan` int(11) NOT NULL,
  `stok_bahan` decimal(10,0) NOT NULL,
  `is_archived` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahan`
--

INSERT INTO `bahan` (`bahan_id`, `nama_bahan`, `deskripsi`, `satuan`, `harga_bahan`, `stok_bahan`, `is_archived`) VALUES
(1, 'Tepung Terigu', 'Tepung protein sedang untuk roti.', 'gram', 500, 20, 1),
(2, 'Gula Pasir', '', 'gram', 120, 0, 0),
(3, 'Garam', '', 'gram', 80, 124, 1),
(4, 'Ragi', '', 'gram', 500, 170, 0),
(5, 'Susu Bubuk', '', 'gram', 250, 162, 0),
(6, 'Telur', 'telyr', 'butir', 2000, 29, 0),
(7, 'Keju', '', 'gram', 900, 268, 1);

--
-- Triggers `bahan`
--
DELIMITER $$
CREATE TRIGGER `update_harga_produk_bahan` AFTER UPDATE ON `bahan` FOR EACH ROW BEGIN
  DECLARE done INT DEFAULT 0;
  DECLARE pid INT;
  DECLARE total_bahan DOUBLE DEFAULT 0;
  DECLARE labor DOUBLE;
  DECLARE overhead DOUBLE;
  DECLARE margin DOUBLE;
  DECLARE harga_total DOUBLE;

  DECLARE cur CURSOR FOR 
    SELECT DISTINCT produk_id FROM resep WHERE bahan_id = NEW.bahan_id;

  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

  -- Semua DECLARE harus di atas sebelum statement lain!
  
  -- Update harga_bahan di resep
  UPDATE resep
  SET harga_bahan = NEW.harga_bahan
  WHERE bahan_id = NEW.bahan_id;

  OPEN cur;

  read_loop: LOOP
    FETCH cur INTO pid;
    IF done THEN
      LEAVE read_loop;
    END IF;

    -- Hitung total bahan dari resep
    SELECT SUM(harga_bahan)
    INTO total_bahan
    FROM resep
    WHERE produk_id = pid;

    -- Ambil biaya-biaya dari kategori produk
    SELECT 
      k.labor_cost, k.overhead_cost, k.profit_margin
    INTO labor, overhead, margin
    FROM produk p
    JOIN kategori_produk k ON p.kategori_id = k.kategori_id
    WHERE p.produk_id = pid;

    -- Hitung harga total
    SET harga_total = total_bahan + labor + overhead;
    SET harga_total = ROUND(harga_total / (1 - margin), 2);

    -- Update harga produk
    UPDATE produk SET harga = harga_total WHERE produk_id = pid;

  END LOOP;

  CLOSE cur;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `detail_id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `jumlah_produk` int(11) NOT NULL,
  `harga_total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`detail_id`, `pesanan_id`, `produk_id`, `harga`, `jumlah_produk`, `harga_total`) VALUES
(21, 19, 2, 7300, 1, 7300),
(22, 19, 3, 6250, 2, 12500),
(23, 19, 5, 6250, 1, 6250),
(26, 22, 3, 5533, 2, 11066),
(27, 22, 2, 6083, 1, 6083);

--
-- Triggers `detail_pesanan`
--
DELIMITER $$
CREATE TRIGGER `update_stock_after_order_items` AFTER INSERT ON `detail_pesanan` FOR EACH ROW BEGIN
    DECLARE stok_sekarang INT;

    SELECT stok_produk INTO stok_sekarang
    FROM produk
    WHERE produk_id = NEW.produk_id;

    IF stok_sekarang >= NEW.jumlah_produk THEN
        UPDATE produk
        SET stok_produk = stok_produk - NEW.jumlah_produk
        WHERE produk_id = NEW.produk_id;
    ELSE
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Insufficient stock';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_produk`
--

CREATE TABLE `kategori_produk` (
  `kategori_id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `labor_cost` int(11) NOT NULL,
  `overhead_cost` int(11) NOT NULL,
  `profit_margin` decimal(5,2) NOT NULL,
  `is_archived` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_produk`
--

INSERT INTO `kategori_produk` (`kategori_id`, `nama_kategori`, `labor_cost`, `overhead_cost`, `profit_margin`, `is_archived`) VALUES
(4, 'Roti', 2000, 1000, 0.50, 1),
(5, 'Kue', 2000, 1000, 0.40, 0),
(7, 'Minuman', 1000, 500, 0.30, 1),
(8, 'Frozen Food', 2000, 3000, 0.40, 0),
(9, 'Snack', 2000, 3000, 0.30, 0);

--
-- Triggers `kategori_produk`
--
DELIMITER $$
CREATE TRIGGER `update_harga_produk_kategori` AFTER UPDATE ON `kategori_produk` FOR EACH ROW BEGIN
  DECLARE done INT DEFAULT 0;
  DECLARE pid INT;
  DECLARE total_bahan DOUBLE DEFAULT 0;
  DECLARE labor DOUBLE;
  DECLARE overhead DOUBLE;
  DECLARE margin DOUBLE;
  DECLARE harga_total DOUBLE;

  DECLARE cur CURSOR FOR 
    SELECT produk_id FROM produk WHERE kategori_id = NEW.kategori_id;

  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

  OPEN cur;

  read_loop: LOOP
    FETCH cur INTO pid;
    IF done THEN
      LEAVE read_loop;
    END IF;

    -- Hitung total bahan dari tabel resep
    SELECT 
      SUM(harga_bahan)
    INTO total_bahan
    FROM resep
    WHERE produk_id = pid;

    -- Ambil nilai dari data yang baru diupdate
    SET labor = NEW.labor_cost;
    SET overhead = NEW.overhead_cost;
    SET margin = NEW.profit_margin;

    SET harga_total = total_bahan + labor + overhead;

    -- Hitung harga final dengan margin (%)
    SET harga_total = ROUND(harga_total / (1 - margin), 2);

    -- Update harga produk
    UPDATE produk SET harga = harga_total WHERE produk_id = pid;

  END LOOP;

  CLOSE cur;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `pengguna_id` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `role` enum('Admin','Kasir','Karyawan Produksi','') NOT NULL,
  `is_archived` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`pengguna_id`, `nama`, `email`, `no_telp`, `password`, `role`, `is_archived`) VALUES
(1, 'Hisyam Al Firdaus', 'alfirdaus248@gmail.com', '085784209488', 'theboss', 'Admin', 0),
(3, 'kasir1', 'kasir@example.com', '', 'password', 'Kasir', 0),
(5, 'Billy Kitchen', 'cook@gmail.com', '08213124123', '123', 'Karyawan Produksi', 0),
(6, 'Aaam S', 'adam@gmail.com', '08621931287', 'password', 'Kasir', 0),
(7, 'test', '@gmail', '0283102', '123', 'Kasir', 1),
(8, 'Peter Parker', 'peter.parker@mcu.com', '074821323', 'spiderman', 'Karyawan Produksi', 0),
(9, 'John Doe', 'johndoe@gmail.com', '082362332', '123', 'Kasir', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `pesanan_id` int(11) NOT NULL,
  `pengguna_id` int(11) NOT NULL,
  `tanggal_pesanan` timestamp NOT NULL DEFAULT current_timestamp(),
  `harga_pesanan` int(11) NOT NULL,
  `total_bayar` int(11) NOT NULL,
  `metode_pembayaran` enum('Tunai','Transfer','QRIS') DEFAULT NULL,
  `status_pesanan` enum('Belum Dibayar','Sudah Dibayar') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`pesanan_id`, `pengguna_id`, `tanggal_pesanan`, `harga_pesanan`, `total_bayar`, `metode_pembayaran`, `status_pesanan`) VALUES
(12, 1, '0000-00-00 00:00:00', 30100, 32000, 'Tunai', 'Sudah Dibayar'),
(13, 1, '2025-06-03 00:54:07', 30100, 30100, 'QRIS', 'Sudah Dibayar'),
(14, 1, '2025-06-03 00:52:00', 7600, 7600, 'Transfer', 'Sudah Dibayar'),
(19, 1, '2025-06-07 08:40:27', 26050, 26050, 'Transfer', 'Sudah Dibayar'),
(22, 1, '2025-06-09 04:19:32', 17149, 17200, 'Transfer', 'Sudah Dibayar');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `produk_id` int(11) NOT NULL,
  `nama_produk` varchar(20) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `stok_produk` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `is_archived` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`produk_id`, `nama_produk`, `deskripsi`, `kategori_id`, `stok_produk`, `harga`, `is_archived`) VALUES
(2, 'Roti Tawar', 'Roti polos tanpa isian, cocok untuk sarapan atau sandwich.', 5, 8, 6250, 0),
(3, 'Brownies Kukus', 'Kue coklat lembut dan manis dengan tekstur basah.', 5, 11, 5200, 0),
(4, 'Pancake', 'good for breakfasts', 5, 2, 0, 0),
(5, 'sandwich', '', 5, 7, 6250, 0),
(6, 'kue enak pol', '', 5, 0, 6250, 1),
(7, 'Crossaint', 'french', 4, 0, 7740, 1);

-- --------------------------------------------------------

--
-- Table structure for table `resep`
--

CREATE TABLE `resep` (
  `resep_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `bahan_id` int(11) NOT NULL,
  `jumlah_bahan` decimal(10,2) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `harga_bahan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resep`
--

INSERT INTO `resep` (`resep_id`, `produk_id`, `bahan_id`, `jumlah_bahan`, `satuan`, `harga_bahan`) VALUES
(2, 2, 1, 4.00, 'gram', 500),
(8, 2, 5, 2.00, 'gram', 250),
(14, 5, 4, 1.00, 'gram', 500),
(15, 5, 5, 1.00, 'gram', 250),
(16, 6, 4, 1.00, 'gram', 500),
(17, 6, 5, 1.00, 'gram', 250),
(18, 7, 1, 5.00, 'gram', 500),
(19, 7, 5, 3.00, 'gram', 250),
(20, 7, 2, 1.00, 'gram', 120),
(21, 3, 2, 2.00, 'gram', 120);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan`
--
ALTER TABLE `bahan`
  ADD PRIMARY KEY (`bahan_id`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `fk_detail_pesanan` (`pesanan_id`);

--
-- Indexes for table `kategori_produk`
--
ALTER TABLE `kategori_produk`
  ADD PRIMARY KEY (`kategori_id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`pengguna_id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`pesanan_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`produk_id`);

--
-- Indexes for table `resep`
--
ALTER TABLE `resep`
  ADD PRIMARY KEY (`resep_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahan`
--
ALTER TABLE `bahan`
  MODIFY `bahan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `kategori_produk`
--
ALTER TABLE `kategori_produk`
  MODIFY `kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `pengguna_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `pesanan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `produk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `resep`
--
ALTER TABLE `resep`
  MODIFY `resep_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`pesanan_id`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
