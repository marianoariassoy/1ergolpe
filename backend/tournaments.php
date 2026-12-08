<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./utilities/arrays.php');
require_once('./db/connection.php');

$file_main = "tournaments";
$sec = 3;

if (isset($_POST['form'])) {
  $action      = $_POST['action'] ?? '';
  $id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  $season      = $_POST['season'] ?? '';
  $category    = $_POST['category'] ?? '';
  $name        = $_POST['name'] ?? '';
  $description = $_POST['description'] ?? '';
  $sport       = isset($_POST['sport']) ? (int)$_POST['sport'] : 1;
  $type        = ($sport === 2) ? 2 : ($_POST['type'] ?? '');
  $champion    = $_POST['champion'] ?? 0;

  if ($action === 'Agregar') {
    $sql = "INSERT INTO tournaments (`season`, `category`, `name`, `description`, `type`, `sport`)
            VALUES (?, ?, ?, ?, ?, ?)";
    $statement = $pdo->prepare($sql);
    $statement->execute([$season, $category, $name, $description, $type, $sport]);
    header("Location:$file_main");
    exit;
  } else {
    $sql = "UPDATE tournaments
            SET `season` = ?, `category` = ?, `name` = ?, `type` = ?, `description` = ?, `champion` = ?, `sport` = ?
            WHERE `id` = ?";
    $statement = $pdo->prepare($sql);
    $statement->execute([$season, $category, $name, $type, $description, $champion, $sport, $id]);
    header("Location:$file_main");
    exit;
  }
}

$season = 0;
$category = 0;
$champion = 0;
$type = 0;
$row = [];

if (isset($_GET['add'])) {
  $action = 'Agregar';
  $title_sec = "Agregar Torneo";
  $row['sport'] = 1;
} else if (isset($_GET['edit'])) {
  $action = 'Modificar';
  $title_sec = "Modificar Torneo";
  $id_select = (int)$_GET['i'];
  $sql = "SELECT * FROM tournaments WHERE id = ?";
  $statement = $pdo->prepare($sql);
  $statement->execute([$id_select]);
  $row = $statement->fetch() ?: [];
  $season = $row['season'] ?? 0;
  $category = $row['category'] ?? 0;
  $champion = $row['champion'] ?? 0;
  $type = $row['type'] ?? 0;
} else if (isset($_POST['delete'])) {
  $id_select = (int)$_POST['id'];
  $sql = "DELETE FROM tournaments WHERE id = ?";
  $statement = $pdo->prepare($sql);
  $statement->execute([$id_select]);
  header("Location:$file_main");
  exit;
} else {
  $title_sec = "Torneos";
  $order = "tournaments.id";
  $order2 = "DESC";
  $numreg = 50;
  $page = 1;

  if (isset($_POST['order'])) {
    $order = $_POST['order'];
    $order2 = $_POST['order2'];
    $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
  }

  $where = "";
  if (isset($_POST['sport']) && (int)$_POST['sport'] > 0) {
    $sport = (int)$_POST['sport'];
    $where = " WHERE tournaments.sport = $sport";
  } else {
    $where = "";
  }

  $sql_pages = "SELECT id FROM tournaments " . $where;
  require_once("./utilities/pages.php");

  $sql = "SELECT tournaments.id, tournaments.name, tournaments.champion, tournaments.type, tournaments.sport,
          seasons.name as season_name, categories.name as category_name
          FROM tournaments
          INNER JOIN seasons ON tournaments.season = seasons.id
          INNER JOIN categories ON tournaments.category = categories.id
          $where ORDER BY $order $order2 LIMIT " . $limitinf . "," . $numreg . " ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = count($results);
  $order_list = array('tournaments.id' => 'Alta', 'tournaments.sport' => 'Deporte');
}

require("includes/head.php");
?>

