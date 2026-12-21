-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 09:02 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coffeeshop_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `material_tbl`
--

CREATE TABLE `material_tbl` (
  `material_id` int(4) NOT NULL,
  `material_name` varchar(100) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `price_per_unit` decimal(10,2) NOT NULL,
  `stock_qty` int(5) NOT NULL,
  `min_stock` int(5) NOT NULL,
  `supplier_id` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `material_tbl`
--

INSERT INTO `material_tbl` (`material_id`, `material_name`, `unit`, `price_per_unit`, `stock_qty`, `min_stock`, `supplier_id`) VALUES
(2001, 'เมล็ดกาแฟอาราบิก้า', 'กก.', 350.00, 20, 5, 1),
(2002, 'นมสด', 'ลิตร', 45.00, 30, 10, 2),
(2003, 'แก้วพลาสติก 16oz', 'ชิ้น', 2.00, 500, 100, 3),
(2004, 'น้ำเชื่อมวานิลลา	', 'ขวด	', 120.00, 8, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_detail_tbl`
--

CREATE TABLE `order_detail_tbl` (
  `order_detail_id` int(4) NOT NULL,
  `order_id` int(4) NOT NULL,
  `material_id` int(4) NOT NULL,
  `qty` int(4) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_detail_tbl`
--

INSERT INTO `order_detail_tbl` (`order_detail_id`, `order_id`, `material_id`, `qty`, `price`) VALUES
(1, 1001, 2001, 5, 350.00),
(2, 1002, 2002, 20, 45.00),
(3, 1003, 2003, 500, 2.00),
(3, 1003, 2003, 500, 2.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_tbl`
--

CREATE TABLE `order_tbl` (
  `order_id` int(4) NOT NULL,
  `supplier_id` int(4) NOT NULL,
  `order_date` datetime NOT NULL,
  `status` varchar(50) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_tbl`
--

INSERT INTO `order_tbl` (`order_id`, `supplier_id`, `order_date`, `status`, `total_price`) VALUES
(1001, 1001, '2026-12-15 00:00:00', 'ได้รับแล้ว', 1750.00),
(1002, 1002, '2026-12-18 00:00:00', 'รอดำเนินการ	', 900.00),
(1003, 1003, '2026-12-20 00:00:00', 'กำลังจัดส่ง', 750.00);

-- --------------------------------------------------------

--
-- Table structure for table `supplier_tbl`
--

CREATE TABLE `supplier_tbl` (
  `supplier_id` int(4) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `supplier_phone` varchar(20) NOT NULL,
  `supplier_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier_tbl`
--

INSERT INTO `supplier_tbl` (`supplier_id`, `supplier_name`, `supplier_phone`, `supplier_address`) VALUES
(1, 'บจก.กาแฟไทย', '081-234-5678', '123 ถ.สุขุมวิท กรุงเทพฯ'),
(2, 'ฟาร์มนมสด', '089-111-2222', '45 ถ.เกษตร เชียงใหม่'),
(3, 'ร้านบรรจุภัณฑ์ดี', '062-333-4444', '78 ถ.รามคำแหง กรุงเทพฯ');

-- --------------------------------------------------------

--
-- Table structure for table `user_tbl`
--

CREATE TABLE `user_tbl` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_tbl`
--

INSERT INTO `user_tbl` (`user_id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
