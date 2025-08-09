<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class CheckoutController {
    public function mostrarCheckout() {
        if (!isset($_SESSION['usuario_id'])) {
            $_SESSION['login_redirect'] = '/checkout';
            header('Location: /login');
            exit;
        }

        if (empty($_SESSION['carrito'])) {
            header('Location: /carrito');
            exit;
        }

        
require_once '../config/novacloth_db.php';

try {
    $sql = "SELECT * FROM usuarios"; // usa una tabla que sí exista
    $stmt = ejecutarConsulta($sql);
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($usuarios as $usuario) {
        echo "Nombre: " . htmlspecialchars($usuario['nombre']) . "<br>";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
 // Asegúrate de incluir tu conexión y ejecutarConsulta

        $sql = "SELECT * FROM usuarios WHERE id = ?";
        $usuario = ejecutarConsulta($sql, [$_SESSION['usuario_id']])->fetch();

        $ids = array_keys($_SESSION['carrito']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT id, nombre, precio, stock FROM productos WHERE id IN ($placeholders)";
        $productos = ejecutarConsulta($sql, $ids)->fetchAll();

        $subtotal = 0;
        $envio = STANDARD_SHIPPING_COST;
        $iva = 0;

        foreach ($productos as &$producto) {
            $id = $producto['id'];
            $producto['cantidad'] = $_SESSION['carrito'][$id];
            $producto['subtotal'] = $producto['precio'] * $producto['cantidad'];
            $subtotal += $producto['subtotal'];
        }

        $iva = $subtotal * TAX_RATE;
        if ($subtotal >= FREE_SHIPPING_MIN) {
            $envio = 0;
        }

        $total = $subtotal + $envio + $iva;

        $data = [
            'pageTitle' => 'Finalizar Compra - ' . SITE_NAME,
            'usuario' => $usuario,
            'productos' => $productos,
            'subtotal' => $subtotal,
            'envio' => $envio,
            'iva' => $iva,
            'total' => $total
        ];

        require_once APP_PATH . '/views/checkout/index.php';
    }

    public function procesarPago() {
        // Lógica de pago aquí
    }
}
