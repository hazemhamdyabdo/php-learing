<?php
require './functions.php';

$isPostRequest = $_SERVER['REQUEST_METHOD'] === 'POST';


if ($isPostRequest) {
  $content  = $_POST['content'];
  if (!strlen($content)) {
    throw new Exception('the content must be 4 chart');
  }
  var_dump($content);
  saveNote($content);

  header('Location: index.php');
  exit();
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
  $noteID = $_GET['id'];

  deleteNote($noteID);

  header('Location: index.php');
  exit();
}

$notes =  loadNotes();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hello PHP</title>
</head>

<body>
  <h1>Hello PHP</h1>
  <form method="post" style="width: fit-content;">
    <div style="display: flex; flex-direction: column;gap: 0.5rem;">
      <label for="content"> please add new content</label>
      <textarea name="content" id="content"></textarea>
      <button>add new Note</button>
    </div>
  </form>


  <ul>
    <?php
    foreach ($notes as $note) {
      echo '<li>'  . '<h3>' . $note['content'] . '</h3>' . '<a href="index.php?action=delete&id=' . $note['id'] . '">remove</a>' . '</li>';
    }
    ?>
  </ul>
</body>

</html>