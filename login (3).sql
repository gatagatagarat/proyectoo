-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-06-2025 a las 07:31:49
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
-- Base de datos: `login`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carreras`
--

CREATE TABLE `carreras` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carreras`
--

INSERT INTO `carreras` (`id`, `nombre`) VALUES
(4, 'Fisioterapia'),
(1, 'Ingeniería de Sistemas'),
(2, 'Multimedia'),
(3, 'Psicología');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos`
--

CREATE TABLE `cursos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `carrera_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cursos`
--

INSERT INTO `cursos` (`id`, `nombre`, `carrera_id`) VALUES
(1, 'Programación I', 1),
(2, 'Bases de Datos', 1),
(3, 'Redes de Computadores', 1),
(4, 'Anatomía', 4),
(5, 'Fisiología', 4),
(6, 'Terapia Física', 4),
(7, 'Diseño Gráfico', 2),
(8, 'Animación Digital', 2),
(9, 'Producción Audiovisual', 2),
(10, 'Psicología General', 3),
(11, 'Psicología del Desarrollo', 3),
(12, 'Psicopatología', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas`
--

CREATE TABLE `notas` (
  `id` int(11) NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `profesor_id` int(11) DEFAULT NULL,
  `carrera_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `nota1` float NOT NULL,
  `nota2` float NOT NULL,
  `nota3` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notas`
--

INSERT INTO `notas` (`id`, `estudiante_id`, `profesor_id`, `carrera_id`, `curso_id`, `nota1`, `nota2`, `nota3`) VALUES
(1, 1, NULL, 1, 1, 3.5, 4, 4.06),
(2, 1, NULL, 1, 2, 4, 4, 3.5),
(3, 2, NULL, 1, 1, 4.5, 5, 4.6),
(4, 2, NULL, 1, 3, 5, 4.5, 5),
(9, 7, NULL, 3, 10, 2, 3.4, 3.7),
(10, 7, NULL, 3, 11, 2.4, 2.6, 2.8),
(15, 9, NULL, 2, 7, 1, 2.3, 4.8),
(16, 9, NULL, 2, 8, 2, 3.4, 4.3),
(17, 9, NULL, 2, 9, 2.4, 2.6, 3.7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `cedula` int(11) NOT NULL,
  `semestre` int(11) DEFAULT NULL,
  `carrera` varchar(50) DEFAULT NULL,
  `tipo_usuario` enum('estudiante','docente') NOT NULL DEFAULT 'estudiante'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`, `nombre`, `apellido`, `cedula`, `semestre`, `carrera`, `tipo_usuario`) VALUES
(1, 'd_r', '$2y$10$Ji8RbUAwjNPemQMuPudvvuKnMRleCVCXvKGxqJ2zATQE5jCYATl9q', 'Dahian', 'Riveros', 123456, 6, 'Ingeniería de Sistemas', 'estudiante'),
(2, 'o_h', '$2y$10$6lvEOvsv8Xsf5pcWwkQbfuBA08MPfF8QQex3.bLRp8A5SohHixJgm', 'Omar', 'Hernandez', 1234567, 8, 'Ingeniería de Sistemas', 'estudiante'),
(5, 'zxc', '$2y$10$odyhxQyPh8KDf8ut0URBx.hVibtQFKIxcJlKPqaesSy.NwN.6S8u2', 'ddad', 'dasdad', 323, NULL, NULL, 'docente'),
(6, 'jp', '$2y$10$eXh0GF5UmW9yP9q2c5KG6O5VCuxOtywd8U9iUarvBRqdGlpqCYgIi', 'Juan', 'Perez', 123344, NULL, NULL, 'docente'),
(7, 'pp', '$2y$10$/meQoiLqp9.f.flEbtYAb.6AEPHQNXW1yAPApWyLLupUMEiW9AKT6', 'PEPE', 'PEDRO', 1231, 4, '3', 'estudiante'),
(9, 'pm', '$2y$10$BlEfaVN/Nl6vvoZlt5lT1u5JNHqWcqQuXNbkSG5c/X8LfWlWS.G46', 'pedro', 'marco', 3456, 6, '2', 'estudiante');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carreras`
--
ALTER TABLE `carreras`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carrera_id` (`carrera_id`);

--
-- Indices de la tabla `notas`
--
ALTER TABLE `notas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `estudiante_id` (`estudiante_id`),
  ADD KEY `profesor_id` (`profesor_id`),
  ADD KEY `carrera_id` (`carrera_id`),
  ADD KEY `curso_id` (`curso_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `cedula` (`cedula`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carreras`
--
ALTER TABLE `carreras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `cursos`
--
ALTER TABLE `cursos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `notas`
--
ALTER TABLE `notas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD CONSTRAINT `cursos_ibfk_1` FOREIGN KEY (`carrera_id`) REFERENCES `carreras` (`id`);

--
-- Filtros para la tabla `notas`
--
ALTER TABLE `notas`
  ADD CONSTRAINT `notas_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notas_ibfk_2` FOREIGN KEY (`profesor_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notas_ibfk_3` FOREIGN KEY (`carrera_id`) REFERENCES `carreras` (`id`),
  ADD CONSTRAINT `notas_ibfk_4` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
