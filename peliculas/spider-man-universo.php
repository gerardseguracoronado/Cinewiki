<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Spider-Man Un Nuevo Universo</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link">Volver a Peliculas</a>
  
  <h2>Spider-Man: Un Nuevo Universo</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Spider-Man.webp" alt="Spider-Man: Un Nuevo Universo">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Bob Persichetti, Peter Ramsey, Rodney Rothman</p>
      <p><strong>Ano:</strong> 2018</p>
      <p><strong>Duracion:</strong> 117 min</p>
      <p><strong>Genero:</strong> Animacion, Accion, Ciencia ficcion</p>
      <p><strong>Rating:</strong> 8.4/10</p>

      <h3>Sinopsis</h3>
      <p>Miles Morales, un adolescente de Brooklyn, es mordido por una arana radiactiva y adquiere habilidades aranideas. Pero descubre que no es el unico Spider-Man cuando otros araniazos de dimensiones alternativas aparecen en su mundo.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Gano el Oscar a Mejor Pelicula Animada 2019</li>
        <li>Su estilo visual combina animacion 2D y 3D</li>
        <li>La banda sonora incluye a Post Malone, Swae Lee y XXXTentacion</li>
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
