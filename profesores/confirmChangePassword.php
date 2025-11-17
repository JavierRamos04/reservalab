<?php
require_once '../config.php';
require_once '../includes/functions.php';

if (!isset($_GET['token'])) {
  $mensaje = "Token no especificado.";
  $exito = false;
} else {
  $token = $_GET['token'];
  $expirationTime = 15 * 60;

  $stmt = $pdo->prepare("SELECT * FROM password_change_requests WHERE token = ? AND used = 0");
  $stmt->execute([$token]);
  $request = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$request) {
    $mensaje = "Token inválido o la solicitud ha caducado.";
    $exito = false;
  } else {
    $requestedAt = strtotime($request['requested_at']);
    if ((time() - $requestedAt) > $expirationTime) {
      $stmtUpdate = $pdo->prepare("UPDATE password_change_requests SET used = 1 WHERE id = ?");
      $stmtUpdate->execute([$request['id']]);
      $mensaje = "La solicitud ha caducado. Por favor, vuelve a solicitar el cambio de contraseña.";
      $exito = false;
    } else {
      $stmtUpdate = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
      if ($stmtUpdate->execute([$request['new_password'], $request['user_id']])) {
        $stmtMark = $pdo->prepare("UPDATE password_change_requests SET used = 1 WHERE id = ?");
        $stmtMark->execute([$request['id']]);
        $mensaje = "¡Tu contraseña ha sido actualizada exitosamente!";
        logActivity($pdo, $request['user_id'], "Cambio de contraseña", "La contraseña fue cambiada exitosamente.");

        $exito = true;
      } else {
        $mensaje = "Error al actualizar la contraseña. Intenta de nuevo.";
        $exito = false;
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Confirmación de Cambio de Contraseña</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f4f4;
    }

    .card {
      max-width: 500px;
      margin: auto;
      margin-top: 100px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="card p-4">
      <?php if ($exito): ?>
        <h2 class="card-title text-center text-success">¡Éxito!</h2>
        <div class="card-body">
          <p class="text-center"><?php echo $mensaje; ?></p>
          <p class="text-center">Serás redirigido en 5 segundos a la página de inicio de sesión.</p>
          <div class="text-center mt-4">
            <a href="login.php" class="btn btn-primary">Ir a Iniciar Sesión</a>
          </div>
        </div>
      <?php else: ?>
        <h2 class="card-title text-center text-danger">Error</h2>
        <div class="card-body">
          <p class="text-center"><?php echo $mensaje; ?></p>
          <div class="text-center mt-4">
            <a href="perfil.php" class="btn btn-secondary">Volver a Perfil</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php if ($exito): ?>
    <script>
      setTimeout(function() {
        window.location.href = "../login.php";
      }, 5000);
    </script>
  <?php endif; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>