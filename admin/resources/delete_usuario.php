<?php
require_once '../../config.php';
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: ../../login.php'); exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id === $_SESSION['usuario']['id']) {
    header('Location: ../index.php?err=self'); exit;
}

$pdo->prepare("DELETE FROM reservas WHERE usuario_id = ?")->execute([$id]);

$pdo->prepare("DELETE FROM usuarios WHERE id = ?")->execute([$id]);

header('Location: ../index.php?msg=userdel');
