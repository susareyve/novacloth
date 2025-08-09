<?php
class HomeController {
    public function index() {
        // Obtener productos destacados
        $productos = ejecutarConsulta(
            "SELECT * FROM productos WHERE destacado = 1 ORDER BY fecha_creacion DESC LIMIT 8"
        )->fetchAll();

        // Obtener categorías principales
        $categorias = ejecutarConsulta(
            "SELECT * FROM categorias WHERE padre_id IS NULL ORDER BY nombre LIMIT 6"
        )->fetchAll();

        // Configurar datos para la vista
        $data = [
            'pageTitle' => 'Inicio - ' . SITE_NAME,
            'productos' => $productos,
            'categorias' => $categorias
        ];

        // Cargar vista
        require_once APP_PATH . '../app/view/index.php';
    }
}

