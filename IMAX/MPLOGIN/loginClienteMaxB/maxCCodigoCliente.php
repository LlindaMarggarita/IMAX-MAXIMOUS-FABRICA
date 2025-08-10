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
    <title>Recuperar Cliente Contraseña con código</title>
</head>
<body>
    <?php if (!empty($mensajeError)): ?>
<div class="popup-error" id="popupError">
    <div class="popup-content">
        <span class="close-btn" onclick="document.getElementById('popupError').style.display='none'">&times;</span>
        <p><?php echo $mensajeError; ?></p>
    </div>
</div>
<?php endif; ?>
    <main>
        <div class="container-form register"> <div class="Information">
                <div class="info-childs">
                    <h2>Verificación de Código</h2>
                    <p>Código de verificacion reestablecer contraseña</p>
               </div>
            </div>
 
            <div class="form-information">
                <div class="form-information-child">
                    <h2>Ingresar código para verificación</h2><br>
                    <p>Por favor, Ingresa el código que le fue enviado:</p>

                    <form class="form" action="./codigoVerClienteB.php" method="POST">            
                        <label>
                            <i class='bx bx-envelope'></i>
                             <input type="text"  name="codigo" placeholder="Código de verificación" required>
                        </label><br>

                        <div style="display: flex; justify-content: space-between; gap: 10px;">
                            <input type="submit" value="Enviar" class="back-to-login-button" onclick="window.location.href='./maxCActualizaCont.php'">
                            
                            <input type="button" value="Volver" class="back-to-login-button" onclick="window.location.href='./RClogin.php'">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
<script src="../login.js"></script>
</body>
</html>