-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2026 at 09:29 AM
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
-- Database: `mianwali electric green busses`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `passenger_name` varchar(100) NOT NULL,
  `route` varchar(100) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `passenger_name`, `route`, `booking_date`) VALUES
(1, 'Ali Raza', 'Mianwali to Daud Khel', '2026-04-01 04:15:00'),
(2, 'Ahmed Khan', 'Mianwali to Bin Hafiz G', '2026-04-01 09:30:00'),
(3, 'Bilal Hussain', 'Mianwali to Wan Bhachran', '2026-04-02 13:45:00'),
(4, 'Usman Akhtar', 'Mianwali to Daud Khel', '2026-04-02 06:20:00'),
(5, 'Zeeshan Malik', 'Mianwali to Bin Hafiz G', '2026-04-03 11:10:00'),
(6, 'Imran Shah', 'Mianwali to Wan Bhachran', '2026-04-03 03:50:00'),
(7, 'Fahad Iqbal', 'Mianwali to Daud Khel', '2026-04-04 08:05:00'),
(8, 'Hamza Tariq', 'Mianwali to Bin Hafiz G', '2026-04-04 12:40:00'),
(9, 'Noman Ali', 'Mianwali to Wan Bhachran', '2026-04-05 05:25:00'),
(10, 'Salman Javed', 'Mianwali to Daud Khel', '2026-04-05 10:55:00'),
(11, 'Shahbaz Ahmad', 'Mianwali to Bin Hafiz G', '2026-04-06 04:40:00'),
(12, 'Adeel Anwar', 'Mianwali to Wan Bhachran', '2026-04-06 14:20:00'),
(13, 'Rashid Mehmood', 'Mianwali to Daud Khel', '2026-04-07 07:10:00'),
(14, 'Tariq Nawaz', 'Mianwali to Bin Hafiz G', '2026-04-07 12:35:00'),
(15, 'Junaid Arif', 'Mianwali to Wan Bhachran', '2026-04-08 03:05:00'),
(16, 'Sohail Abbas', 'Mianwali to Daud Khel', '2026-04-08 09:50:00'),
(17, 'Kamran Yousaf', 'Mianwali to Bin Hafiz G', '2026-04-09 04:25:00'),
(18, 'Adnan Rafiq', 'Mianwali to Wan Bhachran', '2026-04-09 13:40:00'),
(19, 'Farhan Saeed', 'Mianwali to Daud Khel', '2026-04-10 06:15:00'),
(20, 'Muneeb Aslam', 'Mianwali to Bin Hafiz G', '2026-04-10 11:55:00'),
(21, 'Hassan Butt', 'Mianwali to Wan Bhachran', '2026-04-11 03:45:00'),
(22, 'Arslan Haider', 'Mianwali to Daud Khel', '2026-04-11 08:30:00'),
(23, 'Saad Qureshi', 'Mianwali to Bin Hafiz G', '2026-04-12 12:15:00'),
(24, 'Naveed Akram', 'Mianwali to Wan Bhachran', '2026-04-12 04:50:00'),
(25, 'Shahid Latif', 'Mianwali to Daud Khel', '2026-04-13 10:05:00'),
(26, 'Waqar Ali', 'Mianwali to Bin Hafiz G', '2026-04-13 14:40:00'),
(27, 'Irfan Siddiqui', 'Mianwali to Wan Bhachran', '2026-04-14 05:20:00'),
(28, 'Kashif Mirza', 'Mianwali to Daud Khel', '2026-04-14 09:55:00'),
(29, 'Owais Gill', 'Mianwali to Bin Hafiz G', '2026-04-15 13:30:00'),
(30, 'Majid Nisar', 'Mianwali to Wan Bhachran', '2026-04-15 04:10:00'),
(31, 'Rizwan Ali', 'Mianwali to Daud Khel', '2026-04-16 08:45:00'),
(32, 'Shafiq Anjum', 'Mianwali to Bin Hafiz G', '2026-04-16 12:25:00'),
(33, 'Yasir Mehmood', 'Mianwali to Wan Bhachran', '2026-04-17 03:55:00'),
(34, 'Azhar Saleem', 'Mianwali to Daud Khel', '2026-04-17 07:40:00'),
(35, 'Nisar Ali', 'Mianwali to Bin Hafiz G', '2026-04-18 11:15:00'),
(36, 'Zubair Khan', 'Mianwali to Wan Bhachran', '2026-04-18 04:35:00'),
(37, 'Shahzad Rauf', 'Mianwali to Daud Khel', '2026-04-19 09:10:00'),
(38, 'Asif Bajwa', 'Mianwali to Bin Hafiz G', '2026-04-19 13:50:00'),
(39, 'Nouman Tariq', 'Mianwali to Wan Bhachran', '2026-04-20 05:30:00'),
(40, 'Mehmood Ali', 'Mianwali to Daud Khel', '2026-04-20 10:05:00'),
(41, 'Ali Haider', 'Mianwali to Bin Hafiz G', '2026-04-21 04:45:00'),
(42, 'Ahmed Raza', 'Mianwali to Wan Bhachran', '2026-04-21 14:20:00'),
(43, 'Bilal Arif', 'Mianwali to Daud Khel', '2026-04-22 06:00:00'),
(44, 'Usman Tariq', 'Mianwali to Bin Hafiz G', '2026-04-22 11:40:00'),
(45, 'Zeeshan Abbas', 'Mianwali to Wan Bhachran', '2026-04-23 03:15:00'),
(46, 'Imran Latif', 'Mianwali to Daud Khel', '2026-04-23 08:55:00'),
(47, 'Fahad Saeed', 'Mianwali to Bin Hafiz G', '2026-04-24 12:35:00'),
(48, 'Hamza Javed', 'Mianwali to Wan Bhachran', '2026-04-24 04:05:00'),
(49, 'Noman Shah', 'Mianwali to Daud Khel', '2026-04-25 09:40:00'),
(50, 'Salman Arif', 'Mianwali to Bin Hafiz G', '2026-04-25 13:25:00'),
(51, 'Shahbaz Raza', 'Mianwali to Wan Bhachran', '2026-04-26 05:00:00'),
(52, 'Adeel Tariq', 'Mianwali to Daud Khel', '2026-04-26 10:45:00'),
(53, 'Rashid Ali', 'Mianwali to Bin Hafiz G', '2026-04-01 04:20:00'),
(54, 'Tariq Mehmood', 'Mianwali to Wan Bhachran', '2026-04-02 09:50:00'),
(57, 'Awais', 'Mianwali to Piplan', '2026-05-14 17:49:49');

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

