<?php $base = ''; include("nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Peliculas y Series</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include("nav-html.php"); ?>

  <section class="hero">
    <div>
      <h2>Tu comunidad de cine y series</h2>
      <p>Descubre información detallada, curiosidades,sobre tus películas y series favoritas.</p>
      <a href="Wiki.php" class="btn-explorar">Explorar</a>
      <?php if(!$usuario): ?>
      <div class="hero-auth">
        <a href="login.php" class="btn-hero-login">Iniciar sesión</a>
        <a href="registro.php" class="btn-hero-register">Registrarse</a>
      </div>
      <?php endif; ?>
    </div>
    <a href="peliculas/matrix.php" class="card featured-card">
      <div class="fc-img" style="background-image:url(img/Matrix.webp);background-size:cover;background-position:center;"></div>
      <div class="fc-body">
        <span class="fc-label">Obra destacada</span>
        <h3>The Matrix</h3>
        <span class="card-link">Ver fichca →</span>
      </div>
    </a>
  </section>

  <section class="home-cards">
    <div class="card">
      <h3>Wiki</h3>
      <p>Información completa sobre películas y series: reparto, trama, datos técnicos y curiosidades.</p>
      <a href="Wiki.php">Ir a la Wiki</a>
    </div>

    <div class="card">
      <h3>Foro</h3>
      <p>Debate teorías, finales, opiniones y recomendaciones con otros fans.</p>
      <a href="Foro.php">Ir al Foro</a>
    </div>

    <div class="card">
      <h3>Contacto</h3>
      <p>¿Tienes sugerencias o preguntas? Escríbenos y te responderemos a la brevedad.</p>
      <a href="contacto.php">Ir a Contacto</a>
    </div>
  </section>

  <footer>
    <p>© 2026 CineWiki · Películas y Series</p>
  </footer>
</body>
</html>
