-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 01, 2025 at 03:33 AM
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
-- Database: `raffle_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` int(11) NOT NULL,
  `district_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `district_name`, `created_at`) VALUES
(1, 'Basud', '2025-09-18 03:56:32'),
(2, 'Capalonga', '2025-09-18 03:56:32'),
(3, 'Daet', '2025-09-18 03:56:32'),
(4, 'Jose Panganiban', '2025-09-18 03:56:32'),
(5, 'Labo', '2025-09-18 03:56:32'),
(6, 'Mercedes', '2025-09-18 03:56:32'),
(7, 'Paracale', '2025-09-18 03:56:32'),
(8, 'San Lorenzo Ruiz', '2025-09-18 03:56:32'),
(9, 'San Vicente', '2025-09-18 03:56:32'),
(10, 'Santa Elena', '2025-09-18 03:56:32'),
(11, 'Talisay', '2025-09-18 03:56:32'),
(12, 'Vinzons', '2025-09-18 03:56:32'),
(14, 'Smith', '2025-09-30 02:16:11');

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `extension_name` varchar(50) DEFAULT NULL,
  `school_id` int(11) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `deped_email` varchar(150) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `has_won` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participants`
--

INSERT INTO `participants` (`id`, `first_name`, `middle_name`, `last_name`, `extension_name`, `school_id`, `position`, `deped_email`, `phone_number`, `has_won`, `created_at`) VALUES
(20065, 'Jerson', 'Adan', 'Corporal', '', 28, NULL, 'jerson@deped.gov.ph', '09166152783', 0, '2025-10-01 00:23:45'),
(20066, 'Xyrone Zak', 'Marvida', 'Abejero', '', 30, NULL, 'Xyronezak.abejero@deped.gov.ph', '09501118034', 0, '2025-10-01 00:23:45');

-- --------------------------------------------------------

--
-- Table structure for table `participant_event`
--

CREATE TABLE `participant_event` (
  `id` int(11) NOT NULL,
  `participant_id` int(11) NOT NULL,
  `raffle_event_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participant_event`
--

INSERT INTO `participant_event` (`id`, `participant_id`, `raffle_event_id`, `created_at`) VALUES
(20059, 20065, 3, '2025-10-01 00:23:45'),
(20060, 20065, 4, '2025-10-01 00:23:45'),
(20061, 20066, 3, '2025-10-01 00:23:45'),
(20062, 20066, 4, '2025-10-01 00:23:45');

-- --------------------------------------------------------

--
-- Table structure for table `raffle_events`
--

CREATE TABLE `raffle_events` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `prize_name` varchar(255) NOT NULL DEFAULT 'General Prize'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `raffle_events`
--

INSERT INTO `raffle_events` (`id`, `event_name`, `event_date`, `created_at`, `prize_name`) VALUES
(3, 'Motor Raffle', '2025-09-26', '2025-09-21 07:25:01', 'Kawasaki 125 Motorcycle'),
(4, 'Car Raffle', '2025-10-01', '2025-09-30 05:23:33', 'Civic'),
(5, 'Cash Raffle', '2025-10-06', '2025-10-01 00:47:08', '20 Thousand Pesos');

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` int(11) NOT NULL,
  `school_name` varchar(200) NOT NULL,
  `district_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `school_name`, `district_id`, `created_at`) VALUES
