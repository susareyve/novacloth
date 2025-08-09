<?php include 'partials/header.php'; ?>

<section class="products">
    <div class="container">
        <div class="section-header">
            <h1>Nuestros Productos</h1>
            <p>Descubre nuestra colección exclusiva</p>
        </div>

        <!-- Filtros y ordenamiento -->
        <div class="product-filters">
            <div class="filter-group">
                <label for="category">Categoría:</label>
                <select id="category">
                    <option value="all">Todas</option>
                    <option value="woman">Mujer</option>
                    <option value="man">Hombre</option>
                    <option value="kids">Niños</option>
                    <option value="accessories">Accesorios</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="sort">Ordenar por:</label>
                <select id="sort">
                    <option value="newest">Más nuevos</option>
                    <option value="price-low">Precio: menor a mayor</option>
                    <option value="price-high">Precio: mayor a menor</option>
                    <option value="popular">Más populares</option>
                </select>
            </div>
            
            <div class="search-box">
                <input type="text" placeholder="Buscar productos...">
                <button><i class="fas fa-search"></i></button>
            </div>
        </div>

        <!-- Productos -->
        <div class="product-content">
            <!-- Producto 1 -->
            <div class="product">
                <div class="product-badge">Nuevo</div>
                <div class="product-img">
                    <img src="https://via.placeholder.com/300x400" alt="Vestido Floral">
                    <div class="product-actions">
                        <button class="quick-view"><i class="fas fa-eye"></i></button>
                        <button class="add-wishlist"><i class="far fa-heart"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-category">Mujer</span>
                    <h3 class="product-title">Vestido Floral Primavera</h3>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        <span>(24)</span>
                    </div>
                    <div class="product-price">
                        <span class="current-price">$59.99</span>
                        <span class="old-price">$79.99</span>
                    </div>
                    <button class="btn add-to-cart" data-id="1">
                        <i class="fas fa-shopping-cart"></i> Añadir al carrito
                    </button>
                </div>
            </div>

            <!-- Producto 2 -->
            <div class="product">
                <div class="product-badge">-25%</div>
                <div class="product-img">
                    <img src="https://via.placeholder.com/300x400" alt="Camisa Clásica">
                    <div class="product-actions">
                        <button class="quick-view"><i class="fas fa-eye"></i></button>
                        <button class="add-wishlist"><i class="far fa-heart"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-category">Hombre</span>
                    <h3 class="product-title">Camisa Clásica de Algodón</h3>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span>(42)</span>
                    </div>
                    <div class="product-price">
                        <span class="current-price">$39.99</span>
                        <span class="old-price">$52.99</span>
                    </div>
                    <button class="btn add-to-cart" data-id="2">
                        <i class="fas fa-shopping-cart"></i> Añadir al carrito
                    </button>
                </div>
            </div>

            <!-- Producto 3 -->
            <div class="product">
                <div class="product-img">
                    <img src="https://via.placeholder.com/300x400" alt="Zapatos Deportivos">
                    <div class="product-actions">
                        <button class="quick-view"><i class="fas fa-eye"></i></button>
                        <button class="add-wishlist"><i class="far fa-heart"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-category">Zapatos</span>
                    <h3 class="product-title">Zapatos Deportivos UltraLigero</h3>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span>(68)</span>
                    </div>
                    <div class="product-price">
                        <span class="current-price">$89.99</span>
                    </div>
                    <button class="btn add-to-cart" data-id="3">
                        <i class="fas fa-shopping-cart"></i> Añadir al carrito
                    </button>
                </div>
            </div>

            <!-- Más productos... -->
            <!-- Puedes generar estos bloques dinámicamente con PHP -->
            
            <!-- Producto 4 a 8 (ejemplos similares) -->
            
        </div>

        <!-- Paginación -->
        <div class="pagination">
            <a href="#" class="page-item active">1</a>
            <a href="#" class="page-item">2</a>
            <a href="#" class="page-item">3</a>
            <a href="#" class="page-item">4</a>
            <a href="#" class="page-item next"><i class="fas fa-chevron-right"></i></a>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>