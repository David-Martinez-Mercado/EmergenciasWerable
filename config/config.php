<?php
// Configuración del Sistema C5
define('DB_C5_HOST', 'localhost');
define('DB_C5_NAME', 'vital_monitor_public');
define('DB_C5_USER', 'root');
define('DB_C5_PASS', '');

// Configuración de seguridad
define('SESSION_TIMEOUT', 86400); // 24 horas

// Configuración de la aplicación
define('APP_NAME', 'Centro de Control C5');
define('APP_VERSION', '1.0');

// FORZAR MOSTRAR ERRORES
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Iniciar sesión solo si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_set_cookie_params(SESSION_TIMEOUT);
    session_start();
}

// Función de redirección
function redirect($url) {
    header("Location: $url");
    exit();
}

// Función de sanitización
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>