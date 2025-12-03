<?php

$file = file_get_contents('../storage/users.json');
$users = json_decode($file, true);

function isArrayNull($array)
{
  $unNullableArray = array_filter($array, fn($value) => strlen($value) > 0);
  return count($unNullableArray) ? false : true;
}

function isEmailRegisterBefore($newEmail)
{
  global $users;

  return in_array($newEmail, array_column($users, 'email'), true);
}

$formErrors = [
  'name' => '',
  'email' => '',
  'password' => '',
  'confirm_password' => ''
];
function validateNewUser($newUser)
{
  global $formErrors;
  $formErrors = [
    'name' => '',
    'email' => '',
    'password' => '',
    'confirm_password' => ''
  ];
  if (strlen($newUser['name']) < 6) {
    $formErrors['name'] = 'the name must be equal or bigger 6';
  }
  if (isEmailRegisterBefore($newUser['email'])) {
    $formErrors['email'] = 'this email is already register';
  }
  if (strlen($newUser['password']) < 6) {
    $formErrors['password'] = 'the password must be equal or bigger 6';
  }
  if ($newUser['password'] !==  $newUser['confirm_password']) {
    $formErrors['confirm_password'] = 'the password mismatch';
  }
}

function register($newUser)
{
  global $users;

  $users[] = [
    'id' => uniqid(),
    'name' => $newUser['name'],
    'email' => $newUser['email'],
    'password' => password_hash($newUser['password'], PASSWORD_DEFAULT),
  ];


  file_put_contents('../storage/users.json', json_encode($users));
}


function login($userCredentials)
{
  global $users;
  $currentUserEmail = array_find($users, fn($value) => $userCredentials['email'] === $value['email']);

  // check if no email 

  $isPasswordMatch = password_verify($userCredentials['password'], $currentUserEmail['password']);

  // check if password un-match
  return $isPasswordMatch ? $currentUserEmail : null;
}
