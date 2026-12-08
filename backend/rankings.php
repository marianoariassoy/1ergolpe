<?php

Flight::route('GET /rankings/clubes-list/', function () {

  $seasonswhere = 'AND season >= 7';

  $sql = "SELECT clubes.* FROM clubes";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    $club_id = $row['id'];
    $club_name = $row['name'];
    $club_image = $row['image'];
    $slug = $row['slug'];

    //Series played
    $sql = "SELECT series.id FROM series 
    WHERE ( series.club_home = $club_id OR series.club_away = $club_id ) $seasonswhere AND series.winner != 0";
    $statement = Flight::db()->prepare($sql);
    $statement->execute();
    $series_total = $statement->rowCount();

    //Series won
    $sql = "SELECT series.id FROM series WHERE ( series.club_home = $club_id OR series.club_away = $club_id ) $seasonswhere AND series.club_winner = $club_id";
    $statement = Flight::db()->prepare($sql);
    $statement->execute();
    $series_won = $statement->rowCount();

    //Matches won
    $sql = "SELECT scores.id FROM scores  WHERE ( scores.club_home = $club_id OR scores.club_away = $club_id ) $seasonswhere AND scores.club_winner  = $club_id";
    $statement = Flight::db()->prepare($sql);
    $statement->execute();
    $matches_won = $statement->rowCount();

    $clubes[] = [
      'matches_won' => $matches_won,
      'series_won' => $series_won,
      'series_total' => $series_total,
      'club_id' => $club_id,
      'club_slug' => $slug,
      'name' => $club_name,
      'image' => IMAGESURL . $club_image,
    ];
  }

  arsort($clubes);
  $clubes = array_slice($clubes, 0, 48);

  $nombres = implode(', ', array_column($clubes, 'name'));





  Flight::json($nombres);
});

Flight::route('GET /rankings/players', function () {
  $season = 7;

  $sql = "SELECT * FROM ranking WHERE season = $season AND ds != 0 OR dg != 0 ORDER BY matches_won DESC, ds DESC, dg DESC, matches ASC ";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = count($results);
  if ($total) {
    foreach ($results as $row) {
      $players[] = [
        'id' => intval($row['id']),
        'player_id' => intval($row['player_id']),
        'player_slug' => $row['player_slug'],
        'player_image' => $row['player_image'],
        'player_name' => $row['player_name'],
        'team_id' => intval($row['team_id']),
        'team_slug' => $row['team_slug'],
        'team_name' => $row['team_name'],
        'category' => $row['category'],
        'matches_won' => intval($row['matches_won']),
        'ds' => intval($row['ds']),
        'dg' => intval($row['dg']),
        'matches' => intval($row['matches']),
      ];
    }
  } else {
    $players = [];
  }
  Flight::json($players);
});



