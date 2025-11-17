<?php
include 'database.php';
session_start();

// Pre-cargar correo si viene del login
$correo_precargado = '';
if (isset($_GET['correo'])) {
    $correo_precargado = urldecode($_GET['correo']);
}

// Función para validar fortaleza de contraseña
function validarContraseña($contraseña) {
    $errores = [];
    
    if (strlen($contraseña) < 6) {
        $errores[] = "Mínimo 6 caracteres";
    }
    
    if (!preg_match('/[A-Z]/', $contraseña)) {
        $errores[] = "Al menos una letra mayúscula";
    }
    
    if (!preg_match('/[0-9]/', $contraseña)) {
        $errores[] = "Al menos un número";
    }
    
    return $errores;
}

// Función para validar dominio de correo
function validarDominioCorreo($correo) {
    $tlds_validos = [
        'com', 'org', 'net', 'edu', 'gov', 'mil', 'info', 'biz', 'name', 'pro',
        'ec', 'es', 'mx', 'ar', 'co', 'cl', 'pe', 've', 'uy', 'py',
        'us', 'ca', 'uk', 'de', 'fr', 'it', 'br', 'pt', 'au', 'nz'
    ];
    
    $partes = explode('@', $correo);
    if (count($partes) !== 2) return false;
    
    $dominio = $partes[1];
    $partes_dominio = explode('.', $dominio);
    
    if (count($partes_dominio) < 2) return false;
    
    $tld = end($partes_dominio);
    return in_array(strtolower($tld), $tlds_validos);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $contraseña = $_POST['contraseña'];
    $confirmar_contraseña = $_POST['confirmar_contraseña'];
    
    // Validaciones básicas
    if (empty($nombre) || empty($correo) || empty($contraseña)) {
        $error = "Todos los campos son obligatorios";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "El formato del correo electrónico no es válido";
    } elseif (!validarDominioCorreo($correo)) {
        $error = "El dominio de tu correo no es válido. Usa un proveedor de correo reconocido.";
    } elseif ($contraseña !== $confirmar_contraseña) {
        $error = "Las contraseñas no coinciden";
    } else {
        $errores_contraseña = validarContraseña($contraseña);
        
        if (!empty($errores_contraseña)) {
            $error = "La contraseña debe cumplir con: " . implode(", ", $errores_contraseña);
        } else {
            // Verificar si el correo ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
            $stmt->execute([$correo]);
            
            if ($stmt->rowCount() > 0) {
                $error = "El correo ya está registrado";
            } else {
                // Hash de la contraseña
                $hash_contraseña = password_hash($contraseña, PASSWORD_DEFAULT);
                
                // Insertar usuario
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, contraseña) VALUES (?, ?, ?)");
                if ($stmt->execute([$nombre, $correo, $hash_contraseña])) {
                    $_SESSION['success'] = "Registro exitoso. Ahora puedes iniciar sesión.";
                    header("Location: login.php");
                    exit();
                } else {
                    $error = "Error al registrar el usuario";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/forms.css">
</head>
<body>
    <div class="container-sm">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <h2>Crear Cuenta</h2>
                    <p>Completa tus datos para registrarte</p>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <div class="password-requirements">
                    <h4>Requisitos de la contraseña:</h4>
                    <ul class="requirements-list">
                        <li class="requirement-item">✓ Mínimo 6 caracteres</li>
                        <li class="requirement-item">✓ Al menos una letra mayúscula</li>
                        <li class="requirement-item">✓ Al menos un número</li>
                    </ul>
                </div>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nombre" class="form-label">Nombre completo:</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" 
                               value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>" 
                               required autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="correo" class="form-label">Correo electrónico:</label>
                        <input type="email" id="correo" name="correo" class="form-control"
                               value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : htmlspecialchars($correo_precargado); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contraseña" class="form-label">Contraseña:</label>
                        <input type="password" id="contraseña" name="contraseña" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmar_contraseña" class="form-label">Confirmar Contraseña:</label>
                        <input type="password" id="confirmar_contraseña" name="confirmar_contraseña" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Crear Cuenta</button>
                </form>
                
                <div class="text-center mt-4">
                    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>