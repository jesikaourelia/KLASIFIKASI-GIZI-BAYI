-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_gizi_bayi
CREATE DATABASE IF NOT EXISTS `db_gizi_bayi` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `db_gizi_bayi`;

-- Dumping structure for procedure db_gizi_bayi.sp_get_dataset_by_gender
DELIMITER //
CREATE PROCEDURE `sp_get_dataset_by_gender`(
    IN p_jenis_kelamin CHAR(1)
)
BEGIN
    SELECT * FROM tbl_dataset_latih 
    WHERE jenis_kelamin = p_jenis_kelamin
    ORDER BY usia, bb, tb;
END//
DELIMITER ;

-- Dumping structure for procedure db_gizi_bayi.sp_get_statistik_dashboard
DELIMITER //
CREATE PROCEDURE `sp_get_statistik_dashboard`()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM tbl_data_bayi) as total_bayi,
        (SELECT COUNT(*) FROM tbl_klasifikasi) as total_klasifikasi,
        (SELECT COUNT(*) FROM tbl_dataset_latih) as total_dataset,
        (SELECT COUNT(DISTINCT status_gizi) FROM tbl_klasifikasi) as jumlah_status_gizi;
END//
DELIMITER ;

-- Dumping structure for table db_gizi_bayi.tbl_confusion_matrix
CREATE TABLE IF NOT EXISTS `tbl_confusion_matrix` (
  `id_confusion` int(11) NOT NULL AUTO_INCREMENT,
  `tp` int(11) DEFAULT 0 COMMENT 'True Positive',
  `tn` int(11) DEFAULT 0 COMMENT 'True Negative',
  `fp` int(11) DEFAULT 0 COMMENT 'False Positive',
  `fn` int(11) DEFAULT 0 COMMENT 'False Negative',
  `akurasi` float(5,4) DEFAULT 0.0000 COMMENT 'Akurasi model (0-1)',
  `precision` float(5,4) DEFAULT 0.0000 COMMENT 'Precision (0-1)',
  `recall` float(5,4) DEFAULT 0.0000 COMMENT 'Recall (0-1)',
  `f1_score` float(5,4) DEFAULT 0.0000 COMMENT 'F1-Score (0-1)',
  `k_value` int(3) DEFAULT 5 COMMENT 'Nilai k yang digunakan',
  `total_samples` int(11) DEFAULT 0 COMMENT 'Jumlah sample yang diuji',
  `tanggal_evaluasi` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_confusion`),
  KEY `idx_tanggal` (`tanggal_evaluasi`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_gizi_bayi.tbl_confusion_matrix: ~4 rows (approximately)
INSERT INTO `tbl_confusion_matrix` (`id_confusion`, `tp`, `tn`, `fp`, `fn`, `akurasi`, `precision`, `recall`, `f1_score`, `k_value`, `total_samples`, `tanggal_evaluasi`) VALUES
	(1, 20, 60, 0, 0, 1.0000, 1.0000, 1.0000, 1.0000, 5, 0, '2025-12-04 09:40:56'),
	(2, 20, 60, 0, 0, 1.0000, 1.0000, 1.0000, 1.0000, 5, 0, '2025-12-04 09:41:04'),
	(3, 19, 59, 1, 1, 0.9750, 0.9167, 0.9500, 0.9222, 5, 0, '2025-12-04 09:42:11'),
	(4, 20, 60, 0, 0, 1.0000, 1.0000, 1.0000, 1.0000, 5, 0, '2025-12-04 09:43:05');

-- Dumping structure for table db_gizi_bayi.tbl_dataset_latih
CREATE TABLE IF NOT EXISTS `tbl_dataset_latih` (
  `id_dataset` int(11) NOT NULL AUTO_INCREMENT,
  `bb` float(5,2) NOT NULL COMMENT 'Berat Badan (kg)',
  `tb` float(5,2) NOT NULL COMMENT 'Tinggi Badan (cm)',
  `usia` int(3) NOT NULL COMMENT 'Usia (bulan)',
  `jenis_kelamin` enum('L','P') NOT NULL,
  `status_gizi` enum('Gizi Baik','Gizi Kurang','Stunting','Obesitas') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_dataset`),
  KEY `idx_jenis_kelamin` (`jenis_kelamin`),
  KEY `idx_status_gizi` (`status_gizi`),
  KEY `idx_usia` (`usia`)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_gizi_bayi.tbl_dataset_latih: ~98 rows (approximately)
