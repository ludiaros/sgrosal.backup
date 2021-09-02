-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-09-2021 a las 05:52:48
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
  `client_id` bigint(20) NOT NULL,
  `client_name` varchar(64) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `address` varchar(64) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `zone_id` int(11) NOT NULL,
  `route_order` varchar(4) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `clients`
--

INSERT INTO `clients` (`client_id`, `client_name`, `address`, `phone`, `zone_id`, `route_order`, `status`) VALUES
(1, 'PANTOJA BUSTOS GLADIS CRISTINA', '', '', 0, '0', 2),
(2, 'HERNANDEZ SANCLEMENTE LILIANA MARINA', '', '', 0, '0', 2),
(3, 'CRUZ HOLGUIN ANGEL Y/O VIVERO FLORISTERIA CANDELARIA', '', '', 3, '4', 2),
(4, 'RIVAS RIASCOS JOSE GABRIEL', '', '', 3, '3', 2),
(5, 'NARANJO OROZCO HORACIO Y/O VIVERO LOS NARANJOS', '', '', 3, '2', 2),
(6, 'CUELLAR OROZCO CARLOS ENRIQUE', '', '', 3, '1', 2),
(7, 'GONZALEZ VALDERRAMA DORA CECILIA Y/O VIVERO CENTRO', '', '', 1, '3', 2),
(15903444, 'ROLDAN OSORIO JHON JAIRO', '', '', 1, '2A', 2),
(901306329, 'CORALES GROUP S.A.S', '', '', 1, '2', 2),
(901310304, 'INVERSIONES GERMINATO S.A.S', '', '', 1, '1', 2);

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
  `product_id` varchar(20) COLLATE utf8mb4_bin NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `extraction_workers`
--

