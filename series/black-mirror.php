<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Black Mirror</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Series</a>
  
  <h2>Black Mirror</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Black Mirror.webp" alt="Black Mirror">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Charlie Brooker</p>
      <p><strong>Año:</strong> 2011</p>
      <p><strong>Temporadas:</strong> 6</p>
      <p><strong>Género:</strong> Ciencia ficción, Thriller, Antología</p>
      <p><strong>Rating:</strong> 8.7/10</p>

      <h3>Sinopsis</h3>
      <p>Cada episodio de esta serie antológica presenta una historia independiente que explora el lado oscuro de la tecnología y su impacto en la sociedad. Desde redes sociales mortales hasta inteligencias artificiales que trascienden la muerte, Black Mirror muestra un futuro inquietantemente cercano.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>El título hace referencia a la pantalla negra de un dispositivo electrónico apagado</li>
        <li>"San Junipero" ganó dos premios Emmy, algo inusual para un episodio independiente</li>
        <li>Netflix compró los derechos tras los primeros 2 episodios en Channel 4</li>
      </ul>

      <button onclick="like()" class="like-btn">♥ Me gusta</button>
      <p id="likes">0 likes</p>
    </div>
  </div>
</main>

<footer>
  <p>&copy; 2026 CineWiki</p>
</footer>

<script>
let contador = 0;
function like() {
  contador++;
  document.getElementById("likes").innerText = contador + " likes";
}
</script>

</body>
</html>
