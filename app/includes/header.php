<?php
// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración del título de página
$pageTitle = isset($pageTitle) ? $pageTitle : 'Tienda Online';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Tienda Online</title>
    <meta name="description" content="<?= isset($pageDescription) ? htmlspecialchars($pageDescription) : 'Tienda de ropa y accesorios de moda' ?>">
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon/favicon-16x16.png">
    <link rel="manifest" href="/assets/favicon/site.webmanifest">
    
    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Oswald:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Estilos principales -->
    <link rel="stylesheet" href="/assets/css/main.css">
    
    <!-- Estilos específicos de página -->
    <?php if (isset($pageStyles)): ?>
        <?php foreach ($pageStyles as $style): ?>
            <link rel="stylesheet" href="<?= $style ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Scripts de cabecera -->
    <script>
        // Variables globales para JavaScript
        const BASE_URL = '<?= BASE_URL ?>';
        const CART_COUNT = <?= isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0 ?>;
        const IS_LOGGED_IN = <?= isset($_SESSION['usuario_id']) ? 'true' : 'false' ?>;
    </script>
</head>
<body>
    <!-- Barra de navegación -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="/" class="logo">
                    <i class="fas fa-tshirt"></i>
                    <span>TiendaOnline</span>
                </a>
                <button class="navbar-toggle" id="navbarToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <div class="navbar-menu" id="navbarMenu">
                <ul class="navbar-nav">
                    <li><a href="/">Inicio</a></li>
                    <li><a href="/quienes-somos.php">Quiénes Somos</a></li>
                    <li class="dropdown">
                        <a href="/productos.php">Productos <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="/productos.php?categoria=mujer">Mujer</a></li>
                            <li><a href="/productos.php?categoria=hombre">Hombre</a></li>
                            <li><a href="/productos.php?categoria=niños">Niños</a></li>
                            <li><a href="/productos.php?categoria=accesorios">Accesorios</a></li>
                        </ul>
                    </li>
                    <li><a href="/ofertas.php">Ofertas</a></li>
                    <li><a href="/blog.php">Blog</a></li>
                    <li><a href="/contacto.php">Contacto</a></li>
                </ul>
                
                <div class="navbar-actions">
                    <div class="search-box">
                        <input type="text" placeholder="Buscar productos..." id="searchInput">
                        <button id="searchButton"><i class="fas fa-search"></i></button>
                        <div class="search-results" id="searchResults"></div>
                    </div>
                    
                    <div class="navbar-icons">
                        <?php if (isset($_SESSION['usuario_id'])): ?>
                            <a href="/cuenta.php" class="navbar-icon" title="Mi cuenta">
                                <i class="fas fa-user"></i>
                            </a>
                        <?php else: ?>
                            <a href="/login.php" class="navbar-icon" title="Iniciar sesión">
                                <i class="fas fa-sign-in-alt"></i>
                            </a>
                        <?php endif; ?>
                        
                        <a href="/carrito.php" class="navbar-icon" title="Carrito de compras">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
                                <span class="cart-badge"><?= count($_SESSION['carrito']) ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Mensajes flash -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="flash-messages">
            <div class="container">
                <?php foreach ($_SESSION['flash'] as $type => $message): ?>
                    <div class="flash flash-<?= $type ?>">
                        <?= $message ?>
                        <button class="flash-close"><i class="fas fa-times"></i></button>
                    </div>
                <?php endforeach; ?>
                <?php unset($_SESSION['flash']); ?>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Contenido principal -->
    <main>


    