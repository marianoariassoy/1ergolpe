<?php

Flight::route('GET /partners', function () {
  $sql = 'SELECT * FROM partners ORDER BY top DESC';
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $partners = [];
  foreach ($results as $row) {

    $partners[] = [
      'id' => intval($row['id']),
      'title' => $row['title'],
      'text' => $row['text'],
      'image' => URL . $row['image'],
      'url' => $row['url'],
    ];
  }

  Flight::json($partners);
});
