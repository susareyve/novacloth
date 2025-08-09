<?php
$title = "Iniciar Sesión - NovaCloth";
include_once __DIR__ . '/../includes/head.php';
?>

<main class="auth-page">
    <div class="auth-container">
        <div class="auth-form">
            <h1>Iniciar Sesión</h1>
            
            <form id="login-form" method="POST" action="/auth/login">
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="password-input">
                        <input type="password" id="password" name="password" required>
                        <button type="button" class="toggle-password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <a href="/auth/forgot-password" class="forgot-password">¿Olvidaste tu contraseña?</a>
                </div>
                
                <div class="form-group remember">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Recordar mi sesión</label>
                </div>
                
                <button type="submit" class="btn-login">Iniciar Sesión</button>
                
                <div class="social-login">
                    <p>O inicia sesión con</p>
                    <div class="social-buttons">
                        <button type="button" class="btn-facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </button>
                        <button type="button" class="btn-google">
                            <i class="fab fa-google"></i> Google
                        </button>
                    </div>
                </div>
                
                <div class="register-link">
                    ¿No tienes cuenta? <a href="/auth/register">Regístrate aquí</a>
                </div>
            </form>
        </div>
        
        <div class="auth-image" style="background-image: url('/assets/imagenes/auth-bg.jpg');">
            <div class="auth-promo">
                <h2>Bienvenido a NovaCloth</h2>
                <p>Descubre nuestra colección exclusiva y disfruta de una experiencia de compra única</p>
            </div>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>