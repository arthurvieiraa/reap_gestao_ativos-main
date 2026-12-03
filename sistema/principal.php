<?php
require "sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
    <link rel="stylesheet" href="assets/estilo.css">
</head>
<body>
    <div class="container">
        <h1>Gestão de Ativos</h1>
        <p>Olá, <strong><?php echo htmlspecialchars($_SESSION["nome"]); ?></strong>!</p>

        <div class="menu">
            <a href="fornecedores.php">Fornecedores</a>
            <a href="ativos.php">Ativos</a>
            <a href="sair.php" class="sair" onclick="return confirm('Deseja realmente sair do sistema?');">Sair</a>
        </div>
    </div>
</body>
</html>
