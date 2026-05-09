<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="<?= SITE_URL ?>views/css/login.css">
</head>

<body>

<div class="auth-container">

 
  <div class="auth-image"></div>


  <div class="auth-form">

    <div class="form-box">

      <h2>Iniciar Sesión</h2>

      <?php if (isset($_SESSION['errors']['general'])): ?>
        <div class="error">
          <?= $_SESSION['errors']['general'] ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?= SITE_URL ?>index.php?action=loginUser">

        <label>Correo Electrónico</label>
        <input type="email" name="email" placeholder="correo@gmail.com">

        <label>Contraseña</label>
        <input type="password" name="password" placeholder="********">

        <button type="submit">Ingresar</button>

      </form>

      <div class="extra">
        <p>¿No tienes cuenta?</p>
        <a href="<?= SITE_URL ?>index.php?action=getFormRegisterUser">
          Crear cuenta
        </a>
      </div>

    </div>

  </div>

</div>

</body>
</html>