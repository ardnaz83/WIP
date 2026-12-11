-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 14, 2020 at 09:21 AM
-- Server version: 10.3.24-MariaDB
-- PHP Version: 7.3.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yzmyid_dev`
--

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
-- Table structure for table `link1`
--

CREATE TABLE `link1` (
  `link_id` int(10) NOT NULL,
  `url` varchar(500) NOT NULL,
  `cat_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `link1`
--

INSERT INTO `link1` (`link_id`, `url`, `cat_id`) VALUES
(54, 'https://www.kom.com/', 18),
(56, 'https://carakode.com/', 19);

-- --------------------------------------------------------

--
-- Table structure for table `link1_cat`
--

CREATE TABLE `link1_cat` (
  `cat_id` int(10) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `link1_cat`
--

INSERT INTO `link1_cat` (`cat_id`, `category`) VALUES
(18, 'c1'),
(19, 'c2');

-- --------------------------------------------------------

--
-- Table structure for table `link2`
--

CREATE TABLE `link2` (
  `link_id` int(10) NOT NULL,
  `url` varchar(500) NOT NULL,
  `cat_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `link2`
--

INSERT INTO `link2` (`link_id`, `url`, `cat_id`) VALUES
(5, 'https://www.hakkoblogs.com', 39),
(6, 'https://www.taniarascia.com', 8),
(7, 'http://www.pesonagolf.com', 9),
(8, 'https://jalantikus.com/apps/lacak-ponsel/', 10),
(9, 'https://jalantikus.com/apps/hlr-lookup/', 10),
(10, 'https://jalantikus.com/apps/sms-tracker-plus/', 10),
(11, 'https://cssauthor.com/mobile-application-frameworks/', 10),
(12, 'https://www.producthunt.com/alternatives/ckeditor-5', 10),
(13, 'https://1stwebdesigner.com/best-wysiwyg-html-editor/', 10),
(14, 'https://www.jqueryscript.net/tags.php?/data%20table/', 10),
(15, 'https://www.slant.co/options/4840/alternatives/~datatables-alternatives', 10),
(16, 'https://www.cssscript.com', 10),
(17, 'http://ieatcss.com', 8),
(18, 'http://103.253.124.142', 20),
(19, 'https://www.clickdesk.com', 12),
(20, 'https://mikrotikthemes.airpoint.club', 13),
(21, 'https://www.kodingindonesia.com', 37),
(22, 'https://bashooka.com/coding/best-wysiwyg-editors/', 10),
(23, 'https://opensource.com', 15),
(24, 'https://linuxconfig.org', 16),
(26, 'https://viewerjs.org', 10),
(27, 'https://www.phpflow.com/jquery/5-awesome-jquery-pdf-viewer/', 10),
(28, 'https://stackoverflow.com/questions/4894554/pdf-viewer-for-my-web-php', 10),
(29, 'https://github.com/mozilla/pdf.js', 10),
(30, 'https://github.com/ryanshoover/wp-pdf-viewer/blob/master/pdf-viewer.php', 10),
(31, 'https://www.sqlmaestro.com', 18),
(33, 'https://www.sourcecodester.com', 19),
(34, 'https://itsourcecode.com/topics/free-projects', 19),
(35, 'https://fancyapps.com/fancybox/3/', 19),
(36, 'https://phppot.com', 19),
(37, 'https://www.codexworld.com/create-dynamic-image-gallery-jquery-php-mysql/', 10),
(38, 'https://www.codexworld.com/image-gallery-crud-with-php-mysql/', 10),
(39, 'https://tutorialweb.net/source-code-image-gallery-dengan-php-dan-mysql/', 19),
(40, 'http://learningphp.org/php/Create-Image-Gallery-using-PHP-and-MySQL', 19),
(41, 'https://www.zenphoto.org', 19),
(42, 'https://centerkey.com/paradise/', 19),
(43, 'https://www.thefreecountry.com/php/photo-galleries.shtml', 19),
(44, 'https://makitweb.com/make-photo-gallery-from-image-directory-with-php/', 10),
(45, 'https://piwigo.org', 19),
(46, 'https://www.maiangallery.com', 10),
(47, 'http://www.trustfm.net/software/webapps/SimpleFileGallery.php', 10),
(48, 'https://www.formget.com/gallery-php-script/', 19),
(49, 'https://www.iplocation.net', 20),
(50, 'http://mfikri.com/artikel/3-fungsi-join-pada-mysql-yang-wajib-anda-ketahui.html', 10),
(51, 'http://www.mysqltutorial.org/mysql-inner-join.aspx', 10),
(52, 'http://mfikri.com/sources', 19),
(53, 'http://mfikri.com', 8),
(54, 'https://javarevisited.blogspot.com/2012/11/how-to-join-three-tables-in-sql-query-mysql-sqlserver.html', 10),
(55, 'https://www.w3resource.com/mysql/advance-query-in-mysql/inner-join-with-multiple-tables.php', 10),
(56, 'https://openclassrooms.com/en/courses/4191736-design-a-database-with-uml/4222961-perform-selects-with-multiple-tables', 10),
(57, 'https://github.com/jhollingworth/bootstrap-wysihtml5/', 10),
(76, 'https://www.sceditor.com', 30),
(77, 'https://github.com/markitup/1.x/releases', 10),
(78, 'https://michelf.ca/projects/php-markdown/', 10),
(79, 'https://github.com/alohaeditor/Aloha-Editor', 10),
(80, 'http://www.wymeditor.org', 10),
(81, 'https://yabwe.github.io/medium-editor/', 10),
(82, 'http://www.openwebware.com', 10),
(83, 'http://nicedit.com', 10),
(84, 'https://www.skptricks.com/p/php.html', 37),
(85, 'https://github.com/codetrash', 19),
(86, 'https://www.dumetschool.com/blog/text-editor-wysiwyg-terbaik-untuk-website', 8),
(87, 'https://sekolahkoding.com/forum/Bagaimana-Cara-Upload-Image-Dari-Summernote-WYSIWYG-Editor', 8),
(88, 'https://dewankomputer.com/2019/02/22/memasang-text-editor-summernote-wysihtml5-dengan-mudah/', 8),
(89, 'http://mfikri.com/artikel/summernote-upload-image', 8),
(97, 'https://www.pemulungkode.com', 19),
(98, 'https://www.stechies.com/', 38),
(99, 'https://www.sourcecodester.com/', 19),
(100, 'https://gilacoding.com', 39),
(101, 'https://www.ilovefreesoftware.com', 39),
(102, 'https://www.tecmint.com/install-and-configure-ntp-server-client-in-debian/', 16),
(103, 'https://kifarunix.com/setup-ntp-server-using-ntpd-on-debian-10-buster/', 16),
(104, 'https://www.digitalocean.com/community/tutorials/how-to-set-up-time-synchronization-on-debian-9', 16),
(105, 'https://nothinux.id/konfigurasi-ntp-server-di-debian-8/', 16),
(106, 'https://www.kitaadmin.com/2019/01/cara-install-dan-konfigurasi-ntp-server.html', 16),
(107, 'https://wiki.debian.org/NTP', 16),
(108, 'https://linuxconfig.org/phpvirtualbox-installation-on-debian-linux-and-apache2-web-server', 16),
(109, 'https://linuxconfig.org/how-to-install-the-pantheon-desktop-on-debian', 10),
(110, 'http://www.debianadmin.com/ntp-server-and-client-configuration-in-debian.html', 10),
(111, 'https://support.microsoft.com/id-id/help/816042/how-to-configure-an-authoritative-time-server-in-windows-server', 10),
(113, 'https://www.presentationpoint.com', 19),
(116, 'https://support.microsoft.com/id-id/help/2889748/high-memory-usage-by-the-svchost-exe-process-after-you-install-windows', 31),
(117, 'https://whatsabyte.com/featured/svchost-exe-netsvcs-high-cpu/', 31),
(118, 'https://superuser.com/questions/693737/svchost-exe-using-lots-of-memory-slowing-my-pc-down', 31),
(119, 'https://www.wintips.org/how-to-fix-svchost-exe-netsvcs-memory-leak-or-high-cpu-usage-problems/', 31),
(120, 'https://community.spiceworks.com/topic/296808-why-is-svchost-taking-so-much-memory', 31),
(121, 'https://forums.tomshardware.com/threads/svchost-eating-too-much-ram.2795056/', 31),
(128, 'http://eddesign.com.sg/', 26),
(129, 'https://www.lfc.co.id/', 26),
(139, 'https://www.youtube.com/watch?v=PaRYMfJaBzM', 32),
(140, 'https://www.youtube.com/watch?v=4bLRsYgtL-Q', 32),
(141, 'https://www.youtube.com/watch?v=tUiaK5fRH7k', 32),
(142, 'https://www.youtube.com/watch?v=bZX-CwRZE1w', 32),
(143, 'https://www.youtube.com/watch?v=dM4G5C8lMd0', 32),
(144, 'https://www.youtube.com/watch?v=BY-EmHRrbwM', 32),
(145, 'https://www.youtube.com/watch?v=TjmadpWeA_M', 32),
(146, 'https://www.youtube.com/channel/UCvYfBQdMzsWTbNAsgJEC7Ig', 22),
(147, 'https://www.raymond.cc/blog/boot-an-iso-directly-from-the-windows-boot-manager/', 10),
(154, 'http://rully-studio.blogspot.com/2018/05/aplikasi-upload-foto-sederhana.html?m=1', 8),
(155, 'https://www.catalog.update.microsoft.com/Search.aspx?q=security%20monthly%20quality%20rollup%20for%20windows%207', 29),
(157, 'https://esoterictek.blogspot.com/2017/07/how-to-create-file-server-using-zfs-and.html', 10),
(158, 'https://www.marksei.com/howto-virtualization-kvm-centos-7/', 16),
(161, 'https://virt-manager.org', 16),
(162, 'https://www.blackbox.co.uk/gb-gb/page/37929/Solutions/By-Technology/KVM-Switching-And-Extension/Centralised-KVM-AV-Manager-Boxilla/', 16),
(163, 'https://www.itzgeek.com/how-tos/linux/centos-how-tos/install-kvm-qemu-on-centos-7-rhel-7.html', 16),
(164, 'https://www.cyberciti.biz/faq/how-to-install-kvm-on-centos-7-rhel-7-headless-server/', 16),
(165, 'https://www.linux-kvm.org/page/Management_Tools', 16),
(168, 'https://www.lifewire.com/latest-windows-service-packs-updates-2624595', 29),
(170, 'https://www.rajaputramedia.com/artikel/cara-menggunakan-ckeditor-di-php.php', 30),
(171, 'http://ecodingers.blogspot.com/2016/11/membuat-form-berita-dengan-tinymce_52.html', 30),
(172, 'https://github.com/summernote/summernote/issues/1529', 30),
(173, 'https://github.com/summernote/django-summernote/issues/127', 30),
(174, 'https://alloyeditor.com', 30),
(175, 'https://websitebaker.org/pages/en/home.php', 30),
(176, 'http://getcontenttools.com', 30),
(177, 'https://quilljs.com', 30),
(178, 'https://trix-editor.org', 30),
(179, 'https://automad.org', 19),
(180, 'https://flextype.org/en', 19),
(181, 'https://computingforgeeks.com', 16),
(182, 'https://www.nicksherlock.com/2017/10/installing-macos-high-sierra-on-proxmox-5/', 33),
(184, 'https://getintopc.com/softwares/operating-systems/niresh-macos-high-sierra-hackintosh-dmg-free-download-4841801/', 33),
(186, 'https://getintopc.com/softwares/operating-systems/niresh-mojave-hackintosh-dmg-free-download-1703285/', 33),
(187, 'https://getintopc.com/softwares/operating-systems/mac-os-mojave-10-14-1-vmware-image-free-download/', 33),
(188, 'https://getintopc.com/softwares/operating-systems/macos-sierra-v10-12-vmware-image-free-download/', 33),
(189, 'https://getintopc.com/softwares/operating-systems/mac-os-x-mountain-lion-free-download/', 33),
(200, 'https://gerakanopensource.wordpress.com/2017/01/31/download-vmware-vsphere-6-5/', 34),
(201, 'http://www.vmwarearena.com/vsphere-6-0-download-free-esxi-6-0-license-keys/', 34),
(204, 'https://www.virten.net/2018/05/free-esxi-6-7-how-to-download-and-get-license-keys/', 34),
(206, 'https://computingforgeeks.com/install-phpmyadmin-with-apache-on-debian-10-buster/', 16),
(207, 'https://hydrasky.com', 39),
(213, 'https://www.didimax.co.id', 43),
(218, 'https://www.makeuseof.com', 39),
(220, 'https://batamtransportationreza.com', 9),
(221, 'http://batamtransportationtour.com', 9),
(222, 'https://musaamin.web.id/cara-install-ftp-server-dengan-vsftpd-di-debian-9-server/', 16),
(223, 'https://musaamin.web.id/cara-install-runcloud-di-vps/', 10),
(232, 'https://www.cloudsigma.com/cloud-servers/virtual-private-server-vps-hosting/', 36),
(233, 'http://www.instafree.com/free-vps.php', 36),
(235, 'https://www.accuwebhosting.com/vps-hosting/windows/free-vps', 36),
(244, 'https://www.mawan.net/2018/12/04/cara-setting-slave-dns/', 10),
(245, 'https://medium.com/@mnafian/cara-konfigurasi-dns-dengan-baik-dan-benar-menurut-saya-67120056e75b', 10),
(247, 'http://ayu6600.blogspot.com/2017/06/membuat-dns-server-pada-webmin.html', 10),
(248, 'http://www.cronosal.web.id/2016/05/cara-membaca-kecepatan-ram-yang-benar.html', 38),
(249, 'http://oc.jagatreview.com/2016/04/tips-kenali-deteksi-kecepatan-ram-pc-dengan-tepat/', 38),
(250, 'https://inwepo.co/cek-slot-ram-di-pc-laptop-windows-10/', 38),
(251, 'https://www.storania.com/memahami-apa-itu-ttl-di-dns-record-dan-berapa-nilai-ttl-yang-baik/', 38),
(252, 'https://islam.nu.or.id/post/read/95207/dalil-dalil-al-quran-dan-hadits-bahwa-allah-tak-bertempat', 10),
(253, 'https://forums.cpanel.net/threads/rdns-reverse-dns-guide.69349/', 36),
(258, 'https://www.iredmail.org/index.html', 36),
(260, 'https://www.niagahoster.co.id/blog/konfigurasi-awal-pengaturan-vps-centos7/', 16),
(263, 'https://medium.com/@pamungkasjayuda/protect-server-dengan-iptables-fail2ban-b3cb3d4a42b7', 16),
(264, 'https://www.tcpvpn.com/vpn-server-singapore', 36),
(265, 'https://www.thewindowsclub.com/', 39),
(266, 'http://rosa-as.id/komputer/index.php?menu=slide', 40),
(267, 'https://www.youtube.com/watch?list=PLCZlgfAG0GXCnuFmwT-DzURfbYb87CqfJ&v=wa0LTALA46w', 22),
(268, 'https://ilmu-detil.blogspot.com', 8),
(269, 'https://www.centerklik.com', 39),
(273, 'http://www.foreximf.com/blog/broker-forex/cara-memilih-broker-forex-terbaik/', 43),
(274, 'https://www.gkinvest.co.id', 43),
(275, 'https://www.seputarforex.com/belajar/forex/', 36),
(276, 'https://mifx.com/index', 36),
(277, 'https://www.didimax.co.id/pusat-edukasi-gratis-id/cara-memilih-broker-forex-indonesia-terbaik-dan-terpercaya-NDI3NTk3NzQz0', 36),
(278, 'https://www.nesabamedia.com/cara-aktivasi-microsoft-office-2013/', 36),
(279, 'https://docs.microsoft.com/en-us/learn/certifications/azure-fundamentals', 36),
(280, 'https://www.youtube.com/watch?v=2dCkagEBx7Y&feature=emb_rel_end', 22),
(281, 'https://osdn.net', 15),
(282, 'https://fogproject.org/download', 36),
(283, 'https://www.guru99.com', 38),
(284, 'https://www.cyberciti.biz/open-source/awesome-complete-open-source-mail-servers-solutions-for-linux-unix/', 16),
(285, 'https://www.cyberciti.biz/open-source/awesome-chatops-foss-software-for-conversation-driven-development-management/', 44),
(286, 'https://www.cyberciti.biz/open-source/awesome-backup-software-for-linux-unix-osx-windows-systems/', 36),
(287, 'http://www.sparkleshare.org', 36),
(288, 'https://solutionsreview.com/network-monitoring/the-top-17-free-and-open-source-network-monitoring-tools/', 36),
(289, 'https://www.observium.org', 36),
(290, 'https://www.zabbix.com', 36),
(291, 'https://www.seafile.com/en/download/', 36),
(292, 'https://www.nagios.org/projects/nagios-core/', 36),
(293, 'https://www.catalog.update.microsoft.com/Home.aspx', 29),
(294, 'http://wannacrypatch.com', 29),
(295, 'http://azzahracomp.blogspot.com/p/software.html', 10),
(296, 'https://www.itechtics.com', 39),
(297, 'https://opensourceforu.com', 15),
(298, 'https://www.mailcleaner.org', 36),
(299, 'https://4sysops.com/wiki/free-microsoft-ebooks-the/', 38),
(300, 'https://www.linuxhelp.com/', 16),
(301, 'https://linuxconfig.org/', 16),
(302, 'https://ngonoo.com/2019/04/111522/5-aplikasi-android-terbaik-untuk-transfer-file-via-wifi/', 41),
(303, 'https://ngonoo.com/2019/06/214207/aplikasi-terbaik-untuk-mengenkripsi-pesan-di-android/', 41),
(304, 'https://www.flightgear.org/', 42),
(305, 'https://ngonoo.com/2019/08/095433/5-aplikasi-fotografi-terbaik-untuk-android/', 41),
(306, 'https://ngonoo.com/2019/08/124526/5-tool-terbaik-untuk-menganalisis-penggunaan-disk-komputer/', 36),
(307, 'https://ngonoo.com/2019/09/134856/5-game-bertema-bertahan-hidup-terbaik-di-komputer/', 36),
(311, 'http://103.194.171.18/', 47),
(312, 'http://149.56.24.226/', 21),
(313, 'https://www.tecmint.com/', 16),
(315, 'http://206.189.85.218/super-bear-2019/', 21),
(318, 'https://www.youtube.com/channel/UCyyP8FUDjz7YyH1NvWAYuTQ', 23),
(319, 'https://www.tembolok.id/', 38),
(322, 'https://lotabout.me/very-simple/', 26),
(323, 'http://blog.sprabbit.com/hexo-theme-chan/', 26),
(324, 'https://webstack.hclonely.com/', 26),
(325, 'https://phosphorw.github.io/', 26),
(326, 'http://joshgerdes.com/jekyll-uno/', 26),
(327, 'https://jekyller.github.io/PanelCV/', 26),
(328, 'http://wiredcraft.github.io/carte/', 26),
(329, 'https://cupper-hugo-theme.netlify.app/', 26),
(330, 'https://themes.gohugo.io/theme/vncnt-hugo/', 26),
(331, 'https://parmsang.github.io/gatsby-starter-ecommerce/', 26),
(332, 'https://adityatelange.github.io/hugo-PaperMod/l2/', 46),
(333, 'https://themes.gohugo.io//theme/cupper-hugo-theme/', 46),
(334, 'https://themes.gohugo.io/theme/hugo-theme-zen/', 46),
(335, 'https://themes.gohugo.io//theme/hugo-coder/', 46),
(336, 'https://themes.gohugo.io//theme/hugo-theme-console/', 46),
(337, 'https://themes.gohugo.io//theme/hyde-hyde/', 46),
(338, 'https://themes.gohugo.io//theme/hugo-future-imperfect-slim/', 46),
(339, 'https://themes.gohugo.io//theme/hermit/', 46),
(340, 'https://themes.gohugo.io/theme/forty/index.html', 46),
(341, 'https://themes.gohugo.io/theme/vanilla-bootstrap-hugo-theme/', 46),
(342, 'https://themes.gohugo.io//theme/hugo.386/', 46),
(343, 'https://themes.gohugo.io//theme/hugo-coder-portfolio/', 46),
(344, 'https://themes.gohugo.io//theme/hugo-theme-hello-friend-ng/', 46),
(345, 'https://themes.gohugo.io/theme/hugrid/', 46),
(346, 'https://carakode.com/c1', 28),
(347, 'https://kelasprogrammer.com/', 28),
(349, 'https://www.duniailkom.com/', 30);

-- --------------------------------------------------------

--
-- Table structure for table `link2_cat`
--

CREATE TABLE `link2_cat` (
  `cat_id` int(10) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `link2_cat`
--

INSERT INTO `link2_cat` (`cat_id`, `category`) VALUES
(8, 'Web Tut'),
(9, 'Project Insp'),
(10, 'WIP'),
(12, 'Live Chat / Help Desk'),
(13, 'Mikrotik'),
(14, 'Programming'),
(15, 'Opensource'),
(16, '_TUT LINUX'),
(18, '_DATABASE'),
(19, 'Sources'),
(20, 'Online Tools'),
(21, 'FILM'),
(22, 'Youtube'),
(23, 'Hosting'),
(25, 'TEMPLATE'),
(26, 'INSPIRE'),
(28, 'WANT TO BUY'),
(29, 'WINDOWS UPDATE'),
(30, 'TEXT EDITOR'),
(31, 'WINDOWS ERROR'),
(32, 'MS SQL'),
(33, 'MACOS'),
(34, '_VIRTUALIZATION'),
(35, 'LATER'),
(36, 'TESTING'),
(37, '_PROGRAMMING'),
(38, '_TUTS'),
(39, '_AIN1'),
(40, '_SCHOOL'),
(41, '_ANDROID'),
(42, '_GAME'),
(43, '_FOREX'),
(44, '_LATER'),
(45, '_X'),
(46, 'HUGO'),
(47, 'sampah');

-- --------------------------------------------------------

--
-- Table structure for table `link3`
--

CREATE TABLE `link3` (
  `link_id` int(10) NOT NULL,
  `url` varchar(500) NOT NULL,
  `cat_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `link3`
--

INSERT INTO `link3` (`link_id`, `url`, `cat_id`) VALUES
(5, 'https://www.hakkoblogs.com', 39),
(6, 'https://www.taniarascia.com', 8),
(7, 'http://www.pesonagolf.com', 9),
(8, 'https://jalantikus.com/apps/lacak-ponsel/', 10),
(9, 'https://jalantikus.com/apps/hlr-lookup/', 10),
(10, 'https://jalantikus.com/apps/sms-tracker-plus/', 10),
(11, 'https://cssauthor.com/mobile-application-frameworks/', 10),
(12, 'https://www.producthunt.com/alternatives/ckeditor-5', 10),
(13, 'https://1stwebdesigner.com/best-wysiwyg-html-editor/', 10),
(14, 'https://www.jqueryscript.net/tags.php?/data%20table/', 10),
(15, 'https://www.slant.co/options/4840/alternatives/~datatables-alternatives', 10),
(16, 'https://www.cssscript.com', 10),
(17, 'http://ieatcss.com', 8),
(18, 'http://103.253.124.142', 20),
(19, 'https://www.clickdesk.com', 12),
(20, 'https://mikrotikthemes.airpoint.club', 13),
(21, 'https://www.kodingindonesia.com', 37),
(22, 'https://bashooka.com/coding/best-wysiwyg-editors/', 10),
(23, 'https://opensource.com', 15),
(24, 'https://linuxconfig.org', 16),
(26, 'https://viewerjs.org', 10),
(27, 'https://www.phpflow.com/jquery/5-awesome-jquery-pdf-viewer/', 10),
(28, 'https://stackoverflow.com/questions/4894554/pdf-viewer-for-my-web-php', 10),
(29, 'https://github.com/mozilla/pdf.js', 10),
(30, 'https://github.com/ryanshoover/wp-pdf-viewer/blob/master/pdf-viewer.php', 10),
(31, 'https://www.sqlmaestro.com', 18),
(33, 'https://www.sourcecodester.com', 19),
(34, 'https://itsourcecode.com/topics/free-projects', 19),
(35, 'https://fancyapps.com/fancybox/3/', 19),
(36, 'https://phppot.com', 19),
(37, 'https://www.codexworld.com/create-dynamic-image-gallery-jquery-php-mysql/', 10),
(38, 'https://www.codexworld.com/image-gallery-crud-with-php-mysql/', 10),
(39, 'https://tutorialweb.net/source-code-image-gallery-dengan-php-dan-mysql/', 19),
(40, 'http://learningphp.org/php/Create-Image-Gallery-using-PHP-and-MySQL', 19),
(41, 'https://www.zenphoto.org', 19),
(42, 'https://centerkey.com/paradise/', 19),
(43, 'https://www.thefreecountry.com/php/photo-galleries.shtml', 19),
(44, 'https://makitweb.com/make-photo-gallery-from-image-directory-with-php/', 10),
(45, 'https://piwigo.org', 19),
(46, 'https://www.maiangallery.com', 10),
(47, 'http://www.trustfm.net/software/webapps/SimpleFileGallery.php', 10),
(48, 'https://www.formget.com/gallery-php-script/', 19),
(49, 'https://www.iplocation.net', 20),
(50, 'http://mfikri.com/artikel/3-fungsi-join-pada-mysql-yang-wajib-anda-ketahui.html', 10),
(51, 'http://www.mysqltutorial.org/mysql-inner-join.aspx', 10),
(52, 'http://mfikri.com/sources', 19),
(53, 'http://mfikri.com', 8),
(54, 'https://javarevisited.blogspot.com/2012/11/how-to-join-three-tables-in-sql-query-mysql-sqlserver.html', 10),
(55, 'https://www.w3resource.com/mysql/advance-query-in-mysql/inner-join-with-multiple-tables.php', 10),
(56, 'https://openclassrooms.com/en/courses/4191736-design-a-database-with-uml/4222961-perform-selects-with-multiple-tables', 10),
(57, 'https://github.com/jhollingworth/bootstrap-wysihtml5/', 10),
(76, 'https://www.sceditor.com', 30),
(77, 'https://github.com/markitup/1.x/releases', 10),
(78, 'https://michelf.ca/projects/php-markdown/', 10),
(79, 'https://github.com/alohaeditor/Aloha-Editor', 10),
(80, 'http://www.wymeditor.org', 10),
(81, 'https://yabwe.github.io/medium-editor/', 10),
(82, 'http://www.openwebware.com', 10),
(83, 'http://nicedit.com', 10),
(84, 'https://www.skptricks.com/p/php.html', 37),
(85, 'https://github.com/codetrash', 19),
(86, 'https://www.dumetschool.com/blog/text-editor-wysiwyg-terbaik-untuk-website', 8),
(87, 'https://sekolahkoding.com/forum/Bagaimana-Cara-Upload-Image-Dari-Summernote-WYSIWYG-Editor', 8),
(88, 'https://dewankomputer.com/2019/02/22/memasang-text-editor-summernote-wysihtml5-dengan-mudah/', 8),
(89, 'http://mfikri.com/artikel/summernote-upload-image', 8),
(97, 'https://www.pemulungkode.com', 19),
(98, 'https://www.stechies.com/', 38),
(99, 'https://www.sourcecodester.com/', 19),
(100, 'https://gilacoding.com', 39),
(101, 'https://www.ilovefreesoftware.com', 39),
(102, 'https://www.tecmint.com/install-and-configure-ntp-server-client-in-debian/', 16),
(103, 'https://kifarunix.com/setup-ntp-server-using-ntpd-on-debian-10-buster/', 16),
(104, 'https://www.digitalocean.com/community/tutorials/how-to-set-up-time-synchronization-on-debian-9', 16),
(105, 'https://nothinux.id/konfigurasi-ntp-server-di-debian-8/', 16),
(106, 'https://www.kitaadmin.com/2019/01/cara-install-dan-konfigurasi-ntp-server.html', 16),
(107, 'https://wiki.debian.org/NTP', 16),
(108, 'https://linuxconfig.org/phpvirtualbox-installation-on-debian-linux-and-apache2-web-server', 16),
(109, 'https://linuxconfig.org/how-to-install-the-pantheon-desktop-on-debian', 10),
(110, 'http://www.debianadmin.com/ntp-server-and-client-configuration-in-debian.html', 10),
(111, 'https://support.microsoft.com/id-id/help/816042/how-to-configure-an-authoritative-time-server-in-windows-server', 10),
(113, 'https://www.presentationpoint.com', 19),
(116, 'https://support.microsoft.com/id-id/help/2889748/high-memory-usage-by-the-svchost-exe-process-after-you-install-windows', 31),
(117, 'https://whatsabyte.com/featured/svchost-exe-netsvcs-high-cpu/', 31),
(118, 'https://superuser.com/questions/693737/svchost-exe-using-lots-of-memory-slowing-my-pc-down', 31),
(119, 'https://www.wintips.org/how-to-fix-svchost-exe-netsvcs-memory-leak-or-high-cpu-usage-problems/', 31),
(120, 'https://community.spiceworks.com/topic/296808-why-is-svchost-taking-so-much-memory', 31),
(121, 'https://forums.tomshardware.com/threads/svchost-eating-too-much-ram.2795056/', 31),
(128, 'http://eddesign.com.sg/', 26),
(129, 'https://www.lfc.co.id/', 26),
(139, 'https://www.youtube.com/watch?v=PaRYMfJaBzM', 32),
(140, 'https://www.youtube.com/watch?v=4bLRsYgtL-Q', 32),
(141, 'https://www.youtube.com/watch?v=tUiaK5fRH7k', 32),
(142, 'https://www.youtube.com/watch?v=bZX-CwRZE1w', 32),
(143, 'https://www.youtube.com/watch?v=dM4G5C8lMd0', 32),
(144, 'https://www.youtube.com/watch?v=BY-EmHRrbwM', 32),
(145, 'https://www.youtube.com/watch?v=TjmadpWeA_M', 32),
(146, 'https://www.youtube.com/channel/UCvYfBQdMzsWTbNAsgJEC7Ig', 22),
(147, 'https://www.raymond.cc/blog/boot-an-iso-directly-from-the-windows-boot-manager/', 10),
(148, 'https://viewdns.info', 20),
(154, 'http://rully-studio.blogspot.com/2018/05/aplikasi-upload-foto-sederhana.html?m=1', 8),
(155, 'https://www.catalog.update.microsoft.com/Search.aspx?q=security%20monthly%20quality%20rollup%20for%20windows%207', 29),
(157, 'https://esoterictek.blogspot.com/2017/07/how-to-create-file-server-using-zfs-and.html', 10),
(158, 'https://www.marksei.com/howto-virtualization-kvm-centos-7/', 16),
(161, 'https://virt-manager.org', 16),
(162, 'https://www.blackbox.co.uk/gb-gb/page/37929/Solutions/By-Technology/KVM-Switching-And-Extension/Centralised-KVM-AV-Manager-Boxilla/', 16),
(163, 'https://www.itzgeek.com/how-tos/linux/centos-how-tos/install-kvm-qemu-on-centos-7-rhel-7.html', 16),
(164, 'https://www.cyberciti.biz/faq/how-to-install-kvm-on-centos-7-rhel-7-headless-server/', 16),
(165, 'https://www.linux-kvm.org/page/Management_Tools', 16),
(168, 'https://www.lifewire.com/latest-windows-service-packs-updates-2624595', 29),
(170, 'https://www.rajaputramedia.com/artikel/cara-menggunakan-ckeditor-di-php.php', 30),
(171, 'http://ecodingers.blogspot.com/2016/11/membuat-form-berita-dengan-tinymce_52.html', 30),
(172, 'https://github.com/summernote/summernote/issues/1529', 30),
(173, 'https://github.com/summernote/django-summernote/issues/127', 30),
(174, 'https://alloyeditor.com', 30),
(175, 'https://websitebaker.org/pages/en/home.php', 30),
(176, 'http://getcontenttools.com', 30),
(177, 'https://quilljs.com', 30),
(178, 'https://trix-editor.org', 30),
(179, 'https://automad.org', 19),
(180, 'https://flextype.org/en', 19),
(181, 'https://computingforgeeks.com', 16),
(182, 'https://www.nicksherlock.com/2017/10/installing-macos-high-sierra-on-proxmox-5/', 33),
(184, 'https://getintopc.com/softwares/operating-systems/niresh-macos-high-sierra-hackintosh-dmg-free-download-4841801/', 33),
(186, 'https://getintopc.com/softwares/operating-systems/niresh-mojave-hackintosh-dmg-free-download-1703285/', 33),
(187, 'https://getintopc.com/softwares/operating-systems/mac-os-mojave-10-14-1-vmware-image-free-download/', 33),
(188, 'https://getintopc.com/softwares/operating-systems/macos-sierra-v10-12-vmware-image-free-download/', 33),
(189, 'https://getintopc.com/softwares/operating-systems/mac-os-x-mountain-lion-free-download/', 33),
(200, 'https://gerakanopensource.wordpress.com/2017/01/31/download-vmware-vsphere-6-5/', 34),
(201, 'http://www.vmwarearena.com/vsphere-6-0-download-free-esxi-6-0-license-keys/', 34),
(204, 'https://www.virten.net/2018/05/free-esxi-6-7-how-to-download-and-get-license-keys/', 34),
(205, 'https://www.mazterize.com/vmware-vsphere-6-0-full-keygen.html', 34),
(206, 'https://computingforgeeks.com/install-phpmyadmin-with-apache-on-debian-10-buster/', 16),
(207, 'https://hydrasky.com', 39),
(213, 'https://www.didimax.co.id', 43),
(218, 'https://www.makeuseof.com', 39),
(220, 'https://batamtransportationreza.com', 9),
(221, 'http://batamtransportationtour.com', 9),
(222, 'https://musaamin.web.id/cara-install-ftp-server-dengan-vsftpd-di-debian-9-server/', 16),
(223, 'https://musaamin.web.id/cara-install-runcloud-di-vps/', 10),
(232, 'https://www.cloudsigma.com/cloud-servers/virtual-private-server-vps-hosting/', 36),
(233, 'http://www.instafree.com/free-vps.php', 36),
(235, 'https://www.accuwebhosting.com/vps-hosting/windows/free-vps', 36),
(244, 'https://www.mawan.net/2018/12/04/cara-setting-slave-dns/', 10),
(245, 'https://medium.com/@mnafian/cara-konfigurasi-dns-dengan-baik-dan-benar-menurut-saya-67120056e75b', 10),
(247, 'http://ayu6600.blogspot.com/2017/06/membuat-dns-server-pada-webmin.html', 10),
(248, 'http://www.cronosal.web.id/2016/05/cara-membaca-kecepatan-ram-yang-benar.html', 38),
(249, 'http://oc.jagatreview.com/2016/04/tips-kenali-deteksi-kecepatan-ram-pc-dengan-tepat/', 38),
(250, 'https://inwepo.co/cek-slot-ram-di-pc-laptop-windows-10/', 38),
(251, 'https://www.storania.com/memahami-apa-itu-ttl-di-dns-record-dan-berapa-nilai-ttl-yang-baik/', 38),
(252, 'https://islam.nu.or.id/post/read/95207/dalil-dalil-al-quran-dan-hadits-bahwa-allah-tak-bertempat', 10),
(253, 'https://forums.cpanel.net/threads/rdns-reverse-dns-guide.69349/', 36),
(258, 'https://www.iredmail.org/index.html', 36),
(260, 'https://www.niagahoster.co.id/blog/konfigurasi-awal-pengaturan-vps-centos7/', 16),
(263, 'https://medium.com/@pamungkasjayuda/protect-server-dengan-iptables-fail2ban-b3cb3d4a42b7', 16),
(264, 'https://www.tcpvpn.com/vpn-server-singapore', 36),
(265, 'https://www.thewindowsclub.com/', 39),
(266, 'http://rosa-as.id/komputer/index.php?menu=slide', 40),
(267, 'https://www.youtube.com/watch?list=PLCZlgfAG0GXCnuFmwT-DzURfbYb87CqfJ&v=wa0LTALA46w', 22),
(268, 'https://ilmu-detil.blogspot.com', 8),
(269, 'https://www.centerklik.com', 39),
(273, 'http://www.foreximf.com/blog/broker-forex/cara-memilih-broker-forex-terbaik/', 43),
(274, 'https://www.gkinvest.co.id', 43),
(275, 'https://www.seputarforex.com/belajar/forex/', 36),
(276, 'https://mifx.com/index', 36),
(277, 'https://www.didimax.co.id/pusat-edukasi-gratis-id/cara-memilih-broker-forex-indonesia-terbaik-dan-terpercaya-NDI3NTk3NzQz0', 36),
(278, 'https://www.nesabamedia.com/cara-aktivasi-microsoft-office-2013/', 36),
(279, 'https://docs.microsoft.com/en-us/learn/certifications/azure-fundamentals', 36),
(280, 'https://www.youtube.com/watch?v=2dCkagEBx7Y&feature=emb_rel_end', 22),
(281, 'https://osdn.net', 15),
(282, 'https://fogproject.org/download', 36),
(283, 'https://www.guru99.com', 38),
(284, 'https://www.cyberciti.biz/open-source/awesome-complete-open-source-mail-servers-solutions-for-linux-unix/', 16),
(285, 'https://www.cyberciti.biz/open-source/awesome-chatops-foss-software-for-conversation-driven-development-management/', 44),
(286, 'https://www.cyberciti.biz/open-source/awesome-backup-software-for-linux-unix-osx-windows-systems/', 36),
(287, 'http://www.sparkleshare.org', 36),
(288, 'https://solutionsreview.com/network-monitoring/the-top-17-free-and-open-source-network-monitoring-tools/', 36),
(289, 'https://www.observium.org', 36),
(290, 'https://www.zabbix.com', 36),
(291, 'https://www.seafile.com/en/download/', 36),
(292, 'https://www.nagios.org/projects/nagios-core/', 36),
(293, 'https://www.catalog.update.microsoft.com/Home.aspx', 29),
(294, 'http://wannacrypatch.com', 29),
(295, 'http://azzahracomp.blogspot.com/p/software.html', 10),
(296, 'https://www.itechtics.com', 39),
(297, 'https://opensourceforu.com', 15),
(298, 'https://www.mailcleaner.org', 36),
(299, 'https://4sysops.com/wiki/free-microsoft-ebooks-the/', 38),
(300, 'https://www.linuxhelp.com/', 16),
(301, 'https://linuxconfig.org/', 16),
(302, 'https://ngonoo.com/2019/04/111522/5-aplikasi-android-terbaik-untuk-transfer-file-via-wifi/', 41),
(303, 'https://ngonoo.com/2019/06/214207/aplikasi-terbaik-untuk-mengenkripsi-pesan-di-android/', 41),
(304, 'https://www.flightgear.org/', 42),
(305, 'https://ngonoo.com/2019/08/095433/5-aplikasi-fotografi-terbaik-untuk-android/', 41),
(306, 'https://ngonoo.com/2019/08/124526/5-tool-terbaik-untuk-menganalisis-penggunaan-disk-komputer/', 36),
(307, 'https://ngonoo.com/2019/09/134856/5-game-bertema-bertahan-hidup-terbaik-di-komputer/', 36),
(311, 'http://103.194.171.18/', 21),
(312, 'http://149.56.24.226/', 21),
(313, 'https://www.tecmint.com/', 16),
(314, 'https://www.youtube.com/watch?v=DnY8GhvTIlM', 45),
(315, 'http://206.189.85.218/super-bear-2019/', 21),
(318, 'https://www.youtube.com/channel/UCyyP8FUDjz7YyH1NvWAYuTQ', 17),
(319, 'https://www.tembolok.id/', 38),
(322, 'https://lotabout.me/very-simple/', 26),
(323, 'http://blog.sprabbit.com/hexo-theme-chan/', 26),
(324, 'https://webstack.hclonely.com/', 26),
(325, 'https://phosphorw.github.io/', 26),
(326, 'http://joshgerdes.com/jekyll-uno/', 26),
(327, 'https://jekyller.github.io/PanelCV/', 26),
(328, 'http://wiredcraft.github.io/carte/', 26),
(329, 'https://cupper-hugo-theme.netlify.app/', 26),
(330, 'https://themes.gohugo.io/theme/vncnt-hugo/', 26),
(331, 'https://parmsang.github.io/gatsby-starter-ecommerce/', 26),
(332, 'https://adityatelange.github.io/hugo-PaperMod/l2/', 46),
(333, 'https://themes.gohugo.io//theme/cupper-hugo-theme/', 46),
(334, 'https://themes.gohugo.io/theme/hugo-theme-zen/', 46),
(335, 'https://themes.gohugo.io//theme/hugo-coder/', 46),
(336, 'https://themes.gohugo.io//theme/hugo-theme-console/', 46),
(337, 'https://themes.gohugo.io//theme/hyde-hyde/', 46),
(338, 'https://themes.gohugo.io//theme/hugo-future-imperfect-slim/', 46),
(339, 'https://themes.gohugo.io//theme/hermit/', 46),
(340, 'https://themes.gohugo.io/theme/forty/index.html', 46),
(341, 'https://themes.gohugo.io/theme/vanilla-bootstrap-hugo-theme/', 46),
(342, 'https://themes.gohugo.io//theme/hugo.386/', 46),
(343, 'https://themes.gohugo.io//theme/hugo-coder-portfolio/', 46),
(344, 'https://themes.gohugo.io//theme/hugo-theme-hello-friend-ng/', 46),
(345, 'https://themes.gohugo.io/theme/hugrid/', 46);

-- --------------------------------------------------------

--
-- Table structure for table `link3_cat`
--

CREATE TABLE `link3_cat` (
  `cat_id` int(10) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `link3_cat`
--

INSERT INTO `link3_cat` (`cat_id`, `category`) VALUES
(8, 'Web Tut'),
(9, 'Project Insp'),
(10, 'WIP'),
(11, 'CCTV'),
(12, 'Live Chat / Help Desk'),
(13, 'Mikrotik'),
(14, 'Programming'),
(15, 'Opensource'),
(16, '_TUT LINUX'),
(17, 'Download'),
(18, '_DATABASE'),
(19, 'Sources'),
(20, 'Online Tools'),
(21, 'FILM'),
(22, 'Youtube'),
(23, 'Hosting'),
(25, 'TEMPLATE'),
(26, 'INSPIRE'),
(28, 'WANT TO BUY'),
(29, 'WINDOWS UPDATE'),
(30, 'TEXT EDITOR'),
(31, 'WINDOWS ERROR'),
(32, 'MS SQL'),
(33, 'MACOS'),
(34, '_VIRTUALIZATION'),
(35, 'LATER'),
(36, 'TESTING'),
(37, '_PROGRAMMING'),
(38, '_TUTS'),
(39, '_AIN1'),
(40, '_SCHOOL'),
(41, '_ANDROID'),
(42, '_GAME'),
(43, '_FOREX'),
(44, '_LATER'),
(45, '_X'),
(46, 'HUGO');

-- --------------------------------------------------------

--
-- Table structure for table `links`
--

CREATE TABLE `links` (
  `link_id` int(10) NOT NULL,
  `url` varchar(500) NOT NULL,
  `cat_id` int(10) NOT NULL,
  `des` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `links`
--

INSERT INTO `links` (`link_id`, `url`, `cat_id`, `des`) VALUES
(5, 'https://www.hakkoblogs.com', 39, 'Ain1x'),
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
(21, 'https://www.kodingindonesia.com', 37, 'programming\r\n'),
(22, 'https://bashooka.com/coding/best-wysiwyg-editors/', 10, 'wip'),
(23, 'https://opensource.com', 15, 'opensource'),
(24, 'https://linuxconfig.org', 16, 'Config'),
(26, 'https://viewerjs.org', 10, 'pdf'),
(27, 'https://www.phpflow.com/jquery/5-awesome-jquery-pdf-viewer/', 10, 'pdf'),
(28, 'https://stackoverflow.com/questions/4894554/pdf-viewer-for-my-web-php', 10, 'pdf'),
(29, 'https://github.com/mozilla/pdf.js', 10, 'pdf'),
(30, 'https://github.com/ryanshoover/wp-pdf-viewer/blob/master/pdf-viewer.php', 10, 'sdf'),
(31, 'https://www.sqlmaestro.com', 18, 'sql'),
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
(76, 'https://www.sceditor.com', 30, 's'),
(77, 'https://github.com/markitup/1.x/releases', 10, 's'),
(78, 'https://michelf.ca/projects/php-markdown/', 10, 's'),
(79, 'https://github.com/alohaeditor/Aloha-Editor', 10, 's'),
(80, 'http://www.wymeditor.org', 10, 'd'),
(81, 'https://yabwe.github.io/medium-editor/', 10, 's'),
(82, 'http://www.openwebware.com', 10, 's'),
(83, 'http://nicedit.com', 10, 's'),
(84, 'https://www.skptricks.com/p/php.html', 37, 's'),
(85, 'https://github.com/codetrash', 19, 's'),
(86, 'https://www.dumetschool.com/blog/text-editor-wysiwyg-terbaik-untuk-website', 8, 's'),
(87, 'https://sekolahkoding.com/forum/Bagaimana-Cara-Upload-Image-Dari-Summernote-WYSIWYG-Editor', 8, 's'),
(88, 'https://dewankomputer.com/2019/02/22/memasang-text-editor-summernote-wysihtml5-dengan-mudah/', 8, 's'),
(89, 'http://mfikri.com/artikel/summernote-upload-image', 8, 's'),
(97, 'https://www.pemulungkode.com', 19, 's'),
(98, 'https://www.stechies.com/', 38, 's'),
(99, 'https://www.sourcecodester.com/', 19, 'S'),
(100, 'https://gilacoding.com', 39, 's'),
(101, 'https://www.ilovefreesoftware.com', 39, 's'),
(102, 'https://www.tecmint.com/install-and-configure-ntp-server-client-in-debian/', 16, 's'),
(103, 'https://kifarunix.com/setup-ntp-server-using-ntpd-on-debian-10-buster/', 16, 's'),
(104, 'https://www.digitalocean.com/community/tutorials/how-to-set-up-time-synchronization-on-debian-9', 16, 's'),
(105, 'https://nothinux.id/konfigurasi-ntp-server-di-debian-8/', 16, 's'),
(106, 'https://www.kitaadmin.com/2019/01/cara-install-dan-konfigurasi-ntp-server.html', 16, 's'),
(107, 'https://wiki.debian.org/NTP', 16, 's'),
(108, 'https://linuxconfig.org/phpvirtualbox-installation-on-debian-linux-and-apache2-web-server', 16, 's'),
(109, 'https://linuxconfig.org/how-to-install-the-pantheon-desktop-on-debian', 10, 's'),
(110, 'http://www.debianadmin.com/ntp-server-and-client-configuration-in-debian.html', 10, 's'),
(111, 'https://support.microsoft.com/id-id/help/816042/how-to-configure-an-authoritative-time-server-in-windows-server', 10, 's'),
(113, 'https://www.presentationpoint.com', 19, 's'),
(116, 'https://support.microsoft.com/id-id/help/2889748/high-memory-usage-by-the-svchost-exe-process-after-you-install-windows', 31, 's'),
(117, 'https://whatsabyte.com/featured/svchost-exe-netsvcs-high-cpu/', 31, 's'),
(118, 'https://superuser.com/questions/693737/svchost-exe-using-lots-of-memory-slowing-my-pc-down', 31, 's'),
(119, 'https://www.wintips.org/how-to-fix-svchost-exe-netsvcs-memory-leak-or-high-cpu-usage-problems/', 31, 'd\r\n'),
(120, 'https://community.spiceworks.com/topic/296808-why-is-svchost-taking-so-much-memory', 31, 'd'),
(121, 'https://forums.tomshardware.com/threads/svchost-eating-too-much-ram.2795056/', 31, 's'),
(128, 'http://eddesign.com.sg/', 26, 's'),
(129, 'https://www.lfc.co.id/', 26, 's'),
(139, 'https://www.youtube.com/watch?v=PaRYMfJaBzM', 32, 's'),
(140, 'https://www.youtube.com/watch?v=4bLRsYgtL-Q', 32, 's'),
(141, 'https://www.youtube.com/watch?v=tUiaK5fRH7k', 32, 's'),
(142, 'https://www.youtube.com/watch?v=bZX-CwRZE1w', 32, 's'),
(143, 'https://www.youtube.com/watch?v=dM4G5C8lMd0', 32, 's'),
(144, 'https://www.youtube.com/watch?v=BY-EmHRrbwM', 32, 's'),
(145, 'https://www.youtube.com/watch?v=TjmadpWeA_M', 32, 's'),
(146, 'https://www.youtube.com/channel/UCvYfBQdMzsWTbNAsgJEC7Ig', 22, 's'),
(147, 'https://www.raymond.cc/blog/boot-an-iso-directly-from-the-windows-boot-manager/', 10, 'd'),
(148, 'https://viewdns.info', 20, 'ok'),
(154, 'http://rully-studio.blogspot.com/2018/05/aplikasi-upload-foto-sederhana.html?m=1', 8, 'W'),
(155, 'https://www.catalog.update.microsoft.com/Search.aspx?q=security%20monthly%20quality%20rollup%20for%20windows%207', 29, 's'),
(157, 'https://esoterictek.blogspot.com/2017/07/how-to-create-file-server-using-zfs-and.html', 10, 's'),
(158, 'https://www.marksei.com/howto-virtualization-kvm-centos-7/', 16, 's'),
(161, 'https://virt-manager.org', 16, 's'),
(162, 'https://www.blackbox.co.uk/gb-gb/page/37929/Solutions/By-Technology/KVM-Switching-And-Extension/Centralised-KVM-AV-Manager-Boxilla/', 16, 's'),
(163, 'https://www.itzgeek.com/how-tos/linux/centos-how-tos/install-kvm-qemu-on-centos-7-rhel-7.html', 16, 's'),
(164, 'https://www.cyberciti.biz/faq/how-to-install-kvm-on-centos-7-rhel-7-headless-server/', 16, 's'),
(165, 'https://www.linux-kvm.org/page/Management_Tools', 16, 's'),
(168, 'https://www.lifewire.com/latest-windows-service-packs-updates-2624595', 29, 's'),
(170, 'https://www.rajaputramedia.com/artikel/cara-menggunakan-ckeditor-di-php.php', 30, 'N'),
(171, 'http://ecodingers.blogspot.com/2016/11/membuat-form-berita-dengan-tinymce_52.html', 30, 's'),
(172, 'https://github.com/summernote/summernote/issues/1529', 30, 's'),
(173, 'https://github.com/summernote/django-summernote/issues/127', 30, 's'),
(174, 'https://alloyeditor.com', 30, 's'),
(175, 'https://websitebaker.org/pages/en/home.php', 30, 's'),
(176, 'http://getcontenttools.com', 30, 's'),
(177, 'https://quilljs.com', 30, 's'),
(178, 'https://trix-editor.org', 30, 's'),
(179, 'https://automad.org', 19, 's'),
(180, 'https://flextype.org/en', 19, 's'),
(181, 'https://computingforgeeks.com', 16, '3'),
(182, 'https://www.nicksherlock.com/2017/10/installing-macos-high-sierra-on-proxmox-5/', 33, 's'),
(184, 'https://getintopc.com/softwares/operating-systems/niresh-macos-high-sierra-hackintosh-dmg-free-download-4841801/', 33, 's'),
(186, 'https://getintopc.com/softwares/operating-systems/niresh-mojave-hackintosh-dmg-free-download-1703285/', 33, 's'),
(187, 'https://getintopc.com/softwares/operating-systems/mac-os-mojave-10-14-1-vmware-image-free-download/', 33, 's'),
(188, 'https://getintopc.com/softwares/operating-systems/macos-sierra-v10-12-vmware-image-free-download/', 33, 's'),
(189, 'https://getintopc.com/softwares/operating-systems/mac-os-x-mountain-lion-free-download/', 33, 's'),
(200, 'https://gerakanopensource.wordpress.com/2017/01/31/download-vmware-vsphere-6-5/', 34, 's'),
(201, 'http://www.vmwarearena.com/vsphere-6-0-download-free-esxi-6-0-license-keys/', 34, 's'),
(204, 'https://www.virten.net/2018/05/free-esxi-6-7-how-to-download-and-get-license-keys/', 34, 's'),
(205, 'https://www.mazterize.com/vmware-vsphere-6-0-full-keygen.html', 34, 's'),
(206, 'https://computingforgeeks.com/install-phpmyadmin-with-apache-on-debian-10-buster/', 16, 's'),
(207, 'https://hydrasky.com', 39, 's'),
(213, 'https://www.didimax.co.id', 43, 'f'),
(218, 'https://www.makeuseof.com', 39, 'a'),
(220, 'https://batamtransportationreza.com', 9, 's'),
(221, 'http://batamtransportationtour.com', 9, 's'),
(222, 'https://musaamin.web.id/cara-install-ftp-server-dengan-vsftpd-di-debian-9-server/', 16, 's'),
(223, 'https://musaamin.web.id/cara-install-runcloud-di-vps/', 10, 's'),
(232, 'https://www.cloudsigma.com/cloud-servers/virtual-private-server-vps-hosting/', 36, 'vps'),
(233, 'http://www.instafree.com/free-vps.php', 36, 'vps'),
(235, 'https://www.accuwebhosting.com/vps-hosting/windows/free-vps', 36, 'd'),
(244, 'https://www.mawan.net/2018/12/04/cara-setting-slave-dns/', 10, 's'),
(245, 'https://medium.com/@mnafian/cara-konfigurasi-dns-dengan-baik-dan-benar-menurut-saya-67120056e75b', 10, 'd'),
(247, 'http://ayu6600.blogspot.com/2017/06/membuat-dns-server-pada-webmin.html', 10, 's'),
(248, 'http://www.cronosal.web.id/2016/05/cara-membaca-kecepatan-ram-yang-benar.html', 38, 'h'),
(249, 'http://oc.jagatreview.com/2016/04/tips-kenali-deteksi-kecepatan-ram-pc-dengan-tepat/', 38, 'h'),
(250, 'https://inwepo.co/cek-slot-ram-di-pc-laptop-windows-10/', 38, 'h'),
(251, 'https://www.storania.com/memahami-apa-itu-ttl-di-dns-record-dan-berapa-nilai-ttl-yang-baik/', 38, 's'),
(252, 'https://islam.nu.or.id/post/read/95207/dalil-dalil-al-quran-dan-hadits-bahwa-allah-tak-bertempat', 10, 's'),
(253, 'https://forums.cpanel.net/threads/rdns-reverse-dns-guide.69349/', 36, 'ptr'),
(258, 'https://www.iredmail.org/index.html', 36, 's'),
(260, 'https://www.niagahoster.co.id/blog/konfigurasi-awal-pengaturan-vps-centos7/', 16, 's'),
(263, 'https://medium.com/@pamungkasjayuda/protect-server-dengan-iptables-fail2ban-b3cb3d4a42b7', 16, 'w'),
(264, 'https://www.tcpvpn.com/vpn-server-singapore', 36, 'vpn'),
(265, 'https://www.thewindowsclub.com/', 39, 's'),
(266, 'http://rosa-as.id/komputer/index.php?menu=slide', 40, 's'),
(267, 'https://www.youtube.com/watch?list=PLCZlgfAG0GXCnuFmwT-DzURfbYb87CqfJ&v=wa0LTALA46w', 22, 'php'),
(268, 'https://ilmu-detil.blogspot.com', 8, 'w'),
(269, 'https://www.centerklik.com', 39, 'd'),
(273, 'http://www.foreximf.com/blog/broker-forex/cara-memilih-broker-forex-terbaik/', 43, 's'),
(274, 'https://www.gkinvest.co.id', 43, 'd'),
(275, 'https://www.seputarforex.com/belajar/forex/', 36, 'd'),
(276, 'https://mifx.com/index', 36, 's'),
(277, 'https://www.didimax.co.id/pusat-edukasi-gratis-id/cara-memilih-broker-forex-indonesia-terbaik-dan-terpercaya-NDI3NTk3NzQz0', 36, 'd'),
(278, 'https://www.nesabamedia.com/cara-aktivasi-microsoft-office-2013/', 36, 'w'),
(279, 'https://docs.microsoft.com/en-us/learn/certifications/azure-fundamentals', 36, 's'),
(280, 'https://www.youtube.com/watch?v=2dCkagEBx7Y&feature=emb_rel_end', 22, 's'),
(281, 'https://osdn.net', 15, 's'),
(282, 'https://fogproject.org/download', 36, 's'),
(283, 'https://www.guru99.com', 38, 's'),
(284, 'https://www.cyberciti.biz/open-source/awesome-complete-open-source-mail-servers-solutions-for-linux-unix/', 16, 'x'),
(285, 'https://www.cyberciti.biz/open-source/awesome-chatops-foss-software-for-conversation-driven-development-management/', 44, 's'),
(286, 'https://www.cyberciti.biz/open-source/awesome-backup-software-for-linux-unix-osx-windows-systems/', 36, 's'),
(287, 'http://www.sparkleshare.org', 36, 'd'),
(288, 'https://solutionsreview.com/network-monitoring/the-top-17-free-and-open-source-network-monitoring-tools/', 36, 's'),
(289, 'https://www.observium.org', 36, 's'),
(290, 'https://www.zabbix.com', 36, 's'),
(291, 'https://www.seafile.com/en/download/', 36, 'd'),
(292, 'https://www.nagios.org/projects/nagios-core/', 36, 's'),
(293, 'https://www.catalog.update.microsoft.com/Home.aspx', 29, 's'),
(294, 'http://wannacrypatch.com', 29, 's'),
(295, 'http://azzahracomp.blogspot.com/p/software.html', 10, 's'),
(296, 'https://www.itechtics.com', 39, 's'),
(297, 'https://opensourceforu.com', 15, 's'),
(298, 'https://www.mailcleaner.org', 36, 's'),
(299, 'https://4sysops.com/wiki/free-microsoft-ebooks-the/', 38, 's'),
(300, 'https://www.linuxhelp.com/', 16, 's'),
(301, 'https://linuxconfig.org/', 16, 's'),
(302, 'https://ngonoo.com/2019/04/111522/5-aplikasi-android-terbaik-untuk-transfer-file-via-wifi/', 41, 'Q'),
(303, 'https://ngonoo.com/2019/06/214207/aplikasi-terbaik-untuk-mengenkripsi-pesan-di-android/', 41, 'Msg'),
(304, 'https://www.flightgear.org/', 42, 'Gm'),
(305, 'https://ngonoo.com/2019/08/095433/5-aplikasi-fotografi-terbaik-untuk-android/', 41, 'S'),
(306, 'https://ngonoo.com/2019/08/124526/5-tool-terbaik-untuk-menganalisis-penggunaan-disk-komputer/', 36, 'Teat'),
(307, 'https://ngonoo.com/2019/09/134856/5-game-bertema-bertahan-hidup-terbaik-di-komputer/', 36, 'T'),
(311, 'http://103.194.171.18/', 21, 'x'),
(312, 'http://149.56.24.226/', 21, 's'),
(313, 'https://www.tecmint.com/', 16, 'Tutorial Linux'),
(314, 'https://www.youtube.com/watch?v=DnY8GhvTIlM', 45, 'd'),
(315, 'http://206.189.85.218/super-bear-2019/', 21, 's'),
(318, 'https://www.youtube.com/channel/UCyyP8FUDjz7YyH1NvWAYuTQ', 17, 's'),
(319, 'https://www.tembolok.id/', 38, 'Ai1'),
(322, 'https://lotabout.me/very-simple/', 26, 'a'),
(323, 'http://blog.sprabbit.com/hexo-theme-chan/', 26, 'w'),
(324, 'https://webstack.hclonely.com/', 26, 'a'),
(325, 'https://phosphorw.github.io/', 26, '9'),
(326, 'http://joshgerdes.com/jekyll-uno/', 26, 's'),
(327, 'https://jekyller.github.io/PanelCV/', 26, 's'),
(328, 'http://wiredcraft.github.io/carte/', 26, 's'),
(329, 'https://cupper-hugo-theme.netlify.app/', 26, 's'),
(330, 'https://themes.gohugo.io/theme/vncnt-hugo/', 26, 's'),
(331, 'https://parmsang.github.io/gatsby-starter-ecommerce/', 26, 's'),
(332, 'https://adityatelange.github.io/hugo-PaperMod/l2/', 46, 'h'),
(333, 'https://themes.gohugo.io//theme/cupper-hugo-theme/', 46, 'd'),
(334, 'https://themes.gohugo.io/theme/hugo-theme-zen/', 46, 's'),
(335, 'https://themes.gohugo.io//theme/hugo-coder/', 46, 's'),
(336, 'https://themes.gohugo.io//theme/hugo-theme-console/', 46, 's'),
(337, 'https://themes.gohugo.io//theme/hyde-hyde/', 46, 's'),
(338, 'https://themes.gohugo.io//theme/hugo-future-imperfect-slim/', 46, 's'),
(339, 'https://themes.gohugo.io//theme/hermit/', 46, 's'),
(340, 'https://themes.gohugo.io/theme/forty/index.html', 46, 's'),
(341, 'https://themes.gohugo.io/theme/vanilla-bootstrap-hugo-theme/', 46, 's'),
(342, 'https://themes.gohugo.io//theme/hugo.386/', 46, 's'),
(343, 'https://themes.gohugo.io//theme/hugo-coder-portfolio/', 46, 's'),
(344, 'https://themes.gohugo.io//theme/hugo-theme-hello-friend-ng/', 46, '3'),
(345, 'https://themes.gohugo.io/theme/hugrid/', 46, 'g');

-- --------------------------------------------------------

--
-- Table structure for table `links_cat`
--

CREATE TABLE `links_cat` (
  `cat_id` int(10) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `links_cat`
--

INSERT INTO `links_cat` (`cat_id`, `category`) VALUES
(8, 'Web Tut'),
(9, 'Project Insp'),
(10, 'WIP'),
(11, 'CCTV'),
(12, 'Live Chat / Help Desk'),
(13, 'Mikrotik'),
(14, 'Programming'),
(15, 'Opensource'),
(16, '_TUT LINUX'),
(17, 'Download'),
(18, '_DATABASE'),
(19, 'Sources'),
(20, 'Online Tools'),
(21, 'FILM'),
(22, 'Youtube'),
(23, 'Hosting'),
(25, 'TEMPLATE'),
(26, 'INSPIRE'),
(28, 'WANT TO BUY'),
(29, 'WINDOWS UPDATE'),
(30, 'TEXT EDITOR'),
(31, 'WINDOWS ERROR'),
(32, 'MS SQL'),
(33, 'MACOS'),
(34, '_VIRTUALIZATION'),
(35, 'LATER'),
(36, 'TESTING'),
(37, '_PROGRAMMING'),
(38, '_TUTS'),
(39, '_AIN1'),
(40, '_SCHOOL'),
(41, '_ANDROID'),
(42, '_GAME'),
(43, '_FOREX'),
(44, '_LATER'),
(45, '_X'),
(46, 'HUGO');

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `option_id` int(5) NOT NULL,
  `web_title` varchar(100) NOT NULL,
  `web_description` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`option_id`, `web_title`, `web_description`) VALUES
(1, 'y-z', 'Personal Website');

-- --------------------------------------------------------

--
-- Table structure for table `page`
--

CREATE TABLE `page` (
  `page_id` int(11) NOT NULL,
  `page_name` varchar(20) NOT NULL,
  `page_url` varchar(200) NOT NULL,
  `page_desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `page`
--

INSERT INTO `page` (`page_id`, `page_name`, `page_url`, `page_desc`) VALUES
(28, 'Page 1', 'page1', 'Page 1'),
(29, 'Page 2', 'page2', 'Page 2'),
(30, 'Page 3', 'page3', 'Page 3');

-- --------------------------------------------------------

--
-- Table structure for table `post_category`
--

CREATE TABLE `post_category` (
  `cat_id` int(5) NOT NULL,
  `category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `post_category`
--

INSERT INTO `post_category` (`cat_id`, `category`) VALUES
(6, 'WiFi'),
(7, 'Server'),
(10, 'Testing'),
(11, 'PHP'),
(12, 'GIH-VM'),
(13, 'LAB');

-- --------------------------------------------------------

--
-- Table structure for table `post_content`
--

CREATE TABLE `post_content` (
  `post_id` int(5) NOT NULL,
  `post_title` varchar(200) NOT NULL,
  `cat_id` int(5) NOT NULL,
  `post_content` text NOT NULL,
  `post_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `post_content`
--

INSERT INTO `post_content` (`post_id`, `post_title`, `cat_id`, `post_content`, `post_date`) VALUES
(13, '20GHZ & 40GHZ', 6, '<h2 style=\"box-sizing: inherit; font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; line-height: 48px; color: rgb(14, 16, 21); margin-top: 0px; margin-bottom: 24px; font-size: 40px; clear: both; padding: 0px;\">How to Choose 20 or 40 Mhz?</h2><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">The answer is it depends on the devices that you have in your house. The answer lies closely with the type of radio broadcasting that you have chosen. The strategy to figure out the best radio broadcast can be found with out&nbsp;<a href=\"https://routerguide.net/choosing-2-4-ghz-vs-5-ghz-wifi-how-to-improve-wifi-network-performance/\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">2.4 ghz vs 5 ghz wireless</a>&nbsp;guide.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">When You Should Use 20 Mhz for Channel Width?</strong><br style=\"box-sizing: inherit;\">If you use 2.4 Ghz broadcasting radio, you should use 20 Mhz for the channel width. The simple reason is that 20 Mhz is really a supportive measure for your older devices. Using 20 Mhz on a 5 Ghz radio setting defeats the purpose of actually using 5 Ghz radio setting.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">The only exception is that you somehow has a devices that support 5 Ghz broadcasting while only accepting a 20 Mhz bandwidth, however that is fairly uncommon. But if that does happen, see if your router supports duo bandwidth for both 20 Mhz and 40 Mhz.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">When You Should Use 40 Mhz for Channel Width?<br style=\"box-sizing: inherit;\">If you use 5 Ghz broadcasting radio, the chances are that your network is only consisted of the latest devices that support 802.11n. This is when you should use the 40 Mhz bandwidth.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">When You Should Use Combination of 20 / 40 Mhz Combination.<br style=\"box-sizing: inherit;\">Only use 20 Mhz / 40 Mhz combination if one of your devices require it. If not, just set it to 40 Mhz.</p><h2 style=\"box-sizing: inherit; font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; line-height: 48px; color: rgb(14, 16, 21); margin-top: 0px; margin-bottom: 24px; font-size: 40px; clear: both; padding: 0px;\">How to Control Channel</h2><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">For 20 Mhz broadcasting with 2.4 Ghz</strong><br style=\"box-sizing: inherit;\">The best channel band to use are 1, 6, 11</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">For 40 Mhz broadcasting with 2.4 Ghz</strong><br style=\"box-sizing: inherit;\">The best channel band to use are 3, 11</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">For 20 Mhz broadcasting with 5 Ghz</strong><br style=\"box-sizing: inherit;\">You should use 40 Mhz instead of 20 Mhz, or use combination if your device needs it and the router supports it.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><strong style=\"box-sizing: inherit; font-weight: bold;\">For 40 Mhz broadcasting with 2.4 Ghz</strong><br style=\"box-sizing: inherit;\">Any channel with the least amount of interference will do. The chances are you are free to use any channels. Consider using the auto function so that when your router can auto adjust for the best channel to use.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Pilih 20MHz atau 40Mhz? Jawabannya adalah tergantung pada kemampuan perangkat router yang Anda miliki, karena hal tersebut terletak dekat dengan jenis wireless router yang telah Anda pilih. Apakah perangkat Anda mendukung frekuensi 2,4GHz dan 5GHz, atau hanya mendukung salah satunya? Berikut ini adalah tips router wifi</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Bagaimana cara setting yang terbaik, ketika Anda menggunakan 20MHz untuk channel lebar? Jika Anda menggunakan frekuensi wifi 2.4 GHz, maka pilihan yang terbaik adalah 20Mhz untuk lebar saluran. Alasannya cukup sederhana bahwa bandwidth 20MHz adalah benar-benar ukuran yang paling sesuai untuk mendukung perangkat model lama. Karena jika 20MHz digunakan pada frekuensi 5GHz hasilnya biasanya kurang optimal.<br style=\"box-sizing: inherit;\"></p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Perlu Anda ingat satu-satunya pengecualian adalah jika Anda memiliki perangkat yang mendukung 5GHz tapi hanya bisa menerima bandwidth 20MHz, namun hal ini sangat jarang di temui. Sebaiknya Anda periksa dulu apakah perangkat router yang Anda miliki mendukung dual band 20Mhz dan 40MHz atau tidak?<strong style=\"box-sizing: inherit; font-weight: bold;\">Baca Juga</strong></p><ul style=\"box-sizing: inherit; margin: 0px 0px 24px 3em; list-style-position: initial; list-style-image: initial; padding: 0px; color: rgb(0, 28, 40); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><li style=\"box-sizing: inherit;\"><a href=\"https://www.berbagiteknologi.com/7817/ingin-tahu-lokasi-teman-ini-4-aplikasi-pelacak-nomor-hp-terbaik/\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">Ingin Tahu Lokasi Teman, Ini 4 Aplikasi Pelacak Nomor HP Terbaik</a></li><li style=\"box-sizing: inherit;\"><a href=\"https://www.berbagiteknologi.com/7808/persiapkan-teknologi-5g-smartfren-pasang-ribuan-pemancar-small-cell/\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">Persiapkan Teknologi 5G, Smartfren Pasang Ribuan Pemancar Small Cell</a></li><li style=\"box-sizing: inherit;\"><a href=\"https://www.berbagiteknologi.com/7802/mau-paket-internet-murah-ini-cara-mendapatkan-kuota-gratis-tri/\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">Mau Paket Internet Murah, Ini Cara Mendapatkan Kuota Gratis Tri</a></li></ul><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Bagaimana menggunakan 40Mhz untuk channel lebar? Jika Anda menggunakan 5GHz, kemungkinan besar jaringan wifi Anda hanya akan mendukung perangkat model terbaru saja yang mendukung 802.11n dan perangkat model lama tidak akan bisa terhubung. Apakah bisa menggunakan kombinasi 20MHz dan 40MHz? sebaiknya Anda hanya menggunakan kombinasi 20MHz dan 40MHz jika ada perangkat yang membutuhkannya saja, namun jika tidak sebaiknya hanya set ke 40MHz.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Memahami kerja pada frekuensi wifi 2.4GHz dan 5GHz, wifi merupakan sebuah jaringan nirkabel dapat bekerja pada frekuensi berbeda yakni 2.4GHz dan 5GHz. Kedua frekuensi tersebut tentu saja memiliki cara kerja berbeda dan juga dapat beroperasi pada kondisi berbeda.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Perbedaan antara frekuensi wifi 2.4GHz dan 5GHz, wifi dengan frekuensi 2.4GHz mempunyai beberapa ciri yang bisa dibilang sangat jelas yakni bekerja dengan menggunakan 3 channel dengan standar jaringan B, G dan N. Kelebihan dari 2.4GHz adalah memiliki jaringan dengan jangkauan yang jauh lebih luas, namun tingkat gangguannya lebih banyak.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Sementara untuk wifi dengan frekueni 5GHz bekerja pada 23 channel dan standar jaringannya adalah A, N dan AC. Salah satu kekurangannya adalah hanya memiliki jangkauan yang rendah dan untuk kelebihannya adalah sangat minim gangguan jika dibandingkan frekuertsi wifi 2.4GHz. Wifi dengan frekuensi 2,4GHz mempunyai channel yang akan beroperasi di frekuensi yang terendah antara 2402 MHz dan 2.402 GHz. Sedangkan untuk frekuensi channel yang lebih tinggi selisihnya adalah 5MHz.</p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px; color: rgb(140, 151, 158); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\">Berdasarkan dari rumus teori panjang gelombang, semakin rendah&nbsp;frekuensi gelombangnya maka akan semakin besar serta panjang dan jangkauannya akan menjadi semakin jauh. Jadi jika Anda ingin mengoptimalkan jangkauan dari sinyal wifi, sebaiknya menggunakan channel terendah atau bisa juga dengan frekuensi terkecil.</p><h3 style=\"box-sizing: inherit; font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; line-height: 40px; color: rgb(14, 16, 21); margin-top: 0px; margin-bottom: 24px; font-size: 32px; clear: both; padding: 0px;\">Cara Setting Channel Width dan Channel Yang Terbaik:</h3><ul style=\"box-sizing: inherit; margin: 0px 0px 24px 3em; list-style-position: initial; list-style-image: initial; padding: 0px; color: rgb(0, 28, 40); font-family: Raleway, &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 14px;\"><li style=\"box-sizing: inherit;\">Untuk channel width 20MHz dengan frekuensi 2.4GHz, pilihan terbaik untuk digunakan adalah channe 1, 6, dan 11.</li><li style=\"box-sizing: inherit;\">Untuk&nbsp;channel width 40MHz dengan frekuensi 2.4 GHz, channel terbaik untuk digunakan adalah 3 dan 11.</li><li style=\"box-sizing: inherit;\">Untuk&nbsp;channel width 20MHz dengan frekuensi 5GHz, jika&nbsp;<a href=\"https://www.berbagiteknologi.com/1774/spesifikasi-samsung-tab-2-7-0-wifi-p3110/\" target=\"_blank\" rel=\"noreferrer noopener\" style=\"box-sizing: inherit; color: rgb(116, 92, 249); text-decoration: none; outline: none; font-weight: 600; cursor: pointer;\">perangkat wifi</a>&nbsp;Anda memerlukan dan router yang Anda miliki mendukungnya maka Anda bisa menggunakan 40MHz dikombinasi dengan 20MHz.</li><li style=\"box-sizing: inherit;\">Untuk channel width 40Mhz dengan frekuensi 5GHz, karena pilihan&nbsp;channel width ini minim gangguan maka Anda bebas untuk menggunakan channel apapun. Pertimbangkan untuk menggunakan fungsi auto sehingga router Anda dapat secara otomatis menyesuaikan saluran terbaik untuk digunakan.</li></ul>', '2019-12-26 01:16:34'),
(15, 'Enable Apache Mod_Rewrite on Debian', 7, '<p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px;\" helvetica=\"\" neue\",=\"\" helvetica,=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\">a2enmod rewrite<br style=\"box-sizing: inherit;\"></p><p style=\"\">systemctl restart apache2</p><p style=\"\">nano /etc/apache2/sites-available/000-default.conf</p><p><br><b>&lt;VirtualHost *:80&gt;</b></p><div>â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦.<br></div><p style=\"\">â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦.<br>â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦â€¦.</p><p><i style=\"background-color: rgb(255, 255, 0);\">&lt;Directory /var/www/html&gt;</i></p><p><i style=\"background-color: rgb(255, 255, 0);\">&nbsp; &nbsp; &nbsp; &nbsp; Options Indexes FollowSymLinks MultiViews</i></p><p><i style=\"background-color: rgb(255, 255, 0);\">&nbsp; &nbsp; &nbsp; &nbsp; AllowOverride All</i></p><p><i style=\"background-color: rgb(255, 255, 0);\">&nbsp; &nbsp; &nbsp; &nbsp; Require all granted</i></p><p><i style=\"background-color: rgb(255, 255, 0);\">&lt;/Directory&gt;</i></p><p></p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px;\" helvetica=\"\" neue\",=\"\" helvetica,=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\"><b><span style=\"font-family: \" helvetica=\"\" neue\",=\"\" helveticaneue,=\"\" helvetica,=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\"></span>&lt;/VirtualHost&gt;</b><br></p><p style=\"box-sizing: inherit; margin-bottom: 24px; padding: 0px;\" helvetica=\"\" neue\",=\"\" helvetica,=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\">systemctl restart apache2<br></p>', '2020-02-16 14:23:40'),
(20, 'Offline', 10, '<p><span style=\"background-color: rgb(255, 255, 0);\"><b>require_once(__DIR__.\"/../../../1232.php\");</b><br></span></p>', '2019-12-27 22:00:52'),
(23, 'How to ignore PHP Notice: Undefined index', 11, '<p><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\">Open php.ini file in your favorite editor and search for text<span>&nbsp;</span></span><strong style=\"box-sizing: inherit; color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;\">â€œerror_reportingâ€<span>&nbsp;</span></strong><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\">the default value is E_ALL you can change it to E_ALL &amp; ~E_NOTICE.</span></p><p><br><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\"><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\">If you donâ€™t have access to make changes in<span>&nbsp;</span></span><strong style=\"box-sizing: inherit; color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;\">php.ini file</strong><span style=\"color: rgb(0, 0, 0); font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\">, In this case you need to disable the notice by adding the following code on the top of your php page.</span></span></p><p><br><span style=\"background-color: rgb(255, 255, 0);\"><span style=\"font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\"><span style=\"font-family: Verdana, sans-serif; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\"><span class=\"hljs-preprocessor\" style=\"box-sizing: inherit; font-family: monospace, monospace; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: pre; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;\"><!--?php</span--><span style=\"font-family: monospace, monospace; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: pre; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none;\"> &lt;?php error_reporting (E_ALL ^ E_NOTICE); </span><span class=\"hljs-preprocessor\" style=\"box-sizing: inherit; font-family: monospace, monospace; font-size: 16px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; text-align: start; text-indent: 0px; text-transform: none; white-space: pre; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;\">?&gt;</span></span></span></span></span></p>', '2019-12-29 09:45:53'),
(25, 'Include file up level directory', 11, '<p><span style=\"background-color: rgb(255, 255, 0);\">require_once \"../../1232.php\";</span></p><p>or</p><p><span style=\"background-color: rgb(255, 255, 0);\">require_once(realpath(dirname(__FILE__) . \"/../../1232.php\"));</span></p>', '2019-12-29 10:18:30'),
(26, 'Fake', 10, '<p><br></p><p>2171030308740001</p><p>Budi Dasmayandi</p><p><br></p><p>1471100805870021</p><p>Rahmad Handayani</p><p>08-05-1987</p>', '2020-01-14 12:25:42'),
(32, 'ROUTER-FIREWALL', 12, '<p><br></p><table class=\"table table-bordered\" style=\"width: 639px;\"><tbody><tr><td style=\"text-align: center;\"><span style=\"background-color: rgb(255, 255, 0); font-family: Arial;\">No</span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(255, 255, 0); font-family: Arial;\">Host Name</span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(255, 255, 0); font-family: Arial;\">Interface</span></td><td style=\"text-align: center;\"><span style=\"font-family: Arial; background-color: rgb(255, 255, 0);\">Alias</span><br></td><td style=\"text-align: center;\"><span style=\"font-family: Arial; background-color: rgb(255, 255, 0);\">IP Address</span><br></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(255, 255, 0); font-family: Arial;\">Account</span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(255, 255, 0); font-family: Arial;\">Application</span></td></tr><tr><td>1</td><td><p>pfsense<br><span style=\"background-color: transparent;\">http://pfsense.domain.local</span></p></td><td><p><span style=\"background-color: transparent;\">vmbr1</span><br><span style=\"background-color: transparent;\">vmbr3</span><span style=\"background-color: transparent;\"><br></span><span style=\"background-color: transparent;\">vmbr4</span>&nbsp;</p></td><td><p>WAN<br>LAN<br>OPT</p></td><td><p>192.168.5.200<br>192.168.10.254<br>192.168.20.254</p></td><td>admin/P*</td><td>-default<br>vmbr3-SSH<br>vmbr4-DHCP</td></tr><tr><td><span style=\"font-family: Arial;\">2</span></td><td><p>untangle<br>http://untangle.domain.local</p></td><td>vmbr1<br>vmbr3<br>vmbr4<br></td><td>WAN<br>LAN1<br>LAN2</td><td>192.168.5.210<br>192.168.10.254<br>192.168.20.254<br></td><td><span style=\"font-family: Arial;\">admin/P*<br><br></span></td><td><span style=\"font-family: Arial;\"># default</span><br><br></td></tr><tr><td>3</td><td><p>ipcop<br>http://ipcop.domain.local</p><p>Manage:<br>https://192.168.10.254:8443</p></td><td>vmbr1<br>vmbr3<br>vmbr4<br></td><td>Red<br>Green<br>Blue</td><td>192.168.5.220<br>192.168.10.254<br>192.168.20.254<br><br></td><td>root/P*<br>admin/P*<br></td><td>#default<br>#vmbr4-DHCP<br></td></tr><tr><td>4</td><td><p>ipfire<br>http://ipfire.domain.local</p><p>Manage:<br>https://192.168.10.254:444</p></td><td>vmbr1<br>vmbr2<br>vmbr3<br></td><td>Red<br>Green<br>Blue</td><td>192.168.5.230<br>192.168.10.254<br>192.168.20.254<br></td><td>root/P*<br>admin/P*</td><td>#default<br>#vmbr4-DHCP<br></td></tr></tbody></table>', '2020-02-06 20:11:17'),
(35, 'VM', 12, '<p><br></p><table class=\"table table-bordered\" style=\"width: 639px;\"><tbody><tr><td style=\"text-align: center;\"><span style=\"font-family: Arial; background-color: rgb(255, 0, 255);\">No</span></td><td style=\"text-align: center;\"><span style=\"font-family: Arial; background-color: rgb(255, 0, 255);\">Host Namea / VM</span></td><td style=\"text-align: center;\"><span style=\"font-family: Arial; background-color: rgb(255, 0, 255);\">Interface</span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(255, 0, 255);\"><span style=\"font-family: Arial;\">Alias</span><br></span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(255, 0, 255);\"><span style=\"font-family: Arial;\">IP Address</span><br></span></td><td style=\"text-align: center;\"><span style=\"font-family: Arial; background-color: rgb(255, 0, 255);\">Account</span></td><td style=\"text-align: center;\"><span style=\"font-family: Arial; background-color: rgb(255, 0, 255);\">Application</span></td></tr><tr><td style=\"text-align: center;\">==</td><td style=\"text-align: center;\"><span style=\"background-color: rgb(0, 0, 0); color: rgb(255, 255, 255);\">DESKTOP</span></td><td style=\"text-align: center;\">==</td><td style=\"text-align: center;\">==</td><td style=\"text-align: center;\">==</td><td style=\"text-align: center;\">==</td><td style=\"text-align: center;\">==</td></tr><tr><td><span style=\"background-color: rgb(0, 255, 0);\">1</span></td><td><p><span style=\"background-color: rgb(0, 255, 0);\">WinXPProSP3<br>WXPPro-VM</span></p></td><td><p><span style=\"background-color: rgb(0, 255, 0);\">vmbr6</span></p></td><td><p><span style=\"background-color: rgb(0, 255, 0);\">LAN<br></span></p></td><td><p><span style=\"background-color: rgb(0, 255, 0);\">192.168.5.5</span><br></p></td><td><span style=\"background-color: rgb(255, 255, 0);\"><br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\"><br></span></td></tr><tr><td><p><span style=\"background-color: rgb(0, 255, 0);\">2<br></span></p></td><td><p><span style=\"background-color: rgb(0, 255, 0);\">W7Pro-VM1<br></span></p></td><td><p><span style=\"background-color: rgb(0, 255, 0);\">vmbr6</span></p></td><td><p><span style=\"background-color: rgb(0, 255, 0);\">LAN</span></p></td><td><p><span style=\"background-color: rgb(0, 255, 0);\">192.168.5.6</span></p></td><td><br></td><td><br></td></tr><tr><td><span style=\"background-color: rgb(0, 255, 0);\">3</span></td><td><span style=\"background-color: rgb(0, 255, 0);\">W7Pro-VM2</span></td><td><span style=\"background-color: rgb(0, 255, 0);\">vmbr6</span></td><td><span style=\"background-color: rgb(0, 255, 0);\">LAN</span></td><td><span style=\"background-color: rgb(0, 255, 0);\">192.168.5.7</span></td><td><br></td><td><br></td></tr><tr><td><span style=\"font-family: Arial; background-color: rgb(255, 255, 0);\">2</span></td><td><p><span style=\"background-color: rgb(255, 255, 0);\">Win7ProSp1-x86<br>W7ProSP1x86</span></p></td><td><span style=\"background-color: rgb(255, 255, 0);\">vmbr1<br>vmbr6</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">LAN<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">192.168.5.7<br></span></td><td><span style=\"font-family: Arial; background-color: rgb(255, 255, 0);\">admin/P*<br></span></td><td><span style=\"font-family: Arial; background-color: rgb(255, 255, 0);\"># default</span><br></td></tr><tr><td><span style=\"background-color: rgb(255, 255, 0);\">3</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">Win8.1SL-x64<br>W81SL</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">vmbr1<br>vmbr6</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">LAN</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">192.168.5.8</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">admin/P*</span></td><td><span style=\"background-color: rgb(255, 255, 0);\"># default</span></td></tr><tr><td><span style=\"background-color: rgb(255, 255, 0);\">5</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">Windows10Pro-64<br>W10Pro</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">vmbr1<br>vmbr6</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">LAN</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">192.168.5.10<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">admin/P*<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">#default</span></td></tr><tr><td><br></td><td><br></td><td><br></td><td><br></td><td><br></td><td><br></td><td><br></td></tr><tr><td>6</td><td><span style=\"background-color: rgb(214, 214, 231);\">Debian-10.2-x64-Desktop<br></span></td><td><span style=\"background-color: rgb(214, 214, 231);\">vmbr1</span></td><td><span style=\"background-color: rgb(214, 214, 231);\">LAN</span></td><td><span style=\"background-color: rgb(214, 214, 231);\">192.168.5.15<br></span></td><td><span style=\"background-color: rgb(214, 214, 231);\">debian/NP*<br>root/NP*<br></span></td><td><span style=\"background-color: rgb(214, 214, 231);\"># ssh</span><br></td></tr><tr><td>7<br></td><td>LinuxMint-3-Cinnamon<br></td><td>vmbr1<br></td><td>LAN<br></td><td>192.168.5.16<br></td><td>mint/p*<br></td><td><br></td></tr><tr><td><span style=\"background-color: rgb(156, 198, 239);\"><br></span></td><td><br></td><td><br></td><td><br></td><td><br></td><td><br></td><td><br></td></tr><tr><td>==</td><td style=\"text-align: center;\"><span style=\"background-color: rgb(0, 0, 0); color: rgb(255, 255, 255);\">SERVER</span></td><td style=\"text-align: center;\">==</td><td style=\"text-align: center;\">==</td><td style=\"text-align: center;\">==</td><td style=\"text-align: center;\">==</td><td style=\"text-align: center;\">==</td></tr><tr><td>1</td><td><span style=\"background-color: rgb(156, 198, 239);\">Debian9-64bit<br></span></td><td><span style=\"background-color: rgb(156, 198, 239);\">vmbr1</span></td><td><span style=\"background-color: rgb(156, 198, 239);\">LAN</span></td><td><span style=\"background-color: rgb(156, 198, 239);\">192.168.5.100<br></span></td><td><span style=\"background-color: rgb(156, 198, 239);\">debian/P*<br>root/P*<br></span></td><td><span style=\"background-color: rgb(156, 198, 239);\">#ssh</span></td></tr><tr><td>2</td><td><span style=\"background-color: rgb(156, 198, 239);\">Centos7-64bit<br></span></td><td><span style=\"background-color: rgb(156, 198, 239);\">vmbr1</span></td><td><span style=\"background-color: rgb(156, 198, 239);\">LAN</span></td><td><span style=\"background-color: rgb(156, 198, 239);\">192.168.5.110</span></td><td><p><span style=\"background-color: rgb(156, 198, 239);\">centos/P*</span></p><p><span style=\"background-color: rgb(156, 198, 239);\">root/P*</span></p></td><td><span style=\"background-color: rgb(156, 198, 239);\">#ssh</span></td></tr><tr><td><span style=\"background-color: rgb(255, 255, 0);\">3</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">WindowsServer2008R2Std<br>WS2008R2STD</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">vmbr1<br>vmbr6</span></td><td><span style=\"background-color: rgb(255, 255, 0);\">LAN<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">192.168.5.1<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">administrator/P*<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">#default<br></span>#Anydesk<br>#Teamviewer</td></tr><tr><td><span style=\"background-color: rgb(255, 255, 0);\">4<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">WindowsServer2012R2Std<br>WS2012R2STD<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">vmbr1<br>wmbr6<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">LAN<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">192.168.5.2<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">administrator/P*<br></span></td><td><span style=\"background-color: rgb(255, 255, 0);\">#default<br></span></td></tr></tbody></table>', '2020-05-27 17:19:49'),
(37, 'internalserver.local', 10, '<ul><li>https://bacacoding.blogspot.com/2016/10/cara-membuat-tabel-yang-benar.html</li><li>https://bacacoding.blogspot.com/2016/07/tutorial-cara-konfigurasi-mail-server.html<br></li></ul>', '2020-02-09 11:49:14'),
(38, 'Ukuran celana', 10, '<p>P = 97-100</p><p>pinggang = 80</p><p>30/31</p>', '2020-02-24 14:10:27'),
(39, '#Untangle1422-x64 (Default)', 13, '<br><br><table class=\"table table-bordered\" style=\"width: 639px;\"><tbody><tr><td style=\"text-align: center;\"><span style=\"color: rgb(255, 255, 255); font-family: Arial; background-color: rgb(0, 0, 0);\">Host Name</span></td><td style=\"text-align: center;\"><span style=\"color: rgb(255, 255, 255); font-family: Arial; background-color: rgb(0, 0, 0);\">Interface</span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(0, 0, 0);\"><span style=\"color: rgb(255, 255, 255); font-family: Arial;\">Alias</span><br></span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(0, 0, 0);\"><span style=\"color: rgb(255, 255, 255); font-family: Arial;\">IP Address</span><br></span></td><td style=\"text-align: center;\"><span style=\"color: rgb(255, 255, 255); font-family: Arial; background-color: rgb(0, 0, 0);\">Account</span></td><td style=\"text-align: center;\"><span style=\"color: rgb(255, 255, 255); font-family: Arial; background-color: rgb(0, 0, 0);\">Application</span></td></tr><tr><td><p>untangle<br></p><p>http://internal-ip</p></td><td><p>vmbr3<br>vmbr6<br>vmbr7<br>vmbr8<br>vmbr9</p></td><td><p>External<br>Internal<br>Interface 3<br>Interface 4<br>Interface 5</p></td><td><p>G-10 / 192.168.5.1<br>192.168.5.254<br>192.168.10.254<br>10.10.10.1<br>172.16.20.1<br></p></td><td><span style=\"font-family: Arial;\">admin/P*<br>root/P*</span></td><td><p><span style=\"font-family: Arial;\"># default</span><br><br></p></td></tr></tbody></table><table class=\"table table-bordered\" style=\"width: 639px;\"><tbody><tr><td style=\"text-align: center;\"></td><td style=\"text-align: center;\"></td><td style=\"text-align: center;\"></td><td style=\"text-align: center;\"></td><td style=\"text-align: center;\"></td><td style=\"text-align: center;\"></td></tr><tr><td></td><td></td><td></td><td></td><td></td></tr></tbody></table>', '2020-03-04 18:53:21'),
(40, '#pfSense (Default)', 13, '<p><br></p><table class=\"table table-bordered\" style=\"width: 639px;\"><tbody><tr><td style=\"text-align: center;\"><span style=\"color: rgb(255, 255, 255); font-family: Arial; background-color: rgb(0, 0, 0);\">Host Name</span></td><td style=\"text-align: center;\"><span style=\"color: rgb(255, 255, 255); font-family: Arial; background-color: rgb(0, 0, 0);\">Interface</span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(0, 0, 0);\"><span style=\"color: rgb(255, 255, 255); font-family: Arial;\">Alias</span><br></span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(0, 0, 0);\"><span style=\"color: rgb(255, 255, 255); font-family: Arial;\">IP Address</span><br></span></td><td style=\"text-align: center;\"><span style=\"color: rgb(255, 255, 255); font-family: Arial; background-color: rgb(0, 0, 0);\">Account</span></td><td style=\"text-align: center;\"><span style=\"color: rgb(255, 255, 255); font-family: Arial; background-color: rgb(0, 0, 0);\">Application</span></td></tr><tr><td><p>pfSense<br>http://LAN-IP<br><br></p></td><td>vmbr3<br>vmbr6<br>vmbr7<br><br></td><td>WAN<br>LAN<br>OPT1<br><br></td><td>G-10<br>192.168.5.254<br>192.168.10.254<br><br></td><td><span style=\"font-family: Arial;\">admin/P*<br><br></span></td><td><p><span style=\"font-family: Arial;\"># default</span><br><br></p></td></tr></tbody></table><p><br></p>', '2020-03-04 19:35:06'),
(42, '#Endian Firewall (Default)', 13, '<p><br></p><table class=\"table table-bordered\" style=\"width: 639px;\"><tbody><tr><td style=\"text-align: center;\"><span style=\"font-family: Arial; color: rgb(255, 255, 255); background-color: rgb(0, 0, 0);\">Host Name</span></td><td style=\"text-align: center;\"><span style=\"font-family: Arial; color: rgb(255, 255, 255); background-color: rgb(0, 0, 0);\">Interface</span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(0, 0, 0);\"><span style=\"font-family: Arial; color: rgb(255, 255, 255);\">Alias</span><br></span></td><td style=\"text-align: center;\"><span style=\"background-color: rgb(0, 0, 0);\"><span style=\"font-family: Arial; color: rgb(255, 255, 255);\">IP Address</span><br></span></td><td style=\"text-align: center;\"><span style=\"font-family: Arial; color: rgb(255, 255, 255); background-color: rgb(0, 0, 0);\">Account</span></td><td style=\"text-align: center;\"><span style=\"font-family: Arial; color: rgb(255, 255, 255); background-color: rgb(0, 0, 0);\">Application</span></td></tr><tr><td><p>efw<br>http:G-10/IP:10443</p></td><td>vmbr3<br>vmbr6<br>vmbr7<br>vmbr8<br>vmbr9</td><td>RED<br>GREEN<br>ORANGE<br>BLUE</td><td>G-10<br>192.168.5.254<br>192.168.10.254<br>10.10.10.1</td><td><span style=\"font-family: Arial;\">admin/P*<br>root/P*</span></td><td><p><span style=\"font-family: Arial;\"># default</span><br><br></p></td></tr></tbody></table>', '2020-03-04 19:34:18'),
(43, 'patch ransomeware', 10, '<p><a href=\"http://www.jagatreview.com/2019/05/microsoft-rilis-patch-untuk-cegah-ransomware-jenis-baru/\" target=\"_blank\">http://www.jagatreview.com/2019/05/microsoft-rilis-patch-untuk-cegah-ransomware-jenis-baru/</a><br><br><a href=\"https://support.microsoft.com/en-gb/help/4500705/customer-guidance-for-cve-2019-0708\" target=\"_blank\">https://support.microsoft.com/en-gb/help/4500705/customer-guidance-for-cve-2019-0708</a><br><a href=\"https://support.microsoft.com/id-id/help/4023262/how-to-verify-that-ms17-010-is-installed\" target=\"_blank\">https://support.microsoft.com/id-id/help/4023262/how-to-verify-that-ms17-010-is-installed</a><br><br>https://answers.microsoft.com/en-us/windows/forum/windows_10-security/wanna-cry-ransomware/5afdb045-8f36-4f55-a992-53398d21ed07<br><br><br><br></p>', '2020-03-09 13:05:04'),
(44, 'LAB', 13, '<div align=\"center\"><span style=\"background-color: rgb(255, 255, 0);\"><b>LAB\r\n</b></span></div><p>\r\n<iframe src=\"https://onedrive.live.com/embed?cid=09BD6DE81BB6BEC4&amp;resid=9BD6DE81BB6BEC4%215216&amp;authkey=AFC9gRS960fozjU&amp;em=2\" scrolling=\"no\" width=\"1024\" height=\"480\" frameborder=\"0\"></iframe>\r\n</p>', '2020-07-27 15:30:19'),
(45, 'UJIAN HANA', 10, '<p>senin, 8 Jun 2020</p><p>doa harian :</p><p>1. masuk &amp; keluar masjid</p><p>2. masuk &amp; keluar kamar mandi</p><p>3. sebelum tidur</p><p>4. bangun tidur</p><p>5. naik kendaraan</p><p><br></p><p>selasa 9 jun 2020</p><p>surat2 pendek :</p><p>1. an-nashr</p><p>2. al-ashr</p><p><br></p><p>rabu 10 jun 2020</p><p>hadist:</p><p>1. akhlak kepada orang tua</p><p>2. kaish sayang</p><p>3. menuntut ilmu</p><p>4. berbuat baik</p><p><br></p><p>kamis 11 jun 2020</p><p>pembiasaan</p><p>1. praktek wudhu</p><p>2. pembacaan sholat</p><div><br></div>', '2020-06-03 21:37:33');
INSERT INTO `post_content` (`post_id`, `post_title`, `cat_id`, `post_content`, `post_date`) VALUES
(47, 'K', 13, '<p>k-2171032804080037</p><p>p-2171030708570002</p><p>y-2171030410839014</p><p><img src=\"data:image/png;base64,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', '2020-11-23 10:49:04');
INSERT INTO `post_content` (`post_id`, `post_title`, `cat_id`, `post_content`, `post_date`) VALUES
(48, 'image', 10, '<p><img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAA5cAAAHXCAYAAAAoUq6gAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAIGNIUk0AAHolAACAgwAA+f8AAIDpAAB1MAAA6mAAADqYAAAXb5JfxUYABIx9SURBVHja7L15vGVXWef9XcPe+5xzh7o1p1KVSqVSlamSEAJhjCBTICAIznYryOsAzggODWojvr7a8mlp6dZ2QBEBodWWBtKiKJOITAIBSRhCyECGSs3DHc7Ze6+1nvePtfY+59yqkEoqJMHsX31ubu695+yz95qf5/c8v0eJCB06dOjQoUOHDh06dOjQocPpQHdN0KFDhw4dOnTo0KFDhw4dOuOyQ4cOHTp06NChQ4cOHTp0xmWHDh06dOjQoUOHDh06dOiMyw4dOnTo0KFDhw4dOnTo0KEzLjt06NChQ4cOHTp06NChQ2dcdujQoUOHDh06dOjQoUOHzrjs0KFDhw4dOnTo0KFDhw6dcdmhQ4cOHTp06NChQ4cOHTp0xmWHDh06dOjQoUOHDh06dLg/YB/qN/jud7+7d8sttyzcddddaxcXFwfD4bDfdVuHDh06dOjQoUOHDh0eDuj3+8PZ2dmVTZs2HT377LOP7dq1a3jppZdKZ1zeAz760Y+aD3/4w1s/+tGPPvpf//Vfrz548OA5zrmnASilEJFudHXo0KFDhw4dOnTo0OFhBa01IQQAjDHvX7du3dcuv/zyf3z84x//yauuuurmxz/+8eGhcJ/qoWCwvfa1rz3rbW9723/8whe+8BTn3FUigtYapRTee4wxFEVBCAHvfTe6OnTo0KFDhw4dOnTo8LBBlmU456iq6oTf13X9kUc84hF/+x3f8R1//Z//83/+6sPSuLzuuuvUf/2v//Vb/+Zv/uZnyrJ8fl3XbQMBrWHpvcdaSwihtdY7dOjQoUOHDh06dOjQ4eGCSebSWkuWZa2tJCLt32ZmZt75zGc+889+4Rd+4f8+7nGPe8CNpwfFuHzpS1/6uDe96U2/GkJ4tnOuDXe11uKcA8AYQwgBEbml1+uNNmzYcHBhYeGotdZ1w6tDhw4dOnTo0KFDhw4PB5Rl2VtZWRkcO3ZsfmlpadY5t2u14am1bg1NYwxZlr3nuc997u//1V/91Xv+3RqXf/iHf7jh1a9+9Wv379+/G7iy3+8zHA4xxmCtpSxLsiy78bzzzrvhcY973Mce+9jHfvKSSy75t8c97nF3dcOqQ4cOHTp06NChQ4cOD2d84hOfOOPLX/7yef/6r//6mI985CNPvP766y/WWu8qyxKtNSKCtRbvPSGEj8zMzBz89V//9Z98+ctffue/K+Py+c9//vPf9a53vQK4stfr4ZzDOUee54jIjRs3btz/Az/wA3/xfd/3ff/rkY985OFu6HTo0KFDhw4dOnTo0KHD3eNLX/pS7y1vecsL3/GOd7zgK1/5ynlKqZ1NJGiv16OqKkIIH7nqqqv+6L3vfe9bv+mNy3/5l38xL3rRi37z5ptvfqwx5slNbmWe59R1fcsll1zyb694xSt+54UvfOGHu+HRoUOHDh06dOjQoUOHDvcef/3Xf/2Y17/+9T/7yU9+8jF1Xe9qqm3MzMywvLz8kW3btv3bG9/4xpc94xnPqL8pjctrrrmm98IXvvBNR48e/d6kZNQoGt2yffv2r73yla/8rZe+9KV/3w2FDh06dOjQoUOHDh06dDh9vPnNb37Sb/3Wb73yS1/60gVZlu2o67oxMDHGvP8Nb3jDd734xS8++k1lXL71rW+df+ELX/huEXmytRYRacqI3PKSl7zkj/7wD//wv3Rd36FDhw4dOnTo0KFDhw73P375l3/5x37zN3/zlcAOYwzee5RSZFn2D6997Wtf9LM/+7P3u67NN8S4/Ju/+ZvB937v975bKfW0SfXXfr9/3e/93u/99Ite9KIPdd3doUOHDh06dOjQoUOHDt84vOc977noRS960Z8fPHjw0b1ej9FoBMBgMLjmta997Q//5E/+5IGHtHH54Q9/2D71qU/9e+/906y1TW7ljevWrTt8zTXXPPeKK67Y33Vzhw4dOnTo0KFDhw4dOnzj8cUvfnHw3Oc+95qbbrppp7V2h1KKqqrI8/wf3vKWt3zH93zP9yw/ZI3Ls8466/dvv/32n2hyLAF27979vhtuuOEZXdd26NChQ4cOHTp06NChwwOPxzzmMX/9mc985nLv/U6lFEopFhYW3nbo0KH/eH99hr4/b/gpT3nKD99+++0/0e/3qesarTXnnHPOh97znvdc3XVnhw4dOnTo0KFDhw4dOjw4+OQnP/ndl1xyyb8Bt2itCSFw+PDh/3DppZf+8kPOuPyN3/iNcz70oQ/9UK/XYzgcYq1l3bp1n/rbv/3b5+zatct13dmhQ4cOHTp06NChQ4cODx6uvfbaF2zfvv1r1tpG3IfPf/7zz/rJn/zJK+6P698vYbHXXnutesITnvB/vffPbhjLEMIt7373u7/9uc997r913dihQ4cOHTp06NChQ4cODz4+8IEP7Hza0572fmvtDu89RVEwGo0+8oEPfOApT3nKU06LFLxfmMtXvepV3zcajZ4tImitUUrd9KpXveq3OsOyQ4cOHTp06NChQ4cOHR46eOpTn3rT6173ulcopW4UkUYn58qf//mf/7nTvfZpM5d///d/n1999dXvz7LsShHBOcdFF130nuuvv/45D2QjffIzbLr1Jrfjhpu+dt7yIoOlxeGsq7EASqnxC43vRlSHDh06dOjQoUOHDh0eGAQFYid/gbHiZmZ7KzOzdmnXuZtv3Lmjd9NjruABrarx5Cc/+c8//OEPv1BrjdYa7/0/veENb3jBD//wDx950IzLpz3taS/+wAc+8EalFCKCUuqW973vfU976lOfetM3sjFuuuOA/uD7P/3Uv33Ph5/zmX+98fIDB0cbXDm4yBQzuKrAO1BkU4alUgpP1Q3wDh06dOjQoUOHDh06PCAwyiLBtHaJiCdIhbFgrKOuDlNk5RfWbsqOPvry8z919XOu/LunPeUx79u1Y+M3VLfmM5/5zLpv+ZZv+eeyLC/yPhJwe/bsefV111336w+Kcfn+978/e/rTn/4BY8yV3nu01jz72c/+vWuuueanv1GN8N6/5eI/f9OnX/TOd73r+WXNrn5vgdFI8CgG2XpW6hKFQqPRSoPyhBAAFztUsm6Ed+jQoUOHDh06dOjQ4YGBqhMJZ1BYlDL44AkEBGGQ5azUR9EEerlipTpErrnpec973rtf/MLHvOXZL+Az36hbe8lLXvKqP/7jP/7/jDEYY6iq6iNvf/vbr/6+7/u+pQfcuPyBH/iBp/3FX/zF+wCS4tCNH/vYxx7/qEc96uD9/eAf/xe37Tf+81tf87cf+NRTe2ZhhzaGutJ4LFbN4MXgAcMgPhgKQQjUCAI4NBrojMsOHTp06NChQ4cOHTo8UIj2iKBQWDS2tVWivbKCwWCUx8sKmgqbebz3VOHoLVc/7bIP/MzPfvvrn/Xcjfe7ns1NN92kL7744uvLsrwgyzK891xxxRU/9dGPfvT3H3Djcm5u7v8sLS09H2AwGPDoRz/6zf/0T//0ovvfov7Eq972F//4H5eW1UVFtoBzgpcQ/6gn4pdFgJC+O6COP+sAKj2nz7vx3aFDhw4dOnTo0KFDhwcGto72iaiYf9kQXsqCGFqN1UZqNcRoWKUVhbaM3HEMK7f8xx98xlv//M1X/ur9fXsvfOEL/9+3vOUtv9LUvsyy7B+qqnrmA2pcvulNb1p48YtffI219koRwXt/y//+3//7u7/zO7/zU/fXg/7TJz+/42df+iev/8qXw66VleyimeJslksHNAalAAaUBqUghGhMKjU2LjXRuCTEv4eiG+AdOnTo0KFDhw4dOnR4YKBL0Dpaj15FI5Ms/iwGSAanCiAB8Ol3kTjrZQYlSwR91w1nnV197Q/f+NM//rQrL77x/rq9j370o2deeeWV/6KU2hFCQCnFa17zmp2/+qu/evMDZlx+x3d8x/Pe9a53vavX67GyssKmTZs+uW/fvsfeXw/5l2/mST/20l/7I4e6YFRaRC0gPkQLXyez3vtoNKImHykal9IYn0x0Tgyc7dChQ4cOHTp06NChQ4cHBiEaj61N0tgspIhLkv0i6e8KjBmTZ8EDGtO7C6kcKvhb/sfr/ssrfvzneMf9dYd79uz52y984QvP7vV6lGXJYx/72J/52Mc+9j/utR19X2/g4x//+LNDCJRlCcBVV131D/fXw/3BH7z/2f/P//OTf7Y0XLrAOUcIHvEOVBYb3dfxC0Al5rI1MMOqq00amJ1h2aFDhw4dOnTo0KFDhwcSjb3S2CZyoq0ikqIvkwHqa3BVNC5NDgR8XZNlGYLs+KVfevVv/3+vfdMP3F93+KxnPeu9WmuqqkJE+NznPveM+3Idex8NS33gwIFdAMYYvPc84xnP+Mf748He+EeHnvWyn/jE72dcucPgqepbwVhQs7GBzdGTv1Em7GUxqV9ssp8njEpVduO7Q4cOHTp06NChQ4cODwykSLaKT79w4+8KUOn36m7eH9ZAZsGvpywdii2Mar3rN1958DVZdRe/+CtnvPV0b/Hqq69+z+te97qfA3ZYaxmNRvPvfOc7+89//vOH9+Y694m5vPbaa9d575+WZRlVVdHv9790+eWXn7ZE7nv+4Z8vesUrXvE7guzwRHlem/fBO3BlZCk7dOjQoUOHDh06dOjQ4eGCLIN6BZQiywcINbnNKUO589WvfvVr3vbO//WE0/2Ipz/96TeuWbPmuFIqlU1RT/7MZz5z1r29zn1iLj/72c/uEhHyPKeua9avX3/w4osvXjrdh/qxH/z4nx1dvvKi2WyBpfrzKFUg1VZAwKyAL8EvNCZ8MvCbMFiZMvil/T899V3EdgO0Q4cOHTp06NChQ4cODwjUCXxetFNUskvGEjhqwqqZsGPCELQBP0/tFXAjy/4QfX0Bo7Bl58/80Bf/4IIP8JTLL+fw6dzn9u3bv3bdddddqpQihMD1119/AXDDvbnGfWIub7/99rObmNzmRk630a+++rf+4NChQxvWmAWW62Ugo9/vAxVgJuKQO3To0KFDhw4dOnTo0OFhAvHoLEt2UUlvbg2IpwwlC9kCh48dvvRlL/uV15/ux+zatetGAK01IsKBAwfOuLfXuE803oEDB7YAOOcwxnDOOefccjoP8ua3HnvSB/5+w7NEb9xxLNwOCCrPWCmHQE6ea6rKockJdxOM3DCYY0tf0n/rSUfAdP5shw4dOnTo0KFDhw4dOnwjbcNG80VWmyU6/aymfj6R/8sIpUPpCgkVvuwBcwT2cqT2WB7Lv/6zuvL1v3vj83/2ZbveeV/vc/v27bcCqEToHTx48Mx7e437xFweOXJki1KKLMvw3rNx48YDp9Pg/+k//affDoQddagxZkCeD5CqAl+hlEkMqUU6y7BDhw4dOnTo0KFDhw4PI1hlgYC1kResqzKaqCrD2BkMhpJyx6/+6q/+v6fzOQsLC0ebMpVKKfbv37/zXt/rffnguq5zEcFaS1VVFEUxuq8P8br/9tnvOHZgyzprFnB+hPf7Y/lKcky/jx8eB0o0a9Bo3CrLv82lXO0haP6nkf1VKTdTOlGgDh06dOjQoUOHDh06PEBYpQYrAkom7ZZGRbb5HqZer6WHbo3KQNYvqOsaXMC7GTwVAzNLNXzU4OUv+8eXve53n/G79+U2Z2ZmVpRSeO8xxlCW5dy9vcZ9Yi6bJE/vPVprjDHhvrb1G97whh9dqVbOCyFdQuv4pRS+LAGhn68hJPXYDh06dOjQoUOHDh06dHi4oGKIwWB1jsJSD1fAObD9ZIEqVvwK3vudb3nLW37wvn7OzMzMktYa7z3OObIsW7m317hPzKVzLm8MTBFBa32frL6/+ItDV375i3sumOnNsjz6KqaYxVfJ3hWd6EfDsIrfQ/N7Ji39e0DzAtGn+o4O31AspO9H0/cseSwW4zfZkH5OkdaSpe6LJXZUyNKwbb4n5lofnejzxE6LBYr0y5R72zooBulzjqfXptfppfQ5W9Prlom1iGTqfUIAfHvftPd9ePpnjsf3q4kpIuP7nphVoBzocnqcSgGhQKXnOHH0fn3/kDrBIbOcvvdX/X44tSwIWWo7Pb4/PJr0vJydvu9ddV+DiecGoZhaZnTq9+b6wkz6Q+qH0Ly/TM66lIuQ2lXJpvT+cqo32/a1adzU2+Kvdfo5nJHeNzrN8ZutGkepfeztqZnWAza1u4H0fIp96fPT2JxyVxqEPL2+ibQYxrGg3HjMSIEJs+k6TfvmafyPklc0TM2bNrcjjUdRB08yPmGqFjCg2h5t5uthwCHaT/dTG0myLvVTM2/TPGn6FQ2hGM9Hcyh+92vT502OZzv+TXu9uXSPIf3drFpH9PR60NYPS+2Q6iNrv5DG9/R8EOYn5p2DZj0Jc1P9ott5smGiXUDacd/cz5r0++HEfUzctz40Xqsm1wM1mlgj7ES7NM9TnNboFZXmvzTjza7qe5/GnKx+Y+onv2oelGntkul1lGrVeFqXZs1K+5t7s46d8LrV60U7ntanq5dT61yzDoa0viNZamMzNW7i+HLjcdCu2+HE2xSbmslOtM+qU0bLVKT+C6vGGf7kn4M+SZ3uif3M3jLuhzAzvq7dO30dt3Vqn1MSJtZfQE3vi6rNBZubmEdlu//qsHnV+pPWdtvMFwNSoGRm1bq90Iyu8fo2OV7a/tucPr/ZZ3rpOsfi5VUB0juhvVXbPgtpuMb2kbQukd2RHnfzqvMAU+t0/L1L47qZb7bNhQtNnXU/N7Fv+/H8bJ67vXa5ar4w9fmiVs37dt+P64JK96fSOA7tej0/0W9+1XdQJ8zteqofVehP979sXLU/zK1qp9Xntg73CUHfrYly8nVQT79IOWrKOOexrfqsuAqoUNk+xDmQLawc+ZZ1v/s7d37Xy15x5v++1/uEiPbek2UZdV0TQrjXIZ/6wWzn973vfc8AdpRlCaaHr+tu8HXo0KFDhw4dOnTo0KHDqRqF3mPyHEeFE7fjH//xH5/xYN3Lg1r08X3/8C9PV1yEE49SFvHVOEfyBMalYxz/feBw9OI2jMcqD5pI4wFsmLXkmQ6zgB+r/65G6N/N5zXjSAF+zAy2v26Yl2LVaEue1cbT36DxuLZB8Mnj6NLrGk+1lBOf33ihJ97X+nAbz/QgDvHWtTvtUW49zXrf+H1imPZwTzxY8pRLcz8t82ETgxSYZiZ1fI1KTAQVkdVZHSnQeDoT46MmGAqx4wdoGC6p09wNIIYw5XEF1NJ0O5th8tqCSC955gwijcd8dXRGEdtPeukxm/tNDF/yxCqOpuXuNJc83TDTWfrMNO7c+vSCxBC2DGnqP5Pa32+baBeX+rnxfLvp/gj9xECOGQvh4MRqaBMzbNL8mOznhhkp00/Hp+ZZ03/j+bBq/Le/bxiO1M9hy6plOXm603yRlmnN0+sX0t8bZiBKqI/nW8M0rs41KVatA8XEOKnH80lNRLqg0/yaZKTSfPMbAJd6o4TkwR+326px1dx3w3Sl9UXU3Yz/NvIh7VMh/V67cXdIOPG5ZFU95vZ5m3YJ01v16vXoXp8+ZibauQa96rmnmNRJZ3UTITIR6SENEz2TnmNyHRpOjO+J8de0xz1PtJOfA9pIpKbdEsPim3k9n152eHr+Net2yxxO7g/j+zwhwkRWMc6+nOiPMaOt2jkcv0+p16eog7i+HZpYP2xaw/sn0YKox4yYGk3M2/QetzDx+RNrmtuyqt0mIxn8qvFaTIyHeO/j/j2aIirS9cOGiX3RI62GRdqfXTa1n52odrkU77elGv10f7YRK8WqcZ/mnWQT7RsmrhsjNtp1JzT93dxf6u+6D4xSxItfNa4C44geObEfqMe/Dfmq/UvSHqwnXm8mrpKtOmoPx8eAdq6ZcTu29xX7XqjT2rs0Xu/EgBxfdS4JE+tg8xR+3E7t+r1uun9kZXrfaMdZus9mnZTqbiKuOjw4CHezXlq0yvAYBMNHPvzZJ91804v0OTsf+JzCB22kfPDDt+08cODAJoVCoyOVqzqxnQ4dOnTo0KFDhw4dOnQ4ZShFPRphVY7VlqXh0gXXXrv38gfjVh405vJTH7/l0VYv7PJkjL3N6gS7V7X1KsODbQ93uF+gI6vRMnmNZ6/xHCfGp/W0NQxH6n8zkRsoE7ko4e5ykZpxk6+6XhpHbSh58oCHVR5zvdqTnXKV2py20fT1pWEcG0/gJJNjVj2vHz+nGk54yidy09QwsokNY+aanJHVOTvVSaa2hTDJ5BBzyXSV+qAcfw4mPVeTc1ZOXy553kWlfmuY2TbJaFXOYJtb2LSFjt5qWe0Zbhi9+elx0D5lzZhlba7rJxiQxmPdeFzV9NLm16XrNO9fOb3h2+SiiJlePtt2SLlCrQc4m2gfxjmEq9a58fUnmYbJnJkmx7T5zGLi+d1JlvKmfVbl1oSF6eu24725XsPAlNPva/pd7V91+yvjt02Mk/F9u9Q8idlEx7kSZPr5G4aw8cA3kQjtOHQT8wPQ9ap2Te2gQrx3WTX/G2Zbrd5H9PRzoicYOWiZBl2l+2/G9fL0+2XVuD9Z7oySiVzL1ZEWksbUPeRUnrba+fx0P4eGaVulTkgAwonxQmHD6tPMxHpUjyNBVu/XbYTI7GnOv4ZRlVXrTYM0jsw049ww3EpW5741DJFNYzWcZO+YPI80r6sZs7MnWXcb5lxW5ZYGP9W+cR0rT2yvZr9pIhhOyJHXE63v2vk1Hk2JwWqZyqYf8vG+wpDpnC7bMvnTjPl4rROqeM/NfGmY3DZChjEbC0jKtWwjb5p9Q6aZyfH8CdPjZfW4bPtfj+ejsCpSaHKeH5/eh0lMI3fzeZNscrv/TuQgh7XpfaNVz9F0y3D681fP18l1SPnxOttEIE2NzzSWZKwx0DKxbX+HVe038VzKT5yn0v37hvX1U+vaeKKv2l+C7s7dD0mEk6/D3qSfNCEImdrMxz/2hcd9x3du+dSDcNJ/cHDDDTec19RRCQRMnp84UTt06NChQ4cOHTp06NChw9c36myBE4dLjq8vf/nL5z8Y9/GgMZd33L5yVlUtoMlwlASvVlnkjQfHd6Pl3x0aBm/CqyercrukySVpGLl64r1pnKhAo4I2ZsrKifcz9iQ2HlhZpb7V5hZN5CQ2bJDyJzKsq6/fej6b3AR70nGrWiYyMhfRo5uNPZkcTQqhifkKMymvSSeWI36OTqp50aPZeMl7rbLymGto1ONWecYnmR6V/jblMVXxvqZUzQyqUSWVhmmdYHpggslTq9phNYPhxj+n96hJT3HDPDTMiZrIWcMyZogblcrUH1NMq4VwcHrcrM7xuc9oGOk09prclOY+1MR9iBnn1qxWV1WcxFM9MV4Tw6Gaz0vqpSJr0rXr6de3+TtMzyN60/dNM2cmmY9xO0nLhjN+vZhxblY7/po/F3eznUy0i/LtPFZhDaR8kCnIKhXeZjz51Uzeamaiea1Z1b9h6rlUo/Lc5Pi2OZXNfJtmaNocrJCYap3GU0jqk+bg9Dxtx32+al6s8t+2jE/z+Y16a0hjIl81T+yq/jxNf7A6mu47m1g/zPRajBvnrLVtnNZjVZ5kHsAJqqehn9rFrnqeVRERJ6iknnBUWvX6yXnjGDNTE9eZZIQapjQxSGLunBhvdjrvjWxiHH49xsameaIncggblU+XxqA7+dllNcN9AuN0iv1r9k+MIzuxfjbzM1+1D7pV4/5o2t9WReikSI9xZEA9PW7DbOxbvZphbJiyCQ0DMRORDG7VPtCsx8NVD7YyPS8m54CYND/UxL69OlIg3Uc7D5en1wVlV7GJq84NLfNcTK8PzV7VXqiJZNDTrw/ZdLu2ESirx0Gjbt7kuK6KMGrHU396/jcROq2qfbNm1WlcNmraKQ+0VZ8uJuZfOT7PyOr1pZkPq3NFm7932icPsuk4tV7K6t+rAqWzSNiR4aTP3tuq7Q/mnT7gOHr06AKAtfFAKr4E3eVcdujQoUOHDh06dOjQocO9ga+GgJDZ6CA4duzY/INxHw8ac7l0zM4rFqhd4zFq8ijCSSx0D13O5b8LqFQXUmSe6XwV3Xa3znJCbYisS0mRQVkfwpoCl9Q2xx7ERg00euaCLDM3WMPiikdTIGgkRMVSWwxwfiUqyolg7AzeeaL/cQmtdJsKFlX+GtbQtPW8NDmBgGUWRwUiWO1xYRGtMoS1CAGrwMlEfp8KUQm3zTmKC4A1FudrcjNH5RyQYSlw1FgylBnhwwp54Qm1Q7m51EyOQEnAodETDFQgMxlojXMOEUGlvGaPSjkbglaeEEp07gl1Yn+NTYzGZO7XJBMKlo04KpQcRqEIyQusGSCTXk0pVvVvqleqahBBqZijKRK5VqWGiHhgmazoU1cjkJrBYBMry0uAJOXYeJ02d0qa9aFOq4iJdaAYotFgMoKvItOpFOM6nPcRkqOUQuPx4jAYjDFUvodmJo3LSbVEN9WKIvNoNEatUEtJo3CqlSVIiLl8IpGJmazT2jKE/bhxmIrar9C3s5RVScCSswZB4fEEWcEqj5MRCo2oLLa7CVGVG42xA8RpFArPCpm2+DCpEmtTr+eoRn1XemRoakZYLE4qIKAtBFeN53HDJAtJdXKcw6hQoBqFTBfX/oYZFab2AUsPj0LwZOQohIplMjXAe09glOZxj6aIdHzvEtrEWsyIQ7FMQEEYoFU2ER9TUIcaRYbFAoE61bqzyhIkzncVmtzdtRgMSh/G1SOs2ohPdTMtGV78xH7GBBOWttpWVXhjWhYK2lqReLR2uFCSZ32893ifo1VOCPvA5mi3cPJhmUaYOqF+5OoF2CAiSc24RhEwxhOCI4inyGcpK4dWs4SgUDpDQhjvz/oweE9U/1UgjtnePEuju8j0LN6rNGZnp9YNCU2Lz0z9/kSmGTQaT4XCYlWOE4fg49qr7sBkglQ5gZIiCzjn2jqrKUFtos5pox6b6jT6nQiaMPF5sc1irrlQpXupmsHLOD9SI2GEznLEmxTdMYisk7IQElupdXxf8Oi0FmSmoPIrFNqmz0mvVQGRmiCeIAFrLLUvUfToZTNIyPA+rn6KjBof28Wspa4W0WoNIkLgJvL+Gqq6AlcBO7E6w4Uy9lMo0xicjc8SFDblPwuCcDitAwVZNkNdfw1sEXO4xGGVxgdPy5AGPTGubayrKBC4i17WY1SvpHE9Hz/PLMf1182mffwwWjkCS/TyPqNKY+kRdaM9yi/E/SUxcYq5dJ8H0EpQ1sfSdVrF63oHNgMf9xekQOuCwIjM9Ki9iv28qj7mOPc8MpxW96lE0GmfCV4wWYGv16R18EicO1M5pmkcpLUv130qfxeZ7lPLiExb6mDSOGsifuL8UC5MnV+aeRzkGJnNqV1karWFUI9otRrEo60lhCztB0LtV9JZIAPmY3uFHoKgmEOhMHYftVsmM1tw3qCkR6DE5g5Xroxz61dFGKhUJ1Xa+pcdHhS0kQ6royKaSBkV86oFSjdE02NlSc8+GLdqu97q8JCCNiilMGoGn8pYVHVNnvUJIbRFY3VzKtEpvC9tdkU+w+LKYQqzldKXIII2OSFIXDypMUUPX9Z4F2XDM5Ph/AgRQafNptVhSCUOQvpcg2k3gIwiGnmhRquMoigYjeJW4aUJm1ITIjax3EeW9fABgq9wfogip3IxtLfZ1DQmGq++RiGMhsvp2SsKCmb6M2RZhmiPc47RaEjlKnKbIyLxkAFkNiN4RZBAz/YpnUYQQhgCilANQWcom0fF5nuAw6Ew5FlOXdfp8zRKbDp8TCx2So9Pj2lRDEqlqgxNaGaIrgJJQgvaUpdDlLWIh5Xl40CBtTnOVZi0CatVR2uV+k0rzcDMUvnjePGIr9EmRxkdD2H3QyldkQpPIDMFtV8hN3P01YAQFCG4NDqnw9ykPcrEw1wdSnLTQ8QQQsDL6B6XY6UUIopeMWBUHie3M1RVlcy/eGivqRjoGTyeMhylV/QREcrKoXQq96TjGPOuRqX7yVQPH0q0ngjnnAjZU0Qj1GCoWnEeaZ8sNGrfcl/CptSq/1ftffjgUWQYYqiPBgo1iwvHUEpRFGsoy5IYTjef7ieGzQU/AgXK5ODBKIMXTxCh0HNxnoSaTGf4oNBK48XTN31MLiwNj5Lrtbjg4lzBk5FRs4zynl5/ltHQobAYbHQ6rA5zVHcTHtuGJTfiIlHwJ4RAZnpUVUWWZXivCTJC5z1CXUeHyWnASYkiJ8uKOF59ifceaw2ZziirJayew4U0L0MsZ6CUjiHxIuh+n1BbcB5QLI0W6WXRsNHkTAumNDP01MI+AwGtouibQrXGekYfrTXOZngX0xYKO0tZ78WoHKMMThymnW+r55+eOrwb4mFfoVAqGZdKERQEqUDFfSgEF/1XTZhiE10VHDabxQeF+GRQhjTTtQY3RJseKgiIovIVvWyWsj6OJQrmOCoUQi+3FL1Bug+o64K6grIuCcQ5mlEgQK+YYVQewzmH0n18GGFUD5stUA2PgrHY3gA3AhdG7V6iTVwHJOjkpjPJJRn3A1EapRQ+WOq6bNsDEbQu0DpM7b/TYbwT64POKOsSoy3GFIRgcd5F409HIR7nh2gsIjUaw6gaolggz3NcVY/XdKXibSQBn0CIe5d48Go815WaXkOUIs9mqKpR3Iu9p2dmcd6No2NXH8rTehNCIKdPhYttbjJEhMzOEUI4BVkQQ+WH0TEXAhpDHUZkLKCVxok/yfwffxckGdQqOk2S4yPUJTrrEeok3qZUXHPpYZRFa8GEOGYVGsK4X5v1R6V91poBta+AHkKN1X1gEegiBzv8OzAuxa+1wlKM5RffevFatmNqk5bpulEdvok9Lw2DUUx7yFomqsJXxyNnoXqM5Fb6xQpibyPUNZm9Lnolm1ysLNV9dNFz7ZTD5oKr1icPXwFiUcogkpRHfQ8YobBkBip/DGVuJbNVrE+nJtXwElNo0kbt++hgUCoxVmEZlEMZGI5W0HwLOrFHRiUmQ0JSPe0B87jaItwK2tAf9KmWh3iZpU+BMMJznCy7g6DvYtfuOZ7whCdwwYVXcPbZZ7Nz5wxFH4rCkOUa7AjvPWU5pKoq9u1b5KtfPsJNXznMFz6/l899+mscOahAzTB0h7Gsx+GZ653B4ugYSq3DGqjrI+lgFDmY6ZxJh6ghmhIle5ntK0ZyPRJqsv4Mw5VACBmD/gzOT9R3VB7dqrn2k/ETGAwGLC/1CX4ey06UUtRyCBCMXo8Pi4gbooxFvKJXGEblnfT7Hhc+gQm0OTWKMNVfVWXROsdLyczMDEvHN4PfgPd9VhUSvU8wrE9+w32IHKIY3EU5HKG1RoWAzXwyQFPOj1lOrRFzTEMdnz/Ue3EiFMW5DJcKFOdgtaEOxYSBNmb8FCF5PFYYlUuo4nqUFnxYpp8V5GbAcFgzm/XjwdM4TBiiMks5GpHn5+KqtQhzSSk4AEJuLaU7SNZfRrnbURyPh7pWZTMkpiv+bHIHwyGzMxtZWewBaxnkG1mpXbrvRv2xXjXfG1QTR7tG5bhMEQKKmEO3j/78ItXKEnW9Qj/vYYxhNBoRwgz93gy+PEqQCtGavA9KdlMO1xFVnz0mX8ZXI4ydw3uPsITRntwu0csrji/eis36zJj5+Hz1Elk/Q6oVnAgu2GgX9megKsjC7uQEuI41vQEj+xGMtZhyM71ej6qO89DmYZUJ6SeYYAhJ7VrXm9ILFqe2Ytuvcc7hK4sKW4DzInvrAqiD2Pza09vws/nYHr4GLWQmx6gBwfVw1QwZa5nN5zkyWowGgK4wtsZV+8D2wC0Qhlk098xahv4r9PIldHEnRkYYnepftmq/SVFVrZp3J+Rapv1domNBJYbV1QGtNXmes7i8hKqekuZxRXBDenM3Uw9H+NAnVxqV1mlpjMGkfhrM8ZM7a1Q0KEIACZqs6ONKhVYFRq9BnEExg1EzSNA4MlTIgRpXR5YzK9ZQl2Va33UyujXiF8Ecxahj5FnNTL/k2U/Zw4V7tvOIyy7hzK3rmZ3XDGYNRQ+01qysrBBCYLgsHNw/5Jab9/LF67/GJz/xKT537c2sDNcy2z+bqpwnhDU4CrwIqIOonkJGFSrfDByO8SQLN7CyeBBlfRqPGxERjFrCikKFZHSaZYJWZNUV1MFj87UgFscyBEXgDpRZRumvoFRAJY0BLRoJGp3qNNr+kKWlJYr+RoajNYg35HoNVVibalBKYiTvoj8zZORvoactKqylHA0psuhsQ2XRuGcl9hN9qOZR+ix8aBSyQzJss7hOOk0xmKFcOUbdGKnqFnqFo66WsJkhpHGnGwYxjVNljiamso+1PYKrk9F6iKLXY7i4CAyS89ciMpFLrMtWdV4pjZJA4GZm1gxZLm+mrw2ZXsfxpePkvRQBVa9LnzuRu43Fh4ASzcxMj8VhBX4PhVlP6fuEWsW1UpHaUqe2HeLrG+j3RogcTdMrMto0zyVzqT2PYowhD2czGg0w7KAOy1BGJ+4Jue9tXd6iO7s+JKBOiPQgRdy0f5eGIU9OPrfhQbHzOuayw0OLuMwyrORULnqtZwdzvO53/l+27mgdmtEGas4q2ficClGXYzSCn33pO7lz352JWVSJQTBTPktBqL0jI+NlP//zfOu3nBP9h5OO0OZsaMZ7SWbBpbO0A/ICvMBNNx3gZT/59hT+otMhPUzceEgGgyeWY6gZDocgJYNsM3U9AjyZzfie7/9+fvTHr2TPxZClaj1aJwfrpFr9hM8f4Lzdmic/Md63K2H/nfDJj8Hb/9eH+Ie//wh5b8Dy0LE4WqTQfcqwRF0rMAZtTPKGnpQ2Q6HomT6//duvYvtu8F6wVkXjtEzRnHp6HdTTtxfll0r4+7/7HG9+4zW44GO4MAFji8gmqwFK1ymUTlFVFdb2eOlLf5CnPWNbMi4nltpVjmtroQxQ1/A/fvef+eg/X8+wrsl0QR2GpzU+PRWWAqMsj3/843nFf3omRuJn5grqRqdibB+OHz/Z7t6DKgJKKZaWFL/wc/+TW7/mqFP49sm3FNV6uM/edg7/9X/+HP0skgHag6/SWShdvz8bx6jT8efbb4Vf+LnXs1yqxIDG8RhCwDDgx37sP3LVVWe1hMXkXhUPJ9OOfu/hT//oQ/zte/41sacV91hGY+I57o7h1Mpw2WWP5Vd+/fuZKeI5XXswJk2lkEgiFaPgYj87Pv+5Ib/x6j+l8hqRGA6OtvF7qGLIN56dO3fy27/1UxT98bpRltDrp8BIB3kOTsAaGDkwCt72Z7fwl3/5l+w5bw+/9mvfTbb2x+L8rtaQZTAqYTCA2p2Mnxy3Z7OO6PrkRN7IR8Ymz+H//p8v88d/9NHI2ATP0551FT//M089rfFbp3NpY3vVJey/a8RXv7KX2245zmc+/VVuvP2rZKylpsYag6uOY/pzeOfIen3qkUWTU/uaNfML/P7vvZr59VCYpEN1suwW9XXI6knnjYl9oBIhFXycWyHA9dd9jVf84juxKkNpw3nnnsNv/u7Pkqnon+5bqBrftDp5u08GkoikgNcQx3PwcPudBziw/zh33L6fG2/Yy5e+cDPHj/o2amOmN8/KaAVjLd6N0Nks3kfBKp3NEbxAELSOpQDyLONpT3kGP/qS5/OkK6OvQtvxmhUSuS2AD8LGdWvb+Sa74Unfcj4EKEcvZN9eeOtf3MD/euv7ueGrBzDEEPsY/hjiemkGaW4XfNuzns2Lf3InuYl7VAjgUtSoUWBT9H1oNLsM/N93LvKHb3gzrhrFPQqLVZZvf8EL+OEffRL1RN9E4zKRnBM6jN7HZ/zr//0F3vrGT6b7aQZGvN+Fdet43et+noWNgUGmcSX0s9j3admP/Z/6LEjcz37gRX/EysoKXqWFQKmJASWUK8eADI3GKssjHvMYXvmLP0CexX20Diefl22JdUnrwUy8j6ChLCte9fN/y5duuPHuQlkm/jcgBDZs3MjrX/+LzKwZ0bMZeIMxUIXp+a/M9H1Iupxo+L9//xn+5A8+TumHqS9iCoFSIX1kwAVHQY8nP+O5/MzPPKNtErWqQklo1vX09723wSte9jscX0pGarGGEAKu7s6gHb7Zjcswo2Epeq6lYS3DlIdTdf3z7xCNgmCjYjmaHhb1cRw5hoCiRJtbeeZzYPO2mJeXtWqiG9P3A2ltngX6bXbuL7zsy2RZhQ+GoLNkNMXV1fsCpTV9axlWh3HczjOf8z18y7c0GnQ1J9QJ5Gha/AMaTcAiCA7BYAgUfPVWzcwv3sri8ixWzyQ7IamvUgABZQ8hbkTRX0s5rMA7enoDlduHMl/jO77nUn711S9m9/lQ+zvJTYZFMVpZR5ZrRIaooFAphE5UaI2FEAKFzTm+vEKe5/RnZjhrt2L7bsXV3/V4rr12hp/6qT/lhutXyNU2ymodsCY+j/cEqSMDqOoJlc4JD5leYfOWu/iBH4be4DiCUHlPYWZaw0JN1u1qmSoY51qlc0ZYy9v//E4ydjEKFUEfwROA9SjdR9RyimiIJy9jFrnyW2d4+tWLWFQ7fnTKlVJpXNShh5M8hmQBf/WXB6ncXhRr0cqd9ujVrFBox7J8mcseczbP/Lb4pHUoKbTHtON5PrXe0oQXJKoBuuBAL2MwlNUCr//dRQ7eOUD0gJWqUeMtaXJrAILSaEq0LNErRjzrubFtbfLCSwrvBEsQhaRTS5VyI/ffXvALL78V2ISoHspqtBdsVlKWd7H7ouM89WoQlrGosboqVcsSKBQjPBl9gmT8/d/tRcJtKLUFJZZePsOwMtPM1Cobcpx7meZYUmnU0sMAgWXm1uzn6m9rDq8jlA9Yo1BKjxkuDB4YcRhLzoaN6/j119xGFnbjRBNqAWUIbgMQGBSGldHNfP8LBzz72wGWqKQiV3MpRwmquiLP6hRP4bBYhq5PoTS/97ufw3Ezg37F874bsE2/RvXe2pdYo8bh+ieonzbPfSSNo9kpr1hI80NYSaFxs3zxyyt47mK2P8vi8E62bT+fp1/t7zmv8usFjrRheJNq0gBn4uVMqupirvvsft74Z+/mL//yY4yW58nZQjWcw5BT18fiVfQcEjy92a/w3O+CrH8gjZsehsmc7ePp+ZraofqkjOWUAyck9nLiOb0H07sTS8Bqj+cIvRnhqqvjFStfURiw7XyLKp6hbefD6bdzE6GH488PKaPPME9gPcK5SIBDB+Dzn7uFd77zXbz7/3yYvXddjqKPOM1sbz3LowqhpJfNMaqPohgBh+j1F7n88k285jd+jCc9aSs1B+ilfcAF8D6mUvTshJqoVq2tIgScOHxVY61lbtYwONfza792Hj//it38zz/4R171S2/A8GhQMwTZivcGo+YIIwH2sn3nEa7+No/iGAUlFRWKrek5j6R1tJ92tUBAsfeukuzP9uJkLd4vRb2D8ghbdmzgW58Z782qESqtC62aNTFHsgzLKB1zOz973TFE3YaoGYwqYsimX0aFIUHdyrOeC2vXBTSBymlyrcm0SzmCWZodh5MBbamqfkwJGFYxZUaiF0HoMc6l71FYD6EmhEOcf4Hh2S+Ioc5W24mzZWJe07wb1+HtxzBeE/CUbf3XN73xZm698SBDtZBqMjfMZaNWvIgKMQTZAFn+Vb7t26E3qFCMqKs5jDEYczh93rr0+Ycm1geDI6DJcWTk62Z4wx99Cvw59O2ZVOLx/gCio1cxkxzxKzgc6zcrnvaceB9xHs628y+2Zw8oWj7r8AH4pV+4DZPa2dc1PgyBhVVu697Epu3oYgcfdPrlJL9zTNUbVoAaJb2RgvAghTt36jgdHlLIe3MEfFqiwTnHygoMh43QQ/rn44HDT/4LQulqllZiyJNzDudLQl2hrEVlOTqLYYcSakbVCCGwds1adu3aSu3Ai+DFj79WfU6QQB1qvPjWa+yIG+Lmzes544wzEDzGmCjQAulQnPJbklu2HI3QaAo7QxUqlFK84hWv4A1v+HF2755nxa2gtU4J+op+P+Waah2/lMYai9UWowxWW6y1BALzs/P08l7MOUTwAYqi4MonXsEnPvGHfOd3fmdkA7H0TZ+AR5uMu09IHB/ytm3bRp7DUrmEIBSmQBCGZcz5bPuiab+2b2JbDhNxeMYZZzCqR5SNgIy1ybVqo3K0cygdn6uwBVVVsX//fgJh+vqrPscmtqp0ZSzrXteRCTI5pV+6f/xiIWCt5YorrojSH75Kwklq+nmDZ/W/ysVDzuQB98ILLwRgpVo6hQVb471neehbwQudWPLSldQ+Pm/tamL2jWZxuMixY+C9R8X4O8RVeIl5xlbHfEHXjPOJcR8kTLVxRkYtNXUd26HIC4qiQPAMq+OnvyGl0ECAsnQYZchsRl3XlOWIlZVlQojP7oOPoZM4hsMRdV1ThzoeIicYDU3e5qZeffXVrIxWkmGZ44PHeceoHJFlGZWvWB6NyyBkVvPpTx/nve99L/1en6Y282K9yIgRVR1Zgcxk0+N/9b/V8+GE+RHrmy+Xy1S+onZgTMr/Tp/pvZ/uj/vwVdY1LsRrVK5iWA0pXYkTh1aaPDdcfvkW/vt/fwn/8i9v5qqrrsLj6dt4WLVZPzlIxvmfR4/GcTM1N082/id/fzf354JLTGBsj9oJTTCFcy5+Toihsr1eL7qWxGGNnd4fJvYEH2S8fhPaNgzp36QY0nK5TFVVLdOzYQM89ak7+O3f/ln+6Z/ewY/80EujiJc2LI0ORZkd3aeqKxSGLMvQWvPc5z6Xa655DY973NbE18V7q31cY4usILMZglBWJXWijEKAECT2RZZTFEWbf2y0iQ6QXPFTP3UV7373XzM/Ox+NUDdCa4NPInJWWeq6xuEYuVHMq055y20/4Qky0R94jh07liJFLIRhygHOsdZSlmkvnBi37bXSNTKdUYWK2jfhxtH56V2Nq5fwIe6NVVWxtBTZ4FpqcjvOsW7HeRj3kZeoLRAZ4TCOCJKQmMNxqFHpjsc1Wlke+chHRhd2FEM4cd75iWcSz8pwBWtsEu2zVMQ5vWvXrhSure4hssVhtME5x/JynBcuOIrcoDVf//ySHIlePJV3POIR53PGGWdglKV0Jd4vQ5bSLVwVhZ+UwmKT+Nf0+h0CJ/SRIJQlrKzE+STJOe5DTZ7NdgfQDt/8zGVoBBpUndhKn2J1TrHeVYdvSohOB9CQTgwm1eVKuY3VaIQlIzcDKj/EiCO3MBgs4XEUMh9rBrZhZfMtMxQ0GJ1RDYVcrSMjx+oZnBKCFyQstfXJrJ1De8HLMtu2bGTDesi0x6phKxlEsOMUPZ0YTDdAHKgiOol6qsIrIYhhtgfnn3sZX/nqJzD0KRnGnDU1AlZAFxAU2s4RnE/M312IvpEff9mzefVv7yJIhVaGNXoTKmjqKqBFoQqHMaQ4lyzFdKmpsNCm6leVogBzA14CQokxGhccYgN/8vZnM6rv5D3vuJXKz2DJcL7CZnO4cDSdyf1E/b4YS6ZkhvN3XEzmYa5Ym5Q4DZnptXueNOGbbc5mE5cTD8omP4YxlvN3zbD9rBnuvG1ERQB1exR9YFNcAzIQcTiXo0JOf1CwZmaeHBtDsXzROuniSpbqcIacgYYqHRm1gARPUUAIA2o5vZxLzYiSIcof5fzdZyAcJzcaw4BQ19hsIaWOp3jtbCJ3XAzoGMIaWETnBVkGl1y8ize7L9MzfSpfxxWwra/mUi1UTaAgA3LWk5mSnJhnmWU51vTIjEJSqlAmGfXQYfpDFvqWYwYKtYZRuQx2Hm1no4CTD0gwKF+S6chUWqXQoQmz7SGSo1RkCoLWOGewAXzdo676KAIZBdoOKF3yHjTzXPR0vcO2/l+qsypNvNaaKEThS2bMBmwArS24IShNrnIwORjdvl2HjNneCh7QPieXOSoKQsjbuHmNR6mAc/u55DHruPySLSiJ6sY+lChXkueK3PcIIyjsWvo9EJZYcivkzPCP774VJeejRgWZFxjBwmzMmQwShThtoREp2qdUMiEdInYcp6k2TRN2apooyAuLJ4Z3+tJRsAapcjKzhuBrsjDthb6nw+5qZPo4SpuYi6gyUDNtLJ6E41izRGlKFH3Ov2gTf/k3z+OXX2n4k//5XnBrcLUit5sQN4vgMK6f4lBmCaHGsiaWQGzDqBOD6WebhhmPi0mGuzkXSEDpDCVNqVcVwzgtFOT0TRaNj7qMVf1CSaY0WjT1SFH01sWPEDNNsui0QIUCQgwJPSE8SoS8GNdl9M5Re4cxPdbMWdbMwv/4sw086kkX85Mv+R3Wr7mUQ0eyqDjMkH6WEcyXuOqqc3nTXzwbqyH4JUzQZLIQT/tZaus6Gl3KWHoZbTq4aULSQ4xdNc366wXvHEVmwA6Repmrnpvzhr/4Dr7/u38Tbc5hOFwiN/NASeAgEm6hxxVoNqDrHCrIZmIbW9mIEgXORDFXW+OtYk0fFD18aaLIjskoa4+rlullccoaBqjkkIp1cAXxcX/0ymElw1iY7Q+w9PE+YDRo1Qc/T+VrZmQdM1nUqi2rFYLJKYwBpVFewDe7cI7WhhAs3kXmOwigS5QxcQ3TdfREIMCQ3CqMlFR+hXN3bsQoGAxKkBG5bErzxq8izuP4nMlTwIgr0XmOdhl5VvC4C5/HH7pPI3mZ1qAUOdXsc0n4L2cNZShZkDUUNurLVq7Gp3B7sf12e43/01xHpdsp8Qg61MwPLI94xG5uv+2LZLqPsZa6Ogo2Q9kFtMvR0kdwaK8oDHhKrErydsJYhdvloGBFHaZf5Fg9i5JYGzM3AySMqOqlcYSRSftPqj8/Prd1arEPCeZyqs7zKjOu1aDQKTJBP5h32qHDQwNGx1IPS/44BUXrMW08y/dovAJFoajruvV+el9G77+aQdloFToX2UerLFu2bCHLTvGgpsZ5EuJCUphtyn7A9u3bWyapTWALoQ1vRGuCiyUojDJorbniMY/ht3/7exgOo8d5VI7azzJGozLVlk9p8zuUms41lOjEreu4iY1zlxRGR4Vbqy1GGwyG//bffpwzzjiDjKxtV1eX9/j4l156KXUdWRSrbSyl4lyUyz+FiBljYvmRtWthy5Yt6bNVZC5jJ8SfIzVGrvsIwmg0Sup58Zkm836mD9vpLOY9AvT76f3lCCenHxYrCIUqWFhYYNMmRUbWMi2t0uo9tgEM8gGVj2zazp070eiW1bgnlGWZ6gNDnkdWISRPvrLRHjUGej2byjgIS0uJCcty8J7gqlRwOyrsikgTlTdux7sxYLTWGBO/W+IYACjd8n1u12YMBiIrXNdxOJj4QfGBmgmeKp5kWWQ+PL69x4ICT0qgS20SQgBteNazntWyYN5HJijPC7x3rQHTjOHSlfTTQfCv/uqvGDCgpo4RCWE8FiDehwhkWXba4yuq/JZkNs2xZK7KxOSK41/da8MSQBk7XjQmq3wlQ8fhKHRBnoyxEOC3fus5POc5z8FqS5bFEjA1NVlTXkhiP2T69J9fGzMW2JWYU9wspc45Sh8VjfPkzcp0VPNUCnq9U2gPmUjWTjloNIElSiEhxBQBHxm2XtFDax33kwBlDT/0Q0/nv//3/86xY8ciaxRipE1d16xdu5Y//dNfimxZ6chMNl4XjEkJ1wrVRGo0C2cjvOzTnmHSod6P9w3TDLSqopf3GFUjrr56Mz/zMz/DcDhk0JvHeUflYySMMVERt1kbyO/ZITEajVp2UCtNVVUn3XeVOvliYa1NKscxasSLb8du7SMLqNHtvu5wDIpBvFfF9N626nNiP7d/iO2qJr0z4zky9MvM5XPs2nV2yxxbdWpcSj2S2O9JQVeh2LGDU1JqFuJ5wBjDcBjncz/vx+VLneL4V4osy3ACT3jCE9Dk5HlOXa2k5HBBXBnXvfTvZGvpCSLcRMXsuIfEtTUnZ8kvYoxBq153AO3wzW9carvXaTzK96NSoOioqOcW4hdDhCFCQFCI0mNZ5Q7fvAjz8UuVMYfMr0H7dZBycjw1tYn1tJZwOBUFY3IKTCgQlSFaouBlTvxZZQRlkcTk+RAwxsScCZVU5WQElIhz6Hw+LcEGL0Muu2ILovaj1SG0n0XqWfCD+AH5CMmG8TOk1xKH6CVUvhwZtDqjl1UYtcQjrjAEjhCQdNJfAVsD6+NrvUAWPbBGNEb9G7/568+kZx19vUQmwkzeS2GT0dEvAcRUiC5bD3wVjiNmCW+OU5kjLLuoWJvl6bDoPNbUaJYja+py8Bm575F5zdlb4ZW/vAPJ7sCbChiA2YTyc+BnQGJdL7JDYA+glKD8DDsecRd2EHPGxMV7sUai4IoHzxCo8Loi6BBZJPLomLWBmoKRWIyFPecNCCyRW4HRdhjtREsdFTZ1AGoqOYrLSwwGLTmGGZzLo1lkIBhHMC5+RsiTlR3rfhk8w5FGqz5OFxPlCU5j+OqcoWTs3LKes7aA4TjGLEeJf5WhxIEfQRaQDErJcCqLojIyjB5FDYTNFPUOtNRccvkBlL0Zq2pUysvEz4MsxLqkkoFewqplKjUi5DP0RmAloLTDUWF0NHpEV5BXUVNFoK8ES40ZwIokDzYKVI1WDh80QdaibMx4VX6ADrPtgVuUR1TA6wKncxRgZIi24GUJp/pUYqmJCqKoMn4167iM61vGGpeNsIdNCrEDCD08ywhDNDU+lGQFKew1j7XctEG0xPvqTaQzB4ulhyiH6JKSWLokapHE91t6zPU+zn94wTy5CSgCWoMES6BGG48qjoI9Gs/0JeBmUMzyoQ94brhlxGgm1hg8rodRgBobS5DkQ1AlQUMtUPnI46I8oR6Cz8ArhpQ4E/CqQohzWXQ5Fr9JwTuGjYRqHQHIZvcx4jgr4Qi6D5UYFBrvFF4UohWVVlTa47TD6wrRVQyNlKga6MpU1sBHb4ygqcOEqklvEWePgKpxLkPkLDxb8cyjEYw5hjVLvPH3n8m56ytsfZTCFsCAIVBnHpNBz/dRUqARghVcNsJlo8hY+tm4ZpuaICVoF9cDraLzQ8XgPF8bpE45vgJKPOhlKjmEGKjCWjwFtc4ZuhAfEcGKwhDSe2L8hpgasXUrVCMyi8gsQQlVqMAEQihpaku4Oo13rcBogrE4pXFUBD3CmiwasCqyTj/xkt18+wtGOEYoHcgKhWOFX/v1i9m0PgqIzmYWj45Z6CqW0/Cqh5CxPAyt00QqQN8Jdl/rgwypzGbQKnWlxomJSjnZLLXM0s82YQR+5VXnctGOo6jRbQQKtJ4lGIdXFus12vfG0S1SY0JN0JZaG0IhhL5QUWGUkGmPDh4yhZcaMRZHj8zY6EpQZYoKyBHJ23OZSsuWMELcMpmN5aYUPYwp8EQ1uqCWcBxHJN5TjgeGZK3mjwMd2vUd1SNIFsso6Qplbo+1hP2Z+HIDqF5U99JVusAM+DVYCjadaThj5wEUQwzrcdUaghxD6WUIPQg9al0hWWgIOjAlWX9E8BrE0rM5ITjOuwzmNxwmrzbFKKviDrBfA7Fo6ZEph2JITY3DU0tzbplHXIEqKoLxKDeLcrNIfih+SSwvha4TA2ujOjX7ydUdPO7xZ2D0YXwZleYpFYQ8RYI4vDmO4zjBSHqGlNusmq1Q2sAhryGTHpaCwoLXGct4UH1GUhK0BwoUBdqvQ/s1KMqoo9Cc2zo8yAabiwr8qin1VoAy8SxNrGmrQgZhHs88Xi0j2V734Nxrhw4PJ6goXkPy+Gml2bFjR1u/UlI4oIT23JFyJlc7v2XsZFVjj+HZZ59NrvOWZRt7VpMEXpZHicbEUjz2sY/l0Y8+Fy+eXnHPnkORyEhmJoaV11JjMPQKy2jkxl5KY05O7SXWBuB7v/f5bNiwIbaHteCrtnahat36Y49+pjPOOuus9plVkl6U5Hk3hiRuFNocxAlHMxJCW1dOqcjYjevM0dYae8gv8MZw9tlnR2MueaoTIZHoFt0+c3xNera00Uuql2ZMZM/Wrl3L1q1bV3md1X2sGfnwRr+YIVDRUJQ6SWzs2bOHCy884x55ByQeahsW8h3veEcMj6wqyAanxMyXVQkhoPO8ZceMiTU2J1lHNRl90DLu0uZaVlWcj0VRxFDQcI9F9qh9jTF2imVu4BxTOY2oaMBbk7UMr1a6zc1qmHGtNYM5+NEf/VECgbKeFu1SifVrF5Z7mDsu5UE3ubUNQ2osqIbdm7j3hqW/L0ztCZ+fypq09HPzGVmKyr8HWAvOeUTg5S9/ORAZwrIsOeOMrXz7t397nNemGU5J8M1DXUksgelgMMiRAFXpY2SKMvi6RGWKMC5F22oHTG4lIUXJNO02Nwc/+IM/GBn7boMnSMyj3bZtGzPFTMqJB5uZNDfGebzWROZ5TIDKCayo1pqigK1bt7bzgqa2KbbN45X7QexGQhyLzb5y0UVr2LRpE6WUZCrvurdDx1x26PAQ3XvArwCOQIWxS+y5OB464wYRZ4XSTRpECk8KTcHpJkXJJqameYkFLOddkDG3UEf2NOrGpa90mPE1UNPPo+LhM656LLMLMByu0Gq6q8jaoUYT10/FqnVkXoLro/08RtYD84QARWEZ12iu29qPQvRaeg2YRfJ8idofYu2GJZ5+9Ryom9D5ceAIWg+BJYQlYDmymPRBOdZv7HH2jm3jplRjj3wIPt1nQfAZAUNAR697pMTaDmju8ZJH7CCwiPdVCg8zkbVIebExT7GIeVIE7j4f+4FEQAfPpZftjAXXyVD0Yh6QItUJy9t7HZ+5TWSyVVMKZGxL93t9du/eRpAhSjUjbJzrmiiMiSU7PLzn71TpmTD+UoFheRioMNkCMENujyHs56pnPzKl5a6q5ZOUKGEGkQU8LpWPMRw9DO95181o2ZBUbUdxHKvJz7VpfKbpiyKzRQqDDwQXB3sdBKWyGJ3jM9oMaZVqrdi0hOhlsqyKxHHIUWSY0COMcmbMdjBLYI+m+qk1igolsdZfkILMzIIUuBQWrgsHeojOFlHZcbTOybIFhnEJxLAAYZa6ysiz3kSUqEFQaI4i+hDMLPEfXrqetesUnirVoPCI+DRcVStWlmjJtJA2/dXUCMmwMgAPmR5gVKxD3KTgozJcsOMaFMzg615q7tPP92qEnQQbxd1wiB9Fn0IOCo/Co4NBB4ORAiMFSvl2yGWZIYjw+CdcyuWXnhXz5tVhnv7MR7N544CqWo5zW0FISsvaQlYoRCoy6xCpUMYhegTG4f0mTLY9BnDlAa+XCGY5CupkGXW9iNFlrB1swesVgiohOwx2ie/+oQsoZu6IM0JBkIIm9TSYFbCj+JWCRL9pIdl4f6SOP0s2rjeJQisD1FywZwOGjFBP+llzJGTjyAf0uFqYZiIH3IDoVpQvK+D8C7bH/HKtIsMoOdpEjWtpF6dmXZCTLFz6hPPClGMrie+hQOjhyFi7AS68ZBNQovXEvtj0o+jpNU1W1eXq0KEzLjt0eKDgUUoTCPR6PXbuVCc9xOo29yflVuq7JQPTMTewaRNs2tSIBiQhnMk3hSq6JoneySc+8QmRiTzVfC0RjNUtg+ncWIG1ScmMBcFD+oRpBlGS4VLXNVVd8oxnPCO9N1KPujkVMVEMzhiUjgzv7KwaExQNyaZ1Yi8likWYqGDrg5yQuydIy0icf/75WJXyBdVDfEOcoKidVFx88cUxhUoalmXVaxPTZM0EAamTWnBiblG0+bUXXHDBeMxMd3g3Xe+l9Wl0EceUq6hdVDV93vOed4rdrFoByo9//Dr23rU3qjJb20YcfD3UdRoLaSLqzEAYrwGqNbbUqq/4e6MMta9j4LC1LbMvuFNdHlL0xfScb9Sth9UQAXq9uHb49NUsP4JgdGROGwZToxHv2LRljosuugjDWI03lkBKbWfMqd2gTto22XjNyrIxmTjJ6HrvT2AwTwd5nqc1C1ztEedQKWfZ1ffM/IUUcSAieC885SlPIYQak2U8/emPIEiIeYptfcExo+XdWPFXK03taoo8qm2HEBgOS5zzWBvz8eu6TvnH9fQNpPYIhKiC7Uq2bbOcd9553fRPOdvN/gJj1WXvQrsYN0NJkJSzfpJlV2hLfJ1wvbS3h7TPaqVPq0RQA2Pi/NXoVkH4iU98IhlZLJFyN2IDSnUGZYfOuOzQ4cGDiWqVRWZQBM44K7B+c6ybl6k+ujkfNTkQNI75LCmeJ3U6cvDjMFYJFhGL7cG5u2fRZCnZx8YYeHzy3huQkmF1mLlBxQWXxkPUIOvhpsLKkme2dUpGT2ftS4K4llnN7NiecenyChBfEOoB0EPRj7mnStD1PNQzzBTryO0adp+zkSJfRkYF+D74nJh3MUzPqSBYtCxz4cVRC9Y7j0mFv8UDotFZrAsWXJ7UyzQSYjU9lQ5jJHEEq2O44BlnFmzcXKJUBXomnbo9MHmIL0AKgvaIfvDDvpR4oObc8wWjQbkBmplY6F2IzJRYRCtEOQIx3C96upMRrmL/pY5CI+x5xEZgpa37GBvXTi3V0nmkUw5oo0LTsDA62iICxnp8WEHqAms3ojjCxZevcPFleStYNH0OS5EFIQNRKDuiVkcBeMsbr8NzLuI3xmGpjsW6zFM3ZE7wQUSjIjF4OuBFYZRlOIIV8YzUcUZyhJEcoZIjVHKcKqxQhRXKAFUZi5lrZjCA1QqNxdcOZBbtZ1F+BiUZ2ufooNGS0pRD5FFMVhL0MqVUlCGw4mLGa573WXHH8BbMAEy+BFlU7B6NPN4lI9jFOnqaM2NtRJlDFFx+xXaMWUnrUwzzbZctrSd8IY12ddNONs5tfReVugUnsaD9MCwzkhVqXbMiS7E9OIzXFTUjajWEzFEBZVsT8D4edVTAcYiVsJfKCSY3hKymkiVMVmLzClgCltAhtqfyBhXSiZ8aq1MePMewZoXzL16g6B1lMHOMCy4Eo1aYTQSrOMiUbYWzCBWZLdFqhTIcxtqSFWpGPsNj0FlBjWHJQYUDLQyHmswU5HYuRnG4AnyGZZAYc4MEjc7giidsA/oQ+gg2RVakOYM7ZQfFQ9t0TFEhqiTm5jY5hjVK6qijUAeU2sv5F61F0FhTxD4TT/AZSIHSAcEnnQaFSUEijahz8NN+PTGw+6IFHEuIlFEuPvTTuNCt47RJng4qpGvFSalER3XellhsctSZIhqViU4dxRoMawnAk556BkYfb2txxrk0qUalx+rLqyMz2kioDh0eWNiuCTo8vBybYWo1P++88yLRJJ5MJUYxxE1BqVRHUGmch+Xlmvk1Y4/9tIp9ZO1CgD179vDea65rAiOnlR6tRXxkq7Zu3crsbPSiCnJK3sfMZoQAH/zgF7j22ms5dGQ/Z27dzEUXXcDTnnx51GpJ0TerU/Yi+6pwQ7AzcQPatg1mZmYoy2iZRiZu4hSuIs3ggz+BXQshsjNmQrlS66hEN6orZmfzlild3V4I9Psx7/L2u/ZG9tM/RHOGVikWbljYwObNa9Pz6ulcm5DOsTpqC+47tMiG9eNwPt3WLkwlQxJltHPnDjweIycLp+rYy1OFd7HQt1JRddrjecELXoDRUJaeXmbu4fAaaygePggf/OAHMVyOQlGXo7En5+ttqDaGQeeJlvPOYUyOI6k4a9MWLgeSwduEz8fhMzuYTQ6tWKe0LEuMNqekRqx1qsrQ3I+yKQoja2ve9WwPL0I5LJkZRLXg4KHXM9EYkanU4VhfEIXSsHv3bkL4SLSwmty08eQ4FfdAVKZs07mLFF8h9LJeMqYtCo0yKrkNYrs0rONpTWUUmc6wE9LI3nvQsDxcZtA/hSeYEErZvj3WoZydnWX7dtpIEXHjz4uRGWDyHCfHY91dnbc5krfffoi/evvHOXbsGDt3beQ5z/sWtmzUKGPRvTj9pcm7NBZfgeqnfMzgyPOcIHDuuecCX3t4+44xlIxYMzPDOef0aWqJSQjYLGuX0hBSNJIxHDmyxML8bKtO3A5lNc77FYHdu88hVzmlq2KJqRDDYDUGERk7EU7Le9Z8ZmRUBbjwws2sWbOGg0dW2pSKDh0647JDh4eUcRk9fsFXWIRLL1uPMhB8TtAWrRIfkliyIKAoOHgIrr/+azz5qVvRIknpcuwkVN6iRSEG9jwKYJjyMovWWI2bnAeTYUPF5jNybN6I9GiMydoDWhvSpmMuopLIrIwC/NxPXMMb3/A5MpVRSYWwSK6+zMtfvp5X/eZ2CqtiCG8rbQ+GLPIIGiRfAXUIX5ZsPnMX6zcsc/iww1qDcxkGwSufJAujQlxe3MmeSxaSgTQ+imttUx2zCsGh6PHlLx/ChZJHXHZmVIdUUV6doGP7CgSp0RlceOkC//TRL0HYmIyopg5ic2gtIqtkKx7sXMNoQNect3uBdZuHCAarBzGMUlcp5DFPrGMMX/rkJz7PVVc9gXwif5dUOkECaK2oQ82Ocyzzc8ssL1dtvlt72kAm6t88VHJPH6xOaJ69ieNMDICkA5lWbV3Qul5ibu4unvltuxEWsVkANYief6VSinNyKKXmrnzAmJx3vWMfhw+fRUYfx0RSlqwycERP+wGAIEkNV4FWGYuL8J733UZhzsCHDOijkyOLkMRqmkOvrmPpC++49tPLBBQigVqOI+YuWiZERcVApRuxl5iPDTnBK+q6T1HA126GT35ihbw3oCwh78HFF8GZ26DX61HLnVhlcW6GLNNoHfDeYzITwzclHqCjfolh05ZZgtkHYVsayirlF6b42mb8q1VGfIra8OFMxMG7/49QS0D3FN4HEIu1OtYf9R4VbArVd4gItQt85Uszp7Pwg2j2H1jHx/55ERNgcREW1s9x9k445xzo9fp4RuMagU2fKlI+H+AzjIKgYymfM7bM4MMBNm/ewPwa8LKMVRljDTiDdzWBEm0KrNoAAZaHUAzgH98F3/tdv0MV1iTj5A62bvoq7//oSzlzK9gA/R4olZhfs4wyFdCLZSW8QonFGtiyNTLK0UVQYiS6Lbz0Y+QEpGiUb+L1o4kUUFWSi2/0DFJkTrTEOWtnj01bY+7wpEO0SWf3lGijCSHjk5/8Ilc+8Qr6gzh3zZRIn0mOX9hxDmza4rjtTgG/Jt1QiVYm5WaqVLv3ZGt0c9/JgZpUtEVNOzAlxPsSn2HReONY2BB49GM28ffvvQ6YQakckclE0UbauzvedeiMyw4dHjQ0df2sMuzYsSP+rk2wnDwpjlfrQ4eW+exnP8uTn7p17NlcZXgoYn3lrVu3EvhEyi80UexmoualyQzOVWRZhjVQjmpmexmnIAbJDTeUvO1tbwP2RNMri/llzi/yJ3/yJ7z8P78K08vIczt2waY8JxQE78nyHNCYos+ogvn5eZSy8VCHQmuFD/WEYRPrbm3fPmbgQogMT4zslPHvgJtvvhm05xGXnRnrTVqdCrc3TSBopdo8Tq0/2bK8D/mzjQhnnXUWmc2o6oosyxFJqpvatjaxj4UU+exnP8uTnvQEBklo1DsX2y0NL600Ejxnnhnrfn7lK8LUKajDvYIPPoW4CYo+F198MeedFxmlTNt7PIA168Bf/uVfYohOEScl2hYEOX4Knw/WjuvSKpXxxS/ezo/8yI/gRnOE5JTSTfhzmEnGZXI+mSHOObKiT11pAo9krpijLKdrXX49ZFny0QB/93cf4xUv/294mYushxpSZCu85Me/k//yX36grR2Y5xrnwKiYR6ZNzPnr5bHWcOVqEBg0A1lrcDUhhHuVLq017D/k+OEf/jFGrqaUYWTvxVKWJZmJ92MoEBGcjBARev21LC+adt27r7j++rv4/u//EUzYFWvu6r0EdZRnPvNpvPnNr6B/D5pBTc5lXO91ysNXbNiwIdZOzc3YsPAgVujlPbTohkSjKmEwgMUVeOUrf4UQcgbFoM3VPHLkCL/2a6/lz9/8i9gQbXaDxNqXIaCzrNWFtTajrjzWwIYNG4C9D2/fsQQsGVu3bqXfb5jkaLx551DYVDs1RgVUDj7zmc9w+SP3MDM7wPvpOdbkw6JgzRrYvHkze/cepG7VvCMDGgjRSXO6Z5Mk7NBcfqVcoSgGPO5xj+Pv3vv5Ceay2xs6dMZlhw4PKc+noNAmULnjPOLRs/HAWRdoG9mGSGrY1sYMwLHDM3z1hirWSlSpHnYpGOtiOY6Qk5moQbtzd4+5+RFLSzEPMyAoLUgoAYs4gyGn14v5I72ejgcIAyEotIEgjfx+3LiCj7lXX751xJJbj7CVSgTcIbQYDDs4fCzwla9dz6MuvoxyGYoc2ppXLCfP6oDgQYf10WjUYNmAkbWE5AGuwzI6ywjORU9sqDn7bM32HYA4bFPgOzRCG7GmqGgHDm65aZG8CJAO2i6MZdTj4Uwh9QilMy7cswnsXgjnMJ3kolZ5ZhkrTj6IhiUc5/JHrUdYQqQCGcS+yxWCB5VBAG1ygoLr/u2OqAMziINJa4vSmuB8GyKrtUY0nH/hBm64YS9G9cAMcG4Y65qGkJjQLkU+MoWGsQlu0VFmNbYvPYzS1LKEcJxve963YnrNRhfzXb14jDK4WrfF20VVOARhjhtuWOHj/2TxzFDJXjQKHfqEsCbVjzwhVQpNDSoQVKqWrmxk/gBrtuCXd1O7HQTWjF8PwLq0zETGXrkahceNhkgIaNayUiqUGkTB4JDYU4E277SZFyogIY8OHAl4pcmznUh9CaiN+KDRyrBUjvjD372O5z0HHvuk9VS1J7cxpDfgyLKAZynWzCUqZprMxdqQLKFNSahjBIhSTYirjwqy8vXnT1Ag1lLYx7O8XKKMoqoU6AKCwaXDvUtzXlKe2cpiEyAbGcPG0FYT0QDNN6XHhrhOdn4IPgq9ZGeg9EVU9aPIQ443e3Hs55pr9vGnf3YzP/bTW2MF03EVpmQn2vZn8cSaq8BMH4IbMTPIsYaJEhUkssoSRNBBt2JOSgtBK26763Zu/HKfGkGpRWrxWNnCSl3zwQ9/hMUVWDOzDFJDWIhjz83FvPpUVxgVxYZVgH6uMFQYMYjPMCHmwFqkZca/6Z1HYgmkB1clSuZiWkKIxmLM1/fsuXRt60zNtUFS7evGP6OVR/AYVXDDlw4zLG0UwjIxAqJx/hkiYxzCCDE99uzpcd3nR9RuDghoE2vYRLVmleaA3G2eo7TliKIzuVnSXQ3aBLQKKDQSLEpBXpQoAld+60b0a47g6KNUL7HcMeR+qpRKhw4PFRKna4IODycoa1tv5Nr5tWzevBmtIJvIp4pihUkZ1Ducdxw4cJjbb7895tOkE5TW02GOzcFq7dq1bNsWw8ac1DFMSt0/EuH3xF40ynZtKlSje5IYzCnxjQnjxlGPnwtDqOsJ1jNj27ZtrBa0Xb2hNaFH+/bt48iRIzH8NeWuNge/ptxjY1ideeYWer0ep0TbPgSQmTzW+kS3KoSNSKZqPBGp2Y4fH3LnnXeykqrMhCCotgamatV1m2ucc8456CQOEWsR6taEOkF1uMPJxz8hsmko8qzgWc96MkbHvMHQhKY3ipFZNCzrOimqBo8G/u7v/o5KqlQJN9bCba552vOXQHIXff1/4cS6eafT/80z11LTp09d13zoQx/GKNPWqZVTmILT9xD/v11TTpFZjaSutM859f0e/p0unEtGKMJQIktsrcV7x2c+85mo+jmp7MuJa57SjfJ1SGuaHqvQ3o2aZ/vsE2nlN954IwrFIJ9NtSxrXIgiaisrK9x55114PNZmjQ7cOPR6QmC7NZh0d5yz1mKxnHPOOYn9k7amrIiM1dTT3HIObr/9dhYXF09pzO/atas9R0wen0+1xmWz/jsX0Ek12XshyzKMTukjjB0lOn3G9u0FW8/cirT1bhVa51F9GN/1fYeH3lzsmqDDw8q4DLG6tciQs3YM2LQh1sSK9bLS8S8EtLKpalWNNsK+vQW33aqADPGC1yHlHqYcKOLhzJvj9Ixl94UFX/7yMiSmInjHuHZh9LJqydCxGiSEKPOqUm5Qk5MRXZsThypznGBKoJ82oSKyAdJHEaj0UUYcRvcGGGVx3qFT/T0E6nyZ5VAxSKUJXFhHyT5gEVss4EqHVnl0zysL2pHpmksv3EqmwIfIPuhVByiNwylP8HDzTcfZsGkG5wFbY5WJxlWTA+SryBIDO3bB+k2GlaVRkpVtmMqGpazTgUqm89seLOOyOMiuC3pAHds1VQaoY5Ac0pQy03D0iOLWm0uWjgPbiGFyopKwUixLEiQKIomGSx65AfQQWINIqmmmfGqLkPKLOn/oyc5xioCmjirNaEQf4oKLNRddFkeToY8KGnTMK3R1jc0MwemkuxgZuHIEf/UXt1AzT06OmIOI1ki9PhmXYdpr05QlTX2UguNpcvwi0WkI7pJUW28ZVIk0qrPJMpNWJThf9VTRyBWV1q7kv1BCfB4pIluuPSqEMUOV7QVyxB4mmKOI0gTXR0Sh+gY/nOPaTx9AyFBKIxLiwTdkoDUq9MdivAFgFI8LepjkUlPtWTHRKJXR+LWrlbsgrWmCqCPI4BBeL+IZ4rVJqroVeI2knLpxF5eRmW1y1cIcWux9NzPzWwnFXYSyAmqCcTgT1/Xr/u0OhCrOXxNzRCXNOU9UBm/8iVrZtuwLkqEoonJ2Y3SkqHYhIEoISmPSWMkyRVlHA8OoOWonBFWBVSiXI5QsHoOV4QwBoZaaegUGvXF/BFPHnEuArAZdYE2MrIjeLg1+IdY6VjUYP54/38ScwokOljCxNiqcO4ZFcdElC3EXkYomkqApyRVCZOg1mtES3PyVFY4eilfy4tDKtOUiFRmIQ2mHoeaSSzdTy41otQWPEEJFjFWw0SnbOLCwaS6GtKdPzAelUh1s3aaXRP+hTRFOoQ2LtWgqHGedDRdd2ueWfUfRBIIPaJ0RXAzNRYVxic4OHR4aO3WHDg8fhODIdDww7N69O5ovrm5FZKN3U6Y8wgrFvn37OHjwYKrtrVqP6MQ5MF0/tB7OEAK5KZICq2u9lqeNr8MQzM7OYrFkKovKiCbD2gxjLMbYaNRqTW5yrLJYC0VRgNLUdT3hgW0O4vH3559//j0SE42X9fbbb+fAgQOsFpJsNva23bxnbg62b98ec4lOpU7eg4z5+Xl27DhxB5/0XDftdOzYMQ4fPszSUvN7maqb1njUmzya3bt3R4Xi9u96rG6c8oQ73PMYbObnC17wAgCqqo5MQ1NntWGnUsSBteN5ft11x7n++uuxxAgHSaqSkxEL93naNnnXX+/rG6zKoZL6rKJhx+8dI9q0bUNztvU01amFbTd1OyfH/8TFJ9qhOd2vbp/TgzEmsYTRoEQpQllClrG8vNwq137dpTflSmtl0poWKMsyKYyqE+xqJn6tTcy5tDYqRSulqMNiG9IhVBjdxxYF/X4fTax5WRRf/5li3U3/8J34aSx5PHmes3PnzumxLXLSwKGlJdi/fz/Hjx8fr9Gs2v8n+nT37m1orVNby1iA7xTXh2Ztb6JelIqCWLFmtUweOtrr+kR3P+pRjwKaeq8B5+qUnxzrtIau4kiHhxA65rLDw2/QW0tdjZL66QrK1OgwSKKcHqOiemEdIDDEINz2tZIjhzOWl2B+FhRVNMDEx4NWiA796IT0XHjJOrzaj9VnJiGHseFkJE29UEwbpwoiU5cYhOltCbTGun7M32EYw3vNgbgR+j4igX9451a+eOY8UltsK6cOKEeQmtAzeJ8zcIq6rvHA4X3ngFpKJ6AaL3VkLYOALUHt4/xzN6Vw4cjOiOhxuRMBr0NTtpHDBxwzA99W4oJY80sLuFBhjQUX8LWg+nDRnnX8ywfvSGUJ4nMrKdP5bJRYC/WQ8IXt3Dlg3TpALHosmxvDrZRgdY1zDkWfgwfADddzZH8cE15qMtWbOhA1xbddEM7e2Wd2JufI8ZrITBNj4ZQBHYV/Oqw+ISZDQQmoGo2hlpqZdXfwXf/hImo5Rs9q8HPgwad8aWOjIaesw9dQOo3NLH/z9i8wWjkHa10sYi4FIWgybaLIlV5Ow7Cpst4YEVlcBxoVWHxkwVQfZ47iqYAcwiwwC/po6t+0BZskFhQMkxNLq8XocNArKDzoJcQ6lCra/N50AaYUI1vl2hlCWEOQTSkEu8QxRJPj3UacNDnmHoWk2rwT61ETbJEeVOsoZAN5ev48GU5N/ucqISo1qWopGPoY38fUZ6LlKOIET1OLT6bbpPl/gcnat6dzhtZuPTJaQLMQr+OPgwwwWYGUG8HPpIqyMXdSqZAIXB/bwOR4L+k1kUYW32PxeJ1YTT1mfCHlB0aR8hhO6xA9QqtZdp1zLmV4O4PsIkb1bIySUR4fFmHJUA0tNQIY8txR1iFGlRioVczvN97GHOMaKrcenx1NyfslPswDCq8UKrGcSk63BR9ciJKmISNrrmsIDh1i5E6uPNvOytm4eQZwscYwnhBMVCpP4zngUBgO7INRucDhwyHu0yblPKrxFEcMqOh43XoObN6acfutPqnKO4IISnpxHDfUspi7sYEjq6xNcrSaWAu6CjDIYtSD0jFCQsSj6FOoHKXhym89C/5LlaIeYmSLsTmhTuWCOqqoQ2dcdujw4B1OvY8HhfPPP5+AwyobF2aXzmhat8qmJhkQ+/btw3vPsWM187PZ2DW9KhZFp2PHBReci1KKso4sAdoiwQHfoNDG5PF85c//PIPZOXxp0F7GdbsoERzDUNKfncUfWSLPc2yxjaPHNbAZlQ/iPTbJVxIIzjE/P8/ZZ5+dwoTUCd7cSYZ3OITFxUWOHbMT7RFoKnGszlsTiXVB4Y6U1/bQ3iHPO++8aDpUFSbP2zDANkRNjWt67tu3D2stBw4MozEQ/9yGxCqtp3KC1q8vOOusszh8/QGMMWMmomU3O9f0PcEYQ+mHnHfeeezYkWOVwyoVbRMLVsdI1KjbEeduVGftMSrhmmuuwSblZJKBgVKnzVye8nsnmbuW6Ly/crXjPWRFgRvWLC4uolXMA1MSTokZD2HSWPRp/DZ/9PfqfsYsoYzzu7/RxonEvGcVVFzwU045RIXnmH4qYwP/btq+eW7vo7Py0KFDREL06/eVhEDR61FWjvPOO5NHP/rRfOJTB7F6nhA0QaKw08z82kS2jcddU/dQqVjPkbRVqfR9YWHh4Tfh29JdaY6KsHv3bqwi5quSSuroseNlXJVE2Ls3tuWhQ4eAc8dCUeokdaIRiiLWE73tFt8a7CISQ1xPwWhXWkfFcJu3vqBGgXjq5hjX0jbKUDl45CO3s2btWo4drjBZhq/TvoBMz8MOHTrjskOHBxYaRe0rZgaaXefPotmXDl1r0mYeVRMkZGgNWglCzcGDQ0QGHDowYtvWDEXNWFrWtkaGSoelc3bAxo0Z++7yaJoyI/FA1iZoykmKgqvEiE4ZoS7mzeDJQiB3GrA4hNDkIeoVCD20fy7VoiaEI/FyoUhpXSkPh+P4cgYly7hSsVwWWHKcqpF6CKqM9xdsCnOr2bFjnjM3Ry+9Mmp8CJXx/q7wCJpDh2BpKXD4yAplBb2sMTxJh+WxCqzRfZyC8y7cBHmFVCEpf8a/x626BP3QMar2PGJTvC+XYbJeqtkJSjX11mKOLgK3fe0gInPs3bsMZKikpqlTOZaWoFKKIBXW5lx40fl87voDMb+1GSt4RBRG6y70qR1MtG3T5qaqWC5DY/n273pUIg9WosNC+i0ToRUEZ0GVaFOhbIXWPT7ygSVu+soMgkbM8Wg5yBpUEDwVGWE8P3BMM5d2ldhxhWhPUBnKHiCo44gMxvNa3PTD+LQWyCyITYWQBIIDKhSzaD+LMBtDdbVuUsTHc1HG+ahCDWgkGCTkCH2aRSqmQC+R92qEZYwKsY6i5ONHaJhVbDS+fAFOMxyOEFFAzDuWyZxTlXKDMXfTaQqFwTiN9n0MJcIKgRGoIWPKzyaKyU6sg/5+ObJYljF2CdyReM/5vhiOX+b0szPIiHluKf8BJCSizDcSbygdWuGV4MGaAXvvPMSB/TB/QikTl/oji4+UhKG08XhR/MKvPJXv+a5fwbCACyOynsN7z/Lxjbzk+z+AsrfTsxk9NjMajZB8GZVZSmJJo6xM48aUHD58GNwWvBjgGF6DR+OVRqV2O/1iGQ/23E+aBE0ki6qTgrMlxtUsctEl2/CUECqstlHFe7X/Jv2783bQLLD/rkW8asWg0SpEZfh2QpvkeIA9e9byofcvp1xlD0SNBi1NjVs1zb5PbZZ6ovZmLEMdAlgDn/j4dVxxxR60CfEcoByKmficwbF2veVRj3okH3jvR1FJXU8kEPAYo1ZXT+vQoTMuO3R4wIxLpXES2bht20iiNiU25vy3uRmTXkuP58iRI9QhevtDmMPoVENL6fEBU8XrVXjWrIl1Cw/taw6NHmMLvKu+sY5cJCkOxrAZnWpx0eSioaiWlxiknLKCghFVy9YSAirLkAA6jwXZt2zZgu1BqED3v/7nHz8Oo9GI5eVAWUJvZtrJrHRy92OipD5wxhlnYK3FlQ/9nXHXrl3R6WDHpQma6gNefCpgHg8M+/fvxzkXD30spLyoCS918k4HSYXrdcw/ncxLayUFJcRaoR2+Lipf0TM9vu3brsIQ1VF7qiBVFKD2jFWPE0OYZRkBeMc73oHFUjdhC43QBoLHkavT3y4b5l5a+kRN3AsPAHvnqap4IN60aROeKARk9Kk923A4jPVwlUpG5qpT+yncfptrnP6NnXQynW8paiLSQU0e0e/7+phyE9WE8lDwHkLN7OxsnJshfZ6MF/bmPrx4ojSMbtVirbUcPHiQffvg3HPV2Olwsv3HGFxdY7IM5wNXX72D5z3vebzzHXfSz2cZlgdAApY1XPfF6zDmzrReriEjo+IoSltGocJYS+ZyPJ5MN8zztoevz0kprLKce+65aNR4jjUj3yfNOIFgAhrNwYMHcbhW3Xxyjq4eNxBzZWM+5xdT/m4cleoUx37wsQRV89IQAtbGdeaDH/wgl19+AULA2LEjtlFXFol5lx943ydSBIFuIwmstYQwFpzq0OFBP2t3TdDhmwFCo5AYv7xOX0jkzAKYEH3mRgLBBDyK2jBOjo/pK4Bw7u4VNq0DGwoKmYtqa8ojUgA9tKoxgPVrObZ/PfuO7kcM3H5XCRqqsoyMSD0A14MCKgOBHlCQGbh8zxxWjmB1CZZkWGYoVeDwKHssasV6ItsFEOZAZpJCoovHLMmTOmNBpYSRUii9gKNAGcCXMW/IZoi5C8x+0JFFCEFinT4WUXIEI2swrGWF/VQcoba3AXcklqYP6HhoVIGsrjFumUft2U7IIFgh+AxFhlPCSI1iiJaBuhIsObfcDo6zOL40w/59kKFQIXr4VcozwWYEpaNx6eDCs3ucv32ZnAPELCVHMBWYClggrxcQ5QlqdBonj4YVMTRqnlGpt6mQ2Bwga5QVImPST4fMIcgiud3HxRc6VKhRhQapEFNjrEN5yH2GUisYM8IDN90+Iqgd3HZnRpAarQWTDjfaroBawkoPVecU2SKGgzzyMTVG30RdJwbHz6DUWsDj9AroEqNWKE1URc29wgbV+jcCNZ4qprB5qLwBeuQCNiyBSUy9rAVZwKIR7oBqFhMgqIqgyjh+DEkN1KBYxjAkVYZ/cLYqFRAOodTRiV/nrHiHdWsIrsCqz/KYx2guPP8QhoP02QKyDqcXoRiS2QqqSHRKlePQ1GTsOwjvee91OLYhbE8hnjGPEx1rOA7VCrbcgq6hok9NH59ByAKKJZQ+jlTEXGcqvK7wWMTtJBfB4lCUKDwqzKLCbHICOQj9+GX3Abeg80MYjgMGT4bRoMzRyMjoIaiQ1oaG2K9j1IVeIZghlh3U5RYET3/+MJndDyS2roJ+XzO3fohhHqUXWFyJgkfKHAV9HC0DQjUHMouSgmG5grPwuS9sBs6hyG7CcCNGFnEBHAvUYQ14g/ZgpcZKjSQGKObKxXqRpcxTmVtxHEn1IvvgN0HYECMm2jobVYocEYQM3czHiaKNMhHr2NS4nDRgG3tV63gQr5hBRLB2H4ohqtqJrXYykw3YuusQToEzEExyLigLwaAlR0tOvlygqxxXzeBZx5IVSnMEa3bwzx8WVpijcrPRZ2AgkyGZDNFBUVcK7zNMNsBRYkyJyYQ//uPv4VGXHiFUtzDDOjTzCBW1clR6KyN9NiO9lkU9i9fbcJyBzhYIzDBiGzVns6LXUKkFlFTkviL3QyxH8Cl3D1GYcN8tj0Yn2akC0TWijqP0MZTPUS6PATkp0MIFn2rB9qi5GW0VilkIfbREdXadH8LmAAsEtxDz/HVA1X1wRUqjCO265pWhUgVaHUKJi3oFYlBi0ygYEThKHb7KZY/KUVLRUxaNwqheVCrPovGlCYQwwDPLV27dhzJruPU2hxLI9AqKY+B0nFfNUDQBb2p8GHHFFWtQHMTUIzTzoBYowyGCGSVmMseKQzR4juPs8Zjs7RXamjhmq3iOKcxxHAepa/jMv2m+dLNDTA5OoVUBQaM9bT3eZ111jEJdT6g3odiI1xCKO5DakjuwSfuhiahx6jiO43EJ61L2O3TGZYcO3yAjVaKFefbZZychTrVKoXPCg57OLUePeobDIUopDh06lBL5J6psryIfGpxzzjnTRb7vh4z7PM9BhDpE8RJjDNkg0oPejaJrNX0ZazHaRlVYE78UikIXFLaHtRalFHlRkGUpbK6xflK7aHRbM6xRthsXKNctydC0x4ED4EIM7UoCfGNSQ8YqeRPphOS5buuCPnTGyJgnyWyO1pozzjiDdevWxTC6CVVhSOfQRuglOJSCu+66C6UUBw8eRE+ovbZ5XSdhtLZu3UpRFOnv0eyVxFyeSi0zj49msiaJRgQ8Hq2jKrDNMowxGAyFKhgMBsz2ZpMC4kkUPB+C7ETThs7FupaFKSKDFNU7ePrTn47BjFlCmZivIUQWM8QxWPsagI997PMp7+qEwXCv7q9hRWupqUO8dq9nyHTGoBjEeajHX62Ks41fWZ5j+318Vbb92Tf9U+8XE2vlVVWcytbalm3MbY5SmqIoGA5XeMpTnsLycnzEwSCLeaZKE1y8b5tFZkYpmJ2ZxYvn2muvHZdPQTDGtMvaqYxP58d1IXtZL70nKlObYoDJc1SWx7XGZmRZxkw/rW8Toj73+cCjNYPBIBqYWApdMJfPsVwvc9lll51CB8cprrVGEA4cOIBzjqoe8eEPfxiDQWuN0jHzwblY2mKUluYmrN2kf1op1q6Ft7/9NVx68aWMZMQgH+BxGGPivhSpqxhJEkL7JW1USnxNeEjEzKupmp/WFmOFYRSZzbBYRqMRZdkM2XHN4FOZ/+N5EKby0IMENm3YxNq1Eznwq6dx2ncynbX9V/smImmVN/skU99qy8aNG1nIF/D4qAQvksp23fP4DyGGVE/enkIRAhw9epRPf/rTcZ7U9XiwTORdX3DBdjZt2oTCIKQ9wfuHt1Jwh4ckurDYDv+OjcgTD+8NLr18S/RmSi/VX3MpxDVPoYsh5TtZ7rrrAMNlhzE5d95xBPFgjZm0P2LenfYICgkKNFxy2bkEPoqEoknkOO3nGtZ7MXqZnvessIKv9pFlGVpq8jzHu8NxB21UGpVGlEElozpjAKKo3R3xAJfNU5VZOjXNAiX4GrB4ZTC9/Vz0iA2glglUGLU21u9D2tyRdKQAMm6/Peb0eDEcOBTz4bTKJgQSxmU20pkJpeDCi87lg++/LTbkSWtafqPrszWbc5427qZiucIwQx2Os3PXLAsLaxJFGFVevag2nykeSAqQQF3BXXuPIGEDBw8cAQqMzsaHHDFJ9bAxSuOB7NzdM8yvNYyGgm5FImJ+r9YG39S/vNujXWQ0q8qTF4aeXQAUIx9Yqb6Iq/tYvYSyAypXUy4vkqljOHeIzIAPeVSmxawqV5gUGllVd/WBRphJKp5JFDPxtdUICJ7ZuYrnfc8ZRCYvsnvBE8M+Q2gVULxx2J5FZA0eeNubr6UcbUFzMBr2TcinhDQ3dOwzczxFPyymDl9orQ4lodXCUnqWgTZUAsuLR6jlJnwJymZp243X0yGHNpgafHUIay25XUftSnLWEbym4ghlKFEU4Is4ZlLqmaiAUg5USAHwMUcLZcEdw8oxRM9izSLGlOBXePyVOc/+toyiV5GhGQ5XGPQGUQXZZrhRjrXg1SJG5VTecPio8Kl//RyQI8ESMGhtY2g4NflUruUq2drUntYEyuE+SvdFlutAoE+RF9ShisLbshwNVhWdIMPyKNbk9PsLiB8wqmbuVonzlOCOgDtC8MvAMkpGHKnu5LJHzfHTr7gMzWJq1kFK7Uuq1TKIT2OOgdaMvEYzwxf/bYQML8ewgX/50F7u3OvYviVnZbTIoNcnl81Qw2CwjzKU9Ox26gpsnpw+BEbeccb5hvd87Lm86Ht/lw994KvkXIpzglEjPEughTCqUcyneZCnBXUljqewNrV4iGuzPZhYcEtbfJfTMEBSPrMKoHwfZWxKCxl3MQLO1WA01Qjq+hCD4ihleStITm5znKvJ0PSy0G5RztdYE8B5tMlTOPrkOhfX11gnNGdcA3kctqxV/NtZO+bYsCmu2iLjvaZZdz1glEbRw+O4844DQMbhI8uUFWS93qr1prkNk4KhNVu3bGbrWT2+9NWjKOaSinAd80aYjW9STX1mu8q4bNTbm2tLrGXpYWV5xIc+cD3/4XufGK+nVdxPdLwRL7Bpk+H8i9Zz+97jIDEXH7+A0qF93eS0a1Wku3DZDp1x2aHD/WZinmBgRu9uzZ49e1JZOWk92o06W7sReI+ylr1799JIyd51111J6EePVVVTrTOlFYFx/cvzzz8Xi6W8H1U+8zyPuR61Q6F42tOfzp49e6hWZlFKkWUr08alxFDQxrhUrhdLZfQOx/qWZpY3veka9u8jCg+lHVWl3NTZfp+dOwfA8hQzIUhb1xKfcimBO+64o93ZDh48CMzGAu2Ktiac1rqtLeicIKK48MILEfngQ2jMqCm2AxznnXdefAYXSxFElmicXxVCkiEyhqNHoydaWODYsWMMh0P6/X4rqNkIgowFWCJXuX49bN68mQN3xqPMWIHw1OpcNk6UMUMc8+O2bMl42ctextDPoMN6JPTQXrB2hPf7uOyySybua5W3Hx4ybGajtqh01gpzBEI7nvbs2cPu3eBwZMRDpdETD6Q1OB9ZoSTuc9udB/jQhz5EZs7hdAkAmVB4VenQu3XrWn76p3+aPOuz4qoUVpyMVZk2LoM+GNnmcg1/+oa/JlY+rMizIs7XU2BGtNb0epbg4cILL+QlL3kJ1u6gqiryAnaefQbf/+J+DBclOooG/QGtFGkIMfdQQWay1ln3nve8h0P79oHd0jIljcKqvheOn3Xr1vETP/ETlGWfFafQWlP5Ms2zFbIsw5dxravqaGyWleVtb30Xo+peT9+p8btt21Z+9Ed/lFweQ13X2Lzkgos38a1Pz1ltV5z8xGTBOfKsRwX8wz/8Az54ZosBi8NF3v72t/NLL38RvXQx75rUXaHQRasAXIeaTGcsV0P6+RwejZ3JeMc7Xskrf+l6/tvr/4menqEKQxQakxtcrD8y+VDj2hoPEeshKtoqigIuv/xyfuRH5glhE1Udx6+vajKl0YMvM5/s5MiqG8j0Pdq/rbo2Kq1PCqV1tMN84Oyzz6bXi9EzRk5k041NEe865g8fPHiQTGdtPeLZ+ROPDo1Gj0IRJDA7W7B9+3a+9NWjZCaj8tV4A7gHtPfTloqV2L8mjvdPfepTwI/FWpar8jhjfj488YlP5H3v+zxaW0TiAIu1TukUYzt0xmWHDg/K4TRJvW/fXWEyoE4hPGZIwCO+iMckVRKkxKiCO29bBOaQoDl8oIoVCixIcG1ZN1HHUWQx30LFa2w5EzZszNh7wIEdxGJnpylJ4YdboN4CHGJGG1780vV89/N3AnXiDTYDOhKALWEQ2npruhGxYBOBQF31+cjHjrN/X01Ao8wICTVWr6H2I87Yspb1m6AOA3JzomiBSLy6MbGm2h13fgmwBK/Yt/cosA7nK6wen4UmdfhS7XDO3b0FZY9C7bhbZux0GAtRU577KMgxeSZtPrNAvAFzLN6wW48KBahjXHTxuuSdD+RZVN+VML2hh5ChTcb+u2DpmAFyDh9d4thRTa8fbyMy3Ha6JKAMIhNgYNfuNVx/bYh5atKoElu8C6AsgiEonxSoJg7TChQWL55cx7qKRvWph7BmLfynV38Ltl8mx0lBkQSV6tFZ9HojFMvo1EZKomJxWxc+9FLSs0t1Rx9ohLGjhCxGH6dyckopZmZBOMTzv/epmBzE9dBaIf7/Z+/PwyXJrvJe+LeHiMjMM9XY1V1DV3X1PGmeQEwSAoQlzCADMnANxvj68wjmwRg+wL4YXwxcg8E2XCYD1zaT7YuZDOITQhIggYQaJCEhqVtDd3VV11x1xsyMiL33+v5YOyLzVFd1l9QNakln1xNPTSczI3fsaa13ve/bIcMOMRqK4gEzZWOyyXB4gN/51TVWLzyXwg5o3aVuUG/fHmWuUiEBLOhfIkr+dpVa0XY6TCaSJOBM4PAR+K7vu4vBoOiVZm0/Ft3caTaQGCAI507v5ld+7QwXz+2hoCCxxNZ0iqMm2KAKrqZTd7UYhgqE2IYgDcas4rzlJZ8BL/iMu/F0ytQbwCpRNikYKRIqBe2Wxk2m0EltisT6uKaoSoxzjNfg+/7FI8AShiFBDI5BLs/UrxUJ+F5/J13x/bS17ZjFgeOff+8BSuuIjHNC5GAexiGHuxv5qav86nRjL29+w5C1jfYpjaI7bk384A+/gibVFHaRwCaWqSL1knCZh909b+nmmNEAYpzWsN4iLPO+98KbXueBg4yblgT8wk8kvv5vwq4DE5xAMSiRWJKaG/EemjDNZaOLACyWwni6RjW4QXn8g4rv/eF7eeHnnONbv+nHOHfqZgpziK3JFMMuDKOcMzyV6+uzPK2ZzNJ+xmHiMqSRJkVNg5URRtzcc/lokyYV1oA3k96r0cyzB7KuXYyKJjpX8/LPG/HSl91N5StmqrnL+bneg2MVCBSVIIxoWkNhR9kRtcxLWgNmgiXh3BaSPCLtbNEzyimVPGpuu3OI9dC0Vm3EusDQtqj6gCNmy7HL54VLl2uSDFm7vMr6Khw4WM1sPbr1WXRdNSgyWxZw/C7gjROcLbNS0FTJz7HSBcKEPNermXdtvmUBTIoYq1z5SMQ4GA1u4JGHHubRD8Mtd6hKvcmBsLURZ9RH+mWfdzPf/X/+vxT2NkJYUJ5y3uL6rch2R42KHeRyp3082g7ncqd9agSVzDyhbrzxRvbu3XvVDPfVst0nT57EO0+S1POyBHlchvPKoGs4VGW5hHoaPh1KkCkliqKgqirW07ryfWLDuBkTkhq/ty2zK0ba2CoHTFrqUDNtpwQCk3qC9zAejwEoywrppE/zl7vzzjs1xgr5cJBmUu7z2dguq3vu3DlsJpScP3/+8QtOVtwIoeNgKo/zyJERi4uLz5AlcXsKuA41zrmsEpjHRe6jeR6ldbMxc/bsKrFtKcoBm5ubrK2tPW48Xi0rnxLcf//9vWdbP0A71dgnDcHS9p83UAygrqGqIKaIzZnyEJQDZ4yif01TzwkbPUNbBh+76WSMwaGcNhHh1a9+NU0DhTfbvOokpTn1Re2jxaGOt1/+5V/G4QgpPPU5mhGJDskTlB89GhbK8UyzudjxMvtLWqZpSp1qplOdl4kW7zxt21AUxXWtc93vTWxoUqOK2ATqWBPyIb8ws/eqp4FikHMVWfhGRFgYDVVIBPin//Q/c+LECaz3SNAEkM0K1F3r1ognalVRUbc1pS1paQkE/V0Ck2ZCCIFIpJWWSGQqU8ZxTFnC1tbWUx4+TWiIErFWKzOa1BAI2xWan6A563o+77d/+3dmlWdHlDEez4c+9CF+7ufeRmEL5jcY76FpMhrbaKA6rackkpYjA4NBpZ6MwJd+ycv4rd/677z0pS9l3I5ZKFfwWeFbuNIT9K/OJ/RJ0QrntW+T9mnpVc122k77a1yPsVha2kyv0H35usa3mbPC6hR9JRJzSch9993X70ku84+3vU5mVrLnz59nOlWRuLquWV3d3qXzgLDM+WmKwF133TW3lshszb2uPXyWWTVYksxUh9u25YEH2MYXnz9jOAd33nmc5ZUVrUDKUbCIPB2SDjttpz19a8FOF+y0T4WWjKo4ClPuvvsGlpcbYA3MSq5OjHQ+yyJgZIot1dvx5IlVhAHQcP78hOkEzJJQOKd0OAF8gyUhLGSlthZbwr337eMP3vZejCxtDxY+1rPr4DwTPsJCPI5hgGlvojIjfBpRdDSVziKOoBlVIOZMubWhP/KUVUmKUMoiBXsIjcIyxnti2sQQuP9FBThI6RLCACMrOZtrlKNq8gYnnq01OHf+MsaWxOQ5d24TpMBS9BLwndudIWRlPU1533gIbr55ifdcVpuEWd5rzuflacyFyZVBXl9GPEThqGnOzHsSiZWVMcdv91lcoYevSMbMstwAUoB4Tp68jHHLvVjUpfMJ7gQxU/3OZM6UafPHl5r49nDf80YYNgGHsU4RclOokrFMiMZeNazEJGIwFL4ECaRYI+0QV0I51ATCKI1UTTApJ8gaUeVbFnBFtqORbdEKGOUkw8c/AS5BVYcxemBvk/L+NuuTPPdFK9xyq2PabGJYxHQlsQmMKbPqa0M0gVYsxizw7nfAO/44kthNRMBczie64VwHqG2FCk373Alb2lFuTx6aFzEuQRohUXm4EizeDTExM1UjDLyB7KaoNLg5I1iBoVO0+MwERmYvgRVi9ODO4wd3Q6owMZfHOhDb5PltSDZlH8UKawqqjh4b8+UgNnv7wzVA3Z6jGo5AFklti/UBU8LqZsNoOCQG+MZ/8g5+6b+ugzuOhAb13VzSgj4z4xE7JcHOxmN3k9ueXwHtLpyHdrpAldeFogBsqYj0JjhGuBKqsqU2gdRA5Z968DRkgLSK0IYAlR8w3orY0mKtVbEumBU5pIz4+kgEDAeICb79Hza89fWHiek8IAyXlphOL5LaRf7d972TV//1F3PXXUOaKZQVTOuGwaCEYCntgNjCoBoAkbqeUpQNJMfQOeo6EeyYu+8Z8L9+78v43u9u+KH/8w+wHMazR+8jFVoI0yvUnMkR/o1627JAao/066d9ql1nJ4rMh+FsDRCQXoZUcqVFoRx7qXp1d6aBhcGoX8ZDtqQd+M5XUghxi8IlkptoXYs4nSOpBFEU0wWX+e119pfshPcaLAUDb7n7uR4xmjxRO2kHLmGyVYtWxqvb52MnAzE5yqJk2hacuxBJlCRJOBNztnCbODHeOiTCvc86QFk+RtvcTO+3qQ+CfhG1+e9yDeTQ6IZtxJKs8t0l3sabfu8UX/I391DkShYAMZK39pY9u+BFL9rDG37nPEU6iKGYC7g7MnZeKGWB2Qa1Y4K50/5q0/Q7bad9SrQuy3fzzTfjc/lgn3WPXfY6V8WllIMAVCE2L97r6+u9yt3VdoyOxmmMwVnHsWPH5vhIT/1o7pwj5YzlkCFt2864Fm5uD8mZ7NmvvLdnZKL7vm07Q39S1l3veCEOxy233NJ/rpkrr5HuvXO/pASbm1vKMxRBUmRtbW0bhy3G1GeYnXPKn4uRthUGAzh48OAzZox0f/b51+7duzlyxF2hKCjb1Ev1O+r3O3v2LFVVaambMazmtHjXb1d8aH/YtwaOHDnS/4y+f+p/7sla4QtCDBooFAWuyAFZh2iZ2TjqFRpFiCHMYnieMUDI459PVnrtaMzzaNkrX/nKuT6bAxN6FMKQUsRnT8c2tbzudW8nhIDDPT2hs7VzY0J6tKGuNYDaNiM7V/a5azqd9Pfdtm3PKXVV1VcYPOH6YB3OOkIIs7HarQ1ROWd2TpOpGg7nbt2SUkQQlhaHfOADNV/5lT/Kz/3czyEiNKHRygbVqSbmwKb7HH+dPqCDwSyg9H6GQndBsC3BlfrnaT3FW59F1p4Gn9fsZzydSq/eOhg4rvetL14a843f+IP8+I//OOPpGFsMwZRMJhOkrbFY1tbX+JZv+We9p60IVFXZ2dUiSZ9DaDUgqapBX9EBUBSWQTHo5+t3fddr+cmf/FH2LO65+hfqfEKfAYS7riogdiKqFnyRyzZb5aD6YrbGxKhrU4d2Xs/6PFsbu7lm8d5TVRU33XRTVr2e3U+KcVa5lANMUOSyQ0wNquotTxKAmbxWHzky6lVx+2P0dVSW9EUvZqaC1L2nMYYggXe+8520tCRJMzX2/CulROELXvziF/fzwWeM6BkhFrzTdtpOcLnTPpmbdDubSG/joMHkJi958T5gi5Q2+0Odtb6fDimBdXqon07g7JkpKQlQsX7JcukiWHyWiNXX+ywN3qpYHiITDDV33bsLZ9cy11EPY0HStvKezoPtes62kSGUC4SkjoZlZYgC2JbtMawB4zCUxGiRNqvtMcb5Fu9aYExVAkyJNPiMIsY24kwgMuH++48RBFzYB2k5m2glnO2sHiJtO8UaOH3aMN5qlXfqljh18gKuO+CTsG62+8XUgkk4ZzBWCAGe+8I9CGOqUk+/xhZAwBghtQnvyqdxhGR/wceNm7ZLFavqLy2RKXffO2Aw0LHhfE69m5ZendFpdtmg6M2jD6/STB3lcECSxJkzW0SBIEGDeCHzQPN9CPjswXb0eMXeGxKJCd5odGQxEDOiK3Nyg0Zyan2G9nrnZwiMKErTsgnUWNNCmgKbwCbGThGzpcIQV8SxxtLzLI3qIHN1Jd+/yomdwMT+bFbYIYaClT0Xec1XPBeLp3QljhYxtapXZrHXPFHQo9oCXgp+7Zc+QpOWMWYKbKkarSzODusGjAjWtBgm4C8oByqzvGYczGWdH3GIkSGkCicVMWq/DoaXFN0k5qtWJdJe9VVR1bKcYtjEl2BdINDgrCFOElWZA8HO7PfKIEMKUixoW4vzHmugbpp+5cC0CA24oEiJgHJHR8QWBEfdDHnTH7yLr/vq/8SnP/87+F+/VmLaF9IiWF3YMN4TqPugoHsWch3ISFD4jzqcxvtVsOs4d1lVWP0GlBP1lXWAiwyqC1hOYSyqdPuUg8sWTGBQduS3GucCKWpiJ8UcIBeXCfY8xk/Y2Jrwuv/5GN/+D/+IT7v3P/D//EcIlHiWSek82MsQ9gA3EkxJ8pE3/f9W+NZ/8iCtg2ShFp1rKQe3YtawRa1zSSpIHisOQ0tKYxwehydlS5kv/Wp4/dtfxdHbH8AV72LolnOVxRhfepBBvnQcCg7rLgEFLlXZhPIpcKXFPl43yDD3njqQRZTn6HqaYdLqmbSFGdQ4P84ezGrXlKTVRKcZgK1IFCQKxNjtiZf8GSIJi8e5ApGoasU4mrDBnfcts3sl4V32Q05qc2JwufRUtOokV2Gc+Mgm3g4IATAlp89cwlLpXl8ksI2WG9jZNI1RbZ32HICbjy/QMs08a0MvdNB9uMDMV7mfhbpc9JPG4pJTrDG1CDfx539+kUdPNMS02IsJxaBig95C227wmZ9zK2JPEUTLyG1f5m5nl5g8vp45gk87bSe43Gk77ZO0OW68cb+qJHYpTMO2zLG6FehivL4OGxtqO2CNJYTA5uYVG+xcKwp6v0CAI0d2UxRFzlI/9cx727Y45xTxo85eYhkx6wJUAQkJCYEkSb31/PUhUcYXIEJKiV2Luzhw4IAKOcxrm6S0bR/t+vHChQtaUuQcIsLGxgaZ0rIt89sF1N1ru+9w8803q/RQjJCi+jvOcQ7lrwhKM8b1m3/hCgqKHsF90tHl9HB18eJFUorZpy5w6dKlHtF+oqy2ICwvLHP06FEtHg4h24vw0SETua8yPY4Czc53aGtMgZA9Hg0WXxQqGPSM37EszAXOncrzi1/8bG677ZZ+jLe9V2NB6mEUtXOZNnogfOMb38dDDz3Eol+iluk2a52P+QweZoGsLRwuT7xIvC5kxtpCfzZkj0QsTWpwg8F1cRqdMzgH43H+/t7PVGC7aoEQeisXUAStG1qDgePSpUssLS1x5MgRPJ4gGgykDAmpR2Sl/xdC7+05XwlyrVZm/ZNhDpSb2GS0y8wgTO+RvjxEkaoY6flxT6klNTht53SB2tD2HGRNyggxRXxWyr106RIf+MAHeOCBB7hw4QKRiMfTUs86MR/ojTG0ocEYw4//xI/zQz/009SNKsN2vLi2pbe1wBjGW7Og+coAveuSqoIjRw7z+tf/JHfffTd1rBkWQyq/TGhWswRt+3Gfnt7PLKZiI6S27QxXtYOdQ0LAeU9oW/W9zP6016M4LCKkPinoiCFQOH2PQ4cOzeoCrlC6nvfH7BSOL1y4QEwxo5lJ12i2+xfPr7ldMgVUT+HIkSOKJnZel08Dsi4IdV3zzne+U4Wtw8x/O0kiSaIsSm699Ub279+fK47i04Pq77SdthNc7rSd9rG1xeWa2+7SA3VhCzKRBsETOw1HN1voz5+G9YtD3VqMIcSS8+chYZA0b81RAlVvNeWM1nkdvxX23tAAEf80+FxKLEmhoCiHGCo2txSBCGmQD96Aj5giYooO4ch8vJQgLmZ0pgIqkgGxLYkJwkSznHZKcqc5fNtlbthr8TQZpZHcDzO0wjq9YoLHTmoAbVxFTI6Ll6asr3VJXY1yjHEq4WCtBo/JYFFRn7ufvYIzIaOHqVd4FWln6O7HHDHK9qyuCWBCxp8yB5ISGCu/KAyRVGHNJoYN7nv27hkw3Jeqprnn3yK04A0pwmOPjTFmpLLCWE6dHmebSC22lr4qym1TwQ1pDcuEu+9f0nvJh5oYGkWJ5Mp8Rncf6mfXlR23jfJg/QjwQhOHRBaJocRQ4cwejOxFZJnpdJC5UnPj2SgS22X5nyktximYQMqgobWWGAVjNXAxom6u1gVimoBpCamd1aOJpzC55BDPVrNBE9aAVVXclJFePU0pqcJs5lGZVORnUJHyfNdnWZNsjcmllpEIBqaTSS673U9hDyBxgMQBpCUkLc2hM2pL0jRLJPZRVlBUhY5/At4uE9ru4af+MqKcLYvFiqVpAtbCaFDksWoVLRRLCpbQelIaYFxNMhNimmK9wahDC0ESX/zFn8eP/PiX8mcP/gP+628f5r5PfzMFJRaP8QnihEiN0JJEAzPJybftRwt71eC7mUBKy8AuSrsP6/ZCXKaZDnP/F5iiAuOYNotE9jIcQlXtfhpyi5qYy/EM1lYIHrHgykAbLgMBZ/ZB2kWKQ44dPcQ3fesreP1bv5HXv+Xb+PxXFQgnGJiWUToIcS+22AQuqu2S300dlxCO8z3fusoP/ItN6qaiNZbaPYqvTjOZLNO2y4ClHKgvcpSOez0CLmNYpfDrwBqWLZYWtzhyNPBbb/g73Hv/Wdr2YVIosdwA7S6wB1CYPkf7tga2wG5kBOupHPdyYGZU/BQbEJuVrMk8Yin7YN1acKXRPSYUqqLqFmimFVEGeeUys4A6WWJrscmrUNQ8UpqvhMuqvervaIwHBG9GGLa4/7kVllav+bJ+oxQXg8VYg3URI3Dm1CZCBQwwDDl3Zg3pSoyp9bMyMttXGRlLU9d4B/c+ewlDgzNBufaUqAjDfCI593uuMNlGihCvfSYlxkIygmGBloLX//b5PMPrXOFT6BqdtAz48GG4577dYNaAy5DkiqXaXmUW7hz3d9pOcLnTdtpfStu/fz+HD3cHi6tzhIxR1U2D4fz5razu5/qD/rlzF66pLhhCh/IpOrSwoIqxlqcHeVtcXEQmyssqKfuMZVlmzoV0JcEz6ZxOQdReh5ycxIgrCowx3HHHHYoutBld2JbFnc+u6/uqH+isbW1tsbGhL4sxYo2dU0HNvNY5vuEtt9zC8vKyfpZ1uZ7WZrNu89SCy48mdzwn0deGlkTijjvu0Croa/jnzbe6Vj5P39/Gcfbs2W0qu7ODj3kcpNx9HkBVVfn5tdeVne76thiUOf7Q51a4oleJbVt6PpgxqNAInxgeaTPF11nXOWd55zvfy4MPPtpzfJ1xc/HEjFsqIr0n3ItedDu3HbuNSKTygywS8lRvMPdthvrLssQXBU3T9HzcJ2re+4xY52Aa5YvV0+kcx+varSz9XCCuU6irOrBOn3mPWGbu9jw3tENL21we/spXfh6/+qv/mZe/7OUz9MdahIZEphtEvc/rQZ6MheFIKzBSSr1qdEpQVhpQNNNZ3mRQDrBYNjfpVVafUkvdWqjzYHNzSuELLZtEVAwL5QbG0A8b2hYmE3j+8/fyy7/8T/mar/oakiTqUFP6Aakdg/UY55AwRbFqfd4/9EM/xHd8x0+hMk+ecRgzGOhzmU6nOOdomqZ/TqqLpPfjjMNaS5t0HRpPx+zfN+K//bd/w+GDh2m7dUEmzxgvWudc/1w7ZefueXY827aFInMxm6bBWrgOsdi8prq+4oXMQ2xiw7333vtEq3of1nXz/8yZM9t8gc+fP6/05I4o2+2jV6zP3Ty+6667SKSZyu3TsD91at1ve9vbrs4ztpY2I/gveclL8jy1fbnuTttpO8HlTttpH4d2y60FwwWIeGAwQynFY6n6VF+IgmA58xjAHpxTFMday7nTm0BBws/EMnL2M6WQD+mGtgng4c57bsRQPy2H93ZjBOzCuFUC57GDEyRTE+xlGrlEspskqUmth1hhwgjTLGCizWqXeiUpianKyraKYuq1B89NCDX33bcHQ4GjwiY3C1aY7b1RGsSo3+fpU6uAJyajHnxNydrlrGaZQg7cUMS3y6RnXpswYc9e4dDBfQgB6yxGEhAQAkL8mD3aHr/k2TkOUsdP0cwwdgJ2C1jGs4dEy9LCFjcfW8B1SW3JCoBZv28WMAoSYWMVLl+IxOgJrXpTXjyzpXRBHHF+2ZVZxh/A20Rkwp337iGxkVFNl+9ZM+kugZVOlSVf+bl6Z6nbCd2jbjkH5hIpWdbXLdEGUjEl2IZJnDKpNxECdVxD3ARxY8SNlW9EwiSvaF0qVbkxe8t93DYsp0qr/XyImtk/+SHP7/7W+7EGJlOtJHBuBBSa9TeBNk3VB7TWubC8DJ/3xXsoqtM50XQFIp3RbeXEep0fMsjU6f0g+2dKrCxCWoRO+dTUbE4fw/pVMBexXrDO0VrJ15jWrtP48zT+PLU/R+3O0djLTLlIcDDlPKVrqXytZbbNzWDWEb+eUSkw4vMzsthMwQ1hAnaCFBcJ9gKtPc2m/QjBnaaxp2jdWWKqKIqlzNWK1Okc4i8zLFokBgZphG0KRqxz8/51fuk37+F5z/8QKZ6iqAa94rOW6HfpJjOHxF4dKes5YtUqYs8SixMEe5KmWKW2a7RuFRYvUxen2XAfouESDedJFqrh/qc2700CZ6BM1PZRbHWaweIlIufZmgpGCprogZEG4VlsyLiEqzYZLmxQpwv4hS1+7Ofv4AUvfVC5jbFSFW6ziYT9wGHcCPySYSpCSEf4j//2Ml/+BW/l1Idvokq3stUEooFiMCIZR1GWeUkJ4AI27oW4m45v7c0QUsHSwBKn57j1LviZX3w1g+LDOHdeg9rYAJsks6l8XnFA5oaLmSuX+BiCnlSRLLpG2A2EMcJY50Us+uW0DRO8b8FvUqdVWj8h+CnRn6T2D5PcKrW9QCw/QjSPAqfw5ZqWXEf9+iZ0ub2E2E3EbeTf14l2rD6jEknJ4BnRJnD+FLffudIHZ8Z2/raZIy4exJNiwhjLZAvOnJuSUI6ySMX5i5tqI2TKmfJS5i6abv8jUXr1kb7tzr0IWySZQHSQhlhqDDU22Qx6XsmP7rj+neJQgUnZ/9Zu5aS24yMfjJz4CIgXkrR6X9EqyplULfozXnYAOEfhVERPfZPbOeVaZr7EMqPn72jG7rSd4HKn7bSnud11112aiQ7ZQ6QzSb4i8uuy+adOnVI0Yc4v69y5c9dEjHxOP4cwQ5ruvPNOIuFpySzHGBkMFN2LOWttsZS2pPIVBoPLNV+5QhJjFcW43l0lhIAkRc8iUb/TnMLk4xYRM49cKsJochq187qcR21NltQ1MyUQ5Tjhuf3224E4h6ikx6FWf6ltTibVWVXQPXz48MwX9cqfvWIMGAsXL46zsmeWQwRWV1czJdZc7aUzq7T869Zb91AUBdNmmg9LxXVx7vrMfO62wpUIihAtLiovzluPt57Sl9kOAUpffsLM4Rhnnm4pKcIzGo34n//zf2IyP7irPOjABEF6PqwvLCFEBPjKr3wNMUbqpn5atsO2nQEYi8NF9XGUVseSJJwxel3jlyCUlCwuKro3jYpSFMXCdY3/lGaVBN1B22IZ5FLgTv3YGGga5RY666iKCoejCQ3eqTprUUCdaiZhwmgEP/ADP4ApS0IIlL4kkXL1gb5v5PqQ2bZt9R7mfnl8//0dDo9n5EdEVL12cbHjvj/15ozr+aEdQjgYuO1IkWT0Ms5PUWFYDNUTNcL3fM/3sOyXlQuXIsa5PsiO48s0G5cp3TKTOMbheNOb3sSrXvVt/NmfKVpZN5Fp3RCTkESVtEOGS7sK4w5ts8bmMRQZDkZsbo156UuP8K3f+q2ZQyg4Vz1j5qgxhqqotMQ182a75wvKAW9omKapjvyMJj758izbaAnO6XvecMMN3HSTueZruqurfrl4EdbW1rZV9ly+fHmbRsCVe5YIyhcty17Ve2VhhaZtZgbQT73n8N4zmUx4+9vfv70aIH9tX6k1y913383+vfv7/padqHGnPYPajs/lTvuUavfefzMJKGQIyWflRdsfRBNkhErRopMPj0nREkytoid15MKF1czTmyXskbLXpOi4hc7pz9xzzz4c5mkpiy0GHyLxIWJ9kBWOcvmRT+fsh5Vn4w0Md8OuXWCLTVJowWd/y0Z5IOKnyhfFoHbdC4i/RGIBm7k6MSaGK5vcedc+HDWSJPdHzkdZN7O0yNBvCHD6sQvACpIM1nraJPpvcqg/tHWlUup6Mhdo2RpI3HffPfzKr78ue2cqb9XZgjgfjD4tp58uUEvbl0FT5we6HyMD4CK337WXxcohMsaa0VxeTnqbC8EoTwg4d3aNNlRYhiRbQYxcvrTFeAsWd5nHq2rOGXZbBAccOggHDy7yyCMBR0mUBiQo/29bJnx7xF+3E6qi6kR9gTHTOAHZx5lHobLVNs/1orRcXIXDRzzlMPtCXs2WzcRnxPwNrfJ9TdapsU4z+0N/hD992wUeeWSTo7csEkKF9TNLBOuSqjoGMhB8HkfJCz5tD/c8e8C7HhhiTUmSqf6QdP3cpfqrHJhcyJUKqwoD+F0gCeEMYhO+upkQICWPsxXSLuMNPPYhFWWpe/vWCqRCzMLsI8h2lA4+/CHYPXwRZydCHQLGTQnpDCIvUHBinkxlA9gWQ07qiKMNQ4wdUk/h/BkVIJlOYWkAhYNiEQaVYdJuMKwGmHYFIpSVRselh9TAgt+v6q7NOT7nZQNe+hkv4g9/972IG2hpbAp5zbNXjJmrz9WmmTIYlDz2oYE+x2zTYkt64LP7SlUFm5lm0NQwHGU/lY+pJRDLeNNx7lTB0soxVmu1PFnehVr2ACmVWr6faXLRrINYrFnEAptbmywuDLAu8Nkv2839Lz7Jn75NSOEGQpOAxygWl2jbBbCWZrJG6VZoY0SaER95f8NnveTf8MM/8s387b+3Qigc1rZAwJoEcaHvBAFSuzQTLjZgo/oMLy9cpmaLf/7d+/mN16/yZ++IRHYDZaYUrILdBHZBECie4vy1m5AghaHeh5vQSyXbTBkRKGxLm1qs3cvmGlw8D1UJUY5gjVpiNg2YIRw8CC1XrOtdkQYbzKpKHEKFtIuIhBwgqgR0SqrcftsdB1naTafh/LhAtxuPxnoEy7mzielWwjDQgtlUsHZ5jbV1WBppYtF0WaIEsyr7HNRi2bOv4tjxm3jXn38QTJV1DLKCWlZe76H8vGYnZXXO+SLPIfx2C1jQTmpv4Pfe8ACv/eqjapLUfYW8flmE3fsDL3jxbbzuda/D2nvyW4btSbJuPzNDdjDLnbYTXO60nfaX1I4ePYpzULpyBjGYGSIidqZmmkhcvHhRs9wSMaZECGxsbJAkYUWu6guoSoweyfDR4cM3MRgMGE+zk/lTybpnQYqBKZnKlO/+7u/m3/1gQdNMsTLlt9/4bxmNVijLKzOvhusjZWh6dHl5mUOHFEkLoab0mayVI/A0v+FlxObCBQ0uu/6LIfX+jl1/Pm7Tl/lsNBw9uojFb+OH2r9KMonNpbpRlQFttBw6dCgH0IHySVbMGFRdMhAonMN4T4wN6+vrbGzA4q7ryM4jLCxoZvzkIxPtyxSx3mWfwWu3qlCOptWcCQ0NQzfkwYcDX/C5X8d0w1D4ASKGGCPDkaWJF/j+H/j/8uWvfeEzfv52HC4B2law3uKMy/NPePOb38zXHH3V3HyZzcuUop6Dg3JSG2kRA1/yJV/Cnz/w/qfl/mLUYCiKcpVLX/Ked13m1Z/7bRhjaFz2qpQCxCMm6e85eBUbiTFi2MPFS4LjMKUvmYRmxu16orEjWlZnrToj/Pf//gD/4jt+mMlEffkKGm7YN+Q1X/VZfOM/+TKGC8NZVNuZ9KJq07awpKCJo2o0QEi8+tWv5g/f9AEkiWLs2YokEKiu4zhRliWrq6u88pXfxtmzBdXwBq2UcKu5VD0oylTvVVSqOqEcN9nD6oUCOPaUns+73nWZr/6Kb2NSl7Rty8Jyy+69JZ/z8pfwbf/8a9l/o1OhMTEao5lim/ro4sIidVMTpGFYDfmyL/sy3v6WX1Zv0ZTAVrSb60Cthp6uoIljCkZIRmErW/GPv/Ef8/t//EL+/U99A9VCQR1qhr7sq0y65Xp+6et5xi0YbzJ/XRHUV3/Bt+rz+jjngObR65/5md/k3/3g/6JthCgJg8cE9epc3HeK3/3dn+XQUdOjxM7P/GuvPf9VCM4aR8rWTiW+X6Nn82C2F8/2G3rO/+XLq7SxwRuryDOJ8XjM1lZDTCXOznxDt71X3gOTTVSF5fDhw7znvQ+DL4hNpBdT+pib6HwQ4V3vehdt+CIt2e8ExnJ+paWl8CXPfe5z+e3f/m3dq+w1i4t22k7bCS532jO7ObS8KrpLedUdzmXIgLgrn1LWKMol2kZm6UgSmEu6Y8bdSoYfrNNON4DDOeNX5BWy6LO32R0SY5Nynral/rKBgMx4b8kHmnYBZKILbhRs2mBh1PCs560SgyH6EaZD0QwY2aAsDBIXCS2YYheTFk6unaBhTFkt00y3qFjikQ8ApkA8TGVCZTw+FrQ1uME6BksQjzMLTAUOHoOjhyKPfKhhiwX12pIC0gjlxIgiDkYUwTMW0nCWvobMoxBSu4iYJcZiEQbUG7dyeQP1RZPEZrhMUSoXzNkSYt7sCtSUOS1gjQEzwSG0CSSsICYRxeBsSUxw581L3LgHkFUoQWQxo45WD+dWDzut02zxI2sbnN66gOPZyjdpBhgsj11ITFsoqrEWSEkFAaJvcra7Ameo0EPcc58bEf6C2H5aHkcldbKI6UqgZvQhMZkr223+QkaiIyZ7QlhqLDHL188td3GXjiy3mv9+IL9JlSX9bZbReTsvevnLqGOJMxZLm8dZqUkEMj3HJqJLWA/v/fApFpzFxEATJ1jg8sRyaQuOSAc5aWJCTNJMvVnPo3kR1yj391n37OOtf/hBJBVQVCTJ6DOOKrYgnsYq0uKlAz8Vj852c5QsAIa29pw5ezvTuotuAxaDu1yCRNanSksKcZPCOPVqFA12AJLpSts+vs24VqdEKCitoWENKBhXu9lyjp//xbO89suhWtwiTKf4ci8kobFWEfAEroLpeA9VBbiWr/yqvfzAdz1Ekr3UgDEriIxABFuuK1ISlK/ZmmH2tc3+ptFikyUVB7QU12cLECLORKBkkgpOXHoW6iSZtk3r1EEiNvOkUh6jRpGhSEEbwJgBEhOYLVIRgAWs8Tk/ll12TepRmhDXcL6kDUucObOfILdoskmmPHJmyru/+49ZWLyX//0f3ElpIZmILQJYrQs0xYou74Ue+kNe91/+GafZ5d/N6uQ1GAqCO0UyUDRgCoOomS7R6PfwXVmy1dLNCExMy/lLh7i8MSBtLhDFgzma1ZkmuR9yv5iuHN3mfcRgxeooF9uXmZNMX7poLNmjVtf3lCAl0XJDWeTRS5ZQ3wV4LtWXOHFqwl+8b8Ifvv5N/M7bPoddC5a63mRYDUCGnU4qKSUshoH3RLtFS81zPn0vdvkRJus36/oil3IgcADmSizbHDi3ssWkGsDkFfziL1r++IGf4Rd++R/y7OfsYjNMGPlLOG+h3YVEMOUWIbR4v9yvvaaEwDIpTancJp//CuFzPm3In759jS13l3qrOguFwadEIw2YgfbNxxh+iAyxRr1G3dz6oNzsCFLqX7PugFho024eO3UHxnka6dSRHFaEqViCgLBKNAlr9uT3m4CxSFzKPru67xkixgUCHihJ4nEYnNkkyIO85LOep9UacSHzLZtZ9jO5/siQJOCd55GPXMTZA2pFQtKw2NRcOG+57RaYNqsMSvURNaYiTgrcAIItwAqxOU9VDnjpC8a8/rcfQ+Ru9J0KIBFdCy7Hgp0aNFAaLdfvKcqu0XkrA4p2l/I1JSD2Bt793k3e84EtnnvPTbgwA3LbNMabTUpKPvfFB/khuYQ3Da1AssNcCt/Nlkb3gzTS0lmzw4XbaX9FieCdLthpH+Nuc83MGxisG2WOWHcljK/IkFr/723bYosR2yOpa33kk5d1bPO06ms3dWE/cOAAy8vLeO97pFEVVufUVe3MW8w5ePTRRymLIVVVYZ1jOBgymUxownakCR6vdqeHGk1gHz16lEB4Zj/T3F8Ox9GjR7Vv5rK3pivL8R1aqb5boHyoEEKvcAiwXCxz5swZikL7yMzXvV0FrQM4fNhx8MDBxyOccF1qm0/LuM5jIcZIUVXcdNNNFM486RTo7vP8+fN473s+1/JAD4anTj05Z0z5W3oLt91220wRuBtMO+0J23ve8x5OnFAEz3cQojU4o/zZjlI3GGgfN6Hh2LFjvOQlL8Ea2/svqp2AkLTGFWvLx5czfwI24xy2UM/FX//1X8damE5abOGuizO2f/9+lpaW0MK8mKsOMlfxE0BuOAQVIfIUs/3GV7RtzUMPPcRDD52mbWfVEjHLnnYqw1hLaBoaabBYjh/fx3CoQch1lR2WJR2xTxBOnjzJy1/+Wn7lV95C5RW9bkOjCU8PMYbZvcTZNplIOOtwxuGs4+u//usJMeTnYXuvYmttT0n4RFCDvp79Hau2It18rIpKPSfNVb7jFYt0x1s/d+4cRVGomrMr+tLec+fOYS1UZZWzhnoQcOUMUZ73uzx8+LBySUWeluO0kHp+aAyBd7/73bovZM0ESVAU6usZiTz72TCqRkyn0x212J22E1zutE/kViB4SNX2SwpVjUPrziyrSLpAWdZU1QQ4h4RHoY6QRpTFkNIMICZsVOVN06Gg+XMUbhtlJLPjNPTHcK5VBJISYC+CJFJb4mSBIC133j1ioVjCSUkGjND0cMgLe2Q6VeVTElw8Hzh78iGa9hTTjRNUdo3V6fs5d+5dnHs0U67MAEtJ5wNuGAAVhpIkASMN1sC999xzjaOHveJ6st21U4Nr9OoULc0VvoudOGBfujpXw6qnHKDUTzXS963QIEx49nNvJ8nsOaTMCwx2DK4FmyicpWQJaYeceN+EsNXi+DDWf4jA+5i27+HDH/oAqQEb95HC7v42DB6Dn5OwK5Dk2bMHjh7bqx6FmdOTJGBMJziTkxUmc1vsJGe7Q1ZTVY9MMR1OVJJkgKRlHUP59co6nVOt7fo/qveYWqkHdi8tcuuxgxSATzPVQWyrV/d9pMTECivwoQc/wKR+CF+cxPEwk/o9xGaLrbXVuUOEyewbt228G+N6Pt1d9+8msklIG5CmWZxWnqJf3Sd4TqtLX/WqpNmf1G5BXOb0acubfw/1wDOOlEzvDRljS6JRMa+c52jqlsKW/PWvPE4tJ2ibItfmjbFFndefSn0RzXoeP8qd2h5MZLXh/vduvgJ2DG4dzBaS/WT1atX4UYKeHlOcqVSaGqixjDGMMXYda9cxsoAJKzpOMy1U6VydX2oHiXTztiLJIJfhLiJxH05uoW0O8RfvqpnW9OW20nNLq/zGsw63FFgK9u8dMVqumP1nPtA/6cm2m2Me1+7BxJGuAWI1kDd1Vjid5Ev7xaSISRE15M02NE8hSLJ23hIqqkCLVy/a9Wads2fOKxe5KPpgZl4QRhqLL4YMzG6EAbuX4Kb9RyhNxcAZjF3Xi+5axbAKZhXYhLrF2hVgHdikGR+BzS/ka1/zNn7hxy2RPTTtDfooBVKyWFupT2madaOKg+UgK8GXfPEt7N7dgkzxLmDE0sYsBpQttz5pBF+S7nWJgMiE0ajl9ttuuQrnd6boLUZD0UGxyGTD86EPfoBQn6Jp34PwAbx/DM+URz90ijQGpvtIzT6II60vL5SfK+hfDR5w3HHnUXw1JoQuYZ73ZTF5Ow5X9wruF7LYq7nqXXel5g6S542/c1o/07ZgpeebpmRxVOzaB3fcs4+NrcfyvjpTL9em89lYrkWD3mk77S+l7ZTF7rSP8nD3JOhi9jvTDdxkb7LOe29ISiWxgaadXnE4s8jTgOzJHIdPVepmpvd33323ZobbhLMq2oCYPvsuIlSV12NT9mb8+3//71PX+5hOPd57Bi7i7ZiVlW6fU13KGA3WzUyhjTGaXUyBROL222/vxW8+3plfY7RfroYEiwhC4N577+1VXWFWXubzoSvFiIiS36xVfuA//sf/mPH6May1+AJSM+XI8XVywh+5imJtpyQ4344dO8Zb/+RRnCuIySjHxpm/Ou6lMRgxJCIHDhxg377ZwfRJXkbTwOd+7udy560DLLtoGkUOajnFDTfccJ0HYO3rW2+9kcIVjGMNVg8dKcWdReiJUl+m4ld/9ff4hn/0aYQQ8DnOmzZTqrJCUqIoyl7UaGFhgQS88pXP4V/9ixVWNyKFq2jiNPvFOhXsESFJ/CTYMkWRMbRMdHUVFm/IKrPuyU+f6lPot60n/eCP8RmfrnbO0bZtLg/1kBKxVdXtIg4wxjBvJ2o7qDspSttZI4dc+lkUOoYaqbHRPSml3thh3m+crp8kxu2YEsv//vf/OcW+z+a1r/lruo9F8NkLMqXsV5qTmLoWRWLSct3FRXjBC17Ar71+jcIW21RGRYQYDcZ8cqCXZKXfTul1ZWWFQ4cOzYpOnuR8UJbqEbmydD+BQ7lcdJMUz3H33XdTFBmhtIBxSFZP133TbNsLbrmlZHFxkY261XrlpxjBbwsMreXtb3870+nXsVS6jJ5vn2BtC5/+6Z/OBz/ynmt+tIjsxJU7bSe43GnP9Laq2biOIySawVPky+NYwGGI6RwLvkJSQUqGhGBrmzlhgkf9l4yDGKc4SloiqVel1AOQsTmDzlhV1FKO6uZVA8Vtz1fKAD+4jLW7SGkBiRbsOe68ZwXHlEiDsRXYKle+OByjXk0gRHDFJocORv71v/00JffT5szkhLUx7B5d0o82LRYPlQezhAmlLvKuOwRcRhBuvWcBa84DCxl26aZfZ9icSXJXRTDnENrOj5FSI7XskZiosCSEkiRg03ZrCTE+b755YxanvCZDRvu8HkhkE2tWOXa8UuXQ/D7GZXBFAtZYrANxLSkUFA5e8ELPffc/m2IYSLTo0WeIZReWTUKqKfxAOWWpIuVTmKFVfT9xkEqsh7vvO4D/Hw+BHWFEpeaNgATT+/rlfAQmDXMCIVe0duItCGIMQoEYyV5v8YrMNuoxti3mdRhJOLOOlcDtt+2n9CDNBFtkERaZjT9D52vqERzDCr7pWz47ow70h82QbsL3ETYzTpklk8QUOU6SsE5PSTcdhYNHPB95eBNxQ1IMGEkk86lccLL9u5tUYWzR92sht/KHv3+Kj5zc4OYbbuiVeK31PXcOavV2NShvsG45djt8+stG/O6vC94LTZwgIWE4rK+K6+AukeyBDKClx2dKOoVIyc80j1tDwNpNJC3xeMGPThGs+1553saljG3vxmJIscG0+8HUGBswZogxdmZdKDZXXFilmYnLZeha8WGlIiIZJZliKVlfLdicrBHSSq4KLCDPBzUcnBcoyWqXySlnnJwpMumKam1zrZhWM3aGGfpPs31emrbn7vfvkie0ka665Kkl6NSLNmIxlEVJEzWTE0UrIbqgoWkCpfM9IGtMTm4p7RlrI4EIcYHlxSWGZhNrE9FmK5E478fq1NsXEHMZ7yNbbUvhCqy3xBixdpnQHOZb/t77uPf4X+Oe5zUYl/BhCEYthIrCZVRb7YoEi7OQUku08LLPu49fe/1vIbbBiMNLmdehhLUJa90n/uw3ZX5O4JIjMeHwsSUW8vbd756PizKV8tK2axRVyTf8oyNZ8T3RSbA6VoCJzptQ6lywQOFpGavNF0MdgaYipci+G+HQzQucvhjwviLEJi/8vvfqfEKZHdNqlYB0e0hNEE3+Wj/g4Q95PvwBePZzWkLbUPglmjpSDiqmzZSigs/4rGM8duGPVQ0blzmXkitqumTGTlJyp308d+qdttOeYt5NEFpavPfUoWaapj3frhHlqhijGcdaaupQ472noXn6Epud4qEIghAJlGXJ8ePH1VPN+8ehUCLSKx+mJLPMaEqEmGhC03uurYxWaFKjvJd82Om8HjtBCVCVRfK2dezYQubmPIOfXhZtufHGG9m7dzhDJObavNeiwTADLgyj4Yg2C97U1H3/tKnFdyl/s93n4mpI+J133kmMkdA2c8/F9B5lf3Wj2XDfffflDHF7jTPzdkXeaa18qq2t0HOkJpOEt7731nuyZ2CMISahKODWW29V9dfcBzvtiVvKSNAb3/hGnIfYCiT18RR0LAlaXiYitG2kLAtE4Eu/9EtpafUZWqdBgf40kgKmKD7xO0gixg9IRDYnm5mDqGuepOtZIzrUZrbG9tPyE2R8muyN2Lat+u0WBdY6IqHndRtjetQyZvXObn3vkkC6NsFoNNK9LNaEEPS6xq8kia12k6rQZFJdbxHCGk2jHM4zlx7hX/2rnyBJ6r0Llfbnclms7cmXvShUUi7x3XffDUaD1Y5v2R/0PknWD30O0j8jUO9qTQBdMQSvAuUVRUGMoffcrKWmpqahYZImOBx1PQVjSDHSNG0+KNseDe7eNgRNLHaf/3T0r+6pmim1md/7x3/8ntn7CxSF3ntRFFgLz3rWszIP+tpnoZ220/6q2w5yudM+usWdPXlHm/THOV19A9ZsYTnLi190nG/6ttdQ+oixCZEWbK0lpGLwrsponaI9sVnk333/2/mjP3m7mkwCxKEWtZrMayOw3eOsC3KKx+VIUjQk05BkE8dhIpHde8fccpuH6PUjUpbtd42KH5ikhs9miHMGI4s4Ade5h6QFaGCSBgwGnqpLSFpo24aiDJp1txWdJngnj2Ow3HQjHDq6woX3B3p/MJlDKXvE49rbztX/s7NTyXwtE5RydUXaKJlsLN/Fdh1SalDOIj77iU2581lLLO3uXjnIPn6CdWDcEkEAqSG2eKeSkjYZ2sYzcAdwFpzqYGhZYqZnjccbjIYGTKsKqIDpMv1J1XuxcPvdI4rRmGY8AKn6+1VEbxNcwJgKYwpVMxWXs75zJ64eEVL1PrFBERK7njddu73/0mb+e6t2EGaKj5vc+5yXq/JekZ9vZ7C4LT/nsRnRHHrlCC8MLSE0uFQy9OCkQFqPlFv5dRmh6qBW8fkQqPVwIuuIMdxz715e/4YAqVAUtxfD+tQNH3OEoJn55LA4jCh6DwsA/OovbfC1r4XoNjHOA5UqxWarIe8zKpccVqDw8AVftJ+DB9c5+ZjDs4J1Q5pY92PJmYX+OT1+WmbyY/f/3fwSVPk5VSAjUs8rj/SeeCbmOQhITrIZ9ZdFhkQMYiYE3wJbYEOmUQ+zLuTc7fTq0rmE126BXQO5kI0bx/jhEu3GFG8HmOIy0ewFaUnGYHu+qGxPnPRrb4dcpr5fruf8aoCY156QVSsFn9Gjzs+w7PtPun6Sem6ePXXkzRiHs0X2+g1qOWI91hW4NLNEujL56Jzr6RMkHS+ddvT5c3/KC1+wwHd913cSij/Q16eFfNub/fqLOAqWGW9FyoUl3vJH7+P/+tcnqaqKab1OI5HdKy/gf/7aKd705g/x2Z99L64cU+IwFKQYwTrESr/WpazwjYOjtwRGI2iaMTG2wGjG5bORTwajChM9UCMS1PvYneZZzz6qGGTKm7Xpxovo+JpNijx+ITYjvEBpl3pRWZOX1soBNmFLcEltQlsZ4Lu3ShFnLCZaTAX3Pmsv/OJHSMnneZ3yfM/zyMxmkmzfnfo1wAokVAW5sAUptVqKyxF+73Xn+Lr/zx2UriTpEGBaJwbVgFTAoaPwvBceJ+YgePa+fnYQMFk9dyfW3Gk7weVO+8RZ8c22DOlNN93Eq199Z3/+6Myy+8U1H7okKTneAb/0nx9VD8enYQNUbslM+dRi2b17NzfdlP20illWz+ZMYZtCLrNMOGdJUXqvs/k4YlCq/L9DkUlfZg6SiRDjtuyl91pF1UhDWSov8V3vP/3MfIRz293Ro0fxDmKbVBbfGEIIFL7I/oJQFganMrBICBjnVS3XQD2Fsuqy6vqMvYfRwsJMge9qp8/8z4cOrbC8vMxaU9KGrqxL/moy79m7tMv4Hj58GGM6ntn1naKbGsqBpSi1LM159Z/z3jz5O2SVR+ccDsdtt92Gw5FESDHucGeepDnjmMomf/zHf8zFi9/AvgMeaywBwVlHFLVSiCliTYFzUNfgh3DD3n286EUv4uJv/QWTpsWhJXjeDYlSE66BXn9CtbKkHY8xFD2a1caWofdaGfAkAzSlefRo5nMJqD/kM7zyskP1lJFfINYSm4aYGsq52ZVSAitInotktNsZ1/dRnWq81T3vxgMHecUrwIw+MweXczHxXFhns25TchBlBZGfJ6Vc1m09q2urVGaFn//5n+dln/O9+T6UOmGdenCaHPhaAymqKvJ0CgcPDhgOhz0ie+X6nkStVD6xjxoGrM5piQFnLbfccstVEwJXa2rrUmgMKjMF3jbAsJrlOWKjSR5XKc2kG+PWzA4Z3ecdPXoUb95FelpQwtgn0WLb4oxVv8v4YipX9tOzKApCDDjnKUvl+e8Utuy0Z1LbKYvdaR9lu4RwEVgHs5Ezs+tgxspPkS2EsyruR6BwiRQ2cUwwskbJRUL7KIXdoPSRpp7gAGcapFnAhl3QHMJyA3AAm5YUPWQXoV6+YujODV8zx5pzEGNSLiRTWja499mj2YDP67d1M9VOa1Th1dhEEK2vsQC+Ve81uQxuC9giskoUDVIlgTGWFEpwA+Uq0fSblmUBZxZpDTznubtBppQDo0qR3TYSZy4Txlgk16fNEo22L+fr1GK9Uf4nMgbf4ooGYYyxU6AlpMtYu0ViipgaYQMxG/rlZVbWZgRsUr6llvie4AUvPIKRQEx1Rl4szqo6X6KlKAPWlEhQ7pRB1VND2ATbUgxrcHrZosUVkdgCsfM6lceLS+TvHwPs3g133r1AGy5TFEUfVCpvaaQKnpIRa9NkxdgArsG4ljZtYdwEQ41wCeNWceaM3lM8oFfan699ejHI1xKkCmMtS/tqjt22orw262lb5evFNCWGEsMAwwARDyZlfnCkHESUTzYGuwFmA+vXwK4hBD3oKeCJMVH72QoiBkkOawuQhsiEe+7fg7CFlwGOAQbfe09+ym1VRs1dUof8I1hJyuNOHsEzlcs4K1y6dJjf+a1VjEls1es4HKFOODMACpx1Onai0qVB5/bf+vr7mTTvxLMb7xaADUJa1c8LuxSFnOdG98ilqrsmiXquTw6T5SVTGCJxb0ZRxnlcTLLacIbrOy51GmD8snKdxRJx+Gqklj/egOyBcAPEBeVX9lCIqlJKLpnwNmDz+hvjFrYKulg1YO0yzg0w4hkOhwycYVpvYG2c+z6dhVSX9FA1Wucgps50ryu/zLdwHYf7BLSyiR0E2s4I0lT6XRhizIp6GTPCsJS5pUWusNBFwsqV+ZjrP9T3NlXMlbTn++7KpucDFWM0uSYZ4ZxtORFjEjaBdy3T+izGQkhrENdnKr4yRtIWJgZsiohsIqwjrmWrfhvebSA0wBBSgS9KWtniD16faMeZO04AM0bYVHp2fkxRRNV2xVKW4BeElZUV2qahrCpoNZnlnMnJlGfGcU/mVYa752KvL3eXUvYJSw2RKYPFMbfeNcIA3hkdG0JWF54TNTKJRMT7RaBSP2nf4KsWX7UMR0EHlg5rXDnAFQPamJDYUmR/yBC7ZIPFWq2Wuf9ZSyR7lhQ3tx1HdJyaPIa6r+fzws+2QiTVtU0YHG2oc0GWI8qI04+OeM+7Luj6kN/HGo93JdBiXMutx/fh7Kx8N7vd9vusmIR0qOpOinKn7QSXO+0TrXUcOWszb8VY5ThiscYSiYzKkXKjxmOWFocYo5y2SGQwGMwdRNQHs7P5K6vr4zypT6AeIgpfZD+y49flAxVTzAILOjva7ElGWUII1KGmsIp49Au3PJ5v0YsM5qjJe7j55pv7DHjH2ek2WfdRZPyLoqCVCZ6CanER2oZQT7DYq3pBzqO4T7Thiwg4z4033og1cxwdN3fYyhtTXSfmzyoSAr6qiFnNtI0tdVvP+sMrovekC1I+Lx8+fBjny55n2VkBXE9zmVMVCL2lQE5bX9/rjfoAHjt2jF27IMbOx7TM2WKH9zP+TUrSIyLbbAs6wtTcZZiZu8cIIaqpd1PX2fy715XC4zl82LIwWiDEsLO4XM+zy9zeROLXfu3XaFPLqBoRQqKqiidVu37hC49w6/HbMCiiB165b6mhrEbXt6laRfGmW00fqHg8zpXXt4bmiWKKIc66rLh9fZxjYy2hbQkhKEdcBO+K/rWuGpDahhAn7NmzZ84D8foOnDPOpV66zn4UuEy2+WiahmG5lOdILuEVLQUEtbRSz7+ISHzm+Gikx6+rur77/ll3aK61ysXv/s1aq9UfIjgci4uLhDjNfO6ILyradoNEYm1tjTNnoMz+qt2+hMyV7hqzzcPS+9nfZe7n5v/8CT+/88YbJeLxWc37+r9b0zSzfTevxZPxuDu8EOoIDibjRmkdzlP4gkSijW22sqGvUjJGvV8PHDgwOxBco6+v5xEYDMb63tfYGcc0TvmTP/mT3pf7yvPGDq9yp+0ElzvtE74ZiuxHuQSylFGkEcS9EPaS0jKWBWU8ZCnDggFGKpws4RkBBT4ts1gt4RI0LbiiYWm4wnQiwABvWgwNrroEZURYI4bLM19ExTvzENY0ce/tGMGFmxAJiDtP4iz33X9AF+LO1rBXT9Mcn6XESIG3DmfTHLXLI+JAFsCu4M0ekAW2JlBn5UDj9I0leCAgtHrAFDDJY1OBN3D/cwqwgSSKLmaDut4j8wnPvfnGpXGk2jIyewk46s2AdbvwdjeGETYtYikozAqkEU4GmFRiZIhF1VfV5DNiXKsCjmkIRITA4vKY2+7U4N/nviRnYJFEjBaDp6pyFGgTFIk65Gci+VnbRbxbRihoM22tHFw1VNar4724iJXAfffdiCsuYqLFJqeZZjy0FhPK7Ec57w+aTe9jxJkCmwpsGuLTIhKWKeLNWHaBuaQX6/lSxAqznn0Ma4y3xLjJ7Xcewnmop4Z2OoI0xFjBEJRWk+0JVfxDtHTX+uzhWWFkAVgGM7tiGjFt1IDeudSLTmmw2nYCnFij3nsHj8BNN1/Nv+xTtV2hvmgiEEk2IEA0YyJbWPbw', '2020-11-23 11:35:37');
INSERT INTO `post_content` (`post_id`, `post_title`, `cat_id`, `post_content`, `post_date`) VALUES
(55, 'testing', 10, '<p><img src=\"image/82161242827b703e6acf9c726942a1e4.png\" style=\"width: 665.328px;\"></p><p><br></p>', '2020-11-23 11:56:13'),
(56, 'Uian Hana 2020', 10, '<h1><span style=\"font-family: \" helvetica=\"\" neue\",=\"\" helvetica,=\"\" arial,=\"\" frutiger,=\"\" \"frutiger=\"\" linotype\",=\"\" univers,=\"\" calibri,=\"\" \"gill=\"\" sans\",=\"\" sans=\"\" mt\",=\"\" \"myriad=\"\" pro\",=\"\" myriad,=\"\" \"nimbus=\"\" l\",=\"\" \"liberation=\"\" tahoma,=\"\" geneva,=\"\" sans-serif;=\"\" font-size:=\"\" medium;\"=\"\">Ù„Ø§ÙŽ ØªÙŽØºÙ’Ø¶ÙŽØ¨Ù’ ÙˆÙŽÙ„ÙŽÙƒÙŽ Ø§Ù„Ù’Ø¬ÙŽÙ†Ù‘ÙŽØ©Ù<br></span>Laa taghdhab walakal jannah<br>janganlah marah maka syurga bagimu</h1><p>kemuliaan orang tua</p><p>Al jannatu tahta aqdaamil ummahat</p><p>surga itu dibawah telapak kaki ibu</p><h1><font color=\"#040402\" face=\"Helvetica Neue, Helvetica, Arial, Frutiger, Frutiger Linotype, Univers, Calibri, Gill Sans, Gill Sans MT, Myriad Pro, Myriad, Nimbus Sans L, Liberation Sans, Tahoma, Geneva, sans-serif\" size=\"3\"><br></font></h1>', '2020-11-30 10:35:52');

-- --------------------------------------------------------

--
-- Table structure for table `post_detail`
--

CREATE TABLE `post_detail` (
  `detail_id` int(5) NOT NULL,
  `post_id` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
(1, 'admin', 'P@ssw0rd2019', 'Administrator', '1', 'Administrator asli'),
(2, 'user', 'user', 'Reguler User ', '2', 'User'),
(3, 'guest', 'guest', 'Guest', '3', 'Guest'),
(20, 'sa', 'P@ssw0rd', 'System Administrator', '1', 'SystemAdministrator'),
(28, 'yos', 'password', 'Yos Zandra', '1', 'YZ');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indexes for table `link1`
--
ALTER TABLE `link1`
  ADD PRIMARY KEY (`link_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `link1_cat`
--
ALTER TABLE `link1_cat`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `link2`
--
ALTER TABLE `link2`
  ADD PRIMARY KEY (`link_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `link2_cat`
--
ALTER TABLE `link2_cat`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `link3`
--
ALTER TABLE `link3`
  ADD PRIMARY KEY (`link_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `link3_cat`
--
ALTER TABLE `link3_cat`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `links`
--
ALTER TABLE `links`
  ADD PRIMARY KEY (`link_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `links_cat`
--
ALTER TABLE `links_cat`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`option_id`);

--
-- Indexes for table `page`
--
ALTER TABLE `page`
  ADD PRIMARY KEY (`page_id`);

--
-- Indexes for table `post_category`
--
ALTER TABLE `post_category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `post_content`
--
ALTER TABLE `post_content`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `post_detail`
--
ALTER TABLE `post_detail`
  ADD PRIMARY KEY (`detail_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `link1`
--
ALTER TABLE `link1`
  MODIFY `link_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `link1_cat`
--
ALTER TABLE `link1_cat`
  MODIFY `cat_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `link2`
--
ALTER TABLE `link2`
  MODIFY `link_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=351;

--
-- AUTO_INCREMENT for table `link2_cat`
--
ALTER TABLE `link2_cat`
  MODIFY `cat_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `link3`
--
ALTER TABLE `link3`
  MODIFY `link_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=348;

--
-- AUTO_INCREMENT for table `link3_cat`
--
ALTER TABLE `link3_cat`
  MODIFY `cat_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `links`
--
ALTER TABLE `links`
  MODIFY `link_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=346;

--
-- AUTO_INCREMENT for table `links_cat`
--
ALTER TABLE `links_cat`
  MODIFY `cat_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `option_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `page`
--
ALTER TABLE `page`
  MODIFY `page_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `post_category`
--
ALTER TABLE `post_category`
  MODIFY `cat_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `post_content`
--
ALTER TABLE `post_content`
  MODIFY `post_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `post_detail`
--
ALTER TABLE `post_detail`
  MODIFY `detail_id` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `link1`
--
ALTER TABLE `link1`
  ADD CONSTRAINT `link1_ibfk_1` FOREIGN KEY (`cat_id`) REFERENCES `link1_cat` (`cat_id`);

--
-- Constraints for table `link2`
--
ALTER TABLE `link2`
  ADD CONSTRAINT `link2_ibfk_1` FOREIGN KEY (`cat_id`) REFERENCES `link2_cat` (`cat_id`);

--
-- Constraints for table `link3`
--
ALTER TABLE `link3`
  ADD CONSTRAINT `link3_ibfk_1` FOREIGN KEY (`cat_id`) REFERENCES `link3_cat` (`cat_id`);

--
-- Constraints for table `links`
--
ALTER TABLE `links`
  ADD CONSTRAINT `links_ibfk_1` FOREIGN KEY (`cat_id`) REFERENCES `links_cat` (`cat_id`);

--
-- Constraints for table `post_content`
--
ALTER TABLE `post_content`
  ADD CONSTRAINT `post_content_ibfk_1` FOREIGN KEY (`cat_id`) REFERENCES `post_category` (`cat_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
