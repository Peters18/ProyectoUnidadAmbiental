-- phpMyAdmin SQL Dump
-- version 4.6.4
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 21-11-2018 a las 20:59:51
-- Versión del servidor: 5.7.14
-- Versión de PHP: 5.6.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ingenieria_municipal`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `Codigo_Empleado` varchar(10) NOT NULL,
  `ID` varchar(15) NOT NULL,
  `Nombres` varchar(100) NOT NULL,
  `Apellido_1` varchar(25) NOT NULL,
  `Apellido_2` varchar(25) NOT NULL,
  `Fecha_Nacimiento` date NOT NULL,
  `Fecha_Ingreso` date NOT NULL,
  `Genero` varchar(1) NOT NULL,
  `Direccion` varchar(255) NOT NULL,
  `Telefono` varchar(15) NOT NULL,
  `Correo_Electronico` varchar(150) NOT NULL,
  `Estado` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`Codigo_Empleado`, `ID`, `Nombres`, `Apellido_1`, `Apellido_2`, `Fecha_Nacimiento`, `Fecha_Ingreso`, `Genero`, `Direccion`, `Telefono`, `Correo_Electronico`, `Estado`) VALUES
('EMP.00001', '0318-1978-00345', 'Manuel Josue', 'Osorio', 'Pineda', '1978-07-03', '2010-02-12', 'M', 'Bo. El Centro, Siguatepeque', '(504) 9345-7313', 'osorio.manuel345@hotmail.com', 1),
('EMP.00002', '0401-1991-00123', 'Marta ', 'Perez', 'Agustin', '1991-06-12', '2018-02-13', 'F', 'Bo. San Miguel', '(504) 3245-6734', 'perezagustin54@gmail.com', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`Codigo_Empleado`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
