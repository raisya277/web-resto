-- =====================================================
-- DATABASE: resto (Nasya & Co.)
-- Restoran Dine-In dengan pemesanan per meja
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";

-- =====================================================
-- Buat & gunakan database
-- =====================================================
CREATE DATABASE IF NOT EXISTS `resto` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `resto`;

-- =====================================================
-- Tabel: users (Customer)
-- =====================================================
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Tabel: admin
-- =====================================================
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admin` (`nama`, `username`, `password`) VALUES
('Administrator', 'admin', '$2y$10$foEnZzQwCjv.P/zN8E5kGuCilW41djV3rf/XtlD/gzXTURCI5hw3W');
-- Catatan: hash di atas untuk password "admin123"

-- =====================================================
-- Tabel: menu
-- =====================================================
CREATE TABLE `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) NOT NULL,
  `kategori` enum('Makanan','Minuman','Dessert') NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `badge` varchar(30) DEFAULT NULL,
  `status` enum('tersedia','habis') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kategori` (`kategori`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `menu` (`nama`, `kategori`, `harga`, `deskripsi`, `badge`, `status`) VALUES
('Wagyu Steak Premium', 'Makanan', 285000, 'Wagyu A5 grade dengan saus truffle, kentang panggang, dan sayuran segar pilihan.', 'Premium', 'tersedia'),
('Nasi Goreng Spesial', 'Makanan', 55000, 'Nasi goreng dengan ayam, udang, telur mata sapi, dan kerupuk gurih.', 'Populer', 'tersedia'),
('Spaghetti Carbonara', 'Makanan', 78000, 'Pasta dengan saus krim, smoked beef, telur, dan keju parmesan asli Italia.', 'Populer', 'tersedia'),
('Ayam Bakar Madu', 'Makanan', 48000, 'Ayam bakar marinasi madu dengan sambal terasi dan lalapan segar.', 'Pedas', 'tersedia'),
('Salad Caesar Vegetarian', 'Makanan', 42000, 'Salad romaine, crouton, parmesan, dan dressing caesar tanpa daging.', 'Vegetarian', 'tersedia'),
('Beef Burger Deluxe', 'Makanan', 68000, 'Patty beef juicy, cheddar leleh, bacon, dan kentang goreng renyah.', NULL, 'tersedia'),
('Cappuccino Latte Art', 'Minuman', 28000, 'Espresso premium dengan foam susu dan latte art yang cantik.', 'Populer', 'tersedia'),
('Iced Matcha Latte', 'Minuman', 32000, 'Matcha grade ceremonial dari Uji, Jepang, dengan susu segar.', NULL, 'tersedia'),
('Fresh Orange Juice', 'Minuman', 22000, 'Jus jeruk peras langsung dari buah segar, tanpa gula tambahan.', 'Vegetarian', 'tersedia'),
('Signature Mocktail', 'Minuman', 38000, 'Mocktail spesial dengan campuran buah tropis dan mint segar.', 'Diskon', 'tersedia'),
('Tiramisu Classic', 'Dessert', 45000, 'Tiramisu otentik dengan mascarpone, espresso, dan cocoa premium.', 'Populer', 'tersedia'),
('Choco Lava Cake', 'Dessert', 38000, 'Cake coklat lembut dengan coklat meleleh di tengah, disajikan dengan es krim.', NULL, 'tersedia');

-- =====================================================
-- Tabel: orders (Pesanan Dine-In)
-- =====================================================
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `nama_pemesan` varchar(100) NOT NULL,
  `nomor_meja` varchar(10) NOT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `metode_pembayaran` enum('tunai','transfer','qris','kartu') NOT NULL,
  `total` int(11) NOT NULL,
  `status` enum('pending','diproses','disajikan','selesai','dibatalkan') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_nomor_meja` (`nomor_meja`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Tabel: order_items
-- =====================================================
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `menu_id` int(11) DEFAULT NULL,
  `nama_menu` varchar(150) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `catatan` text DEFAULT NULL,
  `subtotal` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_menu_id` (`menu_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Tabel: reservasi
-- =====================================================
CREATE TABLE `reservasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nomor_hp` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `jumlah_tamu` int(11) NOT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('pending','dikonfirmasi','selesai','dibatalkan') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_tanggal` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
