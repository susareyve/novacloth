<?php
require_once 'novacloth_db.php';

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
