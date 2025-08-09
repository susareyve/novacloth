<?php
http_response_code(404);
$title = "Página no encontrada";
include_once __DIR__ . '/includes/head.php';
?>

<main class="error-page">
    <div class="container">
        <div class="error-content">
            <h1>404</h1>
            <h2>Página no encontrada</h2>
            <p>Lo sentimos, la página que estás buscando no existe o ha sido movida.</p>
            <div class="error-actions">
                <a href="/" class="btn-home">
                    <i class="fas fa-home"></i> Volver al inicio
                </a>
                <a href="/productos" class="btn-products">
                    <i class="fas fa-shopping-bag"></i> Ver productos
                </a>
            </div>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '/includes/footer.php'; ?>