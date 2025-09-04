-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 13, 2025 at 09:33 PM
-- Server version: 8.0.42
-- PHP Version: 8.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web1220577_flat`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `username`, `password`) VALUES
(8, 'customer ', '111@qqq', '0568623456', '111@qqq', '$2y$10$fOoNU9qKh976m0qUYGgGw.tYS9BOHckSG2ljOtKZ.UJUHyz2YIdxS'),
(9, 'rahaf', 'rahaf1234.ziadeh@gmail.com', '1234567890', 'rahaf1234.ziadeh@gmail.com', '$2y$10$iPIyfq6LNeY2zsddWoKbNeNt1BavEQ/XKBmbYTgCpFpDEmi82QkzK'),
(10, 'Test', 'Test@test', '0594465223', 'Test@test', '$2y$10$vqu4QNIUscmLmvSFuSvcW.C09RilnvOiXwBAi.UGJQ2AXnBZFYdV.');

-- --------------------------------------------------------

--
-- Table structure for table `flats`
--

CREATE TABLE `flats` (
  `id` int NOT NULL,
  `reference_number` varchar(6) NOT NULL,
  `location` varchar(255) NOT NULL,
  `rent_price` decimal(10,2) NOT NULL,
  `availability_start` date NOT NULL,
  `availability_end` date NOT NULL,
  `bedrooms` int NOT NULL,
  `bathrooms` int NOT NULL,
  `size` decimal(10,2) NOT NULL,
  `has_heating` tinyint(1) DEFAULT '0',
  `has_air_conditioning` tinyint(1) DEFAULT '0',
  `has_access_control` tinyint(1) DEFAULT '0',
  `car_parking` tinyint(1) DEFAULT '0',
  `backyard` enum('individual','shared','none') DEFAULT 'none',
  `playing_ground` tinyint(1) DEFAULT '0',
  `storage` tinyint(1) DEFAULT '0',
  `description` text,
  `image1` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `marketing_info` text,
  `preview_days` text,
  `preview_times` text,
  `contact_number` varchar(15) DEFAULT NULL,
  `status` enum('pending','approved') DEFAULT 'pending',
  `manager_approval` tinyint(1) DEFAULT '0',
  `owner_email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `flats`
--

INSERT INTO `flats` (`id`, `reference_number`, `location`, `rent_price`, `availability_start`, `availability_end`, `bedrooms`, `bathrooms`, `size`, `has_heating`, `has_air_conditioning`, `has_access_control`, `car_parking`, `backyard`, `playing_ground`, `storage`, `description`, `image1`, `image2`, `image3`, `marketing_info`, `preview_days`, `preview_times`, `contact_number`, `status`, `manager_approval`, `owner_email`) VALUES
(8, '325562', 'Ramallah', 750.00, '2025-06-14', '2025-06-30', 5, 4, 150.00, 1, 1, 0, 0, 'shared', 0, 1, 'Ali LAI', '1.png', '2.png', '3.png', NULL, '2025-06-18', '18:23', NULL, 'pending', 0, '222@www'),
(9, '895764', 'Ramallah', 1000.00, '2025-06-08', '2025-06-25', 2, 6, 130.00, 1, 0, 0, 1, 'none', 1, 0, 'Ali', '1.png', '2.png', 'img_pulpit.png', NULL, '2025-06-18', '18:23', NULL, 'pending', 0, '222@www');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `sent_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `sent_at`) VALUES
(1, 'Ali Ali ', '1220577@student.birzeit.edu', '..', 'نكطن', '2025-06-11 22:32:33'),
(2, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'Ali ALi', '2025-06-11 22:36:59'),
(3, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'Aaa', '2025-06-11 22:37:41'),
(4, 'Ali Ali ', '1220577@student.birzeit.edu', 'q', 'qqqqqqqq', '2025-06-11 22:38:24'),
(5, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'سسسسسس', '2025-06-11 22:39:54'),
(6, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'wer', '2025-06-11 22:40:40'),
(7, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'fhgj', '2025-06-11 22:44:07'),
(8, 'Ali Ali ', '222@www', 'Phase 1', 'rewt543', '2025-06-11 22:48:11'),
(9, 'examples', '222@www', 'Phase 1', 'ipu', '2025-06-11 22:53:52'),
(10, 'resources', 'alialihajali@hotmail.com', 'ppr1', 'zcxvscxv', '2025-06-11 22:55:59'),
(11, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'fdjh', '2025-06-11 22:57:41'),
(12, 'index.html', '222@www', 'Phase 1', 'ىوتلازوو', '2025-06-11 23:00:24'),
(13, 'Ali Ali ', '1220577@student.birzeit.edu', 'ads', 'das', '2025-06-11 23:02:27'),
(14, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'adsf', '2025-06-11 23:07:10'),
(15, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'adsf', '2025-06-11 23:07:11'),
(16, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'adsf', '2025-06-11 23:07:14'),
(17, 'Ali Ali ', '1220577@student.birzeit.edu', 'Phase 1', 'adsf', '2025-06-11 23:07:26'),
(18, 'examples', 'alialihajali@hotmail.com', 'ppr1', 'Ali Ali', '2025-06-12 08:08:28');

-- --------------------------------------------------------

--
-- Table structure for table `messages_2`
--

CREATE TABLE `messages_2` (
  `id` int NOT NULL,
  `sender_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  `message_title` varchar(255) NOT NULL,
  `message_body` text NOT NULL,
  `message_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `message_type` enum('customer','owner') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `owners`
--

CREATE TABLE `owners` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `national_id` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_branch` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `owners`
--

