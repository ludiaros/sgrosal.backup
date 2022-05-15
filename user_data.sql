-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-05-2022 a las 05:18:02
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
-- Estructura de tabla para la tabla `user_data`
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
  `address` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `phone` varchar(15) COLLATE utf8_bin DEFAULT NULL,
  `email` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `hiring_date` date DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `creation_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `user_data`
--

INSERT INTO `user_data` (`user_data_id`, `document_type`, `document_number`, `name`, `names`, `surnames`, `photo`, `address`, `phone`, `email`, `hiring_date`, `created_by`, `creation_date`, `status`) VALUES
(0, 'C.C.', '0', '- sin definir -', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-10-19 09:58:13', 2),
(1, 'C.C.', '1115068427', 'LUIS DIDIER ARIAS OSORIO', 'LUIS DIDIER', 'ARIAS OSORIO', 'uploads/photo_2021-07-29_20-36-25.jpg', 'Buga', '3174244265', 'ludiaros@outlook.com', '2021-08-01', 1, '2021-08-27 09:30:13', 2),
(11, 'C.C.', '94388908', 'ALEXANDER CASTRO RAMIREZ', 'ALEXANDER', 'CASTRO RAMIREZ', 'uploads/default.png', 'TRANSVERSAL 12 21T N 10 36', '315 382 0461', 'castroramirezalexander22@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(12, 'C.C.', '8022184008091980', 'AMILCAR JESUS SALCEDO LEON', 'AMILCAR JESUS', 'SALCEDO LEON', 'uploads/default.png', 'CRA 8  26B  17 BOLIVAR', '3127343840', 'djamilcar2@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(13, 'C.C.', '14799657', 'ANCIZAR JULIAN GALEANO GALLO', 'ANCIZAR JULIAN', 'GALEANO GALLO', 'uploads/default.png', 'CALLE 17W 1 33 SENDEROS VILLA LILIANA', '3013686783', 'leidyjohanavelsco31@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(14, 'C.C.', '1112302297', 'anderson restrepo zapata', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(15, 'C.C.', '1112905260', 'ANDRES ANTONIO HIGUITA GIL', 'ANDRES ANTONIO', 'HIGUITA GIL', 'uploads/default.png', 'CALLE 13C  49A 16 SANTA CRUZ', '3155002650', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(16, 'C.C.', '1112304110', 'ANGEL MAURICIO HERNANDEZ DAZA', 'ANGEL MAURICIO', 'HERNANDEZ DAZA', 'uploads/default.png', 'NUEVO FARFAN N 1W 75', '3116075254', 'maodazahernandez1994@outlook.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(17, 'C.C.', '1116261678', 'ANGELA MARIA HENAO YATE', 'ANGELA MARIA', 'HENAO YATE', 'uploads/default.png', 'CR 25A  45 32 PRINCIPE', '3225903006', 'ANGELA931211@HOTMAIL.COM', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(18, 'C.C.', '1114452836', 'ANGELA MARIA ROJAS CARDONA', 'ANGELA MARIA', 'ROJAS CARDONA', 'uploads/default.png', 'CRA 8 26D 10 BUENOS AIRES', '318 811 8065', 'rojasangela29@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(19, 'C.C.', '14892252', 'ASMED BERMUDEZ BAHAM&Oacute;N', 'ASMED', 'BERMUDEZ BAHAM&Oacute;N', 'uploads/default.png', 'CL 27 1 OESTE 33', '3174310633', 'asmed68@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(20, 'C.C.', '1116269492', 'BRAYAN HARBEY TORRES ROJAS', 'BRAYAN HARBEY', 'TORRES ROJAS', 'uploads/default.png', 'CALLE 27 N 2W 51 2DO PISO ASOAGRIN', '3116853391', 'brar95@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(21, 'C.C.', '1114118811', 'CARLOS ALBERTO HERRERA PARRA', 'CARLOS ALBERTO', 'HERRERA PARRA', 'uploads/default.png', 'CALLE 26N  4 63 SAN PEDRO', '3184954616', 'empleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(23, 'C.C.', '1116267196', 'CARLOS ANDRES PLATA GONZALEZ', 'CARLOS ANDRES', 'PLATA GONZALEZ', 'uploads/default.png', 'CRA 5 OE N 26-21', '3137244733', 'empeladosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(24, 'C.C.', '94365896', 'CARLOS MARIO HURTADO GUERRA', 'CARLOS MARIO', 'HURTADO GUERRA', 'uploads/default.png', 'CALLEJON SAN FRANCISCO CASA 24', '2315428', 'carlosmariohurtadoguerra@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(25, 'C.C.', '31794995', 'CATERINE CUSPOCA GONZALEZ', 'CATERINE', 'CUSPOCA GONZALEZ', 'uploads/default.png', 'CALLE 9A 20 15  SANTA ISABEL', '3153668897', 'katha.kuspoca@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(26, 'C.C.', '1116724884', 'claudia lorena rodriguez cardona', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(27, 'C.C.', '1010090282', 'CRISTHIAN CAMILO LOPEZ RICO', 'CRISTHIAN CAMILO', 'LOPEZ RICO', 'uploads/default.png', '', '', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(29, 'C.C.', '1116263917', 'CRISTIAN DANIEL VALENCIA RAMIREZ', 'CRISTIAN DANIEL', 'VALENCIA RAMIREZ', 'uploads/default.png', 'CL 5 A17 32', '3177804230', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(32, 'C.C.', '1116437534', 'DANIEL ALBERTO BETANCOURT OCAMPO', 'DANIEL ALBERTO', 'BETANCOURT OCAMPO', 'uploads/default.png', 'CALLE 20  3 79  PORTAL DE GUAYACANES', '316 694 2802', 'jbdadm@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(33, 'C.C.', '94151825', 'DARIO DE JESUS MADRID GIL', 'DARIO DE JESUS', 'MADRID GIL', 'uploads/default.png', 'CALLE 26 C 1 N 1 15 SAN PEDRO CLAVER', '3177737528', 'americanodmg@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(34, 'C.C.', '14801984', 'diego fernando quintero franco', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(35, 'C.C.', '31793086', 'DIRLEY JOHANA DELGADILLO GUTIERREZ', 'DIRLEY JOHANA', 'DELGADILLO GUTIERREZ', 'uploads/default.png', 'TRANS 20  4A 24', '3178190709', 'johagutier80@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(37, 'C.C.', '16363829', 'EDUARDO SIERRA CASTA&Ntilde;O', 'EDUARDO', 'SIERRA CASTA&Ntilde;O', 'uploads/default.png', 'CR 7 22B 28 LAS AMERICAS', '3168199515', 'es0825022@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(38, 'C.C.', '1116234070', 'ELOISA ANDREA KANT PAREDES', 'ELOISA ANDREA', 'KANT PAREDES', 'uploads/default.png', 'CLLE 13B 38 A 44 MZ 6 URBANIZACION LA VILLA', '3173748939', 'e_a_kant13@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(40, 'C.C.', '94155020', 'EVER ANTONIO FAJARDO MARIN', 'EVER ANTONIO', 'FAJARDO MARIN', 'uploads/default.png', 'MANZANA C LOTE 2 PARCELA 1 AGUACLARA', '3187143139', 'everantoniofajardo@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(41, 'C.C.', '14797754', 'FABIAN ARLEX HENAO GARCIA', 'FABIAN ARLEX', 'HENAO GARCIA', 'uploads/default.png', 'CL 26 N 5 27 SAN PEDRO', '3187469340', 'fabianmicohenao@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(42, 'C.C.', '14800335', 'FABIO NELSON VELASQUEZ CARDONA', 'FABIO NELSON', 'VELASQUEZ CARDONA', 'uploads/default.png', 'CALLE 24 A 2 OESTE 39 NUEVO FARFAN', '3172253352', 'yaroloco1984@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(43, 'C.C.', '1116270744', 'FRANKLYN CEBEDEO ORTIZ USUGA', 'FRANKLYN CEBEDEO', 'ORTIZ USUGA', 'uploads/default.png', 'CALLE 26K No.2-27', '3145493567', 'frankin502@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(44, 'C.C.', '1116261725', 'freider de jesus chavez guaca', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(48, 'C.C.', '1116245139', 'GUSTAVO ADOLFO GUTIERREZ RIVILLAS', 'GUSTAVO ADOLFO', 'GUTIERREZ RIVILLAS', 'uploads/default.png', 'CALLE 24A 3A-17 BRR VILLA DEL SUR', '3176505253', 'gustavo.gutierrez2018@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(49, 'C.C.', '1116239217', 'harrison tangarife rivillas', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(50, 'C.C.', '1053860229', 'HENYER OLMEDO GUZMAN OSOSRIO', 'HENYER OLMEDO', 'GUZMAN OSOSRIO', 'uploads/default.png', 'CALLE 27 N 3W 52 ASOAGRIN', '2257151', 'empleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(51, 'C.C.', '14799422', 'ISMAEL RODRIGUEZ VELEZ', 'ISMAEL', 'RODRIGUEZ VELEZ', 'uploads/default.png', 'CLL 26 B1  1 32  SAN PEDRO CLAVER', '3168545004', 'ismaelrodriguez.1983@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(52, 'C.C.', '94160013', 'JAIME CEBALLOS ARIAS', 'JAIME', 'CEBALLOS ARIAS', 'uploads/default.png', 'CR 11 14A 43  LOS DIABLOS ROJOS', '3154110408', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(53, 'C.C.', '1116724190', 'JAVIER ANDERSON DUQUE VALENCIA', 'JAVIER ANDERSON', 'DUQUE VALENCIA', 'uploads/default.png', 'CRA 25  32 33 SALESIANOS', '3225965774', 'javierduque022@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(55, 'C.C.', '1113675072', 'JHOINER ANDRES GARCIA QUINTERO', 'JHOINER ANDRES', 'GARCIA QUINTERO', 'uploads/default.png', 'CRA 13 N26A 28 LA CEIBA', '3172403993', 'empleaosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(56, 'C.C.', '1112794899', 'jhon fredy diaz rodriguez', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(57, 'C.C.', '1112302242', 'JHON JAVER SAENZ SEPULVEDA', 'JHON JAVER', 'SAENZ SEPULVEDA', 'uploads/default.png', 'AGUACLARA VIA LOS CAIMOS  29 15', '3188400360', 'michellsaenz2020@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(58, 'C.C.', '1116254100', 'JHONATAN ALEXANDER PEREZ LONDO&Ntilde;O', 'JHONATAN ALEXANDER', 'PEREZ LONDO&Ntilde;O', 'uploads/default.png', 'NARI&Ntilde;O CALLEJON BUENAVENTURA 22 82', '3188374550', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(60, 'C.C.', '1003090682', 'jonathan ramirez guerrero', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(61, 'C.C.', '1116249236', 'JOSE ABELARDO OCAMPO VASQUEZ', 'JOSE ABELARDO', 'OCAMPO VASQUEZ', 'uploads/default.png', 'CALLA 10 N 10 54 LA INDEPENDENCIA', '3104271158', 'joseabelardoocampovazquez@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(62, 'C.C.', '4742212', 'JOSE ENRIQUE ZU&Ntilde;IGA CUELLAR', 'JOSE ENRIQUE', 'ZU&Ntilde;IGA CUELLAR', 'uploads/default.png', 'VEREDA CAMPO ALEGRE', '3136489446', 'jose.enrique1608@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(63, 'C.C.', '94191943', 'JOSE FREDY RIOS OCAMPO', 'JOSE FREDY', 'RIOS OCAMPO', 'uploads/default.png', 'CL 6 CR 18 15  VILLA DEL LAGO', '2244153', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(64, 'C.C.', '14797615', 'jose manuel moreno rios', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(65, 'C.C.', '1059700351', 'JOSE WILMAR CASTILLO', 'JOSE WILMAR', 'CASTILLO', 'uploads/default.png', 'CALLE 24 A  2 41', '3162888634', 'victoriatapasco7@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(67, 'C.C.', '1116281424', 'JUAN DAVID MORALES PULGARIN', 'JUAN DAVID', 'MORALES PULGARIN', 'uploads/default.png', 'AV PPAL NARIÃƒâ€˜O 24-95 ', '3188648691', 'leydiviviana16@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(68, 'C.C.', '1112101151', 'JULIAN STEVEN GOMEZ CEBALLOS', 'JULIAN STEVEN', 'GOMEZ CEBALLOS', 'uploads/default.png', 'MANZANA 22 CASA 8 BOSQUES MARACAIBO', '3185130446', 'juliansteven89@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(70, 'C.C.', '1116276348', 'KATHERINE SANCHEZ GUTIERREZ', 'KATHERINE', 'SANCHEZ GUTIERREZ', 'uploads/default.png', 'CALLE 26B 3 11 SAN PEDRO CLAVER', '3159288998', 'katherinesanchez0323@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(73, 'C.C.', '1007178493', 'LEIDY JOHANA YONDA GUETIO', 'LEIDY JOHANA', 'YONDA GUETIO', 'uploads/default.png', 'CL 4 19 11', '311 664 8268', 'lyondaguetio@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(76, 'C.C.', '94393615', 'LEONARDO FABIO RUIZ MARIN', 'LEONARDO FABIO', 'RUIZ MARIN', 'uploads/default.png', 'MZ 1 CASA 5 BOSQUES', '317 332 7004', 'lr5381858@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(77, 'C.C.', '94152320', 'LEONARDO RODRIGUEZ VELEZ', 'LEONARDO', 'RODRIGUEZ VELEZ', 'uploads/default.png', 'CALLE 26B No.1-32 SAN PEDRO CLAVER', '3168011722', 'leo-1980@live.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(78, 'C.C.', '66723475', 'LUCILA GUERRA ESCOBAR', 'LUCILA', 'GUERRA ESCOBAR', 'uploads/default.png', 'VIVERO EL ROSAL', '3234679787', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(79, 'C.C.', '16367716', 'LUIS ALBERTO GUERRA ESCOBAR', 'LUIS ALBERTO', 'GUERRA ESCOBAR', 'uploads/default.png', 'TRANSVERSAL 4D 26C  4 38 LAURELES 1', '313 654 6822', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(80, 'C.C.', '6446481', 'LUIS ALBERTO ROJAS HOYOS', 'LUIS ALBERTO', 'ROJAS HOYOS', 'uploads/default.png', 'CL 25  5 OESTE 20', '3105012113', 'thedoctor-rx220@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(81, 'C.C.', '1116274750', 'LUIS DAVID VALENZUELA OSORIO', 'LUIS DAVID', 'VALENZUELA OSORIO', 'uploads/default.png', 'CRA 22 A N 7 10', '3167664825', 'valenzuelaosorioluisdavid@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(82, 'C.C.', '2679297', 'LUIS FERNANDO AGUIRRE RAMIREZ', 'LUIS FERNANDO', 'AGUIRRE RAMIREZ', 'uploads/default.png', 'CALLE 5A N 17 28', '3172310114', 'luisfernando4506@outlook.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(83, 'C.C.', '1116256390', 'LUIS FERNANDO HURTADO RODRIGUEZ', 'LUIS FERNANDO', 'HURTADO RODRIGUEZ', 'uploads/default.png', 'CORREGIMIENTO NARIÃƒÂO 25 77', '3185047845', 'singofer25@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(84, 'C.C.', '16368895', 'LUIS FERNANDO MELO RODRIGUEZ', 'LUIS FERNANDO', 'MELO RODRIGUEZ', 'uploads/default.png', 'CALLE 22 No.6B-33', '3186689345', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(85, 'C.C.', '4133530', 'LUIS JESUS BARRERA JEJEN', 'LUIS JESUS', 'BARRERA JEJEN', 'uploads/default.png', 'MZ H CASA 3 URBANIZACION LA PAZ', '3157709361', 'luisjesusbarrerajejen@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(87, 'C.C.', '1116725681', 'luisa maria cardona cardona', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(89, 'C.C.', '66718674', 'MARIA ANGELA RODRIGUEZ PERLAZA', 'MARIA ANGELA', 'RODRIGUEZ PERLAZA', 'uploads/default.png', 'CALLE 25A No.7-16 SAN PEDRO CLAVER', '3184575052', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(90, 'C.C.', '1192890321', 'MIGUEL ANGEL BEDOYA CARMONA', 'MIGUEL ANGEL', 'BEDOYA CARMONA', 'uploads/default.png', 'CRA 2 OESTE No.22-28 BRR FARFAN', '3117845816', 'miguelito_papi15@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(92, 'C.C.', '14889641', 'MILTON BERMUDEZ BAHAM&Oacute;N', 'MILTON', 'BERMUDEZ BAHAM&Oacute;N', 'uploads/default.png', 'CL 27 3 OESTE 52', '3168777251', 'milber99@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(93, 'C.C.', '1116274056', 'MONICA ANDREA CASTRO UNAS', 'MONICA ANDREA', 'CASTRO UNAS', 'uploads/default.png', 'PA 1 LT 2 CA 3 URB SAN FRANCISCO', '315407237', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(95, 'C.C.', '1116248354', 'OSCAR EDUARDO MELLIZO GARC&Iacute;A', 'OSCAR EDUARDO', 'MELLIZO GARC&Iacute;A', 'uploads/default.png', 'CL 16 N 1A 64 VILLALILIANA', '3226479603', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(96, 'C.C.', '94145143', 'OSCAR HERNANDO RODRIGUEZ CARDONA', 'OSCAR HERNANDO', 'RODRIGUEZ CARDONA', 'uploads/default.png', 'CALLE 4  10 05 RIO FRIO', '3156575536', 'rodriguezoscarr088@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(98, 'C.C.', '1116249833', 'PAOLA ANDREA VALLEJO LOPEZ', 'PAOLA ANDREA', 'VALLEJO LOPEZ', 'uploads/default.png', 'DIAG 21A 10 36 CHIMINANGOS', '3164529879', 'paola102590@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(99, 'C.C.', '16363715', 'PEDRO ANTONIO PINILLA DIAZ', 'PEDRO ANTONIO', 'PINILLA DIAZ', 'uploads/default.png', 'CR 8 A W  25  23  URB LAS NIEVES', '3153732451', 'inesgavi-54@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(100, 'C.C.', '14801438', 'RICARDO ANDRES MARIN RAMIREZ', 'RICARDO ANDRES', 'MARIN RAMIREZ', 'uploads/default.png', 'CRA 8 21 33  PRADOS DEL NORTE', '3155279345', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(101, 'C.C.', '14800089', 'ROBERTO CARLOS RIOS RENTERIA', 'ROBERTO CARLOS', 'RIOS RENTERIA', 'uploads/default.png', 'CL 26 D  2 W 04', '2312072', 'rocar11322@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(103, 'C.C.', '1112103345', 'RUBEN DARIO ORTIZ BAQUERO', 'RUBEN DARIO', 'ORTIZ BAQUERO', 'uploads/default.png', 'CALLE 27 N 3W 52', '2257151', 'ruben.ortiz.9628@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(104, 'C.C.', '14797260', 'rubiel antonio gomez', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(105, 'C.C.', '1116273798', 'SEBASTIAN MALDONADO AGUDELO', 'SEBASTIAN', 'MALDONADO AGUDELO', 'uploads/default.png', 'CLL 31 18 14 UBRB LA HERRADURA', '3175906547', 'correoempleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(107, 'C.C.', '1112103423', 'STEPHANIE ANDREA BERMUDEZ DUQUE', 'STEPHANIE ANDREA', 'BERMUDEZ DUQUE', 'uploads/default.png', 'CALLE 27 3W 52', '3187026522', 'stefaberbd@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(108, 'C.C.', '1116282204', 'STIVEN SEBASTIAN GAVIRIA HENAO', 'STIVEN SEBASTIAN', 'GAVIRIA HENAO', 'uploads/default.png', 'TRANSVERSAL 8D N 21A 11 BARRIO HORIZONTE', '3164943042', 'empleadosrosal@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(109, 'C.C.', '1116276318', 'VERONICA ARENAS CEBALLOS', 'VERONICA', 'ARENAS CEBALLOS', 'uploads/default.png', 'CALLE 12G N 28E 39 EL BOSQUE', '3128730331', 'veronica.341@hotmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(110, 'C.C.', '6501550', 'WILLIAM VALLEJO', 'WILLIAM', 'VALLEJO', 'uploads/default.png', 'MZ 30 CASA 10  BOSQUES', '318 665 9608', 'william.vallejo68@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(111, 'C.C.', '928565524041993', 'yeferson alirio albornoz pe&ntilde;aranda', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(112, 'C.C.', '1112298568', 'YHON JAWER TABORDA SERNA', 'YHON JAWER', 'TABORDA SERNA', 'uploads/default.png', 'CRA 27D N 42 32 QUINTAS DE SAN FELIPE', '3192181730', 'yhonjawertaborda@gmail.com', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(113, 'C.C.', '1116276981', 'yuliana andrea mercado duque', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(114, 'C.C.', '1116280596', 'david alexander caicedo salazar', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(116, 'C.C.', '1004744763', 'karol lizet batalla caicedo', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(117, 'C.C.', '1112302672', 'yesica alejandra rojas trujillo', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(118, 'C.C.', '82654362611984 ', 'maria vanesa carusip perez', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(123, 'C.C.', '1116250381', 'daniel alexander restrepo botero', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-04 23:50:02', 2),
(125, 'C.C.', '1006425851', 'dayanna aristizabal acebdeo', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-27 08:26:57', 2),
(126, 'C.C.', '1116274132', 'ESTEBAN NORE&Ntilde;A OSORIO', 'ESTEBAN', 'NORE&Ntilde;A OSORIO', 'uploads/default.png', 'CRA 29 N 17 90 B POPULAR', '3207335548', 'esteban.nore@hotmail.com', '0000-00-00', 1, '2021-08-27 08:26:57', 2),
(128, 'C.C.', '1116725377', 'jorge uvaner preciado arboleda', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-08-27 08:26:57', 2),
(131, 'C.C.', '1112303417', 'LUIS CARLOS SERNA CRUZ', 'LUIS CARLOS', 'SERNA CRUZ', 'uploads/default.png', 'CLL 3B 10-52', '3216654001', 'carloserna1128@gmail.com', '0000-00-00', 1, '2021-08-27 08:26:57', 2),
(133, 'C.C.', '1116277845', 'STEVEN SANTAMARIA JIMENEZ', 'STEVEN', 'SANTAMARIA JIMENEZ', 'uploads/default.png', 'MARIA CLARA M2B C 19 NARIÃƒÂO', '3186514332', 'stevensantamaria-17@hotmail.com', '0000-00-00', 1, '2021-08-27 08:26:57', 2),
(134, 'C.C.', '1116283503', 'VALERIA GARCIA SALAZAR', 'VALERIA', 'GARCIA SALAZAR', 'uploads/default.png', 'CALLE N 42 13', '3152999497', 'vgs990609@gmail.com', '0000-00-00', 1, '2021-08-27 08:26:57', 2),
(135, 'C.C.', '1007903807', 'della paiva lopez', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-09-04 10:11:41', 2),
(136, 'C.C.', '1006428382', 'maira lorena arizala angulo', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-09-17 10:35:27', 2),
(137, 'C.C.', '38879400', 'sandra patricia duque', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-09-23 14:53:20', 2),
(138, 'C.C.', '1116267525', 'ABRAHAM GUARIN GOMEZ', 'ABRAHAM', 'GUARIN GOMEZ', 'uploads/default.png', 'TRANSVERSAL 2 N 22-14', '3186276878', 'abrahamguarin556@gmail.com', '0000-00-00', 3, '2021-10-12 16:31:43', 2),
(139, 'C.C.', '1116259757', 'sigifredo lozano sepulveda', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-10-12 16:33:29', 2),
(140, 'C.C.', '1114833550', 'juan david vidal mu&ntilde;oz', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-10-12 16:36:34', 2),
(141, 'C.C.', '1004628782', 'luis carlos rodas morales', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-10-12 16:37:23', 2),
(142, 'C.C.', '1006491662', 'juan camilo guapacha rios', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-10-21 14:58:09', 2),
(144, 'C.C.', '1112300878', 'DIEGO FERNANDO CEBALLOS OSPINA', 'DIEGO FERNANDO', 'CEBALLOS OSPINA', 'uploads/default.png', 'CALLE 9A 13 51', '3114480884', 'cebasti2345@gmail.com', '0000-00-00', 1, '2021-10-23 19:58:21', 2),
(145, 'C.C.', '1114061546', 'frank arley zu&ntilde;iga concha', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-10-23 19:58:21', 2),
(146, 'C.C.', '1111776981', 'VICTOR ALFONSO MONTOYA RUIZ', 'VICTOR ALFONSO', 'MONTOYA RUIZ', 'uploads/default.png', 'CALLE 6 A N N 16 44', '3187740429', 'ruizmontoya805@gmail.com', '0000-00-00', 1, '2021-10-23 19:58:21', 2),
(147, 'C.C.', '1006462365', 'KELLY ALEJANDRA NIETO RAMON', 'KELLY ALEJANDRA', 'NIETO RAMON', 'uploads/default.png', 'MANZANA 17 CASA 3 BOSQUES DE MARACAIBO', '3232963862', 'kanieto56@misena.edu.co', '0000-00-00', 1, '2021-10-23 19:58:21', 2),
(148, 'C.C.', '1116274117', 'deiby david noguera florez', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-10-23 19:58:21', 2),
(149, 'C.C.', '1007664725', 'IVONNE ANDREA VARGAS SANTAMARIA', 'IVONNE ANDREA', 'VARGAS SANTAMARIA', 'uploads/default.png', 'CRA 7 A OESTE  25 69', '3224715216', 'ivonneandreavar5@gmail.com', '0000-00-00', 1, '2021-10-23 19:58:21', 2),
(150, 'C.C.', '1116284445', 'NATALIA ANDREA MONTOYA ABADIA', 'NATALIA ANDREA', 'MONTOYA ABADIA', 'uploads/default.png', 'MANZANA D CASA 3 EL DIAMANTE', '3107400205', 'naya21-@outlook.com', '0000-00-00', 1, '2021-10-23 19:58:21', 2),
(151, 'C.C.', '6429388', 'OSCAR DE JESUS HERNANDEZ LOPEZ', 'OSCAR DE JESUS', 'HERNANDEZ LOPEZ', 'uploads/default.png', 'MZ 38 CASA 23 BOSQUES DE MARACAIBO', '3113445569', 'oscar.hernandez6980@gmail.com', '0000-00-00', 1, '2021-10-23 19:58:21', 2),
(649, 'C.C.', '1116239826', 'adriana paola nu&ntilde;ez sanchez', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-10-27 13:40:33', 2),
(650, 'C.C.', '1116268968', 'BRAYANT STEVENT ARIAS BRAVO', 'BRAYANT STEVENT', 'ARIAS BRAVO', 'uploads/default.png', 'CRA 28A No.7-46', '3205022432', 'zurdo1510@hotmail.com', '0000-00-00', 3, '2021-11-22 16:09:21', 2),
(651, 'C.C.', '1193073453', 'yohani andres cardona giraldo', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-11-22 16:09:53', 1),
(652, 'C.C.', '1116272656', 'SILVIO ANGEL DOMINGUEZ RAMOS', 'SILVIO ANGEL', 'DOMINGUEZ RAMOS', 'uploads/default.png', 'CALLE 27 N 3W 52', '2257151', 'nominarosal@gmail.com', '0000-00-00', 3, '2021-11-26 14:16:11', 2),
(653, 'C.C.', '1006465522', 'brandon stiven rubio gutierrrez', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-12-09 15:42:37', 2),
(654, 'C.C.', '1116252553', 'cristian camilo mendoza arias', '', '', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2021-12-09 15:42:37', 2),
(655, 'C.C.', '1113313311', 'JOSE ESTIWAR YOSSA AGUIRRE', 'JOSE ESTIWAR', 'YOSSA AGUIRRE', 'uploads/default.png', 'CALLE 27 N 3W52', '2257151', 'empeladosrosal@gmail.com', '0000-00-00', 1, '2021-12-14 07:36:11', 2),
(771, 'C.C.', '1116285553', 'ANNA GABRIELLA MORA GARCIA', 'ANNA GABRIELLA', 'MORA GARCIA', 'uploads/default.png', 'CRA 27A No.34-70 piso 2 av Cali', '3233535768', 'alleirbag52morita@gmail.com', '0000-00-00', 1, '2021-12-14 07:36:11', 2),
(772, 'C.C.', '1116283221', 'brayan stiven albarrac&iacute;Â­n lozano', 'brayan stiven', 'albarrac&iacute;Â­n lozano', 'uploads/default.png', '', '', '', '0000-00-00', 1, '2021-12-17 10:14:51', 2),
(773, 'C.C.', '1116252813', 'CRISTIAN ALONSO LONGA', 'CRISTIAN ALONSO', 'LONGA', 'uploads/default.png', 'CL  26 A  10  38', '3215941089', 'criistiianalonzo@gmail.com', '0000-00-00', 1, '2021-12-17 10:15:36', 2),
(774, 'C.C.', '1112300087', 'ana maria suarez guaca', 'ana maria', 'suarez guaca', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-01-06 15:11:39', 2),
(775, 'C.C.', '1116278781', 'daniela alzate taborda', 'daniela', 'alzate taborda', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-01-18 07:11:27', 2),
(776, 'C.C.', '1006426656', 'CRISTIAN CAMILO MU&Ntilde;OZ MARIN', 'CRISTIAN CAMILO', 'MU&Ntilde;OZ MARIN', 'uploads/default.png', 'CALLE 17 No.3-51 SAN FELIPE ', '3138536979', 'camilomarin2901@gmail.com', '0000-00-00', 3, '2022-01-18 07:12:11', 2),
(777, 'C.C.', '1117014978', 'veronica saenz trivi&ntilde;o', 'veronica', 'saenz trivi&ntilde;o', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-01-18 07:12:43', 2),
(778, 'C.C.', '1116268500', 'FABIAN CARDOZO ARIAS', 'FABIAN', 'CARDOZO ARIAS', 'uploads/default.png', 'CRA 5 OESTE No.26-21', '3177650249', 'fabiancardozoarias@gmail.com', '0000-00-00', 3, '2022-01-18 07:13:13', 2),
(779, 'C.C.', '1116239911', 'CARLOS ALBERTO LONDO&Ntilde;O', 'CARLOS ALBERTO', 'LONDO&Ntilde;O', 'uploads/default.png', 'NARI&Ntilde;O CALLEJON LA FLORESTA No.23-82', '3242788299', 'cr7lomejor2015@hotmail.com', '0000-00-00', 3, '2022-01-31 16:00:11', 2),
(780, 'C.C.', '1116261997', 'luis felipe gonzalez varela', 'luis felipe', 'gonzalez varela', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-01-31 16:00:45', 2),
(781, 'C.C.', '1114706015', 'jhonier alexis rojas zapatas', 'jhonier alexis', 'rojas zapatas', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-01-31 16:01:14', 2),
(782, 'C.C.', '1006219985', 'FABIAN ANTONIO OSORIO SALDARRIAGA', 'FABIAN ANTONIO', 'OSORIO SALDARRIAGA', 'uploads/default.png', 'VEREDA PORUGAL DE PIEDRAS RIOFRIO', '3107004238', 'fabianosorio20038@hotmail.com', '0000-00-00', 3, '2022-02-08 09:16:18', 2),
(783, 'C.C.', '1010139410', 'jhon james garcia', 'jhon james', 'garcia', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-02-08 09:16:47', 2),
(784, 'C.C.', '1006433790', 'JOHAN STEVEN CASTRILLON OCAMPO', 'JOHAN STEVEN', 'CASTRILLON OCAMPO', 'uploads/default.png', 'CALLE 8A No.28A-29 SANTA RITA PRIMERA ETAPA', '3225360262', 'castrillonacampojhoansteven7@gmail.com', '0000-00-00', 3, '2022-02-08 09:17:14', 2),
(785, 'C.C.', '1112303911', 'LUIS ALBERTO SALCEDO', 'LUIS ALBERTO', 'SALCEDO', 'uploads/default.png', 'CALLE 8B No.13-33 RIOFRIO ', '3235886123', 'luis911303@gmail.com', '0000-00-00', 3, '2022-02-08 09:17:40', 2),
(786, 'C.C.', '1115094528', 'JOSE MIGUEL GARCIA CUARTAS', 'JOSE MIGUEL', 'GARCIA CUARTAS', 'uploads/default.png', 'CALLE 26D CRA 2 OE No.204', '3145901199', 'josemiguelgarciacuartas29@gmail.com', '0000-00-00', 3, '2022-02-10 16:53:07', 2),
(787, 'C.C.', '1113040499', 'walter barco becerra', 'walter', 'barco becerra', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-02-25 15:36:46', 2),
(788, 'C.C.', '1006219870', 'JUAN DAVID LIBREROS ESTRADA', 'JUAN DAVID', 'LIBREROS ESTRADA', 'uploads/default.png', 'CALLE 27 1 OE 15 ASOAGRIN ', '3168754113', 'julianandreslibrerosestrada@gmail.com', '0000-00-00', 3, '2022-02-25 15:37:44', 2),
(789, 'C.C.', '94482189', 'JORGE ARMANDO CASTRO YEPEZ', 'JORGE ARMANDO', 'CASTRO YEPEZ', 'uploads/default.png', 'No. 13-07 VILLA MARGARITA ', '3105030798', 'jorgearmandocastroyepes@gmail.com', '0000-00-00', 3, '2022-03-02 16:50:27', 2),
(790, 'C.C.', '1116270231', 'JOAN FRANCOISE MARIN ARIAS', 'JOAN FRANCOISE', 'MARIN ARIAS', 'uploads/default.png', 'MZ 30 CASA 17 ', '3235219961', 'fransuamarin1996@gmail.com', '0000-00-00', 3, '2022-03-02 16:51:24', 2),
(791, 'C.C.', '1112303180', 'JHON EDWARD LOPEZ SOTO', 'JHON EDWARD', 'LOPEZ SOTO', 'uploads/default.png', 'CRA 12 No.9-67 BARRIO BELEN', '3153070366', 'jhonedwarsoto20@hotmail.com', '0000-00-00', 3, '2022-03-02 16:52:22', 2),
(792, 'C.C.', '14801007', 'ALVARO JOSE CARVAJAL', 'ALVARO JOSE', 'CARVAJAL', 'uploads/default.png', 'CORREGIMIENTO TRES ESQUINAS', '3054537017', 'alvaro8carvajal@gmail.com', '0000-00-00', 3, '2022-03-08 09:44:02', 2),
(793, 'C.C.', '1116251226', 'JOSE ANTONIO TORRES', 'JOSE ANTONIO', 'TORRES', 'uploads/default.png', '', '', 'correoempleadosrosal@gmail.com', '0000-00-00', 3, '2022-03-08 09:44:51', 2),
(794, 'C.C.', '1116272506', 'jose humberto osorio', 'jose humberto', 'osorio', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-03-08 09:45:37', 2),
(795, 'C.C.', '1006428090', 'jhon edinson alvira rojas', 'jhon edinson', 'alvira rojas', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-03-11 16:06:10', 2),
(796, 'C.C.', '1192779875', 'SANTIAGO MARIN LOPEZ', 'SANTIAGO', 'MARIN LOPEZ', 'uploads/default.png', 'CRA 27A No.38-50', '3215173784', 'michaelsantiago1206@hotmail.com', '0000-00-00', 3, '2022-03-16 13:55:16', 2),
(797, 'C.C.', '1112302840', 'yefry yeins castro marin', 'yefry yeins', 'castro marin', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-03-22 10:54:26', 2),
(798, 'C.C.', '1116265707', 'angie rivera marmolejo', 'angie', 'rivera marmolejo', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-03-23 15:05:46', 2),
(799, 'C.C.', '1116264037', 'MIGUEL ANGEL MELLIZO GUTIERREZ', 'MIGUEL ANGEL', 'MELLIZO GUTIERREZ', 'uploads/default.png', 'CLL 16 16  18A 64  VILLA LILIANA', '3163466085', 'correoempleadosrosal@gmail.com', '0000-00-00', 3, '2022-04-02 07:48:27', 2),
(800, 'C.C.', '1010151879', 'LIZETH JOHANA PONTON SANDOVAL', 'LIZETH JOHANA', 'PONTON SANDOVAL', 'uploads/default.png', 'CRA 8A 20 16', '3215153674', 'ljponton@misena.edu.co', '0000-00-00', 1, '2022-04-07 12:01:53', 2),
(801, 'C.C.', '1116279758', 'MANUEL ALEJANDRO GARCIA ZAPATA', 'MANUEL ALEJANDRO', 'GARCIA ZAPATA', 'uploads/default.png', 'CALLE 14 CRA36 BIS 2-03 APTO 303', '3178193910', 'alejo.ag83@gmail.com', '0000-00-00', 1, '2022-04-07 12:01:53', 2),
(802, 'C.C.', '75104641', 'NELSON MAYOR MARIN', 'NELSON', 'MAYOR MARIN', 'uploads/default.png', 'CALLE 27 N 3W 52 ASOAGRIN', '3014546842', 'nelson.mayor.marin@gmail.com', '0000-00-00', 1, '2022-04-07 12:01:53', 2),
(803, 'C.C.', '1006461471', 'yeisson andres hernandez gonzalez', 'yeisson andres', 'hernandez gonzalez', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-04-11 09:36:15', 2),
(804, 'C.C.', '1116274920', 'cesar augusto lopez davalos', 'cesar augusto', 'lopez davalos', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-04-12 07:46:03', 2),
(805, 'C.C.', '1010149771', 'brayan camilo henao ocampo', 'brayan camilo', 'henao ocampo', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-04-12 07:47:29', 2),
(806, 'C.C.', '1192890380', 'juan camilo aguirre trejos', 'juan camilo', 'aguirre trejos', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-04-13 07:42:21', 2),
(807, 'C.C.', '1006433415', 'jhon eduar toro reyes', 'jhon eduar', 'toro reyes', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-04-19 16:02:32', 2),
(808, 'C.C.', '1006466050', 'jose andres florez ibagon', 'jose andres', 'florez ibagon', 'uploads/default.png', '', '', '', '0000-00-00', 3, '2022-04-19 16:02:58', 2),
(910, 'C.C.', '1116240801', 'CRISTHIAN BURBANO SANCHEZ', 'CRISTHIAN', 'BURBANO SANCHEZ', '', '', '', '', '0000-00-00', 3, '2022-04-28 08:49:02', 2),
(911, 'C.C.', '14801715', 'JHON ALEXANDER ROMERO GALLON', 'JHON ALEXANDER', 'ROMERO GALLON', '', '', '', '', '0000-00-00', 3, '2022-04-28 08:49:33', 2),
(912, 'C.C.', '1006493846', 'JEISON VALENZUELA OSORIO', 'JEISON', 'VALENZUELA OSORIO', '', '', '', '', '0000-00-00', 3, '2022-04-28 08:50:26', 2),
(913, 'C.C.', '1116282295', 'JOSE LUIS LUNA RAMIREZ', 'JOSE LUIS', 'LUNA RAMIREZ', '', '', '', '', '0000-00-00', 3, '2022-04-28 08:50:55', 2),
(914, 'C.C.', '1006427143', 'LUIS ALFREDO CERQUERA MARTINEZ', 'LUIS ALFREDO', 'CERQUERA MARTINEZ', '', '', '', '', '0000-00-00', 3, '2022-04-28 08:51:22', 2),
(915, 'C.C.', '1006229686', 'ADOLFO ARAMBURO CASTRO', 'ADOLFO', 'ARAMBURO CASTRO', '', '', '', '', '0000-00-00', 3, '2022-04-29 14:19:11', 2),
(916, 'C.C.', '1002731372', 'JHONATAN MAURICIO BEDOYA GALLEGO', 'JHONATAN MAURICIO', 'BEDOYA GALLEGO', '', '', '', '', '0000-00-00', 3, '2022-04-29 14:19:46', 2),
(917, 'C.C.', '1006425534', 'JHAN KEVIN ALZATE GUTIERREZ', 'JHAN KEVIN', 'ALZATE GUTIERREZ', '', 'CALLE 26B1 N 11-35 BOLIVAR', '3173220096', 'empeladosrosal@gamil.com', '0000-00-00', 6, '2022-05-06 09:07:54', 2),
(918, 'C.C.', '94152475', 'LIZARDO  GUERRA ESCOBAR', 'LIZARDO ', 'GUERRA ESCOBAR', '', '', '', '', '0000-00-00', 3, '2022-05-11 09:47:08', 2),
(919, 'C.C.', '31793831', 'ZULY YASMIN RODRIGUEZ GAVIRIA', 'ZULY YASMIN', 'RODRIGUEZ GAVIRIA', '', '', '', '', '0000-00-00', 3, '2022-05-12 14:57:54', 2);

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
  MODIFY `user_data_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=920;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
