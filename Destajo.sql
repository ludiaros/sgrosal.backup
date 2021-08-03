-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.4.17-MariaDB - mariadb.org binary distribution
-- SO del servidor:              Win64
-- HeidiSQL Versión:             11.2.0.6213
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para destajo
DROP DATABASE IF EXISTS `destajo`;
CREATE DATABASE IF NOT EXISTS `destajo` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci */;
USE `destajo`;

-- Volcando estructura para tabla destajo.empleados
DROP TABLE IF EXISTS `empleados`;
CREATE TABLE IF NOT EXISTS `empleados` (
  `Id` int(11) NOT NULL AUTO_INCREMENT,
  `Cedula` varchar(50) NOT NULL DEFAULT '0',
  `Nombre` varchar(150) NOT NULL DEFAULT '',
  PRIMARY KEY (`Id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=107 DEFAULT CHARSET=utf8mb4;

-- La exportación de datos fue deseleccionada.

-- Volcando estructura para tabla destajo.labores
DROP TABLE IF EXISTS `labores`;
CREATE TABLE IF NOT EXISTS `labores` (
  `Id` int(200) NOT NULL AUTO_INCREMENT,
  `Codigo` varchar(50) DEFAULT '0',
  `Labor` varchar(300) NOT NULL,
  `Ref` varchar(50) NOT NULL,
  `Precios` double DEFAULT NULL,
  PRIMARY KEY (`Id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=232 DEFAULT CHARSET=utf8mb4;

-- La exportación de datos fue deseleccionada.

-- Volcando estructura para tabla destajo.planilla
DROP TABLE IF EXISTS `planilla`;
CREATE TABLE IF NOT EXISTS `planilla` (
  `Id` int(11) NOT NULL AUTO_INCREMENT,
  `Fecha` varchar(50) NOT NULL DEFAULT '',
  `Cedula` int(11) NOT NULL DEFAULT 0,
  `Nombre` varchar(50) NOT NULL,
  `Seccion` int(11) NOT NULL,
  `Lote` int(11) NOT NULL,
  `NMesa` int(11) NOT NULL DEFAULT 0,
  `Labor` varchar(50) DEFAULT NULL,
  `Llena` varchar(50) DEFAULT NULL,
  `Planta` varchar(50) NOT NULL,
  `Ref` varchar(50) NOT NULL,
  `NHileras` varchar(50) NOT NULL DEFAULT '00000000000',
  `Total` int(11) NOT NULL DEFAULT 0,
  `Comentario` varchar(50) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4;

-- La exportación de datos fue deseleccionada.

-- Volcando estructura para tabla destajo.usuarios
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `Id` int(11) NOT NULL AUTO_INCREMENT,
  `Cedula` int(15) NOT NULL DEFAULT 0,
  `Usuario` varchar(70) NOT NULL DEFAULT '0',
  `Clave` varchar(50) NOT NULL DEFAULT '0',
  `Tipo` varchar(50) NOT NULL DEFAULT '0',
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

-- La exportación de datos fue deseleccionada.

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
