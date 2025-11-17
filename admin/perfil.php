<?php
require_once '../config.php';
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Perfil Administrador - Sistema de Reservas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    :root {
      --primary: #007bff;
      --toolcolor: #111827;
      --bg-dark: #2c3e50;
      --light: #f8f9fa;
      --brand-font: 'Roboto', sans-serif;
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    html,
    body {
      margin: 0;
      padding: 0;
      background-color: #f0f2f5;
      font-family: var(--brand-font);
    }

    .navbar {
      background-color: var(--bg-dark);
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
    }

    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1.2px;
    }

    .main-content {
      padding: 80px 30px 30px;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      margin-bottom: 25px;
      background-color: #fff;
    }

    .card-header {
      background-color: var(--primary);
      color: #fff;
      font-size: 1.2rem;
      padding: 15px 20px;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }

    .section-title {
      border-bottom: 2px solid var(--primary);
      padding-bottom: 5px;
      margin: 30px 0 20px;
      color: #333;
    }

    .profile-card,
    .card-form,
    .activity-log {
      background: white;
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
      margin-bottom: 2rem;
    }

    .profile-card {
      padding: 2rem;
    }

    .profile-header {
      display: flex;
      align-items: center;
      gap: 1.5rem;
    }

    .avatar-placeholder {
      width: 100px;
      height: 100px;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 2rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      border: 3px solid #fff;
    }

    .profile-header h3 {
      margin: 0;
      font-weight: 700;
    }

    .profile-info p {
      margin: 0.5rem 0;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="dashboard.php">Panel Admin</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt me-1"></i>Inicio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="perfil.php"><i class="fas fa-user me-1"></i>Perfil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="mis_reservas.php"><i class="fas fa-clipboard-list"></i> Mis Reservas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt me-1"></i>Cerrar Sesión</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid main-content">
    <h1 class="mb-4">Mi Perfil</h1>
    <h2 class="section-title">Datos del Administrador</h2>
    <div class="profile-card">

      <div class="profile-header">
        <?php
        $nombre = htmlspecialchars($usuario['nombre']);
        $iniciales = implode('', array_map(fn($v) => strtoupper($v[0]), explode(' ', $nombre)));
        ?>
        <div class="avatar-placeholder">
          <?php echo $iniciales; ?>
        </div>
        <div>
          <h3><?php echo htmlspecialchars($usuario['nombre']); ?></h3>
          <div class="profile-info">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
            <!-- <p><strong>Rol:</strong> <?php echo htmlspecialchars($usuario['rol']); ?></p> -->
            <p><strong>Rol:</strong>
              <?php echo ($usuario['rol'] == 'admin') ? htmlspecialchars('Administrador') : ''; ?>
            </p>


          </div>
        </div>
      </div>
    </div>


    <h2 class="section-title">Cambiar Contraseña</h2>
    <div class="card">
      <div class="card-header">Cambio de Contraseña</div>
      <div class="card-body">
        <form id="changePasswordForm">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
          <div class="mb-3">
            <label for="currentPassword" class="form-label">Contraseña Actual</label>
            <input type="password" class="form-control" id="currentPassword" name="currentPassword" required>
          </div>
          <div class="mb-3">
            <label for="newPassword" class="form-label">Nueva Contraseña</label>
            <input type="password" class="form-control" id="newPassword" name="newPassword" required>
          </div>
          <div class="mb-3">
            <label for="confirmNewPassword" class="form-label">Confirmar Nueva Contraseña</label>
            <input type="password" class="form-control" id="confirmNewPassword" name="confirmNewPassword" required>
          </div>
          <button type="submit" class="btn btn-primary">Solicitar Cambio de Contraseña</button>
        </form>
      </div>
    </div>

    <h2 class="section-title">Historial de Actividad</h2>
    <?php
    $stmtLogs = $pdo->prepare("SELECT event, details, created_at FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
    $stmtLogs->execute([$usuario['id']]);
    $logs = $stmtLogs->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="card">
      <div class="card-header">Actividad Reciente</div>
      <div class="card-body">
        <?php if (count($logs) > 0): ?>
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Fecha/Hora</th>
                  <th>Evento</th>
                  <th>Detalles</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($logs as $log): ?>
                  <tr>
                    <td><?php echo date("d/m/Y H:i:s", strtotime($log['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($log['event']); ?></td>
                    <td><?php echo htmlspecialchars($log['details']); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p>No se han registrado actividades recientes.</p>
        <?php endif; ?>
      </div>
    </div>

    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-..." crossorigin="anonymous"></script>

  <script>
    // TOAST  
    function mostrarToast(mensaje, tipo) {
      var toastId = 'toast' + Date.now();
      var html = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${tipo} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
          <div class="d-flex">
            <div class="toast-body">${mensaje}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        </div>`;
      $('#toastContainer').append(html);
      var toastEl = document.getElementById(toastId);
      var toast = new bootstrap.Toast(toastEl, {
        delay: 5000
      });
      toast.show();
      toastEl.addEventListener('hidden.bs.toast', function() {
        $(toastEl).remove();
      });
    }

    $('#changePasswordForm').submit(function(e) {
      e.preventDefault();
      $.ajax({
        url: '../ajax/changePasswordRequest.php',
        method: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(response) {
          if (response.status === 'success') {
            mostrarToast(response.message, 'success');
            $('#changePasswordForm')[0].reset();
          } else {
            mostrarToast(response.message, 'danger');
            $('#changePasswordForm')[0].reset();
          }
        },
        error: function() {
          mostrarToast("Error en la petición AJAX", "danger");
        }
      });
    });
  </script>
</body>

</html>