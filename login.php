<?php
include 'database.php';
session_start();

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = trim($_POST['correo']);
    $contraseña = $_POST['contraseña'];
    
    if (empty($correo) || empty($contraseña)) {
        $error = "Todos los campos son obligatorios";
    } else {
        // Buscar usuario por correo
        $stmt = $pdo->prepare("SELECT id, nombre, contraseña FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($usuario) {
            if (password_verify($contraseña, $usuario['contraseña'])) {
                // Iniciar sesión
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['login_time'] = time();
                
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Contraseña incorrecta";
            }
        } else {
            $correo_no_registrado = true;
            $error = "El correo <strong>" . htmlspecialchars($correo) . "</strong> no está registrado.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/forms.css">
</head>
<body>
    <div class="container-sm">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <h2>Iniciar Sesión</h2>
                    <p>Ingresa a tu cuenta</p>
                </div>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-error">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($correo_no_registrado) && $correo_no_registrado): ?>
                    <div class="suggestion-box">
                        <h4>💡 ¿No tienes una cuenta?</h4>
                        <p style="margin: 0; color: #666;">
                            <a href="register.php?correo=<?php echo urlencode($_POST['correo']); ?>">
                                ¡Regístrate ahora con este correo!
                            </a>
                        </p>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="correo" class="form-label">Correo electrónico:</label>
                        <input type="email" id="correo" name="correo" class="form-control"
                               value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>" 
                               required autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="contraseña" class="form-label">Contraseña:</label>
                        <input type="password" id="contraseña" name="contraseña" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>
                </form>
                
                <div class="text-center mt-4">
                    <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>