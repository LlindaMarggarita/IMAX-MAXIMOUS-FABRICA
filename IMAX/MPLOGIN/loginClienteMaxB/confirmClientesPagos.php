<?php
include 'conexionLogins.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipoDocumento = $_POST['tipoDocumento '] ?? '';// Asegúrate de que el nombre del campo sea correcto
    $numeroDocumento = $_POST['numeroDocumento'] ?? '';// Asegúrate de que el nombre del campo sea correcto
    $nombresCompletos = $_POST['nombresCompletos'] ?? '';// Asegúrate de que el nombre del campo sea correcto
    $direccion = $_POST['direccion'] ?? '';// Asegúrate de que el nombre del campo sea correcto
    $celular = $_POST['celular'] ?? '';// Asegúrate de que el nombre del campo sea correcto
    $email = $_POST['email'] ?? '';// Asegúrate de que el nombre del campo sea correcto
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT); // ¡Seguro!

    $sql = "INSERT INTO cliente (tipoDocumento, numeroDocumento, nombresCompletos, direccion, celular, email,  contrasena) VALUES ('$nombre', '$email', '$telefono', '$contrasena')";

    if ($conexion->query($sql)) {
        echo "<script>alert(' ✅ Registro exitoso. Inicia sesión'); window.location.href='login.php';</script>";
    } else {
        echo "Error: " . $conexion->error;
    }
}
?>