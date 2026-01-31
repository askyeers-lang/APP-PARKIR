-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2026 at 08:01 AM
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
-- Database: `tes_ukk`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_area_parkir`
--

CREATE TABLE `tb_area_parkir` (
  `id_area` int(11) NOT NULL,
  `nama_area` varchar(100) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `terisi` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_area_parkir`
--

INSERT INTO `tb_area_parkir` (`id_area`, `nama_area`, `kapasitas`, `terisi`, `created_at`, `updated_at`) VALUES
(5, 'PARKIR KOLAM RENANG AQUALAND', 150, 1, '2026-01-21 13:59:00', '2026-01-31 13:50:43');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kendaraan`
--

CREATE TABLE `tb_kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `plat_nomor` varchar(15) NOT NULL,
  `jenis_kendaraan` enum('motor','mobil','lainnya') NOT NULL,
  `warna` varchar(30) DEFAULT NULL,
  `pemilik` varchar(100) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kendaraan`
--

INSERT INTO `tb_kendaraan` (`id_kendaraan`, `plat_nomor`, `jenis_kendaraan`, `warna`, `pemilik`, `id_user`) VALUES
(1, 'B123XYZ', 'motor', 'Hitam', 'arya', 1),
(2, 'B155TPS', 'motor', 'Putih', 'rehan', 1),
(3, 'B1NNNA', 'motor', 'hitam', 'Fauzan', 1),
(4, 'B55CBN', 'mobil', 'Merah', 'Imam', 1),
(5, 'B122AD', 'motor', 'Hitam', 'Fahri', 1),
(6, 'B22AAD', 'motor', 'Hitam', 'imamsaripudin', 1),
(7, 'B22GT', 'motor', 'Merah', 'adas', 21),
(8, 'TES', 'motor', 'tes', 'tes', 21),
(9, 'PADA', 'motor', 'teada', 'tatas', 21),
(10, 'TATAS', 'motor', 'tatas', 'ada', 21),
(11, 'BADADAD', 'mobil', 'Merah', 'sofi', 21),
(12, 'TATATA', 'motor', 'TATATA', 'TATATA', 21),
(13, 'B2ADA', 'motor', 'Hitam', 'Rehan', 21),
(14, 'B12TMS', 'mobil', 'Merah', 'Arya', 21),
(15, 'TATA', 'motor', 'teat', 'tata', 21),
(16, 'ZENO', 'motor', 'zeno', 'zeno', 21),
(17, 'B22CTM', 'mobil', 'Merah', 'Rayhan', 21),
(18, 'AC99DB', 'motor', 'Hitam', 'Rafli', 21),
(19, 'A20CC', 'motor', 'Hitam', 'Ahmad', 21),
(20, 'B55CNC9', 'mobil', 'Merah', 'Imam', 21),
(21, 'B5210S', 'mobil', 'Hitam', 'Akhdan', 21),
(22, 'B2ADADA', 'motor', 'TES', 'TES', 21),
(23, 'ADADA', 'motor', 'dadada', 'daa', 21),
(24, 'A 1933 DB', 'motor', 'hitam', 'tia', 21),
(25, 'B15CC', 'mobil', 'Hitam', 'Afira', 21),
(26, 'B22OCP', 'motor', 'Hitam', 'Mufrodi', 21),
(27, 'A 4091 YL', 'motor', 'Hitam', 'Sani', 21),
(28, 'A 1990 CB', 'motor', 'Hitam', 'Arya', 21),
(29, 'B 2019 CL', 'motor', 'Hitam', 'Arya', 21);

-- --------------------------------------------------------

--
-- Table structure for table `tb_log_aktivitas`
--

CREATE TABLE `tb_log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `aktivitas` text NOT NULL,
  `waktu_aktivitas` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_log_aktivitas`
--

INSERT INTO `tb_log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `waktu_aktivitas`) VALUES
(1, 21, 'Logout', '2026-01-23 08:57:47'),
(2, 21, 'Login berhasil sebagai petugas', '2026-01-23 08:57:55'),
(3, 1, 'Logout', '2026-01-23 09:07:04'),
(4, 21, 'Login berhasil sebagai petugas', '2026-01-23 09:07:16'),
(5, 21, 'Logout', '2026-01-23 09:08:20'),
(6, 1, 'Login berhasil sebagai admin', '2026-01-23 09:37:58'),
(7, 21, 'Login berhasil sebagai petugas', '2026-01-23 09:39:02'),
(8, 21, 'Logout', '2026-01-23 09:41:05'),
(9, 21, 'Login berhasil sebagai petugas', '2026-01-23 09:41:18'),
(10, 21, 'Menambahkan kendaraan: TATAS (motor) - pemilik: ada', '2026-01-23 09:45:20'),
(11, 21, 'Logout', '2026-01-23 09:54:44'),
(12, 15, 'Login berhasil sebagai owner', '2026-01-23 09:54:50'),
(13, 1, 'Login berhasil sebagai admin', '2026-01-26 08:07:15'),
(14, 21, 'Login berhasil sebagai petugas', '2026-01-26 08:17:04'),
(15, 21, 'Menambahkan kendaraan: BADADAD (mobil) - pemilik: sofi', '2026-01-26 10:33:41'),
(16, 1, 'Logout', '2026-01-26 11:51:45'),
(17, 22, 'Login berhasil sebagai admin', '2026-01-26 11:51:51'),
(18, 1, 'Login berhasil sebagai admin', '2026-01-27 14:04:31'),
(19, 21, 'Login berhasil sebagai petugas', '2026-01-27 14:06:30'),
(20, 21, 'Logout', '2026-01-27 14:06:35'),
(21, 21, 'Login berhasil sebagai petugas', '2026-01-27 14:06:41'),
(22, 21, 'MASUK: TATATA (motor) area=LANTAI 1(2B) id_parkir=11', '2026-01-27 14:24:26'),
(23, 21, 'KELUAR: TATATA (motor) area=LANTAI 1(2B) durasi=1 jam biaya=3000 id_parkir=11', '2026-01-27 14:27:23'),
(24, 21, 'KELUAR: B22AAD (motor) area=LANTAI 1(2B) durasi=113 jam biaya=339000 id_parkir=6', '2026-01-27 14:30:31'),
(25, 21, 'KELUAR: B155TPS (motor) area=LANTAI 1(2B) durasi=114 jam biaya=342000 id_parkir=2', '2026-01-27 14:33:04'),
(26, 21, 'MASUK: B2ADA (motor) area=LANTAI 1(2B) id_parkir=12', '2026-01-27 14:56:39'),
(27, 21, 'KELUAR: B2ADA (motor) area=LANTAI 1(2B) durasi=1 jam biaya=3000 id_parkir=12', '2026-01-27 14:56:50'),
(28, 21, 'MASUK: TATATA (motor) area=LANTAI 1(2B) id_parkir=13', '2026-01-27 15:00:22'),
(29, 21, 'KELUAR: TATATA (motor) area=LANTAI 1(2B) durasi=1 jam biaya=3000 id_parkir=13', '2026-01-27 15:00:28'),
(30, 21, 'Logout', '2026-01-27 15:23:31'),
(31, 15, 'Login berhasil sebagai owner', '2026-01-27 15:24:06'),
(32, 15, 'Login berhasil sebagai owner', '2026-01-27 15:30:41'),
(33, 21, 'Login berhasil sebagai petugas', '2026-01-27 15:32:03'),
(34, 21, 'MASUK: TES (motor) area=LANTAI 1(2B) id_parkir=14', '2026-01-27 15:32:17'),
(35, 21, 'KELUAR: TES (motor) area=LANTAI 1(2B) durasi=1 jam biaya=3000 id_parkir=14', '2026-01-27 15:32:26'),
(36, 21, 'MASUK: B12TMS (mobil) area=LANTAI 1(2B) id_parkir=15', '2026-01-27 15:57:30'),
(37, 21, 'MASUK: TATA (motor) area=LANTAI 1(2B) id_parkir=16', '2026-01-27 16:02:19'),
(38, 21, 'MASUK: ZENO (motor) area=LANTAI 1(2B) id_parkir=17', '2026-01-27 16:02:41'),
(39, 21, 'KELUAR: ZENO (motor) area=LANTAI 1(2B) durasi=1 jam biaya=3000 id_parkir=17', '2026-01-27 16:03:01'),
(40, 21, 'Login berhasil sebagai petugas', '2026-01-28 07:23:20'),
(41, 21, 'KELUAR: TATA (motor) area=LANTAI 1(2B) durasi=16 jam biaya=48000 id_parkir=16', '2026-01-28 07:23:42'),
(42, 1, 'Login berhasil sebagai admin', '2026-01-28 07:24:58'),
(43, 1, 'Logout', '2026-01-28 07:25:09'),
(44, 1, 'Login berhasil sebagai admin', '2026-01-28 07:25:30'),
(45, 1, 'Logout', '2026-01-28 07:25:37'),
(46, 15, 'Login berhasil sebagai owner', '2026-01-28 07:25:39'),
(47, 21, 'KELUAR: B12TMS (mobil) area=LANTAI 1(2B) durasi=16 jam biaya=80000 id_parkir=15', '2026-01-28 07:26:51'),
(48, 21, 'MASUK: B22CTM (mobil) area=LANTAI 1(2B) id_parkir=18', '2026-01-28 07:35:20'),
(49, 21, 'MASUK: AC99DB (motor) area=LANTAI 1(2B) id_parkir=19', '2026-01-28 07:35:50'),
(50, 21, 'MASUK: A20CC (motor) area=LANTAI 1(2B) id_parkir=20', '2026-01-28 07:36:32'),
(51, 21, 'MASUK: B55CNC9 (mobil) area=LANTAI 1(2B) id_parkir=21', '2026-01-28 07:36:59'),
(52, 21, 'MASUK: B5210S (mobil) area=LANTAI 1(2B) id_parkir=22', '2026-01-28 07:37:29'),
(53, 15, 'Logout', '2026-01-28 07:59:33'),
(54, 1, 'Login berhasil sebagai admin', '2026-01-28 07:59:36'),
(55, 21, 'KELUAR: B5210S (mobil) area=PARKIR KOLAM RENANG AQUALAND durasi=1 jam biaya=5000 id_parkir=22', '2026-01-28 08:08:11'),
(56, 21, 'Logout', '2026-01-28 08:32:05'),
(57, 1, 'Login berhasil sebagai admin', '2026-01-28 08:32:08'),
(58, 1, 'Logout', '2026-01-28 08:37:25'),
(59, 21, 'Login berhasil sebagai petugas', '2026-01-28 08:37:35'),
(60, 21, 'Logout', '2026-01-28 08:37:48'),
(61, 1, 'Login berhasil sebagai admin', '2026-01-28 08:37:51'),
(62, 1, 'Login berhasil sebagai admin', '2026-01-28 09:27:44'),
(63, 1, 'Logout', '2026-01-28 09:28:34'),
(64, 21, 'Login berhasil sebagai petugas', '2026-01-28 09:28:37'),
(65, 21, 'MASUK: B2ADADA (motor) area=PARKIR KOLAM RENANG AQUALAND id_parkir=23', '2026-01-28 09:29:09'),
(66, 21, 'KELUAR: B55CNC9 (mobil) area=PARKIR KOLAM RENANG AQUALAND durasi=2 jam biaya=10000 id_parkir=21', '2026-01-28 09:29:45'),
(67, 21, 'Logout', '2026-01-28 09:30:06'),
(68, 15, 'Login berhasil sebagai owner', '2026-01-28 09:30:09'),
(69, 15, 'Logout', '2026-01-28 09:30:15'),
(70, 21, 'Login berhasil sebagai petugas', '2026-01-28 09:30:18'),
(71, 21, 'KELUAR: B2ADADA (motor) area=PARKIR KOLAM RENANG AQUALAND durasi=1 jam biaya=3000 id_parkir=23', '2026-01-28 09:30:22'),
(72, 21, 'MASUK: ADADA (motor) area=PARKIR KOLAM RENANG AQUALAND id_parkir=24', '2026-01-28 09:30:51'),
(73, 21, 'KELUAR: ADADA (motor) area=PARKIR KOLAM RENANG AQUALAND durasi=1 jam biaya=3000 id_parkir=24', '2026-01-28 09:31:07'),
(74, 21, 'MASUK: TATA (motor) area=PARKIR KOLAM RENANG AQUALAND id_parkir=25', '2026-01-28 09:31:25'),
(75, 21, 'KELUAR: TATA (motor) area=PARKIR KOLAM RENANG AQUALAND durasi=1 jam biaya=3000 id_parkir=25', '2026-01-28 09:31:30'),
(76, 21, 'Logout', '2026-01-28 09:34:58'),
(77, 15, 'Login berhasil sebagai owner', '2026-01-28 09:34:59'),
(78, 15, 'Logout', '2026-01-28 09:35:34'),
(79, 21, 'Login berhasil sebagai petugas', '2026-01-28 09:35:37'),
(80, 21, 'MASUK: TATA (motor) area=PARKIR KOLAM RENANG AQUALAND id_parkir=26', '2026-01-28 09:35:45'),
(81, 21, 'KELUAR: TATA (motor) area=PARKIR KOLAM RENANG AQUALAND durasi=1 jam biaya=3000 id_parkir=26', '2026-01-28 09:35:58'),
(82, 1, 'Login berhasil sebagai admin', '2026-01-28 09:45:35'),
(83, 21, 'MASUK: A 1933 DB (motor) area=PARKIR KOLAM RENANG AQUALAND id_parkir=27', '2026-01-28 09:57:19'),
(84, 21, 'KELUAR: A 1933 DB (motor) area=PARKIR KOLAM RENANG AQUALAND durasi=1 jam biaya=3000 id_parkir=27', '2026-01-28 09:57:40'),
(85, 21, 'KELUAR: AC99DB (motor) area=PARKIR KOLAM RENANG AQUALAND durasi=3 jam biaya=9000 id_parkir=19', '2026-01-28 09:57:55'),
(86, 21, 'Logout', '2026-01-28 10:02:45'),
(87, 1, 'Login berhasil sebagai admin', '2026-01-28 10:02:49'),
(88, 1, 'Logout', '2026-01-28 10:03:12'),
(89, 1, 'Login berhasil sebagai admin', '2026-01-28 10:03:23'),
(90, 1, 'Logout', '2026-01-28 10:03:39'),
(91, 23, 'Login berhasil sebagai petugas', '2026-01-28 10:03:42'),
(92, 23, 'Logout', '2026-01-28 10:03:56'),
(93, 1, 'Login berhasil sebagai admin', '2026-01-28 10:03:59'),
(94, 1, 'Login berhasil sebagai admin', '2026-01-28 13:48:26'),
(95, 1, 'Logout', '2026-01-28 13:48:34'),
(96, 21, 'Login berhasil sebagai petugas', '2026-01-28 13:48:37'),
(97, 21, 'Logout', '2026-01-28 13:48:50'),
(98, 1, 'Login berhasil sebagai admin', '2026-01-28 13:49:09'),
(99, 1, 'Login berhasil sebagai admin', '2026-01-28 13:49:19'),
(100, 1, 'Logout', '2026-01-28 13:51:42'),
(101, 15, 'Login berhasil sebagai owner', '2026-01-28 13:51:44'),
(102, 1, 'Login berhasil sebagai admin', '2026-01-29 13:54:40'),
(103, 15, 'Login berhasil sebagai owner', '2026-01-31 13:10:48'),
(104, 15, 'Logout', '2026-01-31 13:10:56'),
(105, 21, 'Login berhasil sebagai petugas', '2026-01-31 13:10:59'),
(106, 21, 'KELUAR: A20CC (motor) area=PARKIR KOLAM RENANG AQUALAND durasi=78 jam biaya=234000 id_parkir=20', '2026-01-31 13:11:11'),
(107, 21, 'MASUK: B15CC (mobil) area=PARKIR KOLAM RENANG AQUALAND slot=1 id_parkir=28', '2026-01-31 13:19:05'),
(108, 21, 'KELUAR: B15CC (mobil) area=PARKIR KOLAM RENANG AQUALAND slot=1 durasi=1 jam biaya=5000 id_parkir=28', '2026-01-31 13:19:14'),
(109, 21, 'KELUAR: B22CTM (mobil) area=PARKIR KOLAM RENANG AQUALAND slot=- durasi=78 jam biaya=390000 id_parkir=18', '2026-01-31 13:20:44'),
(110, 21, 'MASUK: B22OCP (motor) area=PARKIR KOLAM RENANG AQUALAND slot=1 id_parkir=29', '2026-01-31 13:21:10'),
(111, 21, 'MASUK: A 4091 YL (motor) area=PARKIR KOLAM RENANG AQUALAND gerbang=2 slot=76 id_parkir=30', '2026-01-31 13:42:53'),
(112, 21, 'KELUAR: A 4091 YL (motor) area=PARKIR KOLAM RENANG AQUALAND gerbang=2 slot=76 durasi=1 jam biaya=3000 id_parkir=30', '2026-01-31 13:43:53'),
(113, 21, 'KELUAR: B22OCP (motor) area=PARKIR KOLAM RENANG AQUALAND gerbang=1 slot=1 durasi=1 jam biaya=3000 id_parkir=29', '2026-01-31 13:45:36'),
(114, 21, 'MASUK: A 1990 CB (motor) area=PARKIR KOLAM RENANG AQUALAND gerbang=1 slot=1 id_parkir=31', '2026-01-31 13:47:10'),
(115, 21, 'MASUK: B 2019 CL (motor) area=PARKIR KOLAM RENANG AQUALAND gerbang=1 slot=2 id_parkir=32', '2026-01-31 13:49:37'),
(116, 21, 'KELUAR: B 2019 CL (motor) area=PARKIR KOLAM RENANG AQUALAND gerbang=1 slot=2 durasi=1 jam biaya=3000 id_parkir=32', '2026-01-31 13:50:43'),
(117, 21, 'Logout', '2026-01-31 13:51:54'),
(118, 1, 'Login berhasil sebagai admin', '2026-01-31 13:51:57'),
(119, 1, 'Logout', '2026-01-31 13:53:06'),
(120, 15, 'Login berhasil sebagai owner', '2026-01-31 13:53:11');

