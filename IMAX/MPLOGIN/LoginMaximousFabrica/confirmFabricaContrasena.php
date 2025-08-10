<?php
session_start();
include 'conexionLoginsF.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ✂️ No usar trim() en contraseñas
    $email = trim($_POST['email'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if (empty($email) || empty($contrasena)) {
        $mensaje = "⚠️ Por favor, ingrese correo y contraseña.";
    } else {
        if ($stmt = $conexion->prepare("SELECT idCliente, nombresCompletos, contrasena FROM usuario WHERE email = ?")) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {
                $stmt->bind_result($idCliente, $nombresCompletos, $hashEnBD);
                $stmt->fetch();

                // 🧪 Verificamos la contraseña
                if (password_verify($contrasena, $hashEnBD)) {
                    session_regenerate_id(true);
                    $_SESSION['cliente'] = $nombresCompletos;
                    $_SESSION['idCliente'] = $idCliente;
                    header("Location:  http://localhost/maximous~group/IMAX/MPLOGIN/loginMaximousFabrica/loginMaxF.php");
                    exit;
                } else {
                    $mensaje = "🔐 Contraseña incorrecta.";
                }
            } else {
                $mensaje = "❌ Usuario no encontrado.";
            }
            $stmt->close();
        } else {
            $mensaje = "⚠️ Error interno. Intente más tarde.";
        }
        $conexion->close();
    }
}
   
