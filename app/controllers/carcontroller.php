<?php
class CartController {
    public function verCarrito() {
        session_start();

        if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
            $productos = [];
            $total = 0;
        } else {
            $ids = array_keys($_SESSION['carrito']);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            
            $sql = "SELECT id, nombre, precio, imagen, stock 
                    FROM productos 
                    WHERE id IN ($placeholders)";
            
            $productos = ejecutarConsulta($sql, $ids)->fetchAll();
            
            $total = 0;
            foreach ($productos as &$producto) {
                $producto['cantidad'] = $_SESSION['carrito'][$producto['id']];
                $producto['subtotal'] = $producto['precio'] * $producto['cantidad'];
                $total += $producto['subtotal'];
            }
        }

        $data = [
            'pageTitle' => 'Carrito de Compras - ' . SITE_NAME,
            'productos' => $productos,
            'total' => $total
        ];

        require_once APP_PATH . '/views/carrito/index.php';
    }

    public function agregarProducto($id) {
        session_start();

        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]++;
        } else {
            $_SESSION['carrito'][$id] = 1;
        }

        header('Location: index.php?controller=Cart&action=verCarrito');
        exit;
    }
}
