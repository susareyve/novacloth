
<?php
require '../Config/novacloth_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y sanitizar datos
    $nombre = filter_var($_POST['nombre'], FILTER_SANITIZE_STRING);
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $telefono = filter_var($_POST['telefono'], FILTER_SANITIZE_STRING);
    $mensaje = filter_var($_POST['mensaje'], FILTER_SANITIZE_STRING);
    
    // Manejar la subida del archivo
    $cvNombre = $_FILES['cv']['name'];
    $cvTmp = $_FILES['cv']['tmp_name'];
    $cvPath = 'uploads/' . uniqid() . '_' . basename($cvNombre);
    
    if (move_uploaded_file($cvTmp, $cvPath)) {
        // Insertar en la base de datos
        $stmt = $conn->prepare("INSERT INTO solicitudes_empleo 
                               (nombre_completo, correo_electronico, telefono, mensaje, cv_path) 
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $correo, $telefono, $mensaje, $cvPath]);
        
        header('Location: gracias.html');
        exit();
    } else {
        echo "Error al subir el archivo. Inténtalo de nuevo.";
    }
}
?>