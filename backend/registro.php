<?php
include("conexion.php");

$usuario = $_POST['usuario'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($usuario) || empty($email) || empty($password)) {
    echo "Por favor completa todos los campos. <a href='../registro.php'>Volver</a>";
    exit();
}

$usuario = $conexion->real_escape_string($usuario);
$email = $conexion->real_escape_string($email);

$check_sql = "SELECT id FROM usuarios WHERE email = '$email'";
$check_result = $conexion->query($check_sql);

if ($check_result && $check_result->num_rows > 0) {
    echo "El correo ya esta registrado. <a href='../registro.php'>Volver</a>";
    exit();
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (usuario, email, password, rol) VALUES ('$usuario', '$email', '$password_hash', 'user')";

if ($conexion->query($sql)) {
    header("Location: ../login.php?registrado=1");
    exit();
} else {
    echo "Error al registrar. <a href='../registro.php'>Volver</a>";
}
?>
