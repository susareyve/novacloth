<?php
require_once __DIR__ . '/../config/constantes.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$termino = $_GET['q'] ?? '';
$limite = $_GET['limit'] ?? 10;

if (empty($termino)) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, nombre, precio, imagen 
        FROM productos 
        WHERE nombre LIKE ? 
        ORDER BY nombre 
        LIMIT ?";

$params = ["%$termino%", $limite];
$resultados = ejecutarConsulta($sql, $params)->fetchAll();

echo json_encode($resultados);