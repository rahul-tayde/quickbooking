-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 04:19 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quick_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_cred`
--

CREATE TABLE `admin_cred` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(150) NOT NULL,
  `admin_pass` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_cred`
--

INSERT INTO `admin_cred` (`admin_id`, `admin_name`, `admin_pass`) VALUES
(1, 'Imrahul', '1924'),
(3, 'Rahul', '1245'),
(4, 'Neeraj', '98745');

-- --------------------------------------------------------

--
-- Table structure for table `airplane_tickets`
--

CREATE TABLE `airplane_tickets` (
  `id` int(11) NOT NULL,
  `airplane_name` varchar(255) NOT NULL,
  `flight_number` varchar(50) NOT NULL,
  `from_location` varchar(255) NOT NULL,
  `to_location` varchar(255) NOT NULL,
  `travel_date` date NOT NULL,
  `total_seats` int(11) NOT NULL,
  `available_seats` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `departure_time` time NOT NULL,
  `flight_details` text DEFAULT NULL,
  `facilities` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `airplane_tickets`
--

INSERT INTO `airplane_tickets` (`id`, `airplane_name`, `flight_number`, `from_location`, `to_location`, `travel_date`, `total_seats`, `available_seats`, `price`, `image_url`, `created_at`, `departure_time`, `flight_details`, `facilities`) VALUES
(24, 'INDIGO', 'QF9', 'Indore', 'Hyderabad', '2025-09-27', 0, 100, '2500.00', 'uploads/airplane/airplane_vistara.webp', '2025-09-23 14:05:08', '16:00:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `t_companyname` varchar(100) NOT NULL,
  `service` varchar(100) DEFAULT NULL,
  `from_location` varchar(100) DEFAULT NULL,
  `to_location` varchar(100) DEFAULT NULL,
  `travel_date` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `booked_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `departure_time` time NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `t_companyname`, `service`, `from_location`, `to_location`, `travel_date`, `email`, `phone`, `payment_method`, `booked_at`, `departure_time`, `price`) VALUES
(10, '', 'Airplane', 'Mumbai', 'Goa', '2025-04-06', 'upscbyrahul@gmail.com', '7999935222', 'Credit Card', '2025-04-04 13:29:14', '00:00:00', '0.00'),
(31, '', 'Airplane', 'Mumbai', 'Goa', '2025-04-06', 'trupti01@gmail.com', '9301723062', 'UPI', '2025-04-09 08:58:13', '06:00:00', '2500.00'),
(43, 'INDIGO', 'Airplane', 'Indore', 'Mumbai', '2025-05-19', 'tayderahul659@gmail.com', '9301723062', 'UPI', '2025-05-15 12:49:50', '06:00:00', '3500.00'),
(44, 'INDIGO', 'Airplane', 'Indore', 'Mumbai', '2025-05-19', 'tayderahul659@gmail.com', '9301723062', 'Credit Card', '2025-05-15 12:51:12', '06:00:00', '10500.00'),
(45, 'Indigo Airlines', 'Airplane', 'Delhi', 'Mumbai', '2025-04-10', 'rt@123', '7999935222', 'UPI', '2025-08-01 16:07:35', '05:00:00', '10000.00'),
(46, 'Indigo Airlines', 'Airplane', 'Delhi', 'Mumbai', '2025-04-10', 'rt1911@gmail.com', '9301723062', 'UPI', '2025-08-05 05:36:31', '05:00:00', '15000.00'),
(49, 'Air India', 'Airplane', 'Mumbai', 'Goa', '2025-04-12', 'vijay123@gmail.com', '9301723062', 'Debit Card', '2025-09-10 13:37:04', '07:00:00', '13500.00');

-- --------------------------------------------------------

--
-- Table structure for table `bus_tickets`
--

CREATE TABLE `bus_tickets` (
  `id` int(11) NOT NULL,
  `bus_name` varchar(100) DEFAULT NULL,
  `bus_number` varchar(50) DEFAULT NULL,
  `from_location` varchar(100) DEFAULT NULL,
  `to_location` varchar(100) DEFAULT NULL,
  `travel_date` date DEFAULT NULL,
  `available_seats` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `facilities` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `departure_time` time NOT NULL,
  `service_details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bus_tickets`
--

INSERT INTO `bus_tickets` (`id`, `bus_name`, `bus_number`, `from_location`, `to_location`, `travel_date`, `available_seats`, `price`, `facilities`, `image_url`, `departure_time`, `service_details`) VALUES
(1, 'Hans Travels', 'MP68C1924', 'Indore', 'Pune', '2025-04-04', 50, '1000.00', '', 'uploads/bus/bus1.jpg', '07:00:00', 'rahul'),
(2, 'Royal Travel', 'MP68C1234', 'Indore', 'Mumbai', '2025-04-04', 50, '1500.00', '', '/uploads/bus/b1.jpg', '04:00:00', 'neeraj'),
(3, 'Jay Travel', 'MP68C5467', 'Pune', 'Indore', '2025-04-04', 50, '800.00', '', 'uploads/bus/jay.jpg', '17:00:00', 'namarta'),
(4, 'Hans Travels', 'MP68C1234', 'Mumbai', 'Indore', '2025-04-05', 50, '4000.00', '', 'uploads/bus/indtohyd.jpg', '06:00:00', NULL),
(5, 'SHIV TRAVELS', 'MP68S2419', 'Indore', 'Pune', '2025-04-20', 45, '2000.00', '', 'uploads/bus/jay.jpg', '12:00:00', NULL),
(7, 'RAHUL', 'MP68C1234', 'Indore', 'Pune', '2025-04-20', 40, '1500.00', '', 'uploads/bus/JYOT.jpg', '07:00:00', NULL),
(8, 'JAY TTRAVELS', 'MP68C1234', 'Mumbai', 'Indore', '2025-04-11', 50, '1500.00', 'AC, TV', 'uploads/bus/nm.jpg', '16:30:00', NULL),
(9, 'Ritik Travel', 'MP68C1924', 'Mumbai', 'Pune', '2025-04-27', 40, '1500.00', '', 'uploads/bus/nm.jpg', '06:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `id` int(11) NOT NULL,
  `hotel_name` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `available_rooms` int(11) NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `rating` float DEFAULT 0,
  `facilities` text DEFAULT NULL,
  `checkin_date` date DEFAULT NULL,
  `checkout_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`id`, `hotel_name`, `location`, `available_rooms`, `price_per_night`, `image_url`, `rating`, `facilities`, `checkin_date`, `checkout_date`) VALUES
(1, 'TAJ HOTEL', 'MUMBAI', 15, '2000.00', 's_o_3.png', 4, 'Wifi, TV, AC, Mini Bar, Heater', '2025-04-09', '2025-04-09');

-- --------------------------------------------------------

--
-- Table structure for table `passengers`
--

CREATE TABLE `passengers` (
  `passenger_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `passengers`
--

INSERT INTO `passengers` (`passenger_id`, `booking_id`, `name`) VALUES
(11, 10, 'Rahul'),
(12, 10, 'Neeraj'),
(13, 10, 'nR'),
(33, NULL, 'Rahul T'),
(38, 31, 'trupti'),
(39, 31, 'shital'),
(40, 31, 'sonal'),
(60, 43, 'Rahul tayde'),
(61, 44, 'Namrata'),
(62, 44, 'Neeraj'),
(63, 44, 'Rahul tayde'),
(64, 45, 'Rahul tayde'),
(65, 45, 'Neeraj'),
(66, 46, 'Soumya'),
(67, 46, 'prasad'),
(68, 46, 'Rahul tayde'),
(73, 49, 'Chandra'),
(74, 49, 'Prasad'),
(75, 49, 'rahul');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `rooms_count` int(11) NOT NULL,
  `bathroom_count` int(11) NOT NULL,
  `balcony_count` int(11) NOT NULL,
  `sofa_count` int(11) NOT NULL,
  `facilities` text NOT NULL,
  `adults` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `rating` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_name`, `image`, `rooms_count`, `bathroom_count`, `balcony_count`, `sofa_count`, `facilities`, `adults`, `children`, `price_per_night`, `rating`) VALUES
(1, 'Deluxe Room', '1.jpg\n', 2, 1, 1, 3, 'Wifi, TV, AC, Heater', 5, 4, '200.00', 0),
(2, 'Premium Suite', 'suite.jpg', 3, 2, 2, 4, 'Wifi, TV, AC, MiniBar', 6, 3, '350.00', 0),
(3, 'Executive Suite', 'images/Hotel-img/rooms/2.jpg', 3, 2, 2, 4, 'Wifi, TV, AC, Mini Bar, Heater', 6, 3, '350.00', 0),
(4, 'Standard Room', 'images/Hotel-img/rooms/3.jpg', 1, 1, 0, 2, 'Wifi, TV, Heater', 3, 2, '150.00', 0),
(5, 'Presidential Suite', 'images/Hotel-img/rooms/4.jpg', 4, 3, 3, 5, 'Wifi, TV, AC, Mini Bar, Jacuzzi, Private Pool', 8, 5, '1000.00', 0),
(6, 'Single Room', 'images/Hotel-img/rooms/5.jpg', 1, 1, 0, 1, 'Wifi, TV', 1, 0, '100.00', 0),
(7, 'Double Room', 'images/Hotel-img/rooms/6.jpg', 2, 1, 1, 2, 'Wifi, TV, AC', 4, 2, '250.00', 0),
(8, 'Luxury Suite', 'images/Hotel-img/rooms/7.jpg', 3, 2, 2, 3, 'Wifi, TV, AC, Jacuzzi, Mini Bar', 5, 3, '500.00', 0),
(9, 'Family Room', 'images/Hotel-img/rooms/8.jpg', 2, 2, 1, 4, 'Wifi, TV, AC, Kitchenette', 6, 4, '400.00', 0),
(10, 'Penthouse', 'images/Hotel-img/rooms/9.jpg', 5, 4, 3, 6, 'Wifi, TV, AC, Private Pool, Mini Bar, Office Space', 10, 6, '1500.00', 0),
(11, 'Economy Room', 'images/Hotel-img/rooms/10.jpg', 1, 1, 0, 1, 'Wifi, TV', 2, 1, '80.00', 0),
(12, 'Rahul Rooms', 's_o_4.png', 2, 2, 2, 2, '0', 2, 2, '1000.00', 0),
(13, 'Rahul Rooms', 's_o_4.png', 2, 2, 2, 2, '0', 2, 2, '1000.00', 0),
(14, 'Rahul Delux Rooms', 's_o_3.png', 1, 1, 1, 2, '0', 2, 1, '800.00', 0),
(15, 'Rahul Delux Rooms', 's_o_3.png', 1, 1, 1, 2, '0', 2, 1, '800.00', 0),
(16, 'RT Delux Rooms', 's_o_2.png', 2, 2, 2, 2, '0', 2, 1, '1000.00', 0),
(17, 'RT Delux Rooms', 's_o_2.png', 2, 2, 2, 2, 'Wifi, TV, AC', 2, 1, '1000.00', 0),
(18, 'AP Delux Rooms', 's_o_1.png', 2, 1, 1, 2, 'Wifi, TV, AC, Private Pool', 2, 2, '1200.00', 0),
(19, 'KP ROOMS', 's_o_3.png', 2, 2, 2, 2, '0', 2, 2, '500.00', 5);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `s_id` int(11) NOT NULL,
  `site_title` varchar(50) NOT NULL,
  `site_about` varchar(250) NOT NULL,
  `shutdown` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`s_id`, `site_title`, `site_about`, `shutdown`) VALUES
