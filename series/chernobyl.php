<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Chernobyl</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Series</a>
  
  <h2>Chernobyl</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Chernobyl.webp" alt="Chernobyl">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Craig Mazin</p>
      <p><strong>Año:</strong> 2019</p>
      <p><strong>Temporadas:</strong> 1</p>
      <p><strong>Género:</strong> Drama histórico, Suspenso</p>
      <p><strong>Rating:</strong> 9.4/10</p>

      <h3>Sinopsis</h3>
      <p>En abril de 1986, la explosión del reactor nuclear de Chernóbil desata la mayor catástrofe nuclear de la historia. La serie sigue a los científicos, bomberos y políticos que lucharon por contener el desastre mientras el régimen soviético intentaba ocultar la verdad al mundo.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>La serie tuvo que trabajar con asesores nucleares para garantizar la precisión científica</li>
        <li>Los niveles de radiación se representaron con luces y sonidos específicos</li>
        <li>Ganó 10 premios Emmy, incluyendo Mejor Serie Limitada</li>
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
