-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 06:22 PM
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
-- Database: `bd`
--

-- --------------------------------------------------------

--
-- Table structure for table `affectation`
--

CREATE TABLE `affectation` (
  `id` int(11) NOT NULL,
  `id_agent` varchar(50) DEFAULT NULL,
  `id_materiel` varchar(50) DEFAULT NULL,
  `date_affectation` varchar(30) DEFAULT NULL,
  `commentaire` varchar(50) DEFAULT NULL,
  `num_bureau` varchar(255) DEFAULT NULL,
  `direction` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `affectation`
--

INSERT INTO `affectation` (`id`, `id_agent`, `id_materiel`, `date_affectation`, `commentaire`, `num_bureau`, `direction`) VALUES
(353, '7154', '4056', '2026-01-29:00', '', '745', '39');

-- --------------------------------------------------------

--
-- Table structure for table `demandemaintenance`
--

CREATE TABLE `demandemaintenance` (
  `id` int(11) NOT NULL,
  `id_agent` int(11) DEFAULT NULL,
  `id_materiel` varchar(50) DEFAULT NULL,
  `consommable` enum('oui','non') DEFAULT NULL,
  `observation` text DEFAULT NULL,
  `urgent` enum('oui','non') DEFAULT NULL,
  `date_demande` datetime DEFAULT current_timestamp(),
  `etat` enum('non traitée','en cours','traitée') DEFAULT 'non traitée',
  `piece_jointe` varchar(255) DEFAULT NULL,
  `commentaire_technicien` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `demandemaintenance`
--

INSERT INTO `demandemaintenance` (`id`, `id_agent`, `id_materiel`, `consommable`, `observation`, `urgent`, `date_demande`, `etat`, `piece_jointe`, `commentaire_technicien`) VALUES
(114, 1240, '134', 'non', 'not working ', 'oui', '2026-01-09 16:24:58', 'traitée', NULL, NULL),
(122, 804, '4009', 'non', '00', 'non', '2026-01-14 20:29:33', 'traitée', NULL, NULL),
(124, 1107, '1416', 'non', 'gsdgsd', 'oui', '2026-01-14 21:45:36', 'traitée', NULL, NULL),
(135, 830, '5212', 'oui', 'hfdh', 'oui', '2026-01-17 16:05:42', 'traitée', NULL, NULL),
(136, 456646, '654854', 'non', 'shgsdfhg', 'non', '2026-01-17 16:22:54', 'traitée', NULL, NULL),
(144, 7154, '1416', 'non', 'rhgfsdh', 'oui', '2026-01-22 12:11:13', 'traitée', NULL, 'nouss u r legend'),
(145, 7154, '333', 'oui', 'gsgs', 'non', '2026-01-22 12:11:27', 'non traitée', NULL, NULL),
(149, 7154, '7190', 'oui', 'gsd', 'non', '2026-01-22 12:14:54', 'non traitée', NULL, NULL),
(154, 7154, '7284', 'non', 'iiiiiiiiii', 'non', '2026-01-22 14:50:25', 'traitée', '1769089825_2026-01-18 17_13_55-Greenshot.png', 'fgsg'),
(157, 7154, '7190', 'oui', 'testtttttt', 'oui', '2026-01-25 10:48:10', 'non traitée', '1769334490_2026-01-22 14_55_37-XAMPP Control Panel v3.3.0   [ Compiled_ Apr 6th 2021 ].png', NULL),
(158, 7154, '333', 'oui', 'oooooooooooo', 'non', '2026-01-26 20:52:56', 'non traitée', NULL, NULL),
(160, 7154, '4056', 'oui', 'fhd', 'oui', '2026-01-29 18:20:46', 'non traitée', '1769707246_bd (11).sql', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `direction`
--

CREATE TABLE `direction` (
  `id_direction` int(11) NOT NULL,
  `libelle_direction` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `direction`
--

INSERT INTO `direction` (`id_direction`, `libelle_direction`) VALUES
(3, 'Administrative'),
(2, 'Financière'),
(1, 'Informatique'),
(4, 'Maintenance'),
(5, 'Technique');

-- --------------------------------------------------------

--
-- Table structure for table `materiel`
--

CREATE TABLE `materiel` (
  `id` int(15) NOT NULL,
  `type_materiel` varchar(50) DEFAULT NULL,
  `numinventaire` varchar(50) DEFAULT NULL,
  `marque` varchar(100) DEFAULT NULL,
  `commentaire` varchar(1000) DEFAULT NULL,
  `Etat` varchar(255) DEFAULT NULL,
  `num_serie` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materiel`
--

INSERT INTO `materiel` (`id`, `type_materiel`, `numinventaire`, `marque`, `commentaire`, `Etat`, `num_serie`) VALUES
(2, 'UC', '134', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(3, 'ECRAN', '135', 'HP', '', 'EN BON ETAT', ''),
(4, 'SCANER', '136', 'EPSON V200', '', 'EN BON ETAT', ''),
(5, 'UC', '1339', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(6, 'ECRAN', '1340', 'HP', '', 'EN BON ETAT', ''),
(7, 'UC', '6934', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(8, 'ECRAN', '6226', 'HP', '', 'EN BON ETAT', ''),
(9, 'UC', '3115', 'NBMI', '', 'REFORME', ''),
(10, 'UC', '6944', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(11, 'ECRAN', '1356', 'HP', '', 'EN BON ETAT', ''),
(12, 'UC', '1416', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(13, 'ECRAN', '1417', 'HP', '', 'EN BON ETAT', ''),
(14, 'IMPRIMANTE', '1445', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(15, 'PHOTOCOPIEUR', '5212', 'TOSHIBA E-STUDIO 4508A', '', 'EN BON ETAT', ''),
(16, 'UC', '', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(17, 'ECRAN', '', 'HP', '', 'EN BON ETAT', ''),
(18, 'UC', '1441', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(19, 'ECRAN', '1442', 'HP', '', 'EN BON ETAT', ''),
(20, 'UC', '645', 'HP PRO', '', 'EN BON ETAT', ''),
(21, 'ECRAN', '646', 'HP', '', 'EN BON ETAT', ''),
(22, 'IMPRIMANTE', '7302', 'LEXMARK CS 331', '', '', '1500117014Z7W'),
(23, 'UC', '349', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(24, 'ECRAN', '350', 'HP', '', 'EN BON ETAT', ''),
(25, 'IMPRIMANTE', '333', 'LEXMARK MS 310', '', 'EN BON ETAT', ''),
(26, 'PHOTOCOPIEUR', '335', 'RICOHMP2501SP', '', 'EN BON ETAT', ''),
(27, 'UC', '6968', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(28, 'ECRAN', '6238', 'HP', '', 'EN BON ETAT', ''),
(29, 'UC', '3955', 'NBMI', '', 'REFORME', ''),
(30, 'ECRAN', '6231', 'HP', '', 'REFORME', ''),
(31, 'ECRAN', '6229', 'HP', '', 'EN BON ETAT', ''),
(32, 'UC', '334', 'HP PRO', '', 'EN BON ETAT', ''),
(33, 'ECRAN', '336', 'HP', '', 'EN BON ETAT', ''),
(34, 'UC', '5277', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(35, 'ECRAN', '1664', 'HP', '', 'EN BON ETAT', ''),
(36, 'UC', '5257', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(37, 'ECRAN', '5258', 'HP', '', 'EN BON ETAT', ''),
(38, 'UC', '6966', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(39, 'ECRAN', '6210', 'HP', '', 'EN BON ETAT', ''),
(40, 'PHOTOCOPIEUR', '', 'KYOCERA 5003i', '', 'EN BON ETAT', 'RFV0706250'),
(41, 'UC', '3833', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(42, 'ECRAN', '3834', 'HP', '', 'EN BON ETAT', ''),
(43, 'UC', '1497', 'HP PRO', '', 'EN BON ETAT', ''),
(44, 'ECRAN', '1498', 'HP', '', 'EN BON ETAT', ''),
(45, 'IMPRIMANTE', '7301', 'LEXMARK CS 331', 'remplacement Toner noir et jeux de couleur(22/08/2023)', 'EN BON ETAT', '1500222118FLD'),
(46, 'UC', '3745', 'HP PRO', '', 'EN BON ETAT', ''),
(47, 'ECRAN', '3744', 'HP', '', 'EN BON ETAT', ''),
(48, 'UC', '3909', 'HP PRO', '', 'EN BON ETAT', ''),
(49, 'ECRAN', '3910', 'HP', '', 'EN BON ETAT', ''),
(50, 'UC', '3495', 'IBM', '', 'EN MARCHE', ''),
(51, 'IMP MATRICIELLE', '3903', 'EPSON', '', 'EN MARCHE', ''),
(52, 'IMP MATRICIELLE', '', 'TALY DASKOM', '', 'EN MARCHE', ''),
(53, 'UC', '5263', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(54, 'ECRAN', '5284', 'HP', '', 'EN BON ETAT', ''),
(55, 'IMPRIMANTE', '1845', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(56, 'UC', '3857', 'HP PRO', '', 'EN BON ETAT', ''),
(57, 'ECRAN', '3858', 'HP', '', 'EN BON ETAT', ''),
(58, 'UC', '3970', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(59, 'ECRAN', '3911', 'HP', '', 'EN BON ETAT', ''),
(60, 'IMPRIMANTE', '3971', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(61, 'UC', '3434', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(62, 'ECRAN', '5278', 'HP', '', 'EN BON ETAT', ''),
(63, 'UC', '', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(64, 'UC', '41', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(65, 'ECRAN', '42', 'HP', '', 'EN BON ETAT', ''),
(66, 'UC', '6948', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(67, 'ECRAN', '6211', 'HP', '', 'EN BON ETAT', ''),
(68, 'UC', '5255', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(69, 'ECRAN', '5256', 'HP', '', 'EN BON ETAT', ''),
(70, 'UC', '907', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(71, 'ECRAN', '1138', 'HP', '', 'EN BON ETAT', ''),
(72, 'UC', '5267', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(73, 'ECRAN', '908', 'HP', '', 'EN BON ETAT', ''),
(74, 'UC', '1126', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(75, 'ECRAN', '1127', 'HP', '', 'EN BON ETAT', ''),
(76, 'PHOTOCOPIEUR', '', 'KYOCERA 5003i', 'remplacement  toner (19/09/2022)', 'EN BON ETAT', ''),
(77, 'UC', '6982', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(78, 'ECRAN', '829', 'HP', '', 'EN BON ETAT', ''),
(79, 'UC', '907', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(80, 'ECRAN', '908', 'HP', '', 'EN BON ETAT', ''),
(81, 'UC', '6988', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(82, 'ECRAN', '5138', 'HP', '', 'EN BON ETAT', ''),
(83, 'UC', '4217', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(84, 'ECRAN', '4209', 'HP', '', 'EN BON ETAT', ''),
(85, 'UC', '5135', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(86, 'ECRAN', '5136', 'HP', '', 'EN BON ETAT', ''),
(87, 'PHOTOCOPIEUR', '', 'KYOCERA 5003i', '', 'EN BON ETAT', 'V9B7663088'),
(88, 'UC', '7257', 'DELL VOSTRO i7', '', 'EN BON ETAT', 'GDB7QJ3'),
(89, 'PC PORTABLE', '7284', 'MSI GF63 THIN i7', '', 'EN BON ETAT', 'k2211n0032738'),
(90, 'IMPRIMANTE', '', 'LEXMARK CS 331', 'remplacement noir +jeux de couleur(26/09/2023)', 'EN BON ETAT', ''),
(91, 'UC', '1003', 'HP PRO', '', 'EN BON ETAT', ''),
(92, 'ECRAN', '1002', 'HP', '', 'EN BON ETAT', ''),
(93, 'UC', '6981', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(94, 'ECRAN', '5139', 'HP', '', 'EN BON ETAT', ''),
(95, 'UC', '848', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(96, 'ECRAN', '847', 'HP', '', 'EN BON ETAT', ''),
(97, 'PHOTOCOPIEUR', '5213', 'TOSHIBA E-STUDIO 4508A', '', 'EN BON ETAT', ''),
(98, 'UC', '6961', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(99, 'ECRAN', '2811', 'HP', '', 'EN BON ETAT', ''),
(100, 'UC', '5253', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(101, 'ECRAN', '5254', 'HP', '', 'EN BON ETAT', ''),
(102, 'UC', '928', 'HP PRO', '', 'EN BON ETAT', ''),
(103, 'ECRAN', '929', 'HP', '', 'EN BON ETAT', ''),
(104, 'IMPRIMANTE', '7297', 'LEXMARK CS 331', '', 'EN BON ETAT', '1500222118FK1'),
(105, 'UC', '6965', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(106, 'ECRAN', '6234', 'HP', '', 'EN BON ETAT', ''),
(107, 'IMPRIMANTE', '830', 'LEXMARK 220', '', 'EN BON ETAT', ''),
(108, 'PHOTOCOPIEUR', '', 'XEROX B7035', '', 'EN BON ETAT', ''),
(109, 'UC', '602', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(110, 'ECRAN', '603', 'HP', '', 'EN BON ETAT', ''),
(111, 'IMPRIMANTE', '500', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(112, 'UC', '', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(113, 'ECRAN', '', 'HP', '', 'EN BON ETAT', ''),
(114, 'UC', '6940', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(115, 'ECRAN', '6235', 'HP', '', 'EN BON ETAT', ''),
(116, 'UC', '2491', 'HP PRO', '', 'EN BON ETAT', ''),
(117, 'ECRAN', '2492', 'HP', '', 'EN BON ETAT', ''),
(118, 'UC', '5265', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(119, 'ECRAN', '5266', 'HP', '', 'EN BON ETAT', ''),
(120, 'IMPRIMANTE', '3242', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(121, 'UC', '1573', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(122, 'ECRAN', '6224', 'HP', '', 'EN BON ETAT', ''),
(123, 'UC', '3238', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(124, 'ECRAN', '3239', 'HP', '', 'EN BON ETAT', ''),
(125, 'UC', '5251', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(126, 'ECRAN', '5252', 'HP', '', 'EN BON ETAT', ''),
(127, 'IMPRIMANTE', '2585', 'LEXMARK MS 310', '', 'EN BON ETAT', ''),
(128, 'UC', '6957', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(129, 'ECRAN', '6169', 'HP', '', 'EN BON ETAT', ''),
(130, 'UC', '3029', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(131, 'ECRAN', '3030', 'HP', '', 'EN BON ETAT', ''),
(132, 'PHOTOCOPIEUR', '3052', 'RICOH MP 2501sp', '', 'EN BON ETAT', ''),
(133, 'UC', '1272', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(134, 'ECRAN', '1273', 'HP', '', 'EN BON ETAT', ''),
(135, 'UC', '1275', 'ASSEMBLER', '', 'EN BON ETAT', ''),
(136, 'UC', '1191', 'COMPAQ', '', 'REFORME', ''),
(137, 'UC', '6962', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(138, 'ECRAN', '6228', 'HP', '', 'EN BON ETAT', ''),
(139, 'UC', '6931', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(140, 'ECRAN', '6197', 'HP', '', 'EN BON ETAT', ''),
(141, 'UC', '3472', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(142, 'ECRAN', '3473', 'HP', '', 'EN BON ETAT', ''),
(143, 'UC', '1238', 'HP PRO', '', 'EN BON ETAT', ''),
(144, 'ECRAN', '1239', 'HP', '', 'EN BON ETAT', ''),
(145, 'IMPRIMANTE', '1236', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(146, 'UC', '5279', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(147, 'ECRAN', '5270', 'HP', '', 'EN BON ETAT', ''),
(148, 'SCANER', '5087', 'HP PRO 2500FT', '', 'EN BON ETAT', ''),
(149, 'UC', '6938', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(150, 'ECRAN', '6195', 'HP', '', 'EN BON ETAT', ''),
(151, 'PHOTOCOPIEUR', '7190', 'KYOCERA 5003i', 'remplacement  toner (23/03/2022)', 'EN BON ETAT', 'RFV0706557'),
(152, 'IMPRIMANTE', '6891', 'HP', '', 'EN BON ETAT', ''),
(153, 'UC', '5283', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(154, 'ECRAN', '6241', 'HP', '', 'EN BON ETAT', ''),
(155, 'UC', '6935', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(156, 'ECRAN', '6246', 'HP', '', 'EN BON ETAT', ''),
(157, 'PC PORTABLE', '5088', 'ASUS X550', '', 'EN BON ETAT', ''),
(158, 'PC PORTABLE', '552', 'ASUS X550', '', 'EN BON ETAT', 'F2N0CV260444076'),
(159, 'PC PORTABLE', '', 'ASUS X550', '', 'EN BON ETAT', 'F2N0CV338739083'),
(160, 'PC PORTABLE', '278', 'ASUS X550', '', 'EN BON ETAT', ''),
(161, 'PC PORTABLE', '380', 'ASUS X550', '', 'EN BON ETAT', 'F2N0CV338675088'),
(162, 'PC PORTABLE', '3880', 'ASUS X550', '', 'EN BON ETAT', ''),
(163, 'UC', '5288', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(164, 'ECRAN', '5287', 'HP', '', 'EN BON ETAT', ''),
(165, 'UC', '6989', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(166, 'ECRAN', '3561', 'HP', '', 'EN BON ETAT', ''),
(167, 'IMPRIMANTE', '3444', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(168, 'PC PORTABLE', '6979', 'THINK PAD', '', 'EN BON ETAT', ''),
(169, 'ECRAN', '965', 'HP', '', 'EN BON ETAT', ''),
(170, 'PC PORTABLE', '6977', 'THINK PAD', '', 'EN BON ETAT', ''),
(171, 'PC PORTABLE', '6975', 'THINK PAD', '', 'EN BON ETAT', ''),
(172, 'ECRAN', '965', 'HP', '', 'EN BON ETAT', ''),
(173, 'PC PORTABLE', '6978', 'THINK PAD', '', 'EN BON ETAT', ''),
(174, 'ECRAN', '6191', 'HP', '', 'EN BON ETAT', ''),
(175, 'IMPRIMANTE COULEUR', '', 'KYOCERA ECOSYS P5021', 'remplacement  toner noir (16/09/2022)', 'EN BON ETAT', 'VDL9Z22385'),
(176, 'UC', '6964', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(177, 'ECRAN', '6198', 'HP', '', 'EN BON ETAT', ''),
(178, 'PHOTOCOPIEUR', '', 'KYOCERA 5003i', 'remplacement  toner (26/09/2022)//(29/05/2024)', 'EN BON ETAT', ''),
(179, 'UC', '1910', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(180, 'ECRAN', '1911', 'HP', '', 'EN BON ETAT', ''),
(181, 'UC', '6933', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(182, 'ECRAN', '6200', 'HP', '', 'EN BON ETAT', ''),
(183, 'UC', '1791', 'HP PRO', '', 'EN BON ETAT', ''),
(184, 'ECRAN', '1792', 'HP', '', 'EN BON ETAT', ''),
(185, 'IMPRIMANTE', '1793', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(186, 'UC', '6949', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(187, 'ECRAN', '6201', 'HP', '', 'EN BON ETAT', ''),
(188, 'UC', '6951', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(189, 'ECRAN', '6232', 'HP', '', 'EN BON ETAT', ''),
(190, 'UC', '5269', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(191, 'ECRAN', '5274', 'HP', '', 'EN BON ETAT', ''),
(192, 'UC', '6937', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(193, 'ECRAN', '6244', 'HP', '', 'EN BON ETAT', ''),
(194, 'UC', '6953', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(195, 'ECRAN', '6202', 'HP', '', 'EN BON ETAT', ''),
(196, 'UC', '6946', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(197, 'ECRAN', '6233', 'HP', '', 'EN BON ETAT', ''),
(198, 'UC', '6942', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(199, 'ECRAN', '6236', 'HP', '', 'EN BON ETAT', ''),
(200, 'PC PORTABLE', '3509', 'ASUS X550', '', 'EN BON ETAT', ''),
(201, 'PHOTOCOPIEUR', '4705', 'SHARP MX M623N', '', 'EN BON ETAT', ''),
(202, 'PHOTOCOPIEUR', '480', 'RICOH MP2501SP', '', 'EN BON ETAT', ''),
(203, 'UC', '6980', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(204, 'ECRAN', '6971', 'LENOVO', '', 'EN BON ETAT', ''),
(205, 'IMPRIMANTE', '', 'KYOCERA ECOSYS P5021', '', 'EN BON ETAT', 'VDL9Z22350'),
(206, 'UC', '5259', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(207, 'ECRAN', '5260', 'HP', '', 'EN BON ETAT', ''),
(208, 'UC', '5271', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(209, 'ECRAN', '5272', 'HP', '', 'EN BON ETAT', ''),
(210, 'PHOTOCOPIEUR', '138', 'TOSHIBA E-STUDIO 2506', '', 'EN BON ETAT', ''),
(211, 'IMPRIMANTE', '7300', 'LEXMARK CS 331', 'remplacement  toner Noir (03/08/2023)', 'EN BON ETAT', ''),
(212, 'UC', '3866', 'HP PRODESK 400', '', 'REFORME', ''),
(213, 'ECRAN', '3867', 'HP', '', 'EN BON ETAT', ''),
(214, 'IMPRIMANTE', '3868', 'LEXMARK MS 310', '', 'EN BON ETAT', ''),
(215, 'PC PORTABLE', '6455', 'ASUS X550', '', 'EN BON ETAT', ''),
(216, 'IMPRIMANTE', '', 'KYOCERA ECOSYS P5021', 'remplacement  toner noir (16/09/2022)', 'EN BON ETAT', 'VDL9Z22289'),
(217, 'UC', '1662', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(218, 'ECRAN', '4100', 'HP', '', 'EN BON ETAT', ''),
(219, 'PHOTOCOPIEUR', '', 'KYOCERA 5003i', 'remplacement  toner (16/09/2022)', 'EN BON ETAT', ''),
(220, 'UC', '6987', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(221, 'PHOTOCOPIEUR', '1818', 'SHARP MX M453N', '', 'EN BON ETAT', ''),
(222, 'UC', '1696', 'HP PRO', '', 'EN BON ETAT', ''),
(223, 'ECRAN', '1693', 'HP', '', 'EN BON ETAT', ''),
(224, 'UC', '6984', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(225, 'ECRAN', '6970', 'LENOVO', '', 'EN BON ETAT', ''),
(226, 'ECRAN', '6973', 'LENOVO', '', 'EN BON ETAT', ''),
(227, 'UC', '5261', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(228, 'ECRAN', '5262', 'HP', '', 'EN BON ETAT', ''),
(229, 'UC', '6985', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(230, 'ECRAN', '6972', 'LENOVO', '', 'EN BON ETAT', ''),
(231, 'IMPRIMANTE', '1690', 'LEXMARK W850', 'remplacement  toner/photoconducteur (28/11/2022)', 'EN BON ETAT', ''),
(232, 'PHOTOCOPIEUR', '', 'XEROX B7035', 'remplacement  toner (08/03/2023)', 'EN BON ETAT', ''),
(233, 'TIREUSE', '7063', 'XEROX 6705 WIDE FORMAT', 'remplacement  toner (07/06/2023)', 'EN BON ETAT', ''),
(234, 'PC PORTABLE', '6507', 'HP', '', 'EN BON ETAT', 'CND84811KT'),
(235, 'IMPRIMANTE', '', 'KYOCERA ECOSYS P5021', 'remplacement  toner CYAN (12/01/2023) //remplacement  toner MAJENTA et NOIR(03/08/2023)', 'EN BON ETAT', ''),
(236, 'UC', '6986', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(237, 'ECRAN', '6974', 'LENOVO', '', 'EN BON ETAT', ''),
(238, 'UC', '6939', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(239, 'ECRAN', '6193', 'HP', '', 'EN BON ETAT', ''),
(240, 'TIREUSE', '1550', 'HP Designjet 500ps', '', 'EN BON ETAT', 'SG5CJB2007'),
(241, 'ONDULEUR', '1632', '', '', 'REFORME', ''),
(242, 'UC', '6983', 'LENOVO i7 16GO', '', 'EN BON ETAT', ''),
(243, 'ECRAN', '1546', 'HP', '', 'EN BON ETAT', ''),
(244, 'ECRAN', '6969', 'LENOVO', '', 'EN BON ETAT', ''),
(245, 'IMPRIMANTE', '', 'KYOCERA ECOSYS P5021', 'remplacement  toner (19/09/2022)', 'EN BON ETAT', ''),
(246, 'IMPRIMANTE', '1615', 'LEXMARK W850', 'remplacement  toner (31/01/2022)', 'EN BON ETAT', ''),
(247, 'UC', '1617', 'HP PRO', '', 'EN BON ETAT', ''),
(248, 'ECRAN', '5264', 'HP', '', 'EN BON ETAT', ''),
(249, 'UC', '1584', 'MATRIX', '', 'REFORME', ''),
(250, 'UC', '6956', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(251, 'ECRAN', '6239', 'HP', '', 'EN BON ETAT', ''),
(252, 'IMPRIMANTE', '7303', 'LEXMARK CS 331', 'remplacement Toner noir et jeux de couleur(29/08/2023)', 'EN BON ETAT', ''),
(253, 'PHOTOCOPIEUR', '5214', 'TOSHIBA E-STUDIO 4508A', '', 'EN BON ETAT', ''),
(254, 'UC', '718', 'HP PRO', '', 'EN BON ETAT', ''),
(255, 'ECRAN', '719', 'HP', '', 'EN BON ETAT', ''),
(256, 'UC', '702', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(257, 'ECRAN', '703', 'HP', '', 'EN BON ETAT', ''),
(258, 'IMPRIMANTE', '', 'LEXMARK CS 331', '', 'EN BON ETAT', ''),
(259, 'PC PORTABLE', '7283', 'MSI GF63 THIN i5', '', 'EN BON ETAT', 'k2211n0032725'),
(260, 'UC', '6955', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(261, 'ECRAN', '6209', 'HP', '', 'EN BON ETAT', ''),
(262, 'ECRAN', '6218', 'HP', '', 'EN BON ETAT', ''),
(263, 'UC', '6954', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(264, 'ECRAN', '6227', 'HP', '', 'EN BON ETAT', ''),
(265, 'UC', '2312', 'HP PRO', '', 'EN BON ETAT', ''),
(266, 'ECRAN', '2313', 'HP', '', 'EN BON ETAT', ''),
(267, 'UC', '2335', 'NBMI', '', 'REFORME', ''),
(268, 'ECRAN', '6208', 'HP', '', 'EN BON ETAT', ''),
(269, 'UC', '2265', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(270, 'ECRAN', '2266', 'HP', '', 'EN BON ETAT', ''),
(271, 'UC', '2678', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(272, 'ECRAN', '2679', 'HP', '', 'EN BON ETAT', ''),
(273, 'UC', '2666', 'NBMI', '', 'EN MARCHE', ''),
(274, 'IMPRIMANTE', '2305', 'LEXMARK W850', 'remplacement  toner (28/11/2022)', 'EN BON ETAT', ''),
(275, 'UC', '6941', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(276, 'ECRAN', '6219', 'HP', '', 'EN BON ETAT', ''),
(277, 'UC', '3418', 'HP PRO', '', 'EN BON ETAT', ''),
(278, 'ECRAN', '3419', 'HP', '', 'EN BON ETAT', ''),
(279, 'ECRAN', '1428', 'HP', '', 'EN BON ETAT', ''),
(280, 'UC', '1151', 'HP COMPAQ', '', 'REFORME', ''),
(281, 'UC', '3423', 'IBM', '', 'EN BON ETAT', ''),
(282, 'IMPRIMANTE MATRICIEL', '', 'EPSON', '', 'REFORME', ''),
(283, 'IMPRIMANTE MATRICIEL', '', 'EPSON LQ 2080', '', 'EN MARCHE', ''),
(284, 'IMPRIMANTE', '3432', 'RICOH AP610', '', 'EN MARCHE', ''),
(285, 'UC', '63', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(286, 'ECRAN', '64', 'HP', '', 'EN BON ETAT', ''),
(287, 'IMPRIMANTE', '849', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(288, 'UC', '5275', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(289, 'ECRAN', '5276', 'HP', '', 'EN BON ETAT', ''),
(290, 'PHOTOCOPIEUR', '', 'KYOCERA 5003i', 'remplacement  toner (19/04/2022)//(26/10/2022)//13/02/2023//(08/06/2023)//(29/09/2023)', 'EN BON ETAT', 'RFV0706680'),
(291, 'UC', '6945', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(292, 'ECRAN', '6207', 'HP', '', 'EN BON ETAT', ''),
(293, 'UC', '2393', 'HP PRO', '', 'EN BON ETAT', ''),
(294, 'ECRAN', '6245', 'HP', '', 'EN BON ETAT', ''),
(295, 'UC', '304', 'HP PRO', '', 'EN BON ETAT', ''),
(296, 'ECRAN', '303', 'HP', '', 'EN BON ETAT', ''),
(297, 'PC PORTABLE', '', 'HP', '', 'EN BON ETAT', 'CND80936SR'),
(298, 'UC', '1137', 'HP PRO', '', 'EN BON ETAT', ''),
(299, 'ECRAN', '6237', 'HP', '', 'EN BON ETAT', ''),
(300, 'IMPRIMANTE', '', 'KYOCERA ECOSYS P5021', 'remplacement  toner Noir (19/09/2022)', 'EN BON ETAT', ''),
(301, 'IMPRIMANTE', '1211', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(302, 'UC', '5273', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(303, 'ECRAN', '5280', 'HP', '', 'EN BON ETAT', ''),
(304, 'UC', '', 'HP PRO', '', 'EN BON ETAT', 'CZC6228QP9'),
(305, 'ECRAN', '6190', 'HP', '', 'EN BON ETAT', ''),
(306, 'UC', '2051', 'HP PRODESK 400', '', 'EN BON ETAT', 'TRF44914N7'),
(307, 'ECRAN', '2052', 'HP', '', 'EN BON ETAT', 'CNC61508QW'),
(308, 'UC', '2106', 'HP PRODESK 400', '', 'EN BON ETAT', 'TRF44914NN'),
(309, 'ECRAN', '2107', 'HP', '', 'EN BON ETAT', '3CQ50617LW'),
(310, 'PHOTOCOPIEUR', '5215', 'TOSHIBA E-STUDIO 4508A', '', 'EN BON ETAT', 'MCF634238'),
(311, 'UC', '6952', 'LENOVO i3 4GO', '', 'EN BON ETAT', 'PC1JJLQ9'),
(312, 'ECRAN', '6188', 'HP', '', 'EN BON ETAT', 'CNC734045H'),
(313, 'UC', '2150', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(314, 'ECRAN', '2151', 'HP', '', 'EN BON ETAT', ''),
(315, 'UC', '2241', 'HP PRO', '', 'EN BON ETAT', ''),
(316, 'ECRAN', '2242', 'HP', '', 'EN BON ETAT', ''),
(317, 'IMPRIMANTE', '2234', 'LEXMARK w850', '', 'EN BON ETAT', ''),
(318, 'IMPRIMANTE', '7298', 'LEXMARK CS 331', 'remplacement Toner noir et jeux de couleur(28/11/2023)', 'EN BON ETAT', '1500117014Z89'),
(319, 'UC', '4405', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(320, 'ECRAN', '4406', 'HP', '', 'EN BON ETAT', ''),
(321, 'PHOTOCOPIEUR', '', 'XEROX B7035', 'remplacement  toner (14/08/2023)', 'EN BON ETAT', ''),
(322, 'UC', '4469', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(323, 'ECRAN', '4470 rempl par 6206', 'HP', '', 'EN PANNE//remplacer par( 6206)', ''),
(324, 'UC', '4162', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(325, 'ECRAN', '4163', 'HP', '', 'EN BON ETAT', ''),
(326, 'PC PORTABLE', '1170', 'ASUS X550', '', 'EN BON ETAT', ''),
(327, 'UC', '6967', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(328, 'ECRAN', '6205', 'HP', '', 'EN BON ETAT', ''),
(329, 'IMPRIMANTE', '4056', 'HP LASERJET 1200', '', 'EN MARCHE', ''),
(330, 'UC', '5281', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(331, 'ECRAN', '5282', 'HP', '', 'EN BON ETAT', ''),
(332, 'IMPRIMANTE', '', 'KYOCERA ECOSYS P5021', '', 'EN BON ETAT', 'VDL9Z22280'),
(333, 'IMPRIMANTE MATRICIEL', '4254', 'TALY DASKOM 2610', '', 'EN MARCHE', ''),
(334, 'ECRAN', '6206', 'HP', '', 'EN BON ETAT', ''),
(335, 'ONDULEUR', '4255', 'INFOSEC', '', 'REFORME', ''),
(336, 'UC', '6929', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(337, 'ECRAN', '6204', 'HP', '', 'EN BON ETAT', ''),
(338, 'UC', '4082', 'HP PRO', '', 'EN BON ETAT', ''),
(339, 'ECRAN', '4083', 'HP', '', 'EN BON ETAT', ''),
(340, 'UC', '6943', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(341, 'ECRAN', '6214', 'HP', '', 'EN BON ETAT', ''),
(342, 'UC', '4480', 'NBMI', '', 'REFORME', ''),
(343, 'IMPRIMANTE', '594', 'LEXMARK W850', '', 'EN BON ETAT', ''),
(344, 'PHOTOCOPIEUR', '100', 'RICOH MP 2501sp', '', 'EN BON ETAT', ''),
(345, 'PHOTOCOPIEUR', '4091', 'TOSHIBA E-STUDIO 256', '', 'EN BON ETAT', ''),
(346, 'UC', '4257', 'DELL', '', 'EN BON ETAT', ''),
(347, 'ECRAN', '4055', 'HP', '', 'EN BON ETAT', ''),
(348, 'IMPRIMANTE MATRICIEL', '2764', 'EPSON LQ 2090', '', 'EN MARCHE', ''),
(349, 'UC', '312', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(350, 'ECRAN', '313', 'HP', '', 'EN BON ETAT', ''),
(351, 'UC', '351', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(352, 'ECRAN', '352', 'HP', '', 'EN BON ETAT', ''),
(353, 'PC PORTABLE', '5092', 'ASUS X550', '', 'EN BON ETAT', 'F2N0CV33877608A'),
(354, 'IMPRIMANTE', '', 'LEXMARK CS 331', 'remplacement  toner noir et jeux de couleur (14/06/2023)', 'EN BON ETAT', ''),
(355, 'PHOTOCOPIEUR', '', 'KYOCERA 5003i', 'remplacement  toner (16/09/2022)', 'EN BON ETAT', ''),
(356, 'UC', '', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(357, 'ECRAN', '', 'HP', '', 'EN BON ETAT', ''),
(358, 'UC', '6963', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(359, 'ECRAN', '6212', 'HP', '', 'EN BON ETAT', ''),
(360, 'IMPRIMANTE', '4004', 'LEXMARK MS 310', 'remplacement  toner (02/03/2023)', 'EN BON ETAT', ''),
(361, 'UC', '5150', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(362, 'ECRAN', '4000', 'HP', '', 'EN BON ETAT', ''),
(363, 'PHOTOCOPIEUR', '', 'XEROX B7035', 'remplacement Tombour (garantie) (15/08/2023)', 'EN BON ETAT', '3944278701'),
(364, 'UC', '6959', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(365, 'ECRAN', '6199', 'HP', '', 'EN BON ETAT', ''),
(366, 'SCANER', '4009', 'EPSON GT 1500', '', 'EN BON ETAT', ''),
(367, 'UC', '1876', 'NBMI', '', 'REFORME', ''),
(368, 'ECRAN', '6220', 'HP', '', 'EN BON ETAT', ''),
(369, 'PHOTOCOPIEUR', '', 'KYOCERA 5003i', 'remplacement  toner (08/06/02023)', 'EN BON ETAT', ''),
(370, 'UC', '669', 'HP PRO', '', 'EN BON ETAT', ''),
(371, 'ECRAN', '670', 'HP', '', 'EN BON ETAT', ''),
(372, 'UC', '630', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(373, 'ECRAN', '631', 'HP', '', 'EN BON ETAT', ''),
(374, 'PC PORTABLE', '6976', 'THINK PAD', '', 'EN BON ETAT', ''),
(375, 'UC', '6958', 'LENOVO i3 4GO', '', 'EN BON ETAT', ''),
(376, 'ECRAN', '6243', 'HP', '', 'EN BON ETAT', ''),
(377, 'UC', '5285', 'HP PRODESK 400', '', 'EN BON ETAT', ''),
(378, 'ECRAN', '5286', 'HP', '', 'EN BON ETAT', ''),
(379, 'PHOTOCOPIEUR', '369', 'TOSHIBA E-STUDIO 456se', '', 'EN BON ETAT', ''),
(380, 'TIREUSE', '7062', 'XEROX 6705 WIDE FORMAT', 'remplacement  toner (06/03/2023)', 'EN BON ETAT', ''),
(381, 'SCANER', '', 'CANON', '', 'EN BON ETAT', 'KJKY80273'),
(711, 'tsttt', '4576346', 'sdgg', '', 'EN PANNE', 'dggsdg'),
(712, 'tsttt', '6549646', 'gsdg', '', 'EN PANNE', 'dgsd');

-- --------------------------------------------------------

--
-- Table structure for table `type_direction`
--

CREATE TABLE `type_direction` (
  `id_dir` int(11) NOT NULL,
  `core_dir` varchar(255) NOT NULL,
  `libelle_dir` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type_direction`
--

INSERT INTO `type_direction` (`id_dir`, `core_dir`, `libelle_dir`) VALUES
(22, 'ARCHIVE', 'ARCHIVE'),
(23, 'AUDIT INTERNE', 'AUDIT INTERNE'),
(24, 'BOC', 'BOC'),
(25, 'CIM', 'CIM'),
(26, 'COMMERCIALE', 'COMMERCIALE'),
(27, 'COMPTABILITE', 'COMPTABILITE'),
(28, 'D.C.ADMIN', 'D.C.ADMIN'),
(29, 'DBE', 'DBE'),
(30, 'DCA', 'DCA'),
(31, 'DCG', 'DCG'),
(32, 'DEP', 'DEP'),
(33, 'DG', 'DG'),
(34, 'DGA', 'DGA'),
(35, 'DIRECTION', 'DIRECTION'),
(36, 'DOF', 'DOF'),
(37, 'DOI', 'DOI'),
(38, 'DRH', 'DRH'),
(39, 'DRM', 'DRM'),
(40, 'DRNZ', 'DRNZ'),
(41, 'DT1', 'DT1'),
(42, 'DT2', 'DT2'),
(43, 'FINANCE', 'FINANCE'),
(44, 'GESTION', 'GESTION'),
(45, 'GOUVERNANCE', 'GOUVERNANCE'),
(46, 'Guicet DOF', 'Guicet DOF'),
(47, 'INSPECTION', 'INSPECTION'),
(48, 'JURIDIQUE', 'JURIDIQUE'),
(49, 'PDG', 'PDG');

-- --------------------------------------------------------

--
-- Table structure for table `type_mat`
--

CREATE TABLE `type_mat` (
  `id_mat` int(11) NOT NULL,
  `code_mat` varchar(255) NOT NULL,
  `libelle_mat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type_mat`
--

INSERT INTO `type_mat` (`id_mat`, `code_mat`, `libelle_mat`) VALUES
(22, '111', 'IMPRIMANTE'),
(24, '112', 'ECRAN'),
(25, '113', 'SCANER'),
(26, '114', 'PHOTOCOPIEUR'),
(27, '115', 'UC'),
(28, '116', 'IMP MATRICIELLE'),
(29, '117', 'TIREUSE'),
(30, '118', 'ONDULEUR'),
(31, '119', 'IMPRIMANTE MATRICIEL'),
(32, '120', 'Pc'),
(33, '121', 'Lecteur code-barres'),
(35, '564', 'tsttt');

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `ncin` int(8) NOT NULL,
  `nom` varchar(10) NOT NULL,
  `prenom` varchar(10) NOT NULL,
  `motdepasse` varchar(20) NOT NULL,
  `tel` int(8) DEFAULT NULL,
  `matricule` varchar(50) DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`ncin`, `nom`, `prenom`, `motdepasse`, `tel`, `matricule`, `type`, `date_creation`) VALUES
(1, '', 'ARCHIVE', '1', NULL, '1', 'Agent', '2026-01-29 17:18:53'),
(2, '', 'ARCHIVE', '2', NULL, '2', 'Agent', '2026-01-29 17:18:53'),
(3, '', 'BOC', '3', NULL, '3', 'Agent', '2026-01-29 17:18:53'),
(4, '', 'OUMEMA', '4', NULL, '4', 'Agent', '2026-01-29 17:18:53'),
(5, '', 'Utilisateu', '5', NULL, '5', 'Agent', '2026-01-29 17:18:53'),
(6, '', 'VIDE', '6', NULL, '6', 'Agent', '2026-01-29 17:18:53'),
(7, '', 'VIDE', '7', NULL, '7', 'Agent', '2026-01-29 17:18:53'),
(8, '', 'VIDE', '8', NULL, '8', 'Agent', '2026-01-29 17:18:53'),
(9, '', 'VIDE', '9', NULL, '9', 'Agent', '2026-01-29 17:18:53'),
(10, '', 'VIDE', '10', NULL, '10', 'Agent', '2026-01-29 17:18:53'),
(11, '', 'VIDE', '11', NULL, '11', 'Agent', '2026-01-29 17:18:53'),
(12, '', 'VIDE', '12', NULL, '12', 'Agent', '2026-01-29 17:18:53'),
(13, '', 'VIDE', '13', NULL, '13', 'Agent', '2026-01-29 17:18:53'),
(14, 'ABAZID', 'LAMJED', '14', NULL, '14', 'Agent', '2026-01-29 17:18:53'),
(15, 'ALI', 'HAJJAJI', '1205', NULL, '15', 'technicien', '2026-01-29 17:18:53'),
(16, 'ALI ARFAOU', 'MED', '16', NULL, '16', 'Agent', '2026-01-29 17:18:53'),
(17, 'ALOUI', 'DORRA', '17', NULL, '17', 'Agent', '2026-01-29 17:18:53'),
(18, 'AMDOUNI', 'FATMA', '18', NULL, '18', 'Agent', '2026-01-29 17:18:53'),
(19, 'ANTER', 'MED', '19', NULL, '19', 'Agent', '2026-01-29 17:18:53'),
(20, 'AOUINA', 'CYRINE', '20', NULL, '20', 'Agent', '2026-01-29 17:18:53'),
(21, 'AOUINI', 'MOHAMED', '21', NULL, '21', 'Agent', '2026-01-29 17:18:53'),
(22, 'ARFAOUI', 'ABDELKARIM', '22', NULL, '22', 'Agent', '2026-01-29 17:18:53'),
(23, 'AYADI', 'FATHI', '23', NULL, '23', 'Agent', '2026-01-29 17:18:53'),
(24, 'AYARI', 'HBIB', '24', NULL, '24', 'Agent', '2026-01-29 17:18:53'),
(25, 'AYARI', 'MARIEM', '25', NULL, '25', 'Agent', '2026-01-29 17:18:53'),
(26, 'BAGHDEDI', 'WAJDI', '26', NULL, '26', 'Agent', '2026-01-29 17:18:53'),
(27, 'BE HSINE', 'HEDIA', '27', NULL, '27', 'Agent', '2026-01-29 17:18:53'),
(28, 'BEJI', 'HAYET', '28', NULL, '28', 'Agent', '2026-01-29 17:18:53'),
(29, 'BEJI', 'HAYET', '29', NULL, '29', 'Agent', '2026-01-29 17:18:53'),
(30, 'BEL KADHI', 'ANIS', '30', NULL, '30', 'Agent', '2026-01-29 17:18:53'),
(31, 'BELAAZI', 'MAHMOUD', '31', NULL, '31', 'Agent', '2026-01-29 17:18:53'),
(32, 'BELAKHDHER', 'HICHEM', '32', NULL, '32', 'Agent', '2026-01-29 17:18:53'),
(33, 'BELGHITH', 'JALEL', '33', NULL, '33', 'Agent', '2026-01-29 17:18:53'),
(34, 'BELHADJ', 'HICHEM', '34', NULL, '34', 'Agent', '2026-01-29 17:18:53'),
(35, 'BELHAJ', 'HICHEM', '35', NULL, '35', 'Agent', '2026-01-29 17:18:53'),
(36, 'BELLILI', 'RABEB', '36', NULL, '36', 'Agent', '2026-01-29 17:18:53'),
(37, 'BEN ABDELK', 'LATIFA', '37', NULL, '37', 'Agent', '2026-01-29 17:18:53'),
(38, 'BEN AMMAR', 'HAITHEM', '38', NULL, '38', 'Agent', '2026-01-29 17:18:53'),
(39, 'BEN AMMAR', 'HAITHEM', '39', NULL, '39', 'Agent', '2026-01-29 17:18:53'),
(40, 'BEN BELGAC', 'ASMA', '40', NULL, '40', 'Agent', '2026-01-29 17:18:53'),
(41, 'BEN FADHEL', 'EMNA', '41', NULL, '41', 'Agent', '2026-01-29 17:18:53'),
(42, 'BEN HNIA', 'NOUR', '42', NULL, '42', 'Agent', '2026-01-29 17:18:53'),
(43, 'BEN OMAR', 'HICHEM', '43', NULL, '43', 'Agent', '2026-01-29 17:18:53'),
(44, 'BEN SLAMA', 'RIHAB', '44', NULL, '44', 'Agent', '2026-01-29 17:18:53'),
(45, 'BEN SMAMA', 'IMEN', '45', NULL, '45', 'Agent', '2026-01-29 17:18:53'),
(46, 'BJAOUI', 'SANA', '46', NULL, '46', 'Agent', '2026-01-29 17:18:53'),
(47, 'BOHAHA', 'MOHAMED', '47', NULL, '47', 'Agent', '2026-01-29 17:18:53'),
(48, 'BOU DERBEL', 'OLFA', '48', NULL, '48', 'Agent', '2026-01-29 17:18:53'),
(49, 'BOUCHEAA', 'ZOHRA', '49', NULL, '49', 'Agent', '2026-01-29 17:18:53'),
(50, 'BOUCHEAA', 'ZOHRA', '50', NULL, '50', 'Agent', '2026-01-29 17:18:53'),
(51, 'BOUGDAR', 'MOUNA', '51', NULL, '51', 'Agent', '2026-01-29 17:18:53'),
(52, 'BOUZEYDA', 'WAJDI', '52', NULL, '52', 'Agent', '2026-01-29 17:18:53'),
(53, 'CHACHIA', 'RIDHA', '53', NULL, '53', 'Agent', '2026-01-29 17:18:53'),
(54, 'CHALLOUF', 'SOUHA', '54', NULL, '54', 'Agent', '2026-01-29 17:18:53'),
(55, 'CHANNOUFI', 'KARIM', '55', NULL, '55', 'Agent', '2026-01-29 17:18:53'),
(56, 'CHAOUATI', 'NOOMEN', '56', NULL, '56', 'Agent', '2026-01-29 17:18:53'),
(57, 'CHARNI', 'RABAA', '57', NULL, '57', 'Agent', '2026-01-29 17:18:53'),
(58, 'CHOKRI', 'MEHER', '58', NULL, '58', 'Agent', '2026-01-29 17:18:53'),
(59, 'DAGSNI', 'JAMEL', '59', NULL, '59', 'Agent', '2026-01-29 17:18:53'),
(60, 'DE TIRRAGE', 'SALLE', '60', NULL, '60', 'Agent', '2026-01-29 17:18:53'),
(61, 'DHIB', 'SOUROUR', '61', NULL, '61', 'Agent', '2026-01-29 17:18:53'),
(62, 'DOF', 'Guicet', '62', NULL, '62', 'Agent', '2026-01-29 17:18:53'),
(63, 'DOI', 'MAGAZIN', '63', NULL, '63', 'Agent', '2026-01-29 17:18:53'),
(64, 'DRIDI', 'HEND', '64', NULL, '64', 'Agent', '2026-01-29 17:18:53'),
(65, 'DRIDI', 'NAJIBA', '65', NULL, '65', 'Agent', '2026-01-29 17:18:53'),
(66, 'EL ECH', 'BOUTHEINA', '66', NULL, '66', 'Agent', '2026-01-29 17:18:53'),
(67, 'ELTAIEF', 'HELMI', '67', NULL, '67', 'Agent', '2026-01-29 17:18:53'),
(68, 'EYET LACHK', 'HAIKEL', '68', NULL, '68', 'Agent', '2026-01-29 17:18:53'),
(69, 'EZZINE', 'ALI', '69', NULL, '69', 'Agent', '2026-01-29 17:18:53'),
(70, 'FARHAT', 'MAROUA', '70', NULL, '70', 'Agent', '2026-01-29 17:18:53'),
(71, 'FATH ALLAH', 'HADHEMI', '71', NULL, '71', 'Agent', '2026-01-29 17:18:53'),
(72, 'FERCHICHI', 'AHLEM', '72', NULL, '72', 'Agent', '2026-01-29 17:18:53'),
(73, 'FERCHICHI', 'NIZAR', '73', NULL, '73', 'Agent', '2026-01-29 17:18:53'),
(74, 'FERJENI', 'HOUSSEM', '74', NULL, '74', 'Agent', '2026-01-29 17:18:53'),
(75, 'FEZZI', 'FATMA', '75', NULL, '75', 'Agent', '2026-01-29 17:18:53'),
(76, 'FILI', 'NABILE', '76', NULL, '76', 'Agent', '2026-01-29 17:18:53'),
(77, 'FINANCE', 'GUICHET', '77', NULL, '77', 'Agent', '2026-01-29 17:18:53'),
(78, 'FOURATI', 'LEILA', '78', NULL, '78', 'Agent', '2026-01-29 17:18:53'),
(79, 'GESTION', 'GUICHET', '79', NULL, '79', 'Agent', '2026-01-29 17:18:53'),
(80, 'GHANMI', 'LEILA', '80', NULL, '80', 'Agent', '2026-01-29 17:18:53'),
(81, 'GHORBEL', 'OUSSEMA', '81', NULL, '81', 'Agent', '2026-01-29 17:18:53'),
(82, 'GRAMI', 'ABDERAHMEN', '82', NULL, '82', 'Agent', '2026-01-29 17:18:53'),
(83, 'HADDED', 'INES', '83', NULL, '83', 'Agent', '2026-01-29 17:18:53'),
(84, 'HAJJI', 'MONAEM', '84', NULL, '84', 'Agent', '2026-01-29 17:18:53'),
(85, 'HAMMAMI', 'RABEB', '85', NULL, '85', 'Agent', '2026-01-29 17:18:53'),
(86, 'HAMZA', 'RIM', '86', NULL, '86', 'Agent', '2026-01-29 17:18:53'),
(87, 'HAMZA', 'RIM', '87', NULL, '87', 'Agent', '2026-01-29 17:18:53'),
(88, 'HANNACHI', 'SIHEM', '88', NULL, '88', 'Agent', '2026-01-29 17:18:53'),
(89, 'HAYOUNI SN', 'HEDIA', '89', NULL, '89', 'Agent', '2026-01-29 17:18:53'),
(90, 'HCHEICHI', 'MOURAD', '90', NULL, '90', 'Agent', '2026-01-29 17:18:53'),
(91, 'HKIMI', 'LAMIA', '91', NULL, '91', 'Agent', '2026-01-29 17:18:53'),
(92, 'INDOLSI', 'ADEL', '92', NULL, '92', 'Agent', '2026-01-29 17:18:53'),
(93, 'JEBRI', 'SOUHED', '93', NULL, '93', 'Agent', '2026-01-29 17:18:54'),
(94, 'JEMAI', 'SAMEH', '94', NULL, '94', 'Agent', '2026-01-29 17:18:54'),
(95, 'JILENI MIS', 'MED', '95', NULL, '95', 'Agent', '2026-01-29 17:18:54'),
(96, 'JLASSI', 'HAYET', '96', NULL, '96', 'Agent', '2026-01-29 17:18:54'),
(97, 'JLASSI', 'HAYET', '97', NULL, '97', 'Agent', '2026-01-29 17:18:54'),
(98, 'JOUABLIA', 'KHALED', '98', NULL, '98', 'Agent', '2026-01-29 17:18:54'),
(99, 'KAABI', 'YOSRA', '99', NULL, '99', 'Agent', '2026-01-29 17:18:54'),
(100, 'KACEM', 'ABDELKADER', '100', NULL, '100', 'Agent', '2026-01-29 17:18:54'),
(101, 'KADRI', 'JAMILA', '101', NULL, '101', 'Agent', '2026-01-29 17:18:54'),
(102, 'KAMMOUN', 'FAHMI', '102', NULL, '102', 'Agent', '2026-01-29 17:18:54'),
(103, 'KARIME TOU', 'ABDEL', '103', NULL, '103', 'Agent', '2026-01-29 17:18:54'),
(104, 'KAROUI', 'SABEH', '104', NULL, '104', 'Agent', '2026-01-29 17:18:54'),
(105, 'KHARRAT', 'SAMEH', '105', NULL, '105', 'Agent', '2026-01-29 17:18:54'),
(106, 'KHEDHR', 'HAJER', '106', NULL, '106', 'Agent', '2026-01-29 17:18:54'),
(107, 'KHIARI', 'ZOHRA', '107', NULL, '107', 'Agent', '2026-01-29 17:18:54'),
(108, 'KHMILI', 'NACER', '108', NULL, '108', 'Agent', '2026-01-29 17:18:54'),
(109, 'KHMIRI', 'MOEZ', '109', NULL, '109', 'Agent', '2026-01-29 17:18:54'),
(110, 'KOCHBATI', 'SAMIA', '110', NULL, '110', 'Agent', '2026-01-29 17:18:54'),
(111, 'KRICHEN', 'YASMINE', '111', NULL, '111', 'Agent', '2026-01-29 17:18:54'),
(112, 'KSOURI', 'AYMEN', '112', NULL, '112', 'Agent', '2026-01-29 17:18:54'),
(113, 'LAMLOUM', 'MOURAD', '113', NULL, '113', 'Agent', '2026-01-29 17:18:54'),
(114, 'LASSIDI', 'RIM', '114', NULL, '114', 'Agent', '2026-01-29 17:18:54'),
(115, 'LTAIEF', 'ACHREF', '115', NULL, '115', 'Agent', '2026-01-29 17:18:54'),
(116, 'MAALEJ', 'MARIEM', '116', NULL, '116', 'Agent', '2026-01-29 17:18:54'),
(117, 'MADDEH', 'NEILA', '117', NULL, '117', 'Agent', '2026-01-29 17:18:54'),
(118, 'MAHJOUB', 'FERES', '118', NULL, '118', 'Agent', '2026-01-29 17:18:54'),
(119, 'MANNAI', 'SABRINE', '119', NULL, '119', 'Agent', '2026-01-29 17:18:54'),
(120, 'MARZOUK', 'MOHAMED', '120', NULL, '120', 'Agent', '2026-01-29 17:18:54'),
(121, 'MECHICHI', 'ABDESSALEM', '121', NULL, '121', 'Agent', '2026-01-29 17:18:54'),
(122, 'MEDAH', 'NEILA', '122', NULL, '122', 'Agent', '2026-01-29 17:18:54'),
(123, 'MEHOUECHI', 'MONAEM', '123', NULL, '123', 'Agent', '2026-01-29 17:18:54'),
(124, 'MEKNI', 'RIDHA', '124', NULL, '124', 'Agent', '2026-01-29 17:18:54'),
(125, 'MELKI', 'CHAKIB', '125', NULL, '125', 'Agent', '2026-01-29 17:18:54'),
(126, 'MENZLI', 'AKILA', '126', NULL, '126', 'Agent', '2026-01-29 17:18:54'),
(127, 'MENZLI', 'KHALED', '127', NULL, '127', 'Agent', '2026-01-29 17:18:54'),
(128, 'MESKHI', 'KAOUTHER', '128', NULL, '128', 'Agent', '2026-01-29 17:18:54'),
(129, 'MESKHI', 'KAWTHER', '129', NULL, '129', 'Agent', '2026-01-29 17:18:54'),
(130, 'MIMOUNA', 'RANIA', '130', NULL, '130', 'Agent', '2026-01-29 17:18:54'),
(131, 'MISSAOUI', 'ADEL', '131', NULL, '131', 'Agent', '2026-01-29 17:18:54'),
(132, 'MOURALI', 'ASMA', '132', NULL, '132', 'Agent', '2026-01-29 17:18:54'),
(133, 'MZOUGHI', 'AMIRA', '133', NULL, '133', 'Agent', '2026-01-29 17:18:54'),
(134, 'NAJJAR', 'HAJER', '134', NULL, '134', 'Agent', '2026-01-29 17:18:54'),
(135, 'NASRA', 'GHAZI', '135', NULL, '135', 'Agent', '2026-01-29 17:18:54'),
(136, 'NOOMEN', 'MOUNIR', '136', NULL, '136', 'Agent', '2026-01-29 17:18:54'),
(137, 'OMRI', 'ZIED', '137', NULL, '137', 'Agent', '2026-01-29 17:18:54'),
(138, 'OTHMENI', 'ARBI', '138', NULL, '138', 'Agent', '2026-01-29 17:18:54'),
(139, 'RADAOUI', 'RIDHA', '139', NULL, '139', 'Agent', '2026-01-29 17:18:54'),
(140, 'REMADI', 'HOUSSEM', '140', NULL, '140', 'Agent', '2026-01-29 17:18:54'),
(141, 'REZGUI', 'LAMIA', '141', NULL, '141', 'Agent', '2026-01-29 17:18:54'),
(142, 'SAIIDI', 'YOUSSEF', '142', NULL, '142', 'Agent', '2026-01-29 17:18:54'),
(143, 'SASSI', 'NAJOUA', '143', NULL, '143', 'Agent', '2026-01-29 17:18:54'),
(144, 'SLAMA', 'INSAF', '144', NULL, '144', 'Agent', '2026-01-29 17:18:54'),
(145, 'SLITI', 'CHAIMA', '145', NULL, '145', 'Agent', '2026-01-29 17:18:54'),
(146, 'SLITI', 'IMEN', '146', NULL, '146', 'Agent', '2026-01-29 17:18:54'),
(147, 'SOUISSI', 'HEDI', '147', NULL, '147', 'Agent', '2026-01-29 17:18:54'),
(148, 'SOUSSI', 'MOUNIR', '148', NULL, '148', 'Agent', '2026-01-29 17:18:54'),
(149, 'TLILI', 'HATEM', '149', NULL, '149', 'Agent', '2026-01-29 17:18:54'),
(150, 'TOUIL', 'SOUHAILA', '150', NULL, '150', 'Agent', '2026-01-29 17:18:54'),
(151, 'TRABELSI', 'IMEN', '151', NULL, '151', 'Agent', '2026-01-29 17:18:54'),
(152, 'TRABELSI', 'MARIEM', '152', NULL, '152', 'Agent', '2026-01-29 17:18:54'),
(153, 'TRIKI', 'AHMED', '153', NULL, '153', 'Agent', '2026-01-29 17:18:54'),
(154, 'YAAKOUBI', 'ALI', '154', NULL, '154', 'Agent', '2026-01-29 17:18:54'),
(155, 'ZAKHAMA', 'FATEN', '155', NULL, '155', 'Agent', '2026-01-29 17:18:54'),
(156, 'ZEIRI', 'KHLIFA', '156', NULL, '156', 'Agent', '2026-01-29 17:18:54'),
(7154, 'noussair', 'huimli', '7154', 0, '7154', 'agent', '2026-01-29 17:20:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `affectation`
--
ALTER TABLE `affectation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `affectation_ibfk_1` (`id_agent`),
  ADD KEY `fk_affectation_materiel` (`id_materiel`);

--
-- Indexes for table `demandemaintenance`
--
ALTER TABLE `demandemaintenance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `direction`
--
ALTER TABLE `direction`
  ADD PRIMARY KEY (`id_direction`),
  ADD UNIQUE KEY `libelle_direction` (`libelle_direction`);

--
-- Indexes for table `materiel`
--
ALTER TABLE `materiel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `type_direction`
--
ALTER TABLE `type_direction`
  ADD PRIMARY KEY (`id_dir`);

--
-- Indexes for table `type_mat`
--
ALTER TABLE `type_mat`
  ADD PRIMARY KEY (`id_mat`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`ncin`),
  ADD UNIQUE KEY `ncin` (`ncin`),
  ADD UNIQUE KEY `matricule` (`matricule`),
  ADD UNIQUE KEY `matricule_2` (`matricule`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `affectation`
--
ALTER TABLE `affectation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=354;

--
-- AUTO_INCREMENT for table `demandemaintenance`
--
ALTER TABLE `demandemaintenance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT for table `direction`
--
ALTER TABLE `direction`
  MODIFY `id_direction` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `materiel`
--
ALTER TABLE `materiel`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=713;

--
-- AUTO_INCREMENT for table `type_direction`
--
ALTER TABLE `type_direction`
  MODIFY `id_dir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `type_mat`
--
ALTER TABLE `type_mat`
  MODIFY `id_mat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `affectation`
--
ALTER TABLE `affectation`
  ADD CONSTRAINT `affectation_ibfk_1` FOREIGN KEY (`id_agent`) REFERENCES `utilisateur` (`matricule`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
