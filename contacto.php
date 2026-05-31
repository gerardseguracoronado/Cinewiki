<?php $base = ''; include("nav.php"); include("backend/conexion.php");

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nombre']) && !empty($_POST['email']) && !empty($_POST['mensaje'])) {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $email = $conexion->real_escape_string($_POST['email']);
    $mensaje_texto = $conexion->real_escape_string($_POST['mensaje']);
    $conexion->query("INSERT INTO contact_messages (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje_texto')");
    $mensaje = '<div class="success-msg">Mensaje enviado correctamente. Gracias por contactarnos.</div>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CineWiki | Contacto</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include("nav-html.php"); ?>

<main class="detalle">
  <h2>Contacto</h2>
  <p style="text-align:center; color:var(--muted); margin-bottom:2rem;">Tienes alguna sugerencia o pregunta? Escribenos.</p>

  <?= $mensaje ?>

  <form action="contacto.php" method="POST" style="max-width:600px; margin:0 auto; display:flex; flex-direction:column; gap:1rem;">
    <div class="input-group">
      <input type="text" name="nombre" placeholder="Tu nombre" required style="padding:1rem; border:2px solid rgba(255,255,255,0.08); border-radius:12px; background:rgba(15,18,32,0.8); color:var(--text); font-size:1rem; width:100%;">
    </div>
    <div class="input-group">
      <input type="email" name="email" placeholder="Tu correo electronico" required style="padding:1rem; border:2px solid rgba(255,255,255,0.08); border-radius:12px; background:rgba(15,18,32,0.8); color:var(--text); font-size:1rem; width:100%;">
    </div>
    <div class="input-group">
      <textarea name="mensaje" placeholder="Escribe tu mensaje..." required style="padding:1rem; border:2px solid rgba(255,255,255,0.08); border-radius:12px; background:rgba(15,18,32,0.8); color:var(--text); font-size:1rem; width:100%; min-height:150px; resize:vertical;"></textarea>
    </div>
    <button type="submit" style="padding:1rem; border:1px solid rgba(255,255,255,0.06); border-radius:12px; background:rgba(255,255,255,0.04); color:var(--text); font-size:0.9rem; cursor:pointer; letter-spacing:0.4px; transition:all 0.2s;">Enviar mensaje</button>
  </form>
</main>

<footer>
  <p>&copy; 2026 CineWiki</p>
</footer>

</body>
</html>