CREATE TABLE `extraction_workers` (
  `extraction_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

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
  `old_price` float NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `jobs`
--

INSERT INTO `jobs` (`job_id`, `internal_code`, `internal_reference`, `job_description`, `price`, `old_price`, `status`) VALUES
(1, 'G28', 'B6', 'ARBOL MILAGROSO B6*6', 26, 0, 2),
(2, 'F65', 'B20', 'TP BISMARKIA B20*25', 0, 0, 2),
(3, 'H69', '', 'BLOQUEO PALMA', 0, 0, 2),
(4, 'F96', 'B10', 'TP BAMBU GUADUILLA B10*10', 160, 0, 2),
(5, 'H38', 'M6', 'EUGENIO M6 X1', 20, 0, 2),
(7, 'F90', 'B10*10-B14*12', 'SIEMBRA Y LLENA PALMA CYCA B10*10-B14*12', 0, 0, 2),
(10, 'H83', 'B10-B11', 'SAQUE DE MATERIAL B10*10 y B11*11', 53, 0, 2),
(11, 'H84', 'B7-B8', 'SAQUE DE MATERIAL B7*6 Y B8*6', 15, 0, 2),
(12, 'H55', 'M14', 'SAQUE DE MATERIAL M14', 31, 0, 2),
(13, 'H58', 'M6', 'SAQUE DE MATERIAL M6', 7, 0, 2),
(14, 'B55', 'B6', 'SIEMBRA VERANERA X3 ESQUEJES B6*6', 41, 0, 2),
(15, 'G83', 'M14', 'SIEMBRA CROTO AMARILLO M14 X 3ESQUEJES', 79, 0, 2),
(16, 'H26', 'B10', 'SIEMBRA GINGER  VARIEGADA B10X10 X 1ESQUEJE', 92, 0, 2),
(17, 'A04', 'B7', 'SIEMBRA ACUARELA O POLKA B7*6', 35, 0, 2),
(18, 'H87', 'M14', 'SIEMBRA AGLAONEMA M14 X 1ESQUEJES', 53, 0, 2),
(19, 'F36', 'M14', 'SIEMBRA AGLAONEMA M14 X 3ESQUEJES', 92, 0, 2),
(20, 'H88', 'B7', 'SIEMBRA  AMANSA MACHOS B7*6', 21, 0, 2),
(21, 'A11', 'M14', 'SIEMBRA ARALIA ELEGANTISIMA  M14 X 5 ESQUEJES ', 117, 0, 2),
(22, 'B34', 'M6', 'SIEMBRA ARBOL DE LA PROSPERIDAD  M6', 33, 0, 2),
(23, 'A84', 'M14', 'SIEMBRA ASTROMELIO M14 X 3 ESQUEJES', 110, 0, 2),
(24, 'G46', 'M14', 'SIEMBRA BAMBU COSTOS M14 X 4 ESQUEJES', 79, 0, 2),
(25, 'B32', 'M6', 'SIEMBRA BELLA LAS ONCE Y PORTULACA X3', 60, 0, 2),
(26, 'G57', 'BANDEJA', 'SIEMBRA BESITOS BANDEJA X 1 ESQUEJES', 62, 0, 2),
(27, 'A18', 'M14', 'SIEMBRA BIGNONIA M14 X 3 ESQUEJES', 79, 0, 2),
(28, 'A19', 'M14', 'SIEMBRA BRESMIA M14 X 3 ESQUEJES', 79, 0, 2),
(29, 'H73', 'M8', 'SIEMBRA CACTUS INGERTO M8', 57, 0, 2),
(30, 'H89', 'M6', 'SIEMBRA CACTUS M6', 58, 0, 2),
(31, 'SALE', 'B10', 'SIEMBRA CALADIUM PLANTULA B10', 53, 0, 2),
(32, 'A24', 'B10', 'SIEMBRA CALATHEA (CEBRA, MEDALLON Y PLATEADA) B10X10 ', 92, 0, 2),
(33, 'A30', 'M14', 'SIEMBRA CHEFLERA GOODCAPELLA M14 X 3 ESQUEJES', 92, 0, 2),
(34, 'H18', 'M6', 'SIEMBRA CHEFLERA MINI M6 X3 ESQUEJES', 40, 0, 2),
(35, 'H91', 'B15', 'SIEMBRA CHUCHA - DEFINBACHIA B15*16', 252, 0, 2),
(36, 'A37', 'M14', 'SIEMBRA CINTA BAMBU M14 X 3 ESQUEJES', 81, 0, 2),
(37, 'A39', 'B7', 'SIEMBRA CINTA MALA MADRE B7X6', 32, 0, 2),
(38, 'A41', 'M14', 'SIEMBRA COCCINEA MORADA  M14 X 3 ESQUEJES', 79, 0, 2),
(39, 'H19', 'M14', 'SIEMBRA CORAL ROJO M14 X 3 ESQUEJES', 79, 0, 2),
(40, 'H19', 'M14', 'SIEMBRA CORAL ROSADO M14 X 3 ESQUEJES', 79, 0, 2),
(41, 'A47', 'M14', 'SIEMBRA CORAZON HERIDO M14 X 5 ESQUEJES', 79, 0, 2),
(42, 'F46', 'M14', 'SIEMBRA CROTO HIBRIDO M14X 3 ESQUEJES ', 79, 0, 2),
(43, 'A52', 'M14', 'SIEMBRA CROTO VICTORIA  M14 X 3 ESQUEJES', 79, 0, 2),
(44, 'A53', 'M6', 'SIEMBRA CUPERLY M6 X 3 ESQUEJES', 24, 0, 2),
(45, 'A54', 'M6', 'SIEMBRA CUPHEA MORADA Y BLANCA  M6 X 3  ESQUEJES', 25, 0, 2),
(46, 'A95', 'M14', 'SIEMBRA DE MALLAMYS X 8 ESQUEJES', 155, 0, 2),
(47, 'H60', 'BANDEJA', 'SIEMBRA DE SEMILLAS PEQUEÑAS-BANDEJA', 17, 0, 2),
(48, 'G15', 'B10', 'SIEMBRA DÓLAR BATALLA B10X10 X 3 ESQUEJES', 187, 0, 2),
(49, 'H23', 'B11', 'SIEMBRA DÓLAR GIGANTE B11X11 X 3 ESQUEJES ', 187, 0, 2),
(50, 'G12', 'B10', 'SIEMBRA DÓLAR JAPONES B10X10 X 3 ESQUEJES', 187, 0, 2),
(51, 'F35', 'M6', 'SIEMBRA DURANTA LIMON M6 X 3 ESQUEJES', 28, 0, 2),
(52, 'A63', 'M6', 'SIEMBRA FICUS EXOTICO *1 ESQUEJE', 22, 0, 2),
(53, 'H52', 'M14', 'SIEMBRA FICUS TRICOLOR - MILITAR X 1 ESQUEJE', 74, 0, 2),
(54, 'H25', 'M14', 'SIEMBRA FILODENDRO LIMON M14 X 5 ESQUEJES', 118, 0, 2),
(55, 'A65', 'M14', 'SIEMBRA GARZA M14', 35, 0, 2),
(56, 'A73', 'B10', 'SIEMBRA HELECHO COLA DE PEZ  B10*8', 88, 0, 2),
(57, 'F99', 'B10', 'SIEMBRA HELECHO COSTEÑO B10*10', 88, 0, 2),
(58, 'A74', 'B10', 'SIEMBRA HELICONIA B10X10 X 1 ESQUEJES', 49, 0, 2),
(59, 'H74', 'M6', 'SIEMBRA HOJAS DE PALMA Z M6', 31, 0, 2),
(60, 'A78', 'B6', 'SIEMBRA HUEVO ALOCACIA B6*6', 30, 0, 2),
(61, 'B48', 'M14', 'SIEMBRA HUEVO SPHATOGLOTIS', 33, 0, 2),
(62, 'G30', 'M14', 'SIEMBRA IMAN COMUN M14 X 5 ESQUEJES', 79, 0, 2),
(63, 'H34', 'M6', 'SIEMBRA IMAN CRESPO M6 X 3 ESQUEJES', 33, 0, 2),
(64, 'G10', 'M6', 'SIEMBRA JUNCO M6 X 4 ESQUEJES', 79, 0, 2),
(65, 'G45', 'M6', 'SIEMBRA LANTANA AMARILLA M6 X 3 ESQUEJES', 80, 0, 2),
(66, 'A88', 'M6', 'SIEMBRA LANTANA BLANCA-MORADA-ZAPOTE M6 X 3 ESQUEJES', 60, 0, 2),
(67, 'A90', 'M14', 'SIEMBRA LENGUA DE DRAGON  M14 X 3 ESQUEJES', 92, 0, 2),
(68, 'A96', 'M14', 'SIEMBRA MANDEVILA M14 X 3 ESQUEJES', 142, 0, 2),
(69, 'B03', 'B6', 'SIEMBRA NEVADO B6 X 3 ESQUEJES o M6', 33, 0, 2),
(70, 'G66', 'M6', 'SIEMBRA PALMA MADAGASCAR M6 X 1 ESQUEJE ', 31, 0, 2),
(71, 'F73', 'B6', 'SIEMBRA PALMA MANILA X1 UNIDAD SEMILLA B6*6', 18, 0, 2),
(72, 'G37', 'B6', 'SIEMBRA PALMA PONY B 6*6-MATERA 14', 18, 0, 2),
(73, 'A80', '', 'SIEMBRA PALMA SICA HUEVO', 22, 0, 2),
(74, 'H56', 'B10', 'SIEMBRA PANDURATA B10*10 X 1 ESQUEJE', 74, 0, 2),
(75, 'H35', 'M6', 'SIEMBRA PINO EN ARENA X 1 ESQUEJE ', 25, 0, 2),
(76, 'B25', 'M6', 'SIEMBRA PINO REPOLLO M6 X 1 ESQUEJES', 49, 0, 2),
(77, 'H59', 'M14', 'SIEMBRA PLANTULAS', 33, 0, 2),
(78, 'A05', 'M14', 'SIEMBRA PLUMOSA X4', 70, 0, 2),
(79, 'I01', 'B10', 'SIEMBRA RAMO DE NOVIA B10*10', 76, 0, 2),
(80, 'G47', 'M6', 'SIEMBRA SALISIFOLIA FICUS M6 X 1 ESQUEJES', 22, 0, 2),
(81, 'F76', 'B11', 'SIEMBRA SANSEVIERIA B11 X 1 ESQUEJES', 46, 0, 2),
(82, 'H16', 'BANDEJA', 'SIEMBRA SEMILLAS GRANDES ', 13, 0, 2),
(83, 'H53', 'B10', 'SIEMBRA SPATOGLOTTIS B10X10 X 1 ESQUEJES', 108, 0, 2),
(84, 'H89', 'M8', 'SIEMBRA SUCULETA M8', 58, 0, 2),
(85, 'H36', 'M14', 'SIEMBRA TANGO BLANCO M14 X 3 ESQUEJES', 79, 0, 2),
(86, 'H32', 'M14', 'SIEMBRA TANGO MORADO M14 X 3 ESQUEJES', 79, 0, 2),
(87, 'I02', 'M14', 'SIEMBRA TREPADORA LILA X3', 79, 0, 2),
(88, 'G65', 'M14', 'SIEMBRA TRONCOS DEL DÓLAR BATALLA  Y JAPONES M14 X 3 ESQUEJES ', 145, 0, 2),
(89, 'B51', 'M14', 'SIEMBRA TUMBERGIA M14 X 3 ESQUEJES', 79, 0, 2),
(90, 'B09', 'B7', 'SIEMBRAPALMA ARECA X40 UNIDADES SEMILLA B7*6', 50, 0, 2),
(91, 'H75', 'BANDEJA', 'SIEMBRAS HOJAS DE SUCULENTA BANDEJA', 26, 0, 2),
(92, 'H76', 'M14', 'SIEMBRAS HOJAS LENGUA DE SUEGRA X UNO', 36, 0, 2),
(94, 'F56', '', 'DIA AL DESTAJO ', 49349, 0, 2),
(95, 'F78', '', 'DIA FESTIVO', 60560, 0, 2),
(96, 'Z02', '', 'FIN DE SEMANA', 60560, 0, 2),
(97, 'F57', '', 'HORA AL DESTAJO ', 5394, 0, 2),
(98, 'Z05', '', 'HORA FESTIVA DESTAJO', 7570, 0, 2),
(99, 'H72', '', 'PATINETA', 11629, 0, 2),
(101, 'H92', '', 'FIN DE SEMANA PTO VENTA', 60560, 0, 2),
(102, 'H93', '', 'HORAS EXTRAS CARGUE', 5394, 0, 2),
(103, 'B66', 'B10', 'LLENA B10X10', 46, 0, 2),
(104, 'B63', 'B10', 'LLENA B10X8', 36, 0, 2),
(105, 'B68', 'B11', 'LLENA B11X11', 46, 0, 2),
(106, 'B69', 'B12', 'LLENA B12X12', 55, 0, 2),
(107, 'B74', '516', 'LLENA B16X15', 54, 0, 2),
(108, 'B58', 'B6', 'LLENA B6X6', 26, 0, 2),
(109, 'B59', 'B7', 'LLENA B7X6', 23, 0, 2),
(110, 'B60', 'B8', 'LLENA B8X6', 23, 0, 2),
(111, 'B65', 'B9', 'LLENA B9X10', 38, 0, 2),
(112, 'B76', 'M10', 'LLENA M10', 15, 0, 2),
(114, 'B78', 'M14', 'LLENA M14', 25, 0, 2),
(115, 'B75', 'M6', 'LLENA M6 AL 17 JUNTA', 5, 0, 2),
(116, 'F37', 'M6', 'LLENA M6-12-15 SEPARADA', 11, 0, 2),
(117, 'H86', 'B7', 'TRASPLANTE B7X14', 81, 0, 2),
(118, 'H49', 'M14', 'TRASPLANTE AGLAONEMA M14 POR DIVISION', 142, 0, 2),
(119, 'H51', 'B10', 'TRASPLANTE AGLAONEMA PERDIZ B10X8 POR DIVISION', 150, 0, 2),
(120, 'F91', 'M14', 'TRASPLANTE ANTURIO M14', 101, 0, 2),
(121, 'F71', 'M20', 'TRASPLANTE ANTURIO M20 - M18', 118, 0, 2),
(122, 'B92', 'B10', 'TRASPLANTE B10X10', 81, 0, 2),
(123, 'H61', 'B10', 'TRASPLANTE B10X8', 81, 0, 2),
(124, 'B93', 'B11', 'TRASPLANTE B11*11 POR 1 MATERA', 112, 0, 2),
(125, 'H85', 'B11', 'TRASPLANTE B11*11 POR 2 MATERA', 158, 0, 2),
(126, 'B94', 'B12', 'TRASPLANTE B12X12 POR 1 MATERA', 110, 0, 2),
(127, 'H46', 'B12', 'TRASPLANTE B12X12 POR 2 MATERA', 160, 0, 2),
(128, 'B96', 'B14', 'TRASPLANTE B14X12', 138, 0, 2),
(129, 'B96', 'B14', 'TRASPLANTE B14X13 POR 1 MATERA', 138, 0, 2),
(130, 'H47', 'B14', 'TRASPLANTE B14X13 POR 2 MATERA AGLAONEMAS', 219, 0, 2),
(131, 'B97', 'B14', 'TRASPLANTE B14X14 - B15X14', 148, 0, 2),
(133, 'C02', 'B15', 'TRASPLANTE B15X18', 185, 0, 2),
(134, 'B99', 'B16', 'TRASPLANTE B16X15', 170, 0, 2),
(135, 'C03', 'B18', 'TRASPLANTE B18X18', 246, 0, 2),
(136, 'C06', 'B20', 'TRASPLANTE B20X25', 462, 0, 2),
(137, 'H50', 'B50', 'TRASPLANTE B50X50 POR 1 ESQUEJE', 395, 0, 2),
(138, 'C07', 'B50', 'TRASPLANTE B50X50 POR 2 ESQUEJES', 531, 0, 2),
(139, 'C08', 'B60', 'TRASPLANTE B60X60 ', 462, 0, 2),
(140, 'C09', 'B70', 'TRASPLANTE B70*70', 662, 0, 2),
(141, 'B83', 'B7', 'TRASPLANTE B7X6', 36, 0, 2),
(142, 'B89', 'B8', 'TRASPLANTE B8X14/7X14', 81, 0, 2),
(143, 'B84', 'B8', 'TRASPLANTE B8X6', 39, 0, 2),
(144, 'B86', 'B8', 'TRASPLANTE B8X9', 84, 0, 2),
(145, 'B90', 'B9', 'TRASPLANTE B9X10', 81, 0, 2),
(146, 'I06', 'B45', 'TRASPLANTE B45*55', 395, 0, 2),
(147, 'H63', 'M12', 'TRASPLANTE CACTUS M12', 110, 0, 2),
(148, 'H48', 'B8', 'TRASPLANTE CINTA LIRIOPE  B8X6', 74, 0, 2),
(149, 'C10', 'CANASTA', 'TRASPLANTE CNT', 296, 0, 2),
(150, 'G64', 'CANASTA', 'TRASPLANTE CNT RECUPERADA', 370, 0, 2),
(152, 'F95', 'M14', 'TRASPLANTE M14', 67, 0, 2),
(153, 'H37', 'M20', 'TRASPLANTE M20', 99, 0, 2),
(154, 'H57', 'M8', 'TRASPLANTE M8', 58, 0, 2),
(156, 'H62', 'M18', 'TRASPLANTE PALMA MADAGASCAR M14 A M18', 98, 0, 2),
(157, 'F40', 'B10', 'LLENA B10X10', 57, 0, 2),
(158, 'G67', 'B10', 'LLENA B10X8', 46, 0, 2),
(159, 'H81', 'B11', 'LLENA B11X11', 57, 0, 2),
(160, 'H82', 'B12', 'LLENA B12X12', 70, 0, 2),
(161, 'F33', 'B6', 'LLENA B6X6', 32, 0, 2),
(162, 'F80', 'B7', 'LLENA B7X6', 30, 0, 2),
(163, 'F43', 'B8', 'LLENA B8X6', 30, 0, 2),
(164, 'F53', 'B9', 'LLENA B9X10', 48, 0, 2),
(165, 'F32', 'B10', 'TRASPLANTE B10X10', 102, 0, 2),
(166, 'F89', 'B11', 'TRASPLANTE B11*11 POR 1 MATERA', 140, 0, 2),
(167, 'F20', 'B14', 'TRASPLANTE B14X12', 172, 0, 2),
(168, 'F98', 'B14', 'TRASPLANTE B14X15', 198, 0, 2),
(169, 'F19', 'B7', 'TRASPLANTE B7X6', 45, 0, 2),
(170, 'H40', 'B8', 'TRASPLANTE B8X14', 102, 0, 2),
(171, 'F38', 'B8', 'TRASPLANTE B8X6', 49, 0, 2),
(172, 'F54', 'B9', 'TRASPLANTE B9X10', 102, 0, 2),
(173, 'I14', 'B10', 'TP BAMBU GUADILLA RCP B10*10', 186, 0, 2),
(176, 'H95', 'M14', 'SIEMBRA CALANCHOE MEXICANO M14', 33, 0, 2),
(177, 'I13', '', 'REGADA DE BALASTRO', 51750, 0, 2),
(178, 'I04', 'B14', 'TRANSPLANTE B14*14 X 2 MATERAS', 185, 0, 2),
(179, 'I09', 'B8', 'TRANSPLANTE B8*9 RCP', 105, 0, 2),
(180, 'I05', 'B70', 'TRANSPLANTE B70*50', 518, 0, 2),
(181, 'H98', 'M6', 'SIEMBRA PALMA BELLA SEMILLA M6', 25, 0, 2),
(182, 'I07', 'M7', 'TP CACTUS M7', 58, 0, 2),
(183, 'H97', 'M6', 'SIEMBRA AROMATICAS M6', 25, 0, 2),
(184, 'I03', 'M14', 'SIEMBRA BAMBU GUADUILLA M14 semi', 110, 0, 2),
(186, 'I11', '', 'LAVADO DE PLASTICOS LARGO 50MTS', 20700, 0, 2),
(187, 'I10', '', 'LAVADO DE PLASTICOS CORTO 35 MTS', 15525, 0, 2),
(188, 'I12', '', 'LAVADO DE PLASTICOS SEMILLEROS', 10350, 0, 2),
(190, 'H80', '', 'AMARRADA DE POSTES X1', 1035, 0, 2),
(191, 'G81', '', 'AMARRADA DE POSTES X2', 2070, 0, 2),
(192, 'H42', '', 'ARREGLO DE MESAS/EMPAREJADA', 0, 0, 2),
(193, 'H69', '', 'BLOQUEOS', 4652, 0, 2),
(194, 'F31', '', 'BULTOS DE GALLINAZA', 110, 0, 2),
(195, 'G32', '', 'CAMINO DE PT CON EMPAREJADA', 3722, 0, 2),
(196, 'G74', '', 'COCIDA DE SARAN X METRO ', 349, 0, 2),
(197, 'F42', '', 'DESCARGE DECASCASCARILLA X PERSONA', 37214, 0, 2),
(198, 'G09', '', 'DESHIERBA DE MESAS POR METRO', 0, 0, 2),
(199, 'G94', '', 'ELABORAR MESAS EN PT', 2558, 0, 2),
(200, 'H71', '', 'EMPACADA DE GRAVA', 247, 0, 2),
(201, 'H67', '', 'FUNDIDA DE POSTES LARGOS HUECOS DE 30*80 ', 6978, 0, 2),
(202, 'G77', '', 'FUNDIDA DE TEMPLETE CON AMARRA HUECO DE 30*80', 4652, 0, 2),
(203, 'G87', '', 'FUNDIDA PATAS DE POSTES', 2558, 0, 2),
(204, 'C19', '', 'HUECOS DE 60*20', 1744, 0, 2),
(205, 'C20', '', 'HUECOS DE 90*30', 3489, 0, 2),
(206, 'G44', '', 'LIMPIEZA DE PISO/ MUY SUCIO', 233, 0, 2),
(207, 'H78', '', 'LIMPIEZA DE SANJON SACANDO BARRO', 233, 0, 2),
(208, 'H79', '', 'LIMPIEZA DE SANJON SIN BOTAR BARRO ', 116, 0, 2),
(209, 'G25', '', 'LLENA BOLSA CASCARILLA DE PINO ', 132, 0, 2),
(210, 'G19', '', 'LLENA BOLSA DE CAPOTE', 106, 0, 2),
(211, 'C28', '', 'LLENA BOLSA DE CASCARILLA', 99, 0, 2),
(212, 'C13', '', 'LLENA BOLSA DE TIERRA', 105, 0, 2),
(213, 'F82', '', 'LLENA BULTO CASCARA DE PINO', 418, 0, 2),
(214, 'G18', '', 'LLENA BULTO DE CAPOTE', 157, 0, 2),
(215, 'G20', '', 'LLENA BULTO DE CASCARILLA', 217, 0, 2),
(216, 'C11', '', 'LLENA BULTO DE TIERRA', 263, 0, 2),
(217, 'C12', '', 'LLENA MEDIO BULTO TIERRA ', 157, 0, 2),
(218, 'F81', '', 'PARRILLA PARA PT', 393, 0, 2),
(219, 'G88', '', 'PLAQUETA PLANCHON', 2558, 0, 2),
(220, 'C23', '', 'SANJON DE 10 ANCHO X 15 HONDO', 291, 0, 2),
(221, 'G73', '', 'TEMPLADA CUERDA DE TEMPLETE ', 4652, 0, 2),
(222, 'H68', '', 'TEMPLADA DE CUERDA LARGA DE LADO A LADO', 13955, 0, 2),
(223, 'G76', '', 'TEMPLETE FUNDIDA', 4140, 0, 2),
(224, 'G80', '', 'TUTORES ', 116, 0, 2),
(225, 'H70', '', 'VACIADA DE PACAS', 116, 0, 2),
(226, 'H96', 'B6', 'SIEMBRA EVANO B6*6', 12, 0, 2),
(227, 'H99', 'M14', 'SIEMBRA PALMA BELLA PLANTULA X3', 52, 0, 2),
(228, 'I08', 'M6-M14', 'TRASPLANTE PALMA MADAGASCAR M6 A M14', 86, 0, 2),
(229, 'F98', 'B14', 'TRASPLANTE 14*14 RCP', 185, 0, 2),
(230, 'I31', '', 'SIEMBRA 8*14', 25, 0, 2),
(231, 'H90', '', 'SIEMBRA SUCULETA M8', 58, 0, 2),
(232, 'I30', '', 'SIEMBRA HELECHO PEINE M14', 48, 0, 2),
(233, 'I21', '', 'TP 15*16 2 MATERAS', 207, 0, 2),
(234, 'I26', '', 'TP 10*10 2 MATERAS', 100, 0, 2),
(235, 'I27', '', 'TP 14*12-14*13 3 MATERAS', 212, 0, 2),
(236, 'I28', '', 'TP GUAYACAN 60*60 $700', 700, 0, 2),
(237, 'I35', '', ' TRASPLANTE 20*23 ', 395, 0, 2),
(238, 'I41', '', 'TP BOLSA 70*70 FINCA  ', 1000, 0, 2),
(239, 'I42', '', 'TP 8*6 POR 2 MATERAS', 50, 0, 2),
(240, 'I44', '', 'TP B70*50 POR 2 MATERAS', 0, 0, 2),
(241, 'I16', '', 'TP 14*14 RCP', 185, 0, 2),
(242, 'I23', '', ' TP BAMBU GUADILLA 10*10 RCP', 180, 0, 2),
(243, 'I24', '', 'TP 14*12-14*13 POR 2 MATERAS RCP', 209, 0, 2),
(244, 'I39', '', 'TP B50X50 RCP', 494, 0, 2),
(245, 'I32', '', 'LLENA DE ABONOS, ARENA, PIEDRA N1, N2 Y N3', 25, 0, 2),
(246, 'I33', '', 'LLENA DE CHIP DE COCO', 139, 0, 2),
(247, 'I34', '', 'LLENA DE PINO PATULA', 139, 0, 2),
(248, 'I17', '', 'ENVUELTA DE PACAS', 500, 0, 2),
(249, 'I18', '', 'DESBARRE DE ZANJAS', 250, 0, 2),
(250, 'I19', '', 'EMPACADA BULTO DE PINO $ 1000', 1000, 0, 2),
(251, 'I20', '', 'DESCARGUE GALLINAZA BULTO', 800, 0, 2),
(252, 'I25', '', 'DESBARRE ZANJA PRINCIPAL', 450, 0, 2),
(253, 'I37', '', 'EMPACADA BULTO DE PINO $700', 700, 0, 2),
(254, 'I40', '', 'VACIADA DE EQUINAZA', 116, 0, 2),
(255, 'I43', '', 'FUNDIDA DE TUBOS', 1500, 0, 2),
(256, 'I45 ', '', 'SIEMBRA EN CUBETAS', 23, 0, 2),
(257, 'I46 ', '', 'AJUSTE VALOR LABOR', 0, 0, 2),
(258, 'I48', '', 'PANDURATA X 3 ESQUEJES M14', 190, 0, 2),
(259, 'I38', '', 'LLENA 8*14', 57, 0, 2),
(260, 'I47', '', 'SIEMBRA DE CACTUS EN BANDEJA', 20, 0, 2),
(261, 'I49', '', 'DESCARGUE MEDIO DE CASCARILLA X PERSONA ', 18607, 0, 2),
(262, 'I50', '', 'TRASPLANTE B14*12/B14*13 X2 MATERAS', 175, 0, 2),
(263, 'I51', '', 'LLENA DE PIEDRA N4 Y N7', 160, 0, 2);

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
(11, 'referrals', 'referrals', 'Controllers/Referrals.php', 'fa-cash-register', 'Remisiones', 'Remisiones', '', 'devel,salesman,administrator,dispatcher', 'devel,salesman,administrator,dispatcher'),
(12, 'extraction', 'extraction', 'Controllers/Extraction.php', 'fa-tractor', 'Extracción', 'Extracción', '', 'devel,salesman,dispatcher,administrator', 'devel,salesman,dispatcher,administrator'),
(13, 'dispatch', 'dispatch', 'Controllers/Dispatch.php', 'fa-truck-loading', 'Despacho', 'Despacho', '', 'devel,salesman,dispatcher,administrator', 'devel,salesman,dispatcher,administrator');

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
(28, 10, 'order', 'return $path.\'/order\';', '', '', '', 'table', '2', 'devel,salesman'),
(29, 11, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action global add', 'Importar remisiones', 'global', '', 'devel,salesman'),
(30, 12, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de despacho', 'global', '', 'devel,dispatcher'),
(31, 12, 'print', 'return $path.\'/print\';', 'fa-print', 'action card print', 'Imprimir orden de recogida', 'card', '', 'devel,dispatcher'),
(32, 12, 'stop', 'return $path.\'/stop/\'.$extraction[\'extraction_id\'];', 'fa-stopwatch', 'action table stop', 'Finalizar tarea', 'table', '17', 'devel,dispatcher'),
(33, 13, 'screens', 'return $path.\'/screens\';', 'fa-desktop', 'action global add', 'Cambiar división de pantalla', 'global', '', 'devel,dispatcher'),
(34, 13, 'load', 'return $path.\'/load/\'.$item[\'product_id\'];', '', '', '', 'table', '17', 'devel,dispatcher'),
(35, 13, 'add', 'return $path.\'/add/\'.$item[\'product_id\'];', '', '', '', 'table', '17', 'devel,dispatcher');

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
  `product_id` varchar(20) COLLATE utf8_bin NOT NULL,
  `product_description` varchar(128) COLLATE utf8_bin NOT NULL,
  `packing` varchar(4) COLLATE utf8_bin DEFAULT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`product_id`, `product_description`, `packing`, `status`) VALUES
('101130000000000', 'LIRIO M14', NULL, 2),
('101570000000000', 'AGLAONEMA PERDIZ BLANCA M14', NULL, 2),
('1032000000000', 'TIERRA BULTO', NULL, 2),
('103890000000000', 'AGLAONEMA PERDIZ BLANCA EN KOKEDAMA', NULL, 2),
('10718000000000', 'CACTUS CEREUS HEXAGONUS B20 X 3', NULL, 2),
('11071000000', 'PANDURATA BAMBINO B14', NULL, 2),
('111180000000', 'PALMA ARECA B14 MAS DE 1 MTR CON 50 CM', NULL, 2),
('11216000000', 'GARZA SENSACIÓN B20', NULL, 2),
('1132900000000', 'PINO LIMON BRASILERO', NULL, 2),
('1134400000000', 'CHEFLERA GOODCAPELLA KOKEDAMA', NULL, 2),
('1146100000000', 'PALMA MADAGASCAR M14', NULL, 2),
('1148600000000', 'PANDURATA BAMBINO M14', NULL, 2),
('1176800000000', 'ALONDRA', NULL, 2),
('1194200000000', 'FLOR DEL DESIERTO B10 MEDIANA', NULL, 2),
('1209400000000', 'FILOENDRO MOONLIGHT B50', NULL, 2),
('1211400000000', 'MERYGOL', NULL, 2),
('1966000000000', 'ALOCASIA VARIEGADA B20', NULL, 2),
('1976000000000', 'ANTURIO  IMPORTADO M14', NULL, 2),
('200100000', 'ASTROMELIO CENTRO ROJO B12 (30CM SAN JOAQUIN)', NULL, 2),
('2121000000000', 'CALANCHOE DOBLE M12', NULL, 2),
('2128000000000', 'CALATHEA MEDALLON B14 (30CM)', NULL, 2),
('2140000000000', 'CARAMBOLO ICAMBOLO  PRO B8X16 (50CM)', NULL, 2),
('2156000000000', 'CHEFLERA GOODCAPELLA B09 (20CM)', NULL, 2),
('2196000000000', 'CRISANTEMO M14', NULL, 2),
('2204000000000', 'DALIA DE COLOR M14', NULL, 2),
('2231000000000', 'DURANTA LIMON B07 (7CM)', NULL, 2),
('2232000000000', 'DURANTA LIMON B09', NULL, 2),
('2275000000000', 'GARDENIA B10 (40CM)', NULL, 2),
('2284000000000', 'GLOXINIA M14', NULL, 2),
('2313000000000', 'GUAYACAN U OCOBO AMARILLO-LILA B20', NULL, 2),
('2328000000000', 'HELECHO COSTEÑO CNT (60CM)', NULL, 2),
('2336000000000', 'HELICONIA ENANA B10 (30CM)', NULL, 2),
('2345000000000', 'HORTENSIA COMUN B10 (40CM)', NULL, 2),
('2367000000000', 'JAZMIN DE NOCHE SANDALO B-10', NULL, 2),
('2469000000000', 'NOVIO M14 (25CM)', NULL, 2),
('2503000000000', 'PALMA BELLA B10', NULL, 2),
('2659000000000', 'ROSA B8X16', NULL, 2),
('2688000000000', 'SWINGLEA B8X16 (50CM)', NULL, 2),
('2709000000000', 'TRONCO DE LA FELICIDAD X 5 B14 (1MTR)', NULL, 2),
('4009000000000', 'EUFORBIA B10', NULL, 2),
('436500000000', 'AMANZA MACHOS B 7', NULL, 2),
('50000000000', 'GUINEA (BESITO ISRAELI) M14 IMPORTADA DE FLOR GRANDE', NULL, 2),
('610500000000', 'PALMA ARECA B50', NULL, 2),
('632000000000', 'GOTELIA (TORENIA) B8', NULL, 2),
('632900000000', 'AGLAONEMA AURORA B14', NULL, 2),
('6694000000', 'PALMA MANILA B60', NULL, 2),
('6709000000000', 'AGLAONEMA AURORA M14', NULL, 2),
('725200000000', 'AGLAONEMA DUD B14', NULL, 2),
('7588000000000', 'CACTUS INGERTO M8', NULL, 2),
('7754000000000', 'AGLAONEMA MARIPOSA B14 (BUTTERFLY)', NULL, 2),
('790800000000', 'SANSEVIERA AMARILLA B10', NULL, 2),
('82270000000000', 'TORRE BAMBU CANASTO N.2 64 CM', NULL, 2),
('87510000000000', 'AGLAONEMA REINA M-14', NULL, 2),
('90860000000000', 'HELECHO BOSTON ROSAL B14', NULL, 2),
('93080000000000', 'CINTA BLANCA EN KOKEDAMA', NULL, 2),
('93120000000000', 'AGLAONEMA AURORA EN KOKEDAMA', NULL, 2),
('94100000000000', 'AGLAONEMA PERDIZ VERDE EN KOKEDAMA', NULL, 2),
('95080000000000', 'AGLAONEMA MARIPOSA EN KOKEDAMA', NULL, 2),
('97350000000000', 'PALMA BELLA EN KOKEDAMA', NULL, 2),
('98880000000000', 'AGLAONEMA PERDIZ BLANCA B14', NULL, 2),
('99450000000000', 'VERDOLAGA Y/O PORTULACA B14', NULL, 2),
('R2577000000000', 'PALMA Z B10', NULL, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `referrals`
--

CREATE TABLE `referrals` (
  `referral_id` int(11) NOT NULL,
  `client_id` bigint(20) NOT NULL,
  `referral_date` date NOT NULL,
  `filename` varchar(25) COLLATE utf8_bin NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `referrals`
--

INSERT INTO `referrals` (`referral_id`, `client_id`, `referral_date`, `filename`, `created_by`, `creation_date`, `status`) VALUES
(1283, 7, '2021-09-02', 'remision3.xls', 1, '2021-09-02 18:40:27', 14),
(1289, 901306329, '2021-09-02', 'remision1.xls', 1, '2021-09-02 07:50:02', 14),
(1290, 15903444, '2021-09-02', 'remision1.xls', 1, '2021-09-02 08:09:36', 14),
(1291, 901310304, '2021-09-02', 'remision1.xls', 1, '2021-09-02 08:57:51', 14),
(2966, 1, '2021-09-02', 'remision2.xls', 1, '2021-09-02 10:57:12', 14),
(2967, 2, '2021-09-02', 'remision2.xls', 1, '2021-09-02 11:01:41', 14),
(2968, 3, '2021-09-02', 'remision2.xls', 1, '2021-09-02 11:11:48', 14),
(2969, 4, '2021-09-02', 'remision2.xls', 1, '2021-09-02 11:14:21', 14),
(2970, 5, '2021-09-02', 'remision2.xls', 1, '2021-09-02 11:16:55', 14),
(2971, 6, '2021-09-02', 'remision2.xls', 1, '2021-09-02 11:18:04', 14);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `referral_items`
--

CREATE TABLE `referral_items` (
  `referral_id` int(11) NOT NULL,
  `product_id` varchar(20) COLLATE utf8_bin NOT NULL,
  `section` varchar(6) COLLATE utf8_bin NOT NULL,
  `quantity` int(11) NOT NULL,
  `ready` int(11) NOT NULL,
  `loaded` int(11) NOT NULL,
  `insert_date` datetime NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `referral_items`
--

INSERT INTO `referral_items` (`referral_id`, `product_id`, `section`, `quantity`, `ready`, `loaded`, `insert_date`, `status`) VALUES
(1283, '101130000000000', '03', 2, 0, 0, '2021-09-02 18:40:27', 17),
(1283, '1211400000000', '03', 4, 0, 0, '2021-09-02 18:40:27', 17),
(1283, '2121000000000', '013', 4, 0, 0, '2021-09-02 18:40:27', 17),
(1283, '2196000000000', '03', 4, 0, 0, '2021-09-02 18:40:27', 17),
(1283, '2275000000000', '03', 1, 0, 0, '2021-09-02 18:40:27', 17),
(1283, '2284000000000', '03', 4, 0, 0, '2021-09-02 18:40:27', 17),
(1283, '2367000000000', '3', 1, 0, 0, '2021-09-02 18:40:27', 17),
(1283, '2659000000000', '03', 4, 0, 0, '2021-09-02 18:40:27', 17),
(1283, '2709000000000', '03', 4, 0, 0, '2021-09-02 18:40:27', 17),
(1283, '610500000000', '3A', 3, 0, 0, '2021-09-02 18:40:27', 17),
(1289, '1966000000000', '015', 2, 0, 0, '2021-09-02 07:50:11', 17),
(1289, '2231000000000', '011', 600, 0, 0, '2021-09-02 07:48:42', 17),
(1289, '2336000000000', '04', 50, 0, 0, '2021-09-02 07:50:02', 17),
(1289, '436500000000', '02', 20, 0, 0, '2021-09-02 07:48:19', 17),
(1289, '6694000000', '3A', 1, 0, 0, '2021-09-02 07:49:51', 17),
(1290, '101570000000000', '010', 2, 0, 0, '2021-09-02 08:09:36', 17),
(1290, '11216000000', '01', 2, 0, 0, '2021-09-02 08:09:36', 17),
(1290, '1146100000000', '013', 2, 0, 0, '2021-09-02 08:09:36', 17),
(1290, '1148600000000', '01', 1, 0, 0, '2021-09-02 08:09:36', 17),
(1290, '2128000000000', '010', 1, 0, 0, '2021-09-02 08:09:36', 17),
(1290, '632900000000', '010', 1, 0, 0, '2021-09-02 08:09:36', 17),
(1290, '725200000000', '010', 1, 0, 0, '2021-09-02 08:09:36', 17),
(1290, '790800000000', '05', 4, 0, 0, '2021-09-02 08:09:36', 17),
(1290, '98880000000000', '010', 1, 0, 0, '2021-09-02 08:09:36', 17),
(1290, 'R2577000000000', '017', 2, 0, 0, '2021-09-02 08:09:36', 17),
(1291, '103890000000000', '1A', 2, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '10718000000000', '013', 2, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '11071000000', '014', 10, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '1134400000000', '1A', 2, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '1209400000000', '01', 3, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '2156000000000', '05', 3, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '2328000000000', '07', 1, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '2503000000000', '01', 5, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '4009000000000', '013', 20, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '790800000000', '05', 20, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '93080000000000', '1A', 2, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '93120000000000', '1A', 3, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '94100000000000', '1A', 3, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '95080000000000', '1A', 1, 0, 0, '2021-09-02 08:57:51', 17),
(1291, '97350000000000', '1A', 2, 0, 0, '2021-09-02 08:57:51', 17),
(2966, '1132900000000', '03', 5, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '1194200000000', '', 1, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '200100000', '014', 4, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '2140000000000', '03', 2, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '2232000000000', '05', 30, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '2313000000000', '03', 4, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '2345000000000', '03', 2, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '50000000000', '010', 4, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '6709000000000', '010', 3, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '725200000000', '010', 2, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '7588000000000', '013', 1, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '790800000000', '015', 6, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '87510000000000', '010', 4, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '90860000000000', '04', 3, 0, 0, '2021-09-02 10:57:12', 17),
(2966, '99450000000000', '08', 2, 0, 0, '2021-09-02 10:57:12', 17),
(2967, '1032000000000', '019', 4, 0, 0, '2021-09-02 11:01:41', 17),
(2967, '111180000000', '3A', 2, 0, 0, '2021-09-02 11:01:41', 17),
(2967, '1976000000000', '1A', 1, 0, 0, '2021-09-02 11:01:41', 17),
(2967, '2204000000000', '03', 2, 0, 0, '2021-09-02 11:01:41', 17),
(2967, '2469000000000', '1A', 3, 0, 0, '2021-09-02 11:01:41', 17),
(2967, '725200000000', '010', 2, 0, 0, '2021-09-02 11:01:41', 17),
(2967, '7754000000000', '010', 2, 0, 0, '2021-09-02 11:01:41', 17),
(2967, '82270000000000', '1A', 2, 0, 0, '2021-09-02 11:01:41', 17),
(2968, '2232000000000', '05', 200, 0, 0, '2021-09-02 11:11:48', 17),
(2969, '4009000000000', '013', 2, 0, 0, '2021-09-02 11:14:21', 17),
(2970, '2231000000000', '011', 200, 0, 0, '2021-09-02 11:16:55', 17),
(2970, '2231000000000', '011', 50, 0, 0, '2021-09-02 18:56:43', 17),
(2970, '2688000000000', '04', 100, 0, 0, '2021-09-02 11:16:55', 17),
(2971, '1176800000000', '03', 5, 0, 0, '2021-09-02 11:18:04', 17),
(2971, '2659000000000', '03', 5, 0, 0, '2021-09-02 11:18:04', 17),
(2971, '632000000000', '010', 5, 0, 0, '2021-09-02 11:18:04', 17),
(2971, '790800000000', '015', 3, 0, 0, '2021-09-02 11:18:04', 17);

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
  `module` varchar(128) COLLATE utf8_bin NOT NULL,
  `icon` varchar(25) COLLATE utf8_bin NOT NULL,
  `class` varchar(10) COLLATE utf8_bin NOT NULL,
  `title` varchar(25) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `status_descriptions`
--

INSERT INTO `status_descriptions` (`status`, `description`, `module`, `icon`, `class`, `title`) VALUES
(0, 'Bloqueado', 'users,workers,clients', 'fa-lock', '', 'Registro inalterable'),
(1, 'Inactivo', 'users,workers,clients', 'fa-ban', 'disabled', 'Registro inactivo'),
(2, 'Activo', 'users,workers,clients', 'fa-check-circle', 'enabled', 'Registro activo'),
(3, 'Alerta', 'users,workers,clients', 'fa-exclamation-triangle', 'warning', 'Registro en alerta'),
(4, 'Labor ingresada', 'tasks', 'fa-exclamation-triangle', 'warning', 'Labor ingresada'),
(5, 'Labor liquidada', 'tasks', 'fa-play-circle', 'enabled', 'Labor liquidada'),
(6, 'Labor eliminada', 'tasks', 'fa-trash', '', 'Labor eliminada'),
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
(17, 'En trámite', 'extraction,dispatch', 'fa-exclamation-triangle', 'warning', 'Extracción en trámite'),
(18, 'Preparado', 'extraction,dispatch', 'fa-check-circle', 'warning', 'Producto preparado'),
(19, 'Cargado', 'extraction,dispatch', 'fa-check-circle', 'enabled', 'Producto cargado');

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
(4, '2021-08-13', 87, 114, 1, 6, 2, 8, '20*7', 140, 25, '', 3, '2021-08-21 10:09:46', NULL, 4),
(5, '2021-08-13', 87, 21, 1, 6, 2, 8, '50*7', 350, 117, '', 3, '2021-08-21 10:10:43', NULL, 4),
(6, '2021-08-14', 87, 47, 1, 6, 2, 61, '186*15+10', 2800, 17, '', 3, '2021-08-21 10:14:11', NULL, 4),
(7, '2021-08-16', 87, 47, 1, 6, 2, 61, '177*6+5', 1067, 17, '', 3, '2021-08-21 10:16:27', NULL, 4),
(8, '2021-08-16', 87, 82, 1, 6, 2, 61, '200', 200, 13, '', 3, '2021-08-21 10:17:44', NULL, 4),
(9, '2021-08-16', 87, 114, 1, 6, 2, 20, '16*15', 240, 25, '', 3, '2021-08-21 10:22:57', NULL, 4),
(10, '2021-08-13', 27, 144, 1, 5, 2, 8, '11*8+4', 92, 84, '', 3, '2021-08-21 10:25:24', NULL, 4),
(11, '2021-08-16', 87, 114, 1, 6, 2, 62, '46*15', 690, 25, '', 3, '2021-08-21 10:33:21', NULL, 4),
(12, '2021-08-16', 87, 114, 1, 6, 2, 18, '25*7', 175, 25, '', 3, '2021-08-21 10:36:17', NULL, 4),
(13, '2021-08-17', 87, 114, 1, 6, 2, 14, '4*7+2', 30, 25, '', 3, '2021-08-21 10:39:37', NULL, 4),
(14, '2021-08-17', 87, 68, 1, 6, 2, 14, '4*7+2', 30, 142, '', 3, '2021-08-21 10:45:35', NULL, 4),
(15, '2021-08-17', 87, 18, 1, 6, 2, 62, '14*15+12', 222, 53, '', 3, '2021-08-21 10:58:11', NULL, 4),
(16, '2021-08-18', 87, 18, 1, 6, 2, 62, '22*15*10', 3300, 53, '', 3, '2021-08-21 11:01:07', NULL, 4),
(17, '2021-08-13', 27, 144, 1, 3, 2, 9, '51*8+2', 410, 84, '', 3, '2021-08-21 11:09:47', NULL, 4),
(18, '2020-08-13', 27, 143, 1, 3, 1, 4, '41*8+6', 334, 39, '', 3, '2021-08-21 11:13:22', NULL, 4),
(19, '2021-08-13', 15, 141, 1, 2, 3, 62, '100*12', 1200, 36, '', 3, '2021-08-21 11:20:05', NULL, 4),
(20, '2021-08-14', 15, 143, 1, 3, 1, 32, '50*9+3', 453, 39, '', 3, '2021-08-21 11:20:59', NULL, 4),
(21, '2021-08-17', 15, 142, 1, 2, 2, 26, '35*11+7', 392, 81, '', 3, '2021-08-21 11:22:25', NULL, 4),
(22, '2021-08-18', 15, 144, 1, 2, 2, 8, '63*8+3', 507, 84, '', 3, '2021-08-21 11:23:06', NULL, 4),
(23, '2021-08-19', 15, 144, 1, 3, 2, 3, '56*6+2', 338, 84, '', 3, '2021-08-21 11:24:03', NULL, 4),
(24, '2021-08-19', 15, 144, 1, 3, 2, 3, '56*6+2', 338, 84, '', 3, '2021-08-21 11:24:06', NULL, 4),
(25, '2021-08-19', 15, 144, 1, 3, 2, 8, '11*8+2', 90, 84, '', 3, '2021-08-21 11:24:45', NULL, 4),
(26, '2021-08-20', 15, 124, 1, 3, 2, 30, '10*8', 80, 112, '', 3, '2021-08-21 11:25:51', NULL, 4),
(27, '2021-08-20', 15, 124, 1, 3, 2, 38, '118*7', 826, 112, '', 3, '2021-08-21 11:26:25', NULL, 4),
(28, '2021-08-13', 89, 58, 1, 2, 2, 19, '113*9', 1017, 49, '', 3, '2021-08-21 11:28:38', NULL, 4),
(29, '2021-08-13', 89, 81, 1, 3, 2, 33, '78*7+6', 552, 46, '', 3, '2021-08-21 11:31:52', NULL, 4),
(30, '2021-08-17', 111, 111, 1, 1, 3, 70, '53*8+6', 430, 38, '', 3, '2021-08-21 11:37:30', NULL, 4),
(31, '2021-08-17', 111, 104, 1, 1, 3, 78, '65*6+1', 391, 36, '', 3, '2021-08-21 11:38:13', NULL, 4),
(32, '2021-08-17', 111, 122, 1, 1, 3, 22, '29*7+2', 205, 81, '', 3, '2021-08-21 11:38:52', NULL, 4),
(33, '2021-08-17', 111, 103, 1, 1, 3, 15, '29*7', 203, 46, '', 3, '2021-08-21 11:39:47', NULL, 4),
(34, '2021-08-18', 111, 104, 1, 1, 3, 78, '52*6+3', 315, 36, '', 3, '2021-08-21 11:41:05', NULL, 4),
(35, '2021-08-18', 111, 128, 1, 1, 3, 119, '44*3', 132, 138, '', 3, '2021-08-21 11:43:28', NULL, 4),
(36, '2021-08-18', 111, 128, 1, 1, 3, 119, '44*3', 132, 138, '', 3, '2021-08-21 11:43:30', NULL, 4),
(37, '2021-08-19', 111, 128, 1, 1, 3, 30, '10*2+2', 22, 138, '', 3, '2021-08-21 11:46:12', NULL, 4),
(38, '2021-08-19', 111, 128, 1, 1, 3, 30, '60*3+1', 181, 138, '', 3, '2021-08-21 11:47:39', NULL, 4),
(39, '2021-08-19', 111, 128, 1, 1, 3, 10, '20*3', 60, 138, '', 3, '2021-08-21 11:53:42', NULL, 4),
(40, '2021-08-13', 89, 97, 1, 6, 2, 1, '3', 3, 5394, '', 3, '2021-08-23 07:27:14', NULL, 4),
(41, '2021-08-14', 89, 51, 1, 6, 2, 25, '110*17', 1870, 28, '', 3, '2021-08-23 07:28:52', NULL, 4),
(42, '2021-08-16', 89, 51, 1, 6, 2, 27, '105*17', 1785, 28, '', 3, '2021-08-23 07:33:39', NULL, 4),
(43, '2021-08-17', 87, 47, 1, 6, 2, 61, '7*200', 1400, 17, '', 3, '2021-08-23 07:36:40', NULL, 4),
(44, '2021-08-13', 111, 143, 1, 11, 3, 1, '176*8+1', 1409, 39, '', 3, '2021-08-23 07:43:48', NULL, 4),
(45, '2021-08-18', 111, 128, 1, 10, 3, 1, '68*3', 204, 138, '', 3, '2021-08-23 07:48:53', NULL, 4),
(46, '2021-08-20', 111, 129, 1, 4, 2, 1, '16*3+2', 50, 138, '', 3, '2021-08-23 07:51:12', NULL, 4),
(47, '2021-08-20', 111, 145, 1, 4, 2, 3, '65*9', 585, 81, '', 3, '2021-08-23 07:53:11', NULL, 4),
(48, '2021-08-20', 111, 117, 1, 4, 2, 28, '9*11+4', 103, 81, '', 3, '2021-08-23 07:57:55', NULL, 4),
(49, '2021-08-20', 111, 117, 1, 4, 2, 28, '9*11+4', 103, 81, '', 3, '2021-08-23 07:57:56', NULL, 4),
(50, '2021-08-14', 111, 117, 1, 4, 2, 1, '29*4+6', 122, 81, '', 3, '2021-08-23 08:12:35', NULL, 4),
(51, '2021-08-17', 89, 27, 1, 6, 2, 18, '25*7', 175, 79, '', 4, '2021-08-23 13:21:23', NULL, 4),
(52, '2021-08-14', 89, 97, 1, 6, 2, 1, '3', 3, 5394, '', 4, '2021-08-23 13:22:04', NULL, 4),
(53, '2021-08-17', 89, 97, 1, 6, 2, 1, '3', 3, 5394, '', 4, '2021-08-23 13:22:45', NULL, 4),
(54, '2021-08-18', 89, 53, 1, 6, 2, 74, '82*7+4', 578, 74, '', 4, '2021-08-23 13:23:51', NULL, 4),
(55, '2021-08-18', 89, 97, 1, 6, 2, 1, '3', 3, 5394, '', 4, '2021-08-23 13:24:28', NULL, 4),
(56, '2021-08-19', 89, 53, 1, 6, 2, 74, '50*7', 350, 74, '', 4, '2021-08-23 13:25:22', NULL, 4),
(57, '2021-08-19', 89, 97, 1, 6, 2, 1, '3', 3, 5394, '', 4, '2021-08-23 13:25:51', NULL, 4),
(58, '2021-08-19', 89, 85, 1, 6, 2, 14, '18*7+2', 128, 79, '', 4, '2021-08-23 13:26:59', NULL, 4),
(59, '2021-08-19', 89, 85, 1, 6, 2, 14, '18*7+2', 128, 79, '', 4, '2021-08-23 13:26:59', NULL, 4),
(60, '2021-08-19', 89, 97, 1, 6, 2, 1, '3', 3, 5394, '', 4, '2021-08-23 13:27:31', NULL, 4),
(61, '2021-08-13', 118, 51, 1, 6, 2, 27, '80*17', 1360, 28, '', 4, '2021-08-23 13:28:39', NULL, 4),
(62, '2021-08-16', 118, 51, 1, 6, 2, 25, '70*17', 1190, 28, '', 4, '2021-08-23 13:29:45', NULL, 4),
(63, '2021-08-17', 118, 51, 1, 6, 2, 27, '70*17', 1190, 28, '', 4, '2021-08-23 13:30:37', NULL, 4),
(64, '2021-08-13', 48, 145, 1, 4, 2, 5, '68*9+4', 616, 81, '', 3, '2021-08-24 11:30:22', NULL, 4),
(65, '2021-08-23', 26, 152, 1, 1, 3, 1, '21*6+4', 130, 67, '', 4, '2021-08-24 11:31:03', NULL, 4),
(66, '2021-08-13', 48, 117, 1, 4, 2, 26, '9*11+3', 102, 81, '', 3, '2021-08-24 11:32:34', NULL, 4),
(67, '2021-08-13', 48, 103, 1, 4, 2, 20, '11*9+1', 100, 46, '', 3, '2021-08-24 11:36:22', NULL, 4),
(68, '2021-08-23', 26, 152, 1, 1, 3, 1, '150*5', 750, 67, '', 4, '2021-08-24 11:37:52', NULL, 4),
(69, '2021-08-14', 48, 117, 1, 4, 2, 1, '29*11+6', 325, 81, '', 3, '2021-08-24 11:38:13', NULL, 4),
(70, '2021-08-17', 48, 128, 1, 15, 4, 150, '33*3+1', 100, 138, '', 3, '2021-08-24 11:40:09', NULL, 4),
(71, '2021-08-17', 48, 128, 1, 2, 4, 113, '23*3+2', 71, 138, '', 3, '2021-08-24 11:41:20', NULL, 4),
(72, '2021-08-17', 48, 128, 1, 2, 4, 119, '56*3+2', 170, 138, '', 3, '2021-08-24 11:42:26', NULL, 4),
(73, '2021-08-17', 26, 32, 1, 1, 3, 1, '62*8+4', 500, 92, '', 4, '2021-08-24 11:44:34', NULL, 4),
(74, '2021-08-19', 26, 114, 1, 1, 3, 1, '35*5', 175, 25, '', 4, '2021-08-24 11:46:34', NULL, 4),
(75, '2021-08-19', 48, 128, 1, 5, 2, 37, '21*3', 63, 138, '', 3, '2021-08-24 11:50:20', NULL, 4),
(76, '2021-08-19', 48, 128, 1, 5, 2, 35, '39*3', 117, 138, '', 3, '2021-08-24 11:52:30', NULL, 4),
(77, '2021-08-19', 48, 128, 1, 5, 2, 43, '33*3+1', 100, 138, '', 3, '2021-08-24 11:53:37', NULL, 4),
(78, '2021-08-19', 48, 128, 1, 5, 2, 13, '16*3+2', 50, 138, '', 3, '2021-08-24 11:54:35', NULL, 4),
(79, '2021-08-19', 48, 104, 1, 5, 2, 45, '14*7+2', 100, 36, '', 3, '2021-08-24 11:55:53', NULL, 4),
(80, '2021-08-20', 48, 141, 1, 2, 3, 43, '137*9+3', 1236, 36, '', 3, '2021-08-24 11:57:22', NULL, 4),
(81, '2021-08-21', 48, 141, 1, 2, 3, 63, '72*2', 144, 36, '', 3, '2021-08-24 11:58:30', NULL, 4),
(82, '2021-08-14', 26, 26, 1, 6, 2, 45, '20*25', 500, 62, '', 4, '2021-08-24 13:26:53', NULL, 4),
(83, '2021-08-19', 26, 77, 1, 10, 3, 1, '33*5', 165, 33, '', 4, '2021-08-24 13:30:06', NULL, 4),
(84, '2021-08-19', 26, 77, 1, 10, 3, 1, '33*5', 165, 33, '', 4, '2021-08-24 13:30:07', NULL, 4),
(85, '2021-08-19', 26, 77, 1, 10, 3, 1, '33*5', 165, 33, '', 4, '2021-08-24 13:30:12', NULL, 4),
(86, '2021-08-23', 48, 117, 1, 2, 2, 28, '63*11+4', 697, 81, '', 3, '2021-08-24 13:31:20', NULL, 4),
(87, '2021-08-17', 48, 137, 1, 2, 4, 1, '25*2', 50, 395, '', 3, '2021-08-24 13:34:25', NULL, 4),
(88, '2021-08-20', 26, 119, 1, 10, 3, 89, '56*6', 336, 150, '', 4, '2021-08-24 13:35:08', NULL, 4),
(89, '2021-08-21', 26, 119, 1, 10, 3, 86, '61*6+4', 370, 150, '', 4, '2021-08-24 13:37:21', NULL, 4),
(90, '2021-08-19', 48, 149, 1, 5, 2, 26, '3*4', 12, 296, '', 3, '2021-08-24 13:40:24', NULL, 4),
(91, '2021-08-19', 48, 149, 1, 5, 2, 26, '3*4+3', 15, 296, '', 3, '2021-08-24 13:41:48', NULL, 4),
(92, '2021-08-19', 48, 149, 1, 5, 2, 26, '4*5+4', 24, 296, '', 3, '2021-08-24 13:42:47', NULL, 4),
(93, '2021-08-19', 48, 129, 1, 5, 2, 29, '20*3', 60, 138, '', 3, '2021-08-24 13:45:30', NULL, 4),
(94, '2021-08-23', 26, 103, 1, 10, 3, 14, '50*5+3', 253, 46, '', 4, '2021-08-24 13:50:01', NULL, 4),
(95, '2021-08-23', 26, 26, 1, 6, 2, 45, '28*21+2', 590, 62, '', 4, '2021-08-24 13:50:01', NULL, 4),
(96, '2021-08-23', 56, 131, 1, 2, 4, 1, '24*3', 72, 148, '', 3, '2021-08-24 14:56:44', NULL, 4),
(97, '2021-08-23', 56, 229, 1, 2, 4, 1, '26*3', 78, 185, '', 3, '2021-08-24 14:56:44', NULL, 4),
(98, '2021-08-21', 56, 143, 1, 3, 1, 49, '16*6+3', 99, 39, '', 3, '2021-08-24 14:56:44', NULL, 4),
(99, '2021-08-21', 56, 143, 1, 3, 1, 45, '26*6+3', 159, 39, '', 3, '2021-08-24 14:56:44', NULL, 4),
(100, '2021-08-23', 56, 180, 1, 3, 4, 1, '3*2+1', 7, 518, '', 3, '2021-08-24 14:56:44', NULL, 4),
(101, '2021-08-21', 56, 143, 1, 3, 1, 48, '32*6+1', 193, 39, '', 3, '2021-08-24 14:56:44', NULL, 4),
(102, '2021-08-17', 56, 152, 1, 17, 5, 1, '102*9+6', 924, 67, '', 3, '2021-08-24 14:56:44', NULL, 4),
(103, '2021-08-23', 56, 197, 1, 1, 5, 1, '1/2', 0.5, 37214, '', 3, '2021-08-24 14:56:44', NULL, 4),
(104, '2021-08-18', 56, 152, 1, 17, 5, 1, '117*9+3', 1056, 67, '', 3, '2021-08-24 14:56:44', NULL, 4),
(105, '2021-08-20', 56, 152, 1, 17, 5, 1, '97*7', 679, 67, '', 3, '2021-08-24 14:56:44', NULL, 4),
(106, '2021-08-20', 56, 152, 1, 17, 5, 1, '97*9', 873, 67, '', 3, '2021-08-24 14:56:44', NULL, 4),
(107, '2021-08-23', 89, 81, 1, 3, 2, 38, '118*7', 826, 46, '', 3, '2021-08-24 14:56:44', NULL, 4),
(108, '2021-08-23', 89, 81, 1, 3, 2, 30, '10*8', 80, 46, '', 3, '2021-08-24 14:56:44', NULL, 4),
(109, '2021-08-14', 123, 143, 1, 10, 3, 33, '72*9+4', 652, 39, '', 4, '2021-08-24 14:57:11', NULL, 4),
(110, '2021-08-18', 123, 131, 1, 14, 4, 27, '69*4+1', 277, 148, '', 4, '2021-08-24 14:57:11', NULL, 4),
(111, '2021-08-17', 123, 97, 1, 9, 2, 1, '8', 8, 5394, '', 4, '2021-08-24 14:57:11', NULL, 4),
(112, '2021-08-13', 123, 141, 1, 11, 3, 59, '166*12+10', 2002, 36, '', 4, '2021-08-24 14:57:11', NULL, 4),
(113, '2021-08-18', 123, 97, 1, 3, 2, 1, '3', 3, 5394, '', 4, '2021-08-24 15:00:51', NULL, 4),
(114, '2021-08-19', 123, 111, 1, 15, 4, 136, '25*8', 200, 38, '', 4, '2021-08-24 15:02:44', NULL, 4),
(115, '2021-08-19', 123, 164, 1, 15, 4, 136, '56*8+3', 451, 48, '', 4, '2021-08-24 15:12:16', NULL, 4),
(116, '2021-08-21', 15, 122, 1, 3, 1, 11, '19*6+2', 116, 81, '', 3, '2021-08-24 15:16:40', NULL, 4),
(117, '2021-08-19', 123, 129, 1, 14, 4, 74, '26*3+2', 80, 138, '', 4, '2021-08-24 15:17:13', NULL, 4),
(118, '2021-08-21', 15, 143, 1, 3, 1, 1, '35*8+3', 283, 39, '', 3, '2021-08-24 15:17:49', NULL, 4),
(119, '2021-08-19', 123, 129, 1, 14, 4, 65, '13*3+1', 40, 138, '', 4, '2021-08-24 15:19:21', NULL, 4),
(120, '2021-08-23', 15, 108, 1, 3, 1, 1, '98*13+8', 1282, 26, '', 3, '2021-08-24 15:19:25', NULL, 4),
(121, '2021-08-19', 123, 129, 1, 14, 4, 48, '21*3+1', 64, 138, '', 4, '2021-08-24 15:20:12', NULL, 4),
(122, '2021-08-19', 123, 131, 1, 14, 4, 27, '8*4+1', 33, 148, '', 4, '2021-08-24 15:21:20', NULL, 4),
(123, '2021-08-19', 123, 122, 1, 19, 5, 1, '24*5', 120, 81, '', 4, '2021-08-24 15:25:14', NULL, 4),
(124, '2021-08-20', 123, 128, 1, 9, 2, 22, '20*3', 60, 138, '', 4, '2021-08-24 15:26:36', NULL, 4),
(125, '2021-08-13', 14, 210, 1, 19, 5, 1, '30', 30, 106, '', 3, '2021-08-24 15:27:24', NULL, 4),
(126, '2021-08-20', 123, 128, 1, 8, 2, 22, '77*3+1', 232, 138, '', 4, '2021-08-24 15:27:48', NULL, 4),
(127, '2021-08-13', 14, 214, 1, 19, 5, 1, '10', 10, 157, '', 3, '2021-08-24 15:28:50', NULL, 4),
(128, '2021-08-20', 123, 145, 1, 9, 2, 47, '50*6', 300, 81, '', 4, '2021-08-24 15:28:56', NULL, 4),
(129, '2021-08-18', 14, 210, 1, 19, 5, 1, '70', 70, 106, '', 3, '2021-08-24 15:29:53', NULL, 4),
(130, '2021-08-21', 123, 141, 1, 11, 3, 59, '84*12+2', 1010, 36, '', 4, '2021-08-24 15:30:09', NULL, 4),
(131, '2021-08-18', 14, 214, 1, 19, 5, 1, '50', 50, 157, '', 3, '2021-08-24 15:30:57', NULL, 4),
(132, '2021-08-21', 14, 210, 1, 19, 5, 1, '50', 50, 106, '', 3, '2021-08-24 15:31:46', NULL, 4),
(133, '2021-08-18', 14, 211, 1, 19, 5, 1, '50', 50, 99, '', 3, '2021-08-24 15:49:08', NULL, 4),
(134, '2021-08-21', 14, 211, 1, 19, 5, 1, '50', 50, 99, '', 3, '2021-08-24 15:50:03', NULL, 4),
(135, '2021-08-13', 14, 216, 1, 19, 5, 1, '100', 100, 263, '', 3, '2021-08-24 15:57:03', NULL, 4),
(136, '2021-08-14', 14, 217, 1, 19, 5, 1, '40', 40, 157, '', 3, '2021-08-24 15:58:23', NULL, 4),
(137, '2021-08-14', 14, 217, 1, 19, 5, 1, '40', 40, 157, '', 3, '2021-08-24 15:58:28', NULL, 4),
(138, '2021-08-14', 14, 217, 1, 19, 5, 1, '40', 40, 157, '', 3, '2021-08-24 15:58:29', NULL, 4),
(139, '2021-08-14', 14, 216, 1, 19, 5, 1, '70', 70, 263, '', 3, '2021-08-24 15:59:50', NULL, 4),
(140, '2021-08-17', 14, 212, 1, 19, 5, 1, '100', 100, 105, '', 3, '2021-08-24 16:00:38', NULL, 4),
(141, '2021-08-17', 14, 217, 1, 19, 5, 1, '40', 40, 157, '', 3, '2021-08-24 16:01:25', NULL, 4),
(142, '2021-08-17', 14, 216, 1, 19, 5, 1, '180', 180, 263, '', 3, '2021-08-24 16:02:16', NULL, 4),
(143, '2021-08-29', 14, 217, 1, 19, 5, 1, '80', 80, 157, '', 3, '2021-08-24 16:03:14', NULL, 4),
(144, '2021-08-29', 14, 216, 1, 19, 5, 1, '70', 70, 263, '', 3, '2021-08-24 16:04:13', NULL, 4),
(145, '2021-08-18', 14, 217, 1, 19, 5, 1, '40', 40, 157, '', 3, '2021-08-24 16:05:01', NULL, 4),
(146, '2021-08-18', 14, 216, 1, 19, 5, 1, '100', 100, 263, '', 3, '2021-08-24 16:05:51', NULL, 4),
(147, '2021-08-20', 14, 216, 1, 19, 5, 1, '240', 240, 263, '', 3, '2021-08-24 16:07:20', NULL, 4),
(148, '2021-08-21', 14, 217, 1, 19, 5, 1, '40', 40, 157, '', 3, '2021-08-24 16:08:15', NULL, 4),
(149, '2021-08-20', 87, 56, 1, 5, 2, 1, '81*7', 567, 88, '', 3, '2021-08-24 16:17:19', NULL, 4),
(150, '2021-08-21', 87, 32, 1, 2, 4, 1, '18*8+7', 151, 92, '', 3, '2021-08-24 16:21:42', NULL, 4),
(151, '2021-08-22', 87, 32, 1, 2, 4, 1, '62*8*4', 1984, 92, '', 3, '2021-08-24 16:23:40', NULL, 4),
(152, '2021-08-17', 26, 152, 1, 1, 3, 1, '150*5', 750, 67, '', 3, '2021-08-24 16:31:33', NULL, 4),
(153, '2021-08-14', 56, 97, 1, 7, 2, 1, '5', 5, 5394, '', 3, '2021-08-24 16:38:38', NULL, 4),
(154, '2021-08-24', 15, 143, 1, 3, 1, 6, '62*8+6', 502, 39, '', 3, '2021-08-25 11:20:38', NULL, 4),
(155, '2021-08-24', 48, 143, 1, 3, 1, 7, '12*8+9', 105, 39, '', 4, '2021-08-25 13:34:53', NULL, 4),
(156, '2021-08-24', 48, 143, 1, 3, 1, 5, '34*8+4', 276, 39, '', 4, '2021-08-25 13:37:28', NULL, 4),
(157, '2021-08-24', 48, 143, 1, 3, 1, 4, '74*8+6', 598, 39, '', 4, '2021-08-25 13:39:37', NULL, 4),
(158, '2021-08-24', 26, 162, 1, 1, 3, 1, '114*7+2', 800, 30, '', 3, '2021-08-25 13:39:47', NULL, 4),
(159, '2021-08-24', 26, 114, 1, 1, 3, 1, '131*5', 655, 25, '', 3, '2021-08-25 13:43:38', NULL, 4),
(160, '2021-08-24', 56, 134, 1, 2, 1, 29, '31*2', 62, 170, '', 4, '2021-08-25 13:47:34', NULL, 4),
(161, '2021-08-24', 14, 212, 1, 19, 5, 1, '150', 150, 105, '', 3, '2021-08-25 13:52:16', NULL, 4),
(162, '2021-08-24', 56, 152, 1, 1, 1, 7, '17*7+4', 123, 67, '', 4, '2021-08-25 13:52:56', NULL, 4),
(163, '2021-08-24', 14, 216, 1, 19, 5, 1, '140', 140, 263, '', 3, '2021-08-25 13:53:37', NULL, 4),
(164, '2021-08-21', 56, 152, 1, 1, 1, 5, '36*6+4', 220, 67, '', 4, '2021-08-25 13:56:55', NULL, 4),
(165, '2021-08-24', 123, 169, 1, 2, 3, 62, '41*12+8', 500, 45, '', 3, '2021-08-25 13:57:26', NULL, 4),
(166, '2021-08-21', 111, 141, 1, 2, 3, 60, '50*12+7', 607, 36, '', 4, '2021-08-25 13:58:47', NULL, 4),
(167, '2021-08-24', 123, 131, 1, 13, 4, 202, '32*3+2', 98, 148, '', 3, '2021-08-25 13:59:18', NULL, 4),
(168, '2021-08-24', 123, 131, 1, 13, 4, 205, '19*3+1', 58, 148, '', 3, '2021-08-25 14:00:28', NULL, 4),
(169, '2021-08-23', 111, 128, 1, 1, 3, 57, '99*3+2', 299, 138, '', 4, '2021-08-25 14:00:37', NULL, 4),
(170, '2021-08-23', 111, 128, 1, 1, 3, 67, '40*3+2', 122, 138, '', 4, '2021-08-25 14:02:53', NULL, 4),
(171, '2021-08-18', 48, 97, 1, 7, 2, 1, '5', 5, 5394, 'ayuda leo ', 4, '2021-08-25 14:38:32', NULL, 4),
(172, '2021-08-23', 111, 97, 1, 1, 3, 1, '1', 1, 5394, 'cargue pedro', 3, '2021-08-25 14:40:07', NULL, 4),
(173, '2021-08-19', 56, 97, 1, 7, 2, 1, '1', 1, 5394, 'ayuda leo ', 4, '2021-08-25 14:42:28', NULL, 4),
(174, '2021-08-18', 111, 97, 1, 1, 3, 1, '3', 3, 5394, 'cargue Amed', 3, '2021-08-25 14:44:34', NULL, 4),
(175, '2021-08-19', 111, 197, 1, 1, 1, 1, '5', 5, 37214, '', 3, '2021-08-25 14:46:20', NULL, 4),
(176, '2021-08-19', 123, 197, 1, 1, 5, 1, '5', 5, 37214, '', 3, '2021-08-25 15:11:51', NULL, 4),
(177, '2021-08-23', 123, 97, 1, 1, 1, 1, '1', 1, 5394, 'cargue pedro', 3, '2021-08-25 15:21:08', NULL, 4),
(178, '2021-08-26', 129, 229, 1, 1, 1, 1, '250', 250, 185, '', 1, '2021-08-27 10:59:29', NULL, 4),
(179, '2021-08-26', 129, 168, 1, 1, 1, 1, '250', 250, 198, '', 1, '2021-08-27 11:00:45', NULL, 4),
(180, '2021-08-26', 16, 78, 1, 1, 1, 1, '500', 500, 70, '', 1, '2021-08-27 11:03:51', NULL, 4),
(181, '2021-08-26', 16, 32, 1, 1, 1, 1, '100', 100, 92, '', 1, '2021-08-27 11:04:32', NULL, 4),
(182, '2021-08-26', 114, 17, 1, 1, 1, 1, '100', 100, 35, '', 1, '2021-08-27 11:05:47', NULL, 6);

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
(1, 'ludiaros', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 1, 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_data`
--

CREATE TABLE `user_data` (
  `user_data_id` int(11) NOT NULL,
  `document_type` char(4) COLLATE utf8_bin NOT NULL DEFAULT 'C.C.',
  `document_number` varchar(20) COLLATE utf8_bin NOT NULL,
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
(1, 'C.C.', '1115068427', 'LUIS DIDIER ARIAS OSORIO', '', NULL, NULL, 1, '2021-08-27 09:30:13', 2),
(11, 'C.C.', '94388908', 'ALEXANDER CASTRO RAMIREZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(12, 'C.C.', '8022184008091980', 'AMILCAR JESUS SALCEDO LEON', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(13, 'C.C.', '14799657', 'ANCIZAR JULIAN GALEANO GALLO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(14, 'C.C.', '1112302297', 'ANDERSON RESTREPO ZAPATA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(15, 'C.C.', '1112905260', 'ANDRES ANTONIO HIGUITA GIL', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(16, 'C.C.', '1112304110', 'ANGEL MAURICIO HERNANDEZ DAZA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(17, 'C.C.', '1116261678', 'ANGELA MARIA HENAO YATE', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(18, 'C.C.', '1114452836', 'ANGELA MARIA ROJAS CARDONA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(19, 'C.C.', '14892252', 'ASMED BERMUDEZ BAHAMON', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(20, 'C.C.', '1116269492', 'BRAYAN HABEY TORRES ROJAS', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(21, 'C.C.', '1114118811', 'CARLOS ALBERTO HERRERA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(23, 'C.C.', '1116267196', 'CARLOS ANDRES PLATA GONZALEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(24, 'C.C.', '94365896', 'CARLOS MARIO HURTADO GUERRA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(25, 'C.C.', '31794995', 'CATERINE CUSPOCA GONZALEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(26, 'C.C.', '1116724884', 'CLAUDIA LORENA RODRIGUEZ CARDONA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(27, 'C.C.', '1010090282', 'CRISTHIAN CAMILO LOPEZ RICO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(29, 'C.C.', '1116263917', 'CRISTIAN DANIEL VALENCIA RAMIREZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(32, 'C.C.', '1116437534', 'DANIEL ALBERTO BETANCOURT OCAMPO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(33, 'C.C.', '94151825', 'DARIO DE JESUS MADRID GIL', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(34, 'C.C.', '14801984', 'DIEGO FERNANDO QUINTERO FRANCO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(35, 'C.C.', '31793086', 'DIRLEY JOHANA DELGADILLO GUTIERREZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(37, 'C.C.', '16363829', 'EDUARDO SIERRA CASTAÑO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(38, 'C.C.', '1116234070', 'ELOISA ANDREA KANT PAREDES', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(40, 'C.C.', '94155020', 'EVER ANTONIO FAJARDO MARIN', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(41, 'C.C.', '14797754', 'FABIAN ARLEX HENAO GARCIA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(42, 'C.C.', '14800335', 'FABIO NELSON VELASQUEZ CARDONA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(43, 'C.C.', '1116270744', 'FRANKLYN CEBEDEO ORTIZ USUGA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(44, 'C.C.', '1116261725', 'FREIDER DE JESUS CHAVEZ GUACA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(45, 'C.C.', '1116270576', 'GERMAN ANTONIO RODRIGUEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(46, 'C.C.', '1116233761', 'GUILLERMO ANDRES LUNA RODRIGUEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(47, 'C.C.', '14799304', 'GUILLERMO ANDRES OSPINA MARIN', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(48, 'C.C.', '1116245139', 'GUSTAVO ADOLFO GUTIERREZ RIVILLAS', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(49, 'C.C.', '1116239217', 'HARRISON TANGARIFE RIVILLAS', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(50, 'C.C.', '1053860229', 'HENYER OLMEDO GUZMAN OSORIO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(51, 'C.C.', '14799422', 'ISMAEL RODRIGUEZ VELEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(52, 'C.C.', '94160013', 'JAIME CEBALLO ARIAS', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(53, 'C.C.', '1116724190', 'JAVIER ANDERSON DUQUE VALENCIA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(55, 'C.C.', '1113675072', 'JHOINER ANDRES GARCIA QUINTERO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(56, 'C.C.', '1112794899', 'JHON FREDY DIAZ RODRIGUEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(57, 'C.C.', '1112302242', 'JHON JAVER SAENZ SEPULVEDA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(58, 'C.C.', '1116254100', 'JHONATAN ALEXANDER PEREZ LONDOÑO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(60, 'C.C.', '1003090682', 'JHONATAN RAMIREZ GUERRERO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(61, 'C.C.', '1116249236', 'JOSE ABELARDO OCAMPO VASQUEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(62, 'C.C.', '4742212', 'JOSE ENRIQUE ZUÑIGA CUELLAR', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(63, 'C.C.', '94191943', 'JOSE FREDY RIOS OCAMPO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(64, 'C.C.', '14797615', 'JOSE MANUEL MORENO RIOS', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(65, 'C.C.', '1059700351', 'JOSE WILMAR CASTILLO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(67, 'C.C.', '1116281424', 'JUAN DAVID MORALES PULGARIN', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(68, 'C.C.', '1112101151', 'JULIAN STEVEN GOMEZ CEBALLOS', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(70, 'C.C.', '1116276348', 'KATHERINE SANCHEZ GUTIERREZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(73, 'C.C.', '1007178493', 'LEIDY JOHANA YONDA GUETIO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(74, 'C.C.', '1192735393', 'LEIDY YULIANNA SALAZAR BOCANEGRA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(76, 'C.C.', '94393615', 'LEONARDO FABIO RUIZ MARIN', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(77, 'C.C.', '94152320', 'LEONARDO RODRIGUEZ VELEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(78, 'C.C.', '66723475', 'LUCILA GUERRA ESCOBAR', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(79, 'C.C.', '16367716', 'LUIS ALBERTO GUERRA ESCOBAR', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(80, 'C.C.', '6446481', 'LUIS ALBERTO ROJAS HOYOS', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(81, 'C.C.', '1116274750', 'LUIS DAVID VALENZUELA OSORIO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(82, 'C.C.', '2679297', 'LUIS FERNANDO AGUIRRE RAMIREZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(83, 'C.C.', '1116256390', 'LUIS FERNANDO HURTADO RODRIGUEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(84, 'C.C.', '16368895', 'LUIS FERNANDO MELO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(85, 'C.C.', '4133530', 'LUIS JESUS BARRERA JEJEN', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(87, 'C.C.', '1116725681', 'LUISA MARIA CARDONA CARDONA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(89, 'C.C.', '66718674', 'MARIA ANGELA RODRIGUEZ PERLAZA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(90, 'C.C.', '1192890321', 'MIGUEL ANGEL BEDOYA CARMONA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(91, 'C.C.', '1116264037', 'MIGUEL ANGEL MELLIZO GUTIERREZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(92, 'C.C.', '14889641', 'MILTON BERMUDEZ BAHAMON', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(93, 'C.C.', '1116274056', 'MONICA ANDRES CASTRO UNAS', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(95, 'C.C.', '1116248354', 'OSCAR EDUARDO MELLIZO GARCIA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(96, 'C.C.', '94145143', 'OSCAR HERNANDO RODRIGUEZ CARDONA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(97, 'C.C.', '1116274072', 'OSCAR JULIAN QUINTERO FRANCO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(98, 'C.C.', '1116249833', 'PAOLA ANDREA VALLEJO LOPEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(99, 'C.C.', '16363715', 'PEDRO ANTONIO PINILLA DIAZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(100, 'C.C.', '14801438', 'RICARDO ANDRES MARIN RAMIREZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(101, 'C.C.', '14800089', 'ROBERTO CARLOS RIOS RENTERIA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(102, 'C.C.', '1116264476', 'RUBEN DARIO HERNANDEZ MONTENEGRO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(103, 'C.C.', '1112103345', 'RUBEN DARIO ORTIZ BAQUERO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(104, 'C.C.', '14797260', 'RUBIEL ANTONIO GOMEZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(105, 'C.C.', '1116273798', 'SEBASTIAN MALDONADO AGUDELO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(107, 'C.C.', '1112103423', 'STEPHANIE ANDREA BERMUDEZ DUQUE', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(108, 'C.C.', '1116282204', 'STIVEN SEBASTIAN GAVIRIA HENAO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(109, 'C.C.', '1116276318', 'VERONICA ARENAS CEBALLOS', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(110, 'C.C.', '6501550', 'WILLIAM VALLEJO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(111, 'C.C.', '928565524041993', 'YEFERSON ALIRIO ALBORNOZ PEÑARANDA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(112, 'C.C.', '1112298568', 'YHON JAWER TARBORDA SERNA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(113, 'C.C.', '1116276981', 'YULIANA ANDREA MERCADO DUQUE', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(114, 'C.C.', '1116280596', 'DAVID ALEXANDER CAICEDO SALAZAR', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(116, 'C.C.', '1004744763', 'KAROL LIZET BATALLA CAICEDO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(117, 'C.C.', '1112302672', 'ALEJANDRA YESSICA ROJAS TRUJILLO', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(118, 'C.C.', '82654362611984 ', 'MARIA VANESA CARUSIP PEREZ', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(123, 'C.C.', '1116250381', 'RESTREPO BOTERO DANIEL ALEXANDER', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(124, 'C.C.', '1006425784', 'ANDREA BEDOYA MOLANO', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(125, 'C.C.', '1006425851', 'DAYANNA ARISTIZABAL ACEBDEO', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(126, 'C.C.', '1116274132', 'ESTEBAN NOREÑA OSORIO', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(127, 'C.C.', '1116277072', 'JOHAN MARIN OLAYA', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(128, 'C.C.', '1116725377', 'JORGE UVANER  PRECIADO ARBOLEDA', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(129, 'C.C.', '1006464352', 'JUAN DIEGO MUÑOZ HERNANDEZ', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(130, 'C.C.', '1006465228', 'JUAN JOSE SOLANO BURBANO', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(131, 'C.C.', '1112303417', 'LUIS CARLOS SERNA CRUZ', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(132, 'C.C.', '1112302272', 'OCTAVIO TRIVIÑO LUNA', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(133, 'C.C.', '1116277845', 'STEVEN SANTAMARIA JIMENEZ', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(134, 'C.C.', '1116283503', 'VALERIA GARCIA SALAZAR', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2);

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
(0, '- Sin asignar -', 0),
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
-- Indices de la tabla `extraction_products`
--
ALTER TABLE `extraction_products`
  ADD PRIMARY KEY (`extraction_id`,`product_id`);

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
-- Indices de la tabla `referral_items`
--
ALTER TABLE `referral_items`
  ADD PRIMARY KEY (`referral_id`,`product_id`,`insert_date`);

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
  MODIFY `client_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=901310305;

--
-- AUTO_INCREMENT de la tabla `extraction_tasks`
--
ALTER TABLE `extraction_tasks`
  MODIFY `extraction_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=264;

--
-- AUTO_INCREMENT de la tabla `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `module_actions`
--
ALTER TABLE `module_actions`
  MODIFY `action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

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
  MODIFY `referral_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2972;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=183;

--
-- AUTO_INCREMENT de la tabla `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `user_data`
--
ALTER TABLE `user_data`
  MODIFY `user_data_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT de la tabla `zones`
--
ALTER TABLE `zones`
  MODIFY `zone_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
