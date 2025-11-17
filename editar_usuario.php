<?php
include 'database.php';
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Verificar que el ID en la URL pertenece al usuario actual
$usuario_id = $_GET['id'] ?? 0;
if ($usuario_id != $_SESSION['usuario_id']) {
    header("Location: usuarios.php");
    exit();
}

// Obtener información actual del usuario
$stmt = $pdo->prepare("SELECT nombre, correo, contraseña FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    header("Location: usuarios.php");
    exit();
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

// Variables para controlar el estado
$mostrar_campos_password = false;
$cambiar_password_checked = isset($_POST['cambiar_password']);

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $cambiar_password = isset($_POST['cambiar_password']) && $_POST['cambiar_password'] == '1';
    
    // Validaciones básicas
    if (empty($nombre) || empty($correo)) {
        $error = "Nombre y correo son obligatorios";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "El formato del correo electrónico no es válido";
    } else {
        // Verificar si el correo ya existe (excluyendo el usuario actual)
        $stmt_verificar = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
        $stmt_verificar->execute([$correo, $usuario_id]);
        
        if ($stmt_verificar->rowCount() > 0) {
            $error = "El correo ya está registrado por otro usuario";
        } else {
            // Procesar cambio de contraseña si se solicitó
            $error_password = null;
            if ($cambiar_password) {
                $password_actual = $_POST['password_actual'] ?? '';
                $nueva_password = $_POST['nueva_password'] ?? '';
                $confirmar_password = $_POST['confirmar_password'] ?? '';
                
                // Validar contraseña actual
                if (!password_verify($password_actual, $usuario['contraseña'])) {
                    $error_password = "La contraseña actual es incorrecta";
                } elseif (empty($nueva_password) || empty($confirmar_password)) {
                    $error_password = "Todos los campos de contraseña son obligatorios";
                } elseif ($nueva_password !== $confirmar_password) {
                    $error_password = "Las nuevas contraseñas no coinciden";
                } else {
                    // Validar fortaleza de la nueva contraseña
                    $errores_password = validarContraseña($nueva_password);
                    if (!empty($errores_password)) {
                        $error_password = "La nueva contraseña debe cumplir con: " . implode(", ", $errores_password);
                    }
                }
                
                if ($error_password) {
                    $error = $error_password;
                    $mostrar_campos_password = true;
                }
            }
            
            // Si no hay errores, proceder con la actualización
            if (!isset($error)) {
                if ($cambiar_password && !isset($error_password)) {
                    // Actualizar usuario con nueva contraseña
                    $nueva_password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
                    $stmt_actualizar = $pdo->prepare("UPDATE usuarios SET nombre = ?, correo = ?, contraseña = ? WHERE id = ?");
                    $resultado = $stmt_actualizar->execute([$nombre, $correo, $nueva_password_hash, $usuario_id]);
                    $mensaje_exito = "Perfil y contraseña actualizados correctamente";
                } else {
                    // Actualizar solo nombre y correo
                    $stmt_actualizar = $pdo->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");
                    $resultado = $stmt_actualizar->execute([$nombre, $correo, $usuario_id]);
                    $mensaje_exito = "Perfil actualizado correctamente";
                }
                
                if ($resultado) {
                    $_SESSION['success'] = $mensaje_exito;
                    $_SESSION['usuario_nombre'] = $nombre;
                    header("Location: usuarios.php");
                    exit();
                } else {
                    $error = "Error al actualizar el perfil";
                }
            } else {
                $mostrar_campos_password = true;
            }
        }
    }
}

