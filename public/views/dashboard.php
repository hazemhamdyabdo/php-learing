<?php
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <h1>welcome back, , Mr <?= $_SESSION['user']['name'] ?></h1>

  <a href="/public/index.php?page=logout">Logout</a>
</body>

</html>