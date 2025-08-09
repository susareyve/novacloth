<?php
// Verificar solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 403 Forbidden');
    exit('Acceso no permitido');
}

session_start();
require '../Config/novacloth_db.php';
// Verificar si usuario está autenticado
if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
    header('Location: ../login.php?redirect=participacion');
    exit;
}

// Sanitizar datos
$producto_id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
$comentario = filter_input(INPUT_POST, 'comentario', FILTER_SANITIZE_STRING);
$puntuacion = filter_input(INPUT_POST, 'puntuacion', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 5]
]);

// Validaciones
$errores = [];

if (!$producto_id) {
    $errores[] = "Producto no válido";
}

if (empty($comentario) || strlen($comentario) < 10) {
    $errores[] = "El comentario debe tener al menos 10 caracteres";
}

if (!$puntuacion) {
    $errores[] = "Puntuación no válida";
}

// Verificar límite de comentarios
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM comentarios 
        WHERE usuario_id = ? AND fecha >= DATE_SUB(NOW(), INTERVAL 1 DAY)");
    $stmt->execute([$_SESSION['usuario_id']]);
    $comentarios_dia = $stmt->fetchColumn();
    
    if ($comentarios_dia >= 5) {
        $errores[] = "Has alcanzado el límite de comentarios diarios";
    }
} catch (PDOException $e) {
    error_log("Error en participaciones.php: " . $e->getMessage());
    $errores[] = "Error en el sistema";
}

// Si hay errores
if (!empty($errores)) {
    $_SESSION['comentario_errores'] = $errores;
    $_SESSION['comentario_datos'] = [
        'comentario' => $comentario,
        'puntuacion' => $puntuacion
    ];
    header("Location: ../producto.php?id=$producto_id&error=1#comentarios");
    exit;
}

// Insertar comentario
try {
    $stmt = $pdo->prepare("INSERT INTO comentarios 
        (usuario_id, producto_id, comentario, puntuacion, fecha, estado) 
        VALUES (?, ?, ?, ?, NOW(), 'pendiente')");
    
    $stmt->execute([
        $_SESSION['usuario_id'],
        $producto_id,
        $comentario,
        $puntuacion
    ]);
    
    // Actualizar puntuación promedio del producto
    $stmt = $pdo->prepare("UPDATE productos 
        SET puntuacion_promedio = (
            SELECT AVG(puntuacion) FROM comentarios 
            WHERE producto_id = ? AND estado = 'aprobado'
        ) 
        WHERE id = ?");
    $stmt->execute([$producto_id, $producto_id]);
    
    // Notificación al administrador
    $admin_email = "admin@tudominio.com";
    $subject = "Nuevo comentario pendiente";
    $message = "Hay un nuevo comentario pendiente de revisión:\n\n"
        . "Producto ID: $producto_id\n"
        . "Usuario ID: {$_SESSION['usuario_id']}\n"
        . "Puntuación: $puntuacion estrellas\n"
        . "Comentario:\n$comentario";
    
    mail($admin_email, $subject, $message);
    
    // Redirigir con éxito
    $_SESSION['comentario_exito'] = "Tu comentario ha sido enviado para revisión";
    header("Location: ../producto.php?id=$producto_id&exito=1#comentarios");
    exit;

} catch (PDOException $e) {
    error_log("Error en participaciones.php: " . $e->getMessage());
    $_SESSION['comentario_errores'] = ['Error al guardar el comentario'];
    header("Location: ../producto.php?id=$producto_id&error=1#comentarios");
    exit;
}
?>