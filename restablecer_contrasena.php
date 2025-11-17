<?php
require_once 'config.php';

$token = $_GET['token'] ?? '';
$mensaje = '';

if ($token) {
    $stmt = $pdo->prepare("SELECT usuario_id, expiracion FROM recuperacion_contrasenas WHERE token = ?");
    $stmt->execute([$token]);
    $registro = $stmt->fetch();

    if ($registro) {
        $expiracion = new DateTime($registro['expiracion']);
        $ahora = new DateTime();
        if ($ahora > $expiracion) {
            $mensaje = "El enlace de recuperación ha expirado. Solicita uno nuevo.";
        }
    } else {
        $mensaje = "Token inválido.";
    }
} else {
    $mensaje = "Token no proporcionado.";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
        }

        .container {
            max-width: 500px;
            margin-top: 100px;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card-title {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .btn-submit {
            background-color: #28a745;
            border: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card p-4">
            <?php if ($mensaje): ?>
                <div class="alert alert-danger"><?php echo $mensaje; ?></div>
            <?php else: ?>
                <h3 class="card-title text-center">Restablecer Contraseña</h3>
                <form method="POST" action="procesar_nueva_contrasena.php">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    <div class="mb-3">
                        <label for="password" class="form-label">Nueva Contraseña</label>
                        <input type="password" class="form-control" name="password" id="password" required>
                    </div>
                    <button type="submit" class="btn btn-submit btn-block w-100">Guardar Nueva Contraseña</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>