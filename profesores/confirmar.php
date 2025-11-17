<?php
require_once '../config.php';
$token = $_GET['token'] ?? '';
$mensaje = '';
$exito = false;



if ($token) {
    $stmt = $pdo->prepare("SELECT * FROM verificacion_cuentas WHERE token = ?");
    $stmt->execute([$token]);
    $registro = $stmt->fetch();

    // ACTIVAR CUENTA DE USUARIO
    if ($registro) {
        $expiracion = new DateTime($registro['expiracion']);
        $ahora = new DateTime();
        if ($ahora <= $expiracion) {
            
            $stmt = $pdo->prepare("UPDATE usuarios SET verificado = 1 WHERE id = ?");
            $stmt->execute([$registro['usuario_id']]);
            $stmt = $pdo->prepare("DELETE FROM verificacion_cuentas WHERE usuario_id = ?");
            $stmt->execute([$registro['usuario_id']]);
            $mensaje = "¡Cuenta activada correctamente! Ahora puedes iniciar sesión.";


            $exito = true;
        } else {
            $mensaje = "El enlace ha expirado. Solicita un nuevo registro.";
        }
    } else {
        $mensaje = "Token inválido. Verifica el enlace en tu correo.";
    }
} else {
    $mensaje = "No se proporcionó un token de verificación.";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Confirmación de Cuenta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f4f4;
        }

        .container {
            max-width: 600px;
            margin-top: 50px;
            text-align: center;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .card-success {
            border-left: 6px solid #28a745;
        }

        .card-error {
            border-left: 6px solid #dc3545;
        }

        .btn-login {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            font-size: 18px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card p-4 <?php echo $exito ? 'card-success' : 'card-error'; ?>">
            <h2><?php echo $mensaje; ?></h2>
            <?php if ($exito): ?>
                <a href="../login.php" class="btn btn-login mt-3">Iniciar Sesión</a>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>