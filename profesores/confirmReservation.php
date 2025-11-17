<?php
require_once '../config.php';
$mensaje = "";

if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $pdo->prepare("SELECT id, estado FROM reservas WHERE token = ? AND estado = 'pendiente'");
    $stmt->execute([$token]);
    $reserva = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($reserva) {
        $stmt = $pdo->prepare("UPDATE reservas SET estado = 'confirmada', token = NULL WHERE id = ?");
        $stmt->execute([$reserva['id']]);
        $mensaje = "¡Reserva confirmada exitosamente!";
    } else {
        $mensaje = "Token inválido o la reserva ya fue confirmada/cancelada.";
    }
} else {
    $mensaje = "No se proporcionó ningún token de verificación.";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Confirmación de Reserva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 600px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .btn-home {
            background-color: #5563DE;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 20px;
            text-decoration: none;
        }

        .btn-home:hover {
            background-color: #455ac1;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Confirmación de Reserva</h1>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
        <a href="dashboard.php" class="btn-home">Volver al Dashboard</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>