-- --------------------------------------------------------

--
-- Table structure for table `tb_numbers`
--

CREATE TABLE `tb_numbers` (
  `n` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_numbers`
--

INSERT INTO `tb_numbers` (`n`) VALUES
(1),
(2),
(3),
(4),
(5),
(6),
(7),
(8),
(9),
(10),
(11),
(12),
(13),
(14),
(15),
(16),
(17),
(18),
(19),
(20),
(21),
(22),
(23),
(24),
(25),
(26),
(27),
(28),
(29),
(30),
(31),
(32),
(33),
(34),
(35),
(36),
(37),
(38),
(39),
(40),
(41),
(42),
(43),
(44),
(45),
(46),
(47),
(48),
(49),
(50),
(51),
(52),
(53),
(54),
(55),
(56),
(57),
(58),
(59),
(60),
(61),
(62),
(63),
(64),
(65),
(66),
(67),
(68),
(69),
(70),
(71),
(72),
(73),
(74),
(75),
(76),
(77),
(78),
(79),
(80),
(81),
(82),
(83),
(84),
(85),
(86),
(87),
(88),
(89),
(90),
(91),
(92),
(93),
(94),
(95),
(96),
(97),
(98),
(99),
(100),
(101),
(102),
(103),
(104),
(105),
(106),
(107),
(108),
(109),
(110),
(111),
(112),
(113),
(114),
(115),
(116),
(117),
(118),
(119),
(120),
(121),
(122),
(123),
(124),
(125),
(126),
(127),
(128),
(129),
(130),
(131),
(132),
(133),
(134),
(135),
(136),
(137),
(138),
(139),
(140),
(141),
(142),
(143),
(144),
(145),
(146),
(147),
(148),
(149),
(150),
(151),
(152),
(153),
(154),
(155),
(156),
(157),
(158),
(159),
(160),
(161),
(162),
(163),
(164),
(165),
(166),
(167),
(168),
(169),
(170),
(171),
(172),
(173),
(174),
(175),
(176),
(177),
(178),
(179),
(180),
(181),
(182),
(183),
(184),
(185),
(186),
(187),
(188),
(189),
(190),
(191),
(192),
(193),
(194),
(195),
(196),
(197),
(198),
(199),
(200);

-- --------------------------------------------------------

--
-- Table structure for table `tb_slot_parkir`
--

CREATE TABLE `tb_slot_parkir` (
  `id_slot` int(11) NOT NULL,
  `id_area` int(11) NOT NULL,
  `nomor_slot` int(11) NOT NULL,
  `status` enum('kosong','terisi') NOT NULL DEFAULT 'kosong',
  `gerbang` int(11) NOT NULL DEFAULT 1,
  `posisi` enum('kiri','kanan') NOT NULL DEFAULT 'kiri'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_slot_parkir`
--

INSERT INTO `tb_slot_parkir` (`id_slot`, `id_area`, `nomor_slot`, `status`, `gerbang`, `posisi`) VALUES
(1, 5, 1, 'terisi', 1, 'kiri'),
(2, 5, 2, 'kosong', 1, 'kiri'),
(3, 5, 3, 'kosong', 1, 'kiri'),
(4, 5, 4, 'kosong', 1, 'kiri'),
(5, 5, 5, 'kosong', 1, 'kiri'),
(6, 5, 6, 'kosong', 1, 'kiri'),
(7, 5, 7, 'kosong', 1, 'kiri'),
(8, 5, 8, 'kosong', 1, 'kiri'),
(9, 5, 9, 'kosong', 1, 'kiri'),
(10, 5, 10, 'kosong', 1, 'kiri'),
(11, 5, 11, 'kosong', 1, 'kiri'),
(12, 5, 12, 'kosong', 1, 'kiri'),
(13, 5, 13, 'kosong', 1, 'kiri'),
(14, 5, 14, 'kosong', 1, 'kiri'),
(15, 5, 15, 'kosong', 1, 'kiri'),
(16, 5, 16, 'kosong', 1, 'kiri'),
(17, 5, 17, 'kosong', 1, 'kiri'),
(18, 5, 18, 'kosong', 1, 'kiri'),
(19, 5, 19, 'kosong', 1, 'kiri'),
(20, 5, 20, 'kosong', 1, 'kiri'),
(21, 5, 21, 'kosong', 1, 'kiri'),
(22, 5, 22, 'kosong', 1, 'kiri'),
(23, 5, 23, 'kosong', 1, 'kiri'),
(24, 5, 24, 'kosong', 1, 'kiri'),
(25, 5, 25, 'kosong', 1, 'kiri'),
(26, 5, 26, 'kosong', 1, 'kiri'),
(27, 5, 27, 'kosong', 1, 'kiri'),
(28, 5, 28, 'kosong', 1, 'kiri'),
(29, 5, 29, 'kosong', 1, 'kiri'),
(30, 5, 30, 'kosong', 1, 'kiri'),
(31, 5, 31, 'kosong', 1, 'kiri'),
(32, 5, 32, 'kosong', 1, 'kiri'),
(33, 5, 33, 'kosong', 1, 'kiri'),
(34, 5, 34, 'kosong', 1, 'kiri'),
(35, 5, 35, 'kosong', 1, 'kiri'),
(36, 5, 36, 'kosong', 1, 'kiri'),
(37, 5, 37, 'kosong', 1, 'kiri'),
(38, 5, 38, 'kosong', 1, 'kiri'),
(39, 5, 39, 'kosong', 1, 'kiri'),
(40, 5, 40, 'kosong', 1, 'kiri'),
(41, 5, 41, 'kosong', 1, 'kiri'),
(42, 5, 42, 'kosong', 1, 'kiri'),
(43, 5, 43, 'kosong', 1, 'kiri'),
(44, 5, 44, 'kosong', 1, 'kiri'),
(45, 5, 45, 'kosong', 1, 'kiri'),
(46, 5, 46, 'kosong', 1, 'kiri'),
(47, 5, 47, 'kosong', 1, 'kiri'),
(48, 5, 48, 'kosong', 1, 'kiri'),
(49, 5, 49, 'kosong', 1, 'kiri'),
(50, 5, 50, 'kosong', 1, 'kiri'),
(51, 5, 51, 'kosong', 1, 'kiri'),
(52, 5, 52, 'kosong', 1, 'kiri'),
(53, 5, 53, 'kosong', 1, 'kiri'),
(54, 5, 54, 'kosong', 1, 'kiri'),
(55, 5, 55, 'kosong', 1, 'kiri'),
(56, 5, 56, 'kosong', 1, 'kiri'),
(57, 5, 57, 'kosong', 1, 'kiri'),
(58, 5, 58, 'kosong', 1, 'kiri'),
(59, 5, 59, 'kosong', 1, 'kiri'),
(60, 5, 60, 'kosong', 1, 'kiri'),
(61, 5, 61, 'kosong', 1, 'kiri'),
(62, 5, 62, 'kosong', 1, 'kiri'),
(63, 5, 63, 'kosong', 1, 'kiri'),
(64, 5, 64, 'kosong', 1, 'kiri'),
(65, 5, 65, 'kosong', 1, 'kiri'),
(66, 5, 66, 'kosong', 1, 'kiri'),
(67, 5, 67, 'kosong', 1, 'kiri'),
(68, 5, 68, 'kosong', 1, 'kiri'),
(69, 5, 69, 'kosong', 1, 'kiri'),
(70, 5, 70, 'kosong', 1, 'kiri'),
(71, 5, 71, 'kosong', 1, 'kiri'),
(72, 5, 72, 'kosong', 1, 'kiri'),
(73, 5, 73, 'kosong', 1, 'kiri'),
(74, 5, 74, 'kosong', 1, 'kiri'),
(75, 5, 75, 'kosong', 1, 'kiri'),
(76, 5, 76, 'kosong', 2, 'kanan'),
(77, 5, 77, 'kosong', 2, 'kanan'),
(78, 5, 78, 'kosong', 2, 'kanan'),
(79, 5, 79, 'kosong', 2, 'kanan'),
(80, 5, 80, 'kosong', 2, 'kanan'),
(81, 5, 81, 'kosong', 2, 'kanan'),
(82, 5, 82, 'kosong', 2, 'kanan'),
(83, 5, 83, 'kosong', 2, 'kanan'),
(84, 5, 84, 'kosong', 2, 'kanan'),
(85, 5, 85, 'kosong', 2, 'kanan'),
(86, 5, 86, 'kosong', 2, 'kanan'),
(87, 5, 87, 'kosong', 2, 'kanan'),
(88, 5, 88, 'kosong', 2, 'kanan'),
(89, 5, 89, 'kosong', 2, 'kanan'),
(90, 5, 90, 'kosong', 2, 'kanan'),
(91, 5, 91, 'kosong', 2, 'kanan'),
(92, 5, 92, 'kosong', 2, 'kanan'),
(93, 5, 93, 'kosong', 2, 'kanan'),
(94, 5, 94, 'kosong', 2, 'kanan'),
(95, 5, 95, 'kosong', 2, 'kanan'),
(96, 5, 96, 'kosong', 2, 'kanan'),
(97, 5, 97, 'kosong', 2, 'kanan'),
(98, 5, 98, 'kosong', 2, 'kanan'),
(99, 5, 99, 'kosong', 2, 'kanan'),
(100, 5, 100, 'kosong', 2, 'kanan'),
(101, 5, 101, 'kosong', 2, 'kanan'),
(102, 5, 102, 'kosong', 2, 'kanan'),
(103, 5, 103, 'kosong', 2, 'kanan'),
(104, 5, 104, 'kosong', 2, 'kanan'),
(105, 5, 105, 'kosong', 2, 'kanan'),
(106, 5, 106, 'kosong', 2, 'kanan'),
(107, 5, 107, 'kosong', 2, 'kanan'),
(108, 5, 108, 'kosong', 2, 'kanan'),
(109, 5, 109, 'kosong', 2, 'kanan'),
(110, 5, 110, 'kosong', 2, 'kanan'),
(111, 5, 111, 'kosong', 2, 'kanan'),
(112, 5, 112, 'kosong', 2, 'kanan'),
(113, 5, 113, 'kosong', 2, 'kanan'),
(114, 5, 114, 'kosong', 2, 'kanan'),
(115, 5, 115, 'kosong', 2, 'kanan'),
(116, 5, 116, 'kosong', 2, 'kanan'),
(117, 5, 117, 'kosong', 2, 'kanan'),
(118, 5, 118, 'kosong', 2, 'kanan'),
(119, 5, 119, 'kosong', 2, 'kanan'),
(120, 5, 120, 'kosong', 2, 'kanan'),
(121, 5, 121, 'kosong', 2, 'kanan'),
(122, 5, 122, 'kosong', 2, 'kanan'),
(123, 5, 123, 'kosong', 2, 'kanan'),
(124, 5, 124, 'kosong', 2, 'kanan'),
(125, 5, 125, 'kosong', 2, 'kanan'),
(126, 5, 126, 'kosong', 2, 'kanan'),
(127, 5, 127, 'kosong', 2, 'kanan'),
(128, 5, 128, 'kosong', 2, 'kanan'),
(129, 5, 129, 'kosong', 2, 'kanan'),
(130, 5, 130, 'kosong', 2, 'kanan'),
(131, 5, 131, 'kosong', 2, 'kanan'),
(132, 5, 132, 'kosong', 2, 'kanan'),
(133, 5, 133, 'kosong', 2, 'kanan'),
(134, 5, 134, 'kosong', 2, 'kanan'),
(135, 5, 135, 'kosong', 2, 'kanan'),
(136, 5, 136, 'kosong', 2, 'kanan'),
(137, 5, 137, 'kosong', 2, 'kanan'),
(138, 5, 138, 'kosong', 2, 'kanan'),
(139, 5, 139, 'kosong', 2, 'kanan'),
(140, 5, 140, 'kosong', 2, 'kanan'),
(141, 5, 141, 'kosong', 2, 'kanan'),
(142, 5, 142, 'kosong', 2, 'kanan'),
(143, 5, 143, 'kosong', 2, 'kanan'),
(144, 5, 144, 'kosong', 2, 'kanan'),
(145, 5, 145, 'kosong', 2, 'kanan'),
(146, 5, 146, 'kosong', 2, 'kanan'),
(147, 5, 147, 'kosong', 2, 'kanan'),
(148, 5, 148, 'kosong', 2, 'kanan'),
(149, 5, 149, 'kosong', 2, 'kanan'),
(150, 5, 150, 'kosong', 2, 'kanan');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tarif`
--

CREATE TABLE `tb_tarif` (
  `id_tarif` int(11) NOT NULL,
  `jenis_kendaraan` enum('motor','mobil','lainnya') NOT NULL,
  `tarif_per_jam` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_tarif`
--

INSERT INTO `tb_tarif` (`id_tarif`, `jenis_kendaraan`, `tarif_per_jam`) VALUES
(3, 'motor', 3000.00),
(4, 'mobil', 5000.00);

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_parkir` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `waktu_masuk` datetime NOT NULL,
  `waktu_keluar` datetime DEFAULT NULL,
  `id_tarif` int(11) NOT NULL,
  `durasi_jam` int(11) DEFAULT NULL,
  `biaya_total` decimal(10,2) DEFAULT NULL,
  `status` enum('masuk','keluar','batal') DEFAULT 'masuk',
  `id_user` int(11) NOT NULL,
  `id_area` int(11) NOT NULL,
  `id_slot` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id_parkir`, `id_kendaraan`, `waktu_masuk`, `waktu_keluar`, `id_tarif`, `durasi_jam`, `biaya_total`, `status`, `id_user`, `id_area`, `id_slot`) VALUES
