<?php
require "../sessao.php";
require "../config/conexao.php";

if (!$_SESSION["pode_editar_excluir"]) {
    header("Location: ../fornecedores.php");
    exit;
}

$id = $_GET["id"];

// não deixa excluir fornecedor que ainda tem ativos
$stmt = $conn->prepare("SELECT * FROM ativo WHERE id_fornecedor = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    header("Location: ../fornecedores.php?erro=1");
    exit;
}

$stmt = $conn->prepare("DELETE FROM fornecedor WHERE id_fornecedor = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../fornecedores.php");
exit;
?>