CREATE TABLE `buses` (
  `bus_id` int(11) NOT NULL,
  `bus_number` varchar(50) NOT NULL,
  `capacity` int(11) NOT NULL,
  `status` varchar(50) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`bus_id`, `bus_number`, `capacity`, `status`, `route_id`) VALUES
(1, 'BUS-001', 50, 'functioning', 1),
(2, 'BUS-002', 50, 'functioning', 2),
(3, 'BUS-003', 60, 'functioning', 3),
(4, 'BUS-004', 55, 'functioning', 1),
(5, 'BUS-005', 40, 'in maintenance', 2),
(6, 'BUS-006', 65, 'functioning', 3),
(7, 'BUS-007', 50, 'functioning', 1),
(8, 'BUS-008', 45, 'in maintenance', 2),
(9, 'BUS-009', 60, 'in maintenance', 3),
(10, 'BUS-010', 55, 'functioning', 1),
(11, 'BUS-011', 40, 'in maintenance', 2),
(12, 'BUS-012', 65, 'functioning', 3),
(13, 'BUS-013', 50, 'functioning', 1),
(14, 'BUS-014', 45, 'in maintenance', 2),
(15, 'BUS-015', 60, 'functioning', 3),
(18, 'BUS-017', 56, 'functioning', 2);

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `driver_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `cnic` varchar(15) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `license_no` varchar(50) NOT NULL,
  `assigned_bus` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`driver_id`, `name`, `cnic`, `phone`, `license_no`, `assigned_bus`, `status`) VALUES
(42, 'Ahmed Khan', '4210156908127', '03121234567', 'MI2613292', 2, 'off duty'),
(43, 'Bilal Hussain', '6110198704562', '03219876543', 'MI2613305', 3, 'off duty'),
(44, 'Usman Akhtar', '3520214509871', '03331234567', 'MI2613317', 4, 'off duty'),
(45, 'Zeeshan Malik', '3740256801123', '03451239876', 'MI2613329', 5, 'off duty'),
(46, 'Imran Shah', '4220198707654', '03061234567', 'MI2613340', 6, 'off duty'),
(47, 'Fahad Iqbal', '6110256809987', '03139876543', 'MI2613352', 7, 'off duty'),
(48, 'Hamza Tariq', '3520198701234', '03251234567', 'MI2613364', 8, 'off duty'),
(49, 'Noman Ali', '3740256804567', '03369876543', 'MI2613376', 9, 'on duty'),
(50, 'Salman Javed', '4220198707890', '03471234567', 'MI2613388', 10, 'off duty'),
(51, 'Shahbaz Ahmad', '3830256807036', '03099181917', 'MI2613401', 11, 'on duty'),
(52, 'Adeel Anwar', '4210156908128', '03121234568', 'MI2613413', 12, 'off duty'),
(53, 'Rashid Mehmood', '6110198704563', '03219876544', 'MI2613425', 13, 'off duty'),
(54, 'Tariq Nawaz', '3520214509872', '03331234568', 'MI2613437', 14, 'on duty'),
(55, 'Junaid Arif', '3740256801124', '03451239877', 'MI2613449', 15, 'off duty'),
(56, 'Sohail Abbas', '4220198707655', '03061234568', 'MI2613460', 1, 'on duty'),
(57, 'Kamran Yousaf', '6110256809988', '03139876544', 'MI2613472', 2, 'on duty'),
(58, 'Adnan Rafiq', '3520198701235', '03251234568', 'MI2613484', 3, 'on duty'),
(59, 'Farhan Saeed', '3740256804568', '03369876544', 'MI2613496', 4, 'on duty'),
(60, 'Muneeb Aslam', '4220198707891', '03471234568', 'MI2613508', 5, 'on duty'),
(61, 'Hassan Butt', '3830256807037', '03099181918', 'MI2613521', 6, 'on duty'),
(62, 'Arslan Haider', '4210156908129', '03121234569', 'MI2613533', 7, 'off duty'),
(63, 'Saad Qureshi', '6110198704564', '03219876545', 'MI2613545', 8, 'on duty'),
(64, 'Naveed Akram', '3520214509873', '03331234569', 'MI2613557', 9, 'on duty'),
(65, 'Shahid Latif', '3740256801125', '03451239878', 'MI2613569', 10, 'on duty'),
(66, 'Waqar Ali', '4220198707656', '03061234569', 'MI2613580', 11, 'off duty'),
(67, 'Irfan Siddiqui', '6110256809989', '03139876545', 'MI2613592', 12, 'off duty'),
(68, 'Kashif Mirza', '3520198701236', '03251234569', 'MI2613604', 13, 'on duty'),
(69, 'Owais Gill', '3740256804569', '03369876545', 'MI2613616', 14, 'off duty'),
(70, 'Majid Nisar', '4220198707892', '03471234569', 'MI2613628', 15, 'on duty'),
(71, 'Rizwan Ali', '3830256807038', '03099181919', 'MI2613641', 1, 'off duty'),
(72, 'Shafiq Anjum', '4210156908130', '03121234570', 'MI2613653', 2, 'off duty'),
(73, 'Yasir Mehmood', '6110198704565', '03219876546', 'MI2613665', 3, 'off duty'),
(74, 'Azhar Saleem', '3520214509874', '03331234570', 'MI2613677', 4, 'on duty'),
(75, 'Nisar Ali', '3740256801126', '03451239879', 'MI2613689', 5, 'off duty'),
(76, 'Zubair Khan', '4220198707657', '03061234570', 'MI2613700', 6, 'on duty'),
(77, 'Shahzad Rauf', '6110256809990', '03139876546', 'MI2613712', 7, 'on duty'),
(78, 'Asif Bajwa', '3520198701237', '03251234570', 'MI2613724', 8, 'off duty'),
(79, 'Nouman Tariq', '3740256804570', '03369876546', 'MI2613736', 9, 'off duty'),
(80, 'Mehmood Ali', '4220198707893', '03471234570', 'MI2613748', 10, 'off duty');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `serialno` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(256) NOT NULL,
  `subject` text NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`serialno`, `name`, `email`, `subject`, `message`) VALUES
(1, 'Awais Khan', 'awaiskhanniazi2233@gmail.com', 'Ticket Price', 'I WANT TO APRICIATE YOUR LOW TICKET PRICES AND FREE SERVICES FOR THE STUDENT.THANKS A LOT.'),
(2, '', '', '', ''),
(3, '', '', '', ''),
(4, '', '', '', ''),
(5, '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `route_id` int(11) NOT NULL,
  `route_name` varchar(100) NOT NULL,
  `start_point` varchar(100) NOT NULL,
  `end_point` varchar(100) NOT NULL,
  `distance_km` decimal(6,2) DEFAULT NULL,
  `stops` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`route_id`, `route_name`, `start_point`, `end_point`, `distance_km`, `stops`) VALUES
(1, 'Mianwali to Daud Khel', 'Mianwali', 'Daud Khel', 35.00, 20),
(2, 'Mianwali to Bin Hafiz G', 'Mianwali', 'Bin Hafiz G', 40.00, 27),
(3, 'Mianwali to Wan Bhachran', 'Mianwali', 'Wan Bhachran', 28.00, 22),
(14, 'Mianwali to Piplan', 'Mianwali', 'Piplan', 60.00, 43);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `serialno` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pasword` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`serialno`, `name`, `email`, `pasword`) VALUES
(1, 'Awais Khan', 'awaiskhanniazi2233@gmail.com', 'awais5300.'),
(2, 'Ali', 'ali@gmail.com', '1234'),
(4, 'Aslam', 'aslam22@gmail.com', '12345'),
(5, 'naveed', 'naveed1234@gmail.com', 'naveed'),
(6, 'hira', 'hira4@gmail.com', '123'),
(9, 'Zakir Khan', 'zakir34@gmail.com', 'zakirzakir'),
(10, 'Usman', 'usman@gmail.com', '123'),
(11, 'Faizan', 'faizan@gmail.com', '1234'),
(12, 'Farooq', 'farooq@gmial.com', '123'),
(13, 'Zafran Khan', 'zafran@gmial.com', 'zafran'),
(14, 'Awais Khan', 'awaisniazi@gmail.com', '123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`bus_id`),
  ADD KEY `route_id` (`route_id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`driver_id`),
  ADD KEY `assigned_bus` (`assigned_bus`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`serialno`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`route_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`serialno`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `buses`
--
ALTER TABLE `buses`
  MODIFY `bus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `driver_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `serialno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `serialno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buses`
--
ALTER TABLE `buses`
  ADD CONSTRAINT `buses_ibfk_1` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`);

--
-- Constraints for table `drivers`
--
ALTER TABLE `drivers`
  ADD CONSTRAINT `drivers_ibfk_1` FOREIGN KEY (`assigned_bus`) REFERENCES `buses` (`bus_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
