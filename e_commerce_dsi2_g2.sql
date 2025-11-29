-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 24, 2025 at 01:04 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `e_commerce_dsi2_g2`
--

-- --------------------------------------------------------

--
-- Table structure for table `produit`
--

CREATE TABLE `produit` (
  `id` int NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `prix` float NOT NULL,
  `quantite` int NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `promo` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `produit`
--

INSERT INTO `produit` (`id`, `libelle`, `prix`, `quantite`, `image`, `description`, `promo`) VALUES
(1, 'Produit Alpha', 19.99, 10, 'https://picsum.photos/seed/alpha/200/300', 'Description du produit Alpha.', 0),
(2, 'Produit Bravo', 29.99, 5, 'https://picsum.photos/seed/bravo/200/300', 'Description du produit Bravo.', 1),
(3, 'Produit Charlie', 15.5, 20, 'https://picsum.photos/seed/charlie/200/300', 'Description du produit Charlie.', 0),
(4, 'Produit Delta', 45, 8, 'https://picsum.photos/seed/delta/200/300', 'Description du produit Delta.', 1),
(5, 'Produit Echo', 12.75, 15, 'https://picsum.photos/seed/echo/200/300', 'Description du produit Echo.', 0),
(6, 'Produit Foxtrot', 99.99, 3, 'https://picsum.photos/seed/foxtrot/200/300', 'Description du produit Foxtrot.', 1),
(7, 'Produit Golf', 5.99, 50, 'https://picsum.photos/seed/golf/200/300', 'Description du produit Golf.', 0),
(8, 'Produit Hotel', 23.45, 12, 'https://picsum.photos/seed/hotel/200/300', 'Description du produit Hotel.', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produit`
--
ALTER TABLE `produit`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
