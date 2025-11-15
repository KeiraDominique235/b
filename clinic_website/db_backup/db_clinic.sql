-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 15, 2025 at 03:36 PM
-- Server version: 8.0.43
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_clinic`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `counselor_id` int NOT NULL,
  `service_id` int NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('pending','approved','rejected','completed') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `customer_id`, `counselor_id`, `service_id`, `appointment_date`, `appointment_time`, `status`, `created_at`) VALUES
(1, 10, 4, 1, '2025-11-17', '11:00:00', 'approved', '2025-11-15 19:30:18'),
(4, 7, 5, 2, '2025-11-27', '16:00:00', 'approved', '2025-11-15 19:40:37'),
(5, 8, 6, 1, '2025-11-18', '09:00:00', 'pending', '2025-11-15 21:24:16'),
(6, 8, 3, 3, '2025-11-21', '14:00:00', 'pending', '2025-11-15 21:24:36'),
(7, 11, 6, 1, '2025-11-28', '13:00:00', 'pending', '2025-11-15 21:49:37');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int NOT NULL,
  `service_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `description`) VALUES
(1, 'Mental Health Counseling', 'General mental health support and counseling sessions.'),
(2, 'Early Learning Development', 'Counseling focused on early childhood development.'),
(3, 'Psychiatrist', 'Mental health services provided by licensed psychiatrists.'),
(4, 'Psychologist', 'Mental health services provided by licensed psychologists.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','staff','counselor','customer') COLLATE utf8mb4_general_ci NOT NULL,
  `specialty` enum('psychiatrist','psychologist','early_development','mental_health') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `available_days` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `last_login_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `full_name`, `role`, `specialty`, `available_days`, `address`, `email`, `phone`, `image_path`, `created_at`, `last_login_at`) VALUES
(1, 'admin1', 'admin123', 'System Administrator', 'admin', NULL, NULL, NULL, 'admin@clinic.com', NULL, '', '2025-11-15 18:34:37', NULL),
(2, 'staff1', 'staff123', 'Clinic Staff', 'staff', NULL, NULL, NULL, 'staff@clinic.com', NULL, '', '2025-11-15 18:34:37', '2025-11-15 22:32:08'),
(3, 'dr_anna', 'test123', 'Dr. Anna Reyes', 'counselor', 'psychiatrist', 'Monday,Wednesday,Friday', NULL, 'anna@clinic.com', NULL, 'images/av2.jpg', '2025-11-15 18:34:37', '2025-11-15 18:45:54'),
(4, 'dr_marco', 'test123', 'Dr. Marco Santos', 'counselor', 'psychologist', 'Tuesday,Thursday', NULL, 'marco@clinic.com', NULL, 'images/av3.jpg', '2025-11-15 18:34:37', '2025-11-15 19:31:00'),
(5, 'sarah.lim', 'test123', 'Sarah Lim', 'counselor', 'early_development', 'Monday,Thursday', NULL, 'sarah@clinic.com', NULL, 'images/av4.jpg', '2025-11-15 18:34:37', '2025-11-15 22:27:27'),
(6, 'john.tan', 'test123', 'John Tan', 'counselor', 'mental_health', 'Wednesday,Friday', NULL, 'john@clinic.com', NULL, 'images/av5.jpg', '2025-11-15 18:34:37', NULL),
(7, 'customer1', 'cust123', 'Ellie Johnson', 'customer', NULL, NULL, '123 Maple Street', 'ellie@example.com', '555-1234', '', '2025-11-15 18:34:37', '2025-11-15 22:27:16'),
(8, 'customer2', 'cust123', 'Ramon Diaz', 'customer', NULL, NULL, '45 River Road', 'ramon@example.com', '555-9876', '', '2025-11-15 18:34:37', '2025-11-15 21:23:56'),
(9, 'customer3', 'cust123', 'Jennie Ruby', 'customer', NULL, NULL, 'South Korea', 'jennie.ruby@gmail.com', '940328383932', NULL, '2025-11-15 18:50:58', '2025-11-15 21:10:06'),
(10, 'customer4', 'cust123', 'Allen Key', 'customer', NULL, NULL, 'USA', 'allen.key@gmail.com', '9583434934', NULL, '2025-11-15 19:01:16', '2025-11-15 19:29:40'),
(11, 'customer5', 'cust123', 'Reanna Mccain', 'customer', NULL, NULL, 'USA', 'reanna@gmail.com', '3955803490', NULL, '2025-11-15 21:49:14', '2025-11-15 21:49:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD UNIQUE KEY `unique_booking` (`customer_id`,`appointment_date`,`appointment_time`),
  ADD KEY `counselor_id` (`counselor_id`),
  ADD KEY `service_id` (`service_id`);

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
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`counselor_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
