<?php
class TaskRepository
{
  // public static $pdo = DATABASE::getConnection();
  private $pdo;

  public function __construct($pdo = null)
  {
    $this->pdo = $pdo ?? DATABASE::getConnection();
  }

  public function getAll()

  {
    $allTasks = $this->pdo->query('SELECT * FROM tasks')->fetchAll();
    return $allTasks;
  }
  public  function create($title)
  {
    $stmt = $this->pdo->prepare("INSERT INTO tasks (title) VALUES (:title)");
    $stmt->execute(['title' => $title]);
  }
  public  function toggle($taskID, $taskStatus)
  {
    $stmt = $this->pdo->prepare("UPDATE tasks SET is_done = (:taskStatus) WHERE id = (:taskID)");
    $stmt->execute(['taskStatus' => $taskStatus, 'taskID' => $taskID]);
  }
  public  function delete($taskId)
  {
    $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = (:taskId)");
    $stmt->execute(['taskId' => $taskId]);
  }
}
