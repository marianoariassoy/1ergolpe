<?php

Flight::route('GET /players/@id/singles', function ($id) {
  $sql = "SELECT matches.*, tournaments.name as tournament_name, tournaments.id as tournament_id, seasons.name as season_name
  FROM matches INNER JOIN tournaments INNER JOIN seasons
  ON matches.tournament = tournaments.id AND tournaments.season = seasons.id
  WHERE ( matches.player1 = :id OR matches.player2 = :id ) AND tournaments.type = 1
  ORDER BY matches.date DESC";
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = $statement->rowCount();
  if ($total) {
    foreach ($results as $row) {
      $set1home = $row['set1home'];
      $set2home = $row['set2home'];
      $set3home = $row['set3home'];
      $set1away = $row['set1away'];
      $set2away = $row['set2away'];
      $set3away = $row['set3away'];

      //Oponent
      $oponent_id = $row['player1'] == $id
        ?  $row['player2']
        :  $row['player1'];

      $sql = "SELECT players.name, players.lastname FROM players WHERE players.id = $oponent_id";
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $player = $statement->fetch();
      $oponent_name = $player['name'] . " " . $player['lastname'];

      //Score
      if ($set1home || $set1away) {
        ($set3home || $set3away)
          ? $score = $set1home . "-" . $set1away . " " . $set2home . "-" . $set2away . " " . $set3home . "-" . $set3away
          : $score = $set1home . "-" . $set1away . " " . $set2home . "-" . $set2away;

        //Won or lost
        if ($row['player1'] == $id) {
          if (($set1home > $set1away) && ($set2home > $set2away)) {
            $won_result = 'G';
          } else if (($set1home > $set1away) && ($set3home > $set3away)) {
            $won_result = 'G';
          } else if (($set2home > $set2away) && ($set3home > $set3away)) {
            $won_result = 'G';
          } else {
            $won_result = 'P';
          }
        } else {
          if (($set1home < $set1away) && ($set2home < $set2away)) {
            $won_result = 'G';
          } else if (($set1home < $set1away) && ($set3home < $set3away)) {
            $won_result = 'G';
          } else if (($set2home < $set2away) && ($set3home < $set3away)) {
            $won_result = 'G';
          } else {
            $won_result = 'P';
          }
        }
      } else {
        $score = 'Pendiente';
        $won_result = null;
      }

      $scores[] = [
        'id' => $row['id'],
        'date' => get_date_year($row['date']),
        'oponent_id' => $oponent_id,
        'oponent_name' => $oponent_name,
        'score' => $score,
        'result' => $won_result,
        'tournament_id' => $row['tournament_id'],
        'tournament_name' => $row['tournament_name'] . ' ' . $row['season_name'],
      ];
    }
  } else {
    $scores = null;
  }

  Flight::json($scores);
});

