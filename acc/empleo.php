<?php
// Verificar si es una solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 403 Forbidden');
    exit('Acceso no permitido');
}

require '../Config/novacloth_db.php';
session_start();


// Sanitizar y validar datos
$nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
$puesto = filter_input(INPUT_POST, 'puesto', FILTER_SANITIZE_STRING);
$mensaje = filter_input(INPUT_POST, 'mensaje', FILTER_SANITIZE_STRING);
$cv = $_FILES['cv'];

// Validaciones
$errores = [];

if (empty($nombre) || strlen($nombre) < 3) {
    $errores[] = "El nombre debe tener al menos 3 caracteres";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El email no es válido";
}

if (empty($telefono) || !preg_match('/^[0-9+-\s]{7,20}$/', $telefono)) {
    $errores[] = "Teléfono no válido";
}

if (empty($puesto)) {
    $errores[] = "Debe seleccionar un puesto";
}

// Validar archivo CV
$max_size = 2 * 1024 * 1024; // 2MB
$allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

if ($cv['error'] !== UPLOAD_ERR_OK) {
    $errores[] = "Error al subir el CV";
} elseif ($cv['size'] > $max_size) {
    $errores[] = "El CV no puede ser mayor a 2MB";
} elseif (!in_array($cv['type'], $allowed_types)) {
    $errores[] = "Solo se permiten archivos PDF o DOC/DOCX";
}

// Si hay errores
if (!empty($errores)) {
    $_SESSION['empleo_errores'] = $errores;
    $_SESSION['empleo_datos'] = $_POST;
    header('Location: ../empleo.php?error=1');
    exit;
}

// Procesar CV
$upload_dir = __DIR__ . '/../uploads/cvs/';
$file_name = uniqid('cv_', true) . '_' . preg_replace('/[^a-z0-9\.]/i', '_', $cv['name']);
$file_path = $upload_dir . $file_name;

if (!move_uploaded_file($cv['tmp_name'], $file_path)) {
    $_SESSION['empleo_errores'] = ['Error al guardar el CV'];
    header('Location: ../empleo.php?error=1');
    exit;
}

// Insertar en base de datos
try {
    $stmt = $pdo->prepare("INSERT INTO solicitudes_empleo 
        (nombre, email, telefono, puesto, mensaje, cv_path, fecha_solicitud) 
        VALUES (?, ?, ?, ?, ?, ?, NOW())");
    
    $stmt->execute([
        $nombre, 
        $email, 
        $telefono, 
        $puesto, 
        $mensaje, 
        $file_path
    ]);

    // Enviar email de confirmación
    $to = "empleo@tudominio.com";
    $subject = "Nueva solicitud de empleo: $puesto";
    $message = "Se ha recibido una nueva solicitud:\n\n"
        . "Nombre: $nombre\n"
        . "Email: $email\n"
        . "Teléfono: $telefono\n"
        . "Puesto: $puesto\n"
        . "Mensaje:\n$mensaje\n\n"
        . "CV: $file_path";
    
    mail($to, $subject, $message);

    // Redirigir con éxito
    $_SESSION['empleo_exito'] = true;
    header('Location: ../empleo.php?exito=1');
    exit;

} catch (PDOException $e) {
    // Eliminar archivo si hay error en BD
    unlink($file_path);
    
    error_log("Error en empleo.php: " . $e->getMessage());
    $_SESSION['empleo_errores'] = ['Error al procesar la solicitud'];
    header('Location: ../empleo.php?error=1');
    exit;
}
?>