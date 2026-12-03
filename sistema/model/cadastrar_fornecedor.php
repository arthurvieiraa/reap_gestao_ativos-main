<?php
require "../sessao.php";
require "../config/conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["nome"];
    $cnpj = $_POST["cnpj"];
    $telefone = $_POST["telefone"];

    // verifica se o CNPJ já está cadastrado
    $stmt = $conn->prepare("SELECT * FROM fornecedor WHERE cnpj = ?");
    $stmt->bind_param("s", $cnpj);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $erro = "Já existe um fornecedor com este CNPJ";
    } else {
        $stmt = $conn->prepare("INSERT INTO fornecedor (nome, cnpj, telefone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nome, $cnpj, $telefone);
        $stmt->execute();

        header("Location: ../fornecedores.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar fornecedor</title>
    <link rel="stylesheet" href="../assets/estilo.css">
</head>
<body>
    <div class="container">
        <div class="menu">
            <a href="../principal.php">Início</a>
            <a href="../fornecedores.php">Fornecedores</a>
            <a href="../ativos.php">Ativos</a>
            <a href="../sair.php" class="sair" onclick="return confirm('Deseja realmente sair do sistema?');">Sair</a>
        </div>

        <h1>Cadastrar fornecedor</h1>

        <?php
        if ($erro != "") {
            echo "<div class='erro'>$erro</div>";
        }
        ?>

        <form method="post">
            <label>Nome</label>
            <input type="text" name="nome" maxlength="100" required>

            <label>CNPJ</label>
            <input type="text" name="cnpj" maxlength="18" placeholder="00.000.000/0000-00" required>

            <label>Telefone</label>
            <input type="text" name="telefone" maxlength="20" placeholder="(00) 0000-0000">

            <button type="submit">Salvar</button>
            <a href="../fornecedores.php">Cancelar</a>
        </form>
    </div>
</body>
</html>