<body class="bg-dark">
  <main>
    <?php
    require("includes/header.php");
    if (isset($_GET['mod'])) {
      $stmtSea = $pdo->prepare("SELECT id, name, sport FROM seasons ORDER BY date DESC, id DESC");
      $stmtSea->execute();
      $allSeasons = $stmtSea->fetchAll();

      $stmtCat = $pdo->prepare("SELECT id, name, sport FROM categories ORDER BY top DESC, name ASC");
      $stmtCat->execute();
      $allCategories = $stmtCat->fetchAll();

      $currentSport = isset($row['sport']) ? (int)$row['sport'] : 1;
      $currentSeason = (int)$season;
      $currentCategory = (int)$category;
    ?>
      <section class="p-3 p-lg-5 p-md-4 text-white">
        <div class="row mb-3">
          <h2><strong><?php echo $title_sec ?></strong></h2>
        </div>
        <form method="POST" name="form" enctype="multipart/form-data">
          <div class="row mb-3">
            <div class="col col-12 mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" name="name" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['name'])) echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?>" />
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
                  $aux = ($currentSport === $indice) ? "selected" : "";
                  echo "<option value='$indice' $aux>$value</option>";
                }
                ?>
              </select>
            </div>

            <div class="col col-12 mb-3">
              <label class="form-label">Temporada</label>
              <select id="seasonSelect" name="season" class="form-select bg-transparent text-primary border-primary rounded-0"></select>
            </div>

            <div class="col col-12 mb-3">
              <label class="form-label">Categoría</label>
              <select id="categorySelect" name="category" class="form-select bg-transparent text-primary border-primary rounded-0"></select>
            </div>

            <div class="col col-12 mb-3" id="typeContainer">
              <label class="form-label">Tipo</label>
              <select id="typeSelect" name="type" class="form-select bg-transparent text-primary border-primary rounded-0">
                <?php
                foreach ($tournament_types as $index => $value) {
                  $aux = ($type == $index) ? "selected" : "";
                  echo "<option $aux value='$index'>$value </option> ";
                }
                ?>
              </select>
            </div>

            <div class="col col-12 mb-3">
              <label class="form-label">Descripción</label>
              <textarea name="description" cols="30" rows="5" class="form-control bg-transparent text-white mb-2"><?php if (isset($row['description'])) echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <?php if (isset($id_select)) { ?>
              <div class="col col-12 mb-3">
                <label class="form-label">Campeón</label>
                <select name="champion" class="form-select bg-transparent text-primary border-primary rounded-0">
                  <option value='0'>Ninguno</option>
                  <?php
                  if ($type == 1) {
                    $sql = "SELECT * FROM players ORDER BY name ASC";
                    $statement = $pdo->prepare($sql);
                    $statement->execute();
                    $results = $statement->fetchAll();
                    foreach ($results as $row2) {
                      $pid = $row2['id'];
                      $pname = $row2['name'];
                      $plastname = $row2['lastname'];
                      $aux = ($pid == $champion) ? "selected" : "";
                      echo "<option $aux value='$pid'>$pname $plastname</option> ";
                    }
                  } else if ($type == 2) {
                    $sql = "SELECT * FROM doubles ORDER BY id DESC";
                    $statement = $pdo->prepare($sql);
                    $statement->execute();
                    $results = $statement->fetchAll();
                    foreach ($results as $row2) {
                      $did = $row2['id'];
                      $player1 = $row2['player1'];
                      $player2 = $row2['player2'];

                      $stmtP1 = $pdo->prepare("SELECT name, lastname FROM players WHERE id = ?");
                      $stmtP1->execute([$player1]);
                      $p1 = $stmtP1->fetch();
                      $name1 = ($p1['name'] ?? '') . ' ' . ($p1['lastname'] ?? '');

                      $stmtP2 = $pdo->prepare("SELECT name, lastname FROM players WHERE id = ?");
                      $stmtP2->execute([$player2]);
                      $p2 = $stmtP2->fetch();
                      $name2 = ($p2['name'] ?? '') . ' ' . ($p2['lastname'] ?? '');

                      $aux = ($did == $champion) ? "selected" : "";
                      echo "<option $aux value='$did'>$name1 y $name2 </option> ";
                    }
                  }
                  ?>
                </select>
              </div>
            <?php } ?>
          </div>

          <div class="row">
            <div class="col col-12">
              <button type="submit" class="rounded-2 btn btn-primary mybtn"><?php echo $action ?></button>
              <button type="button" class="rounded-2 btn btn-secondary mybtn mx-2" onClick="javascript:history.back();">Cancelar</button>
            </div>
          </div>
          <input type="hidden" name="form" value="1">
          <input type="hidden" name="action" value="<?php echo $action ?>">
          <input type="hidden" name="id" value="<?php echo isset($id_select) ? $id_select : 0 ?>">
        </form>
      </section>

      <script>
        (function() {
          const seasons = <?php echo json_encode($allSeasons, JSON_UNESCAPED_UNICODE); ?>;
          const categories = <?php echo json_encode($allCategories, JSON_UNESCAPED_UNICODE); ?>;
          const sportSelect = document.getElementById('sportSelect');
          const seasonSelect = document.getElementById('seasonSelect');
          const categorySelect = document.getElementById('categorySelect');
          const typeContainer = document.getElementById('typeContainer');
          const typeSelect = document.getElementById('typeSelect');
          const initialSeasonId = <?php echo $currentSeason; ?>;
          const initialCategoryId = <?php echo $currentCategory; ?>;
          const doublesTypeValue = '2';

          function populateSelect(selectEl, items, sportValue, selectedId, emptyText) {
            const sportNum = parseInt(sportValue, 10);
            const filtered = items.filter(item => parseInt(item.sport, 10) === sportNum);

            selectEl.innerHTML = '';

            if (filtered.length === 0) {
              const opt = document.createElement('option');
              opt.value = '';
              opt.textContent = emptyText;
              selectEl.appendChild(opt);
              return;
            }

            filtered.forEach(item => {
              const opt = document.createElement('option');
              opt.value = item.id;
              opt.textContent = item.name;
              if (selectedId !== null && parseInt(item.id, 10) === parseInt(selectedId, 10)) {
                opt.selected = true;
              }
              selectEl.appendChild(opt);
            });
          }

          function syncTypeBySport(sportValue) {
            const isPadel = parseInt(sportValue, 10) === 2;

            if (isPadel) {
              typeSelect.value = doublesTypeValue;
              typeContainer.style.display = 'none';
            } else {
              typeContainer.style.display = '';
            }
          }

          populateSelect(seasonSelect, seasons, sportSelect.value, initialSeasonId, 'Sin temporadas para este deporte');
          populateSelect(categorySelect, categories, sportSelect.value, initialCategoryId, 'Sin categorías para este deporte');
          syncTypeBySport(sportSelect.value);

          sportSelect.addEventListener('change', function() {
            populateSelect(seasonSelect, seasons, this.value, null, 'Sin temporadas para este deporte');
            populateSelect(categorySelect, categories, this.value, null, 'Sin categorías para este deporte');
            syncTypeBySport(this.value);
          });
        })();
      </script>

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
                <th scope="col">Categoría</th>
                <th scope="col">Temporada</th>
                <th scope="col">Campeón</th>
                <th scope="col">Deporte</th>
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
                $sport = (int)$row['sport'];
                $sport_name = ($sport === 1) ? "Tenis" : "Pádel";
              ?>
                <tr>
                  <td valign="middle" class="text-primary">
                    <strong><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></strong>
                  </td>
                  <td valign="middle">
                    <?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>
                  </td>
                  <td valign="middle">
                    <?php echo htmlspecialchars($season, ENT_QUOTES, 'UTF-8'); ?>
                  </td>
                  <td valign="middle">
                    <?php
                    if ($champion) {
                      if ($type == 1) {
                        $stmtChamp = $pdo->prepare("SELECT name, id, lastname FROM players WHERE id = ?");
                        $stmtChamp->execute([$champion]);
                        $row2 = $stmtChamp->fetch();
                        $champion_name = ($row2['name'] ?? '') . " " . ($row2['lastname'] ?? '');
                        echo '<a href="players?mod=1&edit=1&i=' . $champion . '" class="text-primary">' . htmlspecialchars($champion_name, ENT_QUOTES, 'UTF-8') . '</a>';
                      } else if ($type == 2) {
                        $stmtDbl = $pdo->prepare("SELECT player1, player2 FROM doubles WHERE id = ?");
                        $stmtDbl->execute([$champion]);
                        $row2 = $stmtDbl->fetch();
                        $player1 = $row2['player1'] ?? 0;
                        $player2 = $row2['player2'] ?? 0;

                        $stmtP1 = $pdo->prepare("SELECT name, id, lastname FROM players WHERE id = ?");
                        $stmtP1->execute([$player1]);
                        $p1 = $stmtP1->fetch();
                        $name1 = ($p1['name'] ?? '') . ' ' . ($p1['lastname'] ?? '');

                        $stmtP2 = $pdo->prepare("SELECT name, id, lastname FROM players WHERE id = ?");
                        $stmtP2->execute([$player2]);
                        $p2 = $stmtP2->fetch();
                        $name2 = ($p2['name'] ?? '') . ' ' . ($p2['lastname'] ?? '');

                        echo '<a href="players?mod=1&edit=1&i=' . ($p1['id'] ?? 0) . '" class="text-primary">' . htmlspecialchars($name1, ENT_QUOTES, 'UTF-8') . '</a>';
                        echo ' y ';
                        echo '<a href="players?mod=1&edit=1&i=' . ($p2['id'] ?? 0) . '" class="text-primary">' . htmlspecialchars($name2, ENT_QUOTES, 'UTF-8') . '</a>';
                      }
                    } else {
                      echo "Ninguno";
                    }
                    ?>
                  </td>
                  <td valign="middle" class="text-primary">
                    <?php echo $sport_name; ?>
                  </td>
                  <td valign="middle" align="right">
                    <a href="?mod=1&edit=1&i=<?= $id ?>" class="circle bg-transparent"><i class="bi bi-file-earmark-text"></i></a>
                    <a href="#" class="circle bg-transparent delete" data-id="<?= $id ?>" data-file="<?= htmlspecialchars($imagen ?? '', ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-trash-fill"></i></a>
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