<?php
session_start();

if (isset($_SESSION["usuario_id"])) {
    header("Location: dashboard.php");
    exit;
}
?>
   <style>
  body{
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: radial-gradient(circle at top, #1a1a1a, #000);
    font-family: Arial, sans-serif;
    color: white;
}


#container{
    background: #121214;
    padding: 50px 40px;
    border-radius: 18px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 25px;
    width: 340px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.7);
    text-align: center;
}


h2{
    margin: 0;
    font-size: 22px;
    font-weight: bold;
}

#indexFirst{
    display: flex;
    gap: 12px;
    width: 100%;
}

#indexFirst a{
    flex: 1;
    padding: 12px;
    border-radius: 10px;
    font-size: 15px;
    text-decoration: none;
    text-align: center;
    background: #1f1f23;
    color: white;
    transition: 0.25s;
    display: inline-block;
}


#indexFirst a:hover{
    background: #2c2c32;
    transform: translateY(-2px);
}


#indexFirst a:first-child{
    background: #2a2a30;
}

#indexFirst a:first-child:hover{
    background: #3a3a45;
}
   </style>
   <div id="container">
<h2>Bem-vindo 👋</h2>
<div id="indexFirst">
<a href="login.php">Entrar</a>
<a href="registrar.php">Criar conta</a>
</div>
</div>