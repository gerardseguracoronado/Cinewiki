<?php $base = '../'; include("../nav.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CineWiki | Harry Potter y la Piedra Filosofal</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include("../nav-html.php"); ?>

<main class="detalle">
  <a href="../Wiki.php" class="back-link">← Volver a Películas</a>
  
  <h2>Harry Potter y la Piedra Filosofal</h2>

  <div class="info-grid">
    <div class="poster">
      <img src="../img/Harry potter.webp" alt="Harry Potter y la Piedra Filosofal">
    </div>
    <div class="info">
      <p><strong>Director:</strong> Chris Columbus</p>
      <p><strong>Año:</strong> 2001</p>
      <p><strong>Duración:</strong> 152 min</p>
      <p><strong>Género:</strong> Fantasía, Aventura, Familiar</p>
      <p><strong>Rating:</strong> 7.6/10</p>

      <h3>Sinopsis</h3>
      <p>Harry Potter, un niño huérfano que vive con sus crueles tíos, descubre en su undécimo cumpleaños que es un mago. Ingresa al Colegio Hogwarts de Magia y Hechicería, donde hará amigos, enfrentará peligros y se enfrentará al mago oscuro que asesinó a sus padres.</p>

      <h3>Curiosidades</h3>
      <ul class="curiosities">
        <li>Daniel Radcliffe fue elegido entre más de 16,000 aspirantes</li>
        <li>El castillo de Hogwarts es una mezcla de efectos digitales y maquetas a escala</li>
        <li>J.K. Rowling supervisó personalmente el guion para mantener la fidelidad al libro</li>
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
