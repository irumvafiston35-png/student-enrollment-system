-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 25, 2025 at 07:22 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `student_enrollment_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `registration_date` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `full_name`, `email`, `phone`, `gender`, `course`, `registration_date`) VALUES
(1, 'Mugisha Ntwali', 'mugisha.ntwali@example.com', '123-456-7890', 'Male', 'Computer Science', '2025-10-25 00:23:48'),
(2, 'Keza Umutesi', 'keza.umutesi@example.com', '123-456-7891', 'Female', 'Business Administration', '2025-10-25 00:23:48'),
(3, 'Habimana Eric', 'habimana.e@example.com', '123-456-7892', 'Male', 'Electrical Engineering', '2025-10-25 00:23:48'),
(4, 'Ingabire Shema', 'ingabire.s@example.com', '123-456-7893', 'Female', 'Computer Science', '2025-10-25 00:23:48'),
(5, 'Emmanuel Mugisha', 'emmanuel.m@example.com', '123-456-7894', 'Male', 'Business Administration', '2025-10-25 00:23:48'),
(6, 'Uwase Cyuzuzo', 'uwase.c@example.com', '123-456-7895', 'Female', 'Electrical Engineering', '2025-10-25 00:23:48'),
(7, 'Ishimwe David', 'ishimwe.d@example.com', '123-456-7896', 'Male', 'Computer Science', '2025-10-25 00:23:48'),
(8, 'Mukundwa Peace', 'mukundwa.p@example.com', '123-456-7897', 'Female', 'Data Science', '2025-10-25 00:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','viewer') DEFAULT 'viewer',
  `full_name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `last_login` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`, `full_name`, `created_at`, `last_login`, `is_active`) VALUES
(1, 'admin', 'admin@school.edu', '$2y$10$n7/Jc2XfE8Q5L6B3v8Wd4u0Q4e.qN6YlG5a8GjG1P9R4Jk.tN1C6', 'admin', 'Mugisha Ntwali', '2025-10-25 00:23:48', NULL, 1),
(2, 'viewer', 'viewer@school.edu', '$2y$10$n7/Jc2XfE8Q5L6B3v8Wd4u0Q4e.qN6YlG5a8GjG1P9R4Jk.tN1C6', 'viewer', 'Keza Umutesi', '2025-10-25 00:23:48', NULL, 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
