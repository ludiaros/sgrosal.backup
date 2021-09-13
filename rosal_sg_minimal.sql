-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-09-2021 a las 05:52:37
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
(1, 'ALVA MACIAS VIVERO FLORIDA', '', '', 2, '', '94', 2),
(2, 'BOSQUE TROPICAL', '', '', 2, '', '72', 2),
(3, 'JARDINEROS', '', '', 2, '', '53', 2),
(4, 'VIVERO PIENDAMO', '', '', 2, 'SANTANDER', '14', 2),
(5, 'TIERRA NEGRA/ LLANO GRANDE', '', '', 4, 'ORIENTE ANTIOQUEÑO', '75', 2),
(6, 'VIVERO PIAMONTE', '', '', 4, 'SANJERONIMO', '85', 2),
(7, 'GONZALEZ VALDERRAMA DORA CECILIA Y/O VIVERO CENTRO', '', '', 0, '', '0', 2),
(1431282, 'PEÑA VITONCO JESUS HERNAN', '', '', 2, 'POPAYAN', '4', 2),
(2446356, 'COVEÑAS', '', '', 2, '', '127', 2),
(2977229, 'CARDENAS SANCHEZ JUAN DE JESUS Y/O VIVERO LA ROSA DE JUAN Y', '', '', 3, '', '3', 2),
(3266349, 'CALDERON LOPEZ FELIX GONZALO', '', '', 2, 'POPAYAN', '13', 2),
(3374897, 'LOPEZ ZULUAGA ANTONIO MARTIN DE JESUS Y/O VIVERO LOPEZ ZULUA', '', '', 4, 'MEDELLIN', '46', 2),
(3483326, 'GARCIA LOPEZ JUAN CARLOS Y/O VIVERO VILLA MARIANA', '', '', 3, '', '35', 2),
(3514331, 'USUGA GOEZ CARLOS EMILIO Y/O VIVERO ENTRE VERDES', '', '', 4, 'MEDELLIN', '56', 2),
(4059508, 'LAGOS MOJICA EBERARDO', '', '', 2, '', '28', 2),
(4223324, 'RODRIGUEZ RONCANCIO ARMANDO', '', '', 2, 'POPAYAN', '6', 2),
(4298066, 'CAMACHO CASTAÑEDA ROSEMBERG', '', '', 3, '', '53', 2),
(4391715, 'DUQUE GIRALDO RUBEN DARIO', '', '', 2, '', '26', 2),
(4416164, 'GARCIA RESTREPO ALEXANDER', '', '', 3, '', '50', 2),
(4538806, 'TAPASCO VALENCIA YAMID ANTONIO Y/O VIVERO PLANTAS Y PRADOS Y', '', '', 3, '', '15', 2),
(4652414, 'TRUJILLO GOMEZ SALUSTINO', '', '', 2, '', '116', 2),
(5255803, 'PASPUR MICANQUER LUIS ALFREDO', '', '', 2, '', '95', 2),
(6191838, 'NARANJO OROZCO HORACIO', '', '', 2, '', '130', 2),
(6219770, 'CRUZ HOLGUIN ANGEL', '', '', 2, '', '96', 2),
(6227139, 'GONZALEZ ARIAS WILLIAM ALBERTO', '', '', 2, '', '22', 2),
(6319506, 'CUELLAR OROZCO CARLOS ENRIQUE', '', '', 2, '', '119', 2),
(6320160, 'PEÑA JIMENEZ JAIRO ANDRES', '', '', 2, '', '30', 2),
(6320830, 'LOPEZ SAUL', '', '', 2, '', '117', 2),
(6423686, 'MOLINA MUÑOZ MIGUEL ANGEL', '', '', 2, '', '57', 2),
(6445671, 'RESTREPO VILLALOBOS ELKIN ROBERTO', '', '', 2, '', '102', 2),
(6449682, 'SAAVEDRA BONILLA  HECTOR', '', '', 2, '', '113', 2),
(7563529, 'PALACIO ARISMENDY LUIS FERNANDO', '', '', 3, '', '52', 2),
(9735100, 'BUSTOS PRIETO MAURICIO FERNANDO Y/O JARDINES DEL PORTICO', '', '', 3, '', '38', 2),
(9764884, 'MEJIA ARLEY Y/O VIVERO MARACAY', '', '', 3, '', '86', 2),
(10023042, 'CARDONA CALDERON FRANK EDWARD Y/O VIVERO SAN SEBASTIAN', '', '', 3, '', '66', 2),
(10061811, 'PAMPLONA TANGARIFE CARLOS DARIO', '', '', 3, '', '76', 2),
(10197362, 'CORREA DAVILA JULIO CESAR Y/O VIVERO PLANTAS DEL TROPICO', '', '', 3, '', '82', 2),
(10211555, 'JARAMILLO HENAO RODRIGO Y/O VIVERO LOS CEREZOS', '', '', 3, '', '26', 2),
(10284779, 'NARANJO CUERVO ALEJANDRO Y/O VIVERO PAVAS', '', '', 3, '', '61', 2),
(10489442, 'CASSO ACALO GRATINIANO', '', '', 2, '', '69', 2),
(10494529, 'QUILINDO QUILINDO IGNACIO', '', '', 2, '', '42', 2),
(10497558, 'MESTIZO HILAMO GONZALO ALFONSO', '', '', 2, '', '73', 2),
(11383684, 'ORTIZ LOPEZ GERMAN NEMECIO', '', '', 2, '', '49', 2),
(11386227, 'RAMIREZ TORRES EDGAR FERNANDO Y/O PROPLAS- PRODUCTOS PLASTIC', '', '', 3, '', '16', 2),
(12971132, 'GONZALEZ DIOCLECIANO', '', '', 2, '', '47', 2),
(14195019, 'ROMERO ELI Y/O VIVERO AMBALA', '', '', 3, '', '21', 2),
(14239001, 'BELTRAN CUESTA RUBEN DARIO', '', '', 3, '', '6', 2),
(14245047, 'GOMEZ MONTES TITO Y/O VIVERO JARDIN PLANTAS LINDAS', '', '', 4, 'MEDELLIN', '24', 2),
(14881466, 'FAJARDO RITO ANTONIO', '', '', 2, '', '126', 2),
(14889136, 'ESCOBAR PARRA OSCAR', '', '', 2, '', '132', 2),
(14889353, 'PUENTES VELASQUEZ JOSE WALTER', '', '', 3, '', '17', 2),
(15251255, 'GUTIERREZ URIBE LUIS FERNANDO Y/O VIVERO LA VITRINA', '', '', 4, 'SANJERONIMO', '87', 2),
(15347685, 'ZULUAGA MONTOYA MARTIN IVAN Y/O PLANTAR VIVERO', '', '', 4, 'MEDELLIN', '51', 2),
(15436452, 'CASTRO BETANCUR MAURICIO Y/O VIVERO ANDALUCIA', '', '', 4, 'ORIENTE ANTIOQUEÑO', '82', 2),
(15437847, 'PELAEZ ECHEVERRI PABLO EMILIO Y/O VIVERO EL PARAISO DE LAS F', '', '', 4, 'ORIENTE ANTIOQUEÑO', '65.1', 2),
(15438392, 'HENAO ARROYAVE GABRIEL ALBERTO Y/O VIVERO LOS PINOS-RIONEGRO', '', '', 4, 'ORIENTE ANTIOQUEÑO', '73', 2),
(15903444, 'ROLDAN OSORIO JHON JAIRO', '', '', 3, '', '31', 2),
(16051189, 'MEJIA ROGRIGUEZ JOSE IGNACIO', '', '', 4, 'MEDELLIN', '21', 2),
(16271599, 'TABARES RIOS DURBEY DE JESUS', '', '', 2, '', '109', 2),
(16276727, 'MONTOYA JARAMILLO DELMAR', '', '', 2, '', '104', 2),
(16279687, 'ARISTIZABAL LEON JAIRO ANTONIO', '', '', 2, '', '110', 2),
(16283753, 'GARCIA BERNAL NOE', '', '', 2, '', '106', 2),
(16549716, 'ATEHORTUA GARCIA CARLOS ALBERTO Y/O ARTE Y BONSAI', '', '', 3, '', '78', 2),
(16702945, 'VIVERO CHIBCHA S.A.S JAMUND', '', '', 2, '', '46', 2),
(16776810, 'NARVAEZ PARUMA ALDEMAR', '', '', 2, '', '40', 2),
(16801129, 'ROJAS ROJAS CARLOS EDUARDO', '', '', 3, '', '56', 2),
(16802769, 'LOZANO LUIS ALBEIRO Y/O VIVERO EL GIRASOL', '', '', 3, '', '57', 2),
(16826884, 'TAMAYO CAICEDO MARTIN', '', '', 2, '', '32', 2),
(16830002, 'RIASCOS JAIRO', '', '', 2, '', '131', 2),
(16839485, 'BRAVO PEDRO ANTONIO', '', '', 2, 'POPAYAN', '9', 2),
(18419069, 'GARCIA LOPEZ FABIO ANDRES Y/O VIVERO CARACOLI', '', '', 3, '', '55', 2),
(19113677, 'AVELLA PAIPILLA ALFREDO Y/O VIVERO METRONORTE', '', '', 4, 'MEDELLIN', '4', 2),
(19392140, 'CALLE ANGEL ALVARO DE JESUS', '', '', 2, '', '52', 2),
(21265842, 'SEPULVEDA DE CASTAÑEDA NORA INES Y/O VIVERO NORVEL', '', '', 4, 'MEDELLIN', '11', 2),
(24585436, 'DIMATE ARANZAZU DIANA MILENA', '', '', 3, '', '48', 2),
(24621676, 'ECHEVERRI RESTREPO GLORIA EMILIA', '', '', 3, '', '60', 2),
(25155573, 'VALLE OSPINO MARIA ESTHER', '', '', 3, '', '68', 2),
(25173710, 'HENAO CARMONA MARTHA NANCY Y/O VIVERO VIDA Y COLOR', '', '', 3, '', '69', 2),
(25365294, 'IMBACHI MELENJE MYRIAM', '', '', 2, 'SANTANDER', '20', 2),
(25653261, 'SALAZAR CLELIA', '', '', 2, 'SANTANDER', '19', 2),
(25653963, 'RAMIREZ ELISA', '', '', 2, '', '25', 2),
(25705451, 'MARTINEZ DE PERAFAN MARIA REBECA', '', '', 2, 'POPAYAN', '2', 2),
(28333485, 'CASTRO VALDERRAMA LIGIA Y/O VIVERO  EL PARAISO', '', '', 3, '', '19', 2),
(28662467, 'MORALES DE FORERO LUZ AURORA Y/O VIVERO EL GUAYACAN', '', '', 3, '', '5', 2),
(29381475, 'CRUZ DE CARDONA BALVANEDA Y/O VIVERO LA ESPERANZA', '', '', 3, '', '87', 2),
(29489011, 'BOTERO SABOGAL MARIA CRISTINA', '', '', 2, '', '114', 2),
(29541310, 'HERNANDEZ SANCLEMENTE LILIANA MARINA', '', '', 2, '', '120', 2),
(29670559, 'VIVERO DON OTTO', '', '', 2, '', '118', 2),
(29915904, 'BEDOYA PELAEZ ADELA MARIA Y/O VIVERO DON MATIAS', '', '', 3, '', '64', 2),
(29973609, 'BENAVIDES GOMEZ MARY', '', '', 2, '', '121', 2),
(30311988, 'URIBE ECHEVERRY ANGELA MARIA', '', '', 3, '', '25', 2),
(31137369, 'VANEGAS HERNANDEZ MARIA DABEYVA', '', '', 2, '', '84', 2),
(31175366, 'CHAVERRA FRANCO LUZ NELLY', '', '', 2, '', '93', 2),
(31298342, 'BERNAL OCAMPO MARIA FERNANDA', '', '', 2, '', '54', 2),
(31411228, 'ASCENCIO GARZÓN ASTRID Y/O CENTRO ARTESANAL TAYRONA', '', '', 3, '', '91', 2),
(31417187, 'TORO MARIN ESMILDA', '', '', 3, '', '84', 2),
(31467829, 'HERREÑO CAMELO MARIA DEL CONSUELO', '', '', 2, '', '38', 2),
(31523098, 'TRUJILLO GONZALEZ MARIA ELENA', '', '', 2, '', '34', 2),
(31529754, 'GUERRERO LUZ NIDIA', '', '', 2, '', '81', 2),
(31538551, 'BAIZ OCHOA VIVIANA', '', '', 2, '', '51', 2),
(31710671, 'LEON SALAMANCA JENNY MILENA', '', '', 2, '', '85', 2),
(31794532, 'CHAVEZ MONSALVE YULIMA', '', '', 2, 'POPAYAN', '1', 2),
(31917587, 'GOMEZ SOLARTE BLANCA DORYS', '', '', 2, '', '64', 2),
(31923117, 'VALENCIA RIASCOS ENEDIEL', '', '', 2, '', '35', 2),
(31944377, 'IMBACHI MELENGE MARIA LIBIA', '', '', 2, 'SANTANDER', '18', 2),
(31999609, 'SINISTERRA CAICEDO MARIA ANGELA', '', '', 2, '', '112', 2),
(32242924, 'BETANCUR PELAEZ CLARA JULIANA', '', '', 4, 'MEDELLIN', '47', 2),
(33815801, 'QUINTERO LUZ DANELLY', '', '', 3, '', '49', 2),
(34331676, 'VELASCO ORTIZ GLORIA STELA', '', '', 2, 'POPAYAN', '8', 2),
(34513539, 'HELENA ARANGO', '', '', 2, '', '24', 2),
(34543251, 'PAZ HERRERA ANA CELINA  VIVERO CERQUITA', '', '', 2, 'POPAYAN', '5', 2),
(34546026, 'GONZALES MUÑOZ RITA LEONOR', '', '', 2, 'POPAYAN', '7', 2),
(34552651, 'LEON OJEDA LILIANA DEL SOCORRO', '', '', 2, 'POPAYAN', '12', 2),
(34612081, 'ARMERO CALAMBAS LUZ MERY', '', '', 2, '', '23', 2),
(34672926, 'CRUZ NOSCUE LUZ NIDYA', '', '', 2, '', '48', 2),
(35261460, 'BAUTISTA GINA PAOLA', '', '', 3, '', '1', 2),
(36303937, 'PEÑA VARGAS SANDRA PATRICIA', '', '', 2, 'POPAYAN', '10', 2),
(36542323, 'CORREA GREGORY BERTA LUCIA Y/O VIVERO CAMPIÑA PONTEVEDRA', '', '', 4, 'MEDELLIN', '48', 2),
(37123032, 'PANTOJA BUSTOS GLADIS CRISTINA', '', '', 2, '', '92', 2),
(38218657, 'GUERRERO TORRES GLORIA INES', '', '', 2, '', '45', 2),
(38219204, 'PIRAZAN GLADYS Y/O VIVERO AVENIDA AMBALA', '', '', 3, '', '22', 2),
(38222997, 'OCHOA MESA MARY Y/O ECOVIVERO LA AMERICA', '', '', 4, 'MEDELLIN', '13', 2),
(38872558, 'DUQUE ARBELAEZ MARIA NELSY Y/O VIVERO MIRADOR DEL BOSQUE', '', '', 3, '', '43', 2),
(38953587, 'AVILES DIAZ ALBA TULIA', '', '', 2, '', '62', 2),
(38970370, 'QUINTERO GONZALEZ LIBIA', '', '', 2, '', '55', 2),
(39180659, 'ARENAS OROZCO MARIA ROSALBA Y/O VIVERO SOL Y SOMBRA', '', '', 4, 'ORIENTE ANTIOQUEÑO', '77', 2),
(39326016, 'GONZALEZ ARBOLEDA MARIA SUSANA Y/O VIVERO FUTURO VERDE 1', '', '', 4, 'SANJERONIMO', '90', 2),
(39422787, 'ALVAREZ PEREZ CARMEN LEDY', '', '', 4, 'MEDELLIN', '49', 2),
(39434347, 'VALDERRAMA CORREA MARIA ROSARIO Y/O JARDINES Y BODA', '', '', 4, 'MEDELLIN', '62', 2),
(39624116, 'HINCAPIE CORREA PAULA VIVIANA Y/O VIVERO LA RAMADA', '', '', 3, '', '58', 2),
(39624230, 'BALLESTEROS VANEGAS RUTH', '', '', 2, '', '128', 2),
(40270515, 'PRIETO HERMINDA Y/O MOYOS Y MATEROS', '', '', 3, '', '42', 2),
(40375972, 'ROSERO GONZALEZ JULIA EDITH', '', '', 2, 'POPAYAN', '11', 2),
(41662349, 'MONROY CUBILLOS MARIA DEL PILAR', '', '', 3, '', '4', 2),
(41799671, 'VIDAL PARDO PATRICIA ESPERANZA', '', '', 3, '', '10', 2),
(41928442, 'GOMEZ PALACIO MARIA FERNANDA Y/O NATURALMENTE VERDE JARDINES', '', '', 3, '', '44', 2),
(41931070, 'GONZALEZ VALDERRAMA DORA CECILIA Y/O VIVERO CENTRO', '', '', 3, '', '51', 2),
(41954120, 'BAUTISTA MEJIA NATALIA Y/O VIVERO ESMERALDA', '', '', 3, '', '54', 2),
(42015032, 'LONDOÑO GIRALDO SOLANGEL', '', '', 3, '', '67', 2),
(42030488, 'HENAO MAYA DIANA MILENA Y/O VIVERO JORDAN', '', '', 3, '', '77', 2),
(42099379, 'RIOS CARDONA DIANA JANEDT', '', '', 2, '', '87', 2),
(42120816, 'QUINTERO ALZATE CLAUDIA PATRICIA', '', '', 3, '', '34', 2),
(42121790, 'MARIN SERNA FANNY Y/O VIVERO LAS DALIAS', '', '', 3, '', '70', 2),
(42135563, 'HINCAPIE CORREA ANA MARIA Y/O VIVERO OASIS', '', '', 3, '', '65', 2),
(42138497, 'OSPINA DIAZ LUZ ALEJANDRA', '', '', 3, '', '37', 2),
(42800390, 'SANCHEZ VELASQUEZ SANDRA CATALINA', '', '', 4, 'MEDELLIN', '59', 2),
(42976175, 'RAMIREZ DUQUE MARTHA SOCORRO Y/O LAS TINAJAS PLANTAS', '', '', 3, '', '88', 2),
(43264176, 'BENITEZ MONTOYA SANDRA MILENA', '', '', 4, 'MEDELLIN', '6', 2),
(43476155, 'BURITICA GARCIA PIEDAD EUFARIS', '', '', 4, 'ORIENTE ANTIOQUEÑO', '84', 2),
(43625892, 'MARTINEZ GALINDO MARIBEL', '', '', 2, '', '124', 2),
(43984184, 'POSADA BOTERO LAURA Y/O JABALINAS', '', '', 4, 'MEDELLIN', '64', 2),
(51588615, 'STHER JULIA', '', '', 2, '', '122', 2),
(53930300, 'CASALLAS ARIAS YENY BIBIANA Y/O EL VIVERISTA.COM', '', '', 3, '', '13', 2),
(59861362, 'MUÑOZ ZAMBRANO ANDREA CASILDA', '', '', 2, '', '101', 2),
(60362485, 'IDARRAGA MARIN CLAUDIA ANDREA', '', '', 2, '', '27', 2),
(65731313, 'HERRERA MARTHA CECILIA', '', '', 2, '', '123', 2),
(65756420, 'GOZALEZ RAMIREZ SANDRA PATRICIA', '', '', 2, '', '98', 2),
(66683993, 'SERNA CASTRO DIANA MARCELA Y/O VIVERO BOSQUES DEL JARDIN', '', '', 3, '', '92', 2),
(66814466, 'IMBACHI OBANDO DORYS', '', '', 2, '', '66', 2),
(66834283, 'MUÑOZ ORTEGA LIZ BETTY', '', '', 2, '', '77', 2),
(66839784, 'TORRES SATIVA LAURA STELLA', '', '', 2, '', '70', 2),
(66956165, 'HERNANDEZ ZAPATA MARITZA MARIA (MIRANDA CAUCA )', '', '', 2, '', '91', 2),
(66977731, 'LOPEZ VALENCIA JENNY ANDREA', '', '', 4, 'MEDELLIN', '65', 2),
(70047876, 'AGUDELO PIEDRAHITA ALBERTO ELIAS Y/O VIVERO TIENDA VERDE', '', '', 4, 'MEDELLIN', '12', 2),
(70053729, 'CIRO RODRIGUEZ ABRAHAN', '', '', 4, 'ORIENTE ANTIOQUEÑO', '78', 2),
(70065034, 'AGUDELO ESCOBAR ANTONIO Y/O VIVERO PALMAR', '', '', 4, 'MEDELLIN', '27', 2),
(70509282, 'OSPINA DUQUE ANDRES', '', '', 4, 'MEDELLIN', '52', 2),
(70564319, 'ALZATE GARCIA JOHN JAIRO Y/O SU ECO', '', '', 4, 'MEDELLIN', '8', 2),
(71112372, 'GONZALEZ PALACIO URIEL DARIO Y/O VIVERO ANDALUCIA N.1', '', '', 4, 'ORIENTE ANTIOQUEÑO', '68', 2),
(71391710, 'CASTAÑO CASTAÑO LUIS CARLOS', '', '', 4, 'MEDELLIN', '61', 2),
(71516586, 'MARULANDA HORACIO Y/O TIENDA MI JARDIN', '', '', 4, 'MEDELLIN', '19', 2),
(71585347, 'POSADA ESCALANTE JUAN CAMILO', '', '', 4, 'SANJERONIMO', '86', 2),
(71621243, 'PACHECO RESTREPO JESUS IDULFO', '', '', 4, 'SANJERONIMO', '89', 2),
(71664437, 'PANIAGUA ARAQUE NELSON Y/O VIVERO ZERENGUETI', '', '', 4, 'MEDELLIN', '18', 2),
(71680328, 'RAMIREZ BOTERO ALVARO', '', '', 4, 'MEDELLIN', '32', 2),
(71687360, 'ARROYAVE GIRALDO ALFONSO LEON', '', '', 4, 'MEDELLIN', '29', 2),
(71714041, 'GONZALEZ CATAÑO JUAN FERNANDO Y/O VIVERO GRAMAS Y JARDINES', '', '', 4, 'MEDELLIN', '60', 2),
(71772421, 'FLOREZ LOPEZ RODRIGO ALEXANDER Y/O VARIEDADES VILLA VERDE', '', '', 3, '', '73', 2),
(71786622, 'ESCOBAR GUTIERREZ FEDERICO', '', '', 4, 'ORIENTE ANTIOQUEÑO', '70', 2),
(71992982, 'DIOSA RIOS CARLOS ALBERTO', '', '', 3, '', '30', 2),
(79182151, 'AMAYA AMAYA EDGAR ORLANDO', '', '', 2, '', '29', 2),
(80499674, 'PORRAS CARDENAS JUAN CARLOS', '', '', 3, '', '8', 2),
(82389778, 'BARRERA VASQUEZ NELSON Y/O VIVERO JARDINES LA UVITA', '', '', 3, '', '7', 2),
(82390233, 'SANABRIA BUITRAGO ALEXANDER Y/O PLANTAS DEL SUMAPAZ', '', '', 3, '', '9', 2),
(89003827, 'BURBANO CISNEROS HUGO ARMANDO Y/O VIVERO PALMAS DEL QUINDIO', '', '', 3, '', '45', 2),
(92544197, 'RIVERA ARBELAEZ DARWIN DYSON Y/O VIVEROS MEDELLIN', '', '', 4, 'MEDELLIN', '23', 2),
(93288910, 'SOTO GONZALEZ DANILO', '', '', 2, '', '105', 2),
(93363076, 'GONZALEZ ROBLEDO GONZALO Y/O IBAGUE', '', '', 3, '', '23', 2),
(93365753, 'VIÑA GASTAKA GABRIEL FERNANDO', '', '', 2, '', '36', 2),
(94145241, 'GONZALEZ MONTOYA JUAN PABLO', '', '', 3, '', '90', 2),
(94296983, 'IMBACHI OBANDO HUMBERTO', '', '', 2, '', '83', 2),
(94312427, 'BARCENAS CASTAÑEDA HECTOR', '', '', 2, '', '108', 2),
(94375997, 'VELASCO BUITRAGO FREDDY NORBERTO', '', '', 2, '', '65', 2),
(94379591, 'GIRALDO ACEVEO HERLIN', '', '', 2, '', '68', 2),
(94383501, 'LOPEZ GARCIA JESUS AURELIO C', '', '', 2, '', '56', 2),
(94454054, 'IMBACHI OBANDO JOHN JAIRO', '', '', 2, '', '71', 2),
(94527491, 'MOLINA CORDOBA SANDRO RAFAEL VIVERO EL CHINO', '', '', 2, '', '44', 2),
(94531729, 'ORTIZ MARTINEZ JOSE DIEGO', '', '', 2, '', '67', 2),
(98546488, 'MUNERA ECHAVARRIA JAIME ALBERTO', '', '', 4, 'MEDELLIN', '43', 2),
(98570150, 'HURTADO BEDOYA NELSON ALBERTO Y/O LA TINAJA VIVERO Y ARTESAN', '', '', 4, 'MEDELLIN', '45', 2),
(98708653, 'MADRIGAL ZAPATA VICTOR HUGO', '', '', 4, 'MEDELLIN', '41', 2),
(800234951, 'DECORPLANTAS SAS', '', '', 2, '', '88', 2),
(805025926, 'DECORPLANTAS FORESTAL SAS', '', '', 2, '', '89', 2),
(805028925, 'LA TINAJA', '', '', 2, '', '115', 2),
(811031867, 'GRUPO MARUPLAS S.A.S.', '', '', 4, 'MEDELLIN', '25', 2),
(830103056, 'FUNDACION PARA EL DESARROLLO DE LA SILVICULTURA LA AGROFORESTERIA', '', '', 2, '', '60', 2),
(830504411, 'BIOAMBIENTE INGENIERIA S.A.S.', '', '', 4, 'ORIENTE ANTIOQUEÑO', '79', 2),
(830514058, 'BIOSERI S.A.S.', '', '', 3, '', '80', 2),
(860507669, 'JARDINEROS LIMITADA', '', '', 3, '', '18', 2),
(890316640, 'FERCON  S.A.', '', '', 2, '', '86', 2),
(890318247, 'FUNDACION ZOOLOGICA DE CALI', '', '', 2, '', '82', 2),
(890924309, 'FOLLAJES S.A.S', '', '', 4, 'MEDELLIN', '39', 2),
(891300900, 'VIVERO MARINELA S.A.S', '', '', 2, '', '103', 2),
(900036188, 'PLANTAS DEL TAMBO S.A.S.', '', '', 4, 'ORIENTE ANTIOQUEÑO', '72', 2),
(900227045, 'RENOVEMOS ESPACIOS LTDA', '', '', 4, 'ORIENTE ANTIOQUEÑO', '74', 2),
(900263317, 'BIOINVERSIONES S.A.S.', '', '', 4, 'MEDELLIN', '31', 2),
(900305698, 'VIVERO TIERRA NEGRA SAS', '', '', 4, 'MEDELLIN', '37', 2),
(900331813, 'BOSQUE URBANO S.A.S', '', '', 4, 'MEDELLIN', '35', 2),
(900339859, 'INVERSIONES LA PEÑA S.A.S', '', '', 4, 'ORIENTE ANTIOQUEÑO', '80', 2),
(900353391, 'GEOFORMAS SAS', '', '', 4, 'MEDELLIN', '14', 2),
(900366195, 'ACCION FLORA SAS', '', '', 4, 'MEDELLIN', '5', 2),
(900367275, 'ARTESANIAS Y VIVERO SANJOAQUIN S.A.S', '', '', 2, '', '61', 2),
(900410016, 'SERVICIOS EMPRESARIALES DEL TOLIMA S.A.S.', '', '', 3, '', '20', 2),
(900416666, 'SIETE COLINAS S.A.S', '', '', 3, '', '62', 2),
(900418450, 'JARDINES DE LA JUNGLA S.A.S', '', '', 4, 'SANJERONIMO', '92', 2),
(900491405, 'VIVERO EL BUEN SEMBRADOR S.A.S', '', '', 4, 'ORIENTE ANTIOQUEÑO', '71', 2),
(900492212, 'JARDINES RUBEIRO SAS', '', '', 2, '', '50', 2),
(900545346, 'REVERDECER  S.A.S', '', '', 4, 'MEDELLIN', '57', 2),
(900597484, 'LOTOS SAS', '', '', 2, '', '43', 2),
(900599105, 'CAPIRO VIVERO S.A.S', '', '', 4, 'ORIENTE ANTIOQUEÑO', '69', 2),
(900650605, 'JARDINEROS Y ZONAS VERDES S.A.S.', '', '', 4, 'MEDELLIN', '3', 2),
(900684385, 'VIVERO HAWAI S.A.S', '', '', 2, '', '97', 2),
(900695271, 'HIDROSFERA OCCIDENTE S.A.S', '', '', 3, '', '85', 2),
(900708140, 'NATURAL&ARTE S.A.S', '', '', 4, 'MEDELLIN', '22', 2),
(900713950, 'VIVERO FLORECER S.A.S', '', '', 4, 'MEDELLIN', '16', 2),
(900750219, 'GARDEN FACTORY SAS.', '', '', 4, 'MEDELLIN', '55', 2),
(900818286, 'FUNDACION ACCION COLECTIVA COLOMBIA', '', '', 2, '', '111', 2),
(900819913, 'TODORAQUIRA RS S.A.S', '', '', 4, 'MEDELLIN', '34', 2),
(900825902, 'VIVERO CHIBCHA S.A.S', '', '', 2, '', '63', 2),
(900869371, 'JARDINES Y MAS JARDINES S.A.S', '', '', 4, 'MEDELLIN', '53', 2),
(900902046, 'VIVERO JUAN BONSAI S.A.S.', '', '', 4, 'MEDELLIN', '40', 2),
(900913661, 'GERMINATO SAS', '', '', 3, '', '28', 2),
(900955334, 'VIVERO EL JUBILAR SAS', '', '', 3, '', '59', 2),
(900977280, 'JG GOMEZ SAS', '', '', 2, '', '39', 2),
(901001224, 'SANTIAGO URRETA CALLE ARQUITECTURA Y PAISAJISMO S.A.S', '', '', 4, 'MEDELLIN', '36', 2),
(901020466, 'EFECTO VERDE GREEN WALL SAS', '', '', 4, 'MEDELLIN', '9', 2),
(901136502, 'ASOALMACENES S.A.S.', '', '', 4, 'MEDELLIN', '30', 2),
(901143286, 'VIVERO Y SUMINISTROS LA PRIMAVERA S.A.S', '', '', 3, '', '29', 2),
(901144338, 'JARDINES Y PAISAJISMO VIVERO CATALUÑA S.A.S', '', '', 4, 'ORIENTE ANTIOQUEÑO', '81', 2),
(901145822, 'CAMINITO VERDE', '', '', 4, 'MEDELLIN', '58', 2),
(901202822, 'NATURAL GARDENS S.A.S', '', '', 2, '', '129', 2),
(901219853, 'ECO VIVERO MUNDO NATURAL Y ASOCIADOS S.A.S', '', '', 2, '', '37', 2),
(901265793, 'CORPORACION EKOCICLO', '', '', 4, 'ORIENTE ANTIOQUEÑO', '67', 2),
(901266048, 'INVERSIONES YARCE URIBE S.A.S', '', '', 4, 'MEDELLIN', '38', 2),
(901267656, 'SERVIJARDINES DI S.A.S', '', '', 2, '', '80', 2),
(901302988, 'DYPA SAS', '', '', 4, 'MEDELLIN', '28', 2),
(901306329, 'CORALES GROUP S.A.S', '', '', 3, '', '24', 2),
(901309409, 'VIVERO RAICES S.A.S', '', '', 3, '', '72', 2),
(901310304, 'INVERSIONES GERMINATO S.A.S', '', '', 3, '', '27', 2),
(901334189, 'ENVERDESIENDO SAS', '', '', 4, 'MEDELLIN', '1', 2),
(901352762, 'AGRICOLA EL ROSAL SAS', '', '', 3, '', '81', 2),
(901388063, 'CICLO URBANO SAS', '', '', 4, 'ORIENTE ANTIOQUEÑO', '83', 2),
(901391398, 'LA PLANTULA SAS', '', '', 2, '', '78', 2),
(901396509, 'VIVERO LA PALMA S.A.S.', '', '', 4, 'MEDELLIN', '20', 2),
(901413694, 'NATUREZA JARDINES CON ALMA S.A.S.', '', '', 4, 'MEDELLIN', '42', 2),
(901421572, 'ECOPLANET INVERSIONES S.A.S.', '', '', 4, 'ORIENTE ANTIOQUEÑO', '76', 2),
(1004870376, 'BELTRAN BERMUDEZ NATALIA VANESSA', '', '', 3, '', '36', 2),
(1007146459, 'QUILINDO VELASCO ANGY VANESA', '', '', 2, '', '41', 2),
(1017168658, 'RUA TORO DIANA CAROLINA', '', '', 4, 'MEDELLIN', '33', 2),
(1022095778, 'HIGUITA LOPEZ CATHERIN VANESSA Y/O JARDINES ARTEMISA', '', '', 4, 'SANJERONIMO', '88', 2),
(1023748351, 'JARAMILLO CRUZ LEONEL ANTONIO', '', '', 4, 'MEDELLIN', '44', 2),
(1026135014, 'BOTERO SOTO LUIS ESTEBAN', '', '', 4, 'MEDELLIN', '63', 2),
(1036928248, 'SOTO LOPEZ JHORMAN ESTIBEN', '', '', 4, 'ORIENTE ANTIOQUEÑO', '66', 2),
(1037612667, 'URIBE CASTAÑO ALEJANDRA Y/O VIVERO PRIMAVERA VERDE', '', '', 4, 'MEDELLIN', '50', 2),
(1037647606, 'BENITEZ HERNANDEZ DANIELA', '', '', 4, 'MEDELLIN', '7', 2),
(1040738599, 'AGUDELO GIRALDO FELIPE', '', '', 4, 'MEDELLIN', '26', 2),
(1061777141, 'MUÑOZ ORDOÑEZ BRYAN STEVEN', '', '', 2, 'POPAYAN', '3', 2),
(1069729499, 'MUÑOZ GONZALEZ MARIO ANDRES Y/O PLANTACIONES CIUDAD JARDIN', '', '', 3, '', '14', 2),
(1072494384, 'CASTILLO ROJAS FREDY EDUARDO Y/O VIVERO MONACO', '', '', 3, '', '2', 2),
(1087551016, 'TRULLO FRANCO JHENIFER', '', '', 3, '', '63', 2),
(1087551943, 'TABORDA DIAZ DIEGO ALEJANDRO Y/O VIVERO SAN DIEGO CERRITOS', '', '', 3, '', '83', 2),
(1088351435, 'GARCIA BAIZ MARIA ELENA Y/O TIENDA MACTUS', '', '', 3, '', '75', 2),
(1088537091, 'RAIGOZA MONCADA LINA MANUELA', '', '', 3, '', '79', 2),
(1094902682, 'RODRIGUEZ DUQUE KAREN Y/O VIVERO MIRADOR DEL QUINDIO', '', '', 3, '', '47', 2),
(1096644118, 'CARDONA PEREZ MELBA Y/O VIVERO MONTENEGRO', '', '', 3, '', '32', 2),
(1097037157, 'ARIAS LUNA EDINSON', '', '', 3, '', '33', 2),
(1098306661, 'CISNEROS BURBANO DIEGO RICARDO Y/O VIVERO AROMATICAS DEL QUI', '', '', 3, '', '41', 2),
(1098311663, 'OROZCO COY BELLA NERY', '', '', 3, '', '39', 2),
(1098313899, 'ALBARRACIN FRANCO MITCHEEL', '', '', 3, '', '40', 2),
(1107095834, 'ALZATE CARDONA LEIDY VANESSA', '', '', 2, '', '59', 2),
(1107512292, 'MESTIZO HILAMO CAMILO ANDRES', '', '', 2, '', '58', 2),
(1112965870, 'CATACHUNGA MARIN MELISSA', '', '', 2, '', '99', 2),
(1113662668, 'MORA PLAZA MARLY ANDREA', '', '', 2, '', '100', 2),
(1113673182, 'REBOLLEDO RUIZ ANDRES FELIPE', '', '', 2, '', '107', 2),
(1114487053, 'AYALA ARBOLEDA IRENE', '', '', 2, '', '79', 2),
(1115088125, 'GAVIRIA MOLINA LAURA YULIETH', '', '', 2, '', '125', 2),
(1116232723, 'RUIZ DUQUE VICTOR ALFONSO', '', '', 3, '', '46', 2),
(1116233202, 'CUBILLOS MONTOYA JULIAN ANDRES Y/O VIVERO SANTA ANA', '', '', 3, '', '89', 2),
(1116248757, 'GOMEZ SILVA KAREN DAYANA', '', '', 2, '', '74', 2),
(1118286983, 'ORTEGA MUÑOZ LUZ DARI', '', '', 2, 'SANTANDER', '21', 2),
(1118290706, 'GRAJALES VARGAS SOLENID', '', '', 2, 'SANTANDER', '16', 2),
(1118569734, 'BARRERA CUTA MARIFELY', '', '', 4, 'SANJERONIMO', '91', 2),
(1128283137, 'RESTREPO LOPEZ ANDRES', '', '', 4, 'MEDELLIN', '17', 2),
(1128455343, 'BECERRA ARBOLEDA YESSICA PAOLA', '', '', 4, 'MEDELLIN', '2', 2),
(1130606250, 'MINA CORRALES ANDRES FELIPE', '', '', 2, '', '33', 2),
(1143961454, 'CAMACHO MONTERO HUGO', '', '', 2, '', '76', 2),
(1144045684, 'URIBE ALVAREZ ESTEFANIA', '', '', 2, '', '31', 2),
(1144149852, 'RUIZ RINCON CARLOS ANDRES', '', '', 2, '', '90', 2),
(1144180331, 'VELASQUEZ CORDOBA KAREN MELISSA', '', '', 2, '', '75', 2),
(1152434672, 'FIGUEROA BARROS MARIA ALEJANDRA', '', '', 4, 'MEDELLIN', '15', 2),
(43917150000, 'MATERAS DEL CAUCA', '', '', 2, 'SANTANDER', '17', 2),
(88032555548, 'CASTAÑO OCHOA ALEJANDRO', '', '', 4, 'MEDELLIN', '10', 2),
(97351000000, 'BUSTOS PRIETO MAURICIO FERNANDO Y/O JARDINES DEL PORTICO', '', '', 3, '', '74', 2),
(142390010000, 'BELTRAN CUESTA RUBEN DARIO', '', '', 3, '', '71', 2),
(148893530000, 'PUENTES VELASQUEZ JOSE WALTER Y/O VIVERO NAPOLES DOS', '', '', 3, '', '11', 2),
(319443770000, 'VIVERO MANDIBA', '', '', 2, 'SANTANDER', '15', 2),
(9013029880000, 'DYPA SAS', '', '', 4, 'MEDELLIN', '54', 2);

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
(11, 'routes', 'routes', 'Controllers/Routes.php', 'fa-route', 'Rutas', 'Rutas', '', 'devel,administrator,salesman', 'devel,administrator,salesman'),
(12, 'referrals', 'referrals', 'Controllers/Referrals.php', 'fa-cash-register', 'Remisiones', 'Remisiones', '', 'devel,salesman,administrator,dispatcher', 'devel,salesman,administrator,dispatcher'),
(13, 'extraction', 'extraction', 'Controllers/Extraction.php', 'fa-tractor', 'Extracción', 'Extracción', '', 'devel,salesman,dispatcher,administrator', 'devel,salesman,dispatcher,administrator'),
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
(28, 10, 'order', 'return $path.\'/order\';', '', '', '', 'table', '2', 'devel,salesman'),
(29, 12, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action global add', 'Importar remisiones', 'global', '', 'devel,salesman'),
(30, 13, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de despacho', 'global', '', 'devel,dispatcher'),
(31, 13, 'print', 'return $path.\'/print\';', 'fa-print', 'action card print', 'Imprimir orden de recogida', 'card', '', 'devel,dispatcher'),
(32, 13, 'stop', 'return $path.\'/stop/\'.$extraction[\'extraction_id\'];', 'fa-stopwatch', 'action table stop', 'Finalizar tarea', 'table', '17', 'devel,dispatcher'),
(33, 14, 'screens', 'return $path.\'/screens\';', 'fa-desktop', 'action global add', 'Cambiar división de pantalla', 'global', '', 'devel,dispatcher'),
(34, 14, 'load', 'return $path.\'/load/\'.$item[\'product_id\'];', '', '', '', 'table', '17', 'devel,dispatcher'),
(35, 14, 'add', 'return $path.\'/add/\'.$item[\'product_id\'];', '', '', '', 'table', '17', 'devel,dispatcher'),
(36, 11, 'add', 'return $path.\'/add\';', 'fa-plus', 'action card add', 'Crear ruta', 'card', '', 'devel,salesman');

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
-- Estructura de tabla para la tabla `routes`
--

CREATE TABLE `routes` (
  `route_id` int(11) NOT NULL,
  `route_name` varchar(25) COLLATE utf8mb4_bin NOT NULL,
  `dispatch_date` date NOT NULL,
  `creation_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `routes`
--

INSERT INTO `routes` (`route_id`, `route_name`, `dispatch_date`, `creation_date`, `created_by`, `status`) VALUES
(1, 'Test', '2021-09-12', '2021-09-12 19:45:32', 1, 2),
(2, 'Test2', '2021-09-12', '2021-09-12 19:53:14', 1, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `route_clients`
--

CREATE TABLE `route_clients` (
  `route_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `route_clients`
--

INSERT INTO `route_clients` (`route_id`, `client_id`) VALUES
(1, 3),
(1, 4),
(1, 7),
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(2, 6),
(2, 7),
(2, 15903444),
(2, 901306329),
(2, 901310304);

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
-- Estructura de tabla para la tabla `zones`
--

CREATE TABLE `zones` (
  `zone_id` int(11) NOT NULL,
  `zone_name` varchar(32) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  `salesman` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `zones`
--

INSERT INTO `zones` (`zone_id`, `zone_name`, `salesman`) VALUES
(0, '- Sin asignar -', NULL),
(1, 'Punto de venta', NULL),
(2, 'Sur', 80),
(3, 'Centro', 112),
(4, 'Norte', 53);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`);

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
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indices de la tabla `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`route_id`),
  ADD UNIQUE KEY `route_name` (`route_name`,`dispatch_date`);

--
-- Indices de la tabla `route_clients`
--
ALTER TABLE `route_clients`
  ADD PRIMARY KEY (`route_id`,`client_id`);

--
-- Indices de la tabla `status_descriptions`
--
ALTER TABLE `status_descriptions`
  ADD PRIMARY KEY (`status`);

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
  MODIFY `client_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9013029880001;

--
-- AUTO_INCREMENT de la tabla `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `module_actions`
--
ALTER TABLE `module_actions`
  MODIFY `action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `routes`
--
ALTER TABLE `routes`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `zones`
--
ALTER TABLE `zones`
  MODIFY `zone_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
