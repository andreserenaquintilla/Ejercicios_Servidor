<?php
session_start();
var_dump($_SESSION);
if (! isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Página de entrada</title>
</head>

<body>
  <h1>Bienvenido</h1>
  <p>Buenos días, si ves esto, es que ha funcionado.</p>
  <form action="logout.php" method="POST">
    <button type="submit">Cerrar sesión</button>
  </form>
</body>

</html>