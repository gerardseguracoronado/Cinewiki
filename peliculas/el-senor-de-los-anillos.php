<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | El Senor de los Anillos</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link">Volver a Peliculas</a>
  
  <h2>El Senor de los Anillos: La Comunidad del Anillo</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/El señor de los anillos.webp" alt="El Señor de los Anillos">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Peter Jackson</p>
      <p><strong>Ano:</strong> 2001</p>
      <p><strong>Duracion:</strong> 178 min</p>
      <p><strong>Genero:</strong> Fantasia, Aventura, Drama</p>
      <p><strong>Rating:</strong> 8.8/10</p>

      <h3>Sinopsis</h3>
      <p>Frodo Bolson, un humilde hobbit, hereda el Anillo Unico, un artefacto de poder malvado que el senor oscuro Sauron necesita para conquistar la Tierra Media. Frodo emprende un viaje para destruirlo en el fuego del Monte del Destino.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Se filmo en Nueva Zelanda durante 15 meses</li>
        <li>Gano 4 Oscars incluyendo Mejor Fotografia</li>
        <li>El reparto coreografio sus propias peleas</li>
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
