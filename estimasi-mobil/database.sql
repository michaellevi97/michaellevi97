-- Buat database (jalankan baris ini sekali jika database belum ada)
CREATE DATABASE IF NOT EXISTS `estimasi_mobil` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `estimasi_mobil`;

-- Tabel untuk pengajuan estimasi
CREATE TABLE IF NOT EXISTS `submissions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(120) NULL,
  `car_make` VARCHAR(100) NULL,
  `car_model` VARCHAR(100) NULL,
  `year` VARCHAR(10) NULL,
  `description` TEXT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `status` ENUM('submitted','reviewed') NOT NULL DEFAULT 'submitted',
  `estimate_amount` INT NULL,
  `estimate_notes` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;