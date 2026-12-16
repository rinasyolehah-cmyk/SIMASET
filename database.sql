-- ============================================================
-- Database : db_simaset
-- Aplikasi : SIMASET (Sistem Manajemen Multi-Tabel Sederhana)
-- Skema    : Ujikom BNSP Pemrogram Muda - LSP Universitas IPWIJA
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_simaset`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_simaset`;

-- Menghapus data lama
DELETE FROM `tbl_pengguna`;
DELETE FROM `tbl_produk`;

-- Mengatur ulang AUTO_INCREMENT
ALTER TABLE `tbl_pengguna` AUTO_INCREMENT = 1;
ALTER TABLE `tbl_produk` AUTO_INCREMENT = 1;

-- Data Pengguna
INSERT INTO `tbl_pengguna` (`nama`, `email`) VALUES
('Marsela', 'marsela@gmail.com'),
('Rina', 'rina@gmail.com');

-- Data Produk Makeup
INSERT INTO `tbl_produk` (`nama_produk`, `harga`, `stock`) VALUES
('Lip Cream Matte', 45000, 20),
('Cushion Foundation', 85000, 15),
('Mascara Waterproof', 55000, 12),
('Blush On Powder', 40000, 18);