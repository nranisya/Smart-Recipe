-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2026 at 05:54 PM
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
-- Database: `recipe_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `id` int(11) NOT NULL,
  `recipe_name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `calories` int(11) NOT NULL,
  `date_created` date NOT NULL,
  `ingredients` text NOT NULL,
  `instructions` text NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `cooking_time` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`id`, `recipe_name`, `category`, `calories`, `date_created`, `ingredients`, `instructions`, `photo_path`, `cooking_time`) VALUES
(3, 'Grilled Salmon Salad', 'Lunch', 450, '2026-01-06', 'Salmon fillet, mixed greens, cherry tomatoes, olive oil, lemon juice.', '1. Grill salmon for 5 minutes each side. 2. Toss greens with oil and lemon. 3. Place salmon on top.', NULL, 90),
(4, 'Nasi Lemak Ayam Berempah', 'Breakfast', 650, '2026-01-06', 'Rice, coconut milk, pandan leaves, anchovies, peanuts, cucumber, sambal, fried chicken.', '1. Cook rice with coconut milk. 2. Fry the chicken with spices. 3. Serve with sambal and sides.', NULL, 120),
(6, 'Avocado Toast', 'Breakfast', 250, '2026-01-06', '2 slices bread, 1 ripe avocado, chili flakes, lemon.', 'Toast bread. Mash avocado with lemon. Spread on toast and sprinkle flakes.', NULL, 60),
(7, 'Spaghetti Aglio Olio', 'Dinner', 600, '2026-01-06', 'Spaghetti, olive oil, garlic, dried parsley, prawns.', 'Boil pasta. Sauté garlic in oil. Toss pasta with oil and garnish with parsley.', 'uploads/recipe_1768409518_6279.jpg', 95),
(8, 'Chicken Caesar Salad', 'Lunch', 450, '2026-01-06', 'Grilled chicken, romaine lettuce, croutons, parmesan, dressing.', 'Chop lettuce. Slice chicken. Toss everything together with Caesar dressing.', 'uploads/recipe_1768409540_7964.jpg', 90),
(9, 'Banana Smoothie', 'Breakfast', 180, '2026-01-06', '1 banana, 1 cup milk, 1 tbsp honey, ice.', 'Blend all ingredients until smooth. Serve chilled in a tall glass.', NULL, 35);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
