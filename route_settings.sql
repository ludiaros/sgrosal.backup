-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-07-2022 a las 19:27:49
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
-- Base de datos: `prestamas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `route_settings`
--

DROP TABLE IF EXISTS `route_settings`;
CREATE TABLE `route_settings` (
  `route_setting_id` int(11) NOT NULL,
  `route_id` int(11) NOT NULL,
  `name` varchar(30) COLLATE utf8_bin NOT NULL,
  `description` varchar(75) COLLATE utf8_bin NOT NULL,
  `value` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '0',
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `route_settings`
--

INSERT INTO `route_settings` (`route_setting_id`, `route_id`, `name`, `description`, `value`, `status`) VALUES
(1, 0, 'payment_periods', 'Periodos de pago disponibles', 'Diario', 0),
(2, 0, 'min_interest_rate', 'Tasa de inter&eacute;s m&iacute;nima', '25', 0),
(3, 0, 'max_interest_rate', 'Tasa de inter&eacute;s m&aacute;xima', '50', 0),
(4, 0, 'min_fee_amount', 'Cuota m&iacute;nima', '1', 0),
(5, 0, 'max_fee_amount', 'Cuota m&aacute;xima', '100000', 0),
(6, 0, 'collectable_fees', 'Cuotas cobrables', '5', 0),
(7, 0, 'min_loan_amount', 'M&iacute;­nimo a prestar', '50', 0),
(8, 0, 'max_loan_amount', 'M&aacute;ximo a prestar', '500000', 0),
(9, 0, 'max_loan_without_approving', 'M&aacute;ximo a prestar sin aprobaci&oacute;n', '250000', 0),
(10, 0, 'simultaneous_loans', 'Pr&eacute;stamos simultaneos', '10', 0),
(11, 0, 'requires_images', 'Fotos requeridas para preventa', '1', 0),
(12, 0, 'default_document_type', 'Tipo de documento', 'C.C.', 0),
(58, 1, 'payment_periods', 'Periodos de pago disponibles', 'Diario', 0),
(59, 1, 'min_interest_rate', 'Tasa de inter&eacute;s m&iacute;nima', '25', 0),
(60, 1, 'max_interest_rate', 'Tasa de inter&eacute;s m&aacute;xima', '50', 0),
(61, 1, 'min_fee_amount', 'Cuota m&iacute;nima', '1', 0),
(62, 1, 'max_fee_amount', 'Cuota m&aacute;xima', '100000', 0),
(63, 1, 'collectable_fees', 'Cuotas cobrables', '5', 0),
(64, 1, 'min_loan_amount', 'M&iacute;­nimo a prestar', '50', 0),
(65, 1, 'max_loan_amount', 'M&aacute;ximo a prestar', '500000', 0),
(66, 1, 'max_loan_without_approving', 'M&aacute;ximo a prestar sin aprobaci&oacute;n', '250000', 0),
(67, 1, 'simultaneous_loans', 'Pr&eacute;stamos simultaneos', '10', 0),
(68, 1, 'requires_images', 'Fotos requeridas para preventa', '1', 0),
(69, 1, 'default_document_type', 'Tipo de documento', 'C.C.', 0),
(73, 2, 'payment_periods', 'Periodos de pago disponibles', 'Diario', 0),
(74, 2, 'min_interest_rate', 'Tasa de inter&eacute;s m&iacute;nima', '25', 0),
(75, 2, 'max_interest_rate', 'Tasa de inter&eacute;s m&aacute;xima', '50', 0),
(76, 2, 'min_fee_amount', 'Cuota m&iacute;nima', '1', 0),
(77, 2, 'max_fee_amount', 'Cuota m&aacute;xima', '100000', 0),
(78, 2, 'collectable_fees', 'Cuotas cobrables', '5', 0),
(79, 2, 'min_loan_amount', 'M&iacute;­nimo a prestar', '50', 0),
(80, 2, 'max_loan_amount', 'M&aacute;ximo a prestar', '500000', 0),
(81, 2, 'max_loan_without_approving', 'M&aacute;ximo a prestar sin aprobaci&oacute;n', '250000', 0),
(82, 2, 'simultaneous_loans', 'Pr&eacute;stamos simultaneos', '10', 0),
(83, 2, 'requires_images', 'Fotos requeridas para preventa', '1', 0),
(84, 2, 'default_document_type', 'Tipo de documento', 'C.C.', 0),
(88, 3, 'payment_periods', 'Periodos de pago disponibles', 'Diario', 0),
(89, 3, 'min_interest_rate', 'Tasa de inter&eacute;s m&iacute;nima', '25', 0),
(90, 3, 'max_interest_rate', 'Tasa de inter&eacute;s m&aacute;xima', '50', 0),
(91, 3, 'min_fee_amount', 'Cuota m&iacute;nima', '1', 0),
(92, 3, 'max_fee_amount', 'Cuota m&aacute;xima', '100000', 0),
(93, 3, 'collectable_fees', 'Cuotas cobrables', '5', 0),
(94, 3, 'min_loan_amount', 'M&iacute;­nimo a prestar', '50', 0),
(95, 3, 'max_loan_amount', 'M&aacute;ximo a prestar', '500000', 0),
(96, 3, 'max_loan_without_approving', 'M&aacute;ximo a prestar sin aprobaci&oacute;n', '250000', 0),
(97, 3, 'simultaneous_loans', 'Pr&eacute;stamos simultaneos', '10', 0),
(98, 3, 'requires_images', 'Fotos requeridas para preventa', '1', 0),
(99, 3, 'default_document_type', 'Tipo de documento', 'C.C.', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `route_settings`
--
ALTER TABLE `route_settings`
  ADD PRIMARY KEY (`route_setting_id`),
  ADD UNIQUE KEY `route_id` (`route_id`,`name`),
  ADD UNIQUE KEY `route_id_2` (`route_id`,`name`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `route_settings`
--
ALTER TABLE `route_settings`
  MODIFY `route_setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
