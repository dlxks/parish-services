-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2023 at 07:57 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 7.4.30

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `event_desc`, `price`, `created_at`, `updated_at`) VALUES
(5, 'Baptism', 'Baptism is the first of seven sacraments and the way in which a person becomes a member of the Catholic Church.', '5000.00', '2023-06-25 13:08:10', '2023-11-19 18:19:32'),
(6, 'Catholicism Marriage', 'Considered one of the seven sacraments, the Catholic wedding ceremony is full of deep spirituality and rich symbolism.', '10000.00', '2023-06-26 14:53:24', '2023-11-19 18:25:04'),
(7, 'Confirmation', 'Confirmation is the third sacrament of initiation and serves to \"confirm\" a baptized person in their faith. ', '300.00', '2023-11-19 18:26:03', '2023-11-19 18:26:03'),
(8, 'Reconciliation', 'Also known as Confession or Penance, the sacrament of Reconciliation is seen as an opportunity for renewal and can be done as often as needed.', '0.00', '2023-11-19 18:26:54', '2023-11-19 18:26:54'),
(9, 'Funeral', 'Catholic funerals are formal occasions where the life of the deceased is commemorated and mourners are offered a chance to bid farewell to their loved ones.', '3000.00', '2023-11-19 18:28:31', '2023-11-19 18:30:13');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `parish_info`
--

INSERT INTO `parish_info` (`id`, `name`, `description`, `email`, `contact_no`, `address`, `logo`, `updated_at`) VALUES
(1, 'St. Francis of Assisi Parish Church', '<p><p>The St. Francis of Assisi Parish Church, fondly known as the General Trias Church, is a remarkable symbol of history, faith, and architectural heritage. It proudly holds the distinction of being the first Catholic parish church in General Trias, a vibrant municipality situated in the picturesque Cavite province of the Philippines.This awe-inspiring place of worship boasts a rich legacy, reflecting the Spanish colonial period\'s architectural and cultural influences. With its stunning and timeless design, the church stands as a testament to the enduring spiritual devotion and architectural craftsmanship of its era.</p><p>The church, with its distinct Spanish colonial architecture, features elements such as adobe stone construction, intricate façades adorned with ornate carvings, and a resplendent bell tower that stretches towards the heavens. The interior of the church is equally impressive, with intricately designed altars, beautifully adorned religious artworks, and stained glass windows that bathe the space in a warm, ethereal light.</p><p>Throughout its history, the St. Francis of Assisi Parish Church has been a focal point for the local community, serving as a place of worship, celebration, and reflection. It has borne witness to countless weddings, baptisms, funerals, and other significant life events, forming an integral part of the town\'s social and spiritual fabric.</p><p>Today, the General Trias Church continues to stand as a cherished heritage site and a spiritual sanctuary for the people of the municipality. Its enduring presence is a testament to the resilience of faith and the beauty of architectural craftsmanship, making it a must-visit destination for history enthusiasts and those seeking a deeper connection to the Philippines\' rich cultural and religious heritage.</p><figure class=\"table\"><table><tbody><tr><td colspan=\"2\">Architecture</td></tr><tr><td>Type:</td><td>Church with attached convent</td></tr><tr><td>Style:</td><td>Renaissance Architecture, Earthquake Baroque</td></tr><tr><td>Founder:</td><td>Franciscans (1611)</td></tr><tr><td>Funded by:</td><td>Doña María Josefa de Yrizzari Y Ursula</td></tr><tr><td>Ground Breaking:</td><td>1769</td></tr></tbody></table></figure></p>', 'stfrancisgentri@gmail.com', '+63 976 036 5475', 'Gov Ferrer Dr, Sampalucan, General Trias, Cavite, Philippines, 4107', 'uploads/profile/sfdm.jpg', '2023-11-19 18:46:25');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `service_desc`, `price`, `created_at`, `updated_at`) VALUES
(2, 'Batismal Certificate', 'Request new Baptismal Certificate', '150.00', '2023-06-07 15:11:38', '2023-11-19 18:24:10'),
(3, 'Birth Certificate', 'Request old or new Birth Certificate', '150.00', '2023-06-26 14:54:40', '2023-11-19 18:33:38'),
(4, 'Confirmation Certificate', 'Request Confirmation Certificate.', '150.00', '2023-11-19 18:33:06', '2023-11-19 18:33:31');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `staffs`
--

INSERT INTO `staffs` (`id`, `staff_id`, `name`, `phone_number`, `email`, `role`, `img_path`, `password`, `remember_token`, `remember_token_expiry`, `created_at`, `updated_at`) VALUES
(1, '1234', 'Admin', '639123456789', 'admin@admin.com', 'admin', 'uploads/profile/1700419238.png', '$2y$10$9poNIf5CvNO/4VFnmvo8xuh7Yl2BDVOwVXUyJGXXoPFE6VILBZVTC', NULL, NULL, '2023-05-31 23:31:59', '2023-11-19 18:56:16'),
(6, '123', 'Ryan Reno', '639123456789', 'staff@staff.com', 'staff', 'uploads/profile/1700420245.jpg', '$2y$10$c28IC72..03vOZ049bNf4O3IYCJwzy0odjOVd29ghBKzT0T67g.t2', 'df5a28a2db32ec07e2db7dc63b750195', '1700427451', '2023-10-22 14:56:43', '2023-11-19 18:57:31');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `id` int(11) NOT NULL,
  `status_for` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
