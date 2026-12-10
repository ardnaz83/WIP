-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 27, 2022 at 04:34 PM
-- Server version: 10.3.35-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ihotelba_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `dev_guest_response`
--

CREATE TABLE `dev_guest_response` (
  `id_res` int(5) NOT NULL,
  `guest_name` varchar(50) NOT NULL,
  `checkin_date` date NOT NULL,
  `room_number` int(4) NOT NULL,
  `guest_response` longtext NOT NULL,
  `post_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dev_guest_response`
--

INSERT INTO `dev_guest_response` (`id_res`, `guest_name`, `checkin_date`, `room_number`, `guest_response`, `post_date`) VALUES
(1, 'Ginger', '2019-09-16', 1001, 'Room is ok, big and spacious. But sewerage in bathroom seems to have a problem. It has a little foul smell and took a very long time to drain the water on the floor and it was only a small pool of water from the bathtub.\r\n\r\nBf was ok but took a while for them to replenish.', '2019-09-18 13:07:18'),
(2, 'Rashidah Razak H', '2019-09-15', 301, 'Awesome place to stay in Batam!\r\nI have nothing but kind and good words for this hotel! It is almost perfect!\r\n\r\nThe staff ensured that our needs are met. I had 3 kids and 01 elderly in another suprior twin room hence they require another 02 towels which the housekeeping team acceded to without hesitation. Housekeeping team also replaced the 04 towels when they did room cleaning and topped up a few more bottles of the shampoo n shower gels too without being asked. I have never met a more friendly and accommodating housekeeping team!\r\n\r\nOur superior non-smoking double bed room was given a bolster! The first i have seen! And I am someone who loves sleeping with bolsters! And they gave ample pillows too..04 to be exact with 01 extra pillow in the cupboard. Our sleep were comfortable.\r\n\r\nAs we had inter connecting rooms(double and twin rooms), the space was amazing! We could play the Twister game mat and had fun with the kids! The room also had shown the kiblat direction which was in the drawer of the study desk. The master lighting control is thoughtfully hidden in the drawer beside the bed.\r\n\r\nAlthough they do not have rain shower, they made up for it with bathtub, 01 shower head and a shower head that is removable from its stand to make it easier to bathe babies in the tub. I had read an earlier review about including this in the bathroom and I guess the hotel management considered it and installed it. It seems that the hotel management takes serious consideration of the reviews and took steps in making improvements. Two thumbs up!\r\n\r\nWifi connection was good. The channels were awesome and super clear! They have HBO, HBO hits, FOX movies, Cartoon Network, AXN and SG channels! U can never be bored staying in the room! Their room service is literally almost 24 hrs (11am-6am) and their room service food is quite tasty too! Only minus point is that you have to pay cash and cannot charge to credit card.\r\n\r\nMy only small little gripe was that the twin room was not ready when we reached at 2.45pm WIB and only my double bed room was ready. All 6 of us had to cramp into my room and the kids were getting restless and tired by 4pm. They managed to send the key cards by 4.10pm.\r\n\r\nSwimming pool is suitable for kids as it is 1m in height and has an infinity edge pool. But it is not that interesting as there is only 01 main pool and no slides or water play for kids. They have jacuzzi though which is kinda cool.\r\n\r\nThe back steps leading to Nagoya shopping mall can be challenging for kids, elderly and physically challenged people. My suggestion would be for them to install a ramp for easier access for strollers and wheelchairs.\r\n\r\nI will definitely come back here to stay!', '2019-09-15 12:09:47'),
(3, 'Wiwiw', '2019-09-11', 306, 'Second stay this year.\r\nThe first one stayed was in Mar 19.\r\nEverything is more than expected, cleanliness, friendliness, efficiency.\r\nAnd best of all, very near to Nagoya Mall. 5 mins walk.\r\nBreakfast is delicious!', '2019-09-11 11:15:05'),
(4, 'May', '2019-09-05', 1004, 'The hotel looked new and 5 min walk to Nagoya Hill. The twin room was comfortable, spacious and everything was working well. Soft drinks, potato chips and chocolate bar in the fridge were complimentary. The buffet breakfast was delicious with porridge, fried rice, beef rendang, Japanese sushi, noodles soup, omelette and many other options. The service was generally good except for one waiter who poured coffee and spilled it all over the table. I enjoyed my stay and liked that Nagoya Hill is located very near', '2019-09-06 07:16:13'),
(5, 'Zandra', '2022-03-27', 1001, 'Test123', '2022-03-28 12:15:19');

-- --------------------------------------------------------

--
-- Table structure for table `dev_guest_response_temp`
--

CREATE TABLE `dev_guest_response_temp` (
  `id_res` int(5) NOT NULL,
  `guest_name` varchar(50) NOT NULL,
  `checkin_date` date NOT NULL,
  `room_number` int(4) NOT NULL,
  `guest_response` longtext NOT NULL,
  `post_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dev_guest_response_temp`
--

INSERT INTO `dev_guest_response_temp` (`id_res`, `guest_name`, `checkin_date`, `room_number`, `guest_response`, `post_date`) VALUES
(45, 'Zandra', '2022-03-27', 1001, 'Test123', '2022-03-28');

-- --------------------------------------------------------

--
-- Table structure for table `dev_user`
--

CREATE TABLE `dev_user` (
  `id_user` int(3) NOT NULL,
  `username` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `nama` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `level` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `bagian` varchar(50) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `dev_user`
--

INSERT INTO `dev_user` (`id_user`, `username`, `password`, `nama`, `level`, `bagian`) VALUES
(1, 'admin', 'admin', 'Administrator', '1', 'Administrator'),
(2, 'user', 'user', 'Reguler User', '2', 'User'),
(7, 'edp', 'password', 'EDP', '1', 'EDP / Finance');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dev_guest_response`
--
ALTER TABLE `dev_guest_response`
  ADD PRIMARY KEY (`id_res`);

--
-- Indexes for table `dev_guest_response_temp`
--
ALTER TABLE `dev_guest_response_temp`
  ADD PRIMARY KEY (`id_res`);

--
-- Indexes for table `dev_user`
--
ALTER TABLE `dev_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dev_guest_response`
--
ALTER TABLE `dev_guest_response`
  MODIFY `id_res` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dev_guest_response_temp`
--
ALTER TABLE `dev_guest_response_temp`
  MODIFY `id_res` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `dev_user`
--
ALTER TABLE `dev_user`
  MODIFY `id_user` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
