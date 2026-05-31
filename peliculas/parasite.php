<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Parasite</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Películas</a>
  
  <h2>Parasite</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Parasitos.webp" alt="Parasite">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Bong Joon-ho</p>
      <p><strong>Año:</strong> 2019</p>
      <p><strong>Duración:</strong> 132 min</p>
      <p><strong>Género:</strong> Drama, Thriller, Comedia negra</p>
      <p><strong>Rating:</strong> 8.5/10</p>

      <h3>Sinopsis</h3>
      <p>La familia Kim, que vive en la pobreza, ve una oportunidad cuando el hijo consigue trabajo como profesor de inglés en una familia adinerada. Uno a uno, los Kim se infiltran en la vida de los Park, pero los secretos y las mentiras desencadenan una serie de eventos inesperados y devastadores.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Primera película de habla no inglesa en ganar el Oscar a Mejor Película</li>
        <li>La escalera del semisótano de los Kim se construyó en un estudio de sonido</li>
        <li>Bong Joon-ho dijo que el título simboliza cómo todos somos parásitos de alguna manera</li>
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
