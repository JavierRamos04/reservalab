<?php
require_once '../config.php';
if (!isset($_SESSION['usuario'])) {
  header("Location: ../login.php");
  exit;
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Perfil - ReservaLab</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root{
      --primary: #111827;
      --toolColor: #f4f7fe;
      --toolColor2: #cbd5e1;
      --brand-font: 'Inter', sans-serif;
      --white : #ffffff;
      --grey: #2a2e34;
      --blue: #1e3a8a;
    }
    body {
      font-family: var(--brand-font);
      background: var(--toolColor);
      margin: 0;
    }

   
    .sidebar {
      background: var(--primary);
      color: var(--white);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      padding: 2rem 1rem;
    }

    .sidebar h2 {
      font-size: 1.6rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 2rem;
    }

    .sidebar a {
      color: var(--toolColor2);
      padding: 0.75rem 1rem;
      margin: 0.25rem 0;
      text-decoration: none;
      border-radius: 8px;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
    }

    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.15);
    }

    .sidebar a i {
      margin-right: 10px;
    }

    .logout-link {
      margin-top: auto;
    }

    .content {
      padding: 3rem;
    }

    .profile-card,
    .card-form,
    .activity-log {
      background: var(--white);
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

    .section-title {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 1rem;
      color: var(--grey);
    }

    .badge-event {
      font-size: 0.85rem;
      background: #e0e7ff;
      color: var(--blue);
      padding: 0.35rem 0.7rem;
      border-radius: 6px;
    }

    .offcanvas-custom {
      background: var(--primary);
      color: var(--toolColor2);
    }

    .offcanvas-custom .offcanvas-header h5 {
      color: var(--toolColor2);
    }

    .offcanvas-custom .offcanvas-body a {
      color: var(--toolColor2) !important;
      text-decoration: none;
      display: block;
      padding: 0.75rem 1rem;
      margin: 0.25rem 0;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .offcanvas-custom .offcanvas-body a:hover {
      background: rgba(255, 255, 255, 0.15);
    }

    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
      .content {
        padding: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-dark bg-dark d-md-none">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">ReservaLab</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </nav>

  <div class="offcanvas offcanvas-start offcanvas-custom" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="offcanvasMenuLabel">ReservaLab</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body">
      <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
      <a href="mis_reservas.php"><i class="fas fa-calendar-alt"></i> Mis Reservas</a>
      <a href="perfil.php"><i class="fas fa-user"></i> Perfil</a>
      <a href="../logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </div>
  </div>

  <div class="container-fluid">
    <div class="row">
      <nav class="col-md-3 col-lg-2 sidebar d-none d-md-flex">
        <h2>ReservaLab</h2>
        <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="mis_reservas.php"><i class="fas fa-calendar-alt"></i> Mis Reservas</a>
        <a href="perfil.php"><i class="fas fa-user"></i> Perfil</a>
        <a href="../logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
      </nav>

      <main class="col-md-9 col-lg-10 content">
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
                <p><strong>Rol:</strong> <?php echo htmlspecialchars($usuario['rol']); ?></p>
              </div>
            </div>
          </div>
        </div>
        <div class="card-form">
          <h4 class="section-title">Cambiar Contraseña</h4>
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
            <button type="submit" class="btn btn-primary">Actualizar Contraseña</button>
          </form>
        </div>

        <?php
        $stmtLogs = $pdo->prepare("SELECT event, details, created_at FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
        $stmtLogs->execute([$usuario['id']]);
        $logs = $stmtLogs->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="activity-log">
          <h4 class="section-title">Actividad Reciente</h4>
          <?php if (count($logs) > 0): ?>
            <div class="table-responsive">
              <table class="table align-middle table-striped">
                <thead>
                  <tr>
                    <th>Fecha</th>
                    <th>Evento</th>
                    <th>Detalles</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($logs as $log): ?>
                    <tr>
                      <td><?php echo date("d/m/Y H:i", strtotime($log['created_at'])); ?></td>
                      <td><span class="badge-event"><?php echo htmlspecialchars($log['event']); ?></span></td>
                      <td><?php echo htmlspecialchars($log['details']); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted">No se han registrado actividades aún.</p>
          <?php endif; ?>
        </div>
      </main>
    </div>
  </div>

  <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    function mostrarToast(mensaje, tipo) {
      var toastId = 'toast' + Date.now();
      var html = `
      <div id="${toastId}" class="toast align-items-center text-white bg-${tipo} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">${mensaje}</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>`;
      $('#toastContainer').append(html);
      var toast = new bootstrap.Toast(document.getElementById(toastId), {
        delay: 5000
      });
      toast.show();
    }

    $('#changePasswordForm').submit(function(e) {
      e.preventDefault();
      $.post('../ajax/changePasswordRequest.php', $(this).serialize(), function(response) {
        const tipo = response.status === 'success' ? 'success' : 'danger';
        mostrarToast(response.message, tipo);
        $('#changePasswordForm')[0].reset();
      }, 'json').fail(function() {
        mostrarToast("Error en la petición.", "danger");
      });
    });
  </script>
</body>

</html>
