-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 06, 2026 at 12:31 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_rent_of_janusz`
--

-- --------------------------------------------------------

--
-- Table structure for table `dict_color`
--

CREATE TABLE `dict_color` (
  `id` int NOT NULL,
  `position` int NOT NULL,
  `name` varchar(15) COLLATE utf32_polish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_polish_ci;

--
-- Dumping data for table `dict_color`
--

INSERT INTO `dict_color` (`id`, `position`, `name`) VALUES
(1, 1, 'black'),
(2, 2, 'white'),
(3, 3, 'grey'),
(4, 4, 'silver'),
(5, 5, 'red'),
(6, 6, 'burgund'),
(7, 7, 'blue');

-- --------------------------------------------------------

--
-- Table structure for table `dict_fuel`
--

CREATE TABLE `dict_fuel` (
  `id` int NOT NULL,
  `position` int NOT NULL,
  `name` varchar(15) COLLATE utf32_polish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_polish_ci;

--
-- Dumping data for table `dict_fuel`
--

INSERT INTO `dict_fuel` (`id`, `position`, `name`) VALUES
(1, 1, 'PB95'),
(2, 2, 'PB98'),
(3, 3, 'ON'),
(4, 4, 'HVO'),
(5, 5, 'LPG'),
(6, 6, 'CNG & LNG'),
(7, 7, 'Electrical');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle`
--

CREATE TABLE `vehicle` (
  `id` int NOT NULL,
  `registration` varchar(15) COLLATE utf32_polish_ci NOT NULL,
  `model` varchar(15) COLLATE utf32_polish_ci NOT NULL,
  `color` int NOT NULL,
  `fuel_type` int NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_polish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dict_color`
--
ALTER TABLE `dict_color`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dict_fuel`
--
ALTER TABLE `dict_fuel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dict_color`
--
ALTER TABLE `dict_color`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `dict_fuel`
--
ALTER TABLE `dict_fuel`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
