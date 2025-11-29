<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/../app/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $_POST['codigo'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $precio = $_POST['precio_mensual'] ?? 0;
    $estado = $_POST['estado'] ?? 'libre';

    if ($codigo && $direccion && $precio) {
        $db = getDBConnection();
        $stmt = $db->prepare("INSERT INTO departamentos (codigo, direccion, precio_mensual, estado)
                              VALUES (:c, :d, :p, :e)");
        $stmt->execute([
            ':c' => $codigo,
            ':d' => $direccion,
            ':p' => $precio,
            ':e' => $estado
        ]);
    }
}

header('Location: departamentos_listar.php');
exit;