INSERT INTO `tbl_dataset_latih` (`id_dataset`, `bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`, `created_at`, `updated_at`) VALUES
	(1, 7.50, 65.00, 6, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(2, 8.00, 67.00, 8, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(3, 8.50, 70.00, 10, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(4, 9.00, 72.00, 12, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(5, 9.50, 74.00, 14, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(6, 10.00, 76.00, 16, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(7, 10.50, 78.00, 18, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(8, 11.00, 80.00, 20, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(9, 11.50, 82.00, 22, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(10, 12.00, 84.00, 24, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(11, 12.50, 86.00, 26, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(12, 13.00, 88.00, 28, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(13, 13.50, 90.00, 30, 'L', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(14, 7.00, 63.00, 6, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(15, 7.50, 65.00, 8, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(16, 8.00, 67.00, 10, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(17, 8.50, 69.00, 12, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(18, 9.00, 71.00, 14, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(19, 9.50, 73.00, 16, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(20, 10.00, 75.00, 18, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(21, 10.50, 77.00, 20, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(22, 11.00, 79.00, 22, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(23, 11.50, 81.00, 24, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(24, 12.00, 83.00, 26, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(25, 12.50, 85.00, 28, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(26, 13.00, 87.00, 30, 'P', 'Gizi Baik', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(27, 6.00, 63.00, 6, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(28, 6.50, 65.00, 8, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(29, 7.00, 67.00, 10, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(30, 7.50, 69.00, 12, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(31, 8.00, 71.00, 14, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(32, 8.50, 73.00, 16, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(33, 9.00, 75.00, 18, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(34, 9.50, 77.00, 20, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(35, 10.00, 79.00, 22, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(36, 10.50, 81.00, 24, 'L', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(37, 5.50, 61.00, 6, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(38, 6.00, 63.00, 8, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(39, 6.50, 65.00, 10, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(40, 7.00, 67.00, 12, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(41, 7.50, 69.00, 14, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(42, 8.00, 71.00, 16, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(43, 8.50, 73.00, 18, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(44, 9.00, 75.00, 20, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(45, 9.50, 77.00, 22, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(46, 10.00, 79.00, 24, 'P', 'Gizi Kurang', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(47, 7.00, 60.00, 6, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(48, 7.50, 62.00, 8, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(49, 8.00, 64.00, 10, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(50, 8.50, 66.00, 12, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(51, 9.00, 68.00, 14, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(52, 9.50, 70.00, 16, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(53, 10.00, 72.00, 18, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(54, 10.50, 74.00, 20, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(55, 11.00, 76.00, 22, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(56, 11.50, 78.00, 24, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(57, 12.00, 80.00, 26, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(58, 12.50, 82.00, 28, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(59, 13.00, 84.00, 30, 'L', 'Stunting', '2025-11-13 03:37:39', '2025-11-13 03:37:39'),
	(60, 6.50, 58.00, 6, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(61, 7.00, 60.00, 8, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(62, 7.50, 62.00, 10, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(63, 8.00, 64.00, 12, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(64, 8.50, 66.00, 14, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(65, 9.00, 68.00, 16, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(66, 9.50, 70.00, 18, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(67, 10.00, 72.00, 20, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(68, 10.50, 74.00, 22, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(69, 11.00, 76.00, 24, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(70, 11.50, 78.00, 26, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(71, 12.00, 80.00, 28, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(72, 12.50, 82.00, 30, 'P', 'Stunting', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(73, 9.00, 65.00, 6, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(74, 9.50, 67.00, 8, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(75, 10.00, 69.00, 10, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(76, 10.50, 71.00, 12, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(77, 11.50, 73.00, 14, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(78, 12.00, 75.00, 16, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(79, 13.00, 77.00, 18, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(80, 13.50, 79.00, 20, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(81, 14.50, 81.00, 22, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(82, 15.50, 83.00, 24, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(83, 16.50, 85.00, 26, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(84, 17.50, 87.00, 28, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(85, 18.50, 89.00, 30, 'L', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(86, 8.50, 63.00, 6, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(87, 9.00, 65.00, 8, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(88, 9.50, 67.00, 10, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(89, 10.00, 69.00, 12, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(90, 11.00, 71.00, 14, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(91, 11.50, 73.00, 16, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(92, 12.50, 75.00, 18, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(93, 13.00, 77.00, 20, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(94, 14.00, 79.00, 22, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(95, 15.00, 81.00, 24, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(96, 16.00, 83.00, 26, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(97, 17.00, 85.00, 28, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(98, 18.00, 87.00, 30, 'P', 'Obesitas', '2025-11-13 03:37:40', '2025-11-13 03:37:40');

-- Dumping structure for table db_gizi_bayi.tbl_data_bayi
CREATE TABLE IF NOT EXISTS `tbl_data_bayi` (
  `id_bayi` int(11) NOT NULL AUTO_INCREMENT,
  `nama_bayi` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL COMMENT 'L=Laki-laki, P=Perempuan',
  `usia_bulan` int(3) NOT NULL COMMENT 'Usia dalam bulan (1-60)',
  `berat_badan` float(5,2) NOT NULL COMMENT 'Berat badan dalam kg',
  `tinggi_badan` float(5,2) NOT NULL COMMENT 'Tinggi badan dalam cm',
  `tanggal_input` date NOT NULL,
  `id_user_input` int(11) DEFAULT NULL COMMENT 'ID user dari file config/users.php',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_bayi`),
  KEY `idx_tanggal_input` (`tanggal_input`),
  KEY `idx_jenis_kelamin` (`jenis_kelamin`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_gizi_bayi.tbl_data_bayi: ~4 rows (approximately)
INSERT INTO `tbl_data_bayi` (`id_bayi`, `nama_bayi`, `jenis_kelamin`, `usia_bulan`, `berat_badan`, `tinggi_badan`, `tanggal_input`, `id_user_input`, `created_at`, `updated_at`) VALUES
	(1, 'Ahmad Fauzi', 'L', 12, 9.50, 72.00, '2025-11-13', NULL, '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(2, 'Siti Nurhaliza', 'P', 18, 10.20, 75.00, '2025-11-13', NULL, '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(3, 'Budi Santoso', 'L', 24, 12.50, 84.00, '2025-11-13', NULL, '2025-11-13 03:37:40', '2025-11-13 03:37:40'),
	(4, 'Dewi Lestari', 'P', 30, 13.20, 87.00, '2025-11-13', NULL, '2025-11-13 03:37:40', '2025-11-13 03:37:40');

-- Dumping structure for table db_gizi_bayi.tbl_klasifikasi
CREATE TABLE IF NOT EXISTS `tbl_klasifikasi` (
  `id_klasifikasi` int(11) NOT NULL AUTO_INCREMENT,
  `id_bayi` int(11) NOT NULL,
  `bb_u` float(8,4) DEFAULT NULL COMMENT 'Z-Score BB/U',
  `tb_u` float(8,4) DEFAULT NULL COMMENT 'Z-Score TB/U',
  `bb_tb` float(8,4) DEFAULT NULL COMMENT 'Z-Score BB/TB',
  `imt_u` float(8,4) DEFAULT NULL COMMENT 'Z-Score IMT/U',
  `status_gizi` enum('Gizi Baik','Gizi Kurang','Stunting','Obesitas') NOT NULL,
  `k_value` int(3) DEFAULT 5 COMMENT 'Nilai k yang digunakan',
  `confidence` float(5,2) DEFAULT NULL COMMENT 'Tingkat kepercayaan (%)',
  `tanggal_klasifikasi` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_klasifikasi`),
  KEY `idx_id_bayi` (`id_bayi`),
  KEY `idx_status_gizi` (`status_gizi`),
  KEY `idx_tanggal` (`tanggal_klasifikasi`),
  CONSTRAINT `tbl_klasifikasi_ibfk_1` FOREIGN KEY (`id_bayi`) REFERENCES `tbl_data_bayi` (`id_bayi`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_gizi_bayi.tbl_klasifikasi: ~3 rows (approximately)
INSERT INTO `tbl_klasifikasi` (`id_klasifikasi`, `id_bayi`, `bb_u`, `tb_u`, `bb_tb`, `imt_u`, `status_gizi`, `k_value`, `confidence`, `tanggal_klasifikasi`) VALUES
	(1, 1, NULL, NULL, NULL, NULL, 'Gizi Baik', 5, 60.00, '2025-12-04 09:23:17'),
	(2, 3, NULL, NULL, NULL, NULL, 'Gizi Baik', 5, 60.00, '2025-12-04 10:01:54'),
	(3, 4, NULL, NULL, NULL, NULL, 'Gizi Baik', 5, 60.00, '2025-12-04 10:02:06'),
	(4, 2, NULL, NULL, NULL, NULL, 'Gizi Baik', 5, 60.00, '2025-12-04 10:02:12');

-- Dumping structure for view db_gizi_bayi.vw_data_bayi_lengkap
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `vw_data_bayi_lengkap` (
	`id_bayi` INT(11) NOT NULL,
	`nama_bayi` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_general_ci',
	`jenis_kelamin` ENUM('L','P') NOT NULL COMMENT 'L=Laki-laki, P=Perempuan' COLLATE 'utf8mb4_general_ci',
	`usia_bulan` INT(3) NOT NULL COMMENT 'Usia dalam bulan (1-60)',
	`berat_badan` FLOAT(5,2) NOT NULL COMMENT 'Berat badan dalam kg',
	`tinggi_badan` FLOAT(5,2) NOT NULL COMMENT 'Tinggi badan dalam cm',
	`tanggal_input` DATE NOT NULL,
	`id_user_input` INT(11) NULL COMMENT 'ID user dari file config/users.php',
	`created_at` TIMESTAMP NOT NULL,
	`updated_at` TIMESTAMP NOT NULL,
	`total_klasifikasi` BIGINT(21) NOT NULL,
	`klasifikasi_terakhir` DATETIME NULL,
	`status_gizi_terakhir` VARCHAR(1) NULL COLLATE 'utf8mb4_general_ci'
) ENGINE=MyISAM;

-- Dumping structure for view db_gizi_bayi.vw_statistik_klasifikasi
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `vw_statistik_klasifikasi` (
	`status_gizi` ENUM('Gizi Baik','Gizi Kurang','Stunting','Obesitas') NOT NULL COLLATE 'utf8mb4_general_ci',
	`jumlah` BIGINT(21) NOT NULL,
	`persentase` DECIMAL(26,2) NULL,
	`avg_confidence` DOUBLE(9,6) NULL,
	`terakhir_klasifikasi` DATETIME NULL
) ENGINE=MyISAM;

-- Dumping structure for trigger db_gizi_bayi.trg_update_timestamp_klasifikasi
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER IF NOT EXISTS `trg_update_timestamp_klasifikasi`
BEFORE INSERT ON `tbl_klasifikasi`
FOR EACH ROW
BEGIN
    SET NEW.tanggal_klasifikasi = NOW();
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `vw_data_bayi_lengkap`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `vw_data_bayi_lengkap` AS SELECT 
    b.*,
    COUNT(k.id_klasifikasi) as total_klasifikasi,
    MAX(k.tanggal_klasifikasi) as klasifikasi_terakhir,
    (SELECT status_gizi FROM tbl_klasifikasi WHERE id_bayi = b.id_bayi ORDER BY tanggal_klasifikasi DESC LIMIT 1) as status_gizi_terakhir
FROM tbl_data_bayi b
LEFT JOIN tbl_klasifikasi k ON b.id_bayi = k.id_bayi
GROUP BY b.id_bayi ;

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `vw_statistik_klasifikasi`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `vw_statistik_klasifikasi` AS SELECT 
    k.status_gizi,
    COUNT(*) as jumlah,
    ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM tbl_klasifikasi), 2) as persentase,
    AVG(k.confidence) as avg_confidence,
    MAX(k.tanggal_klasifikasi) as terakhir_klasifikasi
FROM tbl_klasifikasi k
GROUP BY k.status_gizi ;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
