<?php

//stadistics
$matches = 0;
$marches_won = 0;
$sets_won = 0;
$sets_lost = 0;
$games_won = 0;
$games_lost = 0;

$sql = "SELECT * FROM matches WHERE ( player1 = $player OR player3 = $player ) 
    AND `group` = $id_sec AND winner != 0";
$statement = $pdo->prepare($sql);
$statement->execute();
$results = $statement->fetchAll();
foreach ($results as $row) {
  $matches++;
  $points = 0;
  if ($row['set1home'] > $row['set1away']) {
    $sets_won++;
    $points++;
  } else {
    $sets_lost++;
  }
  if ($row['set2home'] > $row['set2away']) {
    $sets_won++;
    $points++;
  } else {
    $sets_lost++;
  }
  if ($row['set3home'] || $row['set3away']) {
    if ($row['set3home'] > $row['set3away']) {
      $sets_won++;
      $points++;
    } else {
      $sets_lost++;
    }
  }
  $games_lost += $row['set1away'] + $row['set2away'];
  $games_won += $row['set1home'] + $row['set2home'];

  if ($points === 2) {
    $marches_won++;
  }
}

$sql = "SELECT * FROM matches WHERE ( player2 = $player OR player4 = $player ) 
    AND `group` = $id_sec AND winner != 0";
$statement = $pdo->prepare($sql);
$statement->execute();
$results = $statement->fetchAll();
foreach ($results as $row) {
  $matches++;
  $points = 0;
  if ($row['set1away'] > $row['set1home']) {
    $sets_won++;
    $points++;
  } else {
    $sets_lost++;
  }
  if ($row['set2away'] > $row['set2home']) {
    $sets_won++;
    $points++;
  } else {
    $sets_lost++;
  }
  if ($row['set3home'] || $row['set3away']) {
    if ($row['set3away'] > $row['set3home']) {
      $sets_won++;
      $points++;
    } else {
      $sets_lost++;
    }
  }
  $games_lost += $row['set1home'] + $row['set2home'];
  $games_won += $row['set1away'] + $row['set2away'];

  if ($points === 2) {
    $marches_won++;
  }
}

$set = $sets_won - $sets_lost;
$games = $games_won - $games_lost;

$sql = 'UPDATE registrations SET matches = "' . $matches . '", matches_won = "' . $marches_won . '", sets = "' . $set . '", games = "' . $games . '"';
$sql .= " WHERE player = $player AND `group` = $id_sec";
$statement = $pdo->prepare($sql);
$statement->execute();
