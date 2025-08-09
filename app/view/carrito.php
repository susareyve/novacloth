<?php
$title = "Carrito de Compras - NovaCloth";
include_once __DIR__ . '/../includes/head.php';
include_once __DIR__ . '/../includes/header.php';
?>

<main class="cart-page">
    <div class="container">
        <h1>Tu Carrito de Compras</h1>
        
        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Tu carrito está vacío</h2>
                <p>¡Explora nuestra colección y encuentra algo especial!</p>
                <a href="/productos" class="btn btn-primary">Ver Productos</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-items">
                    <div class="cart-header">
                        <div class="header-item">Producto</div>
                        <div class="header-item">Precio</div>
                        <div class="header-item">Cantidad</div>
                        <div class="header-item">Total</div>
                        <div class="header-item"></div>
                    </div>
                    
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item">
                            <div class="item-product">
                                <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                                <div class="product-info">
                                    <a href="/productos/<?= $item['id'] ?>" class="product-name"><?= $item['name'] ?></a>
                                    <div class="product-variant">Color: <?= $item['color'] ?>, Talla: <?= $item['size'] ?></div>
                                </div>
                            </div>
                            
                            <div class="item-price">
                                <?php if ($item['discount'] > 0): ?>
                                    <span class="original-price">$<?= number_format($item['original_price'], 2) ?></span>
                                    <span>$<?= number_format($item['price'], 2) ?></span>
                                <?php else: ?>
                                    <span>$<?= number_format($item['price'], 2) ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="item-quantity">
                                <div class="quantity-selector">
                                    <button class="quantity-minus" data-id="<?= $item['key'] ?>">-</button>
                                    <input type="number" value="<?= $item['quantity'] ?>" min="1" data-id="<?= $item['key'] ?>">
                                    <button class="quantity-plus" data-id="<?= $item['key'] ?>">+</button>
                                </div>
                            </div>
                            
                            <div class="item-total">
                                $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                            </div>
                            
                            <div class="item-remove">
                                <button class="remove-item" data-id="<?= $item['key'] ?>">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="cart-actions">
                        <a href="/productos" class="btn-continue">
                            <i class="fas fa-arrow-left"></i> Continuar comprando
                        </a>
                        <button class="btn-update-cart">Actualizar carrito</button>
                    </div>
                </div>
                
                <div class="cart-summary">
                    <div class="summary-card">
                        <h3>Resumen del Pedido</h3>
                        
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>$<?= number_format($subtotal, 2) ?></span>
                        </div>
                        
                        <div class="summary-row">
                            <span>Envío</span>
                            <span>
                                <?php if ($shipping == 0): ?>
                                    Gratis
                                <?php else: ?>
                                    $<?= number_format($shipping, 2) ?>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <?php if ($discount > 0): ?>
                            <div class="summary-row discount">
                                <span>Descuento</span>
                                <span>-$<?= number_format($discount, 2) ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>$<?= number_format($total, 2) ?></span>
                        </div>
                        
                        <div class="coupon-form">
                            <label for="coupon">¿Tienes un cupón?</label>
                            <div class="coupon-input">
                                <input type="text" id="coupon" placeholder="Código de cupón">
                                <button class="btn-apply-coupon">Aplicar</button>
                            </div>
                        </div>
                        
                        <a href="/checkout" class="btn-checkout">Proceder al pago</a>
                        
                        <div class="payment-methods">
                            <img src="/assets/imagenes/payment-methods.png" alt="Métodos de pago aceptados">
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>