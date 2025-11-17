<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['token'];
    $nuevaContrasena = $_POST['password'];

    $stmt = $pdo->prepare("SELECT usuario_id FROM recuperacion_contrasenas WHERE token = ?");
    $stmt->execute([$token]);
    $registro = $stmt->fetch();

    if ($registro) {
        $password_hash = password_hash($nuevaContrasena, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        $stmt->execute([$password_hash, $registro['usuario_id']]);

        $stmt = $pdo->prepare("DELETE FROM recuperacion_contrasenas WHERE usuario_id = ?");
        $stmt->execute([$registro['usuario_id']]);

        // echo "<p style='color:green;'>Tu contraseña ha sido restablecida. <a href='login.php'>Inicia sesión</a>.</p>";
        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Contraseña Restablecida</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body {
                    background-color: #f8f9fa;
                }
                .success-box {
                    max-width: 500px;
                    margin: 100px auto;
                    background-color: white;
                    padding: 40px;
                    border-radius: 10px;
                    text-align: center;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                }
                .btn-login {
                    background-color: #5563DE;
                    color: white;
                }
                .btn-login:hover {
                    background-color: #3e4db3;
                }
            </style>
        </head>
        <body>
            <div class="success-box">
                <h3 class="text-success">¡Contraseña restablecida!</h3>
                <p>Tu nueva contraseña ha sido registrada correctamente.</p>
                <a href="login.php" class="btn btn-login mt-3">Iniciar sesión</a>
            </div>
        </body>
        </html>';
    } else {
        // echo "<p style='color:red;'>El enlace es inválido.</p>";
        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Error</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body {
                    background-color: #f8f9fa;
                }
                .error-box {
                    max-width: 500px;
                    margin: 100px auto;
                    background-color: white;
                    padding: 40px;
                    border-radius: 10px;
                    text-align: center;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                }
            </style>
        </head>
        <body>
            <div class="error-box">
                <h3 class="text-danger">Enlace inválido</h3>
                <p>Este enlace ya fue usado o es incorrecto.</p>
                <a href="olvide_contrasena.php" class="btn btn-outline-danger mt-3">Intentar de nuevo</a>
            </div>
        </body>
        </html>';
    }
}
