<?php
http_response_code(500);
$title = "Error del servidor";
include_once __DIR__ . '/includes/head.php';
?>

<main class="error-page">
    <div class="container">
        <div class="error-content">
            <h1>500</h1>
            <h2>Error interno del servidor</h2>
            <p>Algo salió mal en nuestro servidor. Por favor, intenta nuevamente más tarde.</p>
            <div class="error-actions">
                <a href="/" class="btn-home">
                    <i class="fas fa-home"></i> Volver al inicio
                </a>
                <a href="/contacto" class="btn-contact">
                    <i class="fas fa-envelope"></i> Contactar soporte
                </a>
            </div>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '/includes/footer.php'; ?>