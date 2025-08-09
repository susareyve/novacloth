<?php
// Verificar solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 403 Forbidden');
    exit('Acceso no permitido');
}

session_start();
require '../Config/novacloth_db.php';
// Sanitizar datos
$nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
$apellidos = filter_input(INPUT_POST, 'apellidos', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$password = $_POST['password'];
$password_confirm = $_POST['password_confirm'];
$terminos = isset($_POST['terminos']) ? 1 : 0;

// Validaciones
$errores = [];

if (empty($nombre) || strlen($nombre) < 2) {
    $errores['nombre'] = "Nombre no válido";
}

if (empty($apellidos) || strlen($apellidos) < 2) {
    $errores['apellidos'] = "Apellidos no válidos";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores['email'] = "Email no válido";
}

if (strlen($password) < 8) {
    $errores['password'] = "La contraseña debe tener al menos 8 caracteres";
} elseif (!preg_match('/[A-Z]/', $password) || 
           !preg_match('/[a-z]/', $password) || 
           !preg_match('/[0-9]/', $password)) {
    $errores['password'] = "La contraseña debe contener mayúsculas, minúsculas y números";
} elseif ($password !== $password_confirm) {
    $errores['password_confirm'] = "Las contraseñas no coinciden";
}

if (!$terminos) {
    $errores['terminos'] = "Debes aceptar los términos y condiciones";
}

// Verificar si email ya existe
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $existe = $stmt->fetchColumn();
    
    if ($existe) {
        $errores['email'] = "Este email ya está registrado";
    }
} catch (PDOException $e) {
    error_log("Error en registro.php: " . $e->getMessage());
    $errores['general'] = "Error en el sistema. Inténtalo más tarde.";
}

// Si hay errores
if (!empty($errores)) {
    $_SESSION['registro_errores'] = $errores;
    $_SESSION['registro_datos'] = [
        'nombre' => $nombre,
        'apellidos' => $apellidos,
        'email' => $email
    ];
    header('Location: ../registro.php?error=1');
    exit;
}

// Crear usuario
try {
    // Hash de contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
    
    // Generar token de verificación
    $token = bin2hex(random_bytes(32));
    
    $stmt = $pdo->prepare("INSERT INTO usuarios 
        (nombre, apellidos, email, password_hash, token_verificacion, fecha_registro) 
        VALUES (?, ?, ?, ?, ?, NOW())");
    
    $stmt->execute([
        $nombre, 
        $apellidos, 
        $email, 
        $password_hash,
        $token
    ]);
    
    $usuario_id = $pdo->lastInsertId();
    
    // Enviar email de verificación
    $verificacion_url = "https://tudominio.com/verificar.php?token=$token";
    
    $to = $email;
    $subject = "Verifica tu cuenta";
    $message = "¡Hola $nombre!\n\n"
        . "Gracias por registrarte. Por favor verifica tu email haciendo clic en el siguiente enlace:\n\n"
        . "$verificacion_url\n\n"
        . "Si no creaste esta cuenta, puedes ignorar este mensaje.";
    
    $headers = "From: no-reply@tudominio.com\r\n";
    mail($to, $subject, $message, $headers);
    
    // Iniciar sesión automáticamente
    $_SESSION['usuario_id'] = $usuario_id;
    $_SESSION['usuario_nombre'] = $nombre;
    $_SESSION['usuario_email'] = $email;
    $_SESSION['usuario_verificado'] = false;
    
    // Redirigir a página de éxito
    header('Location: ../cuenta.php?registro=1');
    exit;

} catch (PDOException $e) {
    error_log("Error en registro.php: " . $e->getMessage());
    $_SESSION['registro_errores'] = ['general' => 'Error al crear la cuenta. Inténtalo de nuevo.'];
    header('Location: ../registro.php?error=1');
    exit;
}
?>