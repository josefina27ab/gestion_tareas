<?php
class Conexion {
    private static $instancia = null;
    private $pdo;

    private function __construct() {
        $host = 'localhost';
        $db   = 'gestion_tareas_db'; 
        $user = 'root';
        $pass = '';
        
        try {
            
            $this->pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    public static function get() {
        if (self::$instancia === null) {
            self::$instancia = new Conexion();
        }
        return self::$instancia->pdo;
    }
}