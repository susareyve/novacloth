<?php
$title = $product['name'] . " - NovaCloth";
include_once __DIR__ . '/../includes/head.php';
include_once __DIR__ . '/../includes/header.php';
?>

<main class="product-detail-page">
    <div class="container">
        <nav class="breadcrumb">
            <a href="/">Inicio</a> > 
            <a href="/productos">Productos</a> > 
            <a href="/productos/<?= $product['category_slug'] ?>"><?= $product['category'] ?></a> > 
            <span><?= $product['name'] ?></span>
        </nav>
        
        <div class="product-detail">
            <div class="product-gallery">
                <div class="main-image">
                    <img src="<?= $product['main_image'] ?>" alt="<?= $product['name'] ?>">
                </div>
                <div class="thumbnails">
                    <?php foreach ($product['images'] as $image): ?>
                        <img src="<?= $image ?>" alt="Vista del producto">
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="product-info">
                <h1><?= $product['name'] ?></h1>
                <div class="product-meta">
                    <div class="product-sku">SKU: <?= $product['sku'] ?></div>
                    <div class="product-rating">
                        <div class="stars">★★★★☆</div>
                        <span>(<?= $product['review_count'] ?> reseñas)</span>
                    </div>
                </div>
                
                <div class="product-price">
                    <?php if ($product['discount'] > 0): ?>
                        <span class="original-price">$<?= number_format($product['price'], 2) ?></span>
                        <span class="sale-price">$<?= number_format($product['sale_price'], 2) ?></span>
                        <span class="discount-badge">-<?= $product['discount'] ?>%</span>
                    <?php else: ?>
                        <span class="price">$<?= number_format($product['price'], 2) ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="product-description">
                    <p><?= $product['short_description'] ?></p>
                    <ul>
                        <?php foreach ($product['features'] as $feature): ?>
                            <li><?= $feature ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <form class="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    
                    <div class="product-options">
                        <?php if (!empty($product['colors'])): ?>
                            <div class="option-group">
                                <label>Color:</label>
                                <div class="color-options">
                                    <?php foreach ($product['colors'] as $color): ?>
                                        <label class="color-option" style="background-color: <?= $color['code'] ?>">
                                            <input type="radio" name="color" value="<?= $color['id'] ?>" <?= $color['default'] ? 'checked' : '' ?>>
                                            <span class="color-name"><?= $color['name'] ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($product['sizes'])): ?>
                            <div class="option-group">
                                <label>Talla:</label>
                                <div class="size-options">
                                    <?php foreach ($product['sizes'] as $size): ?>
                                        <label class="size-option <?= $size['stock'] == 0 ? 'out-of-stock' : '' ?>">
                                            <input type="radio" name="size" value="<?= $size['id'] ?>" <?= $size['default'] ? 'checked' : '' ?> <?= $size['stock'] == 0 ? 'disabled' : '' ?>>
                                            <?= $size['name'] ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <a href="#" class="size-guide">Guía de tallas</a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="option-group">
                            <label>Cantidad:</label>
                            <div class="quantity-selector">
                                <button type="button" class="quantity-minus">-</button>
                                <input type="number" name="quantity" value="1" min="1" max="<?= $product['max_quantity'] ?>">
                                <button type="button" class="quantity-plus">+</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-actions">
                        <button type="submit" class="btn-add-to-cart">
                            <i class="fas fa-shopping-cart"></i> Añadir al carrito
                        </button>
                        <button type="button" class="btn-wishlist">
                            <i class="far fa-heart"></i> Guardar en lista de deseos
                        </button>
                    </div>
                </form>
                
                <div class="product-meta-footer">
                    <div class="meta-item">
                        <i class="fas fa-truck"></i>
                        <span>Envío gratis en compras mayores a $1000</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-undo"></i>
                        <span>Devoluciones fáciles en 30 días</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Compra segura</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="product-tabs">
            <ul class="tabs">
                <li class="active">Descripción</li>
                <li>Especificaciones</li>
                <li>Reseñas (<?= $product['review_count'] ?>)</li>
                <li>Preguntas frecuentes</li>
            </ul>
            
            <div class="tab-content">
                <div class="tab-pane active">
                    <?= $product['description'] ?>
                </div>
                <div class="tab-pane">
                    <table class="specifications">
                        <tbody>
                            <?php foreach ($product['specifications'] as $spec): ?>
                                <tr>
                                    <th><?= $spec['name'] ?></th>
                                    <td><?= $spec['value'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane">
                    <div class="reviews-summary">
                        <div class="overall-rating">
                            <div class="rating-value">4.5</div>
                            <div class="rating-stars">★★★★☆</div>
                            <div class="rating-count">Basado en <?= $product['review_count'] ?> reseñas</div>
                        </div>
                        <div class="rating-distribution">
                            <!-- Distribución de calificaciones -->
                        </div>
                    </div>
                    
                    <div class="reviews-list">
                        <?php foreach ($product['reviews'] as $review): ?>
                            <div class="review">
                                <div class="review-header">
                                    <div class="review-author"><?= $review['author'] ?></div>
                                    <div class="review-date"><?= $review['date'] ?></div>
                                    <div class="review-rating"><?= str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']) ?></div>
                                </div>
                                <div class="review-title"><?= $review['title'] ?></div>
                                <div class="review-content"><?= $review['content'] ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button class="btn-write-review">Escribir una reseña</button>
                </div>
            </div>
        </div>
        
        <section class="related-products">
            <h2>Productos Relacionados</h2>
            <div class="products-grid">
                <?php foreach ($relatedProducts as $product): ?>
                    <?php include __DIR__ . '/../includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>