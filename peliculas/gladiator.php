<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Gladiator</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Películas</a>
  
  <h2>Gladiator</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Gladiator.webp" alt="Gladiator">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Ridley Scott</p>
      <p><strong>Año:</strong> 2000</p>
      <p><strong>Duración:</strong> 155 min</p>
      <p><strong>Género:</strong> Acción, Drama, Histórico</p>
      <p><strong>Rating:</strong> 8.5/10</p>

      <h3>Sinopsis</h3>
      <p>El general Maximus Decimus Meridius es traicionado por el hijo del emperador Marco Aurelio, quien asesina a su familia y lo condena a la esclavitud. Convertido en gladiador, Maximus asciende en la arena del Coliseo romano buscando venganza y justicia ante un imperio corrupto.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Russell Crowe entrenó durante meses para las escenas de lucha</li>
        <li>La frase "¡Somos los dueños del mundo!" fue improvisada por Joaquin Phoenix</li>
        <li>Ganó 5 premios Oscar, incluyendo Mejor Película y Mejor Actor</li>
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
