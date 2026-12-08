<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require("includes/login.php");
require("includes/functions.php");
require("db/db.php");

$file_main = "mdf";
$table = "$db.items";
$table2 = "$db.images";
$table3 = "$db.categorias";
$sec = 13;

/**
 * Normaliza $_FILES[$campo] para soportar tanto un archivo único
 * como múltiples archivos (name[], tmp_name[], etc.).
 */
function normalizarArchivosUpload(string $campo): array
{
  if (empty($_FILES[$campo]) || !isset($_FILES[$campo]['name'])) {
    return [];
  }

  $lista = [];
  $names = $_FILES[$campo]['name'];

  if (is_array($names)) {
    $total = count($names);
    for ($i = 0; $i < $total; $i++) {
      $error = $_FILES[$campo]['error'][$i] ?? UPLOAD_ERR_NO_FILE;
      if (!empty($names[$i]) && $error === UPLOAD_ERR_OK) {
        $lista[] = [
          'name'     => $names[$i],
          'type'     => $_FILES[$campo]['type'][$i] ?? '',
          'tmp_name' => $_FILES[$campo]['tmp_name'][$i] ?? '',
          'error'    => $error,
          'size'     => $_FILES[$campo]['size'][$i] ?? 0,
        ];
      }
    }
  } else {
    $error = $_FILES[$campo]['error'] ?? UPLOAD_ERR_NO_FILE;
    if (!empty($names) && $error === UPLOAD_ERR_OK) {
      $lista[] = [
        'name'     => $names,
        'type'     => $_FILES[$campo]['type'] ?? '',
        'tmp_name' => $_FILES[$campo]['tmp_name'] ?? '',
        'error'    => $error,
        'size'     => $_FILES[$campo]['size'] ?? 0,
      ];
    }
  }

  if (count($lista) > 1) {
    usort($lista, function (array $a, array $b): int {
      return strnatcasecmp($a['name'], $b['name']);
    });
  }

  return $lista;
}

/**
 * Extrae el último grupo numérico del nombre del archivo (sin extensión),
 * evitando números como el año (ej. 2019) si el número de página va al final:
 * "MDFellibro2019-ALTA_compressed-images-1.jpg" -> 1
 */
