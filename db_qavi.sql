-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 11, 2026 at 04:07 PM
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
-- Database: `db_qavi`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_12_29_000001_create_tb_admin_table', 1),
(2, '2025_12_29_000002_create_tb_category_table', 1),
(3, '2025_12_29_000003_create_tb_product_table', 1),
(4, '2025_12_29_000004_create_tb_product_variants_table', 1),
(5, '2025_12_29_000005_create_tb_reviews_table', 1),
(6, '2025_12_29_000006_create_tb_transactions_table', 1),
(7, '2025_12_29_110736_create_sessions_table', 2),
(8, '2025_12_29_113157_create_cache_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('cUNSOmRtbraf4g7Exc3QC2p2IYYzJ36xJibIxaiD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic09kamZYVGVhZ0F2b2Y3ZW1GdmFMbU92Q0t6M094VVJyM0tiUEJ2NSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZXZpZXcvZ2V0IjtzOjU6InJvdXRlIjtzOjEwOiJyZXZpZXcuZ2V0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1767619667),
('i8fsEP4QolckqHeOoXbPXHKyIV9yo4xESpCjquvU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYktSR0pBdWdRM3VLSEw5OFZ6bEQ3YXVkRnZMb3RLRGh3bFBZS2FhdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZXZpZXcvZ2V0IjtzOjU6InJvdXRlIjtzOjEwOiJyZXZpZXcuZ2V0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768143978),
('OY0MDGHnVm7qW0dJ1f67CDTRJniz8zrbnPzbJQAC', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVk5mSVpqalYzN1lGbEpnOUoyVkxSTXE1TFgyQ2QwWVYyTU5Bcm5HbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZXZpZXcvZ2V0IjtzOjU6InJvdXRlIjtzOjEwOiJyZXZpZXcuZ2V0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1767797408);

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `admin_name` varchar(25) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(60) NOT NULL,
  `admin_telp` varchar(20) NOT NULL,
  `admin_email` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_category`
--

CREATE TABLE `tb_category` (
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(25) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_category`
--

INSERT INTO `tb_category` (`category_id`, `category_name`, `created_at`, `updated_at`) VALUES
(1, 'Coffee', NULL, NULL),
(2, 'Non-Coffee', NULL, NULL),
(3, 'Appetizer', NULL, NULL),
(4, 'Rice Selection', NULL, NULL),
(5, 'Burger Selection', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_product`
--

CREATE TABLE `tb_product` (
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_price` int(11) NOT NULL,
  `product_description` text NOT NULL,
  `product_image` varchar(50) NOT NULL,
  `product_status` tinyint(1) NOT NULL DEFAULT 1,
  `average_rating` decimal(2,1) NOT NULL DEFAULT 0.0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_product`
--

INSERT INTO `tb_product` (`product_id`, `category_id`, `product_name`, `product_price`, `product_description`, `product_image`, `product_status`, `average_rating`, `created_at`, `updated_at`) VALUES
(1, 1, 'Milk Coffee Series', 28000, 'Pilihan varian tersedia. Lihat detail untuk harga.', 'Picture1.png', 1, 4.5, '2025-08-06 06:00:00', NULL),
(2, 1, 'Americano', 22000, 'Pilihan varian tersedia. Lihat detail untuk harga.', 'Americano-lyche-kinda.png', 1, 4.2, '2025-08-06 06:01:00', NULL),
(3, 1, 'Cappuccino', 31000, 'Rich espresso with steamed milk and foam', 'Cappucino.png', 1, 4.3, '2025-08-06 06:02:00', NULL),
(4, 1, 'Long Black', 22000, 'Strong black coffee with hot water', 'long-black.png', 1, 4.0, '2025-08-06 06:03:00', NULL),
(5, 1, 'Butternut Qavi', 35000, 'Signature butternut flavor with coffee', 'butternut-qavi.png', 1, 4.7, '2025-08-06 06:04:00', NULL),
(6, 1, 'Salted Caramel Coffee', 33000, 'Sweet and salty caramel coffee blend', 'salted-caramel-coffee.png', 1, 4.6, '2025-08-06 06:05:00', NULL),
(7, 1, 'Butterscotch Latte', 33000, 'Creamy latte with butterscotch flavor', 'Picture8.png', 1, 4.4, '2025-08-06 06:06:00', NULL),
(8, 1, 'Butter Sea Salt Coffee', 38000, 'Rich butter and sea salt infused coffee', 'Picture9.png', 1, 4.5, '2025-08-06 06:07:00', NULL),
(9, 1, 'Caramel Latte', 33000, 'Smooth latte with caramel sweetness', 'Picture10.png', 1, 4.3, '2025-08-06 06:08:00', NULL),
(10, 1, 'Hazelnut Latte', 33000, 'Nutty hazelnut flavored latte', 'Picture11.png', 1, 4.2, '2025-08-06 06:09:00', NULL),
(11, 1, 'Caffe Latte', 31000, 'Classic espresso with steamed milk', 'Picture12.png', 1, 4.4, '2025-08-06 06:10:00', NULL),
(12, 1, 'Vanilla Latte', 33000, 'Sweet vanilla flavored latte', 'Picture13.png', 1, 4.3, '2025-08-06 06:11:00', NULL),
(13, 1, 'Berry Latte', 31000, 'Fruity berry infused latte', 'Picture7.png', 1, 4.1, '2025-08-06 06:12:00', NULL),
(14, 2, 'Regal Series', 28000, 'Signature non-coffee regal flavor series\n• Vanilla\n• Caramel\n• Hazelnut', 'Picture14.png', 1, 4.6, '2025-08-06 06:13:00', NULL),
(15, 2, 'Chocolate', 22000, 'Rich and creamy chocolate drink', 'Picture15.png', 1, 4.5, '2025-08-06 06:14:00', NULL),
(16, 2, 'Milo Dinosaur', 35000, 'Extra thick Milo with chocolate topping', 'Picture16.png', 1, 4.7, '2025-08-06 06:15:00', NULL),
(17, 2, 'Matcha Latte', 30000, 'Japanese green tea latte', 'Picture17.png', 1, 4.4, '2025-08-06 06:16:00', NULL),
(18, 2, 'Taro', 33000, 'Sweet purple taro flavored drink', 'Picture18.png', 1, 4.3, '2025-08-06 06:17:00', NULL),
(19, 2, 'Korean Strawberry', 33000, 'Fresh Korean-style strawberry drink', 'Picture19.png', 1, 4.5, '2025-08-06 06:18:00', NULL),
(20, 2, 'Strawberry Cheese', 33000, 'Strawberry with creamy cheese foam', 'Picture20.png', 1, 4.6, '2025-08-06 06:19:00', NULL),
(21, 2, 'Tea Qavi', 18000, 'Signature Qavi tea blend', 'Picture21.png', 1, 4.2, '2025-08-06 06:20:00', NULL),
(22, 2, 'Lemon Tea', 25000, 'Refreshing lemon with tea', 'Picture22.png', 1, 4.3, '2025-08-06 06:21:00', NULL),
(23, 2, 'Lychee Tea', 28000, 'Sweet lychee infused tea', 'Picture23.png', 1, 4.4, '2025-08-06 06:22:00', NULL),
(24, 2, 'Lemongrass', 25000, 'Aromatic lemongrass herbal drink', 'Picture24.png', 1, 4.1, '2025-08-06 06:23:00', NULL),
(25, 2, 'Lavender Lychee Tea', 38000, 'Floral lavender with sweet lychee', 'Picture25.png', 1, 4.8, '2025-08-06 06:24:00', NULL),
(26, 2, 'Virgin Mojito', 35000, 'Refreshing mint lime mocktail', 'Picture26.png', 1, 4.5, '2025-08-06 06:25:00', NULL),
(27, 2, 'Coco Pineapple', 33000, 'Tropical coconut and pineapple blend', 'Picture27.png', 1, 4.4, '2025-08-06 06:26:00', NULL),
(28, 2, 'Strawberry Peach', 42000, 'Sweet strawberry and peach combination', 'Picture28.png', 1, 4.7, '2025-08-06 06:27:00', NULL),
(29, 2, 'Oreo Milkshake', 38000, 'Creamy milkshake with Oreo cookies', 'Picture29.png', 1, 4.6, '2025-08-06 06:28:00', NULL),
(30, 2, 'Matcha Milkshake', 48000, 'Green tea flavored creamy milkshake', 'Picture30.png', 1, 4.5, '2025-08-06 06:29:00', NULL),
(31, 2, 'Taro Milkshake', 38000, 'Sweet taro flavored milkshake', 'Picture31.png', 1, 4.4, '2025-08-06 06:30:00', NULL),
(32, 2, 'Strawberry Milkshake', 48000, 'Fresh strawberry creamy milkshake', 'Picture32.png', 1, 4.7, '2025-08-06 06:31:00', NULL),
(33, 2, 'Greenwood Milkshake', 48000, 'Special greenwood flavor milkshake', 'Picture33.png', 1, 4.3, '2025-08-06 06:32:00', NULL),
(34, 3, 'Mixed Platter', 25000, 'Assorted appetizer selection', 'Picture34.png', 1, 4.5, '2025-08-06 06:33:00', NULL),
(35, 3, 'Fries Cheese', 28000, 'Crispy fries with melted cheese', 'Picture35.png', 1, 4.6, '2025-08-06 06:34:00', NULL),
(36, 3, 'Nachos', 22000, 'Crispy tortilla chips with toppings', 'Picture36.png', 1, 4.3, '2025-08-06 06:35:00', NULL),
(37, 3, 'Mac N Cheese', 22000, 'Creamy macaroni with cheese', 'Picture37.png', 1, 4.4, '2025-08-06 06:36:00', NULL),
(38, 3, 'French Salty Fries', 25000, 'Classic salted french fries', 'Picture38.png', 1, 4.5, '2025-08-06 06:37:00', NULL),
(39, 3, 'Piscok', 25000, 'Banana filled with chocolate in spring roll', 'Picture39.png', 1, 4.7, '2025-08-06 06:38:00', NULL),
(40, 3, 'Qavi Churros', 22000, 'Signature Qavi style churros', 'Picture40.png', 1, 4.6, '2025-08-06 06:39:00', NULL),
(41, 3, 'Cireng', 25000, 'Indonesian tapioca flour snack', 'Picture41.png', 1, 4.2, '2025-08-06 06:40:00', NULL),
(42, 3, 'Bomboloni', 25000, 'Italian filled doughnuts', 'Picture42.png', 1, 4.4, '2025-08-06 06:41:00', NULL),
(43, 3, 'Dimsum', 28000, 'Steamed Chinese dumplings', 'Picture43.png', 1, 4.5, '2025-08-06 06:42:00', NULL),
(44, 4, 'Menchi Katsu', 38000, 'Japanese minced meat cutlet with rice', 'Picture44.png', 1, 4.6, '2025-08-06 06:43:00', NULL),
(45, 4, 'Sambal Matah', 35000, 'Balinese raw sambal with rice', 'Picture45.png', 1, 4.7, '2025-08-06 06:44:00', NULL),
(46, 4, 'Nanban', 35000, 'Japanese fried chicken with rice', 'Picture46.png', 1, 4.5, '2025-08-06 06:45:00', NULL),
(47, 4, 'Original Fried Rice', 22000, 'Classic Indonesian fried rice', 'Picture47.png', 1, 4.3, '2025-08-06 06:46:00', NULL),
(48, 4, 'Chicken Fried Rice', 27000, 'Fried rice with chicken pieces', 'Picture47.png', 1, 4.4, '2025-08-06 06:47:00', NULL),
(49, 4, 'Beef Fried Rice', 33000, 'Fried rice with beef slices', 'Picture47.png', 1, 4.6, '2025-08-06 06:48:00', NULL),
(50, 5, 'Al Capone', 42000, 'Signature beef burger with special sauce', 'Picture48.png', 1, 4.8, '2025-08-06 06:49:00', NULL),
(51, 5, 'Chicken Dirty', 35000, 'Spicy chicken burger with dirty sauce', 'Picture49.png', 1, 4.5, '2025-08-06 06:50:00', NULL),
(52, 5, 'Maldivian Smash', 42000, 'Smash burger with tropical flavors', 'Picture50.png', 1, 4.6, '2025-08-06 06:51:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_product_variants`
--

CREATE TABLE `tb_product_variants` (
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `variant_name` varchar(50) NOT NULL,
  `variant_price` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_product_variants`
--

INSERT INTO `tb_product_variants` (`variant_id`, `product_id`, `variant_name`, `variant_price`, `created_at`, `updated_at`) VALUES
(1, 1, 'Qavi', 28000, NULL, NULL),
(2, 1, 'Taro', 31000, NULL, NULL),
(3, 1, 'Regal', 31000, NULL, NULL),
(4, 1, 'Qahava', 33000, NULL, NULL),
(5, 2, 'Americano', 22000, NULL, NULL),
(6, 2, 'Americano Lychee', 30000, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_reviews`
--

CREATE TABLE `tb_reviews` (
  `review_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_name` varchar(255) NOT NULL,
  `rating` int(11) NOT NULL,
  `review_text` text DEFAULT NULL,
  `review_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_transactions`
--

CREATE TABLE `tb_transactions` (
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `order_code` varchar(50) NOT NULL DEFAULT '',
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(20) DEFAULT NULL,
  `payment_payload` text DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `variant_name` varchar(50) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `transaction_date` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `tb_admin_username_unique` (`username`);

--
-- Indexes for table `tb_category`
--
ALTER TABLE `tb_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tb_product`
--
ALTER TABLE `tb_product`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `tb_product_category_id_foreign` (`category_id`);

--
-- Indexes for table `tb_product_variants`
--
ALTER TABLE `tb_product_variants`
  ADD PRIMARY KEY (`variant_id`),
  ADD KEY `tb_product_variants_product_id_foreign` (`product_id`);

--
-- Indexes for table `tb_reviews`
--
ALTER TABLE `tb_reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `tb_reviews_product_id_foreign` (`product_id`);

--
-- Indexes for table `tb_transactions`
--
ALTER TABLE `tb_transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `tb_transactions_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `admin_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_category`
--
ALTER TABLE `tb_category`
  MODIFY `category_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_product`
--
ALTER TABLE `tb_product`
  MODIFY `product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `tb_product_variants`
--
ALTER TABLE `tb_product_variants`
  MODIFY `variant_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_reviews`
--
ALTER TABLE `tb_reviews`
  MODIFY `review_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_transactions`
--
ALTER TABLE `tb_transactions`
  MODIFY `transaction_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_product`
--
ALTER TABLE `tb_product`
  ADD CONSTRAINT `tb_product_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `tb_category` (`category_id`);

--
-- Constraints for table `tb_product_variants`
--
ALTER TABLE `tb_product_variants`
  ADD CONSTRAINT `tb_product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `tb_product` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `tb_reviews`
--
ALTER TABLE `tb_reviews`
  ADD CONSTRAINT `tb_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `tb_product` (`product_id`);

--
-- Constraints for table `tb_transactions`
--
ALTER TABLE `tb_transactions`
  ADD CONSTRAINT `tb_transactions_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `tb_product` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
