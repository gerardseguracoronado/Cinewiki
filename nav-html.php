<header>
  <nav>
    <h1>CineWiki</h1>
    <ul>
      <li><a href="<?= $base ?>index.php">Inicio</a></li>
      <li><a href="<?= $base ?>Wiki.php">Wiki</a></li>
      <li><a href="<?= $base ?>Foro.php">Foro</a></li>
      <li><a href="<?= $base ?>contacto.php">Contacto</a></li>
      <?php if($usuario): ?>
      <?php if($rol === 'admin'): ?>
      <li><a href="<?= $base ?>admin/index.php" class="btn-admin">Admin</a></li>
      <?php endif; ?>
      <li><span class="user-name"><?= htmlspecialchars($usuario) ?></span></li>
      <li><a href="<?= $base ?>backend/logout.php" class="btn-logout">Cerrar sesion</a></li>
      <?php else: ?>
      <li><a href="<?= $base ?>login.php">Login</a></li>
      <li><a href="<?= $base ?>registro.php">Registrarse</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>
