<?php
session_start();
include "config.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();

    if ($usuario && password_verify($senha, $usuario["senha"])) {

        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["usuario_nome"] = $usuario["nome"];

        header("Location: dashboard.php");
        exit;

    } else {
        $mensagem = "Email ou senha inválidos!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div id="container">

    <h2>Faça seu login</h2>

    <!-- ✅ mensagem de erro -->
    <?php if ($mensagem): ?>
        <p class="erro"><?php echo $mensagem; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>email</label>
        <input type="email" name="email" placeholder="Digite seu email" required><br><br>

        <label>senha</label>
        <input type="password" name="senha" placeholder="Digite sua senha" required><br><br>

        <button type="submit">Entrar</button>
    </form>

    <a href="registrar.php">Cadastre-se Gratuitamente</a>

</div>