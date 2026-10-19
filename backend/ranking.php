<?php

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./utilities/arrays.php');
require_once('./db/connection.php');

$file_main = "ranking";
$sec = 14;

if (isset($_POST['form'])) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . addslashes($valor) . "';";
    eval($cadena);
  }

  if ($action == 'Agregar') {

    $date = time();
    $sql = 'INSERT INTO ranking 
		(`player`, `points`, `category`, `year`, `pos`) 
        VALUES 
		("' . $player . '", "' . $points . '", "' . $category . '", "' . $year . '", "' . $pos . '")';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  } else {
    $sql = 'UPDATE ranking 
    SET `player` = "' . $player . '"
    , `points` = "' . $points . '"
    , `category` = "' . $category . '"
    , `pos` = "' . $pos . '"
    , `year` = "' . $year . '"';
    $sql .= " WHERE `id` = $id;";
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  }
}
if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar Ranking";
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Modificar Ranking";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM ranking WHERE id = $id_select ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $row = $statement->fetch();
  $season = $row['season'];
  $player = $row['player'];
  $points = $row['points'];
  $category = $row['category'];
  $year = $row['year'];
  $pos = $row['pos'];
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM ranking WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  header("Location:$file_main");
} else {

  $order = "pos";
  $order2 = "ASC";
  $numreg = 50;
  $page = 1;
  $title_sec = "Ranking";
  $year = 2026;

  if (isset($_POST['order'])) {
    $order = $_POST['order'];
    $order2 = $_POST['order2'];
    $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
  }


  if (isset($_POST['year'])) {
    $year = (int)$_POST['year'];
    $page = 1;
  }

  // $where = " WHERE ranking.year = 2026 ";

  if (isset($_POST['category']) && (int)$_POST['category'] > 0) {
    $category = (int)$_POST['category'];
    $where = " WHERE ranking.category = $category AND ranking.year = $year ";
  } else {
    $category = 0;
    $where = " WHERE ranking.year = $year ";
  }

  $sql_pages = "SELECT id FROM ranking " . $where;
  require_once("./utilities/pages.php");

  $sql = "SELECT ranking.*, players.name as player_name, players.lastname as player_lastname, players.image as player_image, categories.name as category_name
  FROM ranking INNER JOIN players ON ranking.player = players.id INNER JOIN categories ON ranking.category = categories.id $where ORDER BY $order $order2 LIMIT " . $limitinf . "," . $numreg . " ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = count($results);
  $order_list = array('name' => 'Nombre',  'points' => 'Puntos', 'category' => 'Categoría', 'year' => 'Año', 'pos' => 'Posición');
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
              <label class="form-label">Posición</label>
              <input type="text" name="pos" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['pos'])) echo ($row['pos']) ?>" />
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Jugador</label>
              <?php
              echo '<select name="player" class="form-select bg-transparent text-primary border-primary rounded-0">';
              $sql = "SELECT * FROM players ORDER BY name ASC, lastname ASC";
              $statement = $pdo->prepare($sql);
              $statement->execute();
              $results = $statement->fetchAll();
              foreach ($results as $row2) {
                $id = $row2['id'];
                $name = $row2['name'] . " " . $row2['lastname'];

                if ($id == $player) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$id'>$name</option> ";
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
              <label class="form-label">Puntos</label>
              <input type="text" name="points" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['points'])) echo ($row['points']) ?>" />

            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Año</label>
              <select name="year" class="form-select bg-transparent text-primary border-primary rounded-0">
                <?php

                $current_year = date('Y');
                for ($i = $current_year; $i >= 2024; $i--) {
                  if ($i == $year) $aux = "selected";
                  else $aux = false;
                  echo "<option $aux value='$i'>$i</option>";
                }
                ?>
              </select>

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

        </div>
        <?php
        require_once("./includes/order-ranking.php");
        if ($total) {
        ?>
          <table class="table table-dark table-hover">
            <thead>
              <tr class="text-secondary">
                <th scope="col">Posición</th>
                <th scope="col">Nombre</th>
                <th scope="col">Puntos</th>
                <th scope="col">Categoría</th>
                <th scope="col">Año</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($results as $row) {
                $id = $row['id'];
                $pos = $row['pos'];
                $points = $row['points'];
                $category = $row['category_name'];
                $name = $row['player_name'];
                $lastname = $row['player_lastname'];
                $year = $row['year'];

              ?>
                <tr>

                  <td valign="middle">
                    <?php echo $pos; ?>
                  </td>
                  <td valign="middle">
                    <?php echo $name; ?>
                    <?php echo $lastname; ?>
                  </td>
                  <td valign="middle">
                    <?php echo $points; ?>
                  </td>
                  <td valign="middle">
                    <?php echo $category; ?>
                  </td>
                  <td valign="middle">
                    <?php echo $year; ?>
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