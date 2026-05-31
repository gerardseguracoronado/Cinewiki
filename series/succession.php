<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Succession</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link">Volver a Series</a>
  
  <h2>Succession</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Succession.webp" alt="Succession">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Jesse Armstrong</p>
      <p><strong>Ano:</strong> 2018 - 2023</p>
      <p><strong>Temporadas:</strong> 4</p>
      <p><strong>Episodios:</strong> 39</p>
      <p><strong>Genero:</strong> Drama, Comedia dramatica</p>
      <p><strong>Rating:</strong> 8.8/10</p>

      <h3>Sinopsis</h3>
      <p>Logan Roy, el patriarca de un imperio mediatico global, enfrenta problemas de salud y sus hijos compiten por el control de la empresa. Traiciones, alianzas y batallas legales definen esta lucha de poder familiar.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Gano 13 premios Emmy incluyendo Mejor Serie Drama</li>
        <li>El personaje de Logan Roy esta inspirado en Rupert Murdoch</li>
        <li>La intro musical es una de las mas reconocidas de la television</li>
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
