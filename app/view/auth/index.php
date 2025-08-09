<?php include APP_PATH . '/views/includes/header.php'; ?>

<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1>Moda con Estilo</h1>
            <p>Descubre las últimas tendencias para esta temporada</p>
            <a href="/productos" class="btn btn-primary">Ver Colección</a>
        </div>
    </div>
</section>

<section class="featured-categories py-5">
    <div class="container">
        <h2 class="section-title">Categorías Destacadas</h2>
        <div class="categories-grid">
            <?php foreach ($categorias as $categoria): ?>
                <a href="/productos?categoria=<?= $categoria['id'] ?>" class="category-card">
                    <div class="category-image">
                        <img src="<?= $categoria['imagen'] ?>" alt="<?= $categoria['nombre'] ?>">
                    </div>
                    <h3><?= $categoria['nombre'] ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="featured-products py-5 bg-light">
    <div class="container">
        <h2 class="section-title">Productos Destacados</h2>
        <div class="products-grid">
            <?php foreach ($productos as $producto): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?= $producto['imagen'] ?>" alt="<?= $producto['nombre'] ?>">
                        <div class="product-actions">
                            <button class="btn-wishlist" data-id="<?= $producto['id'] ?>">
                                <i class="far fa-heart"></i>
                            </button>
                            <button class="btn-quickview" data-id="<?= $producto['id'] ?>">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title"><?= $producto['nombre'] ?></h3>
                        <div class="product-price"><?= formatearPrecio($producto['precio']) ?></div>
                        <button class="btn add-to-cart" 
                                data-id="<?= $producto['id'] ?>"
                                data-name="<?= $producto['nombre'] ?>"
                                data-price="<?= $producto['precio'] ?>"
                                data-image="<?= $producto['imagen'] ?>">
                            Añadir al carrito
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/productos" class="btn btn-outline-primary">Ver todos los productos</a>
        </div>
    </div>
</section>

<section class="features-section py-5">
    <div class="container">
        <div class="features-grid">
            <div class="feature">
                <i class="fas fa-shipping-fast"></i>
                <h3>Envío Gratis</h3>
                <p>En pedidos superiores a <?= formatearPrecio(FREE_SHIPPING_MIN) ?></p>
            </div>
            <div class="feature">
                <i class="fas fa-undo"></i>
                <h3>Devoluciones</h3>
                <p>30 días para devolver tus compras</p>
            </div>
            <div class="feature">
                <i class="fas fa-shield-alt"></i>
                <h3>Pago Seguro</h3>
                <p>Protegemos tus datos</p>
            </div>
            <div class="feature">
                <i class="fas fa-headset"></i>
                <h3>Soporte 24/7</h3>
                <p>Estamos aquí para ayudarte</p>
            </div>
        </div>
    </div>
</section>

<?php include APP_PATH . '/app/includes/footer.php'; ?>
