<?php

class AuthRepository
{


  private $pdo;

  public function __construct()
  {
    $this->pdo = $pdo ?? Database::getConnection();
  }

  public function register($newUser)
  {

    $hash = password_hash($newUser['password'], PASSWORD_DEFAULT);
    $stmt = $this->pdo->prepare('INSERT INTO users(name, email, password) VALUES(:name, :email, :password)');
    $stmt->execute([
      'name' => $newUser['name'],
      'email' => $newUser['email'],
      'password' => $hash,
    ]);
  }
  public function login($credentials)
  {
    var_dump($credentials);
    $user =  $this->pdo->prepare('SELECT * FROM users where email = (:email)');
    $user->execute(['email' => $credentials['email']]);
    // check if existing
    $currentUser = $user->fetch(PDO::FETCH_ASSOC);
    var_dump("currentUser $currentUser");

    $isCorrectPassword = password_verify($credentials['password'], $currentUser['password']);
    if ($isCorrectPassword) {
      return $currentUser;
    } else {
      // throw error
    }
  }
}
