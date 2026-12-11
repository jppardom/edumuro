-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2026 a las 03:40:59
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `edumuro`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `adjuntos`
--

CREATE TABLE `adjuntos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `publicacion_id` bigint(20) UNSIGNED NOT NULL,
  `nombre_original` varchar(255) NOT NULL,
  `ruta` varchar(255) NOT NULL,
  `tipo_mime` varchar(120) NOT NULL,
  `tamano_bytes` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `columnas`
--

CREATE TABLE `columnas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `muro_id` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(120) NOT NULL,
  `posicion` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `columnas`
--

INSERT INTO `columnas` (`id`, `muro_id`, `titulo`, `posicion`) VALUES
(1, 2, 'Ideas', 1),
(2, 4, 'Ideas', 1),
(3, 6, 'Ideas', 1),
(4, 8, 'Ideas', 1),
(5, 10, 'Ideas', 1),
(6, 2, 'Evidencias', 2),
(7, 4, 'Evidencias', 2),
(8, 6, 'Evidencias', 2),
(9, 8, 'Evidencias', 2),
(10, 10, 'Evidencias', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `publicacion_id` bigint(20) UNSIGNED NOT NULL,
  `autor_docente_id` int(11) DEFAULT NULL,
  `autor_estudiante_id` int(11) DEFAULT NULL,
  `contenido` text NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Volcado de datos para la tabla `comentarios`
--

INSERT INTO `comentarios` (`id`, `publicacion_id`, `autor_docente_id`, `autor_estudiante_id`, `contenido`, `creado_en`) VALUES
(1, 73, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(2, 74, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(3, 75, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(4, 76, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(5, 77, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(6, 78, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(7, 79, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(8, 80, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(9, 81, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(10, 82, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(11, 83, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(12, 84, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(13, 85, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(14, 86, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(15, 87, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(16, 88, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(17, 89, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(18, 90, 3, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(19, 37, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(20, 38, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(21, 39, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(22, 40, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(23, 41, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(24, 42, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(25, 43, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(26, 44, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(27, 45, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(28, 46, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(29, 47, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(30, 48, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(31, 49, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(32, 50, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(33, 51, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(34, 52, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(35, 53, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(36, 54, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(37, 55, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(38, 56, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(39, 57, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(40, 58, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(41, 59, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(42, 60, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(43, 61, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(44, 62, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(45, 63, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(46, 64, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(47, 65, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(48, 66, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(49, 67, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(50, 68, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(51, 69, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(52, 70, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(53, 71, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(54, 72, 13, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(55, 1, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(56, 2, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(57, 3, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(58, 4, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(59, 5, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(60, 6, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(61, 7, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(62, 8, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(63, 9, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(64, 10, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(65, 11, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(66, 12, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(67, 13, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(68, 14, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(69, 15, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(70, 16, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(71, 17, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(72, 18, 20, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(73, 19, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(74, 20, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(75, 21, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(76, 22, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(77, 23, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(78, 24, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(79, 25, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(80, 26, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(81, 27, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(82, 28, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(83, 29, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(84, 30, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(85, 31, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(86, 32, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(87, 33, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(88, 34, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(89, 35, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12'),
(90, 36, 27, NULL, 'Revisa y amplía tu aporte.', '2026-12-05 00:38:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `criterios`
--

CREATE TABLE `criterios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `muro_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(180) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `puntaje_maximo` decimal(6,2) NOT NULL,
  `posicion` int(10) UNSIGNED NOT NULL DEFAULT 0
) ;

--
-- Volcado de datos para la tabla `criterios`
--

INSERT INTO `criterios` (`id`, `muro_id`, `nombre`, `descripcion`, `puntaje_maximo`, `posicion`) VALUES
(1, 1, 'Contenido', NULL, 6.00, 1),
(2, 2, 'Contenido', NULL, 6.00, 1),
(3, 3, 'Contenido', NULL, 6.00, 1),
(4, 4, 'Contenido', NULL, 6.00, 1),
(5, 5, 'Contenido', NULL, 6.00, 1),
(6, 6, 'Contenido', NULL, 6.00, 1),
(7, 7, 'Contenido', NULL, 6.00, 1),
(8, 8, 'Contenido', NULL, 6.00, 1),
(9, 9, 'Contenido', NULL, 6.00, 1),
(10, 10, 'Contenido', NULL, 6.00, 1),
(11, 1, 'Claridad', NULL, 4.00, 2),
(12, 2, 'Claridad', NULL, 4.00, 2),
(13, 3, 'Claridad', NULL, 4.00, 2),
(14, 4, 'Claridad', NULL, 4.00, 2),
(15, 5, 'Claridad', NULL, 4.00, 2),
(16, 6, 'Claridad', NULL, 4.00, 2),
(17, 7, 'Claridad', NULL, 4.00, 2),
(18, 8, 'Claridad', NULL, 4.00, 2),
(19, 9, 'Claridad', NULL, 4.00, 2),
(20, 10, 'Claridad', NULL, 4.00, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluaciones_integrales`
--

CREATE TABLE `evaluaciones_integrales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `muro_id` bigint(20) UNSIGNED NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `docente_id` int(11) NOT NULL,
  `retroalimentacion` text DEFAULT NULL,
  `evaluado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `evaluaciones_integrales`
--

INSERT INTO `evaluaciones_integrales` (`id`, `muro_id`, `estudiante_id`, `docente_id`, `retroalimentacion`, `evaluado_en`) VALUES
(1, 1, 1274, 20, 'Buen trabajo de prueba.', '2026-12-05 00:38:12'),
(2, 2, 1274, 20, 'Buen trabajo de prueba.', '2026-12-05 00:38:12'),
(3, 3, 1274, 27, 'Buen trabajo de prueba.', '2026-12-05 00:38:12'),
(4, 4, 1274, 27, 'Buen trabajo de prueba.', '2026-12-05 00:38:12'),
(5, 5, 1274, 13, 'Buen trabajo de prueba.', '2026-12-05 00:38:12'),
(6, 6, 1274, 13, 'Buen trabajo de prueba.', '2026-12-05 00:38:12'),
(7, 7, 1274, 13, 'Buen trabajo de prueba.', '2026-12-05 00:38:12'),
(8, 8, 1274, 13, 'Buen trabajo de prueba.', '2026-12-05 00:38:12'),
(9, 9, 1274, 3, 'Buen trabajo de prueba.', '2026-12-05 00:38:12'),
(10, 10, 1274, 3, 'Buen trabajo de prueba.', '2026-12-05 00:38:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluacion_integral_detalles`
--

CREATE TABLE `evaluacion_integral_detalles` (
  `evaluacion_id` bigint(20) UNSIGNED NOT NULL,
  `criterio_id` bigint(20) UNSIGNED NOT NULL,
  `puntaje` decimal(6,2) NOT NULL
) ;

--
-- Volcado de datos para la tabla `evaluacion_integral_detalles`
--

INSERT INTO `evaluacion_integral_detalles` (`evaluacion_id`, `criterio_id`, `puntaje`) VALUES
(1, 1, 5.00),
(1, 11, 3.00),
(2, 2, 5.00),
(2, 12, 3.00),
(3, 3, 5.00),
(3, 13, 3.00),
(4, 4, 5.00),
(4, 14, 3.00),
(5, 5, 5.00),
(5, 15, 3.00),
(6, 6, 5.00),
(6, 16, 3.00),
(7, 7, 5.00),
(7, 17, 3.00),
(8, 8, 5.00),
(8, 18, 3.00),
(9, 9, 5.00),
(9, 19, 3.00),
(10, 10, 5.00),
(10, 20, 3.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `muros`
--

CREATE TABLE `muros` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `docente_id` int(11) NOT NULL,
  `asignacion_id` int(11) NOT NULL,
  `id_periodoac` int(11) NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `instrucciones` text DEFAULT NULL,
  `disposicion` enum('columnas','tablero') NOT NULL DEFAULT 'columnas',
  `estado` enum('borrador','activo','cerrado','archivado') NOT NULL DEFAULT 'borrador',
  `permite_comentarios` tinyint(1) NOT NULL DEFAULT 1,
  `permite_reacciones` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_cierre` datetime DEFAULT NULL,
  `eliminado_en` datetime DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `muros`
--

INSERT INTO `muros` (`id`, `docente_id`, `asignacion_id`, `id_periodoac`, `titulo`, `descripcion`, `instrucciones`, `disposicion`, `estado`, `permite_comentarios`, `permite_reacciones`, `fecha_cierre`, `eliminado_en`, `creado_en`) VALUES
(1, 20, 1155, 20, 'Presentación - EMPRENDIMIENTO Y PLAN DE NEGOCIOS', 'Actividad de prueba', NULL, 'tablero', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11'),
(2, 20, 1155, 20, 'Proyecto colaborativo - EMPRENDIMIENTO Y PLAN DE NEGOCIOS', 'Actividad de prueba', NULL, 'columnas', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11'),
(3, 27, 1173, 20, 'Presentación - TRABAJO DE TITULACIÓN', 'Actividad de prueba', NULL, 'tablero', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11'),
(4, 27, 1173, 20, 'Proyecto colaborativo - TRABAJO DE TITULACIÓN', 'Actividad de prueba', NULL, 'columnas', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11'),
(5, 13, 1175, 20, 'Presentación - GESTIÓN DE PROYECTOS INFORMÁTICOS', 'Actividad de prueba', NULL, 'tablero', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11'),
(6, 13, 1175, 20, 'Proyecto colaborativo - GESTIÓN DE PROYECTOS INFORMÁTICOS', 'Actividad de prueba', NULL, 'columnas', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11'),
(7, 13, 1177, 20, 'Presentación - DESARROLLO WEB', 'Actividad de prueba', NULL, 'tablero', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11'),
(8, 13, 1177, 20, 'Proyecto colaborativo - DESARROLLO WEB', 'Actividad de prueba', NULL, 'columnas', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11'),
(9, 3, 1182, 20, 'Presentación - SEGURIDAD EN WEB Y EN LAS APLICACIONES MÓVILES', 'Actividad de prueba', NULL, 'tablero', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11'),
(10, 3, 1182, 20, 'Proyecto colaborativo - SEGURIDAD EN WEB Y EN LAS APLICACIONES MÓVILES', 'Actividad de prueba', NULL, 'columnas', 'activo', 1, 1, NULL, NULL, '2026-12-05 00:38:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `muro_participantes`
--

CREATE TABLE `muro_participantes` (
  `muro_id` bigint(20) UNSIGNED NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `unido_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `muro_participantes`
--

INSERT INTO `muro_participantes` (`muro_id`, `estudiante_id`, `unido_en`) VALUES
(1, 1274, '2026-12-05 00:38:11'),
(1, 1275, '2026-12-05 00:38:11'),
(1, 1284, '2026-12-05 00:38:11'),
(1, 1285, '2026-12-05 00:38:11'),
(1, 1288, '2026-12-05 00:38:11'),
(1, 1296, '2026-12-05 00:38:11'),
(1, 1299, '2026-12-05 00:38:11'),
(1, 1316, '2026-12-05 00:38:11'),
(1, 1336, '2026-12-05 00:38:11'),
(2, 1274, '2026-12-05 00:38:11'),
(2, 1275, '2026-12-05 00:38:11'),
(2, 1284, '2026-12-05 00:38:11'),
(2, 1285, '2026-12-05 00:38:11'),
(2, 1288, '2026-12-05 00:38:11'),
(2, 1296, '2026-12-05 00:38:11'),
(2, 1299, '2026-12-05 00:38:11'),
(2, 1316, '2026-12-05 00:38:11'),
(2, 1336, '2026-12-05 00:38:11'),
(3, 1274, '2026-12-05 00:38:11'),
(3, 1275, '2026-12-05 00:38:11'),
(3, 1284, '2026-12-05 00:38:11'),
(3, 1285, '2026-12-05 00:38:11'),
(3, 1288, '2026-12-05 00:38:11'),
(3, 1296, '2026-12-05 00:38:11'),
(3, 1299, '2026-12-05 00:38:11'),
(3, 1316, '2026-12-05 00:38:11'),
(3, 1336, '2026-12-05 00:38:11'),
(4, 1274, '2026-12-05 00:38:11'),
(4, 1275, '2026-12-05 00:38:11'),
(4, 1284, '2026-12-05 00:38:11'),
(4, 1285, '2026-12-05 00:38:11'),
(4, 1288, '2026-12-05 00:38:11'),
(4, 1296, '2026-12-05 00:38:11'),
(4, 1299, '2026-12-05 00:38:11'),
(4, 1316, '2026-12-05 00:38:11'),
(4, 1336, '2026-12-05 00:38:11'),
(5, 1274, '2026-12-05 00:38:11'),
(5, 1275, '2026-12-05 00:38:11'),
(5, 1284, '2026-12-05 00:38:11'),
(5, 1285, '2026-12-05 00:38:11'),
(5, 1288, '2026-12-05 00:38:11'),
(5, 1296, '2026-12-05 00:38:11'),
(5, 1299, '2026-12-05 00:38:11'),
(5, 1316, '2026-12-05 00:38:11'),
(5, 1336, '2026-12-05 00:38:11'),
(6, 1274, '2026-12-05 00:38:11'),
(6, 1275, '2026-12-05 00:38:11'),
(6, 1284, '2026-12-05 00:38:11'),
(6, 1285, '2026-12-05 00:38:11'),
(6, 1288, '2026-12-05 00:38:11'),
(6, 1296, '2026-12-05 00:38:11'),
(6, 1299, '2026-12-05 00:38:11'),
(6, 1316, '2026-12-05 00:38:11'),
(6, 1336, '2026-12-05 00:38:11'),
(7, 1274, '2026-12-05 00:38:11'),
(7, 1275, '2026-12-05 00:38:11'),
(7, 1284, '2026-12-05 00:38:11'),
(7, 1285, '2026-12-05 00:38:11'),
(7, 1288, '2026-12-05 00:38:11'),
(7, 1296, '2026-12-05 00:38:11'),
(7, 1299, '2026-12-05 00:38:11'),
(7, 1316, '2026-12-05 00:38:11'),
(7, 1336, '2026-12-05 00:38:11'),
(8, 1274, '2026-12-05 00:38:11'),
(8, 1275, '2026-12-05 00:38:11'),
(8, 1284, '2026-12-05 00:38:11'),
(8, 1285, '2026-12-05 00:38:11'),
(8, 1288, '2026-12-05 00:38:11'),
(8, 1296, '2026-12-05 00:38:11'),
(8, 1299, '2026-12-05 00:38:11'),
(8, 1316, '2026-12-05 00:38:11'),
(8, 1336, '2026-12-05 00:38:11'),
(9, 1274, '2026-12-05 00:38:11'),
(9, 1275, '2026-12-05 00:38:11'),
(9, 1284, '2026-12-05 00:38:11'),
(9, 1285, '2026-12-05 00:38:11'),
(9, 1288, '2026-12-05 00:38:11'),
(9, 1296, '2026-12-05 00:38:11'),
(9, 1299, '2026-12-05 00:38:11'),
(9, 1316, '2026-12-05 00:38:11'),
(9, 1336, '2026-12-05 00:38:11'),
(10, 1274, '2026-12-05 00:38:11'),
(10, 1275, '2026-12-05 00:38:11'),
(10, 1284, '2026-12-05 00:38:11'),
(10, 1285, '2026-12-05 00:38:11'),
(10, 1288, '2026-12-05 00:38:11'),
(10, 1296, '2026-12-05 00:38:11'),
(10, 1299, '2026-12-05 00:38:11'),
(10, 1316, '2026-12-05 00:38:11'),
(10, 1336, '2026-12-05 00:38:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publicaciones`
--

CREATE TABLE `publicaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `muro_id` bigint(20) UNSIGNED NOT NULL,
  `columna_id` bigint(20) UNSIGNED DEFAULT NULL,
  `autor_docente_id` int(11) DEFAULT NULL,
  `autor_estudiante_id` int(11) DEFAULT NULL,
  `titulo` varchar(150) NOT NULL DEFAULT 'Publicación',
  `contenido` text NOT NULL,
  `estado` enum('pendiente','publicada','oculta') NOT NULL DEFAULT 'publicada',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `video_url` varchar(500) DEFAULT NULL,
  `enlace_url` varchar(2048) DEFAULT NULL
) ;

--
-- Volcado de datos para la tabla `publicaciones`
--

INSERT INTO `publicaciones` (`id`, `muro_id`, `columna_id`, `autor_docente_id`, `autor_estudiante_id`, `titulo`, `contenido`, `estado`, `creado_en`, `actualizado_en`, `video_url`, `enlace_url`) VALUES
(1, 1, NULL, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(2, 1, NULL, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(3, 1, NULL, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(4, 1, NULL, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(5, 1, NULL, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(6, 1, NULL, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(7, 1, NULL, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(8, 1, NULL, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(9, 1, NULL, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(10, 2, 1, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(11, 2, 1, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(12, 2, 1, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(13, 2, 1, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(14, 2, 1, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(15, 2, 1, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(16, 2, 1, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(17, 2, 1, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(18, 2, 1, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(19, 3, NULL, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(20, 3, NULL, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(21, 3, NULL, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(22, 3, NULL, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(23, 3, NULL, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(24, 3, NULL, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(25, 3, NULL, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(26, 3, NULL, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(27, 3, NULL, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(28, 4, 2, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(29, 4, 2, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(30, 4, 2, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(31, 4, 2, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(32, 4, 2, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(33, 4, 2, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(34, 4, 2, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(35, 4, 2, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(36, 4, 2, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(37, 5, NULL, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(38, 5, NULL, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(39, 5, NULL, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(40, 5, NULL, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(41, 5, NULL, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(42, 5, NULL, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(43, 5, NULL, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(44, 5, NULL, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(45, 5, NULL, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(46, 6, 3, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(47, 6, 3, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(48, 6, 3, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(49, 6, 3, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(50, 6, 3, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(51, 6, 3, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(52, 6, 3, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(53, 6, 3, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(54, 6, 3, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(55, 7, NULL, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(56, 7, NULL, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(57, 7, NULL, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(58, 7, NULL, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(59, 7, NULL, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(60, 7, NULL, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(61, 7, NULL, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(62, 7, NULL, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(63, 7, NULL, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(64, 8, 4, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(65, 8, 4, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(66, 8, 4, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(67, 8, 4, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(68, 8, 4, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(69, 8, 4, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(70, 8, 4, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(71, 8, 4, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(72, 8, 4, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(73, 9, NULL, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(74, 9, NULL, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(75, 9, NULL, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(76, 9, NULL, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(77, 9, NULL, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(78, 9, NULL, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(79, 9, NULL, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(80, 9, NULL, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(81, 9, NULL, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(82, 10, 5, NULL, 1274, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(83, 10, 5, NULL, 1275, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(84, 10, 5, NULL, 1284, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(85, 10, 5, NULL, 1285, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(86, 10, 5, NULL, 1288, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(87, 10, 5, NULL, 1296, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(88, 10, 5, NULL, 1299, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(89, 10, 5, NULL, 1316, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL),
(90, 10, 5, NULL, 1336, 'Mi aporte', 'Contenido ficticio para pruebas.', 'publicada', '2026-12-05 00:38:12', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reacciones`
--

CREATE TABLE `reacciones` (
  `publicacion_id` bigint(20) UNSIGNED NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `tipo` enum('me_gusta','apoyo') NOT NULL DEFAULT 'me_gusta',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reacciones`
--

INSERT INTO `reacciones` (`publicacion_id`, `estudiante_id`, `tipo`, `creado_en`) VALUES
(1, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(2, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(3, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(4, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(5, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(6, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(7, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(8, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(9, 1336, 'me_gusta', '2026-12-05 00:38:12'),
(10, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(11, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(12, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(13, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(14, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(15, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(16, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(17, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(18, 1336, 'me_gusta', '2026-12-05 00:38:12'),
(19, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(20, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(21, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(22, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(23, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(24, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(25, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(26, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(27, 1336, 'me_gusta', '2026-12-05 00:38:12'),
(28, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(29, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(30, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(31, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(32, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(33, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(34, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(35, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(36, 1336, 'me_gusta', '2026-12-05 00:38:12'),
(37, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(38, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(39, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(40, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(41, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(42, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(43, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(44, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(45, 1336, 'me_gusta', '2026-12-05 00:38:12'),
(46, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(47, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(48, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(49, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(50, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(51, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(52, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(53, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(54, 1336, 'me_gusta', '2026-12-05 00:38:12'),
(55, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(56, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(57, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(58, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(59, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(60, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(61, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(62, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(63, 1336, 'me_gusta', '2026-12-05 00:38:12'),
(64, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(65, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(66, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(67, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(68, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(69, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(70, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(71, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(72, 1336, 'me_gusta', '2026-12-05 00:38:12'),
(73, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(74, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(75, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(76, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(77, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(78, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(79, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(80, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(81, 1336, 'me_gusta', '2026-12-05 00:38:12'),
(82, 1274, 'me_gusta', '2026-12-05 00:38:12'),
(83, 1275, 'me_gusta', '2026-12-05 00:38:12'),
(84, 1284, 'me_gusta', '2026-12-05 00:38:12'),
(85, 1285, 'me_gusta', '2026-12-05 00:38:12'),
(86, 1288, 'me_gusta', '2026-12-05 00:38:12'),
(87, 1296, 'me_gusta', '2026-12-05 00:38:12'),
(88, 1299, 'me_gusta', '2026-12-05 00:38:12'),
(89, 1316, 'me_gusta', '2026-12-05 00:38:12'),
(90, 1336, 'me_gusta', '2026-12-05 00:38:12');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `adjuntos`
--
ALTER TABLE `adjuntos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `publicacion_id` (`publicacion_id`);

--
-- Indices de la tabla `columnas`
--
ALTER TABLE `columnas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `muro_id` (`muro_id`);

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `autor_docente_id` (`autor_docente_id`),
  ADD KEY `autor_estudiante_id` (`autor_estudiante_id`),
  ADD KEY `idx_comentarios_publicacion` (`publicacion_id`,`creado_en`);

--
-- Indices de la tabla `criterios`
--
ALTER TABLE `criterios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_criterios_muro_posicion` (`muro_id`,`posicion`);

--
-- Indices de la tabla `evaluaciones_integrales`
--
ALTER TABLE `evaluaciones_integrales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `muro_id` (`muro_id`,`estudiante_id`),
  ADD KEY `estudiante_id` (`estudiante_id`),
  ADD KEY `docente_id` (`docente_id`);

--
-- Indices de la tabla `evaluacion_integral_detalles`
--
ALTER TABLE `evaluacion_integral_detalles`
  ADD PRIMARY KEY (`evaluacion_id`,`criterio_id`),
  ADD KEY `criterio_id` (`criterio_id`);

--
-- Indices de la tabla `muros`
--
ALTER TABLE `muros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asignacion_id` (`asignacion_id`),
  ADD KEY `idx_muros_docente_eliminado` (`docente_id`,`eliminado_en`);

--
-- Indices de la tabla `muro_participantes`
--
ALTER TABLE `muro_participantes`
  ADD PRIMARY KEY (`muro_id`,`estudiante_id`),
  ADD KEY `estudiante_id` (`estudiante_id`);

--
-- Indices de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `columna_id` (`columna_id`),
  ADD KEY `autor_docente_id` (`autor_docente_id`),
  ADD KEY `autor_estudiante_id` (`autor_estudiante_id`),
  ADD KEY `idx_publicaciones_muro_estado` (`muro_id`,`estado`,`creado_en`);

--
-- Indices de la tabla `reacciones`
--
ALTER TABLE `reacciones`
  ADD PRIMARY KEY (`publicacion_id`,`estudiante_id`),
  ADD KEY `estudiante_id` (`estudiante_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `adjuntos`
--
ALTER TABLE `adjuntos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `columnas`
--
ALTER TABLE `columnas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `criterios`
--
ALTER TABLE `criterios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `evaluaciones_integrales`
--
ALTER TABLE `evaluaciones_integrales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `muros`
--
ALTER TABLE `muros`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `adjuntos`
--
ALTER TABLE `adjuntos`
  ADD CONSTRAINT `adjuntos_ibfk_1` FOREIGN KEY (`publicacion_id`) REFERENCES `publicaciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `columnas`
--
ALTER TABLE `columnas`
  ADD CONSTRAINT `columnas_ibfk_1` FOREIGN KEY (`muro_id`) REFERENCES `muros` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`publicacion_id`) REFERENCES `publicaciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comentarios_ibfk_2` FOREIGN KEY (`autor_docente_id`) REFERENCES `smistms`.`docente` (`id_docente`),
  ADD CONSTRAINT `comentarios_ibfk_3` FOREIGN KEY (`autor_estudiante_id`) REFERENCES `smistms`.`estudiante` (`id_estudiante`);

--
-- Filtros para la tabla `criterios`
--
ALTER TABLE `criterios`
  ADD CONSTRAINT `criterios_ibfk_1` FOREIGN KEY (`muro_id`) REFERENCES `muros` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `evaluaciones_integrales`
--
ALTER TABLE `evaluaciones_integrales`
  ADD CONSTRAINT `evaluaciones_integrales_ibfk_1` FOREIGN KEY (`muro_id`) REFERENCES `muros` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluaciones_integrales_ibfk_2` FOREIGN KEY (`estudiante_id`) REFERENCES `smistms`.`estudiante` (`id_estudiante`),
  ADD CONSTRAINT `evaluaciones_integrales_ibfk_3` FOREIGN KEY (`docente_id`) REFERENCES `smistms`.`docente` (`id_docente`);

--
-- Filtros para la tabla `evaluacion_integral_detalles`
--
ALTER TABLE `evaluacion_integral_detalles`
  ADD CONSTRAINT `evaluacion_integral_detalles_ibfk_1` FOREIGN KEY (`evaluacion_id`) REFERENCES `evaluaciones_integrales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluacion_integral_detalles_ibfk_2` FOREIGN KEY (`criterio_id`) REFERENCES `criterios` (`id`);

--
-- Filtros para la tabla `muros`
--
ALTER TABLE `muros`
  ADD CONSTRAINT `fk_muros_docente` FOREIGN KEY (`docente_id`) REFERENCES `smistms`.`docente` (`id_docente`),
  ADD CONSTRAINT `muros_ibfk_1` FOREIGN KEY (`asignacion_id`) REFERENCES `smistms`.`docente_periodo_asignatura` (`id`);

--
-- Filtros para la tabla `muro_participantes`
--
ALTER TABLE `muro_participantes`
  ADD CONSTRAINT `muro_participantes_ibfk_1` FOREIGN KEY (`muro_id`) REFERENCES `muros` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `muro_participantes_ibfk_2` FOREIGN KEY (`estudiante_id`) REFERENCES `smistms`.`estudiante` (`id_estudiante`) ON DELETE CASCADE;

--
-- Filtros para la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  ADD CONSTRAINT `publicaciones_ibfk_1` FOREIGN KEY (`muro_id`) REFERENCES `muros` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `publicaciones_ibfk_2` FOREIGN KEY (`columna_id`) REFERENCES `columnas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `publicaciones_ibfk_3` FOREIGN KEY (`autor_docente_id`) REFERENCES `smistms`.`docente` (`id_docente`),
  ADD CONSTRAINT `publicaciones_ibfk_4` FOREIGN KEY (`autor_estudiante_id`) REFERENCES `smistms`.`estudiante` (`id_estudiante`);

--
-- Filtros para la tabla `reacciones`
--
ALTER TABLE `reacciones`
  ADD CONSTRAINT `reacciones_ibfk_1` FOREIGN KEY (`publicacion_id`) REFERENCES `publicaciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reacciones_ibfk_2` FOREIGN KEY (`estudiante_id`) REFERENCES `smistms`.`estudiante` (`id_estudiante`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