Flight::route('GET /rankings/players-top', function () {
  $season = 8;

  function formatCategory($category)
  {
    $words = explode('-', strtolower($category));

    // Elimina las últimas 2 palabras
    array_splice($words, -2);

    return ucwords(implode(' ', $words));
  }

  $sql = "
  SELECT r.*
  FROM ranking r  
  WHERE r.season = $season
    AND NOT EXISTS (
      SELECT 1
      FROM ranking r2
      WHERE r2.season = r.season
        AND r2.category = r.category
        AND (
          r2.matches_won > r.matches_won
          OR (
            r2.matches_won = r.matches_won
            AND r2.ds > r.ds
          )
          OR (
            r2.matches_won = r.matches_won
            AND r2.ds = r.ds
            AND r2.dg > r.dg
          )
          OR (
            r2.matches_won = r.matches_won
            AND r2.ds = r.ds
            AND r2.dg = r.dg
            AND r2.matches < r.matches
          )
        )
    )
  ORDER BY r.category DESC
";

  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = count($results);
  if ($total) {
    foreach ($results as $row) {

      switch ($row['category']) {
        case 'damas-intermedia-30-clausura-2026':
          $category = 'D Int 30';
          break;
        case 'damas-tercera-libre-clausura-2026':
          $category = 'D3 Libre';
          break;
        case 'damas-cuarta-libre-clausura-2026':
          $category = 'D4 Libre';
          break;
        case 'damas-quinta-libre-clausura-2026':
          $category = 'D5 Libre';
          break;
        case 'damas-tercera-40-clausura-2026':
          $category = 'D3 +40';
          break;
        case 'damas-cuarta-40-clausura-2026':
          $category = 'D4 +40';
          break;
        case 'caballeros-primera-libre-clausura-2026':
          $category = 'C1 Libre';
          break;
        case 'caballeros-intermedia-libre-clausura-2026':
          $category = 'C Int Libre';
          break;
        case 'caballeros-segunda-libre-clausura-2026':
          $category = 'C2 Libre';
          break;
        case 'caballeros-cuarta-libre-clausura-2026':
          $category = 'C4 Libre';
          break;
        case 'caballeros-quinta-libre-clausura-2026':
          $category = 'C5 Libre';
          break;
        case 'caballeros-sexta-libre-clausura-2026':
          $category = 'C6 Libre';
          break;
        case 'caballeros-segunda-40-clausura-2026':
          $category = 'C2 +40';
          break;
        case 'caballeros-cuartaquinta-40-clausura-2026':
          $category = 'C4/5 +40';
          break;
        case 'mixto-libre-clausura-2026':
          $category = 'Mixto Libre';
          break;
        case 'mixto-bc-clausura-2026':
          $category = 'Mixto B/C';
          break;

        default:
          $category = $row['category'];
          break;
      }

      // switch ($row['category']) {
      //   case 'damas-intermedia-30-clausura-2026':
      //     $category = 'Damas Intermedia +30';
      //     break;
      //   case 'damas-tercera-libre-clausura-2026':
      //     $category = 'Damas Tercera Libre';
      //     break;
      //   case 'damas-cuarta-libre-clausura-2026':
      //     $category = 'Damas Cuarta Libre';
      //     break;
      //   case 'damas-quinta-libre-clausura-2026':
      //     $category = 'Damas Quinta Libre';
      //     break;
      //   case 'damas-tercera-40-clausura-2026':
      //     $category = 'Damas Tercera +40';
      //     break;
      //   case 'damas-cuarta-40-clausura-2026':
      //     $category = 'Damas Cuarta +40';
      //     break;
      //   case 'caballeros-primera-libre-clausura-2026':
      //     $category = 'Caballeros Primera Libre';
      //     break;
      //   case 'caballeros-intermedia-libre-clausura-2026':
      //     $category = 'Caballeros Intermedia Libre';
      //     break;
      //   case 'caballeros-segunda-libre-clausura-2026':
      //     $category = 'Caballeros Segunda Libre';
      //     break;
      //   case 'caballeros-cuarta-libre-clausura-2026':
      //     $category = 'Caballeros Cuarta Libre';
      //     break;
      //   case 'caballeros-quinta-libre-clausura-2026':
      //     $category = 'Caballeros Quinta Libre';
      //     break;
      //   case 'caballeros-sexta-libre-clausura-2026':
      //     $category = 'Caballeros Sexta Libre';
      //     break;
      //   case 'caballeros-segunda-40-clausura-2026':
      //     $category = 'Caballeros Segunda +40';
      //     break;
      //   case 'caballeros-cuartaquita-40-clausura-2026':
      //     $category = 'Caballeros Cuarta/Quinta +40';
      //     break;
      //   case 'mixto-libre-clausura-2026':
      //     $category = 'Mixto Libre';
      //     break;
      //   case 'mixto-bc-clausura-2026':
      //     $category = 'Mixto B/C';
      //     break;

      //   default:
      //     $category = $row['category'];
      //     break;
      // }


      $players[] = [
        'id' => intval($row['id']),
        'player_slug' => $row['player_slug'],
        'player_image' => $row['player_image'],
        'player_name' => $row['player_name'],
        'category' => $category,
        'category_slug' => $row['category'],
        'matches_won' => intval($row['matches_won']),
      ];
    }
  } else {
    $players = [];
  }
  Flight::json($players);
});

