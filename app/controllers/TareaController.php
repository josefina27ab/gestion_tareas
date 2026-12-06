<?php
require_once __DIR__ . '/../models/Tarea.php';

if (isset($_GET['action'])) {
    $controller = new TareaController();
    if ($_GET['action'] == 'crear') {
        $controller->crear();
    } elseif ($_GET['action'] == 'eliminar') {
        $controller->eliminar();
    } elseif ($_GET['action'] == 'editar') {
        $controller->editar();
    }
}

class TareaController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Tarea();
    }

    // Retorna tareas según el rol del usuario en sesión
    public function listar()
    {
        $rol = $_SESSION['rol'] ?? 'empleado';
        if ($rol === 'admin') {
            return $this->modelo->getAll();
        } else {
            $usuario_id = $_SESSION['usuario_id'] ?? 0;
            return $this->modelo->getAllByUser($usuario_id);
        }
    }

    public function crear()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo      = trim($_POST['titulo']            ?? '');
            $descripcion = trim($_POST['descripcion']       ?? '');
            $fecha       = $_POST['fecha_vencimiento']      ?? null;
            $rol         = $_SESSION['rol']                 ?? 'empleado';

            // El admin puede asignar a cualquier empleado; el empleado se asigna a sí mismo
            if ($rol === 'admin' && !empty($_POST['asignar_a'])) {
                $usuario_id = intval($_POST['asignar_a']);
            } else {
                $usuario_id = $_SESSION['usuario_id'] ?? 1;
            }

            $resultado = $this->modelo->save($titulo, $descripcion, $usuario_id, $fecha);

            ob_clean();
            header('Content-Type: application/json');
            echo json_encode([
                'status'  => $resultado ? 'success' : 'error',
                'message' => $resultado ? 'Tarea guardada' : 'Error al guardar',
            ]);
            exit;
        }
    }

    public function eliminar()
    {
        $id  = intval($_GET['id'] ?? 0);
        $rol = $_SESSION['rol'] ?? 'empleado';

        ob_clean();
        header('Content-Type: application/json');

        if (!$id) {
            echo json_encode(['status' => 'error']);
            exit;
        }

        if ($rol !== 'admin') {
            $tareas = $this->modelo->getAllByUser($_SESSION['usuario_id']);
            $ids    = array_column($tareas, 'id');
            if (!in_array($id, $ids)) {
                echo json_encode(['status' => 'error', 'message' => 'Sin permisos']);
                exit;
            }
        }

        $resultado = $this->modelo->delete($id);
        echo json_encode(['status' => $resultado ? 'success' : 'error']);
        exit;
    }

    public function editar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id          = intval($_POST['id']               ?? 0);
            $titulo      = trim($_POST['titulo']             ?? '');
            $descripcion = trim($_POST['descripcion']        ?? '');
            $fecha       = $_POST['fecha_vencimiento']       ?? null;
            $rol         = $_SESSION['rol']                  ?? 'empleado';

            ob_clean();
            header('Content-Type: application/json');

            if (!$id) {
                echo json_encode(['status' => 'error', 'message' => 'ID inválido']);
                exit;
            }

            if ($rol !== 'admin') {
                $tareas = $this->modelo->getAllByUser($_SESSION['usuario_id']);
                $ids    = array_column($tareas, 'id');
                if (!in_array($id, $ids)) {
                    echo json_encode(['status' => 'error', 'message' => 'Sin permisos']);
                    exit;
                }
            }

            $resultado = $this->modelo->update($id, $titulo, $descripcion, $fecha);
            echo json_encode([
                'status'  => $resultado ? 'success' : 'error',
                'message' => $resultado ? 'Tarea actualizada' : 'Error al actualizar',
            ]);
            exit;
        }
    }
}
?>
