<?php
require_once 'config/config.php';

if (isset($_SESSION['c5_user_id'])) {
    redirect('dashboard.php');
}

require_once 'models/UserModelC5.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    if (!empty($username) && !empty($password)) {
        $userModel = new UserModelC5();
        $user = $userModel->getUserByUsername($username);
        
        if ($user && $userModel->verifyPassword($password, $user['password'])) {
            $_SESSION['c5_user_id'] = $user['id'];
            $_SESSION['c5_user_name'] = $user['nombre'];
            $_SESSION['c5_user_role'] = $user['rol'];
            $_SESSION['c5_user_turno'] = $user['turno'];
            
            $userModel->updateLastLogin($user['id']);
            redirect('dashboard.php');
        } else {
            $error = "Credenciales incorrectas.";
        }
    } else {
        $error = "Por favor, completa todos los campos.";
    }
}

$pageTitle = "Login - " . APP_NAME;
?>
<?php include 'views/header.php'; ?>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <i class="fas fa-bell fa-3x"></i>
            <h1><?php echo APP_NAME; ?></h1>
            <p>Sistema de Emergencias</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="login-form">
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Usuario</label>
                <input type="text" id="username" name="username" required 
                       placeholder="Tu usuario" value="operador1">
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
                <input type="password" id="password" name="password" required 
                       placeholder="Tu contraseña" value="password">
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Acceder al C5
            </button>
        </form>
        
        <div class="login-footer">
            <p><strong>Usuario de prueba:</strong> operador1 / password</p>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>