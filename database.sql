-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 08, 2026 at 01:52 PM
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
-- Database: `expense_tracker`
--

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `category` varchar(50) NOT NULL,
  `item` varchar(100) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `notes` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `date`, `category`, `item`, `cost`, `notes`) VALUES
(1, '2026-01-02', 'Food', 'Lunch', 120.00, 'College canteen'),
(2, '2026-01-03', 'Transport', 'Bus fare', 50.00, ''),
(3, '2026-01-05', 'Shopping', 'Notebook', 200.00, ''),
(4, '2026-01-07', 'Food', 'Dinner', 180.00, ''),
(5, '2026-01-10', 'Recharge', 'Mobile recharge', 299.00, ''),
(6, '2026-02-01', 'Food', 'Breakfast', 60.00, ''),
(7, '2026-02-03', 'Travel', 'Bus pass', 600.00, ''),
(8, '2026-02-05', 'Shopping', 'Books', 500.00, 'books for college'),
(9, '2026-02-10', 'Recharge', 'Internet', 399.00, 'Mobile recharge'),
(10, '2026-02-12', 'Bills', 'Water bill', 300.00, 'water bill'),
(11, '2026-03-01', 'Food', 'Lunch', 130.00, 'Lunch outside'),
(12, '2026-03-05', 'Shopping', 'Bag', 900.00, 'Bag for college'),
(13, '2026-03-10', 'Recharge', 'Mobile recharge', 299.00, 'Mobile recharge'),
(14, '2026-03-12', 'Bills', 'Electricity Bill', 900.00, 'Bills'),
(15, '2026-03-25', 'Food', 'Restaurant', 400.00, 'lunch with frnds'),
(16, '2026-04-08', 'Food', 'Biryani', 500.00, 'Birthday party');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `profile_pic`) VALUES
(1, 'Ayesha', 'Ayesha@gmail.com', 'Ayesha04', 'avatar.webp');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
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
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
