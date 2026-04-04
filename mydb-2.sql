-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql:3306
-- Generation Time: Mar 23, 2026 at 01:36 PM
-- Server version: 8.0.45
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mydb`
--

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `recipe_name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `cooking_time` int NOT NULL,
  `total_calories` int NOT NULL,
  `ingredients` text NOT NULL,
  `instructions` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `category` varchar(50) NOT NULL DEFAULT 'main'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`id`, `user_id`, `recipe_name`, `image`, `cooking_time`, `total_calories`, `ingredients`, `instructions`, `created_at`, `category`) VALUES
(13, 3, 'Scrambled Eggs with Toast', 'assets/images/recipe_69bbda1dcf1da2.11583695.png', 10, 280, '2 eggs\r\n2 slices bread\r\n1 tbsp butter\r\nSalt\r\nBlack pepper', '1. Toast the bread slices.\r\n2. Melt butter in a pan.\r\n3. Beat eggs with salt and pepper.\r\n4. Cook eggs on low heat while stirring.\r\n5. Serve eggs with toast.', '2026-03-19 11:12:29', 'appetizer'),
(14, 3, 'Caesar Salad', 'assets/images/recipe_69bbdaeb951506.61789270.png', 15, 350, 'Romaine lettuce\r\nCroutons\r\nParmesan cheese\r\nCaesar dressing\r\nGrilled chicken (optional)', '1. Chop lettuce and place in a bowl.\r\n2. Add croutons and Parmesan.\r\n3. Pour dressing over salad.\r\n4. Toss well.\r\n5. Top with grilled chicken if desired.', '2026-03-19 11:15:55', 'appetizer'),
(15, 3, 'Spaghetti Bolognese', 'assets/images/recipe_69bbdb4bca8c01.12505778.png', 40, 720, '200 g spaghetti\r\n250 g ground beef\r\n1 onion\r\n2 cloves garlic\r\n400 g canned tomatoes\r\nSalt and pepper', '1. Cook spaghetti according to package instructions.\r\n2. Fry onion and garlic in a pan.\r\n3. Add ground beef and cook until browned.\r\n4. Add tomatoes and simmer 20 minutes.\r\n5. Serve sauce over spaghetti.', '2026-03-19 11:17:31', 'main'),
(16, 4, 'Chicken Stir-Fry', 'assets/images/recipe_69bbdd9900b6e7.28330172.jpg', 25, 480, '1 chicken breast\r\nMixed vegetables\r\n2 tbsp soy sauce\r\n1 tbsp oil\r\n1 clove garlic', '1. Cut chicken into small pieces.\r\n2. Heat oil in a pan.\r\n3. Cook chicken until done.\r\n4. Add vegetables and garlic.\r\n5. Add soy sauce and stir-fry for 5 minutes.', '2026-03-19 11:21:22', 'main'),
(17, 4, 'Homemade Pizza', 'assets/images/recipe_69bbddcd9178d8.56827700.jpg', 30, 800, 'Pizza dough\r\nTomato sauce\r\nMozzarella cheese\r\nPepperoni or vegetables\r\nOregano', '1. Preheat oven to 220°C.\r\n2. Spread sauce on dough.\r\n3. Add cheese and toppings.\r\n4. Sprinkle oregano.\r\n5. Bake for 12–15 minutes.', '2026-03-19 11:22:27', 'main'),
(18, 4, 'Creamy Mushroom Soup', 'assets/images/recipe_69bbde401fe179.99275154.jpg', 30, 300, '300 g mushrooms\r\n1 onion\r\n1 cup cream\r\n2 cups vegetable broth\r\nButter\r\nSalt and pepper', '1. Cook onion in butter until soft.\r\n2. Add mushrooms and cook 5 minutes.\r\n3. Pour in broth and simmer 15 minutes.\r\n4. Add cream and season.\r\n5. Blend until smooth if desired.', '2026-03-19 11:23:04', 'appetizer'),
(19, 5, 'Chocolate Brownies', 'assets/images/recipe_69bbe20bd0d6c8.16512097.jpg', 35, 450, '100 g butter\r\n200 g sugar\r\n2 eggs\r\n100 g flour\r\n50 g cocoa powder', '1. Preheat oven to 180°C.\r\n2. Melt butter and mix with sugar.\r\n3. Add eggs and mix well.\r\n4. Add flour and cocoa powder.\r\n5. Bake for 20–25 minutes.', '2026-03-19 11:37:50', 'dessert'),
(20, 5, 'Vanilla Cupcakes', 'assets/images/recipe_69bbe6130b0d32.82604707.jpg', 30, 320, '1 cup flour\r\n1/2 cup sugar\r\n1 egg\r\n1/2 cup milk\r\n1 tsp baking powder\r\n1 tsp vanilla extract', '1. Preheat oven to 180°C.\r\n2. Mix all ingredients into batter.\r\n3. Pour into cupcake molds.\r\n4. Bake for 18–20 minutes.\r\n5. Cool before serving.', '2026-03-19 11:41:24', 'dessert'),
(21, 5, 'Fruit Salad', 'assets/images/recipe_69c112554cd8f1.77306518.jpg', 10, 180, 'Strawberries\r\nBanana\r\nApple\r\nGrapes\r\nOrange juice', '1. Chop all fruits into bite-size pieces.\r\n2. Place in a bowl.\r\n3. Add a splash of orange juice.\r\n4. Mix gently.\r\n5. Serve chilled.', '2026-03-19 11:42:18', 'dessert'),
(24, 6, 'Mousse au Chocolat', 'assets/images/recipe_69c11e4c783d16.76922752.jpg', 20, 420, '200 g mörk choklad (70%)\r\n 3 ägg (separerade)\r\n 2 msk socker\r\n 1 dl vispgrädde (valfritt, för krämigare konsistens)\r\n 1 nypa salt', 'Smält chokladen försiktigt över vattenbad och låt svalna något.\r\n\r\n\r\nVispa äggulor med socker tills det blir ljust och krämigt.\r\n\r\n\r\nBlanda ner den smälta chokladen i ägguleblandningen.\r\n\r\n\r\nVispa äggvitor med en nypa salt till fast skum.\r\n\r\n\r\nVänd försiktigt ner äggvitorna i chokladsmeten.\r\n\r\n\r\n(Valfritt) Vispa grädden och vänd ner den för extra krämighet.\r\n\r\n\r\nFördela i glas och kyl minst 2 timmar före servering.', '2026-03-23 10:48:13', 'dessert'),
(25, 6, 'Salade Niçoise', 'assets/images/recipe_69c11f5b323688.80940241.png', 30, 450, '2 burkar tonfisk i olja (avrunnen)\r\n 4 ägg\r\n 200 g potatis\r\n 150 g haricots verts (gröna bönor)\r\n 2 tomater, klyftade\r\n 1 rödlök, tunt skivad\r\n 50 g svarta oliver\r\n 2 msk olivolja\r\n 1 msk rödvinsvinäger\r\n Salt och svartpeppar', 'Koka potatisen tills den är mjuk, låt svalna och skiva.\r\n\r\nKoka äggen 8–9 minuter, skala och dela i halvor.\r\n\r\nFörväll haricots verts i 3–4 minuter och kyl snabbt i kallt vatten.\r\n\r\nLägg upp potatis, bönor, tomater och lök på ett fat.\r\n\r\nFördela tonfisk och ägg ovanpå.\r\n\r\nToppa med oliver.\r\n\r\nRingla över olivolja och vinäger, salta och peppra före servering.', '2026-03-23 11:09:15', 'appetizer'),
(26, 6, 'Salade Mechouia (Tunisisk Grillad Paprikasallad)', 'assets/images/recipe_69c11f872b3892.40325701.jpg', 40, 320, '4 gröna paprikor\r\n 2 tomater\r\n 1 lök\r\n 2 vitlöksklyftor\r\n 2 msk olivolja\r\n 1 msk citronsaft\r\n 1 tsk harissa (valfritt)\r\n Salt efter smak\r\nTopping (traditionellt):\r\n 2 ägg, hårdkokta\r\n 1 burk tonfisk i olja (avrunnen)\r\n Svarta oliver', 'Rosta paprikor, tomater och lök i ugn på 220°C eller direkt över öppen låga tills skalet är svart och mjukt.\r\n\r\nLägg i en skål och täck med plast eller lock i 10 minuter.\r\n\r\nSkala grönsakerna och hacka dem fint.\r\n\r\nBlanda med vitlök, olivolja, citronsaft, harissa och salt.\r\n\r\nLägg upp på fat och toppa med skivat ägg, tonfisk och oliver.\r\n\r\nServera med bröd.', '2026-03-23 11:09:59', 'appetizer');

