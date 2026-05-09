<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crear Cuenta — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="<?= SITE_URL ?>views/css/styles.css">
</head>
<body>

<div class="auth-wrap">

  
  <div class="auth-panel">
    <p class="auth-panel__titulo">"Un lugar donde el alma descansa"</p>
    <p class="auth-panel__sub"><?= SITE_NAME ?> · Desde 2010</p>
  </div>

  <!-- Formulario -->
  <div class="auth-form-wrap">
    <div class="auth-form">

      <div class="auth-form__logo">
        <div class="icon">🌴</div>
        <span><?= SITE_NAME ?></span>
      </div>

      <a href="<?= SITE_URL ?>index.php" class="auth-form__back">← Volver al inicio</a>

      <p class="auth-form__eyebrow">Crear Cuenta</p>
      <h2>Registrarse</h2>

      <?php if (isset($_SESSION['errors']['general'])): ?>
        <div class="alerta alerta-error"><?= htmlspecialchars($_SESSION['errors']['general']) ?></div>
        <?php unset($_SESSION['errors']['general']); ?>
      <?php endif; ?>

      <form method="POST" action="<?= SITE_URL ?>index.php?action=registerUser">

        
        <div class="form-fila">
          <div class="form-grupo">
       <label>Tipo Documento</label>

<select name="document_type_id">
    <option value="">Seleccionar</option>

    <?php if (isset($_SESSION['documentTypes'])): ?>
        <?php foreach ($_SESSION['documentTypes'] as $doc): ?>
            <option value="<?= $doc['id'] ?>">
                <?= htmlspecialchars($doc['nombre']) ?>
            </option>
        <?php endforeach; ?>
    <?php endif; ?>

</select>

            <!-- JS -->
            <span id="error-document_type_id" class="form-error"></span>

            <!-- PHP -->
            <?php if (isset($_SESSION['errors']['document_type_id'])): ?>
              <span class="form-error"><?= $_SESSION['errors']['document_type_id'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-grupo">
            <label>Nº Documento</label>
            <input type="text" name="document_number" placeholder="123456789"
                   value="<?= htmlspecialchars($_SESSION['old']['document_number'] ?? '') ?>">

            <!-- JS -->
            <span id="error-document_number" class="form-error"></span>

            <!-- PHP -->
            <?php if (isset($_SESSION['errors']['document_number'])): ?>
              <span class="form-error"><?= $_SESSION['errors']['document_number'] ?></span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Nombre y apellido -->
        <div class="form-fila">
          <div class="form-grupo">
            <label>Nombre</label>
            <input type="text" name="name" placeholder="Carlos"
                   value="<?= htmlspecialchars($_SESSION['old']['name'] ?? '') ?>">

            <!-- JS -->
            <span id="error-name" class="form-error"></span>

            <!-- PHP -->
            <?php if (isset($_SESSION['errors']['name'])): ?>
              <span class="form-error"><?= $_SESSION['errors']['name'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-grupo">
            <label>Apellido</label>
            <input type="text" name="last_name" placeholder="Ramírez"
                   value="<?= htmlspecialchars($_SESSION['old']['last_name'] ?? '') ?>">

            <!-- JS -->
            <span id="error-last_name" class="form-error"></span>

            <!-- PHP -->
            <?php if (isset($_SESSION['errors']['last_name'])): ?>
              <span class="form-error"><?= $_SESSION['errors']['last_name'] ?></span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Teléfono -->
        <div class="form-grupo">
          <label>Teléfono</label>
          <input type="tel" name="phone" placeholder="+57 300 000 0000"
                 value="<?= htmlspecialchars($_SESSION['old']['phone'] ?? '') ?>">

          <!-- JS -->
          <span id="error-phone" class="form-error"></span>

          <!-- PHP -->
          <?php if (isset($_SESSION['errors']['phone'])): ?>
            <span class="form-error"><?= $_SESSION['errors']['phone'] ?></span>
          <?php endif; ?>
        </div>

        <!-- Email -->
        <div class="form-grupo">
          <label>Correo Electrónico</label>
          <input type="email" name="email" placeholder="correo@ejemplo.com"
                 value="<?= htmlspecialchars($_SESSION['old']['email'] ?? '') ?>">

          <!-- JS -->
          <span id="error-email" class="form-error"></span>

          <!-- PHP -->
          <?php if (isset($_SESSION['errors']['email'])): ?>
            <span class="form-error"><?= $_SESSION['errors']['email'] ?></span>
          <?php endif; ?>
        </div>

        <!-- Contraseña -->
        <div class="form-grupo">
          <label>Contraseña</label>
          <input type="password" name="password" placeholder="Mínimo 6 caracteres">
          
          <span id="error-password" class="form-error"></span>

          <div class="form-grupo">
          <label>Confirmar Contraseña</label>
          <input type="password" name="password">

          <!-- JS -->
          <span id="error-password" class="form-error"></span>

          <!-- PHP -->
          <?php if (isset($_SESSION['errors']['password'])): ?>
            <span class="form-error"><?= $_SESSION['errors']['password'] ?></span>
          <?php endif; ?>
        </div>

        <?php unset($_SESSION['errors']); unset($_SESSION['old']); ?>

        <button type="submit" class="btn btn-primary btn-full">Crear Cuenta</button>
      </form>

   <p class="auth-switch">
    ¿Ya tienes cuenta?
    <a href="<?= SITE_URL ?>index.php?action=getFormLoginUser">
        Inicia sesión aquí
    </a>
</p>

    </div>
  </div>
</div>

<script src="<?= SITE_URL ?>views/js/validaciones.js"></script>

</body>
</html>