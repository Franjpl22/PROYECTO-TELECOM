<?php
namespace Controllers;

use Models\Database;
use Models\Curso;
use PDOException;

/**
 * Controlador para gestión de cursos
 */
class CursoController {
    private $cursoModel;
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
        $this->cursoModel = new Curso($this->pdo);
    }

    /**
     * Mostrar panel de administración de cursos
     */
    public function index() {
        session_start();
        
        if (!isset($_SESSION['usuario'])) {
            header('Location: login.php');
            exit;
        }

        // Verificar CSRF para operaciones POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                die("Token CSRF inválido");
            }
        }

        // Obtener datos básicos
        $cursos = $this->cursoModel->getList();
        $profesores = $this->getProfesores();
        $espacios = $this->getEspacios();

        // Procesar operaciones CRUD
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processCrudAction($profesores, $espacios);
        }

        // Obtener cursos completos si estamos en gestión
        $cursos_gestion = [];
        if (isset($_GET['gestion']) && $_GET['gestion'] === 'cursos') {
            $cursos_gestion = $this->cursoModel->getAll();
        }

        // Manejar solicitud AJAX para inscritos
        if (isset($_GET['curso_id'])) {
            header('Content-Type: application/json');
            $inscritos = $this->cursoModel->getInscritos(intval($_GET['curso_id']));
            echo json_encode($inscritos);
            exit;
        }

        include __DIR__ . '/../Views/admin11.view.php';
    }

    /**
     * Procesar acciones CRUD
     */
    private function processCrudAction($profesores, $espacios) {
        if (!isset($_POST['accion'])) {
            return;
        }

        switch ($_POST['accion']) {
            case 'crear_curso':
                $this->createCurso();
                break;
            case 'editar_curso':
                $this->updateCurso();
                break;
            case 'eliminar_curso':
                $this->deleteCurso();
                break;
        }
    }

    /**
     * Crear nuevo curso
     */
    private function createCurso() {
        $data = [
            'nombre' => $_POST['nombre'] ?? '',
            'cupos' => $_POST['cupos'] ?? 0,
            'espacio_id' => $_POST['espacio_id'] ?? 0,
            'costo' => $_POST['costo'] ?? 0,
            'fecha_inicio' => $_POST['fecha_inicio'] ?? '',
            'fecha_fin' => $_POST['fecha_fin'] ?? '',
            'profesor_id' => $_POST['profesor_id'] ?? 0,
            'descripcion' => $_POST['descripcion'] ?? '',
            'horario' => $_POST['horario'] ?? ''
        ];

        // Validaciones
        if (empty($data['nombre']) || empty($data['fecha_inicio']) || empty($data['fecha_fin'])) {
            $_SESSION['error'] = "Todos los campos obligatorios deben ser completados.";
            return;
        }

        if ($data['cupos'] <= 0 || $data['costo'] < 0) {
            $_SESSION['error'] = "Cupos y costo deben ser valores válidos.";
            return;
        }

        if ($this->cursoModel->create($data)) {
            $curso_id = $this->pdo->lastInsertId();
            
            // Manejar imagen
            $this->handleImageUpload($curso_id);
            
            logAction($this->pdo, $_SESSION['usuario'], "Creó curso: {$data['nombre']}");
            
            header("Location: admin11.php?gestion=cursos&success=created");
            exit;
        } else {
            $_SESSION['error'] = "Error al crear curso.";
        }
    }

    /**
     * Actualizar curso
     */
    private function updateCurso() {
        $id = intval($_POST['id'] ?? 0);
        
        if ($id <= 0) {
            $_SESSION['error'] = "ID de curso inválido.";
            return;
        }

        $data = [
            'nombre' => $_POST['nombre'] ?? '',
            'cupos' => $_POST['cupos'] ?? 0,
            'espacio_id' => $_POST['espacio_id'] ?? 0,
            'costo' => $_POST['costo'] ?? 0,
            'fecha_inicio' => $_POST['fecha_inicio'] ?? '',
            'fecha_fin' => $_POST['fecha_fin'] ?? '',
            'profesor_id' => $_POST['profesor_id'] ?? 0,
            'descripcion' => $_POST['descripcion'] ?? '',
            'horario' => $_POST['horario'] ?? ''
        ];

        if (empty($data['nombre'])) {
            $_SESSION['error'] = "El nombre es obligatorio.";
            return;
        }

        if ($this->cursoModel->update($id, $data)) {
            // Manejar imagen
            $this->handleImageUpload($id);
            
            // Eliminar imagen si se solicitó
            if (isset($_POST['eliminar_imagen']) && $_POST['eliminar_imagen'] == '1') {
                $this->deleteCourseImage($id);
            }
            
            logAction($this->pdo, $_SESSION['usuario'], "Editó curso ID: $id");
            
            header("Location: admin11.php?gestion=cursos&success=updated");
            exit;
        } else {
            $_SESSION['error'] = "Error al actualizar curso.";
        }
    }

    /**
     * Eliminar curso
     */
    private function deleteCurso() {
        $id = intval($_GET['eliminar_curso'] ?? 0);
        
        if ($id <= 0) {
            $_SESSION['error'] = "ID de curso inválido.";
            return;
        }

        if ($this->cursoModel->delete($id)) {
            $this->deleteCourseImage($id);
            logAction($this->pdo, $_SESSION['usuario'], "Eliminó curso ID: $id");
            
            header("Location: admin11.php?gestion=cursos&success=deleted");
            exit;
        } else {
            $_SESSION['error'] = "Error al eliminar curso.";
        }
    }

    /**
     * Manejar subida de imagen
     */
    private function handleImageUpload($curso_id) {
        if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $validation = validateUpload($_FILES['imagen']);
        
        if (!$validation['valid']) {
            $_SESSION['error'] = $validation['error'];
            return false;
        }

        $destino = __DIR__ . "/../img_cursos/curso_{$curso_id}." . $validation['ext'];
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            return true;
        }
        
        return false;
    }

    /**
     * Eliminar imagen de curso
     */
    private function deleteCourseImage($curso_id) {
        foreach (['jpg','jpeg','png','gif','webp'] as $ext) {
            $file = __DIR__ . "/../img_cursos/curso_{$curso_id}.{$ext}";
            if (file_exists($file)) {
                unlink($file);
            }
        }
    }

    /**
     * Obtener lista de profesores
     */
    private function getProfesores() {
        try {
            $stmt = $this->pdo->query("SELECT id, nombre FROM profesores ORDER BY nombre");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al obtener profesores: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener lista de espacios
     */
    private function getEspacios() {
        try {
            $stmt = $this->pdo->query("SELECT id, nombre FROM espacios ORDER BY nombre");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al obtener espacios: " . $e->getMessage());
            return [];
        }
    }
}
?>
