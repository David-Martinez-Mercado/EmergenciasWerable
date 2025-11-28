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

// Filtrar por días
$days = isset($_GET['days']) ? intval($_GET['days']) : 30;
$alertHistory = $alertModel->getAlertHistory($days);
$user = $userModel->getUserById($_SESSION['c5_user_id']);

$pageTitle = "Historial - Centro C5";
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
        .filters-section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .filter-form {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .form-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            width: 100%;
        }
        .form-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .form-group label {
            font-weight: 500;
        }
        .form-group select {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .result-count {
            font-weight: 500;
            color: #666;
        }
        .no-data {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        .alert-status {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-RESUELTA { background: #d4edda; color: #155724; }
        .status-PENDIENTE { background: #fff3cd; color: #856404; }
        .status-CANCELADA { background: #f8d7da; color: #721c24; }
        .status-EN_PROCESO { background: #cce7ff; color: #004085; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header c5-header">
            <div class="header-content">
                <h1><i class="fas fa-history"></i> Centro de Control C5</h1>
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
                <li><a href="unidades.php"><i class="fas fa-ambulance"></i> Unidades</a></li>
                <li class="active"><a href="historial.php"><i class="fas fa-history"></i> Historial</a></li>
            </ul>
        </nav>

        <main class="dashboard-main">
            <div class="page-header">
                <h2><i class="fas fa-history"></i> Historial Completo</h2>
                <p>Registro histórico de todas las emergencias atendidas</p>
            </div>

            <!-- Filtros -->
            <div class="filters-section">
                <form method="GET" class="filter-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="days">Mostrar últimos:</label>
                            <select id="days" name="days" onchange="this.form.submit()">
                                <option value="7" <?php echo $days == 7 ? 'selected' : ''; ?>>7 días</option>
                                <option value="30" <?php echo $days == 30 ? 'selected' : ''; ?>>30 días</option>
                                <option value="90" <?php echo $days == 90 ? 'selected' : ''; ?>>90 días</option>
                                <option value="365" <?php echo $days == 365 ? 'selected' : ''; ?>>1 año</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <span class="result-count"><?php echo count($alertHistory); ?> registros encontrados</span>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Tabla de Historial -->
            <div class="results-section">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Fecha y Hora</th>
                                <th>Tipo Emergencia</th>
                                <th>Paciente</th>
                                <th>Edad</th>
                                <th>Contacto</th>
                                <th>Dirección</th>
                                <th>Estado</th>
                                <th>Tiempo Respuesta</th>
                                <th>Unidades</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($alertHistory)): ?>
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 2rem;">
                                        No se encontraron registros para el período seleccionado
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($alertHistory as $alert): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($alert['fecha_reporte'])); ?></td>
                                    <td>
                                        <i class="fas fa-<?php echo $alert['tipo_emergencia'] == 'Emergencia Médica' ? 'heartbeat' : 'map-marker-alt'; ?>"></i>
                                        <?php echo htmlspecialchars($alert['tipo_emergencia']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($alert['nombre_paciente'] ?? 'N/A'); ?></td>
                                    <td><?php echo $alert['edad'] ?? 'N/A'; ?></td>
                                    <td><?php echo htmlspecialchars($alert['contacto_emergencia'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($alert['direccion_residencia'] ?? 'No disponible'); ?></td>
                                    <td>
                                        <span class="alert-status status-<?php echo $alert['estado']; ?>">
                                            <?php echo $alert['estado']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($alert['tiempo_respuesta']): ?>
                                            <strong><?php echo $alert['tiempo_respuesta']; ?> min</strong>
                                        <?php else: ?>
                                            --
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($alert['unidades_asignadas'] ?? '--'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($alertHistory)): ?>
                    <div class="no-data">
                        <i class="fas fa-database fa-2x" style="margin-bottom: 1rem;"></i>
                        <p>No se encontraron registros para el período seleccionado</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>