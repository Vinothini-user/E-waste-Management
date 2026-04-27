-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 04, 2025 at 08:31 AM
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
-- Database: `ewaste_requests`
--

-- --------------------------------------------------------

--
-- Table structure for table `ewaste_requests`
--

CREATE TABLE `ewaste_requests` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `collection_type` varchar(50) NOT NULL,
  `preferred_date` date NOT NULL,
  `ewaste_items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`ewaste_items`)),
  `contains_data` varchar(10) NOT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `sources` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sources`)),
  `photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`photos`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ewaste_requests`
--

INSERT INTO `ewaste_requests` (`id`, `name`, `email`, `phone`, `address`, `collection_type`, `preferred_date`, `ewaste_items`, `contains_data`, `business_name`, `notes`, `sources`, `photos`, `created_at`) VALUES
(1, 'vijay', 'bala@gmail.com', '93427 98869', 'w', 'dropoff', '2025-03-21', '[{\"type\":\"battery\",\"quantity\":11}]', 'unsure', '', '', '[]', '[]', '2025-03-29 05:14:12'),
(2, 'test', 'testuser@gmail.com', '9344998651', 'karur', 'dropoff', '2025-03-18', '[{\"type\":\"tv\",\"quantity\":123}]', 'no', '', '', '[]', '[]', '2025-03-29 05:21:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ewaste_requests`
--
ALTER TABLE `ewaste_requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ewaste_requests`
--
ALTER TABLE `ewaste_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

