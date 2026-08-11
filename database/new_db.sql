-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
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


-- Dumping database structure for simr
CREATE DATABASE IF NOT EXISTS `simr` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `simr`;

-- Dumping structure for table simr.kategori_risiko
CREATE TABLE IF NOT EXISTS `kategori_risiko` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text,
  `warna_hex` varchar(7) DEFAULT '#6B7280',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.kategori_risiko: ~8 rows (approximately)
REPLACE INTO `kategori_risiko` (`id`, `kode`, `nama`, `deskripsi`, `warna_hex`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'ADM', 'Administratif', NULL, '#3B82F6', 1, '2026-05-11 08:41:21', '2026-05-11 08:41:21'),
	(2, 'OPS', 'Operasional', NULL, '#10B981', 1, '2026-05-11 08:41:21', '2026-05-11 08:41:21'),
	(3, 'KEU', 'Keuangan', NULL, '#F59E0B', 1, '2026-05-11 08:41:21', '2026-05-11 08:41:21'),
	(4, 'SDM', 'Sumber Daya Manusia', NULL, '#8B5CF6', 1, '2026-05-11 08:41:21', '2026-05-11 08:41:21'),
	(5, 'TI', 'Teknologi Informasi', NULL, '#EF4444', 1, '2026-05-11 08:41:21', '2026-05-11 08:41:21'),
	(6, 'HKM', 'Hukum & Kepatuhan', NULL, '#EC4899', 1, '2026-05-11 08:41:21', '2026-05-11 08:41:21'),
	(7, 'REP', 'Reputasi', NULL, '#F97316', 1, '2026-05-11 08:41:21', '2026-05-11 08:41:21'),
	(8, 'AKD', 'Akademik', NULL, '#06B6D4', 1, '2026-05-11 08:41:21', '2026-05-11 08:41:21');

