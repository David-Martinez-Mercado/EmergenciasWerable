<?php
require_once __DIR__ . '/../models/AlertModelC5.php';
require_once __DIR__ . '/../models/UserModelC5.php';

class AlertController {
    private $alertModel;
    private $userModel;
    
    public function __construct() {
        $this->alertModel = new AlertModelC5();
        $this->userModel = new UserModelC5();
    }
    
    public function handleAlertUpdate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_alert'])) {
            try {
                $alertId = $_POST['alert_id'];
                $status = $_POST['status'];
                $unidades = $_POST['unidades_asignadas'] ?? '';
                $notas = $_POST['notas_actualizacion'] ?? '';
                
                // Obtener la alerta actual para tener el id_alerta_privada
                $currentAlert = $this->alertModel->getAlertById($alertId);
                
                if (!$currentAlert) {
                    throw new Exception("Alerta no encontrada");
                }
                
                $idAlertaPrivada = $currentAlert['id_alerta_privada'];
                
                // Actualizar ambas bases de datos
                $result = $this->alertModel->updateAlertStatus($alertId, $status, $unidades, $notas, $idAlertaPrivada);
                
                if ($result) {
                    $_SESSION['success_message'] = "Alerta actualizada correctamente en ambos sistemas";
                } else {
                    $_SESSION['error_message'] = "Error al actualizar la alerta";
                }
                
                // NO redirigir aquí - dejar que la página continúe
                return true;
                
            } catch (Exception $e) {
                $_SESSION['error_message'] = $e->getMessage();
                return false;
            }
        }
        return false;
    }
    
    public function handleUnitUpdate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_unit_status'])) {
            try {
                $unitId = $_POST['unit_id'];
                $status = $_POST['status'];
                
                $this->alertModel->updateUnitStatus($unitId, $status);
                $_SESSION['success_message'] = "Estado de unidad actualizado correctamente";
                
                // Redirigir solo para unidades
                redirect('unidades.php');
                
            } catch (Exception $e) {
                $_SESSION['error_message'] = $e->getMessage();
                redirect('unidades.php');
            }
        }
    }
}
?>