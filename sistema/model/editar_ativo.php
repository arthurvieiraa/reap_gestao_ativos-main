<?php
require "../sessao.php";
require "../config/conexao.php";

if (!$_SESSION["pode_editar_excluir"]) {
    header("Location: ../ativos.php");
    exit;
}

$id = $_GET["id"];
$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_fornecedor = $_POST["id_fornecedor"];
    $patrimonio = $_POST["patrimonio"];
    $nome = $_POST["nome"];
    $quantidade = $_POST["quantidade"];
    $valor_unitario = $_POST["valor_unitario"];

    // verifica se o patrimônio já é de outro ativo
    $stmt = $conn->prepare("SELECT * FROM ativo WHERE patrimonio = ? AND id_ativo <> ?");
    $stmt->bind_param("si", $patrimonio, $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $erro = "Já existe um ativo com este número de patrimônio";
    } else {
        $stmt = $conn->prepare("UPDATE ativo SET id_fornecedor = ?, patrimonio = ?, nome = ?, quantidade = ?, valor_unitario = ? WHERE id_ativo = ?");
        $stmt->bind_param("issidi", $id_fornecedor, $patrimonio, $nome, $quantidade, $valor_unitario, $id);
        $stmt->execute();

        header("Location: ../ativos.php");
        exit;
    }
}

// busca os dados do ativo pra preencher o formulário
$stmt = $conn->prepare("SELECT * FROM ativo WHERE id_ativo = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$ativo = $resultado->fetch_assoc();

// fornecedores pro select
$fornecedores = $conn->query("SELECT * FROM fornecedor ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar ativo</title>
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

        <h1>Editar ativo</h1>

        <?php
        if ($erro != "") {
            echo "<div class='erro'>$erro</div>";
        }
        ?>

        <form method="post">
            <label>Fornecedor</label>
            <select name="id_fornecedor" required>
                <?php while ($f = $fornecedores->fetch_assoc()) { ?>
                    <option value="<?php echo $f["id_fornecedor"]; ?>" <?php if ($f["id_fornecedor"] == $ativo["id_fornecedor"]) echo "selected"; ?>>
                        <?php echo htmlspecialchars($f["nome"]); ?>
                    </option>
                <?php } ?>
            </select>

            <label>Patrimônio</label>
            <input type="text" name="patrimonio" maxlength="20" value="<?php echo htmlspecialchars($ativo["patrimonio"]); ?>" required>

            <label>Nome</label>
            <input type="text" name="nome" maxlength="100" value="<?php echo htmlspecialchars($ativo["nome"]); ?>" required>

            <label>Quantidade</label>
            <input type="number" name="quantidade" min="0" value="<?php echo $ativo["quantidade"]; ?>" required>

            <label>Valor unitário (R$)</label>
            <input type="number" name="valor_unitario" min="0" step="0.01" value="<?php echo $ativo["valor_unitario"]; ?>" required>

            <button type="submit">Salvar</button>
            <a href="../ativos.php">Cancelar</a>
        </form>
    </div>
</body>
</html>
