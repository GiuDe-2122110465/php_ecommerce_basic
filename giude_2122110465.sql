-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 16, 2025 at 06:14 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `giude_2122110465`
--

-- --------------------------------------------------------

--
-- Table structure for table `giude_brands`
--

CREATE TABLE `giude_brands` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(255) DEFAULT NULL,
  `alias` varchar(100) DEFAULT NULL,
  `trash` tinyint(4) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `giude_brands`
--

INSERT INTO `giude_brands` (`brand_id`, `brand_name`, `alias`, `trash`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Nike', 'nike', 0, 1, '2025-12-09 13:29:06', NULL),
(2, 'Adidas', 'adidas', 0, 1, '2025-12-09 13:29:06', NULL),
(3, 'Puma', 'puma', 0, 1, '2025-12-09 13:29:06', NULL),
(4, 'Reebok', 'reebok', 0, 1, '2025-12-09 13:29:06', NULL),
(5, 'Converse', 'converse', 0, 1, '2025-12-09 13:29:06', NULL),
(6, 'New Balance', 'new-balance', 0, 1, '2025-12-09 13:29:06', NULL),
(7, 'Under Armour', 'under-armour', 0, 1, '2025-12-09 13:29:06', NULL),
(8, 'Asics', 'asics', 0, 1, '2025-12-09 13:29:06', NULL),
(9, 'Fila', 'fila', 0, 1, '2025-12-09 13:29:06', NULL),
(10, 'Vans', 'vans', 0, 1, '2025-12-09 13:29:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `giude_categories`
--

CREATE TABLE `giude_categories` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(255) DEFAULT NULL,
  `alias` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `trash` tinyint(4) DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `giude_categories`
--

INSERT INTO `giude_categories` (`cat_id`, `cat_name`, `alias`, `parent_id`, `trash`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Thời Trang Nam', 'thoi-trang-nam', 0, 0, 1, '2025-12-03 13:36:46', NULL),
(2, 'Thời Trang Nữ', 'thoi-trang-nu', 0, 0, 1, '2025-12-03 13:36:46', NULL),
(3, 'Điện Thoại & Laptop', 'dien-thoai-laptop', 0, 0, 1, '2025-12-03 13:36:46', NULL),
(4, 'Đồ Gia Dụng', 'do-gia-dung', 0, 0, 1, '2025-12-03 13:36:46', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `giude_contacts`
--

CREATE TABLE `giude_contacts` (
  `contacts_id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `trash` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `giude_links`
--

CREATE TABLE `giude_links` (
  `link_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `image` varchar(250) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `display_order` tinyint(4) DEFAULT NULL,
  `trash` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `giude_orders`
--

CREATE TABLE `giude_orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `total` float(10,2) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `status` tinyint(2) DEFAULT NULL,
  `trash` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `giude_orders`
--

INSERT INTO `giude_orders` (`order_id`, `user_id`, `customer_name`, `address`, `phone`, `email`, `total`, `note`, `status`, `trash`, `created_at`, `updated_at`) VALUES
(2, NULL, '1', 'VN', '1', 'boxcc123@gmail.com', 5700000.00, '1', 1, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, NULL, 'test1', 'VN', '123', 'test1@gmail.com', 138.00, '0', 1, 0, '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `giude_pages`
--

CREATE TABLE `giude_pages` (
  `page_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `trash` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `giude_pages`
--

INSERT INTO `giude_pages` (`page_id`, `title`, `content`, `created_by`, `status`, `trash`, `created_at`, `updated_at`) VALUES
(3, 'Chính sách bảo mật', 'Chính sách bảo mật thông tin khách hàng khi mua sắm tại website.', 1, 1, 0, '2025-12-05 12:49:28', NULL),
(4, 'Điều khoản sử dụng', 'Quy định khi truy cập và sử dụng dịch vụ trên website.', 1, 1, 0, '2025-12-05 12:49:28', NULL),
(5, 'Chính sách bảo hành', 'Quy định về thời gian và điều kiện bảo hành sản phẩm.', 1, 1, 0, '2025-12-05 12:49:28', NULL),
(6, 'Chính sách đổi trả', 'Hướng dẫn đổi trả sản phẩm trong vòng 7 ngày nếu lỗi từ nhà sản xuất.', 1, 1, 0, '2025-12-05 12:49:28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `giude_products`
--

CREATE TABLE `giude_products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `alias` varchar(100) DEFAULT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `price` float(10,2) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `trash` tinyint(1) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `sale_price` float DEFAULT NULL,
  `summary` varchar(100) DEFAULT NULL,
  `view` int(50) DEFAULT NULL,
  `tag` varchar(255) DEFAULT NULL,
  `launch_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `giude_products`
--

INSERT INTO `giude_products` (`product_id`, `product_name`, `alias`, `cat_id`, `brand_id`, `detail`, `price`, `image`, `trash`, `status`, `created_at`, `updated_at`, `sale_price`, `summary`, `view`, `tag`, `launch_date`) VALUES
(117, 'sửa Sản phẩm 2 2', 'sua-san-pham-2-2', 1, 2, '  Chi tiết sản phẩm 2...', 150000.00, 'test02.jpg', 0, 1, '2025-12-14 02:03:05', '2025-12-13 20:03:05', 0, '0', 15, 'new', '2025-12-08 21:14:23'),
(118, 'Sản phẩm 3', 'san-pham-3', 2, 2, 'Chi tiết sản phẩm 3...', 180000.00, 'test03.jpg', 0, 1, '2025-12-12 01:22:46', NULL, NULL, 'Tóm tắt sản phẩm 3', 20, 'khuyen-mai', '2025-12-07 21:14:23'),
(119, 'Sản phẩm 4', 'san-pham-4', 2, 1, 'Chi tiết sản phẩm 4...', 200000.00, 'test04.jpg', 0, 1, '2025-12-12 01:22:50', NULL, NULL, 'Tóm tắt sản phẩm 4', 25, 'ban-chay', '2025-12-06 21:14:23'),
(120, 'Sản phẩm 5', 'san-pham-5', 3, 2, 'Chi tiết sản phẩm 5...', 250000.00, 'test05.jpg', 0, 1, '2025-12-12 03:36:58', NULL, NULL, 'Tóm tắt sản phẩm 5', 30, 'giam-gia', '2025-12-05 21:14:23'),
(121, 'Sản phẩm 6', 'san-pham-6', 1, 3, 'Chi tiết sản phẩm 6...', 300000.00, 'test06.jpg', 0, 0, '2025-12-12 03:37:01', NULL, NULL, 'Tóm tắt sản phẩm 6', 40, 'new', '2025-12-04 21:14:23'),
(122, 'Sản phẩm 7', 'san-pham-7', 3, 1, 'Chi tiết sản phẩm 7...', 350000.00, 'test07.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 7', 45, 'trend', '2025-12-03 21:14:23'),
(123, 'Sản phẩm 8', 'san-pham-8', 3, 2, 'Chi tiết sản phẩm 8...', 400000.00, 'test08.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 8', 12, 'hot', '2025-12-02 21:14:23'),
(124, 'Sản phẩm 9', 'san-pham-9', 2, 3, 'Chi tiết sản phẩm 9...', 450000.00, 'test09.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 9', 28, 'khuyen-mai', '2025-12-01 21:14:23'),
(125, 'Sản phẩm 10', 'san-pham-10', 1, 1, 'Chi tiết sản phẩm 10...', 480000.00, 'test10.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 10', 33, 'hot', '2025-11-30 21:14:23'),
(126, 'Sản phẩm 11', 'san-pham-11', 2, 1, 'Chi tiết sản phẩm 11...', 520000.00, 'test11.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 11', 50, 'sale', '2025-11-29 21:14:23'),
(127, 'Sản phẩm 12', 'san-pham-12', 2, 2, 'Chi tiết sản phẩm 12...', 550000.00, 'test12.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 12', 14, 'new', '2025-11-28 21:14:23'),
(128, 'Sản phẩm 13', 'san-pham-13', 3, 1, 'Chi tiết sản phẩm 13...', 600000.00, 'test13.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 13', 60, 'ban-chay', '2025-11-27 21:14:23'),
(129, 'Sản phẩm 14', 'san-pham-14', 3, 2, 'Chi tiết sản phẩm 14...', 650000.00, 'test14.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 14', 90, 'hot', '2025-11-26 21:14:23'),
(130, 'Sản phẩm 15', 'san-pham-15', 1, 1, 'Chi tiết sản phẩm 15...', 700000.00, 'test15.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 15', 22, 'giam-gia', '2025-11-25 21:14:23'),
(131, 'Sản phẩm 16', 'san-pham-16', 1, 3, 'Chi tiết sản phẩm 16...', 750000.00, 'test16.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 16', 76, 'trend', '2025-11-24 21:14:23'),
(132, 'Sản phẩm 17', 'san-pham-17', 3, 2, 'Chi tiết sản phẩm 17...', 800000.00, 'test17.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 17', 41, 'hot', '2025-11-23 21:14:23'),
(133, 'Sản phẩm 18', 'san-pham-18', 2, 3, 'Chi tiết sản phẩm 18...', 850000.00, 'test18.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 18', 12, 'sale', '2025-11-22 21:14:23'),
(134, 'Sản phẩm 19', 'san-pham-19', 2, 1, 'Chi tiết sản phẩm 19...', 900000.00, 'test19.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 19', 54, 'new', '2025-11-21 21:14:23'),
(135, 'Sản phẩm 20', 'san-pham-20', 3, 2, 'Chi tiết sản phẩm 20...', 920000.00, 'test20.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 20', 30, 'hot', '2025-11-20 21:14:23'),
(136, 'Sản phẩm 21', 'san-pham-21', 1, 1, 'Chi tiết sản phẩm 21...', 950000.00, 'test21.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 21', 65, 'ban-chay', '2025-11-19 21:14:23'),
(137, 'Sản phẩm 22', 'san-pham-22', 2, 2, 'Chi tiết sản phẩm 22...', 980000.00, 'test22.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 22', 21, 'trend', '2025-11-18 21:14:23'),
(138, 'Sản phẩm 23', 'san-pham-23', 3, 1, 'Chi tiết sản phẩm 23...', 1000000.00, 'test23.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 23', 34, 'hot', '2025-11-17 21:14:23'),
(139, 'Sản phẩm 24', 'san-pham-24', 1, 2, 'Chi tiết sản phẩm 24...', 1050000.00, 'test24.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 24', 77, 'new', '2025-11-16 21:14:23'),
(140, 'Sản phẩm 25', 'san-pham-25', 2, 3, 'Chi tiết sản phẩm 25...', 1100000.00, 'test25.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 25', 18, 'hot', '2025-11-15 21:14:23'),
(141, 'Sản phẩm 26', 'san-pham-26', 3, 1, 'Chi tiết sản phẩm 26...', 1200000.00, 'test26.jpg', 0, 1, '2025-12-10 14:14:23', NULL, NULL, 'Tóm tắt sản phẩm 26', 99, 'khuyen-mai', '2025-11-14 21:14:23'),
(146, 'mới thêm 1', 'moi-them-1', 3, 1, 'mới thêm 1', 10000.00, '1765376121_test06.jpg', 0, 1, '2025-12-10 14:16:36', '2025-12-10 08:15:21', 0, 'mới thêm 1', 0, 'hot', '2025-12-11 21:16:25'),
(147, 'test1', 'test1', 3, 2, 'test1', 111.00, '1765376958_test05.jpg', 0, 1, '2025-12-12 01:22:41', '2025-12-10 08:29:18', 0, 'test1', 0, 'hot', '2025-12-10 21:29:00'),
(148, 'moi1', 'moi1', 3, 2, 'moi1', 1.00, '1765454890_test06.jpg', 0, 1, '2025-12-11 06:08:10', '2025-12-11 06:08:10', 0, 'moi1', 0, 'hot', '0000-00-00 00:00:00'),
(149, 'ok ok ok', '', 3, 2, ' Sản phẩm 102 ok like1', 12121.00, '1765676854_test18.jpg', 0, 0, '2025-12-14 01:50:06', '2025-12-13 19:50:06', 0, '0', 0, 'hot', '2025-12-14 08:47:00');

-- --------------------------------------------------------

--
-- Table structure for table `giude_users`
--

CREATE TABLE `giude_users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `avatar` varchar(250) DEFAULT NULL,
  `pass` varchar(255) DEFAULT NULL,
  `trash` tinyint(1) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `user_type` enum('user','admin') DEFAULT 'user',
  `admin_level` tinyint(2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `giude_users`
--

INSERT INTO `giude_users` (`user_id`, `username`, `fullname`, `avatar`, `pass`, `trash`, `status`, `email`, `user_type`, `admin_level`, `created_at`, `updated_at`) VALUES
(7, 'admin', 'admin', NULL, '$2y$10$DbYGNuwCAEGTprg6CmHLS.AiBXhgwkB/.w3.1b.7b7WBRznXlccz2', 0, 1, 'admin@gmail.com', 'admin', NULL, '2025-12-13 07:18:38', '2025-12-13 01:17:50'),
(8, 'usertest1', 'usertest1', NULL, '$2y$10$IT4trQWVw/eTdVXMfyIMku01RpXld8ANRllLXJeWV1/tDvykzYJvC', 0, 1, 'usertest1@gmail.com', 'user', NULL, '2025-12-13 01:18:10', '2025-12-13 01:18:10'),
(9, 'usertest2', 'usertest2', NULL, '$2y$10$EXoUHKay1n1F8z8eLXBkd.TGfTKnQcwacQSBLnw78SX8983LS1o4u', 0, 1, 'usertest2@gmail.com', 'user', NULL, '2025-12-13 01:18:26', '2025-12-13 01:18:26'),
(10, 'usertest3', 'usertest3', NULL, '$2y$10$yazhQ8hTzH1ayMC42/AkPuakqCiyrPxvikcsf5gdE7bbdgBFFvWd.', 0, 1, 'usertest3@gmail.com', 'user', NULL, '2025-12-13 08:24:30', '2025-12-13 08:24:30'),
(11, 'usertest4', 'usertest4', NULL, '$2y$10$Q7h8ore9eunFA37qmOvWWe9WVEjDjqadiqBTioq2Lzy4GeHXw6iXq', 0, 1, 'usertest4@gmail.com', 'user', NULL, '2025-12-13 08:29:06', '2025-12-13 08:29:06');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_detail_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` float DEFAULT NULL,
  `quantity` smallint(6) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`order_detail_id`, `order_id`, `product_id`, `price`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 2, 146, 10000, 5, '2025-12-13 07:26:55', '2025-12-13 07:26:55'),
(2, 2, 141, 1200000, 4, '2025-12-13 07:26:55', '2025-12-13 07:26:55'),
(3, 2, 120, 250000, 1, '2025-12-13 07:26:55', '2025-12-13 07:26:55'),
(4, 2, 119, 200000, 3, '2025-12-13 07:26:55', '2025-12-13 07:26:55'),
(5, 3, 116, 9, 3, '2025-12-13 08:34:13', '2025-12-13 08:34:13'),
(6, 3, 147, 111, 1, '2025-12-13 08:34:13', '2025-12-13 08:34:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `giude_brands`
--
ALTER TABLE `giude_brands`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `giude_categories`
--
ALTER TABLE `giude_categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `giude_contacts`
--
ALTER TABLE `giude_contacts`
  ADD PRIMARY KEY (`contacts_id`);

--
-- Indexes for table `giude_links`
--
ALTER TABLE `giude_links`
  ADD PRIMARY KEY (`link_id`);

--
-- Indexes for table `giude_orders`
--
ALTER TABLE `giude_orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `giude_pages`
--
ALTER TABLE `giude_pages`
  ADD PRIMARY KEY (`page_id`);

--
-- Indexes for table `giude_products`
--
ALTER TABLE `giude_products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `giude_users`
--
ALTER TABLE `giude_users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_detail_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `giude_brands`
--
ALTER TABLE `giude_brands`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `giude_categories`
--
ALTER TABLE `giude_categories`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `giude_contacts`
--
ALTER TABLE `giude_contacts`
  MODIFY `contacts_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `giude_links`
--
ALTER TABLE `giude_links`
  MODIFY `link_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `giude_orders`
--
ALTER TABLE `giude_orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `giude_pages`
--
ALTER TABLE `giude_pages`
  MODIFY `page_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `giude_products`
--
ALTER TABLE `giude_products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=150;

--
-- AUTO_INCREMENT for table `giude_users`
--
ALTER TABLE `giude_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
