<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | The Crown</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Series</a>
  
  <h2>The Crown</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/The crown.webp" alt="The Crown">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Peter Morgan</p>
      <p><strong>Año:</strong> 2016</p>
      <p><strong>Temporadas:</strong> 6</p>
      <p><strong>Género:</strong> Drama histórico, Biopic</p>
      <p><strong>Rating:</strong> 8.6/10</p>

      <h3>Sinopsis</h3>
      <p>La serie narra la vida de la reina Isabel II desde su boda en 1947 hasta comienzos del siglo XXI. Cada temporada cubre una década, explorando los desafíos personales y políticos de la monarca más longeva de Gran Bretaña, así como los eventos que moldearon la historia del siglo XX.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>El reparto se renueva cada dos temporadas para reflejar el envejecimiento de los personajes</li>
        <li>La producción costó más de 100 millones de dólares por temporada</li>
        <li>La familia real británica nunca ha comentado oficialmente la serie</li>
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
