<?php
require_once '../config.php';

if (!isset($_SESSION['usuario'])) {
  header("Location: ../login.php");
  exit;
}

$usuario = $_SESSION['usuario'];

$updateQuery = "UPDATE reservas 
                SET estado = 'completada' 
                WHERE estado IN ('pendiente','confirmada') 
                  AND fecha_fin < NOW()";
$pdo->exec($updateQuery);

//  P A G I N A C I O N 
$limit = 9; 
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
  $page = 1;
}
$offset = ($page - 1) * $limit;


$countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM reservas WHERE usuario_id = ?");
$countStmt->execute([$usuario['id']]);
$totalRecords = (int)$countStmt->fetchColumn();
$totalPages = ceil($totalRecords / $limit);


$stmt = $pdo->prepare("SELECT r.id, r.fecha_inicio, r.fecha_fin, r.estado, r.token, res.nombre AS recurso 
                       FROM reservas r 
                       JOIN recursos res ON r.recurso_id = res.id 
                       WHERE r.usuario_id = :uid 
                       ORDER BY r.id DESC 
                       LIMIT :limit OFFSET :offset");
$stmt->bindValue(':uid', $usuario['id'], PDO::PARAM_INT);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mis Reservas - ReservaLab</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root{
      --brand-font: 'Inter', sans-serif;
      --primary: #111827;
      --auxiliary: #f5f7fa;
      --secondary: #cbd5e1;
      --success: #5cb85c;
      --danger: #dc3545;
    }
    body {
      font-family: var(--brand-font);
      background-color: var(--auxiliary);
      color: #333;
    }
    .sidebar {
      background: var(--primary);
      min-height: 100vh;
      padding-top: 30px;
    }
    .sidebar h2 {
      font-size: 1.6rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 2rem;
      color: #fff;
    }
    .sidebar a {
      color: var(--secondary);
      text-decoration: none;
      display: block;
      padding: 12px 20px;
      margin-bottom: 8px;
      transition: background-color 0.3s ease;
    }
    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
    }
    .sidebar a i {
      margin-right: 8px;
    }
    .content {
      padding: 30px;
    }
    .reserva-box {
      border-left: 5px solid #5563DE;
      background-color: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .reserva-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }
    .badge {
      font-size: 0.75rem;
      padding: 6px 12px;
      border-radius: 20px;
      text-transform: capitalize;
    }
    .estado-pendiente {
      background-color: #f0ad4e;
      color: #fff;
    }
    .estado-confirmada {
      background-color: #5bc0de;
      color: #fff;
    }
    .estado-completada {
      background-color: var(--success);
      color: #fff;
    }
    .estado-cancelada {
      background-color: #d9534f;
      color: #fff;
    }
    .btn-outline-danger {
      border-color: var(--danger);
      color: var(--danger);
      font-weight: 500;
    }
    .btn-outline-danger:hover {
      background-color: var(--danger);
      color: #fff;
    }
    h1 {
      font-weight: 700;
      color: #333;
    }
    .empty-message {
      padding: 40px 0;
      text-align: center;
      color: #888;
    }
    .offcanvas-custom {
      background: #111827;
      color: #cbd5e1;
    }
    .offcanvas-custom .offcanvas-header h5 {
      color: #cbd5e1;
    }
    .offcanvas-custom .offcanvas-body a {
      color: #cbd5e1 !important;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
      margin-bottom: 8px;
      transition: background-color 0.3s ease;
    }
    .offcanvas-custom .offcanvas-body a:hover {
      background-color: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
    }
    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
      .content {
        padding: 15px;
      }
      .reserva-box {
        padding: 15px;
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
  <div class="offcanvas offcanvas-start offcanvas-custom d-md-none" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="offcanvasMenuLabel">ReservaLab</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body">
      <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
      <a href="mis_reservas.php"><i class="fas fa-calendar-check me-2"></i>Mis Reservas</a>
      <a href="perfil.php"><i class="fas fa-user me-2"></i>Perfil</a>
      <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a>
    </div>
  </div>

  <div class="container-fluid">
    <div class="row">
      <nav class="col-md-3 col-lg-2 sidebar d-none d-md-flex flex-column justify-content-between">
        <div>
          <h2>ReservaLab</h2>
          <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
          <a href="mis_reservas.php"><i class="fas fa-calendar-check me-2"></i>Mis Reservas</a>
          <a href="perfil.php"><i class="fas fa-user me-2"></i>Perfil</a>
        </div>
        <div class="mb-4">
          <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a>
        </div>
      </nav>
      <main class="col-md-9 col-lg-10 content">
        <h1 class="mb-4"><i class="fas fa-calendar-alt me-2 text-primary"></i>Mis Reservas</h1>
        <div class="row g-4">
          <?php if (count($reservas) > 0): ?>
            <?php foreach ($reservas as $reserva): ?>
              <div class="col-md-6 col-lg-4">
                <div class="reserva-box d-flex flex-column justify-content-between h-100">
                  <div>
                    <div class="d-flex justify-content-between align-items-start mb-3">
                      <h5 class="fw-bold text-dark mb-0">
                        <i class="fas fa-laptop-code me-2 text-primary"></i>
                        <?= htmlspecialchars($reserva['recurso']) ?>
                      </h5>
                      <span class="badge estado-<?= strtolower($reserva['estado']) ?>">
                        <?= ucfirst($reserva['estado']) ?>
                      </span>
                    </div>
                    <div class="text-muted small">
                      <div>
                        <i class="fas fa-calendar-alt me-1"></i>
                        <?= date("d M Y, H:i", strtotime($reserva['fecha_inicio'])) ?>
                      </div>
                      <div>
                        <i class="fas fa-arrow-right me-1"></i>
                        <?= date("d M Y, H:i", strtotime($reserva['fecha_fin'])) ?>
                      </div>
                    </div>
                  </div>
                  <?php if (in_array($reserva['estado'], ['pendiente', 'confirmada'])): ?>
                    <a href="cancelReservation.php?id=<?= urlencode($reserva['id']) ?>"
                      class="btn btn-outline-danger btn-sm mt-3 w-100"
                      onclick="return confirm('¿Estás seguro de cancelar esta reserva?');">
                      <i class="fas fa-times me-1"></i> Cancelar
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 empty-message">
              <i class="fas fa-info-circle fa-2x mb-3"></i>
              <p>No tienes reservas registradas todavía.</p>
            </div>
          <?php endif; ?>
        </div>

        <!--        P A G I N A C I O N        -->
        <?php if ($totalPages > 1): ?>
          <nav aria-label="Paginación de reservas">
            <ul class="pagination justify-content-center mt-4">
              <?php if ($page > 1): ?>
                <li class="page-item">
                  <a class="page-link" href="mis_reservas.php?page=<?= $page - 1 ?>">Anterior</a>
                </li>
              <?php else: ?>
                <li class="page-item disabled">
                  <span class="page-link">Anterior</span>
                </li>
              <?php endif; ?>


              <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                  <a class="page-link" href="mis_reservas.php?page=<?= $i ?>"><?= $i ?></a>
                </li>
              <?php endfor; ?>


              <?php if ($page < $totalPages): ?>
                <li class="page-item">
                  <a class="page-link" href="mis_reservas.php?page=<?= $page + 1 ?>">Siguiente</a>
                </li>
              <?php else: ?>
                <li class="page-item disabled">
                  <span class="page-link">Siguiente</span>
                </li>
              <?php endif; ?>
            </ul>
          </nav>
        <?php endif; ?>


      </main>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
