<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Peaky Blinders</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Series</a>
  
  <h2>Peaky Blinders</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Peaky Blinders.webp" alt="Peaky Blinders">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Steven Knight</p>
      <p><strong>Año:</strong> 2013</p>
      <p><strong>Temporadas:</strong> 6</p>
      <p><strong>Género:</strong> Drama histórico, Crimen</p>
      <p><strong>Rating:</strong> 8.8/10</p>

      <h3>Sinopsis</h3>
      <p>En el Birmingham de 1919, la familia Shelby dirige una banda criminal conocida como los Peaky Blinders. Thomas Shelby, el ambicioso líder del clan, lucha por expandir su imperio mientras lidia con la ley, rivales y su propio pasado marcado por la Primera Guerra Mundial.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Cillian Murphy se preparó durante meses con un coach de acentos para el acento de Birmingham</li>
        <li>Las navajas de afeitar en las gorras eran un detalle histórico real de la época</li>
        <li>Tom Hardy aceptó su papel sin leer el guion, solo por la reputación de la serie</li>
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
