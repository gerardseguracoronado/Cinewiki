<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Avatar</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link"> Volver a Películas</a>
  
  <h2>Avatar</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Avatar.webp" alt="Avatar">
    </div>
    <div class="info">
      <p><strong> Director:</strong> James Cameron</p>
      <p><strong> Año:</strong> 2009</p>
      <p><strong> Duración:</strong> 162 min</p>
      <p><strong> Género:</strong> Ciencia ficción, Aventura, Fantasía</p>
      <p><strong> Rating:</strong> 8.0/10</p>

      <h3> Sinopsis</h3>
      <p>Jake Sully, un marine paralítico, viaja a Pandora, un exoplaneta habitado por los Na'vi. Se infiltra entre ellos a través de un avatar y descubre una civilización que valora la naturaleza sobre todo. Su misión se complica cuando se enamora de Neytiri.</p>

      <h3> Curiosidades</h3>
      <ul class="curiosities">
        <li>Es la película más taquillera de la historia</li>
        <li>Los efectos especiales tardaron 4 años en desarrollarse</li>
        <li>James Cameron escribió el guion 15 años antes de rodarla</li>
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
