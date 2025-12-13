<?php
class TaskRepository
{
  private $pdo;
  private $currentUserId;

  public function __construct($pdo = null)
  {
    $this->pdo = $pdo ?? DATABASE::getConnection();
    $this->currentUserId = $_SESSION['user']['id'];
  }

  public function getAll($filters = [])

  {
    $sql = 'SELECT * FROM tasks';
    $params = [];
    $conditions = [];


    $params['userId'] = (int) $this->currentUserId;
    $conditions[] = 'user_id = :userId';

    if (isset($filters['taskStatus'])) {
      $params['taskStatus'] = (int) $filters['taskStatus'];
      $conditions[] = 'is_done = :taskStatus';
    }


    if (!empty($conditions)) {
      $sql .= ' WHERE ' .  implode(' AND ', $conditions);
    }

    $orderDir = "DESC";

    if (isset($filters['order'])) {
      $allowedOrders = [
        'asc' => 'ASC',
        'desc' => 'DESC'
      ];

      $order = strtolower($filters['order']);

      if (isset($allowedOrders[$order])) {
        $orderDir = $allowedOrders[$order];
      }
    }

    $sql .= " ORDER BY id $orderDir";


    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  public  function create($title)
  {
    $stmt = $this->pdo->prepare("INSERT INTO tasks (title,user_id) VALUES (:title,:userId)");
    $stmt->execute(['title' => $title, 'userId' => $this->currentUserId]);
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
