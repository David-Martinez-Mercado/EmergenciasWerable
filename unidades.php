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

// Manejar actualización de estado de unidad
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_unit_status'])) {
    $unitId = $_POST['unit_id'];
    $newStatus = $_POST['status'];
    
    try {
        $alertModel->updateUnitStatus($unitId, $newStatus);
        $_SESSION['success_message'] = "Estado de unidad actualizado correctamente";
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error al actualizar: " . $e->getMessage();
    }
    
    header("Location: unidades.php");
    exit();
}

$allUnits = $alertModel->getAllUnits();
$user = $userModel->getUserById($_SESSION['c5_user_id']);

$pageTitle = "Unidades - Centro C5";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../proyecto/assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .unit-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 4px solid;
            margin-bottom: 1.5rem;
        }
        .unit-ambulancia { border-left-color: #e74c3c; }
        .unit-patrulla { border-left-color: #3498db; }
        .unit-bomberos { border-left-color: #f39c12; }
        .unit-rescate { border-left-color: #27ae60; }
        
        .unit-status {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }
        .status-disponible { background: #d4edda; color: #155724; }
        .status-asignada { background: #fff3cd; color: #856404; }
        .status-en_camino { background: #cce7ff; color: #004085; }
        .status-en_lugar { background: #d1ecf1; color: #0c5460; }
        .status-regreso { background: #e2e3e5; color: #383d41; }
        
        .alert-update-form {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .form-group select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header c5-header">
            <div class="header-content">
                <h1><i class="fas fa-ambulance"></i> Centro de Control C5</h1>
                <div class="user-menu">
                    <span>Bienvenido, <?php echo htmlspecialchars($user['nombre']); ?> (<?php echo htmlspecialchars($user['rol']); ?>)</span>
                    <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
                </div>
            </div>
        </header>

        <nav class="dashboard-nav">
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="alertas.php"><i class="fas fa-bell"></i> Alertas Activas</a></li>
                <li><a href="estadisticas.php"><i class="fas fa-chart-bar"></i> Estadísticas</a></li>
                <li class="active"><a href="unidades.php"><i class="fas fa-ambulance"></i> Unidades</a></li>
                <li><a href="historial.php"><i class="fas fa-history"></i> Historial</a></li>
            </ul>
        </nav>

        <main class="dashboard-main">
            <div class="page-header">
                <h2><i class="fas fa-ambulance"></i> Gestión de Unidades</h2>
                <p>Control y monitoreo de unidades de emergencia</p>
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

            <div class="devices-grid">
                <?php if (empty($allUnits)): ?>
                    <div class="alert-item info">
                        <p>No hay unidades registradas en el sistema.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($allUnits as $unit): ?>
                        <div class="unit-card unit-<?php echo $unit['tipo_unidad']; ?>">
                            <div class="device-header">
                                <h3><?php echo htmlspecialchars($unit['numero_unidad']); ?></h3>
                                <span class="unit-status status-<?php echo $unit['estado']; ?>">
                                    <?php echo str_replace('_', ' ', strtoupper($unit['estado'])); ?>
                                </span>
                            </div>
                            
                            <div class="device-info">
                                <p>
                                    <strong>Tipo:</strong> 
                                    <i class="fas fa-<?php 
                                        switch($unit['tipo_unidad']) {
                                            case 'ambulancia': echo 'ambulance'; break;
                                            case 'patrulla': echo 'car'; break;
                                            case 'bomberos': echo 'fire-extinguisher'; break;
                                            case 'rescate': echo 'life-ring'; break;
                                            default: echo 'car';
                                        }
                                    ?>"></i>
                                    <?php echo ucfirst($unit['tipo_unidad']); ?>
                                </p>
                                <p><strong>Operador:</strong> <?php echo htmlspecialchars($unit['operador_asignado']); ?></p>
                                <p><strong>Ubicación:</strong> 
                                    <?php echo $unit['ubicacion_lat'] ? htmlspecialchars($unit['ubicacion_lat'] . ', ' . $unit['ubicacion_lon']) : 'No reportada'; ?>
                                </p>
                                <p><strong>Última actualización:</strong> 
                                    <?php echo $unit['ultima_actualizacion'] ? date('H:i', strtotime($unit['ultima_actualizacion'])) : 'N/A'; ?>
                                </p>
                            </div>

                            <!-- Formulario de actualización -->
                            <form method="POST" class="alert-update-form">
                                <input type="hidden" name="unit_id" value="<?php echo $unit['id']; ?>">
                                
                                <div class="form-group">
                                    <label for="status_<?php echo $unit['id']; ?>">Actualizar Estado:</label>
                                    <select id="status_<?php echo $unit['id']; ?>" name="status" required>
                                        <option value="disponible" <?php echo $unit['estado'] == 'disponible' ? 'selected' : ''; ?>>DISPONIBLE</option>
                                        <option value="asignada" <?php echo $unit['estado'] == 'asignada' ? 'selected' : ''; ?>>ASIGNADA</option>
                                        <option value="en_camino" <?php echo $unit['estado'] == 'en_camino' ? 'selected' : ''; ?>>EN CAMINO</option>
                                        <option value="en_lugar" <?php echo $unit['estado'] == 'en_lugar' ? 'selected' : ''; ?>>EN LUGAR</option>
                                        <option value="regreso" <?php echo $unit['estado'] == 'regreso' ? 'selected' : ''; ?>>REGRESO</option>
                                    </select>
                                </div>
                                
                                <button type="submit" name="update_unit_status" class="btn-primary">
                                    <i class="fas fa-sync-alt"></i> Actualizar Estado
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        // Actualizar automáticamente cada 30 segundos
        setInterval(() => {
            window.location.reload();
        }, 30000);
    </script>
</body>
</html>