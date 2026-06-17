--
-- Database: `antrian_skck`
-- Sistem Antrian Digital Pelayanan SKCK Berbasis Web
-- Mahasiswa: Livia Indriani (NIM: 23010015)
-- Dosen Pembimbing I: Masri Wahyuni, M.Kom
-- Dosen Pembimbing II: Hanafi Asnan, M.Pd
-- AMIK Polibisnis - Teknik Komputer
--

-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `antrian_skck` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `antrian_skck`;

-- --------------------------------------------------------
-- Table structure for table `antrian`
-- --------------------------------------------------------

CREATE TABLE `antrian` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_antrian` varchar(10) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `keperluan` enum('Baru','Perpanjang','Hilang') DEFAULT 'Baru',
  `status` enum('menunggu','dipanggil','selesai','batal') DEFAULT 'menunggu',
  `loket` int(2) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `waktu_daftar` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `waktu_panggil` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `petugas_id` int(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `no_antrian` (`no_antrian`),
  KEY `tanggal` (`tanggal`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `pengguna`
-- --------------------------------------------------------

CREATE TABLE `pengguna` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `level` enum('admin','petugas') DEFAULT 'petugas',
  `loket` int(2) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `pengaturan`
-- --------------------------------------------------------

CREATE TABLE `pengaturan` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_instansi` varchar(100) DEFAULT 'Polres/Polsek',
  `alamat_instansi` text,
  `jumlah_loket` int(2) DEFAULT 3,
  `jam_buka` time DEFAULT '08:00:00',
  `jam_tutup` time DEFAULT '15:00:00',
  `prefix_antrian` varchar(5) DEFAULT 'A',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `riwayat_panggilan`
-- --------------------------------------------------------

CREATE TABLE `riwayat_panggilan` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `antrian_id` int(11) UNSIGNED NOT NULL,
  `no_antrian` varchar(10) NOT NULL,
  `loket` int(2) NOT NULL,
  `petugas_id` int(11) UNSIGNED NOT NULL,
  `waktu_panggil` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `antrian_id` (`antrian_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Insert default data
-- --------------------------------------------------------

-- Insert default admin user (password: admin123)
INSERT INTO `pengguna` (`username`, `password`, `nama_lengkap`, `level`, `loket`, `status`) VALUES
('admin', MD5('admin123'), 'Administrator Sistem', 'admin', NULL, 'aktif'),
('petugas1', MD5('petugas123'), 'Petugas Loket 1', 'petugas', 1, 'aktif'),
('petugas2', MD5('petugas123'), 'Petugas Loket 2', 'petugas', 2, 'aktif'),
('petugas3', MD5('petugas123'), 'Petugas Loket 3', 'petugas', 3, 'aktif');

-- Insert default settings
INSERT INTO `pengaturan` (`nama_instansi`, `alamat_instansi`, `jumlah_loket`, `jam_buka`, `jam_tutup`, `prefix_antrian`) VALUES
('Polres Simalungun', 'Jl. Sudirman No. 1, Pematang Siantar', 3, '08:00:00', '15:00:00', 'A');

-- --------------------------------------------------------
-- Sample data for demonstration
-- --------------------------------------------------------

-- Sample antrian data for today
INSERT INTO `antrian` (`no_antrian`, `nik`, `nama`, `alamat`, `telepon`, `keperluan`, `status`, `loket`, `tanggal`) VALUES
('A01001', '1234567890123451', 'Ahmad Sudirman', 'Jl. Merdeka No. 1', '081234567891', 'Baru', 'selesai', 1, CURDATE()),
('A01002', '1234567890123452', 'Budi Santoso', 'Jl. Sudirman No. 2', '081234567892', 'Perpanjang', 'selesai', 2, CURDATE()),
('A01003', '1234567890123453', 'Citra Dewi', 'Jl. Mawar No. 3', '081234567893', 'Baru', 'dipanggil', 1, CURDATE()),
('A01004', '1234567890123454', 'Dewi Kusuma', 'Jl. Melati No. 4', '081234567894', 'Hilang', 'menunggu', NULL, CURDATE()),
('A01005', '1234567890123455', 'Eko Prasetyo', 'Jl. Anggrek No. 5', '081234567895', 'Baru', 'menunggu', NULL, CURDATE());
