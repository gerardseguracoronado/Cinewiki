<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | House of the Dragon</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Series</a>
  
  <h2>House of the Dragon</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/House of dragon.webp" alt="House of the Dragon">
    </div>
    <div class="info">
      <p><strong>Creadores:</strong> Ryan Condal, George R. R. Martin</p>
      <p><strong>Año:</strong> 2022</p>
      <p><strong>Temporadas:</strong> 2</p>
      <p><strong>Género:</strong> Fantasía, Drama, Acción</p>
      <p><strong>Rating:</strong> 8.3/10</p>

      <h3>Sinopsis</h3>
      <p>Doscientos años antes de los eventos de Juego de Tronos, la casa Targaryen está en la cúspide de su poder. Pero la lucha por la sucesión al trono de hierro desata una guerra civil devastadora entre hermanos, conocida como la Danza de los Dragones, que enfrenta a dragón contra dragón.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Basada en el libro "Fuego y Sangre" de George R. R. Martin</li>
        <li>Se crearon 17 dragones digitales distintos para la primera temporada</li>
        <li>Es la serie más cara de HBO, con un presupuesto de 200 millones por temporada</li>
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
