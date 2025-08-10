<?php
session_start();
include 'conexionLoginsF.php';

if (!isset($_SESSION['codigoVerificado']) || !isset($_SESSION['usuarioRecuperacion'])) {
    header("Location: maxFActualizaCont.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevaContrasena = $_POST['nuevaContrasena'];
    $confirmarContrasena = $_POST['confirmarContrasena'];

    if ($nuevaContrasena !== $confirmarContrasena) {
        $_SESSION['update_error'] = "❌ Las contraseñas no coinciden.";
    } else {
        $hash = password_hash($nuevaContrasena, PASSWORD_DEFAULT);
        $contacto = $_SESSION['usuarioRecuperacion'];

        // Buscar si el usuario ingresó por email o celular
        $stmt = $conexion->prepare("UPDATE usuario SET contrasena = ? WHERE email = ? OR celular = ?");
        $stmt->bind_param("sss", $hash, $email, $celular);

        if ($stmt->execute()) {
            session_destroy();
            echo "<script>alert('✅ Contraseña actualizada exitosamente.'); window.location.href='loginMaxF.php';</script>";
            exit();
        } else {
            $_SESSION['update_error'] = "❌ Error al actualizar contraseña.";
        }

        $stmt->close();
        $conexion->close();
    }
}

if (isset($_SESSION['update_error'])): ?>
                <div class="error"><?php echo $_SESSION['update_error']; unset($_SESSION['update_error']); ?></div>
            <?php endif; ?>
?>



