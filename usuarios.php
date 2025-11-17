<?php
include 'database.php';
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Obtener información del usuario actual
$stmt_usuario = $pdo->prepare("SELECT nombre, correo FROM usuarios WHERE id = ?");
$stmt_usuario->execute([$_SESSION['usuario_id']]);
$usuario_actual = $stmt_usuario->fetch(PDO::FETCH_ASSOC);

// Obtener lista de todos los usuarios
$stmt_usuarios = $pdo->prepare("SELECT id, nombre, correo, fecha_registro FROM usuarios ORDER BY fecha_registro DESC");
$stmt_usuarios->execute();
$usuarios_registrados = $stmt_usuarios->fetchAll(PDO::FETCH_ASSOC);

// Procesar eliminación de usuario
if (isset($_POST['eliminar_usuario']) && isset($_POST['usuario_id'])) {
    $usuario_id = $_POST['usuario_id'];
    
    // Verificar que el usuario solo puede eliminar su propia cuenta
    if ($usuario_id == $_SESSION['usuario_id']) {
        $stmt_eliminar = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        if ($stmt_eliminar->execute([$usuario_id])) {
            // Cerrar sesión después de eliminar la cuenta
            session_destroy();
            header("Location: login.php?cuenta_eliminada=1");
            exit();
        }
    } else {
        $error_eliminar = "No puedes eliminar otros usuarios";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios Registrados</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/forms.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="user-header">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($usuario_actual['nombre'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h1>👥 Usuarios Registrados</h1>
                    <p><?php echo htmlspecialchars($usuario_actual['correo']); ?></p>
                </div>
            </div>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">📊 Dashboard</a>
                <a href="logout.php" class="btn btn-danger">🚪 Cerrar Sesión</a>
            </div>
        </div>

        <div class="table-container">
            <?php if (isset($error_eliminar)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_eliminar); ?>
                </div>
            <?php endif; ?>

            <div class="toolbar">
                <div>
                    <h3 class="mb-0">
                        Lista de Usuarios 
                        <span class="badge"><?php echo count($usuarios_registrados); ?></span>
                    </h3>
                </div>
            </div>

            <?php if (count($usuarios_registrados) > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Correo Electrónico</th>
                                <th>Fecha de Registro</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios_registrados as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td>
                                        <div class="d-flex align-center">
                                            <div class="user-avatar" style="width: 35px; height: 35px; font-size: 14px;">
                                                <?php echo strtoupper(substr($user['nombre'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <div style="font-weight: bold;"><?php echo htmlspecialchars($user['nombre']); ?></div>
                                                <div style="font-size: 12px; color: var(--text-light);">ID: <?php echo $user['id']; ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['correo']); ?></td>
                                    <td>
                                        <?php 
                                            $fecha = new DateTime($user['fecha_registro']);
                                            echo $fecha->format('d/m/Y H:i');
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($user['id'] == $_SESSION['usuario_id']): ?>
                                            <span class="status-you">⭐ Tú</span>
                                        <?php else: ?>
                                            <span class="status-active">✅ Activo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions-cell">
                                        <!-- Botón Editar - Solo activo para el usuario actual -->
                                        <a href="editar_usuario.php?id=<?php echo $user['id']; ?>" 
                                           class="btn btn-warning action-btn <?php echo ($user['id'] != $_SESSION['usuario_id']) ? 'disabled' : ''; ?>"
                                           <?php echo ($user['id'] != $_SESSION['usuario_id']) ? 'onclick="return false;" style="opacity: 0.5; cursor: not-allowed;"' : ''; ?>
                                           title="<?php echo ($user['id'] != $_SESSION['usuario_id']) ? 'Solo puedes editar tu propia cuenta' : 'Editar mi cuenta'; ?>">
                                            ✏️ Editar
                                        </a>
                                        
                                        <!-- Botón Eliminar - Solo activo para el usuario actual -->
                                        <?php if ($user['id'] == $_SESSION['usuario_id']): ?>
                                            <form method="POST" action="" style="display: inline;" onsubmit="return confirm('¿Estás seguro de que quieres eliminar tu cuenta? Esta acción no se puede deshacer.');">
                                                <input type="hidden" name="usuario_id" value="<?php echo $user['id']; ?>">
                                                <input type="hidden" name="eliminar_usuario" value="1">
                                                <button type="submit" class="btn btn-danger action-btn" title="Eliminar mi cuenta">
                                                    🗑️ Eliminar
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-danger action-btn" disabled style="opacity: 0.5; cursor: not-allowed;" title="Solo puedes eliminar tu propia cuenta">
                                                🗑️ Eliminar
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-center p-3" style="background: var(--bg-light); border-radius: 4px;">
                    <p class="mb-1">
                        Mostrando <strong><?php echo count($usuarios_registrados); ?> usuarios</strong> registrados en el sistema
                    </p>
                    <p class="mb-0" style="color: var(--text-light); font-size: 12px;">
                        💡 Solo puedes editar o eliminar tu propia cuenta
                    </p>
                </div>

            <?php else: ?>
                <div class="text-center p-5">
                    <div style="font-size: 48px; margin-bottom: 20px;">👥</div>
                    <h3 class="mb-2">No hay usuarios registrados</h3>
                    <p class="mb-4">¡Sé el primero en unirte a nuestra comunidad!</p>
                    <a href="dashboard.php" class="btn btn-secondary">📊 Volver al Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>