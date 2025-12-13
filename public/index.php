<?php
require '../config/db.php';
require "../app/Database.php";
require "../app/TaskRepository.php";

$repository = new TaskRepository();


$isPost = $_SERVER['REQUEST_METHOD'] === "POST";
$isGet = $_SERVER['REQUEST_METHOD'] === "GET";



if ($isPost) {
  $title = $_POST['title'] ?? null;

  if ($title) {
    $repository->create($title);
  }
  header('Location: /public/login.php?page=login');
}


$query = $_GET['action'] ?? null;

// routes
$page = $_GET['page'] ?? null;
switch ($page) {
  case 'login':
    require "./views/login.php";
    break;

  case 'register':
    require "./views/register.php";
    break;

  case 'tasks':
    if (!isset($_SESSION['user'])) {
      header("Location:  /public/login.php?page=login");
      exit;
    }
    require "./views/tasks.php";
    break;

    // case 'logout':
    //   require "./views/logout.php";
    //   break;

}


if ($isGet && $query) {
  $id = $_GET['id'] ?? null;

  switch ($query) {
    case 'delete':
      $repository->delete($id);
      header('Location: /public');

      exit;
    case 'toggle':
      $newStatus = $_GET['status'];
      $repository->toggle($id, $newStatus);
      header('Location: /public');

      exit;
    case 'filter':
      $filteredType = $_GET['type'] ?? null;
      $orderBy =  $_GET['order'] ?? null;

      $filter = [];

      $filter['taskStatus'] =  $filteredType;

      if ($orderBy) {
        $filter['order'] = $orderBy;
      }

      $tasks = $repository->getAll($filter);
      require "./views/tasks.php";

      exit;
  }
}


$tasks = $repository->getAll();

// require "./views/tasks.php";
