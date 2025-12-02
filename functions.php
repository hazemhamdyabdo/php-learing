<?php


$file = file_get_contents('notes.json');
$notes = json_decode($file, true);

function loadNotes()
{

  global $notes;
  if (!isset($notes)) {
    print_r('array is empty');
    return;
  }

  usort($notes, function ($a, $b) {
    return strtotime($a['created_at']) - strtotime($b['created_at']);
  });

  return $notes;
}

function saveNote($newContent)
{
  global $notes;
  $notes[] = ["id" => uniqid(), 'content' => $newContent, 'created_at' => date('Y-m-d H:i:s')];
  file_put_contents('notes.json', json_encode($notes));
}


function deleteNote($noteID)
{
  global $notes;
  $notes =  array_filter($notes, function ($value) use ($noteID) {
    return $value['id'] !== $noteID;
  });

  file_put_contents('notes.json', json_encode($notes));
}
