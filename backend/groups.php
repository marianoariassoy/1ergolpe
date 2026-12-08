<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once('./utilities/session.php');
require_once('./utilities/functions.php');
require_once('./db/connection.php');

$file_main = "groups";
$sec = 4;

if (isset($_POST['form'])) {
  $action     = $_POST['action'] ?? '';
  $id         = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  $tournament = $_POST['tournament'] ?? '';
  $name       = $_POST['name'] ?? '';
  $winners    = $_POST['winners'] ?? '';
  $sport      = isset($_POST['sport']) ? (int)$_POST['sport'] : 1;

  if ($action === 'Agregar') {
    $sql = "INSERT INTO `groups` (`tournament`, `name`, `winners`, `sport`)
            VALUES (?, ?, ?, ?)";
    $statement = $pdo->prepare($sql);
    $statement->execute([$tournament, $name, $winners, $sport]);
    header("Location:$file_main");
    exit;
  } else {
    $sql = "UPDATE `groups`
            SET `tournament` = ?, `name` = ?, `winners` = ?, `sport` = ?
            WHERE `id` = ?";
    $statement = $pdo->prepare($sql);
    $statement->execute([$tournament, $name, $winners, $sport, $id]);
    header("Location:$file_main");
    exit;
  }
}

$tournament = 0;
$row = [];

if (isset($_GET['add'])) {
  $action = 'Agregar';
  $title_sec = "Agregar Grupo";
  $row['sport'] = 1;
} else if (isset($_GET['edit'])) {
  $action = 'Modificar';
  $title_sec = "Modificar Grupo";
  $id_select = (int)$_GET['i'];
  $sql = "SELECT * FROM `groups` WHERE id = ?";
  $statement = $pdo->prepare($sql);
  $statement->execute([$id_select]);
  $row = $statement->fetch() ?: [];
  $tournament = $row['tournament'] ?? 0;
} else if (isset($_POST['delete'])) {
  $id_select = (int)$_POST['id'];
  $sql = "DELETE FROM `groups` WHERE id = ?";
  $statement = $pdo->prepare($sql);
  $statement->execute([$id_select]);
  header("Location:$file_main");
  exit;
} else {
  $title_sec = "Grupos";
  $order = "groups.id";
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
    $where = " WHERE groups.sport = $sport AND groups.type = 0 ";
  } else {
    $where = " WHERE groups.type = 0";
  }

  $sql_pages = "SELECT id FROM `groups` " . $where;
  require_once("./utilities/pages.php");

  $sql = "SELECT groups.id, groups.name, groups.sport, tournaments.name as tournament, tournaments.id as tournament_id, tournaments.type as tournament_type, seasons.name as season_name
          FROM `groups`
          INNER JOIN tournaments ON groups.tournament = tournaments.id
          INNER JOIN seasons ON tournaments.season = seasons.id
          $where
          ORDER BY $order $order2 LIMIT " . $limitinf . "," . $numreg . " ";
  $statement = $pdo->prepare($sql);
  $statement->execute();
  $results = $statement->fetchAll();
  $total = count($results);
  $order_list = array('groups.id' => 'Alta', 'groups.sport' => 'Deporte');
}

require("includes/head.php");
?>

<body class="bg-dark">
  <main>
    <?php
    require("includes/header.php");
    if (isset($_GET['mod'])) {
      $stmtTourn = $pdo->prepare("SELECT tournaments.id, tournaments.name, tournaments.sport, seasons.name as season_name
                                  FROM tournaments
                                  INNER JOIN seasons ON tournaments.season = seasons.id
                                  ORDER BY tournaments.id DESC");
      $stmtTourn->execute();
      $allTournaments = $stmtTourn->fetchAll();
      $currentSport = isset($row['sport']) ? (int)$row['sport'] : 1;
      $currentTournament = (int)$tournament;
    ?>
      <section class="p-3 p-lg-5 p-md-4 text-white">
        <div class="row mb-3">
          <h2> <strong><?php echo $title_sec ?></strong> </h2>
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
              <label class="form-label">Torneo</label>
              <select id="tournamentSelect" name="tournament" class="form-select bg-transparent text-primary border-primary rounded-0"></select>
            </div>

            <div class="col col-12 mb-3">
              <label class="form-label">Avanzan por zona</label>
              <input type="text" name="winners" class="form-control bg-transparent text-white mb-2" value="<?php if (isset($row['winners'])) echo htmlspecialchars($row['winners'], ENT_QUOTES, 'UTF-8') ?>" />
            </div>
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
          const tournaments = <?php echo json_encode($allTournaments, JSON_UNESCAPED_UNICODE); ?>;
          const sportSelect = document.getElementById('sportSelect');
          const tournamentSelect = document.getElementById('tournamentSelect');
          const initialTournamentId = <?php echo $currentTournament; ?>;

          function renderTournaments(sportValue, selectedTournamentId = null) {
            const sportNum = parseInt(sportValue, 10);
            const filtered = tournaments.filter(t => parseInt(t.sport, 10) === sportNum);

            tournamentSelect.innerHTML = '';

            if (filtered.length === 0) {
              const opt = document.createElement('option');
              opt.value = '';
              opt.textContent = 'Sin torneos para este deporte';
              tournamentSelect.appendChild(opt);
              return;
            }

            filtered.forEach(t => {
              const opt = document.createElement('option');
              opt.value = t.id;
              opt.textContent = `${t.name} ${t.season_name}`;
              if (selectedTournamentId !== null && parseInt(t.id, 10) === parseInt(selectedTournamentId, 10)) {
                opt.selected = true;
              }
              tournamentSelect.appendChild(opt);
            });
          }

          renderTournaments(sportSelect.value, initialTournamentId);

          sportSelect.addEventListener('change', function() {
            renderTournaments(this.value, null);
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
        require_once("./includes/order-groups.php");

        if ($total) {
        ?>
          <table class="table table-dark table-hover">
            <thead>
              <tr class="text-secondary">
                <th scope="col">Nombre</th>
                <th scope="col">Torneo</th>
                <th scope="col">Inscriptos</th>
                <th scope="col">Encuentros</th>
                <th scope="col">Deporte</th>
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
                $tournament_type = $row['tournament_type'];
                $sport = (int)$row['sport'];
                $sport_name = ($sport === 1) ? "Tenis" : "Pádel";

                $stmtIns = $pdo->prepare("SELECT COUNT(*) as inscriptos FROM registrations WHERE `group` = ?");
                $stmtIns->execute([$id]);
                $inscriptos = $stmtIns->fetch()['inscriptos'] ?? 0;

                $stmtMat = $pdo->prepare("SELECT COUNT(*) as matches FROM matches WHERE `group` = ?");
                $stmtMat->execute([$id]);
                $matches = $stmtMat->fetch()['matches'] ?? 0;
              ?>
                <tr>
                  <td valign="middle" class="text-primary">
                    <strong><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></strong>
                  </td>
                  <td valign="middle">
                    <a href="tournaments?mod=1&edit=1&i=<?php echo $tournament_id; ?>"><?php echo htmlspecialchars($tournament . ' ' . $season_name, ENT_QUOTES, 'UTF-8'); ?></a>
                  </td>
                  <td valign="middle">
                    <a href="registrations?id_sec=<?php echo $id; ?>">Inscriptos (<?php echo $inscriptos; ?>)</a>
                  </td>
                  <td valign="middle">
                    <a href="matches?id_sec=<?php echo $id; ?>">Encuentros (<?php echo $matches; ?>)</a>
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