<?php
class TaskRepository
{
  private $pdo;
  private $currentUserId;

  public function __construct($pdo = null)
  {
    $this->pdo = $pdo ?? DATABASE::getConnection();
    $this->currentUserId = $_SESSION['user']['id'] ?? null;
  }

  public function getAll($filters = [])
  {

    if (!$this->currentUserId) {
      throw new Exception("unauthorized ", 401);
    }

    $query = buildGetQuery($filters, 'tasks');

    $stmt = $this->pdo->prepare($query['sql']);
    $stmt->execute($query['params']);
    // var_dump($stmt->fetchAll(PDO::FETCH_ASSOC));
    // exit();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  public function create($title)
  {
    $stmt = $this->pdo->prepare("INSERT INTO tasks (title,user_id) VALUES (:title,:userId)");
    $stmt->execute(['title' => $title, 'userId' => $this->currentUserId]);
  }
  public function toggle($taskID, $taskStatus)
  {
    $stmt = $this->pdo->prepare("UPDATE tasks SET is_done = (:taskStatus) WHERE id = (:taskID)");
    $stmt->execute(['taskStatus' => $taskStatus, 'taskID' => $taskID]);
  }
  public function delete($taskId)
  {
    $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = (:taskId)");
    $stmt->execute(['taskId' => $taskId]);
  }
}