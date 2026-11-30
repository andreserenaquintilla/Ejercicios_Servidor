<?php
session_set_cookie_params(30 * 24 * 60 * 60);
session_start();

/*
$validUser = "andres";
$validPassword = "laclasede";
$message = "";
*/

/*
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = trim($_POST['user']);
  $password = $_POST['password'];

  if ($user === "" || $password === "") {
    $message = "No puedes dejar el usuario o la contraseña en blanco";
  } elseif ($user !== $validUser || $password !== $validPassword) {
    $message = "El usuario o contraseña introducidos no son los correctos";
  } else {
    $message = "Login en orden";
  }
}

bhvmcvjmdm73jc1n5kmj15b536

06rj7q8bg49qk9diuhoc2bvqkl

24eg0rjajpk572g06efkgedo4t

8dpk1cht27dubtj030i1iqvl82
*/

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
  $user = trim($_POST['user']);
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
}

$message = $_SESSION['message'] ?? "";
unset($_SESSION['message']);

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>

<body>
  <?= $message ?>
  <form method="POST">
    <label for="user">Usuario:</label>
    <input id="user" type="text" name="user" value="<?= $_COOKIE['nombre'] ?? '' ?>">

    <label for="remember">Recordar usuario</label>
    <input id="remember" name="recordar" type="checkbox">

    <label for="password">Contraseña:</label>
    <input id="password" type="password" name="password">

    <button id="form-button" class="button test" type="submit">Botón grande, clique aquí</button>
  </form>
</body>

</html>