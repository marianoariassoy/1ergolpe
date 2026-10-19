<form method="POST">
  <div class="row mb-4">
    <div class="col-md-2 mb-2 pe-md-2">
      <select class="form-select bg-transparent text-primary border-primary rounded-2" name="order" onChange="javascript:this.form.submit()">
        <?php
        foreach ($order_list as $indice => $value) {
          if ($order == $indice) $aux = "selected";
          else $aux = "";
          echo "<option value='$indice' $aux>$value</option> ";
        }
        ?>
      </select>
    </div>
    <div class="col-md-2 mb-2 pe-md-2 ">
      <select class="form-select bg-transparent text-primary border-primary rounded-2" name="order2" onChange="javascript:this.form.submit()">
        <?php
        $options2 = array('ASC' => 'Ascendente', 'DESC' => 'Descendiente');
        foreach ($options2 as $indice => $value) {
          if ($order2 == $indice) $aux = "selected";
          else $aux = "";
          echo "<option value='$indice' $aux>$value</option> ";
        }
        ?>
      </select>
    </div>
    <div class="col-md-2 mb-2 pe-md-2">
      <select class="form-select bg-transparent text-primary border-primary rounded-2" name="page" onChange="javascript:this.form.submit()">
        <?php
        for ($i = 1; $i <= $numpags; $i++) {
          if ($i == $page) $aux = "selected";
          else $aux = "";
          echo "<option $aux value='$i'>Página $i</option> ";
        }
        ?>
      </select>
    </div>
    <div class="col-md-2 mb-2 pe-md-2">
    </div>
    <div class="col-md-4 mb-2 pe-md-2">
      <form method="POST" class="mb-4">
        <div class="input-group">
          <input type="text" class="form-control bg-transparent text-white rounded-2" name="search_term" placeholder="Buscar por nombre" value="<?php if (isset($search_term)) echo ($search_term) ?>">
          <button type="submit" class="btn btn-primary rounded-2" name="search" style="margin-left: 0.5rem;">Buscar</button>
        </div>
      </form>
    </div>
  </div>
</form>