Flight::route('GET /players/@id/doubles', function ($id) {

  $scores = [];
  $id_player = $id;
  $sql = "SELECT * FROM doubles WHERE player1 = :id OR player2 = :id  ";
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = $statement->rowCount();
  if ($total) {
    foreach ($results as $row) {
      $id_double = $row['id'];
      if ($id_player == $row['player1']) {
        $id_partner = $row['player2'];
      } else {
        $id_partner = $row['player1'];
      }

      $sql = "SELECT players.name, players.lastname, players.id FROM players WHERE players.id = $id_partner";
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $player = $statement->fetch();
      $total = $statement->rowCount();
      if ($total) {
        $partner_name = $player['lastname'] . " " . substr($player['name'], 0, 1) . ".";
      } else {
        $partner_name = null;
      }

      $sql = "SELECT matches.*, tournaments.name as tournament_name, tournaments.id as tournament_id, seasons.name as season_name
            FROM matches INNER JOIN tournaments INNER JOIN seasons
            ON matches.tournament = tournaments.id AND tournaments.season = seasons.id
            WHERE ( matches.player1 = $id_double OR matches.player2 = $id_double ) AND tournaments.type = 2 ORDER BY matches.date DESC";
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results_2 = $statement->fetchAll();
      $total_2 = $statement->rowCount();
      if ($total_2) {
        foreach ($results_2 as $row) {

          if ($id_double == $row['player1']) {
            $id_double_oponent = $row['player2'];
          } else {
            $id_double_oponent = $row['player1'];
          }

          $sql = "SELECT * FROM doubles WHERE id = $id_double_oponent";
          $statement = Flight::db()->prepare($sql);
          $statement->execute();
          $row_oponent = $statement->fetch();
          $id_player1_oponent = $row_oponent['player1'];
          $id_player2_oponent = $row_oponent['player2'];


          $sql = "SELECT players.name, players.lastname FROM players WHERE players.id = $id_player1_oponent";
          $statement = Flight::db()->prepare($sql);
          $statement->execute();
          $player = $statement->fetch();
          $total = $statement->rowCount();
          if ($total) {
            $oponent1_name = $player['lastname'] . " " . substr($player['name'], 0, 1) . ".";
          } else {
            $oponent1_name = null;
          }

          $sql = "SELECT players.name, players.lastname FROM players WHERE players.id = $id_player2_oponent";
          $statement = Flight::db()->prepare($sql);
          $statement->execute();
          $player = $statement->fetch();
          $total = $statement->rowCount();
          if ($total) {
            $oponent2_name = $player['lastname'] . " " . substr($player['name'], 0, 1) . ".";
          } else {
            $oponent2_name = null;
          }

          $set1home = $row['set1home'];
          $set2home = $row['set2home'];
          $set3home = $row['set3home'];
          $set1away = $row['set1away'];
          $set2away = $row['set2away'];
          $set3away = $row['set3away'];

          //Score
          if ($set1home || $set1away) {
            ($set3home || $set3away)
              ? $score = $set1home . "-" . $set1away . " " . $set2home . "-" . $set2away . " " . $set3home . "-" . $set3away
              : $score = $set1home . "-" . $set1away . " " . $set2home . "-" . $set2away;

            //Won or lost
            if ($row['player1'] == $id_double) {
              if (($set1home > $set1away) && ($set2home > $set2away)) {
                $won_result = 'G';
              } else if (($set1home > $set1away) && ($set3home > $set3away)) {
                $won_result = 'G';
              } else if (($set2home > $set2away) && ($set3home > $set3away)) {
                $won_result = 'G';
              } else {
                $won_result = 'P';
              }
            } else {
              if (($set1home < $set1away) && ($set2home < $set2away)) {
                $won_result = 'G';
              } else if (($set1home < $set1away) && ($set3home < $set3away)) {
                $won_result = 'G';
              } else if (($set2home < $set2away) && ($set3home < $set3away)) {
                $won_result = 'G';
              } else {
                $won_result = 'P';
              }
            }
          } else {
            $score = 'Pendiente';
            $won_result = null;
          }

          $scores[] = [
            'id' => $row['id'],
            'date' => get_date_year($row['date']),
            'partner_id' => $id_partner,
            'oponent1_id' => $id_player1_oponent,
            'oponent2_id' => $id_player2_oponent,
            'partner_name' => $partner_name,
            'oponent1_name' => $oponent1_name,
            'oponent2_name' => $oponent2_name,
            'score' => $score,
            'result' => $won_result,
            'tournament_id' => $row['tournament_id'],
            'tournament_name' => $row['tournament_name'] . ' ' . $row['season_name'],
          ];
        }
      }
    }
  } else {
    $scores = null;
  }

  Flight::json($scores);
});

Flight::route('GET /players/@id', function ($id) {
  $sql = "SELECT players.name, players.lastname, players.image, players.birth
  FROM players WHERE id = :id";
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $total = $statement->rowCount();
  if ($total) {
    $results = $statement->fetch();
    $age = edad($results['birth']) . ' años';
    $players[] = [
      'id' => $id,
      'name' => $results['name'] . ' ' . $results['lastname'],
      'image' => $results['image'] ? URL . $results['image'] : IMAGEDEFAULT,
      'age' => $age
    ];
    Flight::json($players);
  } else {
    Flight::json(null);
  }
});

Flight::route('GET /players/', function () {
  $sql = "SELECT * FROM players ORDER BY rand()";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    $age = edad($row['birth']) . ' años';
    $players[] = [
      'id' => $row['id'],
      'name' => $row['name'] .  ' ' . $row['lastname'],
      'image' => $row['image'] ? URL . $row['image'] : IMAGEDEFAULT,
      'age' => $age
    ];
  }
  Flight::json($players);
});

