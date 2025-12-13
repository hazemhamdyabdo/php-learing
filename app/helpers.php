<?php

function buildGetQuery($filters, $tableName)
{
  $sql = "SELECT * FROM $tableName WHERE user_id = (:userId)";

  $conditions = [];
  $params =
    ['userId' => $_SESSION['user']['id']];


  if (isset($filters['taskStatus'])) {
    $conditions[] = 'is_done = (:taskStats)';
    $params['taskStats'] = $filters['taskStatus'];
  }

  if (!empty($conditions)) {
    $sql .= ' AND ' . implode(' AND ', $conditions);
  }

  if (isset($filters['order'])) {
    $orderValue = $filters['order'];
    $sql .= " ORDER BY id $orderValue";
  }

  return [
    'sql' => $sql,
    'params' => $params
  ];
}