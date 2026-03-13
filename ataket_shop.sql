-- Ataket Wood Store Database Export
-- Optimized for GitHub Portfolio

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ataket_shop`
--
CREATE DATABASE IF NOT EXISTS `ataket_shop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ataket_shop`;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `quantity` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`user_id`, `name`, `price`, `image`, `quantity`) VALUES
(4, 'Ahşap Tablo 2', '1900.00', 'product-2.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `method`, `address`, `total_products`, `total_price`, `placed_on`) VALUES
(3, 4, 'Future Builders', '02125096767', 'Banka Havalesi', 'TÜRKİYE İSTANBUL SULTANBEYLİ TURGUT REİS MAHALLESİ FATİH BULVARI NO:318 DAİRE 0007', 'Ahşap Tablo 2 (1)', 1900, '2026-03-13 19:49:32'),
(4, 4, 'Aya hassun', '05392326630', 'Banka Havalesi', 'TÜRKİYE İSTANBUL SULTANBEYLİ TURGUT REİS MAHALLESİ FATİH BULVARI NO:318 DAİRE 0007', 'Ahşap Tablo 2 (1), Ahşap Tablo 3 (1)', 2800, '2026-03-13 19:54:21');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`) VALUES
(1, 'Ahşap Tablo 1', '2400.00', 'product-1.jpg'),
(2, 'Ahşap Tablo 2', '1900.00', 'product-2.jpg'),
(3, 'Ahşap Tablo 3', '900.00', 'product-3.jpg'),
(4, 'Ahşap Tablo 4', '500.00', 'product-4.jpg'),
(5, 'Ahşap Tablo 5', '500.00', 'product-5.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_form`
--

CREATE TABLE `user_form` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_form`
--

INSERT INTO `user_form` (`id`, `name`, `email`, `password`) VALUES
(1, 'MAIN ALASHRAM', 'main.alashram@ogr.dpu.edu.tr', '835d5b5cb056e9ae38dfeb89007b5c62'),
(4, 'Yaman Alaşram', 'Yaman2022@gmail.com', 'e0d201484a7ba9838147569c02bbe871');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;