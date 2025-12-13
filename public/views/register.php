<?php

if ($isPost) {
  $conditionals = $_POST;
  $authRepository->register($conditionals);
  header("Location:  /public?page=login");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
</head>

<body>
  <h1> Register you details now </h1>


  <form method="post">

    <div>
      <label for="name"> name</label>
      <input name="name" id="name">
    </div>
    <div>
      <label for="email"> email</label>
      <input type="email" name="email" id="email">
    </div>
    <div>
      <label for="password"> password</label>
      <input type="password" name="password" id="password">
    </div>

    <button type="submit">create email</button>
  </form>


</body>

</html>