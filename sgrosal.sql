-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2021 at 02:50 PM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 8.0.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sgrosal`
--

-- --------------------------------------------------------

--
-- Table structure for table `contract_information`
--

DROP TABLE IF EXISTS `contract_information`;
CREATE TABLE `contract_information` (
  `worker_id` int(11) NOT NULL,
  `position_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `risk_score` varchar(4) COLLATE utf8mb4_bin NOT NULL,
  `eps` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `afp` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `wage` float DEFAULT NULL,
  `overtime_type_id` int(11) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `contract_information`
--

INSERT INTO `contract_information` (`worker_id`, `position_id`, `department_id`, `risk_score`, `eps`, `afp`, `start_date`, `end_date`, `wage`, `overtime_type_id`, `status`) VALUES
(11, 10, 3, 'III', 'SANITAS', 'COLPENSIONES', '2018-11-01', NULL, 0, 2, 2),
(12, 32, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2019-01-03', NULL, 0, 4, 2),
(13, 15, 4, 'III', 'NUEVA EPS', 'PORVENIR', '2020-10-27', NULL, 0, 3, 2),
(14, 27, 4, 'III', 'SOS-EPS', 'PORVENIR', '2019-04-10', NULL, 0, 3, 2),
(15, 27, 4, 'III', 'ASMET SALUD ', 'PORVENIR', '2020-05-08', NULL, 0, 3, 2),
(16, 15, 5, 'III', 'SANITAS', 'PORVENIR', '2019-01-03', NULL, 0, 4, 2),
(17, 5, 1, 'I', 'SOS-EPS', 'PORVENIR', '2020-06-23', NULL, 0, 5, 2),
(18, 12, 1, 'I', 'SANITAS', 'COLPENSIONES', '2019-04-05', NULL, 0, 5, 2),
(19, 23, 1, 'I', 'SURA EPS', 'COLPENSIONES', '2018-11-01', NULL, 0, 5, 2),
(20, 15, 5, 'III', 'EMSANAR', 'PORVENIR', '2020-09-01', NULL, 0, 4, 2),
(21, 4, 2, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-09-01', NULL, 0, 2, 2),
(23, 27, 5, 'III', 'EMSANAR', 'PORVENIR', '2020-10-27', NULL, 0, 4, 2),
(24, 10, 3, 'III', 'COOMEVA EPS', 'COLPENSIONES', '2012-01-02', NULL, 0, 2, 2),
(25, 7, 1, 'III', 'SANITAS', 'COLPENSIONES', '2018-11-01', NULL, 0, 5, 2),
(26, 27, 4, 'III', 'MEDIMAS', 'PORVENIR', '2020-05-11', NULL, 0, 3, 2),
(27, 27, 4, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-05-11', NULL, 0, 3, 2),
(29, 15, 5, 'III', 'SANITAS', 'PORVENIR', '2018-11-01', NULL, 0, 4, 2),
(32, 29, 2, 'III', 'SANITAS', 'PORVENIR', '2020-07-16', NULL, 0, 5, 2),
(33, 26, 5, 'III', 'COOMEVA EPS', 'PORVENIR', '2018-11-01', NULL, 0, 4, 2),
(34, 30, 5, 'III', 'MEDIMAS', 'PORVENIR', '2020-01-21', NULL, 0, 4, 2),
(35, 19, 2, 'I', 'COOMEVA EPS', 'PORVENIR', '2018-08-08', NULL, 0, 2, 2),
(37, 32, 5, 'IIII', 'SANITAS', 'PORVENIR', '2018-11-30', NULL, 0, 5, 2),
(38, 8, 1, 'I', 'NUEVA EPS', 'PORVENIR', '2020-09-01', NULL, 0, 5, 2),
(40, 30, 5, 'III', 'COOMEVA EPS', 'COLPENSIONES', '2018-11-01', NULL, 0, 2, 2),
(41, 26, 5, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-08-04', NULL, 0, 4, 2),
(42, 32, 5, 'III', 'NUEVA EPS', 'COLPENSIONES', '2018-11-01', NULL, 0, 2, 2),
(43, 15, 5, 'III', 'EMSANAR', 'PORVENIR', '2020-08-04', NULL, 0, 4, 2),
(44, 15, 5, 'III', 'SOS-EPS', 'PORVENIR', '2021-01-18', NULL, 0, 4, 2),
(48, 27, 4, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-05-08', NULL, 0, 3, 2),
(49, 22, 4, 'III', 'SOS-EPS', 'PROTECCION', '2020-05-08', NULL, 0, 3, 2),
(50, 15, 5, 'III', 'ASMET SALUD ', 'PORVENIR', '2020-12-18', NULL, 0, 4, 2),
(51, 10, 3, 'III', 'SOS-EPS', 'PORVENIR', '2019-09-10', NULL, 0, 4, 2),
(52, 4, 2, 'III', 'COOMEVA EPS', 'PORVENIR', '2012-01-02', NULL, 0, 2, 2),
(53, 3, 2, 'III', 'SANITAS', 'PROTECCION', '2020-04-28', NULL, 0, 5, 2),
(55, 15, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2021-01-18', NULL, 0, 4, 2),
(56, 27, 4, 'III', 'SOS-EPS', 'PORVENIR', '2019-04-15', NULL, 0, 3, 2),
(57, 10, 3, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-05-08', NULL, 0, 4, 2),
(58, 4, 2, 'III', 'EMSANAR', 'PORVENIR', '2020-06-23', NULL, 0, 2, 2),
(60, 26, 2, 'I', 'NUEVA EPS', 'PORVENIR', '2018-02-18', NULL, 0, 4, 2),
(61, 20, 2, 'IIII', 'SANITAS', 'PORVENIR', '2020-08-18', NULL, 0, 5, 2),
(62, 26, 5, 'III', 'COOMEVA EPS', 'PORVENIR', '2012-01-02', NULL, 0, 5, 2),
(63, 20, 2, 'III', 'SANITAS', 'COLPENSIONES', '2012-01-02', NULL, 0, 5, 2),
(64, 26, 5, 'III', 'SANITAS', 'PORVENIR', '2012-01-02', NULL, 0, 2, 2),
(65, 1, 5, 'III', 'EMSANAR', 'PORVENIR', '2019-03-18', NULL, 0, 4, 2),
(67, 27, 4, 'III', 'SOS-EPS', 'COLPENSIONES', '2021-02-01', NULL, 0, 3, 2),
(68, 16, 1, 'I', 'SOS-EPS', 'PORVENIR', '2018-06-12', NULL, 0, 5, 2),
(70, 18, 5, 'III', 'SANITAS', 'PORVENIR', '2018-11-19', NULL, 0, 5, 2),
(73, 14, 1, '', 'COOMEVA EPS', 'PORVENIR', '2020-12-11', NULL, 0, 5, 2),
(76, 26, 5, 'III', 'SANITAS', 'PORVENIR', '2012-01-02', NULL, 0, 2, 2),
(77, 22, 4, 'III', 'EMSSANAR', 'PORVENIR', '2020-05-08', NULL, 0, 3, 2),
(78, 19, 2, 'I', 'SURA EPS', 'PORVENIR', '2020-05-08', NULL, 0, 5, 2),
(79, 28, 5, 'III', 'SANITAS', 'COLPENSIONES', '2018-08-03', NULL, 0, 5, 2),
(80, 3, 2, 'III', 'SANITAS', 'PORVENIR', '2014-03-01', NULL, 0, 5, 2),
(81, 4, 5, 'III', 'EMSANAR', 'PORVENIR', '2019-09-02', NULL, 0, 4, 2),
(82, 28, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2018-11-01', NULL, 0, 2, 2),
(83, 4, 2, 'III', 'SANITAS', 'PORVENIR', '2018-02-01', NULL, 0, 2, 2),
(84, 20, 2, 'IIII', 'SOS-EPS', 'PORVENIR', '2019-01-10', NULL, 0, 5, 2),
(85, 26, 5, 'III', 'SANITAS', 'PORVENIR', '2012-01-02', NULL, 0, 2, 2),
(87, 27, 4, 'III', 'EMSANAR', 'PORVENIR', '2020-05-11', NULL, 0, 3, 2),
(89, 27, 4, 'III', 'SOS-EPS', 'PORVENIR', '2020-05-08', NULL, 0, 3, 2),
(90, 27, 4, 'III', 'SANITAS', 'PORVENIR', '2020-08-11', NULL, 0, 3, 2),
(92, 23, 1, 'I', 'SURA EPS', 'COLPENSIONES', '2015-01-02', NULL, 0, 5, 2),
(93, 27, 4, 'III', 'EMSANAR', 'COLPENSIONES', '1970-01-01', NULL, 0, 3, 2),
(95, 4, 2, 'III', 'SOS-EPS', 'PORVENIR', '2016-08-10', NULL, 0, 2, 2),
(96, 26, 5, 'III', 'NUEVA EPS', 'PROTECCION', '2018-08-24', NULL, 0, 4, 2),
(98, 21, 1, 'I', 'SANITAS', 'PORVENIR', '2012-08-13', NULL, 0, 5, 2),
(99, 24, 3, 'III', 'COOMEVA EPS', 'COLPENSIONES', '2012-01-02', NULL, 0, 2, 2),
(100, 4, 2, 'III', 'COOMEVA EPS', 'PORVENIR', '2018-05-21', NULL, 0, 2, 2),
(101, 31, 5, 'III', 'SANITAS', 'PORVENIR', '2012-01-02', NULL, 0, 2, 2),
(103, 6, 1, 'III', 'NUEVA EPS', 'PORVENIR', '2020-12-04', NULL, 0, 5, 2),
(104, 26, 5, 'III', 'EMSANAR', 'PORVENIR', '2020-01-09', NULL, 0, 2, 2),
(105, 4, 2, 'III', 'SANITAS', 'PORVENIR', '2018-11-01', NULL, 0, 2, 2),
(107, 13, 5, 'I', 'SANITAS', 'PORVENIR', '2017-01-10', NULL, 0, 5, 2),
(108, 15, 4, 'III', 'NUEVA EPS', 'PORVENIR', '2021-01-18', NULL, 0, 3, 2),
(109, 14, 1, 'I', 'EMSANAR', 'PORVENIR', '2020-09-02', NULL, 0, 5, 2),
(110, 25, 5, 'III', 'COOMEVA EPS', 'PORVENIR', '2012-01-02', NULL, 0, 5, 2),
(111, 27, 4, 'III', 'NUEVA EPS', 'PORVENIR', '2020-05-08', NULL, 0, 3, 2),
(112, 3, 2, 'I', 'SANITAS', 'PORVENIR', '2018-09-24', NULL, 0, 5, 2),
(113, 2, 1, 'I', 'NUEVA EPS', 'N/A', '2020-12-23', NULL, 0, 5, 2),
(114, 17, 1, 'III', 'NUEVA EPS', 'PORVENIR', '2021-06-21', NULL, 0, 1, 2),
(116, 2, 1, 'I', 'FAMISANAR', 'N/A', '2021-02-01', NULL, 0, 5, 2),
(117, 27, 5, 'III', 'SANITAS', 'PORVENIR', '2021-03-16', NULL, 0, 3, 2),
(123, 27, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2021-06-21', NULL, 0, 3, 2),
(125, 2, 1, 'III', 'COOMEVA EPS', 'N/A', '2021-06-21', NULL, 0, 1, 2),
(126, 27, 3, 'III', 'EMSANAR', 'PORVENIR', '2021-02-22', NULL, 0, 2, 2),
(128, 15, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2021-03-23', NULL, 0, 4, 2),
(131, 15, 5, 'III', 'SANITAS', 'PORVENIR', '2021-04-22', NULL, 0, 4, 2),
(133, 27, 4, 'III', 'EMSANAR', 'PORVENIR', '2021-03-16', NULL, 0, 5, 2),
(134, 11, 1, 'I', 'NUEVA EPS', 'PROTECCION', '2021-03-23', NULL, 0, 5, 2),
(136, 6, 2, 'I', 'EMSANAR', 'PROTECCION', '2021-08-18', NULL, 0, 5, 2),
(138, 27, 5, 'III', 'EMSANAR', 'PORVENIR', '2021-10-11', NULL, 0, 3, 2),
(139, 27, 4, 'III', 'NUEVA EPS', 'PORVENIR', '2021-10-04', NULL, 0, 1, 2),
(141, 27, 4, 'III', 'NUEVA EPS', 'PORVENIR', '2021-10-11', NULL, 0, 3, 2),
(144, 28, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2021-09-21', NULL, 0, 4, 2),
(145, 27, 5, 'I', 'EMSANAR', 'PORVENIR', '2021-09-02', NULL, 0, 4, 2),
(146, 28, 5, 'III', 'NUEVA EPS', 'PROTECCION', '2021-10-01', NULL, 0, 4, 2),
(147, 2, 1, 'I', 'EMSANAR', 'N/A', '2021-09-01', NULL, 0, 5, 2),
(148, 20, 2, 'III', 'SOS-EPS', 'PORVENIR', '2021-09-21', NULL, 0, 1, 2),
(149, 2, 1, 'III', 'NUEVA EPS', 'N/A', '2021-10-01', NULL, 0, 1, 2),
(150, 9, 1, 'I', 'SANITAS', 'PROTECCION', '2021-10-13', NULL, 0, 1, 2),
(151, 20, 2, 'III', 'COOMEVA EPS', 'PROTECCION', '2021-09-18', NULL, 0, 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `department_name`, `status`) VALUES
(1, 'Administracion', 2),
(2, 'Comercial', 2),
(3, 'Despacho', 2),
(4, 'Destajo', 2),
(5, 'Produccion', 2),
(6, 'Contratistas', 2);

-- --------------------------------------------------------

--
-- Table structure for table `department_positions`
--

DROP TABLE IF EXISTS `department_positions`;
CREATE TABLE `department_positions` (
  `position_id` int(11) NOT NULL,
  `position_name` varchar(35) COLLATE utf8mb4_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `department_positions`
--

INSERT INTO `department_positions` (`position_id`, `position_name`, `status`) VALUES
(1, 'Abonador', 2),
(2, 'Aprendiz sena', 2),
(3, 'Asesor comercial externo', 2),
(4, 'Asesor comercial interno', 2),
(5, 'Asistente administrativa', 2),
(6, 'Auxiliar administrativo', 2),
(7, 'Auxiliar de caja auxiliar', 2),
(8, 'Auxiliar de cartera', 2),
(9, 'Auxiliar de compras', 2),
(10, 'Auxiliar de despacho', 2),
(11, 'Auxiliar de inventarios', 2),
(12, 'Auxiliar de nomina y talento humano', 2),
(13, 'Auxiliar de produccion', 2),
(14, 'Auxiliar de redes', 2),
(15, 'Auxiliar de seccion', 2),
(16, 'Auxiliar de tesoreria', 2),
(17, 'Auxiliar sistemas', 2),
(18, 'Auxiliar SSGT', 2),
(19, 'Cajera', 2),
(20, 'Conductor', 2),
(21, 'Contadora', 2),
(22, 'Figuras de cemento', 2),
(23, 'Gerente', 2),
(24, 'Jefe de despacho', 2),
(25, 'Jefe de personal', 2),
(26, 'Jefe de seccion', 2),
(27, 'Llenador  y transplantador', 2),
(28, 'Mantenimiento de campo', 2),
(29, 'N/A', 2),
(30, 'Regador', 2),
(31, 'Soldador', 2),
(32, 'Tractorista', 2);

-- --------------------------------------------------------

--
-- Table structure for table `devices`
--

DROP TABLE IF EXISTS `devices`;
CREATE TABLE `devices` (
  `uid` char(9) COLLATE utf8_bin NOT NULL,
  `pwd` char(255) COLLATE utf8_bin NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `devices`
--

INSERT INTO `devices` (`uid`, `pwd`, `user_id`, `status`) VALUES
('7c83-kdsg', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 1, 2),
('mgle-r70r', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 4, 2),
('p7fq-lcf5', '232aa8fdec7dba8e16449e85cfc5077b48349e19', 3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `job_id` int(11) NOT NULL,
  `internal_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `internal_reference` varchar(32) COLLATE utf8_bin NOT NULL,
  `job_description` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `price` float NOT NULL,
  `old_price` float NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `jobs`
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
(157, 'F40', 'B10', 'LLENA B10X10 RCP', 57, 0, 2),
(158, 'G67', 'B10', 'LLENA B10X8 RCP', 46, 0, 2),
(159, 'H81', 'B11', 'LLENA B11X11 RCP', 57, 0, 2),
(160, 'H82', 'B12', 'LLENA B12X12 RCP', 70, 0, 2),
(161, 'F33', 'B6', 'LLENA B6X6 RCP', 32, 0, 2),
(162, 'F80', 'B7', 'LLENA B7X6 RCP', 30, 0, 2),
(163, 'F43', 'B8', 'LLENA B8X6 RCP', 30, 0, 2),
(164, 'F53', 'B9', 'LLENA B9X10 RCP', 48, 0, 2),
(165, 'F32', 'B10', 'TRASPLANTE B10X10 RCP', 102, 0, 2),
(166, 'F89', 'B11', 'TRASPLANTE B11*11 POR 1 MATERA RCP', 140, 0, 2),
(167, 'F20', 'B14', 'TRASPLANTE B14X12 RCP', 172, 0, 2),
(168, 'F98', 'B14', 'TRASPLANTE B14X15 RCP', 198, 0, 2),
(169, 'F19', 'B7', 'TRASPLANTE B7X6 RCP', 45, 0, 2),
(170, 'H40', 'B8', 'TRASPLANTE B8X14 RCP', 102, 0, 2),
(171, 'F38', 'B8', 'TRASPLANTE B8X6 RCP', 49, 0, 2),
(172, 'F54', 'B9', 'TRASPLANTE B9X10 RCP', 102, 0, 2),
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
(198, 'G09', '', 'DESHIERBA DE MESAS POR METRO', 0, 0, 1),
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
(263, 'I51', '', 'LLENA DE PIEDRA N4 Y N7', 160, 0, 2),
(293, 'F57', '', 'HORA AL DESTAJO (VALOR MINUTO)', 89.9, 0, 2),
(294, 'I52', '', 'SUCULENTAS EN VASITO', 40, 0, 2),
(295, '153', '', 'VACIADA BULTOS DE CENIZA', 116, 0, 2),
(296, 'B61', '', 'LLENA B8*8', 24, 0, 2),
(297, 'T0', '', 'AJUSTE', 0, 0, 1),
(298, 'H94', '', 'REINTEGRO QUINCENA ANTERIOR', 0, 0, 2),
(299, 'G09', '', 'DESHIERBA DE MESAS POR METRO', 0, 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `licenses`
--

DROP TABLE IF EXISTS `licenses`;
CREATE TABLE `licenses` (
  `license_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `type` varchar(25) NOT NULL,
  `motive` varchar(25) NOT NULL,
  `internal_reference` varchar(20) DEFAULT NULL,
  `observations` varchar(128) NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `update_date` datetime DEFAULT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `licenses`
--

INSERT INTO `licenses` (`license_id`, `worker_id`, `start_date`, `end_date`, `type`, `motive`, `internal_reference`, `observations`, `created_by`, `creation_date`, `updated_by`, `update_date`, `status`) VALUES
(1, 12, '2021-09-05 00:00:00', '2021-09-07 00:00:00', 'Licencia', 'Personal', '', 'Problema familiar', 6, '2021-10-25 11:36:06', 6, '2021-10-25 11:36:24', 31),
(2, 24, '2021-10-01 08:00:00', '2021-10-01 10:00:00', 'Permiso', 'Cita médica', '', '', 6, '2021-10-25 11:38:14', 0, '0000-00-00 00:00:00', 29);

-- --------------------------------------------------------

--
-- Table structure for table `medical_reports`
--

DROP TABLE IF EXISTS `medical_reports`;
CREATE TABLE `medical_reports` (
  `report_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL,
  `event_type` varchar(4) COLLATE utf8mb4_bin NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `diagnosis_code` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `diagnosis_description` varchar(128) COLLATE utf8mb4_bin NOT NULL,
  `observations` varchar(128) COLLATE utf8mb4_bin NOT NULL,
  `eps` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `tracking_code` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `value` float NOT NULL,
  `payment` float NOT NULL DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `medical_reports`
--

INSERT INTO `medical_reports` (`report_id`, `worker_id`, `event_type`, `start_date`, `end_date`, `diagnosis_code`, `diagnosis_description`, `observations`, `eps`, `tracking_code`, `value`, `payment`, `created_by`, `creation_date`, `status`) VALUES
(1, 37, 'E.G.', '2021-08-25', '2021-09-06', 'S836', 'ESGUINCES Y TORCEDURAS DE OTRAS PARTES', ', ', 'SANITAS', 'TEST01', 363420, 363420, 1, '2021-10-25 09:13:36', 28),
(2, 11, 'E.G.', '2021-10-01', '2021-10-02', 'PR', 'PR', 'PR, ', 'SANITAS', 'PR01', 30285, 30285, 6, '2021-10-25 09:46:42', 28),
(3, 12, 'E.G.', '2021-08-01', '2021-08-03', 'PR02', 'PR02', '', 'NUEVA EPS', 'PR02', 60570, 60570, 1, '2021-10-25 09:58:24', 28),
(4, 123, 'E.G.', '2021-06-05', '2021-06-07', 'TEST', 'TEST', '', 'NUEVA EPS', 'TEST01', 60570, 60570, 6, '2021-10-25 11:29:05', 28);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

DROP TABLE IF EXISTS `modules`;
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
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`module_id`, `module`, `path`, `file`, `icon`, `shortname`, `name`, `description`, `access_to`, `visible_to`) VALUES
(1, 'permissions', 'permissions', 'Controllers/Permissions.php', 'fa-lock', 'Permisos', 'Permisos', '', 'devel,sysadmin', 'devel,sysadmin'),
(2, 'users', 'users', 'Controllers/Users.php', 'fa-users', 'Usuarios', 'Usuarios', '', '', ''),
(3, 'workers', 'workers', 'Controllers/Workers.php', 'fa-hard-hat', 'Empleados', 'Empleados', '', 'devel,sysadmin,administrator,supervisor,accountant', 'devel,sysadmin,administrator,supervisor,accountant'),
(4, 'supplies', 'supplies', 'Controllers/Supplies.php', 'fa-toolbox', 'Insumos', 'Insumos', '', '', ''),
(5, 'plants', 'plants', 'Controllers/Plants.php', 'fa-seedling', 'Plantas', 'Plantas', '', 'devel', 'devel'),
(6, 'tasks', 'tasks', 'Controllers/Tasks.php', 'fa-tasks', 'Planillas', 'Planillas', '', 'devel,supervisor,administrator,sysadmin,accountant,assistant', 'devel,supervisor,administrator,sysadmin,accountant,assistant'),
(7, 'reports', 'reports', 'Controllers/Reports.php', 'fa-chart-bar', 'Reportes', 'Reportes', '', 'devel,supervisor,administrator,accountant,sysadmin,assistant', 'devel,supervisor,administrator,accountant,sysadmin,assistant'),
(8, 'payroll', 'payroll', 'Controllers/Payroll.php', 'fa-file-invoice-dollar', 'Nómina', 'Nómina', '', 'devel,accountant,administrator', 'devel,accountant,administrator'),
(9, 'products', 'products', 'Controllers/Products.php', 'fa-boxes', 'Productos', 'Productos', '', 'devel,administrator,assistant,dispatcher,sysadmin', 'devel,administrator,assistant,dispatcher,sysadmin'),
(10, 'clients', 'clients', 'Controllers/Clients.php', 'fa-store', 'Clientes', 'Clientes', '', 'devel,salesman,administrator,assistant,sysadmin', 'devel,salesman,administrator,assistant,sysadmin'),
(11, 'routes', 'routes', 'Controllers/Routes.php', 'fa-route', 'Rutas', 'Rutas', '', 'devel,administrator,salesman,dispatcher,assistant,sysadmin,practicante', 'devel,administrator,salesman,dispatcher,assistant,sysadmin,practicante'),
(12, 'referrals', 'referrals', 'Controllers/Referrals.php', 'fa-cash-register', 'Remisiones', 'Remisiones', '', 'devel,salesman,administrator,dispatcher,assistant,sysadmin,practicante,client', 'devel,salesman,administrator,dispatcher,assistant,sysadmin,practicante,client'),
(13, 'extraction', 'extraction', 'Controllers/Extraction.php', 'fa-tractor', 'Extracción', 'Extracción', '', 'devel,dispatcher,administrator,assistant,sysadmin,salesman', 'devel,dispatcher,administrator,assistant,sysadmin,salesman'),
(14, 'dispatch', 'dispatch', 'Controllers/Dispatch.php', 'fa-truck-loading', 'Despacho', 'Despacho', '', 'devel,dispatcher,administrator,assistant,sysadmin', 'devel,dispatcher,administrator,assistant,sysadmin'),
(15, 'invoicing', 'invoicing', 'Controllers/Invoicing.php', 'fa-file-invoice', 'Facturación', 'Facturación', '', 'devel,administrator,assistant,salesman,cartera,sysadmin', 'devel,administrator,assistant,salesman,cartera,sysadmin'),
(16, 'medical', 'medical', 'Controllers/Medical.php', 'fa-file-medical-alt', 'Incapacidades', 'Incapacidades', '', 'devel,administrator,assistant,cartera,accountant,sysadmin', 'devel,administrator,assistant,cartera,accountant,sysadmin'),
(17, 'licenses', 'licenses', 'Controllers/Licenses.php', 'fa-sign-out-alt', 'Licencias', 'Licencias', '', 'devel,assistant,administrator,accountant,sysadmin', 'devel,assistant,administrator,accountant,sysadmin');

-- --------------------------------------------------------

--
-- Table structure for table `module_actions`
--

DROP TABLE IF EXISTS `module_actions`;
CREATE TABLE `module_actions` (
  `action_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `action` varchar(15) COLLATE utf8_bin NOT NULL,
  `action_path` varchar(100) COLLATE utf8_bin NOT NULL,
  `action_icon` varchar(20) COLLATE utf8_bin NOT NULL,
  `action_class` varchar(25) COLLATE utf8_bin NOT NULL,
  `action_title` varchar(50) COLLATE utf8_bin NOT NULL,
  `type` varchar(10) COLLATE utf8_bin NOT NULL,
  `if_status` varchar(32) COLLATE utf8_bin NOT NULL,
  `action_access_to` varchar(128) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `module_actions`
--

INSERT INTO `module_actions` (`action_id`, `module_id`, `action`, `action_path`, `action_icon`, `action_class`, `action_title`, `type`, `if_status`, `action_access_to`) VALUES
(1, 1, 'on', '', '', '', '', 'global', '', 'devel'),
(2, 1, 'off', '', '', '', '', 'global', '', 'devel'),
(3, 1, 'add', 'return $path.\'/add/user\';', 'fa-user-plus', 'action global add', 'Nuevo usuario', 'global', '', 'devel,sysadmin,administrator'),
(4, 1, 'export', 'return $path.\'/../export.php\';', 'fa-download', 'action global export', 'Exportar base de datos', 'global', '', 'devel'),
(5, 1, 'sql', 'return $path.\'/sql\';', 'fa-database', 'action global import', 'Ejecutar comando SQL', 'global', '', 'devel'),
(6, 1, 'edit', 'return $path.\'/edit/\'.$user[\'user_data_id\'];', 'fa-edit', 'action table edit', 'Editar usuario', 'card', '1,2,3', 'devel,sysadmin,administrator'),
(7, 1, 'enable', 'return $path.\'/enable/\'.$user[\'user_data_id\'];', 'fa-unlock', 'action table unlock', 'Habilitar cuenta de usuario', 'card', '1', 'devel,sysadmin,administrator'),
(8, 1, 'disable', 'return $path.\'/disable/\'.$user[\'user_data_id\'];', 'fa-lock', 'action table lock', 'Deshabilitar cuenta de usuario', 'card', '2', 'devel,sysadmin,administrator'),
(9, 1, 'view', 'return $path.\'/view/\'.$user[\'user_data_id\'];', 'fa-eye', 'action table view', 'Ver datos de usuario', 'card', '0,1,2,3', 'devel,sysadmin,administrator'),
(10, 3, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action global add', 'Nuevo empleado', 'global', '', 'devel,sysadmin,administrator,accountant'),
(11, 3, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action global add', 'Importar empleados', 'global', '', 'devel,accountant'),
(12, 3, 'xls', 'return $path.\'/xls\';', 'fa-file-excel', 'action global xls', 'Exportar a hoja de cálculo', 'global', '', 'devel,accountant'),
(13, 3, 'edit', 'return $path.\'/edit/\'.$worker[\'user_data_id\'];', 'fa-edit', 'action card edit', 'Editar datos de empleado', 'card', '1,2,3', 'devel,sysadmin,administrator,accountant'),
(14, 3, 'enable', 'return $path.\'/enable/\'.$worker[\'user_data_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar empleado', 'card', '1', 'devel,sysadmin,administrator,accountant'),
(15, 3, 'disable', 'return $path.\'/disable/\'.$worker[\'user_data_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar empleado', 'card', '2', 'devel,sysadmin,administrator,accountant'),
(16, 3, 'view', 'return $path.\'/view/\'.$worker[\'user_data_id\'];', 'fa-eye', 'action card view', 'Ver datos de empleado', 'card', '1,2,3', 'devel,sysadmin,administrator,accountant'),
(17, 5, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action global add', 'Nueva planta', 'global', '', 'devel,sysadmin,administrator'),
(18, 5, 'enable', 'return $path.\'/enable/\'.$plant[\'plant_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar planta', 'card', '0', 'devel,administrator,sysadmin'),
(19, 5, 'disable', 'return $path.\'/disable/\'.$plant[\'plant_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar planta', 'card', '0', 'devel,administrator,sysadmin'),
(20, 5, 'view', 'return $path.\'/view/\'.$plant[\'plant_id\'];', 'fa-eye', 'action card view', 'Ver planta', 'card', '1,2,3', 'devel,sysadmin,administrator'),
(21, 6, 'add', 'return $path.\'/add\';', 'fa-stopwatch', 'action global add', 'Nuevo registro de destajo', 'global', '', 'devel,supervisor,administrator'),
(22, 6, 'jobs', 'return $path.\'/jobs\';', 'fa-sliders-h', 'action global settings', 'Configurar labores', 'global', '', 'devel,supervisor,administrator'),
(23, 6, 'edit', 'return $path.\'/edit/\'.$task[\'task_id\'];', 'fa-edit', 'action table edit', 'Editar registro de destajo', 'card', '4', 'devel,supervisor,administrator'),
(24, 6, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro', 'card', '4', 'devel,supervisor,administrator,accountant'),
(25, 7, 'pdf', 'return $path.\'/pdf\';', 'fa-file-pdf', 'action global pdf', 'Exportar a PDF', 'global', '', 'devel,supervisor,administrator'),
(26, 7, 'xls', 'return $path.\'/xls\';', 'fa-file-excel', 'action global xls', 'Exportar a hoja de cálculo', 'global', '', 'devel,supervisor,administrator,accountant'),
(27, 7, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro de destajo', 'card', '4,5,6', 'devel,supervisor,administrator'),
(28, 8, 'liquidate', 'return $path.\'/liquidate\';', 'fa-money-check-alt', 'action global liquidate', 'Generar nómina', 'global', '', 'devel,accountant,administrator'),
(29, 8, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de nómina', 'global', '', 'devel,accountant'),
(30, 8, 'edit', 'return $path.\'/edit/\'.$liquidation[\'user_data_id\'];', 'fa-edit', 'action table edit', 'Editar nómina de empleado', 'card', '0', 'devel,accountant'),
(31, 8, 'view', 'return $path.\'/view/\'.$liquidation[\'user_data_id\'];', 'fa-eye', 'action table view', 'Ver resumen de liquidación', 'card', '1', 'devel,accountant'),
(32, 9, 'section', 'return $path.\'/section/\'.$product[\'product_id\'];', 'fa-layer-group', '', 'Cambiar sección de item', 'card', '', 'devel,assistant,dispatcher'),
(33, 9, 'add', 'return $path.\'/add\';', 'fa-plus', 'action global add', 'Agregar item', 'global', '', 'devel'),
(34, 9, 'transfer', 'return $path.\'/transfer\';', 'fa-random', 'action global transfer', 'Transferir inventario', 'global', '', 'devel'),
(35, 9, 'production', 'return $path.\'/production\';', 'fa-columns', 'action global settings', 'Orígenes de oroducción', 'global', '', 'devel'),
(36, 9, 'category', 'return $path.\'/packing/\'.$product[\'product_id\'];', 'fa-object-group', '', 'Cambiar categoria de item', 'card', '', 'devel'),
(37, 9, 'packing', 'return $path.\'/packing/\'.$product[\'product_id\'];', 'fa-box-open', '', 'Cambiar empaque de item', 'card', '', 'devel'),
(38, 9, 'edit', 'return $path.\'/edit/\'.$product[\'product_id\'];', 'fa-edit', 'action table edit', 'Editar item', 'card', '2', 'devel'),
(39, 10, 'order', 'return $path.\'/order\';', '', '', 'Asignar posición', 'table', '2', 'devel,salesman,assistant'),
(40, 11, 'add', 'return $path.\'/add\';', 'fa-plus', 'action card add', 'Crear ruta', 'card', '', 'devel,salesman,dispatcher,practicante'),
(41, 11, 'delete', 'return $path.\'/delete/\'.$route[\'route_id\'];', 'fa-trash', 'action table delete', 'Borrar ruta', 'table', '2', 'devel,salesman,dispatcher,practicante'),
(42, 12, 'add', 'return $path.\'/add/\'.$referral[\'referral_id\'].\'/\'.strval($referral[\'zone_id\']).\'\';', 'fa-plus', 'action card enable', 'Agregar items', 'card', '13,14,15,16', 'devel,assistant,dispatcher'),
(43, 12, 'edit', 'return $path.\'/edit/\'.$referral[\'referral_id\'].\'/\'.strval($referral[\'zone_id\']).\'\';', 'fa-edit', 'action card edit', 'Agregar observaciones', 'card', '13,14,15,16,22,23,24,25', 'devel,assistant,dispatcher,client,practicante'),
(44, 12, 'delete', 'return $path.\'/delete/\'.$referral[\'referral_id\'].\'/\'.strval($referral[\'zone_id\']).\'\';', 'fa-trash', 'action card delete', 'Borrar remisión', 'card', '13,14', 'devel,salesman,assistant'),
(45, 12, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action global add', 'Importar remisiones', 'global', '', 'devel,salesman,dispatcher,assistant'),
(46, 13, 'print', 'return $path.\'/print\';', 'fa-print', 'action card print', 'Imprimir orden de recogida', 'card', '', 'devel,dispatcher'),
(47, 13, 'stop', 'return $path.\'/stop/\'.$extraction[\'extraction_id\'];', 'fa-stopwatch', 'action table stop', 'Finalizar tarea', 'table', '17', 'devel,dispatcher'),
(48, 13, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de despacho', 'global', '', 'devel'),
(49, 14, 'screens', 'return $path.\'/screens\';', 'fa-desktop', 'action global add', 'Cambiar división de pantalla', 'global', '', 'devel,dispatcher,administrator,assistant'),
(50, 14, 'sort', '', 'fa-sort', '', 'Ordenar', '', '', 'devel,dispatcher,assistant,administrator'),
(51, 14, 'delete', 'return $path.\'/delete/\'.$item[\'product_id\'];', 'fa-trash', 'action card delete', 'Borrar item', 'card', '14,15', 'devel,dispatcher'),
(52, 14, 'restore', 'return $path.\'/restore/\'.$item[\'product_id\'];', 'fa-trash', 'action card delete', 'Restablecer item', 'card', '14,15', 'devel,dispatcher'),
(53, 14, 'add', 'return $path.\'/add/\'.$item[\'product_id\'];', 'fa-plus', '', 'Agregar items preparados', 'table', '17', 'devel,dispatcher'),
(54, 14, 'load', 'return $path.\'/load/\'.$item[\'product_id\'];', 'fa-arrow-up', '', 'Cargar items', 'table', '17', 'devel,dispatcher'),
(55, 14, 'unload', 'return $path.\'/unload/\'.$item[\'product_id\'];', 'fa-arrow-down', '', 'Descargar items', 'table', '17', 'devel,dispatcher'),
(56, 15, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action global add', 'Importar facturas', 'global', '', 'devel,salesman,assistant,cartera'),
(57, 15, 'observation', 'return $path.\'/observation/\'.$invoice[\'referral_id\'].\'/\'.$invoice[\'zone_id\'];', 'fa-comment-alt', '', 'Agregar observación', '', '', 'devel,assistant,salesman'),
(58, 15, 'approve', 'return $path.\'/approve/\'.$invoice[\'referral_id\'].\'/\'.$invoice[\'zone_id\'];', 'fa-check', 'action table enable', 'Aprobar remisión', 'card', '23,24', 'devel,assistant,cartera'),
(59, 15, 'view', 'return $path.\'/view/\'.$invoice[\'referral_id\'].\'/\'.$invoice[\'zone_id\'];', 'fa-eye', 'action table view', 'Ver remisión', 'card', '13,14,15,16,23,24,25', 'devel,assistant,administrator,salesman,cartera'),
(60, 16, 'add', 'return $path.\'/add\';', 'fa-plus', 'action global add', 'Nueva incapacidad', 'global', '', 'devel,assistant,accountant'),
(61, 16, 'payments', 'return $path.\'/payments\';', 'fa-money-check-alt', 'action global liquidate', 'Pagos', 'global', '', 'devel,assistant,cartera,accountant'),
(62, 16, 'record', '', 'fa-money-check-alt', '', 'Registrar pago', 'form', '', 'devel,assistant,cartera'),
(63, 16, 'pay', 'return $path.\'/pay\';', 'fa-money-check-alt', 'action table liquidate', 'Distribuir pago', 'table', '', 'devel,assistant,accountant'),
(64, 16, 'radicar', 'return $path.\'/radicar\';', 'fa-save', 'action table save', 'Radicar incapacidad', '', '', 'devel,assistant,accountant'),
(65, 16, 'edit', 'return $path.\'/edit/\'.$medical_report[\'report_id\'];', 'fa-edit', 'action card edit', 'Editar incapacidad', 'card', '26,27', 'devel,assistant,accountant'),
(66, 17, 'license', 'return $path.\'/license\';', 'fa-calendar-times', 'action global add', 'Reportar licencia', 'global', '', 'devel,assistant,accountant'),
(67, 17, 'permit', 'return $path.\'/permit\';', 'fa-stopwatch', 'action global add', 'Reportar permiso', 'global', '', 'devel,assistant,accountant'),
(68, 17, 'liquidate', 'return $path.\'/liquidate\';', 'fa-money-check-alt', 'action global liquidate', 'Liquidar permisos y licencias', 'global', '', 'devel,assistant,accountant');

-- --------------------------------------------------------

--
-- Table structure for table `overtime_types`
--

DROP TABLE IF EXISTS `overtime_types`;
CREATE TABLE `overtime_types` (
  `overtime_type_id` int(11) NOT NULL,
  `overtime_type` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `overtime_types`
--

INSERT INTO `overtime_types` (`overtime_type_id`, `overtime_type`, `status`) VALUES
(1, '', 2),
(2, 'BANCO', 2),
(3, 'DESTAJO', 2),
(4, 'EXCEDENTE', 2),
(5, 'N/A', 2);

-- --------------------------------------------------------

--
-- Table structure for table `payroll`
--

DROP TABLE IF EXISTS `payroll`;
CREATE TABLE `payroll` (
  `date_ini` date NOT NULL,
  `date_end` date NOT NULL,
  `export_file` varchar(50) COLLATE utf8mb4_bin NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `payroll`
--

INSERT INTO `payroll` (`date_ini`, `date_end`, `export_file`, `status`) VALUES
('2021-09-01', '2021-11-12', 'REPORTE_2021-09-01_2021-11-12.xls', 2),
('2021-09-14', '2021-09-28', 'REPORTE_2021-09-14_2021-09-28.xls', 2),
('2021-09-29', '2021-10-13', 'NOMINA_2021-09-29_2021-10-13.xls', 2),
('2021-10-14', '2021-10-28', 'REPORTE_2021-10-14_2021-10-28.xls', 2),
('2021-11-12', '2021-11-28', 'files/REPORTE_2021-11-12_2021-11-28.xls', 2);

-- --------------------------------------------------------

--
-- Table structure for table `payroll_others`
--

DROP TABLE IF EXISTS `payroll_others`;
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
-- Table structure for table `payroll_parameters`
--

DROP TABLE IF EXISTS `payroll_parameters`;
CREATE TABLE `payroll_parameters` (
  `parameter_id` int(11) NOT NULL,
  `parameter_description` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `value` float NOT NULL,
  `modifier` tinyint(4) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `personal_references`
--

DROP TABLE IF EXISTS `personal_references`;
CREATE TABLE `personal_references` (
  `name` varchar(50) COLLATE utf8mb4_bin NOT NULL,
  `address` varchar(50) COLLATE utf8mb4_bin NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_bin NOT NULL,
  `internal` tinyint(1) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- --------------------------------------------------------

--
-- Table structure for table `plants`
--

DROP TABLE IF EXISTS `plants`;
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
-- Dumping data for table `plants`
--

INSERT INTO `plants` (`plant_id`, `category`, `scientific_name`, `common_name`, `photo`, `comments`, `created_by`, `creation_date`, `status`) VALUES
(1, '', '', '- Sin definir -', '', '', 0, '0000-00-00 00:00:00', 2);

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

DROP TABLE IF EXISTS `product_categories`;
CREATE TABLE `product_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(25) COLLATE utf8mb4_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`category_id`, `category_name`, `status`) VALUES
(1, 'Abonos', 2),
(2, 'Plantas', 2),
(3, 'Cemento', 2),
(4, 'Materiales', 2);

-- --------------------------------------------------------

--
-- Table structure for table `relatives`
--

DROP TABLE IF EXISTS `relatives`;
CREATE TABLE `relatives` (
  `name` varchar(50) COLLATE utf8mb4_bin NOT NULL,
  `birthdate` date NOT NULL,
  `relationship` varchar(10) COLLATE utf8mb4_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(25) COLLATE utf8_bin DEFAULT NULL,
  `role_description` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `default_path` varchar(25) COLLATE utf8_bin NOT NULL,
  `role_icon` varchar(20) COLLATE utf8_bin NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`, `role_description`, `default_path`, `role_icon`, `status`) VALUES
(1, 'devel', 'Development', 'permissions', 'fa-file-code', 2),
(2, 'administrator', 'Administrador', 'tasks', 'fa-unlock-alt', 2),
(4, 'accountant', 'Nómina', 'payroll', 'fa-th-list', 2),
(5, 'supervisor', 'Supervisor', 'tasks', 'fa-search', 2),
(6, 'salesman', 'Vendedor', 'referrals', 'fa-briefcase', 2),
(7, 'dispatcher', 'Despacho', 'dispatch', 'fa-truck-loading', 2),
(8, 'assistant', 'Auxiliar', 'dispatch', 'fa-truck-loading', 2),
(9, 'practicante', 'Practicante', 'referrals', 'fa-truck-loading', 2),
(10, 'cartera', 'Cartera', 'medical', 'fa-money-bill-wave', 2),
(11, 'client', 'Cliente', 'referrals', 'fa-money-bill-wave', 2),
(20, 'worker', 'Empleado', 'reports', 'fa-hard-hat', 2);

-- --------------------------------------------------------

--
-- Table structure for table `status_descriptions`
--

DROP TABLE IF EXISTS `status_descriptions`;
CREATE TABLE `status_descriptions` (
  `status` int(11) NOT NULL,
  `description` varchar(25) COLLATE utf8_bin NOT NULL,
  `module` varchar(128) COLLATE utf8_bin NOT NULL,
  `icon` varchar(25) COLLATE utf8_bin NOT NULL,
  `class` varchar(10) COLLATE utf8_bin NOT NULL,
  `title` varchar(25) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `status_descriptions`
--

INSERT INTO `status_descriptions` (`status`, `description`, `module`, `icon`, `class`, `title`) VALUES
(0, 'Bloqueado', 'users,workers,products,clients', 'fa-lock', '', 'Registro inalterable'),
(1, 'Inactivo', 'users,workers,products,clients', 'fa-ban', 'disabled', 'Registro inactivo'),
(2, 'Activo', 'users,workers,products,clients', 'fa-check-circle', 'enabled', 'Registro activo'),
(3, 'Alerta', 'users,workers,products,clients', 'fa-exclamation-triangle', 'warning', 'Registro en alerta'),
(4, 'Labor ingresada', 'tasks', 'fa-exclamation-triangle', 'warning', 'Labor ingresada'),
(5, 'Labor liquidada', 'tasks', 'fa-play-circle', 'enabled', 'Labor liquidada'),
(6, 'Labor eliminada', 'tasks', 'fa-trash', '', 'Labor eliminada'),
(7, 'Parámetro fijo', 'parameters', 'fa-check-circle', 'enabled', 'Parámetro nómina fijo'),
(8, 'Parámetro temporal', 'parameters', 'fa-clock', 'warning', 'Parámetro nómina temporal'),
(9, 'Parámetro inactivo', 'parameters', 'fa-ban', 'inactive', 'Parámetro nómina inactivo'),
(10, 'Pago pendiente', '', 'fa-exclamation-triangle', 'warning', 'Pago pendiente'),
(11, 'Pago atrasado', '', 'fa-check-circle', 'disabled', 'Pago atrasado'),
(12, 'Pago recibido', '', 'fa-check-circle', 'enabled', 'Pago recibido'),
(13, 'Ingresado', 'referrals,invoicing', 'fa-exclamation-triangle', 'disabled', 'Remisión ingresada'),
(14, 'En extracción', 'referrals,invoicing', 'fa-exclamation-triangle', 'warning', 'Items en extracción'),
(15, 'En preparación', 'referrals,invoicing', 'fa-check-circle', 'warning', 'Items en preparación'),
(16, 'Preparado', 'referrals,invoicing', 'fa-check-circle', 'enabled', 'Remisión lista para envío'),
(17, 'En trámite', 'extraction,dispatch', 'fa-exclamation-triangle', 'warning', 'Extracción en trámite'),
(18, 'Preparado', 'extraction,dispatch', 'fa-check-circle', 'warning', 'Producto preparado'),
(19, 'Cargado', 'extraction,dispatch', 'fa-check-circle', 'enabled', 'Producto cargado'),
(20, 'No disponible', 'dispatch', 'fa-exclamation-triangle', 'warning', 'Item no disponible'),
(21, 'Disponible', 'dispatch', 'fa-check-circle', 'enabled', 'Item disponible'),
(22, 'Abierta', 'routes', 'fa-check-circle', 'enabled', 'Ruta abierta'),
(23, 'Actualizada', 'invoicing,referrals', 'fa-exclamation-triangle', 'enabled', 'Remisión actualizada'),
(24, 'Aprobable', 'invoicing,referrals', 'fa-exclamation-triangle', 'enabled', 'Remisión aprobable'),
(25, 'Aprobada', 'invoicing,referrals', 'fa-check-circle', '', 'Remisión aprobada'),
(26, 'Registrada', 'medical', 'fa-exclamation-circle', 'disabled', 'Incapacidad registrada'),
(27, 'Radicada', 'medical', 'fa-exclamation-circle', 'warning', 'Incapacidad radicada'),
(28, 'Pagada', 'medical', 'fa-check-circle', 'enabled', 'Incapacidad pagada'),
(29, 'Reportado', 'licenses', 'fa-exclamation-circle', 'disabled', 'Licencia/permiso reportad'),
(30, 'Aprobado', 'licenses', 'fa-check-circle', 'enabled', 'Licencia/permiso aprobado'),
(31, 'Pagado', 'licenses', 'fa-check-circle', '', 'Licencia/permiso pagado');

-- --------------------------------------------------------

--
-- Table structure for table `user_accounts`
--

DROP TABLE IF EXISTS `user_accounts`;
CREATE TABLE `user_accounts` (
  `user_id` int(11) NOT NULL,
  `username` varchar(25) COLLATE utf8_bin NOT NULL,
  `password` char(255) COLLATE utf8_bin NOT NULL,
  `user_data_id` int(11) NOT NULL,
  `client_id` bigint(20) DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `user_accounts`
--

INSERT INTO `user_accounts` (`user_id`, `username`, `password`, `user_data_id`, `client_id`, `role_id`, `status`) VALUES
(1, 'ludiaros', '21b40643d0406b35c9c2d5ddae30685aa28f30b2', 1, 0, 1, 0),
(3, 'andreabd', 'c2e0325c1e3cec62992acba5b3880f90df7cc84f', 107, 0, 2, 2),
(4, 'williamv', '7d456f1778303672bc4d7eef83f9750660322a0e', 110, 0, 5, 2),
(5, 'asmedbb', 'c2e0325c1e3cec62992acba5b3880f90df7cc84f', 19, 0, 2, 2),
(6, 'angelamrc', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 18, 0, 4, 2),
(7, 'rubendob', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 103, 0, 8, 2),
(8, 'yhonjts', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 112, 0, 6, 2),
(9, 'luisarh', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 80, 0, 6, 2),
(10, 'javieradv', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 53, 0, 6, 2),
(11, 'mairalaa', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 136, 0, 7, 2),
(12, 'practicante', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 0, 0, 9, 2),
(13, 'eloisaakp', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 38, 0, 10, 2),
(14, 'sanjoaquin', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 0, 900367275, 11, 2),
(15, 'angelamhy', '2d69624b0132a6641cc4a53cb025d7ca0aa052e0', 17, 0, 8, 2);

-- --------------------------------------------------------

--
-- Table structure for table `user_data`
--

DROP TABLE IF EXISTS `user_data`;
CREATE TABLE `user_data` (
  `user_data_id` int(11) NOT NULL,
  `document_type` char(4) COLLATE utf8_bin NOT NULL DEFAULT 'C.C.',
  `document_number` varchar(20) COLLATE utf8_bin NOT NULL,
  `name` varchar(50) COLLATE utf8_bin NOT NULL,
  `names` varchar(30) COLLATE utf8_bin NOT NULL,
  `surnames` varchar(30) COLLATE utf8_bin NOT NULL,
  `photo` varchar(100) COLLATE utf8_bin DEFAULT NULL,
  `phone` varchar(15) COLLATE utf8_bin DEFAULT NULL,
  `email` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `creation_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `user_data`
--

INSERT INTO `user_data` (`user_data_id`, `document_type`, `document_number`, `name`, `names`, `surnames`, `photo`, `phone`, `email`, `created_by`, `creation_date`, `status`) VALUES
(0, 'C.C.', '0', '- SIN DEFINIR -', '', '', '', '', '', 1, '2021-10-19 09:58:13', 2),
(1, 'C.C.', '1115068427', 'Luis Didier Arias Osorio', '', '', 'uploads/photo_2021-07-29_20-36-25.jpg', '', '', 1, '2021-08-27 09:30:13', 2),
(11, 'C.C.', '94388908', 'Alexander Castro Ramirez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(12, 'C.C.', '8022184008091980', 'Amilcar Jesus Salcedo Leon', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(13, 'C.C.', '14799657', 'Ancizar Julian Galeano Gallo', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(14, 'C.C.', '1112302297', 'Anderson Restrepo Zapata', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(15, 'C.C.', '1112905260', 'Andres Antonio Higuita Gil', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(16, 'C.C.', '1112304110', 'Angel Mauricio Hernandez Daza', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(17, 'C.C.', '1116261678', 'Angela Maria Henao Yate', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(18, 'C.C.', '1114452836', 'Angela Maria Rojas Cardona ', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(19, 'C.C.', '14892252', 'Asmed Bermudez Bahamon', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(20, 'C.C.', '1116269492', 'Brayan Habey Torres Rojas', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(21, 'C.C.', '1114118811', 'Carlos Alberto Herrera ', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(23, 'C.C.', '1116267196', 'Carlos Andres Plata Gonzalez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(24, 'C.C.', '94365896', 'Carlos Mario Hurtado Guerra', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(25, 'C.C.', '31794995', 'Caterine Cuspoca Gonzalez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(26, 'C.C.', '1116724884', 'Claudia Lorena Rodriguez Cardona', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(27, 'C.C.', '1010090282', 'Cristhian Camilo Lopez Rico', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(29, 'C.C.', '1116263917', 'Cristian Daniel Valencia Ramirez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(32, 'C.C.', '1116437534', 'Daniel Alberto Betancourt Ocampo', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(33, 'C.C.', '94151825', 'Dario De Jesus Madrid Gil', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(34, 'C.C.', '14801984', 'Diego Fernando Quintero Franco', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(35, 'C.C.', '31793086', 'Dirley Johana Delgadillo Gutierrez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(37, 'C.C.', '16363829', 'Eduardo Sierra Castaño', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(38, 'C.C.', '1116234070', 'Eloisa Andrea Kant Paredes', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(40, 'C.C.', '94155020', 'Ever Antonio Fajardo Marin', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(41, 'C.C.', '14797754', 'Fabian Arlex Henao Garcia', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(42, 'C.C.', '14800335', 'Fabio Nelson Velasquez Cardona', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(43, 'C.C.', '1116270744', 'Franklyn Cebedeo Ortiz Usuga', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(44, 'C.C.', '1116261725', 'Freider De Jesus Chavez Guaca', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(48, 'C.C.', '1116245139', 'Gustavo Adolfo Gutierrez Rivillas', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(49, 'C.C.', '1116239217', 'Harrison Tangarife Rivillas', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(50, 'C.C.', '1053860229', 'Henyer Olmedo Guzman Ososrio', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(51, 'C.C.', '14799422', 'Ismael Rodriguez Velez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(52, 'C.C.', '94160013', 'Jaime Ceballos Arias', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(53, 'C.C.', '1116724190', 'Javier Anderson Duque Valencia', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(55, 'C.C.', '1113675072', 'Jhoiner Andres Garcia Quintero', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(56, 'C.C.', '1112794899', 'Jhon Fredy Diaz Rodriguez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(57, 'C.C.', '1112302242', 'Jhon Javer Saenz Sepulveda', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(58, 'C.C.', '1116254100', 'Jhonatan Alexander Perez Londoño', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(60, 'C.C.', '1003090682', 'Jonathan Ramirez Guerrero', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(61, 'C.C.', '1116249236', 'Jose Abelardo Ocampo Vasquez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(62, 'C.C.', '4742212', 'Jose Enrique Zuñiga Cuellar', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(63, 'C.C.', '94191943', 'Jose Fredy Rios Ocampo', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(64, 'C.C.', '14797615', 'Jose Manuel Moreno Rios', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(65, 'C.C.', '1059700351', 'Jose Wilmar Castillo', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(67, 'C.C.', '1116281424', 'Juan David Morales Pulgarin', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(68, 'C.C.', '1112101151', 'Julian Steven Gomez Ceballos', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(70, 'C.C.', '1116276348', 'Katherine Sanchez  Gutierrez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(73, 'C.C.', '1007178493', 'Leidy Johana Yonda Guetio', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(76, 'C.C.', '94393615', 'Leonardo Fabio Ruiz Marin', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(77, 'C.C.', '94152320', 'Leonardo Rodriguez Velez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(78, 'C.C.', '66723475', 'Lucila Guerra Escobar', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(79, 'C.C.', '16367716', 'Luis Alberto Guerra Escobar', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(80, 'C.C.', '6446481', 'Luis Alberto Rojas Hoyos', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(81, 'C.C.', '1116274750', 'Luis David Valenzuela Osorio', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(82, 'C.C.', '2679297', 'Luis Fernando Aguirre Ramirez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(83, 'C.C.', '1116256390', 'Luis Fernando Hurtado Rodriguez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(84, 'C.C.', '16368895', 'Luis Fernando Melo', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(85, 'C.C.', '4133530', 'Luis Jesus Barrera Jejen', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(87, 'C.C.', '1116725681', 'Luisa Maria Cardona Cardona', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(89, 'C.C.', '66718674', 'Maria Angela Rodriguez Perlaza', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(90, 'C.C.', '1192890321', 'Miguel Angel Bedoya Carmona', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(92, 'C.C.', '14889641', 'Milton Bermudez Bahamón', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(93, 'C.C.', '1116274056', 'Monica Andrea Castro Unas', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(95, 'C.C.', '1116248354', 'Oscar Eduardo Mellizo García', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(96, 'C.C.', '94145143', 'Oscar Hernando Rodriguez Cardona', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(98, 'C.C.', '1116249833', 'Paola Andrea Vallejo Lopez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(99, 'C.C.', '16363715', 'Pedro Antonio Pinilla Diaz', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(100, 'C.C.', '14801438', 'Ricardo Andres Marin Ramrez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(101, 'C.C.', '14800089', 'Roberto Carlos Rios Renteria', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(103, 'C.C.', '1112103345', 'Ruben Dario Ortiz Baquero', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(104, 'C.C.', '14797260', 'Rubiel Antonio Gomez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(105, 'C.C.', '1116273798', 'Sebastian Maldonado Agudelo ', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(107, 'C.C.', '1112103423', 'Stephanie Andrea Bermudez Duque', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(108, 'C.C.', '1116282204', 'Stiven Sebastian Gaviria Henao', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(109, 'C.C.', '1116276318', 'Veronica Arenas Ceballos', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(110, 'C.C.', '6501550', 'William Vallejo', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(111, 'C.C.', '928565524041993', 'Yeferson Alirio Albornoz Peñaranda', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(112, 'C.C.', '1112298568', 'Yhon Jawer Taborda Serna', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(113, 'C.C.', '1116276981', 'Yuliana Andrea Mercado Duque', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(114, 'C.C.', '1116280596', 'David Alexander Caicedo Salazar', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(116, 'C.C.', '1004744763', 'Karol Lizet Batalla Caicedo', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(117, 'C.C.', '1112302672', 'Yesica Alejandra Rojas Trujillo', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(118, 'C.C.', '82654362611984 ', 'Maria Vanesa Carusip Perez', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(123, 'C.C.', '1116250381', 'Daniel Alexander Restrepo Botero', '', '', '', '', '', 1, '2021-08-04 23:50:02', 2),
(125, 'C.C.', '1006425851', 'Dayanna Aristizabal Acebdeo', '', '', '', '', '', 1, '2021-08-27 08:26:57', 2),
(126, 'C.C.', '1116274132', 'Esteban Noreña Osorio', '', '', '', '', '', 1, '2021-08-27 08:26:57', 2),
(128, 'C.C.', '1116725377', 'Jorge Uvaner  Preciado Arboleda', '', '', '', '', '', 1, '2021-08-27 08:26:57', 2),
(131, 'C.C.', '1112303417', 'Luis Carlos Serna Cruz', '', '', '', '', '', 1, '2021-08-27 08:26:57', 2),
(133, 'C.C.', '1116277845', 'Steven Santamaria Jimenez', '', '', '', '', '', 1, '2021-08-27 08:26:57', 2),
(134, 'C.C.', '1116283503', 'Valeria Garcia Salazar', '', '', '', '', '', 1, '2021-08-27 08:26:57', 2),
(135, 'C.C.', '1007903807', 'Della Paiva Lopez', '', '', '', '', '', 3, '2021-09-04 10:11:41', 2),
(136, 'C.C.', '1006428382', 'Maira Lorena Arizala Angulo', '', '', '', '', '', 1, '2021-09-17 10:35:27', 2),
(137, 'C.C.', '38879400', 'Sandra Patricia Duque', '', '', '', '', '', 3, '2021-09-23 14:53:20', 2),
(138, 'C.C.', '1116267525', 'Abrham Guarin Gomez', '', '', '', '', '', 3, '2021-10-12 16:31:43', 2),
(139, 'C.C.', '1116259757', 'Sigifredo Lozano Sepulveda', '', '', '', '', '', 3, '2021-10-12 16:33:29', 2),
(140, 'C.C.', '1114833550', 'JUAN DAVID VIDAL MUÑOZ', '', '', '', '', '', 3, '2021-10-12 16:36:34', 2),
(141, 'C.C.', '1004628782', 'Luis Carlos Rodas Morales', '', '', '', '', '', 3, '2021-10-12 16:37:23', 2),
(142, 'C.C.', '1006491662', 'JUAN CAMILO GUAPACHA RIOS', '', '', '', '', '', 3, '2021-10-21 14:58:09', 2),
(144, 'C.C.', '1112300878', 'Diego Fernando Ceballos Ospina', '', '', '', '', '', 1, '2021-10-23 19:58:21', 2),
(145, 'C.C.', '1114061546', 'Frank Arley Zuñiga Concha ', '', '', '', '', '', 1, '2021-10-23 19:58:21', 2),
(146, 'C.C.', '1111776981', 'Victor Alfonso Montoya Ruiz', '', '', '', '', '', 1, '2021-10-23 19:58:21', 2),
(147, 'C.C.', '1006462365', 'Kelly Alejandra Nieto Ramon', '', '', '', '', '', 1, '2021-10-23 19:58:21', 2),
(148, 'C.C.', '1116274117', 'Deiby David Noguera Florez', '', '', '', '', '', 1, '2021-10-23 19:58:21', 2),
(149, 'C.C.', '1007664725', 'Ivonne Andrea Vargas Santamaria', '', '', '', '', '', 1, '2021-10-23 19:58:21', 2),
(150, 'C.C.', '1116284445', 'Natalia Andrea Montoya Henao', '', '', '', '', '', 1, '2021-10-23 19:58:21', 2),
(151, 'C.C.', '6429388', 'Oscar De Jesus Hernandez Lopez', '', '', '', '', '', 1, '2021-10-23 19:58:21', 2),
(649, 'C.C.', '1116239826', 'ADRIANA PAOLA NUÑEZ SANCHEZ', '', '', '', '', '', 3, '2021-10-27 13:40:33', 2),
(650, 'C.C.', '1116268968', 'BRAYANT STIVENT BRAVO ARIAS', '', '', '', '', '', 3, '2021-11-22 16:09:21', 2),
(651, 'C.C.', '1193073453', 'YOHANI ANDRES CARDONA GIRALDO', '', '', '', '', '', 3, '2021-11-22 16:09:53', 2),
(652, 'C.C.', '1116272656', 'SILVIO ANGEL DOMINGUEZ RAMOS', '', '', '', '', '', 3, '2021-11-26 14:16:11', 2);

-- --------------------------------------------------------

--
-- Table structure for table `zones`
--

DROP TABLE IF EXISTS `zones`;
CREATE TABLE `zones` (
  `zone_id` varchar(4) COLLATE utf8mb4_bin NOT NULL,
  `zone_name` varchar(32) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `zone_dir` varchar(20) COLLATE utf8mb4_bin NOT NULL,
  `salesman` int(11) DEFAULT NULL,
  `color` char(7) COLLATE utf8mb4_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `zones`
--

INSERT INTO `zones` (`zone_id`, `zone_name`, `zone_dir`, `salesman`, `color`) VALUES
('.', 'Punto de venta', 'VIVEROS PROPIOS', 12, '#009900'),
('04', 'Norte', 'ZONA NORTE', 10, '#CC9900'),
('05', 'Sur', 'VIVEROS PROPIOS', 12, '#009900'),
('34', 'Centro', 'ZONA CENTRO', 8, '#999900'),
('40', 'Viveros propios', 'VIVEROS PROPIOS', 12, '#009900'),
('56', 'Sur', 'VIVEROS PROPIOS', 12, '#009900'),
('60', 'Sur', 'ZONA SUR', 9, '#990000'),
('61', '- Sin asignar -', 'VIVEROS PROPIOS', 12, '#009900');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contract_information`
--
ALTER TABLE `contract_information`
  ADD PRIMARY KEY (`worker_id`,`position_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `department_positions`
--
ALTER TABLE `department_positions`
  ADD PRIMARY KEY (`position_id`);

--
-- Indexes for table `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`uid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_id`);

--
-- Indexes for table `licenses`
--
ALTER TABLE `licenses`
  ADD PRIMARY KEY (`license_id`),
  ADD UNIQUE KEY `worker_id` (`worker_id`,`start_date`,`end_date`);

--
-- Indexes for table `medical_reports`
--
ALTER TABLE `medical_reports`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`module_id`);

--
-- Indexes for table `module_actions`
--
ALTER TABLE `module_actions`
  ADD PRIMARY KEY (`action_id`),
  ADD UNIQUE KEY `module_id` (`module_id`,`action`);

--
-- Indexes for table `overtime_types`
--
ALTER TABLE `overtime_types`
  ADD PRIMARY KEY (`overtime_type_id`);

--
-- Indexes for table `payroll`
--
ALTER TABLE `payroll`
  ADD PRIMARY KEY (`date_ini`,`date_end`);

--
-- Indexes for table `payroll_others`
--
ALTER TABLE `payroll_others`
  ADD PRIMARY KEY (`parameter_id`),
  ADD UNIQUE KEY `worker_id` (`worker_id`,`parameter_description`);

--
-- Indexes for table `payroll_parameters`
--
ALTER TABLE `payroll_parameters`
  ADD PRIMARY KEY (`parameter_id`);

--
-- Indexes for table `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`plant_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `status_descriptions`
--
ALTER TABLE `status_descriptions`
  ADD PRIMARY KEY (`status`);

--
-- Indexes for table `user_accounts`
--
ALTER TABLE `user_accounts`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_data`
--
ALTER TABLE `user_data`
  ADD PRIMARY KEY (`user_data_id`),
  ADD UNIQUE KEY `document_type` (`document_type`,`document_number`) USING BTREE;

--
-- Indexes for table `zones`
--
ALTER TABLE `zones`
  ADD PRIMARY KEY (`zone_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `department_positions`
--
ALTER TABLE `department_positions`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=300;

--
-- AUTO_INCREMENT for table `licenses`
--
ALTER TABLE `licenses`
  MODIFY `license_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `medical_reports`
--
ALTER TABLE `medical_reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `module_actions`
--
ALTER TABLE `module_actions`
  MODIFY `action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `overtime_types`
--
ALTER TABLE `overtime_types`
  MODIFY `overtime_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payroll_others`
--
ALTER TABLE `payroll_others`
  MODIFY `parameter_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payroll_parameters`
--
ALTER TABLE `payroll_parameters`
  MODIFY `parameter_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plants`
--
ALTER TABLE `plants`
  MODIFY `plant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user_data`
--
ALTER TABLE `user_data`
  MODIFY `user_data_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=653;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
