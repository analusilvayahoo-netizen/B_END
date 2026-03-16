<?php
  $v = $_POST["vel"];

  if ($v < 60) {
      echo "Velocidade adequada";
  } elseif ($v <= 80) {
      echo "Atenção";
  } else {
      echo "Multado";
  }
?>