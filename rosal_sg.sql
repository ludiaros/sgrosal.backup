-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-08-2021 a las 06:05:02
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
-- Estructura de tabla para la tabla `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `client_name` varchar(64) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `address` varchar(64) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `zone_id` int(11) NOT NULL,
  `route_order` varchar(4) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `clients`
--

INSERT INTO `clients` (`client_id`, `client_name`, `address`, `phone`, `zone_id`, `route_order`) VALUES
(1, 'GONZALEZ VALDERRAMA DORA CECILIA Y/O VIVERO CENTRO', '', '', 1, '1'),
(2, 'QUINTERO ALZATE CLAUDIA PATRICIA', '', '', 1, '2'),
(3, 'OROZCO COY BELLA NERY', '', '', 1, '3'),
(4, 'PRIETO HERMINDA Y/O MOYOS Y MATEROS', '', '', 1, '4'),
(5, 'ARIAS LUNA EDINSON', '', '', 1, '5'),
(6, 'ARTESANIAS Y VIVERO EL ROSAL S.A.S.', '', '', 2, '1'),
(7, 'PANTOJA BUSTOS GLADIS CRISTINA', '', '', 3, '1'),
(8, 'HERNANDEZ SANCLEMENTE LILIANA MARINA', '', '', 3, '2'),
(9, 'CRUZ HOLGUIN ANGEL Y/O VIVERO FLORISTERIA CANDELARIA', '', '', 3, '3'),
(10, 'RIVAS RIASCOS JOSE GABRIEL', '', '', 3, '4'),
(11, 'NARANJO OROZCO HORACIO Y/O VIVERO LOS NARANJOS', '', '', 3, '5'),
(12, 'CUELLAR OROZCO CARLOS ENRIQUE', '', '', 3, '6');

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
('71vh-8ikq', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 1, 2),
('g1kr-76nc', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 1, 2),
('inp8-gwp4', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 1, 2),
('v92v-hvwd', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 1, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `extraction_products`
--

CREATE TABLE `extraction_products` (
  `extraction_id` int(11) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `extraction_products`
--

INSERT INTO `extraction_products` (`extraction_id`, `product_id`, `quantity`) VALUES
(1, 82450000000000, 6),
(1, 1167300000000, 1),
(1, 11216000000, 5),
(1, 1186200000000, 8),
(1, 1148100000000, 4),
(1, 2503000000000, 10),
(1, 1136500000000, 6),
(1, 1167200000000, 2),
(1, 84090000000000, 6),
(2, 7751000000000, 5),
(2, 632000000000, 5),
(2, 632900000000, 12),
(2, 725200000000, 4),
(2, 98880000000000, 6),
(2, 50000000000, 4),
(2, 7754000000000, 8),
(2, 6709000000000, 3),
(2, 87510000000000, 4),
(3, 2231000000000, 500),
(3, 104690000000000, 20),
(4, 2657000000000, 3),
(4, 81670000000000, 5),
(4, 2664000000000, 3),
(4, 4009000000000, 5),
(4, 2121000000000, 4),
(4, 7588000000000, 1),
(4, 1178700000000, 80);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `extraction_tasks`
--

CREATE TABLE `extraction_tasks` (
  `extraction_id` int(11) NOT NULL,
  `section_id` varchar(6) COLLATE utf8mb4_bin NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime DEFAULT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `extraction_tasks`
--

INSERT INTO `extraction_tasks` (`extraction_id`, `section_id`, `start_time`, `end_time`, `status`) VALUES
(1, '01', '2021-08-24 19:01:39', NULL, 20),
(2, '010', '2021-08-24 19:01:51', NULL, 20),
(3, '011', '2021-08-24 19:02:08', NULL, 20),
(4, '013', '2021-08-24 19:02:27', NULL, 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `extraction_workers`
--

CREATE TABLE `extraction_workers` (
  `extraction_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `extraction_workers`
--

