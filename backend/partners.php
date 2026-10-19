<?php

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./db/connection.php');

$file_main = "partners";
$sec = 12;

if ($_POST) {

  foreach ($_POST as $campo => $valor) {
    $cadena = "\$" . $campo . "='" . addslashes($valor) . "';";
    eval($cadena);
  }

  $data = "userfile1";
  if ($_FILES[$data]['name']) {
    $image = "1ergolpe_" . GenerateString(10) . ".jpg";
    $width = 300;
    require_once("./utilities/create_image.php");
  } else $image = "";

  if ($action == 'Agregar') {

    $date = time();
    $sql = 'INSERT INTO partners 
		(`title`, `text`, `image`, `url`, `top`, `comments`) 
		VALUES 
		("' . $title . '", "' . $text . '", "' . $image . '" , "' . $url . '" , "' . $top . '", "' . $comments . '" )';
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  } else {
    $sql = 'UPDATE partners SET `title` = "' . $title . '"
    , `text` = "' . $text . '", `url` = "' . $url .  '", `comments` = "' . $comments .  '"
    , `top` = "' . $top .  '"';

    if ($_FILES['userfile1']['name']) $sql .= ", `image` = '$image' ";

    $sql .= " WHERE `id` = $id;";
    $statement = $pdo->prepare($sql);
    $statement->execute();
    header("Location:$file_main");
  }
}
if (isset($_GET['add'])) {

  $action = 'Agregar';
  $title_sec = "Agregar Partner";
} else if (isset($_GET['edit'])) {

  $action = 'Modificar';
  $title_sec = "Modificar Partner";
  $id_select = $_GET['i'];
  $sql = "SELECT * FROM partners WHERE id = $id_select ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  foreach ($results as $row);
} else if (isset($_POST['delete'])) {

  $id_select = $_POST['id'];
  $sql = "DELETE FROM partners WHERE id = $id_select";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  header("Location:$file_main");
} else {

  $title_sec = "Partners";
  $sql = "SELECT *  FROM partners ORDER BY top DESC";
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
        <div class="row mb-5">
          <h2> <strong><?php echo $title_sec ?></strong> </h2>
        </div>
        <form method="POST" name="form" enctype="multipart/form-data">
          <div class="row mb-5">
            <div class="col col-12 mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" name="title" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['title'])) echo ($row['title']) ?>" />
            </div>

            <div class="col col-12 mb-3">
              <label class="form-label">URL</label>
              <input type="text" name="url" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['url'])) echo ($row['url']) ?>" />
            </div>
            <div class="col col-12 mb-3"">
              <label class=" form-label">Imagen</label>
              <input name="userfile1" class="form-control bg-transparent text-white mb-2" type="file">
              <div class="row text-secondary">Recomendado: 300 x 300 px de ancho y alto. </div>
              <?php if ($row['image']) echo '<a href="../images/' . $row['image'] . '" target="_blank" class="opacity"><img src="../images/' . $row['image'] . '" class="mt-3 img-circle-large mb-3" /></a>'; ?>
            </div>
            <div class="col col-12 mb-3">
              <label class="form-label">Prioridad</label>
              <input type="text" name="top" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['top'])) echo ($row['top']) ?>" />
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
        <div class="row mb-4">
          <div class="col-6 mb-2">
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
                <th scope="col">Imagen</th>
                <th scope="col">Nombre</th>
                <th scope="col">Top</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($results as $row) {
                $id = $row['id'];
                $image = $row['image'];
                $title = $row['title'];
                $comments = $row['comments'];
                $top = $row['top'];
              ?>
                <tr>
                  <td valign="middle">
                    <?php if ($image) echo '<img src="../images/' . $image . '" class="img-circle-large" />'; ?>
                  </td>
                  <td valign="middle" class="text-primary">
                    <?php echo $title; ?>
                  </td>
                  <td valign="middle" class="text-primary">
                    <?php echo $top; ?>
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