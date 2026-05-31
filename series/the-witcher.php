<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | The Witcher</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link">Volver a Series</a>
  
  <h2>The Witcher</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/The witcher.webp" alt="The Witcher">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Lauren Schmidt Hissrich</p>
      <p><strong>Ano:</strong> 2019 - En emision</p>
      <p><strong>Temporadas:</strong> 3</p>
      <p><strong>Episodios:</strong> 24</p>
      <p><strong>Genero:</strong> Fantasia, Drama, Aventura</p>
      <p><strong>Rating:</strong> 8.0/10</p>

      <h3>Sinopsis</h3>
      <p>Geralt de Rivia, un cazador de monstruos geneticamente modificado, lucha por encontrar su lugar en un mundo donde los humanos son mas peligrosos que las bestias. Su destino se entrelaza con la poderosa hechicera Yennefer y la princesa Ciri.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Basada en la saga de libros de Andrzej Sapkowski</li>
        <li>Henry Cavill es un fan de los libros y videojuegos</li>
        <li>La cancion "Toss a Coin to Your Witcher" se volvio viral</li>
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
