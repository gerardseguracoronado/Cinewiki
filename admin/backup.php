<?php include("verificar.php");

$mensaje = '';
$backup_dir = "../backup/bbdd/";
if (!is_dir($backup_dir)) { mkdir($backup_dir, 0777, true); }

if (!is_dir("../backup/")) { mkdir("../backup/", 0777, true); }

// Crear backup
if (isset($_GET['crear'])) {
    include("../backend/conexion.php");
    $fecha = date("Y-m-d_H-i-s");
    $filename = "backup_cinewiki_$fecha.sql";
    $filepath = $backup_dir . $filename;

    $tables = $conexion->query("SHOW TABLES");
    $sql_content = "-- Backup CineWiki $fecha\n\n";

    while ($table = $tables->fetch_row()) {
        $create = $conexion->query("SHOW CREATE TABLE " . $table[0])->fetch_row();
        $sql_content .= "DROP TABLE IF EXISTS `{$table[0]}`;\n";
        $sql_content .= $create[1] . ";\n\n";

        $rows = $conexion->query("SELECT * FROM " . $table[0]);
        if ($rows && $rows->num_rows > 0) {
            while ($row = $rows->fetch_assoc()) {
                $vals = array_map(function($v) use ($conexion) {
                    return $v === null ? 'NULL' : "'" . $conexion->real_escape_string($v) . "'";
                }, array_values($row));
                $sql_content .= "INSERT INTO `{$table[0]}` VALUES (" . implode(",", $vals) . ");\n";
            }
        }
        $sql_content .= "\n";
    }

    file_put_contents($filepath, $sql_content);
    $hash = hash_file("sha256", $filepath);
    file_put_contents($backup_dir . "hash_$fecha.txt", $hash);
    $mensaje = '<div class="success-msg">Backup creado: ' . $filename . '</div>';
}

// Descargar backup
if (isset($_GET['descargar'])) {
    $file = $backup_dir . basename($_GET['descargar']);
    if (file_exists($file)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit();
    }
}

// Restaurar backup
if (isset($_POST['restaurar']) && isset($_FILES['sql_file'])) {
    $file = $_FILES['sql_file'];
    if ($file['error'] === 0 && pathinfo($file['name'], PATHINFO_EXTENSION) === 'sql') {
        $sql = file_get_contents($file['tmp_name']);
        include("../backend/conexion.php");
        $queries = explode(";\n", $sql);
        $ok = 0;
        $err = 0;
        foreach ($queries as $q) {
            $q = trim($q);
            if (!empty($q)) {
                if ($conexion->query($q)) $ok++; else $err++;
            }
        }
        $mensaje = "<div class='success-msg'>Restauracion completa. $ok consultas ejecutadas, $err errores.</div>";
    } else {
        $mensaje = '<div class="error-msg">Error al subir el archivo SQL.</div>';
    }
}

// Listar backups
$backups = glob($backup_dir . "*.sql");
$log_dir = "../backup/logs/";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Backup - Admin</title>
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
      <h1>Backup y Restauracion</h1>
      <?= $mensaje ?>

      <h2>Crear backup</h2>
      <a href="backup.php?crear=1" class="btn-explorar">Crear backup ahora</a>

      <h2 style="margin-top:2rem;">Restaurar backup</h2>
      <form method="POST" enctype="multipart/form-data" class="admin-form">
        <input type="file" name="sql_file" accept=".sql" required>
        <button type="submit" name="restaurar" onclick="return confirm('Restaurar la base de datos? Se eliminaran los datos actuales.')">Restaurar</button>
      </form>

      <h2>Backups disponibles</h2>
      <?php if (count($backups) > 0): ?>
      <table class="admin-table">
        <tr><th>Archivo</th><th>Tamano</th><th>Fecha</th><th>Accion</th></tr>
        <?php foreach (array_reverse($backups) as $b): $name = basename($b); ?>
        <tr>
          <td><?= htmlspecialchars($name) ?></td>
          <td><?= round(filesize($b) / 1024, 2) ?> KB</td>
          <td><?= date("Y-m-d H:i:s", filemtime($b)) ?></td>
          <td><a href="backup.php?descargar=<?= urlencode($name) ?>" class="btn-admin">Descargar</a></td>
        </tr>
        <?php endforeach; ?>
      </table>
      <?php else: ?>
      <p style="color:var(--muted);">No hay backups disponibles.</p>
      <?php endif; ?>
    </main>
  </div>
</body>
</html>
