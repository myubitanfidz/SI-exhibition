-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 25, 2024 at 02:15 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `exhibition`
--

-- --------------------------------------------------------

--
-- Table structure for table `merchant`
--

CREATE TABLE `merchant` (
  `produk_id` int(11) NOT NULL,
  `kategori` varchar(20) NOT NULL,
  `gambar_produk` varchar(100) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `merchant`
--

INSERT INTO `merchant` (`produk_id`, `kategori`, `gambar_produk`, `nama_produk`, `price`) VALUES
(4, 'T-shirt', '1731751487_Tshirt01.jpg', 'T-shirt World is a big game', 129000),
(5, 'T-shirt', '1731751523_Tshirt03.jpg', 'T-shirt Boikot', 129000),
(6, 'T-shirt', '1731762716_Tshirt04.png', 'T-shirt Fight for palestine', 129000),
(7, 'T-shirt', '1731762734_Tshirt05.jpg', 'T-shirt Setiap pilihan ada konsekuensi', 129000),
(8, 'T-shirt', 'T-shirt06.jpg', 'T-shirt Prinsip keseimbangan', 129000),
(9, 'T-shirt', '1731762806_Tshirt07.jpg', 'T-shirt Destroy the zionis ', 129000),
(10, 'T-shirt', 'T-shirt08.jpg', 'T-shirt Al-Aqsa', 129000),
(12, 'T-shirt', '1731763149_Tshirt02.jpg', 'T-shirt Setiap pilihan ada konsekuensinya ', 129000),
(13, 'T-shirt', 'T-shirtfreepalestine.jpg', 'T-shirt Free palestine', 129000),
(15, 'T-shirt', '1731827215_Tshirt12.jpg', 'T-shirt Restore', 129000),
(17, 'Tote Bag', 'Totebag01.jpg', 'Totebag Sekolah Impian', 78000),
(18, 'Tote Bag', 'Totebag02.jpg', 'Totebag Free Palestine', 78000),
(19, 'Tote Bag', 'Totebag03.jpg', 'Totebag Tiga Alat Belajar', 78000),
(21, 'Tote Bag', 'Totebag05.jpg', 'Totebag From The River To The Sea', 78000),
(22, 'Tote Bag', 'Totebag07.jpg', 'Totebag We Stand With Palestine', 78000),
(23, 'Tote Bag', 'Totebag09.jpg', 'Totebag Save Palestine', 78000),
(24, 'Tote Bag', 'Totebag10.jpg', 'Totebag Palestine', 78000),
(25, 'Tote Bag', 'Totebag06.jpg', 'Totebag Setiap Pilihan Ada Konsekuensinya', 78000),
(26, 'Tote Bag', 'Totebag11.jpg', 'Totebag Sekolah Impian 2', 78000),
(27, 'Tote Bag', 'Totebag12.jpg', 'Totebag NomoPhobia', 78000),
(28, 'Tote Bag', 'Totebag13.jpg', 'Totebag Leader Mentality', 78000),
(29, 'Tote Bag', 'Totebag14.jpg', 'Totebag Palestine Mentality', 78000),
(34, 'mug', 'Mug1.jpg', 'Mug Palestine Mentality', 55000),
(35, 'mug', 'Mug2.jpg', 'Mug This is not a Watermelon', 55000),
(36, 'mug', 'Mug4.jpg', 'Mug Bahagia Menjadi Hamba Allah', 55000),
(37, 'mug', 'Mug3.png', 'Mug SI Exhibition', 55000),
(40, 'mug', 'Mug5.png', 'Mug Pantang Menyerah', 55000),
(43, 'mug', 'MugPetaPalestina.jpg', 'Mug Peta Palestina', 55000),
(44, 'Keychain', 'Keychain1.png', 'Keychain Palestina', 15000),
(47, 'Keychain', 'Keychain4.png', 'Keychain Palestina 2', 15000),
(49, 'Keychain', 'Keychain6.png', 'Keychain Palestine life', 15000),
(50, 'Keychain', 'pinp.png', 'Keychain Palestina 3', 15000),
(51, 'Keychain', 'Keychain8.png', 'Keychain Care About Palestine', 15000),
(53, 'Tote Bag', 'Totebag8.png', 'Totebag Love Palestine', 78000),
(54, 'T-shirt', 'T-shirt14.png', 'T-shirt  we stand with palestine', 129000),
(59, 'Hat', 'hat1.png', 'Hat Dare To Dream & Realize', 80000),
(60, 'Hat', 'hat2.png', 'Hat Call To Action', 80000),
(61, 'Hat', 'hat3.png', 'Hat World is a Big Game', 80000),
(62, 'Tumbler', 'ig.png', 'Tumbler Free Palestine', 80000),
(63, 'Tumbler', 'njs.png', 'Tumbler NJS Niat, Jihad , Sabar', 80000),
(65, 'Tumbler', 'and.png', 'Tumbler And your lord never forgets', 80000),
(67, 'Notebook', 'NotebookFromRiver.png', 'Notebook From The River To The Sea', 78000),
(68, 'Notebook', 'NotebookSemuaitubaik.png', 'Notebook Semua itu baik dan menjadi alat belajar', 78000),
(69, 'Notebook', 'NotebookProudTobe.png', 'Notebook Proud to be in the right side of history', 90000),
(71, 'Notebook', 'Notebookworld.png', 'Notebook World is a Big Game', 90000),
(72, 'Notebook', 'NotebookSavepalestine.png', 'Notebook Save Palestine Save Humanity', 90000),
(73, 'Notebook', 'Notebook1967.png', 'Notebook 1967 : Where is the peace?', 90000),
(74, 'Notebook', 'NoteBookMasjid.png', 'Notebook Palestine', 90000),
(75, 'Stiker', 'StikerItstimeto.png', 'Stiker Its Time To', 15000),
(76, 'Pin', 'pinsi.png', 'Pin Sekolah Impian', 10000),
(77, 'Pin', 'pinri.png', 'Pin From River To The Sea', 10000),
(78, 'Pin', 'pinse.png', 'Pin Refreshing Justice For Palestine', 10000),
(79, 'Pin', 'pinha.png', 'Pin Palestine', 10000),
(81, 'Pin', 'pino.png', 'Pin One Land, One People, One Voice', 10000),
(84, 'mug', 'ppal.png', 'Mug Palestine', 8800),
(85, 'mug', 'stop.png', 'Mug Stop Gaza Genocide', 55000),
(86, 'mug', 'pales.png', 'Mug Palestine 2', 55000),
(87, 'mug', 'game.png', 'Mug Dunia Adalah Game Yang besar', 55000),
(88, 'mug', 'pal.png', 'Mug Palestine 3', 55000),
(89, 'mug', 'sesi.png', 'Mug Sekolah Impian 3', 55000),
(90, 'mug', 'Mug17.png', 'Mug Free Palestine', 55000),
(91, 'Tote Bag', '3b.png', 'Totebag 3B', 78000),
(92, 'Tote Bag', 'gamme.png', 'Totebag Dunia Adalah Game Yang Besar', 78000),
(93, 'Tote Bag', 'fpal.png', 'Totebag Free Palestine', 78000),
(94, 'Tote Bag', 'dna.png', 'Totebag Palestine In My DNA', 78000),
(95, 'Tote Bag', 'pdp2.png', 'Totebag Palestine Deserves Peace And Freedom 2', 78000),
(96, 'Tote Bag', 'igpal.png', 'Totebag Palestine', 78000),
(97, 'Tote Bag', 'gamme2.png', 'Totebag Dunia Adalah Game Yang Besar 2', 78000),
(98, 'Tote Bag', 'pdp1.png', 'Totebag Palestine Deserves Peace And Freedom 1', 78000),
(100, 'T-shirt', 'plp.png', 'T-Shirt peace love palestine', 129000),
(101, 'T-shirt', 'T-shirtPeaceJusticePalestine.png', 'T-shirt Peace Justice Palestine', 129000),
(102, 'T-shirt', 'T-shirtLetPalestineBreathFree.png', 'T-shirt Let Palestine Breath Free', 129000),
(103, 'T-shirt', 'all.png', 'T-shirt it all starts on 1967', 129000),
(106, 'Tumbler', 'hisp.png', 'Tumbler Hidup itu sebuah pilihan', 80000),
(107, 'Pin', 'pinno2.jpg', 'Pin Kapal Impian', 10000),
(108, 'mug', 'mugno7front.jpg', ' Mug Glow with unwavering hope', 55000),
(110, 'Hat', 'topibucket(1).png', 'Hat Since 1967', 80000),
(112, 'Stiker', 'stikeratributeforPalestine.png', 'Stiker A tribute for Palestine', 15000),
(113, 'Stiker', 'stikerpalestine.jpg', 'Stiker Palestine', 15000),
(115, 'T-shirt', 'T-shirt16.png', 'The World is the big game', 129000),
(116, 'mug', 'Mug10.png', 'Mug Masjid', 55000),
(117, 'T-shirt', 'T-shirt15.png', 'T-shirt Land of the prophet', 129000),
(118, 'Keychain', 'Keychainmasjid.png', 'Keychain masjid', 15000);

-- --------------------------------------------------------

--
-- Table structure for table `ukuran`
--

CREATE TABLE `ukuran` (
  `ukuran_produk_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `ukuran` enum('S','L','XL','XXL') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ukuran`
--

INSERT INTO `ukuran` (`ukuran_produk_id`, `produk_id`, `ukuran`) VALUES
(24, 4, 'S'),
(25, 4, 'L'),
(26, 4, 'XL'),
(27, 4, 'XXL'),
(28, 5, 'S'),
(29, 5, 'L'),
(30, 5, 'XL'),
(31, 5, 'XXL'),
(32, 6, 'S'),
(33, 6, 'L'),
(34, 6, 'XL'),
(35, 6, 'XXL'),
(36, 7, 'S'),
(37, 7, 'L'),
(38, 7, 'XL'),
(39, 7, 'XXL'),
(40, 8, 'S'),
(41, 8, 'L'),
(42, 8, 'XL'),
(43, 8, 'XXL'),
(44, 9, 'S'),
(45, 9, 'L'),
(46, 9, 'XL'),
(47, 9, 'XXL'),
(48, 10, 'S'),
(49, 10, 'L'),
(50, 10, 'XL'),
(51, 10, 'XXL'),
(52, 11, 'S'),
(53, 11, 'L'),
(54, 11, 'XL'),
(55, 11, 'XXL'),
(56, 12, 'S'),
(57, 12, 'L'),
(58, 12, 'XL'),
(59, 12, 'XXL'),
(60, 13, 'S'),
(61, 13, 'L'),
(62, 13, 'XL'),
(63, 13, 'XXL'),
(64, 14, 'S'),
(65, 14, 'L'),
(66, 14, 'XL'),
(67, 14, 'XXL'),
(68, 15, 'S'),
(69, 15, 'L'),
(70, 15, 'XL'),
(71, 15, 'XXL'),
(72, 16, 'S'),
(73, 16, 'L'),
(74, 16, 'XL'),
(75, 16, 'XXL');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `merchant`
--
ALTER TABLE `merchant`
  ADD PRIMARY KEY (`produk_id`);

--
-- Indexes for table `ukuran`
--
ALTER TABLE `ukuran`
  ADD PRIMARY KEY (`ukuran_produk_id`),
  ADD KEY `ukuran_ibfk_1` (`produk_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `merchant`
--
ALTER TABLE `merchant`
  MODIFY `produk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT for table `ukuran`
--
ALTER TABLE `ukuran`
  MODIFY `ukuran_produk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
