<?php
session_start();
require "config/conexao.php";

$erro = "";

if (isset($_GET["expirada"])) {
    $erro = "Sessão expirada";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["login"])) { // verifica se o botão foi clicado
        $email = $_POST["email"];
        $senha = $_POST["senha"];

        $stmt = $conn->prepare("SELECT * FROM usuario WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $dados = $resultado->fetch_assoc();

            if (password_verify($senha, $dados["senha"])) {
                session_regenerate_id(true); // gera um id novo de sessão depois do login
                $_SESSION["conectado"] = true;
                $_SESSION["nome"] = $dados["nome"];
                $_SESSION["email"] = $dados["email"];
                $_SESSION["ultimo_acesso"] = time();
                header("Location: principal.php");
                exit;
            }
        }

        // mesma mensagem se errar o email ou a senha
        $erro = "Usuário ou senha inválidos";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/estilo.css">
</head>
<body>
    <div class="caixa-login">
        <h1>Gestão de Ativos</h1>
        <p>Distribuidora Ponto Certo</p>

        <?php
        if ($erro != "") {
            echo "<div class='erro'>$erro</div>";
        }
        ?>

        <form method="post">
            <label>E-mail</label>
            <input type="email" name="email" required>

            <label>Senha</label>
            <input type="password" name="senha" required>

            <button type="submit" name="login">Entrar</button>
        </form>
    </div>
</body>
</html>
