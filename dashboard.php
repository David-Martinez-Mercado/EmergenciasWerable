<?php
require_once 'config/config.php';

if (!isset($_SESSION['c5_user_id'])) {
    redirect('index.php');
}

require_once 'models/AlertModelC5.php';
require_once 'models/UserModelC5.php';

$alertModel = new AlertModelC5();
$userModel = new UserModelC5();

$pendingAlerts = $alertModel->getPendingAlerts();
$statistics = $alertModel->getStatistics();
$availableUnits = $alertModel->getAvailableUnits();
$user = $userModel->getUserById($_SESSION['c5_user_id']);

$pageTitle = "Dashboard - " . APP_NAME;
?>
<?php include 'views/header.php'; ?>
<?php include 'views/navigation.php'; ?>

<main class="dashboard-main">
    <div class="page-header">
        <h2><i class="fas fa-tachometer-alt"></i> Panel de Control</h2>
        <p>Monitoreo en tiempo real de emergencias</p>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="metrics-grid">
        <div class="stat-card">
            <h3><i class="fas fa-bell" style="color: #e74c3c;"></i> Alertas Pendientes</h3>
            <div class="metric-value" id="pendingAlertsCount"><?php echo count($pendingAlerts); ?></div>
            <div class="metric-unit">Emergencias</div>
        </div>
        
        <div class="stat-card">
            <h3><i class="fas fa-ambulance" style="color: #f39c12;"></i> Unidades Disponibles</h3>
            <div class="metric-value" id="availableUnitsCount"><?php echo count($availableUnits); ?></div>
            <div class="metric-unit">Unidades</div>
        </div>
        
        <div class="stat-card">
            <h3><i class="fas fa-clock" style="color: #3498db;"></i> Tiempo Promedio</h3>
            <div class="metric-value">
                <?php 
                $avgTime = 0;
                if (!empty($statistics)) {
                    foreach ($statistics as $stat) {
                        $avgTime += $stat['tiempo_promedio'];
                    }
                    $avgTime = count($statistics) > 0 ? $avgTime / count($statistics) : 0;
                }
                echo round($avgTime); 
                ?>
            </div>
            <div class="metric-unit">Minutos</div>
        </div>
        
        <div class="stat-card">
            <h3><i class="fas fa-user-md" style="color: #27ae60;"></i> Operadores Activos</h3>
            <div class="metric-value"><?php echo rand(3, 8); ?></div>
            <div class="metric-unit">Operadores</div>
        </div>
    </div>

    <!-- Alertas Recientes -->
    <div class="alerts-section">
        <h3><i class="fas fa-exclamation-triangle"></i> Alertas Recientes</h3>
        <div class="alerts-container">
            <?php if (empty($pendingAlerts)): ?>
                <div class="alert-item info">
                    <p>No hay alertas pendientes en este momento.</p>
                </div>
            <?php else: ?>
                <?php foreach (array_slice($pendingAlerts, 0, 5) as $alert): ?>
                    <div class="alert-item <?php echo $alert['estado'] == 'PENDIENTE' ? 'critical' : 'warning'; ?>">
                        <div class="alert-header">
                            <strong>
                                <i class="fas fa-<?php echo $alert['tipo_emergencia'] == 'Emergencia Médica' ? 'heartbeat' : 'map-marker-alt'; ?>"></i>
                                <?php echo htmlspecialchars($alert['tipo_emergencia']); ?>
                            </strong>
                            <span class="alert-status"><?php echo htmlspecialchars($alert['estado']); ?></span>
                        </div>
                        <p><strong>Paciente:</strong> <?php echo htmlspecialchars($alert['nombre_paciente'] ?? 'N/A'); ?></p>
                        <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($alert['direccion_residencia'] ?? 'Ubicación no disponible'); ?></p>
                        <p><strong>Tiempo:</strong> <?php echo htmlspecialchars($alert['minutos_transcurridos']); ?> minutos</p>
                        <div class="alert-actions">
                            <a href="alertas.php?action=view&id=<?php echo $alert['id']; ?>" class="btn-primary btn-sm">
                                <i class="fas fa-eye"></i> Ver Detalles
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Unidades Disponibles -->
    <div class="alerts-section">
        <h3><i class="fas fa-ambulance"></i> Unidades de Emergencia</h3>
        <div class="devices-grid">
            <?php foreach ($availableUnits as $unit): ?>
                <div class="device-card">
                    <div class="device-header">
                        <h3><?php echo htmlspecialchars($unit['numero_unidad']); ?></h3>
                        <span class="unit-status unit-available">
                            <?php echo htmlspecialchars($unit['estado']); ?>
                        </span>
                    </div>
                    <div class="device-info">
                        <p><strong>Tipo:</strong> <?php echo htmlspecialchars($unit['tipo_unidad']); ?></p>
                        <p><strong>Operador:</strong> <?php echo htmlspecialchars($unit['operador_asignado']); ?></p>
                        <p><strong>Ubicación:</strong> 
                            <?php echo $unit['ubicacion_lat'] ? htmlspecialchars($unit['ubicacion_lat'] . ', ' . $unit['ubicacion_lon']) : 'No reportada'; ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include 'views/footer.php'; ?>