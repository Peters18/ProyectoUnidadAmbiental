-- phpMyAdmin SQL Dump
-- version 4.7.9
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 12-12-2018 a las 15:28:40
-- Versión del servidor: 5.7.21
-- Versión de PHP: 5.6.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sgmun`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargos`
--

DROP TABLE IF EXISTS `cargos`;
CREATE TABLE IF NOT EXISTS `cargos` (
  `CarIntId` int(11) NOT NULL,
  `CarVarNombre` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `CarDecSueldo` float(10,2) NOT NULL,
  `CarVarRenglon` varchar(9) COLLATE utf8_spanish_ci NOT NULL,
  `CarVarRenglonct` varchar(9) COLLATE utf8_spanish_ci NOT NULL,
  `DepIntId` int(11) NOT NULL,
  `Tipo` int(11) NOT NULL,
  PRIMARY KEY (`CarIntId`),
  KEY `DepIntId` (`DepIntId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `cargos`
--

INSERT INTO `cargos` (`CarIntId`, `CarVarNombre`, `CarDecSueldo`, `CarVarRenglon`, `CarVarRenglonct`, `DepIntId`, `Tipo`) VALUES
(1, 'Alcalde municipal', 50000.00, '01-01-111', '01-01-114', 1, 1),
(2, 'Secretaria Ejecutiva I', 10000.00, '01-01-111', '01-01-114', 2, 2),
(3, 'Vice Alcaldia Municipal', 35700.00, '01-01-111', '01-01-114', 1, 1),
(4, 'Regidor Primero', 26775.00, '01-01-111', '01-01-114', 1, 1),
(5, 'Regidor Segundo', 26775.00, '01-01-111', '01-01-114', 1, 1),
(6, 'Regidor Tercero', 26775.00, '01-01-111', '01-01-114', 1, 1),
(7, 'Regidor Cuarto', 26775.00, '01-01-111', '01-01-114', 1, 1),
(8, 'Regidor Quinto', 26775.00, '01-01-111', '01-01-114', 1, 1),
(9, 'Regidor sexto', 26775.00, '01-01-111', '01-01-114', 1, 1),
(10, 'Regidor Septimo', 26775.00, '01-01-111', '01-01-114', 1, 1),
(11, 'Regidor Octavo', 26775.00, '01-01-111', '01-01-114', 1, 1),
(12, 'Regidor Noveno', 26775.00, '01-01-111', '01-01-114', 1, 1),
(13, 'Regidor Decimo', 26775.00, '01-01-111', '01-01-114', 1, 1),
(14, 'Secretaria Ejecutiva II', 10000.00, '01-01-111', '01-01-114', 3, 2),
(15, 'Gerente General', 20000.00, '01-01-111', '01-01-114', 4, 2),
(16, 'Auditor Interno', 19000.00, '01-01-111', '01-01-114', 5, 2),
(17, 'Secretaria Municipal', 17000.00, '01-02-111', '01-02-114', 6, 2),
(18, 'Asistente de Secretaria Municipal', 10000.00, '01-02-111', '01-02-114', 6, 2),
(19, 'Contador Municipal', 15000.00, '01-03-111', '01-03-114', 7, 2),
(20, 'Asistente de Contador Municipal', 10000.00, '01-03-111', '01-03-114', 7, 2),
(21, 'Jefe de Control Tributario', 15000.00, '01-04-111', '01-04-114', 8, 2),
(22, 'Auditor Fiscal', 13000.00, '01-04-111', '01-04-114', 8, 2),
(23, 'Contribución por Mejoras', 9600.00, '01-04-111', '01-04-114', 8, 2),
(24, 'Analista de Impuestos', 9600.00, '01-04-111', '01-04-114', 8, 2),
(25, 'Operador de Sistema I', 9600.00, '01-04-111', '01-04-114', 8, 2),
(26, 'Operador de Sistema II', 9600.00, '01-04-111', '01-04-114', 8, 2),
(27, 'Operador de Sistema III', 9600.00, '01-04-111', '01-04-114', 8, 2),
(28, 'Operador de Sistema IV', 9600.00, '01-04-111', '01-04-114', 8, 2),
(29, 'Inspector de Campo I', 9600.00, '01-04-111', '01-04-114', 8, 2),
(30, 'Jefe de Catastro', 15000.00, '01-05-111', '01-05-114', 9, 2),
(31, 'Encargado de Dominio Pleno', 11000.00, '01-05-111', '01-05-114', 9, 2),
(32, 'Asistente de Dominio Pleno', 9600.00, '01-05-111', '01-05-114', 9, 2),
(33, 'Operador de SIG', 9600.00, '01-05-111', '01-05-114', 9, 2),
(34, 'Delineador Evaluador I', 9600.00, '01-05-111', '01-05-114', 9, 2),
(35, 'Delineador Evaluador II', 9600.00, '01-05-111', '01-05-114', 9, 2),
(36, 'Delineador Evaluador III', 9600.00, '01-05-111', '01-05-114', 9, 2),
(37, 'Delineador Evaluador IV', 9600.00, '01-05-111', '01-05-114', 9, 2),
(38, 'Delineador Evaluador V', 9600.00, '01-05-111', '01-05-114', 9, 2),
(39, 'Delineador Evaluador VI', 9600.00, '01-05-111', '01-05-114', 9, 2),
(40, 'Delineador Evaluador VII', 9600.00, '01-05-111', '01-05-114', 9, 2),
(41, 'Secretaria de Catastro Municipal', 9600.00, '01-05-111', '01-05-114', 9, 2),
(42, 'Técnico DEPLOT I', 9600.00, '01-05-111', '01-05-114', 9, 2),
(43, 'Técnico DEPLOT II', 9600.00, '01-05-111', '01-05-114', 9, 2),
(44, 'Técnico DEPLOT III', 9600.00, '01-05-111', '01-05-114', 9, 2),
(45, 'Administrador ', 18000.00, '01-07-111', '01-07-114', 10, 2),
(46, 'Secretaria Asistente de Administración ', 10000.00, '01-07-111', '01-07-114', 10, 2),
(47, 'Aseadora del Edificio Municipal I', 9600.00, '01-07-111', '01-07-114', 10, 2),
(48, 'Aseadora del Edificio Municipal II', 9600.00, '01-07-111', '01-07-114', 10, 2),
(49, 'Vigilante del Edificio Municipal I', 9600.00, '01-07-111', '01-07-114', 10, 2),
(50, 'Vigilante del Edificio Municipal II', 9600.00, '01-07-111', '01-07-114', 10, 2),
(51, 'Vigilante del Edificio Municipal (Alterno)', 9600.00, '01-07-111', '01-07-114', 10, 2),
(52, 'Vigilante de Bodega Municipal', 9600.00, '01-07-111', '01-07-114', 10, 2),
(53, 'Encargado de la Bodega Municipal', 9600.00, '01-07-111', '01-07-114', 10, 2),
(54, 'Mantenimiento del Edificio Municipal', 10000.00, '01-07-111', '01-07-114', 10, 2),
(55, 'Recepcionista', 9600.00, '01-07-111', '01-07-114', 10, 2),
(56, 'Tesorero Municipal', 19000.00, '01-08-111', '01-08-114', 11, 2),
(57, 'Secretaria Asistente de Tesorería Municipal', 10000.00, '01-08-111', '01-08-114', 11, 2),
(58, 'Conserje', 9600.00, '01-08-111', '01-08-114', 11, 2),
(59, 'Jefe de Recursos Humanos', 15000.00, '01-09-111', '01-09-114', 12, 2),
(60, 'Jefe de Justicia Municipal (Juez de Policia)', 15000.00, '01-10-111', '01-10-114', 13, 2),
(61, 'Secretaria de Justicia Municipal', 9600.00, '01-10-111', '01-10-114', 13, 2),
(62, 'Policía Municipal I (Coordinador)', 9600.00, '01-10-111', '01-10-114', 13, 2),
(63, 'Policía Municipal II', 9600.00, '01-10-111', '01-10-114', 13, 2),
(64, 'Policía Municipal III', 9600.00, '01-10-111', '01-10-114', 13, 2),
(65, 'Policía Municipal IV (Vigilante del Parque)', 9600.00, '01-10-111', '01-10-114', 13, 2),
(66, 'Policía Municipal V', 9600.00, '01-10-111', '01-10-114', 13, 2),
(67, 'Policía Municipal VI', 9600.00, '01-10-111', '01-10-114', 13, 2),
(68, 'Policía Municipal VII', 9600.00, '01-10-111', '01-10-114', 13, 2),
(69, 'Policía Municipal VIII', 9600.00, '01-10-111', '01-10-114', 13, 2),
(70, 'Policía Municipal IX', 9600.00, '01-10-111', '01-10-114', 13, 2),
(71, 'Policía Municipal X', 9600.00, '01-10-111', '01-10-114', 13, 2),
(72, 'Técnico de Informática (Jefe de Departamento)', 15000.00, '01-11-111', '01-11-114', 14, 2),
(73, 'Asistente de Informatica', 11000.00, '01-11-111', '01-11-114', 14, 2),
(74, 'Asesor Legal', 18000.00, '01-12-111', '01-12-114', 15, 2),
(75, 'Relacionador Publico (Jefe de Departamento)', 15000.00, '01-13-111', '01-13-114', 16, 2),
(76, 'Vocero Municipal', 10000.00, '01-13-111', '01-13-114', 16, 2),
(77, 'Editor ', 9600.00, '01-13-111', '01-13-114', 16, 2),
(78, 'Aseadora del Parque Central', 9600.00, '02-01-111', '02-01-114', 10, 2),
(79, 'Aseadora Plaza Parnaso I', 9600.00, '02-01-111', '02-01-114', 10, 2),
(80, 'Aseadora Plaza Parnaso II', 9600.00, '02-01-111', '02-01-114', 10, 2),
(81, 'Aseadora Plaza Parnaso III', 9600.00, '02-01-111', '02-01-114', 10, 2),
(82, 'Aseadora Plaza Parnaso IV', 9600.00, '02-01-111', '02-01-114', 10, 2),
(83, 'Administrador Plaza Civica', 9600.00, '02-01-111', '02-01-114', 10, 2),
(84, 'Vigilante Aseador Parque Central', 9600.00, '02-01-111', '02-01-114', 10, 2),
(85, 'Vigilante y Cobrador  de la Plaza Cívica I ', 9600.00, '02-01-111', '02-01-114', 10, 2),
(86, 'Vigilante y Cobrador de la Plaza Cívica II', 9600.00, '02-01-111', '02-01-114', 10, 2),
(87, 'Vigilante y Cobrador de la Plaza Cívica III', 9600.00, '02-01-111', '02-01-114', 10, 2),
(88, 'Vigilante y Cobrador de la Plaza Cívica IV', 9600.00, '02-01-111', '02-01-114', 10, 2),
(89, 'Vigilante de la Plaza Cívica I', 9600.00, '02-01-111', '02-01-114', 10, 2),
(90, 'Vigilante de la Plaza Cívica II', 9600.00, '02-01-111', '02-01-114', 10, 2),
(91, 'Aseadora Plaza Civica', 9600.00, '02-01-111', '02-01-114', 10, 2),
(92, 'Vigilante Aseador Plaza Civica', 9600.00, '02-01-111', '02-01-114', 10, 2),
(93, 'Vigilante del Edificio Red de Mujeres I', 9600.00, '02-01-111', '02-01-114', 10, 2),
(94, 'Vigilante del Edificio Red de Mujeres II', 9600.00, '02-01-111', '02-01-114', 10, 2),
(95, 'Vigilante Aseador del Rastro Municipal', 9600.00, '02-03-111', '02-03-114', 10, 2),
(96, 'Vigilante del Rastro Municipal', 9600.00, '02-03-111', '02-03-114', 10, 2),
(97, 'Fiel del Rastro', 9600.00, '02-03-111', '02-03-114', 10, 2),
(98, 'Destazador', 9600.00, '02-03-111', '02-03-114', 10, 2),
(99, 'Encargado de Mantenimiento de Cementerios (San Jua', 9600.00, '02-04-111', '02-04-114', 10, 2),
(100, 'Encargado de Mantenimiento de Cementerio (Las Merc', 9600.00, '02-04-111', '02-04-114', 10, 2),
(101, 'Bibliotecaria', 9600.00, '03-04-111', '03-04-114', 17, 2),
(102, 'Asistente de Biblioteca', 9600.00, '03-04-111', '03-04-114', 17, 2),
(103, 'Vigilante de Biblioteca', 9600.00, '03-04-111', '03-04-114', 17, 2),
(104, 'Jefe de Unidad de Desarrollo Comunitario', 15000.00, '03-07-111', '03-07-114', 17, 2),
(105, 'Asistente de Jefatura de Desarrollo Comunitario', 10400.00, '03-07-111', '03-07-114', 17, 2),
(106, 'Secretaria de Desarrollo Comunitario', 9600.00, '03-07-111', '03-07-114', 17, 2),
(107, 'Encargado de la Oficina de Turismo', 10000.00, '03-08-111', '03-08-114', 18, 2),
(108, 'Coordinadora de la Oficina de la Niñez', 10000.00, '03-10-111', '03-10-114', 17, 2),
(109, 'Coordinadora de la Oficina de la Juventud', 10000.00, '03-10-111', '03-10-114', 17, 2),
(110, 'Coordinadora de la Oficina de la Mujer', 10000.00, '03-11-111', '03-11-114', 19, 2),
(111, 'Asistente de la Oficina de la Mujer', 10000.00, '03-11-111', '03-11-114', 19, 2),
(112, 'Jefe de la Unidad Municipal de Ambiente (UMA)', 15000.00, '04-01-111', '04-01-114', 20, 2),
(113, 'Secretaria de la Unidad Municipal de Ambiente', 10000.00, '04-01-111', '04-01-114', 20, 2),
(114, 'Asistente de la Unidad Municipal de Ambiente', 10000.00, '04-01-111', '04-01-114', 20, 2),
(115, 'Técnico en Regulación y Control (USCL)', 9118.00, '04-01-111', '04-01-114', 20, 2),
(116, 'Encargado de Vivero Municipal', 9600.00, '04-01-111', '04-01-114', 20, 2),
(117, 'Viverista I', 9600.00, '04-01-111', '04-01-114', 20, 2),
(118, 'Viverista II', 9600.00, '04-01-111', '04-01-114', 20, 2),
(119, 'Viverista Vigilante', 9600.00, '04-01-111', '04-01-114', 20, 2),
(120, 'Guarda Bosque I', 9600.00, '04-01-111', '04-01-114', 20, 2),
(121, 'Guarda Bosque II', 9600.00, '04-01-111', '04-01-114', 20, 2),
(122, 'Guarda Bosque III', 9600.00, '04-01-111', '04-01-114', 20, 2),
(123, 'Vigilante de la UMA', 9600.00, '04-01-111', '04-01-114', 20, 2),
(124, 'Ingeniero Municipal (Obras Publicas)', 19000.00, '06-01-111', '06-01-114', 21, 2),
(125, 'Asistente de Ingeniería Municipal', 12000.00, '06-01-111', '06-01-114', 21, 2),
(126, 'Técnico de Campo de Ingeniería Municipal I', 10000.00, '06-01-111', '06-01-114', 21, 2),
(127, 'Técnico de Campo de Ingeniería Municipal II', 10000.00, '06-01-111', '06-01-114', 21, 2),
(128, 'Vigilante del Parque Central I', 9600.00, '06-01-111', '06-01-114', 21, 2),
(129, 'Vigilante del Parque Central II', 9600.00, '06-01-111', '06-01-114', 21, 2),
(130, 'Vigilante del Parque Central III', 9600.00, '06-01-111', '06-01-114', 21, 2),
(131, 'Secretaria de Ingeniería Municipal', 9600.00, '06-01-111', '06-01-114', 21, 2),
(132, 'Motorista de Volqueta ', 9600.00, '06-01-111', '06-01-114', 21, 2),
(133, 'Operador de Retroescabadora ', 10000.00, '06-01-111', '06-01-114', 21, 2),
(134, 'Motorista de Volqueta', 9600.00, '06-01-111', '06-01-114', 21, 2),
(135, 'Operador de Patrol I', 10000.00, '06-01-111', '06-01-114', 21, 2),
(136, 'Operador de Patrol II', 10000.00, '06-01-111', '06-01-114', 21, 2),
(137, 'Capataz General de la Maquinaria', 10000.00, '06-01-111', '06-01-114', 21, 2),
(138, 'Motorista Liviano I', 9600.00, '06-01-111', '06-01-114', 21, 2),
(139, 'Motorista Liviano II', 9600.00, '06-01-111', '06-01-114', 21, 2),
(140, 'Motorista Liviano III', 9600.00, '06-01-111', '06-01-114', 21, 2),
(141, 'Motorista Liviano IV', 9600.00, '06-01-111', '06-01-114', 21, 2),
(142, 'Jardinero Plaza el Parnazo', 9600.00, '02-01-111', '02-01-114', 10, 2),
(143, 'Vigilante Plaza Parnazo II', 9600.00, '02-01-111', '02-01-114', 10, 2),
(144, 'Asistente Retroescabadora', 9600.00, '06-01-111', '06-01-114', 21, 2),
(145, 'Vigilante plaza el parnazo I', 9600.00, '02-01-111', '02-01-114', 10, 2),
(146, 'Tecnico de GIS', 10000.00, '01-05-111', '01-05-114', 9, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departamentos`
--

DROP TABLE IF EXISTS `departamentos`;
CREATE TABLE IF NOT EXISTS `departamentos` (
  `DepIntId` int(11) NOT NULL,
  `DepVarNombre` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  PRIMARY KEY (`DepIntId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `departamentos`
--

INSERT INTO `departamentos` (`DepIntId`, `DepVarNombre`) VALUES
(1, 'Corporación'),
(2, 'Oficina del Alcalde'),
(3, 'Oficina de la Vice Alcaldia'),
(4, 'Gerencia General'),
(5, 'Auditoria Interna'),
(6, 'Secretaria Municipal'),
(7, 'Contaduría Municipal '),
(8, 'Control Tributario'),
(9, 'Catastro Municipal'),
(10, 'Administración '),
(11, 'Tesorería Municipal'),
(12, 'Recursos Humanos'),
(13, 'Justicia Municipal'),
(14, 'Informática '),
(15, 'Asesoría Legal'),
(16, 'Relaciones Publicas '),
(17, 'Desarrollo Comunitario '),
(18, 'Oficina de Turismo'),
(19, 'Oficina de la Mujer'),
(20, 'Unidad Municipal de Ambiente '),
(21, 'Ingeniería Municipal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

DROP TABLE IF EXISTS `empleados`;
CREATE TABLE IF NOT EXISTS `empleados` (
  `EmpVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarNum` int(11) NOT NULL,
  `EmpVarPriNomb` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarSegNomb` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarPriApel` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarSegApel` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarSexo` varchar(1) COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarNac` text COLLATE utf8_spanish_ci NOT NULL,
  `EmpDatNac` date NOT NULL,
  `EmpVarProf` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarDom` text COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarTel` varchar(9) COLLATE utf8_spanish_ci NOT NULL,
  `EmpDatIng` date NOT NULL,
  `EmpDecSueldo` float(10,2) NOT NULL,
  `EmpVarEmail` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarEme` text COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarCuenta` varchar(14) COLLATE utf8_spanish_ci NOT NULL,
  `CarIntId` int(11) NOT NULL,
  `DepIntId` int(11) NOT NULL,
  `ConVarId` int(11) NOT NULL,
  `Ingresado` datetime NOT NULL,
  `Usuario` varchar(13) COLLATE utf8_spanish_ci NOT NULL,
  `Modificado` datetime NOT NULL,
  `UsuarioMod` varchar(13) COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarEstatus` int(11) NOT NULL,
  `DedEsp` int(11) NOT NULL,
  PRIMARY KEY (`EmpVarIdentidad`),
  KEY `CarIntId` (`CarIntId`,`DepIntId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`EmpVarIdentidad`, `EmpVarNum`, `EmpVarPriNomb`, `EmpVarSegNomb`, `EmpVarPriApel`, `EmpVarSegApel`, `EmpVarSexo`, `EmpVarNac`, `EmpDatNac`, `EmpVarProf`, `EmpVarDom`, `EmpVarTel`, `EmpDatIng`, `EmpDecSueldo`, `EmpVarEmail`, `EmpVarEme`, `EmpVarCuenta`, `CarIntId`, `DepIntId`, `ConVarId`, `Ingresado`, `Usuario`, `Modificado`, `UsuarioMod`, `EmpVarEstatus`, `DedEsp`) VALUES
('0201-1973-00205', 71, 'Felicita', '', 'Aguilar', 'Ortiz', 'F', 'Trujillo, Colon', '1973-04-26', 'Supervisora', 'Brisas Del Bosquez', '9620-8402', '2015-02-23', 9600.00, 'felicitaaguilar@yahoo.com', 'Carlos Rene Castro Castillo (Suegra)9736-5491', '01401010238687', 71, 13, 1, '2015-03-28 10:16:18', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0209-1982-01573', 53, 'Jose ', 'Aquileo', 'Ventura', 'Martinez', 'M', 'Colomoncagua, Intibuca', '1982-10-22', 'Labrador', 'Aldea la Laguana Nº1', '9952-4764', '2014-02-01', 9600.00, 'jaquileo@yahoo.es', 'Doña Maria Josefina Ventura', '01401010238691', 53, 10, 1, '2015-03-27 11:12:21', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0301-1957-00468', 130, 'Marco', 'Antonio', 'Matute', 'Maradiaga', 'M', 'Comayagua, Comayagua', '1957-06-12', 'Licenciado en Pedagogía', 'Barrio \"El Parnaso\"', '8854-8467', '2018-06-01', 9600.00, 'mantonio995@yahoo.com', 'Señora Castañeda', '01401010283348', 144, 21, 1, '2018-07-25 09:48:21', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0301-1966-00535', 43, 'Juan', 'Ramon', 'Garcia ', 'Martinez', 'M', 'Comayagua', '1966-06-05', 'Técnico Universitario en Construcción ', 'Barrio el Carmen', '3158-1496', '2010-03-01', 9600.00, 'juanra4000@yahoo.com', 'Jeany de Garcia 9656-2759', '01401010238706', 43, 9, 1, '2015-03-26 10:44:24', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0301-1970-01379', 4, 'Asley', 'Guillermo', 'Cruz', 'Mejía', 'M', 'Comayagua, 21 de diciembre 1970', '1970-12-21', 'Doctor en Medicina', 'Barrio ', '9961-9089', '2018-01-25', 26775.00, 'crozasley4786@gmail.com', 'Lic. Delmy Manzanares (ESPOSA) 9850-8160', '01401010276352', 5, 1, 1, '2018-02-24 09:37:17', '0318198100925', '2018-05-10 10:20:02', '0318198100925', 1, 0),
('0301-1972-00814', 12, 'Wenceslao', '', 'Pineda ', 'Gonzales ', 'M', 'Comayagua', '1972-07-09', 'Perito Mercantil', 'Barrio Suyapita', '9990-4365', '2014-01-25', 26775.00, 'wenceslaopineda2010@yahoo.es', 'Doña Gumercinda Pineda 9487-9060', '01401010238710', 10, 1, 1, '2015-03-18 11:27:34', '0801198922688', '2015-07-10 13:58:50', '0801198922688', 0, 0),
('0301-1974-00128', 111, 'Sulman', 'Aida', 'Araque', 'Amador', 'F', 'Comayagua', '1974-01-14', 'Licenciada En Educación Basica', 'Barrio Macaruya', '3154-4808', '2017-09-18', 10000.00, 'sulman_araque@yahoo.com', 'Pedro Gonzalez', '05501010008524', 111, 19, 1, '2017-09-18 09:55:56', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0301-1984-00417', 15, 'Karla ', 'Patricia', 'Martinez', 'Velasquez', 'F', 'Comayagua', '1969-12-31', 'Perito Mercantil y Pasante de Ingeniería en Negocios', 'Barrio Fatima', '9862-1282', '2014-02-01', 20000.00, 'alei0301@hotmail.com', 'Edgar Varela Maldonado 9877-8221', '01401010238724', 15, 4, 1, '2015-03-18 11:54:03', '0801198922688', '2016-02-17 09:05:22', '0318198100925', 1, 1),
('0301-1984-00883', 139, 'Franklin', 'Omar ', 'Lemus ', 'Arita', 'M', 'Comayagua', '1984-03-21', 'Motorista', 'Barrio Las Mercedes', '9827-1390', '2014-02-01', 9600.00, 'fomarla@yahoo.com', 'Nancy (Esposa)', '01401010238738', 139, 21, 1, '2015-04-16 15:47:11', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0301-1985-02353', 90, 'Jeremias ', '', 'Cervantes', '', 'M', 'Buenos Aires, Comayagua', '1955-05-20', 'Jardinero', 'Barrio San Juan', '9774-6713', '2012-03-01', 9600.00, 'jerejardinero@gmail.com', 'Ines Velasquez', '01401010238742', 90, 10, 1, '2015-04-08 12:05:54', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0301-1989-00851', 8, 'Carlos', 'Luis', 'Reyes', 'Flores', 'M', 'Comayagua, Comayagua', '1989-03-11', 'Abogado', 'Barrio \"Fátima\" una cuadra al este de Restaurante \"Chilos\"', '9670-2458', '2018-01-25', 26775.00, 'reyesflorescarlosluis@yahoo.com', 'Cruz Arias Palma 2773-1464', '05501010009520', 9, 1, 1, '2018-02-24 10:04:37', '0318198100925', '0000-00-00 00:00:00', '', 1, 0),
('0301-1990-00321', 51, 'José', 'Nabely', 'Claros', 'Tejada', 'M', 'Comayagua, Comayagua', '1990-01-06', 'Bachiller en Ciencias y Letras', 'Aldea de Potrerillos, Siguatepeque', '3379-8223', '2018-03-05', 9600.00, 'cjosenabely@yahoo.com', 'Claudia Azucena Sandoval (ESPOSA) 3143 - 5169', '05501010009653', 51, 10, 1, '2018-03-05 09:24:08', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0301-1991-01049', 38, 'Heydi', 'Kleymer', 'Ayala', '', 'F', 'Comayagua', '1990-06-09', 'Bachiler En Ciencias y Letras', 'Barrio Suyapita', '9746-6517', '2014-03-01', 9600.00, 'alissonmargoth@yahoo.com', 'Marta Ayala 9616-8365 ', '01401010238756', 38, 9, 1, '2015-03-26 10:10:28', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0303-1948-00037', 51, 'Valentin ', '', 'Castañeda', 'Moltalvan ', 'M', 'El Rosario, Comayagua', '1948-02-14', 'Guardia de Seguridad', 'Barrio Buena Esperanza', '9782-4935', '2010-01-25', 9600.00, 'valentin48@yahoo.com', 'Sidalia O. 2773-3488', '01401010238760', 51, 10, 1, '2015-03-27 10:59:24', '0801198922688', '2016-02-15 08:53:13', '0318198100925', 0, 1),
('0303-1950-00122', 92, 'Rolando', '', 'Pereira ', 'Castro', 'M', 'El Rosario', '1950-04-21', 'Albañil', 'Colonia Juan de la Cruz Avelar', '9625-8432', '2010-03-01', 9600.00, 'rolipereira@gmail.com', 'Anastasia Pereira', '01401010238774', 92, 10, 1, '2015-04-14 11:10:17', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0303-1960-00339', 9, 'Olivia', 'Esperanza', 'Pereira', 'Gomez', 'F', 'Rosario, Comayagua', '1960-10-14', 'Licenciada en Enfermería con Maestría en Salud Publica  ', 'Colonia Villas del Rio', '9559-7042', '2014-01-25', 26775.00, 'olipereira@yahoo.com', 'Olivia Alejandra Reyes Pereira 9998-8426', '01401010238788', 8, 1, 1, '2015-03-18 11:12:34', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0303-1965-00283', 103, 'Linda', 'Bridis', 'Giron', 'Rivera', 'F', 'El Rosario, Comayagua', '1965-08-20', 'Secretaria Comercial', 'Barrio El Parnaso', '9630-7075', '2014-03-10', 9600.00, 'lindab65@yahoo.es', 'Alba Giron', '01401010238792', 103, 17, 1, '2015-04-14 15:27:21', '0801198922688', '2015-05-27 09:49:23', '0318198100925', 1, 1),
('0303-1967-00340', 123, 'Orling', 'Adalberto', 'Flores ', 'Machado', 'M', 'El Rosario', '1967-09-29', 'Agricultor', 'Brisas del Bosque', '9464-1922', '2015-02-17', 9600.00, 'orlingadalberto@gmail.com', 'Ondina Pereira 9659-0400', '01401010238807', 123, 20, 1, '2015-04-16 14:38:48', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0303-1980-00395', 34, 'Oscar ', 'Renan', 'Chavez', 'Guerra', 'M', 'Cerro Blanco, el Rosario', '1980-06-12', 'Perito Mercantil y Contador Publico', 'Barrio Las Mercedes', '9961-4873', '2014-02-04', 9600.00, 'oscarrenan@yahoo.com', 'Madre 2773-5548', '01401010238811', 34, 9, 1, '2015-03-25 10:42:06', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0303-1984-00387', 109, 'Iris ', 'Yolanda', 'Araque', '', 'F', 'San Isidro el Paraiso', '1984-09-08', 'Licenciada en Gerencias y Desarrollo Social', 'Aldea San Isidro', '3306-6824', '2011-05-01', 10000.00, 'iris08@yahoo.es', 'Olga Marina Gomez 3237-8712', '01401010238825', 108, 17, 1, '2015-04-14 16:00:07', '0801198922688', '2017-12-22 09:44:45', '0318198100925', 1, 1),
('0304-1970-00135', 4, 'Damicela', '', 'Soto', 'Ballesteros', 'F', 'EsquÃ­as, Comayagua', '1970-05-28', 'Abogada', 'Barrio el Carmen', '9963-3840', '2014-01-25', 26775.00, 'damysoto@yahoo.es', 'Kathy Soto 9922-0118', '01401010238839', 5, 1, 1, '2015-03-18 10:50:19', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0306-1955-00154', 89, 'Adrian', '', 'Ulloa', 'Avila', 'M', 'La Libertad, Comayagua', '1955-08-20', 'Vigilante', 'Barrio Planes del parnaso', '9930-1231', '2016-12-01', 9600.00, 'adrian@yahoo.com', 'Javier Antonio Ulloa Vásquez ', '05501010005122', 80, 10, 1, '2016-12-20 10:33:35', '0318198100925', '2018-05-19 11:52:09', '0318198100925', 1, 1),
('0306-1970-00180', 84, 'Nery', 'Armando ', 'Velásquez', 'Rodriguez', 'M', 'La Libertad ', '1970-05-28', 'Guardia de Seguridad', 'Barrio El Parnaso', '9697-2783', '2012-02-01', 9600.00, 'neryvelasquez@gmail.com', 'Ondina Umanzoe (Esposa) 9601-2107', '01401010238843', 84, 10, 1, '2015-04-08 11:27:16', '0801198922688', '2016-03-10 09:11:43', '0318198100925', 1, 1),
('0308-1976-00113', 13, 'Celenia', 'Ismari', 'Buezo', 'Guerra', 'F', 'Trinidad, Comayagua', '1976-11-08', 'Bachiller en Computación y Perito Mercantil', 'Barrio Fatima', '9891-7400', '2014-02-01', 10000.00, 'secretariauma2014@gmail.com', 'Celenia Guerra 2773-3056', '01401010238857', 2, 2, 1, '2015-03-18 11:43:15', '0801198922688', '2018-01-08 09:55:15', '0318198100925', 1, 1),
('0310-1967-00103', 122, 'Oscar', 'Danilo', 'Carranza', 'Flores', 'M', 'Meambar', '1967-10-25', 'Bachiller en Ciencias y Letras', 'Barrio San Antonio', '9461-6432', '2014-03-03', 9600.00, 'oscar_carranza@hotmail.com', 'Damaris de Carranza', '01401010238861', 122, 20, 1, '2015-04-16 14:33:23', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0310-1974-00090', 78, 'Maria', 'Ilcia', 'Reyes', '', 'F', 'Meambar, Comayagua', '1974-04-27', 'Ama de Casa', 'Barrio Sinai', '9687-8154', '2010-04-01', 9600.00, 'mariareyes@yahoo.com', 'Jensy Aguilar Reyes 9888-0753', '01401010238889', 78, 10, 1, '2015-04-08 10:55:23', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0310-1979-00104', 114, 'Denis', 'Yobany', 'Bonilla ', 'Reyes', 'M', 'Meambar', '1979-04-18', 'Bachiller en Ciencias y Letras', 'Barrio la Primavera ', '9998-5392', '1998-01-25', 10000.00, 'denisbonilla@yahoo.com', 'Delmis Santos 2773-0058', '01401010238893', 114, 20, 1, '2015-04-16 11:24:17', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0311-1973-00192', 62, 'Ramon', 'Martin', 'Ramos ', 'Flores', 'M', 'Minas de Oro,Comayagua', '1973-10-06', 'Zapatero', 'Barrio La Primavera', '2773-8412', '2011-09-29', 9600.00, 'ramosflores@gmail.com', 'Octavio Flores', '01401010238908', 63, 13, 1, '2015-03-27 11:55:11', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0311-1981-00362', 65, 'Alvaro', 'Misael', 'Ramos', '', 'M', 'Minas de Oro, Comayagua', '1981-11-04', 'Zapatero', 'Barrio \"Saragoza\", esquina opuesta a la escuela', '3267-5948', '2018-06-01', 9600.00, 'misaelalvarado@yahoo.com', 'Elvia Suyapa Ramos (madre)3267-5948', '01401010281938', 65, 13, 1, '2018-06-01 15:27:18', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1939-00018', 89, 'Daniel ', '', 'Flores', '', 'M', 'Guarajao', '1939-01-08', 'Labrador', 'Colonia Juan de la Cruz Avelar', '9618-6708', '2010-03-01', 9600.00, 'dani39@yahoo.es', 'Juana Irias 9988-4056', '01401010238912', 89, 10, 1, '2015-04-08 11:58:39', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1945-00361', 120, 'José', 'Carlos', 'Melgar', 'Villatoro', 'M', 'Siguatepeque, Comayagua', '1945-10-19', 'Motorista', 'Barrio San Miguel', '9848-0543', '2016-02-15', 9600.00, 'carlosbosque@yahoo.com', 'Elmer Varela', '05501010000461', 120, 20, 1, '2016-02-20 10:57:12', '0318198100925', '2016-02-22 13:40:27', '0318198100925', 1, 1),
('0318-1947-00499', 129, 'Juan', '', 'Hernandez', 'Portillo', 'M', 'Siguatepeque', '1947-11-13', 'Vigilante', 'Barrio El Parnaso', '9605-4430', '2010-03-10', 9600.00, 'jhportillo@hotmail.com', 'Jorge Abraham Hernandez Portillo ', '01401010238926', 129, 21, 1, '2015-04-16 15:04:58', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1949-00624', 78, 'Araminta', '', 'Aguilar', 'Turcios', 'F', 'Siguatepeque, Comayagua', '1949-12-28', 'Costurera', 'Barrio \"Buenos Aires Nº1\"', '9931-4398', '2015-09-03', 9600.00, 'araminta@yahoo.com', 'Ricardo Padilla (Esposo) 98248589', '01401010238930', 78, 10, 1, '2015-09-22 09:16:31', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1951-00407', 94, 'Luis ', '', 'Suazo', 'Mejia', 'M', 'Siguatepeque', '1951-09-23', 'Perito Mercantil y Contador Publico', 'Barrio el Carmen', '9878-0524', '2006-04-01', 9600.00, 'luigisua51@yahoo.com', 'Doña Luisa de Suazo', '01401010238944', 94, 10, 1, '2015-04-14 11:28:42', '0801198922688', '2017-12-12 13:45:31', '0318198100925', 1, 1),
('0318-1952-00479', 19, 'Dolores', '', 'Cortez', '', 'F', 'Septiembre', '1952-09-21', 'Perito Mercantil', 'Barrio el Centro', '9788-0057', '2010-01-26', 15000.00, 'dolorescortes53@yahoo.com', 'Dolan Josue Castro Cortes 3170-8836', '01401010238958', 19, 7, 1, '2015-03-18 15:49:15', '0801198922688', '2015-03-18 15:49:37', '0801198922688', 1, 1),
('0318-1954-00049', 7, 'Roberto ', 'Antonio', 'Leiva', 'Fiallos', 'M', 'Siguatepeque', '1954-01-15', 'Cirujano Dentista', 'Colonias las Americas', '9470-1402', '2014-01-25', 26775.00, 'tonileivasigua@gmail.com', 'Dora del Carmen Velasquez 9512-1331', '01401010238962', 7, 1, 1, '2015-03-18 10:41:13', '0801198922688', '2015-07-10 13:57:53', '0801198922688', 0, 0),
('0318-1955-00537', 110, 'Edith', 'Alis', 'Castañeda', 'Lainez', 'F', 'Siguatepeque', '1955-09-10', 'Secretaria Ejecutiva', 'Colonia El Higo', '9645-1381', '2014-01-28', 10000.00, 'edithalis2003@yahoo.com', 'Efrain Duarte Baires (Esposo) 2773-0373', '01401010238976', 110, 19, 1, '2015-04-14 16:04:22', '0801198922688', '2015-09-21 12:00:57', '0318198100925', 0, 0),
('0318-1958-00308', 32, 'Adela', '', 'Osorio', '', 'F', 'Siguatepeque', '1958-04-24', 'Secretaria Comercial ', 'Barrio El Centro', '9660-5450', '2014-02-19', 9600.00, 'adelaosorio@yahoo.com', 'Karla Vanessa Gallegos 3339-0708', '01401010238980', 143, 10, 1, '2015-03-25 10:33:21', '0801198922688', '2016-12-30 14:45:47', '0801198922688', 1, 1),
('0318-1959-00616', 85, 'Jose', 'Saul ', 'Bonilla', '', 'M', 'Siguatepeque', '1959-08-31', 'Talabartero', 'Barrio Suyapita', '9616-2254', '2010-03-01', 9600.00, 'josebonilla@yahoo.com', 'Rita Masariegos 2773-3764', '01401010238994', 85, 10, 1, '2015-04-08 11:32:17', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1960-00120', 12, 'Anibal', '', 'Discua', 'Zepeda', 'M', 'Siguatepeque, Comayagua', '1960-02-13', 'Maestro de Educación Primaria', 'Barrio \"Suyapita\" 10 av. 5ta. calle N.O', '9995-0704', '2018-01-25', 26775.00, 'discuaanibal@gmail.com', 'Daniel Humberto Dicua Güifarro, (HIJO)3242-8482', '05501010009516', 13, 1, 1, '2018-02-24 10:31:51', '0318198100925', '0000-00-00 00:00:00', '', 1, 0),
('0318-1961-00595', 54, 'Jose ', 'Elias ', 'Caceres', '', 'M', 'Siguatepeque', '1961-07-28', 'Bachiller en Ciencias y Letras', 'Barrio San Antonio', '9703-9238', '2014-02-01', 10000.00, 'jecaceres@gmail.com', 'Roberto Martinez ', '01401010239005', 54, 10, 1, '2015-03-27 11:15:55', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1962-00653', 56, 'Olman', 'Ruben', 'Meza', 'Martinez ', 'M', 'Siguatepeque', '1962-08-20', 'Perito Mercantil y Contador Publico', 'Barrio Santa Martha', '2773-3393', '2006-02-01', 19000.00, 'olmanruben62@yahoo.com', 'Melvin Machado 3244-6349', '01401010239019', 56, 11, 1, '2015-03-27 11:24:54', '0801198922688', '2015-09-21 11:59:55', '0318198100925', 1, 0),
('0318-1962-00777', 40, 'Zoila', 'Margarita', 'Alvarado', 'Calix', 'F', 'Siguatepeque', '1962-10-07', 'Bachiller en Ciencias y Letras', 'Barrio Santa Martha', '9954-1383', '2014-03-19', 9600.00, 'zoilamargarita@yahoo.es', 'Rinaldo Antonio Alvarado (Hermano) 2773-4747', '01401010239023', 40, 9, 1, '2015-03-26 10:26:00', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1963-00043', 48, 'Maria ', 'Lorenzo', 'Villatoro', '', 'F', 'Siguatepeque', '1963-01-07', 'Ama de Casa', 'Colonia Mata', '9952-8813', '2014-02-01', 9600.00, 'lorenzovillatoro@yahoo.com', 'Fredy Villatoro', '01401010239037', 48, 10, 1, '2015-03-26 11:47:03', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1963-01036', 8, 'Melvin', 'Adalid', 'Martinez', 'Raudales', 'M', 'Siguatepeque', '1963-12-24', 'Licenciado en Ciencias Sociales', 'Barrio Santa Marta', '3191-8767', '2014-01-25', 26775.00, 'melvinadalidmr@gmai..com', 'Maria de la Paz Rodriguez 8805-0707', '01401010239041', 11, 1, 1, '2015-03-18 11:06:24', '0801198922688', '2015-07-10 13:58:03', '0801198922688', 0, 0),
('0318-1964-00106', 83, 'Jose', 'Antonio', 'Recarte', '', 'M', 'Siguatepeque', '1964-01-17', 'Comerciante', 'Barrio El Parnaso', '9607-1993', '2014-02-01', 9600.00, 'josearecarte@hotmail.com', 'Digna Aracely Rodriguez 9608-5724', '01401010239055', 83, 10, 1, '2015-04-08 11:22:42', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1964-00366', 128, 'Roberto', 'Antonio', 'Bautista', '', 'M', 'Siguatepeque', '1964-04-23', 'Labrador', 'Col. Guillermo Martínez Suazo', '9544-6387', '2015-10-12', 9600.00, 'rantonio@yahoo.com', 'Sagrario Elizabeth Cruz', '01401010239069', 128, 21, 1, '2015-10-12 14:19:16', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1964-01135', 11, 'Héctor', 'Ramón', 'Chávez', 'Castillo', 'M', 'Siguatepeque, Comayagua', '2018-12-21', 'Perito Mercantil y Contador Público', 'Barrio \"Campo Alegre\"', '8890-2396', '2018-01-25', 26775.00, 'herach1964@yahoo.com', 'Daysi Solis (ESPOSA) 3332-8044', '05501010009497', 12, 1, 1, '2018-02-24 10:27:49', '0318198100925', '0000-00-00 00:00:00', '', 1, 0),
('0318-1965-00044', 76, 'Eduardo', 'Antonio', 'Zelaya', 'Flores', 'M', 'Siguatepeque', '1965-04-01', 'Comunicador Social', 'Barrio San Francisco', '9862-8445', '2014-02-01', 10000.00, 'eduardozelaya@gmail.com', 'Eduardo Jareth Zelaya Gonzales 3177-5717', '02-39-046352', 76, 16, 1, '2015-04-08 10:45:43', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1965-00088', 100, 'Juan ', 'Jose', 'Aguilar', 'Recarte', 'M', 'Siguatepeque', '1965-01-21', 'Labrador', 'Colonia Victor Chaves', '9584-0076', '2010-03-01', 9600.00, 'juanj@gmail.com', 'Juan Jose Aguilar Mancia 9836-1160', '01401010239073', 100, 10, 1, '2015-04-14 11:53:07', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1966-00262', 11, 'Geraldina', '', 'Zelaya', 'Rivera', 'F', 'Siguatepeque', '1966-03-26', 'Ingeniero Civil', 'Aldea El Porvenir', '9500-0706', '2014-01-25', 26775.00, 'gerazelaya@yahoo.com', 'Doña Zoila de Zelaya 99109715', '01401010239087', 12, 1, 1, '2015-03-18 11:22:14', '0801198922688', '2015-07-10 13:58:34', '0801198922688', 0, 0),
('0318-1967-00053', 28, 'Arabella', '', 'Vasquez', 'Velasquez', 'F', 'Siguatepeque', '1967-01-07', 'Perito Mercantil y Contador Publico', 'Barrio San Francisco', '9603-9505', '2014-03-01', 9600.00, 'arabellavasquez@yahoo.com', 'Maricruz Quevedo Vasquez 9713-7746', '01401010239091', 28, 8, 1, '2015-03-19 09:21:32', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1967-00362', 88, 'José', 'Donaldo', 'Cortéz', 'Zavala', 'M', 'Siguatepeque, Comayagua', '1967-05-07', 'Técnico Electricista', 'Barrio \"La primavera \"Academia Jasibel\"', '9509-8000', '2018-06-05', 9600.00, 'donaldocortez45@gmail.com', 'Yaneth Antonelli (ESPOSA) 9643-3099', '01401010282017', 88, 10, 1, '2018-06-05 08:35:28', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1967-00717', 67, 'Jose ', 'Paulino', 'Rivera', '', 'M', 'Siguatepeque', '1967-08-15', 'Electricista', 'San Isidro ', '9980-8491', '2012-08-22', 9600.00, 'josepaulino@yahoo.com', 'Enma Benites 9950-7555', '01401010239106', 67, 13, 1, '2015-03-28 09:46:47', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1968-00009', 110, 'Edith', 'Yaneth', 'Rivera ', 'Mejia', 'F', 'Siguatepeque', '1968-12-27', 'Modista Profesional', 'San Jose de los Chaguites', '3236-9431', '2014-02-01', 10000.00, 'edithyanethrivera@yahoo.com', 'Kledia Mereida Granados 3211-1871', '01401010239110', 110, 19, 1, '2015-04-16 11:04:39', '0801198922688', '2017-09-18 09:25:49', '0318198100925', 1, 1),
('0318-1968-00300', 5, 'Telma', 'Dolores', 'Recarte', '', 'F', 'Siguatepeque, Comayagua', '1968-04-04', 'Licenciada en Pedagogía', 'Barrio \"El parnaso\"', '9831-1515', '2018-01-25', 26775.00, 'thelmare68@gmail.com', 'Lisbeth Carolina Recarte (HIJA) 3372-2788', '05501010009566', 6, 1, 1, '2018-02-24 09:42:15', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1968-00412', 115, 'Samuel', 'Antonio ', 'Esperanza', '', 'M', 'Siguatepeque, Comayagua', '1968-05-09', 'Bachiller en Ciencias y Letras', 'Barrio Plan del Zapote', '9600-6333', '2016-11-01', 9600.00, 'samuel.esperanza@cruzroja.org.hn', 'Sandra Vásquez 97047087 ', '05501010004956', 115, 20, 1, '2016-11-21 14:07:53', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1971-00568', 79, 'Miriam', '', 'Murillo', '', 'F', 'Meambar, Comayagua', '1967-01-01', 'Aseadora', 'Barrio Cabañas', '3201-9775', '2014-02-25', 9600.00, 'mirammurillo@yahoo.com', 'Daniela Almendares 9549-6640 ', '01401010238875', 79, 10, 1, '2015-04-08 11:01:37', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1971-01120', 2, 'Dina', 'Mercedes', 'Maldonado', 'Flores', 'F', 'Siguatepeque', '1971-09-28', 'Licenciada en Ciencias Sociales', 'Barrio el Centro', '9911-9103', '2014-01-25', 35700.00, 'dinamechu@yahoo.es', 'Jose Maldonado ', '01401010239124', 3, 1, 1, '2015-03-18 09:19:52', '0801198922688', '2015-07-31 09:12:48', '0318198100925', 0, 1),
('0318-1971-01280', 137, 'Jose', 'Simeon', 'Zelaya', 'Discua ', 'M', 'Sigustepeque', '1971-11-10', 'Comerciante', 'Barrio San Miguel', '3308-0808', '2014-02-01', 10000.00, 'jsaimon@gmail.com', 'Roxany Mendez Meyer', '01401010239138', 137, 21, 1, '2015-04-16 15:42:15', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1973-00004', 98, 'Manuel', 'De Jesus', 'Rodriguez ', 'Lopez', 'M', 'Siguatepeque', '1972-09-23', 'Obrero', 'Barrio Alto de Fatima', '9859-5163', '2015-02-02', 9600.00, 'destazamanuel@yahoo.com', 'Doris Yamileth Andrian 9954-2120', '01401010239142', 98, 10, 1, '2015-04-14 11:43:47', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1973-00833', 75, 'Glenda', 'Francia', 'Meza', 'Jimenez', 'F', 'Siguatepeque', '1973-07-14', 'Perito Mercantil y Contador Publico', 'Barrio Abajo', '9732-9255', '2011-01-01', 15000.00, 'genuineglendameza@yahoo.es', 'Juan Ramon (Esposa)', '01401010239156', 75, 16, 1, '2015-04-08 10:40:10', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1973-01130', 16, 'Melvin', '', 'Machado ', 'Martinez', 'M', 'Siguatepeque', '1973-09-21', 'Licenciado en Administración de Empresas', 'Barrio San Antonio', '3244-6349', '1999-04-29', 19000.00, 'melvinmartinez9@yahoo.es', 'Esposa 3241-3945', '01401010239160', 16, 5, 1, '2015-03-18 12:04:18', '0801198922688', '2015-09-21 11:59:26', '0318198100925', 1, 0),
('0318-1973-01193', 128, 'Juan', 'Carlos ', 'Reyes', '', 'M', 'SiguatepequeÂº', '1973-10-04', 'Albañil', 'Barrio El Parnaso', '9837-3985', '2010-03-01', 9600.00, 'jcreyes_corazon@gmail.com', 'Mi Esposa Filomena Garcia 9609-3243', '02-39-030430', 128, 21, 1, '2015-04-16 15:01:58', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1974-00472', 124, 'Jorge', 'Manuel', 'Escobar ', 'Duarte', 'M', 'Siguatepque', '1974-04-20', 'Ingeniero Civil', 'Barrio Macaruya', '9826-3284', '2014-02-01', 19000.00, 'jorgesc_2004@yahoo.com', 'Rosa Maria Duarte 9901-0105', '01401010239174', 124, 21, 1, '2015-04-16 14:42:30', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1974-00629', 18, 'Iris', 'Marcelina', 'Hernandez ', 'Castañeda', 'F', 'Siguatepeque', '1974-06-02', 'Bachiller en Administración de Empresas', 'Barrio el Parnaso', '9535-6339', '2014-02-01', 10000.00, 'irismaricela74@yahoo.es', 'Jose Amilcar Flores 9691-1823', '01401010239188', 18, 6, 1, '2015-03-18 15:24:52', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1974-01125', 74, 'Martha', 'Gabriela', 'Talbott', 'Rivera', 'F', 'Siguatepeque', '1973-12-17', 'Abogada', 'Colonia Las Americas', '9938-5858', '2010-01-26', 18000.00, 'jtalbott@gmail.com', 'Martha Rivera (Madre)', '01401010239192', 74, 15, 1, '2015-04-08 10:33:59', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1975-00350', 133, 'Herson', 'Misael', 'Vasquez', '', 'M', 'Siguatepeque', '1975-03-15', 'Mecanico', 'Barrio El Carmen', '9815-5055', '2014-02-01', 10000.00, 'hmvasquez75@yahoo.com', 'Doña Maracha', '01401010239207', 133, 21, 1, '2015-04-16 15:25:15', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1975-01108', 21, 'Alex', 'Francisco', 'Villatoro', 'Martinez ', 'M', 'Siguatepeque', '1975-08-30', 'Ingeniería en Negocios', 'Barrio San Miguel', '9904-7554', '2014-01-27', 15000.00, 'alexvillatoro00@yahoo.es', 'Aracely Martinez Grau 9902-7356', '01401010239211', 21, 8, 1, '2015-03-19 08:42:39', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1975-01343', 80, 'Gloria', 'Consuelo', 'Zelaya', 'Argueta', 'F', 'TaulabÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â©, Comayagua', '1975-04-14', 'Perito Mercantil y Contador Público', 'Barrio Zaragoza', '9871-5884', '2015-11-02', 9600.00, 'gzelayaargueta@yahoo.com', 'Prof. Rafael Medina 9850-4121', '01401010239225', 142, 10, 1, '2015-11-20 17:16:47', '0318198100925', '2017-01-05 10:05:36', '0801198922688', 1, 1),
('0318-1976-00558', 1, 'Juan', 'Carlos', 'Morales', 'Pacheco', 'M', 'Siguatepeque', '1976-04-02', 'Abogado', 'Barrio el Carmen ', '9967-2130', '2014-01-25', 50000.00, 'jcpacheco2007@yahoo.es', 'Dina Mejia ', '01401010239239', 1, 1, 1, '2015-03-18 09:14:58', '0801198922688', '2015-07-13 08:40:58', '0801198922688', 1, 1),
('0318-1976-01179', 62, 'Juan ', 'Ramón ', 'Aguilar', 'Recarte', 'M', 'Siguatepeque, Comayagua', '1976-08-17', 'Bachiller en Ciencias y Letras ', 'Colonia Víctor Chavez', '9909-3037', '2017-11-16', 9600.00, 'jramonaguilar@yahoo.com', 'Doris Isela Rivera (ESPOSA) 8754-8230', '05501010009227', 63, 13, 1, '2017-11-16 09:01:28', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1976-01767', 26, 'Wendy', 'Suyapa', 'Ortiz', 'Fernandez', 'F', 'Siguatepeque', '1976-12-24', 'Bachiller en Ciencias y letras', 'Colonia Mata', '8828-7457', '2017-07-10', 9600.00, 'ortizw53@yahoo.com', '88522935 hermana (Heydy Danubia Ortiz) ', '05501010007986', 25, 8, 1, '2017-07-11 10:58:40', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1977-01340', 30, 'Marcio ', 'Ramon', 'Molina ', 'Padilla', 'M', 'Siguatepeque', '1977-09-20', 'Ingeniero Forestal', 'Barrio Macaruya', '9450-6785', '2014-02-01', 15000.00, 'marcio_mpad@yahoo.com', 'Noilin Ferrara (Esposa) 2773-3469', '01401010239243', 30, 9, 1, '2015-03-19 09:29:27', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1977-01734', 115, 'Yimi', 'Arquimedes', 'Castro ', 'Varela', 'M', 'Siguatepeque', '1977-12-12', 'Bachiller técnico en Agronomia', 'Barrio San Juan', '3361-0003', '2014-03-11', 8800.00, 'Arquimedescastro@yahoo.com', 'Armando Castro', '01401010239257', 115, 20, 1, '2015-04-16 11:27:36', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1979-00793', 144, 'Erick', 'Gerardo', 'Aguilar', '', 'M', 'Siguatepeque, Comayagua', '1979-05-11', 'Perito mercantil y contador publico', 'Colonia Victor Chavez', '8969-1202', '2018-01-01', 10000.00, 'aguilarerickgerardo79@gmail.com', 'Claudia Marissa Machado Chavarría (ESPOSA) 9829-1618', '05501010009281', 146, 9, 1, '2018-01-08 11:23:11', '0318198100925', '2018-01-08 13:39:05', '0318198100925', 1, 1),
('0318-1979-00986', 69, 'Reina ', 'Johana', 'Vasquez ', 'Discua', 'F', 'Siguatepeque', '1979-06-03', 'Bachiller en Administración de Empresas ', 'Barrio Abajo', '9895-0295', '2014-02-01', 9600.00, 'johanavasquez1979@yahoo.com', 'Karen Vasquez 2773-9716', '02-39-041387', 69, 13, 1, '2015-03-28 09:56:16', '0801198922688', '2015-08-24 10:43:37', '0318198100925', 0, 1),
('0318-1979-01219', 57, 'Reny', 'Esdrual', 'Vallejo', 'Escobar', 'M', 'Siguatepeque, Comayagua', '1979-07-15', 'Ingeniero en Negocios', 'Barrio Abajo', '9785-3119', '2018-07-01', 10000.00, 'renyvallejos@yahoo.com.mx', 'Bessy Carolina Vallecillo (ESPOSA) 3190-7473 ', '05501010010097', 57, 11, 1, '2018-07-06 14:22:38', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1979-01235', 105, 'Carlos', 'Alexis', 'Lazo', 'Cardona', 'M', 'Siguatepeque', '1979-06-17', 'Bachiller en Ciencias y Letras', 'Aldea El Potrerillos', '9956-4088', '2014-02-01', 10400.00, 'clazo@gmail.com', 'Carmen Aristegui', '01401010239261', 105, 17, 1, '2015-04-14 15:36:18', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1980-00332', 14, 'Nelly', 'Mariana', 'Bueso', 'Marquez', 'F', 'Siguatepeque', '1980-02-06', 'Secretaria Bilingue ', 'Barrio San Antonio', '9789-6320', '2014-02-01', 10000.00, 'marianaphn@yahoo.com', 'Nelly Marquez Sanz ', '02-39-045180', 14, 3, 1, '2015-03-18 11:49:03', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1980-00515', 114, 'Jose', 'Antonio', 'Meza', 'Aguilar', 'M', 'Siguatepeque, Comayagua', '1980-03-01', 'Oficios Múltiples', 'Barrio Plan del zapote', '9456-8085', '2017-06-16', 10000.00, 'antonymeza443@gmail.com', 'Maria Oneyda Pineda (ESPOSA) 9918-6712 ', '05501010007835', 114, 20, 1, '2017-06-19 09:01:52', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1980-01312', 7, 'David', 'Omar', 'Valenzuela', 'Duarte', 'M', 'Siguatepeque, Comayagua', '1980-07-23', 'Ingeniero Industrial', 'Barrio \"Arriba\" media cuadra al note de BANHCAFE', '9600-1111', '2018-01-25', 26775.00, 'inval.avc@gmail.com', 'Sicely Yesenia Cortes Portillo', '05501010009479', 8, 1, 1, '2018-02-24 09:56:31', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1980-02048', 117, 'Delwin', 'Omar', 'Gomez', 'Pineda', 'M', 'Siguatepeque', '1980-10-30', 'Perito mercantil y Contador Publico', 'Colonia Mata', '9832-5923', '2011-02-01', 9600.00, 'delomar80@yahoo.com', 'Doña Rosa Gomez', '01401010239275', 117, 20, 1, '2015-04-16 11:35:29', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1981-00326', 29, 'Eduardo', 'Noe', 'Serrano', 'Castro', 'M', 'Siguatepeque', '1981-02-06', 'Pasante Universitario de Ingeniería ', 'Colonia el Higo', '3194-7079', '2014-02-01', 9600.00, 'eduserrano@gmail.com', 'Eduardo Serrano (Padre)', '01401010239289', 29, 8, 1, '2015-03-19 09:26:19', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1981-00615', 41, 'Enma', 'Leticia', 'Lopez', 'Trejo', 'F', 'Siguatepeque', '1981-03-14', 'Secretaria Bilingue y Perito Mercantil', 'Colonia Juan Avelar', '9770-0320', '2006-04-01', 9600.00, 'isapineda_41@yahoo.com', 'Jackeline Ximara Lopez Trejo 2773-4330', '01401010239293', 41, 9, 1, '2015-03-26 10:34:58', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1981-00925', 59, 'Elvyn', 'Lenin', 'Cabrera', 'Hernandez', 'M', 'Siguatepeque', '1981-03-22', 'Maestro de Educación Secundaria', 'Barrio Santa Martha ', '9873-8554', '2014-02-01', 15000.00, 'ecabrerahernandez@yahoo.com', 'Dina Cabrera 9759-4140', '01401010239308', 59, 12, 1, '2015-03-27 11:42:32', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1981-01228', 26, 'Jenny ', 'Carolina', 'Hernández ', 'Mejia', 'F', 'Siguatepeque', '1981-06-19', 'Ciclo Común Cultura General (Completo)', 'Barrio San Miguel', '9696-7171', '2010-03-01', 9600.00, 'jennyhernandez@yahoo.com', 'Jose Roberto Machado 912-9929', '01401010239312', 26, 8, 1, '2015-03-19 09:14:13', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1981-01458', 33, 'Vilma ', 'Azucena ', 'Cabrera', 'Euceda', 'F', 'Siguatepeque', '1981-07-03', 'Secretaria Taquimecanografa', 'Aldea el Porvenir ', '9939-8895', '2010-01-27', 9600.00, 'vilmacabrera52@yahoo.es', 'Jose Arnaldo Urquia 9804-1123', '01401010239326', 33, 9, 1, '2015-03-25 10:37:35', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1981-01537', 119, 'Oscar', 'Geobany', 'Sanchez', 'Hernandez', 'M', 'Siguatepeque', '1981-08-05', 'Albañil', 'Colonia Mata', '9874-6508', '2014-02-01', 9600.00, 'oscargsanchez@yahoo.com', 'Maria Hernandez ', '01401010239330', 119, 20, 1, '2015-04-16 11:42:03', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1981-01612', 95, 'Wilmer', 'Alexander', 'Mejia', 'Castillo', 'M', 'Siguatepeque', '1981-08-11', 'Albañil', 'Barrio El Parnaso', '2773-8568', '2013-02-25', 9600.00, 'wilale@gmail.com', 'Liliam Suyapa SILVA 9932-5473', '01401010239344', 95, 10, 1, '2015-04-14 11:25:53', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1981-01838', 82, 'Walter', 'Javier', 'Rodriguez', 'Rodriguez', 'M', 'Siguatepeque', '1981-10-17', 'Vigilante', 'Barrio Las Colinas', '96131502', '2014-03-10', 9600.00, 'walterrodriguez@gmail.com', 'keilyn Martinez Lopez 9775-1079', '01401010239358', 145, 10, 1, '2015-04-08 11:19:06', '0801198922688', '2018-03-13 09:20:13', '0318198100925', 1, 1),
('0318-1982-00918', 45, 'Roberto ', 'Arturo', 'Martinez', 'Discua', 'M', 'Siguatepeque', '1982-07-18', 'Ingeniería Agro-Industrial ', 'Barrio Arriba', '9968-7906', '2014-02-01', 18000.00, 'roberto_amd@yahoo.com', 'Argentina Discua Zepeda 3229-4220', '01401010239362', 45, 10, 1, '2015-03-27 10:53:19', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1983-00703', 99, 'Rony', 'Alexander', 'Burgos', '', 'M', 'Comayagua', '1983-05-04', 'Vigilante', 'Barrio El Parnaso', '9799-3568', '2012-11-01', 9600.00, 'ronyalexander@yahoo.com', 'Carmen Argueta (Esposa)', '01401010239376', 99, 10, 1, '2015-04-14 11:49:03', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1983-00862', 46, 'Waldina', 'Xiomara', 'Aria ', 'Morales', 'F', 'Siguatepeque', '1983-06-04', 'Técnico Operador y Programador en Computadoras', 'Aguas del Padre', '9883-8424', '2012-06-10', 10000.00, 'waxia24@hotmail.com', 'Doña Angelita Morales', '01401010239380', 46, 10, 1, '2015-03-26 11:14:56', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1983-01068', 113, 'Adela ', 'Virginia', 'Medina', 'Suazo', 'F', 'Siguatepque', '1983-06-06', 'Licenciada en Pedagogia', 'Altos de Fatima', '9733-9543', '2014-12-03', 10000.00, 'titiax_2009@yahoo.es', 'David Josue Zepeda Giron 9733-9543', '01401010239394', 113, 20, 1, '2015-04-16 11:19:05', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1983-01551', 61, 'Francis', '', 'Rodriguez', 'Medina', 'F', 'Siguatepeque, Comayagua', '1983-10-04', 'Pasante de Gerencia en Negocios', 'Barrio San Miguel', '9880-0381', '2016-10-17', 9600.00, 'erfra2000@yahoo.com', 'Ena Nelly Mejía Medina (2773-4387)', '05501010004667', 61, 13, 1, '2016-10-19 15:51:45', '0318198100925', '2016-10-29 09:55:18', '0801198922688', 1, 1),
('0318-1984-01112', 20, 'Lilian ', 'Lorena', 'Díaz', 'Villanueva', 'F', 'Siguatepeque, Comayagua', '1984-06-11', 'Perito Mercantil y Contador Público', 'Barrio San Juan', '3333-7072', '2015-05-14', 10000.00, 'dieloren@holmail.com', 'Maria Luisa Villanueva (Madre) 2773-7280', '01401010239409', 20, 7, 1, '2015-05-21 08:37:42', '0318198100925', '2015-05-21 12:52:07', '0318198100925', 0, 1),
('0318-1984-01974', 96, 'Wilmer ', '', 'Calix', 'Mejia', 'M', 'Siguatepeque', '1984-10-03', 'Vigilante', 'Laguna Numero Uno', '9771-5470', '2012-02-01', 9600.00, 'wilca84@hotmail.com', 'Brijida Gomez Perez 9486-8416', '01401010239413', 96, 10, 1, '2015-04-14 11:31:56', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1985-00125', 61, 'Sindy', 'Lourdes', 'Torres ', 'Medina', 'F', 'Siguatepeque', '1985-01-03', 'Pasante de la Carrera de Derecho', 'Barrio San Juan ', '3341-5063', '2014-02-01', 9600.00, 'sindyabogadatorres@yahoo.com', 'Octavio Flores', '01401010239427', 61, 13, 1, '2015-03-27 11:51:07', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1985-00920', 65, 'Jose', 'Alcides', 'Ramos', 'Rodriguez', 'M', 'Siguatepeque', '1985-04-15', 'Mecanico', 'San Isidro,el Rosario', '9835-7617', '2015-02-17', 9600.00, 'josealcides85@yahoo.es', 'Noe Rodriguez 9752-6827', '01401010239431', 65, 13, 1, '2015-03-27 12:06:47', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1985-01133', 106, 'Orfa', 'Yaneth', 'Meza', 'Urquia', 'F', 'Siguatepeque', '1985-04-24', 'Bachiller Técnico En Secretariado', 'El Porvenir', '9711-3772', '2014-03-10', 9600.00, 'orfayaneth@yahoo.com', 'Julio Cesar Perez', '01401010239445', 106, 17, 1, '2015-04-14 15:42:14', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1985-01365', 39, 'Beverlly ', 'Hills', 'Martinez ', 'Amaya', 'F', 'Siguatepeque', '1985-01-14', 'Perito Mercantil y Contador Publico', 'Barrio Arriba', '9908-2867', '2014-02-10', 9600.00, 'berverllyhills@gmail.com', 'Godo Fredo Martinez 9702-6115', '01401010239459', 39, 9, 1, '2015-03-26 10:16:19', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1985-02110', 80, 'Yeny ', 'Marisol', 'Cruz ', 'Inestrosa', 'F', 'Siguatepeque', '1985-09-08', 'Ama de Casa', 'Barrio Las Colinas', '9628-0624', '2014-02-01', 9600.00, 'yenni_cruz@hotmail.com', 'Jeison Chavarria', '02-39-045321', 80, 10, 1, '2015-04-08 11:04:51', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1985-02478', 60, 'Octavio', 'Josue', 'Flores', 'Anariba', 'M', 'Siguatepeque', '1985-10-25', 'Abogado', 'Barrio San Miguel', '9920-8688', '2014-02-01', 15000.00, 'JosueFlores052005@yahoo.com', 'Jose Octavio Flores 9740-3458', '01401010239463', 60, 13, 1, '2015-03-27 11:46:59', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1986-00143', 72, 'Erick', 'Josue', 'Vasquez', 'Polanco', 'M', 'Siguatepeque', '1986-01-17', 'Ingeniero en Ciencias de la Computación ', 'Barrio San Francisco ', '3342-8231', '2015-01-05', 15000.00, 'erjovasquezp@gmail.com', 'Kensy Salgado (Esposa) 3249-6092', '01401010239477', 72, 14, 1, '2015-04-08 10:27:12', '0801198922688', '2015-07-10 12:07:19', '0801198922688', 1, 1),
('0318-1986-01570', 91, 'Eddy ', 'Esperanza ', 'Castañeda', 'Padilla', 'F', 'Siguatepeque', '1986-08-05', 'Ama de Casa', 'Barrio Planes del Parnaso', '9749-0752', '2013-03-15', 9600.00, 'eddiesperanza@yahoo.com', 'Juan David Padilla 9731-6486', '01401010239481', 91, 10, 1, '2015-04-14 11:06:17', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1986-02251', 31, 'Eduard ', 'Francisco ', 'Molina ', 'Velasquez ', 'M', 'Siguatepeque', '1986-12-01', 'Ingeniería En Negocios ', 'Barrio San Antonio ', '3268-6498', '2008-02-02', 11000.00, 'eduardfranciscomolina@gmail.com', 'Reina Marixa Velasquez 9966-2460', '01401010239495', 31, 9, 1, '2015-03-25 10:30:05', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1986-02309', 125, 'Carlos', 'Miguel', 'Meza', 'Pineda', 'M', 'Siguatepeque', '1986-11-28', 'Ingeniero Civil', 'Colonia Mata', '3259-9955', '2014-02-01', 12000.00, 'mezapineda86@yahoo.com', 'Juventina Pineda', '01401010239500', 125, 21, 1, '2015-04-16 14:45:24', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1987-01103', 69, 'Karla', 'Sarahí', 'Aguilar', 'Martínez', 'F', 'siguatepeque', '1987-06-05', 'Estudiante de Ciclo Común', 'Barrio El PedregaL', '9758-6072', '2016-03-01', 9600.00, 'karlaaguilar@yahoo.com', 'Juan José Molina 9815-4030', '05501010000613', 69, 13, 1, '2016-03-14 08:25:19', '0318198100925', '2016-12-30 09:40:11', '0318198100925', 1, 1),
('0318-1987-01188', 127, 'Pedro', 'Javier', 'Martinez', 'Giron', 'M', 'Siguatepeque', '1987-06-29', 'Bachiller Técnico en Computación ', 'El Socorro', '9616-4023', '2011-12-01', 10000.00, 'pedrojavier_martinezgiron@yahoo.com', 'Jessica de Martinez 8921-1948', '01401010239514', 127, 21, 1, '2015-04-16 14:54:33', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1987-01370', 66, 'Jose', 'Alexander ', 'Castillo', '', 'M', 'Siguatepeque', '1987-06-11', 'Agricultor', 'Aldea el Rincon', '9774-8352', '2012-08-22', 9600.00, 'alexandercastillo@yahoo.com', 'Mirna Portillo 9921-3596', '01401010239528', 66, 13, 1, '2015-03-28 09:41:10', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1987-01439', 108, 'Lesbia', 'Gerogina', 'Lazzaroni', 'Miranda', 'F', 'Siguatepeque', '1987-08-01', 'Bachiller en Ciencias y Letras', 'Barrio El Carmen', '9866-1339', '2014-02-01', 10000.00, 'lesbialglaza@yahoo.com', 'Georgina', '01401010239532', 109, 17, 1, '2015-04-14 15:54:41', '0801198922688', '2016-12-30 09:56:46', '0318198100925', 0, 1),
('0318-1987-02080', 55, 'Tania', 'Yamileth', 'Ramos ', 'Muñoz', 'F', 'Siguatepeque', '1987-11-24', 'Pasante de Secretaria Taquimecanografo', 'Barrio Santa Martha', '9795-6896', '2012-03-01', 9600.00, 'tyamileth@hotmail.com', 'Doña Rosa Muñoz 9727-0899', '01401010239546', 55, 10, 1, '2015-03-27 11:19:28', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1987-02101', 73, 'Erik', 'David', 'Fonseca ', 'Portillo', 'M', 'Siguatepeque', '1987-11-18', 'Ingeniero en Sistema', 'Barrio Abajo', '9618-8189', '2014-02-13', 11000.00, 'erikdavid87@yahoo.com', 'Nincy Nolasco(esposa)9522-9806', '01401010239550', 73, 14, 1, '2015-04-08 10:31:20', '0801198922688', '2015-09-21 09:30:46', '0318198600143', 1, 1),
('0318-1988-00522', 35, 'Karla', 'Dinora', 'Pereira', 'Pereira', 'F', 'Siguatepeque', '1988-03-11', 'Bachiller Técnico en Negocios con Orientación  ventas ', 'Colonia Guillermo Martinez Suazo', '9917-0801', '2015-03-10', 9600.00, 'pereirakarla211@yahoo.com', 'Karla Dinora Pereira 9917-0801', '01401010239564', 35, 9, 1, '2015-03-25 11:00:44', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1989-00056', 142, 'Ariel', 'David', 'Maldonado', 'Vasquez', 'M', 'Siguatepeque, Comayagua', '1989-12-20', 'Ingeniero Agro-Industrial', 'Bo. El Carmen', '9618-6510', '2018-01-01', 10000.00, 'vasquezdavid1989@gmail.com', 'Celestina Dominguez Pérez (ABUELA) 2773-0614', '05501010009300', 146, 9, 1, '2018-01-08 10:47:45', '0318198100925', '2018-01-08 13:50:44', '0318198100925', 1, 1),
('0318-1989-00431', 36, 'Jorge', 'Enrique', 'Meza', 'Palma', 'M', 'Siguatepeque, Comayagua', '1989-03-21', 'Ingeniero Industrial', 'Barrio San  Juan', '9543-0428', '2017-04-06', 9600.00, 'meza.jorge89@gmail.com', 'Jorge Enrique Meza Hernádez ', '05501010007160', 36, 9, 1, '2017-04-08 10:07:20', '0318198100925', '2017-12-13 10:29:29', '0318198100925', 1, 1),
('0318-1989-01020', 126, 'Juan', 'Alberto', 'Barahona', 'Chavarria', 'M', 'Siguatepeque', '1989-06-24', 'Bachiller Técnico en Computación ', 'Barrio El Parnaso', '9823-6152', '2010-02-16', 10000.00, 'jabarahona89@yahoo.com', 'Jenny Molina', '01401010239578', 126, 21, 1, '2015-04-16 14:49:07', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1989-01337', 86, 'Edwin ', 'Roberto', 'Medrano', 'Sanz', 'M', 'Comayagua', '1989-08-07', 'Bachiller en Administración de Empresa', 'Barrio San Antonio', '9997-4137', '2010-03-01', 9600.00, 'edwinmedrano@yahoo.com', 'Dania Lorena (Madre) 2773-3822', '01401010239582', 86, 10, 1, '2015-04-08 11:39:54', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0318-1990-01080', 29, 'Luz', 'Alejandra', 'López', 'Alvarado', 'F', 'Siguatepeque', '1990-07-20', 'Licenciada en Psicicología', 'Barrio San Francisco', '3397-2030', '2016-01-15', 9600.00, 'alvarado07202@gmail.com', 'Luz Alvarado 3397-2031', '01401010241055', 29, 8, 1, '2016-01-16 08:13:56', '0318198100925', '2016-02-11 09:22:18', '0801198922688', 1, 1),
('0318-1990-01293', 24, 'Jenny', 'Alexandra', 'Molina', 'Portillo', 'F', 'Siguatepeque', '1990-05-24', 'Licenciada en Pedagogía y Ciencias de la Educación ', 'Barrio Santa Marta', '9638-8190', '2012-02-01', 9600.00, 'molinalopez_24@yahoo.com', 'Heydi Clarisa Molina (Hermana)', '01401010239596', 24, 8, 1, '2015-03-19 09:02:04', '0801198922688', '2017-12-22 10:22:49', '0318198100925', 1, 1),
('0318-1991-00909', 108, 'Zabdy', 'Josué', 'Chávez', 'Benítez', 'M', 'Siguatepeque, Comayagua', '1991-06-22', 'Perito Mercantil y Contador Público', 'Barrio El carmen, frente al campo Municipal', '9468-1516', '2018-08-01', 10000.00, 'zabdybenitez7@gmail.com', 'Aldrin Chávez (HERMANO) 9943-3190', '05501010008015', 109, 17, 1, '2018-08-13 14:03:40', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1991-01598', 101, 'Alejandra', 'Liliana', 'Anderson', 'Espinal', 'F', 'Siguatepeque', '1991-11-21', 'Bachiller En Ciencias y Letras', 'Barrio San Antonio', '2773-1477', '2014-02-07', 9600.00, 'aleliliae@yahoo.com', 'Gladys Anderson ', '01401010239601', 101, 17, 1, '2015-04-14 15:20:55', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1991-01599', 37, 'Eliasar', 'Humberto', 'Fernandez', 'Orellana', 'M', 'Siguatepeque', '1991-08-10', 'Bachiller en Ciencias Y Letras ', 'Barrio San Ramon', '9910-0855', '2014-02-10', 9600.00, 'eliasarfernando@yahoo.com', 'Eliasar Fernandez (Padre)', '01401010239615', 37, 9, 1, '2015-03-25 11:17:20', '0801198922688', '2015-03-25 11:17:53', '0801198922688', 1, 1),
('0318-1992-00109', 77, 'Carlos ', 'Alfredo', 'Dominguez', 'Cabrera', 'M', 'Siguatepeque', '1991-08-15', 'Técnico en Computación ', 'Barrio El Parnaso', '9997-4836', '2015-03-05', 9600.00, 'carlosalfredo_dominguez@yahoo.com', 'Carolina Aracely Zavala (Esposa) 9536-7046', '01401010239629', 77, 16, 1, '2015-04-08 10:50:38', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1992-00888', 107, 'Alan ', 'Mauricio', 'Sandres', 'Funez', 'M', 'Siguatepeque, Comayagua', '1992-01-28', 'Pasante de  Licenciatura en Gerencia de Negocios', 'Barrio san Juan, 1 cuadra al sur de la bomba de agua', '9620-1209', '2017-11-01', 10000.00, 'sandres_28@hotmail.com', 'Kenia Funez, 9698-0505 (mamá)', '01401010273152', 107, 18, 1, '2017-11-01 09:08:56', '0318198100925', '2018-07-03 14:11:13', '0318198100925', 1, 1),
('0318-1993-00826', 42, 'Lilian ', 'Elizabeth ', 'Carbajal ', 'Hernandez', 'F', 'Siguatepeque', '1992-10-03', 'Ingeniera Industrial', 'Barrio San Antonio', '3230-6608', '2014-02-01', 9600.00, 'elizabeth03c@yahoo.com', 'Maria Albertina Carbajal 9851-8831', '01401010239647', 42, 9, 1, '2015-03-26 10:41:19', '0801198922688', '2017-12-22 10:23:34', '0318198100925', 1, 1),
('0318-1993-01445', 70, 'Jeslyn', 'Saady', 'Ortez', 'Lopez', 'M', 'Siguatepque', '1992-07-31', 'Labrador', 'Barrio El Parnaso', '9997-7668', '2014-03-15', 9600.00, 'jeslynsaady@yahoo.com', 'Ariel Ortez 9710-4071', '01401010239651', 70, 13, 1, '2015-03-28 10:03:43', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1994-00063', 76, 'Nestor', 'Antonio', 'Zelaya', 'Gonzales', 'M', 'Siguatepeque', '1994-12-15', 'Perito Mercantil y Contador Público', 'Barrio San Francisco', '8963-7806', '2015-08-03', 10000.00, 'nestor.gonzales56@yahoo.com', 'Eduardo Zelaya (8799-7116)', '01401010239665', 76, 16, 1, '2015-08-04 14:24:16', '0318198100925', '2015-08-04 14:25:21', '0318198100925', 1, 1),
('0318-1994-00488', 25, 'Gabriela', 'Alejandra', 'Cruz', 'Sanchez', 'F', 'Siguatepeque', '1993-04-02', 'Bachiller en Computación ', 'Barrio el Centro', '3191-1130', '2014-02-04', 9600.00, 'gabrielascruz1@gmail.com', 'Claudiana Sanchez 9507-4210', '01401010239633', 25, 8, 1, '2015-03-19 09:04:51', '0801198922688', '2018-06-19 09:22:33', '0318198100925', 1, 1),
('0318-1994-00792', 87, 'Gerson', 'Daniel ', 'Zepeda ', 'Giron', 'M', 'Siguatepeque', '1993-08-12', 'Electricista Automotriz', 'Barrio San Miguel', '9740-9718', '2014-02-28', 9600.00, 'gersonzepeda@gmail.com', 'Maria Amparo Giron 2773-3040', '01401010239679', 87, 10, 1, '2015-04-08 11:53:15', '0801198922688', '2017-12-21 15:38:30', '0318198100925', 1, 1),
('0318-1994-01508', 27, 'Nelly', 'Francisca', 'Molina ', 'Ramos', 'F', 'Siguatepeque', '1994-04-24', 'Perito Mercantil y Contador Publico', 'Barrio San Antonio', '9518-8260', '2014-02-01', 9600.00, 'nellyfrancisca@yahoo.com', 'Miguel Salvador Molina 9480-2848', '01401010239683', 27, 8, 1, '2015-03-19 09:17:42', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1994-01546', 58, 'Hugo', 'Josue', 'Garcia', 'Maldonado', 'M', 'Siguatepeque', '1994-08-31', 'Bachiller en Ciencias y Letras Pasante de Derecho', 'Barrio San Juan', '3173-7770', '2014-02-12', 9600.00, 'hugojosue31@gmail.com', 'Reina Lety Maldonado 9536-8421', '01401010239697', 58, 11, 1, '2015-03-27 11:36:05', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1994-01674', 86, 'Arles', 'Rafael', 'Sanchez', 'Oliva', 'M', 'Siguatepeque', '1994-07-27', 'conductor de maquinaria pesada', 'La Laguna #1', '8801-3075', '2017-08-01', 9600.00, 'arlesoliva@gmail.com', 'Damaris Oliva 9962-1751', '01401010249746', 86, 10, 1, '2017-08-01 09:07:23', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1994-01822', 71, 'Lessy ', 'Margoth', 'Martínez', 'Pineda', 'F', 'Siguatepeque', '1994-10-23', 'Bachiller en Ciencias y Letras', 'Col El Higo', '9575-5120', '2017-06-05', 9600.00, 'lessy_m@yahoo.com', 'Elvia Pineda Arias (madre)3260-3750', '05501010007734', 71, 13, 1, '2017-06-06 09:37:47', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0318-1995-00259', 44, 'Elisa', 'Regina', 'Castro ', 'Parada', 'F', 'Siguatepeque', '1994-10-19', 'Maestra de Educacion Primaria', 'Colonia Los Angeles', '3171-0621', '2014-02-04', 9600.00, 'elisacastra94@hotmail.com', 'Elsa Dolores Hernandez 2773-3284', '01401010239702', 44, 9, 1, '2015-03-26 11:10:28', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0318-1995-00314', 83, 'Jimmy', 'Josué', 'Pereira ', 'Cardona', 'M', 'Siguatepeque, Comayagua', '1994-03-15', 'Perito Mercantil y Contador Público', 'Barrio ', '9892-4508', '2018-03-01', 9600.00, 'jimmy15pereira@gmail.com', 'Ingrid Pereira Cardona (HERMANA) 9857-2772', '05501010009621', 83, 10, 1, '2018-02-02 09:08:06', '0318198100925', '2018-03-23 15:05:52', '0318198100925', 1, 1),
('0318-1995-00496', 140, 'Kelin', 'Eliaquin', 'Moreira', 'Aguilar', 'M', 'Siguatepeque, Comayagua', '1994-10-23', 'Perito Mercantil y Contador Público', 'Barrio ', '9843-1510', '2015-09-01', 9600.00, 'eliaquinmoreira@gmail.com', 'José Eliaquin Moreira 9932-9808', '01401010239716', 140, 21, 1, '2015-09-21 11:53:33', '0318198100925', '2016-12-30 14:29:57', '0801198922688', 1, 1),
('0318-1996-00983', 39, 'Carlos', 'Enrique', 'Torres', 'Avila', 'M', 'Siguatepeque, Comayagua', '1996-08-13', 'Bachiller Técnico en Computación y pasante de ingeniería en Sistemas', 'Barrio El Parnaso', '9739-2002', '2016-09-19', 10000.00, 'caentoravi9609@gamail.com', 'Jessenia Avila (MADRE) 98095951', '05501010004364', 146, 9, 1, '2016-09-20 15:16:25', '0318198100925', '2018-01-08 11:19:46', '0318198100925', 1, 1),
('0318-1997-01897', 119, 'Carlos', 'Andrés', 'Cantarero', 'Inestroza', 'M', 'Comayagua, Comayagua', '1990-01-12', 'Ciclo Común Completo', 'Barrio ', '3305-5393', '2018-05-02', 9600.00, 'andres_g08@yahoo.es', 'Mirna Verónica Suazo (ESPOSA) 8834-9499', '05501010009869', 88, 10, 1, '2018-05-07 08:54:35', '0318198100925', '2018-05-10 09:32:26', '0318198100925', 1, 1);
INSERT INTO `empleados` (`EmpVarIdentidad`, `EmpVarNum`, `EmpVarPriNomb`, `EmpVarSegNomb`, `EmpVarPriApel`, `EmpVarSegApel`, `EmpVarSexo`, `EmpVarNac`, `EmpDatNac`, `EmpVarProf`, `EmpVarDom`, `EmpVarTel`, `EmpDatIng`, `EmpDecSueldo`, `EmpVarEmail`, `EmpVarEme`, `EmpVarCuenta`, `CarIntId`, `DepIntId`, `ConVarId`, `Ingresado`, `Usuario`, `Modificado`, `UsuarioMod`, `EmpVarEstatus`, `DedEsp`) VALUES
('0321-1989-00120', 22, 'Lorenzo', 'Jose', 'Flores', 'Padilla', 'M', 'Sigustepeque', '1989-02-21', 'Bachiller en Ciencias y Letras, Pasante de Ingeniería Civil', 'Barrio San Miguel', '9842-1642', '2014-05-01', 13000.00, 'lorenzo1_2@yahoo.com', 'Francisco Flores (Padre) 9657-0770', '01401010239720', 22, 8, 1, '2015-03-19 08:46:53', '0801198922688', '2015-03-19 09:05:35', '0801198922688', 1, 1),
('0321-1991-00078', 88, 'Jose', 'Antonio', 'Flamenco', 'Pereira', 'M', 'Taulabe', '1991-01-03', 'Motorista', 'Barrio Fatima', '9619-9416', '2013-08-22', 9600.00, 'jflamenco@yahoo.com', 'Roberto Flamenco (Padre) 9988-0388', '01401010239734', 88, 10, 1, '2015-04-08 11:55:49', '0801198922688', '2018-02-27 15:17:35', '0318198100925', 0, 1),
('0410-1981-01245', 57, 'Melida', 'Xiomara', 'Interiano', 'Acosta', 'F', 'Cofradia, Cortez ', '1981-11-26', 'Secretaria Bilingue', 'Barrio Abajo', '9871-3640', '2014-02-01', 10000.00, 'mxiomara81@hotmail.com', 'Jorge Salinas', '01401010239748', 57, 11, 1, '2015-03-27 11:28:14', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0501-1950-00433', 138, 'Jose', 'Donaldo', 'Ayestas', 'Corea', 'M', 'San Pedro Sula', '1950-02-12', 'Motorista Liviano', 'Barrio Las Mercedes', '9743-9236', '2010-01-25', 9600.00, 'jdayestas50@yahoo.com', 'Indira Ayestas (Hija) ', '01401010239752', 138, 21, 1, '2015-04-16 15:45:04', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0501-1959-01522', 10, 'Napoleón ', '', 'Mendoza', 'Alcántara', 'M', 'La Lima, CortÃƒÂ©s', '2018-01-01', 'Balconero', 'Barrio ', '3141-5882', '2018-01-25', 26775.00, 'naposiervo@yahoo.com', 'Lesly Contreras (ESPOSA) 3308-3453', '01401010275512', 11, 1, 1, '2018-02-24 10:22:35', '0318198100925', '2018-05-07 12:18:23', '0318198100925', 1, 0),
('0501-1974-07578', 9, 'Erika', 'Vanessa', 'Molina', '', 'F', 'San Pedro Sula, CortÃ©s', '1974-09-26', 'Perito Mercantil y Contador Público', 'Barrio \"San Juan\" calle al estadio municipal por la iglesia Filadelfhia', '9774-8246', '2018-01-25', 26775.00, 'erikavanessa.hn@gmail.com', 'Omar Orellana Díaz (3382-8225)', '05501010009534', 10, 1, 1, '2018-02-24 10:09:26', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0501-1975-01452', 138, 'Lesly', 'Ismenia ', 'Rubio', 'Figueroa', 'F', 'Catacamas, Olancho', '1975-10-12', 'Comerciante', 'Barrio \"Quebrada Honda\"', '9937-7488', '2018-03-05', 9600.00, 'leslyrubio@yahooo.com', 'Arnulfo David Flores (ESPOSO) 9901-2891', '05501010009667', 138, 21, 1, '2018-03-05 11:12:21', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0501-1979-03612', 135, 'Eduardo', 'Ardani', 'Baide', 'Castillo', 'M', 'San Pedro Sula', '1979-02-25', 'Patrolero', 'Colonia Martinez Suazo', '9823-2348', '2013-02-26', 10000.00, 'eardonibairescastillo@yahoo.es', 'Hilda Leticia Castillo 9731-2810', '01401010239766', 135, 21, 1, '2015-04-16 15:33:19', '0801198922688', '2016-02-26 10:22:19', '0318198100925', 1, 1),
('0501-1981-12134', 81, 'Oscar ', 'Omar', 'Sanchez', 'Martinez', 'M', 'San Pedro Sula', '1981-08-27', 'Perito Mercantil y Contador Publico', 'Barrio El Parnaso', '9663-8028', '2014-02-01', 9600.00, 'oscarsanchez@yahoo.com', 'Doña Maria de Catocho', '01401010239770', 81, 10, 1, '2015-04-08 11:13:47', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0501-1994-08830', 20, 'Iris', 'Orquidea', 'Cáceres', 'Bardales', 'F', 'San pedro Sula, CortÃ©s', '1981-09-18', 'Licenciada en Negocios', 'Barrio \"San Miguel\", media cuadra al sur del C.E.B. Rey Alfonso XIII', '3179-2959', '2018-05-02', 10000.00, 'orquideacaceres@yahoo.es', 'Prof. Rafael Sosa (ESPOSO) 3174-2500 9881-2752', '05501010009891', 20, 7, 1, '2018-05-02 16:40:19', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('0508-1971-00077', 52, 'Oscar', 'Mario', 'Fuentes', 'Santos', 'M', '', '1971-02-11', 'Comerciante', 'Aguas del Padre', '9820-1689', '2015-02-01', 9600.00, 'oscarfuentes@gmail.com', 'Franklin Rolando Fuentes 9665-6711', '01401010239784', 52, 10, 1, '2015-03-27 11:07:52', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0510-1973-00784', 131, 'Gloria', 'Janeth', 'Leiva', 'Guerra', 'F', 'Santa Cruz de Yojoa', '1973-11-30', 'Perito y Computación ', 'Barrio Arriba', '2773-1217', '2014-02-01', 9600.00, 'leiva3011@hotmail.com', 'Mery Guerra 2773-1040', '01401010239798', 131, 21, 1, '2015-04-16 15:18:59', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0510-1974-00111', 132, 'Bartolome', '', 'Castellanos', 'Enamorado', 'M', 'Santa Cruz de Yojoa', '1969-02-03', 'Motorista de Equipo Pesado', 'Barrio San Juan', '9976-7183', '2010-03-02', 9600.00, 'Bartolomedelascasas@gmail.com', 'Rosaria Maria Castellanos', '01401010239803', 132, 21, 1, '2015-04-16 15:22:37', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0510-1990-01569', 17, 'Karen', 'Elisa', 'Recinos ', 'Miranda', 'F', 'Santa Cruz de Yojoa, Cortes', '1990-12-05', 'Licenciada en Pedagogía', 'Barrio \"Suyapita\"', '9577-0734', '2018-04-04', 17000.00, 'karenrecinos50@gmail.com', 'Digna Leticia Miranda Oseguera (MADRE) 8809-6316', '01401010175703', 17, 6, 1, '2018-04-10 08:47:40', '0318198100925', '0000-00-00 00:00:00', '', 1, 0),
('0512-1982-00112', 20, 'Henry', 'Ricardo', 'Torres', 'Santos', 'M', 'La Lima, Cortes', '1982-02-01', 'Perito Mercantil y Contador Publico', 'Colonia el Higo, Calle Principal', '9712-0722', '2010-03-01', 10000.00, 'henrytorres199@gmail.com', 'Alis Duarte (Esposa)', '02-39-024391', 20, 7, 1, '2015-03-19 08:36:41', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0601-1976-00426', 50, 'Basilio ', 'Antonio', 'Ordoñez', 'Oseguera', 'M', 'El Tambor Marcobia, Choluteca', '1976-02-11', 'Vigilante', 'Barrio San MIguel', '9777-8928', '2014-02-01', 9600.00, 'basiantoni@yahoo.es', 'Margarita de Ordoñez ', '01401010239817', 50, 10, 1, '2015-03-26 11:54:34', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0601-1980-01489', 49, 'Santos ', 'Bernabe ', 'Funez', 'Rodas', 'M', 'Choluteca', '1980-06-11', 'Motorista', 'Barrio San Juan', '9966-7570', '2014-02-01', 9600.00, 'sbernabe@yahoo.com', 'Clara Funez 9570-8993', '01401010239821', 49, 10, 1, '2015-03-26 11:49:53', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0613-1979-00048', 97, 'Pedro', 'Antonio', 'Canales', 'Menjivar', 'M', 'Danli, el Paraiso', '1979-01-16', 'Comerciante', 'Colonia Altamira', '9568-5799', '2014-03-01', 9600.00, 'pedroacanales79@yahoo.es', 'Juan Canales 9506-1119', '01401010239835', 97, 10, 1, '2015-04-14 11:37:53', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0704-1971-00417', 118, 'Lety', 'Carolina ', 'Estrada', '', 'F', 'El Paraiso', '1971-05-22', 'Ama de Casa', 'Colonia Canada', '9881-5245', '2014-02-25', 9600.00, 'letyestrada71@gmail.com', 'Luis Meza 2773-1421', '01401010239849', 118, 20, 1, '2015-04-16 11:38:15', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0801-1954-02550', 63, 'Marco', 'Antonio', 'Lopez', 'Alvarez', 'M', 'Tegucigalpa', '1954-06-01', 'Perito Mercantil y Contador Publico', 'Colonia el Higo', '9507-7333', '2014-07-08', 9600.00, 'marcoantoniolopez64@yahoo.es', 'Yolanda corea de Lopez ', '01401010239853', 62, 13, 1, '2015-03-27 11:59:46', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0801-1958-01327', 47, 'Ruth', 'Esperanza', 'Amaya ', 'Giron', 'F', 'Tegucugalpa', '1958-02-26', 'Ama de Casa', 'Barrio el Parnaso', '9848-2083', '2014-02-01', 9600.00, 'ruthesperanza@yahoo.com', 'Luis Amaya Giron ', '01401010239867', 47, 10, 1, '2015-03-26 11:19:59', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0801-1960-07631', 5, 'David', 'Arnaldo', 'Madrid', 'Valenzuela', 'M', 'Tegucigalpa', '1960-08-25', 'Doctor en Medicina y Cirugia', 'Barrio Santa Marta', '3192-1225', '2014-01-25', 26775.00, 'drdavidmadrid@gmail.com', 'Dra. Ana Lidia Messen 31920970', '01401010239871', 6, 1, 1, '2015-03-18 10:05:04', '0801198922688', '2015-07-10 13:57:18', '0801198922688', 0, 0),
('0801-1961-06764', 134, 'Alejandro ', 'Ramon ', 'Carias', 'Moreno', 'M', 'Tegucigalpa', '1961-04-03', 'Motorista', 'Barrio San Juan', '9862-2627', '2010-09-01', 9600.00, 'alejandrorcm@yahoo.es', 'Miriam Pereira 2773-5681', '01401010239885', 134, 21, 1, '2015-04-16 15:29:04', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0801-1963-03862', 102, 'Angela', '', 'Aleman', 'Trejo', 'F', 'Tegucigalpa', '1963-07-23', 'Ama de Casa', 'Colonia Mata', '2773-4276', '2010-02-01', 9600.00, 'angeluz@yahoo.com', 'Olivia Pereira 2773-3843', '01401010239899', 102, 17, 1, '2015-04-14 15:15:54', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0801-1975-04308', 107, 'Kenneth', 'Orlando', 'Madrid', 'Valenzuela', 'M', 'Tegucigalpa', '1975-07-26', 'Ingeniero Industrial ', 'Barrio Las Mercedes', '9662-7180', '2010-04-05', 10000.00, 'kennor75mv@gmail.com', 'Dr. David Madrid 2773-0940', '01401010239904', 107, 18, 1, '2015-04-14 15:50:18', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('0801-1976-09877', 116, 'Deysi', 'Yamileth', 'Godoy', 'Godoy', 'F', 'Francisco Morazan', '1976-06-21', 'Perito Mercantil y Contador Publico', 'Barrio Suyapita', '9771-2404', '2011-02-01', 9600.00, 'deysigodoy@gmail.com', 'Maria Celenia Rodriguez ', '01401010239918', 116, 20, 1, '2015-04-16 11:31:09', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0801-1979-13887', 121, 'Carlos', 'Roberto', 'Euceda', 'Mayorga', 'M', 'Tegucigalpa', '1979-02-04', 'Vigilante', 'Barrio El Parnaso', '9511-4231', '2014-02-01', 9600.00, 'carlosroberto@yahoo.es', 'Sara Patricia de Euceda', '01401010239922', 121, 20, 1, '2015-04-16 15:13:25', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('0801-1993-07756', 36, 'Alan ', 'Ricardo', 'Granados', 'Galvez', 'M', 'Tegucigalpa', '1993-04-25', 'Perito Mercantil y Contador Publico', 'Barrio Saragoza', '9672-3134', '2013-10-03', 9600.00, 'alanricardo@yahoo.com', 'Cristina Galvez 9566-2873', '01401010239936', 36, 9, 1, '2015-03-25 11:09:41', '0801198922688', '2015-03-27 10:53:58', '0801198922688', 0, 1),
('0806-1972-00283', 2, 'Alba ', 'Adelina', 'Chavez', 'Membreño', 'F', 'Guaimaca, Francisco Morazan', '1972-08-21', 'Perito Mercantil y Bachiller en Computación  ', 'Barrio San Juan', '9899-0525', '2014-01-25', 35700.00, 'albachavezamor37@yahoo.es', 'Carmen Membreño 2769-4879', '01401010239940', 3, 1, 1, '2015-03-18 11:18:26', '0801198922688', '2018-02-24 10:32:31', '0318198100925', 1, 1),
('1001-1961-00150', 122, 'Francisco', 'Rigoberto', 'Sabillón', 'Meza', 'M', 'La esperanza, IntibucÃ¡', '1961-12-01', 'Conductor de maquinaria pesada', 'Colonia Los Forestales, Numero 2', '3170-4419', '2017-11-01', 9600.00, 'frigoberto@yahoo.com', 'Silvia Mejía (ESPOSA) 9702-5710', '01401010249764', 122, 20, 1, '2017-11-07 13:55:44', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('1001-1973-00116', 6, 'Welbin ', 'Denin', 'Castro', 'Mejia', 'M', 'La Esperanza', '1973-08-28', 'Licenciado en Pedagogía ', 'Barrio Suyapita', '9865-2670', '2014-01-25', 26775.00, 'ormepi2004@yahoo.es', 'Karla Castro 9727-1092', '01401010239954', 9, 1, 1, '2015-03-18 10:15:13', '0801198922688', '2015-07-10 13:57:36', '0801198922688', 0, 0),
('1007-1965-00304', 3, 'Santiago', '', 'Ventura', 'Muñoz', 'M', 'JesÃºs de Otoro, IntibucÃ¡', '1965-11-01', 'Licenciado en Pedagogía', 'Barrio \"Buena Esperanza\"', '9668-4892', '2018-01-25', 26775.00, 'sventura33@yahooo.es', 'Norma Janeth Cuellar (ESPOSA) 9996-7987', '05501010009552', 4, 1, 1, '2018-02-24 09:31:33', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('1009-1975-00044', 141, 'Carlos ', 'Omar', 'Grau', 'Gonzales', 'M', 'Masaguara, IntibucÃ¡', '1975-04-08', 'Bachiller en Computación  ', 'Barrio Buena Vista', '9657-6175', '2014-02-01', 9600.00, 'ograu33@hotmail.com', 'Daniela Isabel Molina 9564-1168', '01401010239968', 141, 21, 1, '2015-04-16 15:52:44', '0801198922688', '2017-12-22 10:22:21', '0318198100925', 1, 1),
('1010-1956-00040', 104, 'Antonio', '', 'Amaya', '', 'M', 'San Antonio, IntibucÃ¡', '1956-04-27', 'Perito Mercantil y Contador Público', 'Barrio Fátima', '3153-3840', '2016-04-04', 15000.00, 'antonioamaya@yahoo.com', 'Ana Marisela Rodriguez (Esposa) 9934-8649', '05501010000948', 104, 17, 1, '2016-04-20 09:57:10', '0318198100925', '0000-00-00 00:00:00', '', 1, 1),
('1201-1960-00153', 3, 'Bernardino', '', 'Reyes', 'Castillo', 'M', 'La Paz', '1960-09-22', 'Maestro de Educación Primaria ', 'Barrio el Parnaso', '9770-2277', '2014-01-25', 26775.00, 'bernardinoreyescastillo93@gmail.com', 'Maria Alejandra Reyes Argueta 9530-0078', '01401010239972', 4, 1, 1, '2015-03-18 09:35:11', '0801198922688', '2015-03-18 09:35:32', '0801198922688', 0, 1),
('1201-1984-01808', 23, 'Karen ', 'Gabriela', 'Padilla', 'Meza', 'F', '', '1984-11-12', 'Pasante Universitario de Ingeniería Civil', 'Barrio Abajo', '9812-2347', '2014-02-01', 9600.00, 'lggmeza@yahoo.com', 'Trinidad Concepción Meza 9673-6892', '01401010239986', 23, 8, 1, '2015-03-19 08:56:32', '0801198922688', '2015-03-19 09:05:51', '0801198922688', 1, 1),
('1203-1940-00051', 130, 'Alejandro', '', 'Castro', '', 'M', 'CabaÃƒÂ±as, La Paz', '1940-07-17', 'Labrador', 'El Porvenir', '2773-1017', '2010-07-07', 9600.00, 'alecas40@hotmail.com', 'Paola Castro', '01401010239990', 144, 21, 1, '2015-04-16 15:08:39', '0801198922688', '2016-12-30 15:03:35', '0801198922688', 0, 1),
('1207-1962-00052', 136, 'Benjamin', '', 'Bonilla', 'Gomez', 'M', 'Santa Barbara', '1962-08-19', 'Patrolero', 'Colonia Juan De La Cruz Avelar', '9685-8303', '2012-03-01', 10000.00, 'bbonilla62@yahoo.com', 'Maria Rita Albarenga Tabora 9677-2553', '01401010240009', 136, 21, 1, '2015-04-16 15:36:59', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('1214-1978-00135', 17, 'Ivett', 'Melissa', 'Zavala ', 'Rodriguez', 'F', 'Taulabe', '1978-09-29', 'Técnico en Tecnología de Alimentos', 'Barrio el Centro', '2773-2613', '2010-03-15', 17000.00, 'ivettzavala2013@yahoo.com', '2773-3611', '01401010240013', 17, 6, 1, '2015-03-18 15:11:54', '0801198922688', '2015-03-18 15:12:35', '0801198922688', 0, 1),
('1314-1962-00053', 93, 'Jorge', '', 'Castellanos', '', 'M', 'San Jose de Comayagua', '1962-04-23', 'Albañil', 'Barrio San Antonio', '9710-9299', '2014-07-01', 9600.00, 'jorgecastellanos@yahoo.com', 'Alba Zuniga (Esposa)', '01401010240027', 93, 10, 1, '2015-04-14 11:16:03', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('1502-1992-00559', 14, 'Glenda ', 'Estephany', 'Carranza', 'Fúnez', 'M', 'Juticalpa, Olancho', '1992-03-01', 'Perito Mercantil Y Contador Público', 'Colonia Mata', '3285-1404', '2015-03-01', 10000.00, 'carranza2015@gmail.com', 'Glenda Patricia Fúnez (Madre)88130541', '01401010240031', 14, 3, 1, '2015-05-21 08:29:48', '0318198100925', '2015-05-21 12:52:43', '0318198100925', 1, 1),
('1601-1977-00250', 68, 'Marlon', 'Danery', 'Fernández', 'Paz', 'M', 'Santa BÃƒÆ’Ã‚Â¡rbara, Santa BÃƒÆ’Ã‚Â¡rbara', '1977-03-03', 'Motorista y Preparador de cuerpos', 'Barrio Planes del Parnaso', '9954-1662', '2016-05-01', 9600.00, 'marlonfernandez16@yahoo.com', 'Evangelina Calix, 99430661', '05501010001738', 68, 13, 1, '2016-05-16 13:47:41', '0318198100925', '2016-08-12 15:57:02', '0801198922688', 1, 1),
('1618-2002-00092', 140, 'Juan', 'Miguel', 'Rodriguez', 'Bueso', 'M', 'Santa Barbara', '1967-01-06', 'Motorista', 'Barrio Suyapita', '9939-8342', '2014-02-01', 9600.00, 'jmiguelrb@yahoo.com', 'Denia Roxana Ordoñez (Esposa) 9728-9280', '02-39-046378', 140, 21, 1, '2015-04-16 15:49:37', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('1619-1960-00059', 6, 'Efraín', 'Aquiles ', 'Pereira', 'Sabillón', 'M', 'San Francisco de Ojuera, Santa BÃ¡rbara', '1960-04-23', 'Perito Mercantil y Contador Público', 'Barrio \"San Juan\" frente al Cementerio', '9727-1763', '2018-01-25', 26775.00, 'aquilesp51@gmail.com', 'Efraín Aquiles (HIJO)9772-9063', '05501010009483', 7, 1, 1, '2018-02-24 09:50:09', '0318198100925', '0000-00-00 00:00:00', '', 1, 0),
('1622-1989-00364', 143, 'Mario', 'Jose', 'Ponce', 'Vallecillo', 'M', 'Santa Barbara', '1989-08-21', 'Lic. Administracion de empresas', 'Barrio Fatima, Siguatepeque', '3164-6104', '2018-01-01', 9600.00, 'ninguno@gmail.com', 'Doris Danelia Davison (esposa) 87553037', '05501010009295', 37, 9, 1, '2018-01-08 11:19:04', '0318198100925', '2018-01-08 13:34:24', '0318198100925', 1, 1),
('1623-1959-00341', 120, 'Leoncio', '', 'Rios', '', 'M', 'Santa Barbara', '1959-12-06', 'Jornalero ', 'Barrio La Flores', '9811-8414', '2012-09-20', 9600.00, 'leorios@yahoo.es', 'Wendy Maribel Rios Nolasco ', '01401010240045', 120, 20, 1, '2015-04-16 11:44:55', '0801198922688', '0000-00-00 00:00:00', '', 0, 1),
('1623-1968-00189', 64, 'Jose', '', 'Calix', '', 'M', 'Las Vegas, Santa Barbara', '1968-04-15', 'Perito Mercantil y Contador Publico', 'Barrio Campo Alegre', '9797-0552', '2014-04-21', 9600.00, 'jose_kalix@yahoo.es', 'Diana Calix 9682-3491', '01401010240059', 64, 13, 1, '2015-03-27 12:02:59', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('1704-1984-00261', 68, 'Henry', 'Amalex', 'Cruz ', 'Romero', 'M', 'Aramesina, Valle', '1984-03-27', 'Policia', 'Barrio El Parnaso', '9582-8292', '2013-02-01', 9600.00, 'henryamalex@yahoo.com', 'Arlen Lucila velasquez 9847-6560', '01401010240063', 68, 13, 1, '2015-03-28 09:52:41', '0801198922688', '2016-03-28 10:33:19', '0318198100925', 0, 1),
('1805-1987-00021', 112, 'Elias', 'Santiago', 'Lopez', 'Hernandez', 'M', 'Jocon, Yoro', '1987-01-14', 'Ingeniero Forestal', 'Colonia El Higo', '9931-7743', '2014-02-27', 15000.00, 'slopez01@unitec.edu', 'Susana de Lopez 9460-7571', '01401010240077', 112, 20, 1, '2015-04-16 11:10:20', '0801198922688', '0000-00-00 00:00:00', '', 1, 1),
('1807-1960-00994', 104, 'Carlos', 'Alberto ', 'Estrada', 'Nuñez', 'M', 'Olanchito, Yoro', '1960-08-04', 'Maestro Jubilado ', 'Barrio San Juan', '9902-5074', '2014-03-12', 15000.00, 'carlosestrada624@hotmail.com', 'mis Hijos 2773-1354', '01401010240081', 104, 17, 1, '2015-04-14 15:31:41', '0801198922688', '0000-00-00 00:00:00', '', 0, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fotos`
--

DROP TABLE IF EXISTS `fotos`;
CREATE TABLE IF NOT EXISTS `fotos` (
  `FotoId` int(11) NOT NULL AUTO_INCREMENT,
  `Id` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `url` text COLLATE utf8_spanish_ci NOT NULL,
  `EmpVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  PRIMARY KEY (`FotoId`),
  KEY `EmpVarIdentidad` (`EmpVarIdentidad`)
) ENGINE=InnoDB AUTO_INCREMENT=191 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `fotos`
--

INSERT INTO `fotos` (`FotoId`, `Id`, `url`, `EmpVarIdentidad`) VALUES
(3, '20150730155837', '../fotos/20150730155837.jpg', '0318-1958-00308'),
(4, '20150730160240', '../fotos/20150730160240.jpg', ''),
(5, '20150730160355', '../fotos/20150730160355.jpg', '0801-1993-07756'),
(6, '20150730160436', '../fotos/20150730160436.jpg', '0501-1981-12134'),
(8, '20150730160941', '../fotos/20150730160941.jpg', '0318-1993-00488'),
(9, '20150731082540', '../fotos/20150731082540.jpg', '0318-1985-01365'),
(11, '20150731082958', '../fotos/20150731082958.jpg', '0318-1975-01108'),
(12, '20150731083111', '../fotos/20150731083111.jpg', ''),
(13, '20150731083138', '../fotos/20150731083138.jpg', '0318-1984-01112'),
(14, '20150731083254', '../fotos/20150731083254.jpg', '0318-1982-00918'),
(15, '20150731085049', '../fotos/20150731085049.jpg', '0410-1981-01245'),
(16, '20150731085242', '../fotos/20150731085242.jpg', '0318-1981-00925'),
(17, '20150731085355', '../fotos/20150731085355.jpg', '0318-1986-00143'),
(18, '20150731090149', '../fotos/20150731090149.jpg', ''),
(19, '20150731090232', '../fotos/20150731090232.jpg', '0318-1987-02101'),
(20, '20150731091112', '../fotos/20150731091112.jpg', '0318-1964-00106'),
(21, '20150731092042', '../fotos/20150731092042.jpg', '0318-1971-01120'),
(22, '20150731092505', '../fotos/20150731092505.jpg', '0318-1962-00777'),
(23, '20150731092723', '../fotos/20150731092723.jpg', '0318-1988-00522'),
(24, '20150731092914', '../fotos/20150731092914.jpg', '0318-1986-02251'),
(25, '20150731093012', '../fotos/20150731093012.jpg', '0318-1981-00615'),
(26, '20150731093209', '../fotos/20150731093209.jpg', '0301-1991-01049'),
(27, '20150731093320', '../fotos/20150731093320.jpg', '0318-1981-01458'),
(28, '20150731093433', '../fotos/20150731093433.jpg', '0318-1987-02080'),
(29, '20150731093601', '../fotos/20150731093601.jpg', '0301-1966-00535'),
(30, '20150731093659', '../fotos/20150731093659.jpg', '1623-1968-00189'),
(31, '20150731093748', '../fotos/20150731093748.jpg', '0303-1980-00395'),
(32, '20150731094007', '../fotos/20150731094007.jpg', ''),
(33, '20150731094102', '../fotos/20150731094102.jpg', '0318-1991-01599'),
(34, '20150731094409', '../fotos/20150731094409.jpg', ''),
(35, '20150731094601', '../fotos/20150731094601.jpg', '0318-1985-01133'),
(36, '20150731094633', '../fotos/20150731094633.jpg', '0510-1973-00784'),
(37, '20150731094724', '../fotos/20150731094724.jpg', '0318-1975-00350'),
(38, '20150731094825', '../fotos/20150731094825.jpg', '0301-1984-00883'),
(39, '20150731094916', '../fotos/20150731094916.jpg', '1009-1975-00044'),
(40, '20150731095011', '../fotos/20150731095011.jpg', '0318-1981-01838'),
(41, '20150731095159', '../fotos/20150731095159.jpg', '0601-1980-01489'),
(42, '20150731095358', '../fotos/20150731095358.jpg', '0306-1970-00180'),
(43, '20150731095447', '../fotos/20150731095447.jpg', '0318-1991-01598'),
(44, '20150731095613', '../fotos/20150731095613.jpg', '0201-1973-00205'),
(45, '20150731095656', '../fotos/20150731095656.jpg', '0318-1993-01445'),
(46, '20150731095850', '../fotos/20150731095850.jpg', '0318-1965-00044'),
(47, '20150731100339', '../fotos/20150731100339.jpg', '0318-1979-00986'),
(48, '20150731100427', '../fotos/20150731100427.jpg', ''),
(49, '20150731100520', '../fotos/20150731100520.jpg', '0318-1981-00326'),
(50, '20150731100611', '../fotos/20150731100611.jpg', '0318-1981-01228'),
(51, '20150731100712', '../fotos/20150731100712.jpg', '0318-1963-00043'),
(52, '20150731100751', '../fotos/20150731100751.jpg', '0801-1963-03862'),
(53, '20150731100854', '../fotos/20150731100854.jpg', '0318-1986-02309'),
(54, '20150731101109', '../fotos/20150731101109.jpg', '1502-1992-00559'),
(55, '20150731101221', '../fotos/20150731101221.jpg', '0318-1995-00259'),
(56, '20150731101506', '../fotos/20150731101506.jpg', '0318-1974-00472'),
(57, '20150731101835', '../fotos/20150731101835.jpg', '0303-1965-00283'),
(58, '20150731102144', '../fotos/20150731102144.jpg', '0318-1965-00088'),
(59, '20150731102246', '../fotos/20150731102246.jpg', '0318-1983-01068'),
(60, '20150731102518', '../fotos/20150731102518.jpg', '0318-1968-00009'),
(61, '20150731102554', '../fotos/20150731102554.jpg', '0318-1962-00653'),
(62, '20150731102802', '../fotos/20150731102802.jpg', '0801-1976-09877'),
(63, '20150731102933', '../fotos/20150731102933.jpg', '0318-1993-00826'),
(64, '20150731103900', '../fotos/20150731103900.jpg', '0318-1977-01734'),
(65, '20150731103938', '../fotos/20150731103938.jpg', '0318-1979-01235'),
(66, '20150731104146', '../fotos/20150731104146.jpg', '0601-1976-00426'),
(67, '20150731104226', '../fotos/20150731104226.jpg', ''),
(68, '20150731104307', '../fotos/20150731104307.jpg', ''),
(69, '20150731104349', '../fotos/20150731104349.jpg', '0318-1990-01293'),
(70, '20150731104435', '../fotos/20150731104435.jpg', '0318-1994-01508'),
(71, '20150801084631', '../fotos/20150801084631.jpg', '1314-1962-00053'),
(72, '20150801084830', '../fotos/20150801084830.jpg', '1214-1978-00135'),
(73, '20150801085719', '../fotos/20150801085719.jpg', '0318-1987-01370'),
(74, '20150801090855', '../fotos/20150801090855.jpg', '0318-1981-01612'),
(75, '20150801095814', '../fotos/20150801095814.jpg', '0318-1976-00558'),
(76, '20150801100028', '../fotos/20150801100028.jpg', '0318-1971-01280'),
(77, '20150801100228', '../fotos/20150801100228.jpg', '0318-1973-01130'),
(78, '20150803085048', '../fotos/20150803085048.jpg', '0318-1952-00479'),
(79, '20150803093653', '../fotos/20150803093653.jpg', '0318-1977-01340'),
(80, '20150804142931', '../fotos/20150804142931.jpg', '0318-1985-02478'),
(81, '20150804143514', '../fotos/20150804143514.jpg', '0801-1954-02550'),
(82, '20150804143626', '../fotos/20150804143626.jpg', '0318-1974-00629'),
(83, '20150804144034', '../fotos/20150804144034.jpg', '0318-1973-00833'),
(85, '20150804144758', '../fotos/20150804144758.jpg', '0318-1986-01570'),
(86, '20150804145313', '../fotos/20150804145313.jpg', '0318-1994-01546'),
(87, '20150804145638', '../fotos/20150804145638.jpg', ''),
(88, '20150804150132', '../fotos/20150804150132.jpg', '1807-1960-00994'),
(89, '20150804150230', '../fotos/20150804150230.jpg', ''),
(90, '20150804150312', '../fotos/20150804150312.jpg', '0303-1984-00387'),
(91, '20150805084640', '../fotos/20150805084640.jpg', '0318-1992-00109'),
(92, '20150805085921', '../fotos/20150805085921.jpg', '0308-1976-00113'),
(93, '20150805143832', '../fotos/20150805143832.jpg', '0318-1989-01337'),
(94, '20150807112552', '../fotos/20150807112552.jpg', '1201-1960-00153'),
(95, '20150811154228', '../fotos/20150811154228.jpg', '0318-1983-00862'),
(96, '20160116081759', '../fotos/20160116081759.jpg', ''),
(97, '20160518134223', '../fotos/20160518134223.jpg', '0318-1975-01343'),
(98, '20160518134508', '../fotos/20160518134508.jpg', '0311-1973-00192'),
(99, '20160518134707', '../fotos/20160518134707.jpg', '0318-1990-01080'),
(100, '20160518135215', '../fotos/20160518135215.jpg', '0318-1959-00616'),
(101, '20160518135332', '../fotos/20160518135332.jpg', '0318-1961-00595'),
(102, '20160518135444', '../fotos/20160518135444.jpg', '0318-1987-01103'),
(103, '20160518140040', '../fotos/20160518140040.jpg', '0318-1987-01188'),
(104, '20160518140531', '../fotos/20160518140531.jpg', '0310-1971-00103'),
(105, '20160518140814', '../fotos/20160518140814.jpg', '0613-1979-00048'),
(106, '20160518141235', '../fotos/20160518141235.jpg', '0301-1985-02353'),
(107, '20160518141655', '../fotos/20160518141655.jpg', '0318-1955-00537'),
(108, '20160518142316', '../fotos/20160518142316.jpg', '0321-1991-00078'),
(109, '20160518143428', '../fotos/20160518143428.jpg', '0318-1989-01020'),
(110, '20160518143526', '../fotos/20160518143526.jpg', '0318-1995-00496'),
(111, '20160518143941', '../fotos/20160518143941.jpg', '0318-1964-00366'),
(112, '20160518144012', '../fotos/20160518144012.jpg', '0801-1958-01327'),
(113, '20160518144306', '../fotos/20160518144306.jpg', '0310-1979-00104'),
(114, '20160518145840', '../fotos/20160518145840.jpg', '0318-1949-00624'),
(116, '20160519134243', '../fotos/20160519134243.jpg', '1207-1962-00052'),
(117, '20160519134804', '../fotos/20160519134804.jpg', '0303-1948-00037'),
(118, '20160519134857', '../fotos/20160519134857.jpg', '0318-1985-00920'),
(119, '20160519135442', '../fotos/20160519135442.jpg', '0501-1979-03612'),
(120, '20160519140748', '../fotos/20160519140748.jpg', '0510-1974-00111'),
(121, '20160519140858', '../fotos/20160519140858.jpg', '0801-1961-06764'),
(122, '20160519141120', '../fotos/20160519141120.jpg', '1203-1940-00051'),
(123, '20160519161744', '../fotos/20160519161744.jpg', '0318-1987-01439'),
(124, '20160519161821', '../fotos/20160519161821.jpg', '0601-1977-00250'),
(125, '20160520081152', '../fotos/20160520081152.jpg', '0321-1989-00120'),
(126, '20160520092655', '../fotos/20160520092655.jpg', '0704-1971-00417'),
(127, '20160523155507', '../fotos/20160523155507.jpg', '0801-1979-13887'),
(128, '20160524091431', '../fotos/20160524091431.jpg', '1010-1956-00040'),
(129, '20160524134048', '../fotos/20160524134048.jpg', '0209-1982-01573'),
(130, '20160525162028', '../fotos/20160525162028.jpg', '0318-1994-00792'),
(131, '20160526091335', '../fotos/20160526091335.jpg', '0318-1967-00717'),
(132, '20160526092333', '../fotos/20160526092333.jpg', '0508-1971-00077'),
(133, '20160526100949', '../fotos/20160526100949.jpg', '0301-1984-00417'),
(134, '20160602102157', '../fotos/20160602102157.jpg', '0303-1967-00340'),
(135, '20160607084519', '../fotos/20160607084519.jpg', '0318-1984-01974'),
(136, '20160607094636', '../fotos/20160607094636.jpg', '0318-1973-00004'),
(137, '20171101091750', '../fotos/20171101091750.jpg', ''),
(138, '20171114114319', '../fotos/20171114114319.jpg', ''),
(139, '20171114152101', '../fotos/20171114152101.jpg', ''),
(140, '20171114153130', '../fotos/20171114153130.jpg', '0318-1980-00515'),
(141, '20171114153241', '../fotos/20171114153241.jpg', '1805-1987-00021'),
(142, '20171114153327', '../fotos/20171114153327.jpg', '0318-1980-02048'),
(143, '20171114153425', '../fotos/20171114153425.jpg', '0318-1983-01551'),
(144, '20171114153545', '../fotos/20171114153545.jpg', '0301-1974-00128'),
(145, '20171115084218', '../fotos/20171115084218.jpg', '1601-1977-00250'),
(146, '20171115084313', '../fotos/20171115084313.jpg', '0318-1994-01822'),
(147, '20171116090313', '../fotos/20171116090313.jpg', '0318-1976-01179'),
(148, '20171116091851', '../fotos/20171116091851.jpg', '0801-1960-07631'),
(149, '20171116134506', '../fotos/20171116134506.jpg', '0318-1983-00703'),
(150, '20171117112021', '../fotos/20171117112021.jpg', '0318-1992-00888'),
(151, '20171117142347', '../fotos/20171117142347.jpg', ''),
(152, '20171118083152', '../fotos/20171118083152.jpg', '0306-1955-00154'),
(153, '20171118085738', '../fotos/20171118085738.jpg', '0318-1968-00412'),
(154, '20171118092057', '../fotos/20171118092057.jpg', '0318-1945-00361'),
(155, '20171206094651', '../fotos/20171206094651.jpg', '0318-1996-00983'),
(156, '20171206113201', '../fotos/20171206113201.jpg', '0318-1994-01674'),
(157, '20171212134918', '../fotos/20171212134918.jpg', '0318-1951-00407'),
(158, '20171212140119', '../fotos/20171212140119.jpg', '0318-1981-01537'),
(159, '20171219120322', '../fotos/20171219120322.jpg', '1001-1961-00150'),
(160, '20180301093142', '../fotos/20180301093142.jpg', ''),
(161, '20180301093236', '../fotos/20180301093236.jpg', '0501-1959-01522'),
(162, '20180301115308', '../fotos/20180301115308.jpg', '0501-1974-07578'),
(164, '20180301145206', '../fotos/20180301145206.jpg', '0318-1960-00120'),
(165, '20180301150947', '../fotos/20180301150947.jpg', '0301-1970-01379'),
(166, '20180301153525', '../fotos/20180301153525.jpg', '0318-1964-01135'),
(167, '20180301153554', '../fotos/20180301153554.jpg', '1007-1965-00304'),
(168, '20180305093510', '../fotos/20180305093510.jpg', '0301-1990-00321'),
(169, '20180306104338', '../fotos/20180306104338.jpg', '0318-1980-01312'),
(170, '20180309083704', '../fotos/20180309083704.jpg', '0301-1989-00851'),
(171, '20180426110018', '../fotos/20180426110018.jpg', ''),
(172, '20180426110110', '../fotos/20180426110110.jpg', '1619-1960-00059'),
(174, '20180504111933', '../fotos/20180504111933.jpg', '0318-1989-00056'),
(175, '20180504151138', '../fotos/20180504151138.jpg', '0303-1950-00122'),
(176, '20180507085647', '../fotos/20180507085647.jpg', '0318-1997-01897'),
(177, '20180510091247', '../fotos/20180510091247.jpg', '0318-1947-00499'),
(178, '20180510095254', '../fotos/20180510095254.jpg', '0318-1989-00431'),
(179, '20180510100652', '../fotos/20180510100652.jpg', '0510-1990-01569'),
(180, '20180511153124', '../fotos/20180511153124.jpg', '1201-1984-01808'),
(181, '20180511153803', '../fotos/20180511153803.jpg', '0318-1994-00063'),
(182, '20180514113226', '../fotos/20180514113226.jpg', '0318-1976-01767'),
(183, '20180516082235', '../fotos/20180516082235.jpg', '0318-1995-00314'),
(184, '20180516082453', '../fotos/20180516082453.jpg', '0501-1994-08830'),
(185, '20180517084103', '../fotos/20180517084103.jpg', '0318-1974-01125'),
(186, '20180525132551', '../fotos/20180525132551.jpg', '1622-1989-00364'),
(187, '20180605083721', '../fotos/20180605083721.jpg', '0318-1967-00362'),
(188, '20180613091949', '../fotos/20180613091949.jpg', '0311-1981-00362'),
(189, '20180706143825', '../fotos/20180706143825.jpg', ''),
(190, '20180814092638', '../fotos/20180814092638.jpg', '0318-1991-00909');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modulos`
--

DROP TABLE IF EXISTS `modulos`;
CREATE TABLE IF NOT EXISTS `modulos` (
  `ModVarCod` int(11) NOT NULL,
  `ModVarNomb` text COLLATE utf8_spanish_ci NOT NULL,
  PRIMARY KEY (`ModVarCod`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `modulos`
--

INSERT INTO `modulos` (`ModVarCod`, `ModVarNomb`) VALUES
(0, 'Informática'),
(1, 'Recuros humanos y Planilla'),
(2, 'Control Tributario'),
(3, 'Catastro'),
(4, 'Registro y Control de Ayudas'),
(5, 'Tesorería'),
(6, 'Relaciones públicas'),
(7, 'Desarrollo comunitario'),
(8, 'UMA'),
(9, 'Contabilidad'),
(10, 'Desarrollo Comunitario (Planilla)'),
(11, 'Auditoria'),
(12, 'Ingenieria Municipal'),
(13, 'Biblioteca'),
(14, 'Justicia Municipal'),
(15, 'Sueldos y Salarios');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `moduusuario`
--

DROP TABLE IF EXISTS `moduusuario`;
CREATE TABLE IF NOT EXISTS `moduusuario` (
  `MusIntContador` int(11) NOT NULL AUTO_INCREMENT,
  `ModVarCod` int(11) NOT NULL,
  `UsuVarCodigo` varchar(13) COLLATE utf8_spanish_ci NOT NULL,
  PRIMARY KEY (`MusIntContador`),
  KEY `ModVarCod` (`ModVarCod`),
  KEY `UsuVarCodigo` (`UsuVarCodigo`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `moduusuario`
--

INSERT INTO `moduusuario` (`MusIntContador`, `ModVarCod`, `UsuVarCodigo`) VALUES
(1, 0, '0318198600143'),
(4, 0, '0318198702101'),
(5, 0, '0318199301553'),
(6, 1, '0318198100925'),
(7, 1, '0801198922688'),
(8, 3, '0318199101598'),
(9, 15, '0318198301068'),
(10, 10, '0000000000001'),
(11, 5, '0318196400653'),
(12, 7, '1807196000994'),
(13, 7, '0318197901235'),
(14, 7, '0318198501133'),
(15, 7, '0303198400387'),
(16, 7, '0318198701439'),
(17, 7, '0318198801135'),
(18, 0, '0801197504308'),
(19, 2, '0318197501108'),
(20, 2, '0318199001293'),
(21, 6, '0318199200109'),
(22, 6, '0318199400063'),
(23, 6, '0318197400833'),
(24, 4, '0318199500259'),
(25, 7, '1010195600040'),
(26, 9, '0318198401112'),
(27, 0, '0318199301068'),
(28, 3, '0318198602251'),
(29, 3, '0318196800535'),
(30, 3, '0318197701340'),
(31, 3, '0318198100615'),
(32, 3, '0303198600395'),
(33, 3, '0318199307756'),
(34, 3, '0318199101599'),
(35, 3, '0318199500496'),
(36, 3, '0318198900710'),
(37, 3, '0318198900431'),
(38, 3, '0318199600983'),
(39, 3, '0318199501565'),
(40, 3, '0318199801233'),
(41, 3, '0601197600426');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nivelusuario`
--

DROP TABLE IF EXISTS `nivelusuario`;
CREATE TABLE IF NOT EXISTS `nivelusuario` (
  `NivIntContador` int(11) NOT NULL AUTO_INCREMENT,
  `UstIntContador` int(11) NOT NULL,
  `UsuVarCodigo` varchar(13) COLLATE utf8_spanish_ci NOT NULL,
  PRIMARY KEY (`NivIntContador`),
  KEY `UstIntContador` (`UstIntContador`),
  KEY `UsuVarCodigo` (`UsuVarCodigo`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `nivelusuario`
--

INSERT INTO `nivelusuario` (`NivIntContador`, `UstIntContador`, `UsuVarCodigo`) VALUES
(1, 1, '0318198600143'),
(5, 1, '0318198702101'),
(6, 2, '0318199301553'),
(7, 1, '0318198100925'),
(8, 1, '0801198922688'),
(9, 1, '0318199101598'),
(10, 1, '0318198301068'),
(11, 1, '0000000000001'),
(12, 2, '0318196400653'),
(13, 1, '1807196000994'),
(14, 2, '0318197901235'),
(15, 2, '0318198501133'),
(16, 2, '0303198400387'),
(17, 2, '0318198701439'),
(18, 2, '0318198801135'),
(19, 1, '0801197504308'),
(20, 1, '0318197501108'),
(21, 1, '0318199001293'),
(22, 1, '0318199200109'),
(23, 1, '0318199400063'),
(24, 1, '0318197400833'),
(25, 1, '0318199500259'),
(26, 1, '1010195600040'),
(27, 1, '0318198401112'),
(28, 1, '0318199301068'),
(29, 1, '0318198602251'),
(30, 1, '0318196800535'),
(31, 1, '0318197701340'),
(32, 1, '0318198100615'),
(33, 2, '0303198600395'),
(34, 2, '0318199307756'),
(35, 2, '0318199101599'),
(36, 2, '0318199500496'),
(37, 2, '0318198900710'),
(38, 2, '0318198900431'),
(39, 2, '0318199600983'),
(40, 2, '0318199501565'),
(41, 2, '0318199801233'),
(42, 2, '0601197600426');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `UsuVarCodigo` varchar(13) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarPriNomb` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarSegNomb` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarPriApel` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarSegApel` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarSexo` varchar(1) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarDir` text COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarTel` varchar(11) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarUsuario` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarPass` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarEmail` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `UsuVarMod` int(11) NOT NULL,
  `UsuVarEstatus` tinyint(1) NOT NULL,
  `UsuVarTipo` int(11) NOT NULL,
  `UsuVarFechaCreacion` date NOT NULL,
  PRIMARY KEY (`UsuVarCodigo`),
  KEY `UsuVarMod` (`UsuVarMod`),
  KEY `UsuVarTipo` (`UsuVarTipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`UsuVarCodigo`, `UsuVarPriNomb`, `UsuVarSegNomb`, `UsuVarPriApel`, `UsuVarSegApel`, `UsuVarSexo`, `UsuVarDir`, `UsuVarTel`, `UsuVarUsuario`, `UsuVarPass`, `UsuVarEmail`, `UsuVarMod`, `UsuVarEstatus`, `UsuVarTipo`, `UsuVarFechaCreacion`) VALUES
('0000000000001', 'Usuario', '', 'Prueba', '', 'M', 'Municipalidad', '0000-0000', 'admin', 'admin', 'admin@gmail.com', 10, 1, 1, '2015-05-21'),
('0303198400387', 'Iris', 'Yolanda', 'Araque', 'Gomez', 'F', 'Aldea San Isidro', '3306-6824', 'IrisA', 'pmiaj', 'irisaraque08@yahoo.es', 7, 1, 2, '2015-07-08'),
('0303198600395', 'Oscar', '', 'Chavez', '', 'M', 'Barrio el Parnaso', '9661-4873', 'ochavez', 'ochavez', 'notiene@gmail.com', 3, 1, 2, '2016-11-21'),
('0318196400653', 'Olman', 'Ruben', 'Meza', 'Martinez', 'M', 'Barrio Santa Martha', '2773-3393', 'Olman', 'Omeza', 'olmanruben62@yahoo.com', 5, 1, 2, '2015-05-21'),
('0318196800535', 'Juan', 'Ramon', 'Garcia', '', 'M', 'Colonia los Angeles', '9854-9305', 'jgarcia', 'jgracia', 'juangarcia201666@yahoo.com', 3, 1, 1, '2016-11-21'),
('0318197400833', 'Glenda', '', 'Meza', '', 'F', 'Bo. Abajo', '8938-3193', 'glenda', 'glenda', 'genuineglendameza@yahoo.es', 6, 1, 1, '2016-04-26'),
('0318197501108', 'Alex', 'Francisco', 'Villatoro', 'Martinez', 'M', 'Bo. San Miguel', '9904-7554', 'avillatoro', 'avillatoro', 'alexvillatoro00@yahoo.es', 2, 1, 1, '2016-02-29'),
('0318197701340', 'Marcio', '', 'Molina', 'Padilla', 'M', 'Barrio Macaruya', '3171-2141', 'mmolina', 'mmolina', 'marcio-mpad@yahoo.com', 3, 1, 1, '2016-11-21'),
('0318197901235', 'Carlos', 'Alexis', 'Lazo', 'Cardona', 'M', 'Aldea El Potrerillos', '9956-4088', 'clazo', 'clazo', 'clazo@gmail.com', 7, 1, 2, '2015-07-08'),
('0318198100615', 'Enma', 'Leticia', 'Lopez', 'Trejo', 'F', 'Colonia Avelar', '9770-0320', 'elopez', 'elopez', 'trejoenma@yahoo.com', 3, 0, 1, '2016-11-21'),
('0318198100925', 'Elvyn', 'Lenin', 'Cabrera', 'Hernandez', 'M', 'Bo. Santa Marta', '9873-8554', 'ecabrera', 'ecabrera', 'ecabrerahernandez@yahoo.com', 1, 1, 1, '2015-03-11'),
('0318198301068', 'ADELA', 'VIRGINIA', 'MEDINA', 'SUAZO', 'F', 'BARRIO ALTOS DE FATIMA', '9733-9543', 'AVIRGINIA', 'AVIRGINIA', 'titiax_2009@yahoo.es', 4, 1, 1, '2015-05-11'),
('0318198401112', 'Lorena', '', 'Diaz', '', 'F', 'Bo.', '9883-9925', 'lorena', 'lorena', 'dieloren@hotmail.com', 9, 1, 1, '2016-08-12'),
('0318198501133', 'Orfa', 'Yaneth', 'Meza', 'Urquia', 'F', 'El Porvenir', '9711-3772', 'omeza', 'omeza', 'orfa_meza0904@hotmail.com', 7, 1, 2, '2015-07-08'),
('0318198600143', 'Erick', 'Josue', 'Vásquez', 'Polanco', 'M', 'Bo. San Francisco', '3342-8231', 'evasquez', 'admin', 'erjovasquezp@gmail.com', 0, 1, 1, '2015-01-06'),
('0318198602251', 'Eduard', '', 'Velasquez', '', 'M', 'Barrio San Antonio', '3268-6498', 'evelasquez', 'evelasquez', 'eduardfranciscomolina@gmail.com', 3, 1, 1, '2016-11-21'),
('0318198701439', 'Lesbia', 'Gerogina', 'Lazzaroni', 'Miranda', 'F', 'Barrio El Carmen', '9651-4623', 'lazzaroni', '2486lazza', 'ginalazza.01@gmail.com', 7, 1, 2, '2015-07-08'),
('0318198702101', 'Erik', 'David', 'Fonseca', 'Portillo', 'M', 'Bo. Abajo', '2773-3821', 'efonseca', 'admin', 'erikdavid87@gmail.com', 0, 1, 1, '2015-01-10'),
('0318198801135', 'Héctor', 'Ramón', 'Chávez', 'Solís', 'M', 'Barrio San Luis de Aguas Calientes', '3259-2400', 'hacha', 'hacha123', 'andrecha16@hotmail.com', 7, 0, 2, '2015-07-08'),
('0318198900431', 'Jorge', 'Enrique', 'Meza', 'Palma', 'M', 'Barrio San Juan', '9543-0428', 'jmeza', 'jmeza', 'meza.jorge89@gmail.com', 3, 1, 2, '2016-11-21'),
('0318198900710', 'Jorge', 'Antonio', 'Villeda', 'Gomez', 'M', 'Barrio Maracuya', '9955-6252', 'jvilleda', 'jvilleda', 'jorgevg89@aol.com', 3, 1, 2, '2016-11-21'),
('0318199001293', 'Jenny', 'Alexandra', 'Molina', 'Portillo', 'F', 'Bo. Santa Marta', '3256-2033', 'Alexandra Molina', 'tributacion', 'molinalopez_24@yahoo.com', 2, 1, 1, '2016-02-29'),
('0318199101598', 'Alejandra', 'Liliana', 'Anderson', 'Espinal', 'F', 'Bo. San Antonio', '9907-4158', 'alejandra', 'alejandra', 'ametza03@gmail.com', 3, 1, 1, '2015-05-06'),
('0318199101599', 'Eliasar', '', 'Orellana', '', 'M', 'Barrio El carmen', '0000-0000', 'eorellana', 'eorellana', 'eliasar.fernandez@yahoo.com', 3, 1, 2, '2016-11-21'),
('0318199200109', 'Carlos', 'Alfredo', 'Dominguez', 'Cabrera', 'M', 'Bo. El Parnaso', '9997-4836', 'carlos', 'carlos', 'carlosalfredo_dominguez@yahoo.com', 6, 1, 1, '2016-04-26'),
('0318199301068', 'Cesar', '', 'Santos', '', 'M', 'Bo. ', '9904-0477', 'csantos', 'csantos', 'reicad10@yahoo.com', 0, 1, 1, '2016-11-21'),
('0318199301553', 'David', 'Enmanuel', 'Bonilla', 'Rodriguez', 'M', 'B san Juan', '9514-8567', 'mcom', 'admin', 'trans.1993@outlook.es', 0, 0, 2, '2015-03-05'),
('0318199307756', 'Alan ', 'Ricardo', 'Granados', 'Galvez', 'M', 'Barrio Zaragoza, una cuadra ala este del carwash la bendicion', '0000-0000', 'Alan Granados', 'Mariposa', 'alangranados41@yahoo.com', 3, 1, 2, '2016-11-21'),
('0318199400063', 'Nestor', 'Antonio', 'Zelaya', 'Gonzales', 'M', 'Bo. San Francisco', '8963-5555', 'nestor', 'nestor', 'nantonio47@yahoo.com', 6, 1, 1, '2016-04-26'),
('0318199500259', 'Elisa', '', 'Castro', '', 'F', 'Bo.', '0000-0000', 'ecastro', 'ecastro', 'nada@nada.com', 4, 1, 1, '2016-05-03'),
('0318199500496', 'Eliaquin', '', 'Moreira', '', 'M', 'Barrio La Primavera', '3179-3423', 'emoreira', 'emoreira', 'eliaquinmoreira@gmail.com', 3, 1, 2, '2016-11-21'),
('0318199501565', 'Josue', 'Edilberto', 'Hernandez', '', 'M', 'Barrio San Miguel', '9601-8108', 'jhernandez', 'jhernandez', 'notiene@gmail.com', 3, 1, 2, '2016-11-22'),
('0318199600983', 'Carlos', 'Enrique', 'Torres', 'Avila', 'M', 'Barrio el Parnaso', '9739-2002', 'ctorres', 'ctorres', 'notiene@gmail.com', 3, 1, 2, '2016-11-22'),
('0318199801233', 'Antony', 'Jaziel', 'Ramos', 'Santos', 'M', 'Aldea Villa Alicia', '9466-0797', 'aramos', 'aramos', 'notine@gmail.com', 3, 1, 2, '2016-11-22'),
('0601197600426', 'Basilio', '', 'Ordoñes', '', 'M', 'Barrio San Miguel', '8988-6134', 'bordoñes', 'bordoñes', 'notiene@gmail.com', 3, 1, 2, '2016-11-22'),
('0801197504308', 'Kenneth', '', 'Madrid', '', 'M', 'Bo. Las Mercedes', '9662-7180', 'kenneth', 'kenneth', 'kennor75mv@gmail.com', 0, 1, 1, '2016-01-04'),
('0801198922688', 'Alejandro', 'David', 'Espinoza', 'Hernandez', 'M', 'Bo. San Miguel', '9488-5185', 'espinozah', 'espinozah', 'alejo_metalica_16@yahoo.es', 1, 1, 1, '2015-03-11'),
('1010195600040', 'Antonio', '', 'Amaya', '', 'M', 'Bo. Fatima', '3153-3840', 'amaya', 'amaya', 'notiene@gmail.com', 7, 1, 1, '2016-06-02'),
('1807196000994', 'Carlos', 'Alberto', 'Estrada', 'Nuñez', 'M', 'Barrio San Juan', '9902-5074', 'fluya', '0261960', 'carlosestrada624@hotmail.com', 7, 0, 1, '2015-07-06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usutipo`
--

DROP TABLE IF EXISTS `usutipo`;
CREATE TABLE IF NOT EXISTS `usutipo` (
  `UstIntContador` int(11) NOT NULL,
  `UstTipo` varchar(25) COLLATE utf8_spanish_ci NOT NULL,
  PRIMARY KEY (`UstIntContador`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usutipo`
--

INSERT INTO `usutipo` (`UstIntContador`, `UstTipo`) VALUES
(1, 'Jefe departamento'),
(2, 'Empleado');

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cargos`
--
ALTER TABLE `cargos`
  ADD CONSTRAINT `cargos_ibfk_1` FOREIGN KEY (`DepIntId`) REFERENCES `departamentos` (`DepIntId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `moduusuario`
--
ALTER TABLE `moduusuario`
  ADD CONSTRAINT `moduusuario_ibfk_1` FOREIGN KEY (`ModVarCod`) REFERENCES `modulos` (`ModVarCod`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `moduusuario_ibfk_2` FOREIGN KEY (`UsuVarCodigo`) REFERENCES `usuarios` (`UsuVarCodigo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `nivelusuario`
--
ALTER TABLE `nivelusuario`
  ADD CONSTRAINT `nivelusuario_ibfk_1` FOREIGN KEY (`UstIntContador`) REFERENCES `usutipo` (`UstIntContador`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `nivelusuario_ibfk_2` FOREIGN KEY (`UsuVarCodigo`) REFERENCES `usuarios` (`UsuVarCodigo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`UsuVarMod`) REFERENCES `modulos` (`ModVarCod`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `usuarios_ibfk_2` FOREIGN KEY (`UsuVarTipo`) REFERENCES `usutipo` (`UstIntContador`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
