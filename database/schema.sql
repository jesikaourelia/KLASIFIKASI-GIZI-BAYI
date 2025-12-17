-- Database: db_gizi_bayi
-- Sistem Klasifikasi Status Gizi Bayi dengan K-NN

CREATE DATABASE IF NOT EXISTS `db_gizi_bayi` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_gizi_bayi`;

-- Tabel Data Bayi
-- Catatan: Data user sekarang disimpan di file config/users.php, bukan di database
CREATE TABLE IF NOT EXISTS `tbl_data_bayi` (
  `id_bayi` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_bayi` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L','P') NOT NULL,
  `usia_bulan` INT(3) NOT NULL,
  `berat_badan` FLOAT(5,2) NOT NULL,
  `tinggi_badan` FLOAT(5,2) NOT NULL,
  `tanggal_input` DATE NOT NULL,
  `id_user_input` INT(11) DEFAULT NULL COMMENT 'ID user dari file config/users.php',
  PRIMARY KEY (`id_bayi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Dataset Latih (Training Data)
CREATE TABLE IF NOT EXISTS `tbl_dataset_latih` (
  `id_dataset` INT(11) NOT NULL AUTO_INCREMENT,
  `bb` FLOAT(5,2) NOT NULL COMMENT 'Berat Badan (kg)',
  `tb` FLOAT(5,2) NOT NULL COMMENT 'Tinggi Badan (cm)',
  `usia` INT(3) NOT NULL COMMENT 'Usia (bulan)',
  `jenis_kelamin` ENUM('L','P') NOT NULL,
  `status_gizi` ENUM('Gizi Baik','Gizi Kurang','Stunting','Obesitas') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dataset`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Hasil Klasifikasi
CREATE TABLE IF NOT EXISTS `tbl_klasifikasi` (
  `id_klasifikasi` INT(11) NOT NULL AUTO_INCREMENT,
  `id_bayi` INT(11) NOT NULL,
  `bb_u` FLOAT(8,4) DEFAULT NULL COMMENT 'Z-Score BB/U',
  `tb_u` FLOAT(8,4) DEFAULT NULL COMMENT 'Z-Score TB/U',
  `bb_tb` FLOAT(8,4) DEFAULT NULL COMMENT 'Z-Score BB/TB',
  `imt_u` FLOAT(8,4) DEFAULT NULL COMMENT 'Z-Score IMT/U',
  `status_gizi` ENUM('Gizi Baik','Gizi Kurang','Stunting','Obesitas') NOT NULL,
  `k_value` INT(3) DEFAULT 5 COMMENT 'Nilai k yang digunakan',
  `tanggal_klasifikasi` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_klasifikasi`),
  FOREIGN KEY (`id_bayi`) REFERENCES `tbl_data_bayi`(`id_bayi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Confusion Matrix (Evaluasi Model)
CREATE TABLE IF NOT EXISTS `tbl_confusion_matrix` (
  `id_confusion` INT(11) NOT NULL AUTO_INCREMENT,
  `tp` INT(11) DEFAULT 0 COMMENT 'True Positive',
  `tn` INT(11) DEFAULT 0 COMMENT 'True Negative',
  `fp` INT(11) DEFAULT 0 COMMENT 'False Positive',
  `fn` INT(11) DEFAULT 0 COMMENT 'False Negative',
  `akurasi` FLOAT(5,4) DEFAULT 0,
  `precision` FLOAT(5,4) DEFAULT 0,
  `recall` FLOAT(5,4) DEFAULT 0,
  `f1_score` FLOAT(5,4) DEFAULT 0,
  `tanggal_evaluasi` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_confusion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Catatan: Data user sekarang disimpan di file config/users.php
-- Tidak perlu insert data user ke database

-- Insert Sample Dataset Latih (Training Data)
-- Data contoh untuk testing
INSERT INTO `tbl_dataset_latih` (`bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`) VALUES
-- Gizi Baik
(8.5, 70, 12, 'L', 'Gizi Baik'),
(9.0, 72, 12, 'P', 'Gizi Baik'),
(10.5, 75, 18, 'L', 'Gizi Baik'),
(9.8, 73, 18, 'P', 'Gizi Baik'),
(12.0, 80, 24, 'L', 'Gizi Baik'),
(11.5, 78, 24, 'P', 'Gizi Baik'),
(13.5, 85, 30, 'L', 'Gizi Baik'),
(12.8, 83, 30, 'P', 'Gizi Baik'),
-- Gizi Kurang
(6.5, 65, 12, 'L', 'Gizi Kurang'),
(6.0, 63, 12, 'P', 'Gizi Kurang'),
(7.5, 70, 18, 'L', 'Gizi Kurang'),
(7.0, 68, 18, 'P', 'Gizi Kurang'),
(8.5, 75, 24, 'L', 'Gizi Kurang'),
(8.0, 73, 24, 'P', 'Gizi Kurang'),
-- Stunting
(8.0, 65, 12, 'L', 'Stunting'),
(7.5, 63, 12, 'P', 'Stunting'),
(9.5, 70, 18, 'L', 'Stunting'),
(9.0, 68, 18, 'P', 'Stunting'),
(10.5, 75, 24, 'L', 'Stunting'),
(10.0, 73, 24, 'P', 'Stunting'),
(11.5, 78, 30, 'L', 'Stunting'),
(11.0, 76, 30, 'P', 'Stunting'),
-- Obesitas
(12.5, 70, 12, 'L', 'Obesitas'),
(12.0, 68, 12, 'P', 'Obesitas'),
(14.5, 75, 18, 'L', 'Obesitas'),
(14.0, 73, 18, 'P', 'Obesitas'),
(16.5, 80, 24, 'L', 'Obesitas'),
(16.0, 78, 24, 'P', 'Obesitas'),
(18.5, 85, 30, 'L', 'Obesitas'),
(18.0, 83, 30, 'P', 'Obesitas');

