<?php
require_once 'config.php';
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  if (loginUser($email, $password, $pdo)) {
    $stmt = $pdo->prepare("SELECT id, nombre, email, rol FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    logActivity($pdo, $usuario['id'], "Inicio de sesión", "IP: " . $_SERVER['REMOTE_ADDR']);

    if ($usuario['rol'] === 'admin') {
      header("Location: ./admin/");
    } else {
      header("Location: ./profesores/dashboard.php");
    }
    exit;
  } else {
    $error = "Credenciales inválidas o cuenta no activada.";
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión | ReservaLab</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />

  <style>
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
      background: url('assets/images/image6.jpg') center center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(3px);
      z-index: 1;
    }

    .login-container {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 2.5rem;
      max-width: 420px;
      width: 100%;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
      animation: fadeInUp 1s ease forwards;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .login-header {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .login-header h2 {
      font-family: 'Montserrat', sans-serif;
      color: #fff;
      font-size: 2rem;
    }

    .login-header p {
      color: #ddd;
      font-size: 0.95rem;
    }

    .input-group-text {
      background-color: rgba(255, 255, 255, 0.8);
      border: none;
      border-top-left-radius: 12px;
      border-bottom-left-radius: 12px;
      color: #555;
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.85);
      border: none;
      border-top-right-radius: 12px;
      border-bottom-right-radius: 12px;
      padding: 0.75rem 1rem;
    }


    .form-control:focus {
      box-shadow: 0 0 0 0.2rem rgba(85, 99, 222, 0.4);
    }

    .btn-login {
      width: 100%;
      padding: 0.75rem;
      background: #3b4ecb;
      color: #fff;
      font-weight: 600;
      border: none;
      border-radius: 50px;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background: #2f3fc2;
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    .text-link {
      text-align: center;
      margin-top: 1rem;
    }

    .text-link a {
      color: #fff;
      font-size: 0.9rem;
      text-decoration: none;
    }

    .text-link a:hover {
      text-decoration: underline;
    }

    .alert {
      font-size: 0.9rem;
      padding: 0.5rem;
    }





    .text-center a {
      color: #d0d6ff;
      text-decoration: none;
    }

    .text-center a:hover {
      text-decoration: underline;
    }

    .text-white-light {
      color: #ddd;
    }


    @media (max-width: 576px) {
      .login-container {
        padding: 2rem 1.5rem;
        margin: 1rem;
      }
    }
  </style>
</head>

<body>
  <div class="overlay"></div>

  <div class="login-container" data-aos="zoom-in">
    <div class="login-header">
      <h2><i class="fa-solid fa-calendar-days me-2"></i>ReservaLab</h2>
      <p>Sistema de reserva de aulas</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
        <input type="email" name="email" class="form-control" placeholder="Correo institucional" required>
      </div>

      <div class="input-group mb-3">
        <span class="input-group-text"><i class="fas fa-lock"></i></span>
        <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
      </div>

      <button type="submit" class="btn btn-login">
        <i class="fa-solid fa-sign-in-alt me-2"></i>Entrar
      </button>
    </form>


    <!-- <div class="text-link">
      <p><a href="olvide_contrasena.php"><i class="fas fa-key me-1"></i>¿Olvidaste tu contraseña?</a></p>
      <p>¿No tienes cuenta? <a href="registrar.php">Regístrate</a></p>
      <p><a href="index.php"><i class="fas fa-arrow-left me-1"></i>Volver al inicio</a></p>
    </div> -->
    <hr class="my-4">

    <div class="text-center">
      <!-- <p class="text-white-light">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p> -->

      <p class="text-white-light"><a href="olvide_contrasena.php"><i class="fas fa-key me-1"></i>¿Olvidaste tu contraseña?</a></p>
      <p class="text-white-light">¿No tienes cuenta? <a href="registrar.php">Regístrate</a></p>
      <p><a href="index.php"><i class="bi bi-house-door"></i> Volver al inicio</a></p>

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