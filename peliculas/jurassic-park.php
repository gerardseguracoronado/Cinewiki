<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Jurassic Park</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Películas</a>
  
  <h2>Jurassic Park</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Jurassic park.webp" alt="Jurassic Park">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Steven Spielberg</p>
      <p><strong>Año:</strong> 1993</p>
      <p><strong>Duración:</strong> 127 min</p>
      <p><strong>Género:</strong> Aventura, Ciencia ficción, Acción</p>
      <p><strong>Rating:</strong> 8.2/10</p>

      <h3>Sinopsis</h3>
      <p>El multimillonario John Hammond crea un parque temático en una isla remota con dinosaurios clonados a partir de ADN fosilizado. Pero cuando el sistema de seguridad falla, los visitantes quedan atrapados en la isla mientras las criaturas prehistóricas campan a sus anchas.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Los dinosaurios fueron creados combinando animatronics y CGI revolucionario para la época</li>
        <li>El sonido del T-Rex mezcla rugidos de león, tigre y un bebé elefante</li>
        <li>Spielberg renunció a su salario a cambio del 50% de los beneficios de merchandising</li>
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
