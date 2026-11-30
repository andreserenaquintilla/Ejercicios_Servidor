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
  <form action="auth.php" method="POST">
    <label for="user">Usuario:</label>
    <input id="user" type="text" name="user" value="<?= htmlspecialchars($_COOKIE['nombre'] ?? '') ?>">

    <label for="remember">Recordar usuario</label>
    <input id="remember" name="recordar" type="checkbox">

    <label for="password">Contraseña:</label>
    <input id="password" type="password" name="password">

    <button id="form-button" class="button test" type="submit">Botón grande, clique aquí</button>
  </form>
</body>

</html>