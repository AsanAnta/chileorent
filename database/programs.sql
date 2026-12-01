-- ==============================================================================
-- PERTEMUAN 9 & 12: WEB PROGRAMMING - DATABASE STRUCTURE
-- Table: programs (Termasuk kolom 'image' sesuai Pertemuan 12 Task 01)
-- ==============================================================================

CREATE TABLE IF NOT EXISTS `programs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Alter table untuk database yang sudah terlanjur dibuat sebelumnya
ALTER TABLE `programs` ADD COLUMN IF NOT EXISTS `image` varchar(255) DEFAULT NULL AFTER `deskripsi`;

-- Sample Data Program Sesuai Tema Chileorent
INSERT INTO `programs` (`id`, `nama`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Prioritas Frieren - Sousou no Frieren', 'Program prioritas sewa kostum event & photoshoot anime fantasy lengkap dengan wig styled dan tongkat sihir 140cm.', NOW(), NOW()),
(2, 'Prioritas Raiden Shogun - Genshin Impact', 'Program sewa kostum Archon Inazuma dengan standarisasi mutu Grade A, kimono sutra, dan katana Musou Isshin.', NOW(), NOW()),
(3, 'Konsinyasi Titip Sewa Kostum Cosplay', 'Program kemitraan bagi hasil 70:30 untuk memonetisasi kostum cosplayer agar tidak menumpuk di lemari.', NOW(), NOW()),
(4, 'Akuisisi Inventaris Rental Tutup', 'Program pembelian borongan inventaris eks-rental dengan taksiran transparan dan proteksi rekening bersama (escrow).', NOW(), NOW());
