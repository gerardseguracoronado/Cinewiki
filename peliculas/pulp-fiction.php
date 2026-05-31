<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Pulp Fiction</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link">Volver a Peliculas</a>
  
  <h2>Pulp Fiction</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Pulp Fiction.webp" alt="Pulp Fiction">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Quentin Tarantino</p>
      <p><strong>Ano:</strong> 1994</p>
      <p><strong>Duracion:</strong> 154 min</p>
      <p><strong>Genero:</strong> Drama, Crimen, Thriller</p>
      <p><strong>Rating:</strong> 8.9/10</p>

      <h3>Sinopsis</h3>
      <p>Las vidas de dos sicarios, un boxeador, la esposa de un gánster y un par de ladrones se entrelazan en Los Angeles. Dialogos afilados, violencia estilizada y una narrativa no lineal que redefinio el cine independiente.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Gano la Palma de Oro en Cannes 1994</li>
        <li>El baile de Uma Thurman y Travolta es iconico</li>
        <li>La maleta brilla porque contiene el alma de Marsellus Wallace</li>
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
