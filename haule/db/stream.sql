-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2026 at 03:43 PM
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
(2, 'haulec', 'haulechristoms6@gmail.com', '$2y$10$mWD1OAiqw3/wT/PZvTwt..7Bp.b/iB4JKTOJb4s13DBsegyE85MCy', 'admin'),
(3, 'julius', 'julius@gmail.com', '$2y$10$bhgqtRYX2.y7YLA6kceBqO1U8XrOIkxADyS6CsphSTq6Ze8p.C.M.', 'user'),
(4, 'julius', 'julius1@gmail.com', '$2y$10$MRRUGhDkMuSHzmSc9jU/GuA3ZvK0acV4hmR8pkNdOam6fJ8stvbr2', 'user'),
(8, 'julius', 'julius2@gmail.com', '$2y$10$/4NKs8pzyGURbv3Ldwdqsu0fTXuTT93xtkl5cVT3zRXZRrnJcwdJu', 'admin'),
(11, 'Emm', 'gikaro@gmail.com', '$2y$10$2ubfNtG.2qAO9KIKQhwVqumACYg5hZhTlA8uyRyLWizrxF/9S7rZ2', 'viewer'),
(12, 'John kyaka', 'haulechristoms6@gmail.com', '$2y$10$f.vZ0yJD..IWMslNRC/b8uA114nCjcYaVzL7WBSN1K7f6VSQLlRWS', 'user');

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
(63, 'mfao', 'mhjjj', '/stream/uploads/videos/6956ceeb4f751.mp4', 'denied', 4, '2026-01-02 23:43:16', NULL, NULL, 2),
(64, 'Mswti', '1234', '/stream/uploads/videos/69579d6575f23.mp4', 'approved', 4, '2026-01-02 23:43:16', NULL, NULL, 2),
(65, 'It work ', 'View now', '/stream/uploads/videos/6957a107a9e45.mp4', 'approved', 12, '2026-01-02 23:43:16', NULL, NULL, 2),
(67, 'Java', 'Learn java in 2m', '/stream/uploads/videos/6957adcc0e09e.mp4', 'approved', 12, '2026-01-02 23:43:16', NULL, NULL, 2),
(68, 'Tan ', 'Tunajaribu', '/stream/uploads/videos/6957bae446683.mp4', 'approved', 4, '2026-01-02 23:43:16', 8, NULL, 2),
(70, 'Never', 'No one knows ', '/stream/uploads/videos/6957bc48a1d69.mp4', 'approved', 4, '2026-01-02 23:43:16', 2, NULL, 2),
(72, 'seen if', 'let see it', '/stream/uploads/videos/6958418ed8442.mp4', 'approved', 12, '2026-01-04 11:04:19', 2, NULL, 2),
(73, 'appr', 'pro max', '/stream/uploads/videos/6958470617b25.mp4', 'approved', 4, '2026-01-04 11:04:17', 2, NULL, 2),
(74, 'asant', 'zombii', '/stream/uploads/videos/69584b68506c0.mp4', 'approved', 12, '2026-01-03 02:23:50', 2, NULL, 2),
(75, 'now now', 'test if it work', '/stream/uploads/videos/695852ff3a2fd.mp4', 'approved', 4, '2026-01-04 11:04:15', 2, NULL, 2),
(76, '1234', 'kimataifa', '/stream/uploads/videos/695858e81cb87.mp4', 'approved', 12, '2026-01-03 09:06:35', 8, NULL, 0),
(77, '09876', '12345', '/stream/uploads/videos/69585c0fa0ff1.mp4', 'approved', 12, '2026-01-03 00:04:17', 8, NULL, 0),
(78, 'tunajarib tena ', 'age is number', '/stream/uploads/videos/695869c12229e.mp4', 'approved', 4, '2026-01-03 01:02:27', 2, NULL, 0);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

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
