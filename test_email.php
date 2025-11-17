<?php
require_once 'config.php';
require_once 'includes/email.php';

$destinatario = "mxempire37@gmail.com"; // Pon aquí tu propio correo de prueba
$asunto = "Prueba de correo";
$confirmUrl = BASE_URL . "index.php";

$mensaje = "<h1>Esto es una prueba</h1><p>Si ves este correo, PHPMailer está funcionando correctamente. Accede al sistema con este enlace $confirmUrl</p>";

$resultado = enviarCorreo2($destinatario, $asunto, $mensaje);
if ($resultado) {
    echo "Correo enviado correctamente.";
} else {
    echo "Error al enviar correo.";
}
?>
