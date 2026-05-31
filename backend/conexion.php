<?php
$conexion = new mysqli("localhost", "root", "", "cinewiki");
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
  die("Error de conexion");
}
?>
