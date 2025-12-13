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
  header('Location: /public');
}


$query = $_GET['action'] ?? null;
$page = $_GET['page'];

if ($isGet && $page) {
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
      // var_dump($tasks);
      // header('Location: /public/views/tasks.php');
      require "./views/tasks.php";

      exit;
  }
}


$tasks = $repository->getAll();

require "./views/tasks.php";
