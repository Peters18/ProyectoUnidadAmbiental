-- phpMyAdmin SQL Dump
-- version 4.6.4
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-12-2018 a las 15:15:15
-- Versión del servidor: 5.7.14
-- Versión de PHP: 5.6.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `uma`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin`
--

CREATE TABLE `admin` (
  `IdAdmin` int(11) NOT NULL,
  `AdmVarAdmin` varchar(50) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `admin`
--

INSERT INTO `admin` (`IdAdmin`, `AdmVarAdmin`) VALUES
(1, 'Ing. Roberto Martínez');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `agenda`
--

CREATE TABLE `agenda` (
  `IdAgenda` int(11) NOT NULL,
  `AgeDateFechaInicial` date NOT NULL,
  `AgeDateFechaFinal` date DEFAULT NULL,
  `AgeVarEvento` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `AgeTextDescripcion` text COLLATE utf8_spanish_ci NOT NULL,
  `AgeTextLugar` text COLLATE utf8_spanish_ci NOT NULL,
  `AgeTextRecursos` text COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `agenda`
--

INSERT INTO `agenda` (`IdAgenda`, `AgeDateFechaInicial`, `AgeDateFechaFinal`, `AgeVarEvento`, `AgeTextDescripcion`, `AgeTextLugar`, `AgeTextRecursos`) VALUES
(1, '2018-12-15', NULL, 'sta vaina', 'nose', 'nose ', 'nose'),
(2, '2018-12-15', NULL, 'sta vaina1', 'no se 1', 'si se', 'asaber');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alcalde`
--

