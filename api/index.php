<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers:  Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  exit();
}

require 'conection.php';
require 'flight/Flight.php';
require './utilities/functions.php';

const URL = 'https://primergolpe.com.ar/images/';
const IMAGEDEFAULT = 'https://primergolpe.com.ar/images-statics/player-default.png';

Flight::register('db', 'PDO', array($dsn, $user, $password));

Flight::route('/', function () {
  echo '1erGolpe API';
});

require 'seasons.php';
require 'tournaments.php';
require 'players.php';
require 'users.php';
require 'images.php';
require 'partners.php';
require 'partners.php';
require 'players-ranking.php';

Flight::start();
