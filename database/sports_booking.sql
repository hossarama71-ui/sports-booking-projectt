-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--


SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


--
-- Database: `sports_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `court_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `fullname`, `phone`, `court_id`, `booking_date`, `booking_time`) VALUES
(1, 'Ahmed Al-Otaibi', '0501234567', 1, '2026-12-12', '18:00:00'),
(2, 'Sara Al-Qahtani', '0552345678', 3, '2026-12-12', '19:00:00'),
(3, 'Mohammed Al-Harbi', '0543456789', 2, '2026-12-13', '20:00:00'),
(4, 'Noura Al-Dosari', '0564567890', 7, '2026-12-13', '17:00:00'),
(5, 'Khalid Al-Zahrani', '0535678901', 5, '2026-12-14', '21:00:00'),
(6, 'Reem Al-Subaie', '0596789012', 4, '2026-12-14', '18:30:00'),
(7, 'Faisal Al-Shehri', '0507890123', 6, '2026-12-15', '19:30:00'),
(8, 'Lama Al-Ghamdi', '0558901234', 9, '2026-12-15', '16:00:00'),
(9, 'Omar Al-Malki', '0549012345', 1, '2026-12-16', '20:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `courts`
--

CREATE TABLE `courts` (
  `court_id` int(11) NOT NULL,
  `court_name` varchar(100) NOT NULL,
  `court_type` varchar(100) NOT NULL,
  `price_per_hour` decimal(10,2) NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courts`
--

INSERT INTO `courts` (`court_id`, `court_name`, `court_type`, `price_per_hour`, `status`) VALUES
(1, 'Elite Court', 'Artificial Grass - 5-a-side', 40.00, 'Available'),
(2, 'Champions Court', 'Natural Grass - 7-a-side', 65.00, 'Available'),
(3, 'Padel Arena 1', 'Padel Turf - Doubles', 30.00, 'Available'),
(4, 'Padel Arena 2', 'Padel Turf - Doubles', 30.00, 'Reserved'),
(5, 'Victory Stadium', 'Natural Grass - 11-a-side', 120.00, 'Available'),
(6, 'Indoor Futsal Hall', 'Wooden Floor - 5-a-side', 50.00, 'Available'),
(7, 'Tennis Court A', 'Hard Court - Singles', 25.00, 'Available'),
(8, 'Tennis Court B', 'Clay Court - Doubles', 35.00, 'Maintenance'),
(9, 'Basketball Court 1', 'Acrylic Surface - Full Court', 45.00, 'Available'),
(10, 'Volleyball Sand Pit', 'Outdoor Sand - 6-a-side', 28.00, 'Available'),
(11, 'Padel', 'tuu', 0.08, 'Available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `court_id` (`court_id`);

--
-- Indexes for table `courts`
--
ALTER TABLE `courts`
  ADD PRIMARY KEY (`court_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `courts`
--
ALTER TABLE `courts`
  MODIFY `court_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`court_id`) REFERENCES `courts` (`court_id`) ON DELETE CASCADE;
COMMIT;
