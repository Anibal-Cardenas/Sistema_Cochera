-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-11-2025 a las 07:29:04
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
-- Base de datos: `parking_system`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_obtener_vehiculos_activos` ()   BEGIN
    SELECT * FROM vista_ingresos_activos;
END$$

--
-- Funciones
--
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_calcular_total` (`p_ingreso_id` INT, `p_salida_at` DATETIME) RETURNS DECIMAL(10,2) DETERMINISTIC BEGIN
    DECLARE v_total DECIMAL(10,2);
    DECLARE v_modalidad VARCHAR(10);
    DECLARE v_precio DECIMAL(10,2);
    DECLARE v_ingreso_at DATETIME;
    DECLARE v_minutos INT;
    DECLARE v_horas INT;
    DECLARE v_dias INT;
    
    -- Obtener datos del ingreso
    SELECT i.modalidad, t.precio, i.ingreso_at
    INTO v_modalidad, v_precio, v_ingreso_at
    FROM ingresos i
    LEFT JOIN tarifas t ON i.tarifa_id = t.id
    WHERE i.id = p_ingreso_id;
    
    -- Calcular minutos transcurridos
    SET v_minutos = TIMESTAMPDIFF(MINUTE, v_ingreso_at, p_salida_at);
    
    -- Calcular según modalidad
    IF v_modalidad = 'hora' THEN
        SET v_horas = CEILING(v_minutos / 60);
        SET v_total = v_horas * v_precio;
    ELSEIF v_modalidad = 'dia' THEN
        SET v_dias = GREATEST(1, CEILING(v_minutos / 1440));
        SET v_total = v_dias * v_precio;
    ELSEIF v_modalidad = 'mes' THEN
        SET v_dias = CEILING(v_minutos / 1440);
        SET v_total = GREATEST(1, CEILING(v_dias / 30)) * v_precio;
    ELSE
        SET v_total = 0;
    END IF;
    
    RETURN v_total;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingresos`
--

CREATE TABLE `ingresos` (
  `id` int(11) NOT NULL,
  `placa` varchar(50) NOT NULL COMMENT 'Placa del vehículo',
  `tipo` enum('auto','moto','camion') NOT NULL COMMENT 'Tipo de vehículo',
  `modalidad` enum('hora','dia','mes') NOT NULL DEFAULT 'hora' COMMENT 'Modalidad de pago',
  `tarifa_id` int(11) DEFAULT NULL COMMENT 'Referencia a la tarifa aplicada',
  `ingreso_at` datetime NOT NULL COMMENT 'Fecha y hora de ingreso',
  `salida_at` datetime DEFAULT NULL COMMENT 'Fecha y hora de salida',
  `total` decimal(10,2) DEFAULT NULL COMMENT 'Total a pagar calculado',
  `user_id` int(11) DEFAULT NULL COMMENT 'Usuario que registró el ingreso',
  `observaciones` text DEFAULT NULL COMMENT 'Observaciones adicionales',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ingresos`
--

