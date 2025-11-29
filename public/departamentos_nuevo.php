<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Departamento - SGAD</title>
</head>
<body>
    <h1>Registrar nuevo departamento</h1>

    <nav>
        <a href="departamentos_listar.php">Volver al listado</a>
    </nav>

    <form action="departamentos_guardar.php" method="post">
        <label>Código:</label><br>
        <input type="text" name="codigo" required><br><br>

        <label>Dirección:</label><br>
        <input type="text" name="direccion" required><br><br>

        <label>Precio mensual:</label><br>
        <input type="number" step="0.01" name="precio_mensual" required><br><br>

        <label>Estado:</label><br>
        <select name="estado">
            <option value="libre">Libre</option>
            <option value="ocupado">Ocupado</option>
        </select><br><br>

        <button type="submit">Guardar</button>
    </form>
</body>
</html>
