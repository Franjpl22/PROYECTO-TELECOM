-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-07-2025 a las 00:50:00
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
-- Base de datos: `proyecto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alquiler_espacios`
--

CREATE TABLE `alquiler_espacios` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `ID_espacio` INT NOT NULL,
  `Horario` DATETIME NOT NULL,
  `evento` VARCHAR(255) NOT NULL,
  `costo` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ID_espacio` (`ID_espacio`),
  CONSTRAINT `espacio_alquiler_ibfk_1` FOREIGN KEY (`ID_espacio`) REFERENCES `espacios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alquiler_espacios`
--

INSERT INTO `alquiler_espacios` (`id`, `ID_espacio`, `Horario`, `evento`, `costo`) VALUES
(1, 1, '0000-00-00 00:00:00', 'GRADUACION', 10),
(2, 2, '0000-00-00 00:00:00', 'GRADUACION de cine', 12),
(3, 4, '2025-07-30 06:30:00', 'Practicas de programacion', 40),
(4, 5, '2025-07-14 20:58:00', 'Curso intensivo', 23);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asesorias`
--

CREATE TABLE `asesorias` (
  `id` int(11) NOT NULL,
  `materia` varchar(100) NOT NULL,
  `fecha` date NOT NULL,
  `costo` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bitacora`
--

CREATE TABLE `bitacora` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `accion` varchar(255) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `bitacora`
--

INSERT INTO `bitacora` (`id`, `usuario`, `accion`, `fecha`) VALUES
(1, '1', 'Agregó profesor: ING. Pachano (pachano@gmail.com)', '2025-07-09 06:31:25'),
(2, '1', 'Eliminó profesor: ING. Pachano (pachano@gmail.com)', '2025-07-09 07:01:31'),
(3, '1', 'Agregó profesor: Ing. Carlos rivero (carlos@gmail.com)', '2025-07-09 07:02:01'),
(4, '1', 'Agregó profesor: Ing. Joel (joel@gmail.com)', '2025-07-09 07:02:20'),
(5, '1', 'Asignó profesor ID 3 al curso ID 1', '2025-07-09 07:04:35'),
(6, '1', 'Asignó profesor ID 4 al curso ID 2', '2025-07-09 07:04:47'),
(7, '1', 'Asignó profesor ID 1 al curso ID 3', '2025-07-09 07:04:58'),
(8, 'Jose Lopez', 'Inscripción en curso_soporte (ID servicio: 3)', '2025-07-09 07:06:24'),
(9, 'Jonh Perez', 'Inscripción en curso_web (ID servicio: 1)', '2025-07-09 07:08:16'),
(10, 'Julia Hernandez', 'Inscripción en curso_redes (ID servicio: 2)', '2025-07-09 07:08:53'),
(11, 'Luis Fernandez', 'Inscripción en curso_soporte (ID servicio: 3)', '2025-07-09 07:09:51'),
(12, 'N/A N/A', 'Inscripción en curso_web (ID servicio: 1)', '2025-07-14 20:43:32'),
(13, '1', 'Eliminó usuario CI: 75555888 (manteniendo inscripciones)', '2025-07-14 20:56:21'),
(14, '1', 'Editó usuario CI: 30895789', '2025-07-14 21:06:54'),
(15, 'N/A N/A', 'Inscripción en curso_web (ID servicio: 1)', '2025-07-14 21:10:52'),
(16, '1', 'Eliminó usuario CI: 67677899 (manteniendo inscripciones)', '2025-07-14 21:13:26'),
(18, 'Paco chirinos', 'Nuevo registro: 30440599', '2025-07-14 21:56:44'),
(19, 'Paco chirinos', 'Inscripción en curso_web', '2025-07-14 21:56:44'),
(20, '1', 'Editó usuario CI: 30440599', '2025-07-14 21:57:29'),
(21, '1', 'Editó profesor: Ing. Carlos riveroo (carlos@gmail.com)', '2025-07-15 06:29:40'),
(22, 'N/A N/A', 'Inscripción en curso_soporte', '2025-07-15 07:28:03'),
(23, '1', 'Agregó profesor: ING.Quero (queroing@gmail.com)', '2025-07-15 07:47:24'),
(24, 'xiogle depool', 'Nuevo registro: 17178490', '2025-07-15 10:18:49'),
(25, 'xiogle depool', 'Inscripción en curso_web', '2025-07-15 10:18:49'),
(26, 'xiogle depool', 'Inscripción en curso_web', '2025-07-15 10:19:23'),
(27, '1', 'Asignó profesor ID 4 al curso ID 1', '2025-07-15 10:23:13'),
(28, '1', 'Asignó profesor ID 1 al curso ID 2', '2025-07-15 10:23:58'),
(29, '1', 'Asignó profesor ID 5 al curso ID 2', '2025-07-15 10:28:21'),
(30, 'N/A N/A', 'Inscripción en curso_web', '2025-07-15 10:33:42'),
(31, '1', 'Agregó profesor: Ing.Jose (josea@gmail.com)', '2025-07-15 10:37:17'),
(32, '1', 'Asignó profesor ID 6 al curso ID 2', '2025-07-15 10:37:37'),
(33, '1', 'Editó usuario CI: 28345677', '2025-07-15 11:18:03'),
(34, '1', 'Editó usuario CI: 30440599', '2025-07-15 11:18:12'),
(35, 'Admin_SISTEMA', 'Asignó profesor ID 4 al curso ID 1', '2025-07-16 20:04:26'),
(36, 'coco ruiz', 'Nuevo registro: 28678567', '2025-07-17 18:30:06'),
(37, 'coco ruiz', 'Inscripción en curso_redes', '2025-07-17 18:30:06'),
(39, 'Pedro Jimenez', 'Nuevo registro: 30567889', '2025-07-23 06:18:32'),
(40, 'Pedro Jimenez', 'Inscripción en curso_4', '2025-07-23 06:18:33'),
(41, 'N/A N/A', 'Inscripción en curso_1', '2025-07-23 06:34:46'),
(42, 'xioglennys depool', 'Inscripción en curso_8', '2025-07-23 09:08:38'),
(43, 'Nuevo', 'Asignó profesor ID 3 al curso ID 4', '2025-07-28 18:27:37'),
(44, 'Nuevo', 'Asignó profesor ID 6 al curso ID 4', '2025-07-28 18:27:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos`
--

CREATE TABLE `cursos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `cupos` int(100) NOT NULL,
  `IDC_espacio` int(11) NOT NULL,
  `costo` decimal(10,2) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `profesor_id` int(11) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `horario` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cursos`
--

INSERT INTO `cursos` (`id`, `nombre`, `cupos`, `IDC_espacio`, `costo`, `fecha_inicio`, `fecha_fin`, `profesor_id`, `descripcion`, `horario`) VALUES
(1, 'Curso de Programacion Web', 15, 1, 30.00, '0000-00-00', '0000-00-00', 4, 'En este curso, veremos en detalle las capacidades de HTML 5 para crear paginas web, aprenderás también CSS 3 para darle mejor presentación a tu pagina web e incluí  clases sobre   conceptos básicos de Javascript y su interacción con HTML y CSS.', ''),
(2, 'Curso de Redes', 15, 2, 35.00, '0000-00-00', '0000-00-00', 6, 'En este curso completo te enseñará todo los fundamentos de redes, funcionamiento y diseño para que puedas aplicarlo en tu ambiente de trabajo o para que puedas comenzar en tu desarrollo y ampliar conocimiento en el mundo de la tecnología y redes de computación.', ''),
(3, 'Curso de Soporte Tecnico', 15, 1, 50.00, '0000-00-00', '0000-00-00', 1, NULL, ''),
(4, 'Curso de excel', 15, 2, 30.00, '2025-08-01', '2025-11-27', 6, 'aprenderas muchas cosas', 'lunes y martes'),
(5, '                  Curso de telefonia    ', 30, 2, 48.00, '2025-07-30', '2025-08-31', 1, 'Nuevo curso!!!', 'Lunes y martes'),
(8, 'base de  datos', 12, 2, 12.00, '2025-07-23', '2025-07-24', 6, 'basededatos', 'lunes y viernes');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `espacios`
--

CREATE TABLE `espacios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(155) NOT NULL,
  `capacidad` int(255) DEFAULT NULL,
  `evento` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `espacios`
--

INSERT INTO `espacios` (`id`, `nombre`, `capacidad`, `evento`) VALUES
(1, 'salon1', 23, 'clase normal'),
(2, 'modulo2', 89, 'clasepractica'),
(3, 'Salon10', 100, 'Conferencias'),
(4, 'Laboratorio04', 30, 'Practicas con las computadoras'),
(5, 'Salón de Conferencias2', 40, 'Charlas, Reuniones, Talleres'),
(6, 'Aula01', 45, 'Talleres, clases, charlas ');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `curso_id` int(11) DEFAULT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id`, `usuario_id`, `curso_id`, `fecha_registro`) VALUES
(1, 24323333, 1, '2025-07-02 08:38:36'),
(2, 28345677, 2, '2025-07-02 08:40:41'),
(4, 30576878, 1, '2025-07-09 07:08:16'),
(5, 27568673, 2, '2025-07-09 07:08:53'),
(6, 30895789, 3, '2025-07-09 07:09:51'),
(9, 30440599, 1, '2025-07-14 21:56:44'),
(11, 17178490, 1, '2025-07-15 10:18:49'),
(14, 28678567, 2, '2025-07-17 18:30:06'),
(15, 30567889, 4, '2025-07-23 06:18:32'),
(17, 30567889, 1, '2025-07-23 06:34:46'),
(18, 17178490, 8, '2025-07-23 09:08:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesores`
--

CREATE TABLE `profesores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesores`
--

INSERT INTO `profesores` (`id`, `nombre`, `email`) VALUES
(1, 'ING. Pachano', 'pachano@gmail.com'),
(3, 'Ing. Carlos riveroo', 'carlos@gmail.com'),
(4, 'Ing. Joel', 'joel@gmail.com'),
(5, 'ING.Quero', 'queroing@gmail.com'),
(6, 'Ing.Jose', 'josea@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_alquiler`
--

CREATE TABLE `solicitudes_alquiler` (
  `ID` int(11) NOT NULL,
  `Solicitante` varchar(155) NOT NULL,
  `Num_Telefono` int(20) NOT NULL,
  `evento` varchar(155) NOT NULL,
  `Horas` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_soporte`
--

CREATE TABLE `solicitudes_soporte` (
  `id` int(11) NOT NULL,
  `Solicitante` varchar(155) NOT NULL,
  `Telefono` varchar(50) NOT NULL,
  `tipo_mantenimiento` varchar(255) NOT NULL,
  `Fecha` date NOT NULL,
  `costo` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `solicitudes_soporte`
--

INSERT INTO `solicitudes_soporte` (`id`, `Solicitante`, `Telefono`, `tipo_mantenimiento`, `Fecha`, `costo`) VALUES
(1, 'Josue', '04125678900', 'Mantenimiento correctivo', '2025-07-25', 13.00),
(2, 'Jesus', '04120787788', 'Mantenimiento correctivo', '2025-07-29', 13.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `soporte_tecnico`
--

CREATE TABLE `soporte_tecnico` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `tipo_mantenimiento` VARCHAR(255) NOT NULL,
  `Fecha` DATE NOT NULL,
  `costo` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `soporte_tecnico`
--

INSERT INTO `soporte_tecnico` (`id`, `tipo_mantenimiento`, `Fecha`, `costo`) VALUES
(3, 'Mantenimiento correctivo', '2025-07-09', 13),
(6, 'Preventivo', '2025-07-31', 23);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `CI_US` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`CI_US`, `nombre`, `apellido`, `email`) VALUES
(17178490, 'xioglennys', 'depool', 'xioglennys@gmail.com'),
(24323333, 'Francisco', 'Paez', 'fjpaezloyo@gmail.com'),
(27568673, 'Julia', 'Hernandez', 'julia@gmail.com'),
(28345677, 'Jose', 'Perez', 'josealfo@gmail.com'),
(28678567, 'coco', 'ruiz', 'dasdall@gmail.com'),
(30440599, 'Paco ruiz', 'chirino', 'asd@gmail.com'),
(30567889, 'Pedro', 'Jimenez', 'pedro@gmail.com'),
(30576878, 'Jonh', 'Perez', 'jonh@gmail.com'),
(30895789, 'Luis', 'Fernandez', 'luis@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_admin`
--

CREATE TABLE `usuario_admin` (
  `ID` INT NOT NULL AUTO_INCREMENT,
  `Usuario` VARCHAR(120) NOT NULL UNIQUE,
  `email` VARCHAR(100) DEFAULT '',
  `Contraseña` VARCHAR(255) NOT NULL,
  `pregunta_seguridad` VARCHAR(255) DEFAULT NULL,
  `respuesta_seguridad` VARCHAR(255) DEFAULT NULL,
  `reset_token` VARCHAR(100) DEFAULT NULL,
  `reset_expira` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`),
  KEY `idx_usuario` (`Usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario_admin`
--

INSERT INTO `usuario_admin` (`ID`, `Usuario`, `email`, `Contraseña`, `reset_token`, `reset_expira`) VALUES
(4, 'Admin_SISTEM', '', '$2y$10$PL1NtFgOSz8seCZc/SuFtuG9oCtOnY0WVthN5SmIDw.t8.Zf3Bv0q', NULL, NULL),
(5, 'Nuevo', '', '$2y$10$pkiv1KATDiOZvY9ozPwI7O/2XVIiHdYrcAPYbDcRP.xLETXWNOA3u', NULL, NULL),
(6, 'Nuevo1', '', '$2y$10$vRIW7RyNyahsk3ZgmJc0k.OmGC2rEL8P933KgMowjc8r5VPuth.F.', NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alquiler_espacios`
--
ALTER TABLE `alquiler_espacios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ID_espacio` (`ID_espacio`);

--
-- Indices de la tabla `asesorias`
--
ALTER TABLE `asesorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `bitacora`
--
ALTER TABLE `bitacora`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`),
  ADD KEY `IDC_espacio` (`IDC_espacio`),
  ADD KEY `fk_profesor_curso` (`profesor_id`);

--
-- Indices de la tabla `espacios`
--
ALTER TABLE `espacios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`,`curso_id`),
  ADD KEY `inscripciones_ibfk_2` (`curso_id`);

--
-- Indices de la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `solicitudes_alquiler`
--
ALTER TABLE `solicitudes_alquiler`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `solicitudes_soporte`
--
ALTER TABLE `solicitudes_soporte`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `soporte_tecnico`
--
ALTER TABLE `soporte_tecnico`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`CI_US`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `usuario_admin`
--
ALTER TABLE `usuario_admin`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alquiler_espacios`
--
ALTER TABLE `alquiler_espacios`
  MODIFY `id` int(155) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `asesorias`
--
ALTER TABLE `asesorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `bitacora`
--
ALTER TABLE `bitacora`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT de la tabla `cursos`
--
ALTER TABLE `cursos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `espacios`
--
ALTER TABLE `espacios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `profesores`
--
ALTER TABLE `profesores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `solicitudes_soporte`
--
ALTER TABLE `solicitudes_soporte`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `soporte_tecnico`
--
ALTER TABLE `soporte_tecnico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `CI_US` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75555889;

--
-- AUTO_INCREMENT de la tabla `usuario_admin`
--
ALTER TABLE `usuario_admin`
  MODIFY `ID` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alquiler_espacios`
--
ALTER TABLE `alquiler_espacios`
  ADD CONSTRAINT `espacio_alquiler_ibfk_1` FOREIGN KEY (`ID_espacio`) REFERENCES `espacios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD CONSTRAINT `curso_espacio_ibfk_1` FOREIGN KEY (`IDC_espacio`) REFERENCES `espacios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_profesor_curso` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD CONSTRAINT `inscripciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`CI_US`) ON DELETE CASCADE ON UPDATE SET NULL,
  ADD CONSTRAINT `inscripciones_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
