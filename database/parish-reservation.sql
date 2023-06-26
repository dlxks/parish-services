-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 26, 2023 at 05:19 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `parish-reservation`
--

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `transaction_id` varchar(200) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `client_name` varchar(255) NOT NULL,
  `phone_number` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `additional_info` varchar(255) DEFAULT NULL,
  `remarks` varchar(200) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `cancel_status` int(5) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `client_id`, `transaction_id`, `event_id`, `price`, `client_name`, `phone_number`, `email`, `address`, `event_date`, `start_time`, `end_time`, `additional_info`, `remarks`, `status`, `cancel_status`, `created_at`, `updated_at`) VALUES
(1, 2, '123123', 5, 50.00, 'Tristan Sangangbayan', '0902203266', 'sangangbayant@gmail.com', 'harasan', '2023-06-17', '12:00:00', '14:00:00', NULL, NULL, 'pending', 0, '2023-06-15 14:53:44', '2023-06-26 15:00:48'),
(2, 2, '0626-238015', 5, 50.00, 'asdasd', '639123456789', 'asd@asd.com', 'asdasda', '2023-06-27', '19:19:00', '22:19:00', 'asd', NULL, 'pending', 0, '2023-06-26 10:20:27', '2023-06-26 15:00:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
