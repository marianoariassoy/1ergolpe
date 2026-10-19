<form method="POST">
  <div class="row mb-4">

    <div class="col-md-2 mb-2 pe-md-2">
      <select class="form-select bg-transparent text-primary border-primary rounded-2" name="order" onChange="this.form.submit()">
        <?php
        foreach ($order_list as $indice => $value) {
          $aux = ($order == $indice) ? "selected" : "";
          echo "<option value='$indice' $aux>$value</option>";
        }
        ?>
      </select>
    </div>

    <div class="col-md-2 mb-2 pe-md-2">
      <select class="form-select bg-transparent text-primary border-primary rounded-2" name="order2" onChange="this.form.submit()">
        <?php
        $options2 = array(
          'ASC' => 'Ascendente',
          'DESC' => 'Descendiente'
        );

        foreach ($options2 as $indice => $value) {
          $aux = ($order2 == $indice) ? "selected" : "";
          echo "<option value='$indice' $aux>$value</option>";
        }
        ?>
      </select>
    </div>

    <div class="col-md-2 mb-2 pe-md-2">
      <select class="form-select bg-transparent text-primary border-primary rounded-2" name="page" onChange="this.form.submit()">
        <?php
        for ($i = 1; $i <= $numpags; $i++) {
          $aux = ($i == $page) ? "selected" : "";
          echo "<option value='$i' $aux>Página $i</option>";
        }
        ?>
      </select>
    </div>

    <div class="col-md-2 mb-2 pe-md-2">
      <select class="form-select bg-transparent text-primary border-primary rounded-2" name="category" onChange="this.form.submit()">

        <?php
        $category = isset($category) ? (int)$category : 0;

        $aux = ($category === 0) ? "selected" : "";

        echo "<option value='0' $aux>Todas las categorías</option>";

        $sql2 = "SELECT * FROM categories ORDER BY top DESC";
        $statement = $pdo->prepare($sql2);
        $statement->execute();
        $results2 = $statement->fetchAll();

        foreach ($results2 as $row2) {
          $indice = (int)$row2['id'];
          $value = $row2['name'];

          $aux = ($category === $indice) ? "selected" : "";

          echo "<option value='$indice' $aux>$value</option>";
        }
        ?>

      </select>
    </div>

    <div class="col-md-2 mb-2 pe-md-2">

      <select class="form-select bg-transparent text-primary border-primary rounded-2" name="year" onChange="this.form.submit()">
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

    <div class="col-md-2 mb-2 pe-md-2">
      <a href="?mod=1&add=1" class="rounded-2 btn btn-primary mybtn w-100">Agregar</a>
    </div>

  </div>
</form>