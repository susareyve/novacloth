<?php

// El nombre de la clase debe coincidir con el nombre del archivo.
// Se recomienda usar mayúscula al inicio.
class ContacController {

    // Este método se ejecuta por defecto, por ejemplo, al visitar /contacto
    public function index() {
        // Lógica para mostrar la vista del formulario de contacto.
        // Aquí podrías pasarle un mensaje de éxito o error a la vista.
        $data = ['mensaje' => ''];
        
        // Incluimos la vista (el HTML) del formulario de contacto.
        // Asumiendo que tienes una vista en 'app/views/contacto/index.php'.
        require_once 'app/views/contacto/index.php';
    }

    // Este método se encargaría de procesar el formulario cuando se envía.
    // Por ejemplo, cuando se hace un POST a /contacto/enviar
    public function enviar() {
        // 1. Validar los datos del formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email  = trim($_POST['email'] ?? '');
            $asunto = trim($_POST['asunto'] ?? '');
            $mensaje = trim($_POST['mensaje'] ?? '');
            
            $errores = [];

            if (empty($nombre)) {
                $errores[] = 'El nombre es obligatorio.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'El email no es válido.';
            }
            if (empty($mensaje)) {
                $errores[] = 'El mensaje es obligatorio.';
            }

            // 2. Si no hay errores, enviar el correo electrónico
            if (empty($errores)) {
                // Aquí iría la lógica para enviar el correo.
                // Es recomendable usar una librería como PHPMailer para esto.
                // En este ejemplo, solo usaremos la función mail() de PHP.
                $destinatario = 'tu_correo@ejemplo.com';
                $cabeceras = "From: $email\r\n" .
                             "Reply-To: $email\r\n" .
                             "X-Mailer: PHP/" . phpversion();

                if (mail($destinatario, $asunto, $mensaje, $cabeceras)) {
                    // Si el correo se envió con éxito, redirigir al usuario.
                    header('Location: /contacto?exito=1');
                    exit;
                } else {
                    $data = ['mensaje' => 'Ocurrió un error al enviar el mensaje. Inténtalo de nuevo.'];
                    require_once 'app/views/contacto/index.php';
                }
            } else {
                // 3. Si hay errores, volver a mostrar el formulario con los errores
                $data = [
                    'errores' => $errores,
                    'nombre'  => $nombre,
                    'email'   => $email,
                    'asunto'  => $asunto,
                    'mensaje' => $mensaje
                ];
                require_once 'app/views/contacto/index.php';
            }

        } else {
            // Si no es un POST, redirigir a la página de contacto.
            header('Location: /contacto');
            exit;
        }
    }
}