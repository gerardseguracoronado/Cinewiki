<?php include("verificar.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Admin - CineWiki</title>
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
      <h1>Dashboard</h1>
      <p style="color:var(--muted);margin-bottom:2rem;">Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></p>

      <?php
      include("../backend/conexion.php");

      $total_users = $conexion->query("SELECT COUNT(*) as c FROM usuarios")->fetch_assoc()['c'];
      $total_messages = $conexion->query("SELECT COUNT(*) as c FROM contact_messages")->fetch_assoc()['c'];
      $unread = $conexion->query("SELECT COUNT(*) as c FROM contact_messages WHERE leido = 0")->fetch_assoc()['c'];
      $total_comments = $conexion->query("SELECT COUNT(*) as c FROM forum_comments")->fetch_assoc()['c'];
      ?>

      <div class="stats-grid">
        <div class="stat-card">
          <h3><?= $total_users ?></h3>
          <p>Usuarios registrados</p>
        </div>
        <div class="stat-card">
          <h3><?= $total_messages ?></h3>
          <p>Mensajes de contacto</p>
        </div>
        <div class="stat-card">
          <h3><?= $unread ?></h3>
          <p>Mensajes sin leer</p>
        </div>
        <div class="stat-card">
          <h3><?= $total_comments ?></h3>
          <p>Comentarios en el foro</p>
        </div>
      </div>

      <h2 style="margin-top:2rem;">Mensajes de contacto recientes</h2>
      <?php
      $msgs = $conexion->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
      if ($msgs && $msgs->num_rows > 0):
      ?>
      <table class="admin-table">
        <tr><th>Nombre</th><th>Email</th><th>Mensaje</th><th>Fecha</th><th>Estado</th></tr>
        <?php while ($m = $msgs->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($m['nombre']) ?></td>
          <td><?= htmlspecialchars($m['email']) ?></td>
          <td><?= htmlspecialchars(substr($m['mensaje'], 0, 50)) ?>...</td>
          <td><?= $m['created_at'] ?></td>
          <td><?= $m['leido'] ? 'Leido' : 'Sin leer' ?></td>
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
