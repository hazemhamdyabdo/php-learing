<?php
require '../app/functions.php';

$page = $_GET['page'] ?? 'login';
switch ($page) {
  case 'login':
    require "./views/login.php";
    break;
  case 'register':
    require "./views/register.php";
    break;
  case 'dashboard':
    require "./views/dashboard.php";
    break;
  case 'logout':
    require "./views/logout.php";
    break;
}
