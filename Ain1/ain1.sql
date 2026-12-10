-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 01 Jan 2020 pada 10.19
-- Versi server: 5.5.64-MariaDB-cll-lve
-- Versi PHP: 7.3.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `new_panel`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `level`
--

CREATE TABLE `level` (
  `id_level` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `level` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `des` mediumtext COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data untuk tabel `level`
--

INSERT INTO `level` (`id_level`, `level`, `des`) VALUES
('A', '1', 'Administrator'),
('B', '2', 'User Level 2'),
('C', '3', 'User Level 3');

-- --------------------------------------------------------

--
-- Struktur dari tabel `links`
--

CREATE TABLE `links` (
  `link_id` int(10) NOT NULL,
  `url` varchar(500) NOT NULL,
  `cat_id` int(10) NOT NULL,
  `des` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `links`
--

INSERT INTO `links` (`link_id`, `url`, `cat_id`, `des`) VALUES
(5, 'https://www.hakkoblogs.com', 7, 'Ain1x'),
(6, 'https://www.taniarascia.com', 8, 'web'),
(7, 'http://www.pesonagolf.com', 9, 'contoh untuk aloha travel'),
(8, 'https://jalantikus.com/apps/lacak-ponsel/', 10, 'wip'),
(9, 'https://jalantikus.com/apps/hlr-lookup/', 10, 'w'),
(10, 'https://jalantikus.com/apps/sms-tracker-plus/', 10, 'w'),
(11, 'https://cssauthor.com/mobile-application-frameworks/', 10, 'w'),
(12, 'https://www.producthunt.com/alternatives/ckeditor-5', 10, 'w'),
(13, 'https://1stwebdesigner.com/best-wysiwyg-html-editor/', 10, 'x'),
(14, 'https://www.jqueryscript.net/tags.php?/data%20table/', 10, 'test'),
(15, 'https://www.slant.co/options/4840/alternatives/~datatables-alternatives', 10, 'd'),
(16, 'https://www.cssscript.com', 10, 'w'),
(17, 'http://ieatcss.com', 8, 'CSS'),
(18, 'http://103.253.124.142', 20, 'cctv'),
(19, 'https://www.clickdesk.com', 12, 'live chat / helpdesk'),
(20, 'https://mikrotikthemes.airpoint.club', 13, 'hotspot theme'),
(21, 'https://www.kodingindonesia.com', 14, 'programming\r\n'),
(22, 'https://bashooka.com/coding/best-wysiwyg-editors/', 10, 'wip'),
(23, 'https://opensource.com', 15, 'opensource'),
(24, 'https://linuxconfig.org', 16, 'Config'),
(26, 'https://viewerjs.org', 10, 'pdf'),
(27, 'https://www.phpflow.com/jquery/5-awesome-jquery-pdf-viewer/', 10, 'pdf'),
(28, 'https://stackoverflow.com/questions/4894554/pdf-viewer-for-my-web-php', 10, 'pdf'),
(29, 'https://github.com/mozilla/pdf.js', 10, 'pdf'),
(30, 'https://github.com/ryanshoover/wp-pdf-viewer/blob/master/pdf-viewer.php', 10, 'sdf'),
(31, 'https://www.sqlmaestro.com', 18, 'sql'),
(32, 'https://zonafilm.xyz/', 17, 'film'),
(33, 'https://www.sourcecodester.com', 19, 'programming'),
(34, 'https://itsourcecode.com/topics/free-projects', 19, 's'),
(35, 'https://fancyapps.com/fancybox/3/', 19, 'fancy'),
(36, 'https://phppot.com', 19, 's'),
(37, 'https://www.codexworld.com/create-dynamic-image-gallery-jquery-php-mysql/', 10, 'soon'),
(38, 'https://www.codexworld.com/image-gallery-crud-with-php-mysql/', 10, 's'),
(39, 'https://tutorialweb.net/source-code-image-gallery-dengan-php-dan-mysql/', 19, 's'),
(40, 'http://learningphp.org/php/Create-Image-Gallery-using-PHP-and-MySQL', 19, 's'),
(41, 'https://www.zenphoto.org', 19, 's'),
(42, 'https://centerkey.com/paradise/', 19, 's'),
(43, 'https://www.thefreecountry.com/php/photo-galleries.shtml', 19, 's'),
(44, 'https://makitweb.com/make-photo-gallery-from-image-directory-with-php/', 10, 's'),
(45, 'https://piwigo.org', 19, 's'),
(46, 'https://www.maiangallery.com', 10, 's'),
(47, 'http://www.trustfm.net/software/webapps/SimpleFileGallery.php', 10, 's'),
(48, 'https://www.formget.com/gallery-php-script/', 19, 'd'),
(49, 'https://www.iplocation.net', 20, 'Ip location check'),
(50, 'http://mfikri.com/artikel/3-fungsi-join-pada-mysql-yang-wajib-anda-ketahui.html', 10, 'test'),
(51, 'http://www.mysqltutorial.org/mysql-inner-join.aspx', 10, 'tes'),
(52, 'http://mfikri.com/sources', 19, 's'),
(53, 'http://mfikri.com', 8, 's'),
(54, 'https://javarevisited.blogspot.com/2012/11/how-to-join-three-tables-in-sql-query-mysql-sqlserver.html', 10, 's'),
(55, 'https://www.w3resource.com/mysql/advance-query-in-mysql/inner-join-with-multiple-tables.php', 10, 's'),
(56, 'https://openclassrooms.com/en/courses/4191736-design-a-database-with-uml/4222961-perform-selects-with-multiple-tables', 10, 's'),
(57, 'https://github.com/jhollingworth/bootstrap-wysihtml5/', 10, 's'),
(58, 'https://zonafilm.xyz/the-pirate-bay-away-from-keyboard-2013-download-film-nonton-streaming/', 21, 's'),
(59, 'https://zonafilm.xyz/kee-2019-sub-indo-download-film-nonton-streaming/', 21, 's'),
(61, 'https://zonafilm.xyz/the-signal-2014-sub-indo-download-film-nonton-streaming/', 21, 's'),
(62, 'https://zonafilm.xyz/ghost-in-the-shell-sub-indo-download-film-nonton-streamingdownload-film-the-hacker-wars-2014-sub-indo-nonton-streaming/', 21, 's'),
(63, 'https://zonafilm.xyz/hackers-game-redux-sub-indo-download-film-nonton-streaming/', 21, 's'),
(64, 'https://zonafilm.xyz/download-film-crypto-2019-sub-indo-nonton-streaming/', 21, 's'),
(68, 'https://www.youtube.com/channel/UCV2jNjJEtO0Hr3b1Es3xPJg/videos', 21, 's'),
(69, 'https://www.youtube.com/watch?v=mh5gZIGqN34&list=PLYc1pO20eF3jchZ2_7OS9gnjuLMkS58gp&index=2', 21, 's'),
(71, 'https://blog.antmediahost.com/', 23, 's'),
(76, 'https://www.sceditor.com', 10, 's'),
(77, 'https://github.com/markitup/1.x/releases', 10, 's'),
(78, 'https://michelf.ca/projects/php-markdown/', 10, 's'),
(79, 'https://github.com/alohaeditor/Aloha-Editor', 10, 's'),
(80, 'http://www.wymeditor.org', 10, 'd'),
(81, 'https://yabwe.github.io/medium-editor/', 10, 's'),
(82, 'http://www.openwebware.com', 10, 's'),
(83, 'http://nicedit.com', 10, 's'),
(84, 'https://www.skptricks.com/p/php.html', 7, 's'),
(85, 'https://github.com/codetrash', 19, 's'),
(86, 'https://www.dumetschool.com/blog/text-editor-wysiwyg-terbaik-untuk-website', 8, 's'),
(87, 'https://sekolahkoding.com/forum/Bagaimana-Cara-Upload-Image-Dari-Summernote-WYSIWYG-Editor', 8, 's'),
(88, 'https://dewankomputer.com/2019/02/22/memasang-text-editor-summernote-wysihtml5-dengan-mudah/', 8, 's'),
(89, 'http://mfikri.com/artikel/summernote-upload-image', 8, 's'),
(97, 'https://www.pemulungkode.com', 19, 's'),
(98, 'https://www.stechies.com/', 7, 's'),
(99, 'https://www.sourcecodester.com/', 19, 'S'),
(100, 'https://gilacoding.com', 7, 's'),
(101, 'https://www.ilovefreesoftware.com', 7, 's');

-- --------------------------------------------------------

--
-- Struktur dari tabel `links_cat`
--

CREATE TABLE `links_cat` (
  `cat_id` int(10) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `links_cat`
--

INSERT INTO `links_cat` (`cat_id`, `category`) VALUES
(7, 'Ain1'),
(8, 'Web Tut'),
(9, 'Project Insp'),
(10, 'WIP'),
(11, 'CCTV'),
(12, 'Live Chat / Help Desk'),
(13, 'Mikrotik'),
(14, 'Programming'),
(15, 'Opensource'),
(16, 'Linux'),
(17, 'Download'),
(18, 'DB Tools'),
(19, 'Sources'),
(20, 'Online Tools'),
(21, 'FILM'),
(22, 'Youtube'),
(23, 'Hosting'),
(24, 'Urgent');

-- --------------------------------------------------------

--
-- Struktur dari tabel `page`
--

CREATE TABLE `page` (
  `page_id` int(11) NOT NULL,
  `page_name` varchar(20) NOT NULL,
  `page_url` varchar(200) NOT NULL,
  `page_desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `page`
--

INSERT INTO `page` (`page_id`, `page_name`, `page_url`, `page_desc`) VALUES
(11, 'GIH', '../gih', 'GIH Project'),
(12, 'EDF', '../edf', 'EDF Project test'),
(13, 'TEST', '../test', 'Testing area'),
(14, 'MASTER', '../MASTER', 'Mastering'),
(15, 'YZZY', '../YZZY', 'Migrasi dari YZZY'),
(16, 'APP', '../_APP', 'Application - fix\r\n');

-- --------------------------------------------------------

--
-- Struktur dari tabel `post_category`
--

CREATE TABLE `post_category` (
  `cat_id` int(5) NOT NULL,
  `category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `post_category`
--

INSERT INTO `post_category` (`cat_id`, `category`) VALUES
(6, 'WiFi'),
(7, 'Server'),
(10, 'Testing'),
(11, 'PHP');

-- --------------------------------------------------------

--
-- Struktur dari tabel `post_content`
--

CREATE TABLE `post_content` (
  `post_id` int(5) NOT NULL,
  `post_title` varchar(200) NOT NULL,
  `cat_id` int(5) NOT NULL,
  `post_content` text NOT NULL,
  `post_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data untuk tabel `post_content`
--

INSERT INTO `post_content` (`post_id`, `post_title`, `cat_id`, `post_content`, `post_date`) VALUES
(13, '20GHZ & 40GHZ', 6, '<h2 style=\"box-sizing: inherit; font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; line-height: 48px; color: rgb(14, 16, 21); margin-top: 0px; margin-bottom: 24px; font-size: 40px; clear: both; padding: 0px;\">How to Choose 20 or 40 Mhz?</h2><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">The answer is it depends on the devices that you have in your house. The answer lies closely with the type of radio broadcasting that you have chosen. The strategy to figure out the best radio broadcast can be found with out&nbsp;<a href=\"https://routerguide.net/choosing-2-4-ghz-vs-5-ghz-wifi-how-to-improve-wifi-network-performance/\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">2.4 ghz vs 5 ghz wireless</a>&nbsp;guide.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">When You Should Use 20 Mhz for Channel Width?</strong><br style=\"box-sizing: inherit;\">If you use 2.4 Ghz broadcasting radio, you should use 20 Mhz for the channel width. The simple reason is that 20 Mhz is really a supportive measure for your older devices. Using 20 Mhz on a 5 Ghz radio setting defeats the purpose of actually using 5 Ghz radio setting.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">The only exception is that you somehow has a devices that support 5 Ghz broadcasting while only accepting a 20 Mhz bandwidth, however that is fairly uncommon. But if that does happen, see if your router supports duo bandwidth for both 20 Mhz and 40 Mhz.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">When You Should Use 40 Mhz for Channel Width?<br style=\"box-sizing: inherit;\">If you use 5 Ghz broadcasting radio, the chances are that your network is only consisted of the latest devices that support 802.11n. This is when you should use the 40 Mhz bandwidth.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">When You Should Use Combination of 20 / 40 Mhz Combination.<br style=\"box-sizing: inherit;\">Only use 20 Mhz / 40 Mhz combination if one of your devices require it. If not, just set it to 40 Mhz.</p><h2 style=\"box-sizing: inherit; font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; line-height: 48px; color: rgb(14, 16, 21); margin-top: 0px; margin-bottom: 24px; font-size: 40px; clear: both; padding: 0px;\">How to Control Channel</h2><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">For 20 Mhz broadcasting with 2.4 Ghz</strong><br style=\"box-sizing: inherit;\">The best channel band to use are 1, 6, 11</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">For 40 Mhz broadcasting with 2.4 Ghz</strong><br style=\"box-sizing: inherit;\">The best channel band to use are 3, 11</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">For 20 Mhz broadcasting with 5 Ghz</strong><br style=\"box-sizing: inherit;\">You should use 40 Mhz instead of 20 Mhz, or use combination if your device needs it and the router supports it.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">For 40 Mhz broadcasting with 2.4 Ghz</strong><br style=\"box-sizing: inherit;\">Any channel with the least amount of interference will do. The chances are you are free to use any channels. Consider using the auto function so that when your router can auto adjust for the best channel to use.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Pilih 20MHz atau 40Mhz? Jawabannya adalah tergantung pada kemampuan perangkat router yang Anda miliki, karena hal tersebut terletak dekat dengan jenis wireless router yang telah Anda pilih. Apakah perangkat Anda mendukung frekuensi 2,4GHz dan 5GHz, atau hanya mendukung salah satunya? Berikut ini adalah tips router wifi</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Bagaimana cara setting yang terbaik, ketika Anda menggunakan 20MHz untuk channel lebar? Jika Anda menggunakan frekuensi wifi 2.4 GHz, maka pilihan yang terbaik adalah 20Mhz untuk lebar saluran. Alasannya cukup sederhana bahwa bandwidth 20MHz adalah benar-benar ukuran yang paling sesuai untuk mendukung perangkat model lama. Karena jika 20MHz digunakan pada frekuensi 5GHz hasilnya biasanya kurang optimal.<br style=\"box-sizing: inherit;\"></p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Perlu Anda ingat satu-satunya pengecualian adalah jika Anda memiliki perangkat yang mendukung 5GHz tapi hanya bisa menerima bandwidth 20MHz, namun hal ini sangat jarang di temui. Sebaiknya Anda periksa dulu apakah perangkat router yang Anda miliki mendukung dual band 20Mhz dan 40MHz atau tidak?<strong style=\"box-sizing: inherit; font-weight: bold;\">Baca Juga</strong></p><ul style=\"box-sizing: inherit; margin: 0px 0px 24px 3em; list-style-position: initial; list-style-image: initial; padding: 0px; color: rgb(0, 28, 40); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><li style=\"box-sizing: inherit;\"><a href=\"https://www.berbagiteknologi.com/7817/ingin-tahu-lokasi-teman-ini-4-aplikasi-pelacak-nomor-hp-terbaik/\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">Ingin Tahu Lokasi Teman, Ini 4 Aplikasi Pelacak Nomor HP Terbaik</a></li><li style=\"box-sizing: inherit;\"><a href=\"https://www.berbagiteknologi.com/7808/persiapkan-teknologi-5g-smartfren-pasang-ribuan-pemancar-small-cell/\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">Persiapkan Teknologi 5G, Smartfren Pasang Ribuan Pemancar Small Cell</a></li><li style=\"box-sizing: inherit;\"><a href=\"https://www.berbagiteknologi.com/7802/mau-paket-internet-murah-ini-cara-mendapatkan-kuota-gratis-tri/\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">Mau Paket Internet Murah, Ini Cara Mendapatkan Kuota Gratis Tri</a></li></ul><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Bagaimana menggunakan 40Mhz untuk channel lebar? Jika Anda menggunakan 5GHz, kemungkinan besar jaringan wifi Anda hanya akan mendukung perangkat model terbaru saja yang mendukung 802.11n dan perangkat model lama tidak akan bisa terhubung. Apakah bisa menggunakan kombinasi 20MHz dan 40MHz? sebaiknya Anda hanya menggunakan kombinasi 20MHz dan 40MHz jika ada perangkat yang membutuhkannya saja, namun jika tidak sebaiknya hanya set ke 40MHz.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Memahami kerja pada frekuensi wifi 2.4GHz dan 5GHz, wifi merupakan sebuah jaringan nirkabel dapat bekerja pada frekuensi berbeda yakni 2.4GHz dan 5GHz. Kedua frekuensi tersebut tentu saja memiliki cara kerja berbeda dan juga dapat beroperasi pada kondisi berbeda.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Perbedaan antara frekuensi wifi 2.4GHz dan 5GHz, wifi dengan frekuensi 2.4GHz mempunyai beberapa ciri yang bisa dibilang sangat jelas yakni bekerja dengan menggunakan 3 channel dengan standar jaringan B, G dan N. Kelebihan dari 2.4GHz adalah memiliki jaringan dengan jangkauan yang jauh lebih luas, namun tingkat gangguannya lebih banyak.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Sementara untuk wifi dengan frekueni 5GHz bekerja pada 23 channel dan standar jaringannya adalah A, N dan AC. Salah satu kekurangannya adalah hanya memiliki jangkauan yang rendah dan untuk kelebihannya adalah sangat minim gangguan jika dibandingkan frekuertsi wifi 2.4GHz. Wifi dengan frekuensi 2,4GHz mempunyai channel yang akan beroperasi di frekuensi yang terendah antara 2402 MHz dan 2.402 GHz. Sedangkan untuk frekuensi channel yang lebih tinggi selisihnya adalah 5MHz.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Berdasarkan dari rumus teori panjang gelombang, semakin rendah&nbsp;frekuensi gelombangnya maka akan semakin besar serta panjang dan jangkauannya akan menjadi semakin jauh. Jadi jika Anda ingin mengoptimalkan jangkauan dari sinyal wifi, sebaiknya menggunakan channel terendah atau bisa juga dengan frekuensi terkecil.</p><h3 style=\"box-sizing: inherit; font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; line-height: 40px; color: rgb(14, 16, 21); margin-top: 0px; margin-bottom: 24px; font-size: 32px; clear: both; padding: 0px;\">Cara Setting Channel Width dan Channel Yang Terbaik:</h3><ul style=\"box-sizing: inherit; margin: 0px 0px 24px 3em; list-style-position: initial; list-style-image: initial; padding: 0px; color: rgb(0, 28, 40); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><li style=\"box-sizing: inherit;\">Untuk channel width 20MHz dengan frekuensi 2.4GHz, pilihan terbaik untuk digunakan adalah channe 1, 6, dan 11.</li><li style=\"box-sizing: inherit;\">Untuk&nbsp;channel width 40MHz dengan frekuensi 2.4 GHz, channel terbaik untuk digunakan adalah 3 dan 11.</li><li style=\"box-sizing: inherit;\">Untuk&nbsp;channel width 20MHz dengan frekuensi 5GHz, jika&nbsp;<a href=\"https://www.berbagiteknologi.com/1774/spesifikasi-samsung-tab-2-7-0-wifi-p3110/\" target=\"_blank\" rel=\"noreferrer noopener\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">perangkat wifi</a>&nbsp;Anda memerlukan dan router yang Anda miliki mendukungnya maka Anda bisa menggunakan 40MHz dikombinasi dengan 20MHz.</li><li style=\"box-sizing: inherit;\">Untuk channel width 40Mhz dengan frekuensi 5GHz, karena pilihan&nbsp;channel width ini minim gangguan maka Anda bebas untuk menggunakan channel apapun. Pertimbangkan untuk menggunakan fungsi auto sehingga router Anda dapat secara otomatis menyesuaikan saluran terbaik untuk digunakan.</li></ul>', '2019-12-26 01:16:34'),
(15, 'Enable Apache Mod_Rewrite on Debian', 7, '<p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px;\" helvetica=\"\" neue\",=\"\" helvetica,=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\">2enmod rewrite<br style=\"box-sizing: inherit;\"></p><p style=\"\">systemctl restart apache2<br>â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦.<br>â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦.<br>â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦.<directory var=\"\" www=\"\" html=\"\"><br style=\"box-sizing: inherit;\"></directory><directory var=\"\" www=\"\" html=\"\">Options Indexes FollowSymLinks MultiViews</directory><br><directory var=\"\" www=\"\" html=\"\">AllowOverride All</directory><br><directory var=\"\" www=\"\" html=\"\">Require all granted</directory><br style=\"box-sizing: inherit;\"></p><p></p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px;\" helvetica=\"\" neue\",=\"\" helvetica,=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\">nano /etc/apache2/sites-available/000-default.conf<br></p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px;\" helvetica=\"\" neue\",=\"\" helvetica,=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\">systemctl restart apache2<br></p>', '2019-12-26 16:54:38'),
(20, 'Offline', 10, '<p><span style=\"background-color: rgb(255, 255, 0);\"><b>require_once(__DIR__.\"/../../../1232.php\");</b><br></span></p>', '2019-12-27 22:00:52'),
(23, 'How to ignore PHP Notice: Undefined index', 11, '<p><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\">Open php.ini file in your favorite editor and search for text<span>&nbsp;</span></span><strong style=\"box-sizing: inherit; color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;\">â€œerror_reportingâ€<span>&nbsp;</span></strong><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\">the default value is E_ALL you can change it to E_ALL &amp; ~E_NOTICE.</span></p><p><br><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\"><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\">If you donâ€™t have access to make changes in<span>&nbsp;</span></span><strong style=\"box-sizing: inherit; color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;\">php.ini file</strong><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\">, In this case you need to disable the notice by adding the following code on the top of your php page.</span></span></p><p><br><span style=\"background-color: rgb(255, 255, 0);\"><span style=\"font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\"><span style=\"font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\"><span class=\"hljs-preprocessor\" style=\"box-sizing: inherit; font-family: monospace, monospace; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: pre; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;\"><!--?php</span--><span style=\"font-family: monospace, monospace; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: pre; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\"> &lt;?php error_reporting (E_ALL ^ E_NOTICE); </span><span class=\"hljs-preprocessor\" style=\"box-sizing: inherit; font-family: monospace, monospace; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: pre; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;\">?&gt;</span></span></span></span></span></p>', '2019-12-29 09:45:53'),
(25, 'Include file up level directory', 11, '<p><span style=\"background-color: rgb(255, 255, 0);\">require_once \"../../1232.php\";</span></p><p>or</p><p><span style=\"background-color: rgb(255, 255, 0);\">require_once(realpath(dirname(__FILE__) . \"/../../1232.php\"));</span></p>', '2019-12-29 10:18:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `post_detail`
--

CREATE TABLE `post_detail` (
  `detail_id` int(5) NOT NULL,
  `post_id` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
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
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `name`, `level`, `des`) VALUES
(1, 'admin', 'P@ssw0rd2019', 'Administrator', '1', 'Administrator asli'),
(2, 'user', 'user', 'Reguler User ', '2', 'User'),
(3, 'guest', 'guest', 'Guest', '3', 'Guest'),
(20, 'sa', 'P@ssw0rd', 'System Administrator', '1', 'SystemAdministrator'),
(28, 'yos', 'password', 'Yos Zandra', '1', 'YZ'),
(31, 'test', 'test', 'Tester', '3', 'test');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indeks untuk tabel `links`
--
ALTER TABLE `links`
  ADD PRIMARY KEY (`link_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indeks untuk tabel `links_cat`
--
ALTER TABLE `links_cat`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indeks untuk tabel `page`
--
ALTER TABLE `page`
  ADD PRIMARY KEY (`page_id`);

--
-- Indeks untuk tabel `post_category`
--
ALTER TABLE `post_category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indeks untuk tabel `post_content`
--
ALTER TABLE `post_content`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indeks untuk tabel `post_detail`
--
ALTER TABLE `post_detail`
  ADD PRIMARY KEY (`detail_id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `links`
--
ALTER TABLE `links`
  MODIFY `link_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT untuk tabel `links_cat`
--
ALTER TABLE `links_cat`
  MODIFY `cat_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `page`
--
ALTER TABLE `page`
  MODIFY `page_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `post_category`
--
ALTER TABLE `post_category`
  MODIFY `cat_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `post_content`
--
ALTER TABLE `post_content`
  MODIFY `post_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `post_detail`
--
ALTER TABLE `post_detail`
  MODIFY `detail_id` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `links`
--
ALTER TABLE `links`
  ADD CONSTRAINT `links_ibfk_1` FOREIGN KEY (`cat_id`) REFERENCES `links_cat` (`cat_id`);

--
-- Ketidakleluasaan untuk tabel `post_content`
--
ALTER TABLE `post_content`
  ADD CONSTRAINT `post_content_ibfk_1` FOREIGN KEY (`cat_id`) REFERENCES `post_category` (`cat_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
