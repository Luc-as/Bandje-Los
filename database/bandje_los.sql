-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 03:50 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bandje_los`
--

-- --------------------------------------------------------

--
-- Table structure for table `gebruikers`
--

CREATE TABLE `gebruikers` (
  `id` int(11) NOT NULL,
  `naam` varchar(100) NOT NULL,
  `gebruikersnaam` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('monteur','coordinator') NOT NULL DEFAULT 'monteur',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gebruikers`
--

INSERT INTO `gebruikers` (`id`, `naam`, `gebruikersnaam`, `email`, `password`, `role`, `created_at`) VALUES
(4, 'lucas2', 'lucas123', 'lucasjustus1@gmail.com', '$2y$10$dOf5zLOHxjQnHjgdxpRZTuoNHjTzuyCRTl7iqoRt7gIehVqao.68a', 'monteur', '2026-10-22 11:44:15'),
(6, 'lucasadmin', 'lucasadmin', 'lucasjustus2@gmail.com', '$2y$10$OwkZ142lxmX3WLvu0pC..O6VvEqK0GQqtmzzcqdSn0EaDN45YHATK', 'coordinator', '2026-10-22 15:45:41'),
(7, 'lucastest', 'lucastest', 'lucasjustus3@gmail.com', '$2y$10$HpK3rj1OmyP2D0nUPO/do.P0Daie8vlTinD.ZXhVf.npThsC1YJOm', 'monteur', '2026-10-26 12:35:46'),
(8, 'lucas de vierde', 'monteur_lucas', 'lucas@test.nl', '$2y$10$XDiePyijGKnGifTADYzhPee4mdlwskd5v2xpzqrVwc9PK8I5Mu3xW', 'monteur', '2026-10-29 12:41:53'),
(9, 'lucasadmin2', 'lucasadmin2', 'lucasjustus4@gmail.com', '$2y$10$oekvcTGGSbA/2KW612WoWuGQ8dI9yxJbZWmbpA7ZzyAkH.2MyojgO', 'coordinator', '2026-12-10 12:55:39'),
(10, 'lucasadmin3', 'lucasadmintest', 'lucasadmintest@gmail.com', '$2y$10$JrZ/05YApCX.0k.q4tEGees4FpZMv16lwOCaMbw8pKhnWFdxfYlVC', 'coordinator', '2026-12-10 14:05:30');

-- --------------------------------------------------------

--
-- Table structure for table `reparaties`
--

CREATE TABLE `reparaties` (
  `id` int(11) NOT NULL,
  `adres` varchar(255) NOT NULL,
  `wijk` varchar(100) NOT NULL,
  `beschrijving_reparatie` text NOT NULL,
  `bewoner_notities` text DEFAULT NULL,
  `status` enum('In Werkplaats','Onderweg','Gerepareerd') NOT NULL DEFAULT 'In Werkplaats',
  `monteur_id` int(11) DEFAULT NULL,
  `reparatie_datum` date NOT NULL,
  `aangemaakt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reparaties`
--

INSERT INTO `reparaties` (`id`, `adres`, `wijk`, `beschrijving_reparatie`, `bewoner_notities`, `status`, `monteur_id`, `reparatie_datum`, `aangemaakt`) VALUES
(7, 'kerkstraat 12', 'centrum', 'band los', '', 'In Werkplaats', 7, '2026-10-29', '2026-10-29 12:23:46'),
(8, 'molenlaan 5', 'noord', 'band los', '', 'Onderweg', 7, '2026-10-29', '2026-10-29 12:24:09'),
(9, 'dorpsplein 3', 'centrum', 'band los', '', 'In Werkplaats', 4, '2026-10-29', '2026-10-29 12:24:34'),
(10, 'beukenweg 8', 'zuid', 'band los', '', 'Gerepareerd', 7, '2026-10-28', '2026-10-29 12:25:00'),
(11, 'lindenstraat 21', 'noord', 'band los', '', 'In Werkplaats', NULL, '2026-10-29', '2026-10-29 12:25:31'),
(12, 'havenkade 2', 'zuid', 'band los', '', 'Gerepareerd', 4, '2026-10-29', '2026-10-29 12:27:12'),
(15, 'sdds', '123', 'nee', '', 'In Werkplaats', 7, '2026-12-10', '2026-12-10 14:35:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gebruikers`
--
ALTER TABLE `gebruikers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gebruikersnaam` (`gebruikersnaam`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `reparaties`
--
ALTER TABLE `reparaties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `monteur_id` (`monteur_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gebruikers`
--
ALTER TABLE `gebruikers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `reparaties`
--
ALTER TABLE `reparaties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reparaties`
--
ALTER TABLE `reparaties`
  ADD CONSTRAINT `reparaties_ibfk_1` FOREIGN KEY (`monteur_id`) REFERENCES `gebruikers` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
