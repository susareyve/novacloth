<?php
session_start();
require 'config/db.php'; // Archivo con la conexión a la DB cambiar

// Verificar si el usuario es administrador
if (!isset($_SESSION['usuarioweb']) || $_SESSION['usuarioweb'] !== true) {
    header('Location: login.php');
    exit();
}

// Procesar formulario de nuevo producto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria_id = $_POST['categoria_id'];
    $stock = $_POST['stock'];
    $destacado = isset($_POST['destacado']) ? 1 : 0;
    
    // Manejar la subida de la imagen
    $imagen = 'imagenes/' . basename($_FILES['imagen']['name']);
    move_uploaded_file($_FILES['imagen']['tmp_name'], $imagen);
    
    // Insertar en la base de datos
    $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen, categoria_id, stock, destacado) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $precio, $imagen, $categoria_id, $stock, $destacado]);
    
    $mensaje = "Producto agregado exitosamente!";
}

// Obtener categorías para el select
$categorias = $conn->query("SELECT * FROM categorias")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Panel Admin - NovaCloth</title>
    <style>
        
        /* Estilos básicos para el panel de admin */
        .container { max-width: 800px; margin: 20px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, textarea, select { width: 100%; padding: 8px; }
        button { padding: 10px 20px; background: #333; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Administrar Productos</h1>
        
        <?php if (isset($mensaje)): ?>
            <p style="color: green;"><?= $mensaje ?></p>
        <?php endif; ?>
        
        <h2>Agregar Nuevo Producto</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            
            <div class="form-group">
                <label>Descripción:</label>
                <textarea name="descripcion" rows="3" required></textarea>
            </div>
            
            <div class="form-group">
                <label>Precio:</label>
                <input type="number" step="0.01" name="precio" required>
            </div>
            
            <div class="form-group">
                <label>Categoría:</label>
                <select name="categoria_id" required>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= $cat['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Imagen:</label>
                <input type="file" name="imagen" accept="image/*" required>
            </div>
            
            <div class="form-group">
                <label>Stock:</label>
                <input type="number" name="stock" required>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="destacado"> Producto Destacado
                </label>
            </div>
            
            <button type="submit">Agregar Producto</button>
        </form>
        
        <h2>Productos Existentes</h2>
        <table border="1" style="width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Categoría</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $productos = $conn->query("
                    SELECT p.*, c.nombre as categoria 
                    FROM productos p
                    JOIN categorias c ON p.categoria_id = c.id
                ")->fetchAll();
                
                foreach ($productos as $prod): ?>
                <tr>
                    <td><?= $prod['id'] ?></td>
                    <td><?= $prod['nombre'] ?></td>
                    <td>$<?= number_format($prod['precio'], 2) ?></td>
                    <td><?= $prod['categoria'] ?></td>
                    <td><?= $prod['stock'] ?></td>
                    <td>
                        <a href="editar_producto.php?id=<?= $prod['id'] ?>">Editar</a> | 
                        <a href="eliminar_producto.php?id=<?= $prod['id'] ?>" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>