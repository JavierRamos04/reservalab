<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ob_start();

require_once "../config.php";
require_once "../includes/functions.php";
header('Content-Type: application/json');

if (!isset($_SESSION['usuario'])) {
  echo json_encode(['status' => 'error', 'message' => 'No autenticado']);
  exit;
}

$usuario_id   = $_SESSION['usuario']['id'];
$recurso_id   = isset($_POST['recurso_id']) ? trim($_POST['recurso_id']) : '';
$fecha_inicio = isset($_POST['fecha_inicio']) ? trim($_POST['fecha_inicio']) : '';
$fecha_fin    = isset($_POST['fecha_fin']) ? trim($_POST['fecha_fin']) : '';
$csrf_token   = $_POST['csrf_token'] ?? '';


if (!isset($_SESSION['csrf_token']) || $csrf_token !== $_SESSION['csrf_token']) {
  echo json_encode(['status' => 'error', 'message' => 'Token CSRF inválido']);
  exit;
}



if ($recurso_id === '' || $fecha_inicio === '' || $fecha_fin === '') {
  echo json_encode(['status' => 'error', 'message' => 'Datos incompletos']);
  exit;
}


$inicioDate = date("Y-m-d", strtotime($fecha_inicio));
$finDate    = date("Y-m-d", strtotime($fecha_fin));
if ($inicioDate !== $finDate) {
  echo json_encode(['status' => 'error', 'message' => 'La reserva debe iniciarse y concluir el mismo día.']);
  exit;
}

try {
  $inicio = new DateTime($fecha_inicio);
  $fin    = new DateTime($fecha_fin);
  $ahora  = new DateTime();
  $limite = (new DateTime())->modify('+1 week');
} catch (Exception $e) {
  echo json_encode(['status' => 'error', 'message' => 'Fechas inválidas']);
  exit;
}

if ($inicio >= $fin) {
  echo json_encode(['status' => 'error', 'message' => 'La fecha/hora de inicio debe ser menor que la de fin']);
  exit;
}

if ($inicio < $ahora) {
  echo json_encode(['status' => 'error', 'message' => 'No se puede reservar en el pasado']);
  exit;
}

$diff = $ahora->diff($inicio);
$minutosPrevios = $diff->h * 60 + $diff->i;
if ($minutosPrevios < 60) {
  echo json_encode(['status' => 'error', 'message' => 'La reserva debe hacerse con al menos 1 hora de anticipación']);
  exit;
}

if ($inicio > $limite) {
  echo json_encode(['status' => 'error', 'message' => 'La fecha de inicio debe estar dentro de la próxima semana']);
  exit;
}

