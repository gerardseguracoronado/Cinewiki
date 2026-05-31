<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | The Boys</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Series</a>
  
  <h2>The Boys</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/The boys.webp" alt="The Boys">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Eric Kripke</p>
      <p><strong>Año:</strong> 2019</p>
      <p><strong>Temporadas:</strong> 4</p>
      <p><strong>Género:</strong> Acción, Comedia negra, Superhéroes</p>
      <p><strong>Rating:</strong> 8.7/10</p>

      <h3>Sinopsis</h3>
      <p>En un mundo donde los superhéroes son celebridades corruptas que abusan de sus poderes, un grupo de vigilantes comunes conocidos como "The Boys" decide tomar la justicia en sus manos para exponerlos y derribarlos, enfrentándose a la poderosa corporación Vought.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Basada en el cómic homónimo de Garth Ennis, aunque la serie toma varios desvíos</li>
        <li>Karl Urban improvisó la mayoría del diálogo de su personaje Billy Butcher</li>
        <li>La escena del delfín en la temporada 3 fue idea de un guionista como broma</li>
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
