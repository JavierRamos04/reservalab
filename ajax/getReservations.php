<?php
require_once '../config.php';


$updateQuery = "UPDATE reservas 
                SET estado = 'completada' 
                WHERE estado IN ('pendiente','confirmada') 
                  AND fecha_fin < NOW()";

$rowsAffected = $pdo->exec($updateQuery);
error_log("Filas actualizadas en el dashboard a completada: " . $rowsAffected);



$stmt = $pdo->prepare("SELECT r.id, r.usuario_id, u.nombre AS usuario, res.nombre AS recurso, r.fecha_inicio, r.fecha_fin, r.estado 
    FROM reservas r 
    JOIN usuarios u ON r.usuario_id = u.id 
    JOIN recursos res ON r.recurso_id = res.id 
    WHERE r.estado IN ('confirmada', 'pendiente')");


$stmt->execute();
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);



error_log("Reservas encontradas: " . count($reservas));

$eventos = [];
foreach ($reservas as $reserva) {
    $inicioIso = str_replace(' ', 'T', $reserva['fecha_inicio']);
    $finIso    = str_replace(' ', 'T', $reserva['fecha_fin']);

    $eventos[] = [
        'id'    => $reserva['id'],
        'title' => $reserva['recurso'] . " - " . $reserva['usuario'] . " (" . $reserva['estado'] . ")",
        'start' => $inicioIso,
        'end'   => $finIso,
        'extendedProps' => [
            'usuario_id' => $reserva['usuario_id']
        ]
    ];
}


header('Content-Type: application/json');
echo json_encode($eventos);
