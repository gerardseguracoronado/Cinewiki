<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Inception</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link">Volver a Peliculas</a>
  
  <h2>Inception</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Incieption.webp" alt="Inception">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Christopher Nolan</p>
      <p><strong>Ano:</strong> 2010</p>
      <p><strong>Duracion:</strong> 148 min</p>
      <p><strong>Genero:</strong> Ciencia ficcion, Accion, Thriller</p>
      <p><strong>Rating:</strong> 8.8/10</p>

      <h3>Sinopsis</h3>
      <p>Dom Cobb es un ladron especializado en robar secretos del subconsciente de las personas a traves de los suenos. Su habilidad lo ha convertido en un fugitivo, pero recibe una oportunidad para redimirse: realizar el robo inverso, plantar una idea en la mente de alguien.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Los efectos visuales ganaron el Oscar sin usar CGI en las escenas de</li>
        <li>Hans Zimmer compuso la banda sonora usando el tema "Non, je ne regrette rien"</li>
        <li>El peon giratorio al final sigue siendo uno de los mayores debates del cine</li>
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