-- Dumping structure for table simr.laporan
CREATE TABLE IF NOT EXISTS `laporan` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) NOT NULL,
  `jenis` enum('ringkasan_eksekutif','per_unit','per_kategori','tren_risiko','kinerja_mitigasi','custom') NOT NULL,
  `periode_awal` date NOT NULL,
  `periode_akhir` date NOT NULL,
  `unit_kerja_id` int unsigned DEFAULT NULL,
  `parameter` text,
  `file_pdf` varchar(255) DEFAULT NULL,
  `dibuat_oleh` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `dibuat_oleh` (`dibuat_oleh`),
  KEY `unit_kerja_id` (`unit_kerja_id`),
  CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`),
  CONSTRAINT `laporan_ibfk_2` FOREIGN KEY (`unit_kerja_id`) REFERENCES `unit_kerja` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.laporan: ~7 rows (approximately)
REPLACE INTO `laporan` (`id`, `judul`, `jenis`, `periode_awal`, `periode_akhir`, `unit_kerja_id`, `parameter`, `file_pdf`, `dibuat_oleh`, `created_at`) VALUES
	(1, 'Laporan Audit SIRM', 'per_kategori', '2026-05-01', '2026-06-13', NULL, '{"csrf_token":"fac0cbc1fdd0b4bd92f455aa05175192ef503beb3aeca91db7b1eebe9d95436f","judul":"Laporan Audit SIRM","jenis_laporan":"per_kategori","periode_awal":"2026-05-01","periode_akhir":"2026-06-13","unit_kerja_id":""}', NULL, 1, '2026-05-11 09:05:21'),
	(2, 'test', 'per_unit', '2026-03-02', '2026-06-04', NULL, '{"csrf_token":"ea28de621439ba779b8696032d18c9ec8deda7b7affa0e05b9626f76432d80d9","judul":"test","jenis_laporan":"per_unit","periode_awal":"2026-03-02","periode_akhir":"2026-06-04","unit_kerja_id":""}', NULL, 1, '2026-06-04 11:39:30'),
	(3, 'test', 'per_unit', '2026-03-02', '2026-06-04', NULL, '{"csrf_token":"ea28de621439ba779b8696032d18c9ec8deda7b7affa0e05b9626f76432d80d9","judul":"test","jenis_laporan":"risk_register_per_unit","periode_awal":"2026-03-02","periode_akhir":"2026-06-04","unit_kerja_id":"","report_template":"risk_register_per_unit"}', NULL, 1, '2026-06-04 11:40:10'),
	(4, 'test', 'ringkasan_eksekutif', '2026-03-02', '2026-06-04', NULL, '{"csrf_token":"ea28de621439ba779b8696032d18c9ec8deda7b7affa0e05b9626f76432d80d9","judul":"test","jenis_laporan":"profil_risiko_universitas","periode_awal":"2026-03-02","periode_akhir":"2026-06-04","unit_kerja_id":"","report_template":"profil_risiko_universitas"}', NULL, 1, '2026-06-04 11:40:33'),
	(5, 'test', 'custom', '2026-03-02', '2026-06-04', NULL, '{"csrf_token":"ea28de621439ba779b8696032d18c9ec8deda7b7affa0e05b9626f76432d80d9","judul":"test","jenis_laporan":"risk_heatmap","periode_awal":"2026-03-02","periode_akhir":"2026-06-04","unit_kerja_id":"","report_template":"risk_heatmap"}', NULL, 1, '2026-06-04 11:40:53'),
	(6, 'Laporan Audit SIRM', 'per_unit', '2026-05-01', '2026-06-08', NULL, '{"csrf_token":"aee792f2a5354f7096915167a797edd0208b8d66b1a7ff968992589441564b36","judul":"Laporan Audit SIRM","jenis_laporan":"risk_register_per_unit","periode_awal":"2026-05-01","periode_akhir":"2026-06-08","unit_kerja_id":"","report_template":"risk_register_per_unit"}', NULL, 1, '2026-06-08 14:32:36'),
	(7, 'Laporan Audit SIRM', 'ringkasan_eksekutif', '2026-05-01', '2026-06-08', NULL, '{"csrf_token":"aee792f2a5354f7096915167a797edd0208b8d66b1a7ff968992589441564b36","judul":"Laporan Audit SIRM","jenis_laporan":"profil_risiko_universitas","periode_awal":"2026-05-01","periode_akhir":"2026-06-08","unit_kerja_id":"","report_template":"profil_risiko_universitas"}', NULL, 1, '2026-06-08 14:33:16'),
	(8, 'Laporan Audit SIRM', 'custom', '2026-05-01', '2026-06-08', NULL, '{"csrf_token":"aee792f2a5354f7096915167a797edd0208b8d66b1a7ff968992589441564b36","judul":"Laporan Audit SIRM","jenis_laporan":"risk_heatmap","periode_awal":"2026-05-01","periode_akhir":"2026-06-08","unit_kerja_id":"","report_template":"risk_heatmap"}', NULL, 1, '2026-06-08 14:33:26');

-- Dumping structure for table simr.log_aktivitas
CREATE TABLE IF NOT EXISTS `log_aktivitas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `nama_user` varchar(100) DEFAULT NULL,
  `role_user` varchar(20) DEFAULT NULL,
  `aksi` varchar(100) NOT NULL,
  `tabel_target` varchar(50) DEFAULT NULL,
  `record_id` int unsigned DEFAULT NULL,
  `detail` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_user` (`user_id`),
  KEY `idx_log_tanggal` (`created_at`),
  CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.log_aktivitas: ~43 rows (approximately)
REPLACE INTO `log_aktivitas` (`id`, `user_id`, `nama_user`, `role_user`, `aksi`, `tabel_target`, `record_id`, `detail`, `ip_address`, `user_agent`, `created_at`) VALUES
	(1, 1, 'Administrator', 'admin', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:42:17'),
	(2, 1, 'Administrator', 'admin', 'create_user', 'users', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:43:44'),
	(3, 1, 'Administrator', 'admin', 'create_risiko', 'risiko', 6, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:51:22'),
	(4, 1, 'Administrator', 'admin', 'review_risiko', 'risiko', 6, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:51:26'),
	(5, 1, 'Administrator', 'admin', 'create_penilaian', 'penilaian_risiko', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:51:51'),
	(6, 2, 'Unit Kerja FT', 'unit_kerja', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:54:23'),
	(7, 2, 'Unit Kerja FT', 'unit_kerja', 'create_risiko', 'risiko', 7, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:56:29'),
	(8, 2, 'Unit Kerja FT', 'unit_kerja', 'create_penilaian', 'penilaian_risiko', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:57:42'),
	(9, 1, 'Administrator', 'admin', 'logout', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:59:19'),
	(10, 3, 'Pengelola Risiko', 'pengelola', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 08:59:21'),
	(11, 3, 'Pengelola Risiko', 'pengelola', 'logout', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 09:00:08'),
	(12, 4, 'Pimpinan UNP', 'pimpinan', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 09:00:11'),
	(13, 4, 'Pimpinan UNP', 'pimpinan', 'logout', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 09:00:25'),
	(14, 1, 'Administrator', 'admin', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 09:00:34'),
	(15, 1, 'Administrator', 'admin', 'setujui_risiko', 'risiko', 7, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 09:02:39'),
	(16, 1, 'Administrator', 'admin', 'create_mitigasi', 'mitigasi', 6, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 09:03:18'),
	(17, 1, 'Administrator', 'admin', 'create_pemantauan', 'pemantauan', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 09:04:30'),
	(18, 1, 'Administrator', 'admin', 'generate_laporan', 'laporan', 1, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-11 09:05:21'),
	(19, 1, 'Administrator', 'admin', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 11:33:01'),
	(20, 1, 'Administrator', 'admin', 'generate_laporan', 'laporan', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 11:39:30'),
	(21, 1, 'Administrator', 'admin', 'generate_laporan', 'laporan', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 11:40:10'),
	(22, 1, 'Administrator', 'admin', 'generate_laporan', 'laporan', 4, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 11:40:33'),
	(23, 1, 'Administrator', 'admin', 'generate_laporan', 'laporan', 5, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 11:40:53'),
	(24, 1, 'Administrator', 'admin', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:31:19'),
	(25, 1, 'Administrator', 'admin', 'logout', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:31:28'),
	(26, 1, 'Administrator', 'admin', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:32:02'),
	(27, 1, 'Administrator', 'admin', 'generate_laporan', 'laporan', 6, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:32:36'),
	(28, 1, 'Administrator', 'admin', 'generate_laporan', 'laporan', 7, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:33:16'),
	(29, 1, 'Administrator', 'admin', 'generate_laporan', 'laporan', 8, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:33:26'),
	(30, 1, 'Administrator', 'admin', 'logout', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:34:06'),
	(31, 2, 'Unit Kerja FT', 'unit_kerja', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:34:21'),
	(32, 2, 'Unit Kerja FT', 'unit_kerja', 'create_risiko', 'risiko', 8, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:35:06'),
	(33, 2, 'Unit Kerja FT', 'unit_kerja', 'create_penilaian', 'penilaian_risiko', 3, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:35:26'),
	(34, 2, 'Unit Kerja FT', 'unit_kerja', 'logout', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:35:47'),
	(35, 3, 'Pengelola Risiko', 'pengelola', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:35:57'),
	(36, 3, 'Pengelola Risiko', 'pengelola', 'setujui_risiko', 'risiko', 6, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:36:11'),
	(37, 3, 'Pengelola Risiko', 'pengelola', 'create_mitigasi', 'mitigasi', 7, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:36:39'),
	(38, 3, 'Pengelola Risiko', 'pengelola', 'create_pemantauan', 'pemantauan', 2, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:37:05'),
	(39, 3, 'Pengelola Risiko', 'pengelola', 'logout', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:37:15'),
	(40, 4, 'Pimpinan UNP', 'pimpinan', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:37:24'),
	(41, 4, 'Pimpinan UNP', 'pimpinan', 'setujui_risiko', 'risiko', 8, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:37:36'),
	(42, 4, 'Pimpinan UNP', 'pimpinan', 'logout', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:37:44'),
	(43, 2, 'Unit Kerja FT', 'unit_kerja', 'login', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:37:55'),
	(44, 2, 'Unit Kerja FT', 'unit_kerja', 'logout', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:38:15');

-- Dumping structure for table simr.mitigasi
CREATE TABLE IF NOT EXISTS `mitigasi` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `risiko_id` int unsigned NOT NULL,
  `jenis_pengendalian` enum('preventif','korektif','detektif','direktif') NOT NULL,
  `rencana_aksi` text NOT NULL,
  `penanggung_jawab_id` int unsigned NOT NULL,
  `sumber_daya` varchar(255) DEFAULT NULL,
  `target_selesai` date NOT NULL,
  `status` enum('belum_mulai','sedang_berjalan','selesai','ditunda','dibatalkan') NOT NULL DEFAULT 'belum_mulai',
  `progres_persen` tinyint NOT NULL DEFAULT '0',
  `hasil_aktual` text,
  `tanggal_selesai_aktual` date DEFAULT NULL,
  `dibuat_oleh` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `dibuat_oleh` (`dibuat_oleh`),
  KEY `idx_mit_risiko` (`risiko_id`),
  KEY `idx_mit_pj` (`penanggung_jawab_id`),
  KEY `idx_mit_target` (`target_selesai`),
  CONSTRAINT `mitigasi_ibfk_1` FOREIGN KEY (`risiko_id`) REFERENCES `risiko` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mitigasi_ibfk_2` FOREIGN KEY (`penanggung_jawab_id`) REFERENCES `users` (`id`),
  CONSTRAINT `mitigasi_ibfk_3` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.mitigasi: ~5 rows (approximately)
