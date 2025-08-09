<?php
class ProductController {
    public function index() {
        // Obtener parámetros de filtrado
        $categoria_id = $_GET['categoria'] ?? null;
        $busqueda = $_GET['q'] ?? null;
        $pagina = $_GET['pagina'] ?? 1;
        $porPagina = PRODUCTS_PER_PAGE;

        // Construir consulta
        $sql = "SELECT p.*, c.nombre AS categoria_nombre 
                FROM productos p
                JOIN categorias c ON p.categoria_id = c.id
                WHERE 1=1";

        $params = [];

        if ($categoria_id) {
            $sql .= " AND p.categoria_id = ?";
            $params[] = $categoria_id;
        }

        if ($busqueda) {
            $sql .= " AND (p.nombre LIKE ? OR p.descripcion LIKE ?)";
            $params[] = "%$busqueda%";
            $params[] = "%$busqueda%";
        }

        // Contar total de productos
        $sqlCount = "SELECT COUNT(*) AS total FROM ($sql) AS subquery";
        $total = ejecutarConsulta($sqlCount, $params)->fetchColumn();
        $totalPaginas = ceil($total / $porPagina);

        // Paginación
        $offset = ($pagina - 1) * $porPagina;
        $sql .= " ORDER BY p.fecha_creacion DESC LIMIT $offset, $porPagina";

        $productos = ejecutarConsulta($sql, $params)->fetchAll();

        // Obtener categorías para filtros
        $categorias = ejecutarConsulta(
            "SELECT id, nombre FROM categorias ORDER BY nombre"
        )->fetchAll();

        // Cargar vista
        $data = [
            'pageTitle' => 'Productos - ' . SITE_NAME,
            'productos' => $productos,
            'categorias' => $categorias,
            'paginaActual' => $pagina,
            'totalPaginas' => $totalPaginas,
            'busqueda' => $busqueda,
            'categoriaSeleccionada' => $categoria_id
        ];

        require_once APP_PATH . '/views/productos/index.php';
    }

    public function verProducto($slug) {
        // Obtener producto por slug
        $sql = "SELECT p.*, c.nombre AS categoria_nombre 
                FROM productos p
                JOIN categorias c ON p.categoria_id = c.id
                WHERE p.slug = ?";

        $producto = ejecutarConsulta($sql, [$slug])->fetch();

        if (!$producto) {
            header("HTTP/1.0 404 Not Found");
            require_once APP_PATH . '/views/404.php';
            exit;
        }

        // Obtener productos relacionados
        $sqlRelacionados = "SELECT * FROM productos 
                            WHERE categoria_id = ? AND id != ? 
                            ORDER BY RAND() LIMIT 4";
        $relacionados = ejecutarConsulta($sqlRelacionados, [
            $producto['categoria_id'], 
            $producto['id']
        ])->fetchAll();

        // Obtener comentarios aprobados
        $sqlComentarios = "SELECT c.*, u.nombre AS usuario_nombre 
                           FROM comentarios c
                           JOIN usuarios u ON c.usuario_id = u.id
                           WHERE c.producto_id = ? AND c.estado = 'aprobado'
                           ORDER BY c.fecha DESC";
        $comentarios = ejecutarConsulta($sqlComentarios, [$producto['id']])->fetchAll();

        // Calcular puntuación promedio
        $puntuacionPromedio = 0;
        if ($comentarios) {
            $suma = array_sum(array_column($comentarios, 'puntuacion'));
            $puntuacionPromedio = round($suma / count($comentarios), 1);
        }

        // Cargar vista
        $data = [
            'pageTitle' => $producto['nombre'] . ' - ' . SITE_NAME,
            'producto' => $producto,
            'relacionados' => $relacionados,
            'comentarios' => $comentarios,
            'puntuacionPromedio' => $puntuacionPromedio
        ];

        require_once APP_PATH . '/views/productos/ver.php';
    }
}
