<?php
session_start();
include 'conexionLogins.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    if (empty($email) || empty($contrasena)) {
        $_SESSION['login_error'] = "⚠️ Por favor, completa todos los campos.";
        header("Location: login.php");
        exit();
    }

    $stmt = $conexion->prepare("SELECT * FROM cliente WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $cliente = $resultado->fetch_assoc();
        if (password_verify($contrasena, $cliente['contrasena'])) {
            session_regenerate_id(true);
            $_SESSION['cliente'] = $cliente['nombresCompletos'];
            header("Location: ../MPAGINASB/indexB.html"); // Ajusta si usas otra ruta
            exit();
        } else {
            $_SESSION['login_error'] = "❌ Contraseña incorrecta.";
        }
    } else {
        $_SESSION['login_error'] = "❌ El usuario no existe.";
    }

    $stmt->close();
    $conexion->close();

    header("Location: login.php");
    exit();
}
?>
