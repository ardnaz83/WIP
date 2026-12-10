-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 11, 2022 at 11:29 AM
-- Server version: 10.3.35-MariaDB
-- PHP Version: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ihotelba_edp2022`
--

-- --------------------------------------------------------

--
-- Table structure for table `floor`
--

CREATE TABLE `floor` (
  `floor_id` int(3) NOT NULL,
  `floor_number` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `floor`
--

INSERT INTO `floor` (`floor_id`, `floor_number`) VALUES
(1, 3),
(2, 5),
(3, 6),
(4, 7),
(5, 8),
(6, 9),
(7, 10),
(12, 1112),
(13, 11);

-- --------------------------------------------------------

--
-- Table structure for table `guest_room`
--

CREATE TABLE `guest_room` (
  `room_id` int(3) NOT NULL,
  `room_number` int(5) NOT NULL,
  `type_id` int(3) NOT NULL,
  `floor_id` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guest_room`
--

INSERT INTO `guest_room` (`room_id`, `room_number`, `type_id`, `floor_id`) VALUES
(39, 303, 6, 1),
(40, 301, 5, 1),
(41, 302, 11, 1),
(42, 304, 12, 5),
(43, 305, 1, 5),
(44, 306, 11, 6),
(45, 307, 14, 6),
(46, 308, 1, 12),
(47, 309, 1, 6),
(48, 310, 1, 5),
(49, 311, 13, 4),
(50, 312, 14, 6),
(51, 313, 12, 7),
(52, 314, 12, 6),
(53, 315, 12, 6),
(54, 316, 12, 5),
(55, 317, 12, 5),
(56, 318, 1, 5),
(57, 319, 1, 6),
(58, 320, 1, 5),
(59, 321, 12, 5),
(60, 322, 12, 4),
(61, 323, 14, 6),
(62, 324, 12, 6),
(63, 325, 1, 6),
(64, 326, 14, 6),
(65, 327, 14, 5),
(66, 328, 1, 6),
(67, 329, 14, 6),
(68, 330, 14, 6),
(84, 3333, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `id_level` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `level` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `des` mediumtext COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id_level`, `level`, `des`) VALUES
('A', '1', 'Administrator'),
('B', '2', 'User Level 2'),
('C', '3', 'User Level 3');

-- --------------------------------------------------------

--
-- Table structure for table `room_ap`
--

CREATE TABLE `room_ap` (
  `ap_id` int(3) NOT NULL,
  `ap_name` varchar(100) NOT NULL,
  `mac_address` varchar(17) NOT NULL,
  `model` enum('WA300','Etc') NOT NULL,
  `status` enum('OK','Error','Unknown','Soon','Ok-n') NOT NULL,
  `check_date` datetime NOT NULL,
  `remarks` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `room_ap`
--

INSERT INTO `room_ap` (`ap_id`, `ap_name`, `mac_address`, `model`, `status`, `check_date`, `remarks`) VALUES
(1, '1001', 'F4:28:53:56:D0:24', 'WA300', 'Ok-n', '2022-07-06 11:24:08', '#Dipasang di manhole kamar (22-02-2021)\r\nSSID : grandsihotel\r\nSSID : F4:28:53:56:D0:24'),
(2, '1003', '14:4D:67:69:76:08', 'WA300', 'OK', '2022-07-05 12:37:58', '#NEW 01-04-2022'),
(3, '1005', '14:4D:67:69:71:58', 'WA300', 'OK', '2022-07-05 12:39:12', '# posisi lepas di atas meja'),
(4, '1008', '14:4D:67:69:78:F4', 'WA300', 'OK', '2022-07-05 12:49:19', 'SSID: 1008\r\nLS EPSON\r\n11-12-2021'),
(5, '1011', 'F4:28:53:56:D5:38', 'WA300', 'Ok-n', '2022-07-09 19:41:53', '#PANTAU\r\n# 14-06-2021\r\nF4:28:53:56:D5:38\r\nkoneksi jalan tapi tidak bisa diakses/remote via browser'),
(6, '909*', 'F4:28:53:56:D7:30', 'WA300', 'OK', '2022-07-05 12:51:49', 'SSID1: grandsihotel\r\nSSID2: 909\r\n# Harus ada\r\ncoverage : 909-911\r\n#update 24-12-2021'),
(7, '908*', 'F4:28:53:38:6C:90', 'WA300', 'OK', '2022-07-05 12:55:55', '#24-12-2021\r\n# Harus ada\r\ncoverage : 908'),
(8, '906*', '14:4D:67:69:71:80', 'WA300', 'OK', '2022-07-05 13:10:24', '# Harus ada\r\ncoverage : 906-904\r\n#25-03-2021'),
(9, '905*', '14:4D:67:69:77:14', 'WA300', 'OK', '2022-07-05 13:12:21', '# Harus ada\r\ncoverage : 905-907\r\n# Update\r\n27062022'),
(10, '902', '14:4D:67:69:76:18', 'WA300', 'OK', '2022-07-05 13:13:31', 'SSID:902\r\n#Actual ok\r\n#LS McDermott '),
(11, '901', '14:4D:67:69:71:28', 'WA300', 'OK', '2022-07-05 13:17:02', 'LS McDermott\r\n10072021'),
(12, '811', 'F4:28:53:4D:26:60', 'WA300', 'OK', '2022-07-05 13:20:23', 'LS EPSON\r\nSSID1: grandsihotel\r\nSSID2: 811'),
(13, '810', '14:4D:67:69:79:DC', 'WA300', 'OK', '2022-07-06 10:41:54', '#LS\r\nap 804 to 810\r\n06-07-2022'),
(14, '809*', 'F4:28:53:56:C7:88', 'WA300', 'OK', '2022-07-05 13:27:45', '#harus ada\r\nat living room'),
(15, '808*', '14:4D:67:69:77:80', 'WA300', 'OK', '2022-07-05 13:29:26', '#harus ada\r\nLS PT JGC\r\n#20-04-2021\r\nSSID : 808\r\nPassword : grandsihotel'),
(16, '806', 'F4:28:53:4D:28:F8', 'WA300', 'OK', '2022-07-05 13:34:25', '# Posisi lepas (di living room)\r\n-23062020'),
(17, '805', '14:4D:67:69:7B:B4', 'WA300', 'OK', '2022-07-05 13:36:45', 'SSID: 805\r\nLS McDrmtt\r\n#10-05-2022'),
(19, '802', '14:4D:67:69:73:B8', 'WA300', 'OK', '2022-07-05 13:39:51', '#31072021'),
(20, '716', '14:4D:67:69:79:F4', 'WA300', 'Soon', '2022-07-05 14:04:30', '- belum dilabel\r\n#10-03-20211'),
(21, '715', 'F4:28:53:4D:31:0C', 'WA300', 'OK', '2022-07-05 14:06:08', '-'),
(22, '707-note', 'F4:28:53:38:68:CC', 'WA300', 'Soon', '2022-07-05 14:09:27', '#Note\r\nLampu tidak menyala tapi internet ok'),
(23, '702', '14:4D:67:69:71:00', 'WA300', 'OK', '2022-07-05 14:11:44', 'Update\r\n18-01-2022'),
(24, '605-n', 'F4:28:53:4D:31:B4', 'WA300', 'Ok-n', '2022-07-07 13:10:26', '#PANTAU\r\n#slow response via remote\r\n#baru ganti 14062022 '),
(25, '606-n', 'F4:28:53:56:C7:40', 'WA300', 'Ok-n', '2022-07-07 13:10:42', '#PANTAU\r\n#baru ganti 14-06-2022'),
(26, '616', '14:4D:67:69:76:F8', 'WA300', 'OK', '2022-07-07 12:11:03', 'NEW\r\n21-03-2022'),
(27, '619', '14:4D:67:69:7B:E4', 'WA300', 'OK', '2022-07-07 12:12:42', '#18-03-2022'),
(28, '626-n', 'F4:28:53:56:CD:84', 'WA300', 'Ok-n', '2022-07-07 13:11:07', '#PANTAU\r\n#baru pasang 14062022'),
(29, '627', '14:4D:67:69:78:60', 'WA300', 'OK', '2022-07-07 12:15:32', '#actual ok\r\n#new 14062022\r\n'),
(30, '630', '14:4D:67:69:7B:DC', 'WA300', 'OK', '2022-07-07 15:56:24', '#actual ok\r\n#18062022'),
(31, '633-n', 'F4:28:53:56:D5:D4', 'WA300', 'Ok-n', '2022-07-07 13:11:24', '#PANTAU\r\n#baru ganti 14-06-2022'),
(32, '637-n', 'F4:28:53:4D:24:14', 'WA300', 'Ok-n', '2022-07-07 14:40:48', '#baru pasang 07-06-2022'),
(33, '503', '14:4D:67:69:77:04', 'WA300', 'OK', '2022-07-07 14:55:53', 'ok'),
(34, '506', 'F4:28:53:4D:23:20', 'WA300', 'OK', '2022-07-07 14:57:12', '#02-03-2022\r\nr1 03062022'),
(35, '509', 'F4:28:53:56:CA:2C', 'WA300', 'OK', '2022-07-07 14:58:25', '#03-06-2022\r\nr1 03062022'),
(36, '512', 'F4:28:53:56:D0:08', 'WA300', 'OK', '2022-07-07 15:01:46', 'r1 03062022'),
(37, '513', '14:4D:67:69:7A:24', 'WA300', 'OK', '2022-07-07 15:03:01', '#16-04-2021'),
(38, '519', '14:4D:67:69:77:74', 'WA300', 'OK', '2022-07-07 15:04:00', '#16-04-2021'),
(39, '520', '14:4D:67:69:7A:48', 'WA300', 'OK', '2022-07-07 15:05:51', '03062022\r\nMnggantikan 518 (LAN cable error)'),
(40, '524', '14:4D:67:69:72:44', 'WA300', 'OK', '2022-07-07 15:06:53', '#actual ok\r\n#04072022'),
(41, '526', '14:4D:67:69:77:30', 'WA300', 'OK', '2022-07-07 15:07:56', '#actual ok \r\n#new 15062022'),
(42, '529', '14:4D:67:69:77:A4', 'WA300', 'OK', '2022-07-07 15:09:08', '#16-04-2021'),
(43, '536', '14:4D:67:69:6D:0C', 'WA300', 'OK', '2022-07-07 15:10:08', 'New 03062022'),
(44, '537', '14:4D:67:69:76:40', 'WA300', 'OK', '2022-07-07 15:11:15', '#actual ok\r\n#21062022'),
(45, '303', '14:4D:67:69:78:08', 'WA300', 'OK', '2022-07-07 15:12:56', '#16-04-2021'),
(46, '320', 'F4:28:53:56:CE:BC', 'WA300', 'Soon', '2022-07-07 15:31:09', '#recheck actual!'),
(47, '321', '14:4D:67:69:77:38', 'WA300', 'Soon', '2022-07-07 15:33:16', '#16-04-2021'),
(48, '328', 'F4:28:53:4D:2D:B4', 'WA300', 'Soon', '2022-07-07 15:36:37', 'V5.2.3c.4098\r\n# posisi lepas ( dalam kalender di atas meja)\r\n# 17062020'),
(49, '312 (Takeout!!!)', '14:4D:67:69:7B:1C', 'WA300', 'Soon', '2022-07-10 08:36:50', '#update: 29012022\r\nBaru 01-11-2019\r\n# posisi lepas (di atas meja)'),
(50, '329', '14:4D:67:69:79:E4', 'WA300', 'Soon', '2022-07-07 16:01:43', '# Update 15-03-2021');

-- --------------------------------------------------------

--
-- Table structure for table `room_lan`
--

CREATE TABLE `room_lan` (
  `lan_id` int(3) NOT NULL,
  `lan_name` varchar(100) NOT NULL,
  `status` enum('OK','Error','Unknown','') NOT NULL,
  `check_date` datetime NOT NULL,
  `remarks` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `room_lan`
--

INSERT INTO `room_lan` (`lan_id`, `lan_name`, `status`, `check_date`, `remarks`) VALUES
(1, '639', 'Error', '2022-07-05 11:54:59', 'No Connection'),
(2, '318', 'Error', '2022-07-05 11:55:36', 'Error'),
(3, '518', 'Error', '2022-07-05 11:56:00', 'No Connection'),
(4, '326', 'Error', '2022-07-05 11:56:13', 'No Connection'),
(5, ' 304', 'Error', '2022-07-05 11:56:25', 'No Connection'),
(6, '705', 'Error', '2022-07-05 11:56:40', 'No Connection'),
(7, '1008', 'Error', '2022-07-05 11:57:26', 'Error\r\n#Bed Room'),
(8, '1007', 'OK', '2022-07-05 11:58:10', 'OK-FIX-2022'),
(9, '902', 'OK', '2022-07-05 11:58:25', 'OK-FIX-2022'),
(10, '635', 'OK', '2022-07-07 14:44:52', '#OK\r\n07-06-2022'),
(11, '637', 'OK', '2022-07-07 14:45:04', '#OK\r\n07-06-2022'),
(12, '1001', 'Error', '2022-07-05 12:36:32', '# Recheck kabel dari mahole ke wall plate kamar (tunggu kamar kosong)'),
(13, '804', 'OK', '2022-07-06 10:26:43', 'OK-FIX'),
(14, '312', 'Unknown', '2022-07-07 15:26:40', '#Ex ap'),
(15, '316', 'Unknown', '2022-07-07 15:27:04', '#Ex AP');

-- --------------------------------------------------------

--
-- Table structure for table `room_type`
--

CREATE TABLE `room_type` (
  `type_id` int(3) NOT NULL,
  `type_code` varchar(5) NOT NULL,
  `type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `room_type`
--

INSERT INTO `room_type` (`type_id`, `type_code`, `type`) VALUES
(1, 'SKNS', 'Superior King Non Smoking'),
(2, 'SUPK', 'Superior King Smoking'),
(3, 'STNS', 'Superior Twin Non Smoking'),
(4, 'SUPT', 'Superior Twin Smoking'),
(5, 'BKNS', 'Balcony King Non Smoking'),
(6, 'BALK', 'Balcony King'),
(7, 'BTNS', 'Balcony Twin Non Smoking'),
(8, 'DKNS', 'Deluxe Non Smoking'),
(9, 'DLX', 'Deluxe Room Smoking'),
(10, 'DAPT', 'Deluxe Apartment'),
(11, 'EAPT', 'Executive Apartment'),
(12, 'SAPT', 'Studio Apartment'),
(13, 'ISNS', 'Suite Non Smoking'),
(14, 'STE', 'Suite Room Smoking');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`status`) VALUES
('Unknown'),
('Ok'),
('Error'),
('No Connection'),
('OK-Recheck'),
('Re-check'),
('OK-FIX-Label'),
('#MONITOR'),
('OK-FIX-2022');

