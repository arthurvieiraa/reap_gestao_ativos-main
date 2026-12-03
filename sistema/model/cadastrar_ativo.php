<?php
require "../sessao.php";
require "../config/conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_fornecedor = $_POST["id_fornecedor"];
    $patrimonio = $_POST["patrimonio"];
    $nome = $_POST["nome"];
    $quantidade = $_POST["quantidade"];
    $valor_unitario = $_POST["valor_unitario"];

    // verifica se o patrimônio já existe
    $stmt = $conn->prepare("SELECT * FROM ativo WHERE patrimonio = ?");
    $stmt->bind_param("s", $patrimonio);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $erro = "Já existe um ativo com este número de patrimônio";
    } else {
        $stmt = $conn->prepare("INSERT INTO ativo (id_fornecedor, patrimonio, nome, quantidade, valor_unitario) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issid", $id_fornecedor, $patrimonio, $nome, $quantidade, $valor_unitario);
        $stmt->execute();

        header("Location: ../ativos.php");
        exit;
    }
}

// fornecedores pro select
$fornecedores = $conn->query("SELECT * FROM fornecedor ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar ativo</title>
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

        <h1>Cadastrar ativo</h1>

        <?php
        if ($erro != "") {
            echo "<div class='erro'>$erro</div>";
        }
        ?>

        <form method="post">
            <label>Fornecedor</label>
            <select name="id_fornecedor" required>
                <option value="">Selecione...</option>
                <?php while ($f = $fornecedores->fetch_assoc()) { ?>
                    <option value="<?php echo $f["id_fornecedor"]; ?>"><?php echo htmlspecialchars($f["nome"]); ?></option>
                <?php } ?>
            </select>

            <label>Patrimônio</label>
            <input type="text" name="patrimonio" maxlength="20" required>

            <label>Nome</label>
            <input type="text" name="nome" maxlength="100" required>

            <label>Quantidade</label>
            <input type="number" name="quantidade" min="0" required>

            <label>Valor unitário (R$)</label>
            <input type="number" name="valor_unitario" min="0" step="0.01" required>

            <button type="submit">Salvar</button>
            <a href="../ativos.php">Cancelar</a>
        </form>
    </div>
</body>
</html>
