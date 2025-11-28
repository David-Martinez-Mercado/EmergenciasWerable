-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2025 a las 08:58:29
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
-- Base de datos: `vital_monitor_public`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alertas_c5`
--

CREATE TABLE `alertas_c5` (
  `id` int(11) NOT NULL,
  `id_alerta_privada` int(11) NOT NULL,
  `id_dispositivo` varchar(50) NOT NULL,
  `tipo_emergencia` varchar(50) NOT NULL,
  `nombre_paciente` varchar(100) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `enfermedades_cronicas` text DEFAULT NULL,
  `contacto_emergencia` varchar(200) DEFAULT NULL,
  `direccion_residencia` text DEFAULT NULL,
  `direccion_recoleccion` text DEFAULT NULL,
  `ubicacion_lat` decimal(10,8) DEFAULT NULL,
  `ubicacion_lon` decimal(11,8) DEFAULT NULL,
  `estado` enum('PENDIENTE','EN PROCESO','EN LUGAR','RESUELTA','CANCELADA') DEFAULT 'PENDIENTE',
  `tiempo_respuesta` int(11) DEFAULT NULL,
  `unidades_asignadas` varchar(255) DEFAULT NULL,
  `fecha_reporte` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NULL DEFAULT NULL,
  `notas_actualizacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alertas_c5`
--

INSERT INTO `alertas_c5` (`id`, `id_alerta_privada`, `id_dispositivo`, `tipo_emergencia`, `nombre_paciente`, `edad`, `enfermedades_cronicas`, `contacto_emergencia`, `direccion_residencia`, `direccion_recoleccion`, `ubicacion_lat`, `ubicacion_lon`, `estado`, `tiempo_respuesta`, `unidades_asignadas`, `fecha_reporte`, `fecha_actualizacion`, `notas_actualizacion`) VALUES
(1, 1, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', 'No especificado', 19.43260700, -99.13320800, 'RESUELTA', 24, 'AMB-002', '2025-11-27 22:26:35', '2025-11-27 22:51:02', ''),
(2, 6, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, 19.43260700, -99.13320800, 'CANCELADA', NULL, 'AMB-002', '2025-11-28 02:49:42', '2025-11-28 02:51:07', 'Va volaando'),
(3, 7, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, 19.43260700, -99.13320800, 'RESUELTA', 0, '', '2025-11-28 03:19:16', '2025-11-28 03:19:39', ''),
(4, 8, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, 19.43260700, -99.13320800, 'RESUELTA', 4, '', '2025-11-28 03:21:03', '2025-11-28 03:25:04', ''),
(5, 9, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, 19.43260700, -99.13320800, 'RESUELTA', 4, '', '2025-11-28 03:21:03', '2025-11-28 03:25:09', ''),
(6, 10, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, 19.43260700, -99.13320800, 'RESUELTA', 4, '', '2025-11-28 03:21:03', '2025-11-28 03:25:16', ''),
(7, 11, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, 19.43260700, -99.13320800, 'RESUELTA', 1, '', '2025-11-28 03:27:42', '2025-11-28 03:28:57', ''),
(8, 12, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, 19.43260700, -99.13320800, 'CANCELADA', NULL, '', '2025-11-28 03:30:41', '2025-11-28 03:33:06', ''),
(9, 13, 'ESP32-001', 'Persona Extraviada', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, 19.43260700, -99.13320800, 'RESUELTA', 0, '', '2025-11-28 03:55:56', '2025-11-28 03:56:07', ''),
(10, 14, 'ESP32-001', 'Persona Extraviada', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, 19.43260700, -99.13320800, 'RESUELTA', 0, '', '2025-11-28 03:55:56', '2025-11-28 03:56:12', ''),
(11, 18, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 0, '', '2025-11-28 04:59:42', '2025-11-28 05:00:11', ''),
(12, 19, 'ESP32-001', 'Persona Extraviada', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 0, '', '2025-11-28 05:00:37', '2025-11-28 05:00:47', ''),
(13, 1, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 0, '', '2025-11-28 05:09:03', '2025-11-28 05:09:16', ''),
(14, 1, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'EN LUGAR', NULL, '', '2025-11-28 05:40:00', '2025-11-28 05:40:27', ''),
(15, 2, 'ESP32-001', 'Persona Extraviada', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 0, '', '2025-11-28 05:41:03', '2025-11-28 05:41:17', ''),
(16, 3, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 49, '', '2025-11-28 05:43:35', '2025-11-28 06:33:06', ''),
(17, 4, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 0, '', '2025-11-28 06:33:21', '2025-11-28 06:33:52', ''),
(18, 5, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 5, '', '2025-11-28 06:44:46', '2025-11-28 06:50:28', ''),
(19, 6, 'ESP32-001', 'Persona Extraviada', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 0, '', '2025-11-28 06:50:45', '2025-11-28 06:50:53', ''),
(20, 7, 'ESP32-001', 'Emergencia Médica', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 0, '', '2025-11-28 06:55:24', '2025-11-28 06:55:46', ''),
(21, 8, 'ESP32-001', 'Persona Extraviada', 'María González', 72, 'Hipertensión, Diabetes', 'Contacto no especificado', 'Dirección no especificada', NULL, NULL, NULL, 'RESUELTA', 0, '', '2025-11-28 06:57:00', '2025-11-28 06:57:23', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estadisticas_tiempos`
--