-- --------------------------------------------------------

--
-- Table structure for table `task_list`
--

CREATE TABLE `task_list` (
  `task_id` int(5) NOT NULL,
  `task_name` varchar(100) NOT NULL,
  `status` enum('Waiting','Done','In progress') NOT NULL,
  `remarks` text NOT NULL,
  `date_created` datetime NOT NULL,
  `date_modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `task_list`
--

INSERT INTO `task_list` (`task_id`, `task_name`, `status`, `remarks`, `date_created`, `date_modified`) VALUES
(10, 'Cek Totolink 718', 'Done', 'cek totolink room 718, status di ruang panel ap tidak aktif / mati\r\n*Poe switch error', '2019-12-27 20:31:14', '2020-01-06 18:00:08'),
(11, 'Cek ulang LAN kamar', 'Waiting', 'cek ulang semua LAN kamar', '2019-12-27 21:06:53', '0000-00-00 00:00:00'),
(12, 'Cek ulang totolink', 'Done', 'cek ulang semua totolink dalam kamar', '2019-12-27 21:07:12', '2021-03-15 11:56:47'),
(13, 'cek poe unifi 523', 'Done', '- poe sudah diganti', '2019-12-27 21:13:16', '2020-02-03 14:55:37'),
(14, 'Ganti unifi 501', 'Done', 'Rusak kena kondensasi ac kamar\r\nmac address : 44:d9:e7:42:45:ea', '2020-01-01 15:28:12', '2020-01-01 16:16:30'),
(15, 'Cek Totolink 1007', 'Done', 'totolink F4:28:53:56:D3:1C\r\nOk fix - menggantikan 00:E0:4C:81:96:C1\r\n01022020', '2020-02-01 08:20:32', '2020-02-03 14:56:37'),
(16, 'Ganti wifi R320', 'Done', 'ganti totolink F4:28:53:4D:27:E4\r\nbunyi noize', '2020-02-03 14:55:19', '2021-03-15 11:50:38'),
(17, 'Tutup port usb Tototlink WA300', 'Done', 'Tutup port usb Tototlink WA300 di semua kamar', '2020-02-03 14:57:52', '2021-03-15 11:50:44'),
(18, 'Cek totolink 512', 'Done', 'F4:28:53:4D:28:00', '2020-02-03 15:57:16', '2020-06-22 10:01:55'),
(19, 'Cek totolink 715', 'Done', 'F4:28:53:4D:2C:E4', '2020-02-06 21:54:08', '2020-06-15 16:48:01'),
(20, 'cek totolink 807', 'Done', 's', '2020-02-06 21:57:05', '2020-06-22 10:01:47'),
(21, 'Ganti poe unifi 905', 'Done', 'A', '2020-02-08 16:28:13', '2020-05-28 16:46:15'),
(22, 'totolink606', 'Done', 'cek ulang', '2020-03-07 18:24:15', '2020-06-15 16:48:14'),
(23, 'Ganti Poe unifi 805', 'Waiting', 'Ganti poe unifi 805', '2020-06-22 10:03:56', '2020-06-22 10:04:16'),
(25, 'Posisi wifi R1005', 'Done', 'atur ulang posisi', '2020-06-23 10:47:07', '2021-03-15 11:54:17'),
(26, 'Posisi wifi R1009', 'Done', 'atur pasang ', '2020-06-23 10:48:31', '2021-03-15 11:54:13'),
(27, 'Posisi wifi R321', 'Done', 'atur ulang\r\n', '2020-06-23 10:49:46', '2021-03-15 11:54:09'),
(28, 'WIFI 1003', 'Waiting', 'crimping kabel menuju dinding', '2020-07-21 18:12:48', '0000-00-00 00:00:00'),
(29, 'Cek ulang kabel LAN Kamar 525', 'Waiting', 'Cwm', '2020-08-08 07:21:39', '0000-00-00 00:00:00'),
(31, 'CEK TOTOLINK 804', 'Done', 'CEK TOTOLINK 804', '2021-01-16 13:54:53', '2021-03-15 11:55:44'),
(32, 'CEK TOTOLINK 811', 'Done', 'CEK TOTOLINK 811', '2021-01-16 13:55:23', '2021-03-15 11:56:18'),
(33, 'CEK TOTOLINK 905', 'Done', 'CEK TOTOLINK 905', '2021-01-16 13:55:41', '2021-03-15 11:56:32'),
(34, 'KONFIRMASI LAN KAMAR - OK', 'In progress', 'LT 5 (OK)\r\n506\r\n510\r\n523', '2021-04-27 13:27:32', '2021-04-27 13:27:48'),
(35, 'LAN cable 1001', 'Waiting', 'check kabel lan dalm kamar tamu', '2022-06-13 12:04:30', '0000-00-00 00:00:00'),
(39, 'T0001', 'Done', 'Test 0001 update', '2022-07-10 08:37:21', '2022-07-10 08:38:01');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(3) NOT NULL,
  `username` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `level` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `des` varchar(50) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `name`, `level`, `des`) VALUES
(1, 'admin', 'P@ssw0rd2019', 'Administrator', '1', 'Administrator'),
(2, 'user', 'user', 'User', '2', 'User, are u ok?'),
(3, 'guest', 'guest', 'Guest', '3', 'Guest1'),
(20, 'sa', 'P@ssw0rd', 'System Administrator', '1', 'SystemAdministrator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `floor`
--
ALTER TABLE `floor`
  ADD PRIMARY KEY (`floor_id`);

--
-- Indexes for table `guest_room`
--
ALTER TABLE `guest_room`
  ADD PRIMARY KEY (`room_id`),
  ADD KEY `floor_id` (`floor_id`),
  ADD KEY `type_id` (`type_id`);

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indexes for table `room_ap`
--
ALTER TABLE `room_ap`
  ADD PRIMARY KEY (`ap_id`);

--
-- Indexes for table `room_lan`
--
ALTER TABLE `room_lan`
  ADD PRIMARY KEY (`lan_id`);

--
-- Indexes for table `room_type`
--
ALTER TABLE `room_type`
  ADD PRIMARY KEY (`type_id`);

--
-- Indexes for table `task_list`
--
ALTER TABLE `task_list`
  ADD PRIMARY KEY (`task_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `floor`
--
ALTER TABLE `floor`
  MODIFY `floor_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `guest_room`
--
ALTER TABLE `guest_room`
  MODIFY `room_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `room_ap`
--
ALTER TABLE `room_ap`
  MODIFY `ap_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `room_lan`
--
ALTER TABLE `room_lan`
  MODIFY `lan_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `room_type`
--
ALTER TABLE `room_type`
  MODIFY `type_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `task_list`
--
ALTER TABLE `task_list`
  MODIFY `task_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `guest_room`
--
ALTER TABLE `guest_room`
  ADD CONSTRAINT `guest_room_ibfk_2` FOREIGN KEY (`floor_id`) REFERENCES `floor` (`floor_id`),
  ADD CONSTRAINT `guest_room_ibfk_3` FOREIGN KEY (`type_id`) REFERENCES `room_type` (`type_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
