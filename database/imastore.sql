-- ============================================
-- ImaStore Database Schema
-- Database: imastore
-- ============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+07:00";

-- Create & Use Database
CREATE DATABASE IF NOT EXISTS `imastore` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `imastore`;

-- ============================================
-- Table: users
-- ============================================
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: products
-- ============================================
CREATE TABLE `products` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(200) NOT NULL,
  `deskripsi` TEXT,
  `harga` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `stok` INT(11) NOT NULL DEFAULT 0,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: carts
-- ============================================
CREATE TABLE `carts` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_carts_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: cart_items
-- ============================================
CREATE TABLE `cart_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `cart_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `qty` INT(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `cart_id` (`cart_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_cart_items_carts` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cart_items_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: orders
-- ============================================
CREATE TABLE `orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `alamat` TEXT NOT NULL,
  `metode_pembayaran` ENUM('transfer_bank','cod') NOT NULL DEFAULT 'cod',
  `total` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('pending','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'pending',
  `tanggal` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_orders_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: order_items
-- ============================================
CREATE TABLE `order_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `qty` INT(11) NOT NULL DEFAULT 1,
  `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_order_items_orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SEED DATA
-- ============================================

-- Users (password_hash untuk "admin123" dan "user123")
INSERT INTO `users` (`username`, `email`, `password`, `role`) VALUES
('admin', 'admin@imastore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('user', 'user@imastore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- NOTE: Password hash di atas adalah 'password'. Jalankan script update_password.php untuk mengubah ke admin123/user123
-- Atau gunakan INSERT di bawah ini yang sudah di-hash dengan benar:

UPDATE `users` SET `password` = '$2y$10$TKh8H1.PfunasaERn2nR7e0mhAL8WT/TSldnm.xO0rVJFl4oRHFKu' WHERE `username` = 'admin';
UPDATE `users` SET `password` = '$2y$10$Uf9sG5V6E3d1REiAhJHFteZ.XfI2k.5yDYxkh2UbOQT5LRqZW/whe' WHERE `username` = 'user';

-- Products
INSERT INTO `products` (`nama`, `deskripsi`, `harga`, `stok`, `gambar`) VALUES
('Kemeja Oxford Premium', 'Kemeja berbahan oxford berkualitas tinggi, nyaman dipakai untuk acara formal maupun kasual. Tersedia dalam berbagai ukuran S, M, L, XL.', 185000.00, 50, NULL),
('Kaos Polos Oversize', 'Kaos polos oversize dengan bahan cotton combed 30s yang lembut dan breathable. Cocok untuk gaya streetwear sehari-hari.', 95000.00, 100, NULL),
('Celana Chino Slim Fit', 'Celana chino slim fit dengan bahan twill yang elastis dan nyaman. Tersedia dalam warna navy, cream, dan abu-abu.', 225000.00, 40, NULL),
('Jaket Hoodie Fleece', 'Jaket hoodie berbahan fleece tebal yang hangat dan stylish. Dilengkapi kantong depan dan tali hoodie yang bisa diatur.', 310000.00, 30, NULL),
('Dress Midi Floral', 'Dress midi dengan motif bunga yang cantik dan elegan. Berbahan chiffon yang ringan dan jatuh sempurna. Cocok untuk berbagai kesempatan.', 265000.00, 25, NULL);

COMMIT;
