<?php
session_start();
require_once 'app/auth.php';
verificarEmpleado();

if (esAdmin()) {
    header('Location: index.php');
    exit;
}

require_once 'app/controllers/TareaController.php';


if (isset($_GET['action'])) {
    $ctrl = new TareaController();
    if ($_GET['action'] === 'crear')   $ctrl->crear();
    if ($_GET['action'] === 'eliminar') $ctrl->eliminar();
    if ($_GET['action'] === 'editar')  $ctrl->editar();
}

$controller = new TareaController();
$sistema    = $controller->listar(); 
$modeloTarea = new \Tarea();
$stats       = $modeloTarea->contarEstados($_SESSION['usuario_id']);

include 'app/views/empleado_view.php';
?>
