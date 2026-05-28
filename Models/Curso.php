<?php
namespace Models;

use PDO;
use PDOException;

/**
 * Modelo para gestión de cursos
 */
class Curso {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Obtener todos los cursos
     */
    public function getAll() {
        try {
            $stmt = $this->pdo->query("
                SELECT c.*, p.nombre AS profesor_nombre, e.nombre AS espacio_nombre 
                FROM cursos c
                LEFT JOIN profesores p ON c.profesor_id = p.id
                LEFT JOIN espacios e ON c.IDC_espacio = e.id
                ORDER BY c.nombre
            ");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al obtener cursos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener curso por ID
     */
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT c.*, p.nombre AS profesor_nombre, e.nombre AS espacio_nombre 
                FROM cursos c
                LEFT JOIN profesores p ON c.profesor_id = p.id
                LEFT JOIN espacios e ON c.IDC_espacio = e.id
                WHERE c.id = :id
            ");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error al obtener curso: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crear nuevo curso
     */
    public function create($data) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO cursos (nombre, cupos, IDC_espacio, costo, fecha_inicio, fecha_fin, profesor_id, descripcion, horario) 
                 VALUES (:nombre, :cupos, :espacio, :costo, :fecha_inicio, :fecha_fin, :profesor, :descripcion, :horario)"
            );
            
            return $stmt->execute([
                ':nombre' => sanitizeInput($data['nombre']),
                ':cupos' => intval($data['cupos']),
                ':espacio' => intval($data['espacio_id']),
                ':costo' => floatval($data['costo']),
                ':fecha_inicio' => $data['fecha_inicio'],
                ':fecha_fin' => $data['fecha_fin'],
                ':profesor' => intval($data['profesor_id']),
                ':descripcion' => sanitizeInput($data['descripcion']),
                ':horario' => sanitizeInput($data['horario'])
            ]);
        } catch (PDOException $e) {
            error_log("Error al crear curso: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar curso
     */
    public function update($id, $data) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE cursos SET 
                    nombre = :nombre,
                    cupos = :cupos,
                    IDC_espacio = :espacio,
                    costo = :costo,
                    fecha_inicio = :fecha_inicio,
                    fecha_fin = :fecha_fin,
                    profesor_id = :profesor,
                    descripcion = :descripcion,
                    horario = :horario
                 WHERE id = :id"
            );
            
            return $stmt->execute([
                ':id' => intval($id),
                ':nombre' => sanitizeInput($data['nombre']),
                ':cupos' => intval($data['cupos']),
                ':espacio' => intval($data['espacio_id']),
                ':costo' => floatval($data['costo']),
                ':fecha_inicio' => $data['fecha_inicio'],
                ':fecha_fin' => $data['fecha_fin'],
                ':profesor' => intval($data['profesor_id']),
                ':descripcion' => sanitizeInput($data['descripcion']),
                ':horario' => sanitizeInput($data['horario'])
            ]);
        } catch (PDOException $e) {
            error_log("Error al actualizar curso: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar curso
     */
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM cursos WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (PDOException $e) {
            error_log("Error al eliminar curso: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener inscritos por curso
     */
    public function getInscritos($cursoId) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT u.CI_US, u.nombre, u.apellido, u.email 
                 FROM inscripciones i 
                 JOIN usuarios u ON i.usuario_id = u.CI_US 
                 WHERE i.curso_id = :curso_id"
            );
            $stmt->execute([':curso_id' => intval($cursoId)]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al obtener inscritos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener solo ID y nombre para selects
     */
    public function getList() {
        try {
            $stmt = $this->pdo->query("SELECT id, nombre FROM cursos ORDER BY nombre");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al obtener lista de cursos: " . $e->getMessage());
            return [];
        }
    }
}
?>