CREATE TABLE `estadisticas_tiempos` (
  `id` int(11) NOT NULL,
  `tipo_emergencia` varchar(50) NOT NULL,
  `tiempo_promedio` int(11) NOT NULL,
  `tiempo_minimo` int(11) NOT NULL,
  `tiempo_maximo` int(11) NOT NULL,
  `total_casos` int(11) DEFAULT 0,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estadisticas_tiempos`
--

INSERT INTO `estadisticas_tiempos` (`id`, `tipo_emergencia`, `tiempo_promedio`, `tiempo_minimo`, `tiempo_maximo`, `total_casos`, `fecha_actualizacion`) VALUES
(1, 'Emergencia Médica', 6, 0, 24, 6, '2025-11-28 03:28:57'),
(2, 'Persona Extraviada', 12, 5, 25, 0, '2025-11-27 17:46:43'),
(3, 'Emergencia Médica', 10, 0, 49, 9, '2025-11-28 06:33:06'),
(4, 'Emergencia Médica', 8, 0, 49, 11, '2025-11-28 06:50:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidades_emergencia`
--

CREATE TABLE `unidades_emergencia` (
  `id` int(11) NOT NULL,
  `numero_unidad` varchar(20) NOT NULL,
  `tipo_unidad` enum('ambulancia','patrulla','bomberos','rescate') NOT NULL,
  `estado` enum('disponible','asignada','en_camino','en_lugar','regreso') DEFAULT 'disponible',
  `ubicacion_lat` decimal(10,8) DEFAULT NULL,
  `ubicacion_lon` decimal(11,8) DEFAULT NULL,
  `operador_asignado` varchar(100) DEFAULT NULL,
  `ultima_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `unidades_emergencia`
--

INSERT INTO `unidades_emergencia` (`id`, `numero_unidad`, `tipo_unidad`, `estado`, `ubicacion_lat`, `ubicacion_lon`, `operador_asignado`, `ultima_actualizacion`) VALUES
(1, 'AMB-001', 'ambulancia', 'disponible', 19.43260000, -99.13320000, 'Juan Pérez', '2025-11-28 03:30:00'),
(2, 'AMB-002', 'ambulancia', 'disponible', 19.43400000, -99.13450000, 'María González', '2025-11-28 03:30:05'),
(3, 'PAT-001', 'patrulla', 'disponible', 19.43300000, -99.13200000, 'Roberto Sánchez', '2025-11-27 17:46:43'),
(4, 'PAT-002', 'patrulla', 'disponible', 19.43150000, -99.13500000, 'Laura Martínez', '2025-11-27 17:46:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_c5`
--

CREATE TABLE `usuarios_c5` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `rol` enum('operador','supervisor','admin') DEFAULT 'operador',
  `turno` enum('matutino','vespertino','nocturno') DEFAULT 'matutino',
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios_c5`
--

INSERT INTO `usuarios_c5` (`id`, `username`, `password`, `nombre`, `rol`, `turno`, `estado`, `fecha_creacion`) VALUES
(1, 'operador1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ana García', 'operador', 'matutino', 'activo', '2025-11-27 17:46:43'),
(2, 'supervisor1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Carlos López', 'supervisor', 'matutino', 'activo', '2025-11-27 17:46:43'),
(3, 'admin_c5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador C5', 'admin', 'matutino', 'activo', '2025-11-27 17:46:43');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alertas_c5`
--
ALTER TABLE `alertas_c5`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_fecha` (`fecha_reporte`);

--
-- Indices de la tabla `estadisticas_tiempos`
--
ALTER TABLE `estadisticas_tiempos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `unidades_emergencia`
--
ALTER TABLE `unidades_emergencia`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_unidad` (`numero_unidad`);

--
-- Indices de la tabla `usuarios_c5`
--
ALTER TABLE `usuarios_c5`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alertas_c5`
--
ALTER TABLE `alertas_c5`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `estadisticas_tiempos`
--
ALTER TABLE `estadisticas_tiempos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `unidades_emergencia`
--
ALTER TABLE `unidades_emergencia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios_c5`
--
ALTER TABLE `usuarios_c5`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
