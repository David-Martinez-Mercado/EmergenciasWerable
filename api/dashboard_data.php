<?php
require_once '../config/config.php';
require_once '../models/AlertModelC5.php';

header('Content-Type: application/json');

if (!isset($_SESSION['c5_user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

try {
    $alertModel = new AlertModelC5();
    
    $pendingAlerts = $alertModel->getPendingAlerts();
    $availableUnits = $alertModel->getAvailableUnits();
    
    echo json_encode([
        'pendingAlerts' => count($pendingAlerts),
        'availableUnits' => count($availableUnits),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>