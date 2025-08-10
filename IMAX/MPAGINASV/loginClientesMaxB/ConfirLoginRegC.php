<?php
include 'conexionLogins.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombresCompletos = trim($_POST['nombresCompletos'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $celular = trim($_POST['celular'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    // Validar campos vacíos
    if (empty($nombresCompletos) || empty($email) || empty($celular) || empty($contrasena)) {
        echo "<script>alert('❌ Error: Por favor, complete todos los campos obligatorios (Nombre, Correo, Celular, Contraseña).'); window.history.back();</script>";
        exit();
    }

      // Validar formato de usuario
    if (!preg_match('/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]+$/u', $nombresCompletos)) {
        echo "<script>alert(' ❌ Error: El nombre solo debe contener letras y espacios.'); window.history.back();</script>";
        exit();
    }

    // Validar longitud mínima (por ejemplo, mínimo 10 caracteres)
if (strlen($nombresCompletos) < 10) {
    echo "<script>alert(' ❌ Error: El nombre debe tener al menos 5 caracteres.'); window.history.back();</script>";
    exit();
}
    // Verificar si el usuarioCliente ya existe
    $stmt_check = $conexion->prepare("SELECT nombresCompletos FROM cliente WHERE nombresCompletos = ?");
    $stmt_check->bind_param("s", $nombresCompletos);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        echo "<script>alert(' ⚠️ El Usuario  \"$nombresCompletos\" ya está registrado. '); window.history.back();</script>";
        $stmt_check->close();
        exit();
    }
    $stmt_check->close();

    // Validar formato de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert(' ❌ Error: Por favor, ingrese un formato de correo electrónico válido.'); window.history.back();</script>";
        exit();
    }

    // Verificar si el correo ya existe
    $stmt_check = $conexion->prepare("SELECT email FROM cliente WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        echo "<script>alert(' ⚠️ El correo electrónico \"$email\" ya está registrado. Por favor, use otro.'); window.history.back();</script>";
        $stmt_check->close();
        exit();
    }
    $stmt_check->close();

    // Hashear contraseña
    $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);

    // Insertar datos
    $stmt_insert = $conexion->prepare("INSERT INTO cliente (nombresCompletos, celular, email, contrasena) VALUES (?, ?, ?, ?)");
    $stmt_insert->bind_param("ssss", $nombresCompletos, $celular, $email, $contrasenaHash);

    if ($stmt_insert->execute()) {
        echo "<script>alert(' ✅  Registro exitoso. ¡Bienvenido a MAXIMOUS-BOUTIQUE\\'S! Por favor, inicia sesión.'); window.location.href='http://localhost:3000/IMAX/MPLOGIN/loginClientesMaxB/login.php';</script>";
    } else {
        echo "<script>alert(' ❌ Error al registrar: " . $stmt_insert->error . "'); window.history.back();</script>";
    }
    $stmt_insert->close();
} else {
    echo "<script>alert(' ⚠️ Acceso denegado: Este script solo acepta solicitudes POST.'); window.location.href='index.html';</script>";
    exit();
}
?>

