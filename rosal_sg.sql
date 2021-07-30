-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 29-07-2021 a las 22:15:06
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
CREATE DATABASE IF NOT EXISTS `rosal_sg` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin;
USE `rosal_sg`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `job_id` int(11) NOT NULL AUTO_INCREMENT,
  `internal_code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `job_description` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `price` float NOT NULL,
  PRIMARY KEY (`job_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `jobs`
--

INSERT INTO `jobs` (`job_id`, `internal_code`, `job_description`, `price`) VALUES
(1, 'LG', 'Otras labores', 0),
(7, 'TM5L', 'Trasplante a maceta 5L', 150),
(8, 'TM10L', 'Trasplante a maceta 10L', 150),
(9, 'TM15L', 'Trasplante a maceta 15L', 170),
(10, 'TM20L', 'Trasplante a maceta 20L', 170),
(11, 'TM40L', 'Trasplante a maceta 40L', 250),
(12, 'SBT0408', 'Siembra bolsa 4x8', 100),
(13, 'SBT0608', 'Siembra bolsa 6x8', 100),
(14, 'SBT0808', 'Siembra bolsa 8x8', 100),
(15, 'SBT1010', 'Siembra bolsa 10x10', 120),
(16, 'SBT1210', 'Siembra bolsa 12x10', 150),
(17, 'SBT1414', 'Siembra bolsa 14x14', 150),
(18, 'SBT1614', 'Siembra bolsa 16x14', 150),
(19, 'SBT1818', 'Siembra bolsa 18x18', 200),
(20, 'SBT2020', 'Siembra bolsa 20x20', 200);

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `modules`
--

INSERT INTO `modules` (`module_id`, `module`, `path`, `file`, `icon`, `shortname`, `name`, `description`, `access_to`, `visible_to`) VALUES
(1, 'permissions', 'permissions', 'Controllers/Permissions.php', 'fa-lock', 'Permisos', 'Permisos', '', 'devel,sysadmin', 'devel,sysadmin'),
(2, 'users', 'users', 'Controllers/Users.php', 'fa-users', 'Usuarios', 'Usuarios', '', 'devel,sysadmin', 'devel,sysadmin'),
(3, 'workers', 'workers', 'Controllers/Workers.php', 'fa-hard-hat', 'Trabajadores', 'Trabajadores', '', 'devel,sysadmin', 'devel,sysadmin'),
(4, 'supplies', 'supplies', 'Controllers/Supplies.php', 'fa-toolbox', 'Insumos', 'Insumos', '', 'devel,supervisor,sysadmin', 'devel,supervisor,sysadmin'),
(5, 'plants', 'plants', 'Controllers/Plants.php', 'fa-seedling', 'Plantas', 'Plantas', '', 'devel,sysadmin', 'devel,sysadmin'),
(6, 'tasks', 'tasks', 'Controllers/Tasks.php', 'fa-tasks', 'Planillas', 'Planillas', '', 'devel,supervisor', 'devel,supervisor'),
(7, 'reports', 'reports', 'Controllers/Reports.php', 'fa-chart-bar', 'Reportes', 'Reportes', '', 'devel,supervisor', 'devel,supervisor'),
(8, 'payroll', 'payroll', 'Controllers/Payroll.php', 'fa-file-invoice-dollar', 'Nómina', 'Nómina', '', 'devel,accountant', 'devel,accountant');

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
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `module_actions`
--

