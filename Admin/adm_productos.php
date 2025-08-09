<?php
session_start();
require '../Config/novacloth_db.php';

// Verificar admin
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();

// Procesar nuevo producto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars($_POST['nombre']);
    $descripcion = htmlspecialchars($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $categoria_id = intval($_POST['categoria_id']);
    $stock = intval($_POST['stock']);
    $destacado = isset($_POST['destacado']) ? 1 : 0;
    
    // Manejar imagen
    $imagenNombre = 'producto_' . time() . '_' . basename($_FILES['imagen']['name']);
    $imagenPath = '../assets/imagenes/productos/' . $imagenNombre;
    
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $imagenPath)) {
        $stmt = $db->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen, categoria_id, stock, destacado) 
                             VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $descripcion, $precio, $imagenPath, $categoria_id, $stock, $destacado]);
        $mensaje = "Producto agregado exitosamente!";
    } else {
        $error = "Error al subir la imagen";
    }
}

// Obtener categorías
$categorias = $db->query("SELECT * FROM categorias")->fetchAll();

// Obtener productos
$productos = $db->query("
    SELECT p.*, c.nombre as categoria 
    FROM productos p
    JOIN categorias c ON p.categoria_id = c.id
    ORDER BY p.created_at DESC
")->fetchAll();
?>
<!-- HTML para mostrar formulario y lista de productos -->