<?php
require_once 'BaseModelC5.php';

class AlertModelC5 extends BaseModelC5 {
    
    private $validStatuses = ['PENDIENTE', 'EN PROCESO', 'EN LUGAR', 'RESUELTA', 'CANCELADA'];
    private $validUnitStatuses = ['disponible', 'asignada', 'en_camino', 'en_lugar', 'regreso'];
    
    public function getPendingAlerts() {
        $sql = "SELECT a.*, TIMESTAMPDIFF(MINUTE, a.fecha_reporte, NOW()) as minutos_transcurridos
                FROM Alertas_C5 a
                WHERE a.estado IN ('PENDIENTE', 'EN PROCESO')
                ORDER BY a.fecha_reporte DESC";
        
        return $this->getAllResults($sql);
    }
    
    public function getAlertById($id) {
        $id = $this->validateId($id);
        $sql = "SELECT a.*, TIMESTAMPDIFF(MINUTE, a.fecha_reporte, NOW()) as minutos_transcurridos
                FROM Alertas_C5 a
                WHERE a.id = ?";
        
        return $this->getSingleResult($sql, [$id]);
    }
    
    public function updateAlertStatus($id, $status, $unidadesAsignadas = '', $notas = '', $idAlertaPrivada = null) {
        $id = $this->validateId($id);
        
        if (!in_array($status, $this->validStatuses)) {
            throw new InvalidArgumentException("Estado no válido: " . $status);
        }
        
        // 1. Actualizar BD pública
        $sqlPublic = "UPDATE Alertas_C5 
                SET estado = ?, unidades_asignadas = ?, notas_actualizacion = ?,
                    fecha_actualizacion = NOW(),
                    tiempo_respuesta = CASE 
                        WHEN ? = 'RESUELTA' THEN TIMESTAMPDIFF(MINUTE, fecha_reporte, NOW())
                        ELSE tiempo_respuesta 
                    END
                WHERE id = ?";
        
        $stmtPublic = $this->executeQuery($sqlPublic, [
            $status, 
            $this->sanitize($unidadesAsignadas), 
            $this->sanitize($notas), 
            $status, 
            $id
        ]);
        
        $rowsAffectedPublic = $stmtPublic->rowCount();
        
        // 2. Actualizar BD privada si existe idAlertaPrivada
        if ($idAlertaPrivada && $rowsAffectedPublic > 0) {
            $this->updatePrivateDatabase($idAlertaPrivada, $status, $notas);
        }
        
        // 3. Actualizar estadísticas si se resuelve
        if ($status === 'RESUELTA' && $rowsAffectedPublic > 0) {
            $this->updateStatistics($id);
        }
        
        return $rowsAffectedPublic > 0;
    }
    
