-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-09-2021 a las 04:29:34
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
(3, 'CRUZ HOLGUIN ANGEL Y/O VIVERO FLORISTERIA CANDELARIA', '', '', 0, '0', 2),
(4, 'RIVAS RIASCOS JOSE GABRIEL', '', '', 0, '0', 2),
(5, 'NARANJO OROZCO HORACIO Y/O VIVERO LOS NARANJOS', '', '', 0, '0', 2),
(6, 'CUELLAR OROZCO CARLOS ENRIQUE', '', '', 0, '0', 2),
(7, 'GONZALEZ VALDERRAMA DORA CECILIA Y/O VIVERO CENTRO', '', '', 0, '0', 2),
(15903444, 'ROLDAN OSORIO JHON JAIRO', '', '', 0, '0', 2),
(901306329, 'CORALES GROUP S.A.S', '', '', 0, '0', 2),
(901310304, 'INVERSIONES GERMINATO S.A.S', '', '', 0, '0', 2);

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
(11, 'referrals', 'referrals', 'Controllers/Referrals.php', 'fa-cash-register', 'Remisiones', 'Remisiones', '', 'devel,salesman,administrator', 'devel,salesman,administrator'),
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
(28, 11, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action global add', 'Importar remisiones', 'global', '', 'devel,salesman'),
(29, 12, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de despacho', 'global', '', 'devel,dispatcher'),
(30, 12, 'print', 'return $path.\'/print\';', 'fa-print', 'action card print', 'Imprimir orden de recogida', 'card', '', 'devel,dispatcher'),
(31, 12, 'stop', 'return $path.\'/stop/\'.$extraction[\'extraction_id\'];', 'fa-stopwatch', 'action table stop', 'Finalizar tarea', 'table', '17', 'devel,dispatcher'),
(32, 13, 'screens', 'return $path.\'/screens\';', 'fa-desktop', 'action global add', 'Cambiar división de pantalla', 'global', '', 'devel,dispatcher'),
(33, 13, 'load', 'return $path.\'/load/\'.$item[\'product_id\'];', '', '', '', 'table', '17', 'devel,dispatcher'),
(34, 13, 'add', 'return $path.\'/add/\'.$item[\'product_id\'];', '', '', '', 'table', '17', 'devel,dispatcher');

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
-- AUTO_INCREMENT de la tabla `modules`
--
ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `module_actions`
--
ALTER TABLE `module_actions`
  MODIFY `action_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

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
-- AUTO_INCREMENT de la tabla `zones`
--
ALTER TABLE `zones`
  MODIFY `zone_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
