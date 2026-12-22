<?php
header('Content-Type: application/json; charset=utf-8');

$servidor = 'localhost';
$baseDatos = 'empresa';
$usuario = 'root';
$contrasena = '';

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $consulta = $conexion->query(
        'SELECT id, nombre FROM departamentos ORDER BY id'
    );

    $departamentos = $consulta->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($departamentos, JSON_UNESCAPED_UNICODE);
} catch (PDOException $error) {
    http_response_code(500);
    echo json_encode([
        'error' => 'No se ha podido acceder a la base de datos.'
    ]);
}