Flight::route('GET /rankings/clubes/', function () {

  $seasonswhere = 'AND season >= 7';

  $sql = "SELECT clubes.* FROM clubes";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    $club_id = $row['id'];
    $club_name = $row['name'];
    $club_image = $row['image'];
    $slug = $row['slug'];

    //Series played
    $sql = "SELECT series.id FROM series 
    WHERE ( series.club_home = $club_id OR series.club_away = $club_id ) $seasonswhere AND series.winner != 0";
    $statement = Flight::db()->prepare($sql);
    $statement->execute();
    $series_total = $statement->rowCount();

    //Series won
    $sql = "SELECT series.id FROM series WHERE ( series.club_home = $club_id OR series.club_away = $club_id ) $seasonswhere AND series.club_winner = $club_id";
    $statement = Flight::db()->prepare($sql);
    $statement->execute();
    $series_won = $statement->rowCount();

    //Matches won
    $sql = "SELECT scores.id FROM scores  WHERE ( scores.club_home = $club_id OR scores.club_away = $club_id ) $seasonswhere AND scores.club_winner  = $club_id";
    $statement = Flight::db()->prepare($sql);
    $statement->execute();
    $matches_won = $statement->rowCount();

    $clubes[] = [
      'matches_won' => $matches_won,
      'series_won' => $series_won,
      'series_total' => $series_total,
      'club_id' => $club_id,
      'club_slug' => $slug,
      'name' => $club_name,
      'image' => IMAGESURL . $club_image,

    ];
  }

  arsort($clubes);
  $clubes = array_slice($clubes, 0, 60);
  Flight::json($clubes);
});

Flight::route('GET /rankings/champions', function () {
  $teams = [];
  $sql = "SELECT clubes_champions.*, clubes.name, clubes.id as club_id, clubes.image, clubes.slug 
  FROM clubes_champions 
  INNER JOIN clubes ON clubes_champions.club = clubes.id 
  ORDER BY gold DESC, silver DESC, supercopa DESC, finals DESC";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $clubes = $statement->fetchAll();
  foreach ($clubes as $row) {
    $teams[] = [
      'club_id' => intval($row['club_id']),
      'club_slug' => $row['slug'],
      'name' => $row['name'],
      'image' => IMAGESURL . $row['image'],
      'gold' => $row['gold'] ? intval($row['gold']) : 0,
      'silver' => $row['silver'] ? intval($row['silver']) : 0,
      'supercopa' => $row['supercopa'] ? intval($row['supercopa']) : 0,
      'finals' => $row['finals'] ? intval($row['finals']) : 0,
    ];
  }

  Flight::json($teams);
});

Flight::route('GET /rankings/players/played', function () {

  $players = [];

  $sql = "SELECT
    p.id,
    p.name,
    p.lastname,
    p.image,
    p.slug,
    COALESCE(matches.matches_played, 0) AS partidos,
    COALESCE(teams.teams_count, 0) AS equipos
FROM players p

LEFT JOIN (
    SELECT
        player_id,
        COUNT(DISTINCT score_id) AS matches_played
    FROM (
        SELECT playerhome1 AS player_id, id AS score_id
        FROM scores
        WHERE winner != 0

        UNION ALL

        SELECT playerhome2 AS player_id, id AS score_id
        FROM scores
        WHERE winner != 0

        UNION ALL

        SELECT playeraway1 AS player_id, id AS score_id
        FROM scores
        WHERE winner != 0

        UNION ALL

        SELECT playeraway2 AS player_id, id AS score_id
        FROM scores
        WHERE winner != 0
    ) players_scores
    WHERE player_id IS NOT NULL
      AND player_id != 0
    GROUP BY player_id
) matches
    ON matches.player_id = p.id

LEFT JOIN (
    SELECT
        player,
        COUNT(*) AS teams_count
    FROM teamsplayers
    GROUP BY player
) teams
    ON teams.player = p.id
WHERE matches.matches_played > 0
ORDER BY partidos DESC, p.lastname ASC, p.name ASC;";
  $statement = Flight::db()->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row) {
    $players[] = [
      'id' => intval($row['id']),
      'name' => $row['name'] . ' ' . $row['lastname'],
      'image' => $row['image'] ? IMAGESURL . $row['image'] : null,
      'slug' => $row['slug'],
      'matches' => intval($row['partidos']),
      'teams' => intval($row['equipos']),
    ];
  }
  Flight::json($players);
});