$stmt = $pdo->prepare("SELECT * FROM reservas 
    WHERE recurso_id = ? AND estado IN ('confirmada','pendiente')
    AND ((fecha_inicio <= ? AND fecha_fin > ?) OR (fecha_inicio < ? AND fecha_fin >= ?))");
$stmt->execute([$recurso_id, $fecha_inicio, $fecha_inicio, $fecha_fin, $fecha_fin]);
if ($stmt->fetch()) {
  echo json_encode(['status' => 'error', 'message' => 'El horario ya está reservado']);
  exit;
}

$token = bin2hex(random_bytes(16));

$stmt = $pdo->prepare("INSERT INTO reservas (usuario_id, recurso_id, fecha_inicio, fecha_fin, estado, token)
                       VALUES (?, ?, ?, ?, 'pendiente', ?)");
if (!$stmt->execute([$usuario_id, $recurso_id, $fecha_inicio, $fecha_fin, $token])) {
  echo json_encode(['status' => 'error', 'message' => 'Error al crear la reserva']);
  exit;
}

logActivity($pdo, $usuario_id, "Reserva creada", "Reserva ID: " . $pdo->lastInsertId());

require_once "../includes/email.php";

// $servidor = "192.168.0.21";
$confirmUrl = BASE_URL . "profesores/confirmReservation.php?token=" . $token;
$asunto = "Confirma tu Reserva";
// $mensaje = '
// <html>
//   <head>
//     <meta charset="utf-8">
//     <title>Confirmación de Reserva</title>
//   </head>
//   <body style="margin:0; padding:0; background-color:#f4f4f4;">
//     <table border="0" cellpadding="0" cellspacing="0" width="100%">
//       <tr>
//         <td align="center">
//           <table border="0" cellpadding="20" cellspacing="0" style="border:1px solid #cccccc; border-radius:5px; background-color:#ffffff;" width="600">
//             <tr>
//               <td align="center" style="font-family: Arial, sans-serif; font-size:16px; color:#333333;">
//                 <h1 style="color:#333333;">Confirmación de Reserva</h1>
//                 <p>Has creado una reserva para el recurso seleccionado desde <strong>' . htmlspecialchars($fecha_inicio) . '</strong> hasta <strong>' . htmlspecialchars($fecha_fin) . '</strong>.</p>
//                 <p>Por favor, confirma tu reserva haciendo clic en el siguiente botón:</p>
//                 <table border="0" cellspacing="0" cellpadding="0">
//                   <tr>
//                     <td align="center" style="border-radius:5px;" bgcolor="#28a745">
//                       <a href="' . htmlspecialchars($confirmUrl) . '" target="_blank" style="font-size:16px; font-family: Arial, sans-serif; color:#ffffff; text-decoration:none; padding:12px 20px; display:inline-block;">
//                         Confirmar Reserva
//                       </a>
//                     </td>
//                   </tr>
//                 </table>
//                 <p style="margin-top:20px;">Si el botón no funciona, copia este enlace en tu navegador:<br>
//                   <a href="' . htmlspecialchars($confirmUrl) . '">' . htmlspecialchars($confirmUrl) . '</a>
//                 </p>
//               </td>
//             </tr>
//           </table>
//         </td>
//       </tr>
//     </table>
//   </body>
// </html>';

$mensaje = '
<html>
<head>
  <meta charset="utf-8">
  <title>Confirmación de Reserva</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding: 30px 0;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="20" cellspacing="0" style="background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); font-family: Arial, sans-serif;">
          <tr>
            <td align="center" style="background-color: #28a745; color: white; font-size: 24px; border-radius: 10px 10px 0 0;">
              Confirmación de Reserva
            </td>
          </tr>
          <tr>
            <td style="color: #333; font-size: 16px;">
              <p>Hola,</p>
              <p>Has generado una reserva desde <strong>' . htmlspecialchars($fecha_inicio) . '</strong> hasta <strong>' . htmlspecialchars($fecha_fin) . '</strong>.</p>
              <p>Para confirmar tu reserva, haz clic en el siguiente botón:</p>
              <p style="text-align: center;">
                <a href="' . htmlspecialchars($confirmUrl) . '" style="background-color: #28a745; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px; display: inline-block; font-weight: bold;">
                  Confirmar Reserva
                </a>
              </p>
              <p style="font-size: 14px; color: #777;">Si no puedes hacer clic en el botón, copia y pega este enlace en tu navegador:<br>
                <a href="' . htmlspecialchars($confirmUrl) . '">' . htmlspecialchars($confirmUrl) . '</a>
              </p>
            </td>
          </tr>
          <tr>
            <td align="center" style="font-size: 12px; color: #aaa;">
              © ' . date("Y") . ' Sistema de Reservas. Todos los derechos reservados.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>';


if (!enviarCorreo2($_SESSION['usuario']['email'], $asunto, $mensaje)) {
  error_log("Error al enviar correo a: " . $_SESSION['usuario']['email']);
}

echo json_encode(['status' => 'success', 'message' => 'Reserva creada correctamente. Revisa tu correo para confirmar la reserva.']);

ob_end_flush();
