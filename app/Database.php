<?php

class Database
{
  public static function getConnection()
  {
    static $pdo = null;
    if ($pdo === null) {
      $pdo = new PDO(DSN, USER);
    }
    return $pdo;
  }
}
