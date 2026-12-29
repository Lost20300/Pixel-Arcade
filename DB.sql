-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 16, 2026 at 06:39 AM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 8.4.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kjdigita_CS215 A4`
--

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `game_id` int(11) NOT NULL,
  `game_name` varchar(100) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`game_id`, `game_name`, `genre`, `created_at`) VALUES
(1, 'Pong', 'Arcade', '2026-03-16 05:37:29'),
(2, 'Tetris', 'Puzzle', '2026-03-16 05:37:29'),
(3, 'Snake', 'Arcade', '2026-03-16 05:37:29'),
(4, 'Breakout', 'Arcade', '2026-03-16 05:37:29'),
(5, 'Pac-Man', 'Arcade', '2026-03-16 05:37:29'),
(6, 'Asteroids', 'Shooter', '2026-03-16 05:37:29');

-- --------------------------------------------------------

--
-- Table structure for table `game_history`
--

CREATE TABLE `game_history` (
  `history_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `opponent_id` int(11) DEFAULT NULL,
  `outcome` enum('win','loss','tie') NOT NULL,
  `played_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci; 

--
-- Dumping data for table `game_history`
--

INSERT INTO `game_history` (`history_id`, `game_id`, `player_id`, `opponent_id`, `outcome`, `played_at`) VALUES
(1, 1, 1, 2, 'win', '2026-01-14 20:00:00'),
(2, 2, 1, 3, 'loss', '2026-01-13 20:00:00'),
(3, 3, 1, 4, 'win', '2026-01-12 20:00:00'),
(4, 4, 1, 5, 'loss', '2026-01-11 20:00:00'),
(5, 5, 1, 6, 'win', '2026-01-10 20:00:00'),
(6, 6, 1, 7, 'tie', '2026-01-09 20:00:00'),
(7, 1, 1, 8, 'win', '2026-01-08 20:00:00'),
(8, 2, 1, 9, 'loss', '2026-01-07 20:00:00'),
(9, 3, 1, 10, 'win', '2026-01-06 20:00:00'),
(10, 4, 1, 11, 'loss', '2026-01-05 20:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nickname` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('active','banned','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `nickname`, `password_hash`, `date_of_birth`, `photo`, `status`, `created_at`) VALUES
(1, 'player@example.com', 'Player1', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(2, 'chris@example.com', 'Chris', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(3, 'dana@example.com', 'Dana', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(4, 'elliot@example.com', 'Elliot', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(5, 'sam@example.com', 'Sam', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(6, 'jordan@example.com', 'Jordan', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(7, 'taylor@example.com', 'Taylor', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(8, 'riley@example.com', 'Riley', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(9, 'casey@example.com', 'Casey', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(10, 'drew@example.com', 'Drew', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29'),
(11, 'morgan@example.com', 'Morgan', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', NULL, NULL, 'active', '2026-03-16 05:37:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`game_id`),
  ADD UNIQUE KEY `uq_game_name` (`game_name`);

--
-- Indexes for table `game_history`
--
ALTER TABLE `game_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `fk_gh_game` (`game_id`),
  ADD KEY `fk_gh_player` (`player_id`),
  ADD KEY `fk_gh_opponent` (`opponent_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_email` (`email`),
  ADD UNIQUE KEY `uq_nickname` (`nickname`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `game_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `game_history`
--
ALTER TABLE `game_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `game_history`
--
ALTER TABLE `game_history`
  ADD CONSTRAINT `fk_gh_game` FOREIGN KEY (`game_id`) REFERENCES `games` (`game_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_gh_opponent` FOREIGN KEY (`opponent_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_gh_player` FOREIGN KEY (`player_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
