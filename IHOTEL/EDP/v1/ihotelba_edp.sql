-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 25, 2022 at 08:17 PM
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
-- Database: `ihotelba_edp`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_point`
--

CREATE TABLE `access_point` (
  `ap_id` int(5) NOT NULL,
  `ap_name` varchar(100) NOT NULL,
  `ap_mac_address` varchar(17) NOT NULL,
  `model_id` int(5) NOT NULL,
  `location_id` int(5) NOT NULL,
  `room_id` int(5) NOT NULL,
  `status_id` int(5) NOT NULL,
  `ap_remarks` text NOT NULL,
  `asset_id` int(5) NOT NULL,
  `last_check_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `access_point`
--

INSERT INTO `access_point` (`ap_id`, `ap_name`, `ap_mac_address`, `model_id`, `location_id`, `room_id`, `status_id`, `ap_remarks`, `asset_id`, `last_check_date`) VALUES
(9, 'R303-update', '14:4D:67:69:78:08', 2, 10, 37, 12, '#16-04-2021', 5, '2021-04-16 12:27:12'),
(12, 'R312 (new-untuk pasang sementara)', '14:4D:67:69:7B:1C', 2, 10, 40, 12, '#update: 29012022\r\n\r\nBaru 01-11-2019\r\n# posisi lepas (di atas meja)\r\n# 17062020\r\n# Firmware V5.2.3c.4098', 5, '2022-01-29 15:06:58'),
(13, 'R316 - RUANG KESEHATAN (NOIZE-CHANGE LATER)-HOLD', 'F4:28:53:4D:29:DC', 2, 10, 41, 12, '# Firmware V5.2.3c.4098\r\nre-check\r\n# posisi ok\r\n# mulai berbunyi\r\n# 17062020\r\n', 5, '2021-03-15 17:15:39'),
(14, 'R627', '14:4D:67:69:78:60', 2, 10, 111, 14, '#actual ok\r\n#new 14062022\r\n', 5, '2022-06-14 14:11:17'),
(15, 'R320-checked by remote-ok', 'F4:28:53:56:CE:BC', 2, 10, 43, 12, '#22-02-2021\r\nMenggantikan F4:28:53:4D:27:E4 (noise)\r\n# NEXT 77:14\r\n', 5, '2021-03-26 14:20:52'),
(16, 'R321-update', '14:4D:67:69:77:38', 2, 10, 44, 12, '#16-04-2021', 5, '2021-04-16 12:43:37'),
(17, 'R328 (Lepas)-checked by remote-ok', 'F4:28:53:4D:2D:B4', 2, 10, 45, 12, '-\r\nV5.2.3c.4098\r\n# posisi lepas ( dalam kalender di atas meja)\r\n# 17062020', 5, '2021-03-12 13:01:50'),
(18, 'R329-UPDATE', '14:4D:67:69:79:E4', 2, 10, 46, 12, '# Update 15-03-2021', 5, '2021-03-15 17:12:13'),
(19, 'Lobby', '68:72:51:28:e6:65', 5, 4, 16, 7, '-', 5, '2019-12-19 17:59:53'),
(20, 'Restaurant', '68:72:51:28:e8:56', 5, 14, 16, 7, '-', 5, '2019-12-19 18:00:52'),
(21, 'Coffee Lounge', '68:72:51:28:e7:38', 5, 15, 16, 7, '-', 5, '2019-12-19 18:01:46'),
(22, 'Basil 4', '24:a4:3c:42:bb:cb', 5, 11, 47, 7, '-', 5, '2019-12-20 13:47:06'),
(23, 'R702', '14:4D:67:69:71:00', 2, 10, 112, 12, 'Update\r\n18-01-2022', 5, '2022-01-18 11:10:01'),
(24, 'R506', 'F4:28:53:4D:23:20', 2, 10, 114, 14, '#02-03-2022\r\nr1 03062022', 5, '2022-06-15 11:28:20'),
(26, 'R510 (NEED REPLACEMENT)', 'F4:28:53:4D:24:D8', 2, 10, 51, 8, '-error\r\n04-Mar-2020', 5, '2021-03-15 17:28:31'),
(27, 'R512', 'F4:28:53:56:D0:08', 2, 10, 52, 14, 'r1 03062022', 5, '2022-06-15 11:46:22'),
(28, 'R513', '14:4D:67:69:7A:24', 2, 10, 53, 14, '#16-04-2021', 5, '2022-06-15 11:47:45'),
(29, 'R519', '14:4D:67:69:77:74', 2, 10, 54, 14, '#16-04-2021', 5, '2022-06-15 11:49:40'),
(30, 'R520', '14:4D:67:69:7A:48', 2, 10, 55, 14, '03062022\r\nMnggantikan 518 (LAN cable error)', 5, '2022-06-15 11:52:55'),
(31, 'R524', 'F4:28:53:4D:28:84', 2, 10, 56, 12, '-\r\n16062020', 5, '2021-04-27 10:18:07'),
(32, 'R529', '14:4D:67:69:77:A4', 2, 10, 57, 14, '#16-04-2021', 5, '2022-06-15 12:02:24'),
(34, 'R536', '14:4D:67:69:6D:0C', 2, 10, 59, 14, 'New 03062022', 5, '2022-06-15 12:05:14'),
(35, 'R605', 'F4:28:53:4D:31:B4', 2, 10, 60, 14, '#actual ok\r\n#baru ganti 14062022 ', 5, '2022-06-14 11:59:16'),
(36, 'R606', 'F4:28:53:56:C7:40', 2, 10, 61, 14, '#actual ok\r\n#baru ganti 14-06-2022', 5, '2022-06-14 11:45:29'),
(37, 'R616', '14:4D:67:69:76:F8', 2, 10, 62, 12, 'NEW\r\n21-03-2022', 5, '2022-06-14 09:28:57'),
(38, 'R619', '14:4D:67:69:7B:E4', 2, 10, 63, 12, '#18-03-2022', 5, '2022-03-18 10:13:20'),
(39, 'R626', 'F4:28:53:56:CD:84', 2, 10, 118, 14, '#baru pasang 14062022', 5, '2022-06-14 11:49:35'),
(40, 'R630', '14:4D:67:69:7B:DC', 2, 10, 65, 14, '#actual ok\r\n#18062022', 5, '2022-06-18 13:51:45'),
(41, 'R633', 'F4:28:53:56:D5:D4', 2, 10, 66, 14, '#actual ok\r\n#baru ganti 14-06-2022', 5, '2022-06-14 11:35:16'),
(42, 'R637-PANTAU-SUSPECT NOIZE', 'F4:28:53:4D:2E:18', 2, 10, 67, 12, 'Di atas plafon pintu masuk', 5, '2021-03-15 17:58:13'),
(43, 'R707-(Note)', 'F4:28:53:38:68:CC', 2, 10, 68, 12, '#Note\r\nLampu tidak menyala tapi internet ok\r\n', 5, '2021-06-29 15:45:52'),
(46, 'R715-checked by remote-ok', 'F4:28:53:4D:31:0C', 2, 10, 71, 12, 'ok-18052020\r\nNB:\r\nF4:28:53:4D:2C:E4 (error) to F4:28:53:4D:31:0C\r\n\r\n# Firmware V5.2.3c.4098', 5, '2021-03-12 13:32:19'),
(47, 'R716', '14:4D:67:69:79:F4', 2, 10, 115, 12, '- belum dilabel\r\n#10-03-20211', 5, '2022-03-30 14:50:30'),
(48, 'R805-Update', '14:4D:67:69:7B:B4', 2, 10, 73, 12, 'SSID: 805\r\nLS McDrmtt\r\n#10-05-2022\r\n14:4D:67:69:7B:B4', 5, '2022-06-13 14:02:33'),
(49, 'R806 (Lepas di living room)-checked by remote-ok', 'F4:28:53:4D:28:F8', 2, 10, 74, 12, '# Posisi lepas (di living room)\r\n-23062020\r\n# Firmware V5.2.3c.4098\r\n', 5, '2021-03-12 13:48:29'),
(50, 'R808*-update', '14:4D:67:69:77:80', 2, 10, 75, 12, '#harus ada\r\nLS PT JGC\r\n#20-04-2021\r\nSSID : 808\r\nPassword : grandsihotel', 5, '2022-06-13 14:09:43'),
(52, 'R810', 'F4:28:53:4D:24:14', 2, 10, 77, 12, 'LS\r\nOK\r\nSSID1: grandsihotel\r\nSSID2: 810', 5, '2022-06-13 14:12:28'),
(53, 'R811-update', 'F4:28:53:4D:26:60', 2, 10, 78, 12, 'LS EPSON\r\nSSID1: grandsihotel\r\nSSID2: 811', 5, '2022-06-13 14:15:07'),
(54, 'R910', 'b4:fb:e4:49:7b:56', 6, 10, 79, 7, '-\r\nUbiquiti', 4, '2020-06-15 16:15:05'),
(55, 'C301', '44:d9:e7:20:e5:6b', 4, 5, 16, 7, 'Fix = 31-01-2020', 5, '2020-06-23 09:16:34'),
(57, 'R1003', '14:4D:67:69:76:08', 2, 10, 85, 12, '#NEW 01-04-2022', 5, '2022-04-01 15:24:12'),
(59, 'Basil 1', '00:27:22:b4:ee:5f', 3, 11, 87, 7, '-', 6, '2019-12-26 18:14:05'),
(60, 'Basil 2', '00:27:22:b6:14:54', 3, 11, 88, 7, '-', 6, '2019-12-26 18:14:58'),
(61, 'Basil 3', '44:d9:e7:68:2a:e3', 4, 11, 89, 7, '-', 6, '2019-12-26 18:15:29'),
(62, 'Business Center', '00:27:22:b6:14:86', 3, 19, 16, 7, '-', 6, '2019-12-26 18:16:23'),
(65, 'Grand Garden 1', '00:27:22:b4:ec:62', 3, 22, 16, 7, 'Grand Garden', 4, '2019-12-26 18:23:47'),
(66, 'Finance', '68:72:51:28:e5:19', 5, 13, 30, 7, 'Acct Office', 5, '2019-12-26 18:29:05'),
(67, 'Oregano 1', '44:d9:e7:cc:99:2a', 4, 11, 92, 7, '-', 4, '2019-12-26 18:26:02'),
(68, 'Oregano 3', '44:d9:e7:ba:60:27', 4, 11, 93, 7, '-', 6, '2019-12-26 18:26:47'),
(69, 'Direction', '00:27:22:b4:ed:eb', 3, 13, 32, 7, 'Direction Office', 6, '2019-12-26 18:30:46'),
(70, 'Finance Plafon', '00:27:22:b4:ec:f0', 3, 13, 30, 7, 'Finance Office (Plafon)', 6, '2019-12-26 18:32:20'),
(71, 'R804-Update', '14:4D:67:69:79:DC', 2, 10, 95, 12, '#29-06-2021', 5, '2021-06-29 10:02:06'),
(73, 'R809*', 'F4:28:53:56:C7:88', 2, 10, 76, 12, '#harus ada\r\nat living room', 5, '2022-06-13 15:25:22'),
(74, 'R906*', '14:4D:67:69:71:80', 2, 10, 97, 12, '# Harus ada\r\ncoverage : 906-904\r\n\r\n#25-03-2021\r\n', 5, '2022-06-10 17:59:29'),
(75, 'R1005', '14:4D:67:69:71:58', 2, 10, 98, 12, '-ok-update\r\n5-11-2021\r\n# posisi lepas di atas meja\r\n', 5, '2022-06-13 12:17:11'),
(76, 'R909*', 'F4:28:53:56:D7:30', 2, 10, 108, 7, 'SSID1: grandsihotel\r\nSSID2: 909\r\n# Harus ada\r\ncoverage : 909-911\r\n#update 24-12-2021', 5, '2022-06-13 13:46:59'),
(77, 'R1011', 'F4:28:53:56:D5:38', 2, 10, 100, 12, '# 14-06-2021\r\nF4:28:53:56:D5:38', 5, '2021-06-14 10:50:53'),
(78, 'U501', '00:27:22:54:fd:43', 3, 5, 16, 7, 'Menggantikan AP-LR Mac address 44:d9:e7:42:45:ea yang rusak karna kondensasi AC kamar pada tgl 01 Jan 2020', 5, '2020-01-01 15:52:59'),
(79, 'R1010-JGC-Unifi', '00:27:22:b4:ed:b2', 3, 10, 101, 12, '#23-04-2021\r\nSSID : JGC\r\nPassword : JGC20214', 5, '2021-04-27 17:18:09'),
(80, 'C303', '44:d9:e7:42:45:66', 4, 5, 16, 7, '31012020', 5, '2020-06-23 09:17:01'),
(81, 'C307', '44:d9:e7:20:e5:b9', 4, 5, 16, 7, '30012020', 5, '2020-06-23 09:18:38'),
(82, 'C311', '00:27:22:b4:ec:4e', 3, 5, 16, 7, '31012020', 4, '2020-06-23 09:19:22'),
(83, 'C313', '44:d9:e7:42:45:26', 4, 5, 16, 7, '31012020', 5, '2020-06-23 09:19:51'),
(84, 'C315', '44:d9:e7:42:45:87', 4, 5, 16, 7, '31012020', 5, '2020-06-23 10:41:06'),
(85, 'C319', '44:d9:e7:42:4f:e0', 4, 5, 16, 7, '31012020', 4, '2020-06-23 10:41:12'),
(86, 'C323', '44:d9:e7:ba:63:d6', 4, 5, 16, 7, '31012020', 4, '2020-06-23 10:41:15'),
(87, 'C327', '44:d9:e7:42:49:5f', 4, 5, 16, 7, '31012020', 4, '2020-06-23 10:41:19'),
(88, 'C331', '44:d9:e7:42:48:5a', 4, 5, 16, 7, '31012020', 4, '2020-06-23 10:41:02'),
(89, 'R903-UPDATE', '14:4D:67:69:77:14', 2, 10, 102, 12, '#13-04-2021', 5, '2021-04-13 15:45:12'),
(90, 'R905*', 'F4:28:53:38:60:E0', 2, 10, 103, 12, '# Harus ada\r\ncoverage : 905-907\r\n# Update\r\n13-03-2021', 5, '2022-06-13 13:42:10'),
(91, 'R1001', 'F4:28:53:56:D0:24', 2, 10, 105, 12, '#Dipasang di manhole kamar (22-02-2021)\r\n# Recheck kabel dari mahole ke wall plate kamar (tunggu kamar kosong)\r\n', 5, '2021-04-27 15:13:55'),
(92, 'R901', '14:4D:67:69:71:28', 2, 10, 106, 12, 'LS McDermott\r\nNEW\r\n10072021\r\n', 5, '2022-06-13 13:29:40'),
(93, 'R802', '14:4D:67:69:73:B8', 2, 10, 116, 12, '#31072021', 5, '2022-06-13 15:21:36'),
(96, 'R1008', '14:4D:67:69:78:F4', 2, 10, 104, 12, 'SSID: 1008\r\nLS EPSON\r\n11-12-2021', 5, '2022-06-13 12:24:33'),
(97, 'R908*', 'F4:28:53:38:6C:90', 2, 10, 109, 12, '#24-12-2021\r\nSSID : 908 (PT JGC)\r\n# Harus ada\r\ncoverage : 908', 5, '2022-06-10 18:02:44'),
(98, 'R509', 'F4:28:53:56:CA:2C', 2, 10, 50, 14, '#03-06-2022\r\nr1 03062022', 5, '2022-06-15 11:37:06'),
(99, 'R503', '14:4D:67:69:77:04', 2, 10, 48, 14, '#Sementara ntuk tamu LS (606 to 1012 internet special request)\r\nc/o 26-Jun-2022 it\r\nSSID 1012\r\npassowrd: ihotelbatam', 5, '2022-06-17 09:59:44'),
(100, 'R526', '14:4D:67:69:77:30', 2, 10, 120, 14, '#actual ok \r\n#new 15062022', 5, '2022-06-15 15:46:11'),
(101, 'R537', '14:4D:67:69:76:40', 2, 10, 122, 14, '#actual ok\r\n#21062022', 5, '2022-06-21 14:25:46');

