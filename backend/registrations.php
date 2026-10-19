<?php

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./db/connection.php');

$file_main = "registrations";

if (isset($_GET['id_sec'])) {
  $id_sec = $_GET['id_sec'];
} else if (isset($_POST['id_sec'])) {
  $id_sec = $_POST['id_sec'];
} else {
  header("Location:groups");
}

$sql = 'SELECT groups.id, groups.name, 
tournaments.name as tournament_name, tournaments.id as tournament_id, tournaments.type as tournament_type,
seasons.name as season_name, seasons.id as season_id
FROM groups INNER JOIN tournaments INNER JOIN seasons
ON groups.tournament = tournaments.id AND tournaments.season = seasons.id
WHERE groups.id = ' . $id_sec . '';
$statement = $pdo->prepare($sql);
$statement->execute();
$row = $statement->fetch();
$season_id = $row['season_id'];
$season_name = $row['season_name'];
$tournament_id = $row['tournament_id'];
$tournament_name = $row['tournament_name'];
$tournament_type = $row['tournament_type'];
$group_name = $row['name'];

if (isset($_POST['form'])) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . $valor . "';";
    eval($cadena);
  }

  if ($action == 'Agregar') {

    $sql = 'INSERT INTO registrations 
		(`group`, `player`, `tournament`, `season`) 
		VALUES 
		("' . $id_sec  . '", "' . $player . '", "' . $tournament . '" , "' . $season . '" )';

    $statement = $pdo->prepare($sql);
    $statement->execute();

    header("Location:$file_main?id_sec=$id_sec");
  } else if ($action == 'Modificar') {

    $sql = 'UPDATE registrations SET 
    `group` = "' . $id_sec . '", `player` = "' . $player . '", 
    `tournament` = "' . $tournament . '", `season` = "' . $season . '" ';
    $sql .= " WHERE `id` = $id;";

    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main?id_sec=$id_sec");
  }
}
if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar jugador o pareja al grupo <a href='groups' class='text-primary'>$group_name</a> del torneo <a href='tournaments' class='text-primary'>$tournament_name $season_name</a>";
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Modificar jugador o pareja del grupo <a href='groups' class='text-primary'>$group_name</a> del torneo <a href='tournaments' class='text-primary'>$tournament_name $season_name</a>";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM registrations WHERE id = $id_select ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $row = $statement->fetch();
  $player = $row['player'];
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM registrations WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  header("Location:$file_main?id_sec=$id_sec");
} else {
  $title_sec = "Jugadores o parejas inscriptos al grupo <a href='groups' class='text-primary'>$group_name</a> del torneo <a href='tournaments' class='text-primary'>$tournament_name $season_name</a>";

  $sql = "SELECT registrations.id, registrations.player 
  FROM registrations 
  WHERE registrations.group = $id_sec
  ORDER BY registrations.id DESC";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = count($results);
}

require("includes/head.php");

?>

