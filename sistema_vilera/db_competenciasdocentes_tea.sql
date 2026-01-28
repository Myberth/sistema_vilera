-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-01-2026 a las 23:26:56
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
-- Base de datos: `db_competenciasdocentes_tea`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auto_evaluaciones`
--

CREATE TABLE `auto_evaluaciones` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `respuesta_areaA1` varchar(50) DEFAULT NULL,
  `respuesta_areaA2` varchar(50) DEFAULT NULL,
  `respuesta_areaA3` varchar(50) DEFAULT NULL,
  `respuesta_areaB1` varchar(50) DEFAULT NULL,
  `respuesta_areaB2` varchar(50) DEFAULT NULL,
  `respuesta_areaB3` varchar(50) DEFAULT NULL,
  `respuesta_areaC1` varchar(50) DEFAULT NULL,
  `respuesta_areaC2` varchar(50) DEFAULT NULL,
  `respuesta_areaC3` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logs_actividad`
--

CREATE TABLE `logs_actividad` (
  `id_log` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `tipo_recurso` varchar(10) DEFAULT NULL,
  `id_recurso` int(11) DEFAULT NULL,
  `detalles` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `fecha_accion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `logs_actividad`
--

INSERT INTO `logs_actividad` (`id_log`, `id_usuario`, `accion`, `tipo_recurso`, `id_recurso`, `detalles`, `ip_address`, `fecha_accion`) VALUES
(1, 1, 'subir_pdf', 'pdf', 1, 'PDF: probando', NULL, '2025-11-10 06:27:20'),
(2, 1, 'subir_video', 'video', 1, 'Video: probando video', NULL, '2025-11-10 06:30:56'),
(3, 1, 'subir_video', 'video', 2, 'Video: probando video 2', NULL, '2025-11-11 00:31:51'),
(4, 1, 'subir_pdf', 'pdf', 2, 'PDF: probando pdf', NULL, '2025-11-11 00:32:52'),
(5, 1, 'subir_video', 'video', 3, 'Video: probando 3', NULL, '2026-01-23 16:16:19'),
(6, 1, 'subir_pdf', 'pdf', 3, 'PDF: probando pdf 3', NULL, '2026-01-23 16:17:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materiales_pdf`
--

CREATE TABLE `materiales_pdf` (
  `id_material` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `categoria` varchar(50) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta_archivo` varchar(500) NOT NULL,
  `nombre_portada` varchar(255) DEFAULT NULL,
  `ruta_portada` varchar(500) DEFAULT NULL,
  `tamaño_archivo` bigint(20) DEFAULT NULL,
  `nivel_dificultad` varchar(20) DEFAULT 'básico',
  `numero_paginas` int(11) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'activo',
  `id_usuario_subio` int(11) DEFAULT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `materiales_pdf`
--

INSERT INTO `materiales_pdf` (`id_material`, `titulo`, `descripcion`, `categoria`, `nombre_archivo`, `ruta_archivo`, `nombre_portada`, `ruta_portada`, `tamaño_archivo`, `nivel_dificultad`, `numero_paginas`, `estado`, `id_usuario_subio`, `fecha_subida`, `fecha_actualizacion`) VALUES
(1, 'probando', 'probando', 'guia', 'Guia para optimizar tu perfil 2.0.pdf', 'uploads/pdfs/691185c817948_probando.pdf', 'portada_691185c817b69.jpg', 'uploads/portadas/portada_691185c817b69.jpg', 7224525, 'básico', NULL, 'activo', 1, '2025-11-10 06:27:20', '2025-11-10 06:27:20'),
(2, 'probando pdf', 'asadsdasd', 'guia_para_Padres', 'liceo_gamarra.pdf', 'uploads/pdfs/69128434a8bae_probando_pdf.pdf', 'portada_69128434a8c23.jpg', 'uploads/portadas/portada_69128434a8c23.jpg', 301149, 'básico', NULL, 'activo', 1, '2025-11-11 00:32:52', '2025-11-11 00:32:52'),
(3, 'probando pdf 3', 'probando pdf 3', 'guia_para_Padres', '69128434a8bae_probando_pdf (2).pdf', 'uploads/pdfs/69739f0885cae_probando_pdf_3.pdf', 'portada_69739f0885d0a.jpg', 'uploads/portadas/portada_69739f0885d0a.jpg', 301149, 'intermedio', NULL, 'activo', 1, '2026-01-23 16:17:12', '2026-01-23 16:17:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `quiz_resultados`
--

CREATE TABLE `quiz_resultados` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `respuesta1` varchar(225) DEFAULT NULL,
  `respuesta2` varchar(225) DEFAULT NULL,
  `respuesta3` varchar(225) DEFAULT NULL,
  `respuesta4` varchar(225) DEFAULT NULL,
  `respuesta5` varchar(225) DEFAULT NULL,
  `respuesta6` varchar(225) DEFAULT NULL,
  `respuesta7` varchar(225) DEFAULT NULL,
  `respuesta8` varchar(225) DEFAULT NULL,
  `respuesta9` varchar(225) DEFAULT NULL,
  `respuesta10` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_registro`
--

CREATE TABLE `usuario_registro` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) DEFAULT NULL,
  `apellido` varchar(150) DEFAULT NULL,
  `seccion` varchar(150) DEFAULT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `contrasena` varchar(220) DEFAULT NULL,
  `tipo_usuario` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `usuario_registro`
--

INSERT INTO `usuario_registro` (`id`, `nombre`, `apellido`, `seccion`, `correo`, `contrasena`, `tipo_usuario`) VALUES
(1, 'Maria', 'Vilera', '2', 'correo2@correo.com', '1234567', 'admin'),
(2, 'Pepe', 'Grillo', '2', 'correo1@correo.com', '1234567', 'regular'),
(3, 'Juana', 'De arco', '3', 'correo3@correo.com', '123456', 'regular');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `videos_educativos`
--

CREATE TABLE `videos_educativos` (
  `id_video` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `categoria` varchar(50) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta_archivo` varchar(500) NOT NULL,
  `nombre_thumbnail` varchar(255) DEFAULT NULL,
  `ruta_thumbnail` varchar(500) DEFAULT NULL,
  `tamaño_archivo` bigint(20) DEFAULT NULL,
  `duracion` varchar(20) DEFAULT NULL,
  `formato` varchar(10) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'activo',
  `id_usuario_subio` int(11) DEFAULT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `videos_educativos`
--

INSERT INTO `videos_educativos` (`id_video`, `titulo`, `descripcion`, `categoria`, `nombre_archivo`, `ruta_archivo`, `nombre_thumbnail`, `ruta_thumbnail`, `tamaño_archivo`, `duracion`, `formato`, `estado`, `id_usuario_subio`, `fecha_subida`, `fecha_actualizacion`) VALUES
(1, 'probando video', 'probando video', 'comunicacion', 'video.mp4', 'uploads/videos/691186a01aa50_probando_video.mp4', 'thumb_691186a01abb3.jpg', 'uploads/thumbnails/thumb_691186a01abb3.jpg', 24040135, NULL, NULL, 'activo', 1, '2025-11-10 06:30:56', '2025-11-10 06:30:56'),
(2, 'probando video 2', 'looooo', 'comunicacion', 'video.mp4', 'uploads/videos/691283f7171c4_probando_video_2.mp4', 'thumb_691283f7173f5.jpg', 'uploads/thumbnails/thumb_691283f7173f5.jpg', 24040135, NULL, NULL, 'activo', 1, '2025-11-11 00:31:51', '2025-11-11 00:31:51'),
(3, 'probando 3', 'cualquiera', 'emociones', 'video.mp4', 'uploads/videos/69739ed33b15d_probando_3.mp4', 'thumb_69739ed33b1bb.jpg', 'uploads/thumbnails/thumb_69739ed33b1bb.jpg', 24040135, NULL, NULL, 'activo', 1, '2026-01-23 16:16:19', '2026-01-23 16:16:19');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `auto_evaluaciones`
--
ALTER TABLE `auto_evaluaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `foranea` (`id_user`);

--
-- Indices de la tabla `logs_actividad`
--
ALTER TABLE `logs_actividad`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `materiales_pdf`
--
ALTER TABLE `materiales_pdf`
  ADD PRIMARY KEY (`id_material`),
  ADD KEY `id_usuario_subio` (`id_usuario_subio`);

--
-- Indices de la tabla `quiz_resultados`
--
ALTER TABLE `quiz_resultados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `foraneo2` (`id_user`);

--
-- Indices de la tabla `usuario_registro`
--
ALTER TABLE `usuario_registro`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `videos_educativos`
--
ALTER TABLE `videos_educativos`
  ADD PRIMARY KEY (`id_video`),
  ADD KEY `id_usuario_subio` (`id_usuario_subio`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `auto_evaluaciones`
--
ALTER TABLE `auto_evaluaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `logs_actividad`
--
ALTER TABLE `logs_actividad`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `materiales_pdf`
--
ALTER TABLE `materiales_pdf`
  MODIFY `id_material` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `quiz_resultados`
--
ALTER TABLE `quiz_resultados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuario_registro`
--
ALTER TABLE `usuario_registro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `videos_educativos`
--
ALTER TABLE `videos_educativos`
  MODIFY `id_video` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `auto_evaluaciones`
--
ALTER TABLE `auto_evaluaciones`
  ADD CONSTRAINT `auto_evaluaciones_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `usuario_registro` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `logs_actividad`
--
ALTER TABLE `logs_actividad`
  ADD CONSTRAINT `logs_actividad_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario_registro` (`id`);

--
-- Filtros para la tabla `materiales_pdf`
--
ALTER TABLE `materiales_pdf`
  ADD CONSTRAINT `materiales_pdf_ibfk_1` FOREIGN KEY (`id_usuario_subio`) REFERENCES `usuario_registro` (`id`);

--
-- Filtros para la tabla `quiz_resultados`
--
ALTER TABLE `quiz_resultados`
  ADD CONSTRAINT `quiz_resultados_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `usuario_registro` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `videos_educativos`
--
ALTER TABLE `videos_educativos`
  ADD CONSTRAINT `videos_educativos_ibfk_1` FOREIGN KEY (`id_usuario_subio`) REFERENCES `usuario_registro` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
