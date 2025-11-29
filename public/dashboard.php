<?php
session_start();
require_once __DIR__ . '/../app/config.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel SGAD</title>
</head>
<body>
    <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></h1>

    <nav>
        <a href="departamentos_listar.php">Gestionar departamentos</a> |
        <a href="logout.php">Cerrar sesión</a>
    </nav>
</body>
</html>
