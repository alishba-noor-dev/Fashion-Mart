-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 08:35 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fashion_mart_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`) VALUES
(9, 'Bags'),
(7, 'Footware'),
(1, 'Jewelry'),
(6, 'Kids'),
(8, 'Men\'s wear'),
(3, 'Rings'),
(4, 'Shoes'),
(2, 'Watch'),
(5, 'Women\'s wear');

-- --------------------------------------------------------

--
-- Table structure for table `customer_ledgers`
--

CREATE TABLE `customer_ledgers` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `paid_amount` decimal(10,2) DEFAULT NULL,
  `due_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('Paid','Partial','Pending') DEFAULT 'Pending',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_ledgers`
--

INSERT INTO `customer_ledgers` (`id`, `customer_name`, `customer_phone`, `total_amount`, `paid_amount`, `due_amount`, `status`, `updated_at`) VALUES
(1, 'Aleeza', '03125524868', 2900.00, 0.00, 2900.00, 'Pending', '2026-03-02 09:22:32'),
(2, 'Wania', '03123454321', 7100.00, 0.00, 7100.00, 'Pending', '2026-07-03 06:06:59');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `expense_name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expense_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `expense_name`, `amount`, `expense_date`) VALUES
(2, 'Chai / Biscuit', 180.00, '2026-03-02 06:17:35'),
(3, 'Lunch', 300.00, '2026-03-02 06:52:20'),
(5, 'Chai / Biscuit', 200.00, '2026-03-03 09:16:48'),
(6, 'Electricity Bill', 1500.00, '2026-03-03 09:17:19'),
(7, 'Electricity Bill', 12000.00, '2026-03-07 08:15:16');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` text NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_phone`, `customer_address`, `product_name`, `price`, `order_date`, `status`) VALUES
(1, 'Aleeza Noor', '03125524868', 'Naseerabad, Rawalpindi Street No:20', 'Shoes4  ', 3446, '2026-03-03 07:47:07', 'Delivered'),
(2, 'Shaista', '03425260825', 'Naseerabad, Rawalpindi street no 4 house no k512', 'Watch 8  ', 5019, '2026-03-03 11:24:42', 'Delivered'),
(3, 'Shaista Khalil', '03425260825', 'Naseerabad, Street no:4 house no k512', 'Makeup    ', 6541, '2026-03-03 11:26:45', 'Pending'),
(4, 'gffd', '4343', 'ddf', 'Shoes    ', 2614, '2026-03-03 12:04:22', 'Pending'),
(5, 'Darain Abbas ', '03140817012', 'Naseerabad, Street No:11 ', 'Shirt ', 12988, '2026-03-03 15:39:58', 'Pending'),
(6, 'Sundas', '03124567843', 'gygguguy', 'Shoes    ', 9079, '2026-03-04 07:37:34', 'Pending'),
(7, 'ALI', '03425368543', 'Qasimabad house no k/5', 'Jewelry  .webp', 1902, '2026-03-04 11:40:42', 'Delivered'),
(8, 'Aliya', '03125524868', 'hgfsdgdfgd', 'Jewelry40 ', 10510, '2026-05-13 14:24:38', 'Delivered'),
(9, 'Faria', '03131519024', 'Street No 14, Naseerabad', 'Makeup  ', 6069, '2026-07-03 04:36:46', 'Delivered'),
(10, 'rida', '03131519024', 'Street No 14, Naseerabad', 'Dress  ', 14088, '2026-07-03 04:41:14', 'Delivered'),
(11, 'Tania', '03131519024', 'Street No 23', 'Dress   ', 3992, '2026-07-03 04:45:34', 'Delivered'),
(12, 'Noor', '03131519024', 'Street No 23', 'Dress  ', 2293, '2026-07-03 06:07:36', 'Delivered'),
(13, 'Dania', '03125524868', 'Street No 21', 'Watch4  ', 4366, '2026-07-11 06:40:40', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `purchase_price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) NOT NULL,
  `stock_qty` int(11) NOT NULL,
  `min_stock` int(11) DEFAULT 5,
  `image` varchar(255) DEFAULT NULL,
  `product_image` varchar(255) DEFAULT 'default.jpg',
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `barcode`, `product_name`, `category`, `purchase_price`, `sale_price`, `stock_qty`, `min_stock`, `image`, `product_image`, `description`) VALUES
(1, '89012345', 'Watch', 'Women\'s Wear', 1800.00, 2000.00, 11, 5, NULL, 'default.jpg', NULL),
(2, '7804321', 'Ring', 'Women\'s Wear', 800.00, 1000.00, 21, 3, NULL, 'default.jpg', NULL),
(3, '430516', 'Breclet', 'Women\'s Wear', 1200.00, 1500.00, 20, 2, NULL, 'default.jpg', NULL),
(4, '430123', 'Earings', 'Women\'s Wear', 2000.00, 2200.00, 1, 5, NULL, 'default.jpg', NULL),
(5, '3456721', 'Shoes', 'Footware', 2500.00, 3000.00, 21, 10, NULL, 'default.jpg', NULL),
(7, '345623', 'Watch', 'Watch', 1600.00, 1900.00, 32, 5, 'watch3.jpg.jpg', 'default.jpg', NULL),
(10, '89012346', 'Watch', 'Watch', 1000.00, 1200.00, 16, 5, 'download.htm', 'default.jpg', NULL),
(11, '999999', 'Watch', 'Watch', 1000.00, 1200.00, 14, 5, 'Hc97b24369741493cbf1d2d14df8b05e8m.avif', 'default.jpg', NULL),
(12, '445566', 'Watch', 'Watch', 1500.00, 2000.00, 16, 5, 'f49eefd6cf179e781e152ca2f83e0fe6.jpg_960x960q80.jpg_.webp', 'default.jpg', NULL),
(13, '345621', 'Watch', 'Women', 1400.00, 1800.00, 15, 5, 'df126524d4d09a0e52837118b95dc090.jpg', 'default.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `customer_name` varchar(100) DEFAULT 'Guest',
  `total_amount` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `payable` decimal(10,2) NOT NULL,
  `sale_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_phone` varchar(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `invoice_no`, `customer_name`, `total_amount`, `discount`, `payable`, `sale_date`, `customer_phone`) VALUES
(1, 'INV-67138', 'Guest', 3000.00, 0.00, 3000.00, '2026-03-02 04:38:11', ''),
(2, 'INV-66897', 'Guest', 3000.00, 0.00, 3000.00, '2026-03-02 04:44:31', ''),
(4, 'INV-33704', 'Wania', 1500.00, 0.00, 1500.00, '2026-03-02 05:54:10', '03123454321'),
(5, 'INV-66359', 'Mahnoor', 1800.00, 0.00, 1800.00, '2026-03-02 06:49:49', '03235197830'),
(6, 'INV-79843', 'Guest', 1800.00, 200.00, 1800.00, '2026-03-02 07:43:49', ''),
(7, 'INV-23236', 'Shaista', 800.00, 200.00, 800.00, '2026-03-02 08:34:48', '0312435231'),
(8, 'INV-50467', 'Amna', 1900.00, 300.00, 1900.00, '2026-03-02 08:35:27', '0314075167'),
(9, 'INV-91019', 'Guest', 1000.00, 0.00, 1000.00, '2026-03-02 09:18:32', ''),
(10, 'INV-42325', 'Guest', 1400.00, 100.00, 1400.00, '2026-03-02 09:19:04', ''),
(11, 'INV-18444', 'Aleeza', 2900.00, 100.00, 2900.00, '2026-03-02 09:22:32', '03125524868'),
(12, 'INV-73795', 'Noor', 1800.00, 100.00, 1800.00, '2026-03-03 09:14:51', '03234567834'),
(13, 'INV-76965', 'Mahnoor', 2900.00, 100.00, 2900.00, '2026-03-03 09:15:30', '0312435231'),
(14, 'INV-24970', 'gfgf', 1500.00, 500.00, 1500.00, '2026-05-13 14:22:58', '56575657'),
(15, 'INV-65553', 'Wania', 1800.00, 200.00, 1800.00, '2026-07-03 04:07:08', '03123454321'),
(16, 'INV-12267', 'rida', 1800.00, 200.00, 1800.00, '2026-07-03 04:40:20', '03123454321'),
(17, 'INV-51305', 'Tania', 1800.00, 200.00, 1800.00, '2026-07-03 04:44:51', '03123454321');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_name`, `qty`, `price`, `subtotal`) VALUES
(1, 1, 'Watch', 2, 1500.00, 3000.00),
(2, 2, 'Watch', 2, 1500.00, 3000.00),
(4, 4, 'Watch', 1, 1500.00, 1500.00),
(5, 5, 'Breclet', 2, 900.00, 1800.00),
(6, 6, 'Earings', 2, 1000.00, 2000.00),
(7, 7, 'Ring', 1, 1000.00, 1000.00),
(8, 8, 'Earings', 1, 2200.00, 2200.00),
(9, 9, 'Ring', 1, 1000.00, 1000.00),
(10, 10, 'Breclet', 1, 1500.00, 1500.00),
(11, 11, 'Shoes', 1, 3000.00, 3000.00),
(12, 12, 'Watch', 1, 1900.00, 1900.00),
(13, 13, 'Shoes', 1, 3000.00, 3000.00),
(14, 14, 'Watch', 1, 2000.00, 2000.00),
(15, 15, 'Watch', 1, 2000.00, 2000.00),
(16, 16, 'Watch', 1, 2000.00, 2000.00),
(17, 17, 'Watch', 1, 2000.00, 2000.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `customer_ledgers`
--
ALTER TABLE `customer_ledgers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barcode` (`barcode`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `customer_ledgers`
--
ALTER TABLE `customer_ledgers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
