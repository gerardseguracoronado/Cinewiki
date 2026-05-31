<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Fight Club</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Películas</a>
  
  <h2>Fight Club</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Fight club.webp" alt="Fight Club">
    </div>
    <div class="info">
      <p><strong>Director:</strong> David Fincher</p>
      <p><strong>Año:</strong> 1999</p>
      <p><strong>Duración:</strong> 139 min</p>
      <p><strong>Género:</strong> Drama, Thriller, Psicológico</p>
      <p><strong>Rating:</strong> 8.8/10</p>

      <h3>Sinopsis</h3>
      <p>Un hombre insomne y frustrado con su vida corporativa conoce a Tyler Durden, un carismático vendedor de jabón. Juntos fundan un club de lucha clandestino que pronto evoluciona en algo mucho más grande y peligroso. Una crítica feroz al consumismo y la masculinidad moderna.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Brad Pitt se rompió un diente durante el rodaje y esperó a terminar para repararlo</li>
        <li>El director David Fincher rodó más de 1500 tomas para la película</li>
        <li>El mensaje anti-consumista fue tan polémico que la distribuidora temió por su recepción</li>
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
