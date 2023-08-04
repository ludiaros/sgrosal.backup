-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 04-08-2023 a las 17:04:06
-- Versión del servidor: 10.10.2-MariaDB
-- Versión de PHP: 8.0.26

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
-- Estructura de tabla para la tabla `groups`
--

DROP TABLE IF EXISTS `groups`;
CREATE TABLE IF NOT EXISTS `groups` (
  `group_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_by` smallint(6) NOT NULL DEFAULT 0,
  `path` varchar(25) NOT NULL,
  `icon` varchar(35) NOT NULL,
  `shortname` varchar(25) NOT NULL,
  `name` varchar(50) NOT NULL,
  `access_to` text NOT NULL,
  `visible_to` text NOT NULL,
  PRIMARY KEY (`group_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `groups`
--

INSERT INTO `groups` (`group_id`, `order_by`, `path`, `icon`, `shortname`, `name`, `access_to`, `visible_to`) VALUES
(1, 1, 'devel', 'fa-terminal', 'Development', 'Development', 'devel', ''),
(2, 2, 'admin', 'fa-unlock-keyhole', 'Administraci&oacute;n', 'Administraci&oacute;n', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01'),
(3, 3, 'workers', 'fa-helmet-safety', 'Personal', 'Personal', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01'),
(4, 4, 'production', 'fa-seedling', 'Producci&oacute;n', 'Producci&oacute;n', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01'),
(5, 6, 'sales', 'fa-cash-register', 'Ventas', 'Ventas', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01'),
(6, 7, 'dispatch', 'fa-truck-arrow-right', 'Despacho', 'Despacho', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01,VD03,DP02', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01,VD03,DP02'),
(7, 8, 'pots', 'fa-bucket', 'Materas', 'Materas', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01'),
(8, 5, 'inventory', 'fa-boxes-stacked', 'Inventario', 'Inventario', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01,VD03,DP02', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01,VD03,DP02'),
(9, 9, 'fund', 'fa-piggy-bank', 'Fondo', 'Fondo', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01,VD03,DP02', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,GC01,worker,PR02,MK01,RF01,VD03,DP02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modules`
--

DROP TABLE IF EXISTS `modules`;
CREATE TABLE IF NOT EXISTS `modules` (
  `module_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_by` smallint(6) NOT NULL DEFAULT 0,
  `group_id` int(11) DEFAULT NULL,
  `module` varchar(50) NOT NULL,
  `path` varchar(50) NOT NULL,
  `file` varchar(50) NOT NULL,
  `pages` int(11) NOT NULL,
  `icon` varchar(35) NOT NULL,
  `shortname` varchar(20) NOT NULL,
  `name` varchar(30) NOT NULL,
  `description` varchar(50) DEFAULT NULL,
  `access_to` varchar(255) NOT NULL,
  `visible_to` varchar(255) NOT NULL,
  PRIMARY KEY (`module_id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `modules`
--

INSERT INTO `modules` (`module_id`, `order_by`, `group_id`, `module`, `path`, `file`, `pages`, `icon`, `shortname`, `name`, `description`, `access_to`, `visible_to`) VALUES
(1, 1, 1, 'permissions', 'permissions', 'Controllers/Permissions.php', 10, 'fa-lock', 'Permisos', 'Permisos', '', 'devel,AX01,SI01', 'devel,AX01,SI01'),
(3, 3, 3, 'workers', 'workers', 'Controllers/Workers.php', 10, 'fa-hard-hat', 'Empleados', 'Empleados', '', 'devel,AD01,SP01,HR01,AX01,ssgt,worker', 'devel,AD01,SP01,HR01,AX01,ssgt,worker'),
(4, 4, 4, 'supplies', 'supplies', 'Controllers/Supplies.php', 10, 'fa-toolbox', 'Insumos', 'Insumos', '', '', ''),
(5, 1, 8, 'plants', 'plants', 'Controllers/Plants.php', 10, 'fa-seedling', 'Plantas', 'Plantas', '', 'devel,SP01,AX01,IV01,IA01,PV02,IA02,devel', 'devel,SP01,AX01,IV01,IA01,PV02,IA02,devel'),
(6, 6, 4, 'tasks', 'tasks', 'Controllers/Tasks.php', 10, 'fa-tasks', 'Planillas', 'Planillas', '', 'devel,SP01,AD01,AX01', 'devel,SP01,AD01,AX01'),
(7, 7, 4, 'reports', 'reports', 'Controllers/Reports.php', 9, 'fa-chart-bar', 'Reportes', 'Reportes', '', 'devel,SP01,AD01,AX01,pots', 'devel,SP01,AD01,AX01,pots'),
(8, 8, 3, 'payroll', 'payroll', 'Controllers/Payroll.php', 10, 'fa-file-invoice-dollar', 'N&oacute;mina', 'N&oacute;mina', '', 'devel,HR01,AD01,SP01,AX01', 'devel,HR01,AD01,SP01,AX01'),
(9, 3, 8, 'products', 'products', 'Controllers/Products.php', 10, 'fa-boxes', 'Productos', 'Productos', '', 'devel,AD01,SP01,VD01,DP01,AX01,PR01,CL01,TR01,PV01,pots,IV01,PV02,PV03,devel,VD03,DP02,worker', 'devel,AD01,SP01,VD01,DP01,AX01,PR01,CL01,TR01,PV01,pots,IV01,PV02,PV03,devel,VD03,DP02,worker'),
(10, 10, 5, 'clients', 'clients', 'Controllers/Clients.php', 10, 'fa-store', 'Clientes', 'Clientes', '', 'devel,VD01,AD01,AX01,worker', 'devel,VD01,AD01,AX01,worker'),
(11, 13, 6, 'routes', 'routes', 'Controllers/Routes.php', 10, 'fa-route', 'Rutas', 'Rutas', '', 'devel,AD01,VD01,DP01,AX01,PR01,devel,worker', 'devel,AD01,VD01,DP01,AX01,PR01,devel,worker'),
(12, 11, 6, 'referrals', 'referrals', 'Controllers/Referrals.php', 10, 'fa-cash-register', 'Remisiones', 'Remisiones', '', 'devel,AD01,VD01,DP01,AX01,PR01,CL01,PV01,devel,worker', 'devel,AD01,VD01,DP01,AX01,PR01,CL01,PV01,devel,worker'),
(13, 12, 6, 'extraction', 'extraction', 'Controllers/Extraction.php', 10, 'fa-tractor', 'Extracci&oacute;n', 'Extracci&oacute;n', '', 'devel,AD01,VD01,DP01,AX01,PR01,GC01,devel,DP02', 'devel,AD01,VD01,DP01,AX01,PR01,GC01,devel,DP02'),
(14, 14, 6, 'dispatch', 'dispatch', 'Controllers/Dispatch.php', 10, 'fa-truck-loading', 'Despacho', 'Despacho', '', 'devel,AD01,DP01,AX01,PR01,GC01,devel', 'devel,AD01,DP01,AX01,PR01,GC01,devel'),
(15, 15, 5, 'invoicing', 'invoicing', 'Controllers/Invoicing.php', 10, 'fa-file-invoice', 'Facturaci&oacute;n', 'Facturaci&oacute;n', '', 'devel,AD01,VD01,AX01,CJ01,GC01,devel', 'devel,AD01,VD01,AX01,CJ01,GC01,devel'),
(16, 16, 3, 'medical', 'medical', 'Controllers/Medical.php', 8, 'fa-file-medical-alt', 'Incapacidades', 'Incapacidades', '', 'devel,AD01,AX01,CJ01,HR01,ssgt', 'devel,AD01,AX01,CJ01,HR01,ssgt'),
(17, 17, 3, 'licenses', 'licenses', 'Controllers/Licenses.php', 7, 'fa-person-walking-arrow-right', 'Licencias', 'Licencias', '', 'devel,AD01,HR01,SP01,DP01,AX01,PR01,PV01,AX02,ssgt,IA02,GC01,devel', 'devel,AD01,HR01,SP01,DP01,AX01,PR01,PV01,AX02,ssgt,IA02,GC01,devel'),
(18, 28, 2, 'obligations', 'obligations', 'Controllers/Obligations.php', 10, 'fa-file-contract', 'Obligaciones', 'Obligaciones', '', 'devel,AD01,HR01,SP01,VD01,AX01,PR01,CJ01,TR01,CP01,AD02,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,RF01', 'devel,AD01,HR01,SP01,VD01,AX01,PR01,CJ01,TR01,CP01,AD02,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,RF01'),
(19, 19, 7, 'requests', 'requests', 'Controllers/PotRequests.php', 0, 'fa-receipt', 'Pedidos', 'Pedidos', '', 'devel,AX01,VD01,AD01,pots,PV01,CL01,GC01', 'devel,AX01,VD01,AD01,pots,PV01,CL01,GC01'),
(20, 20, 7, 'supplies', 'supplies', 'Controllers/PotSupplies.php', 0, 'fa-cart-flatbed', 'Insumos', 'Insumos', '', 'devel', 'devel'),
(21, 21, 7, 'production', 'production', 'Controllers/PotProduction.php', 0, 'fa-person-digging', 'Producci&oacute;n', 'Producci&oacute;n', '', 'devel,AX01,AD01,pots,GC01', 'devel,AX01,AD01,pots,GC01'),
(22, 22, 7, 'inventory', 'inventory', 'Controllers/PotInventory.php', 10, 'fa-boxes-stacked', 'Inventario', 'Inventario', '', 'devel,AX01,VD01,AD01,pots,PV01,CL01,GC01', 'devel,AX01,VD01,AD01,pots,PV01,CL01,GC01'),
(23, 23, 7, 'deliveries', 'deliveries', 'Controllers/PotDeliveries.php', 0, 'fa-truck-ramp-box', 'Entregas', 'Entregas', '', 'devel,AX01,VD01,AD01,pots,GC01', 'devel,AX01,VD01,AD01,pots,GC01'),
(24, 24, 2, 'handbooks', 'handbooks', 'Controllers/Handbooks.php', 10, 'fa-book', 'Manuales', 'Manuales', '', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,devel,PR02,MK01,RF01,worker', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,devel,PR02,MK01,RF01,worker'),
(25, 25, 2, 'cashbox', 'cashbox', 'Controllers/Cashbox.php', 9, 'fa-sack-dollar', 'Caja', 'Caja', '', 'devel,AD01,AX01,TR01,AD02,TR02,devel', 'devel,AD01,AX01,TR01,AD02,TR02,devel'),
(26, 26, 2, 'meetings', 'meetings', 'Controllers/Meetings.php', 10, 'fa-comments', 'Reuniones', 'Reuniones', '', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01,RF01', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01,RF01'),
(27, 27, 2, 'assignedtasks', 'assignedtasks', 'Controllers/AssignedTasks.php', 10, 'fa-clipboard-list', 'Tareas', 'Tareas', '', 'devel,AD01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01,RF01', 'devel,AD01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01,RF01'),
(28, 2, 8, 'arrangements', 'arrangements', 'Controllers/Arrangements.php', 10, 'fa-tree', 'Arreglos', 'Arreglos', '', 'devel,SP01,AX01,PV01,IV01,IA01,IA02,devel', 'devel,SP01,AX01,PV01,IV01,IA01,IA02,devel'),
(29, 0, 9, 'loans', 'loans', 'Controllers/Loans.php', 9, 'fa-hand-holding-dollar', 'Pr&eacute;stamos', 'Pr&eacute;stamos', '', 'devel,AD01,AX01,devel', 'devel,AD01,AX01,devel'),
(30, 1, 9, 'investments', 'investments', 'Controllers/Investments.php', 9, 'fa-piggy-bank', 'Ahorro', 'Ahorro', '', 'devel,AD01,AX01,devel', 'devel,AD01,AX01,devel');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `module_actions`
--

DROP TABLE IF EXISTS `module_actions`;
CREATE TABLE IF NOT EXISTS `module_actions` (
  `action_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_by` smallint(6) NOT NULL DEFAULT 0,
  `module_id` int(11) NOT NULL,
  `action` varchar(15) NOT NULL,
  `action_path` varchar(100) NOT NULL,
  `action_icon` varchar(25) NOT NULL,
  `action_class` varchar(25) NOT NULL,
  `action_title` varchar(65) NOT NULL,
  `type` varchar(10) NOT NULL,
  `if_status` varchar(32) NOT NULL,
  `action_access_to` varchar(255) NOT NULL,
  PRIMARY KEY (`action_id`),
  UNIQUE KEY `module_id` (`module_id`,`action`)
) ENGINE=InnoDB AUTO_INCREMENT=154 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Volcado de datos para la tabla `module_actions`
--

INSERT INTO `module_actions` (`action_id`, `order_by`, `module_id`, `action`, `action_path`, `action_icon`, `action_class`, `action_title`, `type`, `if_status`, `action_access_to`) VALUES
(1, 0, 1, 'on', '', '', '', '', 'global', '', 'devel'),
(2, 0, 1, 'off', '', '', '', '', 'global', '', 'devel'),
(3, 0, 1, 'add', 'return $path.\'/add/user\';', 'fa-user-plus', 'action global add', 'Nuevo usuario', 'global', '', 'devel,sysadmin,AD01'),
(4, 0, 1, 'reload', 'return $path.\'/../reload\';', 'fa-rotate', 'action global add', 'Recargar permisos', 'global', '', 'devel'),
(5, 0, 1, 'export', 'return $path.\'/../../export.php\';', 'fa-download', 'action global export', 'Exportar base de datos', 'global', '', 'devel'),
(6, 0, 1, 'sql', 'return $path.\'/sql\';', 'fa-database', 'action global import', 'Ejecutar comando SQL', 'global', '', 'devel'),
(7, 0, 1, 'edit', 'return $path.\'/edit/\'.$user[\'user_data_id\'];', 'fa-edit', 'action table edit', 'Editar usuario', 'card', '1,2,3', 'devel,SI01,AX01'),
(8, 0, 1, 'enable', 'return $path.\'/enable/\'.$user[\'user_data_id\'];', 'fa-unlock', 'action table unlock', 'Habilitar cuenta de usuario', 'card', '1', 'devel,sysadmin,AD01'),
(9, 0, 1, 'disable', 'return $path.\'/disable/\'.$user[\'user_data_id\'];', 'fa-lock', 'action table lock', 'Deshabilitar cuenta de usuario', 'card', '2', 'devel,sysadmin,AD01'),
(10, 0, 1, 'view', 'return $path.\'/view/\'.$user[\'user_data_id\'];', 'fa-eye', 'action table view', 'Ver datos de usuario', 'card', '0,1,2,3', 'devel,sysadmin,AD01'),
(11, 0, 3, 'add', 'return $path.\'/add\';', 'fa-user-plus', 'action add', 'Nuevo empleado', 'global', '', 'devel,AD01,HR01,SP01,AX01'),
(12, 0, 3, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action add', 'Importar empleados', 'global', '', 'devel,HR01,SP01,AX01'),
(13, 0, 3, 'contracts', 'return $path.\'/contracts\';', 'fa-file-contract', 'action add', 'Listar contratos', 'global', '', 'devel,HR01,SP01,AX01,AD01,worker'),
(14, 0, 3, 'xls', 'return $path.\'/xls\';', 'fa-file-excel', 'action export', 'Exportar a hoja de c&aacute;lculo', 'global', '', 'devel,HR01,SP01,AX01,worker'),
(15, 0, 3, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar datos de empleado', 'card', '1,2,3', 'devel,AD01,HR01'),
(16, 0, 3, 'enable', '%0%/enable/%1%', 'fa-unlock', 'action unlock', 'Habilitar empleado', 'card', '1', 'devel,AD01,HR01'),
(17, 0, 3, 'disable', '%0%/disable/%1%', 'fa-lock', 'action lock', 'Deshabilitar empleado', 'card', '2', 'devel,AD01,HR01'),
(18, 0, 3, 'vacations', '%0%/vacations/%1%', 'fa-umbrella-beach', 'action view', 'Listar vacaciones', 'card', '1,2,3', 'devel'),
(20, 0, 3, 'relatives', '%0%/relatives/%1%', 'fa-people-arrows', 'action view', 'Familiares a cargo', 'card', '1,2,3', 'devel'),
(21, 0, 3, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver datos de empleado', 'card', '1,2,3', 'devel,AD01,HR01,SP01,ssgt,AX01,worker'),
(22, 0, 5, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Nueva planta', 'global', '', 'devel,AX01,PV02,devel'),
(23, 0, 5, 'enable', '%0%/enable/%1%', 'fa-unlock', 'action unlock', 'Habilitar planta', 'card', '0,1', 'devel,SP01,devel'),
(24, 0, 5, 'disable', '%0%/disable/%1%', 'fa-lock', 'action lock', 'Deshabilitar planta', 'card', '2', 'devel,SP01,devel'),
(25, 2, 5, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver planta', 'card', '1,2,3', 'devel,AX01,PV02'),
(28, 0, 6, 'add', 'return $path.\'/add\';', 'fa-stopwatch', 'action add', 'Nuevo registro de destajo', 'global', '', 'devel,SP01,AX01'),
(29, 0, 6, 'jobs', 'return $path.\'/jobs\';', 'fa-sliders-h', 'action jobs', 'Configurar labores', 'global', '', 'devel,SP01,AX01'),
(30, 0, 6, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar registro de destajo', 'table', '4', 'devel,SP01,AX01'),
(31, 0, 6, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver registro', 'table', '4', 'devel,SP01,AX01,AD01'),
(32, 0, 6, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action add', 'Actualizar precios', 'global', '', 'devel,SP01,AX01'),
(33, 0, 7, 'pdf', 'return $path.\'/pdf\';', 'fa-file-pdf', 'action pdf', 'Exportar a PDF', 'global', '', 'devel,SP01,AD01'),
(34, 0, 7, 'xls', 'return $path.\'/xls\';', 'fa-file-excel', 'action xls', 'Exportar a hoja de c&aacute;lculo', 'global', '', 'devel,SP01,AD01,AX01'),
(35, 0, 7, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver registro de destajo', 'table', '4,5,6', 'devel,SP01,AD01,AX01'),
(36, 0, 8, 'liquidate', 'return $path.\'/liquidate\';', 'fa-money-check-alt', 'action money', 'Generar n&oacute;mina', 'global', '', 'devel,HR01,SP01,AX01'),
(37, 0, 8, 'settings', 'return $path.\'/settings\';', 'fa-sliders-h', 'action settings', 'Ajustes de n&oacute;mina', 'global', '', 'devel,HR01'),
(38, 0, 8, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar n&oacute;mina de empleado', 'table', '0', 'devel,HR01'),
(39, 0, 8, 'export', '%0%/export/%1%', 'fa-file-excel', 'action money', 'Exportar datos', 'table', '1,2', 'devel,SP01,AX01,HR01'),
(40, 0, 8, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver resumen de liquidaci&oacute;n', 'table', '1,2', 'devel,SP01,AX01,HR01'),
(41, 0, 9, 'section', '', 'fa-layer-group', '', 'Cambiar secci&oacute;n de item', '', '', 'devel,DP01,AX01,PR01,devel'),
(42, 0, 9, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Agregar item', 'global', '', 'devel'),
(43, 0, 9, 'transfer', 'return $path.\'/transfer\';', 'fa-shuffle', 'action move', 'Transferir inventario', 'global', '', 'devel'),
(44, 0, 9, 'control', 'return $path.\'/control\';', 'fa-list-check', 'action settings', 'Control de inventarios', 'global', '', 'devel,AX01,CL01,TR01,PV01,pots,IV01,PV02,PV03,devel,VD03,DP02'),
(45, 0, 9, 'category', '', 'fa-object-group', '', 'Cambiar categoria de item', '', '', 'devel'),
(46, 0, 9, 'plant', '', 'fa-seedling', '', 'Tipo de planta', '', '', 'devel'),
(47, 0, 9, 'packing', '', 'fa-box-open', '', 'Cambiar empaque de item', '', '', 'devel'),
(48, 0, 9, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar item', 'table', '2', 'devel'),
(49, 0, 10, 'order', 'return $path.\'/order\';', '', '', 'Asignar posici&oacute;n', 'table', '2', 'devel,VD01,AX01'),
(50, 0, 11, 'add', 'return $path.\'/add\';', 'fa-plus', 'action card add', 'Crear ruta', 'card', '', 'devel,VD01,DP01,PR01,devel'),
(51, 0, 11, 'driver', 'return $path.\'/driver/\'.$route[\'route_id\'];', 'fa-truck', '', 'Asignar conductor', '', '', 'devel,VD01,DP01,PR01,devel'),
(52, 0, 11, 'delete', 'return $path.\'/delete/\'.$route[\'route_id\'];', 'fa-trash', 'action table delete', 'Borrar ruta', 'table', '2', 'devel,VD01,DP01,PR01,devel'),
(53, 0, 12, 'add', '%0%/add/%1%/%2%', 'fa-plus', 'action add', 'Agregar items', 'card', '13,14,15,16', 'devel,AX01,DP01,PR01'),
(54, 0, 12, 'edit', '%0%/edit/%1%/%2%', 'fa-edit', 'action edit', 'Agregar observaciones', 'card', '13,14,15,16,22,23,24,25', 'devel,AX01,DP01,CL01,PR01,AD01,worker,PV01'),
(55, 0, 12, 'delete', '%0%/delete/%1%/%2%', 'fa-trash', 'action delete', 'Borrar remisi&oacute;n', 'card', '13', 'devel,VD01,AX01'),
(56, 0, 12, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action add', 'Importar remisiones', 'global', '', 'devel,VD01,DP01,AX01,PR01,devel'),
(57, 0, 13, 'print', 'return $path.\'/print\';', 'fa-print', 'action card print', 'Imprimir orden de recogida', 'card', '', 'devel,DP01,PR01,devel'),
(58, 0, 13, 'stop', 'return $path.\'/stop/\'.$extraction[\'extraction_id\'];', 'fa-stopwatch', 'action table stop', 'Finalizar tarea', 'table', '10', 'devel,DP01,PR01,devel'),
(59, 0, 13, 'workers', 'return $path.\'/workers\';', 'fa-clipboard-list', 'action global add', 'Trabajadores por d&iacute;a', 'global', '', 'devel,AD01,AX01,GC01,devel,DP02'),
(60, 0, 14, 'screens', 'return $path.\'/screens\';', 'fa-desktop', 'action global add', 'Cambiar divisi&oacute;n de pantalla', 'global', '', 'devel,AD01,DP01,AX01,PR01,GC01,devel'),
(61, 0, 14, 'sort', '', 'fa-sort', '', 'Ordenar', '', '', 'devel,AD01,DP01,AX01,PR01,GC01,devel'),
(62, 0, 14, 'delete', 'return $path.\'/delete/\'.$item[\'product_id\'];', 'fa-trash', 'action card delete', 'Borrar item', 'card', '14,15', 'devel,DP01,PR01,devel'),
(63, 0, 14, 'restore', 'return $path.\'/restore/\'.$item[\'product_id\'];', 'fa-trash', 'action card delete', 'Restablecer item', 'card', '14,15', 'devel,DP01,PR01,devel'),
(64, 0, 14, 'add', 'return $path.\'/add/\'.$item[\'product_id\'];', 'fa-plus', '', 'Agregar items preparados', 'table', '17', 'devel,DP01,PR01,devel'),
(65, 0, 14, 'load', 'return $path.\'/load/\'.$item[\'product_id\'];', 'fa-arrow-up', '', 'Cargar items', 'table', '17', 'devel,DP01,PR01,devel'),
(66, 0, 14, 'unload', 'return $path.\'/unload/\'.$item[\'product_id\'];', 'fa-arrow-down', '', 'Descargar items', 'table', '17', 'devel,DP01,PR01,devel'),
(67, 0, 15, 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action global add', 'Importar facturas', 'global', '', 'devel,VD01,AX01,CJ01'),
(68, 0, 15, 'return', 'return $path.\'/return/\'.$invoice[\'referral_id\'].\'/\'.$invoice[\'zone_id\'];', 'fa-right-left', '', 'Agregar c&oacute;digo devoluci&oacute;n', '', '', 'devel,VD01'),
(69, 0, 15, 'observation', 'return $path.\'/observation/\'.$invoice[\'referral_id\'].\'/\'.$invoice[\'zone_id\'];', 'fa-comment-alt', '', 'Agregar observaci&oacute;n', '', '', 'devel,VD01'),
(70, 0, 15, 'approve', 'return $path.\'/approve/\'.$invoice[\'referral_id\'].\'/\'.$invoice[\'zone_id\'];', 'fa-check', 'action table enable', 'Aprobar remisi&oacute;n', 'card', '23,24', 'devel,CJ01'),
(71, 0, 15, 'view', 'return $path.\'/view/\'.$invoice[\'referral_id\'].\'/\'.$invoice[\'zone_id\'];', 'fa-eye', 'action table view', 'Ver remisi&oacute;n', 'card', '13,14,15,16,23,24,25', 'devel,AD01,VD01,CJ01,AX01,GC01'),
(72, 0, 16, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Nueva incapacidad', 'global', '', 'devel,HR01'),
(73, 0, 16, 'payments', 'return $path.\'/payments\';', 'fa-money-check-alt', 'action liquidate', 'Pagos', 'global', '', 'devel,CJ01,HR01'),
(74, 0, 16, 'record', '', 'fa-money-check-alt', '', 'Registrar pago', '', '', 'devel,CJ01'),
(75, 0, 16, 'pay', 'return $path.\'/pay\';', 'fa-money-check-alt', 'action liquidate', 'Distribuir pago', 'table', '42', 'devel,HR01'),
(76, 0, 16, 'radicar', '', 'fa-save', '', 'Radicar incapacidad', '', '', 'devel,HR01'),
(77, 0, 16, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar incapacidad', 'table', '40', 'devel,HR01,devel'),
(78, 0, 16, 'register', '', 'fa-barcode', '', 'Registrar consecutivo', '', '', 'devel'),
(79, 0, 16, 'document', '', 'fa-file-invoice', '', 'Registrar documento', '', '', 'devel,ssgt'),
(80, 1, 17, 'license', 'return $path.\'/license\';', 'fa-calendar-times', 'action  add', 'Reportar licencia', 'global', '', 'devel,AX01,HR01,DP01,PV01,SP01,AX02,pots'),
(81, 0, 17, 'permit', 'return $path.\'/permit\';', 'fa-stopwatch', 'action add', 'Reportar permiso', 'global', '', 'devel,HR01,SP01,DP01,AX01,PR01,PV01,pots,AX02,devel'),
(82, 2, 17, 'liquidate', 'return $path.\'/liquidate\';', 'fa-money-check-alt', 'action money', 'Liquidar permisos y licencias', 'global', '', 'devel,HR01'),
(83, 4, 17, 'time', '', 'fa-stopwatch', '', 'Agregar tiempo de finalizaci&oacute;n', '', '', 'devel,HR01'),
(84, 4, 17, 'type', '', 'fa-ballot-check', '', 'Modificar tipo', '', '', 'devel,HR01'),
(85, 4, 17, 'spreadsheet', '', 'fa-table', '', 'Registrar id planilla', '', '', 'devel,HR01'),
(86, 4, 17, 'approve', '%0%/approve/%1%', 'fa-check', 'action enable', 'Aprobar registro', 'table', '29', 'devel,HR01'),
(87, 4, 17, 'cancel', '%0%/cancel/%1%', 'fa-trash', 'action delete', 'Cancelar registro', 'table', '29', 'devel,HR01,AX02,devel'),
(88, 4, 17, 'observations', '', 'fa-circle-info', '', 'Agregar observaciones', '', '', 'devel,HR01'),
(89, 0, 18, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Nueva obligaci&oacute;n', 'global', '', 'devel,AD01,HR01,SP01,VD01,AX01,CJ01,CL01,TR01,CP01,PV01,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,devel,RF01'),
(90, 1, 18, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar obligaci&oacute;n', 'table', '33,35,36', 'devel,HR01,SP01,VD01,AX01,CJ01,CL01,TR01,CP01,PV01,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,devel,RF01'),
(91, 2, 18, 'report', '%0%/report/%1%', 'fa-file-circle-check', 'action money', 'Agregar reporte', 'table', '35,36', 'devel,HR01,SP01,VD01,AX01,CJ01,CL01,TR01,CP01,PV01,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,AX02'),
(92, 0, 18, 'approve', '%0%/approve/%1%', 'fa-check', 'action enable', 'Aprobar registro', 'table', '33', 'devel,AD02,AD01'),
(93, 0, 19, 'add', 'return $path.\'/add\';', 'fa-plus', '', 'Agregar pedido', 'form', '', 'devel,VD01,pots,PV01,CL01'),
(94, 0, 19, 'edit', 'return $path.\'/edit/\'.$request[\'product_id\'].\'/\'.$request[\'zone_id\'];', 'fa-edit', 'action table edit', 'Editar pedido', 'table', '100,101,102', 'devel,pots'),
(95, 0, 21, 'add', 'return $path.\'/add\';', 'fa-plus', '', 'Agregar orden', 'form', '', 'devel,pots'),
(96, 0, 21, 'finalize', 'return $path.\'/finalize/\'.$order[\'order_id\'];', 'fa-stopwatch', 'action table stop', 'Finalizar orden', 'table', '2', 'devel,pots'),
(97, 0, 21, 'print', 'return $path.\'/print\';', 'fa-print', '', 'Imprimir &oacute;rdenes', 'card', '', 'devel,pots'),
(98, 0, 23, 'add', 'return $path.\'/add\';', 'fa-plus', '', 'Reportar entrega', 'form', '', 'devel,pots'),
(99, 0, 23, 'deliver', 'return $path.\'/deliver/\'.$delivery[\'product_id\'].\'/\'.$delivery[\'zone_id\'];', 'fa-truck-ramp-box', 'action table plus', 'Agregar entrega', 'table', '0,103', 'devel,pots'),
(100, 0, 24, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Agregar manual', 'global', '', 'devel,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF02,VD02,PV02,PV03,IA02,devel,RF01,worker'),
(101, 0, 24, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar manual', 'table', '110,111', 'devel,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF02,VD02,PV02,PV03,IA02,devel,RF01,worker'),
(102, 0, 24, 'changes', '%0%/changes/%1%', 'fa-list-check', 'action list', 'Historial de cambios', 'table', '110,111', 'devel,AD01,BF01'),
(103, 0, 24, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver manual', 'table', '110,111', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF01,BF02,VD02,PV02,PV03,IA02,devel,RF01,worker'),
(104, 0, 24, 'section', '', 'fa-object-group', '', 'Agregar secci&oacute;n', '', '', 'devel,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,TR01,CP01,AD02,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,BF02,VD02,PV02,PV03,IA02,devel,RF01,worker'),
(105, 4, 24, 'delete', '%0%/delete/%1%', 'fa-trash', 'action delete', 'Eliminar manual', 'table', '110,111', 'devel'),
(106, 0, 25, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Agregar movimiento de caja', 'global', '', 'devel,TR02,AX01,TR01'),
(107, 1, 25, 'users', 'return $path.\'/users\';', 'fa-user-group', 'action add', 'Listar personas', 'global', '', 'devel,TR02,AX01,TR01'),
(108, 0, 25, 'movement', '%0%/movement/%1%', 'fa-file-circle-plus', 'action plus', 'Agregar movimiento', 'table', '120', 'devel,TR02,AX01,TR01'),
(109, 0, 25, 'pay', '%0%/pay/%1%', 'fa-money-bill-transfer', 'action pay', 'Registrar como pagado', 'table', '121', 'devel,TR01,TR02,devel'),
(110, 2, 25, 'invoice', '%0%/invoice/%1%', 'fa-receipt', 'action plus', 'Agregar factura', 'table', '121', 'devel,TR01,TR02,devel'),
(111, 4, 25, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver movimiento de caja', 'table', '120,121,122', 'devel,AD01,AX01,TR01,AD02,TR02,devel'),
(112, 3, 25, 'print', '%0%/print/%1%', 'fa-print', 'action view', 'Imprimir comprobante', 'table', '120,121,122', 'devel,AD01,AX01,TR01,AD02,TR02,devel'),
(114, 5, 25, 'delete', '%0%/delete/%1%', 'fa-trash', 'action delete', 'Borrar movimiento', 'table', '120,121,122', 'devel,AX01,TR02,devel'),
(115, 0, 26, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Agregar reuni&oacute;n', 'global', '', 'devel,AD01,SP01,AX01,AX02,ssgt,RS01,IA01,VD02,IA02,GC01,devel,MK01'),
(117, 0, 26, 'tasks', '%0%/tasks/%1%', 'fa-th-list', 'action edit', 'Listar tareas asignadas', 'table', '131,132', 'devel,AD01,SP01,AX01,AX02,ssgt,IA01,IA02,GC01,devel'),
(118, 0, 26, 'tasklist', 'return $path.\'/tasklist\';', 'fa-clipboard-list', 'action edit', 'Listar tareas', 'global', '', 'devel'),
(119, 0, 27, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Asignar tarea', 'global', '', 'devel,AD01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01,RF01'),
(120, 0, 27, 'priority', '', 'fa-arrow-up-9-1', '', 'Cambiar prioridad', '', '', 'devel,AD01,SP01,AX01,PR01,devel,MK01'),
(121, 0, 27, 'score', '', 'fa-percent', '', 'Asignar calificaci&oacute;n', '', '', 'devel,AD01,SP01,AX01,devel,MK01'),
(122, 0, 27, 'complete', '%0%/complete/%1%', 'fa-check', 'action enable', 'Finalizar tarea', 'table', '141', 'devel,AD01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01,RF01'),
(123, 1, 27, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar tarea', 'table', '140,141', 'devel,AD01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01,RF01'),
(124, 0, 26, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Modificar reuni&oacute;n', 'table', '131,132', 'devel,AD01,SP01,AX01,AX02,ssgt,RS01,IA01,VD02,IA02,GC01,devel,MK01'),
(125, 0, 26, 'approve', '%0%/approve/%1%', 'fa-check', 'action enable', 'Finalizar reuni&oacute;n', 'table', '131,132', 'devel,AD01,SP01,AX01,AX02,ssgt,IA01,IA02,GC01,devel'),
(126, 0, 26, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver reuni&oacute;n', 'table', '130,131,132,133', 'devel,AD01,HR01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01'),
(127, 3, 27, 'reject', '%0%/reject/%1%', 'fa-trash', 'action delete', 'Rechazar tarea', 'table', '140,141', 'devel,AD01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01,RF01'),
(128, 0, 26, 'postedit', '%0%/postedit/%1%', 'fa-pen-fancy', 'action edit', 'Modificar reuni&oacute;n', 'table', '133', 'devel,AX01'),
(129, 1, 5, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar planta', 'card', '1,2,3', 'devel,SP01,AX01,IV01,IA01,IA02'),
(130, 0, 5, 'print', '%0%/print/%1%', 'fa-print', 'action print', 'Imprimir ficha', 'card', '1,2,3', 'devel,SP01,AX01,IA01,devel'),
(131, 0, 5, 'catalogue', 'return $path.\'/catalogue\';', 'fa-clipboard-list', 'action add', 'Cat&aacute;logo', 'global', '', 'devel,SP01,AX01,PV01'),
(133, 0, 28, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Nuevo arreglo', 'global', '', 'devel,AX01,PV02,devel'),
(134, 0, 28, 'catalogue', 'return $path.\'/catalogue\';', 'fa-clipboard-list', 'action add', 'Cat&aacute;logo de arreglos', 'global', '', 'devel,AX01,PV02,devel'),
(135, 0, 28, 'enable', '%0%/enable/%1%', 'fa-unlock', 'action unlock', 'Habilitar arreglo', 'card', '0,1', 'devel'),
(136, 0, 28, 'disable', '%0%/disable/%1%', 'fa-lock', 'action lock', 'Deshabilitar arreglo', 'card', '2', 'devel'),
(137, 0, 28, 'edit', '%0%/edit/%1%', 'fa-edit', 'action edit', 'Editar arreglo', 'card', '1,2,3', 'devel,devel'),
(138, 0, 28, 'print', '%0%/print/%1%', 'fa-print', 'action print', 'Imprimir ficha', 'card', '1,2,3', 'devel,devel'),
(139, 0, 28, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver arreglo', 'card', '1,2,3', 'devel,devel'),
(140, 1, 12, 'comments', 'return $path.\'/comments\';', 'fa-clipboard-list', 'action settings', 'Historial de observaciones', 'global', '', 'devel,AD01,VD01,DP01,AX01,PR01,devel'),
(141, 4, 18, 'delete', '%0%/delete/%1%', 'fa-trash', 'action delete', 'Borrar obligaci&oacute;n', 'table', '33,35,36', 'devel,HR01,SP01,VD01,AX01,CJ01,CL01,TR01,CP01,PV01,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,devel,RF01'),
(142, 2, 16, 'delete', '%0%/delete/%1%', 'fa-trash', 'action delete', 'Eliminar incapacidad', 'table', '40', 'devel,HR01,devel'),
(143, 0, 29, 'add', 'return $path.\'/add\';', 'fa-plus', 'action add', 'Registrar pr&eacute;stamo', 'global', '', 'devel,AD01,TR02'),
(144, 0, 29, 'payment', '%0%/payment/%1%', 'fa-money-bills', 'action money', 'Agregar pagos', 'table', '160,161', 'devel,AD01,AX01,TR02'),
(145, 0, 29, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver pr&eacute;stamo', 'table', '160,161,162,163,164', 'devel,AD01,TR02'),
(146, 0, 29, 'revenue', 'return $path.\'/revenue\';', 'fa-timeline', 'action settings', 'Distribuir utilidades', 'global', '', 'devel,AD01,TR02'),
(147, 2, 29, 'wallet', 'return $path.\'/wallet\';', 'fa-wallet', 'action money', 'Inversiones', 'global', '', 'devel,AD01,TR02'),
(148, 2, 27, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver tarea', 'table', '140,141,142,143', 'devel,AD01,SP01,VD01,DP01,AX01,PR01,CJ01,CL01,TR01,CP01,PV01,pots,AX02,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,GC01,devel,PR02,MK01,RF01'),
(149, 3, 18, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver obligaci&oacute;n', 'table', '32,33,34,35,36', 'devel,HR01,SP01,VD01,AX01,CJ01,CL01,TR01,CP01,PV01,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,AX02'),
(150, 1, 16, 'view', '%0%/view/%1%', 'fa-eye', 'action view', 'Ver incapacidad', 'table', '40,41,42,43,44', 'devel,HR01,devel'),
(151, 2, 29, 'print', '', 'fa-print', 'action print', 'Imprimir', '', '', 'devel,AD01,TR02'),
(152, 5, 18, 'observation', '', 'fa-comment', '', 'Agregar comentarios', '', '', 'devel,HR01,SP01,VD01,AX01,CJ01,CL01,TR01,CP01,PV01,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,AX02'),
(153, 5, 18, 'reference', '', 'fa-barcode', '', 'Registrar pago por referencia', '', '', 'devel,HR01,SP01,VD01,AX01,CJ01,CL01,TR01,CP01,PV01,ssgt,SI01,TR02,RS01,CT01,IV01,IA01,VD02,IA02,AX02');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
