-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-09-2021 a las 01:44:38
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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clients`
--

CREATE TABLE `clients` (
  `client_id` bigint(20) NOT NULL,
  `client_name` varchar(75) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `address` varchar(64) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `zone_id` int(11) NOT NULL,
  `subzone` varchar(25) COLLATE utf8mb4_bin NOT NULL,
  `route_order` varchar(4) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `clients`
--

INSERT INTO `clients` (`client_id`, `client_name`, `address`, `phone`, `zone_id`, `subzone`, `route_order`, `status`) VALUES
(43917150000, 'MATERAS DEL CAUCA', '', '', 2, 'SANTANDER', '17', 2),
(97351000000, 'BUSTOS PRIETO MAURICIO FERNANDO Y/O JARDINES DEL PORTICO', '', '', 3, '', '74', 2),
(142390010000, 'BELTRAN CUESTA RUBEN DARIO', '', '', 3, '', '71', 2),
(148893530000, 'PUENTES VELASQUEZ JOSE WALTER Y/O VIVERO NAPOLES DOS', '', '', 3, '', '11', 2),
(319443770000, 'VIVERO MANDIBA', '', '', 2, 'SANTANDER', '15', 2),
(9013029880000, 'DYPA SAS', '', '', 4, 'MEDELLIN', '54', 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9013029880001;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
