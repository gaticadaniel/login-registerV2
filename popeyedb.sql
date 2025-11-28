-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2025 a las 18:14:26
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `popeyedb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cotizacion`
--

CREATE TABLE `cotizacion` (
  `id_cotizacion` int(11) NOT NULL,
  `fecha_cotizacion` date NOT NULL,
  `cliente` varchar(100) NOT NULL,
  `empresa` varchar(100) DEFAULT NULL,
  `DESCRIPCION` varchar(100) DEFAULT NULL,
  `ruc_dni` varchar(15) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `forma_pago` varchar(50) DEFAULT NULL,
  `validez` varchar(50) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id_servicio` int(11) NOT NULL,
  `nombre_servicio` varchar(100) NOT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `duracion` varchar(50) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id_servicio`, `nombre_servicio`, `categoria`, `descripcion`, `precio`, `duracion`, `estado`) VALUES
(1, 'Instalación de antivirus profesional', 'Ciberseguridad', 'Antivirus licenciado + configuración', 250.00, '1 día', 'Activo'),
(2, 'Protección de red WiFi doméstica', 'Ciberseguridad', 'Cifrado WPA3, análisis vulnerabilidades', 50.00, '1 día', 'Activo'),
(3, 'Fortalecimiento de contraseñas', 'Para Ti', 'Gestor de contraseñas y autenticación 2FA', 280.00, '4 horas', 'Activo'),
(4, 'Auditoría básica de seguridad informática', 'Ciberseguridad', 'Evaluación de riesgos y reporte técnico', 1200.00, '3 días', 'Activo'),
(5, 'Instalación de firewall personal', 'Para Ti', 'Protección local para PC o laptop', 650.00, '1 día', 'Activo'),
(6, 'Configuración de control parental', 'Para Ti', 'Filtros web + horario de uso', 100.00, '6 horas', 'Activo'),
(7, 'Protección contra phishing y estafas', 'Ciberseguridad', 'Capacitación y herramientas de protección', 400.00, '1 día', 'Activo'),
(8, 'Respaldo y recuperación de datos', 'Ciberseguridad', 'Backup físico y en nube', 850.00, '2 días', 'Activo'),
(9, 'Capacitación en ciberseguridad básica', 'Para Ti', 'Curso dirigido a usuarios y empresas', 1800.00, '1 semana', 'Activo'),
(10, 'Monitoreo remoto de seguridad', 'Ciberseguridad', 'Supervisión remota en tiempo real', 720.00, '30 días', 'Activo'),
(11, 'Instalacion de Sistema Operativo Windows 11', 'Soporte', 'Supervisión remota en tiempo real', 50.00, '1 días', 'Activo'),
(12, 'Ms Office', 'Soporte', 'Supervisión remota en tiempo real', 50.00, '1 días', 'Activo'),
(13, 'Licencia Ms Office', 'Soporte', 'Supervisión remota en tiempo real', 100.00, '1 días', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_completo` varchar(50) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) DEFAULT NULL,
  `perfil` varchar(50) DEFAULT 'Usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre_completo`, `correo`, `usuario`, `contrasena`, `perfil`) VALUES
(13, 'daniel edmundo', 'daniel@senati.pe', 'daniel@senati.pe', '$2y$10$ozk9pcZn8drjKzfV.iava.dKX2cm65F9Er5NlNNKDRUnEJyGq4zY2', 'Usuario'),
(14, 'farid', 'farid@senati.pe', 'farid@senati.pe', '$2y$10$Pc5pFW7btS08NFGLYteVBe/m9SXSVg1m8kYx/yZkaRasTNAWY/S72', 'Usuario'),
(15, 'angela', 'angela@senati.pe', 'angela@senati.pe', '$2y$10$1KEynA.CRE4juNhAa9Jp.eHiRlxr2.saLQ3AaDWG6deTz/SkUU9JW', 'Usuario'),
(16, 'batman', 'batman@senati.pe', 'batman@senati.pe', '$2y$10$J5S2ywq9Sa3affw9RUSEAebFrrJaZGo0VVhT0o3y1/zDkJzouXhA6', 'Usuario'),
(19, 'prueba', 'prueba@senati.pe', 'prueba@senati.pe', '$2y$10$r80MCmo4.kxcNhvueWW4CeB4VEYkk8MOAAEYFHsdTX0TyB1RZWY9q', 'Usuario'),
(20, 'edy', 'edy@senati.pe', 'edy@senati.pe', '$2y$10$dGBa4MhMPNulZHC2AuL6he0V/0J8NQjQC4UNZmzNkvDOW0300ch.y', 'Usuario'),
(21, '', '', '', '$2y$10$kDcb76OeNB4Z10hjp8CFHei59/Ugn/7WQ8KTnyaa.NHh3Vw4Ht146', 'Usuario');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cotizacion`
--
ALTER TABLE `cotizacion`
  ADD PRIMARY KEY (`id_cotizacion`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id_servicio`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cotizacion`
--
ALTER TABLE `cotizacion`
  MODIFY `id_cotizacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
