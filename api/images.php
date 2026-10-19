<?php

Flight::route('GET /images', function () {
  $sql = 'SELECT * FROM images ORDER BY top DESC';
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = $statement->rowCount();
  if ($total) {
    foreach ($results as $row) {

      $images[] = [
        'id' => intval($row['id']),
        'title' => $row['title'],
        'image' => URL . $row['image']
      ];
    }
    Flight::json($images);
  } else {
    Flight::json(null);
  }
});
