-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-08-2021 a las 15:29:58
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
('kob8-aa77', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 1, 2);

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
(10, 'H83', 'B10-B11', 'SAQUE DE MATERIAL B10*10 y B11*11', 53),
(11, 'H84', 'B7-B8', 'SAQUE DE MATERIAL B7*6 Y B8*6', 15),
(12, 'H55', 'M14', 'SAQUE DE MATERIAL M14', 31),
(13, 'H58', 'M6', 'SAQUE DE MATERIAL M6', 7),
(14, 'B55', 'B6', 'SIEMBRA VERANERA X3 ESQUEJES B6*6', 41),
(15, 'G83', 'M14', 'SIEMBRA CROTO AMARILLO M14 X 3ESQUEJES', 79),
(16, 'H26', 'B10', 'SIEMBRA GINGER  VARIEGADA B10X10 X 1ESQUEJE', 92),
(17, 'A04', 'B7', 'SIEMBRA ACUARELA O POLKA B7*6', 35),
(18, 'H87', 'M14', 'SIEMBRA AGLAONEMA M14 X 1ESQUEJES', 53),
(19, 'F36', 'M14', 'SIEMBRA AGLAONEMA M14 X 3ESQUEJES', 92),
(20, 'H88', 'B7', 'SIEMBRA  AMANSA MACHOS B7*6', 21),
(21, 'A11', 'M14', 'SIEMBRA ARALIA ELEGANTISIMA  M14 X 5 ESQUEJES', 117),
(22, 'B34', 'M6', 'SIEMBRA ARBOL DE LA PROSPERIDAD  M6', 33),
(23, 'A84', 'M14', 'SIEMBRA ASTROMELIO M14 X 3 ESQUEJES', 110),
(24, 'G46', 'M14', 'SIEMBRA BAMBU COSTOS M14 X 4 ESQUEJES', 79),
(25, 'B32', 'M6', 'SIEMBRA BELLA LAS ONCE Y PORTULACA X3', 60),
(26, 'G57', 'BANDEJA', 'SIEMBRA BESITOS BANDEJA X 1 ESQUEJES', 62),
(27, 'A18', 'M14', 'SIEMBRA BIGNONIA M14 X 3 ESQUEJES', 79),
(28, 'A19', 'M14', 'SIEMBRA BRESMIA M14 X 3 ESQUEJES', 79),
(29, 'H73', 'M8', 'SIEMBRA CACTUS INGERTO M8', 57),
(30, 'H89', 'M6', 'SIEMBRA CACTUS M6', 58),
(31, 'SALE', 'B10', 'SIEMBRA CALADIUM PLANTULA B10', 53),
(32, 'A24', 'B10', 'SIEMBRA CALATHEA (CEBRA, MEDALLON Y PLATEADA) B10X10', 92),
(33, 'A30', 'M14', 'SIEMBRA CHEFLERA GOODCAPELLA M14 X 3 ESQUEJES', 92),
(34, 'H18', 'M6', 'SIEMBRA CHEFLERA MINI M6 X3 ESQUEJES', 33),
(35, 'H91', 'B15', 'SIEMBRA CHUCHA - DEFINBACHIA B15*16', 252),
(36, 'A37', 'M14', 'SIEMBRA CINTA BAMBU M14 X 3 ESQUEJES', 81),
(37, 'A39', 'B7', 'SIEMBRA CINTA MALA MADRE B7X6', 32),
(38, 'A41', 'M14', 'SIEMBRA COCCINEA MORADA  M14 X 3 ESQUEJES', 79),
(39, 'H19', 'M14', 'SIEMBRA CORAL ROJO M14 X 3 ESQUEJES', 79),
(40, 'H19', 'M14', 'SIEMBRA CORAL ROSADO M14 X 3 ESQUEJES', 79),
(41, 'A47', 'M14', 'SIEMBRA CORAZON HERIDO M14 X 5 ESQUEJES', 79),
(42, 'F46', 'M14', 'SIEMBRA CROTO HIBRIDO M14X 3 ESQUEJES', 79),
(43, 'A52', 'M14', 'SIEMBRA CROTO VICTORIA  M14 X 3 ESQUEJES', 79),
(44, 'A53', 'M6', 'SIEMBRA CUPERLY M6 X 3 ESQUEJES', 24),
(45, 'A54', 'M6', 'SIEMBRA CUPHEA MORADA Y BLANCA  M6 X 3  ESQUEJES', 25),
(46, 'A95', 'M14', 'SIEMBRA DE MALLAMYS X 8 ESQUEJES', 155),
(47, 'H60', 'BANDEJA', 'SIEMBRA DE SEMILLAS PEQUEÑAS-BANDEJA', 17),
(48, 'G15', 'B10', 'SIEMBRA DÓLAR BATALLA B10X10 X 3 ESQUEJES', 187),
(49, 'H23', 'B11', 'SIEMBRA DÓLAR GIGANTE B11X11 X 3 ESQUEJES', 187),
(50, 'G12', 'B10', 'SIEMBRA DÓLAR JAPONES B10X10 X 3 ESQUEJES', 187),
(51, 'F35', 'M6', 'SIEMBRA DURANTA LIMON M6 X 3 ESQUEJES', 22),
(52, 'A63', 'M6', 'SIEMBRA FICUS EXOTICO *1 ESQUEJE', 22),
(53, 'H52', 'M14', 'SIEMBRA FICUS TRICOLOR - MILITAR X 1 ESQUEJE', 74),
(54, 'H25', 'M14', 'SIEMBRA FILODENDRO LIMON M14 X 5 ESQUEJES', 118),
(55, 'A65', 'M14', 'SIEMBRA GARZA M14', 35),
(56, 'A73', 'B10', 'SIEMBRA HELECHO COLA DE PEZ  B10*8', 88),
(57, 'F99', 'B10', 'SIEMBRA HELECHO COSTEÑO B10*10', 88),
(58, 'A74', 'B10', 'SIEMBRA HELICONIA B10X10 X 1 ESQUEJES', 49),
(59, 'H74', 'M6', 'SIEMBRA HOJAS DE PALMA Z M6', 31),
(60, 'A78', 'B6', 'SIEMBRA HUEVO ALOCACIA B6*6', 30),
(61, 'B48', 'M14', 'SIEMBRA HUEVO SPHATOGLOTIS', 33),
(62, 'G30', 'M14', 'SIEMBRA IMAN COMUN M14 X 5 ESQUEJES', 79),
(63, 'H34', 'M6', 'SIEMBRA IMAN CRESPO M6 X 3 ESQUEJES', 33),
(64, 'G10', 'M6', 'SIEMBRA JUNCO M6 X 4 ESQUEJES', 79),
(65, 'G45', 'M6', 'SIEMBRA LANTANA AMARILLA M6 X 3 ESQUEJES', 71),
(66, 'A88', 'M6', 'SIEMBRA LANTANA BLANCA-MORADA-ZAPOTE M6 X 3 ESQUEJES', 53),
(67, 'A90', 'M14', 'SIEMBRA LENGUA DE DRAGON  M14 X 3 ESQUEJES', 92),
(68, 'A96', 'M14', 'SIEMBRA MANDEVILA M14 X 3 ESQUEJES', 142),
(69, 'B03', 'B6', 'SIEMBRA NEVADO B6 X 3 ESQUEJES o M6', 33),
(70, 'G66', 'M6', 'SIEMBRA PALMA MADAGASCAR M6 X 1 ESQUEJE', 31),
(71, 'F73', 'B6', 'SIEMBRA PALMA MANILA X1 UNIDAD SEMILLA B6*6', 18),
(72, 'G37', 'B6', 'SIEMBRA PALMA PONY B 6*6-MATERA 14', 18),
(73, 'A80', '', 'SIEMBRA PALMA SICA HUEVO', 22),
(74, 'H56', 'B10', 'SIEMBRA PANDURATA B10*10 X 1 ESQUEJE', 74),
(75, 'H35', 'M6', 'SIEMBRA PINO EN ARENA X 1 ESQUEJE', 25),
(76, 'B25', 'M6', 'SIEMBRA PINO REPOLLO M6 X 1 ESQUEJES', 49),
(77, 'H59', 'M14', 'SIEMBRA PLANTULAS', 33),
(78, 'A05', 'M14', 'SIEMBRA PLUMOSA X4', 70),
(79, 'I01', 'B10', 'SIEMBRA RAMO DE NOVIA B10*10', 76),
(80, 'G47', 'M6', 'SIEMBRA SALISIFOLIA FICUS M6 X 1 ESQUEJES', 22),
(81, 'F76', 'B11', 'SIEMBRA SANSEVIERIA B11 X 1 ESQUEJES', 46),
(82, 'H16', 'BANDEJA', 'SIEMBRA SEMILLAS GRANDES', 13),
(83, 'H53', 'B10', 'SIEMBRA SPATOGLOTTIS B10X10 X 1 ESQUEJES', 108),
(84, 'H89', 'M8', 'SIEMBRA SUCULETA M8', 58),
(85, 'H36', 'M14', 'SIEMBRA TANGO BLANCO M14 X 3 ESQUEJES', 79),
(86, 'H32', 'M14', 'SIEMBRA TANGO MORADO M14 X 3 ESQUEJES', 79),
(87, 'I02', 'M14', 'SIEMBRA TREPADORA LILA X3', 79),
(88, 'G65', 'M14', 'SIEMBRA TRONCOS DEL DÓLAR BATALLA  Y JAPONES M14 X 3 ESQUEJES', 145),
(89, 'B51', 'M14', 'SIEMBRA TUMBERGIA M14 X 3 ESQUEJES', 79),
(90, 'B09', 'B7', 'SIEMBRAPALMA ARECA X40 UNIDADES SEMILLA B7*6', 50),
(91, 'H75', 'BANDEJA', 'SIEMBRAS HOJAS DE SUCULENTA BANDEJA', 26),
(92, 'H76', 'M14', 'SIEMBRAS HOJAS LENGUA DE SUEGRA X UNO', 36),
(93, 'H54', '', 'DESCUENTO DE HORAS/LLEGADA TARDE', 29260),
(94, 'F56', '', 'DIA AL DESTAJO', 49349),
(95, 'F78', '', 'DIA FESTIVO', 60560),
(96, 'Z02', '', 'FIN DE SEMANA', 60560),
(97, 'F57', '', 'HORA AL DESTAJO', 5394),
(98, 'Z05', '', 'HORA FESTIVA DESTAJO', 5394),
(99, 'H72', '', 'PATINETA', 11629),
(100, 'H77', '', 'SUELDO X INCAPACIDAD', 29293),
(101, 'H92', '', 'FIN DE SEMANA PTO VENTA', 60560),
(102, 'H93', '', 'HORAS EXTRAS CARGUE', 5394),
(103, 'B66', 'B10', 'LLENA B10X10', 46),
(104, 'B63', 'B10', 'LLENA B10X8', 36),
(105, 'B68', 'B11', 'LLENA B11X11', 46),
(106, 'B69', 'B12', 'LLENA B12X12', 55),
(107, 'B74', '516', 'LLENA B16X15', 54),
(108, 'B58', 'B6', 'LLENA B6X6', 26),
(109, 'B59', 'B7', 'LLENA B7X6', 23),
(110, 'B60', 'B8', 'LLENA B8X6', 23),
(111, 'B65', 'B9', 'LLENA B9X10', 38),
(112, 'B76', 'M10', 'LLENA M10', 15),
(113, 'B77', 'M12', 'LLENA M12', 0),
(114, 'B78', 'M14', 'LLENA M14', 25),
(115, 'B75', 'M6', 'LLENA M6 AL 17 JUNTA', 5),
(116, 'F37', 'M6', 'LLENA M6-12-15 SEPARADA', 11),
(117, 'H86', 'B7', 'TRASPLANTE B7X14', 81),
(118, 'H49', 'M14', 'TRASPLANTE AGLAONEMA M14 POR DIVISION', 142),
(119, 'H51', 'B10', 'TRASPLANTE AGLAONEMA PERDIZ B10X8 POR DIVISION', 150),
(120, 'F91', 'M14', 'TRASPLANTE ANTURIO M14', 101),
(121, 'F71', 'M20', 'TRASPLANTE ANTURIO M20 - M18', 118),
(122, 'B92', 'B10', 'TRASPLANTE B10X10', 81),
(123, 'H61', 'B10', 'TRASPLANTE B10X8', 81),
(124, 'B93', 'B11', 'TRASPLANTE B11*11 POR 1 MATERA', 112),
(125, 'H85', 'B11', 'TRASPLANTE B11*11 POR 2 MATERA', 158),
(126, 'B94', 'B12', 'TRASPLANTE B12X12 POR 1 MATERA', 110),
(127, 'H46', 'B12', 'TRASPLANTE B12X12 POR 2 MATERA', 160),
(128, 'B96', 'B14', 'TRASPLANTE B14X12', 138),
(129, 'B96', 'B14', 'TRASPLANTE B14X13 POR 1 MATERA', 138),
(130, 'H47', 'B14', 'TRASPLANTE B14X13 POR 2 MATERA AGLAONEMAS', 219),
(131, 'B97', 'B14', 'TRASPLANTE B14X14 - B15X14', 148),
(133, 'C02', 'B15', 'TRASPLANTE B15X18', 185),
(134, 'B99', 'B16', 'TRASPLANTE B16X15', 170),
(135, 'C03', 'B18', 'TRASPLANTE B18X18', 246),
(136, 'C06', 'B20', 'TRASPLANTE B20X25', 462),
(137, 'H50', 'B50', 'TRASPLANTE B50X50 POR 1 ESQUEJE', 395),
(138, 'C07', 'B50', 'TRASPLANTE B50X50 POR 2 ESQUEJES', 531),
(139, 'C08', 'B60', 'TRASPLANTE B60X60', 462),
(140, 'C09', 'B70', 'TRASPLANTE B70*70', 662),
(141, 'B83', 'B7', 'TRASPLANTE B7X6', 36),
(142, 'B89', 'B8', 'TRASPLANTE B8X14/7X14', 81),
(143, 'B84', 'B8', 'TRASPLANTE B8X6', 39),
(144, 'B86', 'B8', 'TRASPLANTE B8X9', 84),
(145, 'B90', 'B9', 'TRASPLANTE B9X10', 81),
(146, 'I06', 'B45', 'TRASPLANTE B45*55', 395),
(147, 'H63', 'M12', 'TRASPLANTE CACTUS M12', 110),
(148, 'H48', 'B8', 'TRASPLANTE CINTA LIRIOPE  B8X6', 74),
(149, 'C10', 'CANASTA', 'TRASPLANTE CNT', 296),
(150, 'G64', 'CANASTA', 'TRASPLANTE CNT RECUPERADA', 370),
(151, 'B79', 'M12', 'TRASPLANTE M12', 0),
(152, 'F95', 'M14', 'TRASPLANTE M14', 67),
(153, 'H37', 'M20', 'TRASPLANTE M20', 99),
(154, 'H57', 'M8', 'TRASPLANTE M8', 58),
(155, 'G33', 'B70', 'TRASPLANTE MANILA B70*70', 0),
(156, 'H62', 'M18', 'TRASPLANTE PALMA MADAGASCAR M14 A M18', 98),
(157, 'F40', 'B10', 'LLENA B10X10', 57),
(158, 'G67', 'B10', 'LLENA B10X8', 46),
(159, 'H81', 'B11', 'LLENA B11X11', 57),
(160, 'H82', 'B12', 'LLENA B12X12', 70),
(161, 'F33', 'B6', 'LLENA B6X6', 32),
(162, 'F80', 'B7', 'LLENA B7X6', 30),
(163, 'F43', 'B8', 'LLENA B8X6', 30),
(164, 'F53', 'B9', 'LLENA B9X10', 48),
(165, 'F32', 'B10', 'TRASPLANTE B10X10', 102),
(166, 'F89', 'B11', 'TRASPLANTE B11*11 POR 1 MATERA', 140),
(167, 'F20', 'B14', 'TRASPLANTE B14X12', 172),
(168, 'F98', 'B14', 'TRASPLANTE B14X15', 198),
(169, 'F19', 'B7', 'TRASPLANTE B7X6', 45),
(170, 'H40', 'B8', 'TRASPLANTE B8X14', 102),
(171, 'F38', 'B8', 'TRASPLANTE B8X6', 49),
(172, 'F54', 'B9', 'TRASPLANTE B9X10', 102),
(173, 'I14', 'B10', 'TP BAMBU GUADILLA RCP B10*10', 186),
(176, 'H95', 'M14', 'SIEMBRA CALANCHOE MEXICANO M14', 33),
(177, 'I13', '', 'REGADA DE BALASTRO', 51750),
(178, 'I04', 'B14', 'TRANSPLANTE B14*14 X 2 MATERAS', 185),
(179, 'I09', 'B8', 'TRANSPLANTE B8*9 RCP', 105),
(180, 'I05', 'B70', 'TRANSPLANTE B70*50', 518),
(181, 'H98', 'M6', 'SIEMBRA PALMA BELLA SEMILLA M6', 25),
(182, 'I07', 'M7', 'TP CACTUS M7', 58),
(183, 'H97', 'M6', 'SIEMBRA AROMATICAS M6', 25),
(184, 'I03', 'M14', 'SIEMBRA BAMBU GUADUILLA M14 semi', 110),
(186, 'I11', '', 'LAVADO DE PLASTICOS LARGO 50MTS', 20700),
(187, 'I10', '', 'LAVADO DE PLASTICOS CORTO 35 MTS', 15525),
(188, 'I12', '', 'LAVADO DE PLASTICOS SEMILLEROS', 10350),
(189, '0', '', 'RCP BAMBOO 10*10', 174),
(190, 'H80', '', 'AMARRADA DE POSTES X1', 1035),
(191, 'G81', '', 'AMARRADA DE POSTES X2', 2070),
(192, 'H42', '', 'ARREGLO DE MESAS/EMPAREJADA', 0),
(193, 'H69', '', 'BLOQUEOS', 4652),
(194, 'F31', '', 'BULTOS DE GALLINAZA', 110),
(195, 'G32', '', 'CAMINO DE PT CON EMPAREJADA', 3722),
(196, 'G74', '', 'COCIDA DE SARAN X METRO', 349),
(197, 'F42', '', 'DESCARGE DECASCASCARILLA X PERSONA', 18607),
(198, 'G09', '', 'DESHIERBA DE MESAS POR METRO', 0),
(199, 'G94', '', 'ELABORAR MESAS EN PT', 2558),
(200, 'H71', '', 'EMPACADA DE GRAVA', 247),
(201, 'H67', '', 'FUNDIDA DE POSTES LARGOS HUECOS DE 30*80', 6978),
(202, 'G77', '', 'FUNDIDA DE TEMPLETE CON AMARRA HUECO DE 30*80', 4652),
(203, 'G87', '', 'FUNDIDA PATAS DE POSTES', 3721),
(204, 'C19', '', 'HUECOS DE 60*20', 1744),
(205, 'C20', '', 'HUECOS DE 90*30', 3489),
(206, 'G44', '', 'LIMPIEZA DE PISO/ MUY SUCIO', 233),
(207, 'H78', '', 'LIMPIEZA DE SANJON SACANDO BARRO', 233),
(208, 'H79', '', 'LIMPIEZA DE SANJON SIN BOTAR BARRO', 116),
(209, 'G25', '', 'LLENA BOLSA CASCARILLA DE PINO', 132),
(210, 'G19', '', 'LLENA BOLSA DE CAPOTE', 106),
(211, 'C28', '', 'LLENA BOLSA DE CASCARILLA', 99),
(212, 'C13', '', 'LLENA BOLSA DE TIERRA', 105),
(213, 'F82', '', 'LLENA BULTO CASCARA DE PINO', 418),
(214, 'G18', '', 'LLENA BULTO DE CAPOTE', 157),
(215, 'G20', '', 'LLENA BULTO DE CASCARILLA', 217),
(216, 'C11', '', 'LLENA BULTO DE TIERRA', 263),
(217, 'C12', '', 'LLENA MEDIO BULTO TIERRA', 157),
(218, 'F81', '', 'PARRILLA PARA PT', 393),
(219, 'G88', '', 'PLAQUETA PLANCHON', 2558),
(220, 'C23', '', 'SANJON DE 10 ANCHO X 15 HONDO', 291),
(221, 'G73', '', 'TEMPLADA CUERDA DE TEMPLETE', 4652),
(222, 'H68', '', 'TEMPLADA DE CUERDA LARGA DE LADO A LADO', 13955),
(223, 'G76', '', 'TEMPLETE FUNDIDA', 4140),
(224, 'G80', '', 'TUTORES', 116),
(225, 'H70', '', 'VACIADA DE PACAS', 116),
(226, 'H96', 'B6', 'SIEMBRA EVANO B6*6', 12),
(227, 'H99', 'M14', 'SIEMBRA PALMA BELLA PLANTULA X3', 52),
(228, 'I08', 'M6-M14', 'TRASPLANTE PALMA MADAGASCAR M6 A M14', 86),
(229, 'F98', 'B14', 'TRASPLANTE 14*14 RCP', 185);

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
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `user_data`
--
ALTER TABLE `user_data`
  MODIFY `user_data_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
