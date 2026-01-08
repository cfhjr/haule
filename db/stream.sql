-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2026 at 07:47 PM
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
-- Database: `stream`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user','viewer') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(2, 'haulec', 'haulechristoms6@gmail.com', '$2y$10$ANZOVQPBrqdGksdezSn3/eb4TMpOcEpvM/JECXf8Ecojo8Em4pqtG', 'admin'),
(3, 'julius', 'julius@gmail.com', '$2y$10$bhgqtRYX2.y7YLA6kceBqO1U8XrOIkxADyS6CsphSTq6Ze8p.C.M.', 'user'),
(4, 'julius', 'julius1@gmail.com', '$2y$10$yUiuKHchaaoGH7wIQ3qKKudcNQ5YUAWCvmvnO0NT7kGLR8z8ToUU.', 'user'),
(8, 'julius', 'julius2@gmail.com', '$2y$10$/4NKs8pzyGURbv3Ldwdqsu0fTXuTT93xtkl5cVT3zRXZRrnJcwdJu', 'admin'),
(11, 'Emm', 'gikaro@gmail.com', '$2y$10$2ubfNtG.2qAO9KIKQhwVqumACYg5hZhTlA8uyRyLWizrxF/9S7rZ2', 'viewer'),
(12, 'John kyaka', 'haulechristoms6@gmail.com', '$2y$10$f.vZ0yJD..IWMslNRC/b8uA114nCjcYaVzL7WBSN1K7f6VSQLlRWS', 'user'),
(14, 'Anuari yahya', 'Anouryahya26@gmail.com', '$2y$10$aFJWavvyOBDgZDXqsgHa/OnluuXtydZi7QEdecE2qEiYugZoFrLYi', 'viewer'),
(15, 'Christmas', 'christomshaule5@gmail.com', '$2y$10$f3ktSl9r6IepM6nx6ffsRuiVj4VVbI4/gyRslFlIH/8Pka.e761Em', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','denied') DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `approved_by` int(11) DEFAULT NULL,
  `denied_by` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `description`, `file_url`, `status`, `uploaded_by`, `created_at`, `approved_by`, `denied_by`, `user_id`) VALUES
(84, 'jegfuiawe', 'diutgeitqytf', 'haule/uploads/videos/695c04e9b7884.mp4', 'approved', 11, '2026-01-05 18:37:29', NULL, NULL, 0),
(85, 'Hale', 'Hale', 'haule/uploads/videos/695e81371af9e.mp4', 'approved', 4, '2026-01-07 15:52:23', NULL, NULL, 0),
(86, 'Hale', 'Hale', 'haule/uploads/videos/695e81429d3d0.mp4', 'approved', 4, '2026-01-07 15:52:34', NULL, NULL, 0),
(87, 'HAULE', 'Kisoda', 'haule/uploads/videos/695e816c8380f.mp4', 'approved', 4, '2026-01-07 17:45:50', 2, NULL, 0),
(88, 'Yale', 'Kule', 'haule/uploads/videos/695e822bc646f.mp4', 'approved', 4, '2026-01-07 17:45:51', 2, NULL, 0),
(89, 'Yale', 'Kule', 'haule/uploads/videos/695e82917c508.mp4', 'approved', 4, '2026-01-07 17:45:52', 2, NULL, 0),
(90, 'HAULE', 'Kisoda', 'haule/uploads/videos/695e82d24e9e1.mp4', 'approved', 4, '2026-01-07 17:45:53', 2, NULL, 0),
(91, 'kisoda', 'kizibo', 'haule/uploads/videos/695e96bfa6620.mp4', 'approved', 4, '2026-01-07 17:45:47', 2, NULL, 0),
(92, 'gdhwgdyu', 'vhjgjgchugw', 'haule/uploads/videos/695e97d83815e.mp4', 'approved', 2, '2026-01-07 17:28:56', NULL, NULL, 0),
(93, 'jkfagwd', 'hcgauye', 'haule/uploads/videos/695e9a3e287f6.mp4', 'denied', 2, '2026-01-07 18:11:34', NULL, 2, 0),
(94, 'Erty', 'Etyui', 'haule/uploads/videos/695ea91f0705a.mp4', 'approved', 15, '2026-01-07 18:42:39', NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_videos_approved_by` (`approved_by`),
  ADD KEY `fk_videos_denied_by` (`denied_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `videos`
--
ALTER TABLE `videos`
  ADD CONSTRAINT `fk_videos_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_videos_denied_by` FOREIGN KEY (`denied_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
