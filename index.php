<?php
// index.php — Panel de Administrador (Gestión de Tareas)
session_start();
require_once 'app/auth.php';
verificarAdmin(); // Solo admins

require_once 'app/controllers/TareaController.php';
require_once 'app/models/Usuario.php';

// Manejar acciones de reportes y AJAX
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'pdf' || $_GET['action'] == 'csv') {
        require_once 'app/controllers/ReporteController.php';
        $reporteController = new ReporteController();
        if ($_GET['action'] == 'pdf') {
            $reporteController->generarPDF();
        } else {
            $reporteController->generarCSV();
        }
        exit;
    }
}

$controller = new TareaController();
$sistema    = $controller->listar();

// Obtener lista de empleados para asignación
$modeloUsuario = new Usuario();
$empleados     = $modeloUsuario->getSoloEmpleados();

// Stats de tareas
$modeloTarea = new \Tarea();
$stats       = $modeloTarea->contarEstados();

include 'app/views/tareas_view.php';
?>