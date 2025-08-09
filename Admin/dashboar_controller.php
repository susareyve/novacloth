<?php
class DashboardController {
    public function index() {
        // Iniciar sesión si no ha sido iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar si el admin ha iniciado sesión
        if (!isset($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        // Obtener estadísticas
        $sql = "SELECT 
                    (SELECT COUNT(*) FROM pedidos) AS total_pedidos,
                    (SELECT COUNT(*) FROM pedidos WHERE estado = 'pendiente') AS pedidos_pendientes,
                    (SELECT COUNT(*) FROM usuarios) AS total_usuarios,
                    (SELECT SUM(total) FROM pedidos WHERE fecha >= CURDATE() - INTERVAL 7 DAY) AS ventas_semana";

        $result = ejecutarConsulta($sql);
        $estadisticas = $result ? $result->fetch() : [];

        // Últimos pedidos
        $sqlPedidos = "SELECT p.*, u.nombre AS cliente 
                        FROM pedidos p
                        JOIN usuarios u ON p.usuario_id = u.id
                        ORDER BY p.fecha DESC
                        LIMIT 5";

        $resultPedidos = ejecutarConsulta($sqlPedidos);
        $pedidos = $resultPedidos ? $resultPedidos->fetchAll() : [];

        // Productos con bajo stock
        $sqlStock = "SELECT * FROM productos WHERE stock < 10 ORDER BY stock ASC LIMIT 5";
        $resultStock = ejecutarConsulta($sqlStock);
        $bajoStock = $resultStock ? $resultStock->fetchAll() : [];

        // Datos para pasar a la vista
        $data = [
            'pageTitle' => 'Panel de Administración',
            'estadisticas' => $estadisticas,
            'pedidos' => $pedidos,
            'bajoStock' => $bajoStock
        ];

        // Cargar vista (verifica que ADMIN_PATH esté definido correctamente)
        require_once ADMIN_PATH . '/views/dashboard/index.php';
    }
}
