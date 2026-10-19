<?php

require 'vendor/firebase/php-jwt/src/JWT.php';
require 'vendor/firebase/php-jwt/src/Key.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

const JWT_KEY = "fz311feb";
const EMAIL = "no-reply@primergolpe.com.ar";
const PASS = "/tLCjbY7eG";
const HOST = "c2480827.ferozo.com";

Flight::route('POST /users/register', function () {

  $error = "";
  $data = json_decode($_POST['data'], true);
  foreach ($data as $field => $value) {
    $string = "\$" . $field . "='" . trim($value) . "';";
    eval($string);
  }

  $name = formatearNombreCompleto($name);
  $lastname = formatearNombreCompleto($lastname);
  $location = formatearNombreCompleto($location);
  $email = strtolower($email);
  $birth = mktime(0, 0, 60, $month, $day, $year);
  $date = time();

  $sql = "SELECT COUNT(*) AS user_count FROM players 
  WHERE (name = :name AND lastname = :lastname) OR email = :email";
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':name', $name);
  $statement->bindParam(':lastname', $lastname);
  $statement->bindParam(':email', $email);
  $statement->execute();
  $res = $statement->fetch(PDO::FETCH_ASSOC);
  if ($res['user_count'] > 0) $error = 'Ya existe un usuario con estos datos.';

  if ($error) {
    Flight::json(['error' => true, 'message' => $error]);
  } else {


    if (isset($_FILES['file'])) {
      $data = "file";
      $image = "iml_" . GenerateString(10) . ".jpg";
      $width = 400;
      require_once("./utilities/create_image.php");
    } else {
      $image = "";
    }

    $hash_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = 'INSERT INTO players
    (`name`, `lastname`, `phone`, `location`, `email`, `dni`, `date`, `birth`, `image`, `password`) 
    VALUES 
    ("' . $name  . '", "' . $lastname . '", "' . $phone . '", "' . $location . '" , "' . $email . '", "' . $dni . '", "' . $date . '", "' . $birth . '", "' . $image . '", "' . $hash_password . '" )';
    $statement = Flight::db()->prepare($sql);
    $statement->execute();

    require('./phpmailer/class.phpmailer.php');
    require('./phpmailer/class.smtp.php');

    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = HOST;
    $mail->Port = 587;
    $mail->isHTML(true);
    $mail->CharSet = "utf-8";
    $mail->Username = EMAIL;
    $mail->Password = PASS;
    $mail->setFrom(EMAIL, 'PrimerGolpe Tenis');
    $mail->addAddress($email);
    $mail->Subject = 'Bienvenido';
    $mail->SMTPAuth = true;
    $mail->SMTPOptions = array(
      'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
      )
    );
    $mail->Body = '<strong>¡Bienvenido/a! 👋</strong><br/>Nos encanta que seas parte de PrimerGolpe Tenis y de nuestros torneos.<br/>Vas a poder seguir tus participaciones y estadísticas desde acá <a href="http://primergolpe.com.ar/usuarios/login" target="_blank">primergolpe.com.ar/usuarios</a>
    <br/><br/>Esperamos verte pronto en las canchas 😉<br/><br/><strong>El equipo de PrimerGolpe Tenis</strong><br/><a href="http://primergolpe.com.ar/" target="_blank">primergolpe.com.ar</a><br/><a href="https://www.instagram.com/1ergolpetenis/" target="_blank">instagram.com/1ergolpetenis</a><br/><a href="mailto:info@primergolpe.com.ar">info@primergolpe.com.ar</a>';

    if ($mail->send()) {
      Flight::json(['success' => true, 'message' => 'Usuario registrado.']);
    } else {
      Flight::json(['error' => true, 'message' => 'No se ha podido enviar el correo', 'exception' => $mail->ErrorInfo]);
    }
  }
});

