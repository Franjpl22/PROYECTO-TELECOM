-- Script de migración para actualizar la base de datos existente
-- Ejecutar este script si ya tienes una base de datos creada

USE proyecto;

-- 1. Actualizar tabla usuario_admin para incluir preguntas de seguridad
ALTER TABLE usuario_admin 
    ADD COLUMN IF NOT EXISTS pregunta_seguridad VARCHAR(255) DEFAULT NULL AFTER Contraseña,
    ADD COLUMN IF NOT EXISTS respuesta_seguridad VARCHAR(255) DEFAULT NULL AFTER pregunta_seguridad,
    ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER reset_expira,
    ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at,
    MODIFY COLUMN Usuario VARCHAR(120) NOT NULL UNIQUE,
    MODIFY COLUMN Contraseña VARCHAR(255) NOT NULL;

-- Crear índice si no existe
CREATE INDEX IF NOT EXISTS idx_usuario ON usuario_admin(Usuario);

-- 2. Actualizar tabla alquiler_espacios para usar DECIMAL en costo
ALTER TABLE alquiler_espacios 
    MODIFY COLUMN costo DECIMAL(10,2) NOT NULL;

-- 3. Actualizar tabla soporte_tecnico para usar DECIMAL en costo
ALTER TABLE soporte_tecnico 
    MODIFY COLUMN costo DECIMAL(10,2) NOT NULL;

-- 4. Agregar índices para mejorar rendimiento
CREATE INDEX IF NOT EXISTS idx_curso_profesor ON cursos(profesor_id);
CREATE INDEX IF NOT EXISTS idx_curso_espacio ON cursos(IDC_espacio);
CREATE INDEX IF NOT EXISTS idx_inscripcion_usuario ON inscripciones(usuario_id);
CREATE INDEX IF NOT EXISTS idx_inscripcion_curso ON inscripciones(curso_id);
CREATE INDEX IF NOT EXISTS idx_bitacora_fecha ON bitacora(fecha);

-- 5. Actualizar registros existentes de usuario_admin con valores por defecto para las nuevas columnas
UPDATE usuario_admin 
SET pregunta_seguridad = '¿Cuál es el nombre de tu primera mascota?' 
WHERE pregunta_seguridad IS NULL;

-- Nota: Las respuestas de seguridad existentes NO se pueden hashear automáticamente
-- Los usuarios existentes deberán restablecer su contraseña mediante el sistema de recuperación

SELECT 'Migración completada exitosamente' AS resultado;
