<?php
require "../sessao.php";
require "../config/conexao.php";

if (!$_SESSION["pode_editar_excluir"]) {
    header("Location: ../fornecedores.php");
    exit;
}

$id = $_GET["id"];
$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["nome"];
    $cnpj = $_POST["cnpj"];
    $telefone = $_POST["telefone"];

    // verifica se o CNPJ já é de outro fornecedor
    $stmt = $conn->prepare("SELECT * FROM fornecedor WHERE cnpj = ? AND id_fornecedor <> ?");
    $stmt->bind_param("si", $cnpj, $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $erro = "Já existe um fornecedor com este CNPJ";
    } else {
        $stmt = $conn->prepare("UPDATE fornecedor SET nome = ?, cnpj = ?, telefone = ? WHERE id_fornecedor = ?");
        $stmt->bind_param("sssi", $nome, $cnpj, $telefone, $id);
        $stmt->execute();

        header("Location: ../fornecedores.php");
        exit;
    }
}

// busca os dados do fornecedor pra preencher o formulário
$stmt = $conn->prepare("SELECT * FROM fornecedor WHERE id_fornecedor = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$fornecedor = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar fornecedor</title>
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

        <h1>Editar fornecedor</h1>

        <?php
        if ($erro != "") {
            echo "<div class='erro'>$erro</div>";
        }
        ?>

        <form method="post">
            <label>Nome</label>
            <input type="text" name="nome" maxlength="100" value="<?php echo htmlspecialchars($fornecedor["nome"]); ?>" required>

            <label>CNPJ</label>
            <input type="text" name="cnpj" maxlength="18" value="<?php echo htmlspecialchars($fornecedor["cnpj"]); ?>" required>

            <label>Telefone</label>
            <input type="text" name="telefone" maxlength="20" value="<?php echo htmlspecialchars($fornecedor["telefone"]); ?>">

            <button type="submit">Salvar</button>
            <a href="../fornecedores.php">Cancelar</a>
        </form>
    </div>
</body>
</html>
