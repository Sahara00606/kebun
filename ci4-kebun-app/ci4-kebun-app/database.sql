-- =========================================================
-- Database: db_kebun
-- Sistem Monitoring Kebun (CodeIgniter 4)
-- Import file ini melalui phpMyAdmin (di InfinityFree juga phpMyAdmin)
-- =========================================================

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password default: admin123 (sudah di-hash dengan password_hash bcrypt)
-- Silakan generate ulang hash-nya kalau mau ganti password (lihat README)
INSERT INTO `users` (`username`, `password`, `nama_lengkap`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.YeSPmNZBc2sVQ3B6Gy0zwLZ32Ivkgw5t2', 'Administrator');
-- hash di atas = "admin123"

CREATE TABLE IF NOT EXISTS `kebun` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_kebun` VARCHAR(20) NOT NULL,
  `nama_kebun` VARCHAR(100) NOT NULL,
  `lokasi` VARCHAR(150) NOT NULL,
  `luas_lahan` DECIMAL(10,2) NOT NULL COMMENT 'dalam hektar',
  `tahun_tanam` YEAR NOT NULL,
  `keterangan` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_kebun` (`kode_kebun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `blok_kebun` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kebun_id` INT(11) NOT NULL,
  `kode_blok` VARCHAR(20) NOT NULL,
  `nama_blok` VARCHAR(100) NOT NULL,
  `luas_blok` DECIMAL(10,2) NOT NULL COMMENT 'dalam hektar',
  `jumlah_pohon` INT(11) NOT NULL DEFAULT 0,
  `status_blok` ENUM('Aktif','Tidak Aktif','Replanting') NOT NULL DEFAULT 'Aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_blok` (`kode_blok`),
  KEY `fk_blok_kebun` (`kebun_id`),
  CONSTRAINT `fk_blok_kebun` FOREIGN KEY (`kebun_id`) REFERENCES `kebun` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `hasil_panen` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kebun_id` INT(11) NOT NULL,
  `blok_id` INT(11) NOT NULL,
  `jumlah_panen` DECIMAL(10,2) NOT NULL COMMENT 'dalam kg',
  `tanggal_panen` DATE NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_panen_kebun` (`kebun_id`),
  KEY `fk_panen_blok` (`blok_id`),
  CONSTRAINT `fk_panen_kebun` FOREIGN KEY (`kebun_id`) REFERENCES `kebun` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_panen_blok` FOREIGN KEY (`blok_id`) REFERENCES `blok_kebun` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
