<?php
if (!isset($pageTitle)) {
    $pageTitle = APP_NAME;
}
if (!isset($user)) {
    $user = ['nombre' => 'Invitado', 'rol' => 'visitante'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="../proyecto/assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .c5-header { background: linear-gradient(135deg, #c0392b, #e74c3c); }
        .stat-card { background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        .unit-status { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .unit-available { background: #d4edda; color: #155724; }
        .unit-busy { background: #fff3cd; color: #856404; }
        .alert-actions { margin-top: 1rem; }
        .btn-sm { padding: 0.5rem 1rem; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header c5-header">
            <div class="header-content">
                <h1><i class="fas fa-bell"></i> <?php echo APP_NAME; ?></h1>
                <div class="user-menu">
                    <span>Bienvenido, <?php echo htmlspecialchars($user['nombre']); ?> (<?php echo htmlspecialchars($user['rol']); ?>)</span>
                    <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
                </div>
            </div>
        </header>