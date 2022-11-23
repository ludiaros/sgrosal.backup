-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-10-2021 a las 01:55:07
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
-- Base de datos: `sgrosal`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contract_information`
--

CREATE TABLE `contract_information` (
  `worker_id` int(11) NOT NULL,
  `position_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `risk_score` varchar(4) COLLATE utf8mb4_bin NOT NULL,
  `eps` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `afp` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `start_date` date NOT NULL,
  `payment_type_id` int(11) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `contract_information`
--

INSERT INTO `contract_information` (`worker_id`, `position_id`, `department_id`, `risk_score`, `eps`, `afp`, `start_date`, `payment_type_id`, `status`) VALUES
(11, 10, 3, 'III', 'SANITAS', 'COLPENSIONES', '2018-11-01', 1, 0),
(12, 32, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2019-01-03', 3, 0),
(13, 15, 4, 'III', 'NUEVA EPS', 'PORVENIR', '2020-10-27', 2, 0),
(14, 27, 4, 'III', 'SOS-EPS', 'PORVENIR', '2019-04-10', 2, 0),
(15, 27, 4, 'III', 'ASMET SALUD ', 'PORVENIR', '2020-05-08', 2, 0),
(16, 15, 5, 'III', 'SANITAS', 'PORVENIR', '2019-01-03', 3, 0),
(17, 5, 1, 'I', 'SOS-EPS', 'PORVENIR', '2020-06-23', 4, 0),
(18, 12, 1, 'I', 'SANITAS', 'COLPENSIONES', '2019-04-05', 4, 0),
(19, 23, 1, 'I', 'SURA EPS', 'COLPENSIONES', '2018-11-01', 4, 0),
(20, 15, 5, 'III', 'EMSANAR', 'PORVENIR', '2020-09-01', 3, 0),
(21, 4, 2, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-09-01', 3, 0),
(23, 27, 5, 'III', 'EMSANAR', 'PORVENIR', '2020-10-27', 3, 0),
(24, 10, 3, 'III', 'COOMEVA EPS', 'COLPENSIONES', '2012-01-02', 0, 0),
(25, 7, 1, 'III', 'SANITAS', 'COLPENSIONES', '2018-11-01', 4, 0),
(26, 27, 4, 'III', 'MEDIMAS', 'PORVENIR', '2020-05-11', 2, 0),
(27, 27, 4, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-05-11', 2, 0),
(29, 15, 5, 'III', 'SANITAS', 'PORVENIR', '2018-11-01', 3, 0),
(32, 29, 2, 'III', 'SANITAS', 'PORVENIR', '2020-07-16', 4, 0),
(33, 26, 5, 'III', 'COOMEVA EPS', 'PORVENIR', '2018-11-01', 3, 0),
(34, 30, 5, 'III', 'MEDIMAS', 'PORVENIR', '2020-01-21', 3, 0),
(35, 19, 2, 'I', 'COOMEVA EPS', 'PORVENIR', '2018-08-08', 1, 0),
(37, 32, 5, 'IIII', 'SANITAS', 'PORVENIR', '2018-11-30', 4, 0),
(38, 8, 1, 'I', 'NUEVA EPS', 'PORVENIR', '2020-09-01', 4, 0),
(40, 30, 5, 'III', 'COOMEVA EPS', 'COLPENSIONES', '2018-11-01', 1, 0),
(41, 26, 5, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-08-04', 3, 0),
(42, 32, 5, 'III', 'NUEVA EPS', 'COLPENSIONES', '2018-11-01', 1, 0),
(43, 15, 5, 'III', 'EMSANAR', 'PORVENIR', '2020-08-04', 3, 0),
(44, 15, 5, 'III', 'SOS-EPS', 'PORVENIR', '2021-01-18', 3, 0),
(45, 4, 2, 'III', 'SANITAS', 'PORVENIR', '2016-10-07', 1, 0),
(46, 20, 2, 'IIII', 'COOMEVA EPS', 'COLPENSIONES', '2018-10-01', 4, 0),
(47, 15, 5, 'III', 'SOS-EPS', 'PORVENIR', '2021-01-18', 3, 0),
(48, 27, 4, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-05-08', 2, 0),
(49, 22, 4, 'III', 'SOS-EPS', 'PROTECCION', '2020-05-08', 2, 0),
(50, 15, 5, 'III', 'ASMET SALUD ', 'PORVENIR', '2020-12-18', 3, 0),
(51, 10, 3, 'III', 'SOS-EPS', 'PORVENIR', '2019-09-10', 3, 0),
(52, 4, 2, 'III', 'COOMEVA EPS', 'PORVENIR', '2012-01-02', 1, 0),
(53, 3, 2, 'III', 'SANITAS', 'PROTECCION', '2020-04-28', 4, 0),
(55, 15, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2021-01-18', 3, 0),
(56, 27, 4, 'III', 'SOS-EPS', 'PORVENIR', '2019-04-15', 2, 0),
(57, 10, 3, 'III', 'COOMEVA EPS', 'PORVENIR', '2020-05-08', 3, 0),
(58, 4, 2, 'III', 'EMSANAR', 'PORVENIR', '2020-06-23', 3, 0),
(60, 26, 2, 'I', 'NUEVA EPS', 'PORVENIR', '2018-02-18', 3, 0),
(61, 20, 2, 'IIII', 'SANITAS', 'PORVENIR', '2020-08-18', 4, 0),
(62, 26, 5, 'III', 'COOMEVA EPS', 'PORVENIR', '2012-01-02', 4, 0),
(63, 20, 2, 'III', 'SANITAS', 'COLPENSIONES', '2012-01-02', 4, 0),
(64, 26, 5, 'III', 'SANITAS', 'PORVENIR', '2012-01-02', 1, 0),
(65, 1, 5, 'III', 'EMSANAR', 'PORVENIR', '2019-03-18', 3, 0),
(67, 27, 4, 'III', 'SOS-EPS', 'COLPENSIONES', '2021-02-01', 2, 0),
(68, 16, 1, 'I', 'SOS-EPS', 'PORVENIR', '2018-06-12', 4, 0),
(70, 18, 5, 'III', 'SANITAS', 'PORVENIR', '2018-11-19', 4, 0),
(73, 14, 1, '', 'COOMEVA EPS', 'PORVENIR', '2020-12-11', 4, 0),
(74, 9, 1, 'I', 'EMSANAR', 'PORVENIR', '2020-09-08', 4, 0),
(76, 26, 5, 'III', 'SANITAS', 'PORVENIR', '2012-01-02', 1, 0),
(77, 22, 4, 'III', 'EMSSANAR', 'PORVENIR', '2020-05-08', 2, 0),
(78, 19, 2, 'I', 'SURA EPS', 'PORVENIR', '2020-05-08', 4, 0),
(79, 28, 5, 'III', 'SANITAS', 'COLPENSIONES', '2018-08-03', 4, 0),
(80, 3, 2, 'III', 'SANITAS', 'PORVENIR', '2014-03-01', 4, 0),
(81, 4, 5, 'III', 'EMSANAR', 'PORVENIR', '2019-09-02', 3, 0),
(82, 28, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2018-11-01', 1, 0),
(83, 4, 2, 'III', 'SANITAS', 'PORVENIR', '2018-02-01', 1, 0),
(84, 20, 2, 'IIII', 'SOS-EPS', 'PORVENIR', '2019-01-10', 4, 0),
(85, 26, 5, 'III', 'SANITAS', 'PORVENIR', '2012-01-02', 1, 0),
(87, 27, 4, 'III', 'EMSANAR', 'PORVENIR', '2020-05-11', 2, 0),
(89, 27, 4, 'III', 'SOS-EPS', 'PORVENIR', '2020-05-08', 2, 0),
(90, 27, 4, 'III', 'SANITAS', 'PORVENIR', '2020-08-11', 2, 0),
(91, 27, 5, 'III', 'SOS-EPS', 'PORVENIR', '2020-05-08', 2, 0),
(92, 23, 1, 'I', 'SURA EPS', 'COLPENSIONES', '2015-01-02', 4, 0),
(93, 27, 4, 'III', 'EMSANAR', 'COLPENSIONES', '0000-00-00', 2, 0),
(95, 4, 2, 'III', 'SOS-EPS', 'PORVENIR', '2016-08-10', 1, 0),
(96, 26, 5, 'III', 'NUEVA EPS', 'PROTECCION', '2018-08-24', 3, 0),
(97, 4, 2, 'III', 'SANITAS', 'PORVENIR', '2018-11-01', 4, 0),
(98, 21, 1, 'I', 'SANITAS', 'PORVENIR', '2012-08-13', 4, 0),
(99, 24, 3, 'III', 'COOMEVA EPS', 'COLPENSIONES', '2012-01-02', 1, 0),
(100, 4, 2, 'III', 'COOMEVA EPS', 'PORVENIR', '2018-05-21', 1, 0),
(101, 31, 5, 'III', 'SANITAS', 'PORVENIR', '2012-01-02', 1, 0),
(102, 4, 2, 'II', 'EMSANAR', 'PORVENIR', '2020-08-13', 3, 0),
(103, 6, 1, 'III', 'NUEVA EPS', 'PORVENIR', '2020-12-04', 4, 0),
(104, 26, 5, 'III', 'EMSANAR', 'PORVENIR', '2020-01-09', 1, 0),
(105, 4, 2, 'III', 'SANITAS', 'PORVENIR', '2018-11-01', 1, 0),
(107, 13, 5, 'I', 'SANITAS', 'PORVENIR', '2017-01-10', 4, 0),
(108, 15, 4, 'III', 'NUEVA EPS', 'PORVENIR', '2021-01-18', 2, 0),
(109, 14, 1, 'I', 'EMSANAR', 'PORVENIR', '2020-09-02', 4, 0),
(110, 25, 5, 'III', 'COOMEVA EPS', 'PORVENIR', '2012-01-02', 4, 0),
(111, 27, 4, 'III', 'NUEVA EPS', 'PORVENIR', '2020-05-08', 2, 0),
(112, 3, 2, 'I', 'SANITAS', 'PORVENIR', '2018-09-24', 4, 0),
(113, 2, 1, 'I', 'NUEVA EPS', 'N/A', '2020-12-23', 4, 0),
(114, 17, 1, 'III', 'NUEVA EPS', 'PORVENIR', '2021-06-21', 0, 0),
(116, 2, 1, 'I', 'FAMISANAR', 'N/A', '2021-02-01', 4, 0),
(117, 27, 5, 'III', 'SANITAS', 'PORVENIR', '2021-03-16', 0, 0),
(123, 27, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2021-06-21', 0, 0),
(124, 2, 1, 'I', 'EMSANAR', 'N/A', '2021-02-22', 4, 0),
(125, 2, 1, 'III', 'COOMEVA EPS', 'N/A', '2021-06-21', 0, 0),
(126, 27, 3, 'III', 'EMSANAR', 'PORVENIR', '2021-02-22', 2, 0),
(127, 15, 5, 'III', 'EMSANAR', 'PORVENIR', '2021-03-16', 3, 0),
(128, 15, 5, 'III', 'NUEVA EPS', 'PORVENIR', '2021-03-23', 3, 0),
(129, 15, 5, 'III', 'EMSANAR', 'PORVENIR', '2021-03-09', 3, 0),
(130, 15, 5, 'III', 'COOMEVA EPS', 'PROTECCION', '2021-08-09', 3, 0),
(131, 15, 5, 'III', 'SANITAS', 'PORVENIR', '2021-04-22', 3, 0),
(132, 15, 5, 'III', 'SOS-EPS', 'PROTECCION', '2021-04-16', 3, 0),
(133, 27, 4, 'III', 'EMSANAR', 'PORVENIR', '2021-03-16', 4, 0),
(134, 11, 1, 'I', 'NUEVA EPS', 'PROTECCION', '2021-03-23', 4, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departments`
--

CREATE TABLE `departments` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(32) COLLATE utf8mb4_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `departments`
--

INSERT INTO `departments` (`department_id`, `department_name`, `status`) VALUES
(1, 'ADMINISTRACION', 2),
(2, 'COMERCIAL', 2),
(3, 'DESPACHO', 2),
(4, 'DESTAJO ', 2),
(5, 'PRODUCCION', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `department_positions`
--

CREATE TABLE `department_positions` (
  `position_id` int(11) NOT NULL,
  `position_name` varchar(35) COLLATE utf8mb4_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `department_positions`
--

INSERT INTO `department_positions` (`position_id`, `position_name`, `status`) VALUES
(1, 'ABONADOR', 2),
(2, 'APRENDIZ SENA', 2),
(3, 'ASESOR COMERCIAL EXTERNO', 2),
(4, 'ASESOR COMERCIAL INTERNO', 2),
(5, 'ASISTENTE ADMINISTRATIVA', 2),
(6, 'AUXILIAR ADMINISTRATIVO', 2),
(7, 'AUXILIAR DE CAJA AUXILIAR', 2),
(8, 'AUXILIAR DE CARTERA', 2),
(9, 'AUXILIAR DE COMPRAS', 2),
(10, 'AUXILIAR DE DESPACHO', 2),
(11, 'AUXILIAR DE INVENTARIOS', 2),
(12, 'AUXILIAR DE NOMINA Y TALENTO HUMANO', 2),
(13, 'AUXILIAR DE PRODUCCION', 2),
(14, 'AUXILIAR DE REDES', 2),
(15, 'AUXILIAR DE SECCION', 2),
(16, 'AUXILIAR DE TESORERIA', 2),
(17, 'AUXILIAR SISTEMAS', 2),
(18, 'AUXILIAR SSGT', 2),
(19, 'CAJERA', 2),
(20, 'CONDUCTOR', 2),
(21, 'CONTADORA', 2),
(22, 'FIGURAS DE CEMENTO', 2),
(23, 'GERENTE', 2),
(24, 'JEFE DE DESPACHO', 2),
(25, 'JEFE DE PERSONAL', 2),
(26, 'JEFE DE SECCION', 2),
(27, 'LLENADOR  Y TRANSPLANTADOR', 2),
(28, 'MANTENIMIENTO DE CAMPO', 2),
(29, 'N/A', 2),
(30, 'REGADOR', 2),
(31, 'SOLDADOR', 2),
(32, 'TRACTORISTA', 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `contract_information`
--
ALTER TABLE `contract_information`
  ADD PRIMARY KEY (`worker_id`,`position_id`);

--
-- Indices de la tabla `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`);

--
-- Indices de la tabla `department_positions`
--
ALTER TABLE `department_positions`
  ADD PRIMARY KEY (`position_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `department_positions`
--
ALTER TABLE `department_positions`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
