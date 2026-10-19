<?php

Flight::route('GET /seasons/', function () {
  $date_now = time();
  $sql = 'SELECT * FROM seasons WHERE date_end > ' . $date_now . ' ORDER BY date DESC';
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $seasons = $statement->fetchAll(PDO::FETCH_ASSOC);
  Flight::json($seasons);
});
