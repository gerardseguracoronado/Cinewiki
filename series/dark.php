<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Dark</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link">Volver a Series</a>
  
  <h2>Dark</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/DARK.webp" alt="Dark">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Baran bo Odar, Jantje Friese</p>
      <p><strong>Ano:</strong> 2017 - 2020</p>
      <p><strong>Temporadas:</strong> 3</p>
      <p><strong>Episodios:</strong> 26</p>
      <p><strong>Genero:</strong> Ciencia ficcion, Suspenso, Drama</p>
      <p><strong>Rating:</strong> 8.7/10</p>

      <h3>Sinopsis</h3>
      <p>La desaparicion de dos ninos en el pueblo aleman de Winden revela secretos familiares, viajes en el tiempo y realidades alternativas que abarcan cuatro generaciones. Una historia compleja donde el pasado, presente y futuro estan conectados.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Primera serie original alemana de Netflix</li>
        <li>La historia esta planificada desde el principio para 3 temporadas</li>
        <li>Cada temporada cubre un periodo de tiempo diferente</li>
      </ul>

      <button onclick="like()" class="like-btn">Me gusta</button>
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
