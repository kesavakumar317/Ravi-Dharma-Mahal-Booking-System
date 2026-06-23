-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2026 at 08:35 PM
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
-- Database: `hall_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Super Admin', 'admin@admin.com', '0192023a7bbd73250516f069df18b500', '2026-03-15 17:45:51');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hall_id` int(11) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_type` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `advance_amount` decimal(10,2) DEFAULT 0.00,
  `booking_status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','cancelled','rejected') DEFAULT 'pending',
  `is_visible_public` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `hall_id`, `customer_name`, `phone`, `email`, `village`, `booking_date`, `event_date`, `event_type`, `total_amount`, `advance_amount`, `booking_status`, `created_at`, `status`, `is_visible_public`) VALUES
(6, 3, 1, 'KESAVAKUMAR', '7305640469', '24mca513@aactni.edu.in', 'upnr', NULL, '2026-03-29', 'Birthday', NULL, 537000.00, 'pending', '2026-03-24 05:20:00', 'confirmed', 1),
(7, 3, 1, 'KESAVAKUMAR', '7305640469', '24mca513@aactni.edu.in', 'upnr', NULL, '2026-04-05', 'Corporate', NULL, 0.00, 'pending', '2026-03-24 05:32:24', 'rejected', 1),
(8, 3, 1, 'KESAVAKUMAR', '7305640469', '24mca513@aactni.edu.in', 'upnr', NULL, '2026-04-05', 'Corporate', NULL, 30000.00, 'pending', '2026-03-24 05:39:23', 'rejected', 1),
(9, 3, 1, 'KESAVAKUMAR', '7305640469', '24mca513@aactni.edu.in', 'upnr', NULL, '2026-04-10', 'Kaathukutthu', NULL, 0.00, 'pending', '2026-03-24 06:31:49', 'rejected', 1),
(10, 3, 1, 'KESAVAKUMAR', '7305640469', '24mca513@aactni.edu.in', 'upnr', NULL, '2026-04-11', 'Marriage', NULL, 25000.00, 'pending', '2026-03-24 06:33:32', 'rejected', 1),
(11, 3, 1, 'KESAVAKUMAR', '7305640469', '24mca513@aactni.edu.in', 'upnr', NULL, '2026-03-24', 'Marriage', NULL, 46500.00, 'pending', '2026-03-24 06:35:22', 'pending', 1),
(12, 3, 1, 'KESAVAKUMAR', '7305640469', '24mca513@aactni.edu.in', 'upnr', NULL, '2026-05-02', 'Other', NULL, 39000.00, 'pending', '2026-03-24 07:01:04', 'pending', 1),
(13, 3, 1, 'KESAVAKUMAR', '7305640469', '24mca513@aactni.edu.in', 'upnr', NULL, '2026-03-26', 'Marriage', NULL, 34000.00, 'pending', '2026-03-24 07:29:38', 'confirmed', 1);

-- --------------------------------------------------------

--
-- Table structure for table `booking_addons`
--

