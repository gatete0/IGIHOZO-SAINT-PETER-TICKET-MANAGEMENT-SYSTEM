-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 03, 2026 at 01:11 PM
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
-- Database: `isp_tickets`
--

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(10) NOT NULL,
  `class_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`) VALUES
(1, 'S1A'),
(6, 'S2A');

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `fare` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(255) NOT NULL,
  `student_id` int(5) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `term` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `student_id`, `destination`, `term`, `amount`, `payment_date`) VALUES
(1, 1, 'muhanga', 'Term 1', 1500.00, '2026-03-01'),
(2, 2, 'kigali', 'Term 1', 3000.00, '2026-03-01'),
(3, 3, 'kigali', 'Term 1', 3000.00, '2026-03-01'),
(4, 6, 'muhanga', 'Term 1', 1500.00, '2026-03-01'),
(5, 6, 'muhanga', 'Term 1', 1500.00, '2026-03-01'),
(6, 4, 'kigali', 'Term 2', 7000.00, '2026-03-01'),
(7, 7, 'kigali', 'Term 1', 3000.00, '2026-03-01'),
(8, 8, 'muhanga', 'Term 1', 1500.00, '2026-03-01'),
(9, 9, 'muhanga', 'Term 1', 5000.00, '2026-03-01'),
(10, 10, 'Ruyenzi', 'Term 1', 3000.00, '2026-03-02'),
(11, 11, 'muhanga', 'Term 1', 3000.00, '2026-03-02'),
(12, 12, 'muhanga', 'Term 1', 1500.00, '2026-03-02'),
(14, 15, 'kigali', 'Term 1', 3000.00, '2026-03-03');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(255) NOT NULL,
  `setting_vale` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `class` varchar(100) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL,
  `amount_paid` int(11) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `class`, `destination`, `status`, `amount_paid`, `payment_date`) VALUES
(4, 'safi maximilier', 'S1A', '', 'Not Paid', 0, '0000-00-00'),
(5, 'Byiringiro yvan', 'S1A', '', 'Not Paid', 0, '0000-00-00'),
(10, 'chance', 'S2A', '', 'Not Paid', 0, '0000-00-00'),
(13, 'willy', 'S1A', '', 'Not Paid', 0, '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin2', '$2y$12$sBnTveHEck63DK3J8alkjO2MkXpjr7Bruf.h7WJNO9UUyLTJKmkce', 'admin'),
(2, 'user', '$2y$12$UHbagP4W574Eoyz54UFlVuKzQ3Erkcx1w1WQeaYVixLvnCNcSdSPm', 'normal'),
(11, 'admin', '$2y$10$zE1wN8FqbfmIhrtfysN2sO.StfbPQXYdIkbeXYdPSNuZ1tG7KglZS', 'normal'),
(12, 'gatete', '$2y$10$hjnQOCwL.gupHQCoaq2oKePDoA7N.xukaXU54aHtSnZZcylS47p/.', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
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
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
