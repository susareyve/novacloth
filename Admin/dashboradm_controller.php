<?php
class DashboardController {
    public function index() {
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
        
        $estadisticas = ejecutarConsulta($sql)->fetch();
        
        // Últimos pedidos
        $sqlPedidos = "SELECT p.*, u.nombre AS cliente 
                      FROM pedidos p
                      JOIN usuarios u ON p.usuario_id = u.id
                      ORDER BY p.fecha DESC
                      LIMIT 5";
        $pedidos = ejecutarConsulta($sqlPedidos)->fetchAll();
        
        // Productos con bajo stock
        $sqlStock = "SELECT * FROM productos WHERE stock < 10 ORDER BY stock ASC LIMIT 5";
        $bajoStock = ejecutarConsulta($sqlStock)->fetchAll();
        
        $data = [
            'pageTitle' => 'Panel de Administración',
            'estadisticas' => $estadisticas,
            'pedidos' => $pedidos,
            'bajoStock' => $bajoStock
        ];
        
        require_once ADMIN_PATH . '/views/dashboard/index.php';
    }
}