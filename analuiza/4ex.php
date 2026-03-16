<?php
  $usuario = $_POST["user"];
  $senha = $_POST["pass"];

  if ($usuario == "admin" && $senha == "1234") {
      echo "Acesso concedido";
  } else {
      echo "Acesso negado";
  }
?>