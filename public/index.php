<?php
session_start();
require '../config/db.php';
require "../app/Database.php";
require '../app/helpers.php';
require "../app/TaskRepository.php";
require "../app/AuthRepository.php";

$taskRepository = new TaskRepository();
$authRepository = new AuthRepository();

$isPost = $_SERVER['REQUEST_METHOD'] === "POST";
$isGet = $_SERVER['REQUEST_METHOD'] === "GET";

if ($isPost) {
  $title = $_POST['title'] ?? null;

  if ($title) {
    $taskRepository->create($title);
    header('Location: /public?page=tasks');
  }
}

// routes
$page = $_GET['page'] ?? null;
if ($page) {
  switch ($page) {
    case 'login':
      require "./views/login.php";
      break;

    case 'register':
      require "./views/register.php";
      break;

    case 'tasks':
      if (!isset($_SESSION['user'])) {
        header("Location:  /public?page=login");
        exit;
      }
      $tasks = $taskRepository->getAll();
      require "./views/tasks.php";
      break;

    case 'logout':
      require "./views/logout.php";
      break;

    default:
      require "./views/404.php";
      break;

  }
} else {
  header("Location:  /public?page=login");
}

$query = $_GET['action'] ?? null;
if ($isGet && $query) {
  $id = $_GET['id'] ?? null;

  switch ($query) {
    case 'delete':
      $taskRepository->delete($id);
      header('Location: /public?page=tasks');

      exit;
    case 'toggle':
      $newStatus = $_GET['status'];
      $taskRepository->toggle($id, $newStatus);
      header('Location: /public?page=tasks');

      exit;
    case 'filter':
      $filteredType = $_GET['type'] ?? null;
      $orderBy = $_GET['order'] ?? null;

      $filter = [];

      $filter['conditionals']['taskStatus'] = $filteredType;

      if ($orderBy) {
        $filter['order'] = $orderBy;
      }

      $tasks = $taskRepository->getAll($filter);
      require "./views/tasks.php";

      exit;
  }
}