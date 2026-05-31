<?php
session_start();
if (isset($_SESSION['usuario']) && isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') {
    header("Location: index.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        include("../backend/conexion.php");
        $email = $conexion->real_escape_string($email);
        $result = $conexion->query("SELECT * FROM usuarios WHERE email = '$email' AND rol = 'admin'");

        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['usuario'] = $admin['usuario'];
                $_SESSION['email'] = $admin['email'];
                $_SESSION['rol'] = $admin['rol'];
                header("Location: index.php");
                exit();
            }
        }
        $error = "Credenciales incorrectas o no tienes permisos de admin.";
    } else {
        $error = "Completa todos los campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - CineWiki</title>
  <link rel="stylesheet" href="../styles.css">
  <style>
    .admin-login { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    .admin-box { background: var(--card); border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 400px; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
    .admin-box h1 { text-align: center; color: var(--primary); margin-bottom: 0.5rem; }
    .admin-box p { text-align: center; color: var(--muted); margin-bottom: 2rem; }
    .admin-box input { width: 100%; padding: 0.875rem 1rem; border: 1px solid rgba(255,255,255,0.04); border-radius: 8px; background: rgba(0,0,0,0.2); color: var(--text); font-size: 0.9rem; margin-bottom: 1rem; letter-spacing: 0.2px; transition: all 0.2s; }
    .admin-box input:focus { border-color: rgba(255,255,255,0.08); background: rgba(0,0,0,0.3); outline: none; }
    .admin-box button { width: 100%; padding: 0.875rem; border: 1px solid rgba(255,255,255,0.06); border-radius: 8px; background: rgba(255,255,255,0.04); color: var(--text); font-size: 0.9rem; cursor: pointer; letter-spacing: 0.4px; transition: all 0.2s; }
    .admin-box button:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.12); }
    .error-msg { background: rgba(255,71,87,0.15); color: var(--error); padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem; border: 1px solid var(--error); }
  </style>
</head>
<body style="background: var(--bg);">
  <div class="admin-login">
    <div class="admin-box">
      <h1>CineWiki Admin</h1>
      <p>Inicia sesion con cuenta de administrador</p>
      <?php if ($error): ?>
      <div class="error-msg"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST">
        <input type="email" name="email" placeholder="Email de admin" required>
        <input type="password" name="password" placeholder="Contrasena" required>
        <button type="submit">Entrar al panel</button>
      </form>
      <p style="margin-top:1rem;text-align:center;"><a href="../index.php" style="color:var(--secondary);">Volver al inicio</a></p>
    </div>
  </div>
</body>
</html>
