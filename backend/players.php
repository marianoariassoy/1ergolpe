<?php

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./db/connection.php');

$file_main = "players";
$sec = 7;

if (isset($_POST['form'])) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . addslashes($valor) . "';";
    eval($cadena);
  }

  $data = "userfile1";
  if ($_FILES[$data]['name']) {
    $image = "1ergolpe_" . GenerateString(10) . ".jpg";
    $width = 600;
    require_once("./utilities/create_image.php");
  }

  if ($action == 'Agregar') {

    $today = time();

    $sql = 'INSERT INTO players 
		(`name`, `lastname`, `phone`, `email`, `date`) 
		VALUES 
		("' . $name . '", "' . $lastname . '", "' . $phone . '", "' . $email . '",  "' . $today . '" )';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
    echo $sql;
  } else {

    $sql = 'UPDATE players 
    SET `name` = "' . $name . '", `lastname` = "' . $lastname . '", `phone` = "' . $phone . '" , `email` = "' . $email . '"';
    if ($_FILES['userfile1']['name']) $sql .= ", `image` = '$image' ";

    $sql .= " WHERE `id` = $id;";
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  }
}

if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar Jugador";
  $fecha = getdate();
  $dia = $fecha['mday'];
  $mes = $fecha['mon'];
  $anio = $fecha['year'];
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Modificar Jugador";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM players WHERE id = $id_select ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $row = $statement->fetch();
  $fecha = getdate($row['birth']);
  $dia = $fecha['mday'];
  $mes = $fecha['mon'];
  $anio = $fecha['year'];
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM players WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  header("Location:$file_main");
} else {

  $order = "id";
  $order2 = "DESC";
  $page = 1;
  $numreg = 100;
  $title_sec = "Jugadores";

  if (isset($_POST['order'])) {
    $order = $_POST['order'];
    $order2 = $_POST['order2'];
    $page = $_POST['page'];
  }

  if (isset($_POST['search_term'])) {
    $search_term = trim($_POST['search_term']);
    $search_parts = explode(' ', $search_term);
    $name = $search_parts[0];
    $lastname = isset($search_parts[1]) ? $search_parts[1] : '';
    if (!empty($name) && !empty($lastname)) {
      $where = "WHERE name LIKE '%$name%' AND lastname LIKE '%$lastname%'";
    } elseif (!empty($name)) {
      $where = "WHERE name LIKE '%$name%' OR lastname LIKE '%$name%' ";
    } elseif (!empty($lastname)) {
      $where = "WHERE lastname LIKE '%$lastname%' ";
    } else {
      $where = null;
    }
  } else {
    $where = null;
  }

  $sql_pages = "SELECT id FROM players " . $where;
  require_once("./utilities/pages.php");

  $sql = "SELECT * FROM players " . $where . " ORDER BY $order $order2 LIMIT " . $limitinf . "," . $numreg . " ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $order_list = array('name' => 'Nombre', 'dni' => 'DNI', 'location' => 'Localidad', 'id' => 'Alta');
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
            <div class="col col-12 col-md-6 pe-md-3 mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" name="name" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['name'])) echo ($row['name']) ?>" />
            </div>
            <div class="col col-12 col-md-6 mb-3">
              <label class="form-label">Apellido</label>
              <input type="text" name="lastname" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['lastname'])) echo ($row['lastname']) ?>" />
            </div>
            <div class="col col-12 col-md-6 pe-md-3 mb-3">
              <label class="form-label">Teléfono</label>
              <input type="text" name="phone" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['phone'])) echo ($row['phone']) ?>" />
            </div>
            <!-- <div class="col col-12 col-md-6 mb-3">
              <label class="form-label">Localidad</label>
              <input type="text" name="location" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['location'])) echo ($row['location']) ?>" />
            </div> -->
            <!-- <div class="col col-12 col-md-6 pe-md-3 mb-3">
              <label class="form-label">DNI</label>
              <input type="text" name="dni" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['dni'])) echo ($row['dni']) ?>" />
            </div> -->
            <!-- <div class="col col-12 col-md-6 mb-3">
              <label class="form-label">Fecha de nacimiento</label>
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
                for ($i = 1960; $i <= 2030; $i++) {
                  if ($anio == $i) echo "<option selected>$i</option>";
                  else echo "<option>$i</option>";
                }
                echo " </select>";
                ?>
              </div>
            </div> -->
            <div class="col col-12 col-md-6 pe-md-3 mb-3">
              <label class="form-label">Email</label>
              <input type="text" name="email" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['email'])) echo ($row['email']) ?>" />
            </div>
            <div class="col col-12 col-md-6 pe-md-3 mb-3">
              <label class=" form-label">Foto</label>
              <input name="userfile1" class="form-control bg-transparent text-white mb-2" type="file">
              <?php if ($row['image']) echo '<a href="../images/' . $row['image'] . '" target="_blank" class="opacity"><img src="../images/' . $row['image'] . '" class="mt-3 img-circle-large mb-3" /></a>'; ?>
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
        require_once("./includes/order-players.php");
        if ($total) {
        ?>
          <table class="table table-dark table-hover">
            <thead>
              <tr class="text-secondary">
                <th scope="col">Id</th>
                <th scope="col">Imagen</th>
                <th scope="col">Nombre</th>

                <th scope="col">Alta</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($results as $row) {
                $id = $row['id'];
                $name = $row['name'];
                $lastname = $row['lastname'];
                $image = $row['image'];
                $date = get_date_year($row['date']);

              ?>
                <tr>
                  <td valign="middle">
                    <?php echo $id; ?>
                  </td>
                  <td valign="middle">
                    <?php if ($image) echo '<img src="../images/' . $image . '" class="img-circle-large" />'; ?>
                  </td>
                  <td valign="middle" class="text-primary">
                    <?php echo $name; ?> <?php echo $lastname; ?>
                  </td>

                  <td valign="middle">
                    <?php echo $date; ?>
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