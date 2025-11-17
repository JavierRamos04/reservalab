<?php
require_once '../config.php';
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}
$user = $_SESSION['usuario'];



$stmtRecursos = $pdo->query("SELECT id, nombre, descripcion FROM recursos ORDER BY id DESC");
$recursos = $stmtRecursos->fetchAll(PDO::FETCH_ASSOC);

$statusList = ['completada', 'cancelada', 'pendiente'];
$status     = in_array($_GET['status'] ?? '', $statusList) ? $_GET['status'] : '';
$page       = max(1, intval($_GET['page'] ?? 1));
$perPage    = 10;
$offset     = ($page - 1) * $perPage;

$totalRows  = $pdo->query("SELECT COUNT(*) FROM reservas")->fetchColumn();
$counts     = ['' => $totalRows];
foreach ($statusList as $st) {
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservas WHERE estado = ?");
  $stmt->execute([$st]);
  $counts[$st] = $stmt->fetchColumn();
}
$totalPages = (int) ceil($counts[''] / $perPage);






$sql = "SELECT r.id, r.fecha_inicio, r.fecha_fin, r.estado,
               r.usuario_id, res.nombre AS recurso
          FROM reservas r
          JOIN recursos res ON r.recurso_id = res.id ";




if ($status) {
  $sql .= "WHERE r.estado = :status ";
}
$sql .= "ORDER BY r.id DESC LIMIT :lim OFFSET :off";

$stmt = $pdo->prepare($sql);

if ($status) {
  $stmt->bindValue(':status', $status, PDO::PARAM_STR);
}

$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Panel de Administración - Sistema de Reservas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Panel de administración para el Sistema de Reservas. Administra recursos, usuarios y gestiona tus reservas desde un dashboard moderno y profesional.">
  <meta name="robots" content="noindex, nofollow">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
  <link rel="stylesheet" href="assets/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">

