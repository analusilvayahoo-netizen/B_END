<?php
  $n1 = $_POST["n1"];
  $n2 = $_POST["n2"];
  $n3 = $_POST["n3"];
  $media = ($n1 + $n2 + $n3) / 3;

  echo "Média: ", $media, "<br>";

  if ($media >= 7) {
      echo "Aprovado";
  } elseif ($media >= 5) {
      echo "Recuperação";
  } else {
      echo "Reprovado";
  }
?>