INSERT INTO `extraction_workers` (`extraction_id`, `worker_id`) VALUES
(1, 11),
(2, 12),
(3, 13),
(3, 14),
(3, 15),
(4, 16);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `job_id` int(11) NOT NULL,
  `internal_code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `internal_reference` varchar(32) COLLATE utf8_bin NOT NULL,
  `job_description` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `price` float NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `jobs`
--

INSERT INTO `jobs` (`job_id`, `internal_code`, `internal_reference`, `job_description`, `price`, `status`) VALUES
(1, 'G28', 'B6', 'ARBOL MILAGROSO 6*6', 26, 2),
(2, 'F65', 'B20', 'TP BISMARKIA B20*25', 0, 2),
(3, 'H69', '', 'BLOQUEOS', 4652, 2),
(4, 'F96', 'B10', 'TP BAMBU GUADUILLA B10*10', 161, 2),
(5, 'H38', 'M6', 'EUGENIO M6 X1', 20, 2),
(6, 'G38', 'M14-M20', 'TP FLOR DEL DESIERTO M14 A M20', 0, 2),
(7, 'F90', 'B10*10-B14*12', 'SIEMBRA Y LLENA PALMA CYCA ', 0, 2),
(8, 'G90', 'B11', 'PALMA RAPHY´S B11*11', 0, 2),
(9, 'G34', 'B6', 'SIEMBRA PALMA ROBELLINE B6*6', 0, 2),
(10, 'H83', 'B10-B11', 'SAQUE DE MATERIAL B10*10 y B11*11', 54, 2),
(11, 'H84', 'B7-B8', 'SAQUE DE MATERIAL B7*6 Y B8*6', 16, 2),
(12, 'H55', 'M14', 'SAQUE DE MATERIAL M14', 32, 2),
(13, 'H58', 'M6', 'SAQUE DE MATERIAL M6', 7, 2),
(14, 'B55', 'B6', 'SEIMBRA VERANERA X3 ESQUEJES', 41, 2),
(15, 'G83', 'M14', 'SIEMBRA  CROTO AMARILLO M14 X 3 ESQUEJES', 79, 2),
(16, 'H26', 'B10', 'SIEMBRA  GINGER  VARIEGADA B10X10 X 1 ESQUEJES', 93, 2),
(17, 'A04', 'B7', 'SIEMBRA ACUARELA O POLKA', 35, 2),
(18, 'H87', 'M14', 'SIEMBRA AGLAONEMA M14 X 1 ESQUEJE', 53, 2),
(19, 'F36', 'M14', 'SIEMBRA AGLAONEMA M14 X 3 ESQUEJES ', 93, 2),
(20, 'H88', 'B7', 'SIEMBRA AMANSA MACHOS', 21, 2),
(21, 'A11', 'M14', 'SIEMBRA ARALIA ELEGANTISIMA  M14 X 5 ESQUEJES ', 117, 2),
(22, 'B34', 'M6', 'SIEMBRA ARBOL DE LA PROSPERIDAD  M6', 34, 2),
(23, 'A84', 'M14', 'SIEMBRA ASTROMELIO M14 X 3 ESQUEJES', 110, 2),
(24, 'G46', 'M14', 'SIEMBRA BAMBU COSTOS M14 X 4 ESQUEJES', 79, 2),
(25, 'B32', 'M6', 'SIEMBRA BELLA LAS ONCE Y PORTULACA X3', 61, 2),
(26, 'G57', 'BANDEJA', 'SIEMBRA BESITOS BANDEJA X 1 ESQUEJES', 62, 2),
(27, 'A18', 'M14', 'SIEMBRA BIGNONIA M14 X 3 ESQUEJES', 79, 2),
(28, 'A19', 'M14', 'SIEMBRA BRESMIA M14 X 3 ESQUEJES', 79, 2),
(29, 'H73', 'M8', 'SIEMBRA CACTUS INGERTO M8', 57, 2),
(30, 'H89', 'M6', 'SIEMBRA SUCULETA M8', 59, 2),
(31, 'SALE', 'B10', 'SIEMBRA CALADIUM PLANTULA B10', 53, 2),
(32, 'A24', 'B10', 'SIEMBRA CALATHEA (CEBRA, MEDALLON Y PLATEADA) B10X10 ', 93, 2),
(33, 'A30', 'M14', 'SIEMBRA CHEFLERA GOODCAPELLA M14 X 3 ESQUEJES', 93, 2),
(34, 'H18', 'M6', 'SIEMBRA CHEFLERA MINI M6 X3 ESQUEJES', 33, 2),
(35, 'H91', 'B15', 'SIEMBRA CHUCHA - DEFINBACHIA', 253, 2),
(36, 'A37', 'M14', 'SIEMBRA CINTA BAMBU M14 X 3 ESQUEJES', 82, 2),
(37, 'A39', 'B7', 'SIEMBRA CINTA MALA MADRE B7X6', 32, 2),
(38, 'A41', 'M14', 'SIEMBRA COCCINEA MORADA  M14 X 3 ESQUEJES', 79, 2),
(39, 'H19', 'M14', 'SIEMBRA CORAL ROSADO M14 X 3 ESQUEJES', 79, 2),
(41, 'A47', 'M14', 'SIEMBRA CORAZON HERIDO M14 X 5 ESQUEJES', 79, 2),
(42, 'F46', 'M14', 'SIEMBRA CROTO HIBRIDO M14X 3 ESQUEJES ', 79, 2),
(43, 'A52', 'M14', 'SIEMBRA CROTO VICTORIA  M14 X 3 ESQUEJES', 79, 2),
(44, 'A53', 'M6', 'SIEMBRA CUPERLY M6 X 3 ESQUEJES', 25, 2),
(45, 'A54', 'M6', 'SIEMBRA CUPHEA MORADA Y BLANCA  M6 X 3  ESQUEJES', 25, 2),
(46, 'A95', 'M14', 'SIEMBRA DE MALLAMYS X 8 ESQUEJES', 156, 2),
(47, 'H60', 'BANDEJA', 'SIEMBRA SEMILLAS PEQUEÑAS-BANDEJA ', 17, 2),
(48, 'G15', 'B10', 'SIEMBRA DÓLAR BATALLA B10X10 X 3 ESQUEJES', 187, 2),
(49, 'H23', 'B11', 'SIEMBRA DÓLAR GIGANTE B11X11 X 3 ESQUEJES ', 187, 2),
(50, 'G12', 'B10', 'SIEMBRA DÓLAR JAPONES B10X10 X 3 ESQUEJES', 187, 2),
(51, 'F35', 'M6', 'SIEMBRA DURANTA LIMON M6 X 3 ESQUEJES', 23, 2),
(52, 'A63', 'M6', 'SIEMBRA FICUS EXOTICO *1 ESQUEJE', 23, 2),
(53, 'H52', 'M14', 'SIEMBRA FICUS TRICOLOR - MILITAR X 1 ESQUEJE', 75, 2),
(54, 'H25', 'M14', 'SIEMBRA FILODENDRO LIMON M14 X 5 ESQUEJES', 119, 2),
(55, 'A65', 'M14', 'SIEMBRA GARZA M14', 36, 2),
(56, 'A73', 'B10', 'SIEMBRA HELECHO COLA DE PEZ  B10*8', 88, 2),
(57, 'F99', 'B10', 'SIEMBRA HELECHO COSTEÑO B10*10', 88, 2),
(58, 'A74', 'B10', 'SIEMBRA HELICONIA B10X10 X 1 ESQUEJES', 50, 2),
(59, 'H74', 'M6', 'SIEMBRA HOJAS DE PALMA Z M6', 32, 2),
(60, 'A78', 'B6', 'SIEMBRA HUEVO ALOCACIA', 31, 2),
(61, 'B48', 'M14', 'SIEMBRA HUEVO SPHATOGLOTIS', 34, 2),
(62, 'G30', 'M14', 'SIEMBRA IMAN COMUN M14 X 5 ESQUEJES', 79, 2),
(63, 'H34', 'M6', 'SIEMBRA IMAN CRESPO M6 X 3 ESQUEJES', 34, 2),
(64, 'G10', 'M6', 'SIEMBRA JUNCO M6 X 4 ESQUEJES', 79, 2),
(65, 'G45', 'M6', 'SIEMBRA LANTANA AMARILLA M6 X 3 ESQUEJES', 72, 2),
(66, 'A88', 'M6', 'SIEMBRA LANTANA BLANCA-MORADA-ZAPOTE M6 X 3 ESQUEJES', 53, 2),
(67, 'A90', 'M14', 'SIEMBRA LENGUA DE DRAGON  M14 X 3 ESQUEJES', 93, 2),
(68, 'A96', 'M14', 'SIEMBRA MANDEVILA M14 X 3 ESQUEJES', 142, 2),
(69, 'B03', 'B6', 'SIEMBRA NEVADO B6 X 3 ESQUEJES o M6', 34, 2),
(70, 'G66', 'M6', 'SIEMBRA PALMA MADAGASCAR M6 X 1 ESQUEJE ', 31, 2),
(71, 'F73', 'B6', 'SIEMBRA PALMA MANILA X1 UNIDAD SEMILLA B6*6', 18, 2),
(72, 'G37', 'B6', 'SIEMBRA PALMA PONY B 6*6-MATERA 14', 18, 2),
(73, 'A80', '', 'SIEMBRA PALMA CYCA HUEVO', 22, 2),
(74, 'H56', 'B10', 'SIEMBRA PANDURATA B10*10 X 1 ESQUEJE', 74, 2),
(75, 'H35', 'M6', 'SIEMBRA PINO EN ARENA X 1 ESQUEJE ', 25, 2),
(76, 'B25', 'M6', 'SIEMBRA PINO REPOLLO M6 X 1 ESQUEJES', 50, 2),
(77, 'H59', 'M14', 'SIEMBRA PLANTULAS', 34, 2),
(78, 'A05', 'M14', 'SIEMBRA PLUMOSA X4', 70, 2),
(79, 'I01', 'B10', 'SIEMBRA RAMO DE NOVIA', 76, 2),
(80, 'G47', 'M6', 'SIEMBRA SALISIFOLIA FICUS M6 X 1 ESQUEJES', 23, 2),
(81, 'F76', 'B11', 'SIEMBRA SANSEVIERIA B11 X 1 ESQUEJES', 46, 2),
(82, 'H16', 'BANDEJA', 'SIEMBRA SEMILLAS GRANDES ', 13, 2),
(83, 'H53', 'B10', 'SIEMBRA SPATOGLOTTIS B10X10 X 1 ESQUEJES', 108, 2),
(85, 'H36', 'M14', 'SIEMBRA TANGO BLANCO M14 X 3 ESQUEJES', 79, 2),
(86, 'H32', 'M14', 'SIEMBRA TANGO MORADO M14 X 3 ESQUEJES', 79, 2),
(87, 'I02', 'M14', 'SIEMBRA TREPADORA LILA X3', 79, 2),
(88, 'G65', 'M14', 'SIEMBRA TRONCOS DEL DÓLAR BATALLA  Y JAPONES M14 X 3 ESQUEJES ', 146, 2),
(89, 'B51', 'M14', 'SIEMBRA TUMBERGIA M14 X 3 ESQUEJES', 79, 2),
(90, 'B09', 'B7', 'SIEMBRAPALMA ARECA X40 UNIDADES SEMILLA', 51, 2),
(91, 'H75', 'BANDEJA', 'SIEMBRAS HOJAS DE SUCULENTA BANDEJA', 26, 2),
(92, 'H76', 'M14', 'SIEMBRAS HOJAS LENGUA DE SUEGRA X UNO', 37, 2),
(93, 'H54', '', 'DESCUENTO DE HORAS/LLEGADA TARDE', 29260, 2),
(94, 'F56', '', 'DIA AL DESTAJO ', 49349, 2),
(95, 'F78', '', 'DIA FESTIVO', 60560, 2),
(96, 'Z02', '', 'FIN DE SEMANA', 60560, 2),
(97, 'F57', '', 'HORA AL DESTAJO ', 5395, 2),
(98, 'Z05', '', 'HORA FESTIVA DESTAJO', 7570, 2),
(99, 'H72', '', 'PATINETA', 11630, 2),
(100, 'H77', '', 'SUELDO X INCAPACIDAD', 29293, 2),
(101, 'H92', '', 'FIN DE SEMANA PTO VENTA', 60560, 2),
(102, 'H93', '', 'HORAS EXTRAS CARGUE', 5395, 2),
(103, 'B66', 'B10', 'LLENA B10X10', 46, 2),
(104, 'B63', 'B10', 'LLENA B10X8', 36, 2),
(105, 'B68', 'B11', 'LLENA B11X11', 46, 2),
(106, 'B69', 'B12', 'LLENA B12X12', 56, 2),
(107, 'B74', '516', 'LLENA B16X15', 55, 2),
(108, 'B58', 'B6', 'LLENA B6X6', 26, 2),
(109, 'B59', 'B7', 'LLENA B7X6', 24, 2),
(110, 'B60', 'B8', 'LLENA B8X6', 24, 2),
(111, 'B65', 'B9', 'LLENA B9X10', 39, 2),
(112, 'B76', 'M10', 'LLENA M10', 15, 2),
(113, 'B77', 'M12', 'LLENA M12', 0, 2),
(114, 'B78', 'M14', 'LLENA M14', 25, 2),
(115, 'B75', 'M6', 'LLENA M6 AL 17 JUNTA', 5, 2),
(116, 'F37', 'M6', 'LLENA M6-12-15 SEPARADA', 12, 2),
(117, 'H86', 'B7', 'TRASPLANTE 7X14', 82, 2),
(118, 'H49', 'M14', 'TP AGLAONEMA M14 POR DIVISION', 142, 2),
(119, 'H51', 'B10', 'TP AGLAONEMA PERDIZ B10X8 POR DIVISION', 151, 2),
(120, 'F91', 'M14', 'TP ANTURIO M14', 102, 2),
(121, 'F71', 'M20', 'TP ANTURIO M20 - M18', 119, 2),
(122, 'B92', 'B10', 'TRASPLANTE B10X10', 82, 2),
(123, 'H61', 'B10', 'TRASPLANTE B10X8', 82, 2),
(124, 'B93', 'B11', 'TRASPLANTE B11*11 POR 1 MATERA', 113, 2),
(125, 'H85', 'B11', 'TRASPLANTE B11*11 POR 2 MATERA', 159, 2),
(126, 'B94', 'B12', 'TRASPLANTE B12X12 POR 1 MATERA', 110, 2),
(127, 'H46', 'B12', 'TRASPLANTE B12X12 POR 2 MATERA', 161, 2),
(128, 'B96', 'B14', 'TRASPLANTE B14X13 POR 1 MATERA', 138, 2),
(130, 'H47', 'B14', 'TRASPLANTE B14X13 POR 2 MATERA AGLAONEMAS', 220, 2),
(131, 'B97', 'B14', 'TRASPLANTE B14X14', 148, 2),
(133, 'C02', 'B15', 'TRASPLANTE B15X18', 185, 2),
(134, 'B99', 'B16', 'TRASPLANTE B16X15', 170, 2),
(135, 'C03', 'B18', 'TRASPLANTE B18X18', 247, 2),
(136, 'C06', 'B20', 'TRASPLANTE B20X25', 462, 2),
(137, 'H50', 'B50', 'TRASPLANTE B50X50 POR 1 ESQUEJE', 396, 2),
(138, 'C07', 'B50', 'TRASPLANTE B50X50 POR 2 ESQUEJES', 531, 2),
(139, 'C08', 'B60', 'TRASPLANTE B60X60 ', 462, 2),
(140, 'C09', 'B70', 'TRASPLANTE B70*70', 663, 2),
(141, 'B83', 'B7', 'TRASPLANTE B7X6', 36, 2),
(142, 'B89', 'B8', 'TRASPLANTE B8X14/7X14', 81, 2),
(143, 'B84', 'B8', 'TRASPLANTE B8X6', 40, 2),
(144, 'B86', 'B8', 'TRASPLANTE B8X9', 84, 2),
(145, 'B90', 'B9', 'TRASPLANTE B9X10', 82, 2),
(146, 'I06', 'B45', 'TRASPLANTE 45*55', 396, 2),
(147, 'H63', 'M12', 'TP CACTUS M12 ', 110, 2),
(148, 'H48', 'B8', 'TP CINTA LIRIOPE  B8X6', 74, 2),
(149, 'C10', 'CANASTA', 'TP CNT', 297, 2),
(150, 'G64', 'CANASTA', 'TP CNT RECUPERADA ', 371, 2),
(151, 'B79', 'M12', 'TRASPLANTE M12', 0, 2),
(152, 'F95', 'M14', 'TRASPLANTE M14', 67, 2),
(153, 'H37', 'M20', 'TRASPLANTE M20', 99, 2),
(154, 'H57', 'M8', 'TRASPLANTE M8', 58, 2),
(155, 'G33', 'B70', 'TRASPLANTE MANILA B70*70', 0, 2),
(156, 'H62', 'M18', 'TRASPLANTE PALMA MADAGASCAR  M14 A M18', 99, 2),
(157, 'F40', 'B10', 'LLENA B10X10', 57, 2),
(158, 'G67', 'B10', 'LLENA B10X8', 46, 2),
(159, 'H81', 'B11', 'LLENA B11X11', 57, 2),
(160, 'H82', 'B12', 'LLENA B12X12', 70, 2),
(161, 'F33', 'B6', 'LLENA B6X6', 33, 2),
(162, 'F80', 'B7', 'LLENA B7X6', 30, 2),
(163, 'F43', 'B8', 'LLENA B8X6', 30, 2),
(164, 'F53', 'B9', 'LLENA B9X10', 48, 2),
(165, 'F32', 'B10', 'TRASPLANTE B10X10', 103, 2),
(166, 'F89', 'B11', 'TRASPLANTE B11*11 POR 1 MATERA', 140, 2),
(167, 'F20', 'B14', 'TRASPLANTE B14X12', 173, 2),
(168, 'F98', 'B14', 'TRASPLANTE B14X15', 198, 2),
(169, 'F19', 'B7', 'TRASPLANTE B7X6', 46, 2),
(170, 'H40', 'B8', 'TRASPLANTE B8X14', 103, 2),
(171, 'F38', 'B8', 'TRASPLANTE B8X6', 50, 2),
(172, 'F54', 'B9', 'TRASPLANTE B9X10', 103, 2),
(173, 'I14', 'B10', 'TP BAMBU GUADILLA RCP', 187, 2),
(176, 'H95', 'M14', 'SIEMBRA CALANCHOE MEXICANO M14', 34, 2),
(177, 'I13', '', 'REGADA DE BALASTRO', 51750, 2),
(178, 'I04', 'B14', 'TRANSPLANTE 14*14 X 2 MATERAS', 186, 2),
(179, 'I09', 'B8', 'TRANSPLANTE 8*9 RCP', 105, 2),
(180, 'I05', 'B70', 'TRANSPLANTE 70*50', 518, 2),
(181, 'H98', 'M6', 'SIEMBRA PALMA BELLA SEMILLA M6', 25, 2),
(182, 'I07', 'M7', 'TP CACTUS M7', 58, 2),
(183, 'H97', 'M6', 'SIEMBRA AROMATICAS M6', 25, 2),
(184, 'I03', 'M14', 'SIEMBRA BAMBU GUADUILLA M14 semi', 110, 2),
(186, 'I11', '', 'LAVADO DE PLASTICOS LARGO 50MTS', 20700, 2),
(187, 'I10', '', 'LAVADO DE PLASTICOS CORTO 35 MTS', 15525, 2),
(188, 'I12', '', 'LAVADO DE PLASTICOS SEMILLEROS', 10350, 2),
(189, '0', '', 'RCP BAMBOO 10*10', 174, 2),
(190, 'H80', '', 'AMARRADA DE POSTES X1', 1035, 2),
(191, 'G81', '', 'AMARRADA DE POSTES X2', 2070, 2),
(192, 'H42', '', 'ARREGLO DE MESAS/EMPAREJADA', 0, 2),
(194, 'F31', '', 'BULTOS DE GALLINAZA', 110, 2),
(195, 'G32', '', 'CAMINO DE PT CON EMPAREJADA', 3722, 2),
(196, 'G74', '', 'COCIDA DE SARAN X METRO ', 349, 2),
(197, 'F42', '', 'DESCARGE DECASCASCARILLA X PERSONA', 37214, 2),
(198, 'G09', '', 'DESHIERBA DE MESAS POR METRO', 0, 2),
(199, 'G94', '', 'ELABORAR MESAS EN PT', 2559, 2),
(200, 'H71', '', 'EMPACADA DE GRAVA', 247, 2),
(201, 'H67', '', 'FUNDIDA DE POSTES LARGOS HUECOS DE 30*80 ', 6978, 2),
(202, 'G77', '', 'FUNDIDA DE TEMPLETE CON AMARRA HUECO DE 30*80', 4652, 2),
(203, 'G87', '', 'FUNDIDA PATAS DE POSTES', 2559, 2),
(204, 'C19', '', 'HUECOS DE 60*20', 1745, 2),
(205, 'C20', '', 'HUECOS DE 90*30', 3489, 2),
(206, 'G44', '', 'LIMPIEZA DE PISO/ MUY SUCIO', 233, 2),
(207, 'H78', '', 'LIMPIEZA DE SANJON SACANDO BARRO', 233, 2),
(208, 'H79', '', 'LIMPIEZA DE SANJON SIN BOTAR BARRO ', 117, 2),
(209, 'G25', '', 'LLENA BOLSA CASCARILLA DE PINO ', 132, 2),
(210, 'G19', '', 'LLENA BOLSA DE CAPOTE', 106, 2),
(211, 'C28', '', 'LLENA BOLSA DE CASCARILLA', 100, 2),
(212, 'C13', '', 'LLENA BOLSA DE TIERRA', 106, 2),
(213, 'F82', '', 'LLENA BULTO CASCARA DE PINO', 418, 2),
(214, 'G18', '', 'LLENA BULTO DE CAPOTE', 158, 2),
(215, 'G20', '', 'LLENA BULTO DE CASCARILLA', 218, 2),
(216, 'C11', '', 'LLENA BULTO DE TIERRA', 264, 2),
(217, 'C12', '', 'LLENA MEDIO BULTO TIERRA ', 157, 2),
(218, 'F81', '', 'PARRILLA PARA PT', 394, 2),
(219, 'G88', '', 'PLAQUETA PLANCHON', 2559, 2),
(220, 'C23', '', 'SANJON DE 10 ANCHO X 15 HONDO', 291, 2),
(221, 'G73', '', 'TEMPLADA CUERDA DE TEMPLETE ', 4652, 2),
(222, 'H68', '', 'TEMPLADA DE CUERDA LARGA DE LADO A LADO', 13956, 2),
(223, 'G76', '', 'TEMPLETE FUNDIDA', 4140, 2),
(224, 'G80', '', 'TUTORES ', 117, 2),
(225, 'H70', '', 'VACIADA DE PACAS', 117, 2),
(226, 'H96', 'B6', 'SIEMBRA EVANO B6*6', 13, 2),
(227, 'H99', 'M14', 'SIEMBRA PALMA BELLA PLANTULA X3 M14', 52, 2),
(228, 'I08', 'M6-M14', 'TRASPLANTE PALMA MADAGASCAR M6 A M14', 86, 2);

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
(2, 'users', 'users', 'Controllers/Users.php', 'fa-users', 'Usuarios', 'Usuarios', '', 'devel,sysadmin,administrator', 'devel,sysadmin,administrator'),
(3, 'workers', 'workers', 'Controllers/Workers.php', 'fa-hard-hat', 'Empleados', 'Empleados', '', 'devel,sysadmin,administrator', 'devel,sysadmin,administrator'),
(4, 'supplies', 'supplies', 'Controllers/Supplies.php', 'fa-toolbox', 'Insumos', 'Insumos', '', 'devel,sysadmin,supervisor,administrator', 'devel,supervisor,sysadmin,administrator'),
(5, 'plants', 'plants', 'Controllers/Plants.php', 'fa-seedling', 'Plantas', 'Plantas', '', 'devel,sysadmin,administrator', 'devel,sysadmin,administrator'),
(6, 'tasks', 'tasks', 'Controllers/Tasks.php', 'fa-tasks', 'Planillas', 'Planillas', '', 'devel,supervisor,administrator,sysadmin', 'devel,supervisor,administrator,sysadmin'),
(7, 'reports', 'reports', 'Controllers/Reports.php', 'fa-chart-bar', 'Reportes', 'Reportes', '', 'devel,supervisor,administrator', 'devel,supervisor,administrator'),
(8, 'payroll', 'payroll', 'Controllers/Payroll.php', 'fa-file-invoice-dollar', 'Nómina', 'Nómina', '', 'devel,accountant,administrator', 'devel,accountant,administrator'),
(10, 'clients', 'clients', 'Controllers/Clients.php', 'fa-store', 'Clientes', 'Clientes', '', 'devel,salesman,administrator', 'devel,salesman,administrator'),
(11, 'referrals', 'referrals', 'Controllers/Referrals.php', 'fa-cash-register', 'Remisiones', 'Remisiones', '', 'devel,salesman,administrator', 'devel,sales,administrator'),
(12, 'extraction', 'extraction', 'Controllers/Extraction.php', 'fa-tractor', 'Extracción', 'Extracción', '', 'devel,salesman,dispatcher,administrator', 'devel,salesman,dispatcher,administrator'),
(14, 'dispatch', 'dispatch', 'Controllers/Dispatch.php', 'fa-truck-loading', 'Despacho', 'Despacho', '', 'devel,salesman,dispatcher,administrator', 'devel,salesman,dispatcher,administrator');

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
(3, 2, 'add', 'return $path.\'/add/user\';', 'fa-user-plus', 'action global add', 'Nuevo usuario', 'global', '', 'devel,sysadmin,administrator'),
(4, 2, 'edit', 'return $path.\'/edit/\'.$user[\'user_data_id\'];', 'fa-edit', 'action card edit', 'Editar usuario', 'card', '1,2,3', 'devel,sysadmin,administrator'),
(5, 2, 'enable', 'return $path.\'/enable/\'.$user[\'user_data_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar cuenta de usuario', 'card', '1', 'devel,sysadmin,administrator'),
(6, 2, 'disable', 'return $path.\'/disable/\'.$user[\'user_data_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar cuenta de usuario', 'card', '2', 'devel,sysadmin,administrator'),
(7, 2, 'view', 'return $path.\'/view/\'.$user[\'user_data_id\'];', 'fa-eye', 'action card view', 'Ver datos de usuario', 'card', '0,1,2,3', 'devel,sysadmin,administrator'),
(8, 3, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action global add', 'Nuevo empleado', 'global', '', 'devel,sysadmin,administrator'),
(9, 3, 'edit', 'return $path.\'/edit/\'.$worker[\'user_data_id\'];', 'fa-edit', 'action card edit', 'Editar datos de empleado', 'card', '1,2,3', 'devel,sysadmin,administrator'),
(10, 3, 'enable', 'return $path.\'/enable/\'.$worker[\'user_data_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar empleado', 'card', '1', 'devel,sysadmin,administrator'),
(11, 3, 'disable', 'return $path.\'/disable/\'.$worker[\'user_data_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar empleado', 'card', '2', 'devel,sysadmin,administrator'),
(12, 3, 'view', 'return $path.\'/view/\'.$worker[\'user_data_id\'];', 'fa-eye', 'action card view', 'Ver datos de empleado', 'card', '1,2,3', 'devel,sysadmin,administrator'),
(13, 5, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action global add', 'Nueva planta', 'global', '', 'devel,sysadmin,administrator'),
(14, 5, 'enable', 'return $path.\'/enable/\'.$plant[\'plant_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar planta', 'card', '0', 'devel,administrator,sysadmin'),
(15, 5, 'disable', 'return $path.\'/disable/\'.$plant[\'plant_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar planta', 'card', '0', 'devel,administrator'),
(16, 5, 'view', 'return $path.\'/view/\'.$plant[\'plant_id\'];', 'fa-eye', 'action card view', 'Ver planta', 'card', '1,2,3', 'devel,sysadmin,administrator'),
(17, 6, 'add', 'return $path.\'/add\';', 'fa-stopwatch', 'action global add', 'Nuevo registro de destajo', 'global', '', 'devel,supervisor,administrator'),
(18, 6, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Configurar labores', 'global', '', 'devel,supervisor,administrator,sysadmin'),
(19, 6, 'edit', 'return $path.\'/edit/\'.$task[\'task_id\'];', 'fa-edit', 'action table edit', 'Editar registro de destajo', 'card', '4', 'devel,supervisor,administrator'),
(20, 6, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro', 'card', '4', 'devel,supervisor,administrator'),
(21, 7, 'pdf', 'return $path.\'/pdf\';', 'fa-file-pdf', 'action global pdf', 'Exportar a PDF', 'global', '', 'devel,supervisor,administrator'),
(22, 7, 'xls', 'return $path.\'/xls\';', 'fa-file-excel', 'action global xls', 'Exportar a hoja de cálculo', 'global', '', 'devel,supervisor,administrator'),
(23, 7, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro de destajo', 'card', '4,5,6', 'devel,supervisor,administrator'),
(24, 8, 'liquidate', 'return $path.\'/liquidate\';', 'fa-money-check-alt', 'action global liquidate', 'Generar nómina', 'global', '', 'devel,accountant'),
(25, 8, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de nómina', 'global', '', 'devel,accountant'),
(26, 8, 'edit', 'return $path.\'/edit/\'.$liquidation[\'user_data_id\'];', 'fa-edit', 'action table edit', 'Editar nómina de empleado', 'card', '0', 'devel'),
(27, 8, 'view', 'return $path.\'/view/\'.$liquidation[\'user_data_id\'];', 'fa-eye', 'action table view', 'Ver resumen de liquidación', 'card', '1', 'devel,accountant,administrator'),
(28, 12, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de despacho', 'global', '', 'devel,dispatcher'),
(29, 12, 'print', 'return $path.\'/print\';', 'fa-print', 'action card print', 'Imprimir orden de recogida', 'card', '', 'devel,dispatcher');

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
(1, '', '', '- Sin definir -', '', '', 0, '0000-00-00 00:00:00', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `products`
--

CREATE TABLE `products` (
  `product_id` bigint(20) NOT NULL,
  `product_description` varchar(128) COLLATE utf8_bin NOT NULL,
  `packing` varchar(4) COLLATE utf8_bin DEFAULT NULL,
  `section` varchar(4) COLLATE utf8_bin DEFAULT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`product_id`, `product_description`, `packing`, `section`, `status`) VALUES
(200100000, 'ASTROMELIO CENTRO ROJO B12 (30CM SAN JOAQUIN)', NULL, '014', 2),
(202200000, 'BEGONIA DE FLOR GRANDE M14', NULL, '1A', 2),
(202800000, 'BELLAS LAS ONCE SURTIDA ROSAL B7', NULL, '02', 2),
(11082000000, 'CUPHEA MORADA B08', NULL, '02', 2),
(11216000000, 'GARZA SENSACIÓN B20', NULL, '01', 2),
(50000000000, 'GUINEA (BESITO ISRAELI), M14 IMPORTADA DE FLOR GRANDE', NULL, '010', 2),
(111180000000, 'PALMA ARECA B14 MAS DE 1 MTR CON 50 CM', NULL, '3A', 2),
(443700000000, 'PINO BOLA B14 (50 A 60CM)', NULL, '03', 2),
(610500000000, 'PALMA ARECA B50', NULL, '3A', 2),
(627500000000, 'VERANERA JUANITA EN CNT', NULL, '08', 2),
(632000000000, 'GOTELIA (TORENIA), B8', NULL, '010', 2),
(632900000000, 'AGLAONEMA AURORA B14', NULL, '010', 2),
(689800000000, 'CARTUCHO M14', NULL, '1A', 2),
(725200000000, 'AGLAONEMA DUD B14', NULL, '010', 2),
(728700000000, 'COSTOS B14', NULL, '016', 2),
(790800000000, 'SANSEVIERA AMARILLA B10', NULL, '015', 2),
(1009000000000, 'CAPOTE BOLSA', NULL, '019', 2),
(1010000000000, 'CAPOTE BULTO', NULL, '019', 2),
(1011000000000, 'CASCARILLA A. BOLSA PEQUEÑA', NULL, '019', 2),
(1012000000000, 'CASCARILLA DE A. BULTO', NULL, '019', 2),
(1032000000000, 'TIERRA BULTO', NULL, '019', 2),
(1132900000000, 'PINO LIMON BRASILERO', NULL, '03', 2),
(1136500000000, 'GARZA SENSACION VARIEGADA B14', NULL, '01', 2),
(1136700000000, 'SINGONIO M14', NULL, '03', 2),
(1140400000000, 'PALMA REINA ALEJANDRA B60', NULL, '03', 2),
(1142100000000, 'FILODENDRO SELLOUM B10', NULL, '03', 2),
(1148100000000, 'GARZA SENSACION VARIEGADA B20', NULL, '01', 2),
(1156900000000, 'DOLLAR SILVER B14', NULL, '015', 2),
(1167200000000, 'FILODENDRO CONGO VERDE B50', NULL, '01', 2),
(1167300000000, 'FILODENDRO CONGO NEGRO B50', NULL, '01', 2),
(1176800000000, 'ALONDRA ', NULL, '03', 2),
(1178700000000, 'SUCULENTA MINI', NULL, '013', 2),
(1186200000000, 'FILODENDRO ROJO RED KIN B50', NULL, '01', 2),
(1194200000000, 'FLOR DEL DESIERTO B10 MEDIANA', NULL, '', 2),
(1211400000000, 'MERYGOL', NULL, '03', 2),
(1270000000000, 'CAPACHO CONICO R10', NULL, '03', 2),
(1953000000000, 'AJI ORNAMENTAL M-14', NULL, '13', 2),
(1976000000000, 'ANTURIO  IMPORTADO M14', NULL, '1A', 2),
(1984000000000, 'ARALIA ELEGANTISIMA B14 (80CM)', NULL, '014', 2),
(1988000000000, 'ARAUCARIA B14', NULL, '03', 2),
(2121000000000, 'CALANCHOE DOBLE M12', NULL, '013', 2),
(2140000000000, 'CARAMBOLO ICAMBOLO  PRO B8X16 (50CM)', NULL, '03', 2),
(2156000000000, 'CHEFLERA GOODCAPELLA B09 (20CM)', NULL, '05', 2),
(2185000000000, 'COOPERLY B08', NULL, '02', 2),
(2196000000000, 'CRISANTEMO M14', NULL, '03', 2),
(2202000000000, 'CUPHEA BLANCA B08 (10CM)', NULL, '02', 2),
(2204000000000, 'DALIA DE COLOR M14', NULL, '03', 2),
(2231000000000, 'DURANTA LIMON B07 (7CM)', NULL, '011', 2),
(2232000000000, 'DURANTA LIMON B09', NULL, '05', 2),
(2260000000000, 'FILODENDRO LIMON CNT', NULL, '07', 2),
(2275000000000, 'GARDENIA B10 (40CM)', NULL, '03', 2),
(2284000000000, 'GLOXINIA M14', NULL, '03', 2),
(2313000000000, 'GUAYACAN U OCOBO AMARILLO-LILA B20', NULL, '03', 2),
(2325000000000, 'HELECHO COLA DE PEZ CNT N.03', NULL, '07', 2),
(2334000000000, 'HELECHO PALMA B14', NULL, '07', 2),
(2345000000000, 'HORTENSIA COMUN B10 (40CM)', NULL, '03', 2),
(2367000000000, 'JAZMIN DE NOCHE SANDALO B-10', NULL, '3', 2),
(2377000000000, 'LENGUA DE DRAGON B14', NULL, '07', 2),
(2431000000000, 'MANI FORRAGERO B08 (10CM)', NULL, '02', 2),
(2440000000000, 'MILLONARIA B12', NULL, '03', 2),
(2469000000000, 'NOVIO M14 (25CM)', NULL, '1A', 2),
(2503000000000, 'PALMA BELLA B10', NULL, '01', 2),
(2551000000000, 'PALMA RAPHYS MAR B18', NULL, '017', 2),
(2567000000000, 'PALMA ROJA B18', NULL, '03', 2),
(2657000000000, 'ROMERO B9', NULL, '013', 2),
(2659000000000, 'ROSA B8X16', NULL, '03', 2),
(2664000000000, 'RUDA B10 (23CM)', NULL, '013', 2),
(2688000000000, 'SWINGLEA B8X16 (50CM)', NULL, '04', 2),
(2691000000000, 'TANGO BLANCO B14', NULL, '06', 2),
(2709000000000, 'TRONCO DE LA FELICIDAD X 5 B14 (1MTR)', NULL, '03', 2),
(2716000000000, 'UÑA DE GATO B8', NULL, '03', 2),
(2727000000000, 'VERANERA COMUN CNT', NULL, '08', 2),
(2731000000000, 'VERANERA MORADA B14', NULL, '014', 2),
(4009000000000, 'EUFORBIA B10', NULL, '013', 2),
(6709000000000, 'AGLAONEMA AURORA M14', NULL, '010', 2),
(7588000000000, 'CACTUS INGERTO M8', NULL, '013', 2),
(7751000000000, 'AGLAONEMA AURORA M20', NULL, '010', 2),
(7754000000000, 'AGLAONEMA MARIPOSA B14 (BUTTERFLY)', NULL, '010', 2),
(81670000000000, 'JADE HEMBRA B10', NULL, '013', 2),
(82270000000000, 'TORRE BAMBU CANASTO N.2 64 CM', NULL, '1A', 2),
(82450000000000, 'CINTA BLANCA B7', NULL, '01', 2),
(84090000000000, 'FILODENDRO CONGO B14', NULL, '01', 2),
(84940000000000, 'PALMA REINA ALEJANDRA B-20', NULL, '3A', 2),
(87510000000000, 'AGLAONEMA REINA M-14', NULL, '010', 2),
(90860000000000, 'HELECHO BOSTON ROSAL B14', NULL, '04', 2),
(98880000000000, 'AGLAONEMA PERDIZ BLANCA B14', NULL, '010', 2),
(99450000000000, 'VERDOLAGA Y/O PORTULACA B14', NULL, '08', 2),
(100840000000000, 'ALOCASIA VERDE B50', NULL, '015', 2),
(101120000000000, 'ALOCASIA VERDE B14', NULL, '015', 2),
(101130000000000, 'LIRIO M14', NULL, '03', 2),
(101170000000000, 'BIGFERTIL ABONO ORGANICO BTO 40KG', NULL, 'BIG', 2),
(104690000000000, 'LANTANA BLANCA B08', NULL, '011', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `referrals`
--

CREATE TABLE `referrals` (
  `referral_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `referrals`