</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Panel Admin</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <span class="navbar-text me-3">Bienvenido, <?php echo htmlspecialchars($user['nombre']); ?></span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="perfil.php"><i class="fas fa-user me-1"></i>Mi Perfil</a>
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
  <aside class="sidebar animate__animated animate__fadeInLeft">
    <h2>Dashboard</h2>
    <nav>
      <a href="#dashboard" class="nav-link active"><i class="fas fa-tachometer-alt me-2"></i>Inicio</a>
      <a href="#crearReserva" class="nav-link"><i class="fas fa-plus-circle me-2"></i>Crear Reserva</a>
      <a href="#add-resource" class="nav-link"><i class="fas fa-plus-square me-2"></i>Agregar Recursos</a>
      <a href="#manage-users" class="nav-link"><i class="fas fa-users me-2"></i>Gestión de Profesores</a>
      <a href="#manage-reservations" class="nav-link"><i class="fas fa-calendar-alt me-2"></i>Listado de Reservas</a>
    </nav>
  </aside>
  <main class="main-content">
    <section id="dashboard">
      <div class="card animate__animated animate__fadeInDown">
        <div class="card-header">
          <h5 class="card-title">Panel de Administración</h5>
        </div>

        <section id="crearReserva">
          <div class="card-body">
            <p>Desde este dashboard, el administrador puede gestionar tanto sus operaciones personales (crear/cancelar reservas, actualizar el perfil, cambiar contraseña) como las funciones de supervisión del sistema (gestión de recursos, profesores y reservas globales).</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearReservaModal">
              <i class="fas fa-plus-circle me-1"></i> Crear Nueva Reserva
            </button>
          </div>
        </section>

      </div>
      <div class="card animate__animated animate__fadeInUp">
        <div class="card-header">Calendario de Reservas</div>
        <div class="card-body">
          <div id="calendar">
            <p>Próximas reservas y eventos se mostrarán aquí.</p>
          </div>
        </div>
      </div>
    </section>


    <!-- <section id="add-resource">
      <div class="card animate__animated animate__fadeInUp">
        <div class="card-header">
          <h5 class="card-title">Agregar Recurso</h5>
        </div>
        <div class="card-body">
          <form action="admin_addResource.php" method="POST">
            <div class="mb-3">
              <label for="nombre_recurso" class="form-label">Nombre del Recurso</label>
              <input type="text" name="nombre_recurso" id="nombre_recurso" class="form-control" placeholder="Ej. Aula 201" required>
            </div>
            <div class="mb-3">
              <label for="descripcion" class="form-label">Descripción (opcional)</label>
              <textarea name="descripcion" id="descripcion" rows="3" class="form-control" placeholder="Descripción breve del recurso"></textarea>
            </div>
            <button type="submit" class="btn btn-success">
              <i class="fas fa-plus-circle me-1"></i> Agregar Recurso
            </button>
          </form>
        </div>
      </div>
    </section> -->

    


    <section id="add-resource">
      <div class="card my-4">
        <div class="card-header">
          Gestión de Recursos
        </div>
        <div class="card-body">
          <!-- Botón para agregar un nuevo recurso -->
          <div class="mb-3">
            <a href="resources/add_recurso.php" class="btn btn-primary">
              <i class="fas fa-plus me-2"></i>Agregar Nuevo Recurso
            </a>
          </div>

          <!-- Listado de recursos en tabla -->
          <?php if (count($recursos) > 0): ?>
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th class="text-center">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recursos as $recurso): ?>
                    <tr>
                      <td><?= htmlspecialchars($recurso['id']); ?></td>
                      <td><?= htmlspecialchars($recurso['nombre']); ?></td>
                      <td><?= htmlspecialchars($recurso['descripcion']); ?></td>
                      <td class="text-center">
                        <a href="resources/edit_recurso.php?id=<?= urlencode($recurso['id']); ?>"
                          class="btn btn-sm btn-outline-primary me-1">
                          <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="resources/delete_recurso.php?id=<?= urlencode($recurso['id']); ?>"
                          class="btn btn-sm btn-outline-danger"
                          onclick="return confirm('¿Estás seguro de eliminar este recurso?');">
                          <i class="fas fa-trash"></i> Eliminar
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-center mb-0">No hay recursos registrados actualmente.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    



    <section id="manage-users">
      <div class="card animate__animated animate__fadeInUp">
        <div class="card-header">
          <h5 class="card-title">Gestión de Profesores</h5>
        </div>
        <div class="card-body">
          <?php
          $stmt = $pdo->prepare("SELECT id, nombre, email FROM usuarios WHERE rol = 'profesor'");
          $stmt->execute();
          $profesores = $stmt->fetchAll(PDO::FETCH_ASSOC);
          ?>
          <div class="table-responsive">
            <table class="table table-hover table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Email</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($profesores) > 0): ?>
                  <?php foreach ($profesores as $profesor): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($profesor['id']); ?></td>
                      <td><?php echo htmlspecialchars($profesor['nombre']); ?></td>
                      <td><?php echo htmlspecialchars($profesor['email']); ?></td>
                      <td>
                        <a href="resources/delete_usuario.php?id=<?php echo urlencode($profesor['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este profesor?');">
                          <i class="fas fa-trash-alt"></i> Eliminar
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" class="text-center">No se encontraron profesores.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>


    <!--  Seccion de gestion de reservas globales-->
    <section id="manage-reservations">
      <div class="card animate__animated animate__fadeInUp">
        <div class="card-header">
          <h5 class="card-title">Listado Global de Reservas</h5>
        </div>
        <div class="card-body">

          
          <div class="d-flex flex-wrap align-items-center gap-2 mb-4" id="reservation-filters">
           
            <div class="input-group" style="max-width:280px">
              <span class="input-group-text"><i class="fas fa-search"></i></span>
              <input id="res-search" type="text" class="form-control" placeholder="Buscar…">
            </div>
            

            <?php foreach (['' => 'primary', 'completada' => 'success', 'cancelada' => 'danger', 'pendiente' => 'warning'] as $st => $color):
              $lbl = $st === '' ? 'Todas' : ucfirst($st);
              $active = $status === $st ? ' active' : '';
            ?>
              <button type="button"
                class="btn btn-<?= $color ?> btn-sm<?= $active ?>"
                data-status="<?= $st ?>">
                <?= $lbl ?>
                <span class="badge bg-white text-<?= $color ?>"><?= $counts[$st] ?? 0 ?></span>
              </button>
            <?php endforeach; ?>

            <button id="clear-filters" class="btn btn-outline-secondary btn-sm ms-auto">
              <i class="fas fa-eraser me-1"></i>Limpiar
            </button>
          </div>

          <div class="table-responsive">
            <table class="table table-hover table-striped table-bordered align-middle">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Recurso</th>
                  <th>Inicio</th>
                  <th>Fin</th>
                  <th>Estado</th>
                  <th>Usuario</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($reservas)): foreach ($reservas as $r): ?>
                    <tr data-estado="<?= $r['estado'] ?>">
                      <td><?= $r['id'] ?></td>
                      <td><?= htmlspecialchars($r['recurso']) ?></td>
                      <td><?= htmlspecialchars($r['fecha_inicio']) ?></td>
                      <td><?= htmlspecialchars($r['fecha_fin']) ?></td>
                      <td>
                        <span class="badge bg-<?=
                                              $r['estado'] === 'completada'    ? 'success'
                                                : ($r['estado'] === 'cancelada' ? 'danger' : 'warning')
                                              ?>">
                          <?= htmlspecialchars($r['estado']) ?>
                        </span>
                      </td>
                      <td><?= htmlspecialchars($r['usuario_id']) ?></td>
                    </tr>
                  <?php endforeach;
                else: ?>
                  <tr>
                    <td colspan="6" class="text-center">No hay reservas para mostrar.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          
          <?php if ($totalPages > 1): ?>
            <nav aria-label="Paginación reservas" class="mt-3">
              <ul class="pagination justify-content-center">
                <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
                  <a class="page-link"
                    href="?status=<?= urlencode($status) ?>&page=<?= $page - 1 ?>#manage-reservations">
                    &laquo;
                  </a>
                </li>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                  <li class="page-item<?= $p === $page ? ' active' : '' ?>">
                    <a class="page-link"
                      href="?status=<?= urlencode($status) ?>&page=<?= $p ?>#manage-reservations">
                      <?= $p ?>
                    </a>
                  </li>
                <?php endfor; ?>
                <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
                  <a class="page-link"
                    href="?status=<?= urlencode($status) ?>&page=<?= $page + 1 ?>#manage-reservations">
                    &raquo;
                  </a>
                </li>
              </ul>
            </nav>
          <?php endif; ?>

        </div>
      </div>
    </section>


  </main>
  <footer class="footer">
    <div class="container">
      <p>&copy; <?php echo date("Y"); ?> Sistema de Reservas. Todos los derechos reservados. | JaviDevLab 2025</p>
    </div>
  </footer>
  <div class="modal fade" id="crearReservaModal" tabindex="-1" aria-labelledby="crearReservaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="formReserva">
          <div class="modal-header">
            <h5 class="modal-title" id="crearReservaModalLabel">Crear Reserva</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div class="mb-3">
              <label for="recurso" class="form-label">Recurso (Aula o Laboratorio)</label>
              <select class="form-select" name="recurso_id" id="recurso" required>
              </select>
            </div>
            <div class="mb-3">
              <label for="fecha_inicio" class="form-label">Fecha y Hora de Inicio</label>
              <input type="datetime-local" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
            </div>
            <div class="mb-3">
              <label for="fecha_fin" class="form-label">Fecha y Hora de Fin</label>
              <input type="datetime-local" class="form-control" id="fecha_fin" name="fecha_fin" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Crear Reserva</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="toast-container" id="toastContainer"></div>
  <script src="assets/admin.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var calendarEl = document.getElementById('calendar');
      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        selectable: true,
        select: function(info) {
          document.getElementById('fecha_inicio').value = info.startStr.substring(0, 16);
          document.getElementById('fecha_fin').value = (info.endStr ? info.endStr.substring(0, 16) : info.startStr.substring(0, 16));
          var modal = new bootstrap.Modal(document.getElementById('crearReservaModal'));
          modal.show();
        },
        events: '../ajax/getReservations.php',
        eventDidMount: function(info) {
          var usuarioLogueado = <?php echo json_encode($user['id']); ?>;
          if (info.event.extendedProps.usuario_id == usuarioLogueado) {
            info.el.style.borderLeft = '4px solid #28a745';
          }
          info.el.setAttribute('title', info.event.title);
        }
      });
      calendar.render();
      $('#crearReservaModal').on('show.bs.modal', function() {
        $.ajax({
          url: '../ajax/getResources.php',
          type: 'GET',
          dataType: 'json',
          success: function(data) {
            var select = $('#recurso');
            select.empty();
            select.append($('<option>', {
              value: '',
              text: 'Selecciona un aula o laboratorio',
              disabled: true,
              selected: true
            }));
            $.each(data, function(index, recurso) {
              select.append($('<option>', {
                value: recurso.id,
                text: recurso.nombre
              }));
            });
          },
          error: function() {
            mostrarToast("Error al cargar recursos", "danger");
          }
        });
      });
      $('#formReserva').on('submit', function(e) {
        e.preventDefault();
        var recurso = $('#recurso').val();
        if (!recurso) {
          mostrarToast("Por favor, selecciona un aula o laboratorio.", "danger");
          return;
        }
        var datos = $(this).serialize();
        console.log("Datos que se van a enviar: ", datos);
        $.post('../ajax/createReservation.php', datos)
          .done(function(response) {
            var res = (typeof response === "string") ? JSON.parse(response) : response;
            mostrarToast(res.message, res.status === 'success' ? "success" : "danger");
            if (res.status === 'success') {
              calendar.refetchEvents();
              $('#crearReservaModal').modal('hide');
            }
          })
          .fail(function(jqXHR, textStatus, errorThrown) {
            mostrarToast("Error en la petición AJAX: " + textStatus, "danger");
            console.error("AJAX Error:", textStatus, errorThrown);
          });
      });
    });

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



    // document.addEventListener('DOMContentLoaded', () => {
    //   if (window.location.hash === '#manage-reservations') {
    //     document.querySelector('#manage-reservations')
    //       .scrollIntoView({
    //         behavior: 'smooth'
    //       });
    //   }
    // });



    document.addEventListener('DOMContentLoaded', () => {
      const tbody = document.querySelector('#manage-reservations table tbody');
      const rows = Array.from(tbody.rows);
      const btns = document.querySelectorAll('#reservation-filters button[data-status]');
      const search = document.getElementById('res-search');
      const clear = document.getElementById('clear-filters');
      let current = '';

      function applyFilters() {
        const term = search.value.trim().toLowerCase();
        rows.forEach(r => {
          const txt = r.textContent.toLowerCase();
          const st = r.dataset.estado;
          const okStatus = !current || st === current;
          const okSearch = !term || txt.includes(term);
          r.style.display = (okStatus && okSearch) ? '' : 'none';
        });
      }

      btns.forEach(b => {
        b.addEventListener('click', () => {
          btns.forEach(x => x.classList.remove('active'));
          b.classList.add('active');
          current = b.dataset.status;
          applyFilters();
        });
      });

      search.addEventListener('input', applyFilters);
      clear.addEventListener('click', () => {
        current = '';
        search.value = '';
        btns.forEach(x => x.classList.toggle('active', x.dataset.status === ''));
        applyFilters();
      });

      applyFilters();

      // Scroll suave si hay ancla
      if (window.location.hash === '#manage-reservations') {
        document.querySelector('#manage-reservations')
          .scrollIntoView({
            behavior: 'smooth'
          });
      }
    });
  </script>
</body>

</html>