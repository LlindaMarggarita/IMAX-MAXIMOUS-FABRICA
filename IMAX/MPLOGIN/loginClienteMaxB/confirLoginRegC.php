<?php
// Incluye el archivo de conexión a la base de datos
include 'conexionLogins.php';

// Verifica si la solicitud es de tipo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoge y limpia los datos del formulario, usando el operador null coalescing para evitar advertencias si la clave no existe
    $nombresCompletos = trim($_POST['nombresCompletos'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $celular = trim($_POST['celular'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    // Genera un hash seguro de la contraseña
    $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);

    // --- Validación de campos ---

    // Valida que ningún campo esté vacío
    if (empty($nombresCompletos) || empty($email) || empty($celular) || empty($contrasena)) {
        echo "<script>alert('❌ Por favor, complete todos los campos.'); window.history.back();</script>";
        exit();
    }

    // Valida que el nombre solo contenga letras y espacios
    if (!preg_match('/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]+$/u', $nombresCompletos)) {
        echo "<script>alert('❌ El nombre solo debe contener letras y espacios.'); window.history.back();</script>";
        exit();
    }

    // Valida la longitud mínima del nombre
    if (strlen($nombresCompletos) < 5) {
        echo "<script>alert('❌ El nombre debe tener al menos 5 caracteres.'); window.history.back();</script>";
        exit();
    }

    // --- Verificación de existencia de usuario por nombre ---
    $sql_check_name = "SELECT nombresCompletos FROM cliente WHERE nombresCompletos = ?";
    $stmt = $conexion->prepare($sql_check_name);

    // Manejo de error si prepare() falla
    if ($stmt === false) {
        die('Error al preparar la consulta para verificar el nombre de usuario: ' . $conexion->error . ' SQL: ' . $sql_check_name);
    }

    $stmt->bind_param("s", $nombresCompletos);
    $stmt->execute();
    $stmt->store_result(); // Almacena el resultado para poder usar num_rows

    if ($stmt->num_rows === 1) {
        echo "<script>alert('⚠️ El usuario \"$nombresCompletos\" ya está registrado.'); window.history.back();</script>";
        $stmt->close(); // Cierra el statement antes de salir
        exit();
    }
    $stmt->close(); // Cierra el statement si no hay duplicados

    // --- Validación de formato de email ---
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('❌ Ingrese un correo electrónico válido.'); window.history.back();</script>";
        exit();
    }

    // --- Verificación de existencia de usuario por email ---
    $sql_check_email = "SELECT email FROM cliente WHERE email = ?";
    $stmt = $conexion->prepare($sql_check_email);

    // Manejo de error si prepare() falla
    if ($stmt === false) {
        die('Error al preparar la consulta para verificar el email: ' . $conexion->error . ' SQL: ' . $sql_check_email);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('⚠️ El correo \"$email\" ya está registrado.'); window.history.back();</script>";
        $stmt->close(); // Cierra el statement antes de salir
        exit();
    }
    $stmt->close(); // Cierra el statement si no hay duplicados

    // --- Inserción del nuevo usuario ---
    $sql_insert_user = "INSERT INTO cliente (nombresCompletos, celular, email, contrasena) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql_insert_user);

    // Manejo de error si prepare() falla
    if ($stmt === false) {
        die('Error al preparar la consulta de inserción de usuario: ' . $conexion->error . ' SQL: ' . $sql_insert_user);
    }

    $stmt->bind_param("ssss", $nombresCompletos, $celular, $email, $contrasenaHash);

    // Ejecuta la inserción y verifica si fue exitosa
    if ($stmt->execute()) {
        echo "<script>alert('✅ Registro exitoso. $nombresCompletos ¡Bienvenido a MAXIMOUS-BOUTIQUE! Por favor, inicia sesión.'); window.location.href='login.php';</script>";
    } else {
        // Muestra un error más detallado si la ejecución falla
        echo "<script>alert('❌ Error al registrar: " . $stmt->error . "'); window.history.back();</script>";
    }
    $stmt->close(); // Cierra el statement después de la ejecución o fallo
} else {
    // Si la solicitud no es POST, deniega el acceso
    echo "<script>alert('⚠️ Acceso denegado.'); window.location.href='login.php';</script>";
    exit();
}

// Cierra la conexión a la base de datos al final del script
$conexion->close();
?>