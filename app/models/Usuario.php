<?php
require_once __DIR__ . '/../../config.php';

class Usuario
{
    public function findByEmail($email)
    {
        $stmt = Conexion::get()->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll()
    {
        $sql  = "SELECT id, nombre_usuario, email, rol FROM usuarios ORDER BY rol ASC, nombre_usuario ASC";
        $stmt = Conexion::get()->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSoloEmpleados()
    {
        $stmt = Conexion::get()->prepare("SELECT id, nombre_usuario, email FROM usuarios WHERE rol = 'empleado' ORDER BY nombre_usuario");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($nombre, $email, $password, $rol = 'empleado')
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = Conexion::get()->prepare(
            "INSERT INTO usuarios (nombre_usuario, email, password, rol) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$nombre, $email, $hash, $rol]);
    }

    public function eliminar($id)
    {
        $stmt = Conexion::get()->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function emailExiste($email)
    {
        $stmt = Conexion::get()->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }

    public function contarPorRol()
    {
        $stmt = Conexion::get()->query(
            "SELECT rol, COUNT(*) as total FROM usuarios GROUP BY rol"
        );
        $resultado = ['admin' => 0, 'empleado' => 0];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $resultado[$row['rol']] = (int)$row['total'];
        }
        return $resultado;
    }
}
?>
