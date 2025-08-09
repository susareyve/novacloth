<?php include APP_PATH . '/views/includes/header.php'; ?>

<section class="product-detail-section py-5">
    <div class="container">
        <div class="breadcrumb mb-4">
            <a href="/">Inicio</a>
            <span class="divider">/</span>
            <a href="/productos">Productos</a>
            <span class="divider">/</span>
            <a href="/productos?categoria=<?= $producto['categoria_id'] ?>"><?= $producto['categoria_nombre'] ?></a>
            <span class="divider">/</span>
            <span><?= $producto['nombre'] ?></span>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="product-gallery">
                    <div class="gallery-main">
                        <img src="<?= $producto['imagen'] ?>" alt="<?= $producto['nombre'] ?>" id="mainImage">
                    </div>
                    <div class="gallery-thumbnails">
                        <?php foreach (json_decode($producto['imagenes_adicionales'], true) as $img): ?>
                            <img src="<?= $img ?>" alt="Miniatura" class="thumbnail">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="product-info">
                    <h1 class="product-title"><?= $producto['nombre'] ?></h1>
                    
                    <div class="product-meta">
                        <div class="product-rating">
                            <div class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= $puntuacionPromedio ? 'filled' : '' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="rating-value"><?= $puntuacionPromedio ?></span>
                            <span class="rating-count">(<?= count($comentarios) ?> reseñas)</span>
                        </div>
                        
                        <div class="product-sku">
                            SKU: <?= $producto['sku'] ?>
                        </div>
                        
                        <div class="product-stock">
                            <?php if ($producto['stock'] > 0): ?>
                                <i class="fas fa-check-circle text-success"></i> En stock (<?= $producto['stock'] ?> unidades)
                            <?php else: ?>
                                <i class="fas fa-times-circle text-danger"></i> Agotado
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="product-price">
                        <?php if ($producto['descuento'] > 0): ?>
                            <span class="original-price"><?= formatearPrecio($producto['precio']) ?></span>
                            <span class="discounted-price"><?= formatearPrecio($producto['precio'] * (1 - $producto['descuento'] / 100)) ?></span>
                            <span class="discount-badge">-<?= $producto['descuento'] ?>%</span>
                        <?php else: ?>
                            <?= formatearPrecio($producto['precio']) ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-description">
                        <?= $producto['descripcion'] ?>
                    </div>
                    
                    <div class="product-variations">
                        <?php if (!empty($producto['colores'])): ?>
                            <div class="variation-group">
                                <label>Color:</label>
                                <div class="color-selector">
                                    <?php foreach (explode(',', $producto['colores']) as $color): ?>
                                        <div class="color-option" data-color="<?= trim($color) ?>" 
                                             style="background-color: <?= trim($color) ?>"></div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($producto['tallas'])): ?>
                            <div class="variation-group">
                                <label>Talla:</label>
                                <div class="size-selector">
                                    <?php foreach (explode(',', $producto['tallas']) as $talla): ?>
                                        <div class="size-option" data-size="<?= trim($talla) ?>">
                                            <?= trim($talla) ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="variation-group">
                            <label>Cantidad:</label>
                            <div class="quantity-selector">
                                <button class="quantity-btn minus">-</button>
                                <input type="number" min="1" max="10" value="1" id="productQuantity">
                                <button class="quantity-btn plus">+</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-actions mt-4">
                        <button class="btn btn-primary add-to-cart" 
                                data-id="<?= $producto['id'] ?>"
                                data-name="<?= $producto['nombre'] ?>"
                                data-price="<?= $producto['descuento'] > 0 ? $producto['precio'] * (1 - $producto['descuento'] / 100) : $producto['precio'] ?>"
                                data-image="<?= $producto['imagen'] ?>">
                            <i class="fas fa-shopping-cart"></i> Añadir al carrito
                        </button>
                        
                        <button class="btn btn-outline-secondary btn-wishlist" data-id="<?= $producto['id'] ?>">
                            <i class="far fa-heart"></i> Favoritos
                        </button>
                    </div>
                    
                    <div class="product-share mt-4">
                        <span>Compartir:</span>
                        <a href="#" class="social-share facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-share twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-share pinterest"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#" class="social-share whatsapp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="product-tabs mt-5">
            <ul class="nav nav-tabs" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab" 
                            data-bs-target="#description" type="button" role="tab">
                        Descripción
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="specs-tab" data-bs-toggle="tab" 
                            data-bs-target="#specs" type="button" role="tab">
                        Especificaciones
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" 
                            data-bs-target="#reviews" type="button" role="tab">
                        Reseñas (<?= count($comentarios) ?>)
                    </button>
                </li>
            </ul>
            
            <div class="tab-content" id="productTabsContent">
                <div class="tab-pane fade show active" id="description" role="tabpanel">
                    <div class="product-description-content">
                        <?= $producto['descripcion_larga'] ?>
                    </div>
                </div>
                
                <div class="tab-pane fade" id="specs" role="tabpanel">
                    <table class="product-specs-table">
                        <?php $especificaciones = json_decode($producto['especificaciones'], true); ?>
                        <?php if ($especificaciones): ?>
                            <?php foreach ($especificaciones as $key => $value): ?>
                                <tr>
                                    <th><?= $key ?></th>
                                    <td><?= $value ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center">No hay especificaciones disponibles</td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
                
                <div class="tab-pane fade" id="reviews" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="rating-summary">
                                <div class="average-rating">
                                    <?= $puntuacionPromedio ?>
                                    <span>/5</span>
                                </div>
                                <div class="stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?= $i <= $puntuacionPromedio ? 'filled' : '' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <div class="rating-count">
                                    Basado en <?= count($comentarios) ?> reseñas
                                </div>
                            </div>
                            
                            <div class="rating-distribution mt-4">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <div class="rating-bar">
                                        <div class="stars">
                                            <?= $i ?> estrellas
                                        </div>
                                        <div class="bar-container">
                                            <?php 
                                            $count = array_reduce($comentarios, function($carry, $item) use ($i) {
                                                return $carry + ($item['puntuacion'] == $i ? 1 : 0);
                                            }, 0);
                                            
                                            $width = count($comentarios) > 0 ? ($count / count($comentarios)) * 100 : 0;
                                            ?>
                                            <div class="bar" style="width: <?= $width ?>%"></div>
                                        </div>
                                        <div class="count"><?= $count ?></div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="reviews-container">
                                <?php if (isset($_SESSION['usuario_id'])): ?>
                                    <div class="add-review-form mb-5">
                                        <h4>Añadir una reseña</h4>
                                        <form action="/acciones/participaciones.php" method="POST">
                                            <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
                                            <div class="rating-input mb-3">
                                                <span>Tu puntuación:</span>
                                                <div class="star-rating">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="far fa-star" data-rating="<?= $i ?>"></i>
                                                    <?php endfor; ?>
                                                    <input type="hidden" name="puntuacion" id="ratingValue" value="5">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="reviewComment" class="form-label">Tu reseña</label>
                                                <textarea class="form-control" id="reviewComment" 
                                                          name="comentario" rows="4" required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Enviar reseña</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="reviews-list">
                                    <?php if (empty($comentarios)): ?>
                                        <div class="no-reviews">
                                            <i class="fas fa-comment-alt"></i>
                                            <h5>Este producto aún no tiene reseñas</h5>
                                            <p>Sé el primero en compartir tu opinión</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($comentarios as $comentario): ?>
                                            <div class="review-item">
                                                <div class="review-header">
                                                    <div class="reviewer-info">
                                                        <div class="reviewer-avatar">
                                                            <?= substr($comentario['usuario_nombre'], 0, 1) ?>
                                                        </div>
                                                        <div class="reviewer-name"><?= $comentario['usuario_nombre'] ?></div>
                                                    </div>
                                                    <div class="review-date">
                                                        <?= date('d M Y', strtotime($comentario['fecha'])) ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="review-rating">
                                                    <div class="stars">
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                            <i class="fas fa-star <?= $i <= $comentario['puntuacion'] ? 'filled' : '' ?>"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="review-content">
                                                    <?= nl2br(htmlspecialchars($comentario['comentario'])) ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($relacionados)): ?>
            <section class="related-products mt-5">
                <h3 class="section-title">Productos relacionados</h3>
                <div class="products-grid">
                    <?php foreach ($relacionados as $producto): ?>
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
                                <h3 class="product-title">
                                    <a href="/producto/<?= $producto['slug'] ?>"><?= $producto['nombre'] ?></a>
                                </h3>
                                <div class="product-price">
                                    <?php if ($producto['descuento'] > 0): ?>
                                        <span class="original-price"><?= formatearPrecio($producto['precio']) ?></span>
                                        <span class="discounted-price"><?= formatearPrecio($producto['precio'] * (1 - $producto['descuento'] / 100)) ?></span>
                                    <?php else: ?>
                                        <?= formatearPrecio($producto['precio']) ?>
                                    <?php endif; ?>
                                </div>
                                <button class="btn add-to-cart" 
                                        data-id="<?= $producto['id'] ?>"
                                        data-name="<?= $producto['nombre'] ?>"
                                        data-price="<?= $producto['descuento'] > 0 ? $producto['precio'] * (1 - $producto['descuento'] / 100) : $producto['precio'] ?>"
                                        data-image="<?= $producto['imagen'] ?>">
                                    Añadir al carrito
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</section>

<?php include APP_PATH . '/app/includes/footer.php'; ?>