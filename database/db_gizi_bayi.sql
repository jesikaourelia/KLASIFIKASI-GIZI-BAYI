db_gizi_bayi-- =====================================================
-- DATABASE: db_gizi_bayi
-- Sistem Klasifikasi Status Gizi Bayi dengan K-NN
-- =====================================================

-- Hapus database jika sudah ada (HATI-HATI!)
-- DROP DATABASE IF EXISTS `db_gizi_bayi`;

-- Buat database baru
CREATE DATABASE IF NOT EXISTS `db_gizi_bayi` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;

USE `db_gizi_bayi`;

-- =====================================================
-- TABEL: tbl_data_bayi
-- Menyimpan data antropometri bayi
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_data_bayi` (
  `id_bayi` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_bayi` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L','P') NOT NULL COMMENT 'L=Laki-laki, P=Perempuan',
  `usia_bulan` INT(3) NOT NULL COMMENT 'Usia dalam bulan (1-60)',
  `berat_badan` FLOAT(5,2) NOT NULL COMMENT 'Berat badan dalam kg',
  `tinggi_badan` FLOAT(5,2) NOT NULL COMMENT 'Tinggi badan dalam cm',
  `tanggal_input` DATE NOT NULL,
  `id_user_input` INT(11) DEFAULT NULL COMMENT 'ID user dari file config/users.php',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_bayi`),
  INDEX `idx_tanggal_input` (`tanggal_input`),
  INDEX `idx_jenis_kelamin` (`jenis_kelamin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- TABEL: tbl_dataset_latih
