<?php
session_start();


if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <style>
  body{
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: radial-gradient(circle at top, #111, #000);
    font-family: Arial, sans-serif;
    color: white;
}


#container{
    background: #121214;
    padding: 40px;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 18px;
    width: 320px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.6);
    text-align: center;
}


h2{
    margin: 0;
    font-size: 20px;
}


p{
    margin: 0;
    color: #b3b3b3;
    font-size: 14px;
}


a{
    margin-top: 10px;
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    font-size: 15px;
    text-decoration: none;
    background: #1f1f23;
    color: white;
    transition: 0.3s;
    display: inline-block;
}


a:hover{
    background: #2c2c32;
    transform: scale(1.03);
}
        </style>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
<div id="container">


    <h2>Bem-vindo, <?php echo $_SESSION["usuario_nome"]; ?> 👋</h2>

    <p>Você está logado no sistema.</p>

    <a href="logout.php">Sair</a>
</div>
</body>
</html>