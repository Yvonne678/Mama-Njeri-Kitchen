-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 07:11 PM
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
-- Database: `mama_njeri_kitchen`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `submitted_at`) VALUES
(1, 'Janey', 'janey@gmail.com', 'Confirm booking', '2026-11-27 09:57:16'),
(2, 'Joy', 'joy@gmail.com', 'I want a special request for my order a cake decorated \"U didi it Joy\"', '2026-11-27 11:29:23');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `guests` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `full_name`, `phone`, `email`, `reservation_date`, `reservation_time`, `guests`, `message`, `created_at`) VALUES
(1, 'jane', '0789567845', 'jane@gmail.com', '2026-11-27', '13:09:00', 3, '', '2026-11-26 19:10:08'),
(2, 'Jane Joy', '0789567845', 'janejoy@gmail.com', '2026-11-28', '11:34:00', 2, '', '2026-11-27 08:34:53'),
(4, 'Janey', '0767543126', 'janey@gmail.com', '2026-11-27', '13:00:00', 2, '', '2026-11-27 08:43:22'),
(5, 'Janey', '0767564389', 'janey@gmail.com', '2026-11-27', '13:00:00', 2, '', '2026-11-27 08:46:48'),
(6, 'Janey', '0767543126', 'janey@gmail.com', '2026-11-27', '00:50:00', 2, '', '2026-11-27 08:50:20'),
(7, 'Janey', '0767564389', 'janey@gmail.com', '2026-11-27', '12:20:00', 2, '', '2026-11-27 09:02:25'),
(8, 'Janey', '0767564389', 'janey@gmail.com', '2026-11-27', '12:16:00', 2, '', '2026-11-27 09:09:22'),
(9, 'Janey', '0767564389', 'janey@gmail.com', '2026-11-28', '14:16:00', 2, '', '2026-11-27 09:16:51'),
(10, 'Janey', '0767564389', 'janey@gmail.com', '2026-11-28', '14:16:00', 2, '', '2026-11-27 09:17:03'),
(11, 'Janey', '0767564389', 'janey@gmail.com', '2026-11-28', '14:16:00', 2, '', '2026-11-27 09:20:49'),
(12, 'Joy', '0784624273', 'joy@gmail.com', '2026-11-28', '09:00:00', 2, 'Bring a cake while singing the cake deco is \"Congratulations Joleyn\"', '2026-11-27 09:59:48'),
(13, 'Andrew James', '0789657423', 'andrewjames@gmail.com', '2026-11-27', '18:30:00', 5, '', '2026-11-27 11:30:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