Flight::route('POST /users/login', function () {

  $data = json_decode(file_get_contents('php://input'), true);

  if (isset($data['email']) && isset($data['password'])) {
    $email = $data['email'];
    $password = $data['password'];

    $sql = "SELECT * FROM players WHERE email = :email";
    $statement = Flight::db()->prepare($sql);
    $statement->bindParam(':email', $email);
    $statement->execute();
    $total = $statement->rowCount();

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      Flight::json(['error' => true, 'message' => 'Formato de correo electrónico no válido']);
    }

    if ($total) {
      $row = $statement->fetch();
      if (password_verify($password, $row['password'])) {

        $payload = [
          'id' => $row['id'],
          'name' => $row['name'] . ' ' . $row['lastname'],
          'image' => $row['image'] ? URL . $row['image'] : IMAGEDEFAULT,
        ];
        $jwt = JWT::encode($payload, JWT_KEY, 'HS256');

        Flight::json(['success' => true, 'message' => 'Inicio de sesión exitoso', 'token' => $jwt]);
      } else {
        Flight::json(['error' => true, 'message' => 'Contraseña o email incorrectos']);
      }
    } else {
      Flight::json(['error' => true, 'message' => 'Usuario no encontrado']);
    }
  } else {
    Flight::json(['error' => true, 'message' => 'Por favor, proporciona correo electrónico y contraseña']);
  }
});

Flight::route('POST /users/update/@id', function ($id) {

  $error = "";
  $data = json_decode($_POST['data'], true);
  foreach ($data as $field => $value) {
    $string = "\$" . $field . "='" . trim($value) . "';";
    eval($string);
  }

  $name = formatearNombreCompleto($name);
  $lastname = formatearNombreCompleto($lastname);
  $location = formatearNombreCompleto($location);
  $email = strtolower($email);
  $birth = mktime(0, 0, 60, $month, $day, $year);

  $sql = "SELECT COUNT(*) AS user_count FROM players 
  WHERE ((name = :name AND lastname = :lastname) OR email = :email ) AND id != :id";
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':name', $name);
  $statement->bindParam(':lastname', $lastname);
  $statement->bindParam(':email', $email);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetch();
  if ($results['user_count'] > 0) $error = 'Ya existe un usuario con estos datos.';

  if ($error) {
    Flight::json(['error' => true, 'message' => $error]);
  } else {

    if (isset($_FILES['file'])) {
      $data = "file";
      $image = "iml_" . GenerateString(10) . ".jpg";
      $width = 400;
      require_once("./utilities/create_image.php");
    }

    if ($password) $hash_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = 'UPDATE players SET 
    `name` = "' . $name . '", 
    `lastname` = "' . $lastname . '",
    `location` = "' . $location . '",
    `email` = "' . $email . '",
    `phone` = "' . $phone . '",
    `birth` = "' . $birth . '" ';

    if ($password) $sql .= ', `password` = "' . $hash_password . '" ';
    if (isset($image)) $sql .= ', `image` = "' . $image . '" ';

    $sql .= 'WHERE id = ' . $id . ';';
    $statement = Flight::db()->prepare($sql);
    $statement->execute();

    if (isset($image)) $newImage = URL . $image;
    else $newImage = null;

    Flight::json(['success' => true, 'message' => 'Usuario actualizado correctamente', 'image' => $newImage]);
  }
});

Flight::route('GET /users/stats/@id', function ($id) {


  $sql = "SELECT COUNT(id) AS played FROM matches 
  WHERE ( player1 = :id OR player2 = :id OR player3 = :id OR player4 = :id )
  AND winner != 0";
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetch();
  $played = $results['played'];

  $sql = "SELECT COUNT(id) AS won FROM matches 
  WHERE ( player1 = :id OR player2 = :id OR player3 = :id OR player4 = :id )
  AND ( winner = :id OR winner2 = :id )";
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetch();
  $won = $results['won'];

  if ($played) {
    $players = [
      'played' => $played,
      'won' => $won
    ];

    Flight::json($players);
  } else   Flight::json(null);
});

Flight::route('GET /users/data/@id', function ($id) {

  $sql = "SELECT * FROM players WHERE id = :id";
  $statement = Flight::db()->prepare($sql);
  $statement->bindParam(':id', $id);
  $statement->execute();
  $results = $statement->fetch();
  $total = $statement->rowCount();
  if ($total) {

    $date = $results['birth'];
    $day = date('d', $date);
    $month = date('m', $date);
    $year = date('Y', $date);

    $player[] = [
      'id' => intval($results['id']),
      'name' => $results['name'],
      'lastname' => $results['lastname'],
      'location' => $results['location'],
      'email' => $results['email'],
      'phone' => $results['phone'],
      'dni' => $results['dni'],
      'day' => intval($day),
      'month' => intval($month),
      'year' => intval($year),
      'image' => $results['image'] ? URL . $results['image'] : IMAGEDEFAULT,
    ];

    Flight::json($player);
  } else {
    Flight::json(null);
  }
});

