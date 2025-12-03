<?php

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

$old = [
  'name' => '',
  'email' => ''
];


if ($isPost) {
  // check for empty state

  $userCredentials = $_POST;
  validateNewUser($userCredentials);
  $old['name'] = $userCredentials['name'];
  $old['email'] = $userCredentials['email'];

  if (isArrayNull($formErrors)) {
    register($userCredentials);

    // if valid form
    header('Location: login.php');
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

    <h3 style="color:red;">Please register your details</h3>
    <form method="post">
      <section style="display: flex; gap: 1rem;">
        <div style="display: flex; flex-direction: column;">
          <label style="display: block;margin-bottom: 0.4rem;" for="name">Name</label>
          <input type="text" name="name" id="name"
            value="<?= htmlspecialchars($old['name']) ?>">
          <?= $formErrors['name'] ? '<p>' . $formErrors['name'] . '</p>' : '' ?>
        </div>
        <div>
          <label style="display: block;margin-bottom: 0.4rem;" for="email">Email</label>
          <input type="email" name="email" id="email" value="<?= htmlspecialchars($old['email']) ?>">
          <?= $formErrors['email'] ? '<p>' . $formErrors['email'] . '</p>' : '' ?>
        </div>
      </section>

      <section style="margin-top: 1rem; display:flex; gap:1rem;">

        <div>
          <label style="display: block;margin-bottom: 0.4rem;" for="password">Password</label>
          <input type="password" name="password" id="password">
          <?= $formErrors['password'] ? '<p>' . $formErrors['password'] . '</p>' : '' ?>

        </div>

        <div>
          <label style="display: block;margin-bottom: 0.4rem;" for="confirm-password">Confirm Password</label>
          <input type="password" name="confirm_password" id="confirm-password">
          <?= $formErrors['confirm_password'] ? '<p>' . $formErrors['confirm_password'] . '</p>' : '' ?>

        </div>

      </section>

      <button style="width: 100%; margin-top:1rem;">Register</button>
    </form>
  </section>
</body>

</html>