(2, 'rtyhjgfvc', 'fghk..', 0);

-- --------------------------------------------------------

--
-- Table structure for table `train_tickets`
--

CREATE TABLE `train_tickets` (
  `id` int(11) NOT NULL,
  `train_name` varchar(100) DEFAULT NULL,
  `train_number` varchar(50) DEFAULT NULL,
  `from_location` varchar(100) DEFAULT NULL,
  `to_location` varchar(100) DEFAULT NULL,
  `travel_date` date DEFAULT NULL,
  `available_seats` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `picture` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `picture`, `address`, `pincode`, `dob`, `password`, `created_at`) VALUES
(4, 'Ritik', 'ritikmahajan1137@gmail.com', '7999935222', 'User/uploads/jay.jpg', 'burhanpur [ m.p.]', '450331', '2004-06-02', '$2y$10$wj1KxcH24WB/EVS51NXvqO2umjc/lx/feKkDx4inebZCy5YNpX92G', '2025-04-02 08:18:42'),
(7, 'Rahul Tayde', 'tayderahul659@gmail.com', '9301723062', 'User/uploads/ChatGPT Image Mar 30, 2025, 08_45_44 AM.png', 'Bodarli', '450331', '2025-04-24', '$2y$10$UBiLtpJxIoSF8UMn3PjpwOOLnlUGCb5Tya0EU/1IrR/WH9Vw2vKxi', '2025-04-04 03:59:07'),
(8, 'Rahul Santosh Tayde', 'upscbyrahul@gmail.com', '9301723062', 'User/uploads/rt.png', 'at. post. bodarli , dist. burhanpur [ m.p.]', '450331', '2002-11-19', '$2y$10$ax1yGaUfLGNonGQBeobuBOBl9cfhhPsZH.MpgHEux4sFyVFC7yyoO', '2025-04-04 13:51:19'),
(9, 'AP', 'ap1911@gmail.com', '9240510211', 'User/uploads/ap.png', 'Burhanpur', '450331', '2002-11-19', '$2y$10$/O.Dk47f/wykj7A6EhW97..HOd1w1Qoq.U2vnuFNUcbFer8846N7K', '2025-04-05 14:04:45'),
(10, 'trupti', 'trupti01@gmail.com', '9301723062', 'User/uploads/air1.jpg', 'shahpur', '450331', '2016-10-07', '$2y$10$ZnCKDthstb6ZJbjz76GspO654RlhZMFkqCIrNqnp7hRchg9j/hQ9C', '2025-04-09 08:56:59'),
(11, 'Rahul Santosh Tayde', 'rt@123', '9301723062', 'User/uploads/Leonardo_Phoenix_09_Design_a_modern_minimalistic_logo_for_a_Yo_1.jpg', 'at. post. bodarli , dist. burhanpur [ m.p.]', '450331', '2025-08-28', '$2y$10$oNcPkDxndV6yvkIfK89aOuXuSf2358tGe3aE/IaWGzGTvJaLSK..q', '2025-08-01 16:05:37'),
(12, 'Rahul Santosh Tayde', 'rt1911@gmail.com', '9301723062', 'User/uploads/im_btech.jpg', 'at. post. bodarli , dist. burhanpur [ m.p.]', '450331', '2003-09-24', '$2y$10$5hCDDnANKc4L.z/.Gn8H8.hBFCV.zGf3p6GNQEgNIMCMzADNt3ptC', '2025-08-05 05:34:57'),
(13, 'Vijay', 'vijay123@gmail.com', '9301723062', 'User/uploads/m2.jpg', 'Ap', '450331', '2025-09-04', '$2y$10$mMEX3.sG12e6dBUAlAepuennkCUx7FyNSKBOtPWIbpNT42tw3n556', '2025-09-07 12:26:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_cred`
--
ALTER TABLE `admin_cred`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `airplane_tickets`
--
ALTER TABLE `airplane_tickets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `bus_tickets`
--
ALTER TABLE `bus_tickets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `passengers`
--
ALTER TABLE `passengers`
  ADD PRIMARY KEY (`passenger_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`s_id`);

--
-- Indexes for table `train_tickets`
--
ALTER TABLE `train_tickets`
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
-- AUTO_INCREMENT for table `admin_cred`
--
ALTER TABLE `admin_cred`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `airplane_tickets`
--
ALTER TABLE `airplane_tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `bus_tickets`
--
ALTER TABLE `bus_tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `passengers`
--
ALTER TABLE `passengers`
  MODIFY `passenger_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `s_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `train_tickets`
--
ALTER TABLE `train_tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `passengers`
--
ALTER TABLE `passengers`
  ADD CONSTRAINT `passengers_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
