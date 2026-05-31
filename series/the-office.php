<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | The Office</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>



<main class="detalle">
  <a href="../Wiki.php" class="back-link">Volver a Series</a>
  
  <h2>The Office (US)</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/The office.webp" alt="The Office">
    </div>
    <div class="info">
      <p><strong>Creador:</strong> Greg Daniels</p>
      <p><strong>Ano:</strong> 2005 - 2013</p>
      <p><strong>Temporadas:</strong> 9</p>
      <p><strong>Episodios:</strong> 201</p>
      <p><strong>Genero:</strong> Comedia, Mockumentary</p>
      <p><strong>Rating:</strong> 8.9/10</p>

      <h3>Sinopsis</h3>
      <p>Un equipo de documentalistas filma la vida cotidiana de los empleados de Dunder Mifflin, una empresa de papel en Scranton, Pensilvania. Liderados por el torpe pero carismatico gerente Michael Scott, las ocurrencias diarias crean una de las comedias mas queridas.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Basada en la serie britanica del mismo nombre creada por Ricky Gervais</li>
        <li>Steve Carell se fue en la temporada 7 pero volvio para el final</li>
        <li>La serie popularizo el formato mockumentary en Estados Unidos</li>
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