--

INSERT INTO `referrals` (`referral_id`, `client_id`, `created_by`, `creation_date`, `status`) VALUES
(1, 1, 1, '2021-08-21 22:51:30', 14),
(2, 2, 1, '2021-08-21 22:51:30', 14),
(3, 3, 1, '2021-08-21 22:51:30', 14),
(4, 4, 1, '2021-08-21 22:51:30', 14),
(5, 5, 1, '2021-08-21 22:51:30', 14),
(6, 6, 2, '2021-08-21 22:51:30', 14),
(7, 6, 2, '2021-08-21 22:51:30', 14),
(8, 7, 3, '2021-08-21 22:51:30', 14),
(9, 8, 3, '2021-08-21 22:51:30', 14),
(10, 9, 3, '2021-08-21 22:51:30', 14),
(11, 10, 3, '2021-08-21 22:51:30', 14),
(12, 11, 3, '2021-08-21 22:51:30', 14),
(13, 12, 3, '2021-08-21 22:51:30', 14);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `referral_items`
--

CREATE TABLE `referral_items` (
  `referral_id` int(11) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `quantity` int(11) NOT NULL,
  `ready` int(11) NOT NULL,
  `loaded` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `referral_items`
--

INSERT INTO `referral_items` (`referral_id`, `product_id`, `quantity`, `ready`, `loaded`, `status`) VALUES
(1, 2121000000000, 4, 0, 0, 0),
(1, 2709000000000, 4, 0, 0, 0),
(1, 2367000000000, 1, 0, 0, 0),
(1, 2275000000000, 1, 0, 0, 0),
(1, 610500000000, 3, 0, 0, 0),
(1, 2284000000000, 4, 0, 0, 0),
(1, 2196000000000, 4, 0, 0, 0),
(1, 101130000000000, 2, 0, 0, 0),
(1, 1211400000000, 4, 0, 0, 0),
(1, 2659000000000, 4, 0, 0, 0),
(2, 1988000000000, 1, 0, 0, 0),
(2, 1976000000000, 4, 0, 0, 0),
(2, 1132900000000, 1, 0, 0, 0),
(2, 443700000000, 4, 0, 0, 0),
(2, 689800000000, 6, 0, 0, 0),
(2, 1953000000000, 2, 0, 0, 0),
(2, 2469000000000, 2, 0, 0, 0),
(2, 101130000000000, 2, 0, 0, 0),
(2, 202200000, 2, 0, 0, 0),
(2, 1136700000000, 2, 0, 0, 0),
(3, 2664000000000, 3, 0, 0, 0),
(3, 2659000000000, 5, 0, 0, 0),
(3, 2440000000000, 10, 0, 0, 0),
(3, 1140400000000, 2, 0, 0, 0),
(3, 81670000000000, 5, 0, 0, 0),
(3, 2657000000000, 3, 0, 0, 0),
(4, 7754000000000, 6, 0, 0, 0),
(4, 1136500000000, 6, 0, 0, 0),
(4, 1148100000000, 4, 0, 0, 0),
(4, 11216000000, 5, 0, 0, 0),
(4, 98880000000000, 6, 0, 0, 0),
(4, 632900000000, 6, 0, 0, 0),
(4, 2185000000000, 100, 0, 0, 0),
(5, 101170000000000, 2, 0, 0, 0),
(5, 82450000000000, 6, 0, 0, 0),
(6, 202800000, 30, 0, 0, 0),
(6, 2377000000000, 5, 0, 0, 0),
(6, 84090000000000, 6, 0, 0, 0),
(6, 2325000000000, 3, 0, 0, 0),
(6, 2260000000000, 4, 0, 0, 0),
(6, 1270000000000, 36, 0, 0, 0),
(6, 1010000000000, 10, 0, 0, 0),
(6, 1009000000000, 30, 0, 0, 0),
(6, 2691000000000, 10, 0, 0, 0),
(6, 2688000000000, 50, 0, 0, 0),
(6, 2716000000000, 200, 0, 0, 0),
(6, 2431000000000, 300, 0, 0, 0),
(6, 627500000000, 6, 0, 0, 0),
(6, 2731000000000, 10, 0, 0, 0),
(6, 2202000000000, 20, 0, 0, 0),
(6, 104690000000000, 20, 0, 0, 0),
(6, 790800000000, 30, 0, 0, 0),
(6, 2232000000000, 40, 0, 0, 0),
(6, 2231000000000, 300, 0, 0, 0),
(6, 627500000000, 5, 0, 0, 0),
(6, 2727000000000, 5, 0, 0, 0),
(6, 1178700000000, 80, 0, 0, 0),
(6, 84940000000000, 5, 0, 0, 0),
(6, 610500000000, 2, 0, 0, 0),
(6, 2567000000000, 1, 0, 0, 0),
(6, 1984000000000, 10, 0, 0, 0),
(6, 2334000000000, 10, 0, 0, 0),
(6, 2156000000000, 27, 0, 0, 0),
(6, 1167200000000, 2, 0, 0, 0),
(6, 101120000000000, 10, 0, 0, 0),
(6, 1142100000000, 10, 0, 0, 0),
(6, 100840000000000, 2, 0, 0, 0),
(6, 7751000000000, 5, 0, 0, 0),
(6, 2503000000000, 10, 0, 0, 0),
(6, 632900000000, 6, 0, 0, 0),
(7, 1011000000000, 50, 0, 0, 0),
(7, 728700000000, 12, 0, 0, 0),
(7, 1186200000000, 8, 0, 0, 0),
(7, 1156900000000, 10, 0, 0, 0),
(7, 1167300000000, 1, 0, 0, 0),
(7, 111180000000, 20, 0, 0, 0),
(7, 11082000000, 20, 0, 0, 0),
(7, 2551000000000, 12, 0, 0, 0),
(7, 1012000000000, 10, 0, 0, 0),
(8, 790800000000, 6, 0, 0, 0),
(8, 2140000000000, 2, 0, 0, 0),
(8, 2345000000000, 2, 0, 0, 0),
(8, 99450000000000, 2, 0, 0, 0),
(8, 2313000000000, 4, 0, 0, 0),
(8, 1132900000000, 5, 0, 0, 0),
(8, 90860000000000, 3, 0, 0, 0),
(8, 2232000000000, 30, 0, 0, 0),
(8, 87510000000000, 4, 0, 0, 0),
(8, 6709000000000, 3, 0, 0, 0),
(8, 50000000000, 4, 0, 0, 0),
(8, 200100000, 4, 0, 0, 0),
(8, 725200000000, 2, 0, 0, 0),
(8, 7588000000000, 1, 0, 0, 0),
(8, 1194200000000, 1, 0, 0, 0),
(9, 725200000000, 2, 0, 0, 0),
(9, 1032000000000, 4, 0, 0, 0),
(9, 2204000000000, 2, 0, 0, 0),
(9, 1976000000000, 1, 0, 0, 0),
(9, 2469000000000, 3, 0, 0, 0),
(9, 111180000000, 2, 0, 0, 0),
(9, 82270000000000, 2, 0, 0, 0),
(9, 7754000000000, 2, 0, 0, 0),
(10, 2232000000000, 200, 0, 0, 0),
(11, 4009000000000, 2, 0, 0, 0),
(11, 4009000000000, 2, 0, 0, 0),
(11, 4009000000000, 1, 0, 0, 0),
(12, 2231000000000, 200, 0, 0, 0),
(12, 2688000000000, 100, 0, 0, 0),
(13, 632000000000, 5, 0, 0, 0),
(13, 790800000000, 3, 0, 0, 0),
(13, 2659000000000, 5, 0, 0, 0),
(13, 1176800000000, 5, 0, 0, 0);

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
(1, 'devel', 'Development', 'users', 'fa-file-code', 2),
(2, 'administrator', 'Administrador', 'users', 'fa-unlock-alt', 2),
(3, 'sysadmin', 'Sistemas', 'users', 'fa-wrench', 2),
(4, 'accountant', 'Contabilidad', 'payroll', 'fa-th-list', 2),
(5, 'supervisor', 'Supervisor', 'tasks', 'fa-search', 2),
(6, 'salesman', 'Vendedor', 'referrals', 'fa-briefcase', 2),
(7, 'dispatcher', 'Despachador', 'dispatch', 'fa-briefcase', 2),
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
(13, 'Pago a revisar', '', 'fa-exclamation-triangle', 'disabled', 'Pago a revisar'),
(14, 'Ingresado', 'referrals', 'fa-check-circle', 'warning', 'Remisión ingresada'),
(15, 'En proceso', 'referrals', 'fa-exclamation-triangle', 'warning', 'Remisión en proceso'),
(16, 'Despachado', 'referrals', 'fa-check-circle', 'enabled', 'Remisión despachada'),
(17, 'En trámite', 'dispatch', 'fa-exclamation-triangle', 'warning', 'Extracción en trámite'),
(18, 'Preparado', 'dispatch', 'fa-check-circle', 'warning', 'Producto preparado'),
(19, 'Cargado', 'dispatch', 'fa-check-circle', 'enabled', 'Producto cargado');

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
(1, '2021-08-18', 75, 97, 1, 1, 1, 1, '5', 5, 5394, '', 1, '2021-08-19 20:17:46', '2021-08-21 17:13:17', 5),
(2, '2021-08-17', 48, 17, 1, 1, 1, 1, '40*5+21', 221, 35, '', 1, '2021-08-19 20:26:12', '2021-08-21 17:13:17', 5),
(3, '2021-08-18', 66, 97, 1, 1, 1, 1, '3', 3, 5394, '', 1, '2021-08-19 20:26:12', '2021-08-19 23:43:25', 4),
(4, '2021-08-18', 114, 97, 1, 1, 1, 1, '4', 4, 5394, 'test', 1, '2021-08-19 21:58:31', '2021-08-21 17:13:17', 5),
(5, '2021-08-18', 88, 32, 1, 1, 1, 1, '31*5+24', 179, 92, '', 1, '2021-08-19 21:58:31', '2021-08-19 23:43:25', 4),
(6, '2021-08-18', 12, 17, 1, 1, 1, 1, '25*4+8', 108, 35, '', 1, '2021-08-19 21:58:31', '2021-08-19 23:43:25', 5),
(7, '2021-08-18', 81, 97, 1, 1, 1, 1, '3', 3, 5394, 'si tienes sigue sigue retiro agrada tu un jeje', 1, '2021-08-19 23:36:09', '2021-08-19 23:43:25', 4),
(8, '2021-08-19', 114, 97, 1, 1, 1, 1, '4', 4, 5394, 'si si si kg ya es kg en el el lic he xq algo tuve Tumblr hagas', 1, '2021-08-19 23:39:19', '2021-08-21 17:13:17', 5),
(9, '2021-08-18', 113, 17, 1, 1, 1, 1, '100', 100, 35, '', 1, '2021-08-19 23:39:19', '2021-08-19 23:43:25', 4),
(10, '2021-08-17', 12, 21, 1, 1, 1, 1, '100', 100, 117, '', 1, '2021-08-19 23:39:19', '2021-08-21 18:23:55', 5),
(11, '2021-08-19', 12, 66, 1, 2, 2, 2, '54*5+23', 293, 53, 'Test', 1, '2021-08-21 11:54:48', '0000-00-00 00:00:00', 5),
(12, '2021-08-20', 21, 17, 1, 2, 2, 2, '500', 500, 35, 'Prueba', 1, '2021-08-21 13:15:11', NULL, 4),
(27, '2021-08-21', 24, 151, 1, 1, 1, 1, '100', 100, 100, '', 1, '2021-08-22 01:03:26', NULL, 4),
(28, '2021-08-21', 24, 21, 1, 2, 1, 1, '500', 500, 117, '', 1, '2021-08-22 01:03:26', NULL, 4),
(29, '2021-08-21', 26, 141, 1, 1, 1, 1, '1000', 1000, 36, '', 1, '2021-08-22 01:04:53', NULL, 4),
(30, '2021-08-21', 72, 32, 1, 1, 1, 2, '580', 580, 92, '', 1, '2021-08-22 01:04:53', NULL, 4),
(31, '2021-08-21', 115, 78, 1, 1, 1, 1, '750', 750, 70, '', 1, '2021-08-22 01:06:58', NULL, 4),
(32, '2021-08-21', 24, 27, 1, 3, 1, 1, '550', 550, 79, '', 1, '2021-08-22 01:06:58', NULL, 4),
(33, '2021-08-21', 21, 25, 1, 1, 1, 1, '1244', 1244, 60, '', 1, '2021-08-22 01:08:39', NULL, 4),
(34, '2021-08-21', 31, 106, 1, 5, 2, 12, '678', 678, 55, '', 1, '2021-08-22 01:08:39', NULL, 4),
(35, '2021-08-21', 114, 97, 1, 1, 1, 1, '3', 3, 5394, '', 1, '2021-08-22 01:10:25', NULL, 4),
(36, '2021-08-21', 68, 32, 1, 1, 1, 1, '1234', 1234, 92, '', 1, '2021-08-22 01:11:21', NULL, 4),
(37, '2021-08-21', 39, 94, 1, 1, 1, 1, '1', 1, 49349, '', 1, '2021-08-22 01:13:12', NULL, 4),
(38, '2021-08-21', 79, 144, 1, 1, 1, 1, '850', 850, 84, '', 1, '2021-08-22 09:49:19', NULL, 4),
(39, '2021-08-21', 79, 78, 1, 2, 1, 1, '740', 740, 70, '', 1, '2021-08-22 09:51:54', NULL, 4);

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
(2, 'juandavidbt', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 66, 3, 0);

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
(1, 'C.C.', '1115068427', 'Luis Arias', '', '3174244265', 'ludiaros@outlook.com', 1, '2021-07-19 09:28:10', 2),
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
(51, 'C.C.', '14799422', 'Ismael Rodriguez Velez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `zones`
--

CREATE TABLE `zones` (
  `zone_id` int(11) NOT NULL,
  `zone_name` varchar(32) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `salesman` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `zones`
--

INSERT INTO `zones` (`zone_id`, `zone_name`, `salesman`) VALUES
(1, 'Centro', 1),
(2, 'Punto de venta', 2),
(3, 'Palmira', 3);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`);

--
-- Indices de la tabla `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`uid`);

--
-- Indices de la tabla `extraction_tasks`
--
ALTER TABLE `extraction_tasks`
  ADD PRIMARY KEY (`extraction_id`);

--
-- Indices de la tabla `extraction_workers`
--
ALTER TABLE `extraction_workers`
  ADD PRIMARY KEY (`extraction_id`,`worker_id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_id`);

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
-- Indices de la tabla `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indices de la tabla `referrals`
--
ALTER TABLE `referrals`
  ADD PRIMARY KEY (`referral_id`);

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
-- Indices de la tabla `zones`
--
ALTER TABLE `zones`
  ADD PRIMARY KEY (`zone_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `extraction_tasks`
--
ALTER TABLE `extraction_tasks`
  MODIFY `extraction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=229;

--
-- AUTO_INCREMENT de la tabla `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `module_actions`
--
ALTER TABLE `module_actions`
  MODIFY `action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `payroll_others`
--
ALTER TABLE `payroll_others`
  MODIFY `parameter_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `payroll_parameters`
--
ALTER TABLE `payroll_parameters`
  MODIFY `parameter_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `plants`
--
ALTER TABLE `plants`
  MODIFY `plant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `referrals`
--
ALTER TABLE `referrals`
  MODIFY `referral_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT de la tabla `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `user_data`
--
ALTER TABLE `user_data`
  MODIFY `user_data_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT de la tabla `zones`
--
ALTER TABLE `zones`
  MODIFY `zone_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
