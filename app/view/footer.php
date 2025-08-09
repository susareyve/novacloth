        </main>
        
        <!-- Pie de página -->
        <footer class="footer">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-col footer-about">
                        <h3>TiendaOnline</h3>
                        <p>Tu destino para la moda más actual y accesible. Ofrecemos las últimas tendencias en ropa y accesorios para toda la familia.</p>
                        <div class="footer-social">
                            <a href="//www.facebook.com/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                             <a href="https://www.tiktok.com/following" aria-label="Tik Tok"><i class="fab fa-instagram"></i></a>
                             <a href="https://www.google.com.mx/maps/place/Plaza+Las+Am%C3%A9ricas/@19.5115788,-96.8750226,16.89z/data=!4m6!3m5!1s0x85db33cb2716bc5b:0xc2d1835560b016ab!8m2!3d19.5126499!4d-96.8772588!16s%2Fg%2F1hm6bng4y?hl=es&entry=ttu&g_ep=EgoyMDI1MDczMC4wIKXMDSoASAFQAw%3D%3D">Oficinas</a>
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
                        <p>&copy; <?= date('Y') ?> Novacloth. Todos los derechos reservados.</p>
                        <div class="footer-links">
                            <a href="politicas/CCompara_novaCloth.pdf">Términos y Condiciones</a>
                            <a href="politicas/Sp.php">Política de Privacidad</a>
                            <a href="politicas/export.html">Política de Cookies</a>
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
       <!-- Scripts principales -->
<script src="/assets/js/main.js"></script>

<!-- Scripts específicos de página -->
<?php if (basename($_SERVER['PHP_SELF']) === 'carrito.php'): ?>
    <script src="/assets/js/cart.js"></script>
<?php endif; ?>

<?php if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false): ?>
    <script src="/assets/js/admin.js"></script>
    
    <!-- Dependencias para admin -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
<?php endif; ?>
    </body>
</html>