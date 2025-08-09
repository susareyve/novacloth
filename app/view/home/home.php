<?php
$title = "NovaCloth - Moda Contemporánea";
include_once __DIR__ . '/../includes/head.php';
include_once __DIR__ . '/../includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-slider">
            <div class="slide active" style="background-image: url('/assets/imagenes/hero1.jpg');">
                <div class="slide-content">
                    <h1>Nueva Colección Otoño/Invierno</h1>
                    <p>Descubre prendas que combinan estilo y comodidad</p>
                    <a href="/productos/nueva-coleccion" class="btn btn-primary">Ver Colección</a>
                </div>
            </div>
            <div class="slide" style="background-image: url('/assets/imagenes/hero2.jpg');">
                <div class="slide-content">
                    <h1>Hasta 50% de Descuento</h1>
                    <p>Aprovecha nuestras ofertas de temporada</p>
                    <a href="/ofertas" class="btn btn-primary">Ver Ofertas</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Categories -->
    <section class="featured-categories">
        <div class="container">
            <h2 class="section-title">Explora Nuestras Categorías</h2>
            <div class="categories-grid">
                <a href="/productos/mujer" class="category-card">
                    <img src="/assets/imagenes/category-women.jpg" alt="Moda Mujer">
                    <h3>Mujer</h3>
                </a>
                <a href="/productos/hombre" class="category-card">
                    <img src="/assets/imagenes/category-men.jpg" alt="Moda Hombre">
                    <h3>Hombre</h3>
                </a>
                <a href="/productos/ninos" class="category-card">
                    <img src="/assets/imagenes/category-kids.jpg" alt="Moda Niños">
                    <h3>Niños</h3>
                </a>
                <a href="/productos/accesorios" class="category-card">
                    <img src="/assets/imagenes/category-accessories.jpg" alt="Accesorios">
                    <h3>Accesorios</h3>
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Productos Destacados</h2>
                <a href="/productos" class="view-all">Ver Todos</a>
            </div>
            
            <div class="products-grid">
                <?php foreach ($featuredProducts as $product): ?>
                    <?php include __DIR__ . '/../includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Special Offers -->
    <section class="special-offers">
        <div class="container">
            <h2 class="section-title">Ofertas Especiales</h2>
            <div class="offers-grid">
                <div class="offer-card big-offer">
                    <img src="/assets/imagenes/offer1.jpg" alt="Oferta 1">
                    <div class="offer-content">
                        <h3>Hasta 40% OFF</h3>
                        <p>En toda la colección de invierno</p>
                        <a href="/ofertas/invierno" class="btn">Comprar Ahora</a>
                    </div>
                </div>
                
                <div class="offer-card">
                    <img src="/assets/imagenes/offer2.jpg" alt="Oferta 2">
                    <div class="offer-content">
                        <h3>2x1 en Accesorios</h3>
                        <p>Solo por tiempo limitado</p>
                        <a href="/ofertas/accesorios" class="btn">Ver Oferta</a>
                    </div>
                </div>
                
                <div class="offer-card">
                    <img src="/assets/imagenes/offer3.jpg" alt="Oferta 3">
                    <div class="offer-content">
                        <h3>Envío Gratis</h3>
                        <p>En compras mayores a $1000</p>
                        <a href="/envio-gratis" class="btn">Ver Detalles</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="container">
            <h2 class="section-title">Lo Que Dicen Nuestros Clientes</h2>
            <div class="testimonials-slider">
                <div class="testimonial">
                    <div class="rating">★★★★★</div>
                    <p>"La calidad de las prendas superó mis expectativas. Definitivamente volveré a comprar en NovaCloth."</p>
                    <div class="client">- María G.</div>
                </div>
                <div class="testimonial">
                    <div class="rating">★★★★★</div>
                    <p>"Excelente servicio al cliente y envío rápido. Las tallas son exactas como se describen."</p>
                    <div class="client">- Carlos M.</div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>