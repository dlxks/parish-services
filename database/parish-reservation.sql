-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2023 at 09:20 PM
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
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `file_path` mediumtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `udpated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `description`, `status`, `end_time`, `file_path`, `created_at`, `udpated_at`) VALUES
(9, 'No Transactions', '<p>Ther will be no transactions on June 28, 2023 (Wednesday).</p>', 'active', '2023-06-08 10:00:00', 'uploads/files/1685857067.png', '2023-06-03 06:52:10', '2023-06-26 14:51:42');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `event_name` varchar(200) NOT NULL,
  `event_desc` longtext DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `event_desc`, `price`, `created_at`, `updated_at`) VALUES
(5, 'Baptism', 'Sampe', 5000.00, '2023-06-25 13:08:10', '2023-06-25 13:08:10'),
(6, 'Kasal ni Reno', 'Kasal lang', 10000.00, '2023-06-26 14:53:24', '2023-06-26 14:53:24');

-- --------------------------------------------------------

--
-- Table structure for table `parish_info`
--

CREATE TABLE `parish_info` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `address` mediumtext DEFAULT NULL,
  `logo` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parish_info`
--

INSERT INTO `parish_info` (`id`, `name`, `description`, `email`, `contact_no`, `address`, `logo`, `updated_at`) VALUES
(1, 'St. Francis of Assisi Parish Church', '<p>Sample desc</p>', 'asd@asd.com', 'number here', 'address here', 'uploads/profile/parish-logo.jpg', '2023-06-04 07:05:52');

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
  `trans_date` date DEFAULT NULL,
  `additional_info` varchar(255) DEFAULT NULL,
  `remarks` longtext DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `cancel_status` int(5) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `client_id`, `transaction_id`, `event_id`, `price`, `client_name`, `phone_number`, `email`, `address`, `event_date`, `start_time`, `end_time`, `trans_date`, `additional_info`, `remarks`, `status`, `cancel_status`, `created_at`, `updated_at`, `updated_by`) VALUES
(1, 2, '123123', 5, 1500.00, 'Tristan Sangangbayan', '9761459388', 'ljohnmark9@gmail.com', 'harasan', '2023-06-17', '12:00:00', '14:00:00', '2023-07-26', 'Fully paid', '<p>Please visit the Parish on or before <strong>July 26, 2023</strong> and pay the exact amount of <strong>Php 50.00</strong>.</p><h4><strong>Please present the following requirements for verification:</strong></h4><p><i>Enter all requirements here in list mode</i></p>', 'cancelled', 0, '2023-06-15 14:53:44', '2023-11-18 19:45:22', 6),
(2, 2, '0626-238015', 5, 150.00, 'asdasd', '639123456789', 'asd@asd.com', 'asdasda', '2023-06-27', '19:19:00', '22:19:00', '2023-07-26', 'asd', '<p>Please visit the Parish on or before <strong>July 26, 2023</strong> and pay the exact amount of <strong>Php 150.00</strong>.</p><h4><strong>Please present the following requirements for verification:</strong></h4><p><i>Enter all requirements here in list mode</i></p>', 'approved', 0, '2023-06-26 10:20:27', '2023-11-18 19:45:56', 6),
(4, 2, '0720-232430', 5, 5000.00, 'Ryan', '639072203266', 'ljohnmark9@gmail.com', 'Harasan', '2023-07-26', '02:48:00', '04:48:00', '2023-10-11', '', '<p>Please visit the Parish on or before <strong>October 11, 2023</strong> and pay the exact amount of <strong>Php 5000.00</strong>.</p><h4><strong>Please present the following requirements for verification:</strong></h4><p><i>Enter all requirements here in list mode</i></p>', 'verified', 0, '2023-07-19 17:48:59', '2023-11-18 19:28:51', 6),
(5, 2, '1008-230196', 5, 5000.00, 'asd', '639072203266', 'asd@asd.com', 'asdasd', '2023-09-26', '21:16:00', '20:17:00', NULL, '', NULL, 'cancelled', 0, '2023-10-08 12:16:29', '2023-11-18 19:45:18', 6);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role`) VALUES
(1, 'admin'),
(2, 'staff'),
(3, 'client');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(150) NOT NULL,
  `service_desc` mediumtext NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `service_desc`, `price`, `created_at`, `updated_at`) VALUES
(2, 'Batismal Certificate request', 'New request for Batismal certificate', 150.00, '2023-06-07 15:11:38', '2023-06-07 15:11:38'),
(3, 'Request For Birthcert', 'Requesting for old or new BC', 150.00, '2023-06-26 14:54:40', '2023-06-26 14:54:40');

-- --------------------------------------------------------

--
-- Table structure for table `staffs`
--

CREATE TABLE `staffs` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(50) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `phone_number` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'staff',
  `img_path` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `remember_token_expiry` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staffs`