-- Dataset training untuk algoritma K-NN
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_dataset_latih` (
  `id_dataset` INT(11) NOT NULL AUTO_INCREMENT,
  `bb` FLOAT(5,2) NOT NULL COMMENT 'Berat Badan (kg)',
  `tb` FLOAT(5,2) NOT NULL COMMENT 'Tinggi Badan (cm)',
  `usia` INT(3) NOT NULL COMMENT 'Usia (bulan)',
  `jenis_kelamin` ENUM('L','P') NOT NULL,
  `status_gizi` ENUM('Gizi Baik','Gizi Kurang','Stunting','Obesitas') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dataset`),
  INDEX `idx_jenis_kelamin` (`jenis_kelamin`),
  INDEX `idx_status_gizi` (`status_gizi`),
  INDEX `idx_usia` (`usia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- TABEL: tbl_klasifikasi
-- Menyimpan hasil klasifikasi K-NN
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_klasifikasi` (
  `id_klasifikasi` INT(11) NOT NULL AUTO_INCREMENT,
  `id_bayi` INT(11) NOT NULL,
  `bb_u` FLOAT(8,4) DEFAULT NULL COMMENT 'Z-Score BB/U',
  `tb_u` FLOAT(8,4) DEFAULT NULL COMMENT 'Z-Score TB/U',
  `bb_tb` FLOAT(8,4) DEFAULT NULL COMMENT 'Z-Score BB/TB',
  `imt_u` FLOAT(8,4) DEFAULT NULL COMMENT 'Z-Score IMT/U',
  `status_gizi` ENUM('Gizi Baik','Gizi Kurang','Stunting','Obesitas') NOT NULL,
  `k_value` INT(3) DEFAULT 5 COMMENT 'Nilai k yang digunakan',
  `confidence` FLOAT(5,2) DEFAULT NULL COMMENT 'Tingkat kepercayaan (%)',
  `tanggal_klasifikasi` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_klasifikasi`),
  INDEX `idx_id_bayi` (`id_bayi`),
  INDEX `idx_status_gizi` (`status_gizi`),
  INDEX `idx_tanggal` (`tanggal_klasifikasi`),
  FOREIGN KEY (`id_bayi`) REFERENCES `tbl_data_bayi`(`id_bayi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- TABEL: tbl_confusion_matrix
-- Hasil evaluasi model (Confusion Matrix)
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_confusion_matrix` (
  `id_confusion` INT(11) NOT NULL AUTO_INCREMENT,
  `tp` INT(11) DEFAULT 0 COMMENT 'True Positive',
  `tn` INT(11) DEFAULT 0 COMMENT 'True Negative',
  `fp` INT(11) DEFAULT 0 COMMENT 'False Positive',
  `fn` INT(11) DEFAULT 0 COMMENT 'False Negative',
  `akurasi` FLOAT(5,4) DEFAULT 0 COMMENT 'Akurasi model (0-1)',
  `precision` FLOAT(5,4) DEFAULT 0 COMMENT 'Precision (0-1)',
  `recall` FLOAT(5,4) DEFAULT 0 COMMENT 'Recall (0-1)',
  `f1_score` FLOAT(5,4) DEFAULT 0 COMMENT 'F1-Score (0-1)',
  `k_value` INT(3) DEFAULT 5 COMMENT 'Nilai k yang digunakan',
  `total_samples` INT(11) DEFAULT 0 COMMENT 'Jumlah sample yang diuji',
  `tanggal_evaluasi` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_confusion`),
  INDEX `idx_tanggal` (`tanggal_evaluasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- INSERT DATA SAMPLE: tbl_dataset_latih
-- Dataset training untuk testing
-- =====================================================

-- Gizi Baik - Laki-laki
INSERT INTO `tbl_dataset_latih` (`bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`) VALUES
-- Usia 6-12 bulan
(7.5, 65, 6, 'L', 'Gizi Baik'),
(8.0, 67, 8, 'L', 'Gizi Baik'),
(8.5, 70, 10, 'L', 'Gizi Baik'),
(9.0, 72, 12, 'L', 'Gizi Baik'),
-- Usia 13-18 bulan
(9.5, 74, 14, 'L', 'Gizi Baik'),
(10.0, 76, 16, 'L', 'Gizi Baik'),
(10.5, 78, 18, 'L', 'Gizi Baik'),
-- Usia 19-24 bulan
(11.0, 80, 20, 'L', 'Gizi Baik'),
(11.5, 82, 22, 'L', 'Gizi Baik'),
(12.0, 84, 24, 'L', 'Gizi Baik'),
-- Usia 25-30 bulan
(12.5, 86, 26, 'L', 'Gizi Baik'),
(13.0, 88, 28, 'L', 'Gizi Baik'),
(13.5, 90, 30, 'L', 'Gizi Baik');

-- Gizi Baik - Perempuan
INSERT INTO `tbl_dataset_latih` (`bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`) VALUES
-- Usia 6-12 bulan
(7.0, 63, 6, 'P', 'Gizi Baik'),
(7.5, 65, 8, 'P', 'Gizi Baik'),
(8.0, 67, 10, 'P', 'Gizi Baik'),
(8.5, 69, 12, 'P', 'Gizi Baik'),
-- Usia 13-18 bulan
(9.0, 71, 14, 'P', 'Gizi Baik'),
(9.5, 73, 16, 'P', 'Gizi Baik'),
(10.0, 75, 18, 'P', 'Gizi Baik'),
-- Usia 19-24 bulan
(10.5, 77, 20, 'P', 'Gizi Baik'),
(11.0, 79, 22, 'P', 'Gizi Baik'),
(11.5, 81, 24, 'P', 'Gizi Baik'),
-- Usia 25-30 bulan
(12.0, 83, 26, 'P', 'Gizi Baik'),
(12.5, 85, 28, 'P', 'Gizi Baik'),
(13.0, 87, 30, 'P', 'Gizi Baik');

-- Gizi Kurang - Laki-laki
INSERT INTO `tbl_dataset_latih` (`bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`) VALUES
(6.0, 63, 6, 'L', 'Gizi Kurang'),
(6.5, 65, 8, 'L', 'Gizi Kurang'),
(7.0, 67, 10, 'L', 'Gizi Kurang'),
(7.5, 69, 12, 'L', 'Gizi Kurang'),
(8.0, 71, 14, 'L', 'Gizi Kurang'),
(8.5, 73, 16, 'L', 'Gizi Kurang'),
(9.0, 75, 18, 'L', 'Gizi Kurang'),
(9.5, 77, 20, 'L', 'Gizi Kurang'),
(10.0, 79, 22, 'L', 'Gizi Kurang'),
(10.5, 81, 24, 'L', 'Gizi Kurang');

-- Gizi Kurang - Perempuan
INSERT INTO `tbl_dataset_latih` (`bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`) VALUES
(5.5, 61, 6, 'P', 'Gizi Kurang'),
(6.0, 63, 8, 'P', 'Gizi Kurang'),
(6.5, 65, 10, 'P', 'Gizi Kurang'),
(7.0, 67, 12, 'P', 'Gizi Kurang'),
(7.5, 69, 14, 'P', 'Gizi Kurang'),
(8.0, 71, 16, 'P', 'Gizi Kurang'),
(8.5, 73, 18, 'P', 'Gizi Kurang'),
(9.0, 75, 20, 'P', 'Gizi Kurang'),
(9.5, 77, 22, 'P', 'Gizi Kurang'),
(10.0, 79, 24, 'P', 'Gizi Kurang');

-- Stunting - Laki-laki
INSERT INTO `tbl_dataset_latih` (`bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`) VALUES
(7.0, 60, 6, 'L', 'Stunting'),
(7.5, 62, 8, 'L', 'Stunting'),
(8.0, 64, 10, 'L', 'Stunting'),
(8.5, 66, 12, 'L', 'Stunting'),
(9.0, 68, 14, 'L', 'Stunting'),
(9.5, 70, 16, 'L', 'Stunting'),
(10.0, 72, 18, 'L', 'Stunting'),
(10.5, 74, 20, 'L', 'Stunting'),
(11.0, 76, 22, 'L', 'Stunting'),
(11.5, 78, 24, 'L', 'Stunting'),
(12.0, 80, 26, 'L', 'Stunting'),
(12.5, 82, 28, 'L', 'Stunting'),
(13.0, 84, 30, 'L', 'Stunting');

-- Stunting - Perempuan
INSERT INTO `tbl_dataset_latih` (`bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`) VALUES
(6.5, 58, 6, 'P', 'Stunting'),
(7.0, 60, 8, 'P', 'Stunting'),
(7.5, 62, 10, 'P', 'Stunting'),
(8.0, 64, 12, 'P', 'Stunting'),
(8.5, 66, 14, 'P', 'Stunting'),
(9.0, 68, 16, 'P', 'Stunting'),
(9.5, 70, 18, 'P', 'Stunting'),
(10.0, 72, 20, 'P', 'Stunting'),
(10.5, 74, 22, 'P', 'Stunting'),
(11.0, 76, 24, 'P', 'Stunting'),
(11.5, 78, 26, 'P', 'Stunting'),
(12.0, 80, 28, 'P', 'Stunting'),
(12.5, 82, 30, 'P', 'Stunting');

-- Obesitas - Laki-laki
INSERT INTO `tbl_dataset_latih` (`bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`) VALUES
(9.0, 65, 6, 'L', 'Obesitas'),
(9.5, 67, 8, 'L', 'Obesitas'),
(10.0, 69, 10, 'L', 'Obesitas'),
(10.5, 71, 12, 'L', 'Obesitas'),
(11.5, 73, 14, 'L', 'Obesitas'),
(12.0, 75, 16, 'L', 'Obesitas'),
(13.0, 77, 18, 'L', 'Obesitas'),
(13.5, 79, 20, 'L', 'Obesitas'),
(14.5, 81, 22, 'L', 'Obesitas'),
(15.5, 83, 24, 'L', 'Obesitas'),
(16.5, 85, 26, 'L', 'Obesitas'),
(17.5, 87, 28, 'L', 'Obesitas'),
(18.5, 89, 30, 'L', 'Obesitas');

-- Obesitas - Perempuan
INSERT INTO `tbl_dataset_latih` (`bb`, `tb`, `usia`, `jenis_kelamin`, `status_gizi`) VALUES
(8.5, 63, 6, 'P', 'Obesitas'),
(9.0, 65, 8, 'P', 'Obesitas'),
(9.5, 67, 10, 'P', 'Obesitas'),
(10.0, 69, 12, 'P', 'Obesitas'),
(11.0, 71, 14, 'P', 'Obesitas'),
(11.5, 73, 16, 'P', 'Obesitas'),
(12.5, 75, 18, 'P', 'Obesitas'),
(13.0, 77, 20, 'P', 'Obesitas'),
(14.0, 79, 22, 'P', 'Obesitas'),
(15.0, 81, 24, 'P', 'Obesitas'),
(16.0, 83, 26, 'P', 'Obesitas'),
(17.0, 85, 28, 'P', 'Obesitas'),
(18.0, 87, 30, 'P', 'Obesitas');

-- =====================================================
-- INSERT DATA SAMPLE: tbl_data_bayi (Optional)
-- Data contoh untuk testing
-- =====================================================
INSERT INTO `tbl_data_bayi` (`nama_bayi`, `jenis_kelamin`, `usia_bulan`, `berat_badan`, `tinggi_badan`, `tanggal_input`) VALUES
('Ahmad Fauzi', 'L', 12, 9.5, 72, CURDATE()),
('Siti Nurhaliza', 'P', 18, 10.2, 75, CURDATE()),
('Budi Santoso', 'L', 24, 12.5, 84, CURDATE()),
('Dewi Lestari', 'P', 30, 13.2, 87, CURDATE());

-- =====================================================
-- VIEW: vw_statistik_klasifikasi
-- View untuk statistik klasifikasi
-- =====================================================
CREATE OR REPLACE VIEW `vw_statistik_klasifikasi` AS
SELECT 
    k.status_gizi,
    COUNT(*) as jumlah,
    ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM tbl_klasifikasi), 2) as persentase,
    AVG(k.confidence) as avg_confidence,
    MAX(k.tanggal_klasifikasi) as terakhir_klasifikasi
FROM tbl_klasifikasi k
GROUP BY k.status_gizi;

-- =====================================================
-- VIEW: vw_data_bayi_lengkap
-- View untuk data bayi dengan informasi lengkap
-- =====================================================
CREATE OR REPLACE VIEW `vw_data_bayi_lengkap` AS
SELECT 
    b.*,
    COUNT(k.id_klasifikasi) as total_klasifikasi,
    MAX(k.tanggal_klasifikasi) as klasifikasi_terakhir,
    (SELECT status_gizi FROM tbl_klasifikasi WHERE id_bayi = b.id_bayi ORDER BY tanggal_klasifikasi DESC LIMIT 1) as status_gizi_terakhir
FROM tbl_data_bayi b
LEFT JOIN tbl_klasifikasi k ON b.id_bayi = k.id_bayi
GROUP BY b.id_bayi;

-- =====================================================
-- STORED PROCEDURE: sp_get_dataset_by_gender
-- Procedure untuk mengambil dataset berdasarkan jenis kelamin
-- =====================================================
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS `sp_get_dataset_by_gender`(
    IN p_jenis_kelamin CHAR(1)
)
BEGIN
    SELECT * FROM tbl_dataset_latih 
    WHERE jenis_kelamin = p_jenis_kelamin
    ORDER BY usia, bb, tb;
END //
DELIMITER ;

-- =====================================================
-- STORED PROCEDURE: sp_get_statistik_dashboard
-- Procedure untuk statistik dashboard
-- =====================================================
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS `sp_get_statistik_dashboard`()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM tbl_data_bayi) as total_bayi,
        (SELECT COUNT(*) FROM tbl_klasifikasi) as total_klasifikasi,
        (SELECT COUNT(*) FROM tbl_dataset_latih) as total_dataset,
        (SELECT COUNT(DISTINCT status_gizi) FROM tbl_klasifikasi) as jumlah_status_gizi;
END //
DELIMITER ;

-- =====================================================
-- TRIGGER: trg_update_timestamp_klasifikasi
-- Auto update timestamp saat klasifikasi
-- =====================================================
DELIMITER //
CREATE TRIGGER IF NOT EXISTS `trg_update_timestamp_klasifikasi`
BEFORE INSERT ON `tbl_klasifikasi`
FOR EACH ROW
BEGIN
    SET NEW.tanggal_klasifikasi = NOW();
END //
DELIMITER ;

-- =====================================================
-- Selesai
-- =====================================================
-- Total tabel: 4
-- Total view: 2
-- Total stored procedure: 2
-- Total trigger: 1
-- Total data sample: ~100+ records

