<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | The Matrix</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link"> Volver a Películas</a>
  
  <h2>The Matrix</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Matrix.webp" alt="The Matrix">
    </div>
    <div class="info">
      <p><strong> Directores:</strong> Lana y Lilly Wachowski</p>
      <p><strong> Año:</strong> 1999</p>
      <p><strong> Duración:</strong> 136 min</p>
      <p><strong> Género:</strong> Ciencia ficción, Acción, Thriller</p>
      <p><strong> Rating:</strong> 9.0/10</p>

      <h3> Sinopsis</h3>
      <p>Neo descubre que el mundo que conoce es una simulación digital llamada "Matrix". Junto a Morfeo y Trinity, deberá elegir entre la verdad que le ofrece la píldora roja o la ignorancia de la azul. Una batalla épica entre humanos y máquinas que cambiará su percepción de la realidad para siempre.</p>

      <h3> Curiosidades</h3>
      <ul class="curiosities">
        <li>Keanu Reeves aprendió todas las artes marciales en 6 meses de entrenamiento</li>
        <li>El efecto "bullet time" revolucionó los efectos visuales</li>
        <li>La filosofía del film se basa en Descartes y Baudrillard</li>
      </ul>

      <button onclick="like()" class="like-btn"> Me gusta</button>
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
