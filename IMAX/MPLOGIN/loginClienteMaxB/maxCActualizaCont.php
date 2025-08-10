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
    <title>Actualizar Cliente Contraseña</title>
</head>
<body>
    <main>
        
        <div class="container-form register"> <div class="Information">
                <div class="info-childs">
                    <h2>Actualizar Contraseña</h2>
                    <p>Nueva contraseña</p>
                </div>
            </div>

            <div class="form-information">
                <div class="form-information-child">
                    <h2>Ingresar nueva contraseña</h2><br>
                    <p>Por favor, Ingresa la nueva contraseña</p>

                    <form class="form" action="./actualizarVerClienteB.php" method="POST">            
                        <label>
                            <i class='bx bx-envelope'></i>
                             <input type="password" name="nuevaContrasena" placeholder="Nueva contraseña" required><br><br>
                        </label><br>
                        <label>
                            <i class='bx bx-envelope'></i>
                             <input type="password" name="confirmarContrasena" placeholder="Confirmar contraseña" required><br><br>
                        </label><br>

                        <div style="display: flex; justify-content: space-between; gap: 10px;">
                            <input type="submit" value="Enviar" class="send-button">
                            
                            <input type="button" value="Volver" class="back-to-login-button" onclick="window.location.href='./login.php'">
                        </div>
                    </form>
                </div>
            </div>
        </div>
     <script src="../login.js"></script>
    </main>
</body>
</html>