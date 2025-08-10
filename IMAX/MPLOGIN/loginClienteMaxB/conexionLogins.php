<?php
$conexion = new mysqli("localhost", "root", "", "maximous",);
// Verifica si la conexión se realizó correctamente
if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}
// Configuración de la conexión para manejar caracteres UTF-8
$conexion->set_charset("utf8mb4");

?>
