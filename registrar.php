<?php
include "config.php";

$mensagem = "";
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

    if (!$email) {
        $mensagem = "Email inválido!";
    } else {

        $verifica = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $verifica->bind_param("s", $email);
        $verifica->execute();
        $verifica->store_result();

        if ($verifica->num_rows > 0) {
            $mensagem = "Esse email já está cadastrado!";
        } else {

            $sql = "INSERT INTO users (nome, email, senha) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $nome, $email, $senha);

            if ($stmt->execute()) {
                $sucesso = true;
            } else {
                $mensagem = "Erro ao cadastrar usuário!";
            }

            $stmt->close();
        }

        $verifica->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
     <link rel="stylesheet" href="style2.css">
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>
<body>

<h2>Cadastro de Usuário</h2>

<?php if ($sucesso): ?>

<div id="container">
    <h2 class="sucesso">✅ Cadastro realizado!</h2>
    <p class="subtexto">Agora você já pode entrar na sua conta.</p>

    <div class="acoes">
        <a href="login.php">Entrar</a>
        <a href="registrar.php">Cadastrar outro</a>
    </div>
</div>

<?php else: ?>

    


 
    <?php if ($mensagem): ?>
        <p style="color:red;"><?php echo $mensagem; ?></p>
    <?php endif; ?>

   
     <div id="container">
       <h2>Faça seu Cadastro</h2>
    <form method="POST">
       
    <label>nome</label>
        <input type="text" name="nome" placeholder="Nome" required><br><br>
        <label>email</label>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <label>senha</label>
        <input type="password" name="senha" placeholder="Senha" required><br><br>
        <button  id="button2"type="submit">Cadastrar</button>
    </form>

   <a href="login.php">Entrar</a>

<?php endif; ?>
</div>

</body>
</html>