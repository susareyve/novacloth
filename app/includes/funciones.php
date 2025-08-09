<?php

require_once __DIR__ . '/../config/novacloth_db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



/**
 * @return PDO Objeto de conexión PDO
 * @throws PDOException Si falla la conexión
 */
function conectarDB() {
    static $db = null;

    if ($db === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $db = new PDO($dsn, DB_USER, DB_PASS);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error de conexión: " . $e->getMessage());
            throw $e;
        }
    }

    return $db;
}

/**
 * Escapa y limpia datos para prevenir inyecciones XSS
 * 
 * @param mixed $data Los datos a limpiar
 * @return mixed Los datos limpios
 */
function limpiarDatos($data) {
    if (is_array($data)) {
        return array_map('limpiarDatos', $data);
    }
    
    return htmlspecialchars($data, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Valida un email
 * 
 * @param string $email Email a validar
 * @return bool True si es válido, false si no
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Genera un token CSRF y lo almacena en sesión
 * 
 * @return string Token generado
 */
function generarTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifica un token CSRF
 * 
 * @param string $token Token a verificar
 * @return bool True si es válido, false si no
 */
function verificarTokenCSRF($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sube un archivo de forma segura
 * 
 * @param array $file Array $_FILES['input_name']
 * @param string $dir Directorio de destino
 * @param array $allowedTipos Tipos MIME permitidos
 * @param int $maxSize Tamaño máximo en bytes
 * @return string|false Ruta del archivo o false en error
 */
function subirArchivo($file, $dir, $allowedTipos, $maxSize) {
    // Verificar errores
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Verificar tamaño
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    // Verificar tipo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    
    if (!in_array($mime, $allowedTipos)) {
        return false;
    }
    
    // Generar nombre seguro
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $nombreBase = uniqid('file_', true);
    $nombreArchivo = $nombreBase . '.' . $ext;
    $ruta = $dir . DIRECTORY_SEPARATOR . $nombreArchivo;
    
    // Mover archivo
    if (move_uploaded_file($file['tmp_name'], $ruta)) {
        return $ruta;
    }
    
    return false;
}

/**
 * Redirige a una URL
 * 
 * @param string $url URL a redirigir
 * @param int $statusCode Código de estado HTTP (opcional)
 */
function redirigir($url, $statusCode = 303) {
    header('Location: ' . $url, true, $statusCode);
    exit;
}

/**
 * Obtiene la URL base del sitio
 * 
 * @return string URL base
 */
function obtenerBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    return $protocol . '://' . $host;
}

/**
 * Formatea el precio con símbolo de moneda
 * 
 * @param float $precio Precio a formatear
 * @return string Precio formateado
 */
function formatearPrecio($precio) {
    return '$' . number_format($precio, 2, '.', ',');
}

/**
 * Recorta una cadena a un número de palabras
 * 
 * @param string $texto Cadena a recortar
 * @param int $palabras Número de palabras
 * @param string $sufijo Sufijo opcional
 * @return string Texto recortado
 */
function recortarPalabras($texto, $palabras = 50, $sufijo = '...') {
    $array = explode(' ', $texto);
    if (count($array) <= $palabras) {
        return $texto;
    }
    return implode(' ', array_slice($array, 0, $palabras)) . $sufijo;
}

/**
 * Verifica si el usuario está autenticado
 * 
 * @return bool True si está autenticado, false si no
 */
function estaAutenticado() {
    return isset($_SESSION['usuario_id']);
}

/**
 * Obtiene datos del usuario actual
 * 
 * @return array|false Datos del usuario o false si no autenticado
 */
function obtenerUsuarioActual() {
    if (!estaAutenticado()) {
        return false;
    }
    
    try {
        $pdo = conectarDB();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error al obtener usuario: " . $e->getMessage());
        return false;
    }
}

/**
 * Genera una URL amigable
 * 
 * @param string $string Cadena a convertir
 * @return string URL amigable
 */
function generarSlug($string) {
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $string);
    $slug = trim($slug, '-');
    $slug = strtolower($slug);
    return $slug;
}

/**
 * Envía un email con template
 * 
 * @param string $to Email destino
 * @param string $subject Asunto
 * @param string $template Nombre del template (sin extensión)
 * @param array $data Datos para el template
 * @return bool True si se envió, false si no
 */
function enviarEmail($to, $subject, $template, $data = []) {
    // Cargar template
    $templatePath = __DIR__ . "/../emails/$template.html";
    if (!file_exists($templatePath)) {
        return false;
    }
    
    $html = file_get_contents($templatePath);
    
    // Reemplazar variables
    foreach ($data as $key => $value) {
        $html = str_replace("{{ $key }}", $value, $html);
    }
    
    // Cabeceras
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . SITE_EMAIL . "\r\n";
    $headers .= "Reply-To: " . SITE_EMAIL . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Enviar
    return mail($to, $subject, $html, $headers);
}

/**
 * Muestra mensajes flash
 * 
 * @param string $key Clave del mensaje
 * @return string Mensaje HTML
 */
function mostrarMensajeFlash($key) {
    if (!isset($_SESSION['flash'][$key])) {
        return '';
    }
    
    $mensaje = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    
    return '<div class="flash flash-' . htmlspecialchars($key) . '">' 
        . htmlspecialchars($mensaje) . '</div>';
}

/**
 * Establece un mensaje flash
 * 
 * @param string $key Clave
 * @param string $mensaje Mensaje
 */
function setFlash($key, $mensaje) {
    $_SESSION['flash'][$key] = $mensaje;
}

/**
 * Genera un token de seguridad para formularios
 * 
 * @param string $formName Nombre del formulario
 * @return string Token
 */
function generarFormToken($formName) {
    $token = bin2hex(random_bytes(32));
    $_SESSION['form_tokens'][$formName] = $token;
    return $token;
}

/**
 * Verifica un token de formulario
 * 
 * @param string $formName Nombre del formulario
 * @param string $token Token a verificar
 * @return bool True si es válido
 */
function verificarFormToken($formName, $token) {
    if (empty($_SESSION['form_tokens'][$formName]) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['form_tokens'][$formName], $token);
}

/**
 * Obtiene el valor de un campo de formulario desde la sesión
 * 
 * @param string $form Nombre del formulario
 * @param string $field Nombre del campo
 * @param mixed $default Valor por defecto
 * @return mixed Valor del campo
 */
function old($form, $field, $default = '') {
    if (isset($_SESSION['form_data'][$form][$field])) {
        $value = $_SESSION['form_data'][$form][$field];
        unset($_SESSION['form_data'][$form][$field]);
        return $value;
    }
    return $default;
}

/**
 * Guarda datos de formulario en sesión
 * 
 * @param string $form Nombre del formulario
 * @param array $data Datos a guardar
 */
function guardarFormData($form, $data) {
    $_SESSION['form_data'][$form] = $data;
}

/**
 * Genera un hash seguro para contraseñas
 * 
 * @param string $password Contraseña
 * @return string Hash
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
}

/**
 * Verifica una contraseña contra un hash
 * 
 * @param string $password Contraseña
 * @param string $hash Hash almacenado
 * @return bool True si coincide
 */
function verificarPassword($password, $hash) {
    return password_verify($password, $hash);
}