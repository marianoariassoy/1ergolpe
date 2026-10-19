<?php

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./db/connection.php');

$file_main = "matches";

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

if ($_POST) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . $valor . "';";
    eval($cadena);
  }

  if (!$hour) $hour = 0;
  if (!$minutes) $minutes = 0;

  $date = mktime($hour, $minutes, 0, $mes, $dia, $anio);

  if ($action == 'Agregar') {

    $sql = 'INSERT INTO matches 
		(`group`, `tournament`, `date`, `hour`, `minutes`
    , `player1`, `player2` ) 
		VALUES 
		("' . $id_sec  . '", "' . $tournament . '", "' . $date . '" , "' . $hour . '" , "' . $minutes . '" 
    , "' . $player1 . '" , "' . $player2 . '"   )';
    $statement = $pdo->prepare($sql);
    $statement->execute();

    header("Location:$file_main?id_sec=$id_sec");
  } else if ($action == 'Modificar') {


    $sql = 'UPDATE matches SET 
    `date` = "' . $date . '", `hour` = "' . $hour . '", `minutes` = "' . $minutes . '"
    , `player1` = "' . $player1 . '", `player2` = "' . $player2 . '"
    , `set1home` = "' . $set1home . '", `set1away` = "' . $set1away . '"   
    , `set2home` = "' . $set2home . '", `set2away` = "' . $set2away . '"   
    , `set3home` = "' . $set3home . '", `set3away` = "' . $set3away . '"';

    //Sets Winner
    $first_set_winner = ($set1home > $set1away) ? $player1 : $player2;
    $second_set_winner = ($set2home > $set2away) ? $player1 : $player2;
    if ($set3home || $set3away) $third_set_winner = ($set3home > $set3away) ? $player1 : $player2;
    else $third_set_winner = null;

    //Match Winner
    if (($first_set_winner === $player1) && ($second_set_winner === $player1)) {
      $match_winner = $player1;
      $match_winner2 = $player3;
    } else if (($first_set_winner === $player1) && ($third_set_winner === $player1)) {
      $match_winner = $player1;
      $match_winner2 = $player3;
    } else if (($second_set_winner === $player1) && ($third_set_winner === $player1)) {
      $match_winner = $player1;
      $match_winner2 = $player3;
    } else {
      $match_winner = $player2;
      $match_winner2 = $player4;
    }

    if ($set1home || $set1away) $sql .= ", `winner` = '" . $match_winner . "', `winner2` = '" . $match_winner2 . "'";

    $sql .= " WHERE `id` = $id;";
    $statement = $pdo->prepare($sql);
    $statement->execute();

    $player = $player1;
    require("registrations-stats.php");

    $player = $player2;
    require("registrations-stats.php");

    header("Location:$file_main?id_sec=$id_sec");
  }
}
if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar encuentro para el grupo <a href='groups' class='text-primary'>$group_name</a> del torneo <a href='tournaments' class='text-primary'>$tournament_name $season_name</a>";
  $date = time();
  $date = getdate($date);
  $dia = $date['mday'];
  $mes = $date['mon'];
  $anio = $date['year'];
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Actualizar encuentro del grupo <a href='groups' class='text-primary'>$group_name</a> del torneo <a href='tournaments' class='text-primary'>$tournament_name $season_name</a>";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM matches WHERE id = $id_select ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $row = $statement->fetch();
  $group = $row['group'];
  $tournament = $row['tournament'];
  $date = getdate($row['date']);
  $dia = $date['mday'];
  $mes = $date['mon'];
  $anio = $date['year'];
  $hour = $row['hour'];
  $minutes = $row['minutes'];
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM matches WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();

  //actualizad resultado
  $player = $player1;
  require("registrations-stats.php");

  $player = $player2;
  require("registrations-stats.php");


  header("Location:$file_main?id_sec=$id_sec");
} else {

  $title_sec = "Encuentros del grupo <a href='groups' class='text-primary'>$group_name</a> del torneo <a href='tournaments' class='text-primary'>$tournament_name $season_name</a>";
  $sql = "SELECT * FROM matches WHERE matches.group = $id_sec ORDER BY matches.date ASC";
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
          <h2><strong><?php echo $title_sec ?></strong></h2>
        </div>
        <form method="POST" name="form" enctype="multipart/form-data">
          <div class="row mb-3">

            <div class="col col-6 pe-3 mb-3">
              <label class="form-label">Jugador o pareja 1</label>
              <?php
              echo '<select name="player1" class="form-select bg-transparent text-primary border-primary rounded-0">';
              $sql = "SELECT * FROM registrations WHERE registrations.group = $id_sec";
              $statement = $pdo->prepare($sql);
              $statement->execute();
              $results = $statement->fetchAll();
              foreach ($results as $row2) {

                $player =  $row2['player'];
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

                if ($player == $row['player1']) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$player'>$name</option> ";
              }
              echo '</select>';
              ?>
            </div>
            <div class="col col-6 mb-3">
              <label class="form-label">Jugador o pareja 2</label>
              <?php
              echo '<select name="player2" class="form-select bg-transparent text-primary border-primary rounded-0">';
              foreach ($results as $row2) {

                $player =  $row2['player'];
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
                if ($player == $row['player2']) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$player'>$name</option> ";
              }
              echo '</select>';
              ?>
            </div>
            <!-- <div class="col col-6 pe-3 mb-3">
              <label class="form-label">Jugador 3</label>
              <?php
              echo '<select name="player3" class="form-select bg-transparent text-primary border-primary rounded-0">';
              if (!isset($row['player3'])) echo '<option value="0" selected>Ninguno</option>';
              else echo '<option value="0">Ninguno</option>';
              foreach ($results as $row2) {
                $id = $row2['id'];
                $name = $row2['name'] . " " . $row2['lastname'];
                $dni = $row2['dni'];
                if ($id == $row['player3']) $aux = "selected";
                else $aux = null;
                echo "<option $aux value='$id'>$name - DNI $dni</option> ";
              }
              echo '</select>';
              ?>
            </div>
            <div class="col col-6 mb-3">
              <label class="form-label">Jugador 4</label>
              <?php
              echo '<select name="player4" class="form-select bg-transparent text-primary border-primary rounded-0">';
              if (!isset($row['player4'])) echo '<option value="0" selected>Ninguno</option>';
              else echo '<option value="0">Ninguno</option>';

              foreach ($results as $row2) {
                $id = $row2['id'];
                $name = $row2['name'] . " " . $row2['lastname'];
                $dni = $row2['dni'];
                if ($id == $row['player4']) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$id'>$name - DNI $dni</option> ";
              }
              echo '</select>';
              ?>
            </div> -->

            <?php if (isset($_GET['edit'])) { ?>
              <div class="col col-6 pe-3 mb-3">
                <label class="form-label">Set 1 </label>
                <input type="number" maxlength="2" name="set1home" class="form-control bg-transparent text-white" value="<?php if (isset($row['set1home'])) echo ($row['set1home']) ?>" />
              </div>
              <div class="col col-6 mb-3">
                <label class="form-label">Set 1 </label>
                <input type="number" maxlength="2" name="set1away" class="form-control bg-transparent text-white" value="<?php if (isset($row['set1away'])) echo ($row['set1away']) ?>" />
              </div>
              <div class="col col-6 pe-3 mb-3">
                <label class="form-label">Set 2 </label>
                <input type="number" maxlength="2" name="set2home" class="form-control bg-transparent text-white" value="<?php if (isset($row['set2home'])) echo ($row['set2home']) ?>" />
              </div>
              <div class="col col-6 mb-3">
                <label class="form-label">Set 2 </label>
                <input type="number" maxlength="2" name="set2away" class="form-control bg-transparent text-white" value="<?php if (isset($row['set2away'])) echo ($row['set2away']) ?>" />
              </div>
              <div class="col col-6 pe-3 mb-3">
                <label class="form-label">Set 3 </label>
                <input type="number" maxlength="2" name="set3home" class="form-control bg-transparent text-white " value="<?php if (isset($row['set3home'])) echo ($row['set3home']) ?>" />
              </div>
              <div class="col col-6 mb-3">
                <label class="form-label">Set 3 </label>
                <input type="number" maxlength="2" name="set3away" class="form-control bg-transparent text-white " value="<?php if (isset($row['set3away'])) echo ($row['set3away']) ?>" />
              </div>
            <?php }  ?>

            <div class="col col-12 col-md-6 pe-md-3 mb-3">
              <label class="form-label">Fecha</label>
              <div class="row flex-list">
                <?php
                echo '<select name="dia" class="form-select bg-transparent text-primary border-primary rounded-0 select-fecha">';
                for ($i = 1; $i <= 31; $i++) {
                  if (strlen($i) == 1) $i = "0" . $i;
                  if ($dia == $i) echo "<option selected>$i</option>";
                  else echo "<option>$i</option>";
                }
                echo "</select>";
                echo '<select name="mes" class="form-select bg-transparent text-primary border-primary rounded-0 select-fecha">';
                for ($i = 1; $i <= 12; $i++) {
                  if ($mes == $i) echo "<option value=$i selected>$meses[$i]</option>";
                  else echo "<option value=$i>$meses[$i]</option>";
                }
                echo "</select>";
                echo '<select name="anio" class="form-select bg-transparent text-primary border-primary rounded-0 select-fecha ">';
                for ($i = 2024; $i <= 2030; $i++) {
                  if ($anio == $i) echo "<option selected>$i</option>";
                  else echo "<option>$i</option>";
                }
                echo "</select>";
                ?>
              </div>
            </div>
            <div class="col col-12 col-md-6 mb-3">
              <label class="form-label">Hora y minuto</label>
              <div class="row flex-list">
                <?php
                echo '<select name="hour" class="form-select bg-transparent text-primary border-primary rounded-0 select-hour">';
                echo '<option value="">Ninguno</option>';
                for ($i = 1; $i <= 24; $i++) {
                  if (strlen($i) == 1) $i = "0" . $i;
                  if ($hour == $i) echo "<option selected>$i</option>";
                  else echo "<option>$i</option>";
                }
                echo "</select>";
                echo '<select name="minutes" class="form-select bg-transparent text-primary border-primary rounded-0 select-hour">';
                for ($i = 0; $i < 60; $i += 15) {
                  if (strlen($i) == 1) $i = "0" . $i;
                  if ($minutes == $i) echo "<option selected>$i</option>";
                  else echo "<option>$i</option>";
                }
                echo "</select>";
                ?>
              </div>
            </div>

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
          <div class="col-12 col-md-10">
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
                <th scope="col">Fecha y Hora</th>
                <th scope="col">Jugadores</th>
                <th scope="col">Score</th>
                <th scope="col">Id</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($results as $row) {
                $id = $row['id'];
                $date = get_date($row['date']);
                $hour = $row['hour'];
                $minutes = $row['minutes'];
                $set1home = $row['set1home'];
                $set2home = $row['set2home'];
                $set3home = $row['set3home'];
                $set1away = $row['set1away'];
                $set2away = $row['set2away'];
                $set3away = $row['set3away'];
                $player1 = $row['player1'];
                $player2 = $row['player2'];

                if ($tournament_type == 1) {
                  $sql = "SELECT * FROM players WHERE id = $player1";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $player1_name = $row2['name'] . " " . $row2['lastname'];

                  $sql = "SELECT * FROM players WHERE id = $player2";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $player2_name = $row2['name'] . " " . $row2['lastname'];
                } else {
                  $sql = "SELECT * FROM doubles WHERE id = $player1";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $player1_doubles = $row2['player1'];
                  $player2_doubles = $row2['player2'];

                  $sql = "SELECT * FROM players WHERE id = $player1_doubles";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $name = $row2['name'] . ' ' . $row2['lastname'];

                  $sql = "SELECT * FROM players WHERE id = $player2_doubles";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $name2 = $row2['name'] . ' ' . $row2['lastname'];

                  $player1_name = $name . ' y ' . $name2;

                  $sql = "SELECT * FROM doubles WHERE id = $player2";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $player1_doubles = $row2['player1'];
                  $player2_doubles = $row2['player2'];

                  $sql = "SELECT * FROM players WHERE id = $player1_doubles";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $name = $row2['name'] . ' ' . $row2['lastname'];

                  $sql = "SELECT * FROM players WHERE id = $player2_doubles";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $row2 = $statement->fetch();
                  $name2 = $row2['name'] . ' ' . $row2['lastname'];

                  $player2_name = $name . ' y ' . $name2;
                }

                if ($row['winner']) echo '<tr style="opacity: .5;">';
                else echo '<tr>';
              ?>
                <td valign="middle">
                  <?php echo $date; ?> <?php if ($hour) echo $hour . ":" . $minutes . " hs."; ?>
                </td>
                <td valign="middle" class="text-primary">
                  <?php
                  echo  $player1_name;
                  echo " vs. ";
                  echo  $player2_name;
                  ?>
                </td>
                <td valign="middle">
                  <?php
                  if ($set1home || $set1away) echo $set1home . "-" . $set1away;
                  if ($set2home || $set2away) echo "  " . $set2home . "-" . $set2away;
                  if ($set3home || $set3away) echo "  " . $set3home . "-" . $set3away;

                  if (!$set1home && !$set1away && !$set2home && !$set2away) echo '<a href="?mod=1&edit=1&i=' . $id . '&id_sec=' . $id_sec . '">Pendiente</a>';
                  ?>
                </td>
                <td valign="middle">
                  <?php echo $id; ?>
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