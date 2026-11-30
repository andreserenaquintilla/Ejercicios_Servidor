<?php
session_set_cookie_params(30 * 24 * 60 * 60);
session_start();

function loginValidate(string $user, string $password): bool
{
  $validUser = "andres";
  $validPasswordHash = '$2y$10$ldOKWq6Qvu//J00JOQEjH.vnD7MoOTHz05d4I.T1hSWlcx9h2vrpa';

  // primero miro si hay algo en blanco
  if ($user === "" || $password === "") {
    $_SESSION['message'] = "No puedes dejar el usuario o la contraseña en blanco";
    return false;
  }

  // luego miro si los datos no coinciden
  if ($user !== $validUser || ! password_verify($password, $validPasswordHash)) {
    $_SESSION['message'] = "El usuario o contraseña introducidos no son los correctos";
    return false;
  }

  // si no ha entrado en ninguno de los dos, está todo bien
  return true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = trim(filter_var($_POST['user'], FILTER_SANITIZE_SPECIAL_CHARS));
  $password = $_POST['password'];

  if (loginValidate($user, $password)) {
    session_regenerate_id(true);
    $_SESSION['user'] = $user;
    
    if (isset($_POST['recordar'])) {
      setcookie('nombre', $user, time() + 30 * 24 * 60 * 60);
    }

    header('Location: bienvenida.php');
    exit;
  }
  header('Location: login.php');
  exit;
}