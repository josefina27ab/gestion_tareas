<?php
require_once __DIR__ . '/../../config.php';

class Tarea
{
    public function save($titulo, $descripcion, $usuario_id, $fecha)
    {
        $sql  = "INSERT INTO tareas (titulo, descripcion, usuario_id, fecha_vencimiento) VALUES (?, ?, ?, ?)";
        $stmt = Conexion::get()->prepare($sql);
        return $stmt->execute([$titulo, $descripcion, $usuario_id, $fecha]);
    }

    public function delete($id)
    {
        $sql  = "DELETE FROM tareas WHERE id = ?";
        $stmt = Conexion::get()->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function update($id, $titulo, $descripcion, $fecha)
    {
        $sql  = "UPDATE tareas SET titulo = ?, descripcion = ?, fecha_vencimiento = ? WHERE id = ?";
        $stmt = Conexion::get()->prepare($sql);
        return $stmt->execute([$titulo, $descripcion, $fecha, $id]);
    }
    
    public function getAll()
    {
        $sql  = "SELECT t.*, u.nombre_usuario AS empleado_nombre 
                 FROM tareas t 
                 LEFT JOIN usuarios u ON t.usuario_id = u.id 
                 ORDER BY t.fecha_vencimiento ASC";
        $stmt = Conexion::get()->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllByUser($usuario_id)
    {
        $sql  = "SELECT t.*, u.nombre_usuario AS empleado_nombre 
                 FROM tareas t 
                 LEFT JOIN usuarios u ON t.usuario_id = u.id 
                 WHERE t.usuario_id = ? 
                 ORDER BY t.fecha_vencimiento ASC";
        $stmt = Conexion::get()->prepare($sql);
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarEstados($usuario_id = null)
    {
        if ($usuario_id) {
            $stmt = Conexion::get()->prepare(
                "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN fecha_vencimiento < CURDATE() THEN 1 ELSE 0 END) as vencidas,
                    SUM(CASE WHEN fecha_vencimiento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY) THEN 1 ELSE 0 END) as proximas,
                    SUM(CASE WHEN fecha_vencimiento > DATE_ADD(CURDATE(), INTERVAL 3 DAY) THEN 1 ELSE 0 END) as pendientes
                 FROM tareas WHERE usuario_id = ?"
            );
            $stmt->execute([$usuario_id]);
        } else {
            $stmt = Conexion::get()->query(
                "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN fecha_vencimiento < CURDATE() THEN 1 ELSE 0 END) as vencidas,
                    SUM(CASE WHEN fecha_vencimiento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY) THEN 1 ELSE 0 END) as proximas,
                    SUM(CASE WHEN fecha_vencimiento > DATE_ADD(CURDATE(), INTERVAL 3 DAY) THEN 1 ELSE 0 END) as pendientes
                 FROM tareas"
            );
        }
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function determinarEstado($fecha_vencimiento, $esta_completada = false)
    {
        if ($esta_completada) return "Completada";
        $hoy          = new DateTime();
        $vencimiento  = new DateTime($fecha_vencimiento);
        $dias_restantes = $hoy->diff($vencimiento)->format("%r%a");
        if ($dias_restantes < 0)  return "Vencida";
        if ($dias_restantes <= 2) return "Próximo a vencer";
        return "Pendiente";
    }
}
?>