Flight::route('GET /players/@id/stats/', function ($id) {

  $matches_won_single = 0;
  $matches_won_doubles = 0;
  $matches_total_single = 0;
  $matches_total_doubles = 0;
  $sets_single = 0;
  $sets_doubles = 0;
  $sets_won_single = 0;
  $sets_won_doubles = 0;

  //Matches played singles
  $sql = "SELECT matches.id FROM matches INNER JOIN tournaments ON matches.tournament = tournaments.id
      WHERE ( matches.player1 = $id OR matches.player2 = $id ) AND matches.winner != 0 AND tournaments.type = 1";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $matches_total_single = $statement->rowCount();

  //Matches won
  $sql = "SELECT matches.id FROM matches INNER JOIN tournaments ON matches.tournament = tournaments.id
      WHERE ( matches.player1 = $id OR matches.player2 = $id ) AND matches.winner = $id AND tournaments.type = 1";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $matches_won_single += $statement->rowCount();

  //Matches played doubles
  $sql = "SELECT id FROM doubles WHERE player1 = $id OR player2 = $id ";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = $statement->rowCount();
  if ($total) {
    foreach ($results as $row) {
      $id_double = $row['id'];

      $sql2 = "SELECT matches.id FROM matches INNER JOIN tournaments ON matches.tournament = tournaments.id
      WHERE ( matches.player1 = $id_double OR matches.player2 = $id_double ) AND matches.winner != 0 AND tournaments.type = 2";
      $statement2 = Flight::db()->prepare($sql2);
      $statement2->execute();
      $matches_total_doubles +=  $statement2->rowCount();

      $sql3 = "SELECT matches.id FROM matches INNER JOIN tournaments ON matches.tournament = tournaments.id
      WHERE ( matches.player1 = $id_double OR matches.player2 = $id_double ) AND matches.winner = $id_double AND tournaments.type = 2";
      $statement3 = Flight::db()->prepare($sql3);
      $statement3->execute();
      $matches_won_doubles += $statement3->rowCount();
    }

    if ($matches_total_doubles > 0) {
      $matches_total_doubles = $matches_total_doubles / 2;
      $matches_won_doubles = $matches_won_doubles / 2;
    }

    // $sets_doubles = $matches_won_doubles * 2;
  }

  //Sets singles
  $sql = "SELECT matches.* FROM matches INNER JOIN tournaments ON matches.tournament = tournaments.id
      WHERE matches.player1 = $id AND matches.winner != 0 AND tournaments.type = 1";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    $row['set1home'] > $row['set1away'] ? $sets_won_single++ : $sets_won_single;
    $row['set2home'] > $row['set2away'] ? $sets_won_single++ : $sets_won_single;
    $row['set3home'] > $row['set3away'] ? $sets_won_single++ : $sets_won_single;
    if ($row['set3home'] && $row['set3away']) $sets_single += 3;
    else $sets_single += 2;
  }

  $sql = "SELECT matches.* FROM matches INNER JOIN tournaments ON matches.tournament = tournaments.id
      WHERE matches.player2 = $id AND matches.winner != 0 AND tournaments.type = 1";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    $row['set1home'] < $row['set1away'] ? $sets_won_single++ : $sets_won_single;
    $row['set2home'] < $row['set2away'] ? $sets_won_single++ : $sets_won_single;
    $row['set3home'] < $row['set3away'] ? $sets_won_single++ : $sets_won_single;
    if ($row['set3home'] && $row['set3away']) $sets_single += 3;
    else $sets_single += 2;
  }

  //Sets won doubles
  $sql = "SELECT id FROM doubles WHERE player1 = $id OR player2 = $id";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = $statement->rowCount();
  if ($total) {
    foreach ($results as $row) {
      $id_double = $row['id'];
      $sql3 = "SELECT matches.* FROM matches INNER JOIN tournaments ON matches.tournament = tournaments.id
      WHERE  matches.player1 = $id_double  AND matches.winner != 0 AND tournaments.type = 2";
      $statement3 = Flight::db()->prepare($sql3);
      $statement3->execute();
      $results3 = $statement3->fetchAll();
      foreach ($results3 as $row3) {
        $row3['set1home'] > $row3['set1away'] ? $sets_won_doubles++ : $sets_won_doubles;
        $row3['set2home'] > $row3['set2away'] ? $sets_won_doubles++ : $sets_won_doubles;
        $row3['set3home'] > $row3['set3away'] ? $sets_won_doubles++ : $sets_won_doubles;
        if ($row3['set3home'] && $row3['set3away']) $sets_doubles += 3;
        else $sets_doubles += 2;
      }

      $sql2 = "SELECT matches.* FROM matches INNER JOIN tournaments ON matches.tournament = tournaments.id
      WHERE  matches.player2 = $id_double  AND matches.winner != 0 AND tournaments.type = 2";
      $statement2 = Flight::db()->prepare($sql2);
      $statement2->execute();
      $results2 = $statement2->fetchAll();
      foreach ($results2 as $row2) {
        $row2['set1home'] < $row2['set1away'] ? $sets_won_doubles++ : $sets_won_doubles;
        $row2['set2home'] <  $row2['set2away'] ? $sets_won_doubles++ : $sets_won_doubles;
        $row2['set3home'] <  $row2['set3away'] ? $sets_won_doubles++ : $sets_won_doubles;

        if ($row2['set3home'] && $row2['set3away']) $sets_doubles += 3;
        else $sets_doubles += 2;
      }
    }

    $sets_doubles = $sets_doubles / 2;
    $sets_doubles = intval($sets_doubles);

    $sets_won_doubles = $sets_won_doubles / 2;
    $sets_won_doubles = intval($sets_won_doubles);
  }

  $matches_total = $matches_total_single + $matches_total_doubles;
  $matches_won = $matches_won_single + $matches_won_doubles;
  $sets = $sets_single + $sets_doubles;
  $sets_won = $sets_won_single + $sets_won_doubles;

  // $matches_total = $matches_total_single;
  // $matches_won = $matches_won_single;
  // $sets = $sets_single;
  // $sets_won = $sets_won_single;

  $players[] = [
    'id' => $id,
    'matches_total' => $matches_total,
    'matches_won' => $matches_won,
    'sets_total' => $sets,
    'sets_won' => $sets_won,
  ];

  Flight::json($players);
});
