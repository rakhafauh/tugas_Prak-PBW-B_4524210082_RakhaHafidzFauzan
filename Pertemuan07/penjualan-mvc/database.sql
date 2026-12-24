CREATE DATABASE IF NOT EXISTS penjualan_mvc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE penjualan_mvc;

CREATE TABLE IF NOT EXISTS produk (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) NOT NULL UNIQUE,
    nama_produk VARCHAR(120) NOT NULL,
    kategori VARCHAR(60) NOT NULL DEFAULT 'Umum',
    harga DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO produk (kode_produk, nama_produk, kategori, harga, stok) VALUES
('PRD-001', 'Keyboard Mekanikal TKL', 'Aksesoris PC', 345000.00, 18),
('PRD-002', 'Mouse Wireless Ergonomis', 'Aksesoris PC', 165000.00, 32),
('PRD-003', 'Monitor IPS 24 Inch 100Hz', 'Display', 1750000.00, 9),
('PRD-004', 'Headset USB Noise Cancelling', 'Audio', 285000.00, 14),
('PRD-005', 'SSD NVMe 512GB Gen4', 'Penyimpanan', 620000.00, 21);
