-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 19, 2025 at 11:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sales_tracker`
--

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `customer_name`, `date`, `total_amount`, `payment_method`, `user_id`, `created_at`) VALUES
(2, 'yobbie', '2025-06-28', 24000.00, 'cash', 6, '2025-06-28 11:55:49'),
(3, 'sandra', '2025-06-26', 32500.00, 'cash', 6, '2025-06-28 11:57:06'),
(4, 'kasike', '2025-06-10', 277498.00, 'card', 6, '2025-06-28 20:42:56'),
(6, 'sam', '2025-06-17', 37998.00, 'mpesa', 6, '2025-06-28 22:47:18'),
(8, 'peter', '2025-06-18', 51000.00, 'bank', 6, '2025-06-28 22:57:52'),
(9, 'john', '2025-06-30', 278500.00, 'bank', 6, '2025-06-30 08:40:08'),
(10, 'mary', '2025-06-30', 57999.00, 'mpesa', 6, '2025-06-30 15:00:41'),
(11, 'mike', '2025-06-30', 8500.00, 'bank', 6, '2025-06-30 15:04:28'),
(12, 'sandra', '2025-07-01', 115998.00, 'bank', 6, '2025-07-01 07:25:27'),
(13, 'kasike', '2025-07-01', 40000.00, 'cash', 12, '2025-07-01 07:47:11'),
(14, 'john', '2025-07-04', 25500.00, 'mpesa', 12, '2025-07-04 12:12:09'),
(16, 'david', '2025-07-04', 331998.00, 'mpesa', 12, '2025-07-04 15:01:57'),
(17, 'mike', '2025-07-04', 270000.00, 'bank', 6, '2025-07-04 15:09:49'),
(18, 'john', '2025-07-04', 135000.00, 'cash', 12, '2025-07-04 15:14:01'),
(19, 'mutuku', '2025-07-05', 12000.00, 'cash', 12, '2025-07-05 11:36:02'),
(20, 'mercy', '2025-07-08', 58500.00, 'mpesa', 12, '2025-07-08 08:12:17'),
(21, 'martin', '2025-07-09', 270000.00, 'bank', 12, '2025-07-09 20:17:09'),
(22, 'kevin', '2025-07-09', 135000.00, 'cash', 6, '2025-07-09 20:18:37'),
(23, 'mike', '2025-07-10', 16500.00, 'card', 6, '2025-07-10 16:23:04'),
(24, 'mutuku', '2025-07-10', 16500.00, 'card', 12, '2025-07-10 16:25:31'),
(25, 'mwangi', '2025-07-11', 64000.00, 'mpesa', 12, '2025-07-11 17:22:58'),
(26, 'victor', '2025-07-14', 25500.00, 'mpesa', 12, '2025-07-14 06:24:04'),
(27, 'sandra', '2025-07-17', 68000.00, 'mpesa', 6, '2025-07-17 17:36:50'),
(28, 'mike', '2025-07-18', 7000.00, 'cash', 6, '2025-07-18 10:58:44');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price_per_item` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `warranty_period` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `product_id`, `quantity`, `price_per_item`, `subtotal`, `description`, `warranty_period`) VALUES
(2, 2, 1, 2, 12000.00, 24000.00, NULL, NULL),
(3, 3, 2, 1, 8500.00, 8500.00, NULL, NULL),
(4, 3, 1, 2, 12000.00, 24000.00, NULL, NULL),
(5, 4, 5, 1, 135000.00, 135000.00, NULL, NULL),
(6, 4, 8, 2, 57999.00, 115998.00, NULL, NULL),
(7, 4, 10, 1, 26500.00, 26500.00, NULL, NULL),
(8, 6, 4, 2, 18999.00, 37998.00, '', '12 Months'),
(10, 8, 9, 2, 25500.00, 51000.00, '', '12 Months'),
(11, 9, 5, 2, 135000.00, 270000.00, '', 'null'),
(12, 9, 2, 1, 8500.00, 8500.00, '', '3 years'),
(13, 10, 8, 1, 57999.00, 57999.00, '6.7', '24 Months'),
(14, 11, 2, 1, 8500.00, 8500.00, '200Ah Lithium Battery suitable for off-grid storage.', '3 years'),
(15, 12, 8, 2, 57999.00, 115998.00, '6.7', '24 Months'),
(16, 13, 6, 2, 16500.00, 33000.00, '6.6', '13 Months'),
(17, 13, 3, 1, 7000.00, 7000.00, '1kVA sine wave inverter for home/office use.', 'null'),
(18, 14, 2, 3, 8500.00, 25500.00, '200Ah Lithium Battery suitable for off-grid storage.', 'null'),
(20, 16, 5, 2, 135000.00, 270000.00, '6.7', 'null'),
(21, 16, 7, 2, 30999.00, 61998.00, '6.78', '12 Months'),
(22, 17, 5, 2, 135000.00, 270000.00, '6.7', 'null'),
(23, 18, 5, 1, 135000.00, 135000.00, '6.7', 'null'),
(24, 19, 1, 1, 12000.00, 12000.00, 'High-efficiency 300W solar panel for rooftop applications.', '2 years'),
(25, 20, 6, 2, 16500.00, 33000.00, '6.6', '13 Months'),
(26, 20, 9, 1, 25500.00, 25500.00, '6.75', '12 Months'),
(27, 21, 5, 2, 135000.00, 270000.00, '6.7', 'null'),
(28, 22, 5, 1, 135000.00, 135000.00, '6.7', 'null'),
(29, 23, 6, 1, 16500.00, 16500.00, '6.6', '13 Months'),
(30, 24, 6, 1, 16500.00, 16500.00, '6.6', '13 Months'),
(31, 25, 12, 2, 32000.00, 64000.00, '5.1 Channel Dolby Digital sound system with Bluetooth and USB playback', 'null'),
(32, 26, 9, 1, 25500.00, 25500.00, '6.75', '12 Months'),
(33, 27, 11, 1, 68000.00, 68000.00, '55-inch 4K UHD Smart TV with webOS and voice control', '24 Months'),
(34, 28, 3, 1, 7000.00, 7000.00, '1kVA sine wave inverter for home/office use.', 'null');

