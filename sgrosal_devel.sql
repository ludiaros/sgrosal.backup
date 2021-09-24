-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-09-2021 a las 14:55:02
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
(1431282, 'PEÑA VITONCO JESUS HERNAN', '', '', 60, 'POPAYAN', '4', 2),
(2446356, 'COVEÑAS', '', '', 60, '', '127', 2),
(2977229, 'CARDENAS SANCHEZ JUAN DE JESUS Y/O VIVERO LA ROSA DE JUAN Y', '', '', 34, '', '3', 2),
(3266349, 'CALDERON LOPEZ FELIX GONZALO', '', '', 60, 'POPAYAN', '13', 2),
(3374897, 'LOPEZ ZULUAGA ANTONIO MARTIN DE JESUS Y/O VIVERO LOPEZ ZULUA', '', '', 4, 'MEDELLIN', '46', 2),
(3483326, 'GARCIA LOPEZ JUAN CARLOS Y/O VIVERO VILLA MARIANA', '', '', 34, '', '35', 2),
(3514331, 'USUGA GOEZ CARLOS EMILIO Y/O VIVERO ENTRE VERDES', '', '', 4, 'MEDELLIN', '56', 2),
(4059508, 'LAGOS MOJICA EBERARDO', '', '', 60, '', '28', 2),
(4223324, 'RODRIGUEZ RONCANCIO ARMANDO', '', '', 60, 'POPAYAN', '6', 2),
(4298066, 'CAMACHO CASTAÑEDA ROSEMBERG', '', '', 34, '', '53', 2),
(4391715, 'MATERAS DEL CAUCA', '', '', 60, 'SANTANDER', '17', 2),
(4391715, 'DUQUE GIRALDO RUBEN DARIO', '', '', 60, '', '26', 2),
(4416164, 'GARCIA RESTREPO ALEXANDER', '', '', 34, '', '50', 2),
(4538806, 'TAPASCO VALENCIA YAMID ANTONIO Y/O VIVERO PLANTAS Y PRADOS Y', '', '', 34, '', '15', 2),
(4652414, 'TRUJILLO GOMEZ SALUSTINO', '', '', 60, '', '116', 2),
(5255803, 'PASPUR MICANQUER LUIS ALFREDO', '', '', 60, '', '95', 2),
(6191838, 'NARANJO OROZCO HORACIO', '', '', 60, '', '130', 2),
(6219770, 'CRUZ HOLGUIN ANGEL', '', '', 60, '', '96', 2),
(6227139, 'GONZALEZ ARIAS WILLIAM ALBERTO', '', '', 60, '', '22', 2),
(6319506, 'CUELLAR OROZCO CARLOS ENRIQUE', '', '', 60, '', '119', 2),
(6320160, 'PEÑA JIMENEZ JAIRO ANDRES', '', '', 60, '', '30', 2),
(6320830, 'LOPEZ SAUL', '', '', 60, '', '117', 2),
(6423686, 'MOLINA MUÑOZ MIGUEL ANGEL', '', '', 60, '', '57', 2),
(6445671, 'RESTREPO VILLALOBOS ELKIN ROBERTO', '', '', 60, '', '102', 2),
(6449682, 'SAAVEDRA BONILLA  HECTOR', '', '', 60, '', '113', 2),
(7563529, 'PALACIO ARISMENDY LUIS FERNANDO', '', '', 34, '', '52', 2),
(9735100, 'BUSTOS PRIETO MAURICIO FERNANDO Y/O JARDINES DEL PORTICO', '', '', 34, '', '38', 2),
(9735100, 'BUSTOS PRIETO MAURICIO FERNANDO Y/O JARDINES DEL PORTICO', '', '', 34, '', '74', 2),
(9764884, 'MEJIA ARLEY Y/O VIVERO MARACAY', '', '', 34, '', '86', 2),
(10023042, 'CARDONA CALDERON FRANK EDWARD Y/O VIVERO SAN SEBASTIAN', '', '', 34, '', '66', 2),
(10061811, 'PAMPLONA TANGARIFE CARLOS DARIO', '', '', 34, '', '76', 2),
(10197362, 'CORREA DAVILA JULIO CESAR Y/O VIVERO PLANTAS DEL TROPICO', '', '', 34, '', '82', 2),
(10211555, 'JARAMILLO HENAO RODRIGO Y/O VIVERO LOS CEREZOS', '', '', 34, '', '26', 2),
(10284779, 'NARANJO CUERVO ALEJANDRO Y/O VIVERO PAVAS', '', '', 34, '', '61', 2),
(10489442, 'CASSO ACALO GRATINIANO', '', '', 60, '', '69', 2),
(10494529, 'QUILINDO QUILINDO IGNACIO', '', '', 60, '', '42', 2),
(10497558, 'MESTIZO HILAMO GONZALO ALFONSO', '', '', 60, '', '73', 2),
(11383684, 'ORTIZ LOPEZ GERMAN NEMECIO', '', '', 60, '', '49', 2),
(11386227, 'RAMIREZ TORRES EDGAR FERNANDO Y/O PROPLAS- PRODUCTOS PLASTIC', '', '', 34, '', '16', 2),
(12971132, 'GONZALEZ DIOCLECIANO', '', '', 60, '', '47', 2),
(14195019, 'ROMERO ELI Y/O VIVERO AMBALA', '', '', 34, '', '21', 2),
(14239001, 'BELTRAN CUESTA RUBEN DARIO', '', '', 34, '', '6', 2),
(14239001, 'BELTRAN CUESTA RUBEN DARIO', '', '', 34, '', '71', 2),
(14245047, 'GOMEZ MONTES TITO Y/O VIVERO JARDIN PLANTAS LINDAS', '', '', 4, 'MEDELLIN', '24', 2),
(14881466, 'FAJARDO RITO ANTONIO', '', '', 60, '', '126', 2),
(14889136, 'ESCOBAR PARRA OSCAR', '', '', 60, '', '132', 2),
(14889353, 'PUENTES VELASQUEZ JOSE WALTER Y/O VIVERO NAPOLES DOS', '', '', 34, '', '11', 2),
(14889353, 'PUENTES VELASQUEZ JOSE WALTER', '', '', 34, '', '17', 2),
(15251255, 'GUTIERREZ URIBE LUIS FERNANDO Y/O VIVERO LA VITRINA', '', '', 4, 'SANJERONIMO', '87', 2),
(15347685, 'ZULUAGA MONTOYA MARTIN IVAN Y/O PLANTAR VIVERO', '', '', 4, 'MEDELLIN', '51', 2),
(15436452, 'CASTRO BETANCUR MAURICIO Y/O VIVERO ANDALUCIA', '', '', 4, 'ORIENTE ANTIOQUEÑO', '82', 2),
(15437847, 'PELAEZ ECHEVERRI PABLO EMILIO Y/O VIVERO EL PARAISO DE LAS F', '', '', 4, 'ORIENTE ANTIOQUEÑO', '65.1', 2),
(15438392, 'HENAO ARROYAVE GABRIEL ALBERTO Y/O VIVERO LOS PINOS-RIONEGRO', '', '', 4, 'ORIENTE ANTIOQUEÑO', '73', 2),
(15903444, 'ROLDAN OSORIO JHON JAIRO', '', '', 34, '', '31', 2),
(16051189, 'MEJIA ROGRIGUEZ JOSE IGNACIO', '', '', 4, 'MEDELLIN', '21', 2),
(16271599, 'TABARES RIOS DURBEY DE JESUS', '', '', 60, '', '109', 2),
(16276727, 'MONTOYA JARAMILLO DELMAR', '', '', 60, '', '104', 2),
(16279687, 'ARISTIZABAL LEON JAIRO ANTONIO', '', '', 60, '', '110', 2),
(16283753, 'GARCIA BERNAL NOE', '', '', 60, '', '106', 2),
(16549716, 'ATEHORTUA GARCIA CARLOS ALBERTO Y/O ARTE Y BONSAI', '', '', 34, '', '78', 2),
(16702945, 'VIVERO CHIBCHA S.A.S JAMUND', '', '', 60, '', '46', 2),
(16776810, 'NARVAEZ PARUMA ALDEMAR', '', '', 60, '', '40', 2),
(16801129, 'ROJAS ROJAS CARLOS EDUARDO', '', '', 34, '', '56', 2),
(16802769, 'LOZANO LUIS ALBEIRO Y/O VIVERO EL GIRASOL', '', '', 34, '', '57', 2),
(16826884, 'TAMAYO CAICEDO MARTIN', '', '', 60, '', '32', 2),
(16830002, 'RIASCOS JAIRO', '', '', 60, '', '131', 2),
(16839485, 'BRAVO PEDRO ANTONIO', '', '', 60, 'POPAYAN', '9', 2),
(18419069, 'GARCIA LOPEZ FABIO ANDRES Y/O VIVERO CARACOLI', '', '', 34, '', '55', 2),
(19113677, 'AVELLA PAIPILLA ALFREDO Y/O VIVERO METRONORTE', '', '', 4, 'MEDELLIN', '4', 2),
(19392140, 'CALLE ANGEL ALVARO DE JESUS', '', '', 60, '', '52', 2),
(21265842, 'SEPULVEDA DE CASTAÑEDA NORA INES Y/O VIVERO NORVEL', '', '', 4, 'MEDELLIN', '11', 2),
(24585436, 'DIMATE ARANZAZU DIANA MILENA', '', '', 34, '', '48', 2),
(24621676, 'ECHEVERRI RESTREPO GLORIA EMILIA', '', '', 34, '', '60', 2),
(25155573, 'VALLE OSPINO MARIA ESTHER', '', '', 34, '', '68', 2),
(25173710, 'HENAO CARMONA MARTHA NANCY Y/O VIVERO VIDA Y COLOR', '', '', 34, '', '69', 2),
(25365294, 'IMBACHI MELENJE MYRIAM', '', '', 60, 'SANTANDER', '20', 2),
(25653261, 'SALAZAR CLELIA', '', '', 60, 'SANTANDER', '19', 2),
(25653963, 'RAMIREZ ELISA', '', '', 60, '', '25', 2),
(25705451, 'MARTINEZ DE PERAFAN MARIA REBECA', '', '', 60, 'POPAYAN', '2', 2),
(28333485, 'CASTRO VALDERRAMA LIGIA Y/O VIVERO  EL PARAISO', '', '', 34, '', '19', 2),
(28662467, 'MORALES DE FORERO LUZ AURORA Y/O VIVERO EL GUAYACAN', '', '', 34, '', '5', 2),
(29381475, 'CRUZ DE CARDONA BALVANEDA Y/O VIVERO LA ESPERANZA', '', '', 34, '', '87', 2),
(29489011, 'BOTERO SABOGAL MARIA CRISTINA', '', '', 60, '', '114', 2),
(29541310, 'HERNANDEZ SANCLEMENTE LILIANA MARINA', '', '', 60, '', '120', 2),
(29670559, 'VIVERO DON OTTO', '', '', 60, '', '118', 2),
(29915904, 'BEDOYA PELAEZ ADELA MARIA Y/O VIVERO DON MATIAS', '', '', 34, '', '64', 2),
(29973609, 'BENAVIDES GOMEZ MARY', '', '', 60, '', '121', 2),
(30311988, 'URIBE ECHEVERRY ANGELA MARIA', '', '', 34, '', '25', 2),
(31137369, 'VANEGAS HERNANDEZ MARIA DABEYVA', '', '', 60, '', '84', 2),
(31175366, 'CHAVERRA FRANCO LUZ NELLY', '', '', 60, '', '93', 2),
(31298342, 'BERNAL OCAMPO MARIA FERNANDA', '', '', 60, '', '54', 2),
(31411228, 'ASCENCIO GARZÓN ASTRID Y/O CENTRO ARTESANAL TAYRONA', '', '', 34, '', '91', 2),
(31417187, 'TORO MARIN ESMILDA', '', '', 34, '', '84', 2),
(31467829, 'HERREÑO CAMELO MARIA DEL CONSUELO', '', '', 60, '', '38', 2),
(31523098, 'TRUJILLO GONZALEZ MARIA ELENA', '', '', 60, '', '34', 2),
(31529754, 'GUERRERO LUZ NIDIA', '', '', 60, '', '81', 2),
(31538551, 'BAIZ OCHOA VIVIANA', '', '', 60, '', '51', 2),
(31710671, 'LEON SALAMANCA JENNY MILENA', '', '', 60, '', '85', 2),
(31794532, 'CHAVEZ MONSALVE YULIMA', '', '', 60, 'POPAYAN', '1', 2),
(31917587, 'GOMEZ SOLARTE BLANCA DORYS', '', '', 60, '', '64', 2),
(31923117, 'VALENCIA RIASCOS ENEDIEL', '', '', 60, '', '35', 2),
(31944377, 'VIVERO MANDIBA', '', '', 60, 'SANTANDER', '15', 2),
(31944377, 'IMBACHI MELENGE MARIA LIBIA', '', '', 60, 'SANTANDER', '18', 2),
(31999609, 'SINISTERRA CAICEDO MARIA ANGELA', '', '', 60, '', '112', 2),
(32242924, 'BETANCUR PELAEZ CLARA JULIANA', '', '', 4, 'MEDELLIN', '47', 2),
(33815801, 'QUINTERO LUZ DANELLY', '', '', 34, '', '49', 2),
(34331676, 'VELASCO ORTIZ GLORIA STELA', '', '', 60, 'POPAYAN', '8', 2),
(34513539, 'HELENA ARANGO', '', '', 60, '', '24', 2),
(34543251, 'PAZ HERRERA ANA CELINA  VIVERO CERQUITA', '', '', 60, 'POPAYAN', '5', 2),
(34546026, 'GONZALES MUÑOZ RITA LEONOR', '', '', 60, 'POPAYAN', '7', 2),
(34552651, 'LEON OJEDA LILIANA DEL SOCORRO', '', '', 60, 'POPAYAN', '12', 2),
(34612081, 'ARMERO CALAMBAS LUZ MERY', '', '', 60, '', '23', 2),
(34672926, 'CRUZ NOSCUE LUZ NIDYA', '', '', 60, '', '48', 2),
(35261460, 'BAUTISTA GINA PAOLA', '', '', 34, '', '1', 2),
(36303937, 'PEÑA VARGAS SANDRA PATRICIA', '', '', 60, 'POPAYAN', '10', 2),
(36542323, 'CORREA GREGORY BERTA LUCIA Y/O VIVERO CAMPIÑA PONTEVEDRA', '', '', 4, 'MEDELLIN', '48', 2),
(37123032, 'PANTOJA BUSTOS GLADIS CRISTINA', '', '', 60, '', '92', 2),
(38218657, 'GUERRERO TORRES GLORIA INES', '', '', 60, '', '45', 2),
(38219204, 'PIRAZAN GLADYS Y/O VIVERO AVENIDA AMBALA', '', '', 34, '', '22', 2),
(38222997, 'OCHOA MESA MARY Y/O ECOVIVERO LA AMERICA', '', '', 4, 'MEDELLIN', '13', 2),
(38872558, 'DUQUE ARBELAEZ MARIA NELSY Y/O VIVERO MIRADOR DEL BOSQUE', '', '', 34, '', '43', 2),
(38953587, 'AVILES DIAZ ALBA TULIA', '', '', 60, '', '62', 2),
(38970370, 'QUINTERO GONZALEZ LIBIA', '', '', 60, '', '55', 2),
(39180659, 'ARENAS OROZCO MARIA ROSALBA Y/O VIVERO SOL Y SOMBRA', '', '', 4, 'ORIENTE ANTIOQUEÑO', '77', 2),
(39326016, 'GONZALEZ ARBOLEDA MARIA SUSANA Y/O VIVERO FUTURO VERDE 1', '', '', 4, 'SANJERONIMO', '90', 2),
(39422787, 'ALVAREZ PEREZ CARMEN LEDY', '', '', 4, 'MEDELLIN', '49', 2),
(39434347, 'VALDERRAMA CORREA MARIA ROSARIO Y/O JARDINES Y BODA', '', '', 4, 'MEDELLIN', '62', 2),
(39624116, 'HINCAPIE CORREA PAULA VIVIANA Y/O VIVERO LA RAMADA', '', '', 34, '', '58', 2),
(39624230, 'BALLESTEROS VANEGAS RUTH', '', '', 60, '', '128', 2),
(40270515, 'PRIETO HERMINDA Y/O MOYOS Y MATEROS', '', '', 34, '', '42', 2),
(40375972, 'ROSERO GONZALEZ JULIA EDITH', '', '', 60, 'POPAYAN', '11', 2),
(41662349, 'MONROY CUBILLOS MARIA DEL PILAR', '', '', 34, '', '4', 2),
(41799671, 'VIDAL PARDO PATRICIA ESPERANZA', '', '', 34, '', '10', 2),
(41928442, 'GOMEZ PALACIO MARIA FERNANDA Y/O NATURALMENTE VERDE JARDINES', '', '', 34, '', '44', 2),
(41931070, 'GONZALEZ VALDERRAMA DORA CECILIA Y/O VIVERO CENTRO', '', '', 34, '', '51', 2),
(41954120, 'BAUTISTA MEJIA NATALIA Y/O VIVERO ESMERALDA', '', '', 34, '', '54', 2),
(42015032, 'LONDOÑO GIRALDO SOLANGEL', '', '', 34, '', '67', 2),
(42030488, 'HENAO MAYA DIANA MILENA Y/O VIVERO JORDAN', '', '', 34, '', '77', 2),
(42099379, 'RIOS CARDONA DIANA JANEDT', '', '', 60, '', '87', 2),
(42120816, 'QUINTERO ALZATE CLAUDIA PATRICIA', '', '', 34, '', '34', 2),
(42121790, 'MARIN SERNA FANNY Y/O VIVERO LAS DALIAS', '', '', 34, '', '70', 2),
(42135563, 'HINCAPIE CORREA ANA MARIA Y/O VIVERO OASIS', '', '', 34, '', '65', 2),
(42138497, 'OSPINA DIAZ LUZ ALEJANDRA', '', '', 34, '', '37', 2),
(42800390, 'SANCHEZ VELASQUEZ SANDRA CATALINA', '', '', 4, 'MEDELLIN', '59', 2),
(42976175, 'RAMIREZ DUQUE MARTHA SOCORRO Y/O LAS TINAJAS PLANTAS', '', '', 34, '', '88', 2),
(43264176, 'BENITEZ MONTOYA SANDRA MILENA', '', '', 4, 'MEDELLIN', '6', 2),
(43476155, 'BURITICA GARCIA PIEDAD EUFARIS', '', '', 4, 'ORIENTE ANTIOQUEÑO', '84', 2),
(43625892, 'MARTINEZ GALINDO MARIBEL', '', '', 60, '', '124', 2),
(43984184, 'POSADA BOTERO LAURA Y/O JABALINAS', '', '', 4, 'MEDELLIN', '64', 2),
(51588615, 'STHER JULIA', '', '', 60, '', '122', 2),
(53930300, 'CASALLAS ARIAS YENY BIBIANA Y/O EL VIVERISTA.COM', '', '', 34, '', '13', 2),
(59861362, 'MUÑOZ ZAMBRANO ANDREA CASILDA', '', '', 60, '', '101', 2),
(60362485, 'IDARRAGA MARIN CLAUDIA ANDREA', '', '', 60, '', '27', 2),
(65731313, 'HERRERA MARTHA CECILIA', '', '', 60, '', '123', 2),
(65756420, 'GOZALEZ RAMIREZ SANDRA PATRICIA', '', '', 60, '', '98', 2),
(66683993, 'SERNA CASTRO DIANA MARCELA Y/O VIVERO BOSQUES DEL JARDIN', '', '', 34, '', '92', 2),
(66814466, 'IMBACHI OBANDO DORYS', '', '', 60, '', '66', 2),
(66834283, 'MUÑOZ ORTEGA LIZ BETTY', '', '', 60, '', '77', 2),
(66839784, 'TORRES SATIVA LAURA STELLA', '', '', 60, '', '70', 2),
(66956165, 'HERNANDEZ ZAPATA MARITZA MARIA (MIRANDA CAUCA )', '', '', 60, '', '91', 2),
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
(71772421, 'FLOREZ LOPEZ RODRIGO ALEXANDER Y/O VARIEDADES VILLA VERDE', '', '', 34, '', '73', 2),
(71786622, 'ESCOBAR GUTIERREZ FEDERICO', '', '', 4, 'ORIENTE ANTIOQUEÑO', '70', 2),
(71992982, 'DIOSA RIOS CARLOS ALBERTO', '', '', 34, '', '30', 2),
(79182151, 'AMAYA AMAYA EDGAR ORLANDO', '', '', 60, '', '29', 2),
(80499674, 'PORRAS CARDENAS JUAN CARLOS', '', '', 34, '', '8', 2),
(82389778, 'BARRERA VASQUEZ NELSON Y/O VIVERO JARDINES LA UVITA', '', '', 34, '', '7', 2),
(82390233, 'SANABRIA BUITRAGO ALEXANDER Y/O PLANTAS DEL SUMAPAZ', '', '', 34, '', '9', 2),
(89003827, 'BURBANO CISNEROS HUGO ARMANDO Y/O VIVERO PALMAS DEL QUINDIO', '', '', 34, '', '45', 2),
(92544197, 'RIVERA ARBELAEZ DARWIN DYSON Y/O VIVEROS MEDELLIN', '', '', 4, 'MEDELLIN', '23', 2),
(93288910, 'SOTO GONZALEZ DANILO', '', '', 60, '', '105', 2),
(93363076, 'GONZALEZ ROBLEDO GONZALO Y/O IBAGUE', '', '', 34, '', '23', 2),
(93365753, 'VIÑA GASTAKA GABRIEL FERNANDO', '', '', 60, '', '36', 2),
(94145241, 'GONZALEZ MONTOYA JUAN PABLO', '', '', 34, '', '90', 2),
(94296983, 'IMBACHI OBANDO HUMBERTO', '', '', 60, '', '83', 2),
(94312427, 'BARCENAS CASTAÑEDA HECTOR', '', '', 60, '', '108', 2),
(94375997, 'VELASCO BUITRAGO FREDDY NORBERTO', '', '', 60, '', '65', 2),
(94379591, 'GIRALDO ACEVEO HERLIN', '', '', 60, '', '68', 2),
(94383501, 'LOPEZ GARCIA JESUS AURELIO C', '', '', 60, '', '56', 2),
(94454054, 'IMBACHI OBANDO JOHN JAIRO', '', '', 60, '', '71', 2),
(94527491, 'MOLINA CORDOBA SANDRO RAFAEL VIVERO EL CHINO', '', '', 60, '', '44', 2),
(94531729, 'ORTIZ MARTINEZ JOSE DIEGO', '', '', 60, '', '67', 2),
(98546488, 'MUNERA ECHAVARRIA JAIME ALBERTO', '', '', 4, 'MEDELLIN', '43', 2),
(98570150, 'HURTADO BEDOYA NELSON ALBERTO Y/O LA TINAJA VIVERO Y ARTESAN', '', '', 4, 'MEDELLIN', '45', 2),
(98708653, 'MADRIGAL ZAPATA VICTOR HUGO', '', '', 4, 'MEDELLIN', '41', 2),
(800234951, 'DECORPLANTAS SAS', '', '', 60, '', '88', 2),
(805025926, 'DECORPLANTAS FORESTAL SAS', '', '', 60, '', '89', 2),
(805028925, 'LA TINAJA', '', '', 60, '', '115', 2),
(811031867, 'GRUPO MARUPLAS S.A.S.', '', '', 4, 'MEDELLIN', '25', 2),
(830103056, 'FUNDACION PARA EL DESARROLLO DE LA SILVICULTURA LA AGROFORESTERIA', '', '', 60, '', '60', 2),
(830504411, 'BIOAMBIENTE INGENIERIA S.A.S.', '', '', 4, 'ORIENTE ANTIOQUEÑO', '79', 2),
(830514058, 'BIOSERI S.A.S.', '', '', 34, '', '80', 2),
(860507669, 'JARDINEROS LIMITADA', '', '', 34, '', '18', 2),
(890316640, 'FERCON  S.A.', '', '', 60, '', '86', 2),
(890318247, 'FUNDACION ZOOLOGICA DE CALI', '', '', 60, '', '82', 2),
(890924309, 'FOLLAJES S.A.S', '', '', 4, 'MEDELLIN', '39', 2),
(891300900, 'VIVERO MARINELA S.A.S', '', '', 60, '', '103', 2),
(900036188, 'PLANTAS DEL TAMBO S.A.S.', '', '', 4, 'ORIENTE ANTIOQUEÑO', '72', 2),
(900227045, 'RENOVEMOS ESPACIOS LTDA', '', '', 4, 'ORIENTE ANTIOQUEÑO', '74', 2),
(900263317, 'BIOINVERSIONES S.A.S.', '', '', 4, 'MEDELLIN', '31', 2),
(900305698, 'VIVERO TIERRA NEGRA SAS', '', '', 4, 'MEDELLIN', '37', 2),
(900331813, 'BOSQUE URBANO S.A.S', '', '', 4, 'MEDELLIN', '35', 2),
(900339859, 'INVERSIONES LA PEÑA S.A.S', '', '', 4, 'ORIENTE ANTIOQUEÑO', '80', 2),
(900353391, 'GEOFORMAS SAS', '', '', 4, 'MEDELLIN', '14', 2),
(900366195, 'ACCION FLORA SAS', '', '', 4, 'MEDELLIN', '5', 2),
(900367275, 'ARTESANIAS Y VIVERO SAN JOAQUIN S.A.S.', '', '', 5, '', '72', 2),
(900367275, 'ARTESANIAS Y VIVERO SAN JOAQUIN S.A.S.', '', '', 56, '', '61', 2),
(900367275, 'ARTESANIAS Y VIVERO SANJOAQUIN S.A.S', '', '', 60, '', '1', 2),
(900410016, 'SERVICIOS EMPRESARIALES DEL TOLIMA S.A.S.', '', '', 34, '', '20', 2),
(900416666, 'SIETE COLINAS S.A.S', '', '', 34, '', '62', 2),
(900418450, 'JARDINES DE LA JUNGLA S.A.S', '', '', 4, 'SANJERONIMO', '92', 2),
(900491405, 'VIVERO EL BUEN SEMBRADOR S.A.S', '', '', 4, 'ORIENTE ANTIOQUEÑO', '71', 2),
(900492212, 'JARDINES RUBEIRO SAS', '', '', 60, '', '50', 2),
(900545346, 'REVERDECER  S.A.S', '', '', 4, 'MEDELLIN', '57', 2),
(900597484, 'LOTOS SAS', '', '', 60, '', '43', 2),
(900599105, 'CAPIRO VIVERO S.A.S', '', '', 4, 'ORIENTE ANTIOQUEÑO', '69', 2),
(900650605, 'JARDINEROS Y ZONAS VERDES S.A.S.', '', '', 4, 'MEDELLIN', '3', 2),
(900684385, 'VIVERO HAWAI S.A.S', '', '', 60, '', '97', 2),
(900695271, 'HIDROSFERA OCCIDENTE S.A.S', '', '', 34, '', '85', 2),
(900708140, 'NATURAL&ARTE S.A.S', '', '', 4, 'MEDELLIN', '22', 2),
(900713950, 'VIVERO FLORECER S.A.S', '', '', 4, 'MEDELLIN', '16', 2),
(900750219, 'GARDEN FACTORY SAS.', '', '', 4, 'MEDELLIN', '55', 2),
(900818286, 'FUNDACION ACCION COLECTIVA COLOMBIA', '', '', 60, '', '111', 2),
(900819913, 'TODORAQUIRA RS S.A.S', '', '', 4, 'MEDELLIN', '34', 2),
(900825902, 'VIVERO CHIBCHA S.A.S', '', '', 60, '', '63', 2),
(900869371, 'JARDINES Y MAS JARDINES S.A.S', '', '', 4, 'MEDELLIN', '53', 2),
(900902046, 'VIVERO JUAN BONSAI S.A.S.', '', '', 4, 'MEDELLIN', '40', 2),
(900913661, 'GERMINATO SAS', '', '', 34, '', '28', 2),
(900955334, 'VIVERO EL JUBILAR SAS', '', '', 34, '', '59', 2),
(900977280, 'JG GOMEZ SAS', '', '', 60, '', '39', 2),
(901001224, 'SANTIAGO URRETA CALLE ARQUITECTURA Y PAISAJISMO S.A.S', '', '', 4, 'MEDELLIN', '36', 2),
(901020466, 'EFECTO VERDE GREEN WALL SAS', '', '', 4, 'MEDELLIN', '9', 2),
(901136502, 'ASOALMACENES S.A.S.', '', '', 4, 'MEDELLIN', '30', 2),
(901143286, 'VIVERO Y SUMINISTROS LA PRIMAVERA S.A.S', '', '', 34, '', '29', 2),
(901144338, 'JARDINES Y PAISAJISMO VIVERO CATALUÑA S.A.S', '', '', 4, 'ORIENTE ANTIOQUEÑO', '81', 2),
(901145822, 'CAMINITO VERDE', '', '', 4, 'MEDELLIN', '58', 2),
(901202822, 'NATURAL GARDENS S.A.S', '', '', 60, '', '129', 2),
(901219853, 'ECO VIVERO MUNDO NATURAL Y ASOCIADOS S.A.S', '', '', 60, '', '37', 2),
(901265793, 'CORPORACION EKOCICLO', '', '', 4, 'ORIENTE ANTIOQUEÑO', '67', 2),
(901266048, 'INVERSIONES YARCE URIBE S.A.S', '', '', 4, 'MEDELLIN', '38', 2),
(901267656, 'SERVIJARDINES DI S.A.S', '', '', 60, '', '80', 2),
(901302988, 'DYPA SAS', '', '', 4, 'MEDELLIN', '28', 2),
(901302988, 'DYPA SAS', '', '', 4, 'MEDELLIN', '54', 2),
(901306329, 'CORALES GROUP S.A.S', '', '', 34, '', '24', 2),
(901309409, 'VIVERO RAICES S.A.S', '', '', 34, '', '72', 2),
(901310304, 'INVERSIONES GERMINATO S.A.S', '', '', 34, '', '27', 2),
(901334189, 'ENVERDESIENDO SAS', '', '', 4, 'MEDELLIN', '1', 2),
(901352762, 'AGRICOLA EL ROSAL SAS', '', '', 34, '', '81', 2),
(901388063, 'CICLO URBANO SAS', '', '', 4, 'ORIENTE ANTIOQUEÑO', '83', 2),
(901391398, 'LA PLANTULA SAS', '', '', 60, '', '78', 2),
(901396509, 'VIVERO LA PALMA S.A.S.', '', '', 4, 'MEDELLIN', '20', 2),
(901413694, 'NATUREZA JARDINES CON ALMA S.A.S.', '', '', 4, 'MEDELLIN', '42', 2),
(901421572, 'ECOPLANET INVERSIONES S.A.S.', '', '', 4, 'ORIENTE ANTIOQUEÑO', '76', 2),
(1004870376, 'BELTRAN BERMUDEZ NATALIA VANESSA', '', '', 34, '', '36', 2),
(1007146459, 'QUILINDO VELASCO ANGY VANESA', '', '', 60, '', '41', 2),
(1017168658, 'RUA TORO DIANA CAROLINA', '', '', 4, 'MEDELLIN', '33', 2),
(1022095778, 'HIGUITA LOPEZ CATHERIN VANESSA Y/O JARDINES ARTEMISA', '', '', 4, 'SANJERONIMO', '88', 2),
(1023748351, 'JARAMILLO CRUZ LEONEL ANTONIO', '', '', 4, 'MEDELLIN', '44', 2),
(1026135014, 'BOTERO SOTO LUIS ESTEBAN', '', '', 4, 'MEDELLIN', '63', 2),
(1036928248, 'SOTO LOPEZ JHORMAN ESTIBEN', '', '', 4, 'ORIENTE ANTIOQUEÑO', '66', 2),
(1037612667, 'URIBE CASTAÑO ALEJANDRA Y/O VIVERO PRIMAVERA VERDE', '', '', 4, 'MEDELLIN', '50', 2),
(1037647606, 'BENITEZ HERNANDEZ DANIELA', '', '', 4, 'MEDELLIN', '7', 2),
(1040738599, 'AGUDELO GIRALDO FELIPE', '', '', 4, 'MEDELLIN', '26', 2),
(1061777141, 'MUÑOZ ORDOÑEZ BRYAN STEVEN', '', '', 60, 'POPAYAN', '3', 2),
(1069729499, 'MUÑOZ GONZALEZ MARIO ANDRES Y/O PLANTACIONES CIUDAD JARDIN', '', '', 34, '', '14', 2),
(1072494384, 'CASTILLO ROJAS FREDY EDUARDO Y/O VIVERO MONACO', '', '', 34, '', '2', 2),
(1087551016, 'TRULLO FRANCO JHENIFER', '', '', 34, '', '63', 2),
(1087551943, 'TABORDA DIAZ DIEGO ALEJANDRO Y/O VIVERO SAN DIEGO CERRITOS', '', '', 34, '', '83', 2),
(1088351435, 'GARCIA BAIZ MARIA ELENA Y/O TIENDA MACTUS', '', '', 34, '', '75', 2),
(1088537091, 'RAIGOZA MONCADA LINA MANUELA', '', '', 34, '', '79', 2),
(1094902682, 'RODRIGUEZ DUQUE KAREN Y/O VIVERO MIRADOR DEL QUINDIO', '', '', 34, '', '47', 2),
(1096644118, 'CARDONA PEREZ MELBA Y/O VIVERO MONTENEGRO', '', '', 34, '', '32', 2),
(1097037157, 'ARIAS LUNA EDINSON', '', '', 34, '', '33', 2),
(1098306661, 'CISNEROS BURBANO DIEGO RICARDO Y/O VIVERO AROMATICAS DEL QUI', '', '', 34, '', '41', 2),
(1098311663, 'OROZCO COY BELLA NERY', '', '', 34, '', '39', 2),
(1098313899, 'ALBARRACIN FRANCO MITCHEEL', '', '', 34, '', '40', 2),
(1107095834, 'ALZATE CARDONA LEIDY VANESSA', '', '', 60, '', '59', 2),
(1107512292, 'MESTIZO HILAMO CAMILO ANDRES', '', '', 60, '', '58', 2),
(1112965870, 'CATACHUNGA MARIN MELISSA', '', '', 60, '', '99', 2),
(1113662668, 'MORA PLAZA MARLY ANDREA', '', '', 60, '', '100', 2),
(1113673182, 'REBOLLEDO RUIZ ANDRES FELIPE', '', '', 60, '', '107', 2),
(1114487053, 'AYALA ARBOLEDA IRENE', '', '', 60, '', '79', 2),
(1115088125, 'GAVIRIA MOLINA LAURA YULIETH', '', '', 60, '', '125', 2),
(1116160789, 'FERNANDEZ PARRA CARLOS MANUEL', '', '', 60, '', '0', 2),
(1116232723, 'RUIZ DUQUE VICTOR ALFONSO', '', '', 34, '', '46', 2),
(1116233202, 'CUBILLOS MONTOYA JULIAN ANDRES Y/O VIVERO SANTA ANA', '', '', 34, '', '89', 2),
(1116248757, 'GOMEZ SILVA KAREN DAYANA', '', '', 60, '', '74', 2),
(1118286983, 'ORTEGA MUÑOZ LUZ DARI', '', '', 60, 'SANTANDER', '21', 2),
(1118290706, 'GRAJALES VARGAS SOLENID', '', '', 60, 'SANTANDER', '16', 2),
(1118569734, 'BARRERA CUTA MARIFELY', '', '', 4, 'SANJERONIMO', '91', 2),
(1128283137, 'RESTREPO LOPEZ ANDRES', '', '', 4, 'MEDELLIN', '17', 2),
(1128455343, 'BECERRA ARBOLEDA YESSICA PAOLA', '', '', 4, 'MEDELLIN', '2', 2),
(1130606250, 'MINA CORRALES ANDRES FELIPE', '', '', 60, '', '33', 2),
(1143961454, 'CAMACHO MONTERO HUGO', '', '', 60, '', '76', 2),
(1144045684, 'URIBE ALVAREZ ESTEFANIA', '', '', 60, '', '31', 2),
(1144149852, 'RUIZ RINCON CARLOS ANDRES', '', '', 60, '', '90', 2),
(1144180331, 'VELASQUEZ CORDOBA KAREN MELISSA', '', '', 60, '', '75', 2),
(1152434672, 'FIGUEROA BARROS MARIA ALEJANDRA', '', '', 4, 'MEDELLIN', '15', 2),
(88032555548, 'CASTAÑO OCHOA ALEJANDRO', '', '', 4, 'MEDELLIN', '10', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `extraction_products`
--

CREATE TABLE `extraction_products` (
  `extraction_id` int(11) NOT NULL,
  `product_id` varchar(20) COLLATE utf8mb4_bin NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `extraction_products`
--

INSERT INTO `extraction_products` (`extraction_id`, `product_id`, `quantity`) VALUES
(1, '2367000000000', 1),
(2, '11216000000', 2),
(2, '1148600000000', 1),
(2, '1209400000000', 3),
(2, '2503000000000', 5),
(3, '101570000000000', 2),
(3, '2128000000000', 1),
(3, '50000000000', 4),
(3, '632000000000', 5),
(3, '632900000000', 1),
(3, '6709000000000', 3),
(3, '725200000000', 5),
(3, '7754000000000', 2),
(3, '87510000000000', 4),
(3, '98880000000000', 1),
(4, '2231000000000', 50),
(5, '11071000000', 10),
(5, '200100000', 4);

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
(1, '3', '2021-09-16 23:40:09', NULL, 17),
(2, '01', '2021-09-17 08:35:38', NULL, 17),
(3, '010', '2021-09-17 08:35:54', NULL, 17),
(4, '011', '2021-09-17 08:50:50', NULL, 17),
(5, '014', '2021-09-17 08:51:06', NULL, 17);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `extraction_workers`
--

CREATE TABLE `extraction_workers` (
  `extraction_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL,
  `start_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `extraction_workers`
--

INSERT INTO `extraction_workers` (`extraction_id`, `worker_id`, `start_time`) VALUES
(2, 33, '2021-09-17 08:35:38'),
(3, 24, '2021-09-17 08:35:54'),
(4, 40, '2021-09-17 08:50:50'),
(4, 48, '2021-09-17 08:50:50'),
(4, 58, '2021-09-17 08:50:50'),
(5, 92, '2021-09-17 08:51:06');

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
(7, 'reports', 'reports', 'Controllers/Reports.php', 'fa-chart-bar', 'Reportes', 'Reportes', '', 'devel,supervisor,administrator,accountant', 'devel,supervisor,administrator,accountant'),
(8, 'payroll', 'payroll', 'Controllers/Payroll.php', 'fa-file-invoice-dollar', 'Nómina', 'Nómina', '', 'devel,accountant,administrator', 'devel,accountant,administrator'),
(9, 'products', 'products', 'Controllers/Products.php', 'fa-boxes', 'Productos', 'Productos', '', 'devel,administrator,salesman,assistant', 'devel,administrator,salesman,assistant'),
(10, 'clients', 'clients', 'Controllers/Clients.php', 'fa-store', 'Clientes', 'Clientes', '', 'devel,salesman,administrator,assistant', 'devel,salesman,administrator,assistant'),
(11, 'routes', 'routes', 'Controllers/Routes.php', 'fa-route', 'Rutas', 'Rutas', '', 'devel,administrator,salesman,dispatcher,assistant', 'devel,administrator,salesman,dispatcher,assistant'),
(12, 'referrals', 'referrals', 'Controllers/Referrals.php', 'fa-cash-register', 'Remisiones', 'Remisiones', '', 'devel,salesman,administrator,dispatcher,assistant', 'devel,salesman,administrator,dispatcher,assistant'),
(13, 'extraction', 'extraction', 'Controllers/Extraction.php', 'fa-tractor', 'Extracción', 'Extracción', '', 'devel,salesman,dispatcher,administrator,assistant', 'devel,salesman,dispatcher,administrator,assistant'),
(14, 'dispatch', 'dispatch', 'Controllers/Dispatch.php', 'fa-truck-loading', 'Despacho', 'Despacho', '', 'devel,salesman,dispatcher,administrator,assistant', 'devel,salesman,dispatcher,administrator,assistant');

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
(15, 5, 'disable', 'return $path.\'/disable/\'.$plant[\'plant_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar planta', 'card', '0', 'devel,administrator,sysadmin'),
(16, 5, 'view', 'return $path.\'/view/\'.$plant[\'plant_id\'];', 'fa-eye', 'action card view', 'Ver planta', 'card', '1,2,3', 'devel,sysadmin,administrator'),
(17, 6, 'add', 'return $path.\'/add\';', 'fa-stopwatch', 'action global add', 'Nuevo registro de destajo', 'global', '', 'devel,supervisor,administrator'),
(18, 6, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Configurar labores', 'global', '', 'devel,supervisor,administrator'),
(19, 6, 'edit', 'return $path.\'/edit/\'.$task[\'task_id\'];', 'fa-edit', 'action table edit', 'Editar registro de destajo', 'card', '4', 'devel,supervisor,administrator'),
(20, 6, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro', 'card', '4', 'devel,supervisor,administrator'),
(21, 7, 'pdf', 'return $path.\'/pdf\';', 'fa-file-pdf', 'action global pdf', 'Exportar a PDF', 'global', '', 'devel,supervisor,administrator'),
(22, 7, 'xls', 'return $path.\'/xls\';', 'fa-file-excel', 'action global xls', 'Exportar a hoja de cálculo', 'global', '', 'devel,supervisor,administrator,accountant'),
(23, 7, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro de destajo', 'card', '4,5,6', 'devel,supervisor,administrator'),
(24, 8, 'liquidate', 'return $path.\'/liquidate\';', 'fa-money-check-alt', 'action global liquidate', 'Generar nómina', 'global', '', 'devel,accountant'),
(25, 8, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de nómina', 'global', '', 'devel,accountant'),
(26, 8, 'edit', 'return $path.\'/edit/\'.$liquidation[\'user_data_id\'];', 'fa-edit', 'action table edit', 'Editar nómina de empleado', 'card', '0', 'devel,accountant'),
(27, 8, 'view', 'return $path.\'/view/\'.$liquidation[\'user_data_id\'];', 'fa-eye', 'action table view', 'Ver resumen de liquidación', 'card', '1', 'devel,accountant,administrator'),
(28, 10, 'order', 'return $path.\'/order\';', '', '', '', 'table', '2', 'devel,salesman'),
(29, 11, 'add', 'return $path.\'/add\';', 'fa-plus', 'action card add', 'Crear ruta', 'card', '', 'devel,salesman'),
(31, 12, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action global add', 'Importar remisiones', 'global', '', 'devel,salesman'),
(32, 13, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de despacho', 'global', '', 'devel,dispatcher'),
(33, 13, 'print', 'return $path.\'/print\';', 'fa-print', 'action card print', 'Imprimir orden de recogida', 'card', '', 'devel,dispatcher'),
(34, 13, 'stop', 'return $path.\'/stop/\'.$extraction[\'extraction_id\'];', 'fa-stopwatch', 'action table stop', 'Finalizar tarea', 'table', '17', 'devel,dispatcher'),
(35, 14, 'screens', 'return $path.\'/screens\';', 'fa-desktop', 'action global add', 'Cambiar división de pantalla', 'global', '', 'devel,dispatcher,administrator,salesman,assistant'),
(36, 14, 'load', 'return $path.\'/load/\'.$item[\'product_id\'];', '', '', '', 'table', '17', 'devel,dispatcher'),
(37, 14, 'unload', 'return $path.\'/unload/\'.$item[\'product_id\'];', '', '', '', 'table', '17', 'devel,dispatcher'),
(38, 14, 'add', 'return $path.\'/add/\'.$item[\'product_id\'];', '', '', '', 'table', '17', 'devel,dispatcher'),
(39, 14, 'sort', '', '', '', '', '', '', 'devel,dispatcher'),
(40, 11, 'delete', 'return $path.\'/delete/\'.$route[\'route_id\'];', 'fa-trash', 'action table delete', 'Borrar ruta', 'table', '2', 'devel,salesman');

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
  `packing` varchar(6) COLLATE utf8_bin DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`product_id`, `product_description`, `packing`, `category_id`, `status`) VALUES
('101180000000000', 'BIGFERTIL FERTILIZANTE LIQUIDO JARDIN X 500CC', NULL, 1, 2),
('101190000000000', 'BIGFERTIL INSECTICIDA LIQUIDO JARDIN X 500CC', NULL, 1, 2),
('101210000000000', 'BIGFERTIL FUNGICIDA LIQUIDO JARDIN X 500CC', NULL, 1, 2),
('1037000000000', 'TRIPLE 15 EN BOLSA', NULL, 2, 2),
('104690000000000', 'LANTANA BLANCA B08', 'B08', 3, 2),
('10799000000000', 'TRONCO DE LA FELICIDAD X 2 TALLOS B14', 'B14', 3, 2),
('11071000000', 'PANDURATA BAMBINO B14', 'B14', 3, 2),
('111180000000', 'PALMA ARECA B14 MAS DE 1 MTR CON 50 CM', 'B14', 3, 2),
('1132900000000', 'PINO LIMON BRASILERO', NULL, 2, 2),
('1148600000000', 'PANDURATA BAMBINO M14', 'M14', 4, 2),
('1156900000000', 'DOLLAR SILVER B14', 'B14', 3, 2),
('1167200000000', 'FILODENDRO CONGO VERDE B50', 'B50', 3, 2),
('1176800000000', 'ALONDRA', NULL, 2, 2),
('1271000000000', 'CAPACHO CONICO R20', 'R20', 2, 2),
('1976000000000', 'ANTURIO  IMPORTADO M14', 'M14', 4, 2),
('201600000', 'BAMBU GUADUILLA B14 HASTA 1 MTR', 'B14', 3, 2),
('202800000', 'BELLAS LAS ONCE SURTIDA ROSAL B7', 'B7', 3, 2),
('2121000000000', 'CALANCHOE DOBLE M12', 'M12', 4, 2),
('2153000000000', 'CHEFLERA ENANA M14', 'M14', 4, 2),
('2156000000000', 'CHEFLERA GOODCAPELLA B09 (20CM)', 'B09', 3, 2),
('2173000000000', 'CINTA BLANCA M14', 'M14', 4, 2),
('2191000000000', 'CORAL ROSADO B14 (40CM)', 'B14', 3, 2),
('2202000000000', 'CUPHEA BLANCA B08 (10CM)', 'B08', 3, 2),
('2217000000000', 'DOLLAR GIGANTE B14 (50CM)', 'B14', 3, 2),
('2231000000000', 'DURANTA LIMON B07 (7CM)', 'B07', 3, 2),
('2232000000000', 'DURANTA LIMON B09', 'B09', 3, 2),
('2245000000000', 'EUCALIPTO B10', 'B10', 3, 2),
('2259000000000', 'FILODENDRO LIMON B14 (60CM)', 'B14', 3, 2),
('2336000000000', 'HELICONIA ENANA B10 (30CM)', 'B10', 3, 2),
('2342000000000', 'HOJA ROTA B14', 'B14', 3, 2),
('2349000000000', 'IMAN CRESPO M14 (15CM)', 'M14', 4, 2),
('2351000000000', 'IMAN CRESPO B14', 'B14', 3, 2),
('2357000000000', 'IXORA ROJA B10', 'B10', 3, 2),
('2373000000000', 'LANTANA MORADA B08', 'B08', 3, 2),
('2382000000000', 'LIMON PAJARITO B8X16 (40CM)', 'B8x16', 3, 2),
('2431000000000', 'MANI FORRAGERO B08 (10CM)', 'B08', 3, 2),
('2458000000000', 'NARANJA TANGELO B8X16', 'B8x16', 3, 2),
('2462000000000', 'NARANJA WASHIGNTON 8X16 (40CM)', 'B8x16', 3, 2),
('2469000000000', 'NOVIO M14 (25CM)', 'M14', 4, 2),
('2484000000000', 'ORQUIDEA PHALAENOPSIS 2 VARA M14', 'M14', 4, 2),
('2647000000000', 'PLUMOSA M14 (15CM)', 'M14', 4, 2),
('2686000000000', 'SPATHOGLOTTIS PLICATA MORADO B10', 'B10', 3, 2),
('2688000000000', 'SWINGLEA B8X16 (50CM)', 'B8x16', 3, 2),
('2727000000000', 'VERANERA COMUN CNT', NULL, 2, 2),
('2731000000000', 'VERANERA MORADA B14', 'B14', 3, 2),
('4025000000000', 'VERANERA JUANITA B14 (BLANCA FUCSIA LILA)', 'B14', 3, 2),
('4050000000000', 'FILODENDRO SELLOUM F B14', 'B14', 3, 2),
('413000000000', 'VERANERA COMUN B14', 'B14', 3, 2),
('436500000000', 'AMANZA MACHOS B 7', 'B7', 3, 2),
('50000000000', 'GUINEA (BESITO ISRAELI) M14 IMPORTADA DE FLOR GRANDE', 'M14', 4, 2),
('627500000000', 'VERANERA JUANITA EN CNT', NULL, 2, 2),
('632000000000', 'GOTELIA (TORENIA) B8', 'B8', 3, 2),
('632900000000', 'AGLAONEMA AURORA B14', 'B14', 3, 2),
('64120000000', 'PALMA BELLA M14', 'M14', 4, 2),
('6709000000000', 'AGLAONEMA AURORA M14', 'M14', 4, 2),
('68690000000', 'CROTO VICTORIA M14', 'M14', 4, 2),
('68700000000', 'CROTO AMARILLO M14', 'M14', 4, 2),
('689800000000', 'CARTUCHO M14', 'M14', 4, 2),
('725200000000', 'AGLAONEMA DUD B14', 'B14', 3, 2),
('790800000000', 'SANSEVIERA AMARILLA B10', 'B10', 3, 2),
('793900000000', 'CHEFLERA ENANA M6', 'M6', 4, 2),
('81280000000000', 'CROTO HIBRIDO M14', 'M14', 4, 2),
('82370000000000', 'BINCA ROSAL B8', 'B8', 3, 2),
('82450000000000', 'CINTA BLANCA B7', 'B7', 3, 2),
('84070000000000', 'FILODENDRO MOONLIGHT B14', 'B14', 3, 2),
('84730000000000', 'LANTANA BLANCA B14', 'B14', 3, 2),
('85270000000000', 'BONSAI PINO AZUL REF 11598-11057', NULL, 2, 2),
('87660000000000', 'BONSAI PINO PLUMOSO REF 6821', NULL, 2, 2),
('88380000000000', 'SUCULENTA M8', 'M8', 4, 2),
('88780000000000', 'IMAN CRESPO MINIATURA M6', 'M6', 4, 2),
('89740000000000', 'CALANCHOE MEXICANO M14', 'M14', 4, 2),
('92630000000000', 'LANTANA AMARILLA B14', 'B14', 3, 2),
('93360000000000', 'CALATHEA TRIOSTAR B14', 'B14', 3, 2),
('94390000000000', 'FICUS PANDURATA B14', 'B14', 3, 2),
('94400000000000', 'CAUCHO MILITAR B14', 'B14', 3, 2),
('95060000000000', 'POLKA O ACUARELA B7', 'B7', 3, 2),
('97060000000000', 'VERDOLAGA ROSAL B7', 'B7', 3, 2),
('98060000000000', 'FICUS EXOTICO MINIATURA M6', 'M6', 4, 2),
('9929000000000', 'BELLAS LAS ONCE B14', 'B14', 3, 2),
('R2567000000000', 'PALMA ROJA B18', 'B18', 3, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `product_categories`
--

CREATE TABLE `product_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(25) COLLATE utf8mb4_bin NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `product_categories`
--

INSERT INTO `product_categories` (`category_id`, `category_name`, `status`) VALUES
(1, 'Abonos', 2),
(2, 'Plantas', 2),
(3, 'Planta bolsa', 2),
(4, 'Planta matera', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `referrals`
--

CREATE TABLE `referrals` (
  `referral_id` int(11) NOT NULL,
  `client_id` bigint(20) NOT NULL,
  `referral_date` date NOT NULL,
  `zone_id` int(11) NOT NULL,
  `filename` varchar(25) COLLATE utf8_bin NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `referrals`
--

INSERT INTO `referrals` (`referral_id`, `client_id`, `referral_date`, `zone_id`, `filename`, `created_by`, `creation_date`, `status`) VALUES
(1017, 900367275, '2021-09-18', 5, 'crtmpconsulta2.xls', 1, '2021-09-18 07:03:14', 14),
(1018, 900367275, '2021-09-18', 5, 'crtmpconsulta2.xls', 1, '2021-09-18 10:03:27', 14),
(1019, 900367275, '2021-09-18', 56, 'crtmpconsulta.xls', 1, '2021-09-18 15:50:10', 14),
(1021, 900367275, '2021-09-18', 5, 'crtmpconsulta2.xls', 1, '2021-09-18 10:06:21', 14),
(1022, 900367275, '2021-09-18', 56, 'crtmpconsulta.xls', 1, '2021-09-18 17:30:36', 14),
(3085, 890316640, '2021-09-18', 60, 'pedido-cali 2.xls', 1, '2021-09-18 08:38:22', 14),
(3086, 38970370, '2021-09-18', 60, 'pedido-cali 2.xls', 1, '2021-09-18 08:43:44', 14),
(3087, 34672926, '2021-09-18', 60, 'pedido-cali 2.xls', 1, '2021-09-18 10:22:38', 14),
(3088, 900492212, '2021-09-18', 60, 'pedido-cali 2.xls', 1, '2021-09-18 10:32:51', 14),
(3089, 805025926, '2021-09-18', 60, 'pedido-cali 2.xls', 1, '2021-09-18 11:23:50', 14),
(3090, 901219853, '2021-09-18', 60, 'pedido-cali 2.xls', 1, '2021-09-18 11:58:22', 14),
(3091, 31523098, '2021-09-18', 60, 'pedido-cali 2.xls', 1, '2021-09-18 12:06:31', 14),
(3092, 1144045684, '2021-09-18', 60, 'pedido-cali 2.xls', 1, '2021-09-18 12:07:54', 14),
(3093, 1116160789, '2021-09-18', 60, 'pedido-cali 2.xls', 1, '2021-09-18 12:10:01', 14);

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
(1017, '104690000000000', '011', 30, 0, 0, '2021-09-18 07:02:49', 17),
(1017, '1156900000000', '015', 10, 0, 0, '2021-09-18 07:01:47', 17),
(1017, '2156000000000', '05', 20, 0, 0, '2021-09-18 16:18:18', 17),
(1017, '2173000000000', '01', 10, 0, 0, '2021-09-18 07:01:28', 17),
(1017, '2217000000000', '010', 10, 0, 0, '2021-09-18 07:01:37', 17),
(1017, '2232000000000', '05', 200, 0, 0, '2021-09-18 07:01:59', 17),
(1017, '2259000000000', '07', 10, 0, 0, '2021-09-18 07:02:09', 17),
(1017, '2351000000000', '09', 10, 0, 0, '2021-09-18 07:02:37', 17),
(1017, '2373000000000', '011', 30, 0, 0, '2021-09-18 07:03:04', 17),
(1017, '2469000000000', '1A', 10, 0, 0, '2021-09-18 07:03:14', 17),
(1017, '2686000000000', '010', 10, 0, 0, '2021-09-18 07:03:43', 17),
(1017, '4050000000000', '03', 40, 0, 0, '2021-09-18 07:02:24', 17),
(1017, '82370000000000', '010', 40, 0, 0, '2021-09-18 07:01:09', 17),
(1017, '82450000000000', '01', 20, 0, 0, '2021-09-18 07:01:18', 17),
(1017, '95060000000000', '010', 10, 0, 0, '2021-09-18 07:03:33', 17),
(1017, 'R2567000000000', '03', 2, 0, 0, '2021-09-18 07:03:24', 17),
(1018, '2191000000000', '014', 10, 0, 0, '2021-09-18 10:05:05', 17),
(1018, '2202000000000', '02', 60, 0, 0, '2021-09-18 10:04:00', 17),
(1018, '2231000000000', '011', 500, 0, 0, '2021-09-18 10:03:53', 17),
(1018, '2688000000000', '04', 250, 0, 0, '2021-09-18 10:03:33', 17),
(1018, '632900000000', '010', 10, 0, 0, '2021-09-18 10:04:12', 17),
(1018, '725200000000', '010', 6, 0, 0, '2021-09-18 10:05:28', 17),
(1018, '93360000000000', '015', 20, 0, 0, '2021-09-18 10:03:27', 17),
(1018, '94390000000000', '014', 10, 0, 0, '2021-09-18 10:05:20', 17),
(1018, '94400000000000', '014', 10, 0, 0, '2021-09-18 10:04:30', 17),
(1019, '1037000000000', '3B', 50, 0, 0, '2021-09-19 07:35:31', 17),
(1019, '10799000000000', '03', 15, 0, 0, '2021-09-19 07:36:52', 17),
(1019, '1148600000000', '01', 15, 0, 0, '2021-09-18 15:53:45', 17),
(1019, '1271000000000', '03', 24, 0, 0, '2021-09-18 15:58:58', 17),
(1019, '1976000000000', '1A', 12, 0, 0, '2021-09-19 08:49:26', 17),
(1019, '202800000', '02', 4, 0, 0, '2021-09-19 16:58:41', 17),
(1019, '2121000000000', '013', 15, 0, 0, '2021-09-19 16:56:59', 17),
(1019, '2469000000000', '1A', 12, 0, 0, '2021-09-19 08:49:39', 17),
(1019, '2484000000000', '1A', 15, 0, 0, '2021-09-18 15:52:18', 17),
(1019, '2727000000000', '08', 4, 0, 0, '2021-09-18 15:54:43', 17),
(1019, '627500000000', '08', 4, 0, 0, '2021-09-18 15:54:22', 17),
(1019, '632000000000', '010', 20, 0, 0, '2021-09-19 08:48:54', 17),
(1019, '88380000000000', '013', 60, 0, 0, '2021-09-18 15:50:10', 17),
(1019, '89740000000000', '013', 15, 0, 0, '2021-09-18 15:51:10', 17),
(1019, '97060000000000', '02', 8, 0, 0, '2021-09-19 16:58:29', 17),
(1021, '11071000000', '014', 10, 0, 0, '2021-09-18 10:21:21', 17),
(1021, '111180000000', '3A', 10, 0, 0, '2021-09-18 10:24:14', 17),
(1021, '1976000000000', '1A', 10, 0, 0, '2021-09-18 10:21:53', 17),
(1021, '201600000', '012', 20, 0, 0, '2021-09-18 10:06:44', 17),
(1021, '2156000000000', '05', 11, 0, 0, '2021-09-18 16:46:26', 17),
(1021, '2173000000000', '01', 10, 0, 0, '2021-09-18 10:23:59', 17),
(1021, '2231000000000', '011', 1000, 0, 0, '2021-09-18 16:49:45', 17),
(1021, '2232000000000', '05', 200, 0, 0, '2021-09-18 10:06:21', 17),
(1021, '2336000000000', '04', 100, 0, 0, '2021-09-18 10:07:39', 17),
(1021, '2349000000000', '01', 10, 0, 0, '2021-09-18 10:22:24', 17),
(1021, '2373000000000', '011', 30, 0, 0, '2021-09-18 10:07:10', 17),
(1021, '2686000000000', '010', 20, 0, 0, '2021-09-18 10:07:49', 17),
(1021, '6709000000000', '010', 10, 0, 0, '2021-09-18 10:23:44', 17),
(1021, '82450000000000', '01', 20, 0, 0, '2021-09-18 10:22:47', 17),
(1021, '84730000000000', '09', 10, 0, 0, '2021-09-18 10:35:17', 17),
(1021, '92630000000000', '09', 10, 0, 0, '2021-09-18 10:35:40', 17),
(1021, '93360000000000', '015', 10, 30, 0, '2021-09-18 10:21:10', 17),
(1022, '85270000000000', '', 1, 0, 0, '2021-09-18 17:30:36', 17),
(1022, '87660000000000', '1A', 1, 0, 0, '2021-09-18 17:30:42', 17),
(3085, '10799000000000', '03', 2, 0, 0, '2021-09-18 12:23:05', 17),
(3085, '1132900000000', '1A', 2, 0, 0, '2021-09-18 08:33:18', 17),
(3085, '1148600000000', '01', 10, 0, 0, '2021-09-18 08:32:43', 17),
(3085, '2153000000000', '01', 4, 0, 0, '2021-09-18 08:34:20', 17),
(3085, '2342000000000', '03', 5, 0, 0, '2021-09-18 09:16:53', 17),
(3085, '64120000000', '01', 20, 0, 0, '2021-09-18 09:38:06', 17),
(3085, '790800000000', '05', 5, 0, 0, '2021-09-18 08:38:22', 17),
(3085, '793900000000', '01', 10, 0, 0, '2021-09-18 08:34:35', 17),
(3085, '84070000000000', '01', 2, 0, 0, '2021-09-18 08:34:06', 17),
(3085, '98060000000000', '01', 10, 0, 0, '2021-09-18 08:18:11', 17),
(3086, '1176800000000', '010', 12, 0, 0, '2021-09-18 08:40:12', 17),
(3086, '2153000000000', '01', 10, 0, 0, '2021-09-18 08:43:44', 17),
(3086, '2431000000000', '02', 50, 0, 0, '2021-09-18 08:42:04', 17),
(3086, '436500000000', '02', 8, 0, 0, '2021-09-18 08:40:32', 17),
(3086, '88780000000000', '01', 12, 0, 0, '2021-09-18 08:41:57', 17),
(3086, '98060000000000', '01', 10, 0, 0, '2021-09-18 08:40:50', 17),
(3087, '111180000000', '3A', 10, 0, 0, '2021-09-18 10:50:31', 17),
(3087, '202800000', '02', 50, 0, 0, '2021-09-18 10:21:38', 17),
(3087, '64120000000', '01', 15, 0, 0, '2021-09-18 10:22:38', 17),
(3087, '9929000000000', '08', 10, 0, 0, '2021-09-18 10:21:49', 17),
(3088, '101180000000000', 'BIG', 10, 0, 0, '2021-09-18 10:32:51', 17),
(3088, '101190000000000', 'BIG', 10, 0, 0, '2021-09-18 10:32:56', 17),
(3088, '101210000000000', 'BIG', 10, 0, 0, '2021-09-18 10:33:10', 17),
(3089, '2231000000000', '011', 100, 0, 0, '2021-09-18 11:23:50', 17),
(3089, '2357000000000', '014', 20, 0, 0, '2021-09-18 11:24:10', 17),
(3089, '4025000000000', '014', 10, 0, 0, '2021-09-18 11:24:04', 17),
(3090, '64120000000', '01', 50, 0, 0, '2021-09-18 11:58:22', 17),
(3091, '1167200000000', '01', 20, 0, 0, '2021-09-18 12:06:59', 17),
(3091, '64120000000', '01', 30, 0, 0, '2021-09-18 12:05:54', 17),
(3091, '68690000000', '01', 30, 0, 0, '2021-09-18 12:06:15', 17),
(3091, '68700000000', '01', 30, 0, 0, '2021-09-18 12:06:31', 17),
(3091, '81280000000000', '01', 30, 0, 0, '2021-09-18 12:05:08', 17),
(3092, '2688000000000', '04', 200, 0, 0, '2021-09-18 12:07:54', 17),
(3093, '2245000000000', '03', 2, 0, 0, '2021-09-18 12:09:37', 17),
(3093, '2342000000000', '03', 1, 0, 0, '2021-09-18 12:10:32', 17),
(3093, '2382000000000', '1A', 4, 0, 0, '2021-09-18 12:09:11', 17),
(3093, '2458000000000', '1A', 5, 0, 0, '2021-09-18 12:09:03', 17),
(3093, '2462000000000', '1A', 2, 0, 0, '2021-09-18 12:09:26', 17),
(3093, '2647000000000', '010', 2, 0, 0, '2021-09-18 12:09:30', 17),
(3093, '2731000000000', '014', 3, 0, 0, '2021-09-18 12:10:01', 17),
(3093, '413000000000', '014', 2, 0, 0, '2021-09-18 12:10:05', 17),
(3093, '50000000000', '010', 5, 0, 0, '2021-09-18 12:09:42', 17),
(3093, '632000000000', '010', 5, 0, 0, '2021-09-18 12:09:51', 17),
(3093, '689800000000', '1A', 2, 0, 0, '2021-09-18 12:10:24', 17);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(25) COLLATE utf8_bin DEFAULT NULL,
  `role_description` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `default_path` varchar(25) COLLATE utf8_bin NOT NULL,
  `role_icon` varchar(20) COLLATE utf8_bin NOT NULL,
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
(7, 'dispatcher', 'Despachador', 'dispatch', 'fa-truck-loading', 2),
(8, 'assistant', 'Auxiliar', 'dispatch', 'fa-truck-loading', 2),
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
(11, 'R Sur 1', '2021-09-18', '2021-09-18 22:39:52', 1, 2),
(13, 'San Joaquin', '2021-09-18', '2021-09-18 23:38:26', 1, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `route_referrals`
--

CREATE TABLE `route_referrals` (
  `route_id` int(11) NOT NULL,
  `referral_id` int(11) NOT NULL,
  `route_order` int(11) NOT NULL,
  `original_order` varchar(4) COLLATE utf8mb4_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `route_referrals`
--

INSERT INTO `route_referrals` (`route_id`, `referral_id`, `route_order`, `original_order`) VALUES
(11, 3085, 3, '86'),
(11, 3086, 2, '55'),
(11, 3088, 1, '50'),
(11, 3089, 4, '89'),
(13, 1017, 3, '72'),
(13, 1018, 4, '72'),
(13, 1019, 1, '61'),
(13, 1021, 5, '72'),
(13, 1022, 2, '61');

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
(13, 'Pago a revisar', '', 'fa-exclamation-triangle', 'disabled', 'Pago a revisar'),
(14, 'Ingresado', 'referrals', 'fa-check-circle', 'warning', 'Remisión ingresada'),
(15, 'En proceso', 'referrals', 'fa-exclamation-triangle', 'warning', 'Remisión en proceso'),
(16, 'Despachado', 'referrals', 'fa-check-circle', 'enabled', 'Remisión despachada'),
(17, 'En trámite', 'extraction,dispatch', 'fa-exclamation-triangle', 'warning', 'Extracción en trámite'),
(18, 'Preparado', 'extraction,dispatch', 'fa-check-circle', 'warning', 'Producto preparado'),
(19, 'Cargado', 'extraction,dispatch', 'fa-check-circle', 'enabled', 'Producto cargado'),
(20, 'Abierta', 'routes', 'fa-check-circle', 'enabled', 'Ruta abierta');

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
(1, 'ludiaros', '21b40643d0406b35c9c2d5ddae30685aa28f30b2', 1, 1, 0),
(2, 'asmedbb', 'cd6a1d33791d609c01bb02d0b39fa4aa1c90cbb1', 19, 2, 0),
(3, 'davidacs', '7d456f1778303672bc4d7eef83f9750660322a0e', 114, 3, 2),
(4, 'andreabd', 'c2e0325c1e3cec62992acba5b3880f90df7cc84f', 107, 2, 2),
(5, 'williamv', '7d456f1778303672bc4d7eef83f9750660322a0e', 110, 5, 2),
(6, 'rubendob', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 103, 8, 2),
(7, 'yhonjts', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 112, 6, 2),
(8, 'luisarh', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 80, 6, 2),
(9, 'javieradv', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 53, 6, 2),
(10, 'mairalaa', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 136, 7, 2);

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
(112, 'C.C.', '1112298568', 'YHON JAWER TABORDA SERNA', '', NULL, NULL, 1, '2021-08-04 23:50:02', 2),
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
(134, 'C.C.', '1116283503', 'VALERIA GARCIA SALAZAR', '', NULL, NULL, 1, '2021-08-27 08:26:57', 2),
(135, 'C.C.', '1007903807', 'Della Paiva Lopez', '', '', '', 1, '2021-09-14 09:37:20', 2),
(136, 'C.C.', '1006428382', 'MAIRA  LORENA ARIZALA ANGULO  ', '', '', '', 1, '2021-09-17 10:35:27', 2);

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
(1, 'Punto de venta', NULL),
(4, 'Norte', 8),
(5, 'Sur', 7),
(34, 'Centro', 6),
(56, 'Sur', 7),
(60, 'Sur', 7),
(61, '- Sin asignar -', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`,`zone_id`,`route_order`) USING BTREE;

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
-- Indices de la tabla `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indices de la tabla `referrals`
--
ALTER TABLE `referrals`
  ADD PRIMARY KEY (`referral_id`) USING BTREE;

--
-- Indices de la tabla `referral_items`
--
ALTER TABLE `referral_items`
  ADD PRIMARY KEY (`referral_id`,`product_id`);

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
-- Indices de la tabla `route_referrals`
--
ALTER TABLE `route_referrals`
  ADD PRIMARY KEY (`route_id`,`referral_id`);

--
-- Indices de la tabla `status_descriptions`
--
ALTER TABLE `status_descriptions`
  ADD PRIMARY KEY (`status`);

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
-- AUTO_INCREMENT de la tabla `extraction_tasks`
--
ALTER TABLE `extraction_tasks`
  MODIFY `extraction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `module_actions`
--
ALTER TABLE `module_actions`
  MODIFY `action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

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
-- AUTO_INCREMENT de la tabla `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `referrals`
--
ALTER TABLE `referrals`
  MODIFY `referral_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3094;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `routes`
--
ALTER TABLE `routes`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `user_data`
--
ALTER TABLE `user_data`
  MODIFY `user_data_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT de la tabla `zones`
--
ALTER TABLE `zones`
  MODIFY `zone_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
