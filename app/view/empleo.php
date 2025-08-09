<?php
require '../Config/novacloth_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars($_POST['nombre']);
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $telefono = htmlspecialchars($_POST['telefono']);
    $mensaje = htmlspecialchars($_POST['mensaje']);
    
    // Manejar archivo CV
    $cvNombre = 'cv_' . time() . '_' . basename($_FILES['cv']['name']);
    $cvPath = '../assets/uploads/' . $cvNombre;
    
    $extension = strtolower(pathinfo($cvPath, PATHINFO_EXTENSION));
    $permitidos = ['pdf', 'doc', 'docx'];
    
    if (in_array($extension, $permitidos)) {
        if (move_uploaded_file($_FILES['cv']['tmp_name'], $cvPath)) {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO solicitudes_empleo 
                                 (nombre_completo, correo_electronico, telefono, mensaje, cv_path) 
                                 VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $correo, $telefono, $mensaje, $cvPath]);
            
            header('Location: ../view/gracias-empleo.html');
            exit;
        } else {
            $error = "Error al subir el archivo";
        }
    } else {
        $error = "Formato de archivo no permitido. Solo PDF, DOC o DOCX";
    }
    
    // Si hay error, redirigir de vuelta con mensaje
    header("Location: ../view/empleo.php?error=" . urlencode($error));
    exit;
}
