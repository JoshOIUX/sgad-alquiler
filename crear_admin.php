<?php
require_once __DIR__ . '/app/db.php';

$db = getDBConnection();

$nombre = 'Administrador';
$email = 'admin@sgad.com';
$passwordPlano = 'admin123';
$hash = password_hash($passwordPlano, PASSWORD_BCRYPT);
$rol = 'admin';

$stmt = $db->prepare("INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (:n, :e, :p, :r)");
$stmt->execute([
    ':n' => $nombre,
    ':e' => $email,
    ':p' => $hash,
    ':r' => $rol
]);

echo "Usuario admin creado. Email: $email, Password: $passwordPlano\n";
