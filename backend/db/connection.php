<?php

$host = "localhost";
$db = "c2480827_primer";
$user = 'c2480827_primer';
$password = 'tiva66GEza';

$dsn = 'mysql:dbname=' . $db . ';host=' . $host . '';

try {

  $pdo = new PDO(
    $dsn,
    $user,
    $password
  );
} catch (PDOException $e) {
  echo 'Error al conectarnos: ' . $e->getMessage();
}
