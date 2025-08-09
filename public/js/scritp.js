
<?php
// index.php - Punto de entrada principal

// Configuración de entorno
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Definir constantes
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('UPLOADS_PATH', BASE_PATH . '/uploads');
define('ADMIN_PATH', BASE_PATH . '/admin');

// Cargar configuración
require_once APP_PATH . '/config/constantes.php';
require_once APP_PATH . '/includes/funciones.php';

// Manejar la solicitud
try {
    // Obtener la ruta solicitada
    $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $requestMethod = $_SERVER['REQUEST_METHOD'];
    
    // Eliminar la base de la URL si es necesario
    $basePath = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
    $path = substr($requestPath, strlen($basePath)) ?: '/';
    
    // Enrutamiento
    switch ($path) {
        // Páginas principales
        case '/':
            require APP_PATH . '/controllers/HomeController.php';
            $controller = new HomeController();
            $controller->index();
            break;
            
        case '/productos':
            require APP_PATH . '/controllers/ProductController.php';
            $controller = new ProductController();
            
            if ($requestMethod === 'GET') {
                $controller->index();
            } elseif ($requestMethod === 'POST') {
                // Filtros de búsqueda
                $controller->buscar($_POST);
            }
            break;
            
        case '/carrito':
            require APP_PATH . '/controllers/CartController.php';
            $controller = new CartController();
            
            if ($requestMethod === 'GET') {
                $controller->verCarrito();
            } elseif ($requestMethod === 'POST') {
                // Añadir al carrito
                $controller->agregarProducto($_POST);
            }
            break;
            
        case '/checkout':
            require APP_PATH . '/controllers/CheckoutController.php';
            $controller = new CheckoutController();
            
            if ($requestMethod === 'GET') {
                $controller->mostrarCheckout();
            } elseif ($requestMethod === 'POST') {
                $controller->procesarPago($_POST);
            }
            break;
            
        case '/registro':
            require APP_PATH . '/controllers/AuthController.php';
            $controller = new AuthController();
            
            if ($requestMethod === 'GET') {
                $controller->mostrarRegistro();
            } elseif ($requestMethod === 'POST') {
                $controller->registrarUsuario($_POST);
            }
            break;
            
        case '/login':
            require APP_PATH . '/controllers/AuthController.php';
            $controller = new AuthController();
            
            if ($requestMethod === 'GET') {
                $controller->mostrarLogin();
            } elseif ($requestMethod === 'POST') {
                $controller->iniciarSesion($_POST);
            }
            break;
            
        case '/logout':
            require APP_PATH . '/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->cerrarSesion();
            break;
            
        case '/quienes-somos':
            require APP_PATH . '/controllers/PageController.php';
            $controller = new PageController();
            $controller->quienesSomos();
            break;
            
        case '/contacto':
            require APP_PATH . '/controllers/ContactController.php';
            $controller = new ContactController();
            
            if ($requestMethod === 'GET') {
                $controller->mostrarFormulario();
            } elseif ($requestMethod === 'POST') {
                $controller->enviarMensaje($_POST);
            }
            break;
            
        // Rutas de API
        case '/api/carrito/agregar':
            if ($requestMethod === 'POST') {
                require APP_PATH . '/controllers/CartController.php';
                $controller = new CartController();
                $controller->agregarProductoAPI();
            }
            break;
            
        case '/api/buscar':
            if ($requestMethod === 'GET') {
                require APP_PATH . '/controllers/ProductController.php';
                $controller = new ProductController();
                $controller->buscarAPI($_GET);
            }
            break;
            
        // Rutas de administración
        case '/admin':
            header('Location: /admin/dashboard');
            exit;
            
        case preg_match('/^\/admin\/.*$/', $path) ? true : false:
            // Verificar autenticación de administrador
            if (!isset($_SESSION['admin_id'])) {
                header('Location: /admin/login');
                exit;
            }
            
            // Enrutamiento de admin
            $adminPath = str_replace('/admin', '', $path);
            
            switch ($adminPath) {
                case '/dashboard':
                    require ADMIN_PATH . '/controllers/DashboardController.php';
                    $controller = new DashboardController();
                    $controller->index();
                    break;
                    
                case '/productos':
                    require ADMIN_PATH . '/controllers/AdminProductController.php';
                    $controller = new AdminProductController();
                    
                    if ($requestMethod === 'GET') {
                        $controller->listarProductos();
                    } elseif ($requestMethod === 'POST') {
                        $controller->crearProducto($_POST, $_FILES);
                    }
                    break;
                    
                case '/productos/editar':
                    if ($requestMethod === 'POST') {
                        require ADMIN_PATH . '/controllers/AdminProductController.php';
                        $controller = new AdminProductController();
                        $controller->actualizarProducto($_POST, $_FILES);
                    }
                    break;
                    
                case '/pedidos':
                    require ADMIN_PATH . '/controllers/OrderController.php';
                    $controller = new OrderController();
                    $controller->listarPedidos();
                    break;
                    
                case '/usuarios':
                    require ADMIN_PATH . '/controllers/UserController.php';
                    $controller = new UserController();
                    $controller->listarUsuarios();
                    break;
                    
                case '/configuracion':
                    require ADMIN_PATH . '/controllers/SettingsController.php';
                    $controller = new SettingsController();
                    
                    if ($requestMethod === 'GET') {
                        $controller->mostrarConfiguracion();
                    } elseif ($requestMethod === 'POST') {
                        $controller->actualizarConfiguracion($_POST);
                    }
                    break;
                    
                case '/login':
                    require ADMIN_PATH . '/controllers/AuthController.php';
                    $controller = new AuthController();
                    
                    if ($requestMethod === 'GET') {
                        $controller->mostrarLogin();
                    } elseif ($requestMethod === 'POST') {
                        $controller->iniciarSesion($_POST);
                    }
                    break;
                    
                case '/logout':
                    require ADMIN_PATH . '/controllers/AuthController.php';
                    $controller = new AuthController();
                    $controller->cerrarSesion();
                    break;
                    
                default:
                    header('HTTP/1.1 404 Not Found');
                    require ADMIN_PATH . '/views/404.php';
                    break;
            }
            break;
            
        // Rutas dinámicas
        case preg_match('/^\/producto\/([a-z0-9-]+)$/', $path, $matches) ? true : false:
            require APP_PATH . '/controllers/ProductController.php';
            $controller = new ProductController();
            $slug = $matches[1];
            $controller->verProducto($slug);
            break;
            
        case preg_match('/^\/categoria\/([a-z0-9-]+)$/', $path, $matches) ? true : false:
            require APP_PATH . '/controllers/CategoryController.php';
            $controller = new CategoryController();
            $slug = $matches[1];
            $controller->verProductosPorCategoria($slug);
            break;
            
        // Página no encontrada
        default:
            header('HTTP/1.1 404 Not Found');
            require APP_PATH . '/views/404.php';
            break;
    }
} catch (Exception $e) {
    // Manejo de errores
    error_log("Error en index.php: " . $e->getMessage());
    
    if (ENVIRONMENT === 'development') {
        die("Error: " . $e->getMessage());
    } else {
        header('HTTP/1.1 500 Internal Server Error');
        require APP_PATH . '/views/500.php';
    }
}