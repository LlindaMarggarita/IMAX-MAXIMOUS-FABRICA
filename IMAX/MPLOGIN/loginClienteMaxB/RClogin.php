<?php  include 'conexionLogins.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="login.css"> 
    <link rel="stylesheet" href="../../responsive.css">
    <title>Recuperar Cliente Contraseña</title>
</head>
<body>
    <main>
        <div class="container-form register"> <div class="Information">
                <div class="info-childs">
                    <h2>Recuperar Contraseña</h2>
                    <p>Por favor, ingresa sus datos para la recuperación de contraseña.</p>
                    </div>
            </div>
            <div class="form-information">
                <div class="form-information-child">
                    <h2>Ingresar datos de recuperación</h2>
                    <p>Selecciona cómo desea recuperar la contraseña:</p>

                    <form class="form" action="confirmClientescontrasena.php" method="POST" id="formRecuperar">
                        <div class="recovery-option">
                            <input type="radio" id="phone" name="recovery_method" value="phone">
                            <label for="phone">Por código al Celular</label>
                        <label>
                            <i class='bx bx-phone-call'></i> <input type="text" placeholder="No. Celular">
                        </label>
                        </div><br>
                
                        <div class="recovery-option">
                            <input type="radio" id="email" name="recovery_method" value="email" checked>
                            <label for="email">Por código en el email</label>
                        <label>
                            <i class='bx bx-envelope'></i> <input type="text" placeholder="Correo electrónico">
                        </label>
                        </div>

                        <div style="display: flex; justify-content: space-between; gap: 10px;">
                            <input type="submit" value="Enviar" class="send-button" onclick="window.location.href='./maxCCodigoCliente.php'" required>

                            <input type="button" value="Volver" class="back-to-login-button" onclick="window.location.href='login.php'" required>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
<script src="../login.js"></script>
</body>
</html>