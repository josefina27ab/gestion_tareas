<?php
session_start();
require_once 'app/auth.php';
verificarAdmin();

require_once 'app/controllers/UsuarioController.php';
require_once 'app/models/Tarea.php';

if (isset($_GET['action'])) {
    $usuarioCtrl = new UsuarioController();
    if ($_GET['action'] === 'crear_usuario') {
        $usuarioCtrl->crear();
    } elseif ($_GET['action'] === 'eliminar_usuario') {
        $usuarioCtrl->eliminar();
    }
}

$usuarioCtrl = new UsuarioController();
$usuarios    = $usuarioCtrl->listar();

$modeloTarea = new Tarea();
$stats_tareas = $modeloTarea->contarEstados();

include 'app/views/admin_view.php';
?>