function obtenerNumeroDesdeNombre(string $nombreArchivo, int $fallback): int
{
  $nombreSinExt = pathinfo($nombreArchivo, PATHINFO_FILENAME);
  if (preg_match_all('/(\d+)/', $nombreSinExt, $coincidencias) && !empty($coincidencias[1])) {
    return (int)end($coincidencias[1]);
  }
  return $fallback;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['delete_all_tipo13'])) {
  $sqlSelect = "SELECT `imagen` FROM $table WHERE `tipo` = $sec";
  $resImgs = $mysql->query($sqlSelect);

  if ($resImgs) {
    while ($imgRow = $resImgs->fetch_assoc()) {
      $archivo = basename((string)($imgRow['imagen'] ?? ''));
      if ($archivo !== '' && file_exists("../images/" . $archivo)) {
        @unlink("../images/" . $archivo);
      }
    }
  }

  $sqlDelete = "DELETE FROM $table WHERE `tipo` = $sec";
  if (!$mysql->query($sqlDelete)) {
    echo $mysql->error;
  } else {
    header("Location: $file_main?edit=0");
    exit;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['form'])) {
  $action = $_POST['action'] ?? 'Agregar';
  $top = (isset($_POST['top']) && $_POST['top'] !== '') ? (int)$_POST['top'] : 1;
  $video = isset($_POST['video']) ? $mysql->real_escape_string((string)$_POST['video']) : '';
  $titulo = isset($_POST['titulo']) ? $mysql->real_escape_string((string)$_POST['titulo']) : '';
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

  $archivos = normalizarArchivosUpload('userfile1');
  $filesBackup = $_FILES;
  $data = "userfile1";

  if ($action === 'Agregar') {
    $errores_sql = '';

    if (count($archivos) > 0) {
      $respaldo_actual = $top;

      foreach ($archivos as $archivo_item) {
        $_FILES[$data] = $archivo_item;
        $imagen = "mp_" . GeneraPassword(12) . ".jpg";
        $ancho = 1920;

        require("includes/create_photo.php");

        if ((isset($img) && is_resource($img)) || (isset($img) && $img instanceof \GdImage)) {
          @imagedestroy($img);
        }
        if ((isset($thumb) && is_resource($thumb)) || (isset($thumb) && $thumb instanceof \GdImage)) {
          @imagedestroy($thumb);
        }

        $pagina_archivo = obtenerNumeroDesdeNombre($archivo_item['name'], $respaldo_actual);
        $imagen_segura = $mysql->real_escape_string($imagen);

        $sql = 'INSERT INTO ' . $table . '
          (`imagen`, `tipo`, `top`, `video`)
          VALUES
          ("' . $imagen_segura . '", "' . $sec . '", "' . $pagina_archivo . '", "' . $video . '")';

        if (!$mysql->query($sql)) {
          $errores_sql .= $mysql->error . "<br>";
        }

        $respaldo_actual++;
      }
    } else {
      $imagen = "";
      $sql = 'INSERT INTO ' . $table . '
        (`imagen`, `tipo`, `top`, `video`)
        VALUES
        ("' . $imagen . '", "' . $sec . '", "' . $top . '", "' . $video . '")';

      if (!$mysql->query($sql)) {
        $errores_sql .= $mysql->error . "<br>";
      }
    }

    $_FILES = $filesBackup;

    if ($errores_sql !== '') {
      echo $errores_sql;
    } else {
      header("Location: $file_main?edit=0");
      exit;
    }
  } else {
    $tiene_nueva_imagen = false;
    $imagen = "";

    if (count($archivos) > 0) {
      $_FILES[$data] = $archivos[0];
      $imagen = "mp_" . GeneraPassword(12) . ".jpg";
      $ancho = 1920;

      require("includes/create_photo.php");

      if ((isset($img) && is_resource($img)) || (isset($img) && $img instanceof \GdImage)) {
        @imagedestroy($img);
      }
      if ((isset($thumb) && is_resource($thumb)) || (isset($thumb) && $thumb instanceof \GdImage)) {
        @imagedestroy($thumb);
      }

      $tiene_nueva_imagen = true;
    }

    $_FILES = $filesBackup;

    $sql = 'UPDATE ' . $table . ' SET
      `titulo` = "' . $titulo . '",
      `video` = "' . $video . '",
      `top` = "' . $top . '"';

    if ($tiene_nueva_imagen) {
      $sql .= ', `imagen` = "' . $mysql->real_escape_string($imagen) . '"';
    }

    $sql .= ' WHERE `id` = ' . $id . ';';

    if (!$mysql->query($sql)) {
      echo $mysql->error;
    } else {
      header("Location: $file_main?edit=0");
      exit;
    }
  }
}

if (!empty($_GET['add'])) {
  $action = 'Agregar';
  $title_sec = "Agregar Imagen";
  $row = ['top' => 1, 'imagen' => '', 'video' => ''];
} else if (!empty($_GET['edit'])) {
  $action = 'Modificar';
  $title_sec = "Modificar Imagen";
  $id_select = (int)$_GET['i'];
  $sql = "SELECT * FROM $table WHERE id = $id_select";
  $resultados = $mysql->query($sql);
  $row = ($resultados && $resultados->num_rows > 0)
    ? $resultados->fetch_assoc()
    : ['top' => 1, 'imagen' => '', 'video' => ''];
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['delete'])) {
  $id_select = (int)$_POST['id'];
  $archivo = basename((string)($_POST['file'] ?? ''));
  $sql = "DELETE FROM $table WHERE id = $id_select";
  $mysql->query($sql);
  if ($archivo !== '' && file_exists("../images/" . $archivo)) {
    unlink("../images/" . $archivo);
  }
  header("Location: $file_main?edit=0");
  exit;
} else {
  $title_sec = "Imágenes del libro";
  $sql = "SELECT * FROM $table WHERE tipo = $sec ORDER BY top ASC, id ASC";
  $resultados = $mysql->query($sql);
  $total = $resultados ? $resultados->num_rows : 0;
}

require("includes/head.php");

?>