CREATE TABLE `alcalde` (
  `IdAlcalde` int(11) NOT NULL,
  `AlVarNombre` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `AlVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `alcalde`
--

INSERT INTO `alcalde` (`IdAlcalde`, `AlVarNombre`, `AlVarIdentidad`) VALUES
(1, 'Juan Carlos Morales Pacheco', '0318-1976-00558');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `IdCategoria` int(11) NOT NULL,
  `CatVarCategoria` varchar(50) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`IdCategoria`, `CatVarCategoria`) VALUES
(1, 'Corte de Árbol'),
(2, 'Desechos Sólidos'),
(3, 'Perforación de Pozos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `constanciacorte`
--

CREATE TABLE `constanciacorte` (
  `ConcIdConstaciaCorte` int(11) NOT NULL,
  `ConcVarNumeroCons` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ConcVarEmpleado` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ConcDatFecha` date NOT NULL,
  `ConcTimHora` time NOT NULL,
  `ConcVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  `ConcVarContribuyente` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ConcVarLugar` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ConcVarCategoria` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ConcVarTipoArbol` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ConcVarCantidadAr` int(11) NOT NULL,
  `ConcVarInspeccion` varchar(200) COLLATE utf8_spanish_ci NOT NULL,
  `ConcVarRecomendaciones` varchar(200) COLLATE utf8_spanish_ci NOT NULL,
  `ConcDecPagoTotal` decimal(10,2) NOT NULL,
  `JefcVarNombre` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ConcTextImagen` text COLLATE utf8_spanish_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `constanciacorte`
--

INSERT INTO `constanciacorte` (`ConcIdConstaciaCorte`, `ConcVarNumeroCons`, `ConcVarEmpleado`, `ConcDatFecha`, `ConcTimHora`, `ConcVarIdentidad`, `ConcVarContribuyente`, `ConcVarLugar`, `ConcVarCategoria`, `ConcVarTipoArbol`, `ConcVarCantidadAr`, `ConcVarInspeccion`, `ConcVarRecomendaciones`, `ConcDecPagoTotal`, `JefcVarNombre`, `ConcTextImagen`) VALUES
(2, '121', ' ADELA MEDINA', '2018-12-14', '15:13:23', '1111-1111-11111', 'a b c d', 'San Juan', 'Corte De Árbol', 'Pino', 1, '-No se\r\n-que pex', '-Si se\r\n-Saber', '1234.00', 'Ing. Santiago Lopez', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `constanciadesechos`
--

CREATE TABLE `constanciadesechos` (
  `CondIdConstanciaDese` int(11) NOT NULL,
  `CondVarNumeroCons` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  `CondVarEmpleado` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `CondDatFecha` date NOT NULL,
  `CondTimHora` time NOT NULL,
  `CondVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  `CondVarContribuyente` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `CondVarNegocio` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `CondVarCategoria` varchar(20) COLLATE utf8_spanish_ci NOT NULL,
  `CondVarInspeccion` text COLLATE utf8_spanish_ci NOT NULL,
  `CondDecPagoTotal` decimal(10,2) NOT NULL,
  `JefdVarNombre` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `CondTextImagen` text COLLATE utf8_spanish_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `constanciadesechos`
--

INSERT INTO `constanciadesechos` (`CondIdConstanciaDese`, `CondVarNumeroCons`, `CondVarEmpleado`, `CondDatFecha`, `CondTimHora`, `CondVarIdentidad`, `CondVarContribuyente`, `CondVarNegocio`, `CondVarCategoria`, `CondVarInspeccion`, `CondDecPagoTotal`, `JefdVarNombre`, `CondTextImagen`) VALUES
(1, '123', ' ADELA MEDINA', '2018-12-17', '11:31:03', '2222-2222-22222', 'Pedro Luis Armas Sorto', 'Texaco Valeriano', 'Desechos Sólidos', '-No que onda', '123.00', 'Ing. Santiago Lopez', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `constanciapozo`
--

CREATE TABLE `constanciapozo` (
  `ConpIdConstaciaPozo` int(11) NOT NULL,
  `ConpVarNumeroCons` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ConpVarEmpleado` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ConpDatFecha` date NOT NULL,
  `ConpTimHora` time NOT NULL,
  `ConpVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  `ConpVarContribuyente` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ConpVarLugar` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ConpVarCategoria` varchar(20) COLLATE utf8_spanish_ci NOT NULL,
  `ConpVarInspeccion` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ConpDecPagoTotal` decimal(10,2) NOT NULL,
  `JefpVarNombre` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ConpTextImagen` text COLLATE utf8_spanish_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `constanciapozo`
--

INSERT INTO `constanciapozo` (`ConpIdConstaciaPozo`, `ConpVarNumeroCons`, `ConpVarEmpleado`, `ConpDatFecha`, `ConpTimHora`, `ConpVarIdentidad`, `ConpVarContribuyente`, `ConpVarLugar`, `ConpVarCategoria`, `ConpVarInspeccion`, `ConpDecPagoTotal`, `JefpVarNombre`, `ConpTextImagen`) VALUES
(1, '122', ' ADELA MEDINA', '2018-12-17', '11:27:49', '2222-2222-22222', 'Pedro Luis Armas Sorto', 'San Juan', 'Perforación de Pozos', '-No se', '123.00', 'Ing. Santiago Lopez', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contratistas`
--

CREATE TABLE `contratistas` (
  `ContIdContador` int(11) NOT NULL,
  `ContVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarPriNomb` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarSegNomb` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarPriApel` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarSegApel` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarSexo` varchar(1) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarDireccion` text COLLATE utf8_spanish_ci NOT NULL,
  `ContVarTel` varchar(9) COLLATE utf8_spanish_ci NOT NULL,
  `CantVarMunicipio` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarEstCivil` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarOcupacion` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `CantVarDepartamento` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ContIntEstado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `contratistas`
--

INSERT INTO `contratistas` (`ContIdContador`, `ContVarIdentidad`, `ContVarPriNomb`, `ContVarSegNomb`, `ContVarPriApel`, `ContVarSegApel`, `ContVarSexo`, `ContVarDireccion`, `ContVarTel`, `CantVarMunicipio`, `ContVarEstCivil`, `ContVarOcupacion`, `CantVarDepartamento`, `ContIntEstado`) VALUES
(2, '2222-2222-22222', 'Pedro', 'Luis', 'Armas', 'Sorto', 'M', 'Que pedo', '1111-1111', 'A saber', 'Soltero (a)', 'A', 'A jaber que pex', 1),
(4, '1111-1111-11111', 'asdsad', 'asd', 'asd', 'asd', 'F', 'asd', '2222-2222', 'asd', 'Casado (a)', 'asd', 'asd', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contratos`
--

CREATE TABLE `contratos` (
  `ContIdContrato` int(11) NOT NULL,
  `ConVarNumContrato` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ContDatFecha` date NOT NULL,
  `ContDatFechaInicio` date NOT NULL,
  `ContVarIDuracion` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContDatFechaFinal` date NOT NULL,
  `ContTimHora` time NOT NULL,
  `ContVarEmpleado` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarRubro` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarContribuyente` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ContDecPagoTotal` decimal(10,2) NOT NULL,
  `ContVarAlcalde` varchar(100) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `contratos`
--

INSERT INTO `contratos` (`ContIdContrato`, `ConVarNumContrato`, `ContDatFecha`, `ContDatFechaInicio`, `ContVarIDuracion`, `ContDatFechaFinal`, `ContTimHora`, `ContVarEmpleado`, `ContVarRubro`, `ContVarIdentidad`, `ContVarContribuyente`, `ContDecPagoTotal`, `ContVarAlcalde`) VALUES
(1, '1', '2018-12-16', '2019-02-16', '2', '2019-02-16', '23:30:27', ' ADELA MEDINA', 'Drogas xd', '1111-1111-11111', 'Pedro Luis Armas Sorto', '10000.00', 'Juan Carlos Morales Pacheco');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contribuyentes`
--

CREATE TABLE `contribuyentes` (
  `ContIdContador` int(11) NOT NULL,
  `ContVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarPriNomb` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarSegNomb` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarPriApel` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarSegApel` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarSexo` varchar(1) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarDireccion` text COLLATE utf8_spanish_ci NOT NULL,
  `ContVarTel` varchar(9) COLLATE utf8_spanish_ci NOT NULL,
  `CantVarMunicipio` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarEstCivil` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `ContVarOcupacion` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `CantVarDepartamento` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `ContIntEstado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `contribuyentes`
--

INSERT INTO `contribuyentes` (`ContIdContador`, `ContVarIdentidad`, `ContVarPriNomb`, `ContVarSegNomb`, `ContVarPriApel`, `ContVarSegApel`, `ContVarSexo`, `ContVarDireccion`, `ContVarTel`, `CantVarMunicipio`, `ContVarEstCivil`, `ContVarOcupacion`, `CantVarDepartamento`, `ContIntEstado`) VALUES
(423, '2222-2222-22226', 'das', 'sadas', 'asdas', 'asdqw', 'F', 'dgfg', '1111-1111', 'asd', 'Casado (a)', 'asd', 'asd', 1),
(424, '2222-2222-22223', 'JUAN', 'ASSAD', 'AS', 'DFASD', 'F', 'SDDZSFDS', '1111-1111', 'af', 'Casado (a)', 'qrq', 'scv', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jefedepto`
--

CREATE TABLE `jefedepto` (
  `IdJefe` int(11) NOT NULL,
  `JefVarNombre` varchar(50) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `jefedepto`
--

INSERT INTO `jefedepto` (`IdJefe`, `JefVarNombre`) VALUES
(1, 'Ing. Santiago Lopez');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitud`
--

CREATE TABLE `solicitud` (
  `SolIdSolicitud` int(11) NOT NULL,
  `SolVarNumeroSoli` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `SolVarEmpleado` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `SolDatFechaAct` date NOT NULL,
  `SolDatFecha` datetime NOT NULL,
  `SolVarAsunto` text COLLATE utf8_spanish_ci NOT NULL,
  `SolVarJefe` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `SolVarAdmin` varchar(50) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `solicitud`
--

INSERT INTO `solicitud` (`SolIdSolicitud`, `SolVarNumeroSoli`, `SolVarEmpleado`, `SolDatFechaAct`, `SolDatFecha`, `SolVarAsunto`, `SolVarJefe`, `SolVarAdmin`) VALUES
(1, '1', ' ADELA MEDINA', '2018-12-17', '2018-12-25 08:00:00', '-Palos y pistolas', 'Ing. Santiago Lopez', 'Ing. Roberto Martínez');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudpago`
--

CREATE TABLE `solicitudpago` (
  `SolpId` int(11) NOT NULL,
  `SolpVarNumSol` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `SolpDatFecha` date NOT NULL,
  `SolpDatFechai` date NOT NULL,
  `SolpDatFechaf` date NOT NULL,
  `SolpVarIdentidad` varchar(15) COLLATE utf8_spanish_ci NOT NULL,
  `SolpVatContri` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `SolpIVarAsunto` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `SolpDecPago` decimal(10,2) NOT NULL,
  `SolpVarJefe` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `SolpVarAdmin` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `SolpVarEmp` varchar(50) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `solicitudpago`
--

INSERT INTO `solicitudpago` (`SolpId`, `SolpVarNumSol`, `SolpDatFecha`, `SolpDatFechai`, `SolpDatFechaf`, `SolpVarIdentidad`, `SolpVatContri`, `SolpIVarAsunto`, `SolpDecPago`, `SolpVarJefe`, `SolpVarAdmin`, `SolpVarEmp`) VALUES
(1, '1', '2018-12-17', '2018-12-17', '2018-12-17', '0318-1998-01973', 'Pedro Luis Armas Sorto', 'Pago de Contrato', '10000.00', 'Ing. Santiago Lopez', 'Ing. Roberto Martínez', ' ADELA MEDINA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_usuarios`
--

CREATE TABLE `tipos_usuarios` (
  `Id_Tipo_Usuario` varchar(10) NOT NULL,
  `Nombre` varchar(30) NOT NULL,
  `Descripcion` varchar(255) NOT NULL,
  `Estado` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `tipos_usuarios`
--

INSERT INTO `tipos_usuarios` (`Id_Tipo_Usuario`, `Nombre`, `Descripcion`, `Estado`) VALUES
('0', 'Superusuario', 'Super usuario', 0),
('2', 'Administracion', 'Usuarios que tomen decisiones admisnitrativas', 0),
('3', 'Compras', 'Usuarios encargados de la compra y manejo de compras de articulos', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `Id_Usuario` varchar(10) NOT NULL,
  `Contrasena` varchar(100) NOT NULL,
  `Id_Tipo_Usuario` varchar(10) NOT NULL,
  `Estado` int(1) NOT NULL,
  `Codigo_Empleado` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`Id_Usuario`, `Contrasena`, `Id_Tipo_Usuario`, `Estado`, `Codigo_Empleado`) VALUES
('root', 'root', '0', 0, 'EMP.00011'),
('USU.00001', 'admin1', '2', 1, 'EMP.00001'),
('USU.00002', 'tecno1', '3', 0, 'EMP.00002');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `agenda`
--
ALTER TABLE `agenda`
  ADD PRIMARY KEY (`IdAgenda`);

--
-- Indices de la tabla `alcalde`
--
ALTER TABLE `alcalde`
  ADD PRIMARY KEY (`IdAlcalde`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`IdCategoria`);

--
-- Indices de la tabla `constanciacorte`
--
ALTER TABLE `constanciacorte`
  ADD PRIMARY KEY (`ConcIdConstaciaCorte`);

--
-- Indices de la tabla `constanciadesechos`
--
ALTER TABLE `constanciadesechos`
  ADD PRIMARY KEY (`CondIdConstanciaDese`);

--
-- Indices de la tabla `constanciapozo`
--
ALTER TABLE `constanciapozo`
  ADD PRIMARY KEY (`ConpIdConstaciaPozo`);

--
-- Indices de la tabla `contratistas`
--
ALTER TABLE `contratistas`
  ADD PRIMARY KEY (`ContIdContador`);

--
-- Indices de la tabla `contratos`
--
ALTER TABLE `contratos`
  ADD PRIMARY KEY (`ContIdContrato`);

--
-- Indices de la tabla `contribuyentes`
--
ALTER TABLE `contribuyentes`
  ADD PRIMARY KEY (`ContIdContador`);

--
-- Indices de la tabla `jefedepto`
--
ALTER TABLE `jefedepto`
  ADD PRIMARY KEY (`IdJefe`);

--
-- Indices de la tabla `solicitud`
--
ALTER TABLE `solicitud`
  ADD PRIMARY KEY (`SolIdSolicitud`);

--
-- Indices de la tabla `solicitudpago`
--
ALTER TABLE `solicitudpago`
  ADD PRIMARY KEY (`SolpId`);

--
-- Indices de la tabla `tipos_usuarios`
--
ALTER TABLE `tipos_usuarios`
  ADD PRIMARY KEY (`Id_Tipo_Usuario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`Id_Usuario`),
  ADD KEY `Id_Tipo_Usuario` (`Id_Tipo_Usuario`),
  ADD KEY `Codigo_Empleado` (`Codigo_Empleado`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `agenda`
--
ALTER TABLE `agenda`
  MODIFY `IdAgenda` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT de la tabla `alcalde`
--
ALTER TABLE `alcalde`
  MODIFY `IdAlcalde` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `IdCategoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT de la tabla `constanciacorte`
--
ALTER TABLE `constanciacorte`
  MODIFY `ConcIdConstaciaCorte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT de la tabla `constanciadesechos`
--
ALTER TABLE `constanciadesechos`
  MODIFY `CondIdConstanciaDese` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT de la tabla `constanciapozo`
--
ALTER TABLE `constanciapozo`
  MODIFY `ConpIdConstaciaPozo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT de la tabla `contratistas`
--
ALTER TABLE `contratistas`
  MODIFY `ContIdContador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT de la tabla `contratos`
--
ALTER TABLE `contratos`
  MODIFY `ContIdContrato` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT de la tabla `contribuyentes`
--
ALTER TABLE `contribuyentes`
  MODIFY `ContIdContador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=425;
--
-- AUTO_INCREMENT de la tabla `jefedepto`
--
ALTER TABLE `jefedepto`
  MODIFY `IdJefe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT de la tabla `solicitud`
--
ALTER TABLE `solicitud`
  MODIFY `SolIdSolicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT de la tabla `solicitudpago`
--
ALTER TABLE `solicitudpago`
  MODIFY `SolpId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
