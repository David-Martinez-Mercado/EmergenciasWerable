<?php
require_once 'config/config.php';

if (!isset($_SESSION['c5_user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'models/AlertModelC5.php';
require_once 'models/UserModelC5.php';

$alertModel = new AlertModelC5();
$userModel = new UserModelC5();

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_alert'])) {
    try {
        $alertId = $_POST['alert_id'];
        $status = $_POST['status'];
        $unidades = $_POST['unidades_asignadas'] ?? '';
        $notas = $_POST['notas_actualizacion'] ?? '';
        
        // Obtener alerta para tener id_alerta_privada
        $currentAlert = $alertModel->getAlertById($alertId);
        $idAlertaPrivada = $currentAlert ? $currentAlert['id_alerta_privada'] : null;
        
        $result = $alertModel->updateAlertStatus($alertId, $status, $unidades, $notas, $idAlertaPrivada);
        
        if ($result) {
            $_SESSION['success_message'] = "Alerta actualizada correctamente en ambos sistemas";
        } else {
            $_SESSION['error_message'] = "Error al actualizar la alerta";
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
    }
}

// Obtener datos
$pendingAlerts = $alertModel->getPendingAlerts();
$availableUnits = $alertModel->getAvailableUnits();
$user = $userModel->getUserById($_SESSION['c5_user_id']);

// Ver alerta específica
$currentAlert = null;
if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($_GET['id'])) {
    $currentAlert = $alertModel->getAlertById($_GET['id']);
}

$pageTitle = "Alertas Activas - Centro C5";
?>

<?php include 'views/header.php'; ?>
<?php include 'views/navigation.php'; ?>

<main class="dashboard-main">
    <div class="page-header">
        <h2><i class="fas fa-bell"></i> Alertas Activas</h2>
        <p>Gestión y seguimiento de emergencias en tiempo real</p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert success">
            <i class="fas fa-check-circle"></i>
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <!-- Información de debug -->
    <div style="background: #e3f2fd; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 14px;">
        <strong>Información:</strong> 
        Si el "ID Alerta Privada" aparece como NULL, la alerta no se actualizará en el sistema médico.
    </div>

    <?php if ($currentAlert): ?>
        <!-- Detalles de Alerta Específica -->
        <div class="alert-details" style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem;">
            <h3><i class="fas fa-info-circle"></i> Detalles de la Alerta #<?php echo $currentAlert['id']; ?></h3>
            <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                <div style="flex: 1;">
                    <strong>Tipo:</strong> <?php echo htmlspecialchars($currentAlert['tipo_emergencia']); ?>
                </div>
                <div style="flex: 1;">
                    <strong>Estado:</strong> 
                    <span style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; background: #fff3cd; color: #856404;">
                        <?php echo $currentAlert['estado']; ?>
                    </span>
                </div>
                <div style="flex: 1;">
                    <strong>ID Alerta Privada:</strong> 
                    <span style="font-weight: bold; color: <?php echo $currentAlert['id_alerta_privada'] ? '#28a745' : '#dc3545'; ?>">
                        <?php echo $currentAlert['id_alerta_privada'] ?? 'NULL'; ?>
                    </span>
                </div>
            </div>
            <div style="display: flex; gap: 1rem;">
                <div style="flex: 1;">
                    <strong>Paciente:</strong> <?php echo htmlspecialchars($currentAlert['nombre_paciente'] ?? 'N/A'); ?>
                </div>
                <div style="flex: 1;">
                    <strong>Ubicación:</strong> <?php echo htmlspecialchars($currentAlert['direccion_residencia'] ?? 'No disponible'); ?>
                </div>
                <div style="flex: 1;">
                    <strong>Tiempo transcurrido:</strong> <?php echo $currentAlert['minutos_transcurridos']; ?> minutos
                </div>
            </div>
        </div>

        <!-- Formulario de Actualización -->
        <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3><i class="fas fa-edit"></i> Actualizar Alerta</h3>
            <form method="POST">
                <input type="hidden" name="alert_id" value="<?php echo $currentAlert['id']; ?>">
                
                <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                    <div style="flex: 1;">
                        <label for="status" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Nuevo Estado:</label>
                        <select id="status" name="status" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                            <option value="PENDIENTE" <?php echo $currentAlert['estado'] == 'PENDIENTE' ? 'selected' : ''; ?>>PENDIENTE</option>
                            <option value="EN PROCESO" <?php echo $currentAlert['estado'] == 'EN PROCESO' ? 'selected' : ''; ?>>EN PROCESO</option>
                            <option value="EN LUGAR" <?php echo $currentAlert['estado'] == 'EN LUGAR' ? 'selected' : ''; ?>>EN LUGAR</option>
                            <option value="RESUELTA" <?php echo $currentAlert['estado'] == 'RESUELTA' ? 'selected' : ''; ?>>RESUELTA</option>
                            <option value="CANCELADA" <?php echo $currentAlert['estado'] == 'CANCELADA' ? 'selected' : ''; ?>>CANCELADA</option>
                        </select>
                    </div>
                    
                    <div style="flex: 1;">
                        <label for="unidades_asignadas" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Unidades Asignadas:</label>
                        <input type="text" id="unidades_asignadas" name="unidades_asignadas" 
                               value="<?php echo htmlspecialchars($currentAlert['unidades_asignadas'] ?? ''); ?>"
                               placeholder="Ej: AMB-001, PAT-001"
                               style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="notas_actualizacion" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Notas de Actualización:</label>
                    <textarea id="notas_actualizacion" name="notas_actualizacion" rows="3" 
                              placeholder="Agregar notas sobre el estado de la emergencia..."
                              style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;"><?php echo htmlspecialchars($currentAlert['notas_actualizacion'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" name="update_alert" class="btn-primary">
                    <i class="fas fa-save"></i> Actualizar Alerta en Ambos Sistemas
                </button>
                <a href="alertas.php" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver a la lista
                </a>
            </form>
        </div>
    <?php else: ?>
        <!-- Lista de Alertas Activas -->
        <div class="alerts-section">
            <h3><i class="fas fa-list"></i> Lista de Alertas (<?php echo count($pendingAlerts); ?>)</h3>
            
            <?php if (empty($pendingAlerts)): ?>
                <div class="alert-item info">
                    <p>No hay alertas pendientes en este momento.</p>
                </div>
            <?php else: ?>
                <div class="alerts-container">
                    <?php foreach ($pendingAlerts as $alert): ?>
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
                            <p><strong>ID Privada:</strong> 
                                <span style="font-weight: bold; color: <?php echo $alert['id_alerta_privada'] ? '#28a745' : '#dc3545'; ?>">
                                    <?php echo $alert['id_alerta_privada'] ?? 'NULL'; ?>
                                </span>
                            </p>
                            <div class="alert-actions">
                                <a href="alertas.php?action=view&id=<?php echo $alert['id']; ?>" class="btn-primary btn-sm">
                                    <i class="fas fa-edit"></i> Gestionar
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php include 'views/footer.php'; ?>