<body class="bg-dark">
  <main>
    <?php
    require("includes/header.php");
    if (!empty($_GET['mod'])) {
      $es_agregar = ($action === 'Agregar');
      $action_url = htmlspecialchars($_SERVER['REQUEST_URI'] ?? '', ENT_QUOTES, 'UTF-8');
    ?>
      <section class="p-3 p-lg-5 p-md-4 text-white">
        <div class="row mb-4">
          <h2 class="mb-5"><?= $title_sec ?></h2>
          <hr>
        </div>
        <form action="<?= $action_url ?>" method="POST" name="form" enctype="multipart/form-data">
          <div class="row">
            <div class="col col-12 col-md-6 mb-3 pe-md-3">
              <label class="form-label"><?= $es_agregar ? 'Página de respaldo (si el nombre no tiene número)' : 'Página' ?></label>
              <input type="number" name="top" class="form-control bg-transparent text-white mb-2" value="<?php echo (int)($row['top'] ?? 1) ?>" />
              <?php if ($es_agregar) { ?>
                <div class="text-secondary small">La página se toma del último número en el nombre del archivo (ej. ...-images-1.jpg → 1, ...-images-25.jpg → 25). Este valor solo se usa de respaldo.</div>
              <?php } ?>
            </div>

            <div class="col col-12 col-md-6 mb-3">
              <label class="form-label"><?= $es_agregar ? 'Imágenes (podés seleccionar varias)' : 'Imagen' ?></label>
              <input
                name="<?= $es_agregar ? 'userfile1[]' : 'userfile1' ?>"
                class="form-control bg-transparent text-white mb-2"
                type="file"
                accept=".jpg,.jpeg,image/jpeg"
                <?= $es_agregar ? 'multiple' : '' ?>>
              <div class="row text-secondary">Recomendado: 1920 px de ancho. Formato JPG. Se ordenan por nombre de archivo.</div>
              <?php if (!$es_agregar && !empty($row['imagen'])) { ?>
                <a href="../images/<?= htmlspecialchars($row['imagen'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="opacity">
                  <img src="../images/<?= htmlspecialchars($row['imagen'], ENT_QUOTES, 'UTF-8') ?>" class="mt-3 img-circle-large" />
                </a>
              <?php } ?>
            </div>

            <div class="col col-12 col-lg-6 mb-3 pe-md-3">
              <label class="form-label">Video</label>
              <textarea name="video" cols="30" rows="4" class="form-control bg-transparent text-white mb-2"><?= htmlspecialchars($row['video'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
          </div>

          <div class="row">
            <hr class="mt-5 mb-5">
            <div class="col col-12 col-lg-3 mb-3">
              <button type="submit" class="rounded-2 btn btn-primary w-100"><?= $action ?></button>
            </div>
            <div class="col col-12 col-lg-3 ms-lg-3">
              <button type="button" class="rounded-2 btn btn-secondary w-100" onClick="javascript:history.back();">Cancelar</button>
            </div>
          </div>
          <input type="hidden" name="form" value="1">
          <input type="hidden" name="action" value="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="id" value="<?= (int)($id_select ?? 0) ?>">
        </form>
      </section>

    <?php } else { ?>

      <section class="p-3 p-lg-5 p-md-4 text-white">
        <div class="row mb-4 align-items-center">
          <div class="col-md-8 mb-2 pe-md-2">
            <h2><?= $title_sec ?> (<?= $total ?>)</h2>
          </div>
          <div class="col-md-4 mb-2">
            <a href="?mod=1&add=1" class="rounded-2 btn btn-primary mybtn w-100"> Agregar</a>
          </div>

        </div>
        <?php
        if ($total) {
        ?>
          <table class="table table-dark table-hover">
            <thead>
              <tr class="text-secondary">
                <th scope="col">Imagen</th>
                <th scope="col">Página</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($resultados as $row) {
                $id = (int)$row['id'];
                $imagen = $row['imagen'];
                $top = (int)$row['top'];
              ?>
                <tr>
                  <td valign="middle">
                    <?php if ($imagen) echo '<img src="../images/' . htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8') . '" class="img-circle-large" />'; ?>
                  </td>
                  <td valign="middle">
                    <?php echo $top; ?>
                  </td>
                  <td valign="middle" align="right">
                    <a href="?mod=1&edit=1&i=<?= $id ?>" class="circle bg-transparent"><i class="bi bi-file-earmark-text"></i></a>
                    <a href="#" class="circle bg-transparent delete" data-id="<?= $id ?>" data-file="<?= htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-trash-fill"></i></a>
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