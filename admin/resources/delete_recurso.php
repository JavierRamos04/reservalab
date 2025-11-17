<?php
require_once '../../config.php';
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: ../../login.php'); exit;
}

$id = (int)($_GET['id'] ?? 0);
$pdo->prepare("DELETE FROM recursos WHERE id = ?")->execute([$id]);
header('Location: ../index.php?msg=deleted');