INSERT INTO `owners` (`id`, `name`, `address`, `email`, `phone`, `password`, `national_id`, `username`, `bank_name`, `bank_branch`, `account_number`) VALUES
(7, 'Ali Ali ', 'Ramallah', '333@eee', '0568623456', '$2y$10$2.Tks3tTMKYnpixe16JVEug3CCfMpokgWdFOF8711u9D83goLxlLy', '123456789', '333@eee', 'Alquds', 'ram', '123456'),
(8, 'Owners Ali ', 'Ramallah', '222@www', '0594465223', '$2y$10$QG.BY09Avhi6xTpmkdhpueBeBXHxIP2K7Lr3PlY4EwBEz/U7hhqcy', '123456789', '222@www', 'Alquds', 'ram', '123456789'),
(9, 'rahaf', 'ramallah', 'rahaf1234.ziadeh@gmail.com', '1234567890', '$2y$10$mJMHvNCLMy6fE7j2GP9V5.aODC4uoVd0Am6/RTUov39dV17GRYnwm', '974288975', 'rahaf1234.ziadeh@gmail.com', 'rahafs', 'hduf', '826367');

-- --------------------------------------------------------

--
-- Table structure for table `preview_appointments`
--

CREATE TABLE `preview_appointments` (
  `id` int NOT NULL,
  `customer_id` int DEFAULT NULL,
  `flat_id` int DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rental_requests`
--

CREATE TABLE `rental_requests` (
  `id` int NOT NULL,
  `flat_id` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `rental_start_date` date NOT NULL,
  `rental_end_date` date NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rental_requests`
--

INSERT INTO `rental_requests` (`id`, `flat_id`, `email`, `rental_start_date`, `rental_end_date`, `status`) VALUES
(6, 8, '222@www', '2025-06-20', '2025-06-25', 'pending'),
(7, 8, '222@www', '2025-06-15', '2025-06-24', 'pending'),
(8, 8, '222@www', '2025-06-15', '2025-06-22', 'pending'),
(9, 8, '222@www', '2025-06-15', '2025-06-22', 'pending'),
(10, 8, '222@www', '2025-06-15', '2025-06-22', 'pending'),
(11, 8, '222@www', '2025-06-15', '2025-06-22', 'pending'),
(12, 8, '222@www', '2025-06-15', '2025-06-22', 'pending'),
(13, 8, '222@www', '2025-06-15', '2025-06-22', 'pending'),
(14, 8, '222@www', '2025-06-15', '2025-06-24', 'pending'),
(15, 8, '222@www', '2025-06-15', '2025-06-24', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `user_type` enum('manager','owner','customer') NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `flats`
--
ALTER TABLE `flats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference_number` (`reference_number`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages_2`
--
ALTER TABLE `messages_2`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `owners`
--
ALTER TABLE `owners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `preview_appointments`
--
ALTER TABLE `preview_appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `flat_id` (`flat_id`);

--
-- Indexes for table `rental_requests`
--
ALTER TABLE `rental_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flat_id` (`flat_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `flats`
--
ALTER TABLE `flats`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `messages_2`
--
ALTER TABLE `messages_2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `owners`
--
ALTER TABLE `owners`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `preview_appointments`
--
ALTER TABLE `preview_appointments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rental_requests`
--
ALTER TABLE `rental_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `messages_2`
--
ALTER TABLE `messages_2`
  ADD CONSTRAINT `messages_2_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `messages_2_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `owners` (`id`);

--
-- Constraints for table `preview_appointments`
--
ALTER TABLE `preview_appointments`
  ADD CONSTRAINT `preview_appointments_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `preview_appointments_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`);

--
-- Constraints for table `rental_requests`
--
ALTER TABLE `rental_requests`
  ADD CONSTRAINT `rental_requests_ibfk_1` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
