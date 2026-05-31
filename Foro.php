<?php $base = ''; include("nav.php"); include("backend/conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['mensaje'])) {
    $user = $conexion->real_escape_string($_POST['usuario'] ?? 'Anonimo');
    $msg = $conexion->real_escape_string($_POST['mensaje']);
    $conexion->query("INSERT INTO forum_comments (usuario, mensaje) VALUES ('$user', '$msg')");
    header("Location: Foro.php");
    exit();
}

$comentarios = $conexion->query("SELECT * FROM forum_comments ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Foro | CineWiki</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include("nav-html.php"); ?>

<main class="detalle">
  <h2>Foro de la comunidad</h2>

  <form method="POST" action="Foro.php" style="max-width:600px; margin:0 auto 2rem;">
    <div class="input-group">
      <input type="text" name="usuario" placeholder="Tu nombre" value="<?= htmlspecialchars($usuario ?? '') ?>" style="padding:1rem; border:2px solid rgba(255,255,255,0.08); border-radius:12px; background:rgba(15,18,32,0.8); color:var(--text); font-size:1rem; width:100%;">
    </div>
    <div class="input-group" style="margin-top:1rem;">
      <textarea name="mensaje" placeholder="Escribe un comentario" required style="padding:1rem; border:2px solid rgba(255,255,255,0.08); border-radius:12px; background:rgba(15,18,32,0.8); color:var(--text); font-size:1rem; width:100%; min-height:100px;"></textarea>
    </div>
    <button type="submit" style="margin-top:1rem; padding:0.75rem 1.5rem; border:1px solid rgba(255,255,255,0.06); border-radius:8px; background:rgba(255,255,255,0.04); color:var(--text); cursor:pointer; letter-spacing:0.3px; transition:all 0.2s;">Publicar</button>
  </form>

  <h3>Comentarios:</h3>
  <div id="comentarios" style="max-width:600px; margin:0 auto;">
    <?php if ($comentarios && $comentarios->num_rows > 0): ?>
      <?php while ($c = $comentarios->fetch_assoc()): ?>
      <div style="background:var(--card); border-radius:8px; padding:1rem; margin-bottom:0.75rem;">
        <strong style="color:var(--secondary);"><?= htmlspecialchars($c['usuario']) ?>:</strong>
        <span style="color:var(--text);"><?= htmlspecialchars($c['mensaje']) ?></span>
        <div style="color:var(--muted); font-size:0.8rem; margin-top:0.25rem;"><?= $c['created_at'] ?></div>
      </div>
      <?php endwhile; ?>
    <?php else: ?>
    <p style="color:var(--muted); text-align:center;">No hay comentarios aun. Se el primero en publicar!</p>
    <?php endif; ?>
  </div>
</main>

<footer>
  <p>&copy; 2026 CineWiki</p>
</footer>

</body>
</html>
