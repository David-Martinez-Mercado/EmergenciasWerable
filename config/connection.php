<?php
require_once 'config.php';

class DatabaseC5 {
    private $host_public = DB_C5_HOST;
    private $db_public = DB_C5_NAME;
    private $user_public = DB_C5_USER;
    private $pass_public = DB_C5_PASS;
    
    public $conn_public;
    
    public function __construct() {
        try {
            $this->conn_public = new PDO(
                "mysql:host=" . $this->host_public . ";dbname=" . $this->db_public . ";charset=utf8mb4",
                $this->user_public,
                $this->pass_public,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
            
        } catch(PDOException $e) {
            error_log("Error de conexión C5: " . $e->getMessage());
            throw new Exception("Error al conectar con la base de datos del C5: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->conn_public;
    }
}
?>