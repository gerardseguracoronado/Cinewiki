<?php include("verificar.php");
include("../backend/conexion.php");

if (isset($_GET['eliminar_foro'])) {
    $id = intval($_GET['eliminar_foro']);
    $conexion->query("DELETE FROM forum_comments WHERE id = $id");
    header("Location: comentarios.php");
    exit();
}

if (isset($_GET['eliminar_contacto'])) {
    $id = intval($_GET['eliminar_contacto']);
    $conexion->query("DELETE FROM contact_messages WHERE id = $id");
    header("Location: comentarios.php");
    exit();
}

if (isset($_GET['leer'])) {
    $id = intval($_GET['leer']);
    $conexion->query("UPDATE contact_messages SET leido = 1 WHERE id = $id");
    header("Location: comentarios.php");
    exit();
}

$comentarios = $conexion->query("SELECT * FROM forum_comments ORDER BY created_at DESC");
$mensajes = $conexion->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comentarios - Admin</title>
  <link rel="stylesheet" href="../styles.css">
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <div class="admin-wrap">
    <aside class="admin-sidebar">
      <h2>CineWiki</h2>
      <p>Panel de Administracion</p>
      <nav class="admin-nav">
        <a href="index.php">Dashboard</a>
        <a href="usuarios.php">Usuarios</a>
        <a href="comentarios.php">Comentarios</a>
        <a href="backup.php">Backup / Restaurar</a>
        <a href="../index.php">Ver web</a>
        <a href="logout.php">Cerrar sesion</a>
      </nav>
    </aside>
    <main class="admin-content">
      <h1>Gestion de Comentarios</h1>

      <h2>Comentarios del Foro</h2>
      <?php if ($comentarios && $comentarios->num_rows > 0): ?>
      <table class="admin-table">
        <tr><th>ID</th><th>Usuario</th><th>Mensaje</th><th>Fecha</th><th>Accion</th></tr>
        <?php while ($c = $comentarios->fetch_assoc()): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><?= htmlspecialchars($c['usuario']) ?></td>
          <td><?= htmlspecialchars($c['mensaje']) ?></td>
          <td><?= $c['created_at'] ?></td>
          <td><a href="comentarios.php?eliminar_foro=<?= $c['id'] ?>" class="btn-eliminar" onclick="return confirm('Eliminar comentario?')">Eliminar</a></td>
        </tr>
        <?php endwhile; ?>
      </table>
      <?php else: ?>
      <p style="color:var(--muted);">No hay comentarios en el foro.</p>
      <?php endif; ?>

      <h2 style="margin-top:2rem;">Mensajes de Contacto</h2>
      <?php if ($mensajes && $mensajes->num_rows > 0): ?>
      <table class="admin-table">
        <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Mensaje</th><th>Fecha</th><th>Estado</th><th>Accion</th></tr>
        <?php while ($m = $mensajes->fetch_assoc()): ?>
        <tr>
          <td><?= $m['id'] ?></td>
          <td><?= htmlspecialchars($m['nombre']) ?></td>
          <td><?= htmlspecialchars($m['email']) ?></td>
          <td><?= htmlspecialchars(substr($m['mensaje'], 0, 80)) ?>...</td>
          <td><?= $m['created_at'] ?></td>
          <td><?= $m['leido'] ? 'Leido' : 'Sin leer' ?></td>
          <td>
            <?php if (!$m['leido']): ?><a href="comentarios.php?leer=<?= $m['id'] ?>" class="btn-eliminar" style="background:var(--success);">Marcar leido</a><?php endif; ?>
            <a href="comentarios.php?eliminar_contacto=<?= $m['id'] ?>" class="btn-eliminar" onclick="return confirm('Eliminar mensaje?')">Eliminar</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
      <?php else: ?>
      <p style="color:var(--muted);">No hay mensajes de contacto.</p>
      <?php endif; ?>
    </main>
  </div>
</body>
</html>
