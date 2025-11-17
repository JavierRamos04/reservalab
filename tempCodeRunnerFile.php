if (loginUser($email, $password, $pdo)) {
    logActivity($pdo, $_SESSION['usuario']['id'], "Inicio de sesión", "IP: " . $_SERVER['REMOTE_ADDR']);
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Credenciales inválidas o cuenta no activada";
  }