<body class="bg-dark">
  <main>
    <?php
    require("includes/header.php");
    if (isset($_GET['mod'])) {
    ?>
      <section class="p-3 p-lg-5 p-md-4 text-white">
        <div class="row mb-3">
          <h2> <strong><?php echo $title_sec ?></strong> </h2>
        </div>
        <form method="POST" name="form" enctype="multipart/form-data">
          <div class="row mb-3">
            <?php
            if ($tournament_type == 1) {

              echo '<div class="col col-12 mb-3"> <label class="form-label">Jugador</label>';
              echo '<select name="player" class="form-select bg-transparent text-primary border-primary rounded-0">';
              $sql = "SELECT * FROM players ORDER BY name ASC, lastname ASC";
              $statement = $pdo->prepare($sql);
              $statement->execute();
              $results = $statement->fetchAll();
              foreach ($results as $row2) {
                $id = $row2['id'];
                $name = $row2['name'] . " " . $row2['lastname'];
                $dni = $row2['dni'];
                if ($id == $player) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$id'>$name - DNI $dni</option> ";
              }
              echo '</select> </div>';
            } else {

              echo '<div class="col col-12 mb-3"> <label class="form-label">Pareja de dobles</label>';
              echo '<select name="player" class="form-select bg-transparent text-primary border-primary rounded-0">';
              $sql = "SELECT * FROM doubles ORDER BY id DESC";
              $statement = $pdo->prepare($sql);
              $statement->execute();
              $results = $statement->fetchAll();
              foreach ($results as $row2) {
                $id = $row2['id'];
                $player1 = $row2['player1'];
                $player2 = $row2['player2'];

                $sql = "SELECT * FROM players WHERE id = $player1";
                $statement = $pdo->prepare($sql);
                $statement->execute();
                $results = $statement->fetch();

                $sql = "SELECT * FROM players WHERE id = $player2";
                $statement = $pdo->prepare($sql);
                $statement->execute();
                $results2 = $statement->fetch();

                $name = $results['name'] . '  ' . $results['lastname'];
                $name2 = $results2['name'] . '  ' . $results2['lastname'];
                $id_player1 = $results['id'];
                $id_player2 = $results2['id'];

                if ($id == $player) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$id'>$name y $name2</option> ";
              }
              echo '</select> </div>';
            }
            ?>
          </div>
          <div class="row">
            <div class="col col-12">
              <button type="button" class="rounded-2 btn btn-primary mybtn" onClick="javascript:document.form.submit();"><?php echo $action ?></button>
              <button type="button" class="rounded-2 btn btn-secondary mybtn mx-2" onClick="javascript:history.back();">Cancelar</button>
            </div>
          </div>
          <input type="hidden" name="form" value="1">
          <input type="hidden" name="action" value="<?php echo $action ?>">
          <input type="hidden" name="id" value="<?php echo $id_select ?>">
          <input type="hidden" name="id_sec" value="<?php echo $id_sec ?>">
          <input type="hidden" name="tournament" value="<?php echo $tournament_id ?>">
          <input type="hidden" name="season" value="<?php echo $season_id ?>">
        </form>
      </section>

    <?php } else { ?>

      <section class="p-3 p-lg-5 p-md-4 text-white">
        <div class="row mb-3">
          <div class="col-12 col-md-10 mb-2">
            <h2> <strong><?php echo $title_sec ?></strong> (<?php echo $total ?>)</h2>
          </div>
          <div class="col-12 col-md-2 text-md-end">
            <a href="?mod=1&add=1&id_sec=<?php echo $id_sec ?>" class="rounded-2 btn btn-primary mybtn">Agregar</a>
          </div>
        </div>
        <?php
        if ($total) {
        ?>
          <table class="table table-dark table-hover">
            <thead>
              <tr class="text-secondary">
                <th scope="col">Nombre y Apellido</th>

                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($results as $row) {
                $id = $row['id'];
                $player  = $row['player'];

                if ($tournament_type == 1) {
                  $sql = "SELECT * FROM players WHERE id = $player";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $name = $row2['name'] . ' ' . $row2['lastname'];
                } else {
                  $sql = "SELECT * FROM doubles WHERE id = $player";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $player1 = $row2['player1'];
                  $player2 = $row2['player2'];

                  $sql = "SELECT * FROM players WHERE id = $player1";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $name = $row2['name'] . ' ' . $row2['lastname'];

                  $sql = "SELECT * FROM players WHERE id = $player2";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $name2 = $row2['name'] . ' ' . $row2['lastname'];
                  $name = $name . ' y ' . $name2;
                }
              ?>
                <tr>
                  <td valign="middle" class="text-primary">
                    <?php echo $name; ?>
                  </td>
                  <td valign="middle" align="right">
                    <a href="?mod=1&edit=1&i=<?= $id ?>&id_sec=<?= $id_sec ?>" class="circle bg-transparent"><i class="bi bi-file-earmark-text"></i></a>
                    <a href="#" class="circle bg-transparent delete" data-id="<?= $id ?>" data-sec="<?= $id_sec ?>" data-file="<?= $imagen ?>"><i class="bi bi-trash-fill"></i></a>
                  </td>
                </tr>
              <?php
              }
              ?>
            </tbody>
          </table>
        <?php } ?>
      </section>
    <?php
    }
    require("includes/footer.php");
    ?>
  </main>
</body>

</html>