<?php
session_start();
include 'conexionLoginsF.php';

$mensajeError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $metodo = $_POST["metodo"];
    $email = trim($_POST["email"] ?? '');
    $celular = trim($_POST["celular"] ?? '');
        // procesar correo
   if ($metodo == 'email') {
       $email = $_POST['email'];
      // procesar celular 
   } 
    elseif ($metodo == 'celular') {
    $celular = $_POST['celular'];   
  }

    if ($metodo == "email" && !empty($email)) {
        // Aquí iría el envío real del código al correo
        echo "<script>alert('Se ha enviado un código a su correo: $email'); window.location.href='loginMaxF.php';</script>";
        exit();
    } elseif ($metodo == "celular" && !empty($celular)) {
        // Aquí iría el envío real del código al celular
        echo "<script>alert('Se ha enviado un código a su celular: $celular'); window.location.href='loginMaxF.php';</script>";
        exit();
    } else {
        echo "<script>alert('Codigo no válido'); window.history.back();</script>";
        exit();
    }

}
?>
