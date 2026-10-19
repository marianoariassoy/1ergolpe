<?php

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./db/connection.php');

$file_main = "playoffs";
$sec = 8;

if ($_POST) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . addslashes($valor) . "';";
    eval($cadena);
  }

  if ($action == 'Agregar') {

    $date = time();
    $sql = 'INSERT INTO groups
		(`tournament`, `name`,  `type`) 
		VALUES 
		("' . $tournament  . '", "' . $name . '", "1"  )';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  } else {
    $sql = 'UPDATE groups
    SET `tournament` = "' . $tournament . '", `name` = "' . $name . '" ';
    $sql .= " WHERE `id` = $id;";
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  }
}
if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar instancia Playoff";
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Modificar instancia Playoff";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM groups WHERE id = $id_select ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $row = $statement->fetch();
  $tournament = $row['tournament'];
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM groups WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  header("Location:$file_main");
} else {

  $title_sec = "Playoffs";
  $sql = "SELECT groups.id, groups.name, tournaments.name as tournament, tournaments.id as tournament_id, seasons.name as season_name
   FROM groups INNER JOIN tournaments INNER JOIN seasons
   ON groups.tournament = tournaments.id AND tournaments.season = seasons.id
   WHERE groups.type = 1
   ORDER BY groups.id DESC";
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
            <div class="col col-12 mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" name="name" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['name'])) echo ($row['name']) ?>" />
            </div>

            <div class="col col-12 mb-3">
              <label class="form-label">Torneo</label>
              <?php
              echo '<select name="tournament" class="form-select bg-transparent text-primary border-primary rounded-0">';
              $sql = "SELECT tournaments.id, tournaments.name, seasons.name as season_name FROM tournaments INNER JOIN seasons ON tournaments.season = seasons.id ORDER BY tournaments.id DESC";
              $statement = $pdo->prepare($sql);
              $statement->execute();
              $results = $statement->fetchAll();
              foreach ($results as $row2) {
                $index = $row2['id'];
                $value = $row2['name'];
                $season_name = $row2['season_name'];
                if ($index == $tournament) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$index'>$value $season_name</option> ";
              }
              echo '</select>';
              ?>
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
        </form>
      </section>

    <?php } else { ?>

      <section class="p-3 p-lg-5 p-md-4 text-white">
        <div class="row mb-3">
          <div class="col-6">
            <h2> <strong><?php echo $title_sec ?></strong> (<?php echo $total ?>)</h2>
          </div>
          <div class="col-6 text-right">
            <a href="?mod=1&add=1" class="rounded-2 btn btn-primary mybtn">Agregar</a>
          </div>
        </div>
        <?php
        if ($total) {
        ?>
          <table class="table table-dark table-hover">
            <thead>
              <tr class="text-secondary">
                <th scope="col">Nombre</th>
                <th scope="col">Torneo</th>
                <th scope="col">Inscriptos</th>
                <th scope="col">Encuentros</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($results as $row) {
                $id = $row['id'];
                $name = $row['name'];
                $tournament = $row['tournament'];
                $tournament_id = $row['tournament_id'];
                $season_name = $row['season_name'];

                $sql = "SELECT COUNT(*) as inscriptos FROM registrations WHERE `group` = $id";
                $statement = $pdo->prepare($sql);
                $statement->execute();
                $row2 = $statement->fetch();
                $inscriptos = $row2['inscriptos'];

                $sql = "SELECT COUNT(*) as matches FROM matches WHERE `group` = $id";
                $statement = $pdo->prepare($sql);
                $statement->execute();
                $row2 = $statement->fetch();
                $matches = $row2['matches'];

              ?>
                <tr>
                  <td valign="middle" class="text-primary">
                    <strong><?php echo $name; ?></strong>
                  </td>
                  <td valign="middle">
                    <a href="tournaments?mod=1&edit=1&i=<?php echo $tournament_id; ?>"><?php echo $tournament . ' ' . $season_name; ?></a>
                  </td>
                  <td valign="middle">
                    <a href="registrations?id_sec=<?php echo $id; ?>">Inscriptos (<?php echo $inscriptos; ?>)</a>
                  </td>
                  <td valign="middle">
                    <a href="matches?id_sec=<?php echo $id; ?>">Encuentros (<?php echo $matches; ?>)</a>
                  </td>
                  <td valign="middle" align="right">
                    <a href="?mod=1&edit=1&i=<?= $id ?>" class="circle bg-transparent"><i class="bi bi-file-earmark-text"></i></a>
                    <a href="#" class="circle bg-transparent delete" data-id="<?= $id ?>" data-file="<?= $imagen ?>"><i class="bi bi-trash-fill"></i></a>
                  </td>
                </tr>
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