<?php

// $repository = new TaskRepository();
// $tasks = $repository->getAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>

  <form method="post">
    <div>
      <label for="title"> Title</label>
      <input type="text" name="title" id="title" placeholder="enter task title" required>
    </div>
    <button type="submit" style="margin-top: 0.5rem; ">create</button>

  </form>


  <h3>All TAsks </h3>
  <ul>
    <?php
    foreach ($tasks as $task) {
      $isDone = $task['is_done'] !== 0;
      $taskStatus =  $isDone ? 'DONE' : 'NOT DONE';
      $newStatus = $isDone ? 0 : 1;

      echo '<li>' . $task['title'] . " " . $taskStatus . '</li>' .  "<a href='/public?action=delete&id=$task[id]' style='color:red;'>delete</a>" . " " . "<a href='/public?action=toggle&id=$task[id]&status=$newStatus' style='color:green;'>toggle</a>";
    }
    ?>
  </ul>
</body>

</html>