-- --------------------------------------------------------

--
-- Table structure for table `ap_model`
--

CREATE TABLE `ap_model` (
  `model_id` int(5) NOT NULL,
  `model_name` varchar(100) NOT NULL,
  `model_desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `ap_model`
--

INSERT INTO `ap_model` (`model_id`, `model_name`, `model_desc`) VALUES
(2, 'WA300', 'Totolink WA300'),
(3, 'U-AP', 'Unifi AP'),
(4, 'U-AP-LR', 'Unifi AP-LR'),
(5, 'PicoStation M2', 'PicoStation M2'),
(6, 'UAP-IW-AC', 'Unifi UAP-IW-AC');

-- --------------------------------------------------------

--
-- Table structure for table `asset`
--

CREATE TABLE `asset` (
  `asset_id` int(5) NOT NULL,
  `asset_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `asset`
--

INSERT INTO `asset` (`asset_id`, `asset_name`) VALUES
(4, 'Ihotel'),
(5, 'Solnet'),
(6, 'Gasnet');

-- --------------------------------------------------------

--
-- Table structure for table `host`
--

CREATE TABLE `host` (
  `host_id` int(5) NOT NULL,
  `host_name` varchar(200) NOT NULL,
  `ip_address` varchar(15) NOT NULL,
  `mac_address` varchar(17) NOT NULL,
  `location_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `host_remarks` text NOT NULL,
  `status_id` int(5) NOT NULL,
  `last_check_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `host`
--

INSERT INTO `host` (`host_id`, `host_name`, `ip_address`, `mac_address`, `location_id`, `room_id`, `host_remarks`, `status_id`, `last_check_date`) VALUES
(12, 'Concierge', '192.168.1.133', 'F8:A9:63:45:63:2F', 4, 16, 'PC Concierge', 7, '0000-00-00 00:00:00'),
(13, 'Reception-1', '192.168.1.121', '6C:5C:ED:A9:F1:87', 4, 18, 'PC Reception1', 7, '2020-06-15 16:44:21'),
(14, 'Reception-2', '192.168.1.122', 'F8:A9:63:45:61:1E', 4, 18, 'PC Reception2', 7, '2020-06-15 16:44:38'),
(15, 'Reception-3', '192.168.1.123', '  F8:A9:63:45:53:', 4, 18, 'PC Reception 3', 7, '2020-06-15 16:44:53'),
(16, 'Reservation-1', '192.168.1.125', 'B4:2E:99:28:D1:A9', 12, 17, 'PC Reservation1', 7, '2019-12-19 13:59:22'),
(17, 'Reservation-2', '192.168.1.80', '90:2B:34:E0:BF:18', 12, 17, 'PC Reservation 2', 7, '2019-12-19 13:59:31'),
(18, 'DM', '192.168.1.127', '08:60:6E:82:B8:83', 12, 17, 'PC Duty Manager', 7, '0000-00-00 00:00:00'),
(19, 'Asfom', '192.168.1.128', '08:60:6E:82:B9:C1', 12, 17, 'FO Manager', 7, '0000-00-00 00:00:00'),
(20, 'Telp-Opr', '192.168.1.129', '94:DE:80:5E:D5:90', 12, 17, 'Telp-Opr', 7, '0000-00-00 00:00:00'),
(21, 'RM / RDM', '192.168.1.130', '94:DE:80:42:AF:57', 12, 17, 'RM / RDM', 7, '2020-05-13 14:04:47'),
(22, 'Cinnamon', '192.168.1.24', 'F8:A9:63:45:68:1D', 14, 16, 'Cashier Cinnamon ', 7, '0000-00-00 00:00:00'),
(23, 'Coffee-Lounge', '192.168.1.149', 'F8:A9:63:45:67:11', 15, 16, 'Cashier Coffee Lounge', 7, '2019-12-19 13:59:14'),
(24, 'Kitchen-Clerk', '192.168.1.116', '74:D4:35:25:B8:A1', 12, 19, 'PC Kitchen Clerk', 7, '2019-12-19 14:00:21'),
(25, 'Executive-Chef', '192.168.1.117', '74:D4:35:6C:AE:95', 12, 19, 'PC Executive Chef', 7, '2019-12-19 14:00:28'),
(26, 'PMSI-PABX', '192.168.1.171', '90:2B:34:E1:53:0E', 12, 21, 'PC PMSI-PABX (Panasonic interface)', 7, '0000-00-00 00:00:00'),
(27, 'PPSI-PABX', '192.168.1.145', '00:24:01:D2:2B:13', 12, 21, 'PPSI-PABX (PowerPro bill interface)', 7, '0000-00-00 00:00:00'),
(28, 'Store-1', '192.168.1.114', '94:DE:80:EC:70:DE', 12, 22, 'Main Store Office', 7, '0000-00-00 00:00:00'),
(29, 'Store-2', '192.168.1.219', '74:D4:35:4D:F9:9C', 12, 22, 'Main Store Office', 7, '2020-07-07 11:40:24'),
(30, 'Linen', '192.168.1.113', '74:D4:35:25:B8:BD', 12, 23, 'Linen / Laundry Office', 7, '0000-00-00 00:00:00'),
(31, 'FCC', '192.168.1.56', '74:D4:35:4D:F8:EE', 12, 24, 'FCC Office', 7, '0000-00-00 00:00:00'),
(32, 'Chief-Security', '192.168.1.111', '74:D4:35:6D:BF:EA', 12, 25, 'Chief Security Office', 7, '2020-03-06 18:25:25'),
(33, 'Finger-Print', '192.168.1.202', '00:17:61:10:36:CA', 18, 16, 'Finger-Print Attendance', 7, '0000-00-00 00:00:00'),
(34, 'Haermes', '192.168.1.6', '94:DE:80:EC:70:BE', 13, 26, 'Haermes HRM Server', 7, '0000-00-00 00:00:00'),
(35, 'PowerPro-DB', '192.168.1.7', 'F8:DB:88:FC:DC:3A', 13, 26, 'PowerPro Database Server', 7, '0000-00-00 00:00:00'),
(36, 'Unifi-Controller', '172.20.31.254', '00:1B:21:22:39:31', 13, 26, 'Unifi-Controller (Unifi wireless access point)', 7, '0000-00-00 00:00:00'),
(37, 'EDP', '192.168.1.9', '18:D6:C7:02:CD:D9', 13, 26, 'EDP Operational Support PC', 7, '0000-00-00 00:00:00'),
(38, 'CANON iR-ADV 4251', '192.168.1.102', '102', 12, 17, 'CANON iR-ADV 4251\r\nPhotocopy + Scan + Print\r\n', 7, '2020-06-15 16:41:15'),
(39, 'BC', '192.168.1.23', 'F8:A9:63:45:64:E9', 19, 16, 'Business Centre PC', 7, '2020-03-06 18:21:04'),
(40, 'GM-Secretary', '192.168.1.99', '1C:6F:65:65:A1:12', 13, 27, 'GM Secretary (Buk Reni)', 7, '2019-12-19 14:34:11'),
(41, 'ASM-1', '192.168.1.215', '1C:1B:0D:1F:79:82', 13, 27, 'Asst Sales Manager 1 (Rika)', 7, '0000-00-00 00:00:00'),
(42, 'ASM-2', '192.168.1.97', '1C:1B:0D:1D:FF:B7', 13, 27, 'Asst Sales Manager 1 (Nino)', 7, '0000-00-00 00:00:00'),
(43, 'ASM-3', '192.168.1.82', '74:D4:35:4D:F8:33', 13, 27, 'Asst Sales Manager 3 (Mimi)', 7, '0000-00-00 00:00:00'),
(44, 'ASM-4', '192.168.1.98', '74:D4:35:6D:AB:CD', 13, 27, 'Asst Sales Manager 4 (Andre)', 7, '0000-00-00 00:00:00'),
(45, 'GM', '192.168.1.100', 'E8:9A:8F:37:04:89', 13, 27, 'General Manager PC ', 7, '2020-06-15 16:46:35'),
(46, 'Banquet-Sales', '192.168.1.92', '74:D4:35:D9:69:1D', 13, 28, 'Banquet Sales - OFF', 7, '2020-06-15 16:46:04'),
(47, 'FBM', '192.168.1.93', '94:DE:80:42:B0:3F', 13, 28, 'F & B Manager', 7, '0000-00-00 00:00:00'),
(48, 'G-Design', '192.168.1.94', 'B4:2E:99:71:5B:22', 13, 28, 'Graphic Designer (PC)', 7, '2020-03-06 18:20:02'),
(49, 'HR-Admin', '192.168.1.91', '94:DE:80:81:FC:F6', 13, 29, 'HRD Admin', 7, '0000-00-00 00:00:00'),
(50, 'HRM', '192.168.1.90', '74:D4:35:47:79:40', 13, 29, 'HRD Manager', 7, '0000-00-00 00:00:00'),
(51, 'FC', '192.168.1.251', '50:46:5D:66:C7:50', 13, 30, 'Finance Controller', 7, '0000-00-00 00:00:00'),
(52, 'Purchasing-1', '192.168.1.115', '74:D4:35:D9:70:0E', 13, 30, 'Purchasing 1', 7, '0000-00-00 00:00:00'),
(53, 'Purchasing-2', '192.168.1.87', 'B8:97:5A:40:B7:0C', 13, 30, 'Purchasing 2', 7, '2020-03-06 18:27:49'),
(54, 'Income', '192.168.1.85', '74:D4:35:DE:51:A8', 13, 30, 'Income Auditor', 7, '0000-00-00 00:00:00'),
(55, 'AR', '192.168.1.126', 'F4:B5:20:0C:21:9A', 13, 30, 'Account receivable', 7, '0000-00-00 00:00:00'),
(56, 'Finance', '192.168.1.83', 'B4:2E:99:28:D4:44', 13, 30, 'Finance ', 7, '0000-00-00 00:00:00'),
(57, 'Cost', '192.168.1.192', '74:D4:35:4D:D7:6D', 13, 30, 'Cost Controller', 7, '0000-00-00 00:00:00'),
(58, 'GC', '192.168.1.147', 'B4:2E:99:28:FA:FA', 13, 30, 'General Cashier', 7, '0000-00-00 00:00:00'),
(59, 'AP', '192.168.1.51', '50:E5:49:A3:C4:5F', 13, 30, 'Account Payable', 7, '0000-00-00 00:00:00'),
(60, 'Tax-Server', '192.168.1.245', '00:18:8B:F7:D4:32', 13, 30, 'Tax Server', 7, '0000-00-00 00:00:00'),
(61, 'HK-OT', '192.168.1.79', '74:D4:35:D9:69:1F', 13, 31, 'Housekeeping Order Taker', 7, '2020-03-06 18:19:20'),
(62, 'Housekeeper', '192.168.1.78', '00:24:1D:59:C7:2B', 13, 31, 'Housekeeper', 7, '2020-06-15 16:45:27'),
(63, 'TAX-2', '192.168.1.142', '1C:1B:0D:1F:79:03', 13, 32, 'Tax 2 (Hitmen)', 7, '0000-00-00 00:00:00'),
(64, 'Dir1', '192.168.1.119', '8C:DC:D4:40:76:E4', 13, 32, 'Direction Staff 1 (Riski)', 7, '0000-00-00 00:00:00'),
(65, 'Dir2', '192.168.1.216', '50:E5:49:2C:3C:B3', 13, 32, 'Direction Staff 1 (Melia)', 7, '0000-00-00 00:00:00'),
(66, 'Dir3', '192.168.1.140', 'B8:97:5A:43:1A:09', 13, 32, 'Direction Staff 1 (Gita)', 7, '0000-00-00 00:00:00'),
(67, 'Dir4', '192.168.1.217', '40:8D:5C:3C:24:CE', 13, 32, 'Direction Staff 1 (Nia)', 7, '0000-00-00 00:00:00'),
(68, 'Dir-Ramli', '192.168.1.150', '74:D4:35:2D:33:72', 13, 32, 'Direction Consultan', 7, '2020-03-06 18:26:48'),
(69, 'Director', '10.1.10.18', 'F4:30:B9:A3:32:38', 13, 32, 'Director (Buk Yuni)', 7, '0000-00-00 00:00:00'),
(70, 'Tax', '10.1.10.120', '00120', 13, 32, 'Tax (Riyanto)', 7, '0000-00-00 00:00:00'),
(71, 'Insoft-Server', '10.1.10.20', '1C:1B:0D:71:30:77', 13, 33, 'Insoft-Server', 7, '2020-03-06 18:23:37'),
(72, 'Auditor', '10.1.10.11', '90:2B:34:E7:90:1D', 13, 33, 'Auditor (Pak Darwin)', 7, '2020-03-06 18:24:19'),
(73, 'Auditor-1', '10.1.10.12', '94:DE:80:42:B0:39', 13, 33, 'Auditor Staff 1', 7, '2020-03-06 18:24:34'),
(74, 'Auditor-2', '10.1.10.13', '94:DE:80:42:B0:2A', 13, 33, 'Auditor Staff 2', 7, '2020-03-06 18:24:54'),
(75, 'Auditor-3', '10.1.10.14', '90:2B:34:E7:90:0E', 13, 33, 'Auditor Staff 3', 7, '2020-03-06 18:25:06'),
(76, 'Architect-1', '192.168.1.234', '00:E0:4C:38:00:71', 13, 35, 'Architect-1', 7, '2020-03-06 18:22:05'),
(77, 'Architect-2', '192.168.1.235', 'D8:CB:8A:F4:BF:40', 13, 35, 'Architect-2', 7, '2020-03-06 18:23:05'),
(78, 'Tamarind', '192.168.1.30', '50:E5:49:1B:5E:B8', 20, 16, 'Tamarind', 7, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `lan_cable`
--

CREATE TABLE `lan_cable` (
  `lan_id` int(5) NOT NULL,
  `lan_name` varchar(100) NOT NULL,
  `room_id` int(5) NOT NULL,
  `lan_desc` text NOT NULL,
  `status_id` int(5) NOT NULL,
  `status_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `lan_cable`
--

INSERT INTO `lan_cable` (`lan_id`, `lan_name`, `room_id`, `lan_desc`, `status_id`, `status_date`) VALUES
(19, 'LAN 304', 14, 'Belum ada jalur dari kamar 306', 9, '2019-12-25 09:31:04'),
(22, 'LAN 639', 13, 'No connection', 9, '2019-12-19 13:19:48'),
(23, 'LAN 318', 80, 'Cek ulang', 8, '2019-12-21 11:50:38'),
(24, 'LAN 326', 81, 'Tidak ada jalur (tidak ada kabel LAN)', 9, '2019-12-21 15:08:30'),
(25, 'LAN 518', 82, 'Belum ada jalur dari 516', 9, '2019-12-21 11:53:11'),
(26, 'LAN 705', 83, 'Tidak ada jalur untuk kabel LAN dari wall plate', 9, '2021-07-03 15:11:13'),
(27, '1008-Bed Room', 104, 'Wallplate bedroom error, ', 8, '2021-11-20 16:46:57'),
(28, 'LAN 1007', 86, 'ok', 14, '2022-06-14 14:18:46'),
(29, 'LAN 902', 107, 'ok', 14, '2022-06-14 14:20:02'),
(30, '635', 121, 'Error', 8, '2022-06-18 14:29:24'),
(31, '637', 67, 'error', 8, '2022-06-18 14:29:41');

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
-- Table structure for table `location`
--

CREATE TABLE `location` (
  `location_id` int(5) NOT NULL,
  `location_name` varchar(300) NOT NULL,
  `location_desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`location_id`, `location_name`, `location_desc`) VALUES
(4, 'Lobby', 'Lobby'),
(5, 'Corridor', 'Room Corridor'),
(10, 'Guest Room', 'Guest Room'),
(11, 'Meeting Room', 'Meeting Room'),
(12, 'Office 1', 'Office Lt 1'),
(13, 'Office 2', 'Office lt 2'),
(14, 'Cinnamon Cafe', 'Restaurant - Cinnamon Cafe'),
(15, 'Coffee Lounge', 'Coffee Lounge'),
(17, 'Front Desk', 'Front Desk / Reception'),
(18, 'Security Post', 'Security Post'),
(19, 'Business Centre', 'Business Centre'),
(20, 'Swimming Pool & Gym', 'Swimming Pool & Gym'),
(21, 'Pub & KTV', 'Caraway Pub'),
(22, 'Grand Garden', 'Grand Garden Area');

-- --------------------------------------------------------

--
-- Table structure for table `room`
--

CREATE TABLE `room` (
  `room_id` int(5) NOT NULL,
  `room_number` int(5) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `room_desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `room`
--

INSERT INTO `room` (`room_id`, `room_number`, `room_name`, `room_desc`) VALUES
(13, 639, 'Room 639', 'Guest Room 639'),
(14, 304, 'Room 304', 'Guest Room 304'),
(16, 0, '-', '-'),
(17, 2, 'FO Office', 'FO Office'),
(18, 1, 'Front Desk', 'Front Desk / Reception'),
(19, 3, 'Kitchen Office', 'Kitchen Office'),
(21, 4, 'Luggage', 'Luggage room'),
(22, 5, 'Store Office', 'Main Store Office'),
(23, 6, 'Linen Room', 'Linen / Laundry Office'),
(24, 7, 'FCC Office', 'Fire Common Center Office'),
(25, 8, 'Chief Security Office', 'Chief Security Office'),
(26, 9, 'EDP / Server', 'EDP / Server Room'),
(27, 10, 'Sales & Marketing Office', 'Sales & Marketing Office'),
(28, 11, 'F & B Office', 'Food & Beverage Office'),
(29, 12, 'HRD Office', 'Human Resources Office'),
(30, 13, 'Finance Office', 'Finance & Accounting Office'),
(31, 14, 'HK Office', 'House Keeping Office'),
(32, 15, 'Direction Office', 'Direction'),
(33, 16, 'Auditor Office', 'Auditor Office'),
(35, 17, 'Architect Office', 'Architect Office'),
(37, 303, 'Room 303', 'Guest Room 303'),
(38, 306, 'Room 306', 'Guest Room 306'),
(39, 311, 'Room 311', 'Guest Room 311'),
(40, 312, 'Room 312', 'Guest Room 312'),
(41, 316, 'Room 316', 'Guest Room 316'),
(42, 319, 'Room 319', 'Guest Room 319'),
(43, 320, 'Room 320', 'Guest Room 320'),
(44, 321, 'Room 321', 'Guest Room 321'),
(45, 328, 'Room 328', 'Guest Room 328'),
(46, 329, 'Room 329', 'Guest Room 329'),
(47, 21, 'Basil 4', 'Meeting Room Basil 4'),
(48, 503, 'Room 503', 'Guest Room 503'),
(49, 504, 'Room 504', 'Guest Room 504'),
(50, 509, 'Room 509', 'Guest Room 509'),
(51, 510, 'Room 510', 'Guest Room 510'),
(52, 512, 'Room 512', 'Guest Room 512'),
(53, 513, 'Room 513', 'Guest Room 513'),
(54, 519, 'Room 519', 'Guest Room 519'),
(55, 520, 'Room 520', 'Guest Room 520'),
(56, 524, 'Room 524', 'Guest Room 524'),
(57, 529, 'Room 529', 'Guest Room 529'),
(58, 535, 'Room 535', 'Guest Room 535'),
(59, 536, 'Room 536', 'Guest Room 536'),
(60, 605, 'Room 605', 'Guest Room 605'),
(61, 606, 'Room 606', 'Guest Room 606'),
(62, 616, 'Room 616', 'Guest Room 616'),
(63, 619, 'Room 619', 'Room Room 619'),
(64, 625, 'Room 625', 'Guest Room 625'),
(65, 630, 'Room 630', 'Guest Room 630'),
(66, 633, 'Room 633', 'Guest Room 633'),
(67, 637, 'Room 637', 'Guest Room 637'),
(68, 707, 'Room 707', 'Guest Room 707'),
(69, 708, 'Room 708', 'Guest Room 708'),
(70, 714, 'Room 714', 'Guest Room 714'),
(71, 715, 'Room 715', 'Guest Room 715'),
(72, 718, 'Room 718', 'Guest Room 718'),
(73, 805, 'Room 805', 'Guest Room 805'),
(74, 806, 'Room 806', 'Guest Room 806'),
(75, 808, 'Room 808', 'Guest Room 808'),
(76, 809, 'Room 809', 'Guest Room 809'),
(77, 810, 'Room 810', 'Guest Room 810'),
(78, 811, 'Room 811', 'Guest Room 811'),
(79, 910, 'Room 910', 'Guest Room 910'),
(80, 318, 'Room 318', 'Guest Room 318'),
(81, 326, 'Room 326', 'Guest Room 326'),
(82, 518, 'Room 518', 'Guest Room 518'),
(83, 705, 'Room 705', 'Guest Room 705'),
(84, 1002, 'Room 1002', 'Guest Room 1002'),
(85, 1003, 'Room 1003', 'Guest Room 1003'),
(86, 1007, 'Room 1007', 'Guest Room 1007'),
(87, 18, 'Basil 1', 'Meeting Room Basil 1'),
(88, 19, 'Basil 2', 'Meeting Room Basil 2'),
(89, 20, 'Basil 3', 'Meeting Room Basil 3'),
(90, 22, 'Halia 1', 'Meeting Room Halia 1'),
(91, 23, 'Halia 2', 'Meeting Room Halia 2'),
(92, 24, 'Oregano 1', 'Meeting Room Oregano 1'),
(93, 25, 'Oregano 3', 'Meeting Room Oregano 3'),
(94, 26, 'Gazebo', 'Grand Garden'),
(95, 804, 'Room 804', 'Guest Room 804'),
(96, 807, 'Room 807', 'Guest Room 807'),
(97, 906, 'Room 906', 'Guest Room 906'),
(98, 1005, 'Room 1005', 'Guest Room 1005'),
(99, 1009, 'Room 1009', 'Guest Room 1009'),
(100, 1011, 'Room 1011', 'Guest Room 1011'),
(101, 1010, 'Room 1010', 'Guest Room 1010'),
(102, 903, 'Room 903', 'Guest Room 903'),
(103, 905, 'Room 905', 'Guest Room 905'),
(104, 1008, 'Room 1008', 'Guest Room 1008'),
(105, 1001, 'Room 1001', 'Guest Room 1001'),
(106, 901, 'Room 901', 'Guest Room 901'),
(107, 902, 'Room 902', 'Guest Room 902'),
(108, 909, 'Room 909', 'Guest Room 909'),
(109, 908, 'Room 908', 'Guest Room 908'),
(110, 327, 'Room 327', 'Guest Room 327'),
(111, 627, 'Room 627', 'Guest Room 627'),
(112, 702, 'Room 702', 'Guest Room 702'),
(113, 507, 'Room 507', 'Guest Room 507'),
(114, 506, 'Room 506', 'Guest Room 506'),
(115, 716, 'Room 716', 'Guest Room 716'),
(116, 802, 'Room 802', 'Guest Room 802'),
(117, 706, 'Room 706', 'Guest Room 706'),
(118, 626, 'Room 626', 'Guest Room 626'),
(119, 1012, 'Room 1012', 'Guest Room 1012'),
(120, 526, 'Room 526', 'Guest Room 526'),
(121, 635, 'Room 635', 'Guest Room 635'),
(122, 537, 'Room 537', 'Guest Room 537');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `status_id` int(5) NOT NULL,
  `status_name` varchar(100) NOT NULL,
  `status_desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`status_id`, `status_name`, `status_desc`) VALUES
(6, 'Unknown', 'Belum diketahui'),
(7, 'Ok', 'Ok'),
(8, 'Error', 'Error'),
(9, 'No Connection', 'No line connection'),
(10, 'OK-Recheck', 'Re-Check 2020'),
(11, 'Re-check', 'Re-check'),
(12, 'OK-FIX-Label', 'OK FIX 2020'),
(13, '#MONITOR', 'PANTAU!!!'),
(14, 'OK-FIX-2022', 'Ok fix check all 2022');

-- --------------------------------------------------------

--
-- Table structure for table `task_list`
--

CREATE TABLE `task_list` (
  `task_id` int(5) NOT NULL,
  `task_name` varchar(100) NOT NULL,
  `status` enum('Waiting','Done','In progress') NOT NULL,
  `task_remarks` text NOT NULL,
  `date_created` datetime NOT NULL,
  `date_modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `task_list`
--

INSERT INTO `task_list` (`task_id`, `task_name`, `status`, `task_remarks`, `date_created`, `date_modified`) VALUES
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
(36, 'test1', 'Waiting', 'test1', '2022-06-25 19:52:56', '0000-00-00 00:00:00');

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
-- Indexes for table `access_point`
--
ALTER TABLE `access_point`
  ADD PRIMARY KEY (`ap_id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `model_id` (`model_id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `status_id` (`status_id`),
  ADD KEY `asset_id` (`asset_id`);

--
-- Indexes for table `ap_model`
--
ALTER TABLE `ap_model`
  ADD PRIMARY KEY (`model_id`);

--
-- Indexes for table `asset`
--
ALTER TABLE `asset`
  ADD PRIMARY KEY (`asset_id`);

--
-- Indexes for table `host`
--
ALTER TABLE `host`
  ADD PRIMARY KEY (`host_id`);

--
-- Indexes for table `lan_cable`
--
ALTER TABLE `lan_cable`
  ADD PRIMARY KEY (`lan_id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`location_id`);

--
-- Indexes for table `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`status_id`);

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
-- AUTO_INCREMENT for table `access_point`
--
ALTER TABLE `access_point`
  MODIFY `ap_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `ap_model`
--
ALTER TABLE `ap_model`
  MODIFY `model_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `asset`
--
ALTER TABLE `asset`
  MODIFY `asset_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `host`
--
ALTER TABLE `host`
  MODIFY `host_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `lan_cable`
--
ALTER TABLE `lan_cable`
  MODIFY `lan_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `location`
--
ALTER TABLE `location`
  MODIFY `location_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `room`
--
ALTER TABLE `room`
  MODIFY `room_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `status_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `task_list`
--
ALTER TABLE `task_list`
  MODIFY `task_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `access_point`
--
ALTER TABLE `access_point`
  ADD CONSTRAINT `access_point_ibfk_1` FOREIGN KEY (`location_id`) REFERENCES `location` (`location_id`),
  ADD CONSTRAINT `access_point_ibfk_2` FOREIGN KEY (`model_id`) REFERENCES `ap_model` (`model_id`),
  ADD CONSTRAINT `access_point_ibfk_3` FOREIGN KEY (`room_id`) REFERENCES `room` (`room_id`),
  ADD CONSTRAINT `access_point_ibfk_4` FOREIGN KEY (`status_id`) REFERENCES `status` (`status_id`),
  ADD CONSTRAINT `access_point_ibfk_5` FOREIGN KEY (`asset_id`) REFERENCES `asset` (`asset_id`);

--
-- Constraints for table `lan_cable`
--
ALTER TABLE `lan_cable`
  ADD CONSTRAINT `lan_cable_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `room` (`room_id`),
  ADD CONSTRAINT `lan_cable_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `status` (`status_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
