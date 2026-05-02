-- SETUP INSTRUCTIONS
-- 1. Start Apache + MySQL in XAMPP Control Panel
-- 2. Open phpMyAdmin -> Create database "bloom_grace" -> Import bloom_grace.sql
-- 3. Place the bloom-grace/ folder inside xampp/htdocs/
-- 4. Open browser -> http://localhost/bloom-grace/
-- 5. Admin login: admin@bloom.com / admin123

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Database: `bloom_grace`
CREATE DATABASE IF NOT EXISTS `bloom_grace` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `bloom_grace`;

-- --------------------------------------------------------

-- Table structure for table `users`
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('user','admin') DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `users`
-- Hash for 'admin123' is $2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm
-- Hash for 'user123' is $2y$10$AUM6R06QzR1H9I/v7m1Bme4m.K8nB/Q2O5WOTf8O/1A2z0bX.8X/i
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Admin', 'admin@bloom.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin'),
('Test User One', 'user1@bloom.com', '$2y$10$AUM6R06QzR1H9I/v7m1Bme4m.K8nB/Q2O5WOTf8O/1A2z0bX.8X/i', 'user'),
('Test User Two', 'user2@bloom.com', '$2y$10$AUM6R06QzR1H9I/v7m1Bme4m.K8nB/Q2O5WOTf8O/1A2z0bX.8X/i', 'user');

-- --------------------------------------------------------

-- Table structure for table `categories`
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `categories`
INSERT INTO `categories` (`name`) VALUES
('Roses'),
('Tulips'),
('Bouquets'),
('Orchids');

-- --------------------------------------------------------

-- Table structure for table `products`
CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) NOT NULL,
  `stock` INT DEFAULT 0,
  `image_url` VARCHAR(255),
  `is_featured` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `products`
INSERT INTO `products` (`category_id`, `name`, `description`, `price`, `stock`, `image_url`, `is_featured`) VALUES
(1, 'Classic Red Roses', 'A stunning arrangement of deep red roses, perfect for expressing love and passion.', 999.00, 50, 'https://images.unsplash.com/photo-1548232938-1a52fc9ad8da?w=800&q=80', 1),
(1, 'White Rose Elegance', 'Pristine white roses that symbolize purity and new beginnings.', 899.00, 30, 'https://images.unsplash.com/photo-1577900742133-cbe24131df33?w=800&q=80', 0),
(1, 'Pink Rose Blush', 'Soft pink roses that embody grace and admiration.', 799.00, 40, 'https://images.unsplash.com/photo-1496062031456-07b8f162a322?w=800&q=80', 0),
(2, 'Spring Yellow Tulips', 'Vibrant yellow tulips to bring sunshine into any room.', 599.00, 60, 'https://images.unsplash.com/photo-1520770513813-0a6ea53ebf7f?w=800&q=80', 1),
(2, 'Purple Passion Tulips', 'Elegant dark purple tulips with a unique charm.', 649.00, 25, 'https://images.unsplash.com/photo-1588722244199-56eb0d368e7b?w=800&q=80', 0),
(2, 'Mixed Tulip Delight', 'A colorful mix of premium fresh spring tulips.', 749.00, 45, 'https://images.unsplash.com/photo-1521743632599-7fb2a91219cd?w=800&q=80', 0),
(3, 'The Parisienne Bouquet', 'A luxurious mixed bouquet featuring imported seasonal blooms.', 1499.00, 15, 'https://images.unsplash.com/photo-1563241598-63470817027c?w=800&q=80', 1),
(3, 'Rustic Wildflower Mix', 'A free-spirited arrangement of fresh field wildflowers.', 849.00, 20, 'https://images.unsplash.com/photo-1508784411316-02b8cd4d3a3a?w=800&q=80', 0),
(3, 'Pastel Dream Bouquet', 'Soft muted tones in our signature hand-tied bouquet.', 1199.00, 20, 'https://images.unsplash.com/photo-1563241597-15d2a8439121?w=800&q=80', 0),
(4, 'White Phalaenopsis', 'Elegant white orchid plant in a premium ceramic pot.', 1299.00, 10, 'https://images.unsplash.com/photo-1509937528035-ad76254b0356?w=800&q=80', 1),
(4, 'Purple Mini Orchid', 'A cute desktop-sized purple orchid for home or office.', 499.00, 30, 'https://images.unsplash.com/photo-1534431835749-9fd35904d9a6?w=800&q=80', 0),
(4, 'Sapphire Blue Orchid', 'Exotic blue tinted orchids that guarantee attention.', 999.00, 12, 'https://images.unsplash.com/photo-1605342200216-25828de316cf?w=800&q=80', 0);

-- --------------------------------------------------------

-- Table structure for table `cart`
CREATE TABLE `cart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT DEFAULT 1,
  `added_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table structure for table `orders`
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `status` ENUM('pending','confirmed','shipped','delivered','cancelled') DEFAULT 'pending',
  `address` TEXT NOT NULL,
  `phone` VARCHAR(20),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table structure for table `order_items`
CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