Flight::route('POST /users/forgotpassword', function () {
  require('./phpmailer/class.phpmailer.php');
  require('./phpmailer/class.smtp.php');

  $data = json_decode(file_get_contents('php://input'), true);

  if (isset($data['email'])) {
    $email = $data['email'];
    $sql = "SELECT * FROM players WHERE  email = :email";
    $statement = Flight::db()->prepare($sql);
    $statement->bindParam(':email', $email);
    $statement->execute();
    $total = $statement->rowCount();

    if ($total) {
      $results = $statement->fetch();
      $payload = [
        'id' => $results['id'],
        'email' => $results['email'],
      ];
      $token = JWT::encode($payload, JWT_KEY, 'HS256');
      $link = "http://primergolpe.com.ar/usuarios/restablecer-password/?token=" . $token;

      $mail = new PHPMailer();
      $mail->isSMTP();
      $mail->Host = HOST;
      $mail->Port = 587;
      $mail->isHTML(true);
      $mail->CharSet = "utf-8";
      $mail->Username = EMAIL;
      $mail->Password = PASS;
      $mail->setFrom(EMAIL, 'PrimerGolpe Tenis');
      $mail->addAddress($email);
      $mail->Subject = 'Reestablecé tu contraseña';
      $mail->SMTPAuth = true;
      $mail->SMTPOptions = array(
        'ssl' => array(
          'verify_peer' => false,
          'verify_peer_name' => false,
          'allow_self_signed' => true
        )
      );
      $mail->Body = '<strong>¡Hola!</strong> 👋<br/>Solicitaste reestablecer tu contraseña de acceso.<br/><br/>Para hacerlo hace click en el siguiente enlace:<br/> <a href="' . $link . '">' . $link . '</a><br/><br/><strong>El equipo de PrimerGolpe Tenis</strong><br/><a href="http://primergolpe.com.ar/" target="_blank">primergolpe.com.ar</a><br/><a href="https://www.instagram.com/1ergolpetenis/" target="_blank">instagram.com/1ergolpetenis</a><br/><a href="mailto:info@primergolpe.com.ar">info@primergolpe.com.ar</a>';

      if ($mail->send()) {
        Flight::json(['success' => true, 'message' => 'Se ha enviado un correo para reestablecer tu contraseña', 'token' => $token]);
      } else {
        Flight::json(['error' => true, 'message' => 'No se ha podido enviar el correo', 'exception' => $mail->ErrorInfo]);
      }
    } else {
      Flight::json(['error' => true, 'message' => 'No existe un usuario con ese email']);
    }
  } else {
    Flight::json(['error' => true, 'message' => 'Por favor, proporciona tu email']);
  }
});

Flight::route('POST /users/resetpassword', function () {

  $data = json_decode(file_get_contents('php://input'), true);

  if (!isset($data['token'])) {
    Flight::json(['error' => true, 'message' => 'Por favor, proporciona un token']);
  }
  if (!isset($data['password'])) {
    Flight::json(['error' => true, 'message' => 'Por favor, proporciona un password']);
  }

  $password = $data['password'];
  $token = $data['token'];
  $hash_password = password_hash($password, PASSWORD_DEFAULT);

  try {
    $decoded = JWT::decode($token, new Key(JWT_KEY, 'HS256'));
    $id = $decoded->id;

    $sql = "UPDATE players SET `password` = :password WHERE id = :id";
    $statement = Flight::db()->prepare($sql);
    $statement->bindParam(':password', $hash_password);
    $statement->bindParam(':id', $id);
    $statement->execute();

    Flight::json(['success' => true, 'message' => 'Tu contraseña ha sido reestablecida']);
  } catch (Exception $e) {
    Flight::json(['error' => true, 'message' => $e->getMessage()]);
  }
});