CREATE TABLE `booking_addons` (
  `booking_id` int(11) NOT NULL,
  `catering` tinyint(1) DEFAULT 0,
  `decoration` tinyint(1) DEFAULT 0,
  `speaker` tinyint(1) DEFAULT 0,
  `lighting` tinyint(1) DEFAULT 0,
  `photography` tinyint(1) DEFAULT 0,
  `notes` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `menu_selection` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_addons`
--

INSERT INTO `booking_addons` (`booking_id`, `catering`, `decoration`, `speaker`, `lighting`, `photography`, `notes`, `created_at`, `updated_at`, `menu_selection`) VALUES
(6, 1, 0, 1, 1, 0, 'Catering: 2000 plates, Speaker: Yes, DJ/Lighting: Yes', '2026-03-24 05:20:00', '2026-03-24 05:20:48', '[\"Poori Masala\",\"Vatha Kuzhambu & Sutha Annam\",\"Chicken 65\",\"Medhu Vada\",\"Gobi Manchurian Dry\"]'),
(7, 0, 0, 1, 0, 0, 'Speaker: Yes', '2026-03-24 05:32:24', '2026-03-24 05:32:24', NULL),
(8, 0, 0, 1, 0, 0, 'Speaker: Yes', '2026-03-24 05:39:23', '2026-03-24 05:39:23', NULL),
(9, 1, 1, 0, 0, 0, 'Catering: 2000 plates, Decor Style: Simple', '2026-03-24 06:31:49', '2026-03-24 06:31:49', NULL),
(10, 0, 0, 0, 0, 0, '', '2026-03-24 06:33:32', '2026-03-24 06:33:32', NULL),
(11, 1, 0, 0, 0, 0, 'Catering: 100 plates', '2026-03-24 06:35:22', '2026-03-24 06:36:03', '[\"Kesari\",\"Paal Payasam\",\"Madurai Parotta & Salna\",\"Masala Tea\",\"Cream of Mushroom Soup\"]'),
(12, 1, 1, 1, 0, 0, 'Catering: 100 plates, Decor Style: Modern Theme, Speaker: Yes', '2026-03-24 07:01:04', '2026-03-24 07:02:11', '[\"Filter Coffee\",\"Kesari\",\"Curd Rice & Pickle\",\"Nattu Kozhi Kuzhambu\",\"Masala Tea\",\"Cream of Mushroom Soup\"]'),
(13, 1, 0, 0, 0, 0, 'Catering: 100 plates', '2026-03-24 07:29:38', '2026-03-24 07:30:04', '[\"Kesari\",\"Madurai Parotta & Salna\"]');

-- --------------------------------------------------------

--
-- Table structure for table `booking_services`
--

CREATE TABLE `booking_services` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `caption` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `halls`
--

CREATE TABLE `halls` (
  `hall_id` int(11) NOT NULL,
  `hall_name` varchar(150) NOT NULL,
  `location` varchar(200) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `price_per_day` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('available','unavailable') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `halls`
--

INSERT INTO `halls` (`hall_id`, `hall_name`, `location`, `capacity`, `price_per_day`, `description`, `image`, `status`, `created_at`) VALUES
(1, 'Golden Jublie', NULL, 2000, 25000.00, 'Nice Hall', '1774329458_69c21e7265db5.png', 'available', '2026-03-24 05:17:38');

-- --------------------------------------------------------

--
-- Table structure for table `hall_availability`
--

CREATE TABLE `hall_availability` (
  `availability_id` int(11) NOT NULL,
  `hall_id` int(11) NOT NULL,
  `booked_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `payment_mode` varchar(50) DEFAULT NULL,
  `payment_status` enum('success','failed','pending') DEFAULT 'pending',
  `transaction_id` varchar(100) DEFAULT NULL,
  `paid_amount` decimal(10,2) DEFAULT NULL,
  `paid_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `phone`, `password`, `created_at`, `role`) VALUES
(1, 'kesav', 'kesavofficial3@gmail.com', '7305650469', 'c914e254ead6a1a01926a7e650a9f95a', '2026-03-15 17:36:44', 'user'),
(2, 'kiruba', 'kirubakirubap@gmail.com', '9361003511', '9aedc15d4e1e8b605958e71e88fe1973', '2026-03-15 17:39:41', 'user'),
(3, 'KESAVAKUMAR', '24mca513@aactni.edu.in', '7305640469', 'e10adc3949ba59abbe56e057f20f883e', '2026-03-24 05:18:35', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `hall_id` (`hall_id`);

--
-- Indexes for table `booking_addons`
--
ALTER TABLE `booking_addons`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `booking_services`
--
ALTER TABLE `booking_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `halls`
--
ALTER TABLE `halls`
  ADD PRIMARY KEY (`hall_id`);

--
-- Indexes for table `hall_availability`
--
ALTER TABLE `hall_availability`
  ADD PRIMARY KEY (`availability_id`),
  ADD KEY `hall_id` (`hall_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `booking_services`
--
ALTER TABLE `booking_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `halls`
--
ALTER TABLE `halls`
  MODIFY `hall_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hall_availability`
--
ALTER TABLE `hall_availability`
  MODIFY `availability_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`hall_id`) REFERENCES `halls` (`hall_id`);

--
-- Constraints for table `booking_addons`
--
ALTER TABLE `booking_addons`
  ADD CONSTRAINT `booking_addons_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`);

--
-- Constraints for table `booking_services`
--
ALTER TABLE `booking_services`
  ADD CONSTRAINT `booking_services_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`),
  ADD CONSTRAINT `booking_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`);

--
-- Constraints for table `hall_availability`
--
ALTER TABLE `hall_availability`
  ADD CONSTRAINT `hall_availability_ibfk_1` FOREIGN KEY (`hall_id`) REFERENCES `halls` (`hall_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
