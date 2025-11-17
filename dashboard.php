<?php
include 'database.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Obtener información del usuario actual
$stmt = $pdo->prepare("SELECT nombre, correo, fecha_registro FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener conteo de usuarios
$stmt_count = $pdo->prepare("SELECT COUNT(*) as total FROM usuarios");
$stmt_count->execute();
$total_usuarios = $stmt_count->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/forms.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="user-header">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($usuario['nombre'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h1>Hola, <?php echo htmlspecialchars($usuario['nombre']); ?>! 👋</h1>
                    <p><?php echo htmlspecialchars($usuario['correo']); ?></p>
                </div>
            </div>
            <div class="header-actions">
                <a href="usuarios.php" class="btn btn-success">👥 Ver Usuarios</a>
                <a href="logout.php" class="btn btn-danger">🚪 Cerrar Sesión</a>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_usuarios; ?></div>
                <div class="stat-label">Usuarios Registrados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo date('d/m/Y'); ?></div>
                <div class="stat-label">Fecha Actual</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Sistema Activo</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>📊 Tu Información Personal</h3>
            </div>
            <div class="form-grid">
                <div>
                    <strong>👤 Nombre:</strong><br>
                    <span><?php echo htmlspecialchars($usuario['nombre']); ?></span>
                </div>
                <div>
                    <strong>📧 Correo:</strong><br>
                    <span><?php echo htmlspecialchars($usuario['correo']); ?></span>
                </div>
                <div>
                    <strong>📅 Miembro desde:</strong><br>
                    <span><?php echo htmlspecialchars($usuario['fecha_registro']); ?></span>
                </div>
                <div>
                    <strong>⏰ Sesión iniciada:</strong><br>
                    <span><?php echo date('d/m/Y H:i', $_SESSION['login_time']); ?></span>
                </div>
            </div>
        </div>

        <div class="card text-center">
            <h3>🎯 Área Protegida</h3>
            <p class="mb-0">
                Esta área está protegida y solo es accesible para usuarios autenticados. 
                Desde aquí puedes gestionar tu cuenta y explorar las funcionalidades disponibles del sistema.
            </p>
        </div>
    </div>
</body>
</html>