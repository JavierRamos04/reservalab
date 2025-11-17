<?php
require_once '../config.php';
require_once '../includes/functions.php';
if (!isset($_SESSION['usuario'])) {
  header("Location: ../login.php");
  exit;
}

$user = $_SESSION['usuario'];
if (!isset($_GET['id']) && !isset($_POST['id'])) {
  die("Reserva no especificada.");
}
$reserva_id = (int)(isset($_GET['id']) ? $_GET['id'] : $_POST['id']);

$stmt = $pdo->prepare("SELECT * FROM reservas WHERE id = ? AND usuario_id = ?");
$stmt->execute([$reserva_id, $user['id']]);
$reserva = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$reserva) {
  die("Reserva no encontrada o no le pertenece.");
}

$success = "";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $csrf_token = $_POST['csrf_token'] ?? '';
  if (!isset($_SESSION['csrf_token']) || $csrf_token !== $_SESSION['csrf_token']) {
    die("Token CSRF inválido.");
  }

  $password_input = $_POST['password'] ?? '';
  $stmt = $pdo->prepare("SELECT password FROM usuarios WHERE id = ?");
  $stmt->execute([$user['id']]);
  $user_data = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$user_data || !password_verify($password_input, $user_data['password'])) {
    $error = "La contraseña ingresada no es correcta.";
  } else {
    $stmt_cancel = $pdo->prepare("UPDATE reservas SET estado = 'cancelada' WHERE id = ?");
    if ($stmt_cancel->execute([$reserva_id])) {



      logActivity($pdo, $user['id'], "Reserva cancelada", "Reserva ID: " . $reserva_id);

      require_once '../includes/email.php';
      $asunto = "Reserva Cancelada";

      // $mensaje = '
      //       <html>
      //         <head>
      //           <meta charset="utf-8">
      //           <title>Reserva Cancelada</title>
      //         </head>
      //         <body style="margin:0; padding:0; background-color:#f4f4f4;">
      //           <table border="0" cellpadding="0" cellspacing="0" width="100%">
      //             <tr>
      //               <td align="center">
      //                 <table border="0" cellpadding="20" cellspacing="0" style="border:1px solid #cccccc; border-radius:5px; background-color:#ffffff;" width="600">
      //                   <tr>
      //                     <td align="center" style="font-family: Arial, sans-serif; font-size:16px; color:#333333;">
      //                       <h1 style="color:#333333;">Reserva Cancelada</h1>
      //                       <p>Estimado ' . htmlspecialchars($user['nombre']) . ',</p>
      //                       <p>Tu reserva para el recurso <strong>' . htmlspecialchars($reserva['recurso_id']) . '</strong> (desde <strong>' . htmlspecialchars($reserva['fecha_inicio']) . '</strong> hasta <strong>' . htmlspecialchars($reserva['fecha_fin']) . '</strong>) ha sido cancelada exitosamente.</p>
      //                       <p>Si tienes alguna duda, por favor contacta al administrador.</p>
      //                     </td>
      //                   </tr>
      //                 </table>
      //               </td>
      //             </tr>
      //           </table>
      //         </body>
      //       </html>';
      $mensaje = '
<html>
  <head>
    <meta charset="utf-8">
    <title>Reserva Cancelada</title>
  </head>
  <body style="font-family:Helvetica, sans-serif; background:#f2f2f2; margin:0; padding:0;">
    <table width="100%" cellpadding="0" cellspacing="0">
      <tr>
        <td align="center" style="padding:40px 0;">
          <table width="600" style="background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            <tr style="background:#e74c3c; color:#fff;">
              <td style="padding:20px; text-align:center;">
                <h2 style="margin:0;">🚫 Reserva Cancelada</h2>
              </td>
            </tr>
            <tr>
              <td style="padding:30px; color:#444;">
                <p>Hola <strong>' . htmlspecialchars($user['nombre']) . '</strong>,</p>
                <p>Tu reserva para el recurso <strong>' . htmlspecialchars($reserva['recurso_id']) . '</strong> ha sido cancelada correctamente.</p>
                <p><strong>Desde:</strong> ' . htmlspecialchars($reserva['fecha_inicio']) . '<br>
                   <strong>Hasta:</strong> ' . htmlspecialchars($reserva['fecha_fin']) . '</p>
                <p style="margin-top:20px;">Si no solicitaste esta acción, contacta al administrador de inmediato.</p>
              </td>
            </tr>
            <tr>
              <td style="background:#f9f9f9; padding:15px; text-align:center; font-size:12px; color:#888;">
                Este correo fue generado automáticamente. Por favor no respondas directamente a este mensaje.
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
</html>';

      if (!enviarCorreo2($user['email'], $asunto, $mensaje)) {
        error_log("Error al enviar correo a: " . $user['email']);
      }
      $success = "La reserva ha sido cancelada exitosamente.";
    } else {
      $error = "Error al cancelar la reserva. Intenta nuevamente.";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Cancelar Reserva</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
  <div class="container mt-5">
    <h1>Cancelar Reserva</h1>
    <?php if (!empty($success)): ?>
      <div class="alert alert-success" role="alert">
        <?php echo $success; ?>
      </div>
      <a href="mis_reservas.php" class="btn btn-primary">Volver a Mis Reservas</a>
    <?php elseif (!empty($error)): ?>
      <div class="alert alert-danger" role="alert">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>

    <?php if (empty($success)): ?>
      <p>Para confirmar la cancelación de la reserva, por favor ingresa tu contraseña.</p>
      <form action="cancelReservation.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $reserva_id; ?>">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <div class="mb-3">
          <label for="password" class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" id="password" required>
        </div>
        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de cancelar esta reserva?');">Cancelar Reserva</button>
        <a href="mis_reservas.php" class="btn btn-secondary">Volver</a>
      </form>
    <?php endif; ?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>