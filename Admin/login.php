<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inicio de Sesión - NovaCloth</title>
    <link rel="shortcut icon" href="formulario/favicon.png" type="Imagen/x-icon">
    <link rel="stylesheet" href="css/stylefor.css">
</head>
<body>

<div class="container">
  <h2 id="form-title">Iniciar Sesión</h2>
  <form id="login-form">
    <input type="email" id="email" placeholder="Correo" required />
    <input type="password" id="password" placeholder="Contraseña" required />
    <button type="submit">Entrar</button>
  </form>

  <form id="register-form" style="display: none;">
    <input type="text" id="newUser" placeholder="Nombre de usuario" required />
    <input type="email" id="newEmail" placeholder="Correo" required />
    <input type="password" id="newPassword" placeholder="Contraseña" required />
    <button type="submit">Registrarse</button>
  </form>

  <div class="switch" onclick="toggleForms()">¿No tienes cuenta? Regístrate</div>
</div>
<script>
     src="js/scritp1.js"
</script>

</body>
</html>
