        </main>
        
        <!-- Pie de página -->
        <footer class="footer">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-col footer-about">
                        <h3>TiendaOnline</h3>
                        <p>Tu destino para la moda más actual y accesible. Ofrecemos las últimas tendencias en ropa y accesorios para toda la familia.</p>
                        <div class="footer-social">
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    
                    <div class="footer-col">
                        <h3>Enlaces rápidos</h3>
                        <ul>
                            <li><a href="/">Inicio</a></li>
                            <li><a href="/quienes-somos.php">Quiénes Somos</a></li>
                            <li><a href="/productos.php">Productos</a></li>
                            <li><a href="/ofertas.php">Ofertas</a></li>
                            <li><a href="/blog.php">Blog</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-col">
                        <h3>Categorías</h3>
                        <ul>
                            <li><a href="/productos.php?categoria=mujer">Ropa de Mujer</a></li>
                            <li><a href="/productos.php?categoria=hombre">Ropa de Hombre</a></li>
                            <li><a href="/productos.php?categoria=niños">Ropa de Niños</a></li>
                            <li><a href="/productos.php?categoria=accesorios">Accesorios</a></li>
                            <li><a href="/ofertas.php">Ofertas Especiales</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-col footer-contact">
                        <h3>Contacto</h3>
                        <ul>
                            <li><i class="fas fa-map-marker-alt"></i> Av. Principal 123, Ciudad, País</li>
                            <li><i class="fas fa-phone"></i> +1 (123) 456-7890</li>
                            <li><i class="fas fa-envelope"></i> info@tiendaonline.com</li>
                            <li><i class="fas fa-clock"></i> Lunes a Sábado: 9:00 - 20:00</li>
                        </ul>
                    </div>
                </div>
                
                <div class="footer-bottom">
                    <div class="footer-payment">
                        <i class="fab fa-cc-visa" title="Visa"></i>
                        <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                        <i class="fab fa-cc-amex" title="American Express"></i>
                        <i class="fab fa-cc-paypal" title="PayPal"></i>
                        <i class="fab fa-cc-apple-pay" title="Apple Pay"></i>
                    </div>
                    
                    <div class="footer-copyright">
                        <p>&copy; <?= date('Y') ?> TiendaOnline. Todos los derechos reservados.</p>
                        <div class="footer-links">
                            <a href="/terminos.php">Términos y Condiciones</a>
                            <a href="/politica-privacidad.php">Política de Privacidad</a>
                            <a href="/politica-cookies.php">Política de Cookies</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        
        <!-- Botón de ir arriba -->
        <button id="backToTop" class="back-to-top" aria-label="Volver arriba">
            <i class="fas fa-arrow-up"></i>
        </button>
        
        <!-- Scripts principales -->
        <script src="/assets/js/main.js"></script>
        
        <!-- Scripts específicos de página -->
        <?php if (isset($pageScripts)): ?>
            <?php foreach ($pageScripts as $script): ?>
                <script src="<?= $script ?>"></script>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <!-- Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'G-XXXXXXXXXX');
        </script>
    </body>
</html>