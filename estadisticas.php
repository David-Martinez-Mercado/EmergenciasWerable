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

$statistics = $alertModel->getStatistics();
$alertHistory = $alertModel->getAlertHistory(30);
$user = $userModel->getUserById($_SESSION['c5_user_id']);

$pageTitle = "Estadísticas - Centro C5";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../proyecto/assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stats-details {
            margin-top: 0.5rem;
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
        }
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .chart-container {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header c5-header">
            <div class="header-content">
                <h1><i class="fas fa-chart-bar"></i> Centro de Control C5</h1>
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
                <li class="active"><a href="estadisticas.php"><i class="fas fa-chart-bar"></i> Estadísticas</a></li>
                <li><a href="unidades.php"><i class="fas fa-ambulance"></i> Unidades</a></li>
                <li><a href="historial.php"><i class="fas fa-history"></i> Historial</a></li>
            </ul>
        </nav>

        <main class="dashboard-main">
            <div class="page-header">
                <h2><i class="fas fa-chart-bar"></i> Estadísticas de Respuesta</h2>
                <p>Métricas y tiempos de respuesta de emergencias</p>
            </div>

            <!-- Resumen Estadístico -->
            <div class="metrics-grid">
                <?php if (empty($statistics)): ?>
                    <div class="stat-card">
                        <h3>No hay estadísticas disponibles</h3>
                        <p>Los datos se generarán automáticamente cuando se resuelvan alertas.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($statistics as $stat): ?>
                    <div class="stat-card">
                        <h3><?php echo htmlspecialchars($stat['tipo_emergencia']); ?></h3>
                        <div class="metric-value"><?php echo $stat['tiempo_promedio']; ?></div>
                        <div class="metric-unit">minutos promedio</div>
                        <div class="stats-details">
                            <small>Mín: <?php echo $stat['tiempo_minimo']; ?>min</small>
                            <small>Máx: <?php echo $stat['tiempo_maximo']; ?>min</small>
                            <small>Casos: <?php echo $stat['total_casos']; ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Gráficas -->
            <?php if (!empty($statistics)): ?>
            <div class="charts-section">
                <h3><i class="fas fa-chart-line"></i> Tiempos de Respuesta</h3>
                <div class="charts-grid">
                    <div class="chart-container">
                        <h4>Tiempos por Tipo de Emergencia</h4>
                        <canvas id="responseTimeChart" height="250"></canvas>
                    </div>
                    <div class="chart-container">
                        <h4>Distribución de Casos</h4>
                        <canvas id="casesChart" height="250"></canvas>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tabla de Historial -->
            <div class="results-section">
                <h3><i class="fas fa-history"></i> Historial Reciente (Últimos 30 días)</h3>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Paciente</th>
                                <th>Estado</th>
                                <th>Tiempo Respuesta</th>
                                <th>Unidades</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($alertHistory)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 2rem;">
                                        No hay registros en el historial
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach (array_slice($alertHistory, 0, 10) as $alert): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($alert['fecha_reporte'])); ?></td>
                                    <td>
                                        <i class="fas fa-<?php echo $alert['tipo_emergencia'] == 'Emergencia Médica' ? 'heartbeat' : 'map-marker-alt'; ?>"></i>
                                        <?php echo htmlspecialchars($alert['tipo_emergencia']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($alert['nombre_paciente'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="alert-status"><?php echo $alert['estado']; ?></span>
                                    </td>
                                    <td>
                                        <?php if ($alert['tiempo_respuesta']): ?>
                                            <?php echo $alert['tiempo_respuesta']; ?> min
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
                
                <?php if (count($alertHistory) > 10): ?>
                    <div style="text-align: center; margin-top: 1rem;">
                        <a href="historial.php" class="btn-primary">
                            <i class="fas fa-history"></i> Ver Historial Completo
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <?php if (!empty($statistics)): ?>
    <script>
        // Datos para las gráficas
        const statistics = <?php echo json_encode($statistics); ?>;
        
        // Gráfica de tiempos de respuesta
        const responseTimeCtx = document.getElementById('responseTimeChart').getContext('2d');
        new Chart(responseTimeCtx, {
            type: 'bar',
            data: {
                labels: statistics.map(stat => stat.tipo_emergencia),
                datasets: [{
                    label: 'Tiempo Promedio (min)',
                    data: statistics.map(stat => stat.tiempo_promedio),
                    backgroundColor: ['#e74c3c', '#3498db', '#f39c12'],
                    borderColor: ['#c0392b', '#2980b9', '#e67e22'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Minutos'
                        }
                    }
                }
            }
        });

        // Gráfica de distribución de casos
        const casesCtx = document.getElementById('casesChart').getContext('2d');
        new Chart(casesCtx, {
            type: 'pie',
            data: {
                labels: statistics.map(stat => stat.tipo_emergencia),
                datasets: [{
                    data: statistics.map(stat => stat.total_casos),
                    backgroundColor: ['#e74c3c', '#3498db', '#f39c12', '#27ae60'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>