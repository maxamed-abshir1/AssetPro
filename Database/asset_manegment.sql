-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 23, 2026 at 05:32 AM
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
-- Database: `asset_manegment`
--

-- --------------------------------------------------------

--
-- Table structure for table `asset`
--

CREATE TABLE `asset` (
  `ID` int(11) NOT NULL,
  `A_NAME` varchar(255) DEFAULT NULL,
  `CATEGORY` int(11) DEFAULT NULL,
  `LOCATION` int(11) DEFAULT NULL,
  `STATUS` varchar(250) DEFAULT NULL,
  `PURCHASED_DATE` date DEFAULT NULL,
  `USER_REGISTER` varchar(255) DEFAULT NULL,
  `PHOTO` varchar(255) DEFAULT 'defualt.jpeg',
  `REGISTRED_DATE` datetime DEFAULT current_timestamp(),
  `UPDATED_DATE` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asset`
--

INSERT INTO `asset` (`ID`, `A_NAME`, `CATEGORY`, `LOCATION`, `STATUS`, `PURCHASED_DATE`, `USER_REGISTER`, `PHOTO`, `REGISTRED_DATE`, `UPDATED_DATE`) VALUES
(1, 'Desktop Computers', 2, 1, 'availabe', '1222-02-12', 'MAXAMED ABSHIR', '699bd0de6ccea0.72753089.jpg', '2026-02-23 07:00:30', '2026-02-23 07:00:30'),
(2, 'Oxygen Concentrator', 1, 2, 'damaged', '2021-02-01', 'MAXAMED ABSHIR', '699bd1379827d2.00434459.jpeg', '2026-02-23 07:01:59', '2026-02-23 07:01:59'),
(3, 'Blood Pressure', 1, 3, 'retired', '2026-02-12', 'MAXAMED ABSHIR', '699bd16b171be6.06392056.jpeg', '2026-02-23 07:02:51', '2026-02-23 07:02:51'),
(4, 'Network Switches', 2, 2, 'lost', '2023-12-12', 'MAXAMED ABSHIR', '699bd1b2e8b026.71407613.jpeg', '2026-02-23 07:04:02', '2026-02-23 07:04:02'),
(5, 'University Bus', 5, 1, 'in use', '2022-03-23', 'MAXAMED ABSHIR', '699bd200682786.81186380.jpg', '2026-02-23 07:05:20', '2026-02-23 07:05:20'),
(6, 'Smart Boards', 2, 3, 'in use', '2023-02-12', 'MAXAMED ABSHIR', '699bd23a45c168.56146233.jpg', '2026-02-23 07:06:18', '2026-02-23 07:06:18'),
(7, 'server 2f20', 2, 2, 'availabe', '2024-03-22', 'MAXAMED ABSHIR', '699bd2a1f2fb78.10323367.jpeg', '2026-02-23 07:08:01', '2026-02-23 07:08:01'),
(8, 'Premium python book', 4, 1, 'retired', '2008-12-12', 'MAXAMED ABSHIR', '699bd2f3acb7e1.16370272.jpeg', '2026-02-23 07:09:23', '2026-02-23 07:09:23'),
(9, 'Projector', 2, 3, 'retired', '2019-02-12', 'MAXAMED ABSHIR', '699bd31eb057a8.16164293.jpeg', '2026-02-23 07:10:06', '2026-02-23 07:10:06'),
(10, 'Solar Panels', 2, 2, 'availabe', '2025-12-22', 'MAXAMED ABSHIR', '699bd3f7472462.79253455.jpg', '2026-02-23 07:13:43', '2026-02-23 07:13:43');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `CATEGORY_ID` int(11) NOT NULL,
  `C_NAME` varchar(50) DEFAULT NULL,
  `ASSIGNED` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`CATEGORY_ID`, `C_NAME`, `ASSIGNED`) VALUES
(1, 'Helth Equement', 'MAXAMED ABSHIR'),
(2, 'IT Equipment', 'MAXAMED ABSHIR'),
(3, 'FURNITURE', 'MAXAMED ABSHIR'),
(4, 'Books', 'maxamed abshir'),
(5, 'VEHICLES', 'maxamed abshir');

-- --------------------------------------------------------

--
-- Table structure for table `location`
--

CREATE TABLE `location` (
  `LOCATION_ID` int(11) NOT NULL,
  `NAME` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`LOCATION_ID`, `NAME`) VALUES
(1, 'ALnakhiil Compus'),
(2, 'Mian Cumpos'),
(3, 'ARMO CUMPOS');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `ID` int(11) NOT NULL,
  `NAME` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`ID`, `NAME`) VALUES
(2, 'admin'),
(1, 'staff');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `S_ID` int(11) NOT NULL,
  `S_NAME` varchar(100) DEFAULT NULL,
  `S_EMAIL` varchar(1000) DEFAULT NULL,
  `S_PASSWORD` varchar(100) DEFAULT NULL,
  `S_ROLE` int(11) DEFAULT NULL,
  `S_IMAGE` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`S_ID`, `S_NAME`, `S_EMAIL`, `S_PASSWORD`, `S_ROLE`, `S_IMAGE`) VALUES
(1, 'MAXAMED ABSHIR', 'maxamedabshir270@gmail.com', '$2y$10$XD6eI7BKvI0OOdToNOUXDe8epdULY6cUxuqBADj.6//7jusbuTG5K', 2, '697e1440cd54c6.62709168.png'),
(2, 'aamino adan', 'aamino@gmail.com', '$2y$10$cj1DhMF/P1k3.icbMKesoO9gm.j8hfPStvwFVFUFJzmvhIe8NJox.', 1, '694fe42cdfaf08.03178428.jpeg'),
(3, 'mustafe', 'mustafe@gmail.com', '$2y$10$n12A1jywmR9Zb2xCcMiP/evRnB2OMpNSUUJ2vVdRVGTE3ciCZdt4e', 2, '699bcb99975608.61233370.jpeg'),
(4, 'bashiir', 'bashiir@gmail.com', '$2y$10$t.el.t1C5Ve7pq9dA9skzOpMX605eEr.l60hXgCZlqcPOAoMf02Ra', 1, '699bcb816a37b3.38560336.png'),
(5, 'shukri ali', 'shukri@gmail.com', '$2y$10$waNspHpJjxdV.xkHI78pLOI6wH6/kFO4iGH3Plaho.vbpIRJc0SAK', 1, '697e0fe01b4cf5.31916031.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `asset`
--
ALTER TABLE `asset`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `CATEGORY` (`CATEGORY`),
  ADD KEY `LOCATION` (`LOCATION`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`CATEGORY_ID`);

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`LOCATION_ID`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `NAME` (`NAME`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`S_ID`),
  ADD KEY `S_ROLE` (`S_ROLE`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `asset`
--
ALTER TABLE `asset`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `CATEGORY_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `location`
--
ALTER TABLE `location`
  MODIFY `LOCATION_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `S_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `asset`
--
ALTER TABLE `asset`
  ADD CONSTRAINT `asset_ibfk_1` FOREIGN KEY (`CATEGORY`) REFERENCES `category` (`CATEGORY_ID`),
  ADD CONSTRAINT `asset_ibfk_2` FOREIGN KEY (`LOCATION`) REFERENCES `location` (`LOCATION_ID`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`S_ROLE`) REFERENCES `role` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