REPLACE INTO `mitigasi` (`id`, `risiko_id`, `jenis_pengendalian`, `rencana_aksi`, `penanggung_jawab_id`, `sumber_daya`, `target_selesai`, `status`, `progres_persen`, `hasil_aktual`, `tanggal_selesai_aktual`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
	(1, 1, 'preventif', 'Meningkatkan pengawasan proyek dan menambah tenaga kerja.', 2, 'Dana tambahan, tenaga kerja', '2026-06-30', 'sedang_berjalan', 60, NULL, NULL, 2, '2026-05-11 08:49:34', '2026-05-11 08:49:34'),
	(2, 2, 'detektif', 'Audit keamanan sistem TI secara berkala.', 3, 'Tim IT, software audit', '2026-05-20', 'belum_mulai', 0, NULL, NULL, 3, '2026-05-11 08:49:34', '2026-05-11 08:49:34'),
	(3, 3, 'korektif', 'Optimalisasi penggunaan dana dan monitoring anggaran.', 2, 'Tim keuangan', '2026-07-15', 'selesai', 100, 'Dana sudah dialokasikan ulang.', '2026-07-10', 2, '2026-05-11 08:49:34', '2026-05-11 08:49:34'),
	(4, 4, 'direktif', 'Pemberian insentif kehadiran dan monitoring absensi.', 2, 'Dana insentif', '2026-05-31', 'ditunda', 20, NULL, NULL, 2, '2026-05-11 08:49:34', '2026-05-11 08:49:34'),
	(5, 5, 'preventif', 'Penggantian perangkat keras server dan backup rutin.', 3, 'Dana pengadaan, hardware baru', '2026-06-10', 'sedang_berjalan', 50, NULL, NULL, 3, '2026-05-11 08:49:34', '2026-05-11 08:49:34'),
	(6, 7, 'preventif', 'Coba audit laporan keuangan masing mamsing dosen dan petinggi', 3, 'SDM', '2026-05-30', 'belum_mulai', 0, NULL, NULL, 1, '2026-05-11 09:03:18', '2026-05-11 09:03:18'),
	(7, 6, 'preventif', 'Keluarkan anggaran untuk upgrade sistem teknologi di kampus', 3, 'Anggaran', '2026-06-27', 'belum_mulai', 0, NULL, NULL, 3, '2026-06-08 14:36:39', '2026-06-08 14:36:39');

-- Dumping structure for table simr.notifikasi
CREATE TABLE IF NOT EXISTS `notifikasi` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `penerima_id` int unsigned NOT NULL,
  `pengirim_id` int unsigned DEFAULT NULL,
  `risiko_id` int unsigned DEFAULT NULL,
  `judul` varchar(200) NOT NULL,
  `pesan` text NOT NULL,
  `jenis` enum('early_warning','status_update','mitigasi_jatuh_tempo','review_required','approval_required','eskalasi','info') NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `action_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pengirim_id` (`pengirim_id`),
  KEY `risiko_id` (`risiko_id`),
  KEY `idx_notif` (`penerima_id`,`is_read`),
  CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`penerima_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notifikasi_ibfk_2` FOREIGN KEY (`pengirim_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `notifikasi_ibfk_3` FOREIGN KEY (`risiko_id`) REFERENCES `risiko` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.notifikasi: ~14 rows (approximately)
REPLACE INTO `notifikasi` (`id`, `penerima_id`, `pengirim_id`, `risiko_id`, `judul`, `pesan`, `jenis`, `is_read`, `read_at`, `action_url`, `created_at`) VALUES
	(1, 3, 1, 6, 'Risiko baru diajukan: FT/TI/2026/001', 'Risiko "Peretasan data akademis" memerlukan review.', 'review_required', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/6', '2026-05-11 08:51:22'),
	(2, 3, 1, 6, '[PERINGATAN] Risiko FT/TI/2026/001 mencapai level Sangat Tinggi', 'Risiko "Peretasan data akademis" dari unit Fakultas Teknik memiliki skor 25 (level Sangat Tinggi). Segera lakukan tindakan pengendalian.', 'early_warning', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/6', '2026-05-11 08:51:51'),
	(3, 4, 1, 6, '[PERINGATAN] Risiko FT/TI/2026/001 mencapai level Sangat Tinggi', 'Risiko "Peretasan data akademis" dari unit Fakultas Teknik memiliki skor 25 (level Sangat Tinggi). Segera lakukan tindakan pengendalian.', 'early_warning', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/6', '2026-05-11 08:51:51'),
	(4, 3, 2, 7, 'Risiko baru diajukan: FT/KEU/2026/001', 'Risiko "Pungli yang dilakukan oknum ke mahasiswa" memerlukan review.', 'review_required', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/7', '2026-05-11 08:56:29'),
	(5, 3, 2, 7, '[PERINGATAN] Risiko FT/KEU/2026/001 mencapai level Sangat Tinggi', 'Risiko "Pungli yang dilakukan oknum ke mahasiswa" dari unit Fakultas Teknik memiliki skor 25 (level Sangat Tinggi). Segera lakukan tindakan pengendalian.', 'early_warning', 1, '2026-05-11 08:59:38', 'http://localhost/SIMR/public/risiko/detail/7', '2026-05-11 08:57:42'),
	(6, 4, 2, 7, '[PERINGATAN] Risiko FT/KEU/2026/001 mencapai level Sangat Tinggi', 'Risiko "Pungli yang dilakukan oknum ke mahasiswa" dari unit Fakultas Teknik memiliki skor 25 (level Sangat Tinggi). Segera lakukan tindakan pengendalian.', 'early_warning', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/7', '2026-05-11 08:57:42'),
	(7, 2, NULL, 7, 'Risiko FT/KEU/2026/001 disetujui', 'Risiko Anda telah disetujui dan siap untuk dibuatkan rencana mitigasi.', 'status_update', 1, '2026-06-08 14:38:09', 'http://localhost/SIMR/public/risiko/detail/7', '2026-05-11 09:02:39'),
	(8, 3, NULL, 7, 'Anda ditugaskan sebagai PIC mitigasi', 'Anda ditugaskan untuk menangani mitigasi risiko "Pungli yang dilakukan oknum ke mahasiswa".', 'info', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/7', '2026-05-11 09:03:18'),
	(9, 3, 2, 8, 'Risiko baru diajukan: FT/TI/2026/002', 'Risiko "Peretasan data akademis 2026" memerlukan review.', 'review_required', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/8', '2026-06-08 14:35:06'),
	(10, 3, 2, 8, '[PERINGATAN] Risiko FT/TI/2026/002 mencapai level Sangat Tinggi', 'Risiko "Peretasan data akademis 2026" dari unit Fakultas Teknik memiliki skor 20 (level Sangat Tinggi). Segera lakukan tindakan pengendalian.', 'early_warning', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/8', '2026-06-08 14:35:26'),
	(11, 4, 2, 8, '[PERINGATAN] Risiko FT/TI/2026/002 mencapai level Sangat Tinggi', 'Risiko "Peretasan data akademis 2026" dari unit Fakultas Teknik memiliki skor 20 (level Sangat Tinggi). Segera lakukan tindakan pengendalian.', 'early_warning', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/8', '2026-06-08 14:35:26'),
	(12, 1, NULL, 6, 'Risiko FT/TI/2026/001 disetujui', 'Risiko Anda telah disetujui dan siap untuk dibuatkan rencana mitigasi.', 'status_update', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/6', '2026-06-08 14:36:11'),
	(13, 3, NULL, 6, 'Anda ditugaskan sebagai PIC mitigasi', 'Anda ditugaskan untuk menangani mitigasi risiko "Peretasan data akademis".', 'info', 0, NULL, 'http://localhost/SIMR/public/risiko/detail/6', '2026-06-08 14:36:39'),
	(14, 2, NULL, 8, 'Risiko FT/TI/2026/002 disetujui', 'Risiko Anda telah disetujui dan siap untuk dibuatkan rencana mitigasi.', 'status_update', 1, '2026-06-08 14:38:07', 'http://localhost/SIMR/public/risiko/detail/8', '2026-06-08 14:37:36');

-- Dumping structure for table simr.pemantauan
CREATE TABLE IF NOT EXISTS `pemantauan` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `risiko_id` int unsigned NOT NULL,
  `mitigasi_id` int unsigned DEFAULT NULL,
  `pemantau_id` int unsigned NOT NULL,
  `hasil_pemantauan` text NOT NULL,
  `kondisi_terkini` enum('membaik','tetap','memburuk') NOT NULL,
  `tindak_lanjut` text,
  `status_tindak_lanjut` enum('diperlukan','sedang_proses','selesai','tidak_diperlukan') NOT NULL DEFAULT 'tidak_diperlukan',
  `tanggal_pantau` date NOT NULL,
  `jadwal_pantau_berikut` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `mitigasi_id` (`mitigasi_id`),
  KEY `pemantau_id` (`pemantau_id`),
  KEY `idx_pmt_risiko` (`risiko_id`),
  KEY `idx_pmt_jadwal` (`jadwal_pantau_berikut`),
  CONSTRAINT `pemantauan_ibfk_1` FOREIGN KEY (`risiko_id`) REFERENCES `risiko` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pemantauan_ibfk_2` FOREIGN KEY (`mitigasi_id`) REFERENCES `mitigasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pemantauan_ibfk_3` FOREIGN KEY (`pemantau_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.pemantauan: ~0 rows (approximately)
REPLACE INTO `pemantauan` (`id`, `risiko_id`, `mitigasi_id`, `pemantau_id`, `hasil_pemantauan`, `kondisi_terkini`, `tindak_lanjut`, `status_tindak_lanjut`, `tanggal_pantau`, `jadwal_pantau_berikut`, `created_at`) VALUES
	(1, 7, 6, 1, 'Semenjak dilakukan audit, banyak temuan dan pungli kian turun', 'membaik', 'sidak dan berikan sanksi keras', 'diperlukan', '2026-05-11', '2026-06-06', '2026-05-11 09:04:30'),
	(2, 6, 7, 3, 'Lebih baik', 'membaik', 'Lebih baik', 'tidak_diperlukan', '2026-06-08', '2026-06-29', '2026-06-08 14:37:05');

-- Dumping structure for table simr.penilaian_risiko
CREATE TABLE IF NOT EXISTS `penilaian_risiko` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `risiko_id` int unsigned NOT NULL,
  `penilai_id` int unsigned NOT NULL,
  `kemungkinan` tinyint(1) NOT NULL,
  `dampak` tinyint(1) NOT NULL,
  `skor_risiko` tinyint NOT NULL,
  `level_risiko` enum('sangat_rendah','rendah','sedang','tinggi','sangat_tinggi') NOT NULL,
  `jenis_penilaian` enum('inherent','residual') NOT NULL DEFAULT 'inherent',
  `catatan` text,
  `tanggal_penilaian` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `penilai_id` (`penilai_id`),
  KEY `idx_pen_risiko` (`risiko_id`),
  KEY `idx_pen_tanggal` (`tanggal_penilaian`),
  CONSTRAINT `penilaian_risiko_ibfk_1` FOREIGN KEY (`risiko_id`) REFERENCES `risiko` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penilaian_risiko_ibfk_2` FOREIGN KEY (`penilai_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.penilaian_risiko: ~2 rows (approximately)
REPLACE INTO `penilaian_risiko` (`id`, `risiko_id`, `penilai_id`, `kemungkinan`, `dampak`, `skor_risiko`, `level_risiko`, `jenis_penilaian`, `catatan`, `tanggal_penilaian`, `created_at`) VALUES
	(1, 6, 1, 5, 5, 25, 'sangat_tinggi', 'inherent', 'test', '2026-05-11', '2026-05-11 08:51:51'),
	(2, 7, 2, 5, 5, 25, 'sangat_tinggi', 'inherent', 'test', '2026-05-11', '2026-05-11 08:57:42'),
	(3, 8, 2, 5, 4, 20, 'sangat_tinggi', 'inherent', 'test', '2026-06-08', '2026-06-08 14:35:26');

-- Dumping structure for table simr.risiko
CREATE TABLE IF NOT EXISTS `risiko` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `kode_risiko` varchar(25) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text NOT NULL,
  `penyebab` text,
  `dampak_potensial` text,
  `kategori_id` int unsigned NOT NULL,
  `unit_kerja_id` int unsigned NOT NULL,
  `pemilik_risiko_id` int unsigned NOT NULL,
  `status` enum('draft','diajukan','direview','disetujui','ditolak','selesai') NOT NULL DEFAULT 'draft',
  `tahun` year NOT NULL,
  `semester` tinyint(1) NOT NULL DEFAULT '1',
  `file_lampiran` varchar(255) DEFAULT NULL,
  `catatan_penolakan` text,
  `reviewed_by` int unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `approved_by` int unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_risiko` (`kode_risiko`),
  KEY `pemilik_risiko_id` (`pemilik_risiko_id`),
  KEY `reviewed_by` (`reviewed_by`),
  KEY `approved_by` (`approved_by`),
  KEY `idx_status` (`status`),
  KEY `idx_unit` (`unit_kerja_id`),
  KEY `idx_kategori` (`kategori_id`),
  KEY `idx_tahun` (`tahun`,`semester`),
  CONSTRAINT `risiko_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_risiko` (`id`),
  CONSTRAINT `risiko_ibfk_2` FOREIGN KEY (`unit_kerja_id`) REFERENCES `unit_kerja` (`id`),
  CONSTRAINT `risiko_ibfk_3` FOREIGN KEY (`pemilik_risiko_id`) REFERENCES `users` (`id`),
  CONSTRAINT `risiko_ibfk_4` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `risiko_ibfk_5` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.risiko: ~8 rows (approximately)
REPLACE INTO `risiko` (`id`, `kode_risiko`, `judul`, `deskripsi`, `penyebab`, `dampak_potensial`, `kategori_id`, `unit_kerja_id`, `pemilik_risiko_id`, `status`, `tahun`, `semester`, `file_lampiran`, `catatan_penolakan`, `reviewed_by`, `reviewed_at`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
	(1, 'RSK-001', 'Keterlambatan Proyek Gedung Baru', 'Proyek pembangunan gedung baru mengalami keterlambatan.', 'Keterbatasan tenaga kerja, cuaca buruk', 'Keterlambatan operasional, biaya tambahan', 2, 5, 2, 'diajukan', '2026', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-11 08:47:44', '2026-05-11 08:47:44'),
	(2, 'RSK-002', 'Kebocoran Data Mahasiswa', 'Data mahasiswa berpotensi bocor ke pihak luar.', 'Keamanan sistem TI lemah', 'Kerugian reputasi, sanksi hukum', 5, 3, 2, 'direview', '2026', 1, NULL, NULL, 3, '2026-05-01 03:00:00', NULL, NULL, '2026-05-11 08:47:44', '2026-05-11 08:47:44'),
	(3, 'RSK-003', 'Kekurangan Dana Operasional', 'Dana operasional fakultas tidak mencukupi kebutuhan.', 'Pengelolaan anggaran kurang optimal', 'Gangguan layanan pendidikan', 3, 1, 2, 'disetujui', '2026', 1, NULL, NULL, 3, '2026-05-02 02:00:00', 4, '2026-05-03 01:00:00', '2026-05-11 08:47:44', '2026-05-11 08:47:44'),
	(4, 'RSK-004', 'Tingkat Kehadiran Dosen Rendah', 'Banyak dosen tidak hadir sesuai jadwal.', 'Motivasi rendah, beban kerja tinggi', 'Penurunan kualitas pembelajaran', 4, 2, 2, 'ditolak', '2026', 1, NULL, 'Kurang bukti pendukung', 3, '2026-05-04 04:00:00', NULL, NULL, '2026-05-11 08:47:44', '2026-05-11 08:47:44'),
	(5, 'RSK-005', 'Kerusakan Server Akademik', 'Server utama akademik sering mengalami kerusakan.', 'Perangkat keras usang', 'Gangguan layanan akademik', 5, 3, 2, 'selesai', '2026', 1, NULL, NULL, 3, '2026-05-05 05:00:00', 4, '2026-05-06 06:00:00', '2026-05-11 08:47:44', '2026-05-11 08:47:44'),
	(6, 'FT/TI/2026/001', 'Peretasan data akademis', 'Rentan nya para hacker untuk meretas data akademis', 'Keamanan server dan sistem yang masih lemah', 'Data akademis kampus jadi bocor dan bisa dijual', 5, 5, 1, 'disetujui', '2026', 1, NULL, NULL, 1, '2026-05-11 01:51:26', 3, '2026-06-08 07:36:11', '2026-05-11 08:51:22', '2026-06-08 07:36:11'),
	(7, 'FT/KEU/2026/001', 'Pungli yang dilakukan oknum ke mahasiswa', 'Maraknya pungli yang dilakukan oknum untuk memeras mahasiswa', 'Rentan terjadi karna belum higlight', 'Sangat merugikan mahasiswa', 3, 5, 2, 'disetujui', '2026', 1, NULL, NULL, NULL, NULL, 1, '2026-05-11 02:02:39', '2026-05-11 08:56:29', '2026-05-11 02:02:39'),
	(8, 'FT/TI/2026/002', 'Peretasan data akademis 2026', 'Maraknya kejahatan teknologi dalam pencurian data penting dan pribadi', 'Lemahnya sistem keamanan', 'Kebocoran data', 5, 5, 2, 'disetujui', '2026', 1, NULL, NULL, NULL, NULL, 4, '2026-06-08 07:37:36', '2026-06-08 14:35:06', '2026-06-08 07:37:36');

-- Dumping structure for table simr.risk_threshold
CREATE TABLE IF NOT EXISTS `risk_threshold` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_threshold` varchar(100) NOT NULL,
  `skor_minimal` tinyint NOT NULL,
  `skor_maksimal` tinyint NOT NULL,
  `level` enum('sangat_rendah','rendah','sedang','tinggi','sangat_tinggi') NOT NULL,
  `warna_hex` varchar(7) NOT NULL,
  `notif_otomatis` tinyint(1) NOT NULL DEFAULT '1',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.risk_threshold: ~5 rows (approximately)
REPLACE INTO `risk_threshold` (`id`, `nama_threshold`, `skor_minimal`, `skor_maksimal`, `level`, `warna_hex`, `notif_otomatis`, `updated_at`) VALUES
	(1, 'Sangat Rendah', 1, 4, 'sangat_rendah', '#22C55E', 1, '2026-05-11 08:41:24'),
	(2, 'Rendah', 5, 8, 'rendah', '#86EFAC', 1, '2026-05-11 08:41:24'),
	(3, 'Sedang', 9, 14, 'sedang', '#FCD34D', 1, '2026-05-11 08:41:24'),
	(4, 'Tinggi', 15, 19, 'tinggi', '#F97316', 1, '2026-05-11 08:41:24'),
	(5, 'Sangat Tinggi', 20, 25, 'sangat_tinggi', '#EF4444', 1, '2026-05-11 08:41:24');

-- Dumping structure for table simr.unit_kerja
CREATE TABLE IF NOT EXISTS `unit_kerja` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `kode_unit` varchar(20) NOT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `jenis_unit` enum('fakultas','biro','lembaga','upt','sekolah') NOT NULL,
  `deskripsi` text,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_unit` (`kode_unit`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.unit_kerja: ~15 rows (approximately)
REPLACE INTO `unit_kerja` (`id`, `kode_unit`, `nama_unit`, `jenis_unit`, `deskripsi`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'FIP', 'Fakultas Ilmu Pendidikan', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(2, 'FBS', 'Fakultas Bahasa dan Seni', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(3, 'FMIPA', 'Fakultas Matematika dan IPA', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(4, 'FIS', 'Fakultas Ilmu Sosial', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(5, 'FT', 'Fakultas Teknik', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(6, 'FIK', 'Fakultas Ilmu Keolahragaan', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(7, 'FE', 'Fakultas Ekonomi', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(8, 'FPP', 'Fakultas Pariwisata dan Perhotelan', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(9, 'FPsi', 'Fakultas Psikologi', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(10, 'FH', 'Fakultas Hukum', 'fakultas', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(11, 'SPS', 'Sekolah Pascasarjana', 'sekolah', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(12, 'BIRO-AUK', 'Biro Administrasi Umum & Keuangan', 'biro', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(13, 'BIRO-AKD', 'Biro Administrasi Akademik', 'biro', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(14, 'LP2M', 'Lembaga Penelitian & Pengabdian Masyarakat', 'lembaga', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20'),
	(15, 'LP3M', 'Lembaga Pengembangan Pembelajaran', 'lembaga', NULL, 1, '2026-05-11 08:41:20', '2026-05-11 08:41:20');

-- Dumping structure for table simr.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','unit_kerja','pengelola','pimpinan') NOT NULL,
  `unit_kerja_id` int unsigned DEFAULT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `unit_kerja_id` (`unit_kerja_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`unit_kerja_id`) REFERENCES `unit_kerja` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table simr.users: ~5 rows (approximately)
REPLACE INTO `users` (`id`, `nama`, `email`, `password`, `role`, `unit_kerja_id`, `nip`, `jabatan`, `no_hp`, `foto`, `is_active`, `last_login_at`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator', 'admin@unp.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL, NULL, NULL, NULL, 1, '2026-06-08 07:32:02', '2026-05-11 08:41:21', '2026-06-08 14:32:02'),
	(2, 'Unit Kerja FT', 'unit@unp.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'unit_kerja', 5, NULL, NULL, NULL, NULL, 1, '2026-06-08 07:37:55', '2026-05-11 08:41:21', '2026-06-08 14:37:55'),
	(3, 'Pengelola Risiko', 'pengelola@unp.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengelola', NULL, NULL, NULL, NULL, NULL, 1, '2026-06-08 07:35:57', '2026-05-11 08:41:21', '2026-06-08 14:35:57'),
	(4, 'Pimpinan UNP', 'pimpinan@unp.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pimpinan', NULL, NULL, NULL, NULL, NULL, 1, '2026-06-08 07:37:23', '2026-05-11 08:41:21', '2026-06-08 14:37:23'),
	(5, 'Juvana Sistama', 'juvana@gmail.com', '$2y$10$KHfIjIWP7vVJgcES9a5V3.5LMm6BmIqyEctR76KHCrjpcY6WweVHS', 'unit_kerja', 13, '123123', 'Seskab', '081266109070', NULL, 1, NULL, '2026-05-11 08:43:44', '2026-05-11 08:43:44');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
