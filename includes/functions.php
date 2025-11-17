<?php
require_once __DIR__ . '/../config.php';

function loginUser($email, $password, $pdo)
{
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND verificado = 1");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    error_log("Usuario obtenido: " . print_r($usuario, true));

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['usuario'] = [
            'id'      => $usuario['id'],
            'nombre'  => $usuario['nombre'],
            'email'   => $usuario['email'],
            'rol'     => $usuario['rol']
        ];
        error_log("Sesión iniciada: " . print_r($_SESSION['usuario'], true));
        return true;
    }
    return false;
}


function logActivity($pdo, $userId, $event, $details = null)
{
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, event, details) VALUES (?, ?, ?)");
    return $stmt->execute([$userId, $event, $details]);
}


function isLoggedIn()
{
    return isset($_SESSION['usuario']);
}
