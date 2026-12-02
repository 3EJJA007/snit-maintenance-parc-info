-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 06:16 PM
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
(316, '850', '1339', '2026-01-09 11:22:00', 'dgsg', '777', '1'),
(323, '788', '13434', '2026-01-22:00', '', '44', '2'),
(324, '791', '5087', '2026-01-14:00', '', '444', '4'),
(326, '7154', '7284', '2026-01-14:00', 'enjoy...', '123', '1'),
(327, '788', '1340', '2026-01-14:00', 'test', '123', '4'),
(328, '7154', '1416', '2026-01-14:00', '4444444444', '444', '2'),
(329, '800', '1340', '2026-01-14:00', 'pppppppppppbbb', '444', '5'),
(330, '804', '4009', '2026-01-14:00', 'chevckkkkkkkkkkkkkkkkkkk', '999', '2'),
(331, '799', '1356', '2026-01-14:00', '', '444', '1'),
(332, '1107', '1416', '2026-01-06:00', '1', '444', '4'),
(333, '789', '1340', '2026-01-22:00', '', '111', '2'),
(335, '789', '5087', '2026-01-29:00', '', '444', '9'),
(336, '12211', '5212', '1970-01-08T01:00', 'oooooooo', '111', '1'),
(337, '1055', '5284', '1970-01-01T01:00', '', '887', '1'),
(338, '830', '5212', '1970-01-01T01:00', 'gfd', '144', '19'),
(339, '456646', '654854', '1970-01-01T01:00', 'hfdfd444', '5457', '20'),
(341, '7154', '333', '2026-01-18:00', '', '446', '8'),
(343, '801', '1845', '2026-01-22:00', '', '544', '9'),
(344, '801', '8080', '2026-01-22:00', '', '457', '8'),
(345, '741254', '1845', '2026-01-27:00', 'test', '7455', '21'),
(346, '1179', '7190', '12026-02-07:00', 'cc', '124', '8'),
(350, '7154', '4004', '2026-01-29:00', '', '5445', '25'),
(352, '7154', '6549646', '2026-01-22:00', '', '455', '26');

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
(158, 7154, '333', 'oui', 'oooooooooooo', 'non', '2026-01-26 20:52:56', 'non traitée', NULL, NULL);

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
(788, 'KAABI', 'ADEL', '788', NULL, '788', 'Agent', '2026-01-25 11:57:21'),
(789, 'CHAABANI', 'TAREK', '789', NULL, '789', 'Agent', '2026-01-25 11:57:21'),
(790, 'OUENNEL', 'ABDELKRIM', '790', NULL, '790', 'Agent', '2026-01-25 11:57:21'),
(791, 'LAHMAR', 'MOHAMED CH', '791', NULL, '791', 'Agent', '2026-01-25 11:57:21'),
(792, 'AKREMI', 'REBAH', '792', NULL, '792', 'Agent', '2026-01-25 11:57:21'),
(793, 'CHOUG', 'TAMEM', '793', NULL, '793', 'Agent', '2026-01-25 11:57:21'),
(795, 'SFAR', 'HABIB', '795', NULL, '795', 'Agent', '2026-01-25 11:57:21'),
(796, 'BEN MILED', 'MED ZINE E', '796', NULL, '796', 'Agent', '2026-01-25 11:57:21'),
(797, 'BEN KHELIF', 'KHELIFA', '797', NULL, '797', 'Agent', '2026-01-25 11:57:21'),
(799, 'TRABELSI', 'FAOUZIA', '799', NULL, '799', 'Agent', '2026-01-25 11:57:21'),
(800, 'BEN HASSIN', 'MED TARAK', '800', NULL, '800', 'Agent', '2026-01-25 11:57:21'),
(801, 'SHILI', 'ADEL', '801', NULL, '801', 'Agent', '2026-01-25 11:57:21'),
(802, 'B BOUBAKER', 'SALEM', '802', NULL, '802', 'Agent', '2026-01-25 11:57:21'),
(803, 'TAKTAK', 'RIDHA', '803', NULL, '803', 'Agent', '2026-01-25 11:57:21'),
(804, 'HMISSI', 'TAHER', '804', NULL, '804', 'Agent', '2026-01-25 11:57:21'),
(805, 'BEN SLAMA', 'MOKHTAR', '805', NULL, '805', 'Agent', '2026-01-25 11:57:21'),
(806, 'GHORBAL', 'NOUREDDINE', '806', NULL, '806', 'Agent', '2026-01-25 11:57:21'),
(807, 'CHAABANI', 'KAMEL', '807', NULL, '807', 'Agent', '2026-01-25 11:57:21'),
(808, 'NASRI', 'MOHAMED TA', '808', NULL, '808', 'Agent', '2026-01-25 11:57:21'),
(809, 'GHEDIRA', 'NABIL', '809', NULL, '809', 'Agent', '2026-01-25 11:57:21'),
(810, 'CHERIF', 'KHEMAIS', '810', NULL, '810', 'Agent', '2026-01-25 11:57:21'),
(811, 'LIDERSA', 'ADEL', '811', NULL, '811', 'Agent', '2026-01-25 11:57:21'),
(812, 'BEN MOUSSA', 'JOUDA', '812', NULL, '812', 'Agent', '2026-01-25 11:57:21'),
(813, 'BEN DJEMIA', 'NEILA', '813', NULL, '813', 'Agent', '2026-01-25 11:57:21'),
(814, 'ELGHOUL', 'SAMIRA', '814', NULL, '814', 'Agent', '2026-01-25 11:57:21'),
(815, 'AYACHI', 'NAJOUA', '815', NULL, '815', 'Agent', '2026-01-25 11:57:21'),
(816, 'KARRAY', 'MAHBOUBA', '816', NULL, '816', 'Agent', '2026-01-25 11:57:21'),
(818, 'HASNI    K', 'SIHEM', '818', NULL, '818', 'Agent', '2026-01-25 11:57:21'),
(819, 'KASBAOUI', 'FAOUZIA', '819', NULL, '819', 'Agent', '2026-01-25 11:57:21'),
(820, 'BADREDDINE', 'MONDHER', '820', NULL, '820', 'Agent', '2026-01-25 11:57:21'),
(821, 'BEY', 'ABDERRAHMA', '821', NULL, '821', 'Agent', '2026-01-25 11:57:21'),
(822, 'BEL-KHAOUA', 'MOUNIR', '822', NULL, '822', 'Agent', '2026-01-25 11:57:21'),
(823, 'LABIDI', 'MOHAMED SA', '823', NULL, '823', 'Agent', '2026-01-25 11:57:21'),
(824, 'MAAROUF', 'MUSTAPHA', '824', NULL, '824', 'Agent', '2026-01-25 11:57:21'),
(825, 'HAMDI', 'MONDHER', '825', NULL, '825', 'Agent', '2026-01-25 11:57:21'),
(827, 'GHOMRASNI', 'MUSTAPHA', '827', NULL, '827', 'Agent', '2026-01-25 11:57:21'),
(828, 'BADRI', 'LASSAAD', '828', NULL, '828', 'Agent', '2026-01-25 11:57:21'),
(829, 'AOUINI', 'FERIDA', '829', NULL, '829', 'Agent', '2026-01-25 11:57:21'),
(830, 'KAROUI', 'SABAH', '830', NULL, '830', 'Agent', '2026-01-25 11:57:21'),
(831, 'KHIARI', 'ZOHRA', '831', NULL, '831', 'Agent', '2026-01-25 11:57:21'),
(832, 'KAI', 'LEILA', '832', NULL, '832', 'Agent', '2026-01-25 11:57:21'),
(833, 'BEN SMIDA', 'LEILA', '833', NULL, '833', 'Agent', '2026-01-25 11:57:21'),
(834, 'BEN SALEM', 'ANISSA', '834', NULL, '834', 'Agent', '2026-01-25 11:57:21'),
(835, 'CHIHI', 'AMEL', '835', NULL, '835', 'Agent', '2026-01-25 11:57:21'),
(836, 'FATNACI', 'TAJOURI', '836', NULL, '836', 'Agent', '2026-01-25 11:57:21'),
(837, 'CHERIF', 'MEKKI', '837', NULL, '837', 'Agent', '2026-01-25 11:57:21'),
(838, 'MABROUK', 'ABDELKERIM', '838', NULL, '838', 'Agent', '2026-01-25 11:57:21'),
(839, 'AL AOUADI', 'JALEL', '839', NULL, '839', 'Agent', '2026-01-25 11:57:21'),
(840, 'LOURAJINI', 'RADHIA', '840', NULL, '840', 'Agent', '2026-01-25 11:57:21'),
(841, 'JEMAI', 'TAOUFIK', '841', NULL, '841', 'Agent', '2026-01-25 11:57:21'),
(842, 'KARAMOSLI', 'MONCEF', '842', NULL, '842', 'Agent', '2026-01-25 11:57:21'),
(843, 'HAMZA', 'SOUAD', '843', NULL, '843', 'Agent', '2026-01-25 11:57:21'),
(844, 'KHELIFA', 'MOHAMED', '844', NULL, '844', 'Agent', '2026-01-25 11:57:21'),
(845, 'TARCHELLA', 'MOHAMED', '845', NULL, '845', 'Agent', '2026-01-25 11:57:21'),
(846, 'KHEDHIRI', 'HOUCEME', '846', NULL, '846', 'Agent', '2026-01-25 11:57:21'),
(847, 'CHAHERLY', 'NEILA', '847', NULL, '847', 'Agent', '2026-01-25 11:57:21'),
(848, 'FEKI', 'MOHAMED', '848', NULL, '848', 'Agent', '2026-01-25 11:57:21'),
(849, 'ZOUAOUI', 'SAMIRA', '849', NULL, '849', 'Agent', '2026-01-25 11:57:21'),
(850, 'AOUN', 'MOHAMED', '850', NULL, '850', 'Agent', '2026-01-25 11:57:21'),
(851, 'MAJDOUB', 'ABDELHAMID', '851', NULL, '851', 'Agent', '2026-01-25 11:57:21'),
(852, 'KHALLADI', 'FREDJ', '852', NULL, '852', 'Agent', '2026-01-25 11:57:21'),
(853, 'SAADAOUI', 'NEJIA', '853', NULL, '853', 'Agent', '2026-01-25 11:57:21'),
(854, 'HAJBI MANS', 'ZOHRA', '854', NULL, '854', 'Agent', '2026-01-25 11:57:21'),
(855, 'ELAJMI', 'MED EL BEH', '855', NULL, '855', 'Agent', '2026-01-25 11:57:21'),
(856, 'CHENNOUFI', 'HABIB', '856', NULL, '856', 'Agent', '2026-01-25 11:57:21'),
(857, 'TROUDI', 'MAHMOUD', '857', NULL, '857', 'Agent', '2026-01-25 11:57:21'),
(858, 'DAALOUCHE', 'KHALED', '858', NULL, '858', 'Agent', '2026-01-25 11:57:21'),
(859, 'RAKBAOUI', 'ABDELKADER', '859', NULL, '859', 'Agent', '2026-01-25 11:57:21'),
(860, 'ELLOUZ', 'HEDI', '860', NULL, '860', 'Agent', '2026-01-25 11:57:21'),
(861, 'TRABELSI', 'HALIMA', '861', NULL, '861', 'Agent', '2026-01-25 11:57:21'),
(863, 'GASMI', 'HEDI', '863', NULL, '863', 'Agent', '2026-01-25 11:57:21'),
(864, 'BRAHIM', 'RIDHA', '864', NULL, '864', 'Agent', '2026-01-25 11:57:21'),
(865, 'OUESLATI', 'RADHIA', '865', NULL, '865', 'Agent', '2026-01-25 11:57:21'),
(866, 'BEN OSMEN', 'FERIDA', '866', NULL, '866', 'Agent', '2026-01-25 11:57:21'),
(867, 'LANGAR', 'FADHEL', '867', NULL, '867', 'Agent', '2026-01-25 11:57:21'),
(868, 'TOUMI', 'SAMI', '868', NULL, '868', 'Agent', '2026-01-25 11:57:21'),
(869, 'MIAOUI', 'HOUDA', '869', NULL, '869', 'Agent', '2026-01-25 11:57:21'),
(870, 'TOUATI', 'ABDELKERIM', '870', NULL, '870', 'Agent', '2026-01-25 11:57:21'),
(871, 'BELAZI', 'MAHMOUD', '871', NULL, '871', 'Agent', '2026-01-25 11:57:21'),
(872, 'CHACHIA', 'RIDHA', '872', NULL, '872', 'Agent', '2026-01-25 11:57:21'),
(873, 'MARZOUKI', 'CHEBIB', '873', NULL, '873', 'Agent', '2026-01-25 11:57:21'),
(874, 'BACCOUCHE', 'THOURAYA H', '874', NULL, '874', 'Agent', '2026-01-25 11:57:21'),
(875, 'GHALI', 'TAOUFIK', '875', NULL, '875', 'Agent', '2026-01-25 11:57:21'),
(876, 'BEN ABDESS', 'MOHAMED FA', '876', NULL, '876', 'Agent', '2026-01-25 11:57:21'),
(877, 'BENHMED', 'KAMEL', '877', NULL, '877', 'Agent', '2026-01-25 11:57:21'),
(878, 'GHELILA', 'RIDHA', '878', NULL, '878', 'Agent', '2026-01-25 11:57:21'),
(879, 'FEHEM', 'YOUSSER', '879', NULL, '879', 'Agent', '2026-01-25 11:57:21'),
(880, 'BEN OSMAN', 'FETHI', '880', NULL, '880', 'Agent', '2026-01-25 11:57:21'),
(881, 'SAID', 'KHELIFA', '881', NULL, '881', 'Agent', '2026-01-25 11:57:21'),
(882, 'BEN AMOR', 'ABDELMONCE', '882', NULL, '882', 'Agent', '2026-01-25 11:57:21'),
(883, 'ZAYANI', 'CHOKRI', '883', NULL, '883', 'Agent', '2026-01-25 11:57:21'),
(884, 'BOUALI', 'SLIM', '884', NULL, '884', 'Agent', '2026-01-25 11:57:21'),
(885, 'OUESLATI', 'MOHAMED', '885', NULL, '885', 'Agent', '2026-01-25 11:57:21'),
(886, 'CHAKROUN', 'ZOHRA', '886', NULL, '886', 'Agent', '2026-01-25 11:57:21'),
(888, 'LOUATI', 'MED TAHAR', '888', NULL, '888', 'Agent', '2026-01-25 11:57:21'),
(890, 'BEN HAMOUD', 'AMEL', '890', NULL, '890', 'Agent', '2026-01-25 11:57:21'),
(892, 'BDIOUI', 'SAMIRA', '892', NULL, '892', 'Agent', '2026-01-25 11:57:21'),
(893, 'CHAHED', 'MOURAD', '893', NULL, '893', 'Agent', '2026-01-25 11:57:21'),
(894, 'MOURALI', 'ABDELAZIZ', '894', NULL, '894', 'Agent', '2026-01-25 11:57:21'),
(895, 'CHAHER', 'MONGI', '895', NULL, '895', 'Agent', '2026-01-25 11:57:21'),
(896, 'BEN HENIA', 'LEILA', '896', NULL, '896', 'Agent', '2026-01-25 11:57:21'),
(897, 'BEM GADHA', 'KAMEL', '897', NULL, '897', 'Agent', '2026-01-25 11:57:21'),
(898, 'AYED', 'FATHI', '898', NULL, '898', 'Agent', '2026-01-25 11:57:21'),
(899, 'JERBI', 'SIHEM', '899', NULL, '899', 'Agent', '2026-01-25 11:57:21'),
(900, 'SOUISSI', 'LAMJED', '900', NULL, '900', 'Agent', '2026-01-25 11:57:21'),
(901, 'ZOUHIR', 'SOUAD', '901', NULL, '901', 'Agent', '2026-01-25 11:57:21'),
(902, 'TRIKI', 'AHMED', '902', NULL, '902', 'Agent', '2026-01-25 11:57:21'),
(903, 'LANDOLSI', 'HATTAB', '903', NULL, '903', 'Agent', '2026-01-25 11:57:21'),
(904, 'GORGI', 'CHEDLY', '904', NULL, '904', 'Agent', '2026-01-25 11:57:21'),
(905, 'JAZIRI', 'HICHEM', '905', NULL, '905', 'Agent', '2026-01-25 11:57:21'),
(906, 'B HASSEN', 'HEDIA', '906', NULL, '906', 'Agent', '2026-01-25 11:57:21'),
(907, 'NSIBI', 'HICHEM', '907', NULL, '907', 'Agent', '2026-01-25 11:57:21'),
(908, 'DRAOUI', 'HICHEM', '908', NULL, '908', 'Agent', '2026-01-25 11:57:21'),
(909, 'KHIRI', 'ABDELAZIZ', '909', NULL, '909', 'Agent', '2026-01-25 11:57:21'),
(910, 'OTHMAN', 'ADEL', '910', NULL, '910', 'Agent', '2026-01-25 11:57:21'),
(912, 'ZOUARI', 'ABDELHAFID', '912', NULL, '912', 'Agent', '2026-01-25 11:57:21'),
(913, 'SKHIRI', 'HACHEMI', '913', NULL, '913', 'Agent', '2026-01-25 11:57:21'),
(914, 'CHAMAKH', 'MED MONCEF', '914', NULL, '914', 'Agent', '2026-01-25 11:57:21'),
(916, 'MZAH', 'SOUAD', '916', NULL, '916', 'Agent', '2026-01-25 11:57:21'),
(917, 'BEN NECIR', 'ADEL', '917', NULL, '917', 'Agent', '2026-01-25 11:57:21'),
(918, 'EL MOKH', 'MED TAHAR', '918', NULL, '918', 'Agent', '2026-01-25 11:57:21'),
(919, 'BEN AMOR', 'HICHEM', '919', NULL, '919', 'Agent', '2026-01-25 11:57:21'),
(920, 'BEN SOUISS', 'HEDI', '920', NULL, '920', 'Agent', '2026-01-25 11:57:21'),
(921, 'ZAHAF', 'ABDELKADER', '921', NULL, '921', 'Agent', '2026-01-25 11:57:21'),
(922, 'BOUKRAYA', 'MOHSEN', '922', NULL, '922', 'Agent', '2026-01-25 11:57:21'),
(923, 'ARFAOUI', 'MED ALI', '923', NULL, '923', 'Agent', '2026-01-25 11:57:21'),
(924, 'AYARI', 'HABIB', '924', NULL, '924', 'Agent', '2026-01-25 11:57:21'),
(925, 'CHAABANE', 'ABDELWAHEB', '925', NULL, '925', 'Agent', '2026-01-25 11:57:21'),
(926, 'BELGITH', 'NOURA', '926', NULL, '926', 'Agent', '2026-01-25 11:57:21'),
(927, 'B ALI', 'MUSTAPHA', '927', NULL, '927', 'Agent', '2026-01-25 11:57:21'),
(928, 'LAARIF', 'ABDELMLEK', '928', NULL, '928', 'Agent', '2026-01-25 11:57:21'),
(929, 'BADRI', 'FOUED', '929', NULL, '929', 'Agent', '2026-01-25 11:57:21'),
(930, 'CHALBIA', 'ZOUHAIER', '930', NULL, '930', 'Agent', '2026-01-25 11:57:21'),
(931, 'BAHRI', 'FETHI', '931', NULL, '931', 'Agent', '2026-01-25 11:57:21'),
(932, 'HADJLAOUI', 'RACHID', '932', NULL, '932', 'Agent', '2026-01-25 11:57:21'),
(933, 'CHOUAIEB', 'NAJAR', '933', NULL, '933', 'Agent', '2026-01-25 11:57:21'),
(934, 'OUNI', 'RIDHA', '934', NULL, '934', 'Agent', '2026-01-25 11:57:21'),
(935, 'MARRAKCHI', 'MUSTAPHA', '935', NULL, '935', 'Agent', '2026-01-25 11:57:21'),
(936, 'B KHELIFA', 'HABIB', '936', NULL, '936', 'Agent', '2026-01-25 11:57:21'),
(937, 'BOUCHOUCHA', 'SALWA', '937', NULL, '937', 'Agent', '2026-01-25 11:57:21'),
(938, 'ESSOUSSI', 'RAOUDHA', '938', NULL, '938', 'Agent', '2026-01-25 11:57:21'),
(939, 'ZRELLI', 'LOTFI', '939', NULL, '939', 'Agent', '2026-01-25 11:57:21'),
(940, 'JGIRIM', 'HENDA', '940', NULL, '940', 'Agent', '2026-01-25 11:57:21'),
(941, 'SLAMA', 'INSAF', '941', NULL, '941', 'Agent', '2026-01-25 11:57:21'),
(942, 'ESSIFI', 'SALAH', '942', NULL, '942', 'Agent', '2026-01-25 11:57:21'),
(943, 'CHERIF', 'ABDELAZIZ', '943', NULL, '943', 'Agent', '2026-01-25 11:57:21'),
(944, 'KENNOU', 'NEILA', '944', NULL, '944', 'Agent', '2026-01-25 11:57:21'),
(945, 'TROUDI', 'SAMI', '945', NULL, '945', 'Agent', '2026-01-25 11:57:21'),
(946, 'ABID', 'MUSTAPHA', '946', NULL, '946', 'Agent', '2026-01-25 11:57:21'),
(947, 'MESSAI', 'NOUR EL HO', '947', NULL, '947', 'Agent', '2026-01-25 11:57:21'),
(948, 'ZIADI', 'MOHAMED', '948', NULL, '948', 'Agent', '2026-01-25 11:57:21'),
(949, 'CHETOUI', 'WAFA', '949', NULL, '949', 'Agent', '2026-01-25 11:57:21'),
(951, 'SHILI', 'BELGACEM', '951', NULL, '951', 'Agent', '2026-01-25 11:57:21'),
(952, 'HAMMAMI', 'MOHAMED', '952', NULL, '952', 'Agent', '2026-01-25 11:57:21'),
(953, 'SALHI', 'HABIB', '953', NULL, '953', 'Agent', '2026-01-25 11:57:21'),
(954, 'SAIDI', 'MOHAMED JA', '954', NULL, '954', 'Agent', '2026-01-25 11:57:21'),
(955, 'MAKDOULI', 'ABDELAZIZ', '955', NULL, '955', 'Agent', '2026-01-25 11:57:21'),
(956, 'BOURAOUI', 'FERCHICHI', '956', NULL, '956', 'Agent', '2026-01-25 11:57:21'),
(957, 'ZBIBA', 'AFIFA', '957', NULL, '957', 'Agent', '2026-01-25 11:57:21'),
(958, 'HAZBRI', 'ANIS', '958', NULL, '958', 'Agent', '2026-01-25 11:57:21'),
(959, 'BELFEKIH', 'CHOKRI', '959', NULL, '959', 'Agent', '2026-01-25 11:57:21'),
(960, 'BEN ABDELJ', 'ADEL', '960', NULL, '960', 'Agent', '2026-01-25 11:57:21'),
(961, 'AYED', 'IMED', '961', NULL, '961', 'Agent', '2026-01-25 11:57:21'),
(962, 'GASMI', 'NEILA', '962', NULL, '962', 'Agent', '2026-01-25 11:57:21'),
(963, 'ZBISS', 'SAMIR', '963', NULL, '963', 'Agent', '2026-01-25 11:57:21'),
(964, 'BELGHITH', 'JALEL', '964', NULL, '964', 'Agent', '2026-01-25 11:57:21'),
(965, 'BENNOUR', 'BENNOUR', '965', NULL, '965', 'Agent', '2026-01-25 11:57:21'),
(966, 'CHOUARI', 'ABDELKADER', '966', NULL, '966', 'Agent', '2026-01-25 11:57:21'),
(967, 'DJEGHAM', 'RIADH', '967', NULL, '967', 'Agent', '2026-01-25 11:57:21'),
(968, 'KNANI', 'ANIS', '968', NULL, '968', 'Agent', '2026-01-25 11:57:21'),
(969, 'ABDELNAJI ', 'AFEF', '969', NULL, '969', 'Agent', '2026-01-25 11:57:21'),
(970, 'HANACHI', 'MONCEF', '970', NULL, '970', 'Agent', '2026-01-25 11:57:21'),
(971, 'BEN MANSOU', 'SONIA', '971', NULL, '971', 'Agent', '2026-01-25 11:57:21'),
(972, 'GHANMI', 'LEILA', '972', NULL, '972', 'Agent', '2026-01-25 11:57:21'),
(973, 'EL BAHI', 'FATMA', '973', NULL, '973', 'Agent', '2026-01-25 11:57:21'),
(974, 'LASSIDI', 'RIM', '974', NULL, '974', 'Agent', '2026-01-25 11:57:21'),
(975, 'REBAH', 'SONIA', '975', NULL, '975', 'Agent', '2026-01-25 11:57:21'),
(976, 'BERCHICHE', 'HAJER', '976', NULL, '976', 'Agent', '2026-01-25 11:57:21'),
(977, 'BEN MAATI', 'GOUIDER', '977', NULL, '977', 'Agent', '2026-01-25 11:57:21'),
(978, 'NAGHMOUCHI', 'ADEL', '978', NULL, '978', 'Agent', '2026-01-25 11:57:21'),
(979, 'KAROUI', 'RCHID', '979', NULL, '979', 'Agent', '2026-01-25 11:57:21'),
(980, 'LANDOLSI', 'ADEL', '980', NULL, '980', 'Agent', '2026-01-25 11:57:21'),
(981, 'MAHJOUB', 'HADHAMI', '981', NULL, '981', 'Agent', '2026-01-25 11:57:21'),
(982, 'SAIDI', 'YOUSSEF', '982', NULL, '982', 'Agent', '2026-01-25 11:57:21'),
(983, 'CHAKROUN', 'AHLEM', '983', NULL, '983', 'Agent', '2026-01-25 11:57:21'),
(984, 'AYADI', 'RAOUF', '984', NULL, '984', 'Agent', '2026-01-25 11:57:21'),
(985, 'MAHJOUBI', 'BASMA', '985', NULL, '985', 'Agent', '2026-01-25 11:57:21'),
(987, 'SASSI', 'NAJOUA', '987', NULL, '987', 'Agent', '2026-01-25 11:57:21'),
(988, 'BEN TLILI', 'HATEM', '988', NULL, '988', 'Agent', '2026-01-25 11:57:21'),
(989, 'SAADOUNI', 'MAHMOUD', '989', NULL, '989', 'Agent', '2026-01-25 11:57:21'),
(990, 'GHOUILI', 'BORNIA', '990', NULL, '990', 'Agent', '2026-01-25 11:57:21'),
(991, 'LASMAR B M', 'ODOK', '991', NULL, '991', 'Agent', '2026-01-25 11:57:21'),
(992, 'BEN AMMAR', 'LOTFI', '992', NULL, '992', 'Agent', '2026-01-25 11:57:21'),
(993, 'BEN ABDELH', 'EZZEDINE', '993', NULL, '993', 'Agent', '2026-01-25 11:57:21'),
(994, 'SOUILEM', 'TAHAR', '994', NULL, '994', 'Agent', '2026-01-25 11:57:21'),
(995, 'BENZARTI', 'NOURA', '995', NULL, '995', 'Agent', '2026-01-25 11:57:21'),
(996, 'LANDOLSI', 'SAMIR', '996', NULL, '996', 'Agent', '2026-01-25 11:57:21'),
(997, 'RABHI', 'OUANNES', '997', NULL, '997', 'Agent', '2026-01-25 11:57:21'),
(998, 'AMIDI', 'AMOR', '998', NULL, '998', 'Agent', '2026-01-25 11:57:21'),
(999, 'LETAIEF', 'ABDEJLIL', '999', NULL, '999', 'Agent', '2026-01-25 11:57:21'),
(1000, 'KHAYATI', 'AMMAR', '1000', NULL, '1000', 'Agent', '2026-01-25 11:57:21'),
(1001, 'OTHMANI', 'CHERIFA', '1001', NULL, '1001', 'Agent', '2026-01-25 11:57:21'),
(1002, 'HEDI', 'BEL HADJ H', '1002', NULL, '1002', 'Agent', '2026-01-25 11:57:21'),
(1003, 'RIAHI', 'HATTAB', '1003', NULL, '1003', 'Agent', '2026-01-25 11:57:21'),
(1004, 'LACHHEB', 'LASSAAD', '1004', NULL, '1004', 'Agent', '2026-01-25 11:57:21'),
(1005, 'NASRALLAH', 'MOHSEN', '1005', NULL, '1005', 'Agent', '2026-01-25 11:57:21'),
(1006, 'MAHFOUDHI', 'CHEDLY', '1006', NULL, '1006', 'Agent', '2026-01-25 11:57:21'),
(1007, 'JERBI', 'MUSTAPHA', '1007', NULL, '1007', 'Agent', '2026-01-25 11:57:21'),
(1011, 'JABERI', 'SOUHED', '1011', NULL, '1011', 'Agent', '2026-01-25 11:57:21'),
(1012, 'MAKNI', 'MOHAMED RI', '1012', NULL, '1012', 'Agent', '2026-01-25 11:57:21'),
(1013, 'SLITI', 'HEDI', '1013', NULL, '1013', 'Agent', '2026-01-25 11:57:21'),
(1014, 'OUESLATI', 'MONCEF', '1014', NULL, '1014', 'Agent', '2026-01-25 11:57:21'),
(1015, 'BELKHIRIA', 'FERJANI AZ', '1015', NULL, '1015', 'Agent', '2026-01-25 11:57:21'),
(1016, 'ABDELLAOUI', 'NABIL', '1016', NULL, '1016', 'Agent', '2026-01-25 11:57:21'),
(1017, 'FERCHICHI', 'AHLEM', '1017', NULL, '1017', 'Agent', '2026-01-25 11:57:21'),
(1018, 'TOUNSI', 'FATEN', '1018', NULL, '1018', 'Agent', '2026-01-25 11:57:21'),
(1019, 'MARZOUK', 'MOHAMED', '1019', NULL, '1019', 'Agent', '2026-01-25 11:57:21'),
(1020, 'KRIM', 'JALELEDDIN', '1020', NULL, '1020', 'Agent', '2026-01-25 11:57:21'),
(1021, 'NEFZI', 'MILOUD', '1021', NULL, '1021', 'Agent', '2026-01-25 11:57:21'),
(1022, 'CHIHA', 'NOUREDDINE', '1022', NULL, '1022', 'Agent', '2026-01-25 11:57:21'),
(1023, 'MENZLI', 'KHALED', '1023', NULL, '1023', 'Agent', '2026-01-25 11:57:21'),
(1025, 'NEFFATI', 'ANOUAR', '1025', NULL, '1025', 'Agent', '2026-01-25 11:57:21'),
(1026, 'NEFFATI', 'HAYET', '1026', NULL, '1026', 'Agent', '2026-01-25 11:57:21'),
(1027, 'HELMI', 'ELTAIEF', '1027', NULL, '1027', 'Agent', '2026-01-25 11:57:21'),
(1028, 'BEN HALIMA', 'FAOUZIA', '1028', NULL, '1028', 'Agent', '2026-01-25 11:57:21'),
(1029, 'MZOUGHI', 'AMIRA', '1029', NULL, '1029', 'Agent', '2026-01-25 11:57:21'),
(1030, 'BEN SMAMA', 'IMEN', '1030', NULL, '1030', 'Agent', '2026-01-25 11:57:21'),
(1031, 'AYARI', 'MERIEM', '1031', NULL, '1031', 'Agent', '2026-01-25 11:57:21'),
(1032, 'AISSAOUI', 'HAYET', '1032', NULL, '1032', 'Agent', '2026-01-25 11:57:21'),
(1033, 'SOUISSI', 'HAJER', '1033', NULL, '1033', 'Agent', '2026-01-25 11:57:21'),
(1034, 'BOUZAIDA', 'OUAJDI', '1034', NULL, '1034', 'Agent', '2026-01-25 11:57:21'),
(1035, 'IDERSA', 'MOUNA', '1035', NULL, '1035', 'Agent', '2026-01-25 11:57:21'),
(1036, 'CHERIF', 'NAIMA', '1036', NULL, '1036', 'Agent', '2026-01-25 11:57:21'),
(1037, 'BELKADHI', 'ANIS', '1037', NULL, '1037', 'Agent', '2026-01-25 11:57:21'),
(1038, 'KASSRAOUI', 'TARAK', '1038', NULL, '1038', 'Agent', '2026-01-25 11:57:21'),
(1039, 'TRABELSI', 'ASMA', '1039', NULL, '1039', 'Agent', '2026-01-25 11:57:21'),
(1040, 'BELHAJ KAC', 'ABDELKADER', '1040', NULL, '1040', 'Agent', '2026-01-25 11:57:21'),
(1041, 'BILEL', 'MAHJOUB', '1041', NULL, '1041', 'Agent', '2026-01-25 11:57:21'),
(1042, 'ELLAFI', 'NIZAR', '1042', NULL, '1042', 'Agent', '2026-01-25 11:57:21'),
(1043, 'RADAOUI', 'RIDHA', '1043', NULL, '1043', 'Agent', '2026-01-25 11:57:21'),
(1044, 'TRABELSI', 'JILANI', '1044', NULL, '1044', 'Agent', '2026-01-25 11:57:21'),
(1045, 'HAMROUNI', 'ABDELHAMID', '1045', NULL, '1045', 'Agent', '2026-01-25 11:57:21'),
(1046, 'CHENNOUFI', 'KARIM', '1046', NULL, '1046', 'Agent', '2026-01-25 11:57:21'),
(1047, 'BEDHIAF', 'MED ELARBI', '1047', NULL, '1047', 'Agent', '2026-01-25 11:57:21'),
(1048, 'MAHDAOUI', 'CHEDLI', '1048', NULL, '1048', 'Agent', '2026-01-25 11:57:21'),
(1049, 'DRIDI', 'HEND', '1049', NULL, '1049', 'Agent', '2026-01-25 11:57:21'),
(1050, 'BADA', 'RYM', '1050', NULL, '1050', 'Agent', '2026-01-25 11:57:21'),
(1051, 'HADDED', 'INES', '1051', NULL, '1051', 'Agent', '2026-01-25 11:57:21'),
(1052, 'BELGACEM', 'KHALIL', '1052', NULL, '1052', 'Agent', '2026-01-25 11:57:21'),
(1053, 'BESBES', 'SALAH', '1053', NULL, '1053', 'Agent', '2026-01-25 11:57:21'),
(1054, 'ANTER', 'MED', '1054', NULL, '1054', 'Agent', '2026-01-25 11:57:21'),
(1055, 'SNOUSSI', 'KAMEL', '1055', NULL, '1055', 'Agent', '2026-01-25 11:57:21'),
(1056, 'BEN SALEM', 'NABILA', '1056', NULL, '1056', 'Agent', '2026-01-25 11:57:21'),
(1057, 'BEN SALEM', 'NOUREDDINE', '1057', NULL, '1057', 'Agent', '2026-01-25 11:57:21'),
(1058, 'REZGUI', 'HOSNI', '1058', NULL, '1058', 'Agent', '2026-01-25 11:57:21'),
(1059, 'BENABDELKA', 'LATIFA', '1059', NULL, '1059', 'Agent', '2026-01-25 11:57:21'),
(1060, 'KARRAI', 'HAMADI', '1060', NULL, '1060', 'Agent', '2026-01-25 11:57:21'),
(1061, 'ALMANAI', 'MOHAMED', '1061', NULL, '1061', 'Agent', '2026-01-25 11:57:21'),
(1062, 'AL ABBASSI', 'ABDELMAJID', '1062', NULL, '1062', 'Agent', '2026-01-25 11:57:21'),
(1063, 'BEN KHEDHE', 'FERID', '1063', NULL, '1063', 'Agent', '2026-01-25 11:57:21'),
(1064, 'HCHAICHI', 'MOURAD', '1064', NULL, '1064', 'Agent', '2026-01-25 11:57:21'),
(1065, 'YAKOUBI', 'ALI', '1065', NULL, '1065', 'Agent', '2026-01-25 11:57:21'),
(1066, 'TRABELSI', 'DHIA', '1066', NULL, '1066', 'Agent', '2026-01-25 11:57:21'),
(1067, 'ZAYATI', 'MABROUK', '1067', NULL, '1067', 'Agent', '2026-01-25 11:57:21'),
(1068, 'BJAOUI', 'LOTFI', '1068', NULL, '1068', 'Agent', '2026-01-25 11:57:21'),
(1069, 'BARGAOUI', 'ABDELJALIL', '1069', NULL, '1069', 'Agent', '2026-01-25 11:57:21'),
(1070, 'GASMI', 'RIDHA', '1070', NULL, '1070', 'Agent', '2026-01-25 11:57:21'),
(1071, 'JANDOUBI', 'CHOKRI', '1071', NULL, '1071', 'Agent', '2026-01-25 11:57:21'),
(1072, 'AMDOUNI', 'ALI SALAH', '1072', NULL, '1072', 'Agent', '2026-01-25 11:57:21'),
(1073, 'MALKI', 'FERJANIA', '1073', NULL, '1073', 'Agent', '2026-01-25 11:57:21'),
(1074, 'CHAHBI', 'JAMILA', '1074', NULL, '1074', 'Agent', '2026-01-25 11:57:21'),
(1075, 'SLITI', 'MOUNIRA', '1075', NULL, '1075', 'Agent', '2026-01-25 11:57:21'),
(1076, 'SAIDI', 'SALIHA', '1076', NULL, '1076', 'Agent', '2026-01-25 11:57:21'),
(1077, 'FERCHICHI', 'FAOUZIA', '1077', NULL, '1077', 'Agent', '2026-01-25 11:57:21'),
(1078, 'CHAKRAN', 'RADHIA', '1078', NULL, '1078', 'Agent', '2026-01-25 11:57:21'),
(1079, 'NEFZI', 'AROUSSIA', '1079', NULL, '1079', 'Agent', '2026-01-25 11:57:21'),
(1080, 'GUIZANI', 'SALIHA', '1080', NULL, '1080', 'Agent', '2026-01-25 11:57:21'),
(1081, 'GHANMIA', 'FATMA', '1081', NULL, '1081', 'Agent', '2026-01-25 11:57:21'),
(1082, 'GASMI', 'FATMA', '1082', NULL, '1082', 'Agent', '2026-01-25 11:57:21'),
(1083, 'ZOUABI', 'BESMA', '1083', NULL, '1083', 'Agent', '2026-01-25 11:57:21'),
(1084, 'BEN OUENNA', 'LATIFA', '1084', NULL, '1084', 'Agent', '2026-01-25 11:57:21'),
(1085, 'NEFZI', 'SALHA', '1085', NULL, '1085', 'Agent', '2026-01-25 11:57:21'),
(1086, 'GAM', 'NEZIHA', '1086', NULL, '1086', 'Agent', '2026-01-25 11:57:21'),
(1088, 'MECHERGUI', 'HANEN', '1088', NULL, '1088', 'Agent', '2026-01-25 11:57:21'),
(1089, 'KARCHOUDA', 'CHAHLA', '1089', NULL, '1089', 'Agent', '2026-01-25 11:57:21'),
(1090, 'FERJANI', 'AKILA', '1090', NULL, '1090', 'Agent', '2026-01-25 11:57:21'),
(1091, 'MABROUK', 'AICHA', '1091', NULL, '1091', 'Agent', '2026-01-25 11:57:21'),
(1092, 'LANDOLSI', 'RANIA', '1092', NULL, '1092', 'Agent', '2026-01-25 11:57:21'),
(1093, 'HAMMAMI', 'OLFA', '1093', NULL, '1093', 'Agent', '2026-01-25 11:57:21'),
(1094, 'HAYOUNI', 'HEDIA', '1094', NULL, '1094', 'Agent', '2026-01-25 11:57:21'),
(1095, 'KHMILI', 'NACER', '1095', NULL, '1095', 'Agent', '2026-01-25 11:57:21'),
(1096, 'BELHAJ', 'RAMZI', '1096', NULL, '1096', 'Agent', '2026-01-25 11:57:21'),
(1097, 'OTHMANI', 'LARBI', '1097', NULL, '1097', 'Agent', '2026-01-25 11:57:21'),
(1098, 'BELHAJ', 'HICHEM', '1098', NULL, '1098', 'Agent', '2026-01-25 11:57:21'),
(1099, 'JALLOULI', 'NIZAR', '1099', NULL, '1099', 'Agent', '2026-01-25 11:57:21'),
(1100, 'ZAIRI', 'KHLIFA', '1100', NULL, '1100', 'Agent', '2026-01-25 11:57:21'),
(1101, 'ILAHI', 'FARES', '1101', NULL, '1101', 'Agent', '2026-01-25 11:57:21'),
(1102, 'NOOMANE', 'MOUNIR', '1102', NULL, '1102', 'Agent', '2026-01-25 11:57:21'),
(1103, 'RMADI', 'HOUSSEM ED', '1103', NULL, '1103', 'Agent', '2026-01-25 11:57:21'),
(1104, 'MHAMDI', 'KHALIL', '1104', NULL, '1104', 'Agent', '2026-01-25 11:57:21'),
(1105, 'CHOKRI', 'MEHER', '1105', NULL, '1105', 'Agent', '2026-01-25 11:57:21'),
(1106, 'OMRI', 'HAGER', '1106', NULL, '1106', 'Agent', '2026-01-25 11:57:21'),
(1107, 'BESBES', 'MOHAMED HA', '1107', NULL, '1107', 'Agent', '2026-01-25 11:57:21'),
(1108, 'CHOUATI', 'NOOMENE', '1108', NULL, '1108', 'Agent', '2026-01-25 11:57:21'),
(1109, 'MISSAOUI', 'ADEL', '1109', NULL, '1109', 'Agent', '2026-01-25 11:57:21'),
(1110, 'DAGHSNI', 'JAMEL', '1110', NULL, '1110', 'Agent', '2026-01-25 11:57:21'),
(1111, 'MANAI', 'RAMZI', '1111', NULL, '1111', 'Agent', '2026-01-25 11:57:21'),
(1112, 'KHEMIRI', 'MOEZ', '1112', NULL, '1112', 'Agent', '2026-01-25 11:57:21'),
(1113, 'KOCHBATI', 'SAMIA', '1113', NULL, '1113', 'Agent', '2026-01-25 11:57:21'),
(1114, 'BEN ABI ZI', 'LAMJED', '1114', NULL, '1114', 'Agent', '2026-01-25 11:57:21'),
(1115, 'JERBI', 'HOSNI', '1115', NULL, '1115', 'Agent', '2026-01-25 11:57:21'),
(1116, 'REZGUI', 'LAMIA', '1116', NULL, '1116', 'Agent', '2026-01-25 11:57:21'),
(1117, 'FERCHICHI', 'NIZAR', '1117', NULL, '1117', 'Agent', '2026-01-25 11:57:21'),
(1118, 'CHAHER', 'KAMEL', '1118', NULL, '1118', 'Agent', '2026-01-25 11:57:21'),
(1119, 'CHAFAI', 'AMMAR', '1119', NULL, '1119', 'Agent', '2026-01-25 11:57:21'),
(1120, 'HARBAOUI', 'SALEH', '1120', NULL, '1120', 'Agent', '2026-01-25 11:57:21'),
(1121, 'RADDADI', 'MOHAMED', '1121', NULL, '1121', 'Agent', '2026-01-25 11:57:21'),
(1122, 'NASRI', 'HEDI', '1122', NULL, '1122', 'Agent', '2026-01-25 11:57:21'),
(1123, 'AYARI', 'ANIS', '1123', NULL, '1123', 'Agent', '2026-01-25 11:57:21'),
(1124, 'BEN CHAABA', 'JALEL', '1124', NULL, '1124', 'Agent', '2026-01-25 11:57:21'),
(1125, 'BEN TALEB ', 'ZOHRA', '1125', NULL, '1125', 'Agent', '2026-01-25 11:57:21'),
(1126, 'LIMAM', 'KAOUTHER', '1126', NULL, '1126', 'Agent', '2026-01-25 11:57:21'),
(1127, 'ALLANI', 'FAOUZIA', '1127', NULL, '1127', 'Agent', '2026-01-25 11:57:21'),
(1128, 'AYARI', 'HADHAMI', '1128', NULL, '1128', 'Agent', '2026-01-25 11:57:21'),
(1129, 'MANAAI', 'BOUTHEINA', '1129', NULL, '1129', 'Agent', '2026-01-25 11:57:21'),
(1130, 'SLAMA', 'RIHAB', '1130', NULL, '1130', 'Agent', '2026-01-25 11:57:21'),
(1131, 'HAMMAMI', 'RABEB', '1131', NULL, '1131', 'Agent', '2026-01-25 11:57:21'),
(1132, 'MELKI', 'CHAKIB', '1132', NULL, '1132', 'Agent', '2026-01-25 11:57:21'),
(1133, 'MISSAOUI', 'MOHAMED AJ', '1133', NULL, '1133', 'Agent', '2026-01-25 11:57:21'),
(1134, 'JMAL', 'MARWA', '1134', NULL, '1134', 'Agent', '2026-01-25 11:57:21'),
(1135, 'LTAIEF', 'ACHREF', '1135', NULL, '1135', 'Agent', '2026-01-25 11:57:21'),
(1136, 'MANNAI', 'SABRINE', '1136', NULL, '1136', 'Agent', '2026-01-25 11:57:21'),
(1137, 'MAHJOUBI', 'MOHAMED FA', '1137', NULL, '1137', 'Agent', '2026-01-25 11:57:21'),
(1138, 'BEN AMOR', 'NOUR', '1138', NULL, '1138', 'Agent', '2026-01-25 11:57:21'),
(1139, 'MAHDAOUI', 'MAHMOUD', '1139', NULL, '1139', 'Agent', '2026-01-25 11:57:21'),
(1140, 'FERJANI', 'HOUSSEM ED', '1140', NULL, '1140', 'Agent', '2026-01-25 11:57:21'),
(1141, 'BRAHEM', 'MOHAMED IB', '1141', NULL, '1141', 'Agent', '2026-01-25 11:57:21'),
(1142, 'MEKNI', 'FETHI', '1142', NULL, '1142', 'Agent', '2026-01-25 11:57:21'),
(1143, 'GHZAEIL', 'AHMED', '1143', NULL, '1143', 'Agent', '2026-01-25 11:57:21'),
(1144, 'ARIBI', 'KAIS', '1144', NULL, '1144', 'Agent', '2026-01-25 11:57:21'),
(1145, 'EL ABROUGU', 'SOUHEILA', '1145', NULL, '1145', 'Agent', '2026-01-25 11:57:21'),
(1146, 'SLITI', 'CHAIMA', '1146', NULL, '1146', 'Agent', '2026-01-25 11:57:21'),
(1147, 'KANZARI', 'ABDALLAH', '1147', NULL, '1147', 'Agent', '2026-01-25 11:57:21'),
(1148, 'BELHASSEN', 'MONCEF', '1148', NULL, '1148', 'Agent', '2026-01-25 11:57:21'),
(1149, 'AL KHLIFI', 'AMINE', '1149', NULL, '1149', 'Agent', '2026-01-25 11:57:21'),
(1150, 'CHARNI', 'RABAA', '1150', NULL, '1150', 'Agent', '2026-01-25 11:57:21'),
(1151, 'BNINA', 'NAJIBA', '1151', NULL, '1151', 'Agent', '2026-01-25 11:57:21'),
(1152, 'EYET LACHK', 'MOHAMED HA', '1152', NULL, '1152', 'Agent', '2026-01-25 11:57:21'),
(1153, 'JABNOUN', 'HASSEN', '1153', NULL, '1153', 'Agent', '2026-01-25 11:57:21'),
(1154, 'AL SGHIRI', 'RAMI', '1154', NULL, '1154', 'Agent', '2026-01-25 11:57:21'),
(1155, 'LACHAHAB', 'SALEM', '1155', NULL, '1155', 'Agent', '2026-01-25 11:57:21'),
(1156, 'GHORBEL', 'OUSSAMA', '1156', NULL, '1156', 'Agent', '2026-01-25 11:57:21'),
(1157, 'MEHOUACHI', 'MOONEM', '1157', NULL, '1157', 'Agent', '2026-01-25 11:57:21'),
(1158, 'BEN AMMAR', 'HAITHEM', '1158', NULL, '1158', 'Agent', '2026-01-25 11:57:21'),
(1159, 'AOUINI', 'MOHAMED', '1159', NULL, '1159', 'Agent', '2026-01-25 11:57:21'),
(1160, 'BOUHAHA', 'MOHAMED', '1160', NULL, '1160', 'Agent', '2026-01-25 11:57:21'),
(1161, 'BAGHDADI', 'WAJDI', '1161', NULL, '1161', 'Agent', '2026-01-25 11:57:21'),
(1162, 'FADHEL', 'DALILA', '1162', NULL, '1162', 'Agent', '2026-01-25 11:57:21'),
(1163, 'TRABELSI', 'MERIAM', '1163', NULL, '1163', 'Agent', '2026-01-25 11:57:21'),
(1164, 'WELI', 'MABROUKA', '1164', NULL, '1164', 'Agent', '2026-01-25 11:57:21'),
(1165, 'ELMEHWACHI', 'BORHAN', '1165', NULL, '1165', 'Agent', '2026-01-25 11:57:21'),
(1166, 'RIAHI', 'SAMI', '1166', NULL, '1166', 'Agent', '2026-01-25 11:57:21'),
(1167, 'FILI', 'NABIL', '1167', NULL, '1167', 'Agent', '2026-01-25 11:57:21'),
(1168, 'MARWANI', 'ISSAM', '1168', NULL, '1168', 'Agent', '2026-01-25 11:57:21'),
(1169, 'ALOUI', 'DORRA', '1169', NULL, '1169', 'Agent', '2026-01-25 11:57:21'),
(1170, 'BEN HENIA', 'NOUR', '1170', NULL, '1170', 'Agent', '2026-01-25 11:57:21'),
(1171, 'MAZNI', 'SOUROUR', '1171', NULL, '1171', 'Agent', '2026-01-25 11:57:21'),
(1172, 'KAABI', 'YOSRA', '1172', NULL, '1172', 'Agent', '2026-01-25 11:57:21'),
(1173, 'ESSOUSSI', 'MOUNIR', '1173', NULL, '1173', 'Agent', '2026-01-25 11:57:21'),
(1174, 'BEN HSSAN', 'INES', '1174', NULL, '1174', 'Agent', '2026-01-25 11:57:21'),
(1175, 'BEN LAKHDA', 'HICHEM', '1175', NULL, '1175', 'Agent', '2026-01-25 11:57:21'),
(1176, 'SABRI', 'ABDELAZIZ', '1176', NULL, '1176', 'Agent', '2026-01-25 11:57:21'),
(1177, 'ADOUANI', 'MOHAMED NA', '1177', NULL, '1177', 'Agent', '2026-01-25 11:57:21'),
(1178, 'BELGHITH', 'AMAR', '1178', NULL, '1178', 'Agent', '2026-01-25 11:57:21'),
(1179, 'BELLILI', 'RABEB', '1179', NULL, '1179', 'Agent', '2026-01-25 11:57:21'),
(1180, 'RIAHI', 'SOUHA', '1180', NULL, '1180', 'Agent', '2026-01-25 11:57:21'),
(1181, 'DRIDI', 'LAMIA', '1181', NULL, '1181', 'Agent', '2026-01-25 11:57:21'),
(1182, 'NAFTI', 'AZIZ', '1182', NULL, '1182', 'Agent', '2026-01-25 11:57:21'),
(1183, 'JELASSI', 'WASSIM', '1183', NULL, '1183', 'Agent', '2026-01-25 11:57:21'),
(1184, 'ZAGHDOUD', 'MOUNIR', '1184', NULL, '1184', 'Agent', '2026-01-25 11:57:21'),
(1185, 'KAMOUN', 'MARIEM', '1185', NULL, '1185', 'Agent', '2026-01-25 11:57:21'),
(1186, 'TLILI', 'WALID', '1186', NULL, '1186', 'Agent', '2026-01-25 11:57:21'),
(1187, 'FOURATI', 'LEILA', '1187', NULL, '1187', 'Agent', '2026-01-25 11:57:21'),
(1188, 'EL FRIGUI', 'FAOUZI', '1188', NULL, '1188', 'Agent', '2026-01-25 11:57:21'),
(1189, 'CHERIF', 'BELHSAN', '1189', NULL, '1189', 'Agent', '2026-01-25 11:57:21'),
(1190, 'KSOURI', 'AYMEN', '1190', NULL, '1190', 'Agent', '2026-01-25 11:57:21'),
(1191, 'EN AISSA', 'AMINE', '1191', NULL, '1191', 'Agent', '2026-01-25 11:57:21'),
(1192, 'TEIS', 'HAYKEL', '1192', NULL, '1192', 'Agent', '2026-01-25 11:57:21'),
(1193, 'LAMLOUM', 'MOURAD', '1193', NULL, '1193', 'Agent', '2026-01-25 11:57:21'),
(1194, 'ARFAOUI', 'ABDELKARIM', '1194', NULL, '1194', 'Agent', '2026-01-25 11:57:21'),
(1195, 'HASNAOUI', 'HENDA', '1195', NULL, '1195', 'Agent', '2026-01-25 11:57:21'),
(1196, 'BEN MRAD', 'ACHRAF', '1196', NULL, '1196', 'Agent', '2026-01-25 11:57:21'),
(1197, 'FERCHICHI', 'MOHAMED', '1197', NULL, '1197', 'Agent', '2026-01-25 11:57:21'),
(1198, 'KHADHRAOUI', 'MARIEM', '1198', NULL, '1198', 'Agent', '2026-01-25 11:57:21'),
(1199, 'HBACHI', 'SAMIR', '1199', NULL, '1199', 'Agent', '2026-01-25 11:57:21'),
(1200, 'LOTFI', 'TEJ EDDINE', '1200', NULL, '1200', 'Agent', '2026-01-25 11:57:21'),
(1201, 'SALHI', 'JAMAL', '1201', NULL, '1201', 'Agent', '2026-01-25 11:57:21'),
(1202, 'MILITI', 'SONIA', '1202', NULL, '1202', 'Agent', '2026-01-25 11:57:21'),
(1203, 'HAJI', 'ABDELMONEM', '1203', NULL, '1203', 'Agent', '2026-01-25 11:57:21'),
(1204, 'TRIKI', 'FATMA', '1204', NULL, '1204', 'Agent', '2026-01-25 11:57:21'),
(1205, 'hajjaji', 'ali', '1205', 0, '1205', 'technicien', '2026-01-25 11:57:21'),
(1206, 'HRIZI', 'AMIRA', '1206', NULL, '1206', 'Agent', '2026-01-25 11:57:21'),
(1207, 'BEN HAMMOU', 'NAJET', '1207', NULL, '1207', 'Agent', '2026-01-25 11:57:21'),
(1208, 'KHEDHER', 'HAJER', '1208', NULL, '1208', 'Agent', '2026-01-25 11:57:21'),
(1209, 'BOUAALI', 'ABDALLAH', '1209', NULL, '1209', 'Agent', '2026-01-25 11:57:21'),
(1210, 'RDISSI', 'FATEN', '1210', NULL, '1210', 'Agent', '2026-01-25 11:57:21'),
(1211, 'MESLMI', 'WIFEK', '1211', NULL, '1211', 'Agent', '2026-01-25 11:57:21'),
(1212, 'NAFTI', 'DORSAF', '1212', NULL, '1212', 'Agent', '2026-01-25 11:57:21'),
(1213, 'CHAHNEZ', 'MSELMANI', '1213', NULL, '1213', 'Agent', '2026-01-25 11:57:21'),
(1214, 'RHAIEM', 'MOHAMED AM', '1214', NULL, '1214', 'Agent', '2026-01-25 11:57:21'),
(1215, 'GHANMI', 'NADHIR', '1215', NULL, '1215', 'Agent', '2026-01-25 11:57:21'),
(1216, 'JLASSI', 'HAYET', '1216', NULL, '1216', 'Agent', '2026-01-25 11:57:21'),
(1217, 'FASSI', 'JAMILA', '1217', NULL, '1217', 'Agent', '2026-01-25 11:57:21'),
(1218, 'KHARAT', 'SAMAH', '1218', NULL, '1218', 'Agent', '2026-01-25 11:57:21'),
(1219, 'JEMII', 'SAMAH', '1219', NULL, '1219', 'Agent', '2026-01-25 11:57:21'),
(1220, 'ZOGHLEMI', 'RAMI', '1220', NULL, '1220', 'Agent', '2026-01-25 11:57:21'),
(1221, 'BRIK', 'SANA', '1221', NULL, '1221', 'Agent', '2026-01-25 11:57:21'),
(1222, 'BELGACEM', 'ASMA', '1222', NULL, '1222', 'Agent', '2026-01-25 11:57:21'),
(1223, 'TRABELSI', 'IMEN', '1223', NULL, '1223', 'Agent', '2026-01-25 11:57:21'),
(1224, 'CHOUCHENE', 'OUMAMA', '1224', NULL, '1224', 'Agent', '2026-01-25 11:57:21'),
(1225, 'SLITI', 'IMEN', '1225', NULL, '1225', 'Agent', '2026-01-25 11:57:21'),
(1226, 'GRAMI', 'ABDERRAHME', '1226', NULL, '1226', 'Agent', '2026-01-25 11:57:21'),
(1227, 'CHAYEH', 'RANIA', '1227', NULL, '1227', 'Agent', '2026-01-25 11:57:21'),
(1229, 'NAJJAR', 'NEILA', '1229', NULL, '1229', 'Agent', '2026-01-25 11:57:21'),
(1230, 'MECHICHI', 'ABDESSALEM', '1230', NULL, '1230', 'Agent', '2026-01-25 11:57:21'),
(1231, 'BEN FADHEL', 'EMNA', '1231', NULL, '1231', 'Agent', '2026-01-25 11:57:21'),
(1232, 'CHERIF', 'ABDERRAFAA', '1232', NULL, '1232', 'Agent', '2026-01-25 11:57:21'),
(1233, 'OMRI', 'ZIED', '1233', NULL, '1233', 'Agent', '2026-01-25 11:57:21'),
(1234, 'KHILA', 'MOHAMED YO', '1234', NULL, '1234', 'Agent', '2026-01-25 11:57:21'),
(1235, 'BEN ZEID', 'RIHEM', '1235', NULL, '1235', 'Agent', '2026-01-25 11:57:21'),
(1236, 'NASRA', 'GHAZI', '1236', NULL, '1236', 'Agent', '2026-01-25 11:57:21'),
(1237, 'EZIN', 'ALI', '1237', NULL, '1237', 'Agent', '2026-01-25 11:57:21'),
(1238, 'BAHRI', 'FATHI', '1238', NULL, '1238', 'Agent', '2026-01-25 11:57:21'),
(1239, 'BEN HSINE', 'SOUMAYA', '1239', NULL, '1239', 'Agent', '2026-01-25 11:57:21'),
(1240, 'FAHMI', 'KAMOUN', '1240', NULL, '1240', 'Agent', '2026-01-25 11:57:21'),
(1241, 'BEN MANSOU', 'KHALIL', '1241', NULL, '1241', 'Agent', '2026-01-25 11:57:21'),
(1242, 'YESMINE', 'KRICHEN', '1242', NULL, '1242', 'Agent', '2026-01-25 11:57:21'),
(1243, 'jouablia', 'khaled', '1243', 0, '1243', 'agent', '2026-01-25 11:57:21'),
(1244, 'SADAOUI', 'MARIEM', '1244', NULL, '1244', 'Agent', '2026-01-25 11:57:21'),
(1245, 'TRABELSI', 'HOUSIN', '1245', NULL, '1245', 'Agent', '2026-01-25 11:57:21'),
(1246, 'ZAYENI', 'INES', '1246', NULL, '1246', 'Agent', '2026-01-25 11:57:21'),
(1247, 'GHRIBI', 'FIRAS', '1247', NULL, '1247', 'Agent', '2026-01-25 11:57:21'),
(1248, 'AOUINA', 'SIRINE', '1248', NULL, '1248', 'Agent', '2026-01-25 11:57:21'),
(1249, 'OUESLETI', 'MARIEM', '1249', NULL, '1249', 'Agent', '2026-01-25 11:57:21'),
(1250, 'SENDA', 'SOUSSI', '1250', NULL, '1250', 'Agent', '2026-01-25 11:57:21'),
(1251, 'BJAOUI BEN', 'MALEK', '1251', NULL, '1251', 'Agent', '2026-01-25 11:57:21'),
(1252, 'KARDAOUI', 'AMIN', '1252', NULL, '1252', 'Agent', '2026-01-25 11:57:21'),
(1253, 'TORKHANI', 'WALID', '1253', NULL, '1253', 'Agent', '2026-01-25 11:57:21'),
(1254, 'HAMDI', 'TARAK', '1254', NULL, '1254', 'Agent', '2026-01-25 11:57:21'),
(1255, 'MDINI', 'ACHREF', '1255', NULL, '1255', 'Agent', '2026-01-25 11:57:21'),
(1256, 'KHMIRI', 'LOUAI', '1256', NULL, '1256', 'Agent', '2026-01-25 11:57:21'),
(1257, 'HAMDAOUI', '?ABDELKRIM', '1257', NULL, '1257', 'Agent', '2026-01-25 11:57:21'),
(1258, 'MALEK', 'SDIRI', '1258', NULL, '1258', 'Agent', '2026-01-25 11:57:21'),
(1259, 'WAHIDA', 'BARHOUMI', '1259', NULL, '1259', 'Agent', '2026-01-25 11:57:21'),
(1260, 'AMEL', 'FERCHICHI', '1260', NULL, '1260', 'Agent', '2026-01-25 11:57:21'),
(1261, 'TOUNES', 'GUEBSI', '1261', NULL, '1261', 'Agent', '2026-01-25 11:57:21'),
(1262, 'AMINE', 'YAHIA', '1262', NULL, '1262', 'Agent', '2026-01-25 11:57:21'),
(2121, 'ggdssdsdgd', 'gdsgdsgsd', '2121', 0, '2121', 'Agent', '2026-01-25 11:57:21'),
(4576, 'hfdhfd', 'fdhdfh', '4576', 65864, '4576', 'Agent', '2026-01-25 11:57:21'),
(6456, 'bbbbbbbbbb', 'hfhfdh', '6456', 0, '6456', 'Agent', '2026-01-25 11:57:21'),
(7154, 'noussair', 'huimli', '7154', 7154, '7154', 'agent', '2026-01-25 11:57:21'),
(7744, 'nouss', 'hui', '7744', 0, '7744', 'technicien', '2026-01-25 11:57:21'),
(12211, 'uuuuuuuuuu', 'uuuuuuuuuu', '12211', 0, '12211', 'Agent', '2026-01-25 11:57:21'),
(35646, 'innouu', 'wation', '35646', 0, '35646', 'technicien', '2026-01-25 11:57:21'),
(45499, 'innou', 'nouss', '45499', 56931120, '45499', 'agent', '2026-01-25 11:57:21'),
(54866, 'hdfhf', '3gdgdsg', '54866', 0, '54866', 'agent', '2026-01-25 11:57:21'),
(84566, 'hfhhdfh', 'gdfg', '84566', 0, '84566', 'technicien', '2026-01-25 11:59:32'),
(456646, 'hdfh', 'hjdfj', '456646', 0, '456646', 'Agent', '2026-01-25 11:57:21'),
(458765, 'teeccccccc', 'teccccccc', '458765', 0, '458765', 'technicien', '2026-01-25 11:57:21'),
(465314, 'yyyyyyyyy', 'yyyyyyyyy', '465314', 57545457, '465314', 'technicien', '2026-01-25 11:57:21'),
(465468, 'gsdgdsg', 'dsggsdg', '465468', 0, '465468', 'agent', '2026-01-25 11:57:21'),
(564664, 'gsg', 'gdsgdsg', '564664', 0, '564664a', 'agent', '2026-01-25 11:57:21'),
(695165, 'gsdgdg', 'sddshdh', '695165', 0, '695165', 'agent', '2026-01-25 11:57:21'),
(741254, 'hdfhh', 'gdfh', '741254', 0, '741254', 'agent', '2026-01-27 08:13:49'),
(5464896, 'dgdfh', 'gsddgs', '5464896', 11111, '5464896', 'agent', '2026-01-26 19:32:31'),
(6548646, 'ooooojjjjj', 'dsgsdgsdg', '6548646', 56931120, '6548646', 'agent', '2026-01-25 11:57:21'),
(8796456, 'hdhfdh', 'hfhhf', '8796456', 0, '8796456', 'technicien', '2026-01-25 11:57:21'),
(25246468, 'marrr', 'barrrr', '25246468', 0, '25246468', 'Agent', '2026-01-25 11:57:21'),
(55555555, 'gg', 'gdgd', '9696', 9696, '9696', 'technicien', '2026-01-25 11:57:21');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=353;

--
-- AUTO_INCREMENT for table `demandemaintenance`
--
ALTER TABLE `demandemaintenance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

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
