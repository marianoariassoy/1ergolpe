<?php

$meses = array("", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");

function formatearNombreCompleto($nombreCompleto)
{
  $nombreFormateado = ucwords(strtolower($nombreCompleto));

  $excepciones = array("De", "Del", "La", "Los", "Las");

  $palabras = explode(" ", $nombreFormateado);

  foreach ($palabras as $indice => $palabra) {
    if ($indice != 0 && in_array($palabra, $excepciones)) {
      $palabras[$indice] = strtolower($palabra);
    }
  }

  $nombreFormateado = implode(" ", $palabras);

  return $nombreFormateado;
}

function sanitize($string)
{
  return filter_var($string, FILTER_SANITIZE_SPECIAL_CHARS);
}

function GenerateString($length)
{
  $psswd = substr(md5(microtime()), 1, $length);
  return $psswd;
}

function get_date($date)
{
  return date('d.m', $date);
}

function get_date_year($date)
{
  return date('d.m.y', $date);
}

function edad($fecha)
{
  $date = new DateTime();
  $date->setTimestamp($fecha);
  $date->format('Y-m-d');
  $hoy = new DateTime();
  $annos = $hoy->diff($date);
  return $annos->y;
}

function get_date_complete($date)
{
  $dias = array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
  $meses = array("", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
  $date = getdate($date);
  $day = $date['wday'];
  $day_name = $dias[$day];
  $day_num = $date['mday'];
  $month = $date['mon'];
  $month_name = $meses[$month];
  $year = $date['year'];

  return $day_name . " " . $day_num . " de " . $month_name . " " . $year;
}

function get_date_complete_2($date)
{
  $dias = array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
  $meses = array("", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
  $date = getdate($date);
  $day = $date['wday'];
  $day_name = $dias[$day];
  $day_num = $date['mday'];
  $month = $date['mon'];
  $month_name = $meses[$month];

  return $day_name . " " . $day_num . " de " . $month_name;
}