INSERT INTO `ingresos` (`id`, `placa`, `tipo`, `modalidad`, `tarifa_id`, `ingreso_at`, `salida_at`, `total`, `user_id`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 'ABC-123', 'auto', 'hora', 1, '2025-11-13 08:00:00', '2025-11-13 10:30:00', 7.50, 1, NULL, '2025-11-13 19:25:48', '2025-11-13 19:25:48'),
(2, 'XYZ-789', 'moto', 'hora', 4, '2025-11-13 09:15:00', '2025-11-13 11:00:00', 2.00, 1, NULL, '2025-11-13 19:25:48', '2025-11-13 19:25:48'),
(3, 'DEF-456', 'auto', 'dia', 2, '2025-11-13 07:00:00', '2025-11-13 15:50:07', 20.00, 1, NULL, '2025-11-13 19:25:48', '2025-11-13 20:50:07'),
(4, '0400XB', 'auto', 'hora', 1, '2025-11-13 14:28:42', '2025-11-13 14:30:27', 2.50, NULL, NULL, '2025-11-13 19:28:42', '2025-11-13 19:30:27'),
(5, '0400XB', 'moto', 'hora', 4, '2025-11-13 14:42:37', '2025-11-13 15:57:03', 2.00, 1, NULL, '2025-11-13 19:42:37', '2025-11-13 20:57:03'),
(6, '0400XB', 'auto', 'hora', 1, '2025-11-13 15:49:13', '2025-11-13 15:50:00', 5.00, 1, NULL, '2025-11-13 20:49:13', '2025-11-13 20:50:00'),
(7, '0400XBX', 'moto', 'hora', 4, '2025-11-13 15:49:42', '2025-11-13 15:52:17', 1.00, 1, NULL, '2025-11-13 20:49:42', '2025-11-13 20:52:17'),
(8, '0400XB', 'auto', 'hora', 1, '2025-11-13 15:55:37', '2025-11-13 15:56:47', 5.00, 1, NULL, '2025-11-13 20:55:37', '2025-11-13 20:56:47'),
(9, '0400', 'auto', 'hora', 1, '2025-11-13 15:59:19', NULL, NULL, 1, NULL, '2025-11-13 20:59:19', '2025-11-13 20:59:19'),
(10, 'ASD', 'auto', 'hora', 1, '2025-11-13 15:59:34', NULL, NULL, 1, NULL, '2025-11-13 20:59:34', '2025-11-13 20:59:34'),
(11, 'ASD2', 'auto', 'hora', 1, '2025-11-13 16:04:14', NULL, NULL, 1, NULL, '2025-11-13 21:04:14', '2025-11-13 21:04:14'),
(12, '213ASD', 'auto', 'hora', 1, '2025-11-13 16:05:12', NULL, NULL, 1, NULL, '2025-11-13 21:05:12', '2025-11-13 21:05:12'),
(13, 'D123', 'auto', 'hora', 1, '2025-11-13 16:05:22', NULL, NULL, 1, NULL, '2025-11-13 21:05:22', '2025-11-13 21:05:22'),
(14, '3452', 'auto', 'hora', 1, '2025-11-13 16:10:19', NULL, NULL, 1, NULL, '2025-11-13 21:10:19', '2025-11-13 21:10:19'),
(15, '456234', 'auto', 'hora', 1, '2025-11-13 16:10:39', NULL, NULL, 1, NULL, '2025-11-13 21:10:39', '2025-11-13 21:10:39'),
(16, '354132', 'auto', 'hora', 1, '2025-11-13 16:21:04', NULL, NULL, 1, NULL, '2025-11-13 21:21:04', '2025-11-13 21:21:04'),
(17, '04500X', 'auto', 'hora', 1, '2025-11-13 20:41:44', NULL, NULL, 1, NULL, '2025-11-14 01:41:44', '2025-11-14 01:41:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tarifas`
--

CREATE TABLE `tarifas` (
  `id` int(11) NOT NULL,
  `tipo` enum('auto','moto','camion') NOT NULL COMMENT 'Tipo de vehículo',
  `modalidad` enum('hora','dia','mes') NOT NULL COMMENT 'Modalidad de cobro',
  `precio` decimal(10,2) NOT NULL COMMENT 'Precio por unidad de tiempo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tarifas`
--

INSERT INTO `tarifas` (`id`, `tipo`, `modalidad`, `precio`, `created_at`, `updated_at`) VALUES
(1, 'auto', 'hora', 5.00, '2025-11-13 19:25:48', '2025-11-13 20:48:33'),
(2, 'auto', 'dia', 20.00, '2025-11-13 19:25:48', '2025-11-13 19:25:48'),
(3, 'auto', 'mes', 150.00, '2025-11-13 19:25:48', '2025-11-13 19:25:48'),
(4, 'moto', 'hora', 3.00, '2025-11-13 19:25:48', '2025-11-14 01:42:32'),
(5, 'moto', 'dia', 8.00, '2025-11-13 19:25:48', '2025-11-13 19:25:48'),
(6, 'moto', 'mes', 60.00, '2025-11-13 19:25:48', '2025-11-13 19:25:48'),
(7, 'camion', 'hora', 4.00, '2025-11-13 19:25:48', '2025-11-13 19:25:48'),
(8, 'camion', 'dia', 35.00, '2025-11-13 19:25:48', '2025-11-13 19:25:48'),
(9, 'camion', 'mes', 250.00, '2025-11-13 19:25:48', '2025-11-13 19:25:48');

--
-- Disparadores `tarifas`
--
DELIMITER $$
CREATE TRIGGER `trg_tarifas_before_update` BEFORE UPDATE ON `tarifas` FOR EACH ROW BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Administrador','Usuario') NOT NULL DEFAULT 'Usuario',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@cochera.com', '$2y$10$AVKVABy3dye4TVswLTqGmefkoUMrjDwnLFeCgFf5w52wUZQOfVxDe', 'Administrador', '2025-11-13 19:25:48', '2025-11-13 21:05:05');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_ingresos_activos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_ingresos_activos` (
`id` int(11)
,`placa` varchar(50)
,`tipo` enum('auto','moto','camion')
,`modalidad` enum('hora','dia','mes')
,`ingreso_at` datetime
,`tarifa_precio` decimal(10,2)
,`horas_transcurridas` bigint(21)
,`registrado_por` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_ingresos_completos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_ingresos_completos` (
`id` int(11)
,`placa` varchar(50)
,`tipo` enum('auto','moto','camion')
,`modalidad` enum('hora','dia','mes')
,`ingreso_at` datetime
,`salida_at` datetime
,`total` decimal(10,2)
,`tarifa_precio` decimal(10,2)
,`estado` varchar(10)
,`minutos_total` bigint(21)
,`registrado_por` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_ingresos_activos`
--
DROP TABLE IF EXISTS `vista_ingresos_activos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_ingresos_activos`  AS SELECT `i`.`id` AS `id`, `i`.`placa` AS `placa`, `i`.`tipo` AS `tipo`, `i`.`modalidad` AS `modalidad`, `i`.`ingreso_at` AS `ingreso_at`, `t`.`precio` AS `tarifa_precio`, timestampdiff(HOUR,`i`.`ingreso_at`,current_timestamp()) AS `horas_transcurridas`, `u`.`username` AS `registrado_por` FROM ((`ingresos` `i` left join `tarifas` `t` on(`i`.`tarifa_id` = `t`.`id`)) left join `users` `u` on(`i`.`user_id` = `u`.`id`)) WHERE `i`.`salida_at` is null ORDER BY `i`.`ingreso_at` DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_ingresos_completos`
--
DROP TABLE IF EXISTS `vista_ingresos_completos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_ingresos_completos`  AS SELECT `i`.`id` AS `id`, `i`.`placa` AS `placa`, `i`.`tipo` AS `tipo`, `i`.`modalidad` AS `modalidad`, `i`.`ingreso_at` AS `ingreso_at`, `i`.`salida_at` AS `salida_at`, `i`.`total` AS `total`, `t`.`precio` AS `tarifa_precio`, CASE WHEN `i`.`salida_at` is null THEN 'ACTIVO' ELSE 'COMPLETADO' END AS `estado`, CASE WHEN `i`.`salida_at` is not null THEN timestampdiff(MINUTE,`i`.`ingreso_at`,`i`.`salida_at`) ELSE timestampdiff(MINUTE,`i`.`ingreso_at`,current_timestamp()) END AS `minutos_total`, `u`.`username` AS `registrado_por` FROM ((`ingresos` `i` left join `tarifas` `t` on(`i`.`tarifa_id` = `t`.`id`)) left join `users` `u` on(`i`.`user_id` = `u`.`id`)) ORDER BY `i`.`id` DESC ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tarifa_id` (`tarifa_id`),
  ADD KEY `idx_placa` (`placa`),
  ADD KEY `idx_ingreso` (`ingreso_at`),
  ADD KEY `idx_salida` (`salida_at`),
  ADD KEY `idx_estado` (`salida_at`),
  ADD KEY `idx_user_ingreso` (`user_id`,`ingreso_at`),
  ADD KEY `idx_tipo_modalidad` (`tipo`,`modalidad`);

--
-- Indices de la tabla `tarifas`
--
ALTER TABLE `tarifas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_tarifa` (`tipo`,`modalidad`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `tarifas`
--
ALTER TABLE `tarifas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD CONSTRAINT `ingresos_ibfk_1` FOREIGN KEY (`tarifa_id`) REFERENCES `tarifas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ingresos_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
