<?php
$title = "Checkout - Dirección de Envío";
include_once __DIR__ . '/../includes/head.php';
include_once __DIR__ . '/../includes/header.php';
?>

<main class="checkout-page">
    <div class="container">
        <div class="checkout-header">
            <h1>Finalizar Compra</h1>
            <div class="checkout-steps">
                <div class="step active">
                    <span class="step-number">1</span>
                    <span class="step-title">Dirección</span>
                </div>
                <div class="step">
                    <span class="step-number">2</span>
                    <span class="step-title">Envío</span>
                </div>
                <div class="step">
                    <span class="step-number">3</span>
                    <span class="step-title">Pago</span>
                </div>
                <div class="step">
                    <span class="step-number">4</span>
                    <span class="step-title">Revisión</span>
                </div>
            </div>
        </div>
        
        <div class="checkout-container">
            <div class="checkout-form">
                <h2>Dirección de Envío</h2>
                
                <form id="shipping-address-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first-name">Nombre</label>
                            <input type="text" id="first-name" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label for="last-name">Apellido</label>
                            <input type="text" id="last-name" name="last_name" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Teléfono</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Dirección</label>
                        <input type="text" id="address" name="address" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">Ciudad</label>
                            <input type="text" id="city" name="city" required>
                        </div>
                        <div class="form-group">
                            <label for="state">Estado</label>
                            <select id="state" name="state" required>
                                <option value="">Selecciona un estado</option>
                                <option value="AGS">Aguascalientes</option>
                                <option value="BC">Baja California</option>
                                <!-- Más estados -->
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="zip">Código Postal</label>
                            <input type="text" id="zip" name="zip" required>
                        </div>
                        <div class="form-group">
                            <label for="country">País</label>
                            <select id="country" name="country" required>
                                <option value="MX">México</option>
                                <!-- Más países -->
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="instructions">Instrucciones especiales</label>
                        <textarea id="instructions" name="instructions" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <input type="checkbox" id="save-address" name="save_address">
                        <label for="save-address">Guardar esta dirección para futuras compras</label>
                    </div>
                    
                    <div class="checkout-navigation">
                        <a href="/carrito" class="btn-back">Volver al carrito</a>
                        <button type="submit" class="btn-next">Continuar a envío</button>
                    </div>
                </form>
            </div>
            
            <div class="order-summary">
                <h2>Resumen de tu Pedido</h2>
                
                <div class="summary-items">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="summary-item">
                            <div class="item-image">
                                <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                                <span class="item-quantity"><?= $item['quantity'] ?></span>
                            </div>
                            <div class="item-details">
                                <div class="item-name"><?= $item['name'] ?></div>
                                <div class="item-variant"><?= $item['color'] ?>, <?= $item['size'] ?></div>
                            </div>
                            <div class="item-price">$<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-totals">
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span>$<?= number_format($subtotal, 2) ?></span>
                    </div>
                    <div class="total-row">
                        <span>Envío</span>
                        <span>Por calcular</span>
                    </div>
                    <div class="total-row">
                        <span>Descuento</span>
                        <span>-$<?= number_format($discount, 2) ?></span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Total estimado</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>