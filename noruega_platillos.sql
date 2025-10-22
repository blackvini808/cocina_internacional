-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-10-2025 a las 21:15:59
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `noruega_platillos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentario`
--

CREATE TABLE `comentario` (
  `id` int(11) NOT NULL,
  `matricula` char(6) NOT NULL,
  `nombre_usuario` varchar(100) NOT NULL,
  `tipo` enum('platillo','postre') NOT NULL,
  `comentario` text NOT NULL,
  `id_platillo` int(11) DEFAULT NULL,
  `id_postre` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `comentario`
--

INSERT INTO `comentario` (`id`, `matricula`, `nombre_usuario`, `tipo`, `comentario`, `id_platillo`, `id_postre`) VALUES
(1, '100001', '', 'platillo', 'El Fårikål me encantó, es un plato muy reconfortante para el invierno.', 1, NULL),
(2, '100002', '', 'platillo', 'El Lutefisk fue una experiencia única, ¡sabor muy tradicional!', 2, NULL),
(3, '100003', '', 'platillo', 'El Raspeballer tiene una textura muy interesante, perfecto con carne salada.', 3, NULL),
(4, '100001', '', 'postre', 'El Krumkake quedó crujiente y delicioso.', NULL, 1),
(5, '100002', '', 'postre', 'El Kvæfjordkake es el mejor pastel noruego que he probado.', NULL, 2),
(6, '100003', '', 'postre', 'El Riskrem es suave y fresco, me encantó la salsa de frutos rojos.', NULL, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `platillo`
--

CREATE TABLE `platillo` (
  `id_platillo` int(11) NOT NULL,
  `nombre_platillo` varchar(100) NOT NULL,
  `ingredientes` text NOT NULL,
  `preparacion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `platillo`
--

INSERT INTO `platillo` (`id_platillo`, `nombre_platillo`, `ingredientes`, `preparacion`) VALUES
(1, 'Fårikål', 'Cordero, repollo, pimienta negra, agua, sal', 'Colocar capas de cordero y repollo en una olla, añadir agua y pimienta. Cocinar lentamente durante dos horas.'),
(2, 'Lutefisk', 'Bacalao seco, agua, sosa cáustica', 'Rehidratar el bacalao durante varios días, cocinar al horno y servir con mantequilla y guarniciones.'),
(3, 'Raspeballer', 'Papas, harina, sal, carne de cerdo', 'Rallar papas, mezclar con harina y formar bolas. Hervir con carne salada hasta que estén cocidas.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `postre`
--

CREATE TABLE `postre` (
  `id_postre` int(11) NOT NULL,
  `nombre_postre` varchar(100) NOT NULL,
  `ingredientes` text NOT NULL,
  `preparacion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `postre`
--

INSERT INTO `postre` (`id_postre`, `nombre_postre`, `ingredientes`, `preparacion`) VALUES
(1, 'Krumkake', 'Harina, azúcar, huevos, mantequilla, vainilla', 'Mezclar ingredientes y cocinar en molde especial hasta dorar. Enrollar caliente en forma de cono.'),
(2, 'Kvæfjordkake', 'Harina, mantequilla, azúcar, huevos, crema, almendras', 'Preparar bizcocho, añadir capa de merengue con almendras y hornear. Rellenar con crema pastelera.'),
(3, 'Riskrem', 'Arroz, leche, crema, azúcar, salsa de frutos rojos', 'Mezclar arroz con leche cocido con crema batida y servir frío con salsa de frutos rojos.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `matricula` char(6) NOT NULL,
  `nombre_usuario` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `carrera` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`matricula`, `nombre_usuario`, `correo`, `carrera`) VALUES
('100001', 'María López', 'maria@example.com', 'Gastronomía'),
('100002', 'Juan Pérez', 'juan@example.com', 'Turismo'),
('100003', 'Ana Torres', 'ana@example.com', 'Administración');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `comentario`
--
ALTER TABLE `comentario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `matricula` (`matricula`),
  ADD KEY `fk_comentario_platillo` (`id_platillo`),
  ADD KEY `fk_comentario_postre` (`id_postre`);

--
-- Indices de la tabla `platillo`
--
ALTER TABLE `platillo`
  ADD PRIMARY KEY (`id_platillo`);

--
-- Indices de la tabla `postre`
--
ALTER TABLE `postre`
  ADD PRIMARY KEY (`id_postre`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`matricula`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `comentario`
--
ALTER TABLE `comentario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `platillo`
--
ALTER TABLE `platillo`
  MODIFY `id_platillo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `postre`
--
ALTER TABLE `postre`
  MODIFY `id_postre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comentario`
--
ALTER TABLE `comentario`
  ADD CONSTRAINT `comentario_ibfk_1` FOREIGN KEY (`matricula`) REFERENCES `usuario` (`matricula`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comentario_platillo` FOREIGN KEY (`id_platillo`) REFERENCES `platillo` (`id_platillo`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comentario_postre` FOREIGN KEY (`id_postre`) REFERENCES `postre` (`id_postre`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
