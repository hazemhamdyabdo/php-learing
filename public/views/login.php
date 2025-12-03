<?php

session_start();

$isPostReq = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($isPostReq) {
  // check for empty state
  $userCredentials = $_POST;
  $currentUser = login($userCredentials);


  if (isset($currentUser)) {
    $_SESSION['user'] = [
      'id' => $currentUser['id'],
      'name' => $currentUser['name'],
      'email' => $currentUser['email'],
    ];
    // var_dump($_SESSION['user']);
    // handling error 
    header('Location: views/dashboard.php');
    exit();
  }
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
  <section style="height: 90vh; display: flex; flex-direction: column;justify-content: center; align-items: center;">

    <h3 style="color:red;">Please Login your credentials</h3>
    <form method="post">
      <section style="display: flex; flex-direction: column; gap: 1rem;">

        <div>
          <label style="display: block;margin-bottom: 0.4rem;" for="email">Email</label>
          <input type="email" name="email" id="email">
        </div>

        <div>
          <label style="display: block;margin-bottom: 0.4rem;" for="password">Password</label>
          <input type="password" name="password" id="password">
        </div>
      </section>
      <button style="width: 100%; margin-top:1rem;">Login</button>
    </form>
  </section>

  <a href="/public/index.php?page=register">Create new account</a>
</body>

</html>