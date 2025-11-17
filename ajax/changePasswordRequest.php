<?php
require_once '../config.php';
require_once '../includes/functions.php'; 
require_once '../includes/email.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['status' => 'error', 'message' => 'Método no permitido.']);
  exit;
}

$csrf_token = $_POST['csrf_token'] ?? '';
if (!isset($_SESSION['csrf_token']) || $csrf_token !== $_SESSION['csrf_token']) {
  echo json_encode(['status' => 'error', 'message' => 'Token CSRF inválido.']);
  exit;
}

$currentPassword    = $_POST['currentPassword'] ?? '';
$newPassword        = $_POST['newPassword'] ?? '';
$confirmNewPassword = $_POST['confirmNewPassword'] ?? '';

if (empty($currentPassword) || empty($newPassword) || empty($confirmNewPassword)) {
  echo json_encode(['status' => 'error', 'message' => 'Todos los campos son obligatorios.']);
  exit;
}

if ($newPassword !== $confirmNewPassword) {
  echo json_encode(['status' => 'error', 'message' => 'La nueva contraseña no coincide con la confirmación.']);
  exit;
}

$stmt = $pdo->prepare("SELECT password FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario']['id']]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$userData || !password_verify($currentPassword, $userData['password'])) {
  echo json_encode(['status' => 'error', 'message' => 'La contraseña actual es incorrecta.']);
  exit;
}

$token = bin2hex(random_bytes(16));

$hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$stmtInsert = $pdo->prepare("INSERT INTO password_change_requests (user_id, token, new_password, requested_at) VALUES (?, ?, ?, NOW())");
if (!$stmtInsert->execute([$_SESSION['usuario']['id'], $token, $hashedNewPassword])) {
  echo json_encode(['status' => 'error', 'message' => 'Error al crear la solicitud.']);
  exit;
}

// $servidor = "192.168.0.21";
$confirmUrl = BASE_URL . "profesores/confirmChangePassword.php?token=" . $token;

$asunto = "Confirmacion de Cambio de Contrasena";
$mensaje = '
<html>
  <head>
    <meta charset="utf-8">
    <title>Confirmación de Cambio de Contraseña</title>
  </head>
  <body style="margin:0; padding:0; background-color:#f4f4f4;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
      <tr>
        <td align="center">
          <table border="0" cellpadding="20" cellspacing="0" style="border:1px solid #cccccc; border-radius:5px; background-color:#ffffff; max-width:600px;">
            <tr>
              <td align="center" style="background-color:#5563DE; color:#ffffff; font-family: Arial, sans-serif; font-size:24px;">
                Confirmación de Cambio de Contraseña
              </td>
            </tr>
            <tr>
              <td style="font-family: Arial, sans-serif; font-size:16px; color:#333333;">
                <p>Has solicitado cambiar tu contraseña para el sistema de reservas.</p>
                <p>Para confirmar esta acción, haz clic en el siguiente botón:</p>
                <table border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td align="center" style="border-radius:5px;" bgcolor="#28a745">
                      <a href="' . $confirmUrl . '" target="_blank" style="font-size:16px; font-family: Arial, sans-serif; color:#ffffff; text-decoration:none; padding:12px 20px; display:inline-block;">
                        Confirmar Cambio de Contraseña
                      </a>
                    </td>
                  </tr>
                </table>
                <p>Si no solicitaste este cambio, ignora este correo.</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
</html>';


// $mensaje = '
// <html>
//   <head>
//     <meta charset="utf-8">
//     <title>Cambio de Contraseña</title>
//   </head>
//   <body style="margin:0; padding:0; background-color:#f8f9fa; font-family:Helvetica, sans-serif;">
//     <table width="100%" cellpadding="0" cellspacing="0">
//       <tr>
//         <td align="center" style="padding:40px 0;">
//           <table width="600" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
//             <tr>
//               <td style="background-color:#4a90e2; color:#ffffff; padding:20px; text-align:center;">
//                 <h2 style="margin:0;">🔐 Cambio de Contraseña</h2>
//               </td>
//             </tr>
//             <tr>
//               <td style="padding:30px; color:#333333; font-size:16px;">
//                 <p>Recibimos una solicitud para cambiar tu contraseña.</p>
//                 <p>Haz clic en el siguiente botón para continuar:</p>
//                 <p style="text-align:center; margin:25px 0;">
//                   <a href="' . $confirmUrl . '" style="background-color:#28a745; color:#ffffff; padding:12px 20px; text-decoration:none; border-radius:5px;">
//                     Confirmar cambio
//                   </a>
//                 </p>
//                 <p style="color:#555;">Si no solicitaste este cambio, ignora este correo. Tu cuenta seguirá segura.</p>
//               </td>
//             </tr>
//             <tr>
//               <td style="background-color:#f1f1f1; padding:15px; text-align:center; font-size:13px; color:#888888;">
//                 Este mensaje fue enviado automáticamente por el Sistema de Reservas.
//               </td>
//             </tr>
//           </table>
//         </td>
//       </tr>
//     </table>
//   </body>
// </html>';









if (enviarCorreo2($_SESSION['usuario']['email'], $asunto, $mensaje)) {
  echo json_encode(['status' => 'success', 'message' => 'Se ha enviado un correo para confirmar el cambio de contraseña.']);
} else {
  echo json_encode(['status' => 'error', 'message' => 'No se pudo enviar el correo. Inténtalo de nuevo.']);
}