-- --------------------------------------------------------

--
-- Table structure for table `low_stock_notifications`
--

CREATE TABLE `low_stock_notifications` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT NULL,
  `threshold` int(11) DEFAULT NULL,
  `notified_at` datetime DEFAULT current_timestamp(),
  `resolved` tinyint(1) DEFAULT 0,
  `resolved_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `low_stock_notifications`
--

INSERT INTO `low_stock_notifications` (`id`, `product_id`, `product_name`, `model`, `stock_quantity`, `threshold`, `notified_at`, `resolved`, `resolved_at`) VALUES
(1, 2, 'Battery', 'BT-200AH-LFP', 2, 3, '2025-07-04 14:12:56', 1, NULL),
(3, 5, 'iPhone', '13 Pro Max', 2, 3, '2025-07-04 18:14:02', 1, '2025-07-04 18:17:07'),
(4, 5, 'iPhone', '13 Pro Max', 2, 3, '2025-07-09 23:18:39', 1, '2025-07-10 00:24:11'),
(5, 12, 'Sony Home Theatre System', 'HT-S20R', 1, 2, '2025-07-11 20:22:59', 1, '2025-07-11 20:26:47');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `low_stock_threshold` int(11) DEFAULT 5,
  `warranty_period` varchar(50) DEFAULT NULL,
  `supplier` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `model`, `description`, `category`, `price`, `stock`, `low_stock_threshold`, `warranty_period`, `supplier`, `created_at`) VALUES
(1, 'Solar Panel', 'SP-300W-PERC', 'High-efficiency 300W solar panel for rooftop applications.', 'Solar Panel', 12000.00, 19, 5, '2 years', 'SunVolt Energy', '2025-06-28 10:24:25'),
(2, 'Battery', 'BT-200AH-LFP', '200Ah Lithium Battery suitable for off-grid storage.', 'Battery', 8500.00, 6, 3, NULL, 'VoltPower Ltd', '2025-06-28 10:24:25'),
(3, 'Inverter', 'INV-1KVA-PRO', '1kVA sine wave inverter for home/office use.', 'Inverter', 7000.00, 7, 2, NULL, 'GridPro Tech', '2025-06-28 10:24:25'),
(4, 'Samsung', 'Galaxy A14', '6.6\", 64GB, Dual SIM, 4G LTE', 'Phone', 18999.00, 28, 5, '12 Months', 'Samsung Kenya', '2025-06-28 20:18:59'),
(5, 'iPhone', '13 Pro Max', '6.7', 'Phone', 135000.00, 6, 3, NULL, 'Apple Reseller', '2025-06-28 20:18:59'),
(6, 'Tecno', 'Spark 10C', '6.6\", 128GB+8GB RAM, 5000mAh', 'Phone', 16500.00, 44, 10, '13 Months', 'Transsion', '2025-06-28 20:18:59'),
(7, 'Infinix', 'Zero 5G 2023', '6.78\", 256GB+8GB, 5G, Dimensity 920', 'Phone', 30999.00, 17, 4, '12 Months', 'Infinix Kenya', '2025-06-28 20:18:59'),
(8, 'Oppo', 'Reno 10', '6.7\", 256GB, 64MP Camera', 'Phone', 57999.00, 9, 5, '24 Months', 'Oppo Kenya', '2025-06-28 20:18:59'),
(9, 'Huawei', 'Nova Y70', '6.75\", 128GB, 6000mAh Battery', 'Phone', 25500.00, 14, 3, '12 Months', 'Huawei Kenya', '2025-06-28 20:18:59'),
(10, 'Samsung', 'Galaxy Tab A7', '10.4', 'Tablet', 26500.00, 19, 5, NULL, 'Samsung Kenya', '2025-06-28 20:30:49'),
(11, 'LG Smart TV', 'LG-55UQ75006LF', '55-inch 4K UHD Smart TV with webOS and voice control', 'TV', 68000.00, 7, 3, '24 Months', 'LG Electronics', '2025-07-11 16:43:40'),
(12, 'Sony Home Theatre System', 'HT-S20R', '5.1 Channel Dolby Digital sound system with Bluetooth and USB playback', 'Audio System', 32000.00, 4, 2, NULL, 'Sony Kenya', '2025-07-11 17:12:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','salesperson') NOT NULL DEFAULT 'salesperson',
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `reset_token`, `token_expires`) VALUES
(6, 'yobbie', 'yobbie866@gmail.com', '$2y$10$ZoyAkfYD4c23hO2hLrySWeOmI8BAVd6w4O9CJwBljl9MTM95UeOAu', 'salesperson', '3ab6c771a3c3b49a896849ada6502300827c3312c8b0fd81b209c262bad69360', '2025-07-09 23:41:46'),
(10, 'albert', 'don.coleon136@gmail.com', '$2y$10$ytN2JcIsf.X9Mf/XHHWWvOfprvYthTTOT2X3d4fr6zK5gV61qT3KS', 'manager', '3220450ebcf2e55d010ce1bc3e6f660ea25b3baa054814ba51b6e441fbfb60d5', '2025-07-10 01:49:37'),
(12, 'salesperson kevin', 'bkasike@zetech.ac.ke', '$2y$10$hq20/HFRATSY/jB5nfdMG.lkAhh9bZf0Yb04JrU6dl5F0xzNDJ69u', 'salesperson', '39cd044bd725dc96bd6d6951c5bd15f29c345639b459d6c231e544e287a8b74e', '2025-07-14 21:52:01'),
(13, 'admin', 'kasikeb866@gmail.com', '$2y$10$bLeJ99gztMtKLJoqKyGcyO2LlK.YAnnPgkD.TStYf3CwJLu/yMJFK', 'admin', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `low_stock_notifications`
--
ALTER TABLE `low_stock_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `low_stock_notifications`
--
ALTER TABLE `low_stock_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
