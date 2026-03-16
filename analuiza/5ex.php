<?php
  $preco = $_POST["preco"];

  if ($preco > 100) {
      $valor_final = $preco * 0.90; // Aplica 10% de desconto
      echo "Valor com desconto: R$ ", $valor_final;
  } else {
      echo "Valor sem desconto: R$ ", $preco;
  }