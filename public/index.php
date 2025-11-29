<?php
session_start();
require_once __DIR__ . '/../app/config.php';

// Si ya está logeado, redirige al dashboard
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SGAD - Login</title>
</head>
<body>
    <h1>Sistema de Gestión de Alquiler de Departamentos (SGAD)</h1>
    <h2>Iniciar sesión</h2>

    <?php if (isset($_GET['error'])): ?>
        <p style="color:red;">Usuario o contraseña incorrectos</p>
    <?php endif; ?>

    <form action="login.php" method="post">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>
