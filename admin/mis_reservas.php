<?php
require_once '../config.php';
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
$usuario = $_SESSION['usuario'];

$updateQuery = "UPDATE reservas 
    SET estado = 'completada' 
    WHERE estado IN ('pendiente','confirmada') 
      AND fecha_fin < NOW()";
$pdo->exec($updateQuery);

$limit = 9;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $limit;

$countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM reservas WHERE usuario_id = ?");
$countStmt->execute([$usuario['id']]);
$totalRecords = (int) $countStmt->fetchColumn();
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
  <title>Mis Reservas - ReservaLab (Admin)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    :root {
      --primary: #007bff;         
      --bg-dark: #2c3e50;          
      --light: #f8f9fa;           
      --brand-font: 'Roboto', sans-serif;
    }
    *, *::before, *::after {
      box-sizing: border-box;
    }
    html, body {
      margin: 0;
      padding: 0;
      background-color: #f0f2f5;
      font-family: var(--brand-font);
    }
    .navbar {
      background-color: var(--bg-dark);
      box-shadow: 0 2px 4px rgba(0,0,0,0.15);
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
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
      background-color: #5cb85c;
      color: #fff;
    }
    .estado-cancelada {
      background-color: #d9534f;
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
            <a class="nav-link " href="perfil.php"><i class="fas fa-user me-1"></i>Perfil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="mis_reservas.php"><i class="fas fa-clipboard-list"></i> Mis Reservas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt me-1"></i>Cerrar Sesión</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  
  <div class="container-fluid main-content">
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
    
  </div>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
