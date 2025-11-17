<?php
require_once '../config.php';
$stmt = $pdo->query("SELECT id, nombre FROM recursos WHERE activo = 1");
$recursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: application/json');
echo json_encode($recursos);
