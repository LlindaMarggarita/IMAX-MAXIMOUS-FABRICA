<?php  include 'conexionLogins.php'; ?>

<!DOCTYPE html>
<html lang="eS">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="./login.css">
    <link rel="stylesheet" href="./responsive.css">
    <title>MAXIMOUS CLIENTE LOGIN</title>
</head>
<body>
    <main>

    <div class="container-form register ">
        <div class="Information">
            <div class="info-childs">
              <h2>¡Bienvenidos a MAXIMOUS!</h2><br>
              <p>Para unirte a MAXIMOUS <br> Inicia Sesion</p>
              <input  type="button" value="Iniciar Sesión"id="sing-in">
        </div>
    </div>    
        <div class="form-information">
            <div class="form-information-child">
                <h2>Crear una Cuenta</h2>
                <div class="icons">
                    <i class='bx bxl-google'></i>
                    <i class='bx bx-universal-access'></i>
                </div>
                <p>  Usa tu Email para Registrarte </p>

                <form class="form" action="./confirLoginRegC.php" method="POST">
                    <label >
                        <i class='bx bx-user'></i>
                        <input type="text" name="nombresCompletos"placeholder="Nombre Completo" required>
                    </label>

                    <label >
                        <i class='bx bx-envelope'></i>
                        <input type="email" name="email" placeholder="Correo electronico" required>
                    </label>

                    <label >
                        <i class='bx bx-phone-call'></i>
                        <input type="text" name="celular" placeholder="No. Celular">
                    </label>

                    <label >
                        <i class='bx bx-lock-alt' ></i>
                        <input type="password" name="contrasena" placeholder="Contraseña" required>
                    </label>
                    
                    <input type="submit" value="Registrarse">

                   <input type="submit" value="Volver" onclick="window.location.href='../../MPAGINA/index.html'"; return false;>
                </form>
            </div>
        </div>
    </div>
   
    <div class="container-form login hide">
        <div class="Information">
            <div class="info-childs">
              <h2>¡Bienvenido Nuevamente!</h2><br>
              <p>Para unirte a MAXIMOUS <br> Inicia Sesion</p>
              <input  type="button" value="Registrarse"id="sing-up">
        </div>
    </div>    
        <div class="form-information">
            <div class="form-information-child">
                <h2>Iniciar Sesión</h2>
                <div class="icons">
                    <i class='bx bxl-google'></i>
                    <i class='bx bx-universal-access'></i>
                </div>
                <p> Iniciar Sesión con una Cuenta </p>

                <form class="form" action="./confirmClienteIniciarSesion.php" method="POST">
                    <label >
                        <i class='bx bx-envelope'></i>
                        <input type="email" name="email"  placeholder="Correo electronico" required>
                    </label>
                    <label >
                        <i class='bx bx-lock-alt' ></i>
                        <input type="password" name="contrasena" placeholder="Contraseña" required>
                    </label>

                    <input type="submit" value="Iniciar Sesión">

                    <input type="submit" value="Volver" onclick="window.location.href='../../MPAGINA/index.html'"; return false;>

                    <button type="button" onclick="window.location.href='http://127.0.0.1:5500/NAVEGACION/index.html'"></button><br><br>
    
                    <a href="RClogin.php" class="forgot-password-link">¿Olvidó Contraseña?</a><br> 
                            
                    <div class="terms">
                        <p>Al iniciar sesión, acepta<br><a href="#">Términos de Servicio</a> y <a href="#">Política de Privacidad</a>.</p>   
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script src="./login.js"></script>
</body>
</html>