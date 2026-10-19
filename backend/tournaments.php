<?php

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./utilities/arrays.php');
require_once('./db/connection.php');

$file_main = "tournaments";
$sec = 3;

if (isset($_POST['form'])) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . addslashes($valor) . "';";
    eval($cadena);
  }

  if ($action == 'Agregar') {

    $date = time();
    $sql = 'INSERT INTO tournaments 
		(`season`, `category`, `name`, `description`, `type`) 
		VALUES 
		("' . $season . '", "' . $category . '", "' . $name . '" , "' . $description . '", "' . $type . '")';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  } else {
    $sql = 'UPDATE tournaments 
    SET `season` = "' . $season . '", `category` = "' . $category . '", `name` = "' . $name .  '", `type` = "' . $type .  '", `description` = "' . $description .  '", `champion` = "' . $champion .  '"';
    $sql .= " WHERE `id` = $id;";
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  }
}
if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar Torneo";
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Modificar Torneo";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM tournaments WHERE id = $id_select ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $row = $statement->fetch();
  $season = $row['season'];
  $category = $row['category'];
  $champion = $row['champion'];
  $type = $row['type'];
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM tournaments WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  header("Location:$file_main");
} else {

  $title_sec = "Torneos";
  $sql = "SELECT tournaments.id, tournaments.name, tournaments.champion, tournaments.type,
  seasons.name as season_name, categories.name as category_name
   FROM tournaments INNER JOIN seasons INNER JOIN categories 
   ON tournaments.season = seasons.id AND tournaments.category = categories.id
   ORDER BY tournaments.id DESC ";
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
            <div class="col col-12 mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" name="name" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['name'])) echo ($row['name']) ?>" />
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Temporada</label>
              <?php
              echo '<select name="season" class="form-select bg-transparent text-primary border-primary rounded-0">';
              $sql = "SELECT * FROM seasons ORDER BY date DESC";
              $statement = $pdo->prepare($sql);
              $statement->execute();
              $results = $statement->fetchAll();
              foreach ($results as $row2) {
                $index = $row2['id'];
                $value = $row2['name'];
                if ($index == $season) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$index'>$value</option> ";
              }
              echo '</select>';
              ?>
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Categoría</label>
              <?php
              echo '<select name="category" class="form-select bg-transparent text-primary border-primary rounded-0">';
              $sql = "SELECT * FROM categories ORDER BY top DESC";
              $statement = $pdo->prepare($sql);
              $statement->execute();
              $results = $statement->fetchAll();
              foreach ($results as $row2) {
                $index = $row2['id'];
                $value = $row2['name'] . " " . $row2['lastname'];
                if ($index == $category) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$index'>$value</option> ";
              }
              echo '</select>';
              ?>
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Tipo</label>
              <?php
              echo '<select name="type" class="form-select bg-transparent text-primary border-primary rounded-0">';
              foreach ($tournament_types as $index => $value) {
                if ($type == $index) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$index'>$value </option> ";
              }
              echo '</select>';
              ?>
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Descripción</label>
              <textarea name="description" cols="30" rows="5" class="form-control bg-transparent text-white mb-2"><?php if (isset($row['description'])) echo ($row['description']) ?></textarea>
            </div>

            <?php if (isset($id_select)) { ?>

              <div class="col col-12 mb-3">
                <label class="form-label">Campeón</label>
                <?php
                echo '<select name="champion" class="form-select bg-transparent text-primary border-primary rounded-0">';
                echo "<option value='0'>Ninguno</option>";
                if ($type == 1) {

                  $sql = "SELECT * FROM players ORDER BY name ASC";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $results = $statement->fetchAll();
                  foreach ($results as $row2) {
                    $id = $row2['id'];
                    $name = $row2['name'];
                    $lastname = $row2['lastname'];
                    if ($id == $champion) $aux = "selected";
                    else $aux = false;
                    echo "<option $aux value='$id'>$name $lastname</option> ";
                  }
                } else if ($type == 2) {

                  $sql = "SELECT * FROM doubles ORDER BY id DESC";
                  $statement = $pdo->prepare($sql);
                  $statement->execute();
                  $results = $statement->fetchAll();
                  foreach ($results as $row2) {
                    $id = $row2['id'];
                    $player1 = $row2['player1'];
                    $player2 = $row2['player2'];
                    $sql = "SELECT players.name, players.id, players.lastname FROM players WHERE players.id = $player1";
                    $statement = $pdo->prepare($sql);
                    $statement->execute();
                    $results = $statement->fetch();
                    $name = $results['name'] . '  ' . $results['lastname'];

                    $sql = "SELECT players.name, players.id, players.lastname FROM players WHERE players.id = $player2";
                    $statement = $pdo->prepare($sql);
                    $statement->execute();
                    $results2 = $statement->fetch();
                    $name2 = $results2['name'] . '  ' . $results2['lastname'];
                    $id_player1 = $results['id'];
                    $id_player2 = $results2['id'];

                    if ($id == $champion) $aux = "selected";
                    else $aux = false;
                    echo "<option $aux value='$id'>$name y $name2 </option> ";
                  }
                }
                echo '</select>';
                ?>
              </div>

            <?php } ?>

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
                <th scope="col">Categoría</th>
                <th scope="col">Temporada</th>
                <th scope="col">Campeón</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($results as $row) {
                $id = $row['id'];
                $name = $row['name'];
                $season = $row['season_name'];
                $category = $row['category_name'];
                $champion = $row['champion'];
                $type = $row['type'];

              ?>
                <tr>
                  <td valign="middle" class="text-primary">
                    <strong><?php echo $name; ?></strong>
                  </td>
                  <td valign="middle">
                    <?php echo $category; ?>
                  </td>
                  <td valign="middle">
                    <?php echo $season; ?>
                  </td>
                  <td valign="middle">
                    <?php
                    if ($champion) {

                      if ($type == 1) {
                        $sql = "SELECT players.name, players.id, players.lastname FROM players WHERE players.id = $champion";
                        $statement = $pdo->prepare($sql);
                        $statement->execute();
                        $row2 = $statement->fetch();
                        $champion_name = $row2['name'] . " " . $row2['lastname'];
                        echo '<a href="?mod=1&edit=1&i=' . $champion . '" class="text-primary">' . $champion_name . '</a>';
                      } else if ($type == 2) {
                        $sql = "SELECT * FROM doubles WHERE id = $champion";
                        $statement = $pdo->prepare($sql);
                        $statement->execute();
                        $row2 = $statement->fetch();
                        $player1 = $row2['player1'];
                        $player2 = $row2['player2'];
                        $sql = "SELECT players.name, players.id, players.lastname FROM players WHERE players.id = $player1";
                        $statement = $pdo->prepare($sql);
                        $statement->execute();
                        $results = $statement->fetch();
                        $name = $results['name'] . '  ' . $results['lastname'];

                        $sql = "SELECT players.name, players.id, players.lastname FROM players WHERE players.id = $player2";
                        $statement = $pdo->prepare($sql);
                        $statement->execute();
                        $results2 = $statement->fetch();
                        $name2 = $results2['name'] . '  ' . $results2['lastname'];
                        $id_player1 = $results['id'];
                        $id_player2 = $results2['id'];

                        echo '<a href="players?mod=1&edit=1&i=' . $id_player1 . '" class="text-primary">' . $name . '</a>';
                        echo ' y ';
                        echo '<a href="players?mod=1&edit=1&i=' . $id_player2 . '" class="text-primary">' . $name2 . '</a>';
                      }
                    } else echo "Ninguno";
                    ?>
                  </td>
                  <td valign="middle" align="right">
                    <a href="?mod=1&edit=1&i=<?= $id ?>" class="circle bg-transparent"><i class="bi bi-file-earmark-text"></i></a>
                    <a href="#" class="circle bg-transparent delete" data-id="<?= $id ?>" data-file="<?= $imagen ?>"><i class="bi bi-trash-fill"></i></a>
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