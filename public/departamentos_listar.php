<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/../app/db.php';

$db = getDBConnection();
$stmt = $db->query("SELECT * FROM departamentos ORDER BY id DESC");
$departamentos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Departamentos - SGAD</title>
</head>
<body>
    <h1>Listado de Departamentos</h1>

    <nav>
        <a href="dashboard.php">Volver al panel</a> |
        <a href="departamentos_nuevo.php">Nuevo departamento</a> |
        <a href="logout.php">Cerrar sesión</a>
    </nav>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Dirección</th>
            <th>Precio mensual</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($departamentos as $d): ?>
            <tr>
                <td><?php echo $d['id']; ?></td>
                <td><?php echo htmlspecialchars($d['codigo']); ?></td>
                <td><?php echo htmlspecialchars($d['direccion']); ?></td>
                <td><?php echo $d['precio_mensual']; ?></td>
                <td><?php echo $d['estado']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