--

INSERT INTO `staffs` (`id`, `staff_id`, `name`, `phone_number`, `email`, `role`, `img_path`, `password`, `remember_token`, `remember_token_expiry`, `created_at`, `updated_at`) VALUES
(1, '1234', 'Admin', '639123456789', 'admin@admin.com', 'admin', 'uploads/profile/1685862612.png', '$2y$10$9poNIf5CvNO/4VFnmvo8xuh7Yl2BDVOwVXUyJGXXoPFE6VILBZVTC', '2538082175ef9b958c9897a06c7999d4', '1700346003', '2023-05-31 23:31:59', '2023-11-18 20:20:03'),
(6, '123', 'Ryan', '639123456789', 'staff@staff.com', 'staff', 'uploads/profile/default-profile.png', '$2y$10$c28IC72..03vOZ049bNf4O3IYCJwzy0odjOVd29ghBKzT0T67g.t2', NULL, NULL, '2023-10-22 14:56:43', '2023-11-18 20:01:23');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `id` int(11) NOT NULL,
  `status_for` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`id`, `status_for`, `status`) VALUES
(1, 'announcements', 'pending'),
(2, 'announcements', 'active'),
(3, 'announcements', 'ended'),
(4, 'events', 'pending'),
(5, 'events', 'approved'),
(6, 'events', 'verified'),
(7, 'events', 'done'),
(8, 'transactions', 'pending'),
(9, 'transactions', 'approved'),
(10, 'transactions', 'verified'),
(11, 'transactions', 'done');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `requestor_name` varchar(100) NOT NULL,
  `phone_number` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` mediumtext DEFAULT NULL,
  `trans_date` datetime DEFAULT NULL,
  `additional_info` longtext DEFAULT NULL,
  `requesting_for` varchar(50) NOT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `client_fname` varchar(200) NOT NULL,
  `client_mname` varchar(200) DEFAULT NULL,
  `client_lname` varchar(200) NOT NULL,
  `client_birthday` date DEFAULT NULL,
  `client_age` varchar(20) NOT NULL,
  `client_sex` varchar(50) NOT NULL,
  `client_address` text NOT NULL,
  `remarks` longtext DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `cancel_status` int(5) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `client_id`, `transaction_id`, `service_id`, `price`, `requestor_name`, `phone_number`, `email`, `address`, `trans_date`, `additional_info`, `requesting_for`, `relationship`, `client_fname`, `client_mname`, `client_lname`, `client_birthday`, `client_age`, `client_sex`, `client_address`, `remarks`, `status`, `cancel_status`, `created_at`, `updated_at`, `updated_by`) VALUES
(1, 2, 'qwe123', 2, 50.00, 'Tristan', '09072203266', 'sangangbayant@gmail.com', 'harasan', '2023-06-16 00:00:00', 'asd', '', NULL, '', NULL, '', NULL, '', '', '', '<p>Please visit the Parish on or before <strong>June 16, 2023</strong> and pay the exact amount of <strong>Php 50.00</strong>.</p><h4><strong>Please present the following requirements for verification:</strong></h4><p><i>Enter all requirements here in list mode</i></p>', 'approved', 0, '2023-06-15 15:24:47', '2023-10-08 11:53:37', NULL),
(2, 2, '0626-234004', 2, 150.00, 'asdasdasd', '631234567894', 'asd@asd.com', 'asd', '2023-06-27 00:00:00', 'asd', '', NULL, '', NULL, '', NULL, '', '', '', '<p>Please visit the Parish on or before <strong>June 27, 2023</strong> and pay the exact amount of <strong>Php 150.00</strong>.</p><h4><strong>Please present the following requirements for verification:</strong></h4><p><i>Enter all requirements here in li', 'approved', 0, '2023-06-26 14:16:14', '2023-07-19 17:33:13', NULL),
(3, 2, '0626-234621', 3, 150.00, 'asdasd', '631234567894', 'ljohnmark9@gmail.com', 'asdasd', '2023-06-30 00:00:00', 'asdasd', '', NULL, '', NULL, '', NULL, '', '', '', '<p>Please visit the Parish on or before <strong>June 20, 2023</strong> and pay the exact amount of <strong>Php 150.00</strong>.</p><h4><strong>Please present the following requirements for verification:</strong></h4><p><i>Enter all requirements here in list mode</i></p>', 'cancelled', 0, '2023-06-26 14:55:09', '2023-11-18 19:09:15', NULL),
(4, 2, '1023-232479', 2, 150.00, 'Tristan M. Sangangbayan', '639072203266', 'sangangbayant@gmail.com', 'Harasan', '2023-10-24 00:00:00', 'Requesting baptismal for', '', NULL, '', NULL, '', NULL, '', '', '', '<p>Please visit the Parish on or before <strong>October 24, 2023</strong> and pay the exact amount of <strong>Php 150.00</strong>.</p><h4><strong>Please present the following requirements for verification:</strong></h4><p><i>Enter all requirements here in list mode</i></p>', 'cancelled', 0, '2023-10-22 17:23:11', '2023-11-18 16:32:45', NULL),
(5, 2, '1119-230656', 3, 150.00, 'Tristan M. Sangangbayan', '639072203266', '', 'asd', '2023-11-21 00:00:00', '', 'myself', 'other', 'Tristan', 'Martinez', 'Sangangbayan', '2023-11-09', '21', 'male', '046 Harasan, Indang, Cavite', NULL, 'cancelled', 0, '2023-11-18 16:06:17', '2023-11-18 16:32:40', NULL),
(6, 2, '1119-232400', 3, 150.00, 'Tristan M. Sangangbayan', '639072203266', '', 'asd', '2023-11-23 00:00:00', '', 'myself', 'other', 'Tristan', 'Martinez', 'Sangangbayan', '2023-11-21', '41', 'male', '046 Harasan, Indang, Cavite', NULL, 'cancelled', 0, '2023-11-18 16:07:14', '2023-11-18 16:32:37', NULL),
(7, 2, '1119-237639', 3, 150.00, 'Tristan M. Sangangbayan', '639072203266', 'sangangbayant@gmail.com', 'asd', '2023-11-21 00:00:00', 'Sample', 'myself', 'other', 'Tristan', 'Martinez', 'Sangangbayan', '2023-11-23', '23', 'male', '046 Harasan, Indang, Cavite', '<p>Please visit the Parish on or before <strong>November 21, 2023</strong> and pay the exact amount of <strong>Php 150.00</strong>.</p><h4><strong>Please present the following requirements for verification:</strong></h4><p><i>Enter all requirements here in list mode</i></p><ul><li><i>Sample</i></li></ul>', 'verified', 0, '2023-11-18 16:08:43', '2023-11-18 19:43:07', 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone_number` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'client',
  `remember_token` varchar(255) DEFAULT NULL,
  `remember_token_expiry` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `middle_name`, `last_name`, `phone_number`, `email`, `address`, `password`, `role`, `remember_token`, `remember_token_expiry`, `created_at`, `updated_at`) VALUES
(8, 'Tristan', '', 'Sangangbayan', '639072203266', '', 'Harasan', '$2y$10$ckYHFe.bgSabC9AjZREDa.bc6U.JsKhb9cTX4FNjG9vTGq/uctatq', 'client', 'e0832dc357b55746e067089c11fba763', '1700345764', '2023-11-18 20:05:48', '2023-11-18 20:16:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parish_info`
--
ALTER TABLE `parish_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staffs`
--
ALTER TABLE `staffs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `parish_info`
--
ALTER TABLE `parish_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `staffs`
--
ALTER TABLE `staffs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