// Determinar estado inicial de los campos
$mostrar_password = $mostrar_campos_password || $cambiar_password_checked;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
    <div class="container-md">
        <div class="header">
            <h1>✏️ Editar Mi Perfil</h1>
            <a href="usuarios.php" class="btn btn-secondary">⬅️ Volver a Usuarios</a>
        </div>

        <div class="card">
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" class="form-control"
                           value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : htmlspecialchars($usuario['nombre']); ?>" 
                           required autofocus>
                </div>

                <div class="form-group">
                    <label for="correo" class="form-label">Correo Electrónico:</label>
                    <input type="email" id="correo" name="correo" class="form-control"
                           value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : htmlspecialchars($usuario['correo']); ?>" 
                           required>
                </div>

                <!-- Sección de Cambio de Contraseña -->
                <div class="password-section">
                    <div class="password-toggle">
                        <input type="checkbox" id="cambiar_password" name="cambiar_password" value="1" 
                               <?php echo $mostrar_password ? 'checked' : ''; ?>>
                        <label for="cambiar_password" class="form-check-label">
                            🔒 Cambiar Contraseña
                        </label>
                    </div>

                    <div class="password-fields <?php echo $mostrar_password ? 'show-password-fields' : ''; ?>">
                        <div class="form-group">
                            <label for="password_actual" class="form-label">Contraseña Actual: *</label>
                            <input type="password" id="password_actual" name="password_actual" class="form-control"
                                   placeholder="Ingresa tu contraseña actual"
                                   value="<?php echo isset($_POST['password_actual']) ? htmlspecialchars($_POST['password_actual']) : ''; ?>"
                                   <?php echo $mostrar_password ? 'required' : ''; ?>>
                        </div>

                        <div class="form-group">
                            <label for="nueva_password" class="form-label">Nueva Contraseña: *</label>
                            <input type="password" id="nueva_password" name="nueva_password" class="form-control"
                                   placeholder="Ingresa nueva contraseña"
                                   value="<?php echo isset($_POST['nueva_password']) ? htmlspecialchars($_POST['nueva_password']) : ''; ?>"
                                   <?php echo $mostrar_password ? 'required' : ''; ?>>
                        </div>

                        <div class="form-group">
                            <label for="confirmar_password" class="form-label">Confirmar Nueva Contraseña: *</label>
                            <input type="password" id="confirmar_password" name="confirmar_password" class="form-control"
                                   placeholder="Repite la nueva contraseña"
                                   value="<?php echo isset($_POST['confirmar_password']) ? htmlspecialchars($_POST['confirmar_password']) : ''; ?>"
                                   <?php echo $mostrar_password ? 'required' : ''; ?>>
                        </div>

                        <div class="password-requirements">
                            <h4>Requisitos de la nueva contraseña:</h4>
                            <ul class="requirements-list">
                                <li class="requirement-item">✓ Mínimo 6 caracteres</li>
                                <li class="requirement-item">✓ Al menos una letra mayúscula</li>
                                <li class="requirement-item">✓ Al menos un número</li>
                            </ul>
                            <p style="margin: 10px 0 0 0; font-size: 12px; color: var(--text-light);">
                                * Campos obligatorios cuando se cambia la contraseña
                            </p>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
                    <a href="usuarios.php" class="btn btn-secondary">❌ Cancelar</a>
                </div>
            </form>
        </div>

        <div class="card">
            <h4>💡 Información</h4>
            <p class="mb-0">
                • Solo puedes editar tu propia información<br>
                • Los cambios se reflejarán inmediatamente en el sistema<br>
                • Para cambiar la contraseña, marca la casilla correspondiente<br>
                • La contraseña debe tener mínimo 6 caracteres, una mayúscula y un número
            </p>
        </div>
    </div>

    <!-- JavaScript mínimo para mostrar/ocultar campos -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkbox = document.getElementById('cambiar_password');
            const passwordFields = document.querySelector('.password-fields');
            
            function togglePasswordFields() {
                if (checkbox.checked) {
                    passwordFields.classList.add('show-password-fields');
                    // Hacer campos requeridos
                    document.getElementById('password_actual').required = true;
                    document.getElementById('nueva_password').required = true;
                    document.getElementById('confirmar_password').required = true;
                } else {
                    passwordFields.classList.remove('show-password-fields');
                    // Quitar requerido
                    document.getElementById('password_actual').required = false;
                    document.getElementById('nueva_password').required = false;
                    document.getElementById('confirmar_password').required = false;
                }
            }
            
            // Event listener
            checkbox.addEventListener('change', togglePasswordFields);
            
            // Estado inicial
            togglePasswordFields();
        });
    </script>
</body>
</html>