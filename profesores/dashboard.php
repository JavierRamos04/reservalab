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
    <title>Dashboard - ReservaLab</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #f0f4f8, #ffffff);
            color: #333;
            margin: 0;
        }

        .sidebar {
            background: #111827;
            color: white;
            min-height: 100vh;
            position: fixed;
            width: 250px;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
        }

        .sidebar h2 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: #fff;
        }

        .main {
            margin-left: 250px;
            padding: 40px;
            transition: all 0.3s ease;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .card-header {
            background: linear-gradient(to right, #6366f1, #3b82f6);
            color: white;
            font-size: 1.25rem;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            padding: 20px;
        }

        #calendar {
            width: 100%;
            overflow-x: hidden;
        }

        .fc {
            font-size: 0.9rem;
        }

        .offcanvas-custom {
            background-color: #111827;
            color: #cbd5e1;
        }

        .offcanvas-custom .offcanvas-header h5 {
            color: #cbd5e1;
        }

        .offcanvas-custom .offcanvas-body a {
            color: #cbd5e1 !important;
            text-decoration: none;
            display: block;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .offcanvas-custom .offcanvas-body a:hover {
            background-color: #1f2937;
            color: #fff !important;
        }

        @media (max-width: 768px) {
            .sidebar.fixed-sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark d-md-none">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">ReservaLab</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
    <div class="offcanvas offcanvas-start offcanvas-custom" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasSidebarLabel">ReservaLab</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
        </div>
        <div class="offcanvas-body">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
            <a href="mis_reservas.php"><i class="fas fa-calendar-alt me-2"></i> Mis Reservas</a>
            <a href="perfil.php"><i class="fas fa-user me-2"></i> Perfil</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión</a>
        </div>
    </div>

    <div class="sidebar fixed-sidebar d-none d-md-flex">
        <div>
            <h2>ReservaLab</h2>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
            <a href="mis_reservas.php"><i class="fas fa-calendar-alt me-2"></i> Mis Reservas</a>
            <a href="perfil.php"><i class="fas fa-user me-2"></i> Perfil</a>
        </div>
        <div>
            <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión</a>
        </div>
    </div>
    <div class="main">
        <h1 class="mb-4 fw-bold">Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?> 👋</h1>
        <div class="card">
            <div class="card-header">Resumen</div>
            <div class="card-body">
                <p class="fs-5">Aquí puedes ver un resumen de tus reservas y estadísticas generales del sistema.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Calendario de Reservas</div>
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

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
                            <select class="form-select" name="recurso_id" id="recurso" required></select>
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
    <div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainer"></div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
                height: 'auto',
                aspectRatio: window.innerWidth < 768 ? 0.75 : 1.35,
                select: function(info) {
                    document.getElementById('fecha_inicio').value = info.startStr.substring(0, 16);
                    document.getElementById('fecha_fin').value = info.endStr ? info.endStr.substring(0, 16) : info.startStr.substring(0, 16);
                    new bootstrap.Modal(document.getElementById('crearReservaModal')).show();
                },
                events: '../ajax/getReservations.php',
                eventDidMount: function(info) {
                    const userId = <?php echo json_encode($usuario['id']); ?>;
                    if (info.event.extendedProps.usuario_id == userId) {
                        info.el.style.borderLeft = '4px solid #10b981';
                    }
                    info.el.setAttribute('title', info.event.title);
                }
            });
            calendar.render();

            $('#crearReservaModal').on('show.bs.modal', function() {
                $.ajax({
                    url: '../ajax/getResources.php',
                    method: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        const select = $('#recurso').empty();
                        select.append('<option selected disabled>Selecciona un aula o laboratorio</option>');
                        data.forEach(recurso => {
                            select.append(`<option value="${recurso.id}">${recurso.nombre}</option>`);
                        });
                    },
                    error: function() {
                        mostrarToast("Error al cargar recursos", "danger");
                    }
                });
            });

            $('#formReserva').submit(function(e) {
                e.preventDefault();
                const datos = $(this).serialize();
                $.post('../ajax/createReservation.php', datos, function(response) {
                    if (response.status === 'success') {
                        calendar.refetchEvents();
                        $('#crearReservaModal').modal('hide');
                    }
                    mostrarToast(response.message, response.status);
                }, 'json').fail(function() {
                    mostrarToast("Error en la petición.", "danger");
                });
            });
        });

        function mostrarToast(mensaje, tipo) {
            const id = 'toast' + Date.now();
            const html = `<div id="${id}" class="toast text-white bg-${tipo} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">${mensaje}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
                </div>
            </div>`;
            $('#toastContainer').append(html);
            const toastEl = document.getElementById(id);
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
            toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
        }

        // window.addEventListener('resize', () => {
        //     calendar.updateSize();
        // });
    </script>
</body>

</html>