<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = '127.0.0.1';
$user = 'root';
$password = '';
$dbname = 'penjualan_mvc';

$koneksi = mysqli_connect($host, $user, $password);

if (!$koneksi) {
    die('Koneksi MySQL gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');

// Otomatis siapkan database dan tabel jika belum dibuat
mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($koneksi, $dbname);

mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS produk (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) NOT NULL UNIQUE,
    nama_produk VARCHAR(120) NOT NULL,
    kategori VARCHAR(60) NOT NULL DEFAULT 'Umum',
    harga DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB");
