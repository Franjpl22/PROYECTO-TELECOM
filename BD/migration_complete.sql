-- ============================================
-- SCRIPT DE MIGRACIÓN COMPLETA
-- Actualiza el schema con todas las mejoras
-- ============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ============================================
-- TABLA: usuario_admin (ACTUALIZADA)
-- ============================================
DROP TABLE IF EXISTS `usuario_admin`;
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
  KEY `idx_usuario` (`Usuario`),
  KEY `idx_reset_token` (`reset_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- TABLA: cursos (CON DECIMAL PARA COSTO)
-- ============================================
DROP TABLE IF EXISTS `cursos`;
CREATE TABLE `cursos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `cupos` INT(100) NOT NULL,
  `IDC_espacio` INT(11) NOT NULL,
  `costo` DECIMAL(10,2) NOT NULL,
  `fecha_inicio` DATE NOT NULL,
  `fecha_fin` DATE NOT NULL,
  `profesor_id` INT(11) NOT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `horario` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `IDX_espacio` (`IDC_espacio`),
  KEY `IDX_profesor` (`profesor_id`),
  CONSTRAINT `fk_curso_espacio` FOREIGN KEY (`IDC_espacio`) REFERENCES `espacios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_curso_profesor` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- TABLA: alquiler_espacios (CON DECIMAL)
-- ============================================
DROP TABLE IF EXISTS `alquiler_espacios`;
CREATE TABLE `alquiler_espacios` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `ID_espacio` INT NOT NULL,
  `Horario` DATETIME NOT NULL,
  `evento` VARCHAR(255) NOT NULL,
  `costo` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `IDX_espacio_alq` (`ID_espacio`),
  CONSTRAINT `fk_alquiler_espacio` FOREIGN KEY (`ID_espacio`) REFERENCES `espacios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- TABLA: soporte_tecnico (CON DECIMAL)
-- ============================================
DROP TABLE IF EXISTS `soporte_tecnico`;
CREATE TABLE `soporte_tecnico` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `tipo_mantenimiento` VARCHAR(255) NOT NULL,
  `Fecha` DATE NOT NULL,
  `costo` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- TABLA: bitacora (MEJORADA CON IP Y USER_AGENT)
-- ============================================
DROP TABLE IF EXISTS `bitacora`;
CREATE TABLE `bitacora` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `usuario` VARCHAR(100) NOT NULL,
  `accion` VARCHAR(255) NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  PRIMARY KEY (`id`),
  KEY `idx_fecha` (`fecha`),
  KEY `idx_usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- TABLA: profesores
-- ============================================
DROP TABLE IF EXISTS `profesores`;
CREATE TABLE `profesores` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(20) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- TABLA: espacios
-- ============================================
DROP TABLE IF EXISTS `espacios`;
CREATE TABLE `espacios` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(155) NOT NULL,
  `capacidad` INT(255) DEFAULT NULL,
  `evento` VARCHAR(255) DEFAULT NULL,
  `ubicacion` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- TABLA: usuarios
-- ============================================
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `CI_US` INT(11) NOT NULL,
  `nombre` VARCHAR(50) NOT NULL,
  `apellido` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(20) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`CI_US`),
  UNIQUE KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- TABLA: inscripciones
-- ============================================
DROP TABLE IF EXISTS `inscripciones`;
CREATE TABLE `inscripciones` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` INT(11) DEFAULT NULL,
  `curso_id` INT(11) DEFAULT NULL,
  `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP(),
  `estado` ENUM('activo', 'cancelado', 'completado') DEFAULT 'activo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_usuario_curso` (`usuario_id`,`curso_id`),
  KEY `idx_curso` (`curso_id`),
  CONSTRAINT `fk_inscripcion_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`CI_US`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_inscripcion_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- DATOS DE EJEMPLO - ADMIN POR DEFECTO
-- ============================================
-- Usuario: admin
-- Contraseña: admin123 (hasheada con bcrypt)
INSERT INTO `usuario_admin` (`Usuario`, `email`, `Contraseña`, `pregunta_seguridad`, `respuesta_seguridad`) VALUES
('admin', 'admin@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '¿Cuál es tu color favorito?', '$2y$10$abcdefghijklmnopqrstuv.wxyz1234567890ABCDEFGHIJ');

-- ============================================
-- ÍNDICES ADICIONALES PARA RENDIMIENTO
-- ============================================
ALTER TABLE `cursos` ADD INDEX `idx_nombre` (`nombre`);
ALTER TABLE `cursos` ADD INDEX `idx_fechas` (`fecha_inicio`, `fecha_fin`);
ALTER TABLE `alquiler_espacios` ADD INDEX `idx_evento` (`evento`);
ALTER TABLE `soporte_tecnico` ADD INDEX `idx_fecha` (`Fecha`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
