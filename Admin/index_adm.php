<?php
session_start();
require '../Config/novacloth_db.php';

// Redirigir si no es admin
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - NovaCloth</title>
    <link rel="stylesheet" href="../Acciones/css/admin.css">
</head>
<body>
    <header>
        <h1>Panel de Administración</h1>
        <nav>
            <ul>
                <li><a href="productos.php">Productos</a></li>
                <li><a href="solicitudes.php">Solicitudes Empleo</a></li>
                <li><a href="participaciones.php">Participaciones</a></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="dashboard">
            <div class="card">
                <h2>Productos</h2>
                <?php
                $productos = $db->query("SELECT COUNT(*) as total FROM productos")->fetch();
                echo "<p>Total: {$productos['total']}</p>";
                ?>
                <a href="productos.php">Administrar</a>
            </div>
            
            <div class="card">
                <h2>Solicitudes Empleo</h2>
                <?php
                $solicitudes = $db->query("SELECT COUNT(*) as total FROM solicitudes_empleo WHERE estado = 'pendiente'")->fetch();
                echo "<p>Pendientes: {$solicitudes['total']}</p>";
                ?>
                <a href="solicitudes.php">Administrar</a>
            </div>
            
            <div class="card">
                <h2>Participaciones</h2>
                <?php
                $resenas = $db->query("SELECT COUNT(*) as total FROM reseñas WHERE estado = 'pendiente'")->fetch();
                echo "<p>Reseñas pendientes: {$resenas['total']}</p>";
                ?>
                <a href="participaciones.php">Administrar</a>
            </div>
        </section>
    </main>
</body>
</html>