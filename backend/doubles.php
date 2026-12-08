<?php

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./db/connection.php');

$file_main = "doubles";
$sec = 11;

if ($_POST) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . addslashes($valor) . "';";
    eval($cadena);
  }

  if ($action == 'Agregar') {

    $sql = 'INSERT INTO doubles (`player1`,`player2`,`sport`) VALUES ("' . $player1 . '", "' . $player2 . '", "' . $sport . '")';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  } else {
    $sql = 'UPDATE doubles SET `player1` = "' . $player1 . '", `player2` = "' . $player2 . '", `sport` = "' . $sport . '" WHERE `id` = ' . $id . '';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  }
}
if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar Pareja";
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Modificar Pareja";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM doubles WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $row = $statement->fetch();
  $player1 = $row['player1'];
  $player2 = $row['player2'];
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM doubles WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  header("Location:$file_main");
} else {

  $order = "id";
  $order2 = "DESC";
  $numreg = 50;
  $page = 1;
  $title_sec = "Parejas de dobles";

  if (isset($_POST['order'])) {
    $order = $_POST['order'];
    $order2 = $_POST['order2'];
    $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
  }

  if (isset($_POST['sport']) && (int)$_POST['sport'] > 0) {
    $sport = (int)$_POST['sport'];
    $where = " WHERE doubles.sport = $sport";
  } else {
    $category = 0;
    $where = "";
  }

  $sql_pages = "SELECT id FROM doubles " . $where;
  require_once("./utilities/pages.php");

  $sql = "SELECT *  FROM doubles $where ORDER BY $order $order2 LIMIT " . $limitinf . "," . $numreg . " ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = count($results);
  $order_list = array('id' => 'Alta', 'sport' => 'Deporte');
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
              <label class="form-label">Jugador 1</label>
              <?php
              echo '<select name="player1" class="form-select bg-transparent text-primary border-primary rounded-0">';
              $sql = "SELECT * FROM players ORDER BY name ASC, lastname ASC";
              $statement = $pdo->prepare($sql);
              $statement->execute();
              $results = $statement->fetchAll();
              foreach ($results as $row2) {
                $id = $row2['id'];
                $name = $row2['name'] . " " . $row2['lastname'];

                if ($id == $player1) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$id'>$name</option> ";
              }
              echo '</select>';
              ?>
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Jugador 2</label>
              <?php
              echo '<select name="player2" class="form-select bg-transparent text-primary border-primary rounded-0">';
              $sql = "SELECT * FROM players ORDER BY name ASC, lastname ASC";
              $statement = $pdo->prepare($sql);
              $statement->execute();
              $results = $statement->fetchAll();
              foreach ($results as $row2) {
                $id = $row2['id'];
                $name = $row2['name'] . " " . $row2['lastname'];
                if ($id == $player2) $aux = "selected";
                else $aux = false;
                echo "<option $aux value='$id'>$name</option> ";
              }
              echo '</select>';
              ?>
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Deporte</label>
              <select class="form-select bg-transparent text-primary border-primary rounded-0" name="sport">
                <?php

                $options3 = array(
                  1 => 'Tenis',
                  2 => 'Pádel'
                );
                foreach ($options3 as $indice => $value) {
                  $aux = ($row['sport'] == $indice) ? "selected" : "";
                  echo "<option value='$indice' $aux>$value</option>";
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
        require_once("./includes/order-sports.php");
        if ($total) {
        ?>
          <table class="table table-dark table-hover">
            <thead>
              <tr class="text-secondary">
                <th scope="col">Jugador 1</th>
                <th scope="col">Jugador 2</th>
                <th scope="col">Deporte</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($results as $row) {
                $id = $row['id'];
                $player1 = $row['player1'];
                $player2 = $row['player2'];
                $sport =  $row['sport'];
                if ($sport === 1)  $sport_name = "Tenis";
                else  $sport_name = "Pádel";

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

              ?>
                <tr>
                  <td valign="middle" class="text-primary">
                    <a href="players?mod=1&edit=1&i=<?= $id_player1 ?>"><?php echo $name; ?></a>
                  </td>
                  <td valign="middle" class="text-primary">
                    <a href="players?mod=1&edit=1&i=<?= $id_player2 ?>"><?php echo $name2; ?></a>
                  </td>
                  <td valign="middle" class="text-primary">
                    <?php echo $sport_name; ?>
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