<?php
require "sessao.php";
require "config/conexao.php";

$resultado = $conn->query(
    "SELECT ativo.*, fornecedor.nome AS fornecedor
     FROM ativo
     JOIN fornecedor ON fornecedor.id_fornecedor = ativo.id_fornecedor
     ORDER BY ativo.nome"
);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ativos</title>
    <link rel="stylesheet" href="assets/estilo.css">
</head>
<body>
    <div class="container">
        <div class="menu">
            <a href="principal.php">Início</a>
            <a href="fornecedores.php">Fornecedores</a>
            <a href="ativos.php">Ativos</a>
            <a href="sair.php" class="sair" onclick="return confirm('Deseja realmente sair do sistema?');">Sair</a>
        </div>

        <h1>Ativos</h1>

        <a href="model/cadastrar_ativo.php" class="botao">+ Novo ativo</a>

        <table>
            <tr>
                <th>Patrimônio</th>
                <th>Nome</th>
                <th>Fornecedor</th>
                <th>Quantidade</th>
                <th>Valor unitário</th>
                <th>Valor total</th>
                <th>Ações</th>
            </tr>
            <?php while ($row = $resultado->fetch_assoc()) { ?>
                <?php $total = $row["quantidade"] * $row["valor_unitario"]; ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["patrimonio"]); ?></td>
                    <td><?php echo htmlspecialchars($row["nome"]); ?></td>
                    <td><?php echo htmlspecialchars($row["fornecedor"]); ?></td>
                    <td><?php echo $row["quantidade"]; ?></td>
                    <td>R$ <?php echo number_format($row["valor_unitario"], 2, ",", "."); ?></td>
                    <td>R$ <?php echo number_format($total, 2, ",", "."); ?></td>
                    <td>
                        <?php if ($_SESSION["pode_editar_excluir"]) { ?>
                            <a href="model/editar_ativo.php?id=<?php echo $row["id_ativo"]; ?>">Editar</a>
                            <a href="model/excluir_ativo.php?id=<?php echo $row["id_ativo"]; ?>" class="excluir" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
