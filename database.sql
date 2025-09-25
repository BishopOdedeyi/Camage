-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2025 at 08:05 PM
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
-- Database: `day1`
--

-- --------------------------------------------------------

--
-- Table structure for table `color_harmonies`
--

CREATE TABLE `color_harmonies` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('monochromatic','analogous','complementary','split-complementary','triadic','tetradic') NOT NULL,
  `colors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`colors`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `color_harmonies`
--

INSERT INTO `color_harmonies` (`id`, `name`, `type`, `colors`) VALUES
(1, 'Blue Monochrome', 'monochromatic', '[\"#0d47a1\",\"#1565c0\",\"#1976d2\",\"#1e88e5\",\"#2196f3\"]'),
(2, 'Green Monochrome', 'monochromatic', '[\"#2e7d32\",\"#388e3c\",\"#43a047\",\"#4caf50\",\"#66bb6a\"]'),
(3, 'Warm Analogous', 'analogous', '[\"#ff8a65\",\"#ff7043\",\"#ff5722\",\"#f4511e\",\"#e64a19\"]'),
(4, 'Purple Analogous', 'analogous', '[\"#8e24aa\",\"#9c27b0\",\"#ab47bc\",\"#ba68c8\",\"#ce93d8\"]'),
(5, 'Blue-Orange Complementary', 'complementary', '[\"#2196f3\",\"#ff9800\"]'),
(6, 'Green-Red Complementary', 'complementary', '[\"#4caf50\",\"#f44336\"]'),
(7, 'Pink-Cyan-Yellow Split', 'split-complementary', '[\"#e91e63\",\"#00bcd4\",\"#ffeb3b\"]'),
(8, 'Blue-Orange-Lime Split', 'split-complementary', '[\"#3f51b5\",\"#ff5722\",\"#cddc39\"]'),
(9, 'Primary Triadic', 'triadic', '[\"#f44336\",\"#2196f3\",\"#4caf50\"]'),
(10, 'Sunset Triadic', 'triadic', '[\"#ff5722\",\"#4caf50\",\"#ffc107\"]'),
(11, 'Vibrant Tetradic', 'tetradic', '[\"#e91e63\",\"#00bcd4\",\"#4caf50\",\"#ffeb3b\"]'),
(12, 'Royal Tetradic', 'tetradic', '[\"#9c27b0\",\"#ff9800\",\"#3f51b5\",\"#8bc34a\"]'),
(13, 'Extracted Portrait Harmony', 'monochromatic', '[\"#d39681\",\"#fffcf3\",\"#fefbf2\",\"#fcf9f0\",\"#c68a6e\",\"#d29580\",\"#fdfaf1\",\"#c48b70\"]');

-- --------------------------------------------------------

--
-- Table structure for table `harmony_colors`
--

CREATE TABLE `harmony_colors` (
  `id` int(11) NOT NULL,
  `harmony_id` int(11) NOT NULL,
  `color_hex` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `palettes`
--

CREATE TABLE `palettes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `palettes`
--

INSERT INTO `palettes` (`id`, `name`, `description`) VALUES
(1, 'Material Blue', 'Cool blue theme'),
(2, 'Earth Tones', 'Brown and green harmony'),
(5, 'Auto Palette', 'Auto-extracted and role-assigned'),
(6, 'new', 'Kinda new'),
(7, 'Auto Palette', 'Auto-extracted and role-assigned'),
(1089, 'Auto Palette', 'Auto-extracted and role-assigned');

-- --------------------------------------------------------

--
-- Table structure for table `palette_colors`
--

