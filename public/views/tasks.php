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
  <style>
    .btn-container>a {
      background-color: gainsboro;
      padding: 0.5rem 0.8rem;
      border-radius: 16px;
      text-decoration: none;
      color: brown;
    }

    .block {
      display: inline-block;
    }
  </style>
</head>

<body>

  <form method="post">
    <div>
      <label for="title"> Title</label>
      <input type="text" name="title" id="title" placeholder="enter task title" required>
    </div>
    <button type="submit" style="margin-top: 0.5rem; ">create</button>

  </form>


  <h3> Tasks </h3>
  <section style="display: flex; flex-direction: column; gap: 1rem;">
    <div class="btn-container">
      <a href="/public" class="block">all</a>
      <a href="/public?action=filter&type=1" class="block">done</a>
      <a href="/public?action=filter&type=0" class="block">undone</a>
    </div>
    <div class="btn-container">
      <a href="/public?action=filter&order=DESC" class="block">descending</a>
      <a href="/public?action=filter&order=ASC" class="block">ascending</a>
    </div>
  </section>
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