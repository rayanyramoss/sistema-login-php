<?php
  
  $servidor = "localhost";
  $usuario = "root";
  $senha = "";
  $banco = "login_system";

  $conn = new mysqli($servidor, $usuario, $senha, $banco);


  if ($conn->connect_error) {
    die("❌ Erro ao conectar no banco de dados: " . $conn->connect_error);
  }



?>