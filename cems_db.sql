-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 16, 2026 at 04:34 PM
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
-- Database: `cems_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `organizer` varchar(255) NOT NULL,
  `type` varchar(50) NOT NULL,
  `venue` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `mode` varchar(50) NOT NULL,
  `registration_close_date` date NOT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `fee` varchar(50) NOT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `posters` text NOT NULL,
  `remarks` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `user_id`, `event_name`, `description`, `organizer`, `type`, `venue`, `date`, `time`, `mode`, `registration_close_date`, `max_participants`, `fee`, `contact_person`, `contact_no`, `posters`, `remarks`, `status`, `created_at`) VALUES
(2, 5, 'St.Roselle 2025 Alumni brunch', 'Calling out for all St.Roselle alumni for our annual brunch before the Charity Grand Ball 2026.', 'zuraidah', 'Festival', 'St.Maria garden near the St.Roselle Great Hall', '2026-05-21', '11:00:00', 'Physical', '2026-04-21', 1, '180', 'fiffy', '019 8216146', '[\"uploads\\/event_posters\\/1763742946_At Home Hustle.jpeg\"]', '', 'Approved', '2025-11-21 09:35:46'),
(3, 8, 'concert ', 'chase atlantic song\r\n', 'MYRA SHAZREENA', 'Festival', 'LA', '2026-03-28', '19:00:00', 'Physical', '2026-02-28', 0, '70', 'zurai', '011', '[\"uploads\\/event_posters\\/1763817650_banner.jpeg\"]', '', 'Approved', '2025-11-21 09:57:11'),
(4, 8, 'tea party', 'tea party for girls only', 'MYRA SHAZREENA', 'Festival', 'my house', '2026-03-28', '17:00:00', 'Physical', '2026-02-28', NULL, 'Free', 'zurai', '019', '[\"uploads\\/event_posters\\/1763744930_Aesthetic minimal cute pastel pink wallpaper illustration perfect for wallpaper backdrop postcard background banner _ Premium Vector.jpeg\"]', 'no boys allowed', 'Approved', '2025-11-21 10:08:50'),
(6, 5, 'Trip to St. Margaret High', 'We\'re looking for committee members for our annual workshop and trip to St.Margaret High ', 'zuraidah', 'Workshop', 'St.Margaret Great Hall', '2026-10-25', '18:00:00', 'Physical', '2026-09-25', 1, 'Free', 'zuraidah', '0108216146', '[\"uploads\\/event_posters\\/1763883864_pinkSchool.jpeg\"]', '', 'Approved', '2025-11-23 00:44:24');

-- --------------------------------------------------------

--
-- Table structure for table `event_participants`
--

CREATE TABLE `event_participants` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `registration_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_participants`
--

INSERT INTO `event_participants` (`id`, `event_id`, `user_id`, `registration_date`) VALUES
(10, 3, 5, '2025-11-23 12:25:35'),
(11, 2, 8, '2025-11-23 12:42:24'),
(12, 2, 11, '2026-01-10 01:58:50'),
(16, 4, 5, '2026-01-16 23:11:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Staff','Student','Public') NOT NULL,
  `phone` varchar(20) NOT NULL,
  `organization` varchar(255) NOT NULL,
  `recommended_events` text NOT NULL,
  `status` enum('active','suspended') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`, `phone`, `organization`, `recommended_events`, `status`, `created_at`, `profile_pic`) VALUES
(5, 'zuraidah', 'zu@zu.com', '$2y$10$0BypbwPA6vzOcXBPw3cCSe1pw0D0TT4uN6a8dKQ05PQE6VnI2mydS', 'Student', '0118216146', 'ums', 'workshop', 'active', '2025-11-10 08:46:06', 'uploads/profile_pics/1763732001_Her Campus E-Board 24-25 Sticker.jpeg'),
(6, 'Che Izyan Alisa', 'cheizyan@gmail.com', '$2y$10$J7JUJ0Ercgjc3KfD1K9K1ON9r/7xBdtcRozpiKD.2LxRbOgfuIrqO', 'Student', '0107157971', 'ums', 'competition', 'active', '2025-11-13 06:03:35', NULL),
(8, 'MYRA SHAZREENA', 'MYRASYAZRE_BB23@iluvums.edu.my', '$2y$10$7eEFh3k.CK9dQ652NxxcfuR0HD3guD5SWgunzZZirencXp7DLhKky', 'Student', '01151553147', 'ums', 'workshop, festival', 'active', '2025-11-20 11:51:57', 'uploads/profile_pics/1763640968_download (2).jfif'),
(9, 'LEYONA ETHELEA LEE LI FEI', 'leeethel08@gmail.com', '$2y$10$wKzyBbn9JU5ULc5..L/Kl.s/o5m2PNU2fL4t/y88nD3x.fNOmGs8.', 'Student', '0148235707', 'ums', 'seminar, sport', 'active', '2025-11-20 12:45:02', 'uploads/profile_pics/1763642735_strawberry.jpg'),
(11, 'Fiffy', 'Fiffy@gmail.com', '$2y$10$x9LwFMjy4osz/EGKZDFLAuRemw/RV60XkvwU7xVW2a9W88pXcMLBm', 'Admin', '01151513425', 'ums', 'seminar', 'active', '2026-01-09 17:58:01', NULL),
(12, 'Putri Batrisyia', 'Putri@gmail.com', '$2y$10$XA2pNPaeqQHDEecGglYS8OQHlqiuLQjtFyQ2NwSexWFzRxBQepVbS', 'Student', '0117689023', 'ums', 'competition, sport', 'active', '2026-01-16 14:38:23', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `event_participants`
--
ALTER TABLE `event_participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `event_participants`
--
ALTER TABLE `event_participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `event_participants`
--
ALTER TABLE `event_participants`
  ADD CONSTRAINT `event_participants_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_participants_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
