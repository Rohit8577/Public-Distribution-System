-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2024 at 03:01 PM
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
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `shop_code` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `shop_code`, `email`, `password`, `username`, `mobile`, `address`) VALUES
(1, 110, 'bindrohit98@gmail.com', '8577', 'Rohit', '+91-8577813247', 'Kanji House, gopiganj'),
(16, 112, 'ravi@gmail.com', '12345', 'Ravi', '9336376721', 'Allahpur , prayagraj'),
(17, 111, 'ranjeet@gmail.com', '100', 'Ranjeet', '+91-6394343629', 'Kabirnagar'),
(23, 113, 'harsh@gmail.com', '12345', 'Dhiraj', '9335781949', 'Salori Pryagraj'),
(26, 114, 'abdulah@gmail.com', '12345', 'abdulah', '1010101010', 'Pryagraj'),
(27, 115, 'gaurav@gmail.com', '12345', 'Gaurav', '2020202020', 'Mirzapur'),
(28, 116, 'dhiraj@gmail.com', '12345', 'dhiraj', '3030303030', 'Handia');

-- --------------------------------------------------------

--
-- Table structure for table `inventory1`
--

CREATE TABLE `inventory1` (
  `id` int(11) NOT NULL,
  `shop_code` varchar(50) NOT NULL,
  `commodity_name` varchar(255) NOT NULL,
  `unit` int(50) NOT NULL,
  `stock` float NOT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory1`
--

INSERT INTO `inventory1` (`id`, `shop_code`, `commodity_name`, `unit`, `stock`, `last_updated`) VALUES
(1, '110', 'rice', 100, 779.99, '2024-12-17 06:24:55'),
(2, '110', 'wheat', 100, 775, '2024-12-19 03:28:55'),
(4, '111', 'kerosene', 100, 200, '2024-12-07 15:15:22'),
(5, '111', 'sugar', 100, 97, '2024-12-12 12:50:34'),
(6, '111', 'rice', 100, 251.5, '2024-12-12 12:47:27'),
(7, '112', 'rice', 100, 200, '2024-12-07 15:33:12'),
(8, '112', 'wheat', 100, 298, '2024-12-07 15:33:21'),
(12, '110', 'sugar', 100, 475, '2024-12-20 05:59:05');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_history`
--

CREATE TABLE `inventory_history` (
  `id` int(100) NOT NULL,
  `shop_code` int(10) NOT NULL,
  `commodity_name` varchar(255) NOT NULL,
  `total_add` float(10,2) DEFAULT 0.00,
  `total_remove` float(10,2) DEFAULT 0.00,
  `action` varchar(250) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_history`
--

INSERT INTO `inventory_history` (`id`, `shop_code`, `commodity_name`, `total_add`, `total_remove`, `action`, `date`) VALUES
(1, 110, 'sugar', 0.00, 0.00, 'Delete Commodity', '2024-12-13'),
(2, 110, 'sugar', 0.00, 0.00, 'Add Commodity', '2024-12-13'),
(3, 110, 'rice', 32.50, 0.00, 'Update Stock', '2024-12-13'),
(4, 110, 'sugar', 0.00, 11.67, 'Update Stock', '2024-12-13'),
(5, 110, 'sugar', 0.00, 35.00, 'Distribute', '2024-12-13'),
(6, 110, 'sugar', 35.77, 0.00, 'Update Stock', '2024-12-13'),
(7, 110, 'sugar', 23.97, 0.00, 'Update Stock', '2024-12-13'),
(8, 110, 'sugar', 23.93, 0.00, 'Update Stock', '2024-12-13'),
(9, 110, 'sugar', 0.00, 25.00, 'Distribute', '2024-12-13'),
(10, 110, 'sugar', 0.00, 62.50, 'Distribute', '2024-12-14'),
(11, 110, 'chana', 300.00, 0.00, 'Add Commodity', '2024-12-14'),
(12, 110, 'chana', 0.00, 125.00, 'Distribute', '2024-12-14'),
(13, 110, 'rice', 0.00, 125.00, 'Distribute', '2024-12-14'),
(14, 110, 'wheat', 0.00, 12.50, 'Distribute', '2024-12-16'),
(15, 110, 'chana', 0.00, 0.00, 'Delete Commodity', '2024-12-16'),
(16, 110, 'wheat', 91.99, 0.00, 'Update Stock', '2024-12-16'),
(17, 110, 'wheat', 0.00, 37.50, 'Distribute', '2024-12-16'),
(18, 110, 'rice', 0.00, 50.00, 'Update Stock', '2024-12-16'),
(19, 110, 'wheat', 0.00, 20.00, 'Distribute', '2024-12-16'),
(20, 110, 'rice', 99.99, 0.00, 'Update Stock', '2024-12-16'),
(21, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-16'),
(22, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-16'),
(23, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-16'),
(24, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-16'),
(25, 110, 'wheat', 500.00, 0.00, 'Update Stock', '2024-12-16'),
(26, 110, 'wheat', 0.00, 62.50, 'Distribute', '2024-12-16'),
(27, 110, 'wheat', 0.00, 62.50, 'Distribute', '2024-12-16'),
(28, 110, 'wheat', 0.00, 62.50, 'Distribute', '2024-12-16'),
(29, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-16'),
(30, 110, 'rice', 1000.00, 0.00, 'Update Stock', '2024-12-16'),
(31, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-16'),
(32, 110, 'sugar', 0.00, 12.50, 'Distribute', '2024-12-16'),
(33, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-16'),
(34, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(35, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(36, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-17'),
(37, 110, 'wheat', 0.00, 20.00, 'Distribute', '2024-12-17'),
(38, 110, 'wheat', 0.00, 20.00, 'Distribute', '2024-12-17'),
(39, 110, 'wheat', 0.00, 30.00, 'Distribute', '2024-12-17'),
(40, 110, 'rice', 0.00, 45.00, 'Distribute', '2024-12-17'),
(41, 110, 'rice', 0.00, 45.00, 'Distribute', '2024-12-17'),
(42, 110, 'rice', 0.00, 45.00, 'Distribute', '2024-12-17'),
(43, 110, 'rice', 0.00, 45.00, 'Distribute', '2024-12-17'),
(44, 110, 'rice', 0.00, 35.00, 'Distribute', '2024-12-17'),
(45, 110, 'rice', 0.00, 35.00, 'Distribute', '2024-12-17'),
(46, 110, 'rice', 0.00, 35.00, 'Distribute', '2024-12-17'),
(47, 110, 'rice', 0.00, 35.00, 'Distribute', '2024-12-17'),
(48, 110, 'rice', 0.00, 27.50, 'Distribute', '2024-12-17'),
(49, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(50, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(51, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(52, 110, 'wheat', 0.00, 62.50, 'Distribute', '2024-12-17'),
(53, 110, 'sugar', 0.00, 62.50, 'Distribute', '2024-12-17'),
(54, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(55, 110, 'wheat', 0.00, 62.50, 'Distribute', '2024-12-17'),
(56, 110, 'sugar', 0.00, 62.50, 'Distribute', '2024-12-17'),
(57, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(58, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(59, 110, 'wheat', 0.00, 35.00, 'Distribute', '2024-12-17'),
(60, 110, 'rice', 1000.00, 0.00, 'Update Stock', '2024-12-17'),
(61, 110, 'wheat', 1000.00, 0.00, 'Update Stock', '2024-12-17'),
(62, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(63, 110, 'wheat', 0.00, 62.50, 'Distribute', '2024-12-17'),
(64, 110, 'rice', 0.00, 62.50, 'Distribute', '2024-12-17'),
(65, 110, 'wheat', 0.00, 62.50, 'Distribute', '2024-12-17'),
(66, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-17'),
(67, 111, 'rice', 0.00, 47.50, 'Distribute', '2024-12-17'),
(68, 110, 'sugar', 0.00, 15.00, 'Distribute', '2024-12-17'),
(69, 110, 'wheat', 0.01, 0.00, 'Update Stock', '2024-12-17'),
(85, 110, 'rice', 0.00, 27.50, 'Distribute', '2024-12-19'),
(86, 110, 'wheat', 0.00, 27.50, 'Distribute', '2024-12-19'),
(87, 110, '', 0.00, 0.00, 'Distribute', '2024-12-19'),
(88, 110, '', 0.00, 0.00, 'Distribute', '2024-12-19'),
(89, 110, 'sugar', 0.00, 12.50, 'Distribute', '2024-12-19'),
(90, 110, 'wheat', 0.00, 7.50, 'Distribute', '2024-12-19'),
(91, 110, 'rice', 0.00, 7.50, 'Distribute', '2024-12-20'),
(92, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-20'),
(93, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-20'),
(94, 110, 'wheat', 0.00, 22.50, 'Distribute', '2024-12-20'),
(95, 110, 'rice', 0.00, 15.00, 'Distribute', '2024-12-20'),
(96, 110, 'rice', 0.00, 15.00, 'Distribute', '2024-12-20'),
(97, 110, 'rice', 0.00, 12.50, 'Distribute', '2024-12-20'),
(98, 110, 'sugar', 500.00, 0.00, 'Update Stock', '2024-12-20'),
(99, 110, 'rice', 0.00, 50.00, 'Distribute', '2024-12-20');

-- --------------------------------------------------------

--
-- Table structure for table `ration_distribution`
--

CREATE TABLE `ration_distribution` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `card_no` varchar(50) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `quantity` float NOT NULL,
  `distribution_date` date NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Completed','Not Recieved') DEFAULT 'Completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ration_distribution`
--

INSERT INTO `ration_distribution` (`id`, `admin_id`, `card_no`, `item_name`, `quantity`, `distribution_date`, `status`) VALUES
(214, 110, '2201100100001', 'rice', 12.5, '2024-12-17', 'Completed'),
(215, 110, '2201100100003', 'rice', 7.5, '2024-12-17', 'Completed'),
(216, 110, '2201100100027', 'rice', 15, '2024-12-17', 'Completed'),
(217, 110, '2201100100030', 'rice', 10, '2024-12-17', 'Completed'),
(218, 110, '2201100100031', 'rice', 5, '2024-12-17', 'Completed'),
(219, 110, '2201100100039', 'rice', 12.5, '2024-12-17', 'Completed'),
(220, 110, '2201100100006', 'rice', 0, '2024-12-17', 'Not Recieved'),
(221, 110, '2201100100008', 'rice', 0, '2024-12-17', 'Not Recieved'),
(222, 110, '2201100100013', 'rice', 0, '2024-12-17', 'Not Recieved'),
(223, 110, '2201100100028', 'rice', 0, '2024-12-17', 'Not Recieved'),
(224, 110, '2201100100037', 'rice', 0, '2024-12-17', 'Not Recieved'),
(225, 110, '2201100100038', 'rice', 0, '2024-12-17', 'Not Recieved'),
(226, 110, '2201100100040', 'rice', 0, '2024-12-17', 'Not Recieved'),
(227, 110, '2201100100041', 'rice', 0, '2024-12-17', 'Not Recieved'),
(229, 110, '2201100100045', 'rice', 0, '2024-12-17', 'Not Recieved'),
(235, 110, '2201100100001', 'wheat', 12.5, '2024-12-17', 'Completed'),
(236, 110, '2201100100003', 'wheat', 7.5, '2024-12-17', 'Completed'),
(237, 110, '2201100100027', 'wheat', 15, '2024-12-17', 'Completed'),
(238, 110, '2201100100030', 'wheat', 10, '2024-12-17', 'Completed'),
(239, 110, '2201100100031', 'wheat', 5, '2024-12-17', 'Completed'),
(240, 110, '2201100100039', 'wheat', 12.5, '2024-12-17', 'Completed'),
(241, 110, '2201100100006', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(242, 110, '2201100100008', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(243, 110, '2201100100013', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(244, 110, '2201100100028', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(245, 110, '2201100100037', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(246, 110, '2201100100038', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(247, 110, '2201100100040', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(248, 110, '2201100100041', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(249, 110, '2201100100043', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(250, 110, '2201100100045', 'wheat', 0, '2024-12-17', 'Not Recieved'),
(251, 111, '2201100100005', 'rice', 15, '2024-12-17', 'Completed'),
(252, 111, '2201100100010', 'rice', 20, '2024-12-17', 'Completed'),
(253, 111, '2201100100011', 'rice', 12.5, '2024-12-17', 'Completed'),
(254, 111, '2201100100009', 'rice', 0, '2024-12-17', 'Not Recieved'),
(255, 111, '2201100100012', 'rice', 0, '2024-12-17', 'Not Recieved'),
(256, 110, '2201100100027', 'sugar', 15, '2024-12-17', 'Completed'),
(257, 110, '2201100100001', 'sugar', 12.5, '2024-12-17', 'Completed'),
(258, 110, '2201100100003', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(259, 110, '2201100100013', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(260, 110, '2201100100028', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(261, 110, '2201100100030', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(262, 110, '2201100100031', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(263, 110, '2201100100037', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(264, 110, '2201100100039', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(265, 110, '2201100100040', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(266, 110, '2201100100043', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(267, 110, '2201100100045', 'sugar', 0, '2024-12-17', 'Not Recieved'),
(315, 110, '2201100100001', 'rice', 12.5, '2024-12-18', 'Completed'),
(346, 110, '2201100100001', 'rice', 12.5, '2024-12-19', 'Completed'),
(347, 110, '2201100100030', 'rice', 10, '2024-12-19', 'Completed'),
(348, 110, '2201100100031', 'rice', 5, '2024-12-19', 'Completed'),
(349, 110, '2201100100003', 'rice', 7.5, '2024-12-19', 'Completed'),
(350, 110, '2201100100013', 'rice', 0, '2024-12-19', 'Not Recieved'),
(351, 110, '2201100100027', 'rice', 0, '2024-12-19', 'Not Recieved'),
(352, 110, '2201100100028', 'rice', 0, '2024-12-19', 'Not Recieved'),
(353, 110, '2201100100037', 'rice', 0, '2024-12-19', 'Not Recieved'),
(354, 110, '2201100100039', 'rice', 0, '2024-12-19', 'Not Recieved'),
(355, 110, '2201100100040', 'rice', 0, '2024-12-19', 'Not Recieved'),
(356, 110, '2201100100043', 'rice', 0, '2024-12-19', 'Not Recieved'),
(357, 110, '2201100100045', 'rice', 0, '2024-12-19', 'Not Recieved'),
(364, 110, '2201100100001', 'wheat', 12.5, '2024-12-19', 'Completed'),
(365, 110, '2201100100030', 'wheat', 10, '2024-12-19', 'Completed'),
(366, 110, '2201100100031', 'wheat', 5, '2024-12-19', 'Completed'),
(368, 110, '2201100100013', 'wheat', 0, '2024-12-19', 'Not Recieved'),
(369, 110, '2201100100027', 'wheat', 0, '2024-12-19', 'Not Recieved'),
(370, 110, '2201100100028', 'wheat', 0, '2024-12-19', 'Not Recieved'),
(371, 110, '2201100100037', 'wheat', 0, '2024-12-19', 'Not Recieved'),
(372, 110, '2201100100039', 'wheat', 0, '2024-12-19', 'Not Recieved'),
(373, 110, '2201100100040', 'wheat', 0, '2024-12-19', 'Not Recieved'),
(374, 110, '2201100100043', 'wheat', 0, '2024-12-19', 'Not Recieved'),
(375, 110, '2201100100045', 'wheat', 0, '2024-12-19', 'Not Recieved'),
(382, 110, '2201100100001', 'sugar', 12.5, '2024-12-19', 'Completed'),
(383, 110, '2201100100001', 'sugar', 12.5, '2024-12-19', 'Completed'),
(384, 110, '2201100100003', 'wheat', 7.5, '2024-12-19', 'Completed'),
(385, 110, '2201100100003', 'rice', 7.5, '2024-12-15', 'Completed'),
(386, 110, '2201100100001', 'rice', 12.5, '2024-12-16', 'Completed'),
(387, 110, '2201100100001', 'rice', 12.5, '2024-12-16', 'Completed'),
(388, 110, '2201100100013', 'wheat', 22.5, '2024-12-18', 'Completed'),
(389, 110, '2201100100027', 'rice', 15, '2024-12-20', 'Completed'),
(390, 110, '2201100100001', 'rice', 12.5, '2024-12-20', 'Completed'),
(391, 110, '2201100100003', 'rice', 0, '2024-12-20', 'Not Recieved'),
(392, 110, '2201100100013', 'rice', 0, '2024-12-20', 'Not Recieved'),
(393, 110, '2201100100028', 'rice', 0, '2024-12-20', 'Not Recieved'),
(394, 110, '2201100100030', 'rice', 0, '2024-12-20', 'Not Recieved'),
(395, 110, '2201100100031', 'rice', 0, '2024-12-20', 'Not Recieved'),
(396, 110, '2201100100037', 'rice', 0, '2024-12-20', 'Not Recieved'),
(397, 110, '2201100100039', 'rice', 0, '2024-12-20', 'Not Recieved'),
(398, 110, '2201100100040', 'rice', 0, '2024-12-20', 'Not Recieved'),
(399, 110, '2201100100043', 'rice', 0, '2024-12-20', 'Not Recieved'),
(400, 110, '2201100100045', 'rice', 0, '2024-12-20', 'Not Recieved');

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `id` int(11) NOT NULL,
  `card_no1` bigint(20) NOT NULL,
  `date_time` date NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `item_name` varchar(50) DEFAULT NULL,
  `status1` enum('pending','approved','rejected','Viewed') NOT NULL,
  `shop_code` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `request`
--

INSERT INTO `request` (`id`, `card_no1`, `date_time`, `purpose`, `item_name`, `status1`, `shop_code`) VALUES
(1, 2201100100001, '2024-12-19', 'Change Password', NULL, 'Viewed', 110),
(2, 2201100100001, '2024-12-19', 'Ration', 'rice', 'approved', 110),
(6, 2201100100001, '2024-12-18', 'Ration', 'rice', 'approved', 110),
(7, 2201100100001, '2024-12-17', 'Ration', 'sugar', 'approved', 110),
(8, 2201100100010, '2024-12-19', 'Ration', 'sugar', 'approved', 111),
(9, 2201100100010, '2024-12-19', 'Ration', 'rice', 'approved', 111),
(10, 2201100100001, '2024-12-19', 'Ration', 'wheat', 'approved', 110),
(11, 2201100100010, '2024-12-19', 'Ration', 'rice', 'pending', 111),
(12, 2201100100003, '2024-12-19', 'Ration', 'rice', 'approved', 110),
(13, 2201100100001, '2024-12-19', 'Ration', 'sugar', 'approved', 110),
(14, 2201100100003, '2024-12-19', 'Ration', 'wheat', 'approved', 110),
(15, 2201100100001, '2024-12-16', 'Ration', 'rice', 'approved', 110),
(16, 2201100100003, '2024-12-15', 'Ration', 'rice', 'approved', 110),
(17, 2201100100013, '2024-12-18', 'Ration', 'wheat', 'approved', 110),
(18, 2201100100001, '2024-12-20', 'Ration', 'rice', 'approved', 110);

-- --------------------------------------------------------

--
-- Table structure for table `users_info`
--

CREATE TABLE `users_info` (
  `shop_code` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `card_no` bigint(50) NOT NULL,
  `no_of_units` varchar(11) NOT NULL,
  `kyc` tinyint(1) NOT NULL,
  `status` varchar(20) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `password` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_info`
--

INSERT INTO `users_info` (`shop_code`, `email`, `name`, `card_no`, `no_of_units`, `kyc`, `status`, `mobile`, `password`) VALUES
(110, 'r@gmail.com', 'Rohit', 2201100100001, '5', 1, 'Approved', '+91-8577813247', 8577),
(112, 'rb@gmail.com', 'Rohit Bind', 2201100100002, '5', 0, 'pending', '8577813247', 10000),
(110, 'ranjeet1@gmail.com', 'Ranjeet', 2201100100003, '3', 1, 'Approved', '1111111111', 12345),
(112, 'hy@gmail.com', 'Harsh', 2201100100004, '6', 0, 'pending', '2222222222', 25412),
(111, 'ravi1@gmail.com', 'Ravi ', 2201100100005, '6', 1, 'Approved', '6394343629', 2222),
(110, 'gaurav@gmail.com', 'Gaurav ', 2201100100006, '12', 0, 'pending', '8574337121', 500000),
(110, 'radhe@gmail.com', 'Radhe', 2201100100008, '6', 1, 'pending', '9335781949', 0),
(111, 'dj@gmail.com', 'Dhiraj', 2201100100009, '4', 0, 'Approved', '9336376812', 50000),
(111, 'vb@gmail.com', 'Vaibhav', 2201100100010, '8', 1, 'Approved', '1198549894', 1234),
(111, 'h@gmail.com', 'Harsh', 2201100100011, '5', 1, 'Approved', '1111111111', 600000),
(111, 'rb1@gmail.com', 'Rohit', 2201100100012, '6', 0, 'Approved', '8577813247', 50000),
(110, 'raja@gmail.com', 'Raja ', 2201100100013, '9', 0, 'Approved', '2222222222', 8577),
(111, 'aniket@gmail.com', 'Aniket', 2201100100014, '5', 0, 'pending', '3333333333', 8577),
(111, 'aditya@gmail.com', 'Aditya', 2201100100015, '3', 0, 'pending', '1111111111', 20000),
(111, 'anmol@gmail.com', 'Anmol', 2201100100016, '4', 1, 'pending', '9999999999', 400000),
(111, 'ravi2@gmail.com', 'Ravi ', 2201100100017, '5', 0, 'pending', '0000000000', 100000),
(111, 'ravi3@gmail.com', 'Ravi ', 2201100100018, '5', 0, 'pending', '8577813247', 100000),
(112, 'ravi@gmail.com', 'Ravi ', 2201100100019, '5', 1, 'Approved', '8577813247', 100000),
(111, 'ravi4@gmail.com', 'Ravi ', 2201100100020, '5', 0, 'pending', '8577813247', 100000),
(111, 'harshit@gmail.com', 'Harshit', 2201100100021, '3', 0, 'pending', '0000000000', 100000),
(110, 'rahu@gmail.com', 'Rahul', 2201100100027, '6', 1, 'Approved', '8577813247', 550000),
(110, 'raju@gmail.com', 'Raju', 2201100100028, '6', 0, 'Approved', '8090296059', 10000),
(111, 'gv@gmail.com', 'gaurav', 2201100100029, '10', 1, 'pending', '5555555555', 2),
(110, 'dhiraj@gmail.com', 'Dhiraj', 2201100100030, '4', 1, 'Approved', '8577813247', 3),
(110, 'rohit@gmail.com', 'Rohit', 2201100100031, '2', 1, 'Approved', '8577813247', 500),
(111, 'sachin@gmail.com', 'sachin', 2201100100033, '1', 0, 'pending', '1010101010', 0),
(111, 'rudra@gmail.com', 'Rudra', 2201100100034, '2', 0, 'pending', '9336376812', 100000),
(113, 'dp@gmail.com', 'devansh', 2201100100035, '2', 0, 'pending', '2020202030', 0),
(111, 'rai@gmail.com', 'gaurav rai', 2201100100036, '3', 1, 'pending', '6394343629', 0),
(110, 'harsh@gmail.com', 'Harsh Vardhan ', 2201100100037, '2', 0, 'Approved', '3333333333', 10),
(110, 'd@gmail.com', 'DHIRAJ', 2201100100038, '6', 0, 'pending', '9305337871', 10000),
(110, 'vaibhav@gmail.com', 'vaibhav', 2201100100039, '5', 0, 'Approved', '1010101010', 100),
(110, 'madhav@gmail.com', 'madhav', 2201100100040, '2', 0, 'Approved', '2020202020', 1232),
(110, 'madhav1@gmail.com', 'madhav', 2201100100041, '2', 0, 'Rejected', '2020202020', 1232),
(110, 'ranjeet@gmail.com', 'ranjeet', 2201100100043, '1', 0, 'Approved', '1010101010', 12365),
(112, 'gaurav12@gmail.com', 'Gaurav', 2201100100044, '2', 1, 'Approved', '3030303030', 12547896),
(110, 'nehabind173@gmail.com', 'rohit', 2201100100045, '5', 0, 'Approved', '6394343629', 2147483647),
(112, 'madhavsinghrana@mail.com', 'madhav rana', 2201100100046, '7', 0, 'Approved', '7522008534', 1234);

--
-- Triggers `users_info`
--
DELIMITER $$
CREATE TRIGGER `before_insert_users_info` BEFORE INSERT ON `users_info` FOR EACH ROW BEGIN
  DECLARE next_card_no BIGINT;
  
  -- Define the starting number
  SET next_card_no = 2201100100001;

  -- Get the last card number and increment it
  IF (SELECT MAX(card_no) FROM users_info) IS NOT NULL THEN
    SET next_card_no = (SELECT MAX(card_no) FROM users_info) + 1;
  END IF;

  -- Assign the incremented card number to the new row
  SET NEW.card_no = next_card_no;
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`email`);

--
-- Indexes for table `inventory1`
--
ALTER TABLE `inventory1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_history`
--
ALTER TABLE `inventory_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ration_distribution`
--
ALTER TABLE `ration_distribution`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_info`
--
ALTER TABLE `users_info`
  ADD PRIMARY KEY (`card_no`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `inventory1`
--
ALTER TABLE `inventory1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `inventory_history`
--
ALTER TABLE `inventory_history`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `ration_distribution`
--
ALTER TABLE `ration_distribution`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=401;

--
-- AUTO_INCREMENT for table `request`
--
ALTER TABLE `request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
