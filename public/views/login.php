<?php

if ($isPost) {
  $conditionals = $_POST;
  var_dump($conditionals);
  $user =  $authRepository->login($conditionals);

  $_SESSION['user'] = $user;

  header("Location:  /public?page=tasks");
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>

<body>

  <h1>Login with you account</h1>

  <form method="post">
    <div>
      <label for="email"> email</label>
      <input type="email" name="email" id="email">
    </div>
    <div>
      <label for="password"> password</label>
      <input type="password" name="password" id="password">
    </div>

    <button type="submit">login</button>
  </form>



</body>

</html>