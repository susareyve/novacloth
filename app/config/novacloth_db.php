<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'novacloth_db');
define('DB_USER', 'usuarioweb');
define('DB_PASS', 'delunoalseis');

// Función para obtener la conexión
function getDB() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Error de conexión: " . $e->getMessage());
        die("Error al conectar con la base de datos.");
    }
}

// Función para ejecutar consultas
function ejecutarConsulta($sql, $params = []) {
    $pdo = getDB(); // obtener conexión
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
