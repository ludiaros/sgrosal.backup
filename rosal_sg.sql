-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-08-2021 a las 16:02:23
-- Versión del servidor: 10.4.20-MariaDB
-- Versión de PHP: 8.0.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `rosal_sg`
--
CREATE DATABASE IF NOT EXISTS `rosal_sg` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin;
USE `rosal_sg`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `devices`
--

CREATE TABLE `devices` (
  `uid` char(9) COLLATE utf8_bin NOT NULL,
  `pwd` char(255) COLLATE utf8_bin NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `devices`
--

INSERT INTO `devices` (`uid`, `pwd`, `user_id`, `status`) VALUES
('1l4z-isjd', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 1, 2),
('wxya-in52', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 1, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `job_id` int(11) NOT NULL,
  `internal_code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `internal_reference` varchar(32) COLLATE utf8_bin NOT NULL,
  `job_description` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `price` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `jobs`
--

INSERT INTO `jobs` (`job_id`, `internal_code`, `internal_reference`, `job_description`, `price`) VALUES
(1, 'G28', 'B6', 'ARBOL MILAGROSO B6*6', 26),
(2, 'F65', 'B20', 'TP BISMARKIA B20*25', 0),
(3, 'H69', '', 'BLOQUEO PALMA', 0),
(4, 'F96', 'B10', 'TP BAMBU GUADUILLA B10*10', 160),
(5, 'H38', 'M6', 'EUGENIO M6 X1', 20),
(6, 'G38', 'M14-M20', 'FLOR DEL DESIERTO M14 A M20', 0),
(7, 'F90', 'B10*10-B14*12', 'SIEMBRA Y LLENA PALMA CYCA B10*10-B14*12', 0),
(8, 'G90', 'B11', 'PALMA RAPHY´S B11*11', 0),
(9, 'G34', 'B6', 'SIEMBRA PALMA ROBELLINE B6*6', 0),
(10, 'H83', 'B10-B11', 'SAQUE DE MATERIAL B10*10 y B11*11\r\n', 53),
(11, 'H84', 'B7-B8', 'SAQUE DE MATERIAL B7*6 Y B8*6', 15),
(12, 'H55', 'M14', 'SAQUE DE MATERIAL M14\r\n', 31),
(13, 'H58', 'M6', 'SAQUE DE MATERIAL M6\r\n', 7),
(14, 'B55', 'B6', 'SIEMBRA VERANERA X3 ESQUEJES B6*6', 41),
(15, 'G83', 'M14', 'SIEMBRA CROTO AMARILLO M14 X 3ESQUEJES', 79),
(16, 'H26', 'B10', 'SIEMBRA GINGER  VARIEGADA B10X10 X 1ESQUEJE\r\n', 92),
(17, 'A04', 'B7', 'SIEMBRA ACUARELA O POLKA B7*6\r\n\r\n', 35),
(18, 'H87', 'M14', 'SIEMBRA AGLAONEMA M14 X 1ESQUEJES', 53),
(19, 'F36', 'M14', 'SIEMBRA AGLAONEMA M14 X 3ESQUEJES\r\n\r\n', 92),
(20, 'H88', 'B7', 'SIEMBRA  AMANSA MACHOS B7*6', 21),
(21, 'A11', 'M14', 'SIEMBRA ARALIA ELEGANTISIMA  M14 X 5 ESQUEJES \r\n', 117),
(22, 'B34', 'M6', 'SIEMBRA ARBOL DE LA PROSPERIDAD  M6\r\n', 33),
(23, 'A84', 'M14', 'SIEMBRA ASTROMELIO M14 X 3 ESQUEJES', 110),
(24, 'G46', 'M14', 'SIEMBRA BAMBU COSTOS M14 X 4 ESQUEJES', 79),
(25, 'B32', 'M6', 'SIEMBRA BELLA LAS ONCE Y PORTULACA X3', 60),
(26, 'G57', 'BANDEJA', 'SIEMBRA BESITOS BANDEJA X 1 ESQUEJES\r\n', 62),
(27, 'A18', 'M14', 'SIEMBRA BIGNONIA M14 X 3 ESQUEJES\r\n', 79),
(28, 'A19\r\n', 'M14', 'SIEMBRA BRESMIA M14 X 3 ESQUEJES\r\n', 79),
(29, 'H73', 'M8', 'SIEMBRA CACTUS INGERTO M8\r\n', 57),
(30, 'H89\r\n', 'M6', 'SIEMBRA CACTUS M6\r\n', 58),
(31, 'SALE\r\n', 'B10', 'SIEMBRA CALADIUM PLANTULA B10\r\n', 53),
(32, 'A24', 'B10', 'SIEMBRA CALATHEA (CEBRA, MEDALLON Y PLATEADA) B10X10 ', 92),
(33, 'A30', 'M14', 'SIEMBRA CHEFLERA GOODCAPELLA M14 X 3 ESQUEJES\r\n', 92),
(34, 'H18', 'M6', 'SIEMBRA CHEFLERA MINI M6 X3 ESQUEJES\r\n', 33),
(35, 'H91', 'B15', 'SIEMBRA CHUCHA - DEFINBACHIA B15*16', 252),
(36, 'A37', 'M14', 'SIEMBRA CINTA BAMBU M14 X 3 ESQUEJES\r\n', 81),
(37, 'A39', 'B7', 'SIEMBRA CINTA MALA MADRE B7X6\r\n', 32),
(38, 'A41\r\n', 'M14', 'SIEMBRA COCCINEA MORADA  M14 X 3 ESQUEJES\r\n', 79),
(39, 'H19\r\n', 'M14', 'SIEMBRA CORAL ROJO M14 X 3 ESQUEJES\r\n', 79),
(40, 'H19', 'M14', 'SIEMBRA CORAL ROSADO M14 X 3 ESQUEJES\r\n', 79),
(41, 'A47', 'M14', 'SIEMBRA CORAZON HERIDO M14 X 5 ESQUEJES\r\n', 79),
(42, 'F46', 'M14', 'SIEMBRA CROTO HIBRIDO M14X 3 ESQUEJES ', 79),
(43, 'A52\r\n', 'M14', 'SIEMBRA CROTO VICTORIA  M14 X 3 ESQUEJES\r\n', 79),
(44, 'A53', 'M6', 'SIEMBRA CUPERLY M6 X 3 ESQUEJES\r\n', 24),
(45, 'A54\r\n', 'M6', 'SIEMBRA CUPHEA MORADA Y BLANCA  M6 X 3  ESQUEJES\r\n', 25),
(46, 'A95', 'M14', 'SIEMBRA DE MALLAMYS X 8 ESQUEJES\r\n', 155),
(47, 'H60', 'BANDEJA', 'SIEMBRA DE SEMILLAS PEQUEÑAS-BANDEJA \r\n', 17),
(48, 'G15', 'B10', 'SIEMBRA DÓLAR BATALLA B10X10 X 3 ESQUEJES\r\n', 187),
(49, 'H23', 'B11', 'SIEMBRA DÓLAR GIGANTE B11X11 X 3 ESQUEJES \r\n', 187),
(50, 'G12\r\n', 'B10', 'SIEMBRA DÓLAR JAPONES B10X10 X 3 ESQUEJES\r\n', 187),
(51, 'F35\r\n', 'M6', 'SIEMBRA DURANTA LIMON M6 X 3 ESQUEJES\r\n', 22),
(52, 'A63\r\n', 'M6', 'SIEMBRA FICUS EXOTICO *1 ESQUEJE\r\n', 22),
(53, 'H52\r\n', 'M14', 'SIEMBRA FICUS TRICOLOR - MILITAR X 1 ESQUEJE\r\n', 74),
(54, 'H25\r\n', 'M14', 'SIEMBRA FILODENDRO LIMON M14 X 5 ESQUEJES\r\n', 118),
(55, 'A65\r\n', 'M14', 'SIEMBRA GARZA M14\r\n', 35),
(56, 'A73', 'B10', 'SIEMBRA HELECHO COLA DE PEZ  B10*8\r\n', 88),
(57, 'F99\r\n', 'B10', 'SIEMBRA HELECHO COSTEÑO B10*10\r\n', 88),
(58, 'A74\r\n', 'B10', 'SIEMBRA HELICONIA B10X10 X 1 ESQUEJES\r\n', 49),
(59, 'H74\r\n', 'M6', 'SIEMBRA HOJAS DE PALMA Z M6\r\n', 31),
(60, 'A78', 'B6', 'SIEMBRA HUEVO ALOCACIA B6*6\r\n', 30),
(61, 'B48\r\n', 'M14', 'SIEMBRA HUEVO SPHATOGLOTIS\r\n', 33),
(62, 'G30\r\n', 'M14', 'SIEMBRA IMAN COMUN M14 X 5 ESQUEJES\r\n', 79),
(63, 'H34\r\n', 'M6', 'SIEMBRA IMAN CRESPO M6 X 3 ESQUEJES\r\n', 33),
(64, 'G10\r\n', 'M6', 'SIEMBRA JUNCO M6 X 4 ESQUEJES\r\n', 79),
(65, 'G45\r\n', 'M6', 'SIEMBRA LANTANA AMARILLA M6 X 3 ESQUEJES\r\n', 71),
(66, 'A88\r\n', 'M6', 'SIEMBRA LANTANA BLANCA-MORADA-ZAPOTE M6 X 3 ESQUEJES\r\n', 53),
(67, 'A90', 'M14', 'SIEMBRA LENGUA DE DRAGON  M14 X 3 ESQUEJES\r\n', 92),
(68, 'A96', 'M14', 'SIEMBRA MANDEVILA M14 X 3 ESQUEJES', 142),
(69, 'B03', 'B6', 'SIEMBRA NEVADO B6 X 3 ESQUEJES o M6\r\n', 33),
(70, 'G66\r\n', 'M6', 'SIEMBRA PALMA MADAGASCAR M6 X 1 ESQUEJE \r\n', 31),
(71, 'F73\r\n', 'B6', 'SIEMBRA PALMA MANILA X1 UNIDAD SEMILLA B6*6\r\n', 18),
(72, 'G37', 'B6', 'SIEMBRA PALMA PONY B 6*6-MATERA 14\r\n', 18),
(73, 'A80\r\n', '', 'SIEMBRA PALMA SICA HUEVO\r\n', 22),
(74, 'H56\r\n', 'B10', 'SIEMBRA PANDURATA B10*10 X 1 ESQUEJE\r\n', 74),
(75, 'H35\r\n', 'M6', 'SIEMBRA PINO EN ARENA X 1 ESQUEJE \r\n', 25),
(76, 'B25\r\n', 'M6', 'SIEMBRA PINO REPOLLO M6 X 1 ESQUEJES\r\n', 49),
(77, 'H59', 'M14', 'SIEMBRA PLANTULAS\r\n', 33),
(78, 'A05\r\n', 'M14', 'SIEMBRA PLUMOSA X4\r\n', 70),
(79, 'I01\r\n', 'B10', 'SIEMBRA RAMO DE NOVIA B10*10\r\n', 76),
(80, 'G47', 'M6', 'SIEMBRA SALISIFOLIA FICUS M6 X 1 ESQUEJES\r\n', 22),
(81, 'F76\r\n', 'B11', 'SIEMBRA SANSEVIERIA B11 X 1 ESQUEJES\r\n', 46),
(82, 'H16\r\n', 'BANDEJA', 'SIEMBRA SEMILLAS GRANDES \r\n', 13),
(83, 'H53\r\n', 'B10', 'SIEMBRA SPATOGLOTTIS B10X10 X 1 ESQUEJES\r\n', 108),
(84, 'H89\r\n', 'M8', 'SIEMBRA SUCULETA M8\r\n', 58),
(85, 'H36', 'M14', 'SIEMBRA TANGO BLANCO M14 X 3 ESQUEJES\r\n', 79),
(86, 'H32', 'M14', 'SIEMBRA TANGO MORADO M14 X 3 ESQUEJES\r\n', 79),
(87, 'I02', 'M14', 'SIEMBRA TREPADORA LILA X3\r\n', 79),
(88, 'G65', 'M14', 'SIEMBRA TRONCOS DEL DÓLAR BATALLA  Y JAPONES M14 X 3 ESQUEJES \r\n', 145),
(89, 'B51', 'M14', 'SIEMBRA TUMBERGIA M14 X 3 ESQUEJES\r\n', 79),
(90, 'B09', 'B7', 'SIEMBRAPALMA ARECA X40 UNIDADES SEMILLA B7*6\r\n', 50),
(91, 'H75', 'BANDEJA', 'SIEMBRAS HOJAS DE SUCULENTA BANDEJA\r\n', 26),
(92, 'H76', 'M14', 'SIEMBRAS HOJAS LENGUA DE SUEGRA X UNO\r\n', 36),
(93, 'H54', '', 'DESCUENTO DE HORAS/LLEGADA TARDE\r\n', 29260),
(94, 'F56', '', 'DIA AL DESTAJO \r\n', 49349),
(95, 'F78\r\n', '', 'DIA FESTIVO\r\n', 60560),
(96, 'Z02\r\n', '', 'FIN DE SEMANA\r\n', 60560),
(97, 'F57\r\n', '', 'HORA AL DESTAJO \r\n', 5394),
(98, 'Z05\r\n', '', 'HORA FESTIVA DESTAJO\r\n', 5394),
(99, 'H72\r\n', '', 'PATINETA\r\n', 11629),
(100, 'H77\r\n', '', 'SUELDO X INCAPACIDAD\r\n', 29293),
(101, 'H92\r\n', '', 'FIN DE SEMANA PTO VENTA\r\n', 60560),
(102, 'H93\r\n', '', 'HORAS EXTRAS CARGUE\r\n', 5394),
(103, 'B66\r\n', 'B10', 'LLENA B10X10\r\n', 46),
(104, 'B63\r\n', 'B10', 'LLENA B10X8\r\n', 36),
(105, 'B68\r\n', 'B11', 'LLENA B11X11\r\n', 46),
(106, 'B69\r\n', 'B12', 'LLENA B12X12', 55),
(107, 'B74', '516', 'LLENA B16X15', 54),
(108, 'B58\r\n', 'B6', 'LLENA B6X6', 26),
(109, 'B59\r\n', 'B7', 'LLENA B7X6\r\n', 23),
(110, 'B60\r\n', 'B8', 'LLENA B8X6', 23),
(111, 'B65', 'B9', 'LLENA B9X10\r\n', 38),
(112, 'B76\r\n', 'M10', 'LLENA M10\r\n', 15),
(113, 'B77\r\n', 'M12', 'LLENA M12\r\n', 0),
(114, 'B78\r\n', 'M14', 'LLENA M14\r\n', 25),
(115, 'B75\r\n', 'M6', 'LLENA M6 AL 17 JUNTA\r\n', 5),
(116, 'F37\r\n', 'M6', 'LLENA M6-12-15 SEPARADA\r\n', 11),
(117, 'H86\r\n', 'B7', 'TRASPLANTE B7X14\r\n', 81),
(118, 'H49\r\n', 'M14', 'TRASPLANTE AGLAONEMA M14 POR DIVISION\r\n', 142),
(119, 'H51\r\n', 'B10', 'TRASPLANTE AGLAONEMA PERDIZ B10X8 POR DIVISION\r\n', 150),
(120, 'F91\r\n', 'M14', 'TRASPLANTE ANTURIO M14\r\n', 101),
(121, 'F71\r\n', 'M20', 'TRASPLANTE ANTURIO M20 - M18\r\n', 118),
(122, 'B92\r\n', 'B10', 'TRASPLANTE B10X10\r\n', 81),
(123, 'H61\r\n', 'B10', 'TRASPLANTE B10X8\r\n', 81),
(124, 'B93\r\n', 'B11', 'TRASPLANTE B11*11 POR 1 MATERA\r\n', 112),
(125, 'H85\r\n', 'B11', 'TRASPLANTE B11*11 POR 2 MATERA\r\n', 158),
(126, 'B94\r\n', 'B12', 'TRASPLANTE B12X12 POR 1 MATERA\r\n', 110),
(127, 'H46\r\n', 'B12', 'TRASPLANTE B12X12 POR 2 MATERA\r\n', 160),
(128, 'B96\r\n', 'B14', 'TRASPLANTE B14X12\r\n', 138),
(129, 'B96\r\n', 'B14', 'TRASPLANTE B14X13 POR 1 MATERA\r\n', 138),
(130, 'H47', 'B14', 'TRASPLANTE B14X13 POR 2 MATERA AGLAONEMAS\r\n', 219),
(131, 'B97\r\n', 'B14', 'TRASPLANTE B14X14 - B15X14\r\n', 148),
(133, 'C02\r\n', 'B15', 'TRASPLANTE B15X18\r\n', 185),
(134, 'B99\r\n', 'B16', 'TRASPLANTE B16X15\r\n', 170),
(135, 'C03\r\n', 'B18', 'TRASPLANTE B18X18\r\n', 246),
(136, 'C06\r\n', 'B20', 'TRASPLANTE B20X25\r\n', 462),
(137, 'H50\r\n', 'B50', 'TRASPLANTE B50X50 POR 1 ESQUEJE\r\n', 395),
(138, 'C07\r\n', 'B50', 'TRASPLANTE B50X50 POR 2 ESQUEJES\r\n', 531),
(139, 'C08\r\n', 'B60', 'TRASPLANTE B60X60 \r\n', 462),
(140, 'C09\r\n', 'B70', 'TRASPLANTE B70*70\r\n', 662),
(141, 'B83\r\n', 'B7', 'TRASPLANTE B7X6\r\n', 36),
(142, 'B89', 'B8', 'TRASPLANTE B8X14/7X14', 81),
(143, 'B84\r\n', 'B8', 'TRASPLANTE B8X6\r\n', 39),
(144, 'B86\r\n', 'B8', 'TRASPLANTE B8X9\r\n', 84),
(145, 'B90', 'B9', 'TRASPLANTE B9X10\r\n', 81),
(146, 'I06', 'B45', 'TRASPLANTE B45*55', 395),
(147, 'H63\r\n', 'M12', 'TRASPLANTE CACTUS M12 \r\n', 110),
(148, 'H48\r\n', 'B8', 'TRASPLANTE CINTA LIRIOPE  B8X6\r\n', 74),
(149, 'C10\r\n', 'CANASTA', 'TRASPLANTE CNT\r\n', 296),
(150, 'G64\r\n', 'CANASTA', 'TRASPLANTE CNT RECUPERADA \r\n', 370),
(151, 'B79\r\n', 'M12', 'TRASPLANTE M12\r\n', 0),
(152, 'F95', 'M14', 'TRASPLANTE M14\r\n', 67),
(153, 'H37\r\n', 'M20', 'TRASPLANTE M20\r\n', 99),
(154, 'H57\r\n', 'M8', 'TRASPLANTE M8\r\n', 58),
(155, 'G33\r\n', 'B70', 'TRASPLANTE MANILA B70*70\r\n', 0),
(156, 'H62\r\n', 'M18', 'TRASPLANTE PALMA MADAGASCAR M14 A M18\r\n', 98),
(157, 'F40\r\n', 'B10', 'LLENA B10X10\r\n', 57),
(158, 'G67\r\n', 'B10', 'LLENA B10X8\r\n', 46),
(159, 'H81', 'B11', 'LLENA B11X11\r\n', 57),
(160, 'H82\r\n', 'B12', 'LLENA B12X12\r\n', 70),
(161, 'F33\r\n', 'B6', 'LLENA B6X6\r\n', 32),
(162, 'F80\r\n', 'B7', 'LLENA B7X6\r\n', 30),
(163, 'F43\r\n', 'B8', 'LLENA B8X6\r\n', 30),
(164, 'F53\r\n', 'B9', 'LLENA B9X10\r\n', 48),
(165, 'F32\r\n', 'B10', 'TRASPLANTE B10X10\r\n', 102),
(166, 'F89\r\n', 'B11', 'TRASPLANTE B11*11 POR 1 MATERA\r\n', 140),
(167, 'F20\r\n', 'B14', 'TRASPLANTE B14X12\r\n', 172),
(168, 'F98\r\n', 'B14', 'TRASPLANTE B14X15\r\n', 198),
(169, 'F19\r\n', 'B7', 'TRASPLANTE B7X6\r\n', 45),
(170, 'H40\r\n', 'B8', 'TRASPLANTE B8X14', 102),
(171, 'F38\r\n', 'B8', 'TRASPLANTE B8X6\r\n', 49),
(172, 'F54\r\n', 'B9', 'TRASPLANTE B9X10\r\n', 102),
(173, 'I14', 'B10', 'TP BAMBU GUADILLA RCP B10*10\r\n', 186),
(176, 'H95', 'M14', 'SIEMBRA CALANCHOE MEXICANO M14', 33),
(177, 'I13', '', 'REGADA DE BALASTRO\r\n', 51750),
(178, 'I04', 'B14', 'TRANSPLANTE B14*14 X 2 MATERAS', 185),
(179, 'I09', 'B8', 'TRANSPLANTE B8*9 RCP', 105),
(180, 'I05', 'B70', 'TRANSPLANTE B70*50\r\n', 518),
(181, 'H98', 'M6', 'SIEMBRA PALMA BELLA SEMILLA M6\r\n', 25),
(182, 'I07', 'M7', 'TP CACTUS M7\r\n', 58),
(183, 'H97', 'M6', 'SIEMBRA AROMATICAS M6', 25),
(184, 'I03', 'M14', 'SIEMBRA BAMBU GUADUILLA M14 semi\r\n', 110),
(186, 'I11', '', 'LAVADO DE PLASTICOS LARGO 50MTS\r\n', 20700),
(187, 'I10', '', 'LAVADO DE PLASTICOS CORTO 35 MTS\r\n', 15525),
(188, 'I12', '', 'LAVADO DE PLASTICOS SEMILLEROS\r\n', 10350),
(189, '0', '', 'RCP BAMBOO 10*10\r\n', 174),
(190, 'H80\r\n', '', 'AMARRADA DE POSTES X1\r\n', 1035),
(191, 'G81\r\n', '', 'AMARRADA DE POSTES X2\r\n', 2070),
(192, 'H42\r\n', '', 'ARREGLO DE MESAS/EMPAREJADA\r\n', 0),
(193, 'H69', '', 'BLOQUEOS\r\n', 4652),
(194, 'F31\r\n', '', 'BULTOS DE GALLINAZA\r\n', 110),
(195, 'G32\r\n', '', 'CAMINO DE PT CON EMPAREJADA\r\n', 3722),
(196, 'G74\r\n', '', 'COCIDA DE SARAN X METRO \r\n', 349),
(197, 'F42\r\n', '', 'DESCARGE DECASCASCARILLA X PERSONA\r\n', 18607),
(198, 'G09\r\n', '', 'DESHIERBA DE MESAS POR METRO\r\n', 0),
(199, 'G94\r\n', '', 'ELABORAR MESAS EN PT\r\n', 2558),
(200, 'H71\r\n', '', 'EMPACADA DE GRAVA\r\n', 247),
(201, 'H67\r\n', '', 'FUNDIDA DE POSTES LARGOS HUECOS DE 30*80 \r\n', 6978),
(202, 'G77\r\n', '', 'FUNDIDA DE TEMPLETE CON AMARRA HUECO DE 30*80\r\n', 4652),
(203, 'G87\r\n', '', 'FUNDIDA PATAS DE POSTES\r\n', 3721),
(204, 'C19\r\n', '', 'HUECOS DE 60*20\r\n', 1744),
(205, 'C20\r\n', '', 'HUECOS DE 90*30\r\n', 3489),
(206, 'G44\r\n', '', 'LIMPIEZA DE PISO/ MUY SUCIO\r\n', 233),
(207, 'H78\r\n', '', 'LIMPIEZA DE SANJON SACANDO BARRO\r\n', 233),
(208, 'H79', '', 'LIMPIEZA DE SANJON SIN BOTAR BARRO \r\n', 116),
(209, 'G25\r\n', '', 'LLENA BOLSA CASCARILLA DE PINO \r\n', 132),
(210, 'G19\r\n', '', 'LLENA BOLSA DE CAPOTE\r\n', 106),
(211, 'C28\r\n', '', 'LLENA BOLSA DE CASCARILLA\r\n', 99),
(212, 'C13\r\n', '', 'LLENA BOLSA DE TIERRA\r\n', 105),
(213, 'F82\r\n', '', 'LLENA BULTO CASCARA DE PINO\r\n', 418),
(214, 'G18\r\n', '', 'LLENA BULTO DE CAPOTE\r\n', 157),
(215, 'G20\r\n', '', 'LLENA BULTO DE CASCARILLA\r\n', 217),
(216, 'C11\r\n', '', 'LLENA BULTO DE TIERRA\r\n', 263),
(217, 'C12\r\n', '', 'LLENA MEDIO BULTO TIERRA \r\n', 157),
(218, 'F81\r\n', '', 'PARRILLA PARA PT\r\n', 393),
(219, 'G88\r\n', '', 'PLAQUETA PLANCHON\r\n', 2558),
(220, 'C23\r\n', '', 'SANJON DE 10 ANCHO X 15 HONDO\r\n', 291),
(221, 'G73\r\n', '', 'TEMPLADA CUERDA DE TEMPLETE \r\n', 4652),
(222, 'H68\r\n', '', 'TEMPLADA DE CUERDA LARGA DE LADO A LADO\r\n', 13955),
(223, 'G76\r\n', '', 'TEMPLETE FUNDIDA\r\n', 4140),
(224, 'G80\r\n', '', 'TUTORES \r\n', 116),
(225, 'H70\r\n', '', 'VACIADA DE PACAS\r\n', 116),
(226, 'H96', 'B6', 'SIEMBRA EVANO B6*6', 12),
(227, 'H99', 'M14', 'SIEMBRA PALMA BELLA PLANTULA X3 ', 52),
(228, 'I08', 'M6-M14', 'TRASPLANTE PALMA MADAGASCAR M6 A M14 ', 86),
(229, 'F98', 'B14', 'TRASPLANTE 14*14 RCP ', 185);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `route_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sending_date` datetime NOT NULL,
  `content_type` varchar(8) NOT NULL,
  `content` text NOT NULL,
  `last_sync` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modules`
--

CREATE TABLE `modules` (
  `module_id` int(11) NOT NULL,
  `module` varchar(50) COLLATE utf8_bin NOT NULL,
  `path` varchar(50) COLLATE utf8_bin NOT NULL,
  `file` varchar(50) COLLATE utf8_bin NOT NULL,
  `icon` varchar(25) COLLATE utf8_bin NOT NULL,
  `shortname` varchar(15) COLLATE utf8_bin NOT NULL,
  `name` varchar(25) COLLATE utf8_bin NOT NULL,
  `description` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `access_to` varchar(128) COLLATE utf8_bin NOT NULL,
  `visible_to` varchar(128) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `modules`
--

INSERT INTO `modules` (`module_id`, `module`, `path`, `file`, `icon`, `shortname`, `name`, `description`, `access_to`, `visible_to`) VALUES
(1, 'permissions', 'permissions', 'Controllers/Permissions.php', 'fa-lock', 'Permisos', 'Permisos', '', 'devel,sysadmin', 'devel,sysadmin'),
(2, 'users', 'users', 'Controllers/Users.php', 'fa-users', 'Usuarios', 'Usuarios', '', 'devel,sysadmin', 'devel,sysadmin'),
(3, 'workers', 'workers', 'Controllers/Workers.php', 'fa-hard-hat', 'Empleados', 'Empleados', '', 'devel,sysadmin', 'devel,sysadmin'),
(4, 'supplies', 'supplies', 'Controllers/Supplies.php', 'fa-toolbox', 'Insumos', 'Insumos', '', 'devel,supervisor,sysadmin', 'devel,supervisor,sysadmin'),
(5, 'plants', 'plants', 'Controllers/Plants.php', 'fa-seedling', 'Plantas', 'Plantas', '', 'devel,sysadmin', 'devel,sysadmin'),
(6, 'tasks', 'tasks', 'Controllers/Tasks.php', 'fa-tasks', 'Planillas', 'Planillas', '', 'devel,supervisor', 'devel,supervisor'),
(7, 'reports', 'reports', 'Controllers/Reports.php', 'fa-chart-bar', 'Reportes', 'Reportes', '', 'devel,supervisor', 'devel,supervisor'),
(8, 'payroll', 'payroll', 'Controllers/Payroll.php', 'fa-file-invoice-dollar', 'Nómina', 'Nómina', '', 'devel,accountant', 'devel,accountant');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `module_actions`
--

CREATE TABLE `module_actions` (
  `action_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `action` varchar(15) COLLATE utf8_bin NOT NULL,
  `action_path` varchar(75) COLLATE utf8_bin NOT NULL,
  `action_icon` varchar(20) COLLATE utf8_bin NOT NULL,
  `action_class` varchar(25) COLLATE utf8_bin NOT NULL,
  `action_title` varchar(50) COLLATE utf8_bin NOT NULL,
  `type` varchar(10) COLLATE utf8_bin NOT NULL,
  `if_status` varchar(15) COLLATE utf8_bin NOT NULL,
  `action_access_to` varchar(128) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `module_actions`
--

INSERT INTO `module_actions` (`action_id`, `module_id`, `action`, `action_path`, `action_icon`, `action_class`, `action_title`, `type`, `if_status`, `action_access_to`) VALUES
(1, 1, 'enable', '', '', '', '', 'global', '', 'devel'),
(2, 1, 'disable', '', '', '', '', 'global', '', 'devel'),
(3, 2, 'add', 'return $path.\'/add/user\';', 'fa-user-plus', 'action global add', 'Nuevo usuario', 'global', '', 'devel,sysadmin'),
(4, 2, 'edit', 'return $path.\'/edit/\'.$user[\'user_data_id\'];', 'fa-edit', 'action card edit', 'Editar usuario', 'card', '1,2,3', 'devel,sysadmin'),
(5, 2, 'enable', 'return $path.\'/enable/\'.$user[\'user_data_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar cuenta de usuario', 'card', '1', 'devel,sysadmin'),
(6, 2, 'disable', 'return $path.\'/disable/\'.$user[\'user_data_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar cuenta de usuario', 'card', '2', 'devel,sysadmin'),
(7, 2, 'view', 'return $path.\'/view/\'.$user[\'user_data_id\'];', 'fa-eye', 'action card view', 'Ver datos de usuario', 'card', '0,1,2,3', 'devel,sysadmin'),
(8, 3, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action global add', 'Nuevo empleado', 'global', '', 'devel,sysadmin'),
(9, 3, 'edit', 'return $path.\'/edit/\'.$worker[\'user_data_id\'];', 'fa-edit', 'action card edit', 'Editar datos de empleado', 'card', '1,2,3', 'devel,sysadmin'),
(10, 3, 'enable', 'return $path.\'/enable/\'.$worker[\'user_data_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar empleado', 'card', '1', 'devel,sysadmin'),
(11, 3, 'disable', 'return $path.\'/disable/\'.$worker[\'user_data_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar empleado', 'card', '2', 'devel,sysadmin'),
(12, 3, 'view', 'return $path.\'/view/\'.$worker[\'user_data_id\'];', 'fa-eye', 'action card view', 'Ver datos de empleado', 'card', '1,2,3', 'devel,sysadmin'),
(13, 5, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action global add', 'Nueva planta', 'global', '', 'devel,sysadmin'),
(14, 5, 'enable', 'return $path.\'/enable/\'.$plant[\'plant_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar planta', 'card', '0', 'devel'),
(15, 5, 'disable', 'return $path.\'/disable/\'.$plant[\'plant_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar planta', 'card', '0', 'devel'),
(16, 5, 'view', 'return $path.\'/view/\'.$plant[\'plant_id\'];', 'fa-eye', 'action card view', 'Ver planta', 'card', '1,2,3', 'devel,sysadmin'),
(17, 6, 'add', 'return $path.\'/add\';', 'fa-stopwatch', 'action global add', 'Nuevo registro de destajo', 'global', '', 'devel,supervisor'),
(18, 6, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Configurar labores', 'global', '', 'devel,supervisor'),
(19, 6, 'edit', 'return $path.\'/edit/\'.$task[\'task_id\'];', 'fa-edit', 'action table edit', 'Editar registro de destajo', 'card', '4', 'devel,supervisor'),
(20, 6, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro', 'card', '4', 'devel,supervisor'),
(21, 7, 'pdf', 'return $path.\'/pdf\';', 'fa-file-pdf', 'action global pdf', 'Exportar a PDF', 'global', '', 'devel,supervisor'),
(22, 7, 'xls', 'return $path.\'/xls\';', 'fa-file-excel', 'action global xls', 'Exportar a hoja de cálculo', 'global', '', 'devel,supervisor'),
(23, 7, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro de destajo', 'card', '4,5,6', 'devel,supervisor'),
(24, 8, 'liquidate', 'return $path.\'/liquidate\';', 'fa-money-check-alt', 'action global liquidate', 'Generar nómina', 'global', '', 'devel,accountant'),
(25, 8, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de nómina', 'global', '', 'devel,accountant'),
(26, 8, 'edit', 'return $path.\'/edit/\'.$liquidation[\'user_data_id\'];', 'fa-edit', 'action table edit', 'Editar nómina de empleado', 'card', '0', 'devel'),
(27, 8, 'view', 'return $path.\'/view/\'.$liquidation[\'user_data_id\'];', 'fa-eye', 'action table view', 'Ver resumen de liquidación', 'card', '1', 'devel,accountant');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movements`
--

CREATE TABLE `movements` (
  `movement_id` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `movement_type_id` int(11) NOT NULL,
  `requested_by` int(11) NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `cashbox_id` int(11) NOT NULL,
  `cashbox_id_from_to` int(11) DEFAULT NULL,
  `income` float NOT NULL,
  `outcome` float NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `movements`
--

INSERT INTO `movements` (`movement_id`, `date`, `movement_type_id`, `requested_by`, `approved_by`, `cashbox_id`, `cashbox_id_from_to`, `income`, `outcome`, `status`) VALUES
(1, '2018-12-29 15:38:47', 3, 5, 5, 7, NULL, 10000, 0, 2),
(2, '2018-12-29 15:39:50', 3, 5, 5, 7, 0, 50000, 0, 2),
(3, '2018-12-28 23:00:00', 6, 6, 6, 7, 0, 0, 400, 2),
(4, '2019-02-24 23:00:00', 6, 6, 6, 7, 0, 0, 200, 2),
(5, '2019-03-22 23:00:00', 6, 6, 6, 7, 0, 0, 700, 2),
(6, '2019-05-15 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(7, '2019-06-16 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(8, '2019-06-30 23:00:00', 6, 6, 6, 7, 0, 0, 400, 2),
(9, '2019-07-11 23:00:00', 6, 6, 6, 7, 0, 0, 1300, 2),
(10, '2019-08-13 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(11, '2019-09-27 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(12, '2019-10-08 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(13, '2019-10-18 23:00:00', 6, 6, 6, 7, 0, 0, 1400, 2),
(14, '2019-10-18 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(15, '2019-11-15 23:00:00', 6, 6, 6, 7, 0, 0, 3000, 2),
(16, '2019-11-17 23:00:00', 6, 6, 6, 7, 0, 0, 600, 2),
(17, '2019-11-18 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(18, '2019-11-19 23:00:00', 6, 6, 6, 7, 0, 0, 1200, 2),
(19, '2019-12-21 23:00:00', 6, 6, 6, 7, 0, 0, 900, 2),
(20, '2020-01-05 23:00:00', 6, 6, 6, 7, 0, 0, 400, 2),
(21, '2020-01-27 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(22, '2020-01-31 23:00:00', 6, 6, 6, 7, 0, 0, 300, 2),
(23, '2020-02-13 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(24, '2020-02-17 23:00:00', 6, 6, 6, 7, 0, 0, 600, 2),
(25, '2020-02-18 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(26, '2020-02-25 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(27, '2020-02-25 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(28, '2020-02-25 23:00:00', 6, 6, 6, 7, 0, 0, 1300, 2),
(29, '2020-02-27 23:00:00', 6, 6, 6, 7, 0, 0, 1666.66, 2),
(30, '2020-02-27 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(31, '2020-03-02 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(32, '2020-03-15 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(33, '2020-04-13 23:00:00', 6, 6, 6, 7, 0, 0, 600, 2),
(34, '2020-04-29 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(35, '2020-05-05 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(36, '2020-05-10 23:00:00', 6, 6, 6, 7, 0, 0, 3000, 2),
(37, '2020-05-12 23:00:00', 6, 6, 6, 7, 0, 0, 1500, 2),
(38, '2020-05-15 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(39, '2020-05-17 23:00:00', 6, 6, 6, 7, 0, 0, 600, 2),
(40, '2020-05-18 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(41, '2020-05-19 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(42, '2020-05-19 23:00:00', 6, 6, 6, 7, 0, 0, 2500, 2),
(43, '2020-05-22 23:00:00', 6, 6, 6, 7, 0, 0, 700, 2),
(44, '2020-05-22 23:00:00', 6, 6, 6, 7, 0, 0, 1500, 2),
(45, '2020-05-27 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(46, '2020-05-29 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(47, '2020-06-05 23:00:00', 6, 6, 6, 7, 0, 0, 2500, 2),
(48, '2018-12-29 23:00:00', 7, 6, 6, 7, 0, 260, 0, 2),
(49, '2019-02-25 23:00:00', 7, 6, 6, 7, 0, 140, 0, 2),
(50, '2019-03-23 23:00:00', 7, 6, 6, 7, 0, 685, 0, 2),
(51, '2019-05-16 23:00:00', 7, 6, 6, 7, 0, 1245, 0, 2),
(52, '2019-06-17 23:00:00', 7, 6, 6, 7, 0, 100, 0, 2),
(53, '2019-07-01 23:00:00', 7, 6, 6, 7, 0, 191, 0, 2),
(54, '2019-08-14 23:00:00', 7, 6, 6, 7, 0, 675, 0, 2),
(55, '2019-09-28 23:00:00', 7, 6, 6, 7, 0, 250, 0, 2),
(56, '2019-10-09 23:00:00', 7, 6, 6, 7, 0, 527, 0, 2),
(57, '2019-10-19 23:00:00', 7, 6, 6, 7, 0, 70, 0, 2),
(58, '2019-10-19 23:00:00', 7, 6, 6, 7, 0, 295, 0, 2),
(59, '2019-11-16 23:00:00', 7, 6, 6, 7, 0, 650, 0, 2),
(60, '2019-11-18 23:00:00', 7, 6, 6, 7, 0, 308, 0, 2),
(61, '2019-11-19 23:00:00', 7, 6, 6, 7, 0, 260, 0, 2),
(62, '2019-11-20 23:00:00', 7, 6, 6, 7, 0, 1270, 0, 2),
(63, '2019-12-22 23:00:00', 7, 6, 6, 7, 0, 1065, 0, 2),
(64, '2020-01-06 23:00:00', 7, 6, 6, 7, 0, 388, 0, 2),
(65, '2020-01-28 23:00:00', 7, 6, 6, 7, 0, 540, 0, 2),
(66, '2020-02-01 23:00:00', 7, 6, 6, 7, 0, 305, 0, 2),
(67, '2020-02-14 23:00:00', 7, 6, 6, 7, 0, 1150, 0, 2),
(68, '2020-02-18 23:00:00', 7, 6, 6, 7, 0, 709, 0, 2),
(69, '2020-02-19 23:00:00', 7, 6, 6, 7, 0, 1065, 0, 2),
(70, '2020-02-26 23:00:00', 7, 6, 6, 7, 0, 450, 0, 2),
(71, '2020-02-26 23:00:00', 7, 6, 6, 7, 0, 535, 0, 2),
(72, '2020-02-26 23:00:00', 7, 6, 6, 7, 0, 1180, 0, 2),
(73, '2020-02-28 23:00:00', 7, 6, 6, 7, 0, 200, 0, 2),
(74, '2020-02-28 23:00:00', 7, 6, 6, 7, 0, 630, 0, 2),
(75, '2020-03-03 23:00:00', 7, 6, 6, 7, 0, 525, 0, 2),
(76, '2020-03-16 23:00:00', 7, 6, 6, 7, 0, 650, 0, 2),
(77, '2020-04-14 23:00:00', 7, 6, 6, 7, 0, 650, 0, 2),
(78, '2020-04-30 23:00:00', 7, 6, 6, 7, 0, 1225, 0, 2),
(79, '2020-05-06 23:00:00', 7, 6, 6, 7, 0, 60, 0, 2),
(80, '2020-05-11 23:00:00', 7, 6, 6, 7, 0, 2350, 0, 2),
(81, '2020-05-13 23:00:00', 7, 6, 6, 7, 0, 1270, 0, 2),
(82, '2020-05-16 23:00:00', 7, 6, 6, 7, 0, 160, 0, 2),
(83, '2020-05-18 23:00:00', 7, 6, 6, 7, 0, 480, 0, 2),
(84, '2020-05-19 23:00:00', 7, 6, 6, 7, 0, 300, 0, 2),
(85, '2020-05-20 23:00:00', 7, 6, 6, 7, 0, 420, 0, 2),
(86, '2020-05-20 23:00:00', 7, 6, 6, 7, 0, 620, 0, 2),
(87, '2020-05-23 23:00:00', 7, 6, 6, 7, 0, 85, 0, 2),
(88, '2020-05-23 23:00:00', 7, 6, 6, 7, 0, 750, 0, 2),
(89, '2020-05-28 23:00:00', 7, 6, 6, 7, 0, 120, 0, 2),
(90, '2020-05-30 23:00:00', 7, 6, 6, 7, 0, 700, 0, 2),
(91, '2020-06-10 20:19:44', 7, 6, NULL, 7, NULL, 30, 0, 2),
(92, '2020-06-10 20:36:44', 7, 6, NULL, 7, NULL, 30, 0, 2),
(93, '2020-06-10 20:43:35', 7, 6, NULL, 7, NULL, 50, 0, 2),
(94, '2020-06-10 20:50:14', 7, 6, NULL, 7, NULL, 60, 0, 2),
(95, '2020-06-10 20:52:41', 7, 6, NULL, 7, NULL, 75, 0, 2),
(96, '2020-06-10 20:54:16', 7, 6, NULL, 7, NULL, 250, 0, 2),
(97, '2020-06-10 20:55:01', 7, 6, NULL, 7, NULL, 200, 0, 2),
(98, '2020-06-11 15:17:08', 3, 1, 1, 11, 0, 10000000, 0, 2),
(99, '2020-06-12 21:55:25', 7, 6, NULL, 7, NULL, 30, 0, 2),
(100, '2020-06-12 21:57:43', 7, 6, NULL, 7, NULL, 30, 0, 2),
(101, '2020-06-12 22:00:28', 7, 6, NULL, 7, NULL, 60, 0, 2),
(102, '2020-06-12 22:02:26', 7, 6, NULL, 7, NULL, 80, 0, 2),
(103, '2020-06-12 22:04:28', 7, 6, NULL, 7, NULL, 200, 0, 2),
(104, '2020-06-12 22:04:58', 7, 6, NULL, 7, NULL, 200, 0, 2),
(105, '2020-06-12 23:27:56', 1, 5, 5, 7, NULL, 0, 610, 2),
(106, '2020-06-12 23:28:15', 1, 5, 5, 7, NULL, 0, 37316, 2),
(107, '2020-08-25 22:38:57', 6, 9, 9, 11, NULL, 0, 100, 2),
(108, '2020-08-25 22:43:00', 6, 9, 9, 11, NULL, 0, 100, 2),
(109, '2020-08-26 11:35:14', 7, 9, NULL, 11, NULL, 3, 0, 2),
(110, '2020-08-26 11:41:35', 16, 9, 1, 11, NULL, 0, 10, 2),
(111, '2020-08-26 21:36:16', 6, 9, 9, 11, NULL, 0, 100, 2),
(112, '2020-08-26 21:56:14', 6, 9, 9, 11, NULL, 0, 100, 2),
(113, '2020-08-26 22:10:45', 6, 9, 9, 11, NULL, 0, 100, 2),
(114, '2020-08-26 22:10:53', 6, 9, 9, 11, NULL, 0, 100, 2),
(115, '2020-08-26 22:11:28', 6, 9, 9, 11, NULL, 0, 100, 2),
(116, '2020-08-26 22:11:33', 6, 9, 9, 11, NULL, 0, 100, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movement_types`
--

CREATE TABLE `movement_types` (
  `movement_type_id` int(11) NOT NULL,
  `movement_type_description` varchar(50) COLLATE utf8_bin NOT NULL,
  `movement_max_amount` float NOT NULL,
  `module` varchar(15) COLLATE utf8_bin NOT NULL,
  `can_create` varchar(128) COLLATE utf8_bin NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `movement_types`
--

INSERT INTO `movement_types` (`movement_type_id`, `movement_type_description`, `movement_max_amount`, `module`, `can_create`, `status`) VALUES
(1, 'Reajuste por error de saldo', 1000000000, 'cashbox', 'secretary', 0),
(2, 'Retiro de utilidad', 5000000, 'request', 'associate', 0),
(3, 'Inversi&oacute;n inicial', 1000000000, 'cashbox', 'secretary', 0),
(4, 'Transferencia a caja', 0, '', '', 0),
(5, 'Transferencia desde caja', 0, '', '', 0),
(6, 'Pr&eacute;stamo', 0, '', '', 0),
(7, 'Pago recibido', 0, '', '', 0),
(8, 'Tanqueo de veh&iacute;culo', 20, 'request', 'collector', 0),
(9, 'Reparaci&oacute;n leve de veh&iacute;culo', 100, 'request', 'collector', 0),
(10, 'Papeleria', 500, 'request', 'collector', 0),
(11, 'Refrigerio', 10, 'request', 'collector', 0),
(12, 'Inversion en ruta (egreso)', 0, '', '', 0),
(13, 'Inversion en ruta (ingreso)', 0, '', '', 0),
(14, 'PrÃ©stamo cancelado', 1000000000, 'loan', 'secretary', 0),
(15, 'Compra de moto', 10000, 'request', 'collector', 0),
(16, 'Gastos varios', 10000, 'request', 'collector', 0),
(17, 'Alquiler de casa', 10000, 'request', 'collector', 0),
(18, 'Salario ayudante', 1000, 'request', 'collector', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payroll_others`
--

CREATE TABLE `payroll_others` (
  `parameter_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL,
  `day` date NOT NULL,
  `parameter_description` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `value` float NOT NULL,
  `modifier` tinyint(4) NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `payroll_others`
--

INSERT INTO `payroll_others` (`parameter_id`, `worker_id`, `day`, `parameter_description`, `value`, `modifier`, `created_by`, `creation_date`, `status`) VALUES
(1, 9, '2021-07-29', 'Reajuste', 148550, -1, 1, '2021-07-29 21:32:11', 7),
(2, 11, '2021-07-29', 'Reajuste', 23300, 1, 1, '2021-07-29 21:32:11', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payroll_parameters`
--

CREATE TABLE `payroll_parameters` (
  `parameter_id` int(11) NOT NULL,
  `parameter_description` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `value` float NOT NULL,
  `modifier` tinyint(4) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `payroll_parameters`
--

INSERT INTO `payroll_parameters` (`parameter_id`, `parameter_description`, `value`, `modifier`, `status`) VALUES
(1, 'Consignación banco', 471000, -1, 7),
(2, 'Seguridad social', 62000, -1, 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plants`
--

CREATE TABLE `plants` (
  `plant_id` int(11) NOT NULL,
  `category` varchar(50) COLLATE utf8_bin NOT NULL,
  `scientific_name` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `common_name` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `photo` varchar(50) COLLATE utf8_bin NOT NULL,
  `comments` varchar(50) COLLATE utf8_bin NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` smallint(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `plants`
--

INSERT INTO `plants` (`plant_id`, `category`, `scientific_name`, `common_name`, `photo`, `comments`, `created_by`, `creation_date`, `status`) VALUES
(1, '', '', '- Sin definir -', '', '', 0, '0000-00-00 00:00:00', 2),
(2, 'Planta de interior', 'Anthurium andreanum', 'Anturio rojo', 'uploads/flores-de-anthurium-andreanum.jpg', '', 0, '0000-00-00 00:00:00', 2),
(3, 'Planta de interior', 'Cordyline Australis', 'Cinta', 'uploads/L76UYHYCLLOQWMJW3Q5ZSAFY5M.webp', '', 0, '0000-00-00 00:00:00', 2),
(4, 'Planta de exterior', 'Cyclamen persicum', 'Violeta alpina', 'uploads/violeta_alpina.jpg', '', 0, '0000-00-00 00:00:00', 2),
(5, 'Arbusto', 'Plumeria alba', 'Amancayo', 'uploads/Amancayo.jpg', '', 0, '0000-00-00 00:00:00', 2),
(7, 'Planta de exterior', 'Mirabilis jalapa', 'Clavellina', 'uploads/941188231aefe401b4bf5a3241229b42.jpg', '', 0, '0000-00-00 00:00:00', 2),
(8, 'Planta de exterior', 'Primula acaulis', 'Primavera', 'uploads/primula.jpg', '', 0, '0000-00-00 00:00:00', 2),
(9, 'Arbusto', 'Schefflera arboricola', 'Cheflera enana', 'uploads/5959cheflera.jpg', '', 1, '2021-07-29 20:21:58', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(25) COLLATE utf8_bin DEFAULT NULL,
  `role_description` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `default_path` varchar(25) COLLATE utf8_bin NOT NULL,
  `role_icon` varchar(15) COLLATE utf8_bin NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`, `role_description`, `default_path`, `role_icon`, `status`) VALUES
(1, 'devel', 'Development', 'users', 'fa-unlock-alt', 2),
(2, 'sysadmin', 'Sistemas', 'users', 'fa-wrench', 2),
(3, 'accountant', 'Contabilidad', 'payroll', 'fa-th-list', 2),
(4, 'supervisor', 'Supervisor', 'tasks', 'fa-search', 2),
(10, 'worker', 'Trabajador', 'reports', 'fa-hard-hat', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `status_descriptions`
--

CREATE TABLE `status_descriptions` (
  `status` int(11) NOT NULL,
  `description` varchar(25) COLLATE utf8_bin NOT NULL,
  `module` varchar(15) COLLATE utf8_bin NOT NULL,
  `icon` varchar(25) COLLATE utf8_bin NOT NULL,
  `class` varchar(10) COLLATE utf8_bin NOT NULL,
  `title` varchar(25) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `status_descriptions`
--

INSERT INTO `status_descriptions` (`status`, `description`, `module`, `icon`, `class`, `title`) VALUES
(0, 'Bloqueado', 'users,workers', 'fa-lock', '', 'Registro inalterable'),
(1, 'Inactivo', 'users,workers', 'fa-ban', 'disabled', 'Registro inactivo'),
(2, 'Activo', 'users,workers', 'fa-check-circle', 'enabled', 'Registro activo'),
(3, 'Alerta', 'users,workers', 'fa-exclamation-triangle', 'warning', 'Registro en alerta'),
(4, 'Labor ingresada', 'tasks', 'fa-exclamation-triangle', 'warning', 'Labor ingresada'),
(5, 'Labor liquidada', 'tasks', 'fa-play-circle', 'enabled', 'Labor liquidada'),
(7, 'Parámetro fijo', 'parameters', 'fa-check-circle', 'enabled', 'Parámetro nómina fijo'),
(8, 'Parámetro temporal', 'parameters', 'fa-clock', 'warning', 'Parámetro nómina temporal'),
(9, 'Parámetro inactivo', 'parameters', 'fa-ban', 'inactive', 'Parámetro nómina inactivo'),
(10, 'Pago pendiente', '', 'fa-exclamation-triangle', 'warning', 'Pago pendiente'),
(11, 'Pago atrasado', '', 'fa-check-circle', 'disabled', 'Pago atrasado'),
(12, 'Pago recibido', '', 'fa-check-circle', 'enabled', 'Pago recibido'),
(13, 'Pago a revisar', '', 'fa-exclamation-triangle', 'disabled', 'Pago a revisar');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tasks`
--

CREATE TABLE `tasks` (
  `task_id` int(11) NOT NULL,
  `day` date NOT NULL,
  `worker_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `plant_id` int(11) NOT NULL,
  `seccion` int(11) NOT NULL,
  `lote` int(11) NOT NULL,
  `mesa` int(11) NOT NULL,
  `cantidad_ingresada` varchar(50) COLLATE utf8_bin NOT NULL,
  `cantidad_unidades` float NOT NULL,
  `precio_unidad` float NOT NULL,
  `observations` varchar(128) COLLATE utf8_bin NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `update_date` datetime DEFAULT NULL,
  `status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `tasks`
--

INSERT INTO `tasks` (`task_id`, `day`, `worker_id`, `job_id`, `plant_id`, `seccion`, `lote`, `mesa`, `cantidad_ingresada`, `cantidad_unidades`, `precio_unidad`, `observations`, `created_by`, `creation_date`, `update_date`, `status`) VALUES
(1, '2021-07-19', 11, 12, 2, 1, 1, 1, '8*50+32', 432, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 20:55:22', 4),
(2, '2021-07-19', 12, 12, 2, 1, 1, 2, '8*50+48', 448, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:08:48', 4),
(3, '2021-07-19', 13, 12, 2, 1, 1, 3, '9*50+37', 487, 150, '', 1, '2021-07-22 09:12:34', '2021-07-29 21:07:22', 4),
(4, '2021-07-19', 14, 12, 2, 1, 1, 4, '9*50+27', 477, 100, '', 1, '2021-07-22 09:13:24', NULL, 4),
(5, '2021-07-19', 15, 8, 2, 1, 1, 5, '8*50+39', 439, 150, '', 1, '2021-07-22 09:14:16', '2021-07-29 21:32:11', 5),
(6, '2021-07-19', 16, 8, 2, 1, 1, 6, '9*50+46', 496, 150, '', 1, '2021-07-22 09:15:12', NULL, 4),
(7, '2021-07-19', 17, 2, 2, 1, 1, 7, '9*50+20', 470, 150, '', 1, '2021-07-22 09:16:12', '2021-07-29 21:32:11', 5),
(8, '2021-07-19', 18, 2, 2, 1, 1, 8, '8*50+30', 430, 150, '', 1, '2021-07-22 09:17:24', NULL, 4),
(9, '2021-07-19', 19, 12, 3, 1, 2, 1, '9*50+48', 498, 100, '', 1, '2021-07-23 09:17:05', NULL, 4),
(10, '2021-07-19', 20, 12, 3, 1, 2, 2, '8*50+40', 440, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(11, '2021-07-19', 21, 12, 3, 1, 2, 3, '9*50+43', 493, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(12, '2021-07-19', 22, 12, 3, 1, 2, 4, '8*50+12', 412, 100, '', 1, '2021-07-23 09:20:25', NULL, 4),
(13, '2021-07-20', 11, 8, 3, 1, 2, 5, '8*50+49', 449, 150, '', 1, '2021-07-23 09:21:31', '2021-07-29 20:55:22', 4),
(14, '2021-07-20', 12, 8, 3, 1, 2, 6, '9*50+34', 484, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 21:08:48', 4),
(15, '2021-07-20', 13, 2, 3, 1, 2, 7, '9*50+3', 453, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:07:22', 4),
(16, '2021-07-20', 14, 2, 3, 1, 2, 8, '9*50+1', 451, 150, '', 1, '2021-07-22 09:12:34', NULL, 4),
(17, '2021-07-20', 15, 12, 4, 1, 3, 1, '9*50+44', 494, 100, '', 1, '2021-07-22 09:13:24', '2021-07-29 21:32:11', 5),
(18, '2021-07-20', 16, 12, 4, 1, 3, 2, '9*50+31', 481, 150, '', 1, '2021-07-23 09:22:21', NULL, 4),
(19, '2021-07-20', 17, 12, 4, 1, 3, 3, '8*50+43', 443, 150, '', 1, '2021-07-23 09:23:11', '2021-07-29 21:32:11', 5),
(20, '2021-07-20', 18, 12, 4, 1, 3, 4, '9*50+44', 494, 150, '', 1, '2021-07-23 09:24:52', NULL, 4),
(21, '2021-07-20', 19, 8, 4, 1, 3, 5, '9*50+2', 452, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(22, '2021-07-20', 20, 8, 4, 1, 3, 6, '8*50+45', 445, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(23, '2021-07-20', 21, 2, 4, 1, 3, 7, '9*50+46', 496, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(24, '2021-07-20', 22, 2, 4, 1, 3, 8, '8*50+28', 428, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(25, '2021-07-20', 12, 8, 3, 1, 2, 6, '-4', -4, 150, 'Reposicion de plantas muertas por mal trasplante', 1, '2021-07-22 09:18:24', '2021-07-29 21:08:48', 4),
(26, '2021-07-20', 16, 8, 5, 1, 1, 6, '-2', -2, 150, 'Reposicion de plantas muertas por mal trasplante', 1, '2021-07-22 09:18:24', NULL, 4),
(27, '2021-07-21', 11, 8, 3, 1, 2, 5, '9*50+21', 471, 150, '', 1, '2021-07-23 09:21:31', '2021-07-29 20:55:22', 4),
(28, '2021-07-21', 12, 8, 3, 1, 2, 6, '8*50+48', 448, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 21:08:48', 4),
(29, '2021-07-21', 13, 2, 3, 1, 2, 7, '8*50+23', 423, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:07:22', 4),
(30, '2021-07-21', 14, 2, 3, 1, 2, 8, '9*50+4', 454, 150, '', 1, '2021-07-22 09:12:34', NULL, 4),
(31, '2021-07-21', 15, 12, 4, 1, 3, 1, '9*50+33', 483, 100, '', 1, '2021-07-22 09:13:24', '2021-07-29 21:32:11', 5),
(32, '2021-07-21', 16, 12, 4, 1, 3, 2, '9*50+46', 496, 150, '', 1, '2021-07-23 09:22:21', NULL, 4),
(33, '2021-07-21', 17, 12, 4, 1, 3, 3, '9*50+26', 476, 150, '', 1, '2021-07-23 09:23:11', '2021-07-29 21:32:11', 5),
(34, '2021-07-21', 18, 12, 4, 1, 3, 4, '9*50+33', 483, 150, '', 1, '2021-07-23 09:24:52', NULL, 4),
(35, '2021-07-21', 19, 8, 4, 1, 3, 5, '8*50+2', 402, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(36, '2021-07-21', 20, 8, 4, 1, 3, 6, '8*50+45', 445, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(37, '2021-07-21', 21, 2, 4, 1, 3, 7, '8*50+38', 438, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(38, '2021-07-21', 22, 2, 4, 1, 3, 8, '8*50+20', 420, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(39, '2021-07-22', 11, 8, 3, 1, 2, 5, '8*50+45', 445, 150, '', 1, '2021-07-23 09:21:31', '2021-07-29 20:55:22', 4),
(40, '2021-07-22', 12, 8, 3, 1, 2, 6, '8*50+21', 421, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 21:08:48', 4),
(41, '2021-07-22', 13, 2, 3, 1, 2, 7, '9*50+46', 496, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:07:22', 4),
(42, '2021-07-22', 14, 2, 3, 1, 2, 8, '8*50+37', 437, 150, '', 1, '2021-07-22 09:12:34', NULL, 4),
(43, '2021-07-22', 15, 12, 4, 1, 3, 1, '8*50+44', 444, 100, '', 1, '2021-07-22 09:13:24', '2021-07-29 21:32:11', 5),
(44, '2021-07-22', 16, 12, 4, 1, 3, 2, '8*50+3', 403, 150, '', 1, '2021-07-23 09:22:21', NULL, 4),
(45, '2021-07-22', 17, 12, 4, 1, 3, 3, '9*50+19', 469, 150, '', 1, '2021-07-23 09:23:11', '2021-07-29 21:32:11', 5),
(46, '2021-07-22', 18, 12, 4, 1, 3, 4, '8*50+38', 438, 150, '', 1, '2021-07-23 09:24:52', NULL, 4),
(47, '2021-07-22', 19, 8, 4, 1, 3, 5, '8*50+14', 414, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(48, '2021-07-22', 20, 8, 4, 1, 3, 6, '8*50+28', 428, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(49, '2021-07-22', 21, 2, 4, 1, 3, 7, '8*50+4', 404, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(50, '2021-07-22', 22, 2, 4, 1, 3, 8, '8*50+37', 437, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(51, '2021-07-23', 11, 8, 3, 1, 2, 5, '8*50+11', 411, 150, '', 1, '2021-07-23 09:21:31', '2021-07-29 20:55:22', 4),
(52, '2021-07-23', 12, 8, 3, 1, 2, 6, '9*50+31', 481, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 21:08:48', 4),
(53, '2021-07-23', 13, 2, 3, 1, 2, 7, '8*50+42', 442, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:07:22', 4),
(54, '2021-07-23', 14, 2, 3, 1, 2, 8, '9*50+17', 467, 150, '', 1, '2021-07-22 09:12:34', NULL, 4),
(55, '2021-07-23', 15, 12, 4, 1, 3, 1, '8*50+47', 447, 100, '', 1, '2021-07-22 09:13:24', '2021-07-29 21:32:11', 5),
(56, '2021-07-23', 16, 12, 4, 1, 3, 2, '9*50+7', 457, 150, '', 1, '2021-07-23 09:22:21', NULL, 4),
(57, '2021-07-23', 17, 12, 4, 1, 3, 3, '9*50+4', 454, 150, '', 1, '2021-07-23 09:23:11', '2021-07-29 21:32:11', 5),
(58, '2021-07-23', 18, 12, 4, 1, 3, 4, '9*50+16', 466, 150, '', 1, '2021-07-23 09:24:52', NULL, 4),
(59, '2021-07-23', 19, 8, 4, 1, 3, 5, '8*50+19', 419, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(60, '2021-07-23', 20, 8, 4, 1, 3, 6, '9*50+29', 479, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(61, '2021-07-23', 21, 2, 4, 1, 3, 7, '8*50+39', 439, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(62, '2021-07-23', 22, 2, 4, 1, 3, 8, '9*50+25', 475, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(63, '2021-07-26', 12, 14, 5, 1, 4, 1, '9*50+17', 467, 100, '', 1, '2021-07-28 09:50:24', '2021-07-29 21:08:48', 4),
(64, '2021-07-26', 14, 13, 5, 1, 4, 2, '9*50+42', 492, 100, '', 1, '2021-07-28 09:51:08', NULL, 4),
(65, '2021-07-26', 19, 13, 5, 1, 4, 3, '8*50+44', 444, 100, '', 1, '2021-07-28 09:51:26', NULL, 4),
(66, '2021-07-26', 13, 13, 5, 1, 4, 4, '9*50+10', 460, 100, '', 1, '2021-07-28 09:52:01', '2021-07-29 21:07:22', 4),
(67, '2021-07-26', 21, 13, 5, 1, 4, 5, '8*50+48', 448, 100, '', 1, '2021-07-28 09:52:12', NULL, 4),
(68, '2021-07-26', 18, 13, 5, 1, 4, 6, '9*50+22', 472, 100, '', 1, '2021-07-28 09:52:24', NULL, 4),
(69, '2021-07-26', 15, 13, 5, 1, 4, 7, '9*50+38', 488, 100, '', 1, '2021-07-28 09:52:33', '2021-07-29 21:32:11', 5),
(70, '2021-07-26', 16, 13, 5, 1, 4, 8, '8*50+39', 439, 100, '', 1, '2021-07-28 09:52:39', NULL, 4),
(71, '2021-07-26', 20, 8, 5, 2, 1, 1, '9*50+7', 457, 100, '', 1, '2021-07-28 09:52:46', NULL, 4),
(72, '2021-07-26', 22, 8, 5, 2, 1, 2, '8*50+31', 431, 150, '', 1, '2021-07-28 09:53:56', NULL, 4),
(73, '2021-07-26', 11, 8, 5, 2, 1, 3, '8*50+32', 432, 150, '', 1, '2021-07-28 09:55:11', '2021-07-29 20:55:22', 4),
(74, '2021-07-26', 17, 8, 5, 2, 1, 4, '9*50+27', 477, 150, '', 1, '2021-07-28 09:55:21', '2021-07-29 21:32:11', 5),
(75, '2021-07-27', 12, 13, 5, 2, 1, 5, '8*50+26', 426, 100, '', 1, '2021-07-28 09:59:35', '2021-07-29 21:08:48', 4),
(76, '2021-07-27', 14, 13, 5, 2, 1, 6, '8*50+30', 430, 100, '', 1, '2021-07-28 09:59:45', NULL, 4),
(77, '2021-07-27', 19, 13, 5, 2, 1, 7, '8*50+44', 444, 100, '', 1, '2021-07-28 09:59:51', NULL, 4),
(78, '2021-07-27', 13, 13, 5, 2, 1, 8, '8*50+17', 417, 100, '', 1, '2021-07-28 09:59:59', '2021-07-29 21:07:22', 4),
(79, '2021-07-27', 21, 13, 5, 2, 2, 1, '9*50+33', 483, 100, '', 1, '2021-07-28 10:00:13', NULL, 4),
(80, '2021-07-27', 18, 13, 5, 2, 2, 2, '9*50+21', 471, 100, '', 1, '2021-07-28 10:00:22', NULL, 4),
(81, '2021-07-27', 15, 13, 5, 2, 2, 3, '8*50+5', 405, 100, '', 1, '2021-07-28 10:00:30', '2021-07-29 21:32:11', 5),
(82, '2021-07-27', 16, 13, 5, 2, 2, 4, '8*50+17', 417, 100, '', 1, '2021-07-28 10:00:37', NULL, 4),
(83, '2021-07-27', 20, 13, 5, 2, 2, 5, '9*50+25', 475, 100, '', 1, '2021-07-28 10:00:43', NULL, 4),
(84, '2021-07-27', 22, 13, 5, 2, 2, 6, '8*50+24', 424, 100, '', 1, '2021-07-28 10:00:49', NULL, 4),
(85, '2021-07-27', 11, 8, 5, 2, 2, 7, '8*50+42', 442, 150, '', 1, '2021-07-28 10:01:02', '2021-07-29 20:55:22', 4),
(86, '2021-07-27', 17, 8, 5, 2, 2, 8, '8*50+38', 438, 150, '', 1, '2021-07-28 10:01:14', '2021-07-29 21:32:11', 5),
(87, '2021-07-28', 11, 14, 7, 2, 3, 1, '8*50+25', 425, 100, '', 1, '2021-07-29 11:16:54', '2021-07-29 20:55:22', 4),
(88, '2021-07-28', 12, 14, 7, 2, 3, 2, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:00', '2021-07-29 21:08:48', 4),
(89, '2021-07-28', 14, 14, 7, 2, 3, 3, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:05', NULL, 4),
(90, '2021-07-28', 19, 14, 7, 2, 3, 4, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:11', NULL, 4),
(91, '2021-07-28', 13, 14, 7, 2, 3, 5, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:16', '2021-07-29 21:07:22', 4),
(92, '2021-07-28', 15, 14, 7, 2, 3, 6, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:22', '2021-07-29 21:32:11', 5),
(93, '2021-07-28', 21, 14, 7, 2, 3, 7, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:28', NULL, 4),
(94, '2021-07-28', 18, 14, 7, 2, 3, 8, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:35', NULL, 4),
(95, '2021-07-28', 16, 9, 7, 2, 4, 1, '8*50+25', 425, 170, '', 1, '2021-07-29 11:17:50', NULL, 4),
(96, '2021-07-28', 20, 9, 7, 2, 4, 2, '8*50+25', 425, 170, '', 1, '2021-07-29 11:18:00', NULL, 4),
(97, '2021-07-28', 22, 9, 7, 2, 4, 3, '8*50+25', 425, 170, '', 1, '2021-07-29 11:18:05', NULL, 4),
(98, '2021-07-28', 17, 9, 7, 2, 4, 4, '8*50+25', 425, 170, '', 1, '2021-07-29 11:18:15', '2021-07-29 21:32:11', 5),
(99, '2021-07-28', 12, 1, 1, 1, 1, 1, '150', 150, 250, 'Prueba', 1, '2021-07-29 19:27:10', '2021-07-29 21:08:48', 4),
(100, '2021-08-03', 11, 1, 1, 1, 1, 1, '10', 10, 1000, 'Testing', 1, '2021-08-03 23:53:56', NULL, 4),
(101, '2021-08-03', 12, 1, 1, 1, 1, 1, '10', 10, 500, 'Test2', 1, '2021-08-03 23:56:08', NULL, 4),
(105, '2021-08-04', 11, 1, 1, 1, 1, 1, '50', 50, 200, 'Test', 1, '2021-08-04 22:38:40', NULL, 4),
(106, '2021-08-04', 12, 12, 2, 1, 1, 1, '20', 20, 1000, 'test', 1, '2021-08-04 23:07:02', NULL, 4),
(107, '2021-08-04', 14, 1, 1, 1, 1, 1, '100', 100, 100, 'ase3', 1, '2021-08-04 23:09:00', NULL, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_accounts`
--

CREATE TABLE `user_accounts` (
  `user_id` int(11) NOT NULL,
  `username` varchar(25) COLLATE utf8_bin NOT NULL,
  `password` char(255) COLLATE utf8_bin NOT NULL,
  `user_data_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `user_accounts`
--

INSERT INTO `user_accounts` (`user_id`, `username`, `password`, `user_data_id`, `role_id`, `status`) VALUES
(1, 'ludiaros', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 1, 1, 0),
(2, 'david', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 2, 2, 2),
(3, 'vivi', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 3, 3, 2),
(4, 'guillermo', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 4, 4, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_data`
--

CREATE TABLE `user_data` (
  `user_data_id` int(11) NOT NULL,
  `document_type` char(4) COLLATE utf8_bin NOT NULL DEFAULT 'C.C.',
  `document_number` varchar(15) COLLATE utf8_bin NOT NULL,
  `name` varchar(50) COLLATE utf8_bin NOT NULL,
  `photo` varchar(100) COLLATE utf8_bin DEFAULT '',
  `phones` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `email` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `creation_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `user_data`
--

INSERT INTO `user_data` (`user_data_id`, `document_type`, `document_number`, `name`, `photo`, `phones`, `email`, `created_by`, `creation_date`, `status`) VALUES
(1, 'C.C.', '1115068427', 'Luis Arias', 'uploads/photo_2021-07-29_20-36-25.jpg', '3174244265', 'ludiaros@outlook.com', 1, '2021-07-19 09:28:10', 2),
(2, 'C.C.', '1001100102', 'David', '', '', '', 1, '2021-07-19 09:29:10', 2),
(3, 'C.C.', '1001100103', 'Vivi', '', '2380099', 'vivi.alvarez@mail.co', 1, '2021-07-19 09:31:15', 2),
(4, 'C.C.', '1001100104', 'Guillermo', '', '3159008070', '', 1, '2021-07-19 09:30:21', 2),
(11, 'C.C.', '94388908', 'Alexander Castro Ramirez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(12, 'C.C.', '8.0221840080919', 'Amilcar Jesus Salcedo Leon', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(13, 'C.C.', '14799657', 'Ancizar Julian Galeano Gallo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(14, 'C.C.', '1112302297', 'Anderson Restrepo Zapata', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(15, 'C.C.', '1112905260', 'Andres Antonio Higuita Gil', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(16, 'C.C.', '1112304110', 'Angel Mauricio Hernandez Daza', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(17, 'C.C.', '1116261678', 'Angela Maria Henao Yate', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(18, 'C.C.', '1114452836', 'Angela Maria Rojas Cardona', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(19, 'C.C.', '14892252', 'Asmed Bermudez Bahamon', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(20, 'C.C.', '1116269492', 'Brayan Habey Torres Rojas', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(21, 'C.C.', '1114118811', 'Carlos Alberto Herrera', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(22, 'C.C.', '930517529042000', 'Carlos Javier Molina Lopez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(23, 'C.C.', '1116267196', 'Carlos Andres Plata Gonzalez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(24, 'C.C.', '94365896', 'Carlos Mario Hurtado Guerra', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(25, 'C.C.', '31794995', 'Caterine Cuspoca Gonzalez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(26, 'C.C.', '1116724884', 'Claudia Lorena Rodriguez Cardona', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(27, 'C.C.', '1010090282', 'Cristhian Camilo Lopez Rico', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(28, 'C.C.', '1116263406', 'Cristian Alejandro Morales Arango', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(29, 'C.C.', '1116263917', 'Cristian Daniel Valencia Ramirez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(30, 'C.C.', '1116733518', 'Cristian Antonio Rios Rios', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(31, 'C.C.', '1112301912', 'Cristian Fernando Gomez Hernandez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(32, 'C.C.', '1116437534', 'Daniel Alberto Betancourt Ocampo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(33, 'C.C.', '94151825', 'Dario De Jesus Madrid Gil', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(34, 'C.C.', '14801984', 'Diego Fernando Quintero Franco', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(35, 'C.C.', '31793086', 'Dirley Johana Delgadillo Gutierrez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(36, 'C.C.', '1115089226', 'Duvan Andres Tigreros Martinez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(37, 'C.C.', '16363829', 'Eduardo Sierra Castaño', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(38, 'C.C.', '1116234070', 'Eloisa Andrea Kant Paredes', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(39, 'C.C.', '1116251166', 'Erika Fernanda Patiño Montoya', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(40, 'C.C.', '94155020', 'Ever Antonio Fajardo Marin', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(41, 'C.C.', '14797754', 'Fabian Arlex Henao Garcia', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(42, 'C.C.', '14800335', 'Fabio Nelson Velasquez Cardona', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(43, 'C.C.', '1116270744', 'Franklyn Cebedeo Ortiz Usuga', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(44, 'C.C.', '1116261725', 'Freider De Jesus Chavez Guaca', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(45, 'C.C.', '1116270576', 'German Antonio Rodriguez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(46, 'C.C.', '1116233761', 'Guillermo Andres Luna Rodriguez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(47, 'C.C.', '14799304', 'Guillermo Andres Ospina Marin', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(48, 'C.C.', '1116245139', 'Gustavo Adolfo Gutierrez Rivillas', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(49, 'C.C.', '1116239217', 'Harrison Tangarife Rivillas', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(50, 'C.C.', '1053860229', 'Henyer Olmedo Guzman Osorio', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(51, 'C.C.', '14799422', 'Ismael Rodriguez Velez ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(52, 'C.C.', '94160013', 'Jaime Ceballo Arias', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(53, 'C.C.', '1116724190', 'Javier Anderson Duque Valencia', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(54, 'C.C.', '1116260916', 'Jhon Edinson Gonzalez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(55, 'C.C.', '1113675072', 'Jhoiner Andres Garcia Quintero', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(56, 'C.C.', '1112794899', 'Jhon Fredy Diaz Rodriguez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(57, 'C.C.', '1112302242', 'Jhon Javer Saenz Sepulveda', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(58, 'C.C.', '1116254100', 'Jhonatan Alexander Perez Londoño', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(59, 'C.C.', '1053786380', 'Jhonatan Garcia Oviedo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(60, 'C.C.', '1003090682', 'Jhonatan Ramirez Guerrero', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(61, 'C.C.', '1116249236', 'Jose Abelardo Ocampo Vasquez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(62, 'C.C.', '4742212', 'Jose Enrique Zuñiga Cuellar', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(63, 'C.C.', '94191943', 'Jose Fredy Rios Ocampo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(64, 'C.C.', '14797615', 'Jose Manuel Moreno Rios', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(65, 'C.C.', '1059700351', 'Jose Wilmar Castillo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(66, 'C.C.', '1116255345', 'Juan David Betancourt Torres', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(67, 'C.C.', '1116281424', 'Juan David Morales Pulgarin', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(68, 'C.C.', '1112101151', 'Julian Steven Gomez Ceballos', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(69, 'C.C.', '1115065151', 'July Andrea Bernal Ayala', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(70, 'C.C.', '1116276348', 'Katherine Sanchez Gutierrez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(71, 'C.C.', '1116280479', 'Leider Vinazco Morales', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(72, 'C.C.', '1112300286', 'Leidy Juliana Calle Calero', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(73, 'C.C.', '1007178493', 'Leidy Johana Yonda Guetio', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(74, 'C.C.', '1192735393', 'Leidy Yulianna Salazar Bocanegra', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(75, 'C.C.', '1116259640', 'Leonardo Cardenas Varela', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(76, 'C.C.', '94393615', 'Leonardo Fabio Ruiz Marin', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(77, 'C.C.', '94152320', 'Leonardo Rodriguez Velez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(78, 'C.C.', '66723475', 'Lucila Guerra Escobar', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(79, 'C.C.', '16367716', 'Luis Alberto Guerra Escobar', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(80, 'C.C.', '6446481', 'Luis Alberto Rojas Hoyos', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(81, 'C.C.', '1116274750', 'Luis David Valenzuela Osorio', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(82, 'C.C.', '2679297', 'Luis Fernando Aguirre Ramirez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(83, 'C.C.', '1116256390', 'Luis Fernando Hurtado Rodriguez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(84, 'C.C.', '16368895', 'Luis Fernando Melo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(85, 'C.C.', '4133530', 'Luis Jesus Barrera Jejen', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(86, 'C.C.', '15963010', 'Luis Miguel Ramirez Cardenas', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(87, 'C.C.', '1116725681', 'Luisa Maria Cardona Cardona', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(88, 'C.C.', '1116265242', 'Manuel Fernando Melo Hernandez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(89, 'C.C.', '66718674', 'Maria Angela Rodriguez Perlaza', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(90, 'C.C.', '1192890321', 'Miguel Angel Bedoya Carmona', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(91, 'C.C.', '1116264037', 'Miguel Angel Mellizo Gutierrez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(92, 'C.C.', '14889641', 'Milton Bermudez Bahamon', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(93, 'C.C.', '1116274056', 'Monica Andres Castro Unas', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(94, 'C.C.', '1018452327', 'Nelson Steve Salazar Cuesta', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(95, 'C.C.', '1116248354', 'Oscar Eduardo Mellizo Garcia', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(96, 'C.C.', '94145143', 'Oscar Hernando Rodriguez Cardona', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(97, 'C.C.', '1116274072', 'Oscar Julian Quintero Franco', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(98, 'C.C.', '1116249833', 'Paola Andrea Vallejo Lopez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(99, 'C.C.', '16363715', 'Pedro Antonio Pinilla Diaz', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(100, 'C.C.', '14801438', 'Ricardo Andres Marin Ramirez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(101, 'C.C.', '14800089', 'Roberto Carlos Rios Renteria', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(102, 'C.C.', '1116264476', 'Ruben Dario Hernandez Montenegro', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(103, 'C.C.', '1112103345', 'Ruben Dario Ortiz Baquero', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(104, 'C.C.', '14797260', 'Rubiel Antonio Gomez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(105, 'C.C.', '1116273798', 'Sebastian Maldonado Agudelo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(106, 'C.C.', '14795338', 'Silvio Oviedo Garcia', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(107, 'C.C.', '1112103423', 'Stephanie Andrea Bermudez Duque', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(108, 'C.C.', '1116282204', 'Stiven Sebastian Gaviria Henao', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(109, 'C.C.', '1116276318', 'Veronica Arenas Ceballos', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(110, 'C.C.', '6501550', 'William Vallejo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(111, 'C.C.', '928565524041993', 'Yeferson Alirio Albornoz Peñaranda', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(112, 'C.C.', '1112298568', 'Yhon Jawer Tarborda Serna', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(113, 'C.C.', '1116276981', 'Yuliana Andrea Mercado Duque', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(114, 'C.C.', '1116280596', 'David Alexander Caicedo Salazar', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(115, 'C.C.', '1007359265', 'Julian Esteban Alvarez Sanchez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(116, 'C.C.', '1004744763', 'Karol Lizet Batalla Caicedo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`uid`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_id`);

--
-- Indices de la tabla `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indices de la tabla `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`module_id`);

--
-- Indices de la tabla `module_actions`
--
ALTER TABLE `module_actions`
  ADD PRIMARY KEY (`action_id`),
  ADD UNIQUE KEY `module_id` (`module_id`,`action`);

--
-- Indices de la tabla `movements`
--
ALTER TABLE `movements`
  ADD PRIMARY KEY (`movement_id`);

--
-- Indices de la tabla `movement_types`
--
ALTER TABLE `movement_types`
  ADD PRIMARY KEY (`movement_type_id`);

--
-- Indices de la tabla `payroll_others`
--
ALTER TABLE `payroll_others`
  ADD PRIMARY KEY (`parameter_id`),
  ADD UNIQUE KEY `worker_id` (`worker_id`,`parameter_description`);

--
-- Indices de la tabla `payroll_parameters`
--
ALTER TABLE `payroll_parameters`
  ADD PRIMARY KEY (`parameter_id`);

--
-- Indices de la tabla `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`plant_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indices de la tabla `status_descriptions`
--
ALTER TABLE `status_descriptions`
  ADD PRIMARY KEY (`status`);

--
-- Indices de la tabla `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`task_id`);

--
-- Indices de la tabla `user_accounts`
--
ALTER TABLE `user_accounts`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indices de la tabla `user_data`
--
ALTER TABLE `user_data`
  ADD PRIMARY KEY (`user_data_id`),
  ADD UNIQUE KEY `document_type` (`document_type`,`document_number`) USING BTREE;

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=230;

--
-- AUTO_INCREMENT de la tabla `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `module_actions`
--
ALTER TABLE `module_actions`
  MODIFY `action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `movements`
--
ALTER TABLE `movements`
  MODIFY `movement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT de la tabla `movement_types`
--
ALTER TABLE `movement_types`
  MODIFY `movement_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `payroll_others`
--
ALTER TABLE `payroll_others`
  MODIFY `parameter_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `payroll_parameters`
--
ALTER TABLE `payroll_parameters`
  MODIFY `parameter_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `plants`
--
ALTER TABLE `plants`
  MODIFY `plant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT de la tabla `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `user_data`
--
ALTER TABLE `user_data`
  MODIFY `user_data_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
