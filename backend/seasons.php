<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./db/connection.php');

$file_main = "seasons";
$sec = 1;

if ($_POST) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . addslashes($valor) . "';";
    eval($cadena);
  }

  $date = mktime(0, 0, 60, $mes, $dia, $anio);
  $date_end = mktime(0, 0, 60, $mes_end, $dia_end, $anio_end);

  if ($action == 'Agregar') {

    $sql = 'INSERT INTO seasons 
		(`name`, `date`, `date_end`, `description`, `sport`) 
		VALUES 
		("' . $name . '", "' . $date . '", "' . $date_end . '", "' . $description . '", "' . $sport . '" )';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
    echo $sql;
  } else {

    $sql = 'UPDATE seasons SET `name` = "' . $name . '", `description` = "' . $description . '", `date` = "' . $date . '", `date_end` = "' . $date_end . '", `sport` = "' . $sport . '" WHERE `id` = ' . $id . '';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  }
}
if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar Temporada";
  $fecha = getdate();
  $dia = $fecha['mday'];
  $mes = $fecha['mon'];
  $anio = $fecha['year'];
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Modificar Temporada";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM seasons WHERE id = $id_select ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $row = $statement->fetch();
  $fecha = getdate($row['date']);
  $dia = $fecha['mday'];
  $mes = $fecha['mon'];
  $anio = $fecha['year'];
  $fecha_end = getdate($row['date_end']);
  $dia_end = $fecha_end['mday'];
  $mes_end = $fecha_end['mon'];
  $anio_end = $fecha_end['year'];
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM seasons WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  header("Location:$file_main");
} else {

  $title_sec = "Temporadas";
  $order = "seasons.id";
  $order2 = "DESC";
  $numreg = 50;
  $page = 1;

  if (isset($_POST['order'])) {
    $order = $_POST['order'];
    $order2 = $_POST['order2'];
    $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
  }

  if (isset($_POST['sport']) && (int)$_POST['sport'] > 0) {
    $sport = (int)$_POST['sport'];
    $where = " WHERE seasons.sport = $sport";
  } else {
    $where = "";
  }

  $sql_pages = "SELECT id FROM seasons " . $where;
  require_once("./utilities/pages.php");

  $sql = "SELECT *  FROM seasons $where ORDER BY $order $order2 LIMIT " . $limitinf . "," . $numreg . " ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = count($results);

  $order_list = array('seasons.id' => 'Alta', 'seasons.sport' => 'Deporte');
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
              <label class="form-label">Título</label>
              <input type="text" name="name" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['name'])) echo ($row['name']) ?>" />
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Deporte</label>
              <select id="sportSelect" class="form-select bg-transparent text-primary border-primary rounded-0" name="sport">
                <?php
                $options3 = array(
                  1 => 'Tenis',
                  2 => 'Pádel'
                );
                foreach ($options3 as $indice => $value) {
                  $aux = ($row['sport'] === $indice) ? "selected" : "";
                  echo "<option value='$indice' $aux>$value</option>";
                }
                ?>
              </select>
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Descripción</label>
              <textarea name="description" cols="30" rows="5" class="form-control bg-transparent text-white mb-2"><?php if (isset($row['description'])) echo ($row['description']) ?></textarea>
            </div>

            <div class="col col-12">
              <div class="col col-12 col-md-6 mb-3">
                <label class="form-label">Inicio</label>
                <div class="row flex flex-list">
                  <?php
                  echo '<select name="dia" class="form-select bg-transparent text-primary border-primary rounded-0 select-fecha ">';
                  for ($i = 1; $i <= 31; $i++) {
                    if (strlen($i) == 1) $i = "0" . $i;
                    if ($dia == $i) echo "<option selected>$i</option>";
                    else echo "<option>$i</option>";
                  }
                  echo "</select>";
                  echo '<select name="mes" class="form-select bg-transparent text-primary border-primary rounded-0 select-fecha ">';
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
            </div>
            <div class="col col-12">
              <div class="col col-12 col-md-6 mb-3">
                <label class="form-label">Finalización</label>
                <div class="row flex flex-list">
                  <?php
                  echo '<select name="dia_end" class="form-select bg-transparent text-primary border-primary rounded-0 select-fecha ">';
                  for ($i = 1; $i <= 31; $i++) {
                    if (strlen($i) == 1) $i = "0" . $i;
                    if ($dia_end == $i) echo "<option selected>$i</option>";
                    else echo "<option>$i</option>";
                  }
                  echo "</select>";
                  echo '<select name="mes_end" class="form-select bg-transparent text-primary border-primary rounded-0 select-fecha ">';
                  for ($i = 1; $i <= 12; $i++) {
                    if ($mes_end == $i) echo "<option value=$i selected>$meses[$i]</option>";
                    else echo "<option value=$i>$meses[$i]</option>";
                  }
                  echo "</select>";
                  echo '<select name="anio_end" class="form-select bg-transparent text-primary border-primary rounded-0 select-fecha ">';
                  for ($i = 2024; $i <= 2030; $i++) {
                    if ($anio_end == $i) echo "<option selected>$i</option>";
                    else echo "<option>$i</option>";
                  }
                  echo "</select>";
                  ?>
                </div>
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
                <th scope="col">Nombre</th>
                <th scope="col">Deporte</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($results as $row) {
                $id = $row['id'];
                $name = $row['name'];
                $sport = (int)$row['sport'];
                $sport_name = ($sport === 1) ? "Tenis" : "Pádel";

              ?>
                <tr>
                  <td valign="middle" class="text-primary">
                    <?php echo $name; ?>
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