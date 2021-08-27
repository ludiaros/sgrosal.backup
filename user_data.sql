-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-08-2021 a las 15:19:37
-- Versión del servidor: 10.4.20-MariaDB
-- Versión de PHP: 8.0.9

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
(116, 'C.C.', '1004744763', 'Karol Lizet Batalla Caicedo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(117, 'C.C.', '1112302672', 'Alejandra Yessica Rojas Trujillo', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(118, 'C.C.', '82654362611984 ', 'Maria Vanesa Carusip Perez', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
(123, 'C.C.', '1116250381', 'Restrepo Botero Daniel Alexander', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2);

--
-- Índices para tablas volcadas
--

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
-- AUTO_INCREMENT de la tabla `user_data`
--
ALTER TABLE `user_data`
  MODIFY `user_data_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