(1, 1, '2026-01-22 14:52:55', '2026-01-23 07:47:54', 3, 11, 33000.00, 'keluar', 21, 5, NULL),
(2, 2, '2026-01-22 14:53:59', '2026-01-27 14:33:04', 3, 114, 342000.00, 'keluar', 21, 5, NULL),
(3, 3, '2026-01-22 14:56:43', '2026-01-22 15:30:52', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(4, 4, '2026-01-22 15:01:30', '2026-01-22 15:02:28', 4, 1, 5000.00, 'keluar', 21, 5, NULL),
(5, 5, '2026-01-22 15:52:15', '2026-01-22 16:00:33', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(6, 6, '2026-01-22 16:08:53', '2026-01-27 14:30:31', 3, 113, 339000.00, 'keluar', 21, 5, NULL),
(7, 8, '2026-01-23 09:40:29', '2026-01-23 09:40:55', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(8, 10, '2026-01-23 09:47:50', '2026-01-23 09:48:02', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(9, 9, '2026-01-23 09:53:56', '2026-01-23 09:53:59', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(10, 11, '2026-01-26 10:34:08', '2026-01-26 10:34:27', 4, 1, 5000.00, 'keluar', 21, 5, NULL),
(11, 12, '2026-01-27 14:24:26', '2026-01-27 14:27:23', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(12, 13, '2026-01-27 14:56:39', '2026-01-27 14:56:50', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(13, 12, '2026-01-27 15:00:22', '2026-01-27 15:00:28', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(14, 8, '2026-01-27 15:32:17', '2026-01-27 15:32:26', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(15, 14, '2026-01-27 15:57:30', '2026-01-28 07:26:51', 4, 16, 80000.00, 'keluar', 21, 5, NULL),
(16, 15, '2026-01-27 16:02:19', '2026-01-28 07:23:42', 3, 16, 48000.00, 'keluar', 21, 5, NULL),
(17, 16, '2026-01-27 16:02:41', '2026-01-27 16:03:01', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(18, 17, '2026-01-28 07:35:20', '2026-01-31 13:20:44', 4, 78, 390000.00, 'keluar', 21, 5, NULL),
(19, 18, '2026-01-28 07:35:50', '2026-01-28 09:57:55', 3, 3, 9000.00, 'keluar', 21, 5, NULL),
(20, 19, '2026-01-28 07:36:32', '2026-01-31 13:11:11', 3, 78, 234000.00, 'keluar', 21, 5, NULL),
(21, 20, '2026-01-28 07:36:59', '2026-01-28 09:29:45', 4, 2, 10000.00, 'keluar', 21, 5, NULL),
(22, 21, '2026-01-28 07:37:29', '2026-01-28 08:08:11', 4, 1, 5000.00, 'keluar', 21, 5, NULL),
(23, 22, '2026-01-28 09:29:09', '2026-01-28 09:30:22', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(24, 23, '2026-01-28 09:30:51', '2026-01-28 09:31:07', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(25, 15, '2026-01-28 09:31:25', '2026-01-28 09:31:30', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(26, 15, '2026-01-28 09:35:45', '2026-01-28 09:35:58', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(27, 24, '2026-01-28 09:57:19', '2026-01-28 09:57:40', 3, 1, 3000.00, 'keluar', 21, 5, NULL),
(28, 25, '2026-01-31 13:19:05', '2026-01-31 13:19:14', 4, 1, 5000.00, 'keluar', 21, 5, 1),
(29, 26, '2026-01-31 13:21:10', '2026-01-31 13:45:36', 3, 1, 3000.00, 'keluar', 21, 5, 1),
(30, 27, '2026-01-31 13:42:53', '2026-01-31 13:43:53', 3, 1, 3000.00, 'keluar', 21, 5, 76),
(31, 28, '2026-01-31 13:47:10', NULL, 3, 0, 0.00, 'masuk', 21, 5, 1),
(32, 29, '2026-01-31 13:49:37', '2026-01-31 13:50:43', 3, 1, 3000.00, 'keluar', 21, 5, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','owner') NOT NULL,
  `status_aktif` tinyint(1) DEFAULT 1,
  `is_online` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `status_aktif`, `is_online`) VALUES
(1, 'Administrator', 'admin', '$2y$10$XnC8tbqSyzS8r7QAh0cxXOXgoGAZujgEeXfebQSBqrimcqHx59h1K', 'admin', 1, 0),
(15, 'tata', 'tata', '$2y$10$qmaaMBO8vEoAXmRfZJE3ReCCbaUFYCRG9LhRrh6SOy40NCq.Vc5KC', 'owner', 1, 1),
(16, 'dadaa', 'dada', '$2y$10$fPPAVkCAneE/ca9DSiLfcOtxny4fHXj1uDVVh9V6BcZPleNTxto66', 'admin', 1, 0),
(21, 'petugas', 'petugas', '$2y$10$DCWMXTIFJ7VCEd8UGNz4le7KeX6pd6itTrfJ/CxnK.3fhnzkq7nbu', 'petugas', 1, 0),
(22, 'yunus', 'nus', '$2y$10$eoIfaZIp/Kgvprlt8Uj79uDAKlAAJK/gwWTKW0f0NYh/IMYc/mdga', 'admin', 1, 1),
(23, 'Rehan', 'Rehan', '$2y$10$bm60wspyvUE3Yc8kVNznXuAF9QTkfiycEqLC6gtJ3MZ9URlo6Ojxi', 'petugas', 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  ADD PRIMARY KEY (`id_area`);

--
-- Indexes for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD UNIQUE KEY `plat_nomor` (`plat_nomor`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_numbers`
--
ALTER TABLE `tb_numbers`
  ADD PRIMARY KEY (`n`);

--
-- Indexes for table `tb_slot_parkir`
--
ALTER TABLE `tb_slot_parkir`
  ADD PRIMARY KEY (`id_slot`),
  ADD UNIQUE KEY `uniq_area_nomor` (`id_area`,`nomor_slot`),
  ADD KEY `idx_area_status` (`id_area`,`status`),
  ADD KEY `idx_area_gerbang_status` (`id_area`,`gerbang`,`status`);

--
-- Indexes for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_parkir`),
  ADD KEY `id_kendaraan` (`id_kendaraan`),
  ADD KEY `id_tarif` (`id_tarif`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_area` (`id_area`),
  ADD KEY `fk_transaksi_slot` (`id_slot`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `tb_slot_parkir`
--
ALTER TABLE `tb_slot_parkir`
  MODIFY `id_slot` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=256;

--
-- AUTO_INCREMENT for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_parkir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD CONSTRAINT `tb_log_aktivitas_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`);

--
-- Constraints for table `tb_slot_parkir`
--
ALTER TABLE `tb_slot_parkir`
  ADD CONSTRAINT `fk_slot_area` FOREIGN KEY (`id_area`) REFERENCES `tb_area_parkir` (`id_area`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `fk_transaksi_slot` FOREIGN KEY (`id_slot`) REFERENCES `tb_slot_parkir` (`id_slot`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaksi_ibfk_1` FOREIGN KEY (`id_kendaraan`) REFERENCES `tb_kendaraan` (`id_kendaraan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaksi_ibfk_2` FOREIGN KEY (`id_tarif`) REFERENCES `tb_tarif` (`id_tarif`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaksi_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaksi_ibfk_4` FOREIGN KEY (`id_area`) REFERENCES `tb_area_parkir` (`id_area`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
