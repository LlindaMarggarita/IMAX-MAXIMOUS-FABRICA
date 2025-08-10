<?php
include 'conexionLoginsF.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    // Validar campos vacíos
    if (empty($email) || empty($contrasena)) {
         echo "<script>alert(' ⚠️Por favor, complete todos los campos.'); window.history.back();</script>";
        exit();
    }

    // Buscar usuario
    $stmt = $conexion->prepare("SELECT contrasena FROM usuario WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($hash);
        $stmt->fetch();
         if (password_verify($contrasena, $hash)) {
            // Login exitoso
            $_SESSION['email'] = $email;
            echo "<script>alert('✅  Registro exitoso. ¡Bienvenido a MAXIMOUS-BOUTIQUE'); window.location.href='http://127.0.0.1:5504/IMAX/MPAGINAF/indexF.html';</script>";
            
            exit();
        } else {
            echo "<script>alert('🔐 Contraseña incorrecta.'); window.history.back();</script>";
            exit();
        }
    } else {
        echo "<script>alert(' ⚠️ Usuario no encontrado.'); window.history.back();</script>";
        exit();
    }
    $stmt->close();
} else {
    header("Location: loginMaxF.php");
    exit();
}
?>
