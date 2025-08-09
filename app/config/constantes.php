<?php
// config/constantes.php

// 1. Configuración del entorno
define('ENVIRONMENT', 'development'); // 'development' o 'production'

// 2. Configuración de base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'tienda_online');
define('DB_USER', 'tienda_user');
define('DB_PASS', 'TuContraseñaSegura123!');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATION', 'utf8mb4_unicode_ci');
define('DB_PREFIX', 'to_'); // Prefijo para tablas

// 3. Configuración de la aplicación
define('SITE_NAME', 'Tienda Online');
define('SITE_URL', 'https://www.tutienda.com');
define('BASE_PATH', dirname(__DIR__)); // Ruta base del proyecto
define('ADMIN_EMAIL', 'admin@tutienda.com');
define('SUPPORT_EMAIL', 'soporte@tutienda.com');
define('SALES_EMAIL', 'ventas@tutienda.com');
define('DEFAULT_TIMEZONE', 'Europe/Madrid');

// 4. Configuración de rutas
define('UPLOADS_DIR', BASE_PATH . '/public/uploads');
define('PRODUCT_IMAGES_DIR', UPLOADS_DIR . '/productos');
define('USER_AVATARS_DIR', UPLOADS_DIR . '/avatars');
define('CV_UPLOADS_DIR', UPLOADS_DIR . '/cvs');
define('LOG_DIR', BASE_PATH . '/logs');

// 5. Configuración de seguridad
define('SESSION_NAME', 'TIENDA_SESSION');
define('SESSION_LIFETIME', 86400); // 1 día en segundos
define('CSRF_TOKEN_NAME', 'csrf_token');
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_BLOCK_TIME', 900); // 15 minutos en segundos
define('PASSWORD_RESET_EXPIRY', 3600); // 1 hora en segundos

// 6. Configuración de pagos
define('STRIPE_PUBLIC_KEY', 'pk_test_51L...');
define('STRIPE_SECRET_KEY', 'sk_test_51L...');
define('PAYPAL_CLIENT_ID', 'Ae...');
define('PAYPAL_SECRET', 'E...');
define('CURRENCY', 'EUR');
define('TAX_RATE', 0.21); // IVA 21%

// 7. Configuración de envíos
define('FREE_SHIPPING_MIN', 50.00); // Envío gratis a partir de 50€
define('STANDARD_SHIPPING_COST', 4.95);
define('EXPRESS_SHIPPING_COST', 9.95);

// 8. Configuración de correo electrónico
define('SMTP_HOST', 'smtp.tutienda.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'no-reply@tutienda.com');
define('SMTP_PASS', 'ContraseñaSMTP123');
define('SMTP_SECURE', 'tls'); // 'tls' o 'ssl'
define('EMAIL_FROM', 'no-reply@tutienda.com');
define('EMAIL_FROM_NAME', SITE_NAME);

// 9. Configuración de API
define('GOOGLE_MAPS_API_KEY', 'AIzaSy...');
define('RECAPTCHA_SITE_KEY', '6L...');
define('RECAPTCHA_SECRET_KEY', '6L...');

// 10. Límites y configuraciones varias
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('PRODUCTS_PER_PAGE', 12);
define('RELATED_PRODUCTS_LIMIT', 4);
define('MAX_CART_ITEMS', 20);
define('MAX_FAVORITES', 50);
define('MAX_COMMENTS_PER_DAY', 5);
define('MAX_SEARCH_RESULTS', 50);

// 11. Configuración de caché
define('CACHE_ENABLED', true);
define('CACHE_DIR', BASE_PATH . '/cache');
define('CACHE_LIFETIME', 3600); // 1 hora en segundos

// 12. Configuración de mantenimiento
define('MAINTENANCE_MODE', false);
define('MAINTENANCE_ALLOWED_IPS', ['192.168.1.1', '127.0.0.1']);

// 13. Configuración de moneda
define('CURRENCY_SYMBOL', '€');
define('CURRENCY_FORMAT', 'es_ES.UTF-8');

// 14. Configuración de analytics
define('GA_TRACKING_ID', 'UA-XXXXX-Y');
define('FACEBOOK_PIXEL_ID', 'XXXXXXXXXXXXX');

// 15. Configuración de redes sociales
define('FACEBOOK_URL', 'https://facebook.com/tutienda');
define('INSTAGRAM_URL', 'https://instagram.com/tutienda');
define('TWITTER_URL', 'https://twitter.com/tutienda');
define('PINTEREST_URL', 'https://pinterest.com/tutienda');
define('YOUTUBE_URL', 'https://youtube.com/tutienda');

// 16. Configuración para desarrollo
if (ENVIRONMENT === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    define('DEBUG_MODE', true);
    define('CACHE_ENABLED', false);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
    define('DEBUG_MODE', false);
}

// Establecer zona horaria
date_default_timezone_set(DEFAULT_TIMEZONE);

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path' => '/',
        'domain' => parse_url(SITE_URL, PHP_URL_HOST),
        'secure' => (parse_url(SITE_URL, PHP_URL_SCHEME) === 'https'),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}