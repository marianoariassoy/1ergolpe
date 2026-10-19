<?php

Flight::route('GET /ranking', function () {

  // $year_today = date('Y');
  $sql = "SELECT ranking.*, players.name as player_name, players.lastname as player_lastname, players.image as player_image 
  FROM ranking INNER JOIN players ON ranking.player = players.id ORDER BY ranking.pos ASC";
  // $sql = "SELECT ranking.*, players.name as player_name, players.lastname as player_lastname, players.image as player_image 
  // FROM ranking INNER JOIN players ON ranking.player = players.id WHERE ranking.year = $year_today ORDER BY ranking.pos ASC";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $players = [];
  foreach ($results as $row) {
    $players[] = [
      'id' => $row['id'],
      'pos' => $row['pos'],
      'points' => $row['points'],
      'category' => $row['category'],
      'player_id' => $row['player'],
      'player_name' => $row['player_name'] . ' ' . $row['player_lastname'],
      'player_image' => $row['player_image'] ? URL . $row['player_image'] : IMAGEDEFAULT,
      'year' => $row['year'],
    ];
  }

  Flight::json($players);
});
