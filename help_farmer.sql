-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 19, 2026 at 12:11 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `help_farmer`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `password`) VALUES
(1, 'Admin@gmail.com', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `crops`
--

DROP TABLE IF EXISTS `crops`;
CREATE TABLE IF NOT EXISTS `crops` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `page_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `crops`
--

INSERT INTO `crops` (`id`, `name`, `image_path`, `created_at`, `page_url`) VALUES
(3, 'Cabbage (ගෝවා)', 'uploads/crop_68458545c737dorganic-cabbage-derby.jpg', '2025-06-08 12:42:45', 'Cabbage.html'),
(4, 'Maize (ඉරිඟු)', 'uploads/crop_68458567d99f1Maize-Seeds.jpg', '2025-06-08 12:43:19', 'Maize.html'),
(5, 'Carrot (කැරට්)', 'uploads/crop_684585968c879carrots-fresh.jpg', '2025-06-08 12:44:06', 'Carrot.html'),
(6, 'Brinjal (බටු)', 'uploads/crop_684585b911b080022c232c561234899c88552bfd6a48a.jpg', '2025-06-08 12:44:41', 'Brinjal.html'),
(7, 'Onion (ළූණු)', 'uploads/crop_684585d2b09fe62923401de063.jpg', '2025-06-08 12:45:06', 'Onion.html'),
(8, 'Tomato (තක්කාලි)', 'uploads/crop_684585ed4182916750881104756.jpg', '2025-06-08 12:45:33', 'Tomato.html'),
(9, 'Chilli (මිරිස්)', 'uploads/crop_6845862eb511e49484660306_69ebc89aa0_b.jpg', '2025-06-08 12:46:38', 'Chilli.html'),
(10, 'Rice (වී )', 'uploads/crop_6847b525e2ee1rice.jpg', '2025-06-10 04:31:33', 'rice.html');

-- --------------------------------------------------------

--
-- Table structure for table `economic_centers`
--

DROP TABLE IF EXISTS `economic_centers`;
CREATE TABLE IF NOT EXISTS `economic_centers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `economic_centers`
--

INSERT INTO `economic_centers` (`id`, `name`) VALUES
(1, 'Dambulla');

-- --------------------------------------------------------

--
-- Table structure for table `farmers`
--

DROP TABLE IF EXISTS `farmers`;
CREATE TABLE IF NOT EXISTS `farmers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT 'default.png',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `market_prices`
--

DROP TABLE IF EXISTS `market_prices`;
CREATE TABLE IF NOT EXISTS `market_prices` (
  `id` int NOT NULL AUTO_INCREMENT,
  `center_id` int NOT NULL,
  `vegetable_id` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `center_id` (`center_id`),
  KEY `vegetable_id` (`vegetable_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `market_prices`
--

INSERT INTO `market_prices` (`id`, `center_id`, `vegetable_id`, `price`, `date`) VALUES
(1, 1, 1, 678.00, '2025-06-17'),
(2, 1, 6, 35.00, '2025-06-13'),
(3, 1, 2, 120.00, '2025-06-13'),
(4, 1, 3, 150.00, '2025-06-13'),
(5, 1, 4, 55.00, '2025-06-13'),
(6, 1, 5, 80.00, '2025-06-13'),
(7, 1, 7, 65.00, '2025-06-13'),
(8, 1, 9, 45.00, '2025-06-13');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messagesf`
--

DROP TABLE IF EXISTS `messagesf`;
CREATE TABLE IF NOT EXISTS `messagesf` (
  `id` int NOT NULL AUTO_INCREMENT,
  `farmer_id` int NOT NULL,
  `message` text,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `farmer_id` (`farmer_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `translations`
--

DROP TABLE IF EXISTS `translations`;
CREATE TABLE IF NOT EXISTS `translations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `lang` varchar(10) NOT NULL,
  `value` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`,`lang`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `translations`
--

INSERT INTO `translations` (`id`, `key`, `lang`, `value`) VALUES
(1, 'page_title', 'en', 'Crop Guide | Farmer Helps'),
(2, 'header_title', 'en', '🌾 Crop Guide'),
(3, 'search_placeholder', 'en', 'Search by crop name...'),
(4, 'no_result', 'en', 'No matching crops found.'),
(5, 'view_more', 'en', 'View More'),
(6, 'go_back', 'en', '← Go Back'),
(7, 'language_select', 'en', '🌐 Language:'),
(8, 'copyright', 'en', '&copy; 2025 Farmer Helps. All Rights Reserved.'),
(9, 'page_title', 'si', 'බෝග මාර්ගෝපදේශය | ගොවි උපකාර'),
(10, 'header_title', 'si', '🌾 බෝග මාර්ගෝපදේශය'),
(11, 'search_placeholder', 'si', 'බෝග නාමය අනුව සෙවීම...'),
(12, 'no_result', 'si', 'ගැලපෙන බෝග කිසිවක් හමු නොවීය.'),
(13, 'view_more', 'si', 'වැඩිදුර බලන්න'),
(14, 'go_back', 'si', '← ආපසු යන්න'),
(15, 'language_select', 'si', '🌐 භාෂාව:'),
(16, 'copyright', 'si', '&copy; 2025 ගොවි උපකාර. සියලු හිමිකම් ඇවිරිණි.'),
(17, 'select_center', 'en', 'Select Economic Center'),
(18, 'view_prices', 'en', 'View Prices'),
(19, 'market_prices', 'en', 'Market Prices'),
(20, 'vegetable', 'en', 'Vegetable'),
(21, 'price', 'en', 'Price (LKR)'),
(22, 'date', 'en', 'Date'),
(23, 'language', 'en', 'Language'),
(24, 'select_center', 'si', 'ආර්ථික මධ්‍යස්ථානය තෝරන්න'),
(25, 'view_prices', 'si', 'මිල බලන්න'),
(26, 'market_prices', 'si', 'වෙළඳ මිල'),
(27, 'vegetable', 'si', 'එළවළු'),
(28, 'price', 'si', 'මිල (රු.)'),
(29, 'date', 'si', 'දිනය'),
(30, 'language', 'si', 'භාෂාව');

-- --------------------------------------------------------

--
-- Table structure for table `vegetables`
--

DROP TABLE IF EXISTS `vegetables`;
CREATE TABLE IF NOT EXISTS `vegetables` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vegetables`
--

INSERT INTO `vegetables` (`id`, `name`) VALUES
(6, 'Brinjal (බටු)'),
(2, 'Rice (වී )'),
(3, 'Chilli (මිරිස්)'),
(4, 'Tomato (තක්කාලි)'),
(5, 'Onion (ළූණු)'),
(7, 'Carrot (කැරට්)'),
(8, 'Maize (ඉරිඟු)'),
(9, 'Cabbage (ගෝවා)');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
