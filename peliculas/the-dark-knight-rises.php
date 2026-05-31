<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | The Dark Knight Rises</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Películas</a>
  
  <h2>The Dark Knight Rises</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/El caballero oscuro return.webp" alt="The Dark Knight Rises">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Christopher Nolan</p>
      <p><strong>Año:</strong> 2012</p>
      <p><strong>Duración:</strong> 165 min</p>
      <p><strong>Género:</strong> Acción, Drama, Superhéroes</p>
      <p><strong>Rating:</strong> 8.4/10</p>

      <h3>Sinopsis</h3>
      <p>Ocho años después de los eventos de The Dark Knight, Batman ha desaparecido y Gotham vive en paz. Pero la llegada de Bane, un terrorista implacable, obliga a Bruce Wayne a retomar el manto del Caballero Oscuro para salvar su ciudad de la destrucción total en un épico final de la trilogía.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Tom Hardy entrenó con un exmiembro de las fuerzas especiales británicas para su papel</li>
        <li>La escena del estadio de fútbol americano utilizó más de 10,000 extras</li>
        <li>Anne Hathaway se preparó durante 4 meses para las escenas de acción como Catwoman</li>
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
