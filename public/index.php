<?php
require '../config/db.php';
require "../app/Database.php";
require "../app/TaskRepository.php";

$repository = new TaskRepository();
$tasks = $repository->getAll();

require "./views/tasks.php";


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

if ($isGet && $query) {
  $id = $_GET['id'];
  if ($id && $query === "delete") {
    $repository->delete($id);
  } else if ($query === 'toggle') {
    $newStatus = $_GET['status'];
    $repository->toggle($id, $newStatus);
  }

  header('Location: /public');
}
