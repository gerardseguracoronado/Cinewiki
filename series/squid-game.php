<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Squid Game</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Series</a>
  
  <h2>Squid Game</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Squid game.webp" alt="Squid Game">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Hwang Dong-hyuk</p>
      <p><strong>Año:</strong> 2021</p>
      <p><strong>Temporadas:</strong> 1</p>
      <p><strong>Género:</strong> Thriller, Drama, Supervivencia</p>
      <p><strong>Rating:</strong> 8.0/10</p>

      <h3>Sinopsis</h3>
      <p>456 personas en graves problemas financieros reciben una misteriosa invitación para participar en juegos infantiles. Quien gane seis rondas se llevará un premio de 45.600 millones de wones, pero perder significa morir. Una despiadada competencia donde la humanidad se muestra en su estado más puro.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>El creador tardó 10 años en encontrar financiación para el proyecto</li>
        <li>Los números de los participantes tienen significados específicos en la cultura coreana</li>
        <li>Se convirtió en la serie más vista de Netflix en solo 4 semanas</li>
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
