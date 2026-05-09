<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= SITE_NAME ?></title>
  <link rel="stylesheet" href="<?= SITE_URL ?>views/css/styles.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="navbar__brand">
    <div class="navbar__icon">🌴</div>
    <span><?= SITE_NAME ?></span>
  </div>

  <ul class="navbar__links">
    <li><a href="#inicio">Inicio</a></li>
    <li><a href="#habitaciones">Habitaciones</a></li>
    <li><a href="#servicios">Servicios</a></li>
    <li><a href="#contacto">Contacto</a></li>
  </ul>

  <div class="navbar__btns">
    <?php if (isset($_SESSION['user'])): ?>
      <span style="font-size:.85rem;color:#6b7280;align-self:center">
        Hola, <?= htmlspecialchars($_SESSION['user']['name']) ?>
      </span>
    <?php else: ?>
      <a href="<?= SITE_URL ?>index.php?action=getFormRegisterUser" class="btn btn-outline">Registrarse</a>
      <a href="<?= SITE_URL ?>index.php?action=getFormRegisterUser" class="btn btn-primary">Reservar</a>
    <?php endif; ?>
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="inicio">
  <div class="hero__left">
    <span class="hero__tag">✦ Bienvenido</span>
    <h1 class="hero__title">
      Tu <em>paraíso</em><br>te está<br>esperando
    </h1>
    <p class="hero__desc">
      Relájate en un ambiente único donde la naturaleza, el confort
      y el servicio de lujo se unen para crear momentos inolvidables.
    </p>
    <div class="hero__cta">
      <a href="#habitaciones" class="btn btn-primary">Ver habitaciones</a>
      <a href="<?= SITE_URL ?>index.php?action=getFormRegisterUser" class="btn btn-outline">Crear cuenta</a>
    </div>
  </div>

  <div class="hero__right">
    <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1200&q=80"
         alt="Hotel Paraíso">
    <div class="hero__badge">
      <div class="badge__stars">★★★★★</div>
      <div class="badge__text">
        <strong>4.9 / 5.0</strong>
        <span>+1200 reseñas</span>
      </div>
    </div>
  </div>
</section>

<!-- HABITACIONES -->
<section class="seccion" id="habitaciones">
  <div class="sec-cabecera">
    <p class="tag">Alojamiento</p>
    <h2>Nuestras Habitaciones</h2>
    <p>Cada espacio diseñado para que descanses como mereces.</p>
  </div>

  <div class="hab-grid">
    <div class="hab-card">
      <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80"
           alt="Habitación Sencilla">
      <div class="hab-card__body">
        <p class="hab-card__tipo">Estándar</p>
        <h3 class="hab-card__nombre">Habitación Sencilla</h3>
        <p class="hab-card__precio">desde <strong>$120</strong> / noche</p>
      </div>
    </div>

    <div class="hab-card">
      <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80"
           alt="Suite Deluxe">
      <div class="hab-card__body">
        <p class="hab-card__tipo">Premium</p>
        <h3 class="hab-card__nombre">Suite Deluxe</h3>
        <p class="hab-card__precio">desde <strong>$240</strong> / noche</p>
      </div>
    </div>

    <div class="hab-card">
      <img src="https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80"
           alt="Suite Familiar">
      <div class="hab-card__body">
        <p class="hab-card__tipo">Familiar</p>
        <h3 class="hab-card__nombre">Suite Familiar</h3>
        <p class="hab-card__precio">desde <strong>$320</strong> / noche</p>
      </div>
    </div>
  </div>
</section>

<!-- SERVICIOS -->
<section class="seccion fondo2" id="servicios">
  <div class="sec-cabecera">
    <p class="tag">Lo que ofrecemos</p>
    <h2 style="color:white">Servicios Incluidos</h2>
    <p>Todo lo que necesitas para una estadía perfecta.</p>
  </div>

  <div class="serv-grid">
    <div class="serv-item">
      <div class="serv-item__icon">🏊</div>
      <h4 class="serv-item__nombre">Piscina</h4>
      <p class="serv-item__desc">Piscina infinita con vista al jardín tropical</p>
    </div>
    <div class="serv-item">
      <div class="serv-item__icon">🍽️</div>
      <h4 class="serv-item__nombre">Restaurante</h4>
      <p class="serv-item__desc">Cocina local e internacional todos los días</p>
    </div>
    <div class="serv-item">
      <div class="serv-item__icon">💆</div>
      <h4 class="serv-item__nombre">Spa</h4>
      <p class="serv-item__desc">Masajes y tratamientos de relajación</p>
    </div>
    <div class="serv-item">
      <div class="serv-item__icon">📶</div>
      <h4 class="serv-item__nombre">WiFi Gratis</h4>
      <p class="serv-item__desc">Conexión de alta velocidad en todo el hotel</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer" id="contacto">
  <div class="footer__brand">🌴 <?= SITE_NAME ?></div>
  <p class="footer__copy">contacto@hotelparaiso.com &nbsp;·&nbsp; +57 300 000 0000</p>
  <p class="footer__copy">© <?= date('Y') ?> Todos los derechos reservados.</p>
</footer>

<?php if (isset($_SESSION['success'])): ?>
  <div style="position:fixed;bottom:1.5rem;right:1.5rem;background:#16a34a;color:white;
              padding:1rem 1.5rem;border-radius:8px;font-size:.9rem;box-shadow:0 4px 16px rgba(0,0,0,0.2)">
    ✓ <?= htmlspecialchars($_SESSION['success']) ?>
  </div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

</body>
</html>