-- --------------------------------------------------------

--
-- Table structure for table `recipe_likes`
--

CREATE TABLE `recipe_likes` (
  `id` int NOT NULL,
  `recipe_id` int NOT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) NOT NULL DEFAULT 'assets/images/default-profile.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `chefs_note` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `profile_image`, `created_at`, `chefs_note`) VALUES
(3, 'Irish Olah', 'irisholah@gmail.com', '$2y$10$jz3YvDcs60xBOsqTb2df3uYrdNAV.9rCKyKt3pLbdRKZ7EmyemE8q', 'assets/images/profile_69bbd949a35dc1.14324750.png', '2026-03-19 11:08:57', NULL),
(4, 'Ma Maria', 'mariamaria@gmail.com', '$2y$10$/tNMW.8l1G44E9xdH3i2BOmFhWv0g4BzwOhwDqLcHxpqLUZFdnUJa', 'assets/images/profile_69bbdbc64665f6.10751115.jpg', '2026-03-19 11:19:34', NULL),
(5, 'Nowara Nawara', 'nowaranawara@gmail.com', '$2y$10$yayDrRSx6SFGcJe/kGrTCeiJDiNqGr18verR5OZp1gkeTMSfOduvq', 'assets/images/profile_69bbe61e78cad7.18372102.jpg', '2026-03-19 11:33:43', NULL),
(6, 'Aida aida', 'aida.jemati@gmail.com', '$2y$10$.UFOAjo3JtiXcuYc/lZGY.m8DWCTv66rfmcgOBd48cXhf6nfPWaTK', 'assets/images/profile_69c11f18a6c7a2.42624849.png', '2026-03-23 10:45:28', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `recipe_likes`
--
ALTER TABLE `recipe_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_like` (`recipe_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `recipe_likes`
--
ALTER TABLE `recipe_likes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recipe_likes`
--
ALTER TABLE `recipe_likes`
  ADD CONSTRAINT `recipe_likes_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recipe_likes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
