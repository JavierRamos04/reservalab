<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/email.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nombre    = trim($_POST['nombre']);
  $email     = trim($_POST['email']);
  $password  = $_POST['password'];
  $confirmar = $_POST['confirmar'];

  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/', $email)) {
    $error = "El correo debe ser válido y pertenecer a gmail.com";
  } elseif ($password !== $confirmar) {
    $error = "Las contraseñas no coinciden";
  } else {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
      $error = "El correo ya está registrado";
    } else {
      $password_hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol, verificado) VALUES (?, ?, ?, 'profesor', 0)");
      if ($stmt->execute([$nombre, $email, $password_hash])) {
        $usuario_id = $pdo->lastInsertId();
        $token = bin2hex(random_bytes(32));
        $expiracion = (new DateTime())->modify('+1 day')->format('Y-m-d H:i:s');
        $stmtToken = $pdo->prepare("INSERT INTO verificacion_cuentas (usuario_id, token, expiracion) VALUES (?, ?, ?)");
        $stmtToken->execute([$usuario_id, $token, $expiracion]);


        // $sevidorWeb = "192.168.0.20";

        $confirmUrl = BASE_URL . "confirmar.php?token=" . $token;
        $asunto = "Verificación de correo electrónico";
        $mensajeHTML = '
<html>
<head>
  <meta charset="utf-8">
  <title>Confirmación de Cuenta</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family: Arial, sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <td align="center" style="padding:40px 0;">
        <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
          <tr>
            <td align="center" style="background-color:#5563DE; color:#ffffff; padding:20px; border-radius:10px 10px 0 0;">
              <h2 style="margin:0;">Bienvenido al Sistema de Reservas</h2>
            </td>
          </tr>
          <tr>
            <td style="padding:30px; color:#333333; font-size:16px;">
              <p>Hola,</p>
              <p>Gracias por registrarte. Para activar tu cuenta, haz clic en el siguiente botón:</p>
              <p style="text-align:center; margin:30px 0;">
                <a href="' . $confirmUrl . '" style="background-color:#28a745; color:#ffffff; padding:12px 24px; text-decoration:none; border-radius:5px; font-size:16px;">Confirmar Cuenta</a>
              </p>
              <p>Si el botón no funciona, copia y pega el siguiente enlace en tu navegador:</p>
              <p style="font-size:14px; color:#888888;">' . $confirmUrl . '</p>
            </td>
          </tr>
          <tr>
            <td align="center" style="font-size:12px; color:#aaaaaa; padding:15px; border-top:1px solid #eeeeee;">
              © ' . date("Y") . ' Sistema de Reservas. Todos los derechos reservados.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>';
        $exitoEnvio = enviarCorreo2($email, $asunto, $mensajeHTML);
        $success = "Te has registrado correctamente. Revisa tu correo para confirmar tu cuenta.";
      } else {
        $error = "Error al registrar el usuario";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Registro - ReservaLab</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: url('assets/images/image7.jpg') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      overflow: hidden;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(6px);
      z-index: 0;
    }

    .register-container {
      position: relative;
      z-index: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100%;
      padding: 20px;
    }

    .register-card {
      width: 100%;
      max-width: 500px;
      background: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 20px;
      padding: 40px 30px;
      backdrop-filter: blur(12px);
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
      animation: fadeInUp 0.8s ease;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .register-card h2 {
      text-align: center;
      color: #fff;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .input-group {
      margin-bottom: 20px;
      position: relative;
    }

    .input-group .form-control {
      padding-left: 15px;
      height: 48px;
      border-radius: 30px;
      border: none;
      background: rgba(255, 255, 255, 0.9);
      font-size: 15px;
    }

    .input-group .form-control:focus {
      box-shadow: 0 0 0 0.25rem rgba(85, 99, 222, 0.5);
    }

    /* .input-group-text {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      background: none;
      border: none;
      font-size: 18px;
      color: #333;
    } */
    .input-group-text {
      background-color: rgba(255, 255, 255, 0.8);
      border: none;
      border-top-left-radius: 12px;
      border-bottom-left-radius: 12px;
      color: #555;
    }

    .btn-register {
      background: linear-gradient(135deg, #5563DE, #7585f1);
      color: #fff;
      font-weight: 600;
      font-size: 16px;
      border-radius: 30px;
      padding: 12px;
      width: 100%;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-register:hover {
      background: #4450cc;
      transform: scale(1.02);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }

    .text-white-light {
      color: #ddd;
    }

    .form-text {
      font-size: 13px;
      color: #ddd;
      margin-top: -10px;
      margin-bottom: 10px;
    }

    .text-center a {
      color: #d0d6ff;
      text-decoration: none;
    }

    .text-center a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="register-container">
    <div class="register-card" data-aos="zoom-in">
      <h2><i class="bi bi-person-plus"></i> Crear cuenta</h2>
      <?php if (!empty($error)) : ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
      <?php elseif (!empty($success)) : ?>
        <div class="alert alert-success text-center"><?= $success ?></div>
      <?php endif; ?>

      <form method="POST" action="registrar.php">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="nombre" class="form-control" placeholder="Nombre completo" required>
        </div>

        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" name="email" class="form-control" placeholder="Correo institucional" required>
        </div>

        <div class="form-text">* Solo se aceptan correos @gmail.com</div>

        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
        </div>

        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" name="confirmar" class="form-control" placeholder="Confirmar contraseña" required>
        </div>

        <button type="submit" class="btn-register mt-2">Registrarse</button>
      </form>

      <hr class="my-4">

      <div class="text-center">
        <p class="text-white-light">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
        <p><a href="index.php"><i class="bi bi-house-door"></i> Volver al inicio</a></p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });
  </script>
</body>

</html>