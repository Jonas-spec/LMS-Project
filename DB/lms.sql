-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2024 at 01:40 PM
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
-- Database: `lms`
--

-- --------------------------------------------------------

--
-- Table structure for table `control`
--

CREATE TABLE `control` (
  `unique_id` varchar(50) NOT NULL,
  `current_intensity` int(11) NOT NULL DEFAULT 100,
  `new_intensity` int(11) NOT NULL DEFAULT 0,
  `start_time` time NOT NULL DEFAULT '18:00:00',
  `end_time` time NOT NULL DEFAULT '06:00:00',
  `switch` varchar(10) NOT NULL DEFAULT 'ON'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `control`
--

INSERT INTO `control` (`unique_id`, `current_intensity`, `new_intensity`, `start_time`, `end_time`, `switch`) VALUES
('SL12', 100, 0, '13:00:00', '18:00:00', 'OFF');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `unique_id` varchar(50) DEFAULT NULL,
  `message` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'unseen',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `seen_at` timestamp NULL DEFAULT NULL,
  `intensity` int(11) DEFAULT NULL,
  `st_status` enum('off','low_intensity','working') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `unique_id`, `message`, `status`, `created_at`, `seen_at`, `intensity`, `st_status`) VALUES
(2, 'SL12', 'Street light with ID SL12 is now off with intensity 78.', 'unseen', '2024-11-22 11:16:36', NULL, 78, 'off'),
(3, 'SL12', 'Street light with ID SL12 is now working with intensity 100.', 'unseen', '2024-11-22 11:29:26', NULL, 100, 'working'),
(4, 'SL12', 'Street light with ID SL12 is now off with intensity 75.', 'unseen', '2024-11-22 11:49:45', NULL, 75, 'off'),
(5, 'SL12', 'Street light with ID SL12 is now working with intensity 100.', 'unseen', '2024-11-22 11:55:03', NULL, 100, 'working'),
(6, 'SL12', 'Street light with ID SL12 is now off with intensity 67.', 'seen', '2024-11-22 11:57:30', '2024-11-22 11:57:38', 67, 'off'),
(7, 'SL12', 'Street light with ID SL12 is now working with intensity 100.', 'unseen', '2024-11-22 12:03:59', NULL, 100, 'working'),
(8, 'SL12', 'Street light with ID SL12 is now low_intensity with intensity 88.', 'unseen', '2024-11-22 12:04:35', NULL, 88, 'low_intensity'),
(9, 'SL12', 'Street light with ID SL12 is now off with intensity 70.', 'unseen', '2024-11-22 12:10:57', NULL, 70, 'off'),
(10, 'SL12', 'Street light with ID SL12 is now low_intensity with intensity 85.', 'unseen', '2024-11-22 12:20:52', NULL, 85, 'low_intensity'),
(11, 'SL12', 'Street light with ID SL12 is now off with intensity 58.', 'unseen', '2024-11-22 12:21:15', NULL, 58, 'off'),
(12, 'SL12', 'Street light with ID SL12 is now low_intensity with intensity 84.', 'unseen', '2024-11-22 12:22:05', NULL, 84, 'low_intensity'),
(13, 'SL12', 'Street light with ID SL12 is now working with intensity 100.', 'seen', '2024-11-22 12:23:15', '2024-11-22 12:24:51', 100, 'working'),
(14, 'SL12', 'Street light with ID SL12 is now off with intensity 51.', 'unseen', '2024-11-22 12:26:13', NULL, 51, 'off'),
(15, 'SL12', 'Street light with ID SL12 is now working with intensity 100.', 'unseen', '2024-11-22 12:29:33', NULL, 100, 'working'),
(16, 'SL12', 'Street light with ID SL12 is now off with intensity 51.', 'unseen', '2024-11-22 12:29:54', NULL, 51, 'off'),
(17, 'SL12', 'Street light with ID SL12 is now working with intensity 100.', 'unseen', '2024-11-22 12:32:57', NULL, 100, 'working'),
(18, 'SL12', 'Street light with ID SL12 is now off with intensity 42.', 'unseen', '2024-11-22 12:34:56', NULL, 42, 'off');

-- --------------------------------------------------------

--
-- Table structure for table `street_lights`
--

CREATE TABLE `street_lights` (
  `id` int(11) NOT NULL,
  `pole_number` varchar(50) NOT NULL,
  `unique_id` varchar(50) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `status` enum('working','off','low_intensity','new') NOT NULL DEFAULT 'new',
  `intensity` decimal(5,2) DEFAULT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp(),
  `start_time` time DEFAULT '00:00:00',
  `end_time` time DEFAULT '23:59:59'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `street_lights`
--

INSERT INTO `street_lights` (`id`, `pole_number`, `unique_id`, `latitude`, `longitude`, `model`, `status`, `intensity`, `last_update`, `start_time`, `end_time`) VALUES
(1, '1', 'SL12', -1.93932200, 30.05979560, 'YOS1', 'off', 42.00, '2024-11-22 12:34:56', '00:00:00', '23:59:59');

-- --------------------------------------------------------

--
-- Table structure for table `street_light_logs`
--

CREATE TABLE `street_light_logs` (
  `id` int(11) NOT NULL,
  `unique_id` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `intensity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `street_light_logs`
--

INSERT INTO `street_light_logs` (`id`, `unique_id`, `status`, `timestamp`, `intensity`) VALUES
(1, 'SL12', 'working', '2024-11-22 11:12:39', 100),
(2, 'SL12', 'off', '2024-11-22 11:16:36', 78),
(3, 'SL12', 'working', '2024-11-22 11:29:26', 100),
(4, 'SL12', 'off', '2024-11-22 11:49:45', 75),
(5, 'SL12', 'working', '2024-11-22 11:55:03', 100),
(6, 'SL12', 'off', '2024-11-22 11:57:30', 67),
(7, 'SL12', 'working', '2024-11-22 12:03:59', 100),
(8, 'SL12', 'low_intensity', '2024-11-22 12:04:35', 88),
(9, 'SL12', 'off', '2024-11-22 12:10:57', 70),
(10, 'SL12', 'low_intensity', '2024-11-22 12:20:52', 85),
(11, 'SL12', 'off', '2024-11-22 12:21:15', 58),
(12, 'SL12', 'low_intensity', '2024-11-22 12:22:05', 84),
(13, 'SL12', 'working', '2024-11-22 12:23:15', 100),
(14, 'SL12', 'off', '2024-11-22 12:26:13', 51),
(15, 'SL12', 'working', '2024-11-22 12:29:33', 100),
(16, 'SL12', 'off', '2024-11-22 12:29:54', 51),
(17, 'SL12', 'working', '2024-11-22 12:32:57', 100),
(18, 'SL12', 'off', '2024-11-22 12:34:56', 42);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(32) NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `username`) VALUES
(1, 'mbonimpatheogene15@gmail.com', 'e6e061838856bf47e1de730719fb2609', 'theogene');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `street_lights`
--
ALTER TABLE `street_lights`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `street_light_logs`
--
ALTER TABLE `street_light_logs`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `street_lights`
--
ALTER TABLE `street_lights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `street_light_logs`
--
ALTER TABLE `street_light_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
