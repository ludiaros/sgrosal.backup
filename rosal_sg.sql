-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 23-07-2021 a las 08:56:36
-- Versión del servidor: 10.4.10-MariaDB
-- Versión de PHP: 7.4.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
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
-- Estructura de tabla para la tabla `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `job_id` int(11) NOT NULL AUTO_INCREMENT,
  `internal_code` varchar(10) COLLATE utf8mb4_bin NOT NULL,
  `job_description` varchar(128) COLLATE utf8mb4_bin NOT NULL,
  `price` float NOT NULL,
  PRIMARY KEY (`job_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `jobs`
--

INSERT INTO `jobs` (`job_id`, `internal_code`, `job_description`, `price`) VALUES
(1, 'SB0001', 'Siembra bolsa Amancayo', 25),
(2, 'TM1002', 'Transplante a maceta Amancayo', 30);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `message_id` int(11) NOT NULL AUTO_INCREMENT,
  `route_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sending_date` datetime NOT NULL,
  `content_type` varchar(8) NOT NULL,
  `content` text NOT NULL,
  `last_sync` datetime DEFAULT NULL,
  PRIMARY KEY (`message_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modules`
--

DROP TABLE IF EXISTS `modules`;
CREATE TABLE IF NOT EXISTS `modules` (
  `module_id` int(11) NOT NULL AUTO_INCREMENT,
  `module` varchar(50) COLLATE utf8_bin NOT NULL,
  `path` varchar(50) COLLATE utf8_bin NOT NULL,
  `file` varchar(50) COLLATE utf8_bin NOT NULL,
  `icon` varchar(25) COLLATE utf8_bin NOT NULL,
  `shortname` varchar(15) COLLATE utf8_bin NOT NULL,
  `name` varchar(25) COLLATE utf8_bin NOT NULL,
  `description` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `access_to` varchar(128) COLLATE utf8_bin NOT NULL,
  `visible_to` varchar(128) COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`module_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `modules`
--

INSERT INTO `modules` (`module_id`, `module`, `path`, `file`, `icon`, `shortname`, `name`, `description`, `access_to`, `visible_to`) VALUES
(1, 'users', 'users', 'Controllers/Users.php', 'fa-users', 'Usuarios', 'Usuarios', '', 'devel', 'devel'),
(2, 'workers', 'workers', 'Controllers/Workers.php', 'fa-hard-hat', 'Trabajadores', 'Trabajadores', '', 'devel', 'devel'),
(3, 'shifts', 'shifts', 'Controllers/Shifts.php', 'fa-table', 'Planillas', 'Planillas', '', 'devel', 'devel'),
(4, 'reports', 'reports', 'Controllers/Reports.php', 'fa-file-invoice', 'Reportes', 'Reportes', '', 'devel', 'devel'),
(5, 'permissions', 'permissions', 'Controllers/Permissions.php', 'fa-lock', 'Permisos', 'Permisos', '', 'devel', 'devel');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `module_actions`
--

DROP TABLE IF EXISTS `module_actions`;
CREATE TABLE IF NOT EXISTS `module_actions` (
  `action_id` int(11) NOT NULL AUTO_INCREMENT,
  `module_id` int(11) NOT NULL,
  `action` varchar(15) COLLATE utf8_bin NOT NULL,
  `action_path` varchar(75) COLLATE utf8_bin NOT NULL,
  `action_icon` varchar(20) COLLATE utf8_bin NOT NULL,
  `action_class` varchar(25) COLLATE utf8_bin NOT NULL,
  `action_title` varchar(50) COLLATE utf8_bin NOT NULL,
  `type` varchar(10) COLLATE utf8_bin NOT NULL,
  `if_status` varchar(15) COLLATE utf8_bin NOT NULL,
  `action_access_to` varchar(128) COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`action_id`),
  UNIQUE KEY `module_id` (`module_id`,`action`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `module_actions`
--

INSERT INTO `module_actions` (`action_id`, `module_id`, `action`, `action_path`, `action_icon`, `action_class`, `action_title`, `type`, `if_status`, `action_access_to`) VALUES
(1, 1, 'add', 'return $path.\'/add/user\';', 'fa-user-plus', 'action add', 'Nuevo usuario', 'global', '', 'devel'),
(2, 1, 'edit', 'return $path.\'/edit/\'.$user[\'user_data_id\'];', 'fa-edit', 'action big edit', 'Editar usuario', 'card', '1,2,3', 'devel'),
(3, 1, 'account', 'return $path.\'/account/\'.$user[\'user_data_id\'];', 'fa-key', 'action big key', 'Editar cuenta de usuario', 'card', '1,2,3', 'devel'),
(4, 1, 'enable', 'return $path.\'/enable/\'.$user[\'user_id\'];', 'fa-unlock', 'action big unlock', 'Habilitar cuenta de usuario', 'card', '1', 'devel'),
(5, 1, 'disable', 'return $path.\'/disable/\'.$user[\'user_id\'];', 'fa-lock', 'action big lock', 'Deshabilitar cuenta de usuario', 'card', '2', 'devel'),
(6, 1, 'view', 'return $path.\'/view/\'.$user[\'user_id\'];', 'fa-eye', 'action big view', 'Ver datos de usuario', 'card', '1,2,3', 'devel'),
(7, 2, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action add', 'Nuevo trabajador', 'global', '', 'devel'),
(8, 2, 'edit', 'return $path.\'/edit/\'.$worker[\'user_id\'];', 'fa-edit', 'action big edit', 'Editar datos de trabajador', 'card', '1,2,3', 'devel'),
(9, 2, 'enable', 'return $path.\'/enable/\'.$worker[\'user_id\'];', 'fa-unlock', 'action big unlock', 'Deshabilitar datos de trabajador', 'card', '1', 'devel'),
(10, 2, 'disable', 'return $path.\'/disable/\'.$worker[\'user_id\'];', 'fa-lock', 'action big lock', 'Deshabilitar datos de trabajador', 'card', '2', 'devel'),
(11, 2, 'view', 'return $path.\'/view/\'.$worker[\'user_id\'];', 'fa-eye', 'action big view', 'Ver datos de trabajador', 'card', '1,2,3', 'devel'),
(12, 3, 'add', 'return $path.\'/add\';', 'fa-stopwatch', 'action add', 'Nuevo registro de destajo', 'global', '', 'devel'),
(13, 3, 'liquidate', 'return $path.\'/liquidate\';', 'fa-money-check', 'action liquidate', 'Liquidar destajos', 'global', '', 'devel'),
(14, 3, 'settings', 'return $path.\'/settings\';', 'fa-cogs', 'action settings', 'Configurar labores', 'global', '', 'devel'),
(15, 3, 'edit', 'return $path.\'/edit/\'.$shift[\'shift_id\'];', 'fa-edit', 'action table edit', 'Editar registro de destajo', 'card', '4', 'devel'),
(16, 3, 'view', 'return $path.\'/view/\'.$shift[\'shift_id\'];', 'fa-eye', 'action table view', 'Ver registro', 'card', '4', 'devel'),
(17, 4, 'pdf', 'return $path.\'/pdf\';', 'fa-file-pdf', 'action pdf', 'Exportar a PDF', 'global', '', 'devel'),
(20, 4, 'xls', 'return $path.\'/xls\';', 'fa-file-excel', 'action xls', 'Exportar a hoja de cálculo', 'global', '', 'devel');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movements`
--

DROP TABLE IF EXISTS `movements`;
CREATE TABLE IF NOT EXISTS `movements` (
  `movement_id` int(11) NOT NULL AUTO_INCREMENT,
  `date` datetime NOT NULL,
  `movement_type_id` int(11) NOT NULL,
  `requested_by` int(11) NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `cashbox_id` int(11) NOT NULL,
  `cashbox_id_from_to` int(11) DEFAULT NULL,
  `income` float NOT NULL,
  `outcome` float NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`movement_id`)
) ENGINE=InnoDB AUTO_INCREMENT=117 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `movements`
--

INSERT INTO `movements` (`movement_id`, `date`, `movement_type_id`, `requested_by`, `approved_by`, `cashbox_id`, `cashbox_id_from_to`, `income`, `outcome`, `status`) VALUES
(1, '2018-12-29 15:38:47', 3, 5, 5, 7, NULL, 10000, 0, 2),
(2, '2018-12-29 15:39:50', 3, 5, 5, 7, 0, 50000, 0, 2),
(3, '2018-12-28 23:00:00', 6, 6, 6, 7, 0, 0, 400, 2),
(4, '2019-02-24 23:00:00', 6, 6, 6, 7, 0, 0, 200, 2),
(5, '2019-03-22 23:00:00', 6, 6, 6, 7, 0, 0, 700, 2),
(6, '2019-05-15 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(7, '2019-06-16 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(8, '2019-06-30 23:00:00', 6, 6, 6, 7, 0, 0, 400, 2),
(9, '2019-07-11 23:00:00', 6, 6, 6, 7, 0, 0, 1300, 2),
(10, '2019-08-13 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(11, '2019-09-27 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(12, '2019-10-08 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(13, '2019-10-18 23:00:00', 6, 6, 6, 7, 0, 0, 1400, 2),
(14, '2019-10-18 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(15, '2019-11-15 23:00:00', 6, 6, 6, 7, 0, 0, 3000, 2),
(16, '2019-11-17 23:00:00', 6, 6, 6, 7, 0, 0, 600, 2),
(17, '2019-11-18 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(18, '2019-11-19 23:00:00', 6, 6, 6, 7, 0, 0, 1200, 2),
(19, '2019-12-21 23:00:00', 6, 6, 6, 7, 0, 0, 900, 2),
(20, '2020-01-05 23:00:00', 6, 6, 6, 7, 0, 0, 400, 2),
(21, '2020-01-27 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(22, '2020-01-31 23:00:00', 6, 6, 6, 7, 0, 0, 300, 2),
(23, '2020-02-13 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(24, '2020-02-17 23:00:00', 6, 6, 6, 7, 0, 0, 600, 2),
(25, '2020-02-18 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(26, '2020-02-25 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(27, '2020-02-25 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(28, '2020-02-25 23:00:00', 6, 6, 6, 7, 0, 0, 1300, 2),
(29, '2020-02-27 23:00:00', 6, 6, 6, 7, 0, 0, 1666.66, 2),
(30, '2020-02-27 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(31, '2020-03-02 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(32, '2020-03-15 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(33, '2020-04-13 23:00:00', 6, 6, 6, 7, 0, 0, 600, 2),
(34, '2020-04-29 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(35, '2020-05-05 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(36, '2020-05-10 23:00:00', 6, 6, 6, 7, 0, 0, 3000, 2),
(37, '2020-05-12 23:00:00', 6, 6, 6, 7, 0, 0, 1500, 2),
(38, '2020-05-15 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(39, '2020-05-17 23:00:00', 6, 6, 6, 7, 0, 0, 600, 2),
(40, '2020-05-18 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(41, '2020-05-19 23:00:00', 6, 6, 6, 7, 0, 0, 1000, 2),
(42, '2020-05-19 23:00:00', 6, 6, 6, 7, 0, 0, 2500, 2),
(43, '2020-05-22 23:00:00', 6, 6, 6, 7, 0, 0, 700, 2),
(44, '2020-05-22 23:00:00', 6, 6, 6, 7, 0, 0, 1500, 2),
(45, '2020-05-27 23:00:00', 6, 6, 6, 7, 0, 0, 500, 2),
(46, '2020-05-29 23:00:00', 6, 6, 6, 7, 0, 0, 2000, 2),
(47, '2020-06-05 23:00:00', 6, 6, 6, 7, 0, 0, 2500, 2),
(48, '2018-12-29 23:00:00', 7, 6, 6, 7, 0, 260, 0, 2),
(49, '2019-02-25 23:00:00', 7, 6, 6, 7, 0, 140, 0, 2),
(50, '2019-03-23 23:00:00', 7, 6, 6, 7, 0, 685, 0, 2),
(51, '2019-05-16 23:00:00', 7, 6, 6, 7, 0, 1245, 0, 2),
(52, '2019-06-17 23:00:00', 7, 6, 6, 7, 0, 100, 0, 2),
(53, '2019-07-01 23:00:00', 7, 6, 6, 7, 0, 191, 0, 2),
(54, '2019-08-14 23:00:00', 7, 6, 6, 7, 0, 675, 0, 2),
(55, '2019-09-28 23:00:00', 7, 6, 6, 7, 0, 250, 0, 2),
(56, '2019-10-09 23:00:00', 7, 6, 6, 7, 0, 527, 0, 2),
(57, '2019-10-19 23:00:00', 7, 6, 6, 7, 0, 70, 0, 2),
(58, '2019-10-19 23:00:00', 7, 6, 6, 7, 0, 295, 0, 2),
(59, '2019-11-16 23:00:00', 7, 6, 6, 7, 0, 650, 0, 2),
(60, '2019-11-18 23:00:00', 7, 6, 6, 7, 0, 308, 0, 2),
(61, '2019-11-19 23:00:00', 7, 6, 6, 7, 0, 260, 0, 2),
(62, '2019-11-20 23:00:00', 7, 6, 6, 7, 0, 1270, 0, 2),
(63, '2019-12-22 23:00:00', 7, 6, 6, 7, 0, 1065, 0, 2),
(64, '2020-01-06 23:00:00', 7, 6, 6, 7, 0, 388, 0, 2),
(65, '2020-01-28 23:00:00', 7, 6, 6, 7, 0, 540, 0, 2),
(66, '2020-02-01 23:00:00', 7, 6, 6, 7, 0, 305, 0, 2),
(67, '2020-02-14 23:00:00', 7, 6, 6, 7, 0, 1150, 0, 2),
(68, '2020-02-18 23:00:00', 7, 6, 6, 7, 0, 709, 0, 2),
(69, '2020-02-19 23:00:00', 7, 6, 6, 7, 0, 1065, 0, 2),
(70, '2020-02-26 23:00:00', 7, 6, 6, 7, 0, 450, 0, 2),
(71, '2020-02-26 23:00:00', 7, 6, 6, 7, 0, 535, 0, 2),
(72, '2020-02-26 23:00:00', 7, 6, 6, 7, 0, 1180, 0, 2),
(73, '2020-02-28 23:00:00', 7, 6, 6, 7, 0, 200, 0, 2),
(74, '2020-02-28 23:00:00', 7, 6, 6, 7, 0, 630, 0, 2),
(75, '2020-03-03 23:00:00', 7, 6, 6, 7, 0, 525, 0, 2),
(76, '2020-03-16 23:00:00', 7, 6, 6, 7, 0, 650, 0, 2),
(77, '2020-04-14 23:00:00', 7, 6, 6, 7, 0, 650, 0, 2),
(78, '2020-04-30 23:00:00', 7, 6, 6, 7, 0, 1225, 0, 2),
(79, '2020-05-06 23:00:00', 7, 6, 6, 7, 0, 60, 0, 2),
(80, '2020-05-11 23:00:00', 7, 6, 6, 7, 0, 2350, 0, 2),
(81, '2020-05-13 23:00:00', 7, 6, 6, 7, 0, 1270, 0, 2),
(82, '2020-05-16 23:00:00', 7, 6, 6, 7, 0, 160, 0, 2),
(83, '2020-05-18 23:00:00', 7, 6, 6, 7, 0, 480, 0, 2),
(84, '2020-05-19 23:00:00', 7, 6, 6, 7, 0, 300, 0, 2),
(85, '2020-05-20 23:00:00', 7, 6, 6, 7, 0, 420, 0, 2),
(86, '2020-05-20 23:00:00', 7, 6, 6, 7, 0, 620, 0, 2),
(87, '2020-05-23 23:00:00', 7, 6, 6, 7, 0, 85, 0, 2),
(88, '2020-05-23 23:00:00', 7, 6, 6, 7, 0, 750, 0, 2),
(89, '2020-05-28 23:00:00', 7, 6, 6, 7, 0, 120, 0, 2),
(90, '2020-05-30 23:00:00', 7, 6, 6, 7, 0, 700, 0, 2),
(91, '2020-06-10 20:19:44', 7, 6, NULL, 7, NULL, 30, 0, 2),
(92, '2020-06-10 20:36:44', 7, 6, NULL, 7, NULL, 30, 0, 2),
(93, '2020-06-10 20:43:35', 7, 6, NULL, 7, NULL, 50, 0, 2),
(94, '2020-06-10 20:50:14', 7, 6, NULL, 7, NULL, 60, 0, 2),
(95, '2020-06-10 20:52:41', 7, 6, NULL, 7, NULL, 75, 0, 2),
(96, '2020-06-10 20:54:16', 7, 6, NULL, 7, NULL, 250, 0, 2),
(97, '2020-06-10 20:55:01', 7, 6, NULL, 7, NULL, 200, 0, 2),
(98, '2020-06-11 15:17:08', 3, 1, 1, 11, 0, 10000000, 0, 2),
(99, '2020-06-12 21:55:25', 7, 6, NULL, 7, NULL, 30, 0, 2),
(100, '2020-06-12 21:57:43', 7, 6, NULL, 7, NULL, 30, 0, 2),
(101, '2020-06-12 22:00:28', 7, 6, NULL, 7, NULL, 60, 0, 2),
(102, '2020-06-12 22:02:26', 7, 6, NULL, 7, NULL, 80, 0, 2),
(103, '2020-06-12 22:04:28', 7, 6, NULL, 7, NULL, 200, 0, 2),
(104, '2020-06-12 22:04:58', 7, 6, NULL, 7, NULL, 200, 0, 2),
(105, '2020-06-12 23:27:56', 1, 5, 5, 7, NULL, 0, 610, 2),
(106, '2020-06-12 23:28:15', 1, 5, 5, 7, NULL, 0, 37316, 2),
(107, '2020-08-25 22:38:57', 6, 9, 9, 11, NULL, 0, 100, 2),
(108, '2020-08-25 22:43:00', 6, 9, 9, 11, NULL, 0, 100, 2),
(109, '2020-08-26 11:35:14', 7, 9, NULL, 11, NULL, 3, 0, 2),
(110, '2020-08-26 11:41:35', 16, 9, 1, 11, NULL, 0, 10, 2),
(111, '2020-08-26 21:36:16', 6, 9, 9, 11, NULL, 0, 100, 2),
(112, '2020-08-26 21:56:14', 6, 9, 9, 11, NULL, 0, 100, 2),
(113, '2020-08-26 22:10:45', 6, 9, 9, 11, NULL, 0, 100, 2),
(114, '2020-08-26 22:10:53', 6, 9, 9, 11, NULL, 0, 100, 2),
(115, '2020-08-26 22:11:28', 6, 9, 9, 11, NULL, 0, 100, 2),
(116, '2020-08-26 22:11:33', 6, 9, 9, 11, NULL, 0, 100, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movement_types`
--

DROP TABLE IF EXISTS `movement_types`;
CREATE TABLE IF NOT EXISTS `movement_types` (
  `movement_type_id` int(11) NOT NULL AUTO_INCREMENT,
  `movement_type_description` varchar(50) COLLATE utf8_bin NOT NULL,
  `movement_max_amount` float NOT NULL,
  `module` varchar(15) COLLATE utf8_bin NOT NULL,
  `can_create` varchar(128) COLLATE utf8_bin NOT NULL,
  `status` int(11) NOT NULL,
  PRIMARY KEY (`movement_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `movement_types`
--

INSERT INTO `movement_types` (`movement_type_id`, `movement_type_description`, `movement_max_amount`, `module`, `can_create`, `status`) VALUES
(1, 'Reajuste por error de saldo', 1000000000, 'cashbox', 'secretary', 0),
(2, 'Retiro de utilidad', 5000000, 'request', 'associate', 0),
(3, 'Inversi&oacute;n inicial', 1000000000, 'cashbox', 'secretary', 0),
(4, 'Transferencia a caja', 0, '', '', 0),
(5, 'Transferencia desde caja', 0, '', '', 0),
(6, 'Pr&eacute;stamo', 0, '', '', 0),
(7, 'Pago recibido', 0, '', '', 0),
(8, 'Tanqueo de veh&iacute;culo', 20, 'request', 'collector', 0),
(9, 'Reparaci&oacute;n leve de veh&iacute;culo', 100, 'request', 'collector', 0),
(10, 'Papeleria', 500, 'request', 'collector', 0),
(11, 'Refrigerio', 10, 'request', 'collector', 0),
(12, 'Inversion en ruta (egreso)', 0, '', '', 0),
(13, 'Inversion en ruta (ingreso)', 0, '', '', 0),
(14, 'PrÃ©stamo cancelado', 1000000000, 'loan', 'secretary', 0),
(15, 'Compra de moto', 10000, 'request', 'collector', 0),
(16, 'Gastos varios', 10000, 'request', 'collector', 0),
(17, 'Alquiler de casa', 10000, 'request', 'collector', 0),
(18, 'Salario ayudante', 1000, 'request', 'collector', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `role_id` int(11) NOT NULL AUTO_INCREMENT,
  `role_name` varchar(25) COLLATE utf8_bin DEFAULT NULL,
  `role_description` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `default_path` varchar(25) COLLATE utf8_bin NOT NULL,
  `role_icon` varchar(15) COLLATE utf8_bin NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`, `role_description`, `default_path`, `role_icon`, `status`) VALUES
(1, 'devel', 'Development', 'users', 'fa-unlock-alt', 2),
(2, 'sysadmin', 'Sistemas', 'users', 'fa-wrench', 2),
(3, 'accountant', 'Contabilidad', 'users', 'fa-th-list', 2),
(4, 'supervisor', 'Supervisor', 'users', 'fa-briefcase', 2),
(10, 'worker', 'Trabajador', 'users', 'fa-folder', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `shifts`
--

DROP TABLE IF EXISTS `shifts`;
CREATE TABLE IF NOT EXISTS `shifts` (
  `shift_id` int(11) NOT NULL AUTO_INCREMENT,
  `day` date NOT NULL,
  `worker_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `seccion` int(11) NOT NULL,
  `lote` int(11) NOT NULL,
  `mesa` int(11) NOT NULL,
  `labor` char(1) COLLATE utf8_bin NOT NULL,
  `llena` char(1) COLLATE utf8_bin NOT NULL,
  `cantidad_ingresada` varchar(50) COLLATE utf8_bin NOT NULL,
  `cantidad_unidades` int(11) DEFAULT NULL,
  `precio_unidad` float NOT NULL,
  `observations` varchar(128) COLLATE utf8_bin NOT NULL,
  `status` int(1) NOT NULL,
  PRIMARY KEY (`shift_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `shifts`
--

INSERT INTO `shifts` (`shift_id`, `day`, `worker_id`, `job_id`, `seccion`, `lote`, `mesa`, `labor`, `llena`, `cantidad_ingresada`, `cantidad_unidades`, `precio_unidad`, `observations`, `status`) VALUES
(1, '2021-07-10', 3, 1, 1, 1, 1, 'S', 'B', '5*10', 50, 25, 'Mesa completa', 4),
(2, '2021-07-22', 3, 2, 1, 1, 4, 'T', 'M', '4*10+8', 48, 30, 'Sin materas', 4),
(3, '2021-07-22', 4, 2, 1, 1, 2, 'T', 'M', '3*10+9', 39, 30, '', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `status_descriptions`
--

DROP TABLE IF EXISTS `status_descriptions`;
CREATE TABLE IF NOT EXISTS `status_descriptions` (
  `status` int(11) NOT NULL,
  `description` varchar(25) COLLATE utf8_bin NOT NULL,
  `module` varchar(15) COLLATE utf8_bin NOT NULL,
  `icon` varchar(25) COLLATE utf8_bin NOT NULL,
  `class` varchar(10) COLLATE utf8_bin NOT NULL,
  `title` varchar(25) COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `status_descriptions`
--

INSERT INTO `status_descriptions` (`status`, `description`, `module`, `icon`, `class`, `title`) VALUES
(0, 'Bloqueado', 'all', 'fa-lock', 'inactive', 'Registro inalterable'),
(1, 'Deshablitado', 'all', 'fa-ban', 'disabled', 'Registro deshabilitado'),
(2, 'Activo', 'all', 'fa-check-circle', 'enabled', 'Registro activo'),
(3, 'Alerta', 'all', 'fa-exclamation-triangle', 'warning', 'Registro en alerta'),
(4, 'Ruta abierta', '', 'fa-play-circle', 'opened', 'Ruta abierta'),
(5, 'Ruta cerrada', '', 'fa-stop-circle', 'closed', 'Ruta cerrada'),
(6, 'Solicitud pendiente', '', 'fa-exclamation-triangle', 'warning', 'Solicitud pendiente'),
(7, 'Solicitud cancelada', '', 'fa-times-circle', 'inactive', 'Solicitud cancelada'),
(8, 'Solicitud rechazada', '', 'fa-ban', 'disabled', 'Solicitud rechazada'),
(9, 'Solicitud aprobada', '', 'fa-check-circle', 'enabled', 'Solicitud aprobada'),
(10, 'Pago pendiente', '', 'fa-exclamation-triangle', 'warning', 'Pago pendiente'),
(11, 'Pago atrasado', '', 'fa-check-circle', 'disabled', 'Pago atrasado'),
(12, 'Pago recibido', '', 'fa-check-circle', 'enabled', 'Pago recibido'),
(13, 'Pago a revisar', '', 'fa-exclamation-triangle', 'disabled', 'Pago a revisar'),
(14, 'PrÃƒÂ©stamo por aprobar', '', 'fa-exclamation-triangle', 'warning', 'PrÃƒÂ©stamo por aprobar'),
(15, 'PrÃƒÂ©stamo en curso', '', 'fa-exclamation-triangle', 'approved', 'PrÃƒÂ©stamo en curso'),
(16, 'PrÃƒÂ©stamo denegado', '', 'fa-times-circle', 'rejected', 'PrÃƒÂ©stamo denegado'),
(17, 'PrÃƒÂ©stamo pagado', '', 'fa-check-circle', 'completed', 'PrÃƒÂ©stamo pagado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_accounts`
--

DROP TABLE IF EXISTS `user_accounts`;
CREATE TABLE IF NOT EXISTS `user_accounts` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(25) COLLATE utf8_bin NOT NULL,
  `password` char(255) COLLATE utf8_bin NOT NULL,
  `user_data_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `user_accounts`
--

INSERT INTO `user_accounts` (`user_id`, `username`, `password`, `user_data_id`, `role_id`, `status`) VALUES
(1, 'ludiaros', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 1, 1, 2),
(2, 'david', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 2, 2, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_data`
--

DROP TABLE IF EXISTS `user_data`;
CREATE TABLE IF NOT EXISTS `user_data` (
  `user_data_id` int(11) NOT NULL AUTO_INCREMENT,
  `document_type` char(4) COLLATE utf8_bin NOT NULL,
  `document_number` varchar(15) COLLATE utf8_bin NOT NULL,
  `name` varchar(50) COLLATE utf8_bin NOT NULL,
  `alias` varchar(25) COLLATE utf8_bin NOT NULL DEFAULT '',
  `photo` varchar(100) COLLATE utf8_bin NOT NULL DEFAULT '',
  `phones` varchar(50) COLLATE utf8_bin NOT NULL,
  `email` varchar(50) COLLATE utf8_bin NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`user_data_id`),
  UNIQUE KEY `document_type` (`document_type`,`document_number`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `user_data`
--

INSERT INTO `user_data` (`user_data_id`, `document_type`, `document_number`, `name`, `alias`, `photo`, `phones`, `email`, `created_by`, `creation_date`, `status`) VALUES
(1, 'C.C.', '123456', 'Luis D. Arias', 'LuDi', '', '1112223344', 'prestamas@psi.co', 1, '0000-00-00 00:00:00', 2),
(2, 'C.C.', '10011001', 'David', 'David', '', '', '', 1, '2021-07-22 00:00:00', 2),
(3, 'C.C.', '1000100100', 'Maria Osorio', 'maria', '', '1000', '', 1, '2021-07-22 19:08:19', 2),
(4, 'C.C.', '1000100102', 'Vivi Álvarez', 'Vivi', '', '1001', '', 1, '2021-07-20 15:23:13', 2);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