(1, 'Basud Central School', 1, '2025-09-18 03:56:32'),
(2, 'Basud Elementary School', 1, '2025-09-18 03:56:32'),
(3, 'Basud High School', 1, '2025-09-18 03:56:32'),
(4, 'Capalonga Elementary School', 2, '2025-09-18 03:56:32'),
(5, 'Capalonga High School', 2, '2025-09-18 03:56:32'),
(6, 'Daet Central School', 3, '2025-09-18 03:56:32'),
(7, 'Daet National High School', 3, '2025-09-18 03:56:32'),
(8, 'Daet East Central School', 3, '2025-09-18 03:56:32'),
(9, 'Jose Panganiban Elementary School', 4, '2025-09-18 03:56:32'),
(10, 'Jose Panganiban High School', 4, '2025-09-18 03:56:32'),
(11, 'Labo Central School', 5, '2025-09-18 03:56:32'),
(12, 'Labo National High School', 5, '2025-09-18 03:56:32'),
(13, 'Labo Elementary School', 5, '2025-09-18 03:56:32'),
(14, 'Mercedes Elementary School', 6, '2025-09-18 03:56:32'),
(15, 'Mercedes High School', 6, '2025-09-18 03:56:32'),
(16, 'Paracale Central School', 7, '2025-09-18 03:56:32'),
(17, 'Paracale National High School', 7, '2025-09-18 03:56:32'),
(18, 'San Lorenzo Ruiz Elementary School', 8, '2025-09-18 03:56:32'),
(19, 'San Lorenzo Ruiz High School', 8, '2025-09-18 03:56:32'),
(20, 'San Vicente Elementary School', 9, '2025-09-18 03:56:32'),
(21, 'San Vicente High School', 9, '2025-09-18 03:56:32'),
(22, 'Santa Elena Elementary School', 10, '2025-09-18 03:56:32'),
(23, 'Santa Elena High School', 10, '2025-09-18 03:56:32'),
(24, 'Talisay Central School', 11, '2025-09-18 03:56:32'),
(25, 'Talisay National High School', 11, '2025-09-18 03:56:32'),
(26, 'Vinzons Elementary School', 12, '2025-09-18 03:56:32'),
(27, 'Vinzons High School', 12, '2025-09-18 03:56:32'),
(28, 'Daet Elementary', 3, '2025-09-30 01:32:38'),
(29, 'Jr', 14, '2025-09-30 02:16:11'),
(30, 'Sdo', 3, '2025-09-30 05:23:51');

-- --------------------------------------------------------

--
-- Table structure for table `winners`
--

CREATE TABLE `winners` (
  `id` int(11) NOT NULL,
  `participant_id` int(11) NOT NULL,
  `raffle_event_id` int(11) NOT NULL,
  `prize_category` varchar(255) NOT NULL,
  `draw_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `winners`
--

INSERT INTO `winners` (`id`, `participant_id`, `raffle_event_id`, `prize_category`, `draw_date`) VALUES
(36, 20065, 4, 'Civic', '2025-10-01 00:25:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `district_name` (`district_name`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `deped_email` (`deped_email`),
  ADD KEY `school_id` (`school_id`);

--
-- Indexes for table `participant_event`
--
ALTER TABLE `participant_event`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_participant_event` (`participant_id`,`raffle_event_id`),
  ADD KEY `raffle_event_id` (`raffle_event_id`);

--
-- Indexes for table `raffle_events`
--
ALTER TABLE `raffle_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_school_district` (`school_name`,`district_id`),
  ADD KEY `district_id` (`district_id`);

--
-- Indexes for table `winners`
--
ALTER TABLE `winners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participant_id` (`participant_id`),
  ADD KEY `raffle_event_id` (`raffle_event_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20067;

--
-- AUTO_INCREMENT for table `participant_event`
--
ALTER TABLE `participant_event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20063;

--
-- AUTO_INCREMENT for table `raffle_events`
--
ALTER TABLE `raffle_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `winners`
--
ALTER TABLE `winners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_ibfk_1` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `participant_event`
--
ALTER TABLE `participant_event`
  ADD CONSTRAINT `participant_event_ibfk_1` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `participant_event_ibfk_2` FOREIGN KEY (`raffle_event_id`) REFERENCES `raffle_events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schools`
--
ALTER TABLE `schools`
  ADD CONSTRAINT `schools_ibfk_1` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `winners`
--
ALTER TABLE `winners`
  ADD CONSTRAINT `winners_ibfk_1` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`),
  ADD CONSTRAINT `winners_ibfk_2` FOREIGN KEY (`raffle_event_id`) REFERENCES `raffle_events` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
