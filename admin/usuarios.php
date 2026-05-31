<?php include("verificar.php");

include("../backend/conexion.php");

if ($conexion->connect_error) {
    die("<p style='color:red;padding:2rem;'>Error de conexion a la base de datos.</p>");
}

$mensaje = '';

// Crear usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $usuario = $conexion->real_escape_string($_POST['usuario']);
    $email = $conexion->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'] === 'admin' ? 'admin' : 'user';

    $check = $conexion->query("SELECT id FROM usuarios WHERE email = '$email'");
    if ($check && $check->num_rows == 0) {
        $conexion->query("INSERT INTO usuarios (usuario, email, password, rol) VALUES ('$usuario', '$email', '$password', '$rol')");
        $mensaje = '<div class="success-msg">Usuario creado correctamente.</div>';
    } else {
        $mensaje = '<div class="error-msg">El email ya existe.</div>';
    }
}

// Eliminar usuario
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conexion->query("DELETE FROM usuarios WHERE id = $id AND rol != 'admin'");
    header("Location: usuarios.php");
    exit();
}

$resultado = $conexion->query("SELECT * FROM usuarios ORDER BY created_at DESC");
if (!$resultado) {
    die("<p style='color:red;padding:2rem;'>Error en la consulta: " . $conexion->error . "</p>");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuarios - Admin</title>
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
      <h1>Gestion de Usuarios</h1>
      <?= $mensaje ?>

      <h2>Crear nuevo usuario</h2>
      <form method="POST" class="admin-form">
        <input type="text" name="usuario" placeholder="Nombre de usuario" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Contrasena" required>
        <select name="rol">
          <option value="user">Usuario</option>
          <option value="admin">Administrador</option>
        </select>
        <button type="submit" name="crear">Crear usuario</button>
      </form>

      <h2>Usuarios registrados</h2>
      <?php if ($resultado->num_rows > 0): ?>
      <table class="admin-table">
        <tr><th>ID</th><th>Usuario</th><th>Email</th><th>Rol</th><th>Fecha</th><th>Accion</th></tr>
        <?php while ($u = $resultado->fetch_assoc()): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['usuario']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= $u['rol'] ?></td>
          <td><?= $u['created_at'] ?></td>
          <td>
            <?php if ($u['rol'] !== 'admin'): ?>
            <a href="usuarios.php?eliminar=<?= $u['id'] ?>" class="btn-eliminar" onclick="return confirm('Eliminar este usuario?')">Eliminar</a>
            <?php else: ?>
            <span style="color:var(--muted);">-</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
      <?php else: ?>
      <p style="color:var(--muted);">No hay usuarios registrados.</p>
      <?php endif; ?>
    </main>
  </div>
</body>
</html>
