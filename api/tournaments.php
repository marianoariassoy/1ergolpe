<?php

Flight::route('GET /tournaments/@id', function ($id) {
  $sql = 'SELECT tournaments.id, tournaments.name, tournaments.description, tournaments.champion, tournaments.type,
  seasons.name as season_name
  FROM tournaments INNER JOIN seasons 
  ON tournaments.season = seasons.id 
  WHERE tournaments.id = :id';
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $result = $statement->fetch();
  $total = $statement->rowCount();
  if ($total) {

    if ($result["champion"]) {
      if ($result['type'] == 1) {
        $sql = 'SELECT * FROM players WHERE id = ' . $result['champion'] . ' ';
        $statement = Flight::db()->prepare($sql);
        $statement->execute();
        $result2 = $statement->fetch();
        $champion_image = $result2['image'] ? URL . $result2['image'] : null;
        $champion_name = $result2['name'] . " " . $result2['lastname'];
        $champion_id = $result2['id'];
      } else {
        $sql = 'SELECT * FROM doubles WHERE id = ' . $result['champion'] . ' ';
        $statement = Flight::db()->prepare($sql);
        $statement->execute();
        $result2 = $statement->fetch();
        $player1 = $result2['player1'];
        $player2 = $result2['player2'];
        $sql = 'SELECT * FROM players WHERE id = ' . $player1 . ' ';
        $statement = Flight::db()->prepare($sql);
        $statement->execute();
        $result2 = $statement->fetch();
        $champion_image = $result2['image'] ? URL . $result2['image'] : null;
        $champion_name = $result2['name'] . " " . $result2['lastname'];
        $champion_id = $result2['id'];

        $sql = 'SELECT * FROM players WHERE id = ' . $player2 . ' ';
        $statement = Flight::db()->prepare($sql);
        $statement->execute();
        $result2 = $statement->fetch();
        $champion_image_2 = $result2['image'] ? URL . $result2['image'] : null;
        $champion_name_2 = $result2['name'] . " " . $result2['lastname'];
        $champion_id_2 = $result2['id'];
      }
    } else {
      $champion_image = null;
      $champion_name = null;
      $champion_image_2 = null;
      $champion_name_2 = null;
      $champion_id = null;
      $champion_id_2 = null;
    }

    $tournament[] = [
      'id' => intval($result['id']),
      'name' => $result['name'],
      'season' => $result['season_name'],
      'description' => $result['description'],
      'champion_id' => $champion_id,
      'champion_id_2' => $champion_id_2,
      'champion_name' => $champion_name,
      'champion_image' => $champion_image,
      'champion_name_2' => $champion_name_2,
      'champion_image_2' => $champion_image_2,
      'type' => $result['type'],
    ];
    Flight::json($tournament);
  } else {
    Flight::json(null);
  }
});

Flight::route('GET /tournaments/groups/@id', function ($id) {
  $groups = array();
  $sql = 'SELECT groups.name, groups.id, groups.winners, groups.type, 
  tournaments.name as tournament_name, tournaments.description as tournament_description
  FROM groups INNER JOIN tournaments  
  ON groups.tournament = tournaments.id 
  WHERE groups.tournament = :id ORDER BY groups.id DESC';
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    $groups[] = [
      'id' => intval($row['id']),
      'name' => $row['name'],
      'winners' => $row['winners'],
      'type' => intval($row['type']),
      'tournament_description' => $row['tournament_description'],
    ];
  }
  Flight::json($groups);
});

