<?php
session_start();
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        header("Location: ../login.php?error=1");
        exit();
    }

    $db   = Conexion::get();
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    $login_exitoso = false;
    $actualizar_hash = false;

    if ($usuario) {
        if (password_verify($password, $usuario['password'])) {
            $login_exitoso = true;
        } elseif ($password === $usuario['password']) {
            $login_exitoso = true;
            $actualizar_hash = true;
        }
    }

    if ($login_exitoso) {
        if ($actualizar_hash) {
            $nuevo_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt_update = $db->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt_update->execute([$nuevo_hash, $usuario['id']]);
        }

        session_regenerate_id(true);

        $_SESSION['usuario_id']     = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre_usuario'] ?? $usuario['nombre'] ?? 'Usuario';
        $_SESSION['rol']            = $usuario['rol'] ?? 'empleado';
        
        if ($_SESSION['rol'] === 'admin') {
            header("Location: ../index.php");
        } else {
            header("Location: ../empleado.php");
        }
        exit();
    } else {
        header("Location: ../login.php?error=1");
        exit();
    }
}

header("Location: ../login.php");
exit();
?>