INSERT INTO `module_actions` (`action_id`, `module_id`, `action`, `action_path`, `action_icon`, `action_class`, `action_title`, `type`, `if_status`, `action_access_to`) VALUES
(1, 1, 'enable', '', '', '', '', 'global', '', 'devel'),
(2, 1, 'disable', '', '', '', '', 'global', '', 'devel'),
(3, 2, 'add', 'return $path.\'/add/user\';', 'fa-user-plus', 'action global add', 'Nuevo usuario', 'global', '', 'devel,sysadmin'),
(4, 2, 'edit', 'return $path.\'/edit/\'.$user[\'user_data_id\'];', 'fa-edit', 'action card edit', 'Editar usuario', 'card', '1,2,3', 'devel,sysadmin'),
(5, 2, 'enable', 'return $path.\'/enable/\'.$user[\'user_data_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar cuenta de usuario', 'card', '1', 'devel,sysadmin'),
(6, 2, 'disable', 'return $path.\'/disable/\'.$user[\'user_data_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar cuenta de usuario', 'card', '2', 'devel,sysadmin'),
(7, 2, 'view', 'return $path.\'/view/\'.$user[\'user_data_id\'];', 'fa-eye', 'action card view', 'Ver datos de usuario', 'card', '0,1,2,3', 'devel,sysadmin'),
(8, 3, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action global add', 'Nuevo trabajador', 'global', '', 'devel,sysadmin'),
(9, 3, 'edit', 'return $path.\'/edit/\'.$worker[\'user_data_id\'];', 'fa-edit', 'action card edit', 'Editar datos de trabajador', 'card', '1,2,3', 'devel,sysadmin'),
(10, 3, 'enable', 'return $path.\'/enable/\'.$worker[\'user_data_id\'];', 'fa-unlock', 'action card unlock', 'Deshabilitar datos de trabajador', 'card', '1', 'devel,sysadmin'),
(11, 3, 'disable', 'return $path.\'/disable/\'.$worker[\'user_data_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar datos de trabajador', 'card', '2', 'devel,sysadmin'),
(12, 3, 'view', 'return $path.\'/view/\'.$worker[\'user_data_id\'];', 'fa-eye', 'action card view', 'Ver datos de trabajador', 'card', '1,2,3', 'devel,sysadmin'),
(13, 5, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action global add', 'Nuevo trabajador', 'global', '', 'devel,sysadmin'),
(14, 5, 'enable', 'return $path.\'/enable/\'.$plant[\'plant_id\'];', 'fa-unlock', 'action card unlock', 'Habilitar cuenta de usuario', 'card', '0', 'devel'),
(15, 5, 'disable', 'return $path.\'/disable/\'.$plant[\'plant_id\'];', 'fa-lock', 'action card lock', 'Deshabilitar cuenta de usuario', 'card', '0', 'devel'),
(16, 5, 'view', 'return $path.\'/view/\'.$plant[\'plant_id\'];', 'fa-eye', 'action card view', 'Ver datos de trabajador', 'card', '1,2,3', 'devel,sysadmin'),
(17, 6, 'add', 'return $path.\'/add\';', 'fa-stopwatch', 'action global add', 'Nuevo registro de destajo', 'global', '', 'devel,supervisor'),
(18, 6, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Configurar labores', 'global', '', 'devel,supervisor'),
(19, 6, 'edit', 'return $path.\'/edit/\'.$task[\'task_id\'];', 'fa-edit', 'action table edit', 'Editar registro de destajo', 'card', '4', 'devel,supervisor'),
(20, 6, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro', 'card', '4', 'devel,supervisor'),
(21, 7, 'pdf', 'return $path.\'/pdf\';', 'fa-file-pdf', 'action global pdf', 'Exportar a PDF', 'global', '', 'devel,supervisor'),
(22, 7, 'xls', 'return $path.\'/xls\';', 'fa-file-excel', 'action global xls', 'Exportar a hoja de cálculo', 'global', '', 'devel,supervisor'),
(23, 7, 'view', 'return $path.\'/view/\'.$task[\'task_id\'];', 'fa-eye', 'action table view', 'Ver registro de destajo', 'card', '4,5,6', 'devel,supervisor'),
(24, 8, 'liquidate', 'return $path.\'/liquidate\';', 'fa-money-check-alt', 'action global liquidate', 'Generar nómina', 'global', '', 'devel,accountant'),
(25, 8, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action global settings', 'Ajustes de nómina', 'global', '', 'devel,accountant'),
(26, 8, 'edit', 'return $path.\'/edit/\'.$liquidation[\'user_data_id\'];', 'fa-edit', 'action table edit', 'Editar nómina de empleado', 'card', '0', 'devel'),
(27, 8, 'view', 'return $path.\'/view/\'.$liquidation[\'user_data_id\'];', 'fa-eye', 'action table view', 'Ver resumen de liquidación', 'card', '1', 'devel,accountant');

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
-- Estructura de tabla para la tabla `payroll_others`
--

DROP TABLE IF EXISTS `payroll_others`;
CREATE TABLE IF NOT EXISTS `payroll_others` (
  `parameter_id` int(11) NOT NULL AUTO_INCREMENT,
  `worker_id` int(11) NOT NULL,
  `day` date NOT NULL,
  `parameter_description` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `value` float NOT NULL,
  `modifier` tinyint(4) NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` smallint(6) NOT NULL,
  PRIMARY KEY (`parameter_id`),
  UNIQUE KEY `worker_id` (`worker_id`,`parameter_description`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `payroll_others`
--

INSERT INTO `payroll_others` (`parameter_id`, `worker_id`, `day`, `parameter_description`, `value`, `modifier`, `created_by`, `creation_date`, `status`) VALUES
(1, 9, '2021-07-29', 'Reajuste', 148550, -1, 1, '2021-07-29 21:32:11', 7),
(2, 11, '2021-07-29', 'Reajuste', 23300, 1, 1, '2021-07-29 21:32:11', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payroll_parameters`
--

DROP TABLE IF EXISTS `payroll_parameters`;
CREATE TABLE IF NOT EXISTS `payroll_parameters` (
  `parameter_id` int(11) NOT NULL AUTO_INCREMENT,
  `parameter_description` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `value` float NOT NULL,
  `modifier` tinyint(4) NOT NULL,
  `status` smallint(6) NOT NULL,
  PRIMARY KEY (`parameter_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `payroll_parameters`
--

INSERT INTO `payroll_parameters` (`parameter_id`, `parameter_description`, `value`, `modifier`, `status`) VALUES
(1, 'Consignación banco', 471000, -1, 7),
(2, 'Seguridad social', 62000, -1, 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plants`
--

DROP TABLE IF EXISTS `plants`;
CREATE TABLE IF NOT EXISTS `plants` (
  `plant_id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(50) COLLATE utf8_bin NOT NULL,
  `scientific_name` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `common_name` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `photo` varchar(50) COLLATE utf8_bin NOT NULL,
  `comments` varchar(50) COLLATE utf8_bin NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` smallint(11) NOT NULL,
  PRIMARY KEY (`plant_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `plants`
--

INSERT INTO `plants` (`plant_id`, `category`, `scientific_name`, `common_name`, `photo`, `comments`, `created_by`, `creation_date`, `status`) VALUES
(1, '', '', '- Sin definir -', '', '', 0, '0000-00-00 00:00:00', 2),
(2, 'Planta de interior', 'Anthurium andreanum', 'Anturio rojo', 'uploads/flores-de-anthurium-andreanum.jpg', '', 0, '0000-00-00 00:00:00', 2),
(3, 'Planta de interior', 'Cordyline Australis', 'Cinta', 'uploads/L76UYHYCLLOQWMJW3Q5ZSAFY5M.webp', '', 0, '0000-00-00 00:00:00', 2),
(4, 'Planta de exterior', 'Cyclamen persicum', 'Violeta alpina', 'uploads/violeta_alpina.jpg', '', 0, '0000-00-00 00:00:00', 2),
(5, 'Arbusto', 'Plumeria alba', 'Amancayo', 'uploads/Amancayo.jpg', '', 0, '0000-00-00 00:00:00', 2),
(7, 'Planta de exterior', 'Mirabilis jalapa', 'Clavellina', 'uploads/941188231aefe401b4bf5a3241229b42.jpg', '', 0, '0000-00-00 00:00:00', 2),
(8, 'Planta de exterior', 'Primula acaulis', 'Primavera', 'uploads/primula.jpg', '', 0, '0000-00-00 00:00:00', 2),
(9, 'Arbusto', 'Schefflera arboricola', 'Cheflera enana', 'uploads/5959cheflera.jpg', '', 1, '2021-07-29 20:21:58', 2);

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
(3, 'accountant', 'Contabilidad', 'payroll', 'fa-th-list', 2),
(4, 'supervisor', 'Supervisor', 'tasks', 'fa-search', 2),
(10, 'worker', 'Trabajador', 'reports', 'fa-hard-hat', 2);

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
(0, 'Bloqueado', 'users,workers', 'fa-lock', '', 'Registro inalterable'),
(1, 'Inactivo', 'users,workers', 'fa-ban', 'disabled', 'Registro inactivo'),
(2, 'Activo', 'users,workers', 'fa-check-circle', 'enabled', 'Registro activo'),
(3, 'Alerta', 'users,workers', 'fa-exclamation-triangle', 'warning', 'Registro en alerta'),
(4, 'Labor ingresada', 'tasks', 'fa-exclamation-triangle', 'warning', 'Ruta abierta'),
(5, 'Labor liquidada', 'tasks', 'fa-play-circle', 'enabled', 'Solicitud pendiente'),
(7, 'Parámetro fijo', 'parameters', 'fa-check-circle', 'enabled', 'Parámetro nómina fijo'),
(8, 'Parámetro temporal', 'parameters', 'fa-clock', 'warning', 'Parámetro nómina temporal'),
(9, 'Parámetro inactivo', 'parameters', 'fa-ban', 'inactive', 'Parámetro nómina inactivo'),
(10, 'Pago pendiente', '', 'fa-exclamation-triangle', 'warning', 'Pago pendiente'),
(11, 'Pago atrasado', '', 'fa-check-circle', 'disabled', 'Pago atrasado'),
(12, 'Pago recibido', '', 'fa-check-circle', 'enabled', 'Pago recibido'),
(13, 'Pago a revisar', '', 'fa-exclamation-triangle', 'disabled', 'Pago a revisar');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tasks`
--

DROP TABLE IF EXISTS `tasks`;
CREATE TABLE IF NOT EXISTS `tasks` (
  `task_id` int(11) NOT NULL AUTO_INCREMENT,
  `day` date NOT NULL,
  `worker_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `plant_id` int(11) NOT NULL,
  `seccion` int(11) NOT NULL,
  `lote` int(11) NOT NULL,
  `mesa` int(11) NOT NULL,
  `cantidad_ingresada` varchar(50) COLLATE utf8_bin NOT NULL,
  `cantidad_unidades` float NOT NULL,
  `precio_unidad` float NOT NULL,
  `observations` varchar(128) COLLATE utf8_bin NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `update_date` datetime DEFAULT NULL,
  `status` int(1) NOT NULL,
  PRIMARY KEY (`task_id`)
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `tasks`
--

INSERT INTO `tasks` (`task_id`, `day`, `worker_id`, `job_id`, `plant_id`, `seccion`, `lote`, `mesa`, `cantidad_ingresada`, `cantidad_unidades`, `precio_unidad`, `observations`, `created_by`, `creation_date`, `update_date`, `status`) VALUES
(1, '2021-07-19', 5, 12, 2, 1, 1, 1, '8*50+32', 432, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 20:55:22', 4),
(2, '2021-07-19', 6, 12, 2, 1, 1, 2, '8*50+48', 448, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:08:48', 4),
(3, '2021-07-19', 7, 12, 2, 1, 1, 3, '9*50+37', 487, 150, '', 1, '2021-07-22 09:12:34', '2021-07-29 21:07:22', 4),
(4, '2021-07-19', 8, 12, 2, 1, 1, 4, '9*50+27', 477, 100, '', 1, '2021-07-22 09:13:24', NULL, 4),
(5, '2021-07-19', 9, 8, 2, 1, 1, 5, '8*50+39', 439, 150, '', 1, '2021-07-22 09:14:16', '2021-07-29 21:32:11', 5),
(6, '2021-07-19', 10, 8, 2, 1, 1, 6, '9*50+46', 496, 150, '', 1, '2021-07-22 09:15:12', NULL, 4),
(7, '2021-07-19', 11, 2, 2, 1, 1, 7, '9*50+20', 470, 150, '', 1, '2021-07-22 09:16:12', '2021-07-29 21:32:11', 5),
(8, '2021-07-19', 12, 2, 2, 1, 1, 8, '8*50+30', 430, 150, '', 1, '2021-07-22 09:17:24', NULL, 4),
(9, '2021-07-19', 13, 12, 3, 1, 2, 1, '9*50+48', 498, 100, '', 1, '2021-07-23 09:17:05', NULL, 4),
(10, '2021-07-19', 14, 12, 3, 1, 2, 2, '8*50+40', 440, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(11, '2021-07-19', 15, 12, 3, 1, 2, 3, '9*50+43', 493, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(12, '2021-07-19', 16, 12, 3, 1, 2, 4, '8*50+12', 412, 100, '', 1, '2021-07-23 09:20:25', NULL, 4),
(13, '2021-07-20', 5, 8, 3, 1, 2, 5, '8*50+49', 449, 150, '', 1, '2021-07-23 09:21:31', '2021-07-29 20:55:22', 4),
(14, '2021-07-20', 6, 8, 3, 1, 2, 6, '9*50+34', 484, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 21:08:48', 4),
(15, '2021-07-20', 7, 2, 3, 1, 2, 7, '9*50+3', 453, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:07:22', 4),
(16, '2021-07-20', 8, 2, 3, 1, 2, 8, '9*50+1', 451, 150, '', 1, '2021-07-22 09:12:34', NULL, 4),
(17, '2021-07-20', 9, 12, 4, 1, 3, 1, '9*50+44', 494, 100, '', 1, '2021-07-22 09:13:24', '2021-07-29 21:32:11', 5),
(18, '2021-07-20', 10, 12, 4, 1, 3, 2, '9*50+31', 481, 150, '', 1, '2021-07-23 09:22:21', NULL, 4),
(19, '2021-07-20', 11, 12, 4, 1, 3, 3, '8*50+43', 443, 150, '', 1, '2021-07-23 09:23:11', '2021-07-29 21:32:11', 5),
(20, '2021-07-20', 12, 12, 4, 1, 3, 4, '9*50+44', 494, 150, '', 1, '2021-07-23 09:24:52', NULL, 4),
(21, '2021-07-20', 13, 8, 4, 1, 3, 5, '9*50+2', 452, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(22, '2021-07-20', 14, 8, 4, 1, 3, 6, '8*50+45', 445, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(23, '2021-07-20', 15, 2, 4, 1, 3, 7, '9*50+46', 496, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(24, '2021-07-20', 16, 2, 4, 1, 3, 8, '8*50+28', 428, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(25, '2021-07-20', 6, 8, 3, 1, 2, 6, '-4', -4, 150, 'Reposicion de plantas muertas por mal trasplante', 1, '2021-07-22 09:18:24', '2021-07-29 21:08:48', 4),
(26, '2021-07-20', 10, 8, 5, 1, 1, 6, '-2', -2, 150, 'Reposicion de plantas muertas por mal trasplante', 1, '2021-07-22 09:18:24', NULL, 4),
(27, '2021-07-21', 5, 8, 3, 1, 2, 5, '9*50+21', 471, 150, '', 1, '2021-07-23 09:21:31', '2021-07-29 20:55:22', 4),
(28, '2021-07-21', 6, 8, 3, 1, 2, 6, '8*50+48', 448, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 21:08:48', 4),
(29, '2021-07-21', 7, 2, 3, 1, 2, 7, '8*50+23', 423, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:07:22', 4),
(30, '2021-07-21', 8, 2, 3, 1, 2, 8, '9*50+4', 454, 150, '', 1, '2021-07-22 09:12:34', NULL, 4),
(31, '2021-07-21', 9, 12, 4, 1, 3, 1, '9*50+33', 483, 100, '', 1, '2021-07-22 09:13:24', '2021-07-29 21:32:11', 5),
(32, '2021-07-21', 10, 12, 4, 1, 3, 2, '9*50+46', 496, 150, '', 1, '2021-07-23 09:22:21', NULL, 4),
(33, '2021-07-21', 11, 12, 4, 1, 3, 3, '9*50+26', 476, 150, '', 1, '2021-07-23 09:23:11', '2021-07-29 21:32:11', 5),
(34, '2021-07-21', 12, 12, 4, 1, 3, 4, '9*50+33', 483, 150, '', 1, '2021-07-23 09:24:52', NULL, 4),
(35, '2021-07-21', 13, 8, 4, 1, 3, 5, '8*50+2', 402, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(36, '2021-07-21', 14, 8, 4, 1, 3, 6, '8*50+45', 445, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(37, '2021-07-21', 15, 2, 4, 1, 3, 7, '8*50+38', 438, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(38, '2021-07-21', 16, 2, 4, 1, 3, 8, '8*50+20', 420, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(39, '2021-07-22', 5, 8, 3, 1, 2, 5, '8*50+45', 445, 150, '', 1, '2021-07-23 09:21:31', '2021-07-29 20:55:22', 4),
(40, '2021-07-22', 6, 8, 3, 1, 2, 6, '8*50+21', 421, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 21:08:48', 4),
(41, '2021-07-22', 7, 2, 3, 1, 2, 7, '9*50+46', 496, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:07:22', 4),
(42, '2021-07-22', 8, 2, 3, 1, 2, 8, '8*50+37', 437, 150, '', 1, '2021-07-22 09:12:34', NULL, 4),
(43, '2021-07-22', 9, 12, 4, 1, 3, 1, '8*50+44', 444, 100, '', 1, '2021-07-22 09:13:24', '2021-07-29 21:32:11', 5),
(44, '2021-07-22', 10, 12, 4, 1, 3, 2, '8*50+3', 403, 150, '', 1, '2021-07-23 09:22:21', NULL, 4),
(45, '2021-07-22', 11, 12, 4, 1, 3, 3, '9*50+19', 469, 150, '', 1, '2021-07-23 09:23:11', '2021-07-29 21:32:11', 5),
(46, '2021-07-22', 12, 12, 4, 1, 3, 4, '8*50+38', 438, 150, '', 1, '2021-07-23 09:24:52', NULL, 4),
(47, '2021-07-22', 13, 8, 4, 1, 3, 5, '8*50+14', 414, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(48, '2021-07-22', 14, 8, 4, 1, 3, 6, '8*50+28', 428, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(49, '2021-07-22', 15, 2, 4, 1, 3, 7, '8*50+4', 404, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(50, '2021-07-22', 16, 2, 4, 1, 3, 8, '8*50+37', 437, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(51, '2021-07-23', 5, 8, 3, 1, 2, 5, '8*50+11', 411, 150, '', 1, '2021-07-23 09:21:31', '2021-07-29 20:55:22', 4),
(52, '2021-07-23', 6, 8, 3, 1, 2, 6, '9*50+31', 481, 100, '', 1, '2021-07-22 09:10:11', '2021-07-29 21:08:48', 4),
(53, '2021-07-23', 7, 2, 3, 1, 2, 7, '8*50+42', 442, 150, '', 1, '2021-07-22 09:11:49', '2021-07-29 21:07:22', 4),
(54, '2021-07-23', 8, 2, 3, 1, 2, 8, '9*50+17', 467, 150, '', 1, '2021-07-22 09:12:34', NULL, 4),
(55, '2021-07-23', 9, 12, 4, 1, 3, 1, '8*50+47', 447, 100, '', 1, '2021-07-22 09:13:24', '2021-07-29 21:32:11', 5),
(56, '2021-07-23', 10, 12, 4, 1, 3, 2, '9*50+7', 457, 150, '', 1, '2021-07-23 09:22:21', NULL, 4),
(57, '2021-07-23', 11, 12, 4, 1, 3, 3, '9*50+4', 454, 150, '', 1, '2021-07-23 09:23:11', '2021-07-29 21:32:11', 5),
(58, '2021-07-23', 12, 12, 4, 1, 3, 4, '9*50+16', 466, 150, '', 1, '2021-07-23 09:24:52', NULL, 4),
(59, '2021-07-23', 13, 8, 4, 1, 3, 5, '8*50+19', 419, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(60, '2021-07-23', 14, 8, 4, 1, 3, 6, '9*50+29', 479, 150, '', 1, '2021-07-22 09:18:24', NULL, 4),
(61, '2021-07-23', 15, 2, 4, 1, 3, 7, '8*50+39', 439, 150, '', 1, '2021-07-23 09:18:45', NULL, 4),
(62, '2021-07-23', 16, 2, 4, 1, 3, 8, '9*50+25', 475, 150, '', 1, '2021-07-23 09:19:32', NULL, 4),
(63, '2021-07-26', 6, 14, 5, 1, 4, 1, '9*50+17', 467, 100, '', 1, '2021-07-28 09:50:24', '2021-07-29 21:08:48', 4),
(64, '2021-07-26', 8, 13, 5, 1, 4, 2, '9*50+42', 492, 100, '', 1, '2021-07-28 09:51:08', NULL, 4),
(65, '2021-07-26', 13, 13, 5, 1, 4, 3, '8*50+44', 444, 100, '', 1, '2021-07-28 09:51:26', NULL, 4),
(66, '2021-07-26', 7, 13, 5, 1, 4, 4, '9*50+10', 460, 100, '', 1, '2021-07-28 09:52:01', '2021-07-29 21:07:22', 4),
(67, '2021-07-26', 15, 13, 5, 1, 4, 5, '8*50+48', 448, 100, '', 1, '2021-07-28 09:52:12', NULL, 4),
(68, '2021-07-26', 12, 13, 5, 1, 4, 6, '9*50+22', 472, 100, '', 1, '2021-07-28 09:52:24', NULL, 4),
(69, '2021-07-26', 9, 13, 5, 1, 4, 7, '9*50+38', 488, 100, '', 1, '2021-07-28 09:52:33', '2021-07-29 21:32:11', 5),
(70, '2021-07-26', 10, 13, 5, 1, 4, 8, '8*50+39', 439, 100, '', 1, '2021-07-28 09:52:39', NULL, 4),
(71, '2021-07-26', 14, 8, 5, 2, 1, 1, '9*50+7', 457, 100, '', 1, '2021-07-28 09:52:46', NULL, 4),
(72, '2021-07-26', 16, 8, 5, 2, 1, 2, '8*50+31', 431, 150, '', 1, '2021-07-28 09:53:56', NULL, 4),
(73, '2021-07-26', 5, 8, 5, 2, 1, 3, '8*50+32', 432, 150, '', 1, '2021-07-28 09:55:11', '2021-07-29 20:55:22', 4),
(74, '2021-07-26', 11, 8, 5, 2, 1, 4, '9*50+27', 477, 150, '', 1, '2021-07-28 09:55:21', '2021-07-29 21:32:11', 5),
(75, '2021-07-27', 6, 13, 5, 2, 1, 5, '8*50+26', 426, 100, '', 1, '2021-07-28 09:59:35', '2021-07-29 21:08:48', 4),
(76, '2021-07-27', 8, 13, 5, 2, 1, 6, '8*50+30', 430, 100, '', 1, '2021-07-28 09:59:45', NULL, 4),
(77, '2021-07-27', 13, 13, 5, 2, 1, 7, '8*50+44', 444, 100, '', 1, '2021-07-28 09:59:51', NULL, 4),
(78, '2021-07-27', 7, 13, 5, 2, 1, 8, '8*50+17', 417, 100, '', 1, '2021-07-28 09:59:59', '2021-07-29 21:07:22', 4),
(79, '2021-07-27', 15, 13, 5, 2, 2, 1, '9*50+33', 483, 100, '', 1, '2021-07-28 10:00:13', NULL, 4),
(80, '2021-07-27', 12, 13, 5, 2, 2, 2, '9*50+21', 471, 100, '', 1, '2021-07-28 10:00:22', NULL, 4),
(81, '2021-07-27', 9, 13, 5, 2, 2, 3, '8*50+5', 405, 100, '', 1, '2021-07-28 10:00:30', '2021-07-29 21:32:11', 5),
(82, '2021-07-27', 10, 13, 5, 2, 2, 4, '8*50+17', 417, 100, '', 1, '2021-07-28 10:00:37', NULL, 4),
(83, '2021-07-27', 14, 13, 5, 2, 2, 5, '9*50+25', 475, 100, '', 1, '2021-07-28 10:00:43', NULL, 4),
(84, '2021-07-27', 16, 13, 5, 2, 2, 6, '8*50+24', 424, 100, '', 1, '2021-07-28 10:00:49', NULL, 4),
(85, '2021-07-27', 5, 8, 5, 2, 2, 7, '8*50+42', 442, 150, '', 1, '2021-07-28 10:01:02', '2021-07-29 20:55:22', 4),
(86, '2021-07-27', 11, 8, 5, 2, 2, 8, '8*50+38', 438, 150, '', 1, '2021-07-28 10:01:14', '2021-07-29 21:32:11', 5),
(87, '2021-07-28', 5, 14, 7, 2, 3, 1, '8*50+25', 425, 100, '', 1, '2021-07-29 11:16:54', '2021-07-29 20:55:22', 4),
(88, '2021-07-28', 6, 14, 7, 2, 3, 2, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:00', '2021-07-29 21:08:48', 4),
(89, '2021-07-28', 8, 14, 7, 2, 3, 3, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:05', NULL, 4),
(90, '2021-07-28', 13, 14, 7, 2, 3, 4, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:11', NULL, 4),
(91, '2021-07-28', 7, 14, 7, 2, 3, 5, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:16', '2021-07-29 21:07:22', 4),
(92, '2021-07-28', 9, 14, 7, 2, 3, 6, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:22', '2021-07-29 21:32:11', 5),
(93, '2021-07-28', 15, 14, 7, 2, 3, 7, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:28', NULL, 4),
(94, '2021-07-28', 12, 14, 7, 2, 3, 8, '8*50+25', 425, 100, '', 1, '2021-07-29 11:17:35', NULL, 4),
(95, '2021-07-28', 10, 9, 7, 2, 4, 1, '8*50+25', 425, 170, '', 1, '2021-07-29 11:17:50', NULL, 4),
(96, '2021-07-28', 14, 9, 7, 2, 4, 2, '8*50+25', 425, 170, '', 1, '2021-07-29 11:18:00', NULL, 4),
(97, '2021-07-28', 16, 9, 7, 2, 4, 3, '8*50+25', 425, 170, '', 1, '2021-07-29 11:18:05', NULL, 4),
(98, '2021-07-28', 11, 9, 7, 2, 4, 4, '8*50+25', 425, 170, '', 1, '2021-07-29 11:18:15', '2021-07-29 21:32:11', 5),
(99, '2021-07-28', 6, 1, 1, 1, 1, 1, '150', 150, 250, 'Prueba', 1, '2021-07-29 19:27:10', '2021-07-29 21:08:48', 4);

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `user_accounts`
--

INSERT INTO `user_accounts` (`user_id`, `username`, `password`, `user_data_id`, `role_id`, `status`) VALUES
(1, 'ludiaros', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 1, 1, 0),
(2, 'david', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 2, 2, 2),
(3, 'vivi', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 3, 3, 2),
(4, 'guillermo', 'b2ee60370ad57d9bc3877e9024c507ab99303a64', 4, 4, 2);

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
  `photo` varchar(100) COLLATE utf8_bin NOT NULL DEFAULT '',
  `phones` varchar(50) COLLATE utf8_bin NOT NULL,
  `email` varchar(50) COLLATE utf8_bin NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`user_data_id`),
  UNIQUE KEY `document_type` (`document_type`,`document_number`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `user_data`
--

INSERT INTO `user_data` (`user_data_id`, `document_type`, `document_number`, `name`, `photo`, `phones`, `email`, `created_by`, `creation_date`, `status`) VALUES
(1, 'C.C.', '1115068427', 'Luis Arias', 'uploads/photo_2021-07-29_20-36-25.jpg', '3174244265', 'ludiaros@outlook.com', 1, '2021-07-19 09:28:10', 2),
(2, 'C.C.', '1001100102', 'David', '', '', '', 1, '2021-07-19 09:29:10', 2),
(3, 'C.C.', '1001100103', 'Vivi', '', '2380099', 'vivi.alvarez@mail.co', 1, '2021-07-19 09:31:15', 2),
(4, 'C.C.', '1001100104', 'Guillermo', '', '3159008070', '', 1, '2021-07-19 09:30:21', 2),
(5, 'C.C.', '1000200202', 'Carmen Lopez', '', '300102', '', 1, '2021-07-19 09:32:14', 2),
(6, 'C.C.', '1000200203', 'Chris Smith', '', '300103', '', 1, '2021-07-19 09:33:25', 2),
(7, 'C.C.', '1000200204', 'Jhon Doe', '', '300104', '', 1, '2021-07-19 09:34:23', 2),
(8, 'C.C.', '1000200205', 'Gary Stu', '', '300105', '', 1, '2021-07-19 09:35:41', 2),
(9, 'C.C.', '1000200206', 'Jose Ruiz', 'uploads/468923659365_1850950378272953_1663221540733202141_n.jpg', '2389999', '', 1, '2021-07-19 09:36:19', 2),
(10, 'C.C.', '1000200207', 'Noah Ark', '', '300106', '', 1, '2021-07-19 09:37:33', 2),
(11, 'C.C.', '1000200208', 'Tom Nook', 'uploads/468923659365_1850950378272953_1663221540733202141_n.jpg', '300108', '', 1, '2021-07-19 09:38:50', 2),
(12, 'C.C.', '1000200209', 'Maria Osorio', '', '300100', '', 1, '2021-07-19 09:39:33', 2),
(13, 'C.C.', '1000200210', 'Jane Roe', 'uploads/468923659365_1850950378272953_1663221540733202141_n.jpg', '310', '', 1, '2021-07-27 12:43:55', 2),
(14, 'C.C.', '1000200211', 'Pepito Perez', '', '11111', '', 1, '2021-07-27 12:44:31', 2),
(15, 'C.C.', '1000200212', 'Juanita Cruz', '', '22222', '', 1, '2021-07-27 12:45:34', 2),
(16, 'C.C.', '1000100201', 'Rubi Ruiz', 'uploads/468923659365_1850950378272953_1663221540733202141_n.jpg', '224466', '', 1, '2021-07-27 12:48:15', 2);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
