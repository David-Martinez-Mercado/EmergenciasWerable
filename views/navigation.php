<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="dashboard-nav">
    <ul>
        <li class="<?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        </li>
        <li class="<?php echo $currentPage == 'alertas.php' ? 'active' : ''; ?>">
            <a href="alertas.php"><i class="fas fa-bell"></i> Alertas Activas</a>
        </li>
        <li class="<?php echo $currentPage == 'estadisticas.php' ? 'active' : ''; ?>">
            <a href="estadisticas.php"><i class="fas fa-chart-bar"></i> Estadísticas</a>
        </li>
        <li class="<?php echo $currentPage == 'unidades.php' ? 'active' : ''; ?>">
            <a href="unidades.php"><i class="fas fa-ambulance"></i> Unidades</a>
        </li>
        <li class="<?php echo $currentPage == 'historial.php' ? 'active' : ''; ?>">
            <a href="historial.php"><i class="fas fa-history"></i> Historial</a>
        </li>
    </ul>
</nav>