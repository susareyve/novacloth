<?php
require '../Config/novacloth_db.php';
$db = getDB();

try {
    // Obtener contenido de la base de datos
    $stmt = $db->prepare("SELECT * FROM contenido WHERE tipo = 'quienes_somos'");
    $stmt->execute();
    $contenido = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Si no hay contenido, usar valores por defecto
    if (!$contenido) {
        $contenido = [
            'titulo' => '¿Quiénes Somos?',
            'contenido' => 'En NovaCloth somos más que una marca de ropa...',
            'imagen' => 'assets/imagenes/qs.webp'
        ];
    }
} catch (PDOException $e) {
    // Manejar error de base de datos
    $contenido = [
        'titulo' => '¿Quiénes Somos?',
        'contenido' => 'En NovaCloth somos más que una marca de ropa...',
        'imagen' => 'assets/imagenes/qs.webp'
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($contenido['titulo']); ?> | NovaCloth</title>
    <link rel="shortcut icon" href="assets/imagenes/favicon.png" type="image/x-icon">
      <link rel="stylesheet" href="../Acciones/css/style.css">

</head>
<body>
    <!-- Sección Quiénes Somos -->
    <section class="about-section">
        <div class="container">
            <div class="about-header">
                <h1><?php echo htmlspecialchars($contenido['titulo']); ?></h1>
                <p>Fundada en 2010, nuestra tienda nació con la visión de ofrecer moda de calidad a precios accesibles. 
                   Lo que comenzó como un pequeño local se ha convertido en una de las tiendas de moda online más reconocidas del país.</p>
                <p>Nos especializamos en ofrecer las últimas tendencias de moda para hombres y mujeres, con colecciones que 
                   se actualizan mensualmente para garantizar que siempre encuentres lo último en moda.</p>
                <p>Creemos que la moda es una forma de expresión personal y nos esforzamos por ofrecer una amplia variedad de 
                   estilos para satisfacer todos los gustos y ocasiones. Desde ropa casual para el día a día hasta elegantes conjuntos 
                   para eventos especiales, tenemos todo lo que necesitas para verte y sentirte bien.</p>
            </div>
            
            <div class="about-content">
                <div class="about-image">
                    <img src="<?php echo htmlspecialchars($contenido['imagen']); ?>" alt="Equipo NovaCloth">
                </div>
                
                <div class="about-text">
                    <?php

                    // Dividir el contenido en párrafos
                    $parrafos = explode("\n\n", $contenido['contenido']);
                    foreach ($parrafos as $parrafo) {
                        echo '<p>' . nl2br(htmlspecialchars(trim($parrafo))) . '</p>';
                    }
                    ?>
                    
                    <div class="about-values">
                        <h2>Nuestros Valores</h2>
                        <div class="values-grid">
                            <div class="value-card">
                                <div class="value-icon">❤️</div>
                                <h3>Pasión</h3>
                                <p>Amamos lo que hacemos y eso se refleja en cada prenda que creamos.</p>
                            </div>
                            
                            <div class="value-card">
                                <div class="value-icon">✨</div>
                                <h3>Innovación</h3>
                                <p>Buscamos constantemente nuevas formas de mejorar nuestros productos.</p>
                            </div>
                            
                            <div class="value-card">
                                <div class="value-icon">🌱</div>
                                <h3>Sostenibilidad</h3>
                                <p>Nos comprometemos con prácticas responsables con el medio ambiente.</p>
                            </div>
                            
                            <div class="value-card">
                                <div class="value-icon">🤝</div>
                                <h3>Comunidad</h3>
                                <p>Creamos moda que conecta y empodera a las personas.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Sección Equipo -->
    <section class="team-section">
        <div class="container">
            <h2>Conoce a Nuestro Equipo</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="team-img">
                        <img src="imagenes/equipo/1.png" alt="Fundadora">
                    </div>
                    <div class="team-info">
                        <h3>María Rodríguez</h3>
                        <p>Fundadora & Diseñadora Principal</p>
                        <p>Con más de 15 años de experiencia en moda sostenible.</p>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="team-img">
                        <img src="imagenes/equipo/2.png" alt="Co-fundador">
                    </div>
                    <div class="team-info">
                        <h3>Carlos Mendoza</h3>
                        <p>Co-fundador & Director de Operaciones</p>
                        <p>Experto en producción textil y gestión de calidad.</p>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="team-img">
                        <img src="imagenes/equipo/3.png" alt="Diseñadora">
                    </div>
                    <div class="team-info">
                        <h3>Laura González</h3>
                        <p>Diseñadora Senior</p>
                        <p>Especialista en patronaje y nuevas tendencias.</p>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="team-img">
                        <img src="imagenes/equipo/4.png" alt="Marketing">
                    </div>
                    <div class="team-info">
                        <h3>Ana Torres</h3>
                        <p>Directora de Marketing</p>
                        <p>Conecta NovaCloth con nuestra comunidad global.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Sección Misión -->
    <section class="mission-section">
        <div class="container">
            <div class="mission-content">
                <h2>Nuestra Misión</h2>
                <p>En NovaCloth, estamos comprometidos a revolucionar la industria de la moda creando prendas que no 
                   solo te hagan lucir increíble, sino que también respeten el planeta y empoderen a las comunidades. 
                   Creemos que la moda debe ser una expresión de identidad sin comprometer la comodidad o los valores éticos.</p>
                <p>Nos esforzamos cada día para ofrecerte productos de calidad que marquen la diferencia, desde el diseño hasta 
                 la producción, manteniendo siempre nuestro compromiso con la excelencia y la sostenibilidad.</p>
                <a href="tienda.php" class="btn">Descubre Nuestra Colección</a>
            </div>
        </div>
    </section>
    <footer class="footer">
        <div class="container footer-content">
            <div class="link">
                <h3>Contacto</h3>
                <a href="#">Av. Principal #123, Ciudad</a>
                <a href="tel:+123456789">+1 234 567 89</a>
                <a href="mailto:info@tienda.com">info@tienda.com</a>
            </div>
        </div>
        <div class="link">
    <h3>Empresa </h3>
    <ul>
      <li><a href="qs/qs.html"html">Quienes Somos</a></li>
      <li><a href="https://www.google.com.mx/maps/place/Plaza+Las+Am%C3%A9ricas/@19.5115788,-96.8750226,16.89z/data=!4m6!3m5!1s0x85db33cb2716bc5b:0xc2d1835560b016ab!8m2!3d19.5126499!4d-96.8772588!16s%2Fg%2F1hm6bng4y?hl=es&entry=ttu&g_ep=EgoyMDI1MDczMC4wIKXMDSoASAFQAw%3D%3D">Oficinas</a></li>
      <li><a href="view/FormEmpleo.html">Trabaja con nosotros</a></li>
      
      
    </ul>

 <div class="link">
    <h3>Redes Sociales </h3>
    <ul>
      <li><a href="https://www.facebook.com/">Facebook</a></li>
      <li><a href="https://www.tiktok.com/following">Tik tok</a></li>
      <li><a href="https://www.instagram.com/">Instagram</a></li>
      <li><a href="#">Facebook</a></li>
    </ul>
  </div>

  
  </div>
  
  <div class="link">
    <h3>Políticas</h3>
    <ul>
      <a href="politicas/export.html">Política de Privacidad</a>
      <a href="politicas/spolicyNovaCloth.pdf">Política de Seguridad</a>
      <a href="politicas/CCompra_NovaCloth.pdf">Condiciones de Compra</a>
      
    </ul>


    </footer>

   
</body>
 <script>
        // Script para el menú móvil
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('label[for="menu"]');
            const menu = document.getElementById('menu');
            
            menuToggle.addEventListener('click', function() {
                menu.checked = !menu.checked;
            });
            
            // Cerrar menú al hacer clic en un enlace
            const menuLinks = document.querySelectorAll('.navbar a');
            menuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    menu.checked = false;
                });
            });
        });
    </script>
</html>