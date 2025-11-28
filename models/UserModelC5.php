<?php
require_once 'BaseModelC5.php';

class UserModelC5 extends BaseModelC5 {
    
    public function getUserByUsername($username) {
        $username = sanitize($username);
        $sql = "SELECT id, username, password, nombre, rol, turno, estado 
                FROM Usuarios_C5 
                WHERE username = ? AND estado = 'activo'";
        
        return $this->getSingleResult($sql, [$username]);
    }
    
    public function getUserById($id) {
        $id = $this->validateId($id);
        $sql = "SELECT id, username, nombre, rol, turno, fecha_creacion 
                FROM Usuarios_C5 
                WHERE id = ? AND estado = 'activo'";
        
        return $this->getSingleResult($sql, [$id]);
    }
    
    public function verifyPassword($inputPassword, $hashedPassword) {
        return password_verify($inputPassword, $hashedPassword);
    }
    
    public function updateLastLogin($userId) {
        $userId = $this->validateId($userId);
        $sql = "UPDATE Usuarios_C5 SET ultimo_login = NOW() WHERE id = ?";
        $this->executeQuery($sql, [$userId]);
    }
}
?>