<?php
require_once 'config.php';
require_once 'includes/email.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        echo "<p style='color:red;'>Correo no registrado.</p>";
        exit;
    }
    $token = bin2hex(random_bytes(32));
    $expiracion = (new DateTime())->modify('+1 hour')->format('Y-m-d H:i:s');

    $stmt = $pdo->prepare("INSERT INTO recuperacion_contrasenas (usuario_id, token, expiracion) VALUES (?, ?, ?)");
    $stmt->execute([$usuario['id'], $token, $expiracion]);


    $resetUrl = BASE_URL . "restablecer_contrasena.php?token=" . $token;
    $asunto = "Recuperacion de Contrasena";
    //$mensaje = "<h1>Solicitud de recuperación</h1>
    // <p>Haz clic en el siguiente enlace para restablecer tu contraseña:</p>
    //<a href='$resetUrl' style='background:#007bff;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;'>Restablecer Contraseña</a>
    //                    <p>Si no solicitaste este cambio, ignora este mensaje.</p>";


    $mensajeHTML = '
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
            body {
                font-family: Arial, sans-serif;
                background: #f9f9f9;
                margin: 0;
                padding: 0;
            }
            .container {
                width: 100%;
                max-width: 600px;
                margin: 20px auto;
                background: #ffffff;
                border-radius: 8px;
                padding: 20px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            }
            .header {
                background: #007bff;
                padding: 20px;
                border-radius: 8px 8px 0 0;
                text-align: center;
                color: #ffffff;
            }
            .header h1 {
                margin: 0;
                font-size: 24px;
            }
            .content {
                padding: 20px;
            }
            .content p {
                font-size: 16px;
                color: #333333;
                line-height: 1.5;
            }
            .button-container {
                text-align: center;
                margin: 30px 0;
            }
            .btn {
                display: inline-block;
                padding: 12px 20px;
                font-size: 18px;
                color: #ffffff;
                background: #28a745;
                text-decoration: none;
                border-radius: 5px;
            }
            .footer {
                margin-top: 20px;
                font-size: 14px;
                color: #777777;
                text-align: center;
            }
            </style>
        </head>
        <body>
            <div class="container">
            <div class="header">
                <h1>Recupera tu Contraseña</h1>
            </div>
            <div class="content">
                <p>Hola,</p>
                <p>Hemos recibido una solicitud para restablecer la contraseña en tu cuenta del Sistema de Reservas.</p>
                <p>Para continuar, por favor haz clic en el siguiente botón:</p>
                <div class="button-container">
                <a href="' . $resetUrl . '" class="btn">Restablecer Contraseña</a>
                </div>
                <p>Este enlace expirará en 1 hora. Si no pediste restablecer tu contraseña, por favor ignora este mensaje.</p>
            </div>
            <div class="footer">
                <p>Si el botón no funciona, copia y pega el siguiente enlace en tu navegador:</p>
                <p>' . $resetUrl . '</p>
            </div>
            </div>
        </body>
        </html>';

    enviarCorreo2($email, $asunto, $mensajeHTML);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Enlace Enviado - Recuperación de Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            max-width: 600px;
            margin: 100px auto;
            text-align: center;
        }

        .alert-custom {
            font-size: 18px;
            border: 1px solid #28a745;
            border-left-width: 5px;
            padding: 20px;
            border-radius: 8px;
            background-color: #e9f7ef;
        }

        .btn-home {
            margin-top: 20px;
            font-size: 18px;
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="alert alert-success alert-custom" role="alert">
            Se ha enviado un enlace para la recuperación de contraseña a tu correo electrónico.
        </div>
        <a href="index.php" class="btn btn-primary btn-home">Volver al index</a>
    </div>
</body>

</html>