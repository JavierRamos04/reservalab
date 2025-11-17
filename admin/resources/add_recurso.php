<?php
require_once '../../config.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}


$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($nombre === '')  $errors[] = 'El nombre es obligatorio';
    if ($descripcion === '') $descripcion = null;   // opcional

    if (!$errors) {
        $pdo->prepare("INSERT INTO recursos (nombre, descripcion) VALUES (?, ?)")
            ->execute([$nombre, $descripcion ?: null]);
        header('Location: ../index.php?msg=added');
        exit;
    }

    // if (!$errors) {
    //     $stmt = $pdo->prepare("INSERT INTO recursos (nombre, descripcion) VALUES (?, ?)");
    //     $stmt->execute([$nombre, $descripcion]);
    //     echo json_encode(['status' => 'success', 'message' => 'Recurso creado correctamente']);
    //     header('Location: ../index.php?msg=added');
    //     exit;
    // }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Agregar Recurso</title>
    <link rel="stylesheet" href="../assets/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="p-4">
    <h2 class="mb-4">Agregar Recurso</h2>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" rows="3" class="form-control"></textarea>
        </div>
        <button class="btn btn-primary">Guardar</button>
        <a href="../index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>

</html>