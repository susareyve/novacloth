<?php
session_start();
require '../Config/novacloth_db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

// Consulta de estadísticas
$sql = "SELECT 
        (SELECT COUNT(*) FROM pedidos) AS total_pedidos,
        (SELECT COUNT(*) FROM pedidos WHERE estado = 'pendiente') AS pedidos_pendientes,
        (SELECT COUNT(*) FROM usuarios) AS total_usuarios,
        (SELECT SUM(total) FROM pedidos WHERE fecha >= CURDATE() - INTERVAL 7 DAY) AS ventas_semana,
        (SELECT COUNT(*) FROM productos WHERE stock < 10) AS productos_bajo_stock";

$estadisticas = ejecutarConsulta($sql)->fetch();

// Ventas últimos 7 días
$sqlVentas = "SELECT DATE(fecha) AS dia, SUM(total) AS ventas 
              FROM pedidos 
              WHERE fecha >= CURDATE() - INTERVAL 7 DAY
              GROUP BY dia
              ORDER BY dia";

$ventasDias = ejecutarConsulta($sqlVentas)->fetchAll();

// Preparar datos
$labels = [];
$data = [];
$fechaActual = new DateTime();
$fechaActual->setTime(0, 0, 0);

for ($i = 6; $i >= 0; $i--) {
    $fecha = clone $fechaActual;
    $fecha->modify("-$i days");
    $fechaStr = $fecha->format('Y-m-d');
    
    $venta = 0;
    foreach ($ventasDias as $v) {
        if ($v['dia'] === $fechaStr) {
            $venta = (float)$v['ventas'];
            break;
        }
    }

    $labels[] = $fecha->format('d M');
    $data[] = $venta;
}

// Respuesta final
echo json_encode([
    'estadisticas' => $estadisticas,
    'ventas_ultimos_7_dias' => [
        'labels' => $labels,
        'data' => $data
    ]
]);