CREATE TABLE `palette_colors` (
  `id` int(11) NOT NULL,
  `palette_id` int(11) DEFAULT NULL,
  `role` enum('primary','secondary','background','text','accent','neutral') NOT NULL,
  `color_hex` char(7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `palette_colors`
--

INSERT INTO `palette_colors` (`id`, `palette_id`, `role`, `color_hex`) VALUES
(1, 1, 'primary', '#2196F3'),
(2, 1, 'secondary', '#1976D2'),
(3, 1, 'background', '#F5F5F5'),
(4, 1, 'text', '#212121'),
(5, 1, 'accent', '#FFC107'),
(6, 2, 'primary', '#8B4513'),
(7, 2, 'secondary', '#556B2F'),
(8, 2, 'background', '#FDF5E6'),
(9, 2, 'text', '#333333'),
(10, 2, 'accent', '#D2B48C'),
(11, 1089, 'background', '#F2F3EE'),
(12, 1089, 'text', '#1F1F24'),
(13, 1089, 'primary', '#9F6858'),
(14, 1089, 'secondary', '#D1947A'),
(15, 1089, 'accent', '#F2F3EE');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `project_title` varchar(255) DEFAULT NULL,
  `project_description` text DEFAULT NULL,
  `project_image` varchar(255) DEFAULT NULL,
  `project_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`id`, `user_id`, `project_title`, `project_description`, `project_image`, `project_link`) VALUES
(1, 1, 'Project One', 'This is a placeholder description.', 'uploads/1758768865_placeholder.png', 'https://example.com/project1'),
(2, 1, 'Project Two', 'Another project placeholder.', 'uploads/placeholder.png', 'https://example.com/project2');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `site_title` varchar(255) DEFAULT 'My Portfolio',
  `hero_banner` varchar(255) DEFAULT 'uploads/banner.png',
  `about_me` text DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `site_description` varchar(255) DEFAULT 'My dynamic portfolio website',
  `hero_title` varchar(255) DEFAULT 'Welcome to My Portfolio',
  `hero_subtitle` varchar(255) DEFAULT 'This is a placeholder subtitle.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `user_id`, `site_title`, `hero_banner`, `about_me`, `contact_email`, `contact_phone`, `site_description`, `hero_title`, `hero_subtitle`) VALUES
(1, 1, 'Bishop Portfolio', 'uploads/banner.jpg', 'This is my placeholder about me text.', 'me@example.com', '+123456789', 'My dynamic portfolio website', 'Welcome to My Portfolio', 'This is a placeholder subtitle.');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `skill_name` varchar(100) DEFAULT NULL,
  `proficiency` int(11) DEFAULT NULL CHECK (`proficiency` between 0 and 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `user_id`, `skill_name`, `proficiency`) VALUES
(1, 1, 'HTML', 90),
(2, 1, 'CSS', 85),
(3, 1, 'JavaScript', 80),
(4, 1, 'PHP', 75),
(5, 1, 'MySQL', 70);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `email`) VALUES
(1, 'admin', '$2a$12$JA52c7Caozkya/3mFX.ABeVFruOnmCUJtQuJuatYXAN0dJMQ7fUz6', 'admin@example.com');

-- --------------------------------------------------------

--
-- Table structure for table `user_palette`
--

CREATE TABLE `user_palette` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `palette_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_palette`
--

INSERT INTO `user_palette` (`id`, `user_id`, `palette_id`) VALUES
(4, 1, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `color_harmonies`
--
ALTER TABLE `color_harmonies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `harmony_colors`
--
ALTER TABLE `harmony_colors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `harmony_id` (`harmony_id`);

--
-- Indexes for table `palettes`
--
ALTER TABLE `palettes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `palette_colors`
--
ALTER TABLE `palette_colors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `palette_id` (`palette_id`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_palette`
--
ALTER TABLE `user_palette`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `palette_id` (`palette_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `color_harmonies`
--
ALTER TABLE `color_harmonies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `harmony_colors`
--
ALTER TABLE `harmony_colors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `palettes`
--
ALTER TABLE `palettes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1090;

--
-- AUTO_INCREMENT for table `palette_colors`
--
ALTER TABLE `palette_colors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_palette`
--
ALTER TABLE `user_palette`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `harmony_colors`
--
ALTER TABLE `harmony_colors`
  ADD CONSTRAINT `harmony_colors_ibfk_1` FOREIGN KEY (`harmony_id`) REFERENCES `color_harmonies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `palette_colors`
--
ALTER TABLE `palette_colors`
  ADD CONSTRAINT `palette_colors_ibfk_1` FOREIGN KEY (`palette_id`) REFERENCES `palettes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD CONSTRAINT `portfolio_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `settings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `skills_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_palette`
--
ALTER TABLE `user_palette`
  ADD CONSTRAINT `user_palette_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_palette_ibfk_2` FOREIGN KEY (`palette_id`) REFERENCES `palettes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
