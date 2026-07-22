-- phpMyAdmin SQL Dump
-- Database: `artis`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir') NOT NULL DEFAULT 'kasir',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Default data for `users` (password is 'password123' hashed with bcrypt)
--
INSERT INTO `users` (`username`, `password`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('kasir1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_pengeluaran`
--

CREATE TABLE `kategori_pengeluaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Default data for `kategori_pengeluaran`
--
INSERT INTO `kategori_pengeluaran` (`nama_kategori`) VALUES
('Bahan Baku'),
('Operasional'),
('Gaji'),
('Sewa'),
('Listrik & Air'),
('Peralatan'),
('Lain-lain');

-- --------------------------------------------------------

--
-- Table structure for table `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `metode_bayar` enum('Cash','Transfer','QRIS') NOT NULL,
  `bukti_nota` varchar(255) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `kategori_id` (`kategori_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `fk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_pengeluaran` (`id`),
  CONSTRAINT `fk_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Default data for `pengeluaran`
--
INSERT INTO `pengeluaran` (`tanggal`, `kategori_id`, `keterangan`, `jumlah`, `metode_bayar`, `created_by`) VALUES
(DATE(NOW() - INTERVAL 2 DAY), 1, 'Beli biji kopi arabika 5kg', 750000, 'Transfer', 1),
(DATE(NOW() - INTERVAL 1 DAY), 2, 'Beli sabun cuci dan tisu', 50000, 'Cash', 2),
(DATE(NOW()), 1, 'Susu UHT 10 liter', 180000, 'QRIS', 2),
(DATE(NOW()), 5, 'Bayar listrik bulan ini', 500000, 'Transfer', 1),
(DATE(NOW() - INTERVAL 5 DAY), 4, 'Sewa ruko bulan ini', 2000000, 'Transfer', 1),
(DATE(NOW() - INTERVAL 3 DAY), 6, 'Beli mesin kasir baru', 1500000, 'Transfer', 1),
(DATE(NOW()), 7, 'Biaya kebersihan lingkungan', 30000, 'Cash', 2);

COMMIT;