    private function updatePrivateDatabase($idAlertaPrivada, $status, $notas) {
        try {
            // Conexión directa a BD privada
            $db_private = new PDO(
                "mysql:host=localhost;dbname=vital_monitor_private;charset=utf8mb4",
                "root",
                "",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
            
            // Mapear estado
            $estadoPrivado = $this->mapStatusToPrivate($status);
            
            // Actualizar log_alertas
            $sqlUpdate = "UPDATE log_alertas 
                         SET estado = ?, notas_c5 = ?, fecha_actualizacion = NOW()
                         WHERE id = ?";
            
            $stmtUpdate = $db_private->prepare($sqlUpdate);
            $stmtUpdate->execute([
                $estadoPrivado,
                $this->sanitize($notas),
                $idAlertaPrivada
            ]);
            
            // Insertar en logs_sincronizacion_c5
            $sqlLog = "INSERT INTO logs_sincronizacion_c5 
                      (id_alerta_privada, accion, datos_recibidos, fecha_sincronizacion)
                      VALUES (?, 'ACTUALIZADO_DESDE_C5', ?, NOW())";
            
            $logData = json_encode([
                'estado_nuevo' => $estadoPrivado,
                'notas_c5' => $notas,
                'fecha_actualizacion' => date('Y-m-d H:i:s')
            ], JSON_UNESCAPED_UNICODE);
            
            $stmtLog = $db_private->prepare($sqlLog);
            $stmtLog->execute([$idAlertaPrivada, $logData]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error actualizando BD privada - ID: $idAlertaPrivada - Error: " . $e->getMessage());
            return false;
        }
    }
    
    private function mapStatusToPrivate($statusC5) {
        $map = [
            'PENDIENTE' => 'PENDIENTE',
            'EN PROCESO' => 'EN PROCESO', 
            'EN LUGAR' => 'EN LUGAR',
            'RESUELTA' => 'RESUELTA',
            'CANCELADA' => 'CANCELADA'
        ];
        return $map[$statusC5] ?? 'PENDIENTE';
    }
    
    private function updateStatistics($alertId) {
        try {
            $alert = $this->getAlertById($alertId);
            
            if ($alert && $alert['tiempo_respuesta'] && $alert['tipo_emergencia']) {
                $sql = "INSERT INTO Estadisticas_Tiempos 
                        (tipo_emergencia, tiempo_promedio, tiempo_minimo, tiempo_maximo, total_casos, fecha_actualizacion)
                        SELECT 
                            ? as tipo_emergencia,
                            AVG(tiempo_respuesta) as avg_time,
                            MIN(tiempo_respuesta) as min_time,
                            MAX(tiempo_respuesta) as max_time,
                            COUNT(*) as total_cases,
                            NOW() as fecha_actualizacion
                        FROM Alertas_C5 
                        WHERE tipo_emergencia = ? 
                        AND tiempo_respuesta IS NOT NULL
                        AND estado = 'RESUELTA'
                        ON DUPLICATE KEY UPDATE
                            tiempo_promedio = VALUES(tiempo_promedio),
                            tiempo_minimo = VALUES(tiempo_minimo),
                            tiempo_maximo = VALUES(tiempo_maximo),
                            total_casos = VALUES(total_casos),
                            fecha_actualizacion = VALUES(fecha_actualizacion)";
                
                $this->executeQuery($sql, [$alert['tipo_emergencia'], $alert['tipo_emergencia']]);
            }
        } catch (Exception $e) {
            error_log("Error estadísticas: " . $e->getMessage());
        }
    }
    
    private function sanitize($data) {
        if ($data === null) return '';
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    public function getStatistics() {
        $sql = "SELECT * FROM Estadisticas_Tiempos ORDER BY tipo_emergencia";
        return $this->getAllResults($sql);
    }
    
    public function getAvailableUnits() {
        $sql = "SELECT * FROM Unidades_Emergencia WHERE estado = 'disponible' ORDER BY tipo_unidad";
        return $this->getAllResults($sql);
    }
    
    public function getAllUnits() {
        $sql = "SELECT * FROM Unidades_Emergencia ORDER BY tipo_unidad, numero_unidad";
        return $this->getAllResults($sql);
    }
    
    public function updateUnitStatus($unitId, $status) {
        $unitId = $this->validateId($unitId);
        
        if (!in_array($status, $this->validUnitStatuses)) {
            throw new InvalidArgumentException("Estado de unidad no válido: " . $status);
        }
        
        $sql = "UPDATE Unidades_Emergencia SET estado = ?, ultima_actualizacion = NOW() WHERE id = ?";
        $stmt = $this->executeQuery($sql, [$status, $unitId]);
        return $stmt->rowCount() > 0;
    }
    
    public function getAlertHistory($days = 30) {
        $days = filter_var($days, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 365]]);
        if (!$days) $days = 30;
        
        $sql = "SELECT * FROM Alertas_C5 
                WHERE fecha_reporte >= DATE_SUB(NOW(), INTERVAL ? DAY)
                ORDER BY fecha_reporte DESC";
        
        return $this->getAllResults($sql, [$days]);
    }
    
    public function getAlertCountByStatus() {
        $sql = "SELECT estado, COUNT(*) as total 
                FROM Alertas_C5 
                WHERE fecha_reporte >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                GROUP BY estado";
        return $this->getAllResults($sql);
    }
}
?>