<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Usuario();
    }

    public function listar()
    {
        return $this->modelo->getAll();
    }

    public function crear()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre   = trim($_POST['nombre']   ?? '');
            $email    = trim($_POST['email']    ?? '');
            $password = $_POST['password']      ?? '';
            $rol      = $_POST['rol']           ?? 'empleado';

            ob_clean();
            header('Content-Type: application/json');

            if (empty($nombre) || empty($email) || empty($password)) {
                echo json_encode(['status' => 'error', 'message' => 'Todos los campos son requeridos.']);
                exit;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['status' => 'error', 'message' => 'El correo no es válido.']);
                exit;
            }

            if ($this->modelo->emailExiste($email)) {
                echo json_encode(['status' => 'error', 'message' => 'Ese correo ya está registrado.']);
                exit;
            }

            $resultado = $this->modelo->crear($nombre, $email, $password, $rol);
            echo json_encode([
                'status'  => $resultado ? 'success' : 'error',
                'message' => $resultado ? 'Usuario creado correctamente.' : 'Error al crear el usuario.',
            ]);
            exit;
        }
    }

    public function eliminar()
    {
        $id = intval($_GET['id'] ?? 0);

        ob_clean();
        header('Content-Type: application/json');

        if ($id === 0) {
            echo json_encode(['status' => 'error', 'message' => 'ID inválido.']);
            exit;
        }

        if (isset($_SESSION['usuario_id']) && $id === intval($_SESSION['usuario_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'No puedes eliminarte a ti mismo.']);
            exit;
        }

        $resultado = $this->modelo->eliminar($id);
        echo json_encode(['status' => $resultado ? 'success' : 'error']);
        exit;
    }
}
?>
