-- =====================================================
-- SISTEMA DE CONTROL DE COCHERA
-- Base de datos completa
-- =====================================================

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS `parking_system` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `parking_system`;

-- =====================================================
-- Eliminar tablas antiguas del sistema anterior
-- =====================================================
-- Este sistema de parking NO tiene tablas antiguas
-- Solo se crearán las tablas necesarias para el parking

-- =====================================================
-- Tabla: users
-- Sistema de usuarios para el control de acceso
-- =====================================================
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('Administrador', 'Usuario') NOT NULL DEFAULT 'Usuario',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuario administrador por defecto
-- Usuario: admin
-- Contraseña: admin123
INSERT INTO `users` (`username`, `email`, `password`, `role`) VALUES
('admin', 'admin@cochera.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador');

-- =====================================================
-- Tabla: tarifas
-- Almacena las tarifas según tipo de vehículo y modalidad
-- =====================================================
DROP TABLE IF EXISTS `tarifas`;

CREATE TABLE `tarifas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tipo` ENUM('auto','moto','camion') NOT NULL COMMENT 'Tipo de vehículo',
  `modalidad` ENUM('hora','dia','mes') NOT NULL COMMENT 'Modalidad de cobro',
  `precio` DECIMAL(10,2) NOT NULL COMMENT 'Precio por unidad de tiempo',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_tarifa` (`tipo`, `modalidad`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tarifas por defecto (en Soles S/)
INSERT INTO `tarifas` (`tipo`, `modalidad`, `precio`) VALUES
-- Tarifas para AUTOS
('auto', 'hora', 2.50),
('auto', 'dia', 20.00),
('auto', 'mes', 150.00),

-- Tarifas para MOTOS
('moto', 'hora', 1.00),
('moto', 'dia', 8.00),
('moto', 'mes', 60.00),

-- Tarifas para CAMIONES
('camion', 'hora', 4.00),
('camion', 'dia', 35.00),
('camion', 'mes', 250.00);

-- =====================================================
-- Tabla: ingresos
-- Registra cada ingreso y salida de vehículos
-- =====================================================
DROP TABLE IF EXISTS `ingresos`;

CREATE TABLE `ingresos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `placa` VARCHAR(50) NOT NULL COMMENT 'Placa del vehículo',
  `tipo` ENUM('auto','moto','camion') NOT NULL COMMENT 'Tipo de vehículo',
  `modalidad` ENUM('hora','dia','mes') NOT NULL DEFAULT 'hora' COMMENT 'Modalidad de pago',
  `tarifa_id` INT DEFAULT NULL COMMENT 'Referencia a la tarifa aplicada',
  `ingreso_at` DATETIME NOT NULL COMMENT 'Fecha y hora de ingreso',
  `salida_at` DATETIME DEFAULT NULL COMMENT 'Fecha y hora de salida',
  `total` DECIMAL(10,2) DEFAULT NULL COMMENT 'Total a pagar calculado',
  `user_id` INT DEFAULT NULL COMMENT 'Usuario que registró el ingreso',
  `observaciones` TEXT DEFAULT NULL COMMENT 'Observaciones adicionales',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`tarifa_id`) REFERENCES `tarifas`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_placa` (`placa`),
  INDEX `idx_ingreso` (`ingreso_at`),
  INDEX `idx_salida` (`salida_at`),
  INDEX `idx_estado` (`salida_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Algunos registros de ejemplo (opcional - puedes comentar si no los quieres)
INSERT INTO `ingresos` (`placa`, `tipo`, `modalidad`, `tarifa_id`, `ingreso_at`, `salida_at`, `total`, `user_id`) VALUES
('ABC-123', 'auto', 'hora', 1, '2025-11-13 08:00:00', '2025-11-13 10:30:00', 7.50, 1),
('XYZ-789', 'moto', 'hora', 4, '2025-11-13 09:15:00', '2025-11-13 11:00:00', 2.00, 1),
('DEF-456', 'auto', 'dia', 2, '2025-11-13 07:00:00', NULL, NULL, 1);

-- =====================================================
-- Vista: vista_ingresos_activos
-- Muestra solo los vehículos que están actualmente en la cochera
-- =====================================================
CREATE OR REPLACE VIEW `vista_ingresos_activos` AS
SELECT 
    i.id,
    i.placa,
    i.tipo,
    i.modalidad,
    i.ingreso_at,
    t.precio as tarifa_precio,
    TIMESTAMPDIFF(HOUR, i.ingreso_at, NOW()) as horas_transcurridas,
    u.username as registrado_por
FROM ingresos i
LEFT JOIN tarifas t ON i.tarifa_id = t.id
LEFT JOIN users u ON i.user_id = u.id
WHERE i.salida_at IS NULL
ORDER BY i.ingreso_at DESC;

-- =====================================================
-- Vista: vista_ingresos_completos
-- Muestra todos los ingresos con información completa
-- =====================================================
CREATE OR REPLACE VIEW `vista_ingresos_completos` AS
SELECT 
    i.id,
    i.placa,
    i.tipo,
    i.modalidad,
    i.ingreso_at,
    i.salida_at,
    i.total,
    t.precio as tarifa_precio,
    CASE 
        WHEN i.salida_at IS NULL THEN 'ACTIVO'
        ELSE 'COMPLETADO'
    END as estado,
    CASE 
        WHEN i.salida_at IS NOT NULL THEN 
            TIMESTAMPDIFF(MINUTE, i.ingreso_at, i.salida_at)
        ELSE 
            TIMESTAMPDIFF(MINUTE, i.ingreso_at, NOW())
    END as minutos_total,
    u.username as registrado_por
FROM ingresos i
LEFT JOIN tarifas t ON i.tarifa_id = t.id
LEFT JOIN users u ON i.user_id = u.id
ORDER BY i.id DESC;

-- =====================================================
-- ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- =====================================================
ALTER TABLE `ingresos` ADD INDEX `idx_user_ingreso` (`user_id`, `ingreso_at`);
ALTER TABLE `ingresos` ADD INDEX `idx_tipo_modalidad` (`tipo`, `modalidad`);

-- =====================================================
-- PROCEDIMIENTO: Obtener vehículos activos
-- =====================================================
DELIMITER //

DROP PROCEDURE IF EXISTS `sp_obtener_vehiculos_activos`//

CREATE PROCEDURE `sp_obtener_vehiculos_activos`()
BEGIN
    SELECT * FROM vista_ingresos_activos;
END//

DELIMITER ;

-- =====================================================
-- FUNCIÓN: Calcular total para un ingreso
-- =====================================================
DELIMITER //

DROP FUNCTION IF EXISTS `fn_calcular_total`//

CREATE FUNCTION `fn_calcular_total`(
    p_ingreso_id INT,
    p_salida_at DATETIME
)
RETURNS DECIMAL(10,2)
DETERMINISTIC
BEGIN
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
END//

DELIMITER ;

-- =====================================================
-- TRIGGER: Actualizar timestamp en tarifas
-- =====================================================
DELIMITER //

DROP TRIGGER IF EXISTS `trg_tarifas_before_update`//

CREATE TRIGGER `trg_tarifas_before_update`
BEFORE UPDATE ON `tarifas`
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END//

DELIMITER ;

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================

-- Verificar que todo se creó correctamente
SELECT 'Base de datos creada exitosamente' as mensaje;
SELECT COUNT(*) as total_usuarios FROM users;
SELECT COUNT(*) as total_tarifas FROM tarifas;
SELECT COUNT(*) as total_ingresos FROM ingresos;