Flight::route('GET /tournaments/groups/players/@id', function ($id) {
  $groups = array();
  $sql = 'SELECT registrations.player, registrations.matches, registrations.matches_won, registrations.sets, registrations.games, tournaments.type as tournament_type
  FROM registrations INNER JOIN tournaments
  ON registrations.tournament = tournaments.id
  WHERE registrations.group = :id
  ORDER BY registrations.matches_won DESC, registrations.sets DESC, registrations.games DESC';
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    if ($row['tournament_type'] == 1) {

      $sql = 'SELECT players.name, players.lastname, players.image FROM players WHERE id = ' . $row['player'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player_name = $results2['name'] . " " . $results2['lastname'];
      $player_image = $results2['image'] ? URL .  $results2['image'] : IMAGEDEFAULT;
      $player2_name = null;
      $player2_image = null;
      $player1_id = $row['player'];
      $player2_id = null;
    } else {

      $sql = 'SELECT * FROM doubles WHERE id = ' . $row['player'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player1 = $results2['player1'];
      $player2 = $results2['player2'];

      $sql = 'SELECT * FROM players WHERE id = ' . $player1 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player1_id = $results2['id'];
      $player_name = $results2['name'] . " " . $results2['lastname'];
      $player_image = $results2['image'] ? URL .  $results2['image'] : IMAGEDEFAULT;

      $sql = 'SELECT * FROM players WHERE id = ' . $player2 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player2_id = $results2['id'];
      $player2_name = $results2['name'] . " " . $results2['lastname'];
      $player2_image = $results2['image'] ? URL .  $results2['image'] : IMAGEDEFAULT;
    }

    $groups[] = [
      'id' => intval($row['player']),
      'name' => $player_name,
      'image' => $player_image,
      'id_player1' => $player1_id,
      'id_player2' => $player2_id,
      'name_player2' => $player2_name,
      'image_player2' => $player2_image,
      'matches' => $row['matches'],
      'matches_won' => $row['matches_won'],
      'sets' => $row['sets'],
      'games' => $row['games'],
    ];
  }

  Flight::json($groups);
});

Flight::route('GET /tournaments/groups/matches/@id', function ($id) {
  $matches = array();
  $sql = 'SELECT matches.*, tournaments.type as tournament_type
   FROM matches INNER JOIN tournaments
   ON matches.tournament = tournaments.id
   WHERE `group` = :id ORDER BY date ASC';
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    if ($row['tournament_type'] == 1) {
      $sql = 'SELECT * FROM players WHERE id = ' . $row['player1'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player1_name = $results2['name'] . " " . $results2['lastname'];

      $sql = 'SELECT * FROM players WHERE id = ' . $row['player2'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player2_name = $results2['name'] . " " . $results2['lastname'];
    } else {
      $sql = 'SELECT * FROM doubles WHERE id = ' . $row['player1'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player1 = $results2['player1'];
      $player2 = $results2['player2'];

      $sql = 'SELECT * FROM players WHERE id = ' . $player1 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $name1 = $results2['name'] . " " . $results2['lastname'];

      $sql = 'SELECT * FROM players WHERE id = ' . $player2 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $name2 = $results2['name'] . " " . $results2['lastname'];

      $player1_name = $name1 . " y " . $name2;

      $sql = 'SELECT * FROM doubles WHERE id = ' . $row['player2'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player1 = $results2['player1'];
      $player2 = $results2['player2'];

      $sql = 'SELECT * FROM players WHERE id = ' . $player1 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $name1 = $results2['name'] . " " . $results2['lastname'];

      $sql = 'SELECT * FROM players WHERE id = ' . $player2 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $name2 = $results2['name'] . " " . $results2['lastname'];

      $player2_name = $name1 . " y " . $name2;
    }

    if ($row['hour']) {
      $hour = $row['hour'] . ":" . $row['minutes'] . " hs.";
    } else {
      $hour = null;
    }

    $matches[] = [
      'id' => intval($row['id']),
      'date' => get_date($row['date']),
      'hour' => $hour,
      'winner' => $row['winner'],
      'player1_id' => $row['player1'],
      'player2_id' => $row['player2'],
      'player1_name' => $player1_name,
      'player2_name' => $player2_name,
      'set1home' => $row['set1home'],
      'set2home' => $row['set2home'],
      'set3home' => $row['set3home'],
      'set1away' => $row['set1away'],
      'set2away' => $row['set2away'],
      'set3away' => $row['set3away'],
      'status' => $row['status']
    ];
  }

  Flight::json($matches);
});

// New
Flight::route('GET /tournaments/@id/matches', function ($id) {
  $matches = array();
  $sql = 'SELECT matches.*, tournaments.type as tournament_type, tournaments.name as tournament_name, tournaments.id as tournament_id, groups.name as group_name
   FROM matches INNER JOIN groups INNER JOIN tournaments INNER JOIN seasons
   ON matches.group = groups.id AND matches.tournament = tournaments.id AND tournaments.season = seasons.id 
   WHERE tournaments.season = :id AND matches.winner = 0 ORDER BY date ASC';
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    if ($row['tournament_type'] == 1) {
      $sql = 'SELECT * FROM players WHERE id = ' . $row['player1'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();

      $player1_name = strtok($results2['name'], " ")  . " " . strtok($results2['lastname'], " ");

      $sql = 'SELECT * FROM players WHERE id = ' . $row['player2'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player2_name = strtok($results2['name'], " ") . " " . strtok($results2['lastname'], " ");
    } else {
      $sql = 'SELECT * FROM doubles WHERE id = ' . $row['player1'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player1 = $results2['player1'];
      $player2 = $results2['player2'];

      $sql = 'SELECT * FROM players WHERE id = ' . $player1 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $name1 = strtok($results2['name'], " ") . " " . strtok($results2['lastname'], " ");

      $sql = 'SELECT * FROM players WHERE id = ' . $player2 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $name2 = strtok($results2['name'], " ") . " " . strtok($results2['lastname'], " ");

      $player1_name = $name1 . " y " . $name2;

      $sql = 'SELECT * FROM doubles WHERE id = ' . $row['player2'] . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $player1 = $results2['player1'];
      $player2 = $results2['player2'];

      $sql = 'SELECT * FROM players WHERE id = ' . $player1 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $name1 = strtok($results2['name'], " ") . " " . strtok($results2['lastname'], " ");

      $sql = 'SELECT * FROM players WHERE id = ' . $player2 . ' ';
      $statement = Flight::db()->prepare($sql);
      $statement->execute();
      $results2 = $statement->fetch();
      $name2 = strtok($results2['name'], " ") . " " . strtok($results2['lastname'], " ");

      $player2_name = $name1 . " y " . $name2;
    }

    if ($row['hour']) {
      $hour = $row['hour'] . ":" . $row['minutes'] . " hs.";
    } else {
      $hour = null;
    }

    $matches[] = [
      'id' => intval($row['id']),
      'date' => get_date_complete_2($row['date']),
      'hour' => $hour,
      'player1_id' => $row['player1'],
      'player2_id' => $row['player2'],
      'player1_name' => $player1_name,
      'player2_name' => $player2_name,
      'winner' => $row['winner'],
      'tournament_id' => $row['tournament_id'],
      'tournament_name' => $row['tournament_name'],
      'tournament_type' => $row['tournament_type'],
      'group_name' => $row['group_name'],
    ];
  }

  Flight::json($matches);
});

Flight::route('GET /tournaments/all/season', function () {
  $sql = 'SELECT tournaments.id, tournaments.name, tournaments.season 
  FROM tournaments  
  WHERE tournaments.season = (SELECT id FROM seasons ORDER BY id DESC LIMIT 1)
  ORDER BY tournaments.category DESC';
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    $tournaments[] = [
      'id' => intval($row['id']),
      'name' => $row['name'],
    ];
  }
  Flight::json($tournaments);
});

Flight::route('GET /tournaments/', function () {
  $sql = 'SELECT tournaments.id, tournaments.name, tournaments.season, seasons.name as season_name
  FROM tournaments INNER JOIN seasons 
  ON tournaments.season = seasons.id ORDER BY tournaments.id DESC';
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    $tournaments[] = [
      'id' => intval($row['id']),
      'name' => $row['name'],
      'season_id' => intval($row['season']),
      'season_name' => $row['season_name']
    ];
  }
  Flight::json($tournaments);
});
