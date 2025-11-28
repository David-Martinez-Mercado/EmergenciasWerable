<?php
require_once __DIR__ . '/../config/connection.php';

abstract class BaseModelC5 {
    protected $db_public;
    
    public function __construct() {
        $database = new DatabaseC5();
        $this->db_public = $database->getConnection();
    }
    
    protected function executeQuery($sql, $params = []) {
        try {
            $stmt = $this->db_public->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch(PDOException $e) {
            error_log("Error en consulta C5: " . $e->getMessage());
            throw new Exception("Error en la operación de base de datos: " . $e->getMessage());
        }
    }
    
    protected function getSingleResult($sql, $params = []) {
        $stmt = $this->executeQuery($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    protected function getAllResults($sql, $params = []) {
        $stmt = $this->executeQuery($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    protected function validateId($id) {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            throw new InvalidArgumentException("ID no válido");
        }
        return $id;
    }
}
?>