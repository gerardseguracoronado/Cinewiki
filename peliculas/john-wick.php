<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | John Wick</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Películas</a>
  
  <h2>John Wick</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Jhon Wick.webp" alt="John Wick">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Chad Stahelski</p>
      <p><strong>Año:</strong> 2014</p>
      <p><strong>Duración:</strong> 101 min</p>
      <p><strong>Género:</strong> Acción, Suspenso</p>
      <p><strong>Rating:</strong> 7.4/10</p>

      <h3>Sinopsis</h3>
      <p>John Wick, el asesino más letal del inframundo, ha dejado atrás su violenta vida. Pero cuando un mafioso mata a su perro —el último regalo de su esposa fallecida— Wick vuelve al ruedo en una brutal venganza que desatará el caos entre la mafia de Nueva York.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Keanu Reeves entrenó judo, Jiu-Jitsu brasileño y tácticas de tiro durante 4 meses</li>
        <li>El 90% de las escenas de acción las realizó el propio Keanu sin dobles</li>
        <li>La película costó solo 20 millones de dólares y recaudó más de 86 millones</li>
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
