<?php
$conexion = new mysqli("localhost", "root", "");

if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS cinewiki";
if ($conexion->query($sql)) {
    echo "Base de datos 'cinewiki' creada/existente.<br>";
} else {
    die("Error al crear base de datos: " . $conexion->error);
}

$conexion->select_db("cinewiki");

$sql = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conexion->query($sql)) {
    echo "Tabla 'usuarios' creada/existente.<br>";
} else {
    die("Error al crear tabla usuarios: " . $conexion->error);
}

$sql = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    leido TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conexion->query($sql)) {
    echo "Tabla 'contact_messages' creada/existente.<br>";
} else {
    die("Error al crear tabla contact_messages: " . $conexion->error);
}

$sql = "CREATE TABLE IF NOT EXISTS forum_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conexion->query($sql)) {
    echo "Tabla 'forum_comments' creada/existente.<br>";
} else {
    die("Error al crear tabla forum_comments: " . $conexion->error);
}

$admin_check = $conexion->query("SELECT id FROM usuarios WHERE email = 'admin@cinewiki.com'");
if (!$admin_check || $admin_check->num_rows == 0) {
    $admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
    $conexion->query("INSERT IGNORE INTO usuarios (usuario, email, password, rol) VALUES ('Admin', 'admin@cinewiki.com', '$admin_pass', 'admin')");

// Ensure all columns exist (in case table was created without them)
$conexion->query("ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    echo "Usuario admin creado (admin@cinewiki.com / admin123).<br>";
}

echo "<br>Todo listo. <a href='../index.php'>Ir a CineWiki</a>";
?>
