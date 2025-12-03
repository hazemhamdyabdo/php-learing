<?php
require '../app/functions.php';
session_start();



$page = $_GET['page'] ?? 'login';
switch ($page) {
  case 'login':
    require "./views/login.php";
    break;

  case 'register':
    require "./views/register.php";
    break;

  case 'dashboard':
    if (!isset($_SESSION['user'])) {
      header("Location: login.php?page=login");
      exit;
    }
    require "./views/dashboard.php";
    break;

  case 'logout':
    require "./views/logout.php";
    break;
}
