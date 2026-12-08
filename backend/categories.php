<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./db/connection.php');

$file_main = "categories";
$sec = 2;

if (isset($_POST['form'])) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . addslashes($valor) . "';";
    eval($cadena);
  }

  if ($action == 'Agregar') {

    $sql = 'INSERT INTO categories 
		(`name`,`description`,`top`,`sport`) 
		VALUES 
		("' . $name . '", "' . $description . '", "' . $top . '", "' . $sport . '" )';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  } else {
    $sql = 'UPDATE categories SET `name` = "' . $name . '", `description` = "' . $description . '", `top` = "' . $top . '", `sport` = "' . $sport . '" WHERE `id` = ' . $id . '';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  }
}
if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar Categoría";
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Modificar Categoría";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM categories WHERE id = $id_select ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $row = $statement->fetch();
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM categories WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  header("Location:$file_main");
} else {

  $order = "id";
  $order2 = "DESC";
  $numreg = 50;
  $page = 1;
  $title_sec = "Categorías";

  if (isset($_POST['order'])) {
    $order = $_POST['order'];
    $order2 = $_POST['order2'];
    $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
  }

  if (isset($_POST['sport']) && (int)$_POST['sport'] > 0) {
    $sport = (int)$_POST['sport'];
    $where = " WHERE categories.sport = $sport";
  } else {
    $category = 0;
    $where = "";
  }

  $sql_pages = "SELECT id FROM categories " . $where;
  require_once("./utilities/pages.php");

  $sql = "SELECT *  FROM categories $where ORDER BY $order $order2 LIMIT " . $limitinf . "," . $numreg . " ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = count($results);
  $order_list = array('id' => 'Alta', 'sport' => 'Deporte', 'name' => 'Nombre');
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
            <div class="col col-12 mb-3">
              <label class="form-label">Descripción</label>
              <textarea name="description" cols="30" rows="5" class="form-control bg-transparent text-white mb-2"><?php if (isset($row['description'])) echo ($row['description']) ?></textarea>
            </div>
            <!-- <div class="col col-12 mb-3">
              <label class="form-label">Top</label>
              <input type="text" name="top" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['top'])) echo ($row['top']) ?>" />
              <div class="row text-secondary">Número de prioridad en los resultados. </div>
            </div> -->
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
                $sport = $row['sport'];
                if ($sport === 1)  $sport_name = "Tenis";
                else  $sport_name = "Pádel";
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