-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 13, 2026 at 12:35 AM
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
-- Database: `tour_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_tour`
--

CREATE TABLE `add_tour` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `currency` varchar(10) DEFAULT NULL,
  `tour_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_tour`
--

INSERT INTO `add_tour` (`id`, `name`, `country`, `city`, `duration`, `price`, `currency`, `tour_date`, `description`, `image`) VALUES
(24, 'BONJOR PARIS', 'France', 'Paris', '9 days', 20000.00, 'USD', '2026-05-25', 'Discover the charm of Paris with this unforgettable tour—explore iconic landmarks, enjoy world-class cuisine, and experience the city’s romantic atmosphere.', 'uploads/paris.jpg'),
(26, 'Hi LA', 'USA', 'Los Angeles', '9 days', 10000.00, 'USD', '2026-05-26', 'Explore the vibrant energy of Los Angeles—walk along sunny beaches, discover iconic Hollywood landmarks, and experience the city where dreams come to life.', 'uploads/deneme.jpg'),
(27, 'Rio De Janerio', 'Brazil', 'Rio', '6 days', 100000.00, 'USD', '2026-05-30', 'Feel the rhythm of Rio de Janeiro—relax on stunning beaches, take in breathtaking views, and experience the city’s vibrant culture and energy.', 'uploads/take it.jpg'),
(28, 'Ciao Rome', 'Italy', 'Rome', '6 days', 30000.00, 'USD', '2026-05-11', 'Experience the timeless beauty of Rome—walk through ancient history, admire iconic landmarks, and indulge in authentic Italian culture.', 'uploads/treptoweralex-italy-1005507_1920.jpg'),
(29, 'HEYO NEWYORK', 'USA', 'Newyork', '9 days', 100000.00, 'USD', '2026-05-07', 'Ready to take a bite out of the Big Apple? Start your NYC journey now with NexTrip!', 'uploads/newyourk.jpg'),
(30, 'HEYO MALDIVO', 'Maldives', 'Maldives', '6 days', 30000.00, 'USD', '2026-05-13', 'Your private paradise is waiting. Book your Maldives escape with NexTrip today!', 'uploads/maldivler.jpg'),
(31, 'HEYO TOKYO', 'Japan', 'Tokyo', '6 days', 20000.00, 'USD', '2026-06-08', 'Experience the perfect harmony of high-tech futurism and ancient temples. From the bustling streets of Shibuya to the serene gardens of the Imperial Palace, Tokyo is a city that never stops inspiring.', 'uploads/69fb5a4f9bf9e.jpg'),
(33, 'HELLO MIAMI', 'USA', 'Miami', '6 days', 40000.00, 'USD', '2026-06-16', 'Sun-drenched beaches, iconic Art Deco style, and a rhythm that never sleeps. From the crystal waters of South Beach to the colorful streets of Little Havana, Miami is more than a destination—it’s a vibe. Soak up the sun by day and dance under the neon lights by night', 'uploads/69fb61a3256b5.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `surname` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `surname`, `email`, `password`) VALUES
(18, 'Admin', 'Adminn', 'admin123@gmail.com', '$2y$10$wFocKBzLlG4wRq5DDO9dMOVRaXl6Og1Aqc3Idi.r3eM07CZGn/r1W');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `tour_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_tour`
--
ALTER TABLE `add_tour`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bookings_tour` (`tour_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_tour`
--
ALTER TABLE `add_tour`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_tour` FOREIGN KEY (`tour_id`) REFERENCES